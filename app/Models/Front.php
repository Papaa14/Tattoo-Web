<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Front extends Model
{
    protected $fillable = [
        'Image'
    ];

    protected $casts = [
        'created_at' => 'datetime',
        'updated_at' => 'datetime'
    ];
}
