<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

/**
 * Model Pelanggan merepresentasikan data pemesan pada tabel `pelanggan`.
 */
class Pelanggan extends Model
{
    // Nama tabel di database (menggunakan nama tunggal bahasa Indonesia).
    protected $table = 'pelanggan';

    // Kolom yang diizinkan untuk pengisian massal (mass assignment).
    protected $fillable = [
        'nama',  // Nama lengkap pelanggan
        'email', // Email unik pelanggan (dijadikan kunci pencarian saat updateOrCreate)
        'no_hp', // Nomor HP atau WhatsApp yang bisa dihubungi
    ];

    /**
     * Relasi One-to-Many: satu pelanggan dapat melakukan banyak reservasi.
     */
    public function reservasi(): HasMany
    {
        return $this->hasMany(Reservasi::class);
    }
}
