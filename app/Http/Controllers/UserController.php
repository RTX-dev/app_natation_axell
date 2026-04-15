<?php

namespace App\Http\Controllers;

use GuzzleHttp\Client;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Http\Request;
use App\Models\User;
use App\Models\Adresse;
use App\Models\Programme;
use App\Services\SportifService;

class UserController extends Controller
{
    protected $sportifService;

    public function __construct(SportifService $sportifService)
    {
        $this->sportifService = $sportifService;
    }

    /**
     * Afficher le formulaire de création d'utilisateur
     */
    public function formAjoutUser()
    {
        return view('ajout-user');
    }

    /**
     * Créer un nouvel utilisateur
     */
    public function ajoutUser(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'prenom' => 'required|string|max:255',
            'email' => 'required|string|email|max:255|unique:users,email',
            'numero_de_telephone' => 'nullable|string|max:20',
            'password' => 'required|string|min:8|confirmed',
            'role_id' => 'required|exists:roles,id',
            'adresse' => 'nullable|string|max:255',
            'complement_adresse' => 'nullable|string|max:39',
        ]);

        try {
            // 1. Gérer l'adresse EN PREMIER (avant de créer le user)
            $adresseId = null;

            if (!empty($validated['adresse'])) {
                $client = new \GuzzleHttp\Client();
                $response = $client->get('https://api-adresse.data.gouv.fr/search/', [
                    // ❌ Bug corrigé : urlencode() inutile, Guzzle le fait automatiquement
                    'query' => ['q' => $validated['adresse'], 'limit' => 1]
                ]);

                $data = json_decode($response->getBody()->getContents(), true);

                if (!empty($data['features'])) {
                    $props = $data['features'][0]['properties'];
                    $coords = $data['features'][0]['geometry']['coordinates'];

                    if (!$this->addressExiste($props)) {
                        $adresse = Adresse::create([
                            'numero_rue' => $props['housenumber'] ?? '',
                            'nom_voie' => $props['street'] ?? $props['name'] ?? '',
                            'complement_adresse' => $validated['complement_adresse'] ?? null,
                            'code_postal' => $props['postcode'] ?? '',
                            'commune' => $props['city'] ?? '',
                            'latitude' => $coords[1],
                            'longitude' => $coords[0],
                        ]);
                    } else {
                        // ❌ Bug corrigé : si l'adresse existe déjà, on la récupère
                        $adresse = DB::table('adresses')
                            ->where('numero_rue', $props['housenumber'] ?? '')
                            ->where('nom_voie', $props['street'] ?? '')
                            ->where('commune', $props['city'] ?? '')
                            ->where('code_postal', $props['postcode'] ?? '')
                            ->first();
                    }

                    $adresseId = $adresse->id;
                }
            }

            // 2. Créer le user avec adresse_id directement
            User::create([
                'name' => $validated['name'],
                'prenom' => $validated['prenom'],
                'email' => $validated['email'],
                'numero_de_telephone' => $validated['numero_de_telephone'] ?? null,
                'password' => $validated['password'],
                'role_id' => $validated['role_id'],
                'adresse_id' => $adresseId, // ← lié directement à la création
            ]);

            Log::info('Nouvel utilisateur créé : ' . $validated['email']);

            return redirect()->route('dashboard')
                ->with('success', 'Utilisateur créé avec succès !');

        } catch (\Exception $exception) {
            Log::error('Erreur création utilisateur : ' . $exception->getMessage());
            return redirect()->back()
                ->with('error', 'Erreur lors de la création de l\'utilisateur !')
                ->withInput();
        }
    }

    /**
     * Retourne true si l'adresse existe déjà en DB
     */
    private function addressExiste(array $adresse): bool
    {
        return DB::table('adresses')
            ->where('numero_rue', $adresse['housenumber'] ?? '')
            ->where('nom_voie', $adresse['street'] ?? '')
            ->where('commune', $adresse['city'] ?? '')
            ->where('code_postal', $adresse['postcode'] ?? '')
            ->exists(); // ❌ Bug corrigé : exists() au lieu de get()->count() > 0
    }

    public function formUserProgramme()
    {
        $programmes = Programme::all();
        return view('user-programme', compact('programmes'));
    }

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
     * Afficher le formulaire pour assigner un coach à un sportif
     */
    public function formAssignerCoach($id)
    {
        $sportif = User::with('role', 'coach')->findOrFail($id);
        $coachs = User::whereHas('role', function ($query) {
            $query->where('nom', 'Coach');
        })->get();
        return view('assigner-coach', compact('sportif', 'coachs'));
    }

    /**
     * Assigner un coach à un sportif
     */
    public function assignerCoach(Request $request, $id)
    {
        $request->validate(['coach_id' => 'required|exists:users,id']);
        try {
            $this->sportifService->assignerCoach($id, $request->coach_id);
            return redirect()->route('dashboard')->with('success', 'Coach assigné avec succès !');
        } catch (\Exception $exception) {
            Log::error('Erreur assignation coach : ' . $exception->getMessage());
            return redirect()->back()->with('error', 'Erreur lors de l\'assignation du coach !');
        }
    }

    /**
     * Supprimer un sportif
     */
    public function supprimerSportif($id)
    {
        try {
            $nom = $this->sportifService->supprimerSportif($id);
            return redirect()->route('dashboard')->with('success', "Le sportif $nom a été supprimé avec succès !");
        } catch (\Exception $exception) {
            Log::error('Erreur suppression sportif : ' . $exception->getMessage());
            return redirect()->back()->with('error', 'Erreur lors de la suppression du sportif !');
        }
    }

    /**
     * Afficher le formulaire pour assigner des programmes à un sportif
     */
    public function formAssignerProgrammes($id)
    {
        $sportif = User::with('role', 'programmes')->findOrFail($id);
        $programmes = Programme::with('exercices')->get();
        $programmesAssignes = $sportif->programmes->pluck('id')->toArray();
        return view('assigner-programmes', compact('sportif', 'programmes', 'programmesAssignes'));
    }

    /**
     * Traiter le formulaire d'assignation des programmes
     */
    public function assignerProgrammes(Request $request, $id)
    {
        $request->validate([
            'programmes' => 'nullable|array',
            'programmes.*' => 'exists:programmes,id'
        ]);
        try {
            $this->sportifService->assignerProgrammes($id, $request->programmes);
            return redirect()->route('dashboard')->with('success', 'Programmes assignés avec succès !');
        } catch (\Exception $exception) {
            Log::error('Erreur assignation programmes : ' . $exception->getMessage());
            return redirect()->back()->with('error', 'Erreur lors de l\'assignation des programmes !');
        }
    }
}
