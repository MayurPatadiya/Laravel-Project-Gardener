<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Schedule extends Model
{
    protected $fillable = [
        'gardener_id',
        'name',
        'date',
        'time_slots',
        'break_slots',
        'status',
    ];

    protected $casts = [
        'date' => 'date',
        'time_slots' => 'array',
        'break_slots' => 'array',
    ];

    // Relation: Each schedule belongs to a gardener (user)
    public function gardener()
    {
        return $this->belongsTo(User::class, 'gardener_id');
    }
}
