<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Menu extends Model
{
    protected $fillable = [
        'category_id',
        'name',
        'description',
        'price',
        'image',
        'is_available',
    ];

    protected $casts = [
        'is_available' => 'boolean',
    ];

    protected $appends = ['average_rating'];

    protected function casts(): array
    {
        return [
            'price' => 'integer',
            'is_available' => 'boolean',
        ];
    }

    public function category()
    {
        return $this->belongsTo(Category::class);
    }

    public function reviews()
    {
        return $this->hasMany(Review::class);
    }

    public function getAverageRatingAttribute(): float
    {
        $avg = array_key_exists('reviews_avg_rating', $this->attributes)
            ? $this->attributes['reviews_avg_rating']
            : $this->reviews()->avg('rating');

        return $avg ? round((float) $avg, 1) : 0.0;
    }
}