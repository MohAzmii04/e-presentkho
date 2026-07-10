<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Kantor extends Model
{
    protected $fillable = [
        'nama_kantor',
        'latitude',
        'longitude',
        'radius',
        'jam_masuk',
        'jam_keluar',
        'alamat',
    ];
}
