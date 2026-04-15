<?php

namespace App\Http\Controllers;

use GuzzleHttp\Client;                  // Client HTTP Guzzle pour appeler l'API externe de géocodage
use Illuminate\Support\Facades\DB;     // Facade DB pour les requêtes SQL brutes (vérification doublon d'adresse)
use Illuminate\Support\Facades\Log;    // Facade Log pour journaliser les actions et erreurs
use Illuminate\Http\Request;
use App\Models\User;                   // Modèle Eloquent pour la table 'users'
use App\Models\Adresse;               // Modèle Eloquent pour la table 'adresses'
use App\Models\Programme;             // Modèle Eloquent pour la table 'programmes'
use App\Services\SportifService;      // Service métier contenant la logique des sportifs

/**
 * UserController
 *
 * Gère la création et la gestion des utilisateurs (coaches et sportifs) :
 * - Afficher le formulaire de création d'utilisateur
 * - Créer un utilisateur avec géocodage d'adresse via l'API gouvernementale française
 * - Assigner un coach à un sportif
 * - Assigner des programmes à un sportif
 * - Supprimer un sportif
 *
 * Ce controller utilise l'injection de dépendances via le constructeur :
 * Laravel injecte automatiquement SportifService grâce au Service Container.
 */
class UserController extends Controller
{
    /**
     * Instance du service métier pour la gestion des sportifs.
     * Déclarée en propriété pour être réutilisée dans toutes les méthodes du controller.
     */
    protected $sportifService;

    /**
     * Injection de dépendance via le constructeur.
     *
     * Laravel détecte automatiquement le type SportifService et injecte
     * une instance depuis le Service Container (IoC Container).
     * Cela facilite les tests unitaires (on peut injecter un mock).
     */
    public function __construct(SportifService $sportifService)
    {
        $this->sportifService = $sportifService;
    }

    /**
     * Affiche le formulaire de création d'un utilisateur.
     *
     * Route : GET /ajout-user
     * Vue   : resources/views/ajout-user.blade.php
     */
    public function formAjoutUser()
    {
        return view('ajout-user');
    }

    /**
     * Crée un nouvel utilisateur avec son adresse géocodée.
     *
     * Route  : POST /ajout-user
     * Entrée : Formulaire avec nom, prénom, email, téléphone, mot de passe, rôle, adresse
     *
     * Processus complet :
     * 1. Validation des données du formulaire
     * 2. Si une adresse est fournie :
     *    a. Appel à l'API gouvernementale française api-adresse.data.gouv.fr
     *    b. Récupération des coordonnées GPS (latitude/longitude) et des composants d'adresse
     *    c. Vérification si l'adresse existe déjà en base (évite les doublons)
     *    d. Création ou récupération de l'adresse
     * 3. Création de l'utilisateur lié à l'adresse
     */
    public function ajoutUser(Request $request)
    {
        // Validation des données : définit les règles et retourne les données validées
        // unique:users,email → vérifie que l'email n'est pas déjà utilisé dans la table 'users'
        // confirmed → vérifie que 'password' et 'password_confirmation' sont identiques
        $validated = $request->validate([
            'name'                 => 'required|string|max:255',
            'prenom'               => 'required|string|max:255',
            'email'                => 'required|string|email|max:255|unique:users,email',
            'numero_de_telephone'  => 'nullable|string|max:20',
            'password'             => 'required|string|min:8|confirmed',
            'role_id'              => 'required|exists:roles,id', // vérifie que l'ID existe dans la table 'roles'
            'adresse'              => 'nullable|string|max:255',
            'complement_adresse'   => 'nullable|string|max:39',
        ]);

        try {
            // --- ÉTAPE 1 : Gérer l'adresse ---
            $adresseId = null; // Sera rempli si une adresse est fournie

            if (!empty($validated['adresse'])) {
                // Instancie le client HTTP Guzzle pour faire une requête GET externe
                $client = new \GuzzleHttp\Client();

                // Appel à l'API de géocodage du gouvernement français
                // L'API retourne les coordonnées GPS et les composants d'adresse normalisés
                // Guzzle encode automatiquement les paramètres 'query' dans l'URL (urlencode inutile)
                $response = $client->get('https://api-adresse.data.gouv.fr/search/', [
                    'query' => ['q' => $validated['adresse'], 'limit' => 1] // limit=1 : on veut 1 seul résultat
                ]);

                // Décode la réponse JSON en tableau PHP associatif
                $data = json_decode($response->getBody()->getContents(), true);

                // Vérifie qu'on a bien des résultats (l'API peut ne rien trouver)
                if (!empty($data['features'])) {
                    // L'API retourne un GeoJSON : features[0].properties contient les infos textuelles
                    $props  = $data['features'][0]['properties'];
                    // features[0].geometry.coordinates = [longitude, latitude] (ordre GeoJSON = lon/lat)
                    $coords = $data['features'][0]['geometry']['coordinates'];

                    if (!$this->addressExiste($props)) {
                        // Crée une nouvelle adresse avec les données normalisées par l'API
                        $adresse = Adresse::create([
                            'numero_rue'         => $props['housenumber'] ?? '',   // Numéro de rue
                            'nom_voie'           => $props['street'] ?? $props['name'] ?? '', // Nom de la voie
                            'complement_adresse' => $validated['complement_adresse'] ?? null,
                            'code_postal'        => $props['postcode'] ?? '',
                            'commune'            => $props['city'] ?? '',
                            'latitude'           => $coords[1],  // GeoJSON : index 1 = latitude
                            'longitude'          => $coords[0],  // GeoJSON : index 0 = longitude
                        ]);
                    } else {
                        // L'adresse existe déjà : on la récupère pour lier l'utilisateur
                        // Utilise DB::table() (Query Builder) au lieu d'Eloquent pour plus de performance
                        $adresse = DB::table('adresses')
                            ->where('numero_rue', $props['housenumber'] ?? '')
                            ->where('nom_voie', $props['street'] ?? '')
                            ->where('commune', $props['city'] ?? '')
                            ->where('code_postal', $props['postcode'] ?? '')
                            ->first(); // Retourne la première ligne correspondante comme objet stdClass
                    }

                    // Mémorise l'ID de l'adresse (créée ou récupérée) pour la lier au user
                    $adresseId = $adresse->id;
                }
            }

            // --- ÉTAPE 2 : Créer l'utilisateur ---
            // Le mutateur setPasswordAttribute() dans le modèle User hachera automatiquement le mot de passe
            User::create([
                'name'                => $validated['name'],
                'prenom'              => $validated['prenom'],
                'email'               => $validated['email'],
                'numero_de_telephone' => $validated['numero_de_telephone'] ?? null,
                'password'            => $validated['password'], // Haché automatiquement par le mutateur
                'role_id'             => $validated['role_id'],
                'adresse_id'          => $adresseId, // null si aucune adresse fournie
            ]);

            Log::info('Nouvel utilisateur créé : ' . $validated['email']);

            return redirect()->route('dashboard')
                ->with('success', 'Utilisateur créé avec succès !');

        } catch (\Exception $exception) {
            Log::error('Erreur création utilisateur : ' . $exception->getMessage());
            return redirect()->back()
                ->with('error', 'Erreur lors de la création de l\'utilisateur !')
                ->withInput(); // Repopule le formulaire pour éviter de tout re-saisir
        }
    }

    /**
     * Vérifie si une adresse existe déjà dans la base de données.
     *
     * Méthode privée (interne au controller) qui compare les 4 champs clés
     * d'une adresse pour détecter les doublons.
     *
     * @param array $adresse Tableau de propriétés retourné par l'API de géocodage
     * @return bool true si l'adresse existe déjà, false sinon
     *
     * exists() est plus performant que count() > 0 car il fait un SELECT 1 en SQL
     * (s'arrête dès qu'il trouve un résultat, sans compter toutes les lignes)
     */
    private function addressExiste(array $adresse): bool
    {
        return DB::table('adresses')
            ->where('numero_rue', $adresse['housenumber'] ?? '')
            ->where('nom_voie', $adresse['street'] ?? '')
            ->where('commune', $adresse['city'] ?? '')
            ->where('code_postal', $adresse['postcode'] ?? '')
            ->exists(); // SELECT COUNT(*) ... > 0 optimisé en SELECT 1 LIMIT 1
    }

    /**
     * Affiche le formulaire d'association utilisateur-programme.
     *
     * Route : GET /utilisateur-programme
     * Vue   : resources/views/user-programme.blade.php
     *
     * Charge tous les programmes disponibles pour les afficher dans la liste de sélection.
     */
    public function formUserProgramme()
    {
        $programmes = Programme::all();
        return view('user-programme', compact('programmes'));
    }

    /**
     * Ajoute un utilisateur à un programme.
     *
     * Route : POST /utilisateur-programme
     *
     * Note : cette méthode appelle User::create() avec les données brutes du formulaire
     * ce qui semble être une erreur (devrait plutôt mettre à jour une relation).
     * La logique correcte d'assignation de programme est dans assignerProgrammes().
     */
    public function ajoutUserProgramme(Request $request)
    {
        $values = $request->all();
        try {
            User::create($values);
            Log::info('Données du formulaire : ', $values);
            return redirect('/utilisateur-programme')->with('success', 'User ajouté au programme !');
        } catch (\Exception $exception) {
            Log::error($exception->getMessage());
            return redirect('/utilisateur-programme')->with('error', 'Erreur lors de l\'ajout !');
        }
    }

    /**
     * Affiche le formulaire pour assigner un coach à un sportif.
     *
     * Route  : GET /assigner-coach/{sportif}
     * Entrée : $id — ID du sportif à qui on veut assigner un coach
     *
     * Charge le sportif avec son rôle et son coach actuel (pour pré-sélectionner).
     * Charge la liste de tous les coaches disponibles pour le menu déroulant.
     *
     * whereHas() filtre les users dont la relation 'role' a nom = 'Coach'
     */
    public function formAssignerCoach($id)
    {
        // Charge le sportif avec ses relations 'role' et 'coach' pour la vue
        $sportif = User::with('role', 'coach')->findOrFail($id);

        // Récupère uniquement les utilisateurs avec le rôle 'Coach'
        $coachs = User::whereHas('role', function ($query) {
            $query->where('nom', 'Coach');
        })->get();

        return view('assigner-coach', compact('sportif', 'coachs'));
    }

    /**
     * Assigne un coach à un sportif.
     *
     * Route  : POST /assigner-coach/{sportif}
     * Entrée : coach_id — ID du coach à assigner
     *
     * Délègue la logique métier au SportifService.
     * Le controller gère uniquement la validation, l'appel au service,
     * et la réponse HTTP (redirect + message flash).
     */
    public function assignerCoach(Request $request, $id)
    {
        // Valide que coach_id existe bien dans la table 'users'
        $request->validate(['coach_id' => 'required|exists:users,id']);

        try {
            // Délègue au service qui vérifie le rôle et effectue la mise à jour
            $this->sportifService->assignerCoach($id, $request->coach_id);
            return redirect()->route('dashboard')->with('success', 'Coach assigné avec succès !');
        } catch (\Exception $exception) {
            Log::error('Erreur assignation coach : ' . $exception->getMessage());
            return redirect()->back()->with('error', 'Erreur lors de l\'assignation du coach !');
        }
    }

    /**
     * Supprime un sportif de l'application.
     *
     * Route  : DELETE /supprimer-sportif/{sportif}
     * Entrée : $id — ID du sportif à supprimer
     *
     * Le service vérifie que l'utilisateur est bien un 'Sportif' avant de le supprimer.
     * Retourne le nom complet pour l'afficher dans le message de confirmation.
     */
    public function supprimerSportif($id)
    {
        try {
            // Le service retourne le nom du sportif supprimé pour le message flash
            $nom = $this->sportifService->supprimerSportif($id);
            return redirect()->route('dashboard')->with('success', "Le sportif $nom a été supprimé avec succès !");
        } catch (\Exception $exception) {
            Log::error('Erreur suppression sportif : ' . $exception->getMessage());
            return redirect()->back()->with('error', 'Erreur lors de la suppression du sportif !');
        }
    }

    /**
     * Affiche le formulaire pour assigner des programmes à un sportif.
     *
     * Route  : GET /assigner-programmes/{sportif}
     * Entrée : $id — ID du sportif
     *
     * Charge tous les programmes disponibles + les IDs des programmes déjà assignés
     * pour pré-cocher les bonnes cases dans le formulaire.
     *
     * pluck('id') extrait uniquement les IDs en tableau simple [1, 3, 5]
     * toArray() convertit la collection Eloquent en tableau PHP natif
     */
    public function formAssignerProgrammes($id)
    {
        // Charge le sportif avec ses programmes actuellement assignés
        $sportif = User::with('role', 'programmes')->findOrFail($id);

        // Charge tous les programmes avec leurs exercices pour l'affichage
        $programmes = Programme::with('exercices')->get();

        // Extrait les IDs des programmes déjà assignés au sportif pour pré-cocher les cases
        $programmesAssignes = $sportif->programmes->pluck('id')->toArray();

        return view('assigner-programmes', compact('sportif', 'programmes', 'programmesAssignes'));
    }

    /**
     * Assigne (ou met à jour) les programmes d'un sportif.
     *
     * Route  : POST /assigner-programmes/{sportif}
     * Entrée : programmes[] — tableau d'IDs de programmes (peut être null/vide = désassigner tout)
     *
     * Délègue au SportifService qui utilise sync() pour synchroniser
     * la table pivot programme_user (ajoute les nouveaux, supprime les anciens).
     */
    public function assignerProgrammes(Request $request, $id)
    {
        // 'nullable' : le tableau peut être absent (quand tous les programmes sont décochés)
        // 'programmes.*' : chaque ID dans le tableau doit exister dans la table 'programmes'
        $request->validate([
            'programmes'   => 'nullable|array',
            'programmes.*' => 'exists:programmes,id'
        ]);

        try {
            // Passe les IDs (ou null) au service pour sync()
            $this->sportifService->assignerProgrammes($id, $request->programmes);
            return redirect()->route('dashboard')->with('success', 'Programmes assignés avec succès !');
        } catch (\Exception $exception) {
            Log::error('Erreur assignation programmes : ' . $exception->getMessage());
            return redirect()->back()->with('error', 'Erreur lors de l\'assignation des programmes !');
        }
    }
}
