<?php

namespace App\Http\Controllers;

use Illuminate\Support\Facades\Log;
use Illuminate\Http\Request;
use App\Models\User;
use App\Models\Programme;
use App\Services\SportifService;

class UserController extends Controller
{
    protected $sportifService;

    public function __construct(SportifService $sportifService)
    {
        $this->sportifService = $sportifService;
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
            // Tente de créer l'user
            User::create($values);

            // Journalise les données si tout se passe bien
            Log::info('Données du formulaire : ', $values);

            return redirect('/user-programme')->with('success', 'User ajouté au programme !');

        } catch (\Exception $exception) {
            // En cas d'erreur SQL ou autre
            Log::error($exception->getMessage());
            return redirect('/user-programme')->with('error', 'Erreur lors de l\'ajout !');
        }
    }

    /**
     * Afficher le formulaire pour assigner un coach à un sportif
     */
    public function formAssignerCoach($id)
    {
        $sportif = User::with('role', 'coach')->findOrFail($id);

        // Récupérer tous les coachs disponibles
        $coachs = User::whereHas('role', function($query) {
            $query->where('nom', 'Coach');
        })->get();

        return view('assigner-coach', compact('sportif', 'coachs'));
    }

    /**
     * Assigner un coach à un sportif
     */
    public function assignerCoach(Request $request, $id)
    {
        $request->validate([
            'coach_id' => 'required|exists:users,id'
        ]);

        try {
            $this->sportifService->assignerCoach($id, $request->coach_id);

            return redirect()->route('dashboard')
                ->with('success', 'Coach assigné avec succès !');

        } catch (\Exception $exception) {
            Log::error('Erreur lors de l\'assignation du coach : ' . $exception->getMessage());
            return redirect()->back()
                ->with('error', 'Erreur lors de l\'assignation du coach !');
        }
    }

    /**
     * Supprimer un sportif
     */
    public function supprimerSportif($id)
    {
        try {
            $nom = $this->sportifService->supprimerSportif($id);

            return redirect()->route('dashboard')
                ->with('success', "Le sportif $nom a été supprimé avec succès !");

        } catch (\Exception $exception) {
            Log::error('Erreur lors de la suppression du sportif : ' . $exception->getMessage());
            return redirect()->back()
                ->with('error', 'Erreur lors de la suppression du sportif !');
        }
    }

    /**
     * Afficher le formulaire pour assigner des programmes à un sportif
     */
    public function formAssignerProgrammes($id)
    {
        // On récupère le sportif et ses programmes actuels
        $sportif = User::with('role', 'programmes')->findOrFail($id);

        // On récupère TOUS les programmes disponibles pour les afficher dans la liste
        $programmes = Programme::with('exercices')->get();

        // On crée un tableau simple des IDs des programmes que le sportif a DÉJÀ (pour pré-cocher les cases)
        $programmesAssignes = $sportif->programmes->pluck('id')->toArray();

        return view('assigner-programmes', compact('sportif', 'programmes', 'programmesAssignes'));
    }

    /**
     * Traiter le formulaire d'assignation des programmes
     */
    public function assignerProgrammes(Request $request, $id)
    {
        // 1. Validation : on vérifie que 'programmes' est un tableau d'IDs valides
        $request->validate([
            'programmes' => 'nullable|array',
            'programmes.*' => 'exists:programmes,id'
        ]);

        try {
            // 2. Appel au Service : on lui donne l'ID du sportif et la liste des programmes cochés
            $this->sportifService->assignerProgrammes($id, $request->programmes);

            // 3. Redirection avec succès
            return redirect()->route('dashboard')
                ->with('success', 'Programmes assignés avec succès !');

        } catch (\Exception $exception) {
            // 4. Gestion d'erreur
            Log::error('Erreur lors de l\'assignation des programmes : ' . $exception->getMessage());
            return redirect()->back()
                ->with('error', 'Erreur lors de l\'assignation des programmes !');
        }
    }
}
