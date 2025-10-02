<?php

namespace Database\Seeders;
use App\Models\AdressesPostales;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class AdresseSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        AdressesPostales::factory()->count(50)->create();
    }
}
