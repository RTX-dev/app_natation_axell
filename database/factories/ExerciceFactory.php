<?php

namespace Database\Factories;
use App\Models\Exercice;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Model>
 */
class ExerciceFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'nom_exercice' => $this->faker->unique()->word(),
            'description' => $this->faker->text(),
        ];
    }
}
