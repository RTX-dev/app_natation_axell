<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

/**
 * JavascriptController
 *
 * Controller utilitaire pour des pages/endpoints liés à des démonstrations
 * ou exercices JavaScript dans l'application.
 *
 * Route associée : GET /exo
 */
class JavascriptController extends Controller
{
    /**
     * Affiche la page d'exercice JavaScript.
     *
     * Route : GET /exo
     * Vue   : resources/views/exo.blade.php
     *
     * Cette page est utilisée pour des démonstrations ou tests
     * de fonctionnalités JavaScript dans le contexte du projet.
     */
    public function javascriptPage()
    {
        return view('exo');
    }
}
