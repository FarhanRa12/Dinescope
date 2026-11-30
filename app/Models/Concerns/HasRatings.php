<?php

namespace App\Models\Concerns;

// Dipakai di model Menu. Relasi reviews() sudah ada di Menu.
trait HasRatings
{
    // Rata-rata rating menu (1 desimal)
    public function getAvgRatingAttribute(): float
    {
        return round((float) $this->reviews()
            ->selectRaw('AVG((taste_rating + presentation_rating) / 2) as a')
            ->value('a'), 1);
    }

    public function getJumlahUlasanAttribute(): int
    {
        return $this->reviews()->count();
    }
}