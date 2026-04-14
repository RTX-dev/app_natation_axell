<?php

namespace Database\Factories;

use App\Models\Programme;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * ProgrammeFactory — Factory pour le modèle Programme
 *
 * Génère des programmes d'entraînement fictifs pour les tests et les seeders.
 * Cette factory génère uniquement les données de base du programme (titre et dates).
 * Les associations avec les exercices doivent être faites séparément dans les seeders.
 *
 * Utilisation dans un seeder :
 *   Programme::factory()->count(5)->create(); → crée 5 programmes en base
 *   Programme::factory()->make();             → crée un objet sans sauvegarder
 */
class ProgrammeFactory extends Factory
{
    /**
     * Lie cette factory au modèle Programme.
     */
    protected $model = Programme::class;

    /**
     * Définit les valeurs par défaut générées pour chaque programme.
     *
     * Note : les dates générées sont aléatoires et peuvent ne pas être cohérentes
     * (date_fin pourrait être avant date_debut). Pour des tests de production,
     * il faudrait s'assurer que date_fin > date_debut.
     *
     * @return array<string, mixed>
     */
    public function definition()
    {
        return [
            // Titre de programme fictif (un seul mot aléatoire — peu réaliste mais suffisant pour les tests)
            'titre'      => $this->faker->word(),

            // Date aléatoire au format 'YYYY-MM-DD'
            'date_debut' => $this->faker->date(),

            // Date aléatoire (peut être avant date_debut — à améliorer si nécessaire)
            'date_fin'   => $this->faker->date(),
        ];
    }
}
