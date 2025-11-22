<?php

namespace App\Models;


use Illuminate\Database\Eloquent\Model;

class customer extends Model
{
     

    protected $fillable = [
        'name',
        'email',
        'location',
        'bookings',
        'total_spent',
        'status',
        'avatar',
        'joined_date'
    ];

    protected $casts = [
        'joined_date' => 'date',
        'total_spent' => 'decimal:2'
    ];
    
}
