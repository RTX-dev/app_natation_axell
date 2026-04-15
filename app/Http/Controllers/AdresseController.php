<?php

namespace App\Http\Controllers;

use App\Http\Requests\AdresseRequest; // Form Request : valide les données du formulaire avant d'entrer dans le controller
use App\Models\Adresse;               // Modèle Eloquent lié à la table 'adresses'
use Illuminate\Support\Facades\Log;   // Facade Log : permet d'écrire dans les fichiers de log Laravel

/**
 * AdresseController
 *
 * Gère les actions liées aux adresses :
 * - Afficher le formulaire de création
 * - Enregistrer une nouvelle adresse en base de données
 *
 * Ce controller est simple : il n'y a pas d'API externe ici,
 * la géolocalisation est gérée dans UserController lors de la création d'un utilisateur.
 */
class AdresseController extends Controller
{
    /**
     * Affiche le formulaire d'ajout d'une adresse.
     *
     * Route : GET /ajout-adresse
     * Vue   : resources/views/ajout-adresse.blade.php
     */
    public function formAjoutAdresse()
    {
        // Retourne simplement la vue du formulaire, sans données à passer
        return view('ajout-adresse');
    }

    /**
     * Enregistre une nouvelle adresse en base de données.
     *
     * Route  : POST /ajout-adresse
     * Entrée : AdresseRequest — les données sont déjà validées par la Form Request
     *          avant même d'arriver dans cette méthode.
     *
     * La méthode validated() retourne uniquement les champs déclarés
     * dans AdresseRequest::rules(), protégeant contre le mass-assignment.
     */
    public function ajoutAdresse(AdresseRequest $request)
    {
        try {
            // Eloquent crée un nouvel enregistrement avec les champs validés
            // Equivalent SQL : INSERT INTO adresses (...) VALUES (...)
            Adresse::create($request->validated());

            // Redirige vers le formulaire avec un message flash de succès
            // Le message est affiché dans la vue via session('success')
            return redirect()->route('adresses.create')
                ->with('success', 'Adresse ajoutée avec succès !');

        } catch(\Exception $exception) {
            // En cas d'erreur (ex: contrainte BDD, connexion), on log l'erreur
            // et on redirige avec le message d'erreur + les anciennes valeurs du formulaire
            Log::error($exception->getMessage());

            return redirect()->route('adresses.create')
                ->with('error', 'Erreur lors de l\'ajout de l\'adresse !')
                ->withInput(); // withInput() repopule le formulaire avec les valeurs saisies
        }
    }
}
