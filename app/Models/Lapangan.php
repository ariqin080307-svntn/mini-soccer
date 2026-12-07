<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Lapangan extends Model
{
    protected $fillable = [
        'nama',
        'alamat',
        'jenis_rumput',
        'harga_per_jam',
        'deskripsi',
    ];

    public function bookings(): HasMany
    {
        return $this->hasMany(Booking::class);
    }
}
