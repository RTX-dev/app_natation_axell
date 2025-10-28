<?php

namespace Database\Seeders;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use App\Models\Role;
use Illuminate\Database\Seeder;
use App\Models\Utilisateur;

class UtilisateurSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        Utilisateur::factory()->count(20)->create([
            'role_id'=> Role::where('nom', '=', 'Coach')->first()->id
        ]);

        Utilisateur::factory()->count(20)->create([
            'role_id'=> Role::where('nom', '=', 'Sportif')->first()->id
        ]);
    }
}
