<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Model>
 */
class AdressesPostalesFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'numero_de_rue' => $this->faker->numberBetween(1, 400),
            'nom_de_voie' => $this->faker->streetName(),
            'code_postal' => str_pad(
                $this->faker->numberBetween(10000, 99999),
                5,
                "0",
                STR_PAD_LEFT,
            ),
            'commune' => $this->faker->word(),
            'complement_adresse' => $this->faker->optional()->secondaryAddress()

        ];
    }
}