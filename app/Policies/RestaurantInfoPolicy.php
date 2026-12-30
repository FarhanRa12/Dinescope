<?php

namespace App\Policies;

use App\Models\RestaurantInfo;
use App\Models\User;

class RestaurantInfoPolicy
{
    /**
     * Menentukan apakah pengguna boleh memperbarui informasi restoran.
     */
    public function update(User $user, RestaurantInfo $restaurantInfo): bool
    {
        return $user->role === 'admin';
    }
}
