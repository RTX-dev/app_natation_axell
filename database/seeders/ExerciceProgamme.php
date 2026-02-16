<?php

namespace Database\Seeders;
use App\Models\User;
use App\Models\Exercice;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class ExerciceProgamme extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $exerciceProgrammes = Exercice::factory()->count(10)->create();
        $users = User::all();
        foreach ($exerciceProgrammes as $exerciceProgramme) {
        }
    }
}
