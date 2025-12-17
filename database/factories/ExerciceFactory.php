<?php

namespace Database\Factories;

use App\Models\Exercice;
use Illuminate\Database\Eloquent\Factories\Factory;

class ExerciceFactory extends Factory
{
    protected $model = Exercice::class;

    public function definition(): array
    {
        $types = [
            'crawl-technique',
            'dos-technique',
            'brasse-technique',
            'papillon-technique',
            'virages',
            'departs',
            'endurance',
            'sprint',
            'muscu-sec',
            'natation-jambes'
        ];

        return [
            'nom_exercice' => $this->faker->words(3, true), // Ex: "exercice natation rapide"
            'description' => $this->faker->sentence(10), // Description courte
            'type_exercice' => $this->faker->randomElement($types), // Type aléatoire parmi la liste
            'duree' => $this->faker->numberBetween(10, 60), // Durée entre 10 et 60 minutes
            'objectifs' => $this->faker->sentence(), // Objectif de l'exercice
            'notes' => $this->faker->optional()->sentence(), // Notes optionnelles
        ];
    }
}