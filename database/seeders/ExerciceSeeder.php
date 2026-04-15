<?php

namespace Database\Seeders;
use App\Models\Exercice;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class ExerciceSeeder extends Seeder
{
    public function run(): void
    {
        DB::statement('SET FOREIGN_KEY_CHECKS=0;');
        Exercice::truncate();
        DB::statement('SET FOREIGN_KEY_CHECKS=1;');

        $exercices = [
            [
                'nom_exercice' => 'Gainage planche',
                'type_exercice' => 'renforcement',
                'description' => '4x45s de gainage en planche, 30s de récupération entre chaque série.',
            ],
            [
                'nom_exercice' => 'Squat sauté',
                'type_exercice' => 'puissance',
                'description' => '4x10 squats sautés, focus sur la détente et la réception souple.',
            ],
            [
                'nom_exercice' => 'Fentes marchées',
                'type_exercice' => 'renforcement',
                'description' => '3x20 fentes marchées avec gainage du tronc, tempo lent.',
            ],
            [
                'nom_exercice' => 'Pompes',
                'type_exercice' => 'renforcement',
                'description' => '4x15 pompes classiques, focus sur l\'alignement corps-tête-talons.',
            ],
            [
                'nom_exercice' => 'Gainage latéral',
                'type_exercice' => 'renforcement',
                'description' => '3x30s de gainage latéral de chaque côté, bassin bien soulevé.',
            ],
            [
                'nom_exercice' => 'Burpees',
                'type_exercice' => 'fractionné',
                'description' => '5x10 burpees à allure maximale, 1min de récupération entre les séries.',
            ],
            [
                'nom_exercice' => 'Étirements épaules et dos',
                'type_exercice' => 'souplesse',
                'description' => 'Étirements dynamiques des épaules, pectoraux et dorsaux, 10min.',
            ],
            [
                'nom_exercice' => 'Corde à sauter',
                'type_exercice' => 'endurance',
                'description' => '3x3min de saut à la corde à rythme modéré, 1min de récup.',
            ],
        ];

        foreach ($exercices as $exercice) {
            Exercice::create($exercice);
        }
    }
}
