<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Izin extends Model
{
    // Use guarded instead of fillable for better flexibility during development
    protected $guarded = [];

    public function user()
    {
        return $this->belongsTo(User::class);
    }
}
