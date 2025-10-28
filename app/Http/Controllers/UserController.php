<?php

namespace App\Http\Controllers;

use Illuminate\Support\Facades\Log;
use Illuminate\Http\Request;
use App\Models\User;
use App\Models\Programme;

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
            // Tente de créer l’user
            User::create($values);

            // Journalise les données si tout se passe bien
            Log::info('Données du formulaire : ', $values);

            return redirect('/user-programme')->with('success', 'User ajouté au programme !');

        } catch (\Exception $exception) {
            // En cas d’erreur SQL ou autre
            Log::error($exception->getMessage());
            return redirect('/user-programme')->with('error', 'Erreur lors de l\'ajout !');
        }
    }
}
