<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB; // Facade DB pour les instructions SQL brutes
use App\Models\Role;               // Modèle Eloquent pour créer les rôles

/**
 * RoleSeeder — Crée les rôles de base de l'application
 *
 * Doit être exécuté EN PREMIER car tous les autres seeders dépendent des rôles.
 * Appelé automatiquement depuis DatabaseSeeder.
 *
 * Résultat :
 *   roles table → 2 lignes : 'Coach' (id=1) et 'Sportif' (id=2)
 *
 * Note : truncate() vide complètement la table avant de réinsérer.
 * Les instructions SET FOREIGN_KEY_CHECKS sont nécessaires pour
 * désactiver temporairement les contraintes FK lors du truncate
 * (sinon MySQL/MariaDB refuse si d'autres tables référencent 'roles').
 * Pour SQLite, ces instructions sont ignorées silencieusement.
 */
class RoleSeeder extends Seeder
{
    public function run(): void
    {
        // Désactive temporairement les vérifications de clés étrangères
        // Nécessaire pour truncate() sur une table référencée par d'autres tables
        DB::statement('SET FOREIGN_KEY_CHECKS=0;');

        // Vide complètement la table roles (TRUNCATE TABLE roles)
        // Remet aussi l'auto-increment à 1 → les IDs repartent de 1
        Role::truncate();

        // Réactive les vérifications de clés étrangères
        DB::statement('SET FOREIGN_KEY_CHECKS=1;');

        // Crée les 2 rôles de l'application
        // La contrainte UNIQUE sur 'nom' empêche les doublons si on relance sans truncate
        Role::create(['nom' => 'Coach']);   // id = 1
        Role::create(['nom' => 'Sportif']); // id = 2
    }
}
