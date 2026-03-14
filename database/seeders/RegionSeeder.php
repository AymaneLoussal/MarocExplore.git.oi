<?php

namespace Database\Seeders;

use App\Models\Region;
use Illuminate\Database\Seeder;

class RegionSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $regions = [
            [
                'name' => 'Marrakech-Safi',
                'slug' => 'marrakech-safi',
                'description' => 'The imperial city of Marrakech and surrounding areas, known for its vibrant souks, palaces, and gardens.',
                'image_url' => 'https://example.com/images/marrakech.jpg',
            ],
            [
                'name' => 'Fès-Boulemane',
                'slug' => 'fes-boulemane',
                'description' => 'Home to the ancient medina of Fez, one of the oldest living cities in the world.',
                'image_url' => 'https://example.com/images/fes.jpg',
            ],
            [
                'name' => 'Casablanca-Settat',
                'slug' => 'casablanca-settat',
                'description' => 'Morocco\'s economic hub and largest city, featuring modern architecture and coastal attractions.',
                'image_url' => 'https://example.com/images/casablanca.jpg',
            ],
            [
                'name' => 'Tanger-Tétouan-Al Hoceïma',
                'slug' => 'tanger-tetouan',
                'description' => 'Northern region known for the Strait of Gibraltar, blue Chefchaouen, and Rif mountains.',
                'image_url' => 'https://example.com/images/tanger.jpg',
            ],
            [
                'name' => 'Souss-Massa',
                'slug' => 'souss-massa',
                'description' => 'Southern region including Agadir, known for beaches, surfing, and the Souss-Massa National Park.',
                'image_url' => 'https://example.com/images/agadir.jpg',
            ],
            [
                'name' => 'Drâa-Tafilalet',
                'slug' => 'draa-tafilalet',
                'description' => 'Gateway to the Sahara Desert, featuring erg Chebbi dunes and oasis towns.',
                'image_url' => 'https://example.com/images/merzouga.jpg',
            ],
            [
                'name' => 'Meknès-Tafilalet',
                'slug' => 'meknes-tafilalet',
                'description' => 'Imperial city of Meknès and the ancient Roman ruins of Volubilis.',
                'image_url' => 'https://example.com/images/meknes.jpg',
            ],
            [
                'name' => 'Oriental',
                'slug' => 'oriental',
                'description' => 'Eastern region bordering Algeria, known for Oujda and the Mediterranean coast.',
                'image_url' => 'https://example.com/images/oujda.jpg',
            ],
        ];

        foreach ($regions as $region) {
            Region::create($region);
        }
    }
}
