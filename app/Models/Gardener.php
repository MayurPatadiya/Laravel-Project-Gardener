<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Gardener extends Model
{
    protected $fillable = [
        'user_id',
        'bio',
        'experience_level',
        'hourly_rate',
        'skills',
        'kyc_id_path',
        'kyc_address_path',
        'status',
    ];

    protected $casts = [
        'skills' => 'array', // Automatically convert JSON to array
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }
}
