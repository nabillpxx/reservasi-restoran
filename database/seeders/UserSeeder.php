<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

/**
 * Seeder untuk membuat akun default Admin dan User (Pelanggan) agar
 * aplikasi dapat langsung diuji setelah migrasi.
 */
class UserSeeder extends Seeder
{
    /**
     * Membuat akun demo secara aman (tidak duplikat jika dijalankan ulang).
     */
    public function run(): void
    {
        // Akun default Administrator restoran
        User::firstOrCreate(
            ['email' => 'admin@rasanusantara.id'],
            [
                'name' => 'Admin Restoran',
                'password' => Hash::make('admin123'),
                'role' => 'admin',
                'no_hp' => '081200000001',
            ]
        );

        // Akun default Pelanggan / User biasa
        User::firstOrCreate(
            ['email' => 'user@rasanusantara.id'],
            [
                'name' => 'Pelanggan Demo',
                'password' => Hash::make('user123'),
                'role' => 'user',
                'no_hp' => '081200000002',
            ]
        );
    }
}
