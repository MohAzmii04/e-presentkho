<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Karyawan extends Model
{
    protected $fillable = [
        'user_id',
        'nik',
        'jabatan',
        'no_hp',
        'face_embedding',
        'photo',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }
}
