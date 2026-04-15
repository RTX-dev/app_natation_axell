<?php

namespace Database\Seeders;

use App\Models\Exercice;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB; // Facade DB pour les instructions SQL brutes

/**
 * ExerciceSeeder — Crée les exercices de natation réels de l'application
 *
 * Contrairement à ExerciceFactory (données aléatoires), ce seeder insère
 * des exercices réalistes avec de vraies descriptions de natation.
 * Ces exercices sont ensuite utilisés par ProgrammeSeeder pour composer les programmes.
 *
 * Processus :
 * 1. Vide la table 'exercices' (truncate)
 * 2. Insère 8 exercices réels de natation
 *
 * Types d'exercices présents :
 * - endurance  : longues distances à allure modérée
 * - technique  : travail sur la forme des mouvements
 * - vitesse    : sprints courts à intensité maximale
 * - fractionné : intervalles travail/récupération
 *
 * Appelé depuis DatabaseSeeder avant ProgrammeSeeder.
 */
class ExerciceSeeder extends Seeder
{
    public function run(): void
    {
        // Désactive les FK pour pouvoir vider la table sans erreur de contrainte
        // (la table exercice_programme référence exercices.id)
        DB::statement('SET FOREIGN_KEY_CHECKS=0;');

        // Vide complètement la table et remet l'auto-increment à 1
        Exercice::truncate();

        // Réactive les FK
        DB::statement('SET FOREIGN_KEY_CHECKS=1;');

        // Tableau des exercices à insérer
        // Chaque exercice a : nom, type et une description détaillée pour les sportifs
        $exercices = [
            [
                'nom_exercice' => 'Gainage planche',
                'type_exercice' => 'renforcement',
                'description' => '4x45s de gainage en planche, 30s de récupération entre chaque série.',
            ],
            [
                'nom_exercice' => 'Squat sauté',
                'type_exercice' => 'puissance',
                'description' => '4x10 squats sautés, focus sur la détente et la réception souple.',
            ],
            [
                'nom_exercice' => 'Fentes marchées',
                'type_exercice' => 'renforcement',
                'description' => '3x20 fentes marchées avec gainage du tronc, tempo lent.',
            ],
            [
                'nom_exercice' => 'Pompes',
                'type_exercice' => 'renforcement',
                'description' => '4x15 pompes classiques, focus sur l\'alignement corps-tête-talons.',
            ],
            [
                'nom_exercice' => 'Gainage latéral',
                'type_exercice' => 'renforcement',
                'description' => '3x30s de gainage latéral de chaque côté, bassin bien soulevé.',
            ],
            [
                'nom_exercice' => 'Burpees',
                'type_exercice' => 'fractionné',
                'description' => '5x10 burpees à allure maximale, 1min de récupération entre les séries.',
            ],
            [
                'nom_exercice' => 'Étirements épaules et dos',
                'type_exercice' => 'souplesse',
                'description' => 'Étirements dynamiques des épaules, pectoraux et dorsaux, 10min.',
            ],
            [
                'nom_exercice' => 'Corde à sauter',
                'type_exercice' => 'endurance',
                'description' => '3x3min de saut à la corde à rythme modéré, 1min de récup.',
            ],
        ];

        // Insère chaque exercice un par un via Eloquent
        // Eloquent utilise le $fillable du modèle pour sécuriser l'insertion
        foreach ($exercices as $exercice) {
            Exercice::create($exercice);
        }
    }
}
