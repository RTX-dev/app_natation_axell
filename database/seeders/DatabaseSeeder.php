<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\Role;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $this->call(RoleSeeder::class);
        $this->call(AdresseSeeder::class);
        $this->call(ExerciceSeeder::class);
        $this->call(UserSeeder::class);
        $this->call(ProgrammeSeeder::class);

        // Compte admin fixe
        User::firstOrCreate(
            ['email' => 'axel.leroy@mail.com'],
            [
                'name'    => 'Leroy',
                'prenom'  => 'Axel',
                'password' => 'password',
                'role_id' => Role::where('nom', 'Coach')->first()->id,
            ]
        );
    }
}