<?php

namespace Database\Seeders;

use App\Models\Programme;
use App\Models\Exercice;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class ProgrammeSeeder extends Seeder
{
    public function run(): void
    {
        DB::statement('SET FOREIGN_KEY_CHECKS=0;');
        DB::table('exercice_programme')->truncate();
        Programme::truncate();
        DB::statement('SET FOREIGN_KEY_CHECKS=1;');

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
                    ['nom' => 'Sprints papillon',  'ordre' => 1, 'duree_proposee' => 20],
                    ['nom' => 'Crawl fractionné',  'ordre' => 2, 'duree_proposee' => 25],
                    ['nom' => 'Dos fractionné',    'ordre' => 3, 'duree_proposee' => 20],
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

        foreach ($programmes as $data) {
            $programme = Programme::create([
                'titre'      => $data['titre'],
                'date_debut' => $data['date_debut'],
                'date_fin'   => $data['date_fin'],
            ]);

            foreach ($data['exercices'] as $exoData) {
                $exercice = Exercice::where('nom_exercice', $exoData['nom'])->first();

                if ($exercice) {
                    DB::table('exercice_programme')->insert([
                        'programme_id'   => $programme->id,
                        'exercice_id'    => $exercice->id,
                        'ordre'          => $exoData['ordre'],
                        'duree_proposee' => $exoData['duree_proposee'],
                        'created_at'     => now(),
                        'updated_at'     => now(),
                    ]);
                }
            }
        }
    }
}
