<!-- SECTION 2: ULASAN (FILE TERPISAH) -->
<section id="section-ulasan" class="mt-16 pt-10 border-t border-[#4A382B] scroll-mt-6">
   @php
    $dummyReviews = collect([
        (object)['nama' => 'Fariz Tubagus I.', 'jam' => '13:21', 'waktu' => '3 week ago', 'rating' => 5, 'komentar' => 'Recomend'],
        (object)['nama' => 'Marcus T.', 'jam' => '13:00', 'waktu' => '2 weeks ago', 'rating' => 5, 'komentar' => 'Makanannya enak, Pelayanan Ramah'],
        (object)['nama' => 'Muzhaffar F.', 'jam' => '14:50', 'waktu' => '1 years ago', 'rating' => 5, 'komentar' => 'Lokasi Resto strategis Makanannya juga enak'],
        (object)['nama' => 'Daniel F.', 'jam' => '09:07', 'waktu' => '1 weeks ago', 'rating' => 4, 'komentar' => 'Tempatnya bersih'],
        (object)['nama' => 'Nasrul S.', 'jam' => '15:31', 'waktu' => '3 weeks ago', 'rating' => 3, 'komentar' => 'Kurang Recomend'],
        (object)['nama' => 'Aisha G.', 'jam' => '13:00', 'waktu' => '2 weeks ago', 'rating' => 1, 'komentar' => 'Kureng, Pelayannya jutek'],
    ]);

    if (isset($reviews) && $reviews->isNotEmpty()) {
        $displayReviews = $reviews;
    } elseif (request()->filled('q_ulasan') || request()->filled('bintang')) {
        // Filter data dummy jika database masih kosong tapi user memakai filter/pencarian
        $displayReviews = $dummyReviews
            ->when(request('bintang'), fn($col, $star) => $col->where('rating', (int) $star))
            ->when(request('q_ulasan'), fn($col, $q) => $col->filter(
                fn($item) => stripos($item->komentar, $q) !== false || stripos($item->nama, $q) !== false
            ));
    } else {
        $displayReviews = $dummyReviews;
    }
@endphp

    <!-- Bar Pencarian Ulasan & Filter -->
    <form action="{{ route('menus.index') }}#section-ulasan" method="GET" class="relative flex items-center justify-center mb-10">
        @if(request('q')) <input type="hidden" name="q" value="{{ request('q') }}"> @endif
        @if(request('category')) <input type="hidden" name="category" value="{{ request('category') }}"> @endif
        @if(request('rating')) <input type="hidden" name="rating" value="{{ request('rating') }}"> @endif

        <div class="w-full max-w-[520px]">
            <input type="text" name="q_ulasan" value="{{ request('q_ulasan') }}" placeholder="Cari Ulasan"
                class="w-full h-[36px] px-6 rounded-full bg-[#D9D9D9] text-[#241910] placeholder-[#5A5A5A] text-[13.5px] font-medium text-center focus:outline-none focus:ring-2 focus:ring-[#B88935]">
        </div>

        <!-- Dropdown Filter Bintang di Kanan -->
        <div class="sm:absolute sm:right-0 ml-4 flex items-center gap-3">
            <select name="bintang" onchange="this.form.submit()" aria-label="Filter Ulasan"
                class="bg-transparent text-[#F5EFE6] hover:text-[#C89D4C] text-[14px] font-semibold cursor-pointer focus:outline-none">
                <option value="" class="bg-[#241910]">Filter</option>
                <option value="5" class="bg-[#241910]" {{ request('bintang') == '5' ? 'selected' : '' }}>★★★★★ (5)</option>
                <option value="4" class="bg-[#241910]" {{ request('bintang') == '4' ? 'selected' : '' }}>★★★★☆ (4)</option>
                <option value="3" class="bg-[#241910]" {{ request('bintang') == '3' ? 'selected' : '' }}>★★★☆☆ (3)</option>
                <option value="2" class="bg-[#241910]" {{ request('bintang') == '2' ? 'selected' : '' }}>★★☆☆☆ (2)</option>
                <option value="1" class="bg-[#241910]" {{ request('bintang') == '1' ? 'selected' : '' }}>★☆☆☆☆ (1)</option>
            </select>

            @if(request()->hasAny(['q_ulasan', 'bintang']))
                <a href="{{ route('menus.index') }}#section-ulasan" class="text-[12px] text-[#C89D4C] hover:underline">
                    Reset
                </a>
            @endif
        </div>
    </form>

    <!-- Grid Kartu Ulasan (3 Kolom x 2 Baris) -->
    @if($displayReviews->isEmpty())
        <div class="rounded-2xl border border-[#4A382B] bg-[#2B1D13] p-10 text-center">
            <p class="text-[#C8BDB3] text-[14px]">Ulasan tidak ditemukan.</p>
        </div>
    @else
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-7">
            @foreach ($displayReviews as $rev)
                @php
                    $namaPengulas = $rev->user->name ?? $rev->nama ?? 'Pengunjung';
                    $jamUlasan    = isset($rev->created_at) ? $rev->created_at->format('H:i') : ($rev->jam ?? '12:00');
                    $waktuRelatif = isset($rev->created_at) ? $rev->created_at->diffForHumans() : ($rev->waktu ?? 'Baru saja');
                    $nilaiBintang = (int) ($rev->rating ?? 5);
                    $isiUlasan    = $rev->comment ?? $rev->komentar ?? '';
                @endphp

                <div class="rounded-[18px] bg-[#3A2D23] p-6 min-h-[210px] flex flex-col justify-between shadow-sm">
                    <div>
                        <div class="flex items-center gap-4">
                            <div class="w-[54px] h-[54px] rounded-full bg-[#D9D9D9] shrink-0 overflow-hidden">
                                @if(!empty($rev->user->avatar))
                                    <img src="{{ asset('storage/' . $rev->user->avatar) }}" alt="{{ $namaPengulas }}" class="w-full h-full object-cover">
                                @endif
                            </div>

                            <div>
                                <h3 class="text-[#F5EFE6] font-bold text-[18px] leading-snug">{{ $namaPengulas }}</h3>
                                <div class="flex items-center gap-3 text-[11px] text-[#9E9389] mt-0.5">
                                    <span>{{ $jamUlasan }}</span>
                                    <span>{{ $waktuRelatif }}</span>
                                </div>
                            </div>
                        </div>

                        <div class="flex items-center gap-2 mt-5 ml-3">
                            @for ($i = 1; $i <= 5; $i++)
                                <svg class="w-5 h-5 {{ $i <= $nilaiBintang ? 'text-[#FACC15]' : 'text-[#8E8E8E]' }}" fill="currentColor" viewBox="0 0 20 20">
                                    <path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z"/>
                                </svg>
                            @endfor
                        </div>
                    </div>

                    <p class="text-[#F5EFE6] text-[12.5px] font-medium mt-5 ml-3 leading-relaxed">{{ $isiUlasan }}</p>
                </div>
            @endforeach
        </div>
    @endif
</section>