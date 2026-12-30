<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

/**
 * Model Meja merepresentasikan data meja restoran pada tabel `meja`.
 */
class Meja extends Model
{
    // Nama tabel di database (ditentukan manual karena bukan bentuk jamak Inggris 'mejas').
    protected $table = 'meja';

    // Daftar kolom yang boleh diisi secara massal menggunakan create() atau update().
    protected $fillable = [
        'nomor_meja', // Kode unik meja, misalnya M01, M02, VIP1
        'kapasitas',  // Jumlah kursi / batas maksimal tamu
        'status',     // Status ketersediaan: tersedia, dipesan, tidak_tersedia
    ];

    /**
     * Relasi One-to-Many: satu meja dapat memiliki banyak data reservasi.
     */
    public function reservasi(): HasMany
    {
        return $this->hasMany(Reservasi::class);
    }
}
