<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Absensi extends Model
{
    protected $fillable = [
        'user_id',
        'tanggal',
        'jam_masuk',
        'jam_keluar',
        'lat_masuk',
        'long_masuk',
        'lat_keluar',
        'long_keluar',
        'foto_masuk',
        'foto_keluar',
        'status',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }
}
