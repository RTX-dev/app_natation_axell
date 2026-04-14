<?php

namespace App\Http\Controllers;

use Illuminate\Support\Facades\DB;
use Illuminate\Http\Request;
use App\Models\User; // Modèle Eloquent pour la table 'users'

/**
 * WelcomeController
 *
 * Gère l'affichage de la page d'accueil publique de l'application.
 *
 * Route associée : GET /
 * Vue            : resources/views/welcome-modern.blade.php
 *
 * Cette page est accessible sans authentification (pas de middleware 'auth').
 */
class WelcomeController extends Controller
{
    /**
     * Affiche la page d'accueil avec la liste de tous les utilisateurs.
     *
     * User::all() exécute : SELECT * FROM users
     * Les données sont passées à la vue sous la clé 'User'.
     *
     * Note : en production, il faudrait filtrer les données sensibles
     * et ne pas exposer tous les utilisateurs sur la page publique.
     */
    function index()
    {
        // Récupère tous les utilisateurs de la base de données
        $user = User::all();

        // Passe les utilisateurs à la vue sous la variable $User
        return view('welcome-modern', ["User" => $user]);
    }
}
