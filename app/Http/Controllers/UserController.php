<?php

namespace App\Http\Controllers;

use Illuminate\Support\Facades\Log;
use Illuminate\Http\Request;
use App\Models\User;
use App\Models\Programme;
use App\Models\Role;

class UserController extends Controller
{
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
            $sportif = User::findOrFail($id);
            $sportif->coatch_id = $request->coach_id;
            $sportif->save();

            Log::info("Coach assigné au sportif {$sportif->id}", [
                'sportif' => $sportif->name,
                'coach_id' => $request->coach_id
            ]);

            return redirect()->route('dashboard')
                ->with('success', 'Coach assigné avec succès !');

        } catch (\Exception $exception) {
            Log::error('Erreur lors de l\'assignation du coach : ' . $exception->getMessage());
            return redirect()->back()
                ->with('error', 'Erreur lors de l\'assignation du coach !');
        }
    }
}