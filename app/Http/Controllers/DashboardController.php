<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class DashboardController extends Controller
{
    // Dashboard admin existant
    public function index()
    {
        $coachs = User::whereHas('role', function($query) {
            $query->where('nom', 'Coach');
        })->with('sportifs')->get();

        $sportifs = User::whereHas('role', function($query) {
            $query->where('nom', 'Sportif');
        })->with('coach')->get();

        return view('dashboard', compact('coachs', 'sportifs'));
    }

    // ← AJOUTER CETTE MÉTHODE
    // Dashboard sportif
    public function dashboardSportif()
    {
        $user = Auth::user();

        // Récupère le sportif avec son coach et ses programmes (avec les exercices)
        $sportif = User::with([
            'coach',
            'programmes.exercices' // Charge les programmes ET leurs exercices
        ])->findOrFail($user->id);

        return view('dashboard-sportif', compact('sportif'));
    }
}
