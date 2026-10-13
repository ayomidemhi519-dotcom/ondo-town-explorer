<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Category;

class CategorySeeder extends Seeder
{
    public function run(): void
    {
        $categories = [
            [
                'name' => 'Tourist Attractions',
                'slug' => 'tourist-attractions',
                'description' => 'Places to visit and explore.',
                'is_active' => true,
            ],
            [
                'name' => 'Markets',
                'slug' => 'markets',
                'description' => 'Markets and shopping areas.',
                'is_active' => true,
            ],
            [
                'name' => 'Cultural Sites',
                'slug' => 'cultural-sites',
                'description' => 'Places related to local culture and heritage.',
                'is_active' => true,
            ],
        ];

        foreach ($categories as $category) {
            Category::firstOrCreate(
                ['slug' => $category['slug']],
                $category
            );
        }
    }
}
