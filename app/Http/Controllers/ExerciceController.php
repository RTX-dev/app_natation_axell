<?php

namespace App\Http\Controllers;

use App\Http\Requests\ExerciceRequest;           // Form Request : valide les données de l'exercice
use App\Models\Exercice;                          // Modèle Eloquent lié à la table 'exercices'
use App\Models\Programme;                         // Modèle Eloquent lié à la table 'programmes'
use Illuminate\Support\Facades\Log;              // Facade Log pour journaliser les erreurs
use Symfony\Component\HttpFoundation\Request;    // Classe Request HTTP de Symfony (base de la Request Laravel)

/**
 * ExerciceController
 *
 * Gère les actions liées aux exercices de natation :
 * - Afficher le formulaire de création
 * - Créer un exercice en base de données
 * - Marquer un exercice comme terminé (endpoint API appelé par le front en JavaScript)
 */
class ExerciceController extends Controller
{
    /**
     * Affiche le formulaire d'ajout d'un exercice.
     *
     * Route : GET /ajout-exercice
     * Vue   : resources/views/ajout-exercice-modern.blade.php
     */
    public function formAjoutExercice()
    {
        return view('ajout-exercice-modern');
    }

    /**
     * Enregistre un nouvel exercice en base de données.
     *
     * Route  : POST /ajout-exercice
     * Entrée : ExerciceRequest (validation automatique avant l'appel de la méthode)
     *
     * Champs validés par ExerciceRequest :
     * - nom_exercice  (obligatoire)
     * - type_exercice (obligatoire)
     * - description   (optionnel)
     * - duree         (optionnel)
     * - objectifs     (optionnel)
     * - notes         (optionnel)
     */
    public function ajoutExercice(ExerciceRequest $request)
    {
        try {
            // Crée l'exercice en base avec les données validées
            // validated() renvoie uniquement les champs déclarés dans les règles → sécurité mass-assignment
            Exercice::create($request->validated());
        } catch (\Exception $exception) {
            // Journalise l'erreur avec le message complet pour le débogage
            Log::error('Erreur lors de l\'ajout de l\'exercice : ' . $exception->getMessage());
            return redirect('/ajout-exercice')
                ->with('error', 'Erreur lors de l\'ajout de l\'exercice : ' . $exception->getMessage());
        }

        // Succès : redirige vers le formulaire avec un message flash
        return redirect('/ajout-exercice')
            ->with('success', 'Exercice ajouté avec succès !');
    }

    /**
     * Marque un exercice comme terminé par un sportif (endpoint API).
     *
     * Route  : POST /api/exercice-terminer
     * Entrée : JSON body avec exercice_id, programme_id, heure_debut, duree_effectuee
     * Sortie : JSON { message, success }
     *
     * Cette méthode est appelée en AJAX depuis le dashboard sportif (Alpine.js / fetch).
     * Elle met à jour les données pivot dans la table 'exercice_programme' :
     * - heure_debut    : l'heure à laquelle le sportif a commencé l'exercice
     * - duree_effectuee: la durée réelle en minutes que le sportif a passée
     *
     * updateExistingPivot() modifie une ligne existante dans la table pivot
     * sans toucher aux autres colonnes.
     */
    public function exerciceTerminer(Request $request)
    {
        // Extraction des paramètres depuis le corps de la requête HTTP
        $exercice_id     = $request->get('exercice_id');     // ID de l'exercice à marquer
        $programme_id    = $request->get('programme_id');    // ID du programme contenant l'exercice
        $heure_debut     = $request->get('heure_debut');     // Heure de début saisie par le sportif
        $duree_effectuee = $request->get('duree_effectuee'); // Durée réelle effectuée (en minutes)

        // Récupère le programme en base (retourne null si non trouvé)
        $programme = Programme::find($programme_id);

        // Met à jour la ligne dans la table pivot 'exercice_programme'
        // La méthode updateExistingPivot($clé, $données) modifie uniquement les colonnes spécifiées
        // pour la relation entre ce programme et cet exercice précis
        $programme->exercices()->updateExistingPivot($exercice_id, [
            'heure_debut'     => $heure_debut,
            'duree_effectuee' => $duree_effectuee
        ]);

        // Retourne une réponse JSON (consommée par le JavaScript côté client)
        return response()->json([
            'message' => 'mise à jour effectuée',
            'success' => 'succès',
        ]);
    }
}
