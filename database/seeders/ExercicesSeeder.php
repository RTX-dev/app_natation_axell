<?php

namespace Database\Seeders;
use App\Models\Exercices;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class ExercicesSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        \App\Models\Exercices::factory()->count(50)->create();
    }
}
