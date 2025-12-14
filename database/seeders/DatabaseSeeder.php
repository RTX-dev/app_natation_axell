<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $this->call(RoleSeeder::class);
        $this->call(AdresseSeeder::class);
        $this->call(ExerciceSeeder::class);
        $this->call(UserSeeder::class);
        $this->call(ProgrammeSeeder::class);  // ← AJOUTER À LA FIN
    }
}