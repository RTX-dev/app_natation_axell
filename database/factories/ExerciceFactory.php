<?php

namespace Database\Factories;

use App\Models\Exercice;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * ExerciceFactory — Factory pour le modèle Exercice
 *
 * Génère des exercices de natation fictifs pour les tests et les seeders.
 * Les types d'exercices correspondent aux disciplines réelles de la natation.
 *
 * Utilisation dans un seeder :
 *   Exercice::factory()->count(10)->create();  → crée 10 exercices en base
 *   Exercice::factory()->make();               → crée un objet sans sauvegarder
 */
class ExerciceFactory extends Factory
{
    /**
     * Lie cette factory au modèle Exercice.
     * Laravel sait ainsi dans quelle table insérer les données.
     */
    protected $model = Exercice::class;

    /**
     * Définit les valeurs par défaut générées pour chaque exercice.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        // Liste des types d'exercices de natation disponibles dans l'application
        // Cette liste correspond aux vraies disciplines et types d'entraînement
        $types = [
            'crawl-technique',    // Travail de la technique de crawl
            'dos-technique',      // Travail de la technique de dos crawlé
            'brasse-technique',   // Travail de la technique de brasse
            'papillon-technique', // Travail de la technique de papillon
            'virages',            // Entraînement aux virages culbute
            'departs',            // Travail des départs plongeon
            'endurance',          // Séances longues à faible intensité
            'sprint',             // Courtes distances à intensité maximale
            'muscu-sec',          // Musculation hors de l'eau
            'natation-jambes'     // Travail spécifique des jambes (avec planche)
        ];

        return [
            // Génère un nom d'exercice de 3 mots (ex: "exercice natation rapide")
            // true = retourne une string au lieu d'un tableau
            'nom_exercice'  => $this->faker->words(3, true),

            // Description courte de 10 mots (ex: "Lorem ipsum dolor sit amet...")
            'description'   => $this->faker->sentence(10),

            // Type aléatoire parmi la liste définie ci-dessus
            'type_exercice' => $this->faker->randomElement($types),

            // Durée entre 10 et 60 minutes
            'duree'         => $this->faker->numberBetween(10, 60),

            // Objectif pédagogique de l'exercice (phrase courte)
            'objectifs'     => $this->faker->sentence(),

            // Notes optionnelles (null environ 50% du temps grâce à optional())
            'notes'         => $this->faker->optional()->sentence(),
        ];
    }
}
