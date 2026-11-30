<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dinescope - Katalog Menu</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:ital,wght@0,400;0,500;0,600;0,700;0,800;1,400&display=swap" rel="stylesheet">
    <style>
        body {
            background-color: #21150E;
            color: #F5EFE6;
            font-family: 'Plus Jakarta Sans', sans-serif;
        }
    </style>
</head>
<body class="antialiased min-h-screen pb-20">

    @php
        $menus = [
            ['name' => 'Mix Platter', 'desc' => 'Keju melimpah, kulitnya renyah.', 'price' => 'Rp65.000', 'rating' => '4,9', 'reviews' => '42', 'img' => 'https://images.unsplash.com/photo-1626082927389-6cd097cdc6ec?auto=format&fit=crop&w=500&q=80'],
            ['name' => 'Brown Sugar Tea', 'desc' => 'Minuman Hilang Arah', 'price' => 'Rp48.000', 'rating' => '4,8', 'reviews' => '38', 'img' => 'https://images.unsplash.com/photo-1558857563-b371033873b8?auto=format&fit=crop&w=500&q=80'],
            ['name' => 'Matcha Latte', 'desc' => 'Minuman Wajib Anak Gen Z', 'price' => 'Rp55.000', 'rating' => '4,7', 'reviews' => '31', 'img' => 'https://images.unsplash.com/photo-1515823064-d6e0c04616a7?auto=format&fit=crop&w=500&q=80'],
            ['name' => 'Garden Salad', 'desc' => 'Sayuran segar, dressing ringan.', 'price' => 'Rp38.000', 'rating' => '4,6', 'reviews' => '19', 'img' => 'https://images.unsplash.com/photo-1512621776951-a57141f2eefd?auto=format&fit=crop&w=500&q=80'],
            ['name' => 'Fried rice', 'desc' => 'Nasi goreng Biasa aja', 'price' => 'Rp35.000', 'rating' => '4,9', 'reviews' => '42', 'img' => 'https://images.unsplash.com/photo-1603133872878-684f208fb84b?auto=format&fit=crop&w=500&q=80'],
            ['name' => 'Chicken Katsu', 'desc' => 'Keju melimpah, kulitnya renyah.', 'price' => 'Rp65.000', 'rating' => '4,9', 'reviews' => '42', 'img' => 'https://images.unsplash.com/photo-1604908176997-125f25cc6f3d?auto=format&fit=crop&w=500&q=80'],
            ['name' => 'Beef Carbonara Udon', 'desc' => 'Keju melimpah, kulitnya renyah.', 'price' => 'Rp65.000', 'rating' => '4,9', 'reviews' => '42', 'img' => 'https://images.unsplash.com/photo-1618841557871-b4664fbf0cb3?auto=format&fit=crop&w=500&q=80'],
            ['name' => 'Beef Abura Udon', 'desc' => 'Keju melimpah, kulitnya renyah.', 'price' => 'Rp65.000', 'rating' => '4,9', 'reviews' => '42', 'img' => 'https://images.unsplash.com/photo-1569718212165-3a8278d5f624?auto=format&fit=crop&w=500&q=80'],
        ];
    @endphp

    <!-- NAVBAR -->
    <header class="border-b border-[#3D2B1F]">
        <div class="max-w-[1200px] mx-auto px-6 h-[76px] flex items-center justify-between gap-4">
            <!-- Logo (Aset Lokal) & Nav Links -->
            <div class="flex items-center gap-12">
                <a href="#" class="shrink-0 flex items-center">
                    <img src="{{ asset('images/dine-scope.png') }}" alt="Dinescope Logo" class="h-[70px] w-auto object-contain">
                </a>

                <nav class="hidden md:flex items-center gap-8 text-[13.5px] font-medium">
                    <a href="#" class="text-[#C89D4C] hover:text-[#E0B35C] transition">Jelajah restoran</a>
                    <a href="#" class="text-[#8E7D70] hover:text-[#D5C7BA] transition">Ulasan saya</a>
                    <a href="#" class="text-[#8E7D70] hover:text-[#D5C7BA] transition">About Us</a>
                </nav>
            </div>

            <!-- Search Bar & Auth -->
            <div class="flex items-center gap-3.5">
                <form action="" method="GET" class="relative w-[240px] sm:w-[320px]">
                    <svg class="w-4 h-4 text-[#5A5A5A] absolute left-3.5 top-1/2 -translate-y-1/2" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                        <circle cx="11" cy="11" r="7"/><path d="m20 20-3.5-3.5"/>
                    </svg>
                    <input type="text" name="q" placeholder="Cari makanan"
                        class="w-full h-[38px] pl-10 pr-4 rounded-lg bg-[#F5F5F4] text-[#1E1E1E] placeholder-[#7A7A7A] text-[13px] focus:outline-none">
                </form>

                <button class="h-[38px] px-7 rounded-lg bg-[#B88935] hover:bg-[#C7963E] text-white text-[13px] font-semibold transition">
                    Masuk
                </button>

                <button aria-label="Profil" class="w-[38px] h-[38px] rounded-full border border-[#B88935] flex items-center justify-center text-[#F5EFE6] hover:bg-[#2F1E14] transition">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="1.6" viewBox="0 0 24 24">
                        <circle cx="12" cy="8.5" r="3.2"/><path d="M5.5 19.5c1.5-3.2 4-4.5 6.5-4.5s5 1.3 6.5 4.5"/>
                    </svg>
                </button>
            </div>
        </div>
    </header>

    <main class="max-w-[1200px] mx-auto px-6">
        <!-- BREADCRUMB -->
        <div class="py-5 text-[12.5px] flex items-center gap-2">
            <a href="#" class="text-[#B88935] hover:underline">Beranda</a>
            <span class="text-[#8E7D70]">/</span>
            <span class="text-[#F5EFE6] font-medium">Makanan</span>
        </div>

        <!-- HERO BANNER CARD -->
        <section class="rounded-[22px] border border-[#5A4433] bg-gradient-to-r from-[#2D1D13] via-[#271910] to-[#23160E] p-6 md:p-7 grid grid-cols-1 lg:grid-cols-12 gap-6 items-center">
            <!-- Left Info -->
            <div class="lg:col-span-6 flex flex-col items-start justify-between space-y-5">
                <span class="inline-block bg-white text-[#21150E] text-[10px] font-extrabold tracking-wider uppercase px-3.5 py-1.5 rounded-full">
                    PILIHAN PENCINTA KULINER
                </span>

                <div>
                    <h1 class="text-[36px] md:text-[40px] font-extrabold tracking-tight text-[#B48A3E] leading-none">
                        DINESCOPE
                    </h1>
                    <p class="italic text-[#D8CFC6] text-[13.5px] mt-2">
                        Rasa yang enak, cerita yang layak dibagikan.
                    </p>
                </div>

                <div class="flex flex-wrap items-center gap-2.5 text-[13px] pt-1">
                    <span class="font-bold text-white flex items-center gap-1">
                        <span class="text-white">★</span> 4,8
                    </span>
                    <span class="text-[#A8988A]">128 ulasan</span>
                    <span class="text-[#A8988A]">·</span>
                    <span class="text-[#A8988A]">Fusion &amp; comfort food</span>
                    <span class="text-[#A8988A]">·</span>
                    <span class="text-[#A8988A]">Rp35–85 ribu</span>
                </div>

                <div class="flex flex-wrap items-center gap-8 pt-1">
                    <div class="flex items-center gap-1.5 text-[12.5px] text-[#E5DDD5]">
                        <svg class="w-4 h-4 text-[#A8988A]" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24">
                            <path d="M12 21s-6-5.33-6-10a6 6 0 1 1 12 0c0 4.67-6 10-6 10Z"/><circle cx="12" cy="11" r="2"/>
                        </svg>
                        <span>Braga, Jawa Barat</span>
                    </div>

                    <span class="bg-white text-[#21150E] text-[11.5px] font-semibold px-4 py-1.5 rounded-full">
                        Buka · 10.00–22.00
                    </span>
                </div>
            </div>

            <!-- Right Gallery Grid (3 Aset Foto Lokal Anda) -->
            <div class="lg:col-span-6 grid grid-cols-12 gap-3 h-[230px]">
                <!-- Foto Kiri Tinggi -->
                <div class="col-span-5 h-full rounded-xl overflow-hidden bg-[#180F0A]">
                    <img src="{{ asset('images/galeri-1.jpg') }}"
                         alt="Suasana Restoran" class="w-full h-full object-cover">
                </div>

                <!-- 2 Foto Kanan Bertumpuk -->
                <div class="col-span-7 grid grid-rows-2 gap-3 h-full">
                    <div class="rounded-xl overflow-hidden bg-[#180F0A]">
                        <img src="{{ asset('images/galeri-2.jpg') }}"
                             alt="Interior Restoran" class="w-full h-full object-cover">
                    </div>

                    <div class="relative rounded-xl overflow-hidden bg-[#180F0A]">
                        <img src="{{ asset('images/galeri-3.jpg') }}"
                             alt="Galeri Dinescope" class="w-full h-full object-cover">
                        <button class="absolute bottom-3 right-3 bg-white hover:bg-neutral-100 text-[#21150E] text-[11px] font-semibold px-4 py-1.5 rounded-full shadow">
                            Lihat 24 foto
                        </button>
                    </div>
                </div>
            </div>
        </section>

        <!-- SUB-NAVIGATION TABS & ACTION -->
        <section class="mt-6 border-b border-[#4A382B] flex flex-wrap items-center justify-between gap-4">
            <div class="flex items-center gap-8 text-[13.5px]">
                <button class="pb-3.5 font-semibold text-[#C89D4C] border-b-2 border-[#C89D4C]">
                    Menu &amp; rating
                </button>
                <button class="pb-3.5 font-medium text-[#7D6C5E] hover:text-[#D5C7BA] transition">
                    Ulasan (128)
                </button>
                <button class="pb-3.5 font-medium text-[#7D6C5E] hover:text-[#D5C7BA] transition">
                    Info restoran
                </button>
            </div>

            <button class="mb-2.5 bg-white hover:bg-neutral-100 text-[#21150E] text-[12px] font-semibold px-4 py-2 rounded-lg flex items-center gap-2 transition">
                <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24">
                    <path d="M12 20.5s-7-4.35-7-10a4 4 0 0 1 7-2.65A4 4 0 0 1 19 10.5c0 5.65-7 10-7 10Z"/>
                </svg>
                <span>Simpan restoran</span>
            </button>
        </section>

        <!-- MENU CATALOG SECTION -->
        <section class="mt-8">
            <div class="flex items-end justify-between gap-4 mb-6">
                <div>
                    <h2 class="text-[22px] font-bold text-[#B48A3E] leading-tight">
                        Mau coba yang mana?
                    </h2>
                    <p class="text-[12.5px] text-[#C8BDB3] mt-1">
                        Temukan menu favorit berdasarkan ulasan pengunjung.
                    </p>
                </div>

                <a href="#" class="text-[11.5px] text-[#B48A3E] hover:underline flex items-center gap-1 mb-1">
                    <span>Lihat semua menu</span>
                    <svg class="w-3 h-3" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                        <path d="m6 9 6 6 6-6"/>
                    </svg>
                </a>
            </div>

            <!-- 4x2 MENU GRID -->
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6">
                @foreach ($menus as $menu)
                    <a href="#" class="group bg-white rounded-[16px] p-4 flex flex-col justify-between shadow-sm hover:-translate-y-1 transition duration-200">
                        <div>
                            <div class="w-full h-[145px] flex items-center justify-center overflow-hidden rounded-xl mb-3 bg-white">
                                <img src="{{ $menu['img'] }}" alt="{{ $menu['name'] }}"
                                     class="max-h-full max-w-full object-contain group-hover:scale-105 transition duration-300">
                            </div>

                            <h3 class="text-[#1A1A1A] font-bold text-[14px] leading-snug">
                                {{ $menu['name'] }}
                            </h3>
                            <p class="text-[#6E6E6E] text-[10.5px] mt-1 line-clamp-1">
                                {{ $menu['desc'] }}
                            </p>
                        </div>

                        <div class="flex items-center justify-between pt-4 mt-1">
                            <span class="text-[#1A1A1A] font-bold text-[12.5px]">
                                {{ $menu['price'] }}
                            </span>

                            <div class="flex items-center gap-1 text-[11px]">
                                <span class="text-[#4A4A4A]">★</span>
                                <span class="font-bold text-[#2B2B2B]">{{ $menu['rating'] }}</span>
                                <span class="text-[#8E8E8E] text-[10px]">{{ $menu['reviews'] }} ulasan</span>
                            </div>
                        </div>
                    </a>
                @endforeach
            </div>
        </section>
    </main>

</body>
</html>