@php
    $info = $restaurantInfo ?? null;
    $infoName = $info?->name ?: 'DINESCOPE';
    $infoAddress = $info?->address ?: 'Jl. Tamblong No. 3, Braga, Kota Bandung, Jawa Barat';
    $infoDescription = $info?->description;
    $infoPhone = $info?->phone;
    $infoEmail = $info?->email;
    $infoWeekdayHours = $info?->opening_hours ?: '10.00–22.00';
    $infoWeekendHours = $info?->weekend_hours ?: '10.00–23.59';
    $infoFacilities = is_array($info?->facilities) && count($info->facilities) > 0
        ? $info->facilities
        : ['Wi-Fi', 'Parking', 'AC', 'Outdoor'];
    $infoIsActive = $info ? (bool) $info->is_active : true;

    $exteriorImgSrc = $info?->exterior_image
        ? \Illuminate\Support\Facades\Storage::disk('public')->url($info->exterior_image)
        : ($info?->image
            ? \Illuminate\Support\Facades\Storage::disk('public')->url($info->image)
            : asset('images/eksterior.jpg'));

    $interiorImgSrc = $info?->interior_image
        ? \Illuminate\Support\Facades\Storage::disk('public')->url($info->interior_image)
        : asset('images/interior.jpg');

    $mapsSearchUrl = 'https://www.google.com/maps/search/?api=1&query=' . urlencode($infoAddress);
    $mapsDirectionsUrl = 'https://www.google.com/maps/dir/?api=1&destination=' . urlencode($infoAddress);
    $displayRating = (isset($totalRestoReviews, $avgRestoRating) && $totalRestoReviews > 0) ? $avgRestoRating : '0,0';
@endphp

<!-- SECTION 3: INFO RESTORAN (FILE TERPISAH) -->
<section id="section-info" class="mt-16 pt-10 border-t border-[#4A382B] scroll-mt-6 space-y-8">
    <!-- 1. Profil Restoran -->
    <div class="rounded-[22px] border border-[#5A4433] bg-[#2B1D13] p-6 md:p-8 grid grid-cols-1 md:grid-cols-12 gap-6 items-center">
        <div class="md:col-span-5 grid grid-cols-1 gap-3">
            <div class="rounded-2xl overflow-hidden border border-[#4A382B] bg-[#241910] aspect-[4/3]">
                <img src="{{ $exteriorImgSrc }}"
                     alt="Bagian depan restoran {{ $infoName }}"
                     class="w-full h-full object-cover">
            </div>
            @if($info?->interior_image)
                <div class="rounded-2xl overflow-hidden border border-[#4A382B] bg-[#241910] h-28">
                    <img src="{{ $interiorImgSrc }}"
                         alt="Interior restoran {{ $infoName }}"
                         class="w-full h-full object-cover">
                </div>
            @endif
        </div>

        <div class="md:col-span-7 space-y-3">
            <span class="inline-block text-[11px] font-bold tracking-[0.18em] uppercase text-[#C89D4C]">
                Profil Restoran
            </span>
            <h2 class="text-[22px] font-bold text-[#F5EFE6] leading-tight">
                Makna di Balik Nama Dinescope
            </h2>
            @if($infoDescription)
                <p class="text-[13.5px] leading-relaxed text-[#C8BDB3]">
                    {{ $infoDescription }}
                </p>
            @else
                <p class="text-[13.5px] leading-relaxed text-[#C8BDB3]">
                    <strong class="text-[#F5EFE6]">DineScope</strong> merupakan gabungan dari dua kata, yaitu
                    <strong class="text-[#C89D4C]">Dine</strong> (aktivitas bersantap) dan
                    <strong class="text-[#C89D4C]">Scope</strong> (pengamatan atau penilaian).
                </p>
                <p class="text-[13.5px] leading-relaxed text-[#C8BDB3]">
                    DineScope hadir sebagai media katalog menu dan informasi pengalaman pelanggan, membantu pengunjung
                    mengenal hidangan, fasilitas, serta penilaian pengunjung lain sebelum berkunjung.
                </p>
            @endif
            @if($infoPhone || $infoEmail)
                <div class="pt-2 flex flex-wrap gap-x-6 gap-y-1 text-[12.5px] text-[#C8BDB3]">
                    @if($infoPhone)
                        <span><strong class="text-[#F5EFE6]">Telepon:</strong> {{ $infoPhone }}</span>
                    @endif
                    @if($infoEmail)
                        <span><strong class="text-[#F5EFE6]">Email:</strong> {{ $infoEmail }}</span>
                    @endif
                </div>
            @endif
        </div>
    </div>

    <!-- 2. Identitas Restoran -->
    <div class="rounded-[22px] border border-[#5A4433] bg-[#2B1D13] px-6 py-6 md:px-8 flex flex-col sm:flex-row sm:items-center justify-between gap-4">
        <div>
            <h2 class="text-[28px] md:text-[34px] font-extrabold tracking-wide text-[#F5EFE6]">
                {{ strtoupper($infoName) }}
            </h2>
            <p class="text-[12.5px] text-[#C8BDB3] mt-1">{{ $infoAddress }}</p>
        </div>

        <div class="flex flex-wrap items-center gap-3">
            <div class="px-4 py-2 rounded-full bg-[#241910] border border-[#4A382B] flex items-center gap-2 text-[13.5px]">
                <span class="text-[#F59E0B]">★</span>
                <span class="font-bold text-[#F5EFE6]">{{ $displayRating }}/5,0</span>
                @isset($totalRestoReviews)
                    <span class="text-[11.5px] text-[#8E7D70]">({{ $totalRestoReviews }} ulasan)</span>
                @endisset
            </div>

            @if($infoIsActive)
                <span class="px-4 py-2 rounded-full bg-emerald-950/70 border border-emerald-700/60 text-emerald-300 text-[12.5px] font-semibold inline-flex items-center gap-2">
                    <span class="w-2 h-2 rounded-full bg-emerald-400"></span>
                    Aktif
                </span>
            @else
                <span class="px-4 py-2 rounded-full bg-red-950/70 border border-red-700/60 text-red-300 text-[12.5px] font-semibold inline-flex items-center gap-2">
                    <span class="w-2 h-2 rounded-full bg-red-400"></span>
                    Nonaktif
                </span>
            @endif
        </div>
    </div>

    <!-- 3. Detail Restoran -->
    <div class="grid grid-cols-1 lg:grid-cols-12 gap-6">
        <!-- Peta Lokasi -->
        <div class="lg:col-span-6 rounded-[22px] border border-[#5A4433] bg-[#2B1D13] p-6 space-y-4">
            <div class="flex items-center gap-2 text-[#C89D4C] font-bold text-[15px]">
                <svg class="w-4 h-4 shrink-0" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                    <path d="M12 21s-6-5.33-6-10a6 6 0 1 1 12 0c0 4.67-6 10-6 10Z"/><circle cx="12" cy="11" r="2"/>
                </svg>
                <span>Lokasi Restoran</span>
            </div>

            <div class="rounded-2xl overflow-hidden border border-[#4A382B] bg-[#241910] h-[210px] flex items-center justify-center">
                <iframe
                    title="Peta Lokasi {{ $infoName }}"
                    src="https://maps.google.com/maps?q={{ urlencode($infoAddress) }}&output=embed"
                    class="w-full h-full border-0"
                    loading="lazy"
                    referrerpolicy="no-referrer-when-downgrade">
                </iframe>
            </div>

            <p class="text-[13px] text-[#C8BDB3] leading-relaxed">{{ $infoAddress }}</p>

            <div class="flex flex-wrap items-center gap-3">
                <a href="{{ $mapsDirectionsUrl }}" target="_blank" rel="noopener noreferrer"
                   class="h-[38px] px-4 rounded-lg bg-[#C89D4C] hover:bg-[#E0B35C] text-[#1E140B] text-[12.5px] font-bold inline-flex items-center gap-2 transition">
                    Petunjuk Arah
                </a>
                <button type="button"
                        onclick="navigator.clipboard?.writeText('{{ $infoAddress }} — {{ $mapsSearchUrl }}').then(() => { this.textContent = 'Lokasi Disalin'; setTimeout(() => { this.textContent = 'Bagikan Lokasi'; }, 2000); })"
                        class="h-[38px] px-4 rounded-lg bg-[#241910] border border-[#5A4433] hover:border-[#C89D4C] text-[#F5EFE6] text-[12.5px] font-semibold transition">
                    Bagikan Lokasi
                </button>
            </div>
        </div>

        <!-- Jam Operasional & Fasilitas -->
        <div class="lg:col-span-6 space-y-6">
            <!-- Kartu Jam Operasional -->
            <div class="rounded-[22px] border border-[#5A4433] bg-[#2B1D13] p-6 space-y-3">
                <div class="flex items-center gap-2 text-[#C89D4C] font-bold text-[15px]">
                    <svg class="w-4 h-4 shrink-0" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                        <circle cx="12" cy="12" r="9"/><path d="M12 7v5l3 2"/>
                    </svg>
                    <span>Jam Operasional</span>
                </div>

                <div class="space-y-2 text-[13.5px]">
                    <div class="flex items-center justify-between py-2 border-b border-[#3D2B1F]">
                        <span class="text-[#C8BDB3]">Senin–Jumat</span>
                        <span class="font-semibold text-[#F5EFE6]">{{ $infoWeekdayHours }}</span>
                    </div>
                    <div class="flex items-center justify-between py-2">
                        <span class="text-[#C8BDB3]">Sabtu–Minggu</span>
                        <span class="font-semibold text-[#F5EFE6]">{{ $infoWeekendHours }}</span>
                    </div>
                </div>
            </div>

            <!-- Kartu Fasilitas Restoran -->
            <div class="rounded-[22px] border border-[#5A4433] bg-[#2B1D13] p-6 space-y-3">
                <div class="flex items-center gap-2 text-[#C89D4C] font-bold text-[15px]">
                    <svg class="w-4 h-4 shrink-0" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                        <path d="M9 12l2 2 4-4"/><circle cx="12" cy="12" r="9"/>
                    </svg>
                    <span>Fasilitas Restoran</span>
                </div>

                <div class="grid grid-cols-2 gap-3 pt-1">
                    @foreach($infoFacilities as $facility)
                        <div class="rounded-xl bg-[#241910] border border-[#4A382B] px-4 py-3 text-[13px] font-medium text-[#F5EFE6]">
                            {{ $facility }}
                        </div>
                    @endforeach
                </div>
            </div>
        </div>
    </div>

    <!-- 4. Footer -->
    <footer class="pt-6 border-t border-[#3D2B1F] flex flex-col sm:flex-row sm:items-center justify-between gap-4 text-[12.5px] text-[#8E7D70]">
        <p>&copy; {{ date('Y') }} {{ $infoName }}. Seluruh hak cipta dilindungi.</p>
        <div class="flex flex-wrap items-center gap-6">
            <a href="{{ route('about') }}" class="hover:text-[#C89D4C] transition">Tentang Kami</a>
            <a href="#section-ulasan" onclick="setActiveTab('ulasan')" class="hover:text-[#C89D4C] transition">Panduan Ulasan</a>
            <a href="#" class="hover:text-[#C89D4C] transition">Privasi</a>
        </div>
    </footer>
</section>
