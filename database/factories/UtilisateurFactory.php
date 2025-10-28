<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Utilisateur>
 */
class UtilisateurFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'nom' => $this->faker->name(),
            'prenom' => $this->faker->name(),
            'email' => $this->faker->unique()->safeEmail(),
            'mot_de_passe' => $this->faker->password(), // mot de passe par défaut
            'numero_de_telephone' => str_replace([' ', '+33 (0)', '+33', '0(0)'], ['', '0', '0', '0'], $this->faker->phoneNumber()),
            'adresse_id' => \App\Models\Adresse::factory(),
            'role_id' => $this->faker->numberBetween(1, 2),
        ];
    }
}
