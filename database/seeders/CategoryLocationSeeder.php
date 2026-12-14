<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Category;
use App\Models\Location;

class CategoryLocationSeeder extends Seeder
{
    public function run(): void
    {
        $categories = [
            'Computers',
            'Laptops',
            'Printers',
            'Networking Equipment',
            'Furniture',
            'Office Equipment',
        ];

        foreach ($categories as $category) {
            Category::firstOrCreate([
                'name' => $category,
            ]);
        }

        $locations = [
            'Main Office',
            'IT Department',
            'Finance Department',
            'Meeting Room',
            'Storage Room',
        ];

        foreach ($locations as $location) {
            Location::firstOrCreate([
                'name' => $location,
            ]);
        }
    }
}