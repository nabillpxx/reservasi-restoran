<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Pelanggan extends Model
{
    protected $table = 'pelanggan';

    protected $fillable = [
        'nama',
        'email',
        'no_hp'
    ];

    public function reservasi(): HasMany
    {
        return $this->hasMany(Reservasi::class);
    }
}
