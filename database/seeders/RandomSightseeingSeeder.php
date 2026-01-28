<?php

namespace Database\Seeders;

use App\Models\Sightseeing;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class RandomSightseeingSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed random sightseeing listings using factory.
     */
    public function run(): void
    {
        // Create 20 random sightseeing listings
        Sightseeing::factory(20)->create();
    }
}
