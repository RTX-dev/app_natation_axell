<?php

namespace Database\Seeders;

use App\Models\Adresse;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

/**
 * AdresseSeeder — Génère des adresses fictives pour les tests
 *
 * Utilise AdresseFactory pour créer 50 adresses avec des données aléatoires.
 * Ces adresses sont ensuite utilisées pour être liées aux utilisateurs.
 *
 * Appelé depuis DatabaseSeeder après RoleSeeder.
 *
 * Commande pour exécuter uniquement ce seeder :
 *   php artisan db:seed --class=AdresseSeeder
 */
class AdresseSeeder extends Seeder
{
    /**
     * Crée 50 adresses fictives en base de données via la factory.
     *
     * factory()->count(50)->create() :
     * - Génère 50 instances via AdresseFactory::definition()
     * - Insère chaque instance dans la table 'adresses'
     * - Retourne une Collection des 50 adresses créées
     */
    public function run(): void
    {
        Adresse::factory()->count(50)->create();
    }
}
