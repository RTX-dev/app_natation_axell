<?php

namespace Database\Seeders;
use App\Models\Exercice;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class ExerciceSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        \App\Models\Exercice::factory()->count(20)->create();
    }
}
