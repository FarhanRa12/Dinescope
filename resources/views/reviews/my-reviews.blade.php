<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Riwayat Ulasan Saya - Dinescope</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <style>body { background-color: #241910; color: #F5EFE6; font-family: 'Plus Jakarta Sans', sans-serif; }</style>
</head>
<body class="antialiased min-h-screen pb-20">
    <header class="border-b border-[#3D2B1F]">
        <div class="max-w-[1200px] mx-auto px-6 h-[76px] flex items-center justify-between">
            <div class="flex items-center gap-12">
                <a href="{{ route('menus.index') }}"><img src="{{ asset('images/dine-scope.png') }}" alt="Dinescope" class="h-[46px]"></a>
                <nav class="hidden md:flex items-center gap-8 text-[13.5px] font-medium">
                    <a href="{{ route('menus.index') }}" class="text-[#8E7D70] hover:text-[#D5C7BA]">Jelajah restoran</a>
                    <a href="{{ route('reviews.index') }}" class="text-[#8E7D70] hover:text-[#D5C7BA]">Rating & Ulasan</a>
                    <a href="{{ route('reviews.my') }}" class="text-[#C89D4C]">Ulasan saya</a>
                </nav>
            </div>
        </div>
    </header>

    <main class="max-w-[900px] mx-auto px-6 pt-8">
        <div class="flex flex-wrap items-center justify-between gap-4 mb-6">
            <div>
                <h1 class="text-[24px] font-extrabold text-[#B48A3E]">Riwayat Ulasan Saya</h1>
                <p class="text-[12.5px] text-[#C8BDB3] mt-1">
                    Kontribusi: <strong class="text-white">{{ $reviews->count() }} ulasan</strong> · Rata-rata rating Anda: ★ {{ number_format($avgUserRating, 1, ',', '.') }}
                </p>
            </div>
            <a href="{{ route('reviews.index') }}" class="px-4 py-2 rounded-lg bg-[#B88935] text-white text-[12.5px] font-semibold">
                + Tulis Ulasan Baru
            </a>
        </div>

        <div class="space-y-4">
            @forelse($reviews as $rev)
                <div class="rounded-[18px] bg-[#3A2D23] p-5 flex flex-col sm:flex-row sm:items-center justify-between gap-4">
                    <div class="space-y-1.5">
                        <div class="flex flex-wrap items-center gap-3">
                            <a href="{{ $rev->menu ? route('menus.show', $rev->menu) : '#' }}" class="text-[16px] font-bold text-[#F5EFE6] hover:text-[#C89D4C]">
                                {{ $rev->menu->name ?? 'Menu Dihapus' }}
                            </a>
                            <span class="text-[11px] text-[#9E9389]">{{ $rev->created_at->format('d M Y, H:i') }}</span>
                        </div>
                        <div class="flex flex-wrap items-center gap-3">
                            <div class="flex items-center gap-1">
                                @for($i = 1; $i <= 5; $i++)
                                    <span class="text-[16px] {{ $i <= $rev->rating ? 'text-[#FACC15]' : 'text-[#8E8E8E]' }}">★</span>
                                @endfor
                            </div>
                            <span class="text-[11px] text-[#C8BDB3]">(Rasa {{ $rev->taste_rating }}/5 · Penyajian {{ $rev->presentation_rating }}/5)</span>
                        </div>
                        <p class="text-[13px] text-[#E5DDD5]">{{ $rev->comment }}</p>
                    </div>
                </div>
            @empty
                <div class="rounded-2xl border border-[#4A382B] bg-[#2B1D13] p-12 text-center">
                    <p class="text-[#C8BDB3] text-[14px]">Anda belum memiliki riwayat ulasan.</p>
                </div>
            @endforelse
        </div>
    </main>
</body>
</html>
