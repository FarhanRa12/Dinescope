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
        'email',
        'opening_hours',
        'weekend_hours',
        'facilities',
        'image',
        'interior_image',
        'exterior_image',
        'is_active',
    ];

    protected function casts(): array
    {
        return [
            'facilities' => 'array',
            'is_active' => 'boolean',
        ];
    }
}
