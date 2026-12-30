<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * Migration untuk menambahkan kolom `role` dan `no_hp` pada tabel `users`.
 * Digunakan untuk memisahkan hak akses antara 'admin' dan 'user'.
 */
return new class extends Migration
{
    /**
     * Menambahkan kolom baru ke tabel users.
     */
    public function up(): void
    {
        Schema::table('users', function (Blueprint $table) {
            // Peran akun: 'admin' (pengelola restoran) atau 'user' (pelanggan biasa).
            $table->string('role', 20)->default('user')->after('password');

            // Nomor HP opsional agar otomatis terisi di formulir reservasi user.
            $table->string('no_hp', 25)->nullable()->after('role');
        });
    }

    /**
     * Menghapus kolom jika migration di-rollback.
     */
    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->dropColumn(['role', 'no_hp']);
        });
    }
};
