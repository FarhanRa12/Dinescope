@php
    /** @var \Illuminate\Database\Eloquent\Collection<int, \App\Models\Menu> $menus */
    /** @var \Illuminate\Database\Eloquent\Collection<int, \App\Models\Category> $categories */
    /** @var \Illuminate\Database\Eloquent\Collection<int, \App\Models\Review> $reviews */

    $totalRestoReviews = $reviews->count();
    $avgRestoRating = $totalRestoReviews > 0 ? number_format($reviews->avg('rating'), 1, ',', '.') : '0,0';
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
                    <a href="{{ route('reviews.index') }}" class="text-[#8E7D70] hover:text-[#D5C7BA] transition">Rating & Ulasan</a>
                    <a href="{{ route('reviews.my') }}" class="text-[#8E7D70] hover:text-[#D5C7BA] transition">Ulasan saya</a>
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

            <div class="lg:col-span-6 grid grid-cols-12 gap-3 h-[230px]">
                <div class="col-span-5 h-full rounded-xl overflow-hidden bg-[#180F0A]">
                    <img src="{{ asset('images/galeri-1.jpg') }}" alt="Suasana Restoran" class="w-full h-full object-cover">
                </div>
                <div class="col-span-7 grid grid-rows-2 gap-3 h-full">
                    <div class="rounded-xl overflow-hidden bg-[#180F0A]">
                        <img src="{{ asset('images/galeri-2.jpg') }}" alt="Interior Restoran" class="w-full h-full object-cover">
                    </div>
                    <div class="relative rounded-xl overflow-hidden bg-[#180F0A]">
                        <img src="{{ asset('images/galeri-3.jpg') }}" alt="Galeri Dinescope" class="w-full h-full object-cover">
                        <button type="button" class="absolute bottom-3 right-3 bg-white hover:bg-neutral-100 text-[#241910] text-[11px] font-semibold px-4 py-1.5 rounded-full shadow">
                            Lihat 24 foto
                        </button>
                    </div>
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
                <a href="#section-ulasan" id="tab-ulasan" onclick="setActiveTab('ulasan')"
                   class="pb-3.5 font-medium text-[#7D6C5E] hover:text-[#D5C7BA] border-b-2 border-transparent transition">
                    Ulasan (<span id="tab-total-reviews">{{ $totalRestoReviews }}</span>)
                </a>
                <a href="{{ route('reviews.index') }}" class="pb-3.5 font-medium text-[#7D6C5E] hover:text-[#D5C7BA] transition">
                    Semua ulasan
                </a>
            </div>

            <div class="pb-2.5">
                @auth
                    <button type="button" onclick="openReviewModal()"
                        class="px-4 py-2 rounded-lg bg-[#B88935] hover:bg-[#C7963E] text-white text-[12.5px] font-semibold transition">
                        + Tulis Ulasan
                    </button>
                @else
                    <a href="{{ route('login') }}"
                        class="inline-block px-4 py-2 rounded-lg border border-[#B88935] text-[#C89D4C] hover:bg-[#2F1E14] text-[12.5px] font-semibold transition">
                        Masuk untuk Mengulas
                    </a>
                @endauth
            </div>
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
                        <option value="4.8" {{ request('rating') == '4.8' ? 'selected' : '' }}>★ 4,8 ke atas</option>
                        <option value="4.5" {{ request('rating') == '4.5' ? 'selected' : '' }}>★ 4,5 ke atas</option>
                        <option value="4.0" {{ request('rating') == '4.0' ? 'selected' : '' }}>★ 4,0 ke atas</option>
                    </select>

                    @if(request()->hasAny(['q', 'category', 'rating']))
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
                                        $fileName = $menu->image ? basename($menu->image) : null;

                                        if (!$fileName) {
                                            $imgSrc = $fallbackImg;
                                        } elseif (\Illuminate\Support\Str::startsWith($menu->image, ['http://', 'https://'])) {
                                            $imgSrc = $menu->image;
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

        {{-- MEMANGGIL FILE ULASAN TERPISAH --}}
        @include('menus._ulasan')
    </main>

    <!-- POP-UP MODAL PEMBERIAN RATING & ULASAN (SESUAI PROPOSAL) -->
    @auth
        <div id="review-modal" class="fixed inset-0 z-50 hidden items-center justify-center bg-black/70 px-4">
            <div class="w-full max-w-[480px] rounded-[22px] bg-[#2B1D13] border border-[#5A4433] p-6 shadow-2xl">
                <div class="flex items-center justify-between mb-2">
                    <h3 class="text-[20px] font-extrabold text-[#F5EFE6]">Bagaimana Pendapatmu?</h3>
                    <button type="button" onclick="closeReviewModal()" class="text-[#9E9389] hover:text-white text-xl leading-none">×</button>
                </div>
                <p class="text-[11.5px] text-[#9E9389] mb-4">Ulasan yang dikirim bersifat permanen dan tidak dapat diubah atau dihapus.</p>

                <form id="modal-review-form" class="space-y-4">
                    <div>
                        <label for="modal_menu_id" class="block text-[12px] font-semibold text-[#D5C7BA] mb-1">Pilih Menu</label>
                        <select id="modal_menu_id" name="menu_id" required
                            class="w-full rounded-xl bg-[#241910] border border-[#4A382B] px-3.5 py-2.5 text-[13px] text-[#F5EFE6] focus:border-[#C89D4C] focus:outline-none">
                            <option value="">-- Pilih Menu yang Dinilai --</option>
                            @foreach($menus as $m)
                                <option value="{{ $m->id }}">{{ $m->name }}</option>
                            @endforeach
                        </select>
                    </div>

                    <div>
                        <label for="modal_taste_rating" class="block text-[12px] font-semibold text-[#D5C7BA] mb-1">Bagaimana rasa dan kualitas menu ini?</label>
                        <select id="modal_taste_rating" name="taste_rating" required
                            class="w-full rounded-xl bg-[#241910] border border-[#4A382B] px-3.5 py-2.5 text-[13px] text-[#FACC15] font-semibold focus:border-[#C89D4C] focus:outline-none">
                            <option value="5">★★★★★ (5 - Sangat Enak)</option>
                            <option value="4">★★★★☆ (4 - Enak)</option>
                            <option value="3">★★★☆☆ (3 - Cukup)</option>
                            <option value="2">★★☆☆☆ (2 - Kurang)</option>
                            <option value="1">★☆☆☆☆ (1 - Tidak Enak)</option>
                        </select>
                    </div>

                    <div>
                        <label for="modal_presentation_rating" class="block text-[12px] font-semibold text-[#D5C7BA] mb-1">Bagaimana penyajian menu ini?</label>
                        <select id="modal_presentation_rating" name="presentation_rating" required
                            class="w-full rounded-xl bg-[#241910] border border-[#4A382B] px-3.5 py-2.5 text-[13px] text-[#FACC15] font-semibold focus:border-[#C89D4C] focus:outline-none">
                            <option value="5">★★★★★ (5 - Sangat Menarik)</option>
                            <option value="4">★★★★☆ (4 - Menarik)</option>
                            <option value="3">★★★☆☆ (3 - Cukup)</option>
                            <option value="2">★★☆☆☆ (2 - Kurang)</option>
                            <option value="1">★☆☆☆☆ (1 - Tidak Menarik)</option>
                        </select>
                    </div>

                    <div>
                        <label for="modal_comment" class="block text-[12px] font-semibold text-[#D5C7BA] mb-1">Tulis Ulasanmu</label>
                        <textarea id="modal_comment" name="comment" rows="3" maxlength="500" required placeholder="Ceritakan pengalamanmu..."
                            class="w-full rounded-xl bg-[#241910] border border-[#4A382B] px-3.5 py-2.5 text-[13px] text-[#F5EFE6] placeholder-[#7C6D62] focus:border-[#C89D4C] focus:outline-none"></textarea>
                    </div>

                    <p id="modal-review-feedback" class="text-[12px]"></p>

                    <div class="flex items-center justify-end gap-3 pt-2">
                        <button type="button" onclick="closeReviewModal()" class="px-4 py-2 text-[13px] text-[#C8BDB3] hover:text-white">
                            Tutup
                        </button>
                        <button type="submit" id="modal-submit-btn" class="px-5 py-2 rounded-xl bg-[#B88935] hover:bg-[#C89D4C] text-white text-[13px] font-bold transition">
                            Kirim Ulasan
                        </button>
                    </div>
                </form>
            </div>
        </div>
    @endauth

    <!-- SCRIPT PINDAH TAB AKTIF & POP-UP ULASAN API -->
    <script>
        function setActiveTab(tab) {
            const tabMenu = document.getElementById('tab-menu');
            const tabUlasan = document.getElementById('tab-ulasan');

            if (tab === 'ulasan') {
                tabUlasan.className = 'pb-3.5 font-semibold text-[#C89D4C] border-b-2 border-[#C89D4C] transition';
                tabMenu.className   = 'pb-3.5 font-medium text-[#7D6C5E] hover:text-[#D5C7BA] border-b-2 border-transparent transition';
            } else {
                tabMenu.className   = 'pb-3.5 font-semibold text-[#C89D4C] border-b-2 border-[#C89D4C] transition';
                tabUlasan.className = 'pb-3.5 font-medium text-[#7D6C5E] hover:text-[#D5C7BA] border-b-2 border-transparent transition';
            }
        }

        if (window.location.hash === '#section-ulasan' || new URLSearchParams(window.location.search).has('q_ulasan') || new URLSearchParams(window.location.search).has('bintang')) {
            setActiveTab('ulasan');
        }

        function openReviewModal() {
            const modal = document.getElementById('review-modal');
            if (modal) {
                modal.classList.remove('hidden');
                modal.classList.add('flex');
            }
        }

        function closeReviewModal() {
            const modal = document.getElementById('review-modal');
            if (modal) {
                modal.classList.add('hidden');
                modal.classList.remove('flex');
            }
        }

        document.addEventListener('DOMContentLoaded', () => {
            const modalForm = document.getElementById('modal-review-form');
            if (!modalForm) return;

            modalForm.addEventListener('submit', async (e) => {
                e.preventDefault();

                const btn = document.getElementById('modal-submit-btn');
                const feedback = document.getElementById('modal-review-feedback');
                const fd = new FormData(modalForm);

                const payload = {
                    menu_id: Number(fd.get('menu_id')),
                    taste_rating: Number(fd.get('taste_rating')),
                    presentation_rating: Number(fd.get('presentation_rating')),
                    comment: fd.get('comment'),
                };

                btn.disabled = true;
                btn.textContent = 'Mengirim...';

                try {
                    const response = await fetch('/api/reviews', {
                        method: 'POST',
                        headers: {
                            'Content-Type': 'application/json',
                            'Accept': 'application/json',
                            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content,
                        },
                        body: JSON.stringify(payload),
                    });

                    const result = await response.json();

                    if (!response.ok) {
                        const msg = result.errors ? Object.values(result.errors)[0][0] : (result.message || 'Gagal mengirim ulasan.');
                        feedback.className = 'text-[12px] text-red-400';
                        feedback.textContent = msg;
                        return;
                    }

                    // 1. Update rating kartu menu terkait
                    const { menu_id, average_rating, total_reviews } = result.data.menu_rating;
                    const cardRating = document.getElementById(`menu-card-rating-${menu_id}`);
                    if (cardRating) {
                        cardRating.querySelector('.menu-avg-val').textContent = Number(average_rating).toFixed(1).replace('.', ',');
                        cardRating.querySelector('.menu-count-val').textContent = `${total_reviews} ulasan`;
                    }

                    // 2. Update rating & jumlah ulasan di Hero Banner dan Tab
                    const heroAvg = document.getElementById('hero-avg-rating');
                    const heroTotal = document.getElementById('hero-total-reviews');
                    const tabTotal = document.getElementById('tab-total-reviews');
                    const nextTotal = Number(heroTotal?.dataset.count || 0) + 1;

                    if (heroAvg) {
                        heroAvg.textContent = `★ ${Number(result.data.restaurant_average_rating).toFixed(1).replace('.', ',')}`;
                    }
                    if (heroTotal) {
                        heroTotal.dataset.count = nextTotal;
                        heroTotal.textContent = nextTotal;
                    }
                    if (tabTotal) {
                        tabTotal.textContent = nextTotal;
                    }

                    modalForm.reset();
                    feedback.textContent = '';
                    closeReviewModal();
                } catch (err) {
                    feedback.className = 'text-[12px] text-red-400';
                    feedback.textContent = 'Terjadi kesalahan koneksi saat menghubungi API.';
                } finally {
                    btn.disabled = false;
                    btn.textContent = 'Kirim Ulasan';
                }
            });
        });
    </script>
</body>
</html>
