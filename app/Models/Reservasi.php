<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Reservasi extends Model
{
    protected $table = 'reservasi';

    protected $fillable = [
        'pelanggan_id',
        'meja_id',
        'tanggal',
        'jam',
        'jumlah_tamu',
        'catatan',
        'status'
    ];

    public function pelanggan(): BelongsTo
    {
        return $this->belongsTo(Pelanggan::class);
    }

    public function meja(): BelongsTo
    {
        return $this->belongsTo(Meja::class);
    }
}
