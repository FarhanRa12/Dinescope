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
        $ratingVal = $menu->reviews_avg_rating ? number_format($menu->reviews_avg_rating, 1, ',', '.') : '4,9';
    @endphp
    <div class="max-w-[1000px] mx-auto px-6 pt-8">
        <div class="text-[12.5px] flex items-center gap-2 mb-6">
            <a href="{{ route('menus.index') }}" class="text-[#B88935] hover:underline">← Kembali ke Katalog</a>
            <span class="text-[#8E7D70]">/</span>
            <span class="text-[#C8BDB3]">{{ $menu->category->nama_kategori ?? 'Menu' }}</span>
            <span class="text-[#8E7D70]">/</span>
            <span class="text-[#F5EFE6] font-medium">{{ $menu->name }}</span>
        </div>

        <div class="rounded-[22px] border border-[#5A4433] bg-[#2B1D13] p-6 md:p-8 grid grid-cols-1 md:grid-cols-12 gap-8 items-center">
            <div class="md:col-span-5 bg-white rounded-2xl p-6 h-[280px] flex items-center justify-center">
                <img src="{{ $menu->image ? asset('storage/' . $menu->image) : 'https://placehold.co/400x300/ffffff/241910?text=No+Image' }}"
                     alt="{{ $menu->name }}" class="max-h-full max-w-full object-contain">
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

        @if($relatedMenus->isNotEmpty())
            <div class="mt-12">
                <h2 class="text-[18px] font-bold text-[#B48A3E] mb-4">Menu Lainnya di {{ $menu->category->nama_kategori ?? 'Kategori Ini' }}</h2>
                <div class="grid grid-cols-2 md:grid-cols-4 gap-4">
                    @foreach($relatedMenus as $item)
                        <a href="{{ route('menus.show', $item) }}" class="bg-white rounded-xl p-3.5 block hover:-translate-y-1 transition">
                            <img src="{{ $item->image ? asset('storage/' . $item->image) : 'https://placehold.co/300x200/ffffff/241910?text=No+Image' }}"
                                 class="w-full h-24 object-contain mb-2">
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