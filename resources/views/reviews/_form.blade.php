<div class="rounded-[18px] border border-[#5A4433] bg-[#2B1D13] p-6 mb-8">
    <h3 class="text-[18px] font-bold text-[#B48A3E] mb-1">Tulis Ulasan &amp; Rating</h3>
    <p class="text-[12px] text-[#C8BDB3] mb-4">Bagikan pengalaman rasa dan pelayanan yang Anda rasakan.</p>

    @if(session('success'))
        <div class="mb-4 px-4 py-2.5 rounded-lg bg-emerald-900/60 border border-emerald-600 text-emerald-200 text-[12.5px]">
            {{ session('success') }}
        </div>
    @endif

    @if($errors->any())
        <div class="mb-4 px-4 py-2.5 rounded-lg bg-red-900/60 border border-red-500 text-red-200 text-[12.5px]">
            <ul class="list-disc pl-4">
                @foreach($errors->all() as $err) <li>{{ $err }}</li> @endforeach
            </ul>
        </div>
    @endif

    <form action="{{ route('reviews.store') }}" method="POST" class="space-y-4 text-[13px]">
        @csrf

        <!-- Pilih Menu (Otomatis terisi jika dibuka dari halaman Detail Menu) -->
        @if(isset($selectedMenuId))
            <input type="hidden" name="menu_id" value="{{ $selectedMenuId }}">
        @else
            <div>
                <label class="block mb-1.5 text-[#D8CFC6] font-medium">Pilih Menu</label>
                <select name="menu_id" required
                    class="w-full h-10 px-3.5 rounded-lg bg-[#241910] border border-[#5A4433] text-white focus:border-[#B88935] focus:outline-none">
                    <option value="">-- Pilih menu yang diulas --</option>
                    @foreach($menus as $m)
                        <option value="{{ $m->id }}">{{ $m->name }}</option>
                    @endforeach
                </select>
            </div>
        @endif

        <!-- Rating Bintang 1-5 Interaktif -->
        <div>
            <label class="block mb-1.5 text-[#D8CFC6] font-medium">Rating Bintang (1–5)</label>
            <div class="flex items-center gap-1.5" id="star-container">
                @for($i = 1; $i <= 5; $i++)
                    <label class="cursor-pointer">
                        <input type="radio" name="rating" value="{{ $i }}" class="sr-only rating-radio" @checked($i == 5)>
                        <svg data-star="{{ $i }}" class="w-7 h-7 text-[#FACC15] transition transform hover:scale-110" fill="currentColor" viewBox="0 0 20 20">
                            <path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z"/>
                        </svg>
                    </label>
                @endfor
                <span id="star-label" class="ml-2 text-[12px] text-[#C89D4C] font-semibold">5 / 5 Bintang</span>
            </div>
        </div>

        <div>
            <label class="block mb-1.5 text-[#D8CFC6] font-medium">Ulasan Anda</label>
            <textarea name="comment" rows="3" placeholder="Tulis pendapat Anda tentang rasa, porsi, atau pelayanan..." required
                class="w-full p-3.5 rounded-lg bg-[#241910] border border-[#5A4433] text-white placeholder-[#7D6C5E] focus:border-[#B88935] focus:outline-none">{{ old('comment') }}</textarea>
        </div>

        <button type="submit" class="px-6 py-2.5 rounded-lg bg-[#B88935] hover:bg-[#C7963E] text-white font-semibold transition">
            Kirim Ulasan
        </button>
    </form>
</div>

<script>
    document.querySelectorAll('.rating-radio').forEach(radio => {
        radio.addEventListener('change', function () {
            const val = parseInt(this.value);
            document.querySelectorAll('#star-container svg').forEach(svg => {
                const star = parseInt(svg.getAttribute('data-star'));
                svg.classList.toggle('text-[#FACC15]', star <= val);
                svg.classList.toggle('text-[#8E8E8E]', star > val);
            });
            document.getElementById('star-label').textContent = val + ' / 5 Bintang';
        });
    });
</script>