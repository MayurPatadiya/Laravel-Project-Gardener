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
        'customer_name',
        'customer_phone',
        'status'
    ];

    protected $casts = [
        'addons' => 'array',
        'booking_date' => 'date',
        'total_price' => 'decimal:2'
    ];

    public function payments()
    {
        return $this->hasMany(Payment::class);
    }
}
