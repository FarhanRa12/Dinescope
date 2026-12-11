<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class RestaurantInfo extends Model
{
    protected $fillable = [
        'name',
        'description',
        'address',
        'phone',
        'opening_hours',
        'image',
    ];

}
