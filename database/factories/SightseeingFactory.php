<?php

namespace Database\Factories;

use App\Models\Sightseeing;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

class SightseeingFactory extends Factory
{
    protected $model = Sightseeing::class;

    public function definition(): array
    {
        return [
            'user_id' => \App\Models\User::factory(),

            'title' => $this->faker->randomElement([
                'Grand Canyon National Park',
                'Yellowstone National Park',
                'Niagara Falls',
                'Mount Fuji',
                'Sahara Desert Tour',
                'Amazon Rainforest Adventure',
                'Great Barrier Reef',
                'Machu Picchu',
                'Serengeti National Park',
                'Northern Lights Tour',
                'Taj Mahal',
                'Eiffel Tower',
                'Great Wall of China',
                'Victoria Falls',
                'Galapagos Islands',
            ]),

            'description' => $this->faker->paragraphs(2, true),
            'entry_fee' => $this->faker->numberBetween(0, 500),
            'duration_hours' => $this->faker->randomElement([2, 4, 6, 8, 12, 24]),
            'category' => $this->faker->randomElement(['Nature','Wildlife','Historical','Adventure','Beach','Mountain','Cultural']),
            'best_season' => $this->faker->randomElement(['Spring','Summer','Fall','Winter','All Year']),
            'location' => $this->faker->city() . ', ' . $this->faker->country(),
            'organizer_name' => $this->faker->company(),
            'contact_email' => $this->faker->safeEmail(),
        ];
    }

}
