<?php

namespace App\Http\Controllers;
use App\Http\Requests\ExerciceRequest;
use App\Models\Exercices;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;

class ExerciceController extends Controller
{
    public function formAjoutExercice()
    {
        return view('ajout-exercice');
    }
    public function ajoutExercice(ExerciceRequest $request)
    {
        $values = $request->all();
        
        try{
            Exercices::create($values);
        }catch(\Exception $exception){
            Log::error($exception->getMessage());
            return redirect('/ajout-exercice')->with('error', 'Erreur lors de l\'ajout !');
        }
        return redirect('/ajout-exercice')->with('success', 'Exercice ajouté !');
    }

}

