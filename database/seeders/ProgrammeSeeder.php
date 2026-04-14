<?php

namespace Database\Seeders;

use App\Models\Programme; // Modèle pour créer les programmes
use App\Models\Exercice;  // Modèle pour récupérer les exercices existants
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB; // Facade DB pour les insertions directes et les FK checks

/**
 * ProgrammeSeeder — Crée les programmes d'entraînement et les lie aux exercices
 *
 * Crée 5 programmes réalistes de natation avec leurs exercices associés.
 * Dépend de ExerciceSeeder (les exercices doivent exister pour être liés).
 *
 * Chaque programme contient :
 * - Un titre descriptif
 * - Des dates de début et fin
 * - Une liste d'exercices avec un ordre et une durée proposée
 *
 * Les exercices sont liés via la table pivot 'exercice_programme'
 * avec insertion directe via DB::table() (plus performant que Eloquent attach() ici).
 *
 * Programmes créés :
 * 1. Programme débutant — initiation nage        (avril 2026)
 * 2. Programme endurance — fond de saison        (mai-juin 2026)
 * 3. Programme technique — perfectionnement      (mai 2026)
 * 4. Programme vitesse — préparation compétition (juin 2026)
 * 5. Programme complet — toutes nages            (juillet-août 2026)
 */
class ProgrammeSeeder extends Seeder
{
    public function run(): void
    {
        // Désactive les FK pour vider les tables liées sans erreur
        DB::statement('SET FOREIGN_KEY_CHECKS=0;');

        // Vide la table pivot exercice_programme avant de recréer les associations
        // Important : vider AVANT les programmes pour éviter les orphelins
        DB::table('exercice_programme')->truncate();

        // Vide la table programmes et remet l'auto-increment à 1
        Programme::truncate();

        // Réactive les FK
        DB::statement('SET FOREIGN_KEY_CHECKS=1;');

        // Définition des programmes avec leurs exercices imbriqués
        // Chaque programme est un tableau associatif avec la clé 'exercices'
        // qui contient la liste des exercices à lier avec leur ordre et durée proposée
        $programmes = [
            [
                'titre'      => 'Programme débutant — initiation nage',
                'date_debut' => '2026-04-01',
                'date_fin'   => '2026-04-30',
                'exercices'  => [
                    ['nom' => 'Brasse jambes',        'ordre' => 1, 'duree_proposee' => 15],
                    ['nom' => 'Dos crawlé technique', 'ordre' => 2, 'duree_proposee' => 20],
                    ['nom' => 'Crawl endurance',      'ordre' => 3, 'duree_proposee' => 30],
                ],
            ],
            [
                'titre'      => 'Programme endurance — fond de saison',
                'date_debut' => '2026-05-01',
                'date_fin'   => '2026-06-30',
                'exercices'  => [
                    ['nom' => 'Crawl endurance',       'ordre' => 1, 'duree_proposee' => 30],
                    ['nom' => 'Nage complète 4 nages', 'ordre' => 2, 'duree_proposee' => 40],
                    ['nom' => 'Dos fractionné',        'ordre' => 3, 'duree_proposee' => 20],
                    ['nom' => 'Crawl fractionné',      'ordre' => 4, 'duree_proposee' => 25],
                ],
            ],
            [
                'titre'      => 'Programme technique — perfectionnement',
                'date_debut' => '2026-05-01',
                'date_fin'   => '2026-05-31',
                'exercices'  => [
                    ['nom' => 'Travail de virage culbute', 'ordre' => 1, 'duree_proposee' => 15],
                    ['nom' => 'Dos crawlé technique',      'ordre' => 2, 'duree_proposee' => 20],
                    ['nom' => 'Brasse jambes',             'ordre' => 3, 'duree_proposee' => 15],
                    ['nom' => 'Nage complète 4 nages',     'ordre' => 4, 'duree_proposee' => 40],
                ],
            ],
            [
                'titre'      => 'Programme vitesse — préparation compétition',
                'date_debut' => '2026-06-01',
                'date_fin'   => '2026-06-21',
                'exercices'  => [
                    ['nom' => 'Sprints papillon', 'ordre' => 1, 'duree_proposee' => 20],
                    ['nom' => 'Crawl fractionné', 'ordre' => 2, 'duree_proposee' => 25],
                    ['nom' => 'Dos fractionné',   'ordre' => 3, 'duree_proposee' => 20],
                ],
            ],
            [
                'titre'      => 'Programme complet — toutes nages',
                'date_debut' => '2026-07-01',
                'date_fin'   => '2026-08-31',
                'exercices'  => [
                    ['nom' => 'Crawl endurance',           'ordre' => 1, 'duree_proposee' => 30],
                    ['nom' => 'Dos crawlé technique',      'ordre' => 2, 'duree_proposee' => 20],
                    ['nom' => 'Brasse jambes',             'ordre' => 3, 'duree_proposee' => 15],
                    ['nom' => 'Sprints papillon',          'ordre' => 4, 'duree_proposee' => 20],
                    ['nom' => 'Travail de virage culbute', 'ordre' => 5, 'duree_proposee' => 15],
                    ['nom' => 'Nage complète 4 nages',     'ordre' => 6, 'duree_proposee' => 40],
                ],
            ],
        ];

        // Itère sur chaque programme pour le créer et lier ses exercices
        foreach ($programmes as $data) {
            // Étape 1 : Crée le programme en base (INSERT INTO programmes ...)
            $programme = Programme::create([
                'titre'      => $data['titre'],
                'date_debut' => $data['date_debut'],
                'date_fin'   => $data['date_fin'],
            ]);

            // Étape 2 : Lie chaque exercice au programme via la table pivot
            foreach ($data['exercices'] as $exoData) {
                // Cherche l'exercice par son nom exact (doit correspondre à ExerciceSeeder)
                $exercice = Exercice::where('nom_exercice', $exoData['nom'])->first();

                // Si l'exercice existe (sécurité : évite une erreur si le nom ne correspond pas)
                if ($exercice) {
                    // Insertion directe dans la table pivot exercice_programme
                    // DB::table() = Query Builder (plus rapide que Eloquent pour des insertions simples)
                    // Pas de modèle ExerciceProgramme utilisé ici → on écrit directement en SQL via le builder
                    DB::table('exercice_programme')->insert([
                        'programme_id'   => $programme->id,  // ID du programme fraîchement créé
                        'exercice_id'    => $exercice->id,   // ID de l'exercice trouvé
                        'ordre'          => $exoData['ordre'],          // Position dans le programme
                        'duree_proposee' => $exoData['duree_proposee'], // Durée suggérée en minutes
                        'created_at'     => now(), // Timestamps manuels car pas de modèle Eloquent
                        'updated_at'     => now(),
                    ]);
                }
            }
        }
    }
}
