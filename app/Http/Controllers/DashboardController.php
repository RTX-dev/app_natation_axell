<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function index()
    {
        // Les coachs avec leurs sportifs
        $coachs = User::with(['role', 'sportifs'])
            ->whereHas('role', function($query) {
                $query->where('nom', 'Coach');
            })
            ->get();

        // Les sportifs avec leur coach
        $sportifs = User::with(['role', 'coach'])
            ->whereHas('role', function($query) {
                $query->where('nom', 'Sportif');
            })
            ->get();

        return view('dashboard', compact('coachs', 'sportifs'));
    }
}