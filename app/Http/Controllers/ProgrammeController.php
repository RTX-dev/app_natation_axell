<?php

namespace App\Http\Controllers;
use Illuminate\Http\Request;
use App\Models\Exercice;
use App\Models\Programme;
use App\Http\Requests\ProgrammeRequest;
use Illuminate\Support\Facades\Log;


class ProgrammeController extends Controller
{
    public function formAjoutProgramme()
    {
        $exercice = Exercice::all();
        return view('ajout-programme', compact('exercice'));
    }

    public function ajoutProgramme(ProgrammeRequest $request)
    {
        $values = $request->all();

        Log::info('Données reçues pour insertion : ', $values);
        try{
            //affciher le resultat de la création
            $programme = Programme::create($values);
            $exercice = $request->only('exercice');
            $programme->exercices()->attach($exercice['exercice'], ['duree' => 7]);
        }catch(\Exception $exception){
            Log::error($exception->getMessage());
            return redirect('/ajout-programme')->with('error', 'Erreur lors de l\'ajout !');
        }
        return redirect('/ajout-programme')->with('success', 'Programme ajouté !');
    }
}


