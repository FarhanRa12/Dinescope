<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\Category;
use App\Models\Menu;
use App\Models\RestaurantInfo;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder {
    public function run(): void {
        User::create([
        'name' => 'Admin',
        'email' => 'admin@gmail.com',
        'password' => Hash::make('123456789'),
        'role' => 'admin',
    ]);

    User::create([
        'name' => 'Shani',
        'email' => 'shani@gmail.com',
        'password' => Hash::make('987654321'),
    ]);

    RestaurantInfo::create([
        'name' => 'Dinescope',
        'description' => 'Restoran Modern',
        'address' => 'Bandung',
        'phone' => '087534325243',
        'opening_hours' => '10:00 - 22:00',
    ]);

    $makanan = Category::create(['nama_kategori' => 'Makanan']);
    $minuman = Category::create(['nama_kategori' => 'Minuman']);

    Menu::create([
        'category_id' => $makanan->id,
        'name' => 'Nasi Goreng',
        'description' => 'Nasi goreng spesial dengan bumbu rahasia',
        'price' => 25000,
        'image' => 'nasi_goreng.jpg',
        'is_available' => true,
    ]);

    Menu::create([
        'category_id' => $minuman->id,
        'name' => 'Es Teh Manis',
        'description' => 'Segelas es teh manis yang menyegarkan',
        'price' => 5000,
        'image' => 'es_teh_manis.jpg',
        'is_available' => true,
    ]);

    }
    
 }