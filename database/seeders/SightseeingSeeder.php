<?php

namespace Database\Seeders;

use App\Models\Sightseeing;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class SightseeingSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the sightseeing listings from data file.
     */
    public function run(): void
    {
        $sightseeings = require database_path('seeders/data/sightseeing_listings.php');

        foreach ($sightseeings as $sightseeing) {
            // Convert entry_fee from boolean to integer (true = 1, false = 0)
            $sightseeing['entry_fee'] = $sightseeing['entry_fee'] ? 1 : 0;
            
            // Only create if it doesn't already exist (check by title and location)
            Sightseeing::firstOrCreate(
                [
                    'title' => $sightseeing['title'],
                    'location' => $sightseeing['location'],
                ],
                $sightseeing
            );
        }
    }
}
