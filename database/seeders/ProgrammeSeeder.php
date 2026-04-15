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
                'titre'      => 'Programme débutant — renforcement général',
                'date_debut' => '2026-04-01',
                'date_fin'   => '2026-04-30',
                'exercices'  => [
                    ['nom' => 'Gainage planche',              'ordre' => 1, 'duree_proposee' => 10],
                    ['nom' => 'Fentes marchées',              'ordre' => 2, 'duree_proposee' => 15],
                    ['nom' => 'Étirements épaules et dos',    'ordre' => 3, 'duree_proposee' => 10],
                ],
            ],
            [
                'titre'      => 'Programme endurance — cardio hors bassin',
                'date_debut' => '2026-05-01',
                'date_fin'   => '2026-06-30',
                'exercices'  => [
                    ['nom' => 'Corde à sauter',   'ordre' => 1, 'duree_proposee' => 15],
                    ['nom' => 'Burpees',           'ordre' => 2, 'duree_proposee' => 20],
                    ['nom' => 'Fentes marchées',   'ordre' => 3, 'duree_proposee' => 15],
                    ['nom' => 'Gainage planche',   'ordre' => 4, 'duree_proposee' => 10],
                ],
            ],
            [
                'titre'      => 'Programme renforcement — gainage et posture',
                'date_debut' => '2026-05-01',
                'date_fin'   => '2026-05-31',
                'exercices'  => [
                    ['nom' => 'Gainage planche',           'ordre' => 1, 'duree_proposee' => 10],
                    ['nom' => 'Gainage latéral',           'ordre' => 2, 'duree_proposee' => 10],
                    ['nom' => 'Pompes',                    'ordre' => 3, 'duree_proposee' => 15],
                    ['nom' => 'Étirements épaules et dos', 'ordre' => 4, 'duree_proposee' => 10],
                ],
            ],
            [
                'titre'      => 'Programme puissance — préparation compétition',
                'date_debut' => '2026-06-01',
                'date_fin'   => '2026-06-21',
                'exercices'  => [
                    ['nom' => 'Squat sauté',   'ordre' => 1, 'duree_proposee' => 15],
                    ['nom' => 'Burpees',       'ordre' => 2, 'duree_proposee' => 20],
                    ['nom' => 'Pompes',        'ordre' => 3, 'duree_proposee' => 15],
                ],
            ],
            [
                'titre'      => 'Programme complet — full body',
                'date_debut' => '2026-07-01',
                'date_fin'   => '2026-08-31',
                'exercices'  => [
                    ['nom' => 'Corde à sauter',            'ordre' => 1, 'duree_proposee' => 10],
                    ['nom' => 'Squat sauté',               'ordre' => 2, 'duree_proposee' => 15],
                    ['nom' => 'Pompes',                    'ordre' => 3, 'duree_proposee' => 15],
                    ['nom' => 'Gainage planche',           'ordre' => 4, 'duree_proposee' => 10],
                    ['nom' => 'Gainage latéral',           'ordre' => 5, 'duree_proposee' => 10],
                    ['nom' => 'Étirements épaules et dos', 'ordre' => 6, 'duree_proposee' => 10],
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
