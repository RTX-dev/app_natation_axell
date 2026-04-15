<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;
use App\Models\Role; // Modèle Eloquent pour récupérer l'ID du rôle 'Sportif'

/**
 * UserFactory — Factory pour le modèle User
 *
 * Génère des utilisateurs fictifs pour les tests et les seeders.
 * Par défaut, crée des utilisateurs avec le rôle 'Sportif' et l'email vérifié.
 *
 * Utilisation dans les seeders :
 *   User::factory()->count(5)->create();
 *       → 5 sportifs avec données aléatoires
 *
 *   User::factory()->count(2)->create(['role_id' => Role::where('nom','Coach')->first()->id]);
 *       → 2 coachs (surcharge le role_id par défaut)
 *
 *   User::factory()->unverified()->create();
 *       → 1 sportif dont l'email n'est pas encore vérifié
 *
 * @extends Factory<\App\Models\User>
 */
class UserFactory extends Factory
{
    /**
     * Mot de passe partagé entre toutes les instances de la factory.
     * Déclaré static pour n'être généré qu'une seule fois (optimisation).
     * Non utilisé ici car le mot de passe est défini directement en string.
     */
    protected static ?string $password;

    /**
     * Définit l'état par défaut généré pour chaque utilisateur.
     *
     * Note : le mot de passe 'password' sera haché automatiquement
     * par le mutateur setPasswordAttribute() du modèle User.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'name' => $this->faker->name(),
            'prenom' => $this->faker->lastname(),
            'email_verified_at' => now(),
            'email' => $this->faker->unique()->email(),
            'password' => 'password',
            'role_id' => Role::firstOrCreate(['nom' => 'Sportif'])->id,
            'coach_id' => null,

            // Prénom fictif (ex: "Jean", "Marie")
            // Note : faker->lastname() génère un nom de famille, pas un prénom
            // C'est une légère incohérence dans le code original
            'prenom'             => $this->faker->lastname(),

            // Email vérifié avec la date actuelle (simule un compte actif et vérifié)
            'email_verified_at'  => now(),

            // Email unique aléatoire (contrainte UNIQUE sur la colonne email)
            'email'              => $this->faker->unique()->email(),

            // Mot de passe par défaut en clair — haché par le mutateur setPasswordAttribute()
            'password'           => 'password',

            // Rôle par défaut : Sportif
            // first()->id récupère l'ID de la ligne où nom = 'Sportif'
            'role_id'            => Role::where('nom', 'Sportif')->first()->id,

            // Pas de coach assigné par défaut (null)
            'coach_id'           => null,
        ];
    }

    /**
     * État : email non vérifié.
     *
     * Surcharge email_verified_at avec null pour simuler un utilisateur
     * qui ne s'est pas encore vérifié son email.
     *
     * Utilisation : User::factory()->unverified()->create();
     *
     * Laravel vérifie email_verified_at pour accéder aux routes protégées
     * par le middleware 'verified'.
     */
    public function unverified(): static
    {
        // state() retourne une nouvelle instance de la factory avec les attributs surchargés
        return $this->state(fn (array $attributes) => [
            'email_verified_at' => null, // null = email non vérifié
        ]);
    }
}
