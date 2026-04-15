<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\Role;
use Illuminate\Database\Seeder;

/**
 * DatabaseSeeder — Seeder principal (point d'entrée)
 *
 * Orchestre l'ordre d'exécution de tous les seeders de l'application.
 * Appelé par la commande : php artisan db:seed
 * (qui exécute automatiquement DatabaseSeeder::run())
 *
 * ORDRE IMPORTANT : les seeders doivent être appelés dans le bon ordre
 * à cause des contraintes de clés étrangères (FK) :
 *
 * 1. RoleSeeder    → crée les rôles (Coach, Sportif)
 *                    DOIT être en premier car UserSeeder a besoin des IDs de rôles
 * 2. AdresseSeeder → crée 50 adresses fictives
 * 3. ExerciceSeeder → crée les exercices de natation réels
 * 4. UserSeeder    → crée les utilisateurs (dépend des rôles)
 * 5. ProgrammeSeeder → crée les programmes et les lie aux exercices
 *
 * Après les seeders, crée un compte administrateur fixe pour les démonstrations.
 * firstOrCreate() évite les doublons si on relance le seeder.
 */
class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // Étape 1 : Crée les 2 rôles (Coach, Sportif) — prérequis pour tout le reste
        $this->call(RoleSeeder::class);

        // Étape 2 : Crée 50 adresses fictives via AdresseFactory
        $this->call(AdresseSeeder::class);

        // Étape 3 : Crée les exercices de natation avec des données réelles
        $this->call(ExerciceSeeder::class);

        // Étape 4 : Crée les utilisateurs (coaches et sportifs) via UserFactory
        // Dépend de RoleSeeder (besoin des IDs de rôles)
        $this->call(UserSeeder::class);

        // Étape 5 : Crée les programmes et les associe aux exercices
        // Dépend de ExerciceSeeder (besoin des exercices existants pour les lier)
        $this->call(ProgrammeSeeder::class);

        // Crée (ou récupère s'il existe déjà) le compte coach de démonstration
        // firstOrCreate() :
        // - Cherche un user avec email = 'axel.leroy@mail.com'
        // - S'il n'existe pas → le crée avec les attributs du 2ème tableau
        // - S'il existe → retourne l'existant sans le modifier
        User::firstOrCreate(
            ['email' => 'axel.leroy@mail.com'], // Critère de recherche (clé unique)
            [
                'name'    => 'Leroy',
                'prenom'  => 'Axel',
                'password' => 'password', // Haché par le mutateur setPasswordAttribute
                'role_id' => Role::where('nom', 'Coach')->first()->id,
            ]
        );
    }
}
