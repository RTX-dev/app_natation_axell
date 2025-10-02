<?php

namespace App\Http\Controllers;
use App\Http\Requests\AdresseRequest;
use App\Models\AdressesPostales;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;

class AdresseController extends Controller
{
    // Ajouter une nouvelle adresse
    public function formAjoutAdresse()
    {
        //affichage de la page du formulaire
        return view('ajout-addresse');
    }
    //request récupère les données du formulaire


    public function ajoutAdresse(AdresseRequest $request){
        $values = $request->all(); //renvoi tout les éléments du formulaire
        try{
            AdressesPostales::create($values);
        }catch(\Exception $exeption){
            Log::error($exeption->getMessage());
            return redirect('/ajout-addresse') -> with('error', 'Erreur lors de l\'ajout de l\'adresse !');
        }
        //redirection vers la page d'accueil
        return redirect('/ajout-addresse') -> with('success', 'Adresse ajoutée avec succès !');
    }
}