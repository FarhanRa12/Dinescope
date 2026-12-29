<?php

namespace App\Policies;

use App\Models\Menu;
use App\Models\User;

class MenuPolicy
{
    /**
     * Menentukan apakah pengguna boleh membuat menu.
     */
    public function create(User $user): bool
    {
        return $user->role === 'admin';
    }

    /**
     * Menentukan apakah pengguna boleh memperbarui menu.
     */
    public function update(User $user, Menu $menu): bool
    {
        return $user->role === 'admin';
    }

    /**
     * Menentukan apakah pengguna boleh menghapus menu.
     */
    public function delete(User $user, Menu $menu): bool
    {
        return $user->role === 'admin';
    }
}
