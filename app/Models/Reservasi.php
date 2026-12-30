<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

/**
 * Model Reservasi merepresentasikan transaksi pemesanan meja pada tabel `reservasi`.
 */
class Reservasi extends Model
{
    // Nama tabel di database.
    protected $table = 'reservasi';

    // Kolom yang boleh diisi secara massal menggunakan create() atau update().
    protected $fillable = [
        'user_id',      // Foreign key ke tabel users (pemilik akun yang memesan)
        'pelanggan_id', // Foreign key ke tabel pelanggan
        'meja_id',      // Foreign key ke tabel meja
        'tanggal',      // Tanggal kedatangan tamu
        'jam',          // Jam kedatangan tamu
        'jumlah_tamu',  // Jumlah orang yang akan datang
        'catatan',      // Catatan khusus opsional dari pelanggan
        'status',       // Status pesanan: menunggu, dikonfirmasi, dibatalkan
    ];

    /**
     * Relasi BelongsTo: setiap reservasi dapat terhubung ke satu akun user.
     */
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    /**
     * Relasi BelongsTo: setiap reservasi dimiliki oleh satu pelanggan.
     */
    public function pelanggan(): BelongsTo
    {
        return $this->belongsTo(Pelanggan::class);
    }

    /**
     * Relasi BelongsTo: setiap reservasi memesan satu meja restoran.
     */
    public function meja(): BelongsTo
    {
        return $this->belongsTo(Meja::class);
    }

    /**
     * Accessor untuk membuat kode tiket reservasi secara otomatis.
     * Contoh hasil: RSV-20261230-0001
     * Bisa diakses di view/controller sebagai `$reservasi->kode_reservasi`.
     */
    public function getKodeReservasiAttribute(): string
    {
        // Format tanggal reservasi menjadi Ymd; jika kosong, gunakan tanggal hari ini.
        $datePart = $this->tanggal ? date('Ymd', strtotime($this->tanggal)) : date('Ymd');

        // Gabungkan prefix, tanggal, dan ID reservasi yang di-pad 4 digit dengan nol di depan.
        return 'RSV-' . $datePart . '-' . str_pad((string) $this->id, 4, '0', STR_PAD_LEFT);
    }
}
