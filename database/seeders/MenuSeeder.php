<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

class MenuSeeder extends Seeder
{
    public function run(): void
    {
        Schema::disableForeignKeyConstraints();
        DB::table('menus')->truncate();
        DB::table('categories')->truncate();
        Schema::enableForeignKeyConstraints();

        // 1. Insert Kategori
        $makananId = DB::table('categories')->insertGetId([
            'nama_kategori' => 'Makanan',
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        $minumanId = DB::table('categories')->insertGetId([
            'nama_kategori' => 'Minuman',
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        $snackId = DB::table('categories')->insertGetId([
            'nama_kategori' => 'Snack',
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        $dessertId = DB::table('categories')->insertGetId([
            'nama_kategori' => 'Dessert',
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        // 2. Insert Daftar Menu Makanan, Minuman, Snack & Dessert
        DB::table('menus')->insert([
            // --- MAKANAN ---
            [
                'category_id' => $makananId,
                'name' => 'Braga Smoked Beef Bibimbap',
                'description' => 'Nasi campur hangat dengan irisan daging sapi asap, telur mata sapi, dan aneka sayuran tumis berbumbu.',
                'price' => 58000,
                'image' => 'menus/makanan1.jpeg',
                'is_available' => true,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'category_id' => $makananId,
                'name' => 'Classic Pepperoni & Olive Pizza',
                'description' => 'Pizza tipis renyah dengan saus tomat spesial, keju mozzarella leleh, pepperoni, tomat ceri, zaitun hitam, dan daun basil.',
                'price' => 75000,
                'image' => 'menus/makanan2.jpeg',
                'is_available' => true,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'category_id' => $makananId,
                'name' => 'Spaghetti Beef Bolognese',
                'description' => 'Pasta spaghetti al dente yang disiram saus daging sapi cincang tomat khas Italia dengan taburan daun basil segar.',
                'price' => 48000,
                'image' => 'menus/makanan3.jpeg',
                'is_available' => true,
                'created_at' => now(),
                'updated_at' => now(),
            ],

            // --- MINUMAN ---
            [
                'category_id' => $minumanId,
                'name' => 'Iced Kopi Susu Gula Aren Braga',
                'description' => 'Perpaduan espresso house blend dengan susu segar creamy dan manisnya gula aren organik dingin.',
                'price' => 28000,
                'image' => 'menus/WhatsApp Image 2026-12-11 at 11.34.09.jpeg',
                'is_available' => true,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'category_id' => $minumanId,
                'name' => 'Iced Matcha Oat Latte',
                'description' => 'Uji matcha premium autentik yang dikocok lembut di atas susu oat dingin yang creamy.',
                'price' => 35000,
                'image' => 'menus/WhatsApp Image 2026-12-11 at 11.35.24.jpeg',
                'is_available' => true,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'category_id' => $minumanId,
                'name' => 'Brown Sugar Boba Fresh Milk',
                'description' => 'Susu segar dingin dengan mutiara tapioka kenyal yang dimasak dalam karamel gula aren pekat.',
                'price' => 32000,
                'image' => 'menus/WhatsApp Image 2026-12-11 at 11.39.08.jpeg',
                'is_available' => true,
                'created_at' => now(),
                'updated_at' => now(),
            ],

            // --- SNACK ---
            [
                'category_id' => $snackId,
                'name' => 'Spicy Seasoned French Fries',
                'description' => 'Kentang goreng renyah berbumbu gurih pedas, disajikan hangat dengan cocolan saus mayones dan saus sambal.',
                'price' => 25000,
                'image' => 'menus/snack1.jpeg',
                'is_available' => true,
                'created_at' => now(),
                'updated_at' => now(),
            ],

            // --- DESSERT ---
            [
                'category_id' => $dessertId,
                'name' => 'Classic Tiramisu Box',
                'description' => 'Lapisan lembut krim mascarpone dan biskuit ladyfinger beraroma kopi dengan taburan bubuk kakao premium.',
                'price' => 38000,
                'image' => 'menus/dessert1.jpeg',
                'is_available' => true,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'category_id' => $dessertId,
                'name' => 'Chocolate Ganache Cheesecake',
                'description' => 'Cheesecake lembut dengan dasar remahan biskuit renyah yang disiram lelehan saus cokelat hitam pekat.',
                'price' => 42000,
                'image' => 'menus/dessert2.jpeg',
                'is_available' => true,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'category_id' => $dessertId,
                'name' => 'Fluffy Berry Pancakes',
                'description' => 'Tumpukan pancake lembut dengan topping buah stroberi, blueberry segar, dan siraman sirup maple.',
                'price' => 40000,
                'image' => 'menus/dessert3.jpeg',
                'is_available' => true,
                'created_at' => now(),
                'updated_at' => now(),
            ],
        ]);
    }
}
