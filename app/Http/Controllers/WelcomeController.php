<?php

namespace App\Http\Controllers;
use Illuminate\Support\Facades\DB;
use Illuminate\Http\Request;
use App\Models\test;
use App\Models\Utilisateurs;

class WelcomeController extends Controller
{
    function index()
    {
        // Récupère TOUS les utilisateurs
        $utilisateurs = Utilisateurs::all();

        return view('Welcome', ["Utilisateurs" => $utilisateurs]);
    }
}