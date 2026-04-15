<?php

namespace App\Http\Controllers;

/**
 * Controller (classe de base)
 *
 * Tous les controllers de l'application héritent de cette classe.
 * Elle est abstraite : on ne peut pas l'instancier directement.
 *
 * Dans Laravel, cette classe peut être utilisée pour :
 * - Ajouter des méthodes communes à tous les controllers (ex: réponses JSON génériques)
 * - Déclarer des middlewares partagés via le constructeur
 * - Centraliser de la logique transverse
 *
 * Actuellement vide : Laravel 12 n'y injecte plus de traits par défaut
 * (AuthorizesRequests, ValidatesRequests étaient présents dans les versions antérieures).
 */
abstract class Controller
{
    //
}
