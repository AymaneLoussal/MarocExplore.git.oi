<?php

namespace Database\Seeders;

use App\Models\Category;
use App\Models\Place;
use App\Models\Region;
use Illuminate\Database\Seeder;

class PlaceSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $places = [
            // Marrakech-Safi places
            [
                'name' => 'Jemaa el-Fnaa',
                'description' => 'The famous square in Marrakech medina, UNESCO World Heritage site, known for its storytellers, musicians, and food stalls.',
                'latitude' => 31.6295,
                'longitude' => -7.9811,
                'address' => 'Jemaa el-Fnaa, Marrakech 40000',
                'category_id' => 1,
                'region_id' => 1,
                'image_url' => 'https://example.com/images/jemaa-el-fnaa.jpg',
                'rating' => 4.8,
                'is_featured' => true,
            ],
            [
                'name' => 'Bahia Palace',
                'description' => 'Beautiful 19th-century palace showcasing Moroccan architecture with intricate zellige tilework.',
                'latitude' => 31.6220,
                'longitude' => -7.9826,
                'address' => 'Riad Zitoun Jdid, Marrakech 40000',
                'category_id' => 1,
                'region_id' => 1,
                'image_url' => 'https://example.com/images/bahia-palace.jpg',
                'rating' => 4.6,
                'is_featured' => true,
            ],
            // Fès-Boulemane places
            [
                'name' => 'Fez Medina',
                'description' => 'The oldest medina in Morocco, UNESCO World Heritage site, with over 9,000 narrow streets.',
                'latitude' => 34.0331,
                'longitude' => -5.0003,
                'address' => 'Fez el-Bali, Fez 30000',
                'category_id' => 1,
                'region_id' => 2,
                'image_url' => 'https://example.com/images/fez-medina.jpg',
                'rating' => 4.9,
                'is_featured' => true,
            ],
            [
                'name' => 'Bab Bou Jeloud',
                'description' => 'The iconic blue gate serving as the main entrance to the Fez medina.',
                'latitude' => 34.0184,
                'longitude' => -5.0078,
                'address' => 'Bab Bou Jeloud, Fez 30000',
                'category_id' => 1,
                'region_id' => 2,
                'image_url' => 'https://example.com/images/bab-bou-jeloud.jpg',
                'rating' => 4.7,
                'is_featured' => false,
            ],
            // Casablanca-Settat places
            [
                'name' => 'Hassan II Mosque',
                'description' => 'One of the largest mosques in the world, with the tallest minaret at 210 meters.',
                'latitude' => 33.6086,
                'longitude' => -7.6320,
                'address' => 'Boulevard Sidi Mohammed Ben Abdellah, Casablanca 20000',
                'category_id' => 1,
                'region_id' => 3,
                'image_url' => 'https://example.com/images/hassan-ii-mosque.jpg',
                'rating' => 4.9,
                'is_featured' => true,
            ],
            // Tanger-Tétouan places
            [
                'name' => 'Chefchaouen',
                'description' => 'The famous blue city in the Rif mountains, known for its blue-washed buildings.',
                'latitude' => 35.1714,
                'slug' => 'chefchaouen',
                'description' => 'The famous blue city in the Rif mountains, known for its blue-washed buildings and narrow streets.',
                'latitude' => 35.1714,
                'longitude' => -5.2697,
                'address' => 'Chefchaouen 91000',
                'category_id' => 5,
                'region_id' => 4,
                'image_url' => 'https://example.com/images/chefchaouen.jpg',
                'rating' => 4.8,
                'is_featured' => true,
            ],
            // Souss-Massa places
            [
                'name' => 'Agadir Beach',
                'description' => 'Beautiful sandy beach in Agadir, perfect for sunbathing and water sports.',
                'latitude' => 30.4278,
                'longitude' => -9.5982,
                'address' => 'Promenade Mohamed V, Agadir 80000',
                'category_id' => 2,
                'region_id' => 5,
                'image_url' => 'https://example.com/images/agadir-beach.jpg',
                'rating' => 4.5,
                'is_featured' => true,
            ],
            // Drâa-Tafilalet places
            [
                'name' => 'Erg Chebbi Dunes',
                'description' => 'Stunning sand dunes in the Sahara Desert near Merzouga, perfect for desert camping.',
                'latitude' => 31.0800,
                'longitude' => -4.0133,
                'address' => 'Merzouga 52202',
                'category_id' => 4,
                'region_id' => 6,
                'image_url' => 'https://example.com/images/erg-chebbi.jpg',
                'rating' => 4.9,
                'is_featured' => true,
            ],
            // Mountains
            [
                'name' => 'Toubkal Summit',
                'description' => 'The highest peak in North Africa at 4,167 meters, popular for hiking and climbing.',
                'latitude' => 31.0600,
                'longitude' => -7.9150,
                'address' => 'Toubkal National Park, Imlil 42152',
                'category_id' => 3,
                'region_id' => 1,
                'image_url' => 'https://example.com/images/toubkal.jpg',
                'rating' => 4.8,
                'is_featured' => true,
            ],
        ];

        foreach ($places as $place) {
            Place::create($place);
        }
    }
}
