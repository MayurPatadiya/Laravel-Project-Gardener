<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Service extends Model
{
   protected $table = 'services';

    protected $fillable = [
        'type',         // 'service' or 'addon'
        'name',
        'description',
        'price',        // For addons
        'duration'      // For services
    ];
}
