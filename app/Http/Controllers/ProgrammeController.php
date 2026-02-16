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
        $exercices = Exercice::all();
        return view('ajout-programme-modern', compact('exercices'));
    }

    public function ajoutProgramme(ProgrammeRequest $request)
    {
        $values = $request->all();

        Log::info('Données reçues pour insertion : ', $values);
        try {
            //affciher le resultat de la création
            $programme = Programme::create($values);
            $exercice = $request->only('exercices');
            $programme->exercices()->attach($exercice['exercices'], ['duree' => 7]);
        } catch (\Exception $exception) {
            Log::error($exception->getMessage());
            return redirect('/ajout-programme')->with('error', 'Erreur lors de l\'ajout !');
        }
        return redirect('/ajout-programme')->with('success', 'Programme ajouté !');
    }

    public function formModifierProgramme(int $id)
    {
        $programme = Programme::with('exercices')->findOrFail($id);
        $exercices = Exercice::all();
        return view('ajout-programme-modern', compact('programme', 'exercices'));
    }
    public function ModifierProgramme(ProgrammeRequest $request)
    {
        $values = $request->all();
        Log::info('Données reçues pour modification : ', $values);

        try {
            $programme = Programme::find($values['programme_id']);

            if ($programme) {
                $programme->update($values);

                // Préparer les données pour sync avec duree
                $exercicesAvecDuree = [];
                foreach ($request->exercices as $exerciceId) {
                    $exercicesAvecDuree[$exerciceId] = ['duree' => 7];
                }

                // Synchroniser avec les données pivot
                $programme->exercices()->sync($exercicesAvecDuree);
            } else {
                return redirect('/ajout-programme')->with('error', 'Programme non trouvé !');
            }
        } catch (\Exception $exception) {
            Log::error($exception->getMessage());
            return redirect('/ajout-programme')->with('error', 'Erreur lors de la modification !');
        }

        return redirect('/ajout-programme')->with('success', 'Programme modifié !');
    }
}
