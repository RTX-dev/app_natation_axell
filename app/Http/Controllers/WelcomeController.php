<?php

namespace App\Http\Controllers;
use Illuminate\Support\Facades\DB;
use Illuminate\Http\Request;
use App\Models\test;
use App\Models\Utilisateur;

class WelcomeController extends Controller
{
    function index()
    {
        // Récupère TOUS les utilisateurs
        $utilisateur = Utilisateur::all();

        return view('Welcome', ["Utilisateur" => $utilisateur]);
    }
}