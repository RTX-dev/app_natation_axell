<?php

namespace App\Http\Controllers;

use App\Http\Requests\ExerciceRequest;
use App\Models\Exercice;
use Illuminate\Support\Facades\Log;

class ExerciceController extends Controller
{
    /**
     * Affiche le formulaire d'ajout d'un exercice
     */
    public function formAjoutExercice()
    {
        return view('ajout-exercice');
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


}
