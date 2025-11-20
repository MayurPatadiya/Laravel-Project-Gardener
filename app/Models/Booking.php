<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Booking extends Model
{
    protected $fillable = [
        'email',
        'account_type',
        'service_type',
        'address',
        'booking_date',
        'time_slot',
        'addons',
        'total_price',
        'payment_method',
        'status'
    ];

    protected $casts = [
        'addons' => 'array', // Automatically convert JSON to array
        'booking_date' => 'date'
    ];
}
