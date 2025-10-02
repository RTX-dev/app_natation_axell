<?php

namespace Database\Factories;
use App\Models\Exercices;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Model>
 */
class ExercicesFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'nom_programme' => $this->faker->word(),
            'nom_athlete' => $this->faker->word(),
            'duree' => $this->faker->numberBetween(1, 300),
            'date_debut' => $this->faker->date(),
            'date_fin' => $this->faker->date(),
            'type_exercice' => $this->faker->word(),
            'objectifs' => $this->faker->text(),
            'notes' => $this->faker->text(),
        ];
    }
}
