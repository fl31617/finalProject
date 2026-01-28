<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // Create test user (only if it doesn't exist)
        User::firstOrCreate(
            ['email' => 'test@example.com'],
            [
                'name' => 'Test User',
                'password' => bcrypt('password'),
            ]
        );

        // Seed sightseeing data from data file
        $this->call(SightseeingSeeder::class);
        
        // Optionally seed random data (uncomment if needed)
        // $this->call(RandomUserSeeder::class);
        // $this->call(RandomSightseeingSeeder::class);
    }
}
