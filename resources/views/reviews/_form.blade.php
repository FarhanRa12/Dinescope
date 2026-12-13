@php
    $isMenuDetail = isset($menu);
    $existingReview = (auth()->check() && $isMenuDetail)
        ? \App\Models\Review::where('user_id', auth()->id())->where('menu_id', $menu->id)->first()
        : null;
@endphp

<div class="rounded-[20px] border border-[#5A4433] bg-[#2B1D13] p-6 mb-10">
    <h2 class="text-[18px] font-bold text-[#F5EFE6] mb-1">
        Bagaimana Pendapatmu{{ $isMenuDetail ? ' tentang ' . $menu->name : '' }}?
    </h2>
    <p class="text-[12px] text-[#9E9389] mb-5">
        Setiap pengguna hanya dapat memberikan 1 ulasan permanen untuk menu ini.
    </p>

    @if(session('success'))
        <div class="mb-4 rounded-xl bg-emerald-900/50 border border-emerald-600 px-4 py-3 text-[12.5px] text-emerald-200">
            {{ session('success') }}
        </div>
    @endif

    @auth
        @if($existingReview)
            <div class="rounded-xl bg-[#241910] border border-[#5A4433] p-4 space-y-2">
                <div class="flex items-center justify-between">
                    <span class="text-[13px] font-bold text-[#E0B35C]">✓ Kamu sudah mengulas menu ini</span>
                    <span class="text-[12.5px] font-bold text-[#FACC15]">★ {{ number_format($existingReview->rating, 1, ',', '.') }}</span>
                </div>
                <p class="text-[13px] text-[#F5EFE6] italic">"{{ $existingReview->comment }}"</p>
                <p class="text-[11.5px] text-[#9E9389]">Ulasan bersifat permanen dan tidak dapat dikirim ulang atau diubah.</p>
            </div>
        @else
            <form id="review-api-form" action="{{ route('reviews.store') }}" method="POST" class="space-y-4">
                @csrf

                @if($isMenuDetail)
                    <input type="hidden" name="menu_id" value="{{ $menu->id }}">
                @else
                    @php
                        $menuList = $menus ?? \App\Models\Menu::orderBy('name')->get();
                        $selectedMenuId = old('menu_id', '');
                    @endphp
                    <div>
                        <label for="menu_id" class="block text-[12.5px] font-semibold text-[#D5C7BA] mb-1.5">Pilih Menu yang Dinilai</label>
                        <select id="menu_id" name="menu_id" required
                            class="w-full rounded-xl bg-[#241910] border border-[#4A382B] px-4 py-2.5 text-[13.5px] text-[#F5EFE6] focus:border-[#C89D4C] focus:outline-none">
                            <option value="">-- Pilih Menu --</option>
                            @foreach($menuList as $menuItem)
                                <option value="{{ $menuItem->id }}" {{ $selectedMenuId == $menuItem->id ? 'selected' : '' }}>
                                    {{ $menuItem->name }}
                                </option>
                            @endforeach
                        </select>
                    </div>
                @endif

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <div>
                        <label for="taste_rating" class="block text-[12.5px] font-semibold text-[#D5C7BA] mb-1.5">Bagaimana rasa dan kualitas menu ini?</label>
                        <select id="taste_rating" name="taste_rating" required
                            class="w-full rounded-xl bg-[#241910] border border-[#4A382B] px-4 py-2.5 text-[13.5px] text-[#FACC15] font-semibold focus:border-[#C89D4C] focus:outline-none">
                            <option value="5">★★★★★ (5 - Sangat Enak)</option>
                            <option value="4">★★★★☆ (4 - Enak)</option>
                            <option value="3">★★★☆☆ (3 - Cukup)</option>
                            <option value="2">★★☆☆☆ (2 - Kurang)</option>
                            <option value="1">★☆☆☆☆ (1 - Tidak Enak)</option>
                        </select>
                    </div>

                    <div>
                        <label for="presentation_rating" class="block text-[12.5px] font-semibold text-[#D5C7BA] mb-1.5">Bagaimana penyajian menu ini?</label>
                        <select id="presentation_rating" name="presentation_rating" required
                            class="w-full rounded-xl bg-[#241910] border border-[#4A382B] px-4 py-2.5 text-[13.5px] text-[#FACC15] font-semibold focus:border-[#C89D4C] focus:outline-none">
                            <option value="5">★★★★★ (5 - Sangat Menarik)</option>
                            <option value="4">★★★★☆ (4 - Menarik)</option>
                            <option value="3">★★★☆☆ (3 - Cukup)</option>
                            <option value="2">★★☆☆☆ (2 - Kurang)</option>
                            <option value="1">★☆☆☆☆ (1 - Tidak Menarik)</option>
                        </select>
                    </div>
                </div>

                <div>
                    <label for="comment" class="block text-[12.5px] font-semibold text-[#D5C7BA] mb-1.5">Tulis Ulasanmu</label>
                    <textarea id="comment" name="comment" rows="3" maxlength="500" required placeholder="Ceritakan pengalamanmu..."
                        class="w-full rounded-xl bg-[#241910] border border-[#4A382B] px-4 py-3 text-[13.5px] text-[#F5EFE6] placeholder-[#7C6D62] focus:border-[#C89D4C] focus:outline-none"></textarea>
                </div>

                <div class="flex items-center justify-between pt-1">
                    <p id="review-api-feedback" class="text-[12.5px] text-red-400">
                        @if($errors->any()) {{ $errors->first() }} @endif
                    </p>
                    <button type="submit" class="px-6 py-2.5 rounded-xl bg-[#B88935] hover:bg-[#C89D4C] text-white text-[13.5px] font-bold transition">
                        Kirim Ulasan
                    </button>
                </div>
            </form>
        @endif
    @else
        <div class="rounded-xl bg-[#241910] border border-[#4A382B] p-4 flex flex-wrap items-center justify-between gap-4">
            <p class="text-[13px] text-[#C8BDB3]">Silakan masuk terlebih dahulu untuk memberikan rating dan ulasan menu.</p>
            <a href="{{ route('login') }}" class="px-5 py-2 rounded-lg bg-[#B88935] text-white text-[12.5px] font-semibold">Login Sekarang</a>
        </div>
    @endauth
</div>
