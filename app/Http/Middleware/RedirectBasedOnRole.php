<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Response;

class RedirectBasedOnRole
{
    public function handle(Request $request, Closure $next): Response
    {
        if (!Auth::check()) {
            return $next($request);
        }

        $user = Auth::user();
        $userRole = $user->role->nom ?? null;

        // Si un sportif essaie d'accéder au dashboard admin
        if ($request->is('dashboard') && $userRole === 'Sportif') {
            return redirect()->route('dashboard.sportif');
        }

        // Si un coach essaie d'accéder au dashboard sportif
        if ($request->is('dashboard-sportif') && $userRole === 'Coach') {
            return redirect()->route('dashboard');
        }

        return $next($request);
    }
}