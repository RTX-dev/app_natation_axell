<?php

namespace App\Http\Controllers;

use Illuminate\Support\Facades\Log;
use Illuminate\Http\Request;
use App\Models\Utilisateur;
use App\Models\Programme; // ← Ajoute cet import

class UtilisateurController extends Controller
{
    public function formUtilisateurProgramme()
    {
        // Récupère tous les programmes depuis la base de données
        $programmes = Programme::all();

        // Passe la variable $programmes à la vue
        return view('utilisateur-programme', compact('programmes'));
    }

    public function ajoutUtilisateurProgramme(Request $request)
    {
        $values = $request->all();
        $utilisateur = Utilisateur::create($values);
        try {
            Log::info('Données du formulaire : ', $values);
        } catch (\Exception $exception) {
            Log::error($exception->getMessage());
            return redirect('/utilisateur-programme')->with('error', 'Erreur lors de l\'ajout !');
        }
        return redirect('/utilisateur-programme')->with('success', 'Utilisateur ajouté au programme !');
    }
}
