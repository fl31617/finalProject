<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class RandomUserSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed random users using factory.
     */
    public function run(): void
    {
        // Create 10 random users
        User::factory(10)->create();
    }
}
