<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Coupon extends Model
{
    protected $fillable = [
        'code',
        'type',
        'value',
        'expires_at',
        'status'
    ];

    protected $casts = [
        'expires_at' => 'date',
        'status' => 'boolean',
        'value' => 'float'
    ];
}
