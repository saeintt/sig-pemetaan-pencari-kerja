<?php

namespace Database\Seeders;

use App\Models\JobSeeker;
use Illuminate\Database\Seeder;

class JobSeekerSeeder extends Seeder
{
    public function run(): void
    {
        $data = [
            // Kecamatan yang sudah ada sebelumnya
            ['district_name' => 'Brebes', 'total_seekers' => 1250, 'male_seekers' => 680, 'female_seekers' => 570, 'registered_this_year' => 245, 'placed_this_year' => 89, 'data_year' => '2024', 'notes' => 'Terbanyak di sektor industri dan perdagangan'],
            ['district_name' => 'Bumiayu', 'total_seekers' => 890, 'male_seekers' => 520, 'female_seekers' => 370, 'registered_this_year' => 178, 'placed_this_year' => 56, 'data_year' => '2024', 'notes' => 'Didominasi lulusan SMK'],
            ['district_name' => 'Tanjung', 'total_seekers' => 720, 'male_seekers' => 410, 'female_seekers' => 310, 'registered_this_year' => 134, 'placed_this_year' => 42, 'data_year' => '2024', 'notes' => 'Banyak di sektor pertanian'],
            ['district_name' => 'Larangan', 'total_seekers' => 680, 'male_seekers' => 390, 'female_seekers' => 290, 'registered_this_year' => 125, 'placed_this_year' => 38, 'data_year' => '2024', 'notes' => null],
            ['district_name' => 'Kersana', 'total_seekers' => 550, 'male_seekers' => 310, 'female_seekers' => 240, 'registered_this_year' => 98, 'placed_this_year' => 31, 'data_year' => '2024', 'notes' => null],
            ['district_name' => 'Jatibarang', 'total_seekers' => 780, 'male_seekers' => 440, 'female_seekers' => 340, 'registered_this_year' => 145, 'placed_this_year' => 47, 'data_year' => '2024', 'notes' => 'Meningkat 15% dari tahun lalu'],
            ['district_name' => 'Songgom', 'total_seekers' => 490, 'male_seekers' => 280, 'female_seekers' => 210, 'registered_this_year' => 87, 'placed_this_year' => 28, 'data_year' => '2024', 'notes' => null],
            
            // Kecamatan baru yang ditambahkan
            ['district_name' => 'Wanasari', 'total_seekers' => 1350, 'male_seekers' => 750, 'female_seekers' => 600, 'registered_this_year' => 280, 'placed_this_year' => 95, 'data_year' => '2024', 'notes' => 'Potensi di sektor pertanian dan perkebunan'],
            ['district_name' => 'Bulakamba', 'total_seekers' => 950, 'male_seekers' => 540, 'female_seekers' => 410, 'registered_this_year' => 189, 'placed_this_year' => 63, 'data_year' => '2024', 'notes' => 'Potensi di sektor pariwisata pantai'],
            ['district_name' => 'Losari', 'total_seekers' => 1100, 'male_seekers' => 620, 'female_seekers' => 480, 'registered_this_year' => 210, 'placed_this_year' => 72, 'data_year' => '2024', 'notes' => 'Banyak lulusan perguruan tinggi'],
            ['district_name' => 'Banjarharjo', 'total_seekers' => 1420, 'male_seekers' => 810, 'female_seekers' => 610, 'registered_this_year' => 310, 'placed_this_year' => 105, 'data_year' => '2024', 'notes' => 'Kecamatan dengan populasi terbesar kedua'],
            ['district_name' => 'Ketanggungan', 'total_seekers' => 1280, 'male_seekers' => 720, 'female_seekers' => 560, 'registered_this_year' => 265, 'placed_this_year' => 88, 'data_year' => '2024', 'notes' => 'Pusat perdagangan di wilayah timur'],
            ['district_name' => 'Tonjong', 'total_seekers' => 820, 'male_seekers' => 460, 'female_seekers' => 360, 'registered_this_year' => 165, 'placed_this_year' => 52, 'data_year' => '2024', 'notes' => 'Didominasi sektor pertanian'],
            ['district_name' => 'Sirampog', 'total_seekers' => 780, 'male_seekers' => 440, 'female_seekers' => 340, 'registered_this_year' => 155, 'placed_this_year' => 48, 'data_year' => '2024', 'notes' => 'Potensi wisata alam'],
            ['district_name' => 'Paguyangan', 'total_seekers' => 710, 'male_seekers' => 400, 'female_seekers' => 310, 'registered_this_year' => 142, 'placed_this_year' => 45, 'data_year' => '2024', 'notes' => 'Wilayah pegunungan'],
            ['district_name' => 'Bantarkawung', 'total_seekers' => 880, 'male_seekers' => 500, 'female_seekers' => 380, 'registered_this_year' => 175, 'placed_this_year' => 58, 'data_year' => '2024', 'notes' => 'Potensi perkebunan teh'],
            ['district_name' => 'Salem', 'total_seekers' => 750, 'male_seekers' => 420, 'female_seekers' => 330, 'registered_this_year' => 148, 'placed_this_year' => 49, 'data_year' => '2024', 'notes' => 'Wilayah perbatasan dengan Cilacap']
        ];

        foreach ($data as $item) {
            JobSeeker::updateOrCreate(
                ['district_name' => $item['district_name'], 'data_year' => $item['data_year']],
                $item
            );
        }
        
        echo "Data pencari kerja untuk 17 Kecamatan Brebes berhasil ditambahkan!\n";
        echo "Kecamatan yang tersedia: Brebes, Bumiayu, Tanjung, Larangan, Kersana, Jatibarang, Songgom, Wanasari, Bulakamba, Losari, Banjarharjo, Ketanggungan, Tonjong, Sirampog, Paguyangan, Bantarkawung, Salem\n";
    }
}