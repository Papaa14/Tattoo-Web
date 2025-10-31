<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Bookings extends Model
{
    protected $fillable = [
        'name',
        'phone_number',
        'image',
        'description',
        'preffered_date'
    ];

    protected $casts = [
        'preffered_date' => 'date',
        'created_at' => 'datetime',
        'updated_at' => 'datetime'
    ];
}
