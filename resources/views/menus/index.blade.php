@php
    /** @var \Illuminate\Database\Eloquent\Collection<int, \App\Models\Menu> $menus */
    /** @var \Illuminate\Database\Eloquent\Collection<int, \App\Models\Category> $categories */
    /** @var \Illuminate\Database\Eloquent\Collection<int, \App\Models\Review> $reviews */

    $totalRestoReviews = $reviews->count();
    $avgRestoRating = $totalRestoReviews > 0 ? number_format($reviews->avg('rating'), 1, ',', '.') : '0,0';
    $isMenuFiltered = request()->filled('q') || request()->filled('category') || request()->filled('rating');
@endphp

<!DOCTYPE html>
<html lang="id" class="scroll-smooth">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Dinescope - Katalog Menu</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:ital,wght@0,400;0,500;0,600;0,700;0,800;1,400&display=swap" rel="stylesheet">
    <style>
        body { background-color: #241910; color: #F5EFE6; font-family: 'Plus Jakarta Sans', sans-serif; }
    </style>
</head>
<body class="antialiased min-h-screen pb-20">

    <!-- NAVBAR -->
    <header class="border-b border-[#3D2B1F]">
        <div class="max-w-[1200px] mx-auto px-6 h-[76px] flex items-center justify-between gap-4">
            <div class="flex items-center gap-12">
                <a href="{{ route('menus.index') }}" class="shrink-0 flex items-center">
                    <img src="{{ asset('images/dine-scope.png') }}" alt="Dinescope Logo" class="h-[46px] w-auto object-contain">
                </a>
                <nav class="hidden md:flex items-center gap-8 text-[13.5px] font-medium">
                    <a href="{{ route('menus.index') }}" class="text-[#C89D4C] hover:text-[#E0B35C] transition">Jelajah restoran</a>
                    <a href="{{ route('reviews.my') }}" class="text-[#8E7D70] hover:text-[#D5C7BA] transition">Ulasan saya</a>
                    <a href="{{ route('about') }}" class="text-[#8E7D70] hover:text-[#D5C7BA] transition">About Us</a>
                </nav>
            </div>

            <!-- Form Pencarian & Autentikasi / Profil -->
            <div class="flex items-center gap-3.5">
                <form action="{{ route('menus.index') }}" method="GET" class="relative w-[200px] sm:w-[280px]">
                    @if(request('category')) <input type="hidden" name="category" value="{{ request('category') }}"> @endif
                    @if(request('rating')) <input type="hidden" name="rating" value="{{ request('rating') }}"> @endif
                    <svg class="w-4 h-4 text-[#5A5A5A] absolute left-3.5 top-1/2 -translate-y-1/2" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                        <circle cx="11" cy="11" r="7"/><path d="m20 20-3.5-3.5"/>
                    </svg>
                    <input type="text" name="q" value="{{ request('q') }}" placeholder="Cari makanan"
                        class="w-full h-[38px] pl-10 pr-4 rounded-lg bg-[#F5F5F4] text-[#1E1E1E] placeholder-[#7A7A7A] text-[13px] focus:outline-none">
                </form>

                @auth
                    <a href="{{ route('profile.index') }}" title="Profil Saya"
                        class="h-[38px] px-3.5 rounded-full border border-[#B88935] flex items-center gap-2 text-[#F5EFE6] hover:bg-[#2F1E14] transition">
                        <svg class="w-4 h-4 text-[#C89D4C]" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24">
                            <circle cx="12" cy="8.5" r="3.2"/><path d="M5.5 19.5c1.5-3.2 4-4.5 6.5-4.5s5 1.3 6.5 4.5"/>
                        </svg>
                        <span class="hidden sm:inline text-[12.5px] font-semibold max-w-[110px] truncate">{{ Auth::user()->name }}</span>
                    </a>

                    <form action="{{ route('logout') }}" method="POST" class="inline">
                        @csrf
                        <button type="submit" class="h-[38px] px-4 rounded-lg border border-[#5A4433] hover:border-red-400/60 text-[#C8BDB3] hover:text-red-300 text-[12.5px] font-medium transition">
                            Logout
                        </button>
                    </form>
                @else
                    <a href="{{ route('login') }}" class="h-[38px] px-7 rounded-lg bg-[#B88935] hover:bg-[#C7963E] text-white text-[13px] font-semibold flex items-center transition">
                        Masuk
                    </a>

                    <a href="{{ route('login') }}" aria-label="Profil" class="w-[38px] h-[38px] rounded-full border border-[#B88935] flex items-center justify-center text-[#F5EFE6] hover:bg-[#2F1E14] transition">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="1.6" viewBox="0 0 24 24">
                            <circle cx="12" cy="8.5" r="3.2"/><path d="M5.5 19.5c1.5-3.2 4-4.5 6.5-4.5s5 1.3 6.5 4.5"/>
                        </svg>
                    </a>
                @endauth
            </div>
        </div>
    </header>

    <main class="max-w-[1200px] mx-auto px-6">
        <!-- BREADCRUMB -->
        <div class="py-5 text-[12.5px] flex items-center gap-2">
            <a href="{{ route('menus.index') }}" class="text-[#B88935] hover:underline">Beranda</a>
            <span class="text-[#8E7D70]">/</span>
            <span class="text-[#F5EFE6] font-medium">Makanan</span>
        </div>

        <!-- HERO BANNER CARD -->
        <section class="rounded-[22px] border border-[#5A4433] bg-gradient-to-r from-[#2D1D13] via-[#271910] to-[#23160E] p-6 md:p-7 grid grid-cols-1 lg:grid-cols-12 gap-6 items-center">
            <div class="lg:col-span-6 flex flex-col items-start justify-between space-y-5">
                <span class="inline-block bg-white text-[#241910] text-[10px] font-extrabold tracking-wider uppercase px-3.5 py-1.5 rounded-full">
                    PILIHAN PENCINTA KULINER
                </span>
                <div>
                    <h1 class="text-[36px] md:text-[40px] font-extrabold tracking-tight text-[#B48A3E] leading-none">DINESCOPE</h1>
                    <p class="italic text-[#D8CFC6] text-[13.5px] mt-2">Rasa yang enak, cerita yang layak dibagikan.</p>
                </div>
                <div class="flex flex-wrap items-center gap-2.5 text-[13px] pt-1">
                    <span id="hero-avg-rating" class="font-bold text-white flex items-center gap-1">★ {{ $avgRestoRating }}</span>
                    <span class="text-[#A8988A]">
                        <span id="hero-total-reviews" data-count="{{ $totalRestoReviews }}">{{ $totalRestoReviews }}</span> ulasan · Fusion & comfort food · Rp35–85 ribu
                    </span>
                </div>
                <div class="flex flex-wrap items-center gap-8 pt-1">
                    <div class="flex items-center gap-1.5 text-[12.5px] text-[#E5DDD5]">
                        <svg class="w-4 h-4 text-[#A8988A]" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24">
                            <path d="M12 21s-6-5.33-6-10a6 6 0 1 1 12 0c0 4.67-6 10-6 10Z"/><circle cx="12" cy="11" r="2"/>
                        </svg>
                        <span>Braga, Jawa Barat</span>
                    </div>
                    <span class="bg-white text-[#241910] text-[11.5px] font-semibold px-4 py-1.5 rounded-full">Buka · 10.00–22.00</span>
                </div>
            </div>

            <!-- INTERIOR RESTORAN & EKSTERIOR DINESCOPE -->
            <div class="lg:col-span-6 grid grid-cols-1 sm:grid-cols-2 gap-3 h-[230px]">
                <div class="relative rounded-xl overflow-hidden bg-[#180F0A] h-full group">
                    <img src="{{ asset('images/interior.jpg') }}"
                         onerror="this.onerror=null;this.src='https://images.unsplash.com/photo-1517248135467-4c7edcad34c4?auto=format&fit=crop&w=800&q=80';"
                         alt="Interior Restoran"
                         class="w-full h-full object-cover group-hover:scale-105 transition duration-300">
                    <span class="absolute bottom-3 left-3 bg-black/65 backdrop-blur-sm text-[#F5EFE6] text-[11px] font-semibold px-3 py-1 rounded-full">
                        Interior Restoran
                    </span>
                </div>

                <div class="relative rounded-xl overflow-hidden bg-[#180F0A] h-full group">
                    <img src="{{ asset('images/eksterior.jpg') }}"
                         onerror="this.onerror=null;this.src='https://images.unsplash.com/photo-1555396273-367ea4eb4db5?auto=format&fit=crop&w=800&q=80';"
                         alt="Eksterior Dinescope"
                         class="w-full h-full object-cover group-hover:scale-105 transition duration-300">
                    <span class="absolute bottom-3 left-3 bg-black/65 backdrop-blur-sm text-[#F5EFE6] text-[11px] font-semibold px-3 py-1 rounded-full">
                        Eksterior Dinescope
                    </span>
                </div>
            </div>
        </section>

        <!-- SUB-NAVIGATION TABS -->
        <section class="mt-6 border-b border-[#4A382B] flex flex-wrap items-center justify-between gap-4">
            <div class="flex items-center gap-8 text-[13.5px]">
                <a href="#section-menu" id="tab-menu" onclick="setActiveTab('menu')"
                   class="pb-3.5 font-semibold text-[#C89D4C] border-b-2 border-[#C89D4C] transition">
                    Menu & rating
                </a>
                <a href="{{ $isMenuFiltered ? route('menus.index') . '#section-ulasan' : '#section-ulasan' }}"
                   id="tab-ulasan"
                   @unless($isMenuFiltered) onclick="setActiveTab('ulasan')" @endunless
                   class="pb-3.5 font-medium text-[#7D6C5E] hover:text-[#D5C7BA] border-b-2 border-transparent transition">
                    Ulasan (<span id="tab-total-reviews">{{ $totalRestoReviews }}</span>)
                </a>
                <a href="{{ $isMenuFiltered ? route('menus.index') . '#section-info' : '#section-info' }}"
                   id="tab-info"
                   @unless($isMenuFiltered) onclick="setActiveTab('info')" @endunless
                   class="pb-3.5 font-medium text-[#7D6C5E] hover:text-[#D5C7BA] border-b-2 border-transparent transition">
                    Info restoran
                </a>
            </div>

            @guest
                <div class="pb-2.5">
                    <a href="{{ route('login') }}"
                        class="inline-block px-4 py-2 rounded-lg border border-[#B88935] text-[#C89D4C] hover:bg-[#2F1E14] text-[12.5px] font-semibold transition">
                        Masuk untuk Mengulas
                    </a>
                </div>
            @endguest
        </section>

        <!-- HEADER KATALOG + FILTER KATEGORI & RATING -->
        <section id="section-menu" class="mt-8 scroll-mt-6">
            <div class="flex flex-col md:flex-row md:items-end justify-between gap-4 mb-6">
                <div>
                    <h2 class="text-[22px] font-bold text-[#B48A3E] leading-tight">Mau coba yang mana?</h2>
                    <p class="text-[12.5px] text-[#C8BDB3] mt-1">Temukan menu favorit berdasarkan ulasan pengunjung.</p>
                </div>

                <!-- Filter Kategori & Rating -->
                <form action="{{ route('menus.index') }}" method="GET" class="flex flex-wrap items-center gap-2.5">
                    @if(request('q')) <input type="hidden" name="q" value="{{ request('q') }}"> @endif

                    <select name="category" onchange="this.form.submit()"
                        class="h-[36px] px-3.5 rounded-lg bg-[#2E2015] border border-[#5A4433] text-[#F5EFE6] text-[12px] focus:outline-none">
                        <option value="">Semua Kategori</option>
                        @foreach($categories as $cat)
                            <option value="{{ $cat->id }}" {{ request('category') == $cat->id ? 'selected' : '' }}>
                                {{ $cat->nama_kategori }}
                            </option>
                        @endforeach
                    </select>

                    <select name="rating" onchange="this.form.submit()"
                        class="h-[36px] px-3.5 rounded-lg bg-[#2E2015] border border-[#5A4433] text-[#F5EFE6] text-[12px] focus:outline-none">
                        <option value="">Semua Rating</option>
                        <option value="5" {{ (string) request('rating') === '5' ? 'selected' : '' }}>★ 5 (5,0)</option>
                        <option value="4" {{ (string) request('rating') === '4' ? 'selected' : '' }}>★ 4 (4,0 – 4,9)</option>
                        <option value="3" {{ (string) request('rating') === '3' ? 'selected' : '' }}>★ 3 (3,0 – 3,9)</option>
                        <option value="2" {{ (string) request('rating') === '2' ? 'selected' : '' }}>★ 2 (2,0 – 2,9)</option>
                        <option value="1" {{ (string) request('rating') === '1' ? 'selected' : '' }}>★ 1 (1,0 – 1,9)</option>
                    </select>

                    @if($isMenuFiltered)
                        <a href="{{ route('menus.index') }}" class="h-[36px] px-3.5 rounded-lg bg-[#3D2B1F] hover:bg-[#4E3728] text-[#E5DDD5] text-[12px] flex items-center">
                            Reset
                        </a>
                    @endif
                </form>
            </div>

            <!-- 4x2 MENU GRID TERPISAH PER KATEGORI -->
            @if($menus->isEmpty())
                <div class="rounded-2xl border border-[#4A382B] bg-[#2B1D13] p-12 text-center">
                    <p class="text-[#C8BDB3] text-[14px]">Menu tidak ditemukan.</p>
                </div>
            @else
                @php
                    $groupedMenus = $menus->groupBy(fn($item) => $item->category->nama_kategori ?? 'Lainnya');
                @endphp

                <div class="space-y-12">
                    @foreach ($groupedMenus as $kategoriNama => $items)
                        <div>
                            <div class="flex items-center justify-between mb-4 border-b border-[#3D2B1F] pb-2">
                                <h3 class="text-[18px] font-bold text-[#E0B35C]">{{ $kategoriNama }}</h3>
                                <span class="text-[12px] text-[#8E7D70]">{{ $items->count() }} menu</span>
                            </div>

                            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6">
                                @foreach ($items as $menu)
                                    @php
                                        $ratingVal = $menu->reviews_avg_rating ? number_format($menu->reviews_avg_rating, 1, ',', '.') : '0,0';
                                        $fallbackImg = 'https://placehold.co/400x300/2B1D13/F5EFE6?text=' . urlencode($menu->name);
                                        $imagePath = $menu->image ? ltrim($menu->image, '/') : null;
                                        $fileName = $imagePath ? basename($imagePath) : null;

                                        if (!$imagePath) {
                                            $imgSrc = $fallbackImg;
                                        } elseif (\Illuminate\Support\Str::startsWith($imagePath, ['http://', 'https://'])) {
                                            $imgSrc = $imagePath;
                                        } elseif (file_exists(public_path('storage/' . $imagePath))) {
                                            $imgSrc = asset('storage/' . $imagePath);
                                        } elseif (file_exists(public_path('storage/' . $fileName))) {
                                            $imgSrc = asset('storage/' . $fileName);
                                        } elseif (file_exists(public_path('images/' . $fileName))) {
                                            $imgSrc = asset('images/' . $fileName);
                                        } else {
                                            $imgSrc = $fallbackImg;
                                        }
                                    @endphp
                                    <a href="{{ route('menus.show', $menu) }}" class="group bg-white rounded-[16px] p-4 flex flex-col justify-between shadow-sm hover:-translate-y-1 transition duration-200">
                                        <div>
                                            <div class="w-full h-[145px] flex items-center justify-center overflow-hidden rounded-xl mb-3 bg-[#F5EFE6] relative">
                                                @if(!$menu->is_available)
                                                    <span class="absolute top-2 left-2 z-10 bg-red-600 text-white text-[9px] font-bold px-2 py-0.5 rounded-full">Habis</span>
                                                @endif
                                                <img src="{{ $imgSrc }}"
                                                    onerror="this.onerror=null;this.src='{{ $fallbackImg }}';"
                                                    alt="{{ $menu->name }}"
                                                    class="w-full h-full object-cover group-hover:scale-105 transition duration-300">
                                            </div>

                                            <h3 class="text-[#1A1A1A] font-bold text-[14px] leading-snug">{{ $menu->name }}</h3>
                                            <p class="text-[#6E6E6E] text-[10.5px] mt-1 line-clamp-1">{{ $menu->description }}</p>
                                        </div>

                                        <div class="flex items-center justify-between pt-4 mt-1">
                                            <span class="text-[#1A1A1A] font-bold text-[12.5px]">
                                                Rp{{ number_format($menu->price, 0, ',', '.') }}
                                            </span>
                                            <div id="menu-card-rating-{{ $menu->id }}" class="flex items-center gap-1 text-[11px]">
                                                <span class="text-[#F59E0B]">★</span>
                                                <span class="font-bold text-[#2B2B2B] menu-avg-val">{{ $ratingVal }}</span>
                                                <span class="text-[#8E8E8E] text-[10px] menu-count-val">{{ $menu->reviews_count }} ulasan</span>
                                            </div>
                                        </div>
                                    </a>
                                @endforeach
                            </div>
                        </div>
                    @endforeach
                </div>
            @endif
        </section>

        @unless($isMenuFiltered)
            {{-- MEMANGGIL FILE ULASAN TERPISAH --}}
            @include('menus._ulasan')

            {{-- MEMANGGIL FILE INFORMASI RESTORAN --}}
            @include('menus._info')
        @endunless
    </main>

    <!-- SCRIPT PINDAH TAB AKTIF -->
    <script>
        const isMenuFiltered = @json($isMenuFiltered);

        function setActiveTab(tab) {
            const tabMenu = document.getElementById('tab-menu');
            const tabUlasan = document.getElementById('tab-ulasan');
            const tabInfo = document.getElementById('tab-info');

            const activeClass = 'pb-3.5 font-semibold text-[#C89D4C] border-b-2 border-[#C89D4C] transition';
            const inactiveClass = 'pb-3.5 font-medium text-[#7D6C5E] hover:text-[#D5C7BA] border-b-2 border-transparent transition';

            tabMenu.className = inactiveClass;
            tabUlasan.className = inactiveClass;
            tabInfo.className = inactiveClass;

            if (tab === 'ulasan') {
                tabUlasan.className = activeClass;
            } else if (tab === 'info') {
                tabInfo.className = activeClass;
            } else {
                tabMenu.className = activeClass;
            }
        }

        if (!isMenuFiltered) {
            if (window.location.hash === '#section-info') {
                setActiveTab('info');
            } else if (window.location.hash === '#section-ulasan' || new URLSearchParams(window.location.search).has('q_ulasan') || new URLSearchParams(window.location.search).has('bintang')) {
                setActiveTab('ulasan');
            }
        }
    </script>
</body>
</html>