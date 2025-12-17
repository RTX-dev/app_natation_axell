<?php

namespace Database\Seeders;

use App\Models\Programme;
use App\Models\Exercice;
use App\Models\User;
use App\Models\Role;
use Illuminate\Database\Seeder;

class ProgrammeSeeder extends Seeder
{
    public function run(): void
    {

        Programme::factory()->count(5)->create();

        // Créer 5 programmes
        $programmes = Programme::factory()->count(5)->create();

        // Récupérer tous les exercices
        $exercices = Exercice::all();

        // Pour chaque programme, assigner 3 à 8 exercices aléatoires
        foreach ($programmes as $programme) {
            $exercicesAleatoires = $exercices->random(rand(3, 8));

            foreach ($exercicesAleatoires as $exercice) {
                $programme->exercices()->attach($exercice->id, [
                    'ordre' => rand(1, 50), // Ordre aléatoire entre 1 et 100 exercices
                    'duree_proposee' => rand(10, 60) // Durée entre 10 et 60 minutes
                ]);
            }
        }

        // Récupérer tous les sportifs
        $sportifs = User::whereHas('role', function($query) {
            $query->where('nom', 'Sportif');
        })->get();

        // Assigner 1 à 3 programmes aléatoires à chaque sportif
        foreach ($sportifs as $sportif) {
            $programmesAleatoires = $programmes->random(rand(1, 3));
            $sportif->programmes()->attach($programmesAleatoires->pluck('id'));
        }
    }
}