<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Meja;

class MejaSeeder extends Seeder
{
    public function run(): void
    {
        $dataMeja = [
            [
                'nomor_meja' => 'M01',
                'kapasitas' => 2,
                'status' => 'tersedia'
            ],
            [
                'nomor_meja' => 'M02',
                'kapasitas' => 2,
                'status' => 'tersedia'
            ],
            [
                'nomor_meja' => 'M03',
                'kapasitas' => 4,
                'status' => 'tersedia'
            ],
            [
                'nomor_meja' => 'M04',
                'kapasitas' => 4,
                'status' => 'tersedia'
            ],
            [
                'nomor_meja' => 'M05',
                'kapasitas' => 6,
                'status' => 'tersedia'
            ],
        ];

        foreach ($dataMeja as $meja) {
            Meja::create($meja);
        }
    }
}
