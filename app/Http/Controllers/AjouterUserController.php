<?php

namespace App\Http\Controllers;

/**
 * AjouterUserController
 *
 * Ancien controller créé pour afficher le formulaire d'ajout d'utilisateur.
 * Il a depuis été remplacé par UserController qui gère tout le cycle CRUD des utilisateurs.
 *
 * Ce fichier est conservé mais n'est plus utilisé activement dans les routes.
 * La logique réelle d'ajout se trouve dans UserController@ajoutUser.
 */
class AjouterUserController extends Controller
{
    /**
     * Affiche le formulaire d'ajout d'un utilisateur.
     *
     * Vue : resources/views/ajout-user.blade.php
     *
     * Note : cette méthode fait la même chose que UserController@formAjoutUser.
     * Elle est conservée pour compatibilité mais la route pointe vers UserController.
     */
    public function AjouterUser()
    {
        {
            return view('ajout-user');
        }
    }
}