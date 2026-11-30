<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App\Models\Concerns\HasRatings;

class Menu extends Model
{
    use HasRatings;

    protected $fillabeble = [
        'category_id', 
        'name', 
        'description', 
        'price', 
        'image', 
        'is_available'
    ];
    
    public function category()
    {
        return $this->belongsTo(Category::class);
    }

    public function reviews()
    {
        return $this->hasMany(Review::class);
    }
}