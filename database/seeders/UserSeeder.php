<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use App\Models\Role;   // Modèle pour récupérer les IDs des rôles
use Illuminate\Database\Seeder;
use App\Models\User;   // Modèle Eloquent + UserFactory

/**
 * UserSeeder — Génère des utilisateurs fictifs pour les tests
 *
 * Crée un ensemble de coaches et sportifs avec des relations entre eux.
 * Dépend de RoleSeeder (les rôles 'Coach' et 'Sportif' doivent exister).
 *
 * Résultat :
 * - 2 coachs sans sportifs assignés
 * - 2 sportifs sans coach assigné
 * - 1 coach supplémentaire avec 10 sportifs qui lui sont rattachés
 *
 * Total : 3 coaches + 12 sportifs = 15 utilisateurs créés
 *
 * Appelé depuis DatabaseSeeder après RoleSeeder et AdresseSeeder.
 */
class UserSeeder extends Seeder
{
    public function run(): void
    {
        // Crée 2 coaches sans sportifs (pas de coach_id défini dans leurs profils)
        // UserFactory crée par défaut des 'Sportif', on surcharge avec role_id Coach
        User::factory()->count(2)->create([
            'role_id' => Role::where('nom', 'Coach')->first()->id
        ]);

        // Crée 2 sportifs sans coach assigné (coach_id = null par défaut dans UserFactory)
        User::factory()->count(2)->create([
            'role_id' => Role::where('nom', '=', 'Sportif')->first()->id
        ]);

        // Crée 1 coach + 10 sportifs reliés à ce coach
        // Étape 1 : crée le coach et récupère son objet (avec son id)
        $coach = User::factory()->create([
            'role_id' => Role::where('nom', 'Coach')->first()->id
        ]);

        // Étape 2 : crée 10 sportifs avec coach_id pointant vers le coach créé ci-dessus
        // Chaque sportif aura $coach->id dans sa colonne 'coach_id'
        // → Simule une équipe de 10 sportifs gérés par un seul coach
        User::factory()->count(10)->create([
            'role_id'  => Role::where('nom', 'Sportif')->first()->id,
            'coach_id' => $coach->id // Lie les sportifs au coach via la FK coach_id
        ]);
    }
}
