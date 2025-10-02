<?php

namespace Database\Seeders;
use App\Models\AdressePostale;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class AdresseSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        AdressePostale::factory()->count(50)->create();
    }
}
