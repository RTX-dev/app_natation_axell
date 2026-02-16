<?php

namespace App\Http\Controllers;
use Illuminate\Support\Facades\DB;
use Illuminate\Http\Request;
use App\Models\test;
use App\Models\User;

class WelcomeController extends Controller
{
    function index()
    {
        // Récupère TOUS les users
        $user = User::all();

        return view('welcome-modern', ["User" => $user]);
    }
}
