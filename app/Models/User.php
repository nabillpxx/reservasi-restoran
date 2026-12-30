<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Laravel\Sanctum\HasApiTokens;

/**
 * Model User merepresentasikan akun login aplikasi (Admin maupun Pelanggan/User).
 */
class User extends Authenticatable
{
    use HasApiTokens, HasFactory, Notifiable;

    // Kolom yang boleh diisi secara massal (mass assignment).
    protected $fillable = [
        'name',     // Nama lengkap akun
        'email',    // Email unik untuk login
        'password', // Password (otomatis di-hash melalui $casts)
        'role',     // Peran akun: 'admin' atau 'user'
        'no_hp',    // Nomor HP/WhatsApp (opsional)
    ];

    // Kolom sensitif yang disembunyikan saat model dikonversi ke JSON/array.
    protected $hidden = [
        'password',
        'remember_token',
    ];

    // Konversi tipe data otomatis oleh Eloquent.
    protected $casts = [
        'email_verified_at' => 'datetime',
        'password' => 'hashed',
    ];

    /**
     * Relasi One-to-Many: satu user dapat memiliki banyak data reservasi.
     */
    public function reservasi(): HasMany
    {
        return $this->hasMany(Reservasi::class);
    }

    /**
     * Helper untuk mengecek apakah akun ini memiliki peran Administrator.
     */
    public function isAdmin(): bool
    {
        return $this->role === 'admin';
    }

    /**
     * Helper untuk mengecek apakah akun ini adalah User / Pelanggan biasa.
     */
    public function isUser(): bool
    {
        return $this->role === 'user';
    }
}
