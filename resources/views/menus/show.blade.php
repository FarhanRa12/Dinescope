<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $menu->name }} - Dinescope</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <style>body { background-color: #241910; color: #F5EFE6; font-family: 'Plus Jakarta Sans', sans-serif; }</style>
</head>
<body class="antialiased min-h-screen pb-20">
    @php
        $ratingVal = $menu->reviews_avg_rating ? number_format($menu->reviews_avg_rating, 1, ',', '.') : '0,0';
    @endphp
    <div class="max-w-[1000px] mx-auto px-6 pt-8">
        <!-- Breadcrumb -->
        <div class="text-[12.5px] flex items-center gap-2 mb-6">
            <a href="{{ route('menus.index') }}" class="text-[#B88935] hover:underline">← Kembali ke Katalog</a>
            <span class="text-[#8E7D70]">/</span>
            <span class="text-[#C8BDB3]">{{ $menu->category->nama_kategori ?? 'Menu' }}</span>
            <span class="text-[#8E7D70]">/</span>
            <span class="text-[#F5EFE6] font-medium">{{ $menu->name }}</span>
        </div>

        <!-- Kartu Detail Utama Menu -->
        <div class="rounded-[22px] border border-[#5A4433] bg-[#2B1D13] p-6 md:p-8 grid grid-cols-1 md:grid-cols-12 gap-8 items-center">
            @php
                $mainFallback = 'https://placehold.co/400x300/2B1D13/F5EFE6?text=' . urlencode($menu->name);
                $mainPath = $menu->image ? ltrim($menu->image, '/') : null;
                $mainImgSrc = !$mainPath
                    ? $mainFallback
                    : (\Illuminate\Support\Str::startsWith($mainPath, ['http://', 'https://'])
                        ? $mainPath
                        : asset('storage/' . $mainPath));
            @endphp
            <!-- BAGIAN 1 YANG DISESUAIKAN: Foto Utama Penuh (object-cover) -->
            <div class="md:col-span-5 bg-[#180F0A] rounded-2xl overflow-hidden h-[280px] w-full">
                <img src="{{ $mainImgSrc }}"
                     onerror="this.onerror=null;this.src='{{ $mainFallback }}';"
                     alt="{{ $menu->name }}"
                     class="w-full h-full object-cover">
            </div>

            <div class="md:col-span-7 space-y-4">
                <div class="flex items-center gap-2">
                    <span class="inline-block bg-[#B88935]/20 border border-[#B88935] text-[#E0B35C] text-[11px] font-bold px-3 py-1 rounded-full">
                        {{ $menu->category->nama_kategori ?? 'Umum' }}
                    </span>
                    <span class="inline-block {{ $menu->is_available ? 'bg-emerald-900/60 text-emerald-300 border-emerald-600' : 'bg-red-900/60 text-red-300 border-red-600' }} border text-[11px] font-semibold px-3 py-1 rounded-full">
                        {{ $menu->is_available ? 'Tersedia' : 'Stok Habis' }}
                    </span>
                </div>

                <h1 class="text-[30px] font-extrabold text-[#F5EFE6] leading-tight">{{ $menu->name }}</h1>

                <div class="flex items-center gap-3 text-[13.5px]">
                    <span class="font-bold text-[#E0B35C]">★ {{ $ratingVal }}</span>
                    <span class="text-[#A8988A]">({{ $menu->reviews_count }} ulasan pengunjung)</span>
                </div>

                <p class="text-[24px] font-extrabold text-[#B48A3E]">
                    Rp{{ number_format($menu->price, 0, ',', '.') }}
                </p>

                <p class="text-[#D8CFC6] text-[14px] leading-relaxed pt-2 border-t border-[#4A382B]">
                    {{ $menu->description }}
                </p>
            </div>
        </div>

        <!-- POSISI TEPATNYA DI SINI: RATA-RATA REVIEW, FORM ULASAN & RIWAYAT REVIEW -->
        <div class="mt-10 pt-8 border-t border-[#4A382B]">
            <div class="flex flex-wrap items-center justify-between gap-4 mb-6">
                <div>
                    <h2 class="text-[20px] font-bold text-[#B48A3E]">Riwayat & Daftar Review Menu Ini</h2>
                    <p class="text-[12.5px] text-[#C8BDB3] mt-0.5">
                        Rata-rata rating: <strong class="text-[#FACC15]">★ {{ $ratingVal }}</strong> ({{ $menu->reviews_count }} ulasan)
                    </p>
                </div>
            </div>

            {{-- Form Ulasan Khusus Menu Ini --}}
            @include('reviews._form')

            {{-- Daftar Riwayat Review Menu Ini --}}
            <div class="grid grid-cols-1 md:grid-cols-2 gap-5">
                @forelse($menu->reviews()->with('user')->latest()->get() as $rev)
                    <div class="rounded-[18px] bg-[#3A2D23] p-5 flex flex-col justify-between">
                        <div>
                            <div class="flex items-center gap-3.5">
                                <div class="w-11 h-11 rounded-full bg-[#D9D9D9] shrink-0"></div>
                                <div>
                                    <h4 class="text-[#F5EFE6] font-bold text-[15px]">{{ $rev->user->name ?? 'Pengunjung' }}</h4>
                                    <span class="text-[11px] text-[#9E9389]">{{ $rev->created_at->format('H:i') }} · {{ $rev->created_at->diffForHumans() }}</span>
                                </div>
                            </div>

                            <div class="flex items-center gap-1 mt-3">
                                @for($i = 1; $i <= 5; $i++)
                                    <span class="text-[16px] {{ $i <= $rev->rating ? 'text-[#FACC15]' : 'text-[#8E8E8E]' }}">★</span>
                                @endfor
                            </div>
                        </div>
                        <p class="text-[#F5EFE6] text-[12.5px] mt-3">{{ $rev->comment }}</p>
                    </div>
                @empty
                    <p class="text-[#C8BDB3] text-[13px] col-span-2">Belum ada riwayat review untuk menu ini. Jadilah yang pertama mengulas!</p>
                @endforelse
            </div>
        </div>

        <!-- Menu Lainnya di Kategori Ini -->
        @if($relatedMenus->isNotEmpty())
            <div class="mt-12 pt-8 border-t border-[#4A382B]">
                <h2 class="text-[18px] font-bold text-[#B48A3E] mb-4">Menu Lainnya di {{ $menu->category->nama_kategori ?? 'Kategori Ini' }}</h2>
                <div class="grid grid-cols-2 md:grid-cols-4 gap-4">
                    @foreach($relatedMenus as $item)
                        @php
                            $relFallback = 'https://placehold.co/300x200/2B1D13/F5EFE6?text=' . urlencode($item->name);
                            $relPath = $item->image ? ltrim($item->image, '/') : null;
                            $relImgSrc = !$relPath
                                ? $relFallback
                                : (\Illuminate\Support\Str::startsWith($relPath, ['http://', 'https://'])
                                    ? $relPath
                                    : asset('storage/' . $relPath));
                        @endphp
                        <!-- BAGIAN 2 YANG DISESUAIKAN: Foto Kartu Menu Lainnya Penuh (object-cover) -->
                        <a href="{{ route('menus.show', $item) }}" class="bg-white rounded-xl p-3.5 block hover:-translate-y-1 transition">
                            <div class="w-full h-24 rounded-lg overflow-hidden bg-[#F5EFE6] mb-2">
                                <img src="{{ $relImgSrc }}"
                                     onerror="this.onerror=null;this.src='{{ $relFallback }}';"
                                     alt="{{ $item->name }}"
                                     class="w-full h-full object-cover">
                            </div>
                            <h4 class="text-[#1A1A1A] font-bold text-[13px] truncate">{{ $item->name }}</h4>
                            <p class="text-[#6E6E6E] text-[12px] font-semibold mt-1">Rp{{ number_format($item->price, 0, ',', '.') }}</p>
                        </a>
                    @endforeach
                </div>
            </div>
        @endif
    </div>
</body>
</html>