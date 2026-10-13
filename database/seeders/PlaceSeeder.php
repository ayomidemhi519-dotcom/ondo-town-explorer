<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Place;

class PlaceSeeder extends Seeder
{
    public function run(): void
    {
        $places = [
            [
                'name' => 'Ondo Cultural Centre',
                'description' => 'Explore local culture and traditions.',
                'location' => 'Ondo Town',
            ],
            [
                'name' => 'Ondo Central Market',
                'description' => 'Discover local goods and trading activities.',
                'location' => 'Ondo Town',
            ],
            [
                'name' => 'Ondo Community Centre',
                'description' => 'A place for community activities and gatherings.',
                'location' => 'Ondo Town',
            ],
        ];

        foreach ($places as $place) {
            Place::create($place);
        }
    }
}
