<?php

namespace Database\Seeders;

use App\Models\JobSeekerDetailed;
use Illuminate\Database\Seeder;

class JobSeekerDetailedSeeder extends Seeder
{
    public function run(): void
    {
        // DATA REAL 17 KECAMATAN KABUPATEN BREBES
        $dataReal = [
            'Brebes' => [
                'SD' => [58, 88],
                'SMP' => [96, 276],
                'SMA' => [896, 1167],
                'S1' => [86, 100]
            ],
            'Bumiayu' => [
                'SD' => [0, 5],
                'SMP' => [13, 25],
                'SMA' => [300, 323],
                'S1' => [23, 20]
            ],
            'Tanjung' => [
                'SD' => [31, 72],
                'SMP' => [131, 140],
                'SMA' => [402, 374],
                'S1' => [14, 33]
            ],
            'Larangan' => [
                'SD' => [29, 117],
                'SMP' => [77, 163],
                'SMA' => [489, 465],
                'S1' => [13, 37]
            ],
            'Kersana' => [
                'SD' => [11, 36],
                'SMP' => [37, 48],
                'SMA' => [165, 143],
                'S1' => [14, 11]
            ],
            'Jatibarang' => [
                'SD' => [10, 28],
                'SMP' => [39, 119],
                'SMA' => [354, 496],
                'S1' => [14, 28]
            ],
            'Songgom' => [
                'SD' => [17, 58],
                'SMP' => [30, 119],
                'SMA' => [222, 292],
                'S1' => [6, 13]
            ],
            'Wanasari' => [
                'SD' => [55, 122],
                'SMP' => [135, 315],
                'SMA' => [800, 967],
                'S1' => [42, 67]
            ],
            'Bulakamba' => [
                'SD' => [47, 146],
                'SMP' => [170, 472],
                'SMA' => [763, 1088],
                'S1' => [48, 69]
            ],
            'Losari' => [
                'SD' => [49, 123],
                'SMP' => [110, 185],
                'SMA' => [688, 703],
                'S1' => [39, 43]
            ],
            'Banjarharjo' => [
                'SD' => [15, 39],
                'SMP' => [22, 55],
                'SMA' => [232, 168],
                'S1' => [18, 19]
            ],
            'Ketanggungan' => [
                'SD' => [2, 18],
                'SMP' => [40, 61],
                'SMA' => [353, 272],
                'S1' => [21, 29]
            ],
            'Tonjong' => [
                'SD' => [0, 22],
                'SMP' => [36, 46],
                'SMA' => [248, 238],
                'S1' => [13, 15]
            ],
            'Sirampog' => [
                'SD' => [0, 1],
                'SMP' => [2, 15],
                'SMA' => [86, 142],
                'S1' => [10, 6]
            ],
            'Paguyangan' => [
                'SD' => [0, 3],
                'SMP' => [5, 12],
                'SMA' => [224, 296],
                'S1' => [8, 22]
            ],
            'Bantarkawung' => [
                'SD' => [2, 3],
                'SMP' => [2, 14],
                'SMA' => [238, 311],
                'S1' => [8, 19]
            ],
            'Salem' => [
                'SD' => [3, 2],
                'SMP' => [5, 4],
                'SMA' => [132, 161],
                'S1' => [6, 7]
            ]
        ];

        $educationLevels = ['SD', 'SMP', 'SMA', 'S1'];

        foreach ($dataReal as $district => $levels) {
            foreach ($educationLevels as $level) {
                if (isset($levels[$level])) {
                    $male = $levels[$level][0];
                    $female = $levels[$level][1];
                } else {
                    $male = 0;
                    $female = 0;
                }
                
                JobSeekerDetailed::updateOrCreate(
                    [
                        'district_name' => $district,
                        'education_level' => $level,
                        
                    ],
                    [
                        'male_seekers' => $male,
                        'female_seekers' => $female,
                        'total_seekers' => $male + $female,
                    ]
                );
            }
        }

        $this->command->info('✅ Data pencari kerja 17 kecamatan BERHASIL ditambahkan!');
        
        // Tampilkan ringkasan
        $totals = [];
        foreach ($dataReal as $district => $levels) {
            $total = 0;
            foreach ($levels as $level) {
                $total += $level[0] + $level[1];
            }
            $totals[$district] = $total;
        }
        
        $this->command->info('📊 RINGKASAN TOTAL PENCARI KERJA:');
        foreach ($totals as $district => $total) {
            $this->command->line("   - $district: " . number_format($total, 0, ',', '.') . " orang");
        }
    }
}