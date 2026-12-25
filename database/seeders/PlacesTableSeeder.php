<?php

namespace Database\Seeders;

use App\Models\Place;
use Illuminate\Database\Seeder;

class PlacesTableSeeder extends Seeder
{
    public function run(): void
    {
        $places = [
            [
                'name' => 'Monumen Nasional (Monas)',
                'description' => 'Monumen peringatan perjuangan kemerdekaan Indonesia',
                'address' => 'Gambir, Jakarta Pusat',
                'location' => ['lat' => -6.1754, 'lng' => 106.8272]
            ],
            [
                'name' => 'Taman Mini Indonesia Indah (TMII)',
                'description' => 'Taman rekreasi budaya Indonesia',
                'address' => 'Jakarta Timur',
                'location' => ['lat' => -6.3025, 'lng' => 106.8941]
            ],
            [
                'name' => 'Kota Tua Jakarta',
                'description' => 'Kawasan bersejarah dengan bangunan kolonial Belanda',
                'address' => 'Jakarta Barat',
                'location' => ['lat' => -6.1376, 'lng' => 106.8147]
            ],
            [
                'name' => 'Kebun Raya Bogor',
                'description' => 'Kebun botani tertua di Asia Tenggara',
                'address' => 'Bogor, Jawa Barat',
                'location' => ['lat' => -6.5971, 'lng' => 106.7990]
            ],
            [
                'name' => 'Gedung Sate',
                'description' => 'Landmark kota Bandung',
                'address' => 'Bandung, Jawa Barat',
                'location' => ['lat' => -6.9025, 'lng' => 107.6191]
            ]
        ];
        
        foreach ($places as $place) {
            Place::create($place);
        }
    }
}