<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * AdresseFactory — Factory pour le modèle Adresse
 *
 * Génère des adresses fictives pour les tests et les seeders.
 * Utilise FakerPHP (intégré à Laravel) pour générer des données réalistes.
 *
 * Utilisation dans un seeder :
 *   Adresse::factory()->count(50)->create();  → crée 50 adresses en base
 *   Adresse::factory()->make();               → crée un objet sans sauvegarder
 *
 * @extends Factory<\App\Models\Adresse>
 */
class AdresseFactory extends Factory
{
    /**
     * Définit l'état par défaut (les valeurs générées pour chaque instance).
     *
     * @return array<string, mixed> Tableau de champs avec leurs valeurs générées
     */
    public function definition(): array
    {
        return [
            // Numéro de rue aléatoire entre 1 et 400
            'numero_rue'  => $this->faker->numberBetween(1, 400),

            // Nom de rue fictif (ex: "Rue de la Paix", "Avenue Victor Hugo")
            'nom_voie'    => $this->faker->streetName(),

            // Code postal sur 5 chiffres
            // str_pad() s'assure qu'on a toujours 5 chiffres (ex: "01234" au lieu de "1234")
            // STR_PAD_LEFT → complète à gauche avec des zéros
            'code_postal' => str_pad(
                $this->faker->numberBetween(10000, 99999), // Génère un nombre entre 10000 et 99999
                5,                                          // Longueur cible : 5 caractères
                "0",                                        // Caractère de remplissage
                STR_PAD_LEFT,                               // Remplissage à gauche
            ),

            // Nom de commune fictif (mot aléatoire — pas forcément réaliste géographiquement)
            'commune'     => $this->faker->word(),

            // Complément d'adresse optionnel (ex: "Appt 3B", "Bât A")
            // optional() retourne null environ 50% du temps (simule un champ nullable)
            'complement_adresse' => $this->faker->optional()->secondaryAddress()
        ];
    }
}
