<?php

namespace Database\Seeders;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use App\Models\Role;
use Illuminate\Database\Seeder;
use App\Models\User;

class UserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        User::factory()->count(2)->create([
            'role_id'=> Role::where('nom', 'Coach')->first()->id
        ]);

        User::factory()->count(2)->create([
            'role_id'=> Role::where('nom', '=', 'Sportif')->first()->id
        ]);

        //crée 20 sportifs associer a un même coatch
        $coatch = User::factory()->create(['role_id'=> Role::where('nom', 'Coach')->first()->id]);
        User::factory()->count(10)->create([
            'role_id'=> Role::where('nom', 'Sportif')->first()->id,
            'coatch_id' => $coatch->id
        ])
        ;
    }

}
