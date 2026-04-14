<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\Exercice;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

/**
 * ExerciceProgamme — Seeder incomplet / en cours de développement
 *
 * Note : ce seeder semble être une ébauche non terminée.
 * La boucle foreach est vide → aucune action n'est effectuée sur les données créées.
 * La logique réelle de liaison exercice-programme est dans ProgrammeSeeder.
 *
 * Ce fichier est conservé mais n'est pas appelé depuis DatabaseSeeder.
 *
 * Ce qui était probablement prévu :
 * - Créer des exercices fictifs
 * - Les lier à des programmes existants pour des utilisateurs donnés
 * - Remplir la table exercice_programme_user (suivi de complétion)
 */
class ExerciceProgamme extends Seeder
{
    /**
     * Tentative de création de 10 exercices fictifs et de les lier aux utilisateurs.
     * La boucle foreach est vide → code non finalisé.
     */
    public function run(): void
    {
        // Crée 10 exercices en utilisant ExerciceFactory (données aléatoires)
        $exerciceProgrammes = Exercice::factory()->count(10)->create();

        // Récupère tous les utilisateurs de la base
        $users = User::all();

        // Boucle prévue pour lier les exercices aux utilisateurs
        // VIDE : la logique n'a pas été implémentée
        foreach ($exerciceProgrammes as $exerciceProgramme) {
            // TODO : lier chaque exercice à un programme et à un utilisateur
            // Exemple de ce qui était probablement prévu :
            // DB::table('exercice_programme_user')->insert([...])
        }
    }
}
