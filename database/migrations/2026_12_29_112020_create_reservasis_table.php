<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('reservasi', function (Blueprint $table) {
        $table->id();

        $table->foreignId('pelanggan_id')
              ->constrained('pelanggan')
              ->cascadeOnDelete();

        $table->foreignId('meja_id')
              ->constrained('meja')
              ->cascadeOnDelete();

        $table->date('tanggal');
        $table->time('jam');
        $table->integer('jumlah_tamu');
        $table->text('catatan')->nullable();
        $table->string('status')->default('menunggu');

        $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('reservasi');
    }
};
