<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * Migration untuk menghubungkan tabel `reservasi` ke tabel `users`.
 * Memungkinkan setiap pelanggan (role: user) melihat riwayat reservasinya sendiri.
 */
return new class extends Migration
{
    /**
     * Menambahkan kolom foreign key `user_id` (nullable untuk kompatibilitas data lama).
     */
    public function up(): void
    {
        Schema::table('reservasi', function (Blueprint $table) {
            // Jika akun user dihapus, kolom user_id diset NULL (riwayat reservasi tetap aman).
            $table->foreignId('user_id')
                ->nullable()
                ->after('id')
                ->constrained('users')
                ->nullOnDelete();
        });
    }

    /**
     * Menghapus relasi dan kolom `user_id` saat rollback.
     */
    public function down(): void
    {
        Schema::table('reservasi', function (Blueprint $table) {
            $table->dropConstrainedForeignId('user_id');
        });
    }
};
