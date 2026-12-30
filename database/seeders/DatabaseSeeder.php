<?php

namespace Database\Seeders;

// use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

/**
 * Seeder utama yang dijalankan saat perintah `php artisan db:seed` dipanggil.
 */
class DatabaseSeeder extends Seeder
{
    /**
     * Memanggil seeder tambahan yang dibutuhkan aplikasi.
     */
    public function run(): void
    {
        // Mengisi akun default (Admin & User) serta data awal meja restoran.
        $this->call([
            UserSeeder::class,
            MejaSeeder::class,
        ]);
    }
}
