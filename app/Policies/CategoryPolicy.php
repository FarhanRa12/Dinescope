<?php

namespace App\Policies;

use App\Models\Category;
use App\Models\User;

class CategoryPolicy
{
    /**
     * Menentukan apakah pengguna boleh membuat kategori.
     */
    public function create(User $user): bool
    {
        return $user->role === 'admin';
    }

    /**
     * Menentukan apakah pengguna boleh memperbarui kategori.
     */
    public function update(User $user, Category $category): bool
    {
        return $user->role === 'admin';
    }

    /**
     * Menentukan apakah pengguna boleh menghapus kategori.
     */
    public function delete(User $user, Category $category): bool
    {
        return $user->role === 'admin';
    }
}
