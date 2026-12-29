<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Meja;

/**
 * Seeder untuk mengisi data awal meja restoran (M01 sampai M05).
 */
class MejaSeeder extends Seeder
{
    /**
     * Menjalankan pengisian data meja ke database.
     */
    public function run(): void
    {
        // Daftar contoh meja restoran beserta kapasitas dan status awalnya.
        $dataMeja = [
            [
                'nomor_meja' => 'M01',
                'kapasitas' => 2,
                'status' => 'tersedia',
            ],
            [
                'nomor_meja' => 'M02',
                'kapasitas' => 2,
                'status' => 'tersedia',
            ],
            [
                'nomor_meja' => 'M03',
                'kapasitas' => 4,
                'status' => 'tersedia',
            ],
            [
                'nomor_meja' => 'M04',
                'kapasitas' => 4,
                'status' => 'tersedia',
            ],
            [
                'nomor_meja' => 'M05',
                'kapasitas' => 6,
                'status' => 'tersedia',
            ],
        ];

        // Menggunakan firstOrCreate agar seeder aman dijalankan berulang kali
        // tanpa menimbulkan error duplikat pada kolom unik `nomor_meja`.
        foreach ($dataMeja as $meja) {
            Meja::firstOrCreate(
                ['nomor_meja' => $meja['nomor_meja']],
                $meja
            );
        }
    }
}
