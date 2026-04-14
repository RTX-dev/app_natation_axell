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
                'nom_exercice'  => 'Crawl endurance',
                'type_exercice' => 'endurance',
                'description'   => '400m crawl à allure modérée, focus sur la respiration bilatérale.',
            ],
            [
                'nom_exercice'  => 'Dos crawlé technique',
                'type_exercice' => 'technique',
                'description'   => '8x25m dos crawlé avec planche entre les jambes, focus sur la rotation des épaules.',
            ],
            [
                'nom_exercice'  => 'Brasse jambes',
                'type_exercice' => 'technique',
                'description'   => '6x50m jambes brasse avec planche, tempo lent.',
            ],
            [
                'nom_exercice'  => 'Sprints papillon',
                'type_exercice' => 'vitesse',
                'description'   => '10x25m papillon à fond, 1min récup entre chaque.',
            ],
            [
                'nom_exercice'  => 'Crawl fractionné',
                'type_exercice' => 'fractionné',
                'description'   => '5x100m crawl avec 30s de récupération, allure 80%.',
            ],
            [
                'nom_exercice'  => 'Nage complète 4 nages',
                'type_exercice' => 'endurance',
                'description'   => '400m 4 nages (100m par nage) à allure confortable.',
            ],
            [
                'nom_exercice'  => 'Travail de virage culbute',
                'type_exercice' => 'technique',
                'description'   => '20 répétitions de virages culbute, départ depuis le milieu du bassin.',
            ],
            [
                'nom_exercice'  => 'Dos fractionné',
                'type_exercice' => 'fractionné',
                'description'   => '8x50m dos à 85%, récup 20s.',
            ],
        ];

        // Insère chaque exercice un par un via Eloquent
        // Eloquent utilise le $fillable du modèle pour sécuriser l'insertion
        foreach ($exercices as $exercice) {
            Exercice::create($exercice);
        }
    }
}
