<?php

namespace Database\Seeders;

use App\Models\Category;
use Illuminate\Database\Seeder;

class CategorySeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $categories = [
            [
                'name' => 'Historical Sites',
                'slug' => 'historical-sites',
                'description' => 'Ancient monuments, museums, and historical landmarks in Morocco',
                'icon' => 'landmark',
            ],
            [
                'name' => 'Beaches',
                'slug' => 'beaches',
                'description' => 'Beautiful beaches along the Atlantic and Mediterranean coasts',
                'icon' => 'umbrella-beach',
            ],
            [
                'name' => 'Mountains',
                'slug' => 'mountains',
                'description' => 'Atlas Mountains and Rif mountains hiking and adventure',
                'icon' => 'mountain',
            ],
            [
                'name' => 'Deserts',
                'slug' => 'deserts',
                'description' => 'Sahara desert experiences and Erg Chebbi adventures',
                'icon' => 'sun',
            ],
            [
                'name' => 'Cities',
                'slug' => 'cities',
                'description' => 'Vibrant Moroccan cities and urban experiences',
                'icon' => 'city',
            ],
            [
                'name' => 'Nature Parks',
                'slug' => 'nature-parks',
                'description' => 'National parks and protected natural areas',
                'icon' => 'tree',
            ],
        ];

        foreach ($categories as $category) {
            Category::create($category);
        }
    }
}
