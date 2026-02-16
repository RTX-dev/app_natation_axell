<?php

namespace App\Http\Controllers;

use App\Http\Requests\ExerciceRequest;
use App\Models\Exercice;
use App\Models\Programme;
use Illuminate\Support\Facades\Log;
use Symfony\Component\HttpFoundation\Request;

class ExerciceController extends Controller
{
    /**
     * Affiche le formulaire d'ajout d'un exercice
     */
    public function formAjoutExercice()
    {
        return view('ajout-exercice-modern');
    }
    /**
     * Enregistre un nouvel exercice en base de données
     */
    public function ajoutExercice(ExerciceRequest $request)
    {
        try {
            Exercice::create($request->validated());
        } catch (\Exception $exception) {
            Log::error('Erreur lors de l\'ajout de l\'exercice : ' . $exception->getMessage());
            return redirect('/ajout-exercice')
                ->with('error', 'Erreur lors de l\'ajout de l\'exercice : ' . $exception->getMessage());
        }
        return redirect('/ajout-exercice')
            ->with('success', 'Exercice ajouté avec succès !');
    }

    //id exercice, durée effectuee,, heure debut, id programme
    public function exerciceTerminer(Request $request)
    {
        $exercice_id = $request->get('exercice_id');
        $programme_id = $request->get('programme_id');
        $heure_debut = $request->get('heure_debut');
        $duree_effectuee = $request->get('duree_effectuee');

        $programme = Programme::find($programme_id);
        $programme->exercices()->updateExistingPivot($exercice_id, [
            'heure_debut' => $heure_debut,
            'duree_effectuee' => $duree_effectuee
        ]);
        return response()->json([
            'message' => 'mise à jour effectuée',
            'success' => 'succès',
        ]);
    }
}
