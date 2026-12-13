<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Review extends Model
{
    protected $fillable = [
        'user_id',
        'menu_id',
        'rating',
        'taste_rating',
        'presentation_rating',
        'comment',
    ];

    protected $casts = [
        'rating'              => 'integer',
        'taste_rating'        => 'integer',
        'presentation_rating' => 'integer',
    ];

    protected static function booted(): void
    {
        // Ulasan bersifat permanen (tidak dapat di-update atau dihapus)
        static::updating(fn () => false);
        static::deleting(fn () => false);
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function menu()
    {
        return $this->belongsTo(Menu::class);
    }
}
