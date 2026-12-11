<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Rating & Ulasan - Dinescope</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <style>body { background-color: #241910; color: #F5EFE6; font-family: 'Plus Jakarta Sans', sans-serif; }</style>
</head>
<body class="antialiased min-h-screen pb-20">
    <!-- NAVBAR -->
    <header class="border-b border-[#3D2B1F]">
        <div class="max-w-[1200px] mx-auto px-6 h-[76px] flex items-center justify-between gap-4">
            <div class="flex items-center gap-12">
                <a href="{{ route('menus.index') }}"><img src="{{ asset('images/dine-scope.png') }}" alt="Dinescope" class="h-[46px]"></a>
                <nav class="hidden md:flex items-center gap-8 text-[13.5px] font-medium">
                    <a href="{{ route('menus.index') }}" class="text-[#8E7D70] hover:text-[#D5C7BA]">Jelajah restoran</a>
                    <a href="{{ route('reviews.index') }}" class="text-[#C89D4C]">Rating & Ulasan</a>
                    <a href="{{ route('reviews.my') }}" class="text-[#8E7D70] hover:text-[#D5C7BA]">Ulasan saya</a>
                </nav>
            </div>
        </div>
    </header>

    <main class="max-w-[1200px] mx-auto px-6 pt-8">
        <!-- Ringkasan Rata-Rata Review -->
        <div class="rounded-[20px] border border-[#5A4433] bg-[#2B1D13] p-6 mb-8 flex flex-wrap items-center justify-between gap-6">
            <div>
                <h1 class="text-[26px] font-extrabold text-[#B48A3E]">Rating & Ulasan Pengunjung</h1>
                <p class="text-[13px] text-[#C8BDB3] mt-1">Semua ulasan asli dari pelanggan Dinescope.</p>
            </div>
            <div class="flex items-center gap-4 bg-[#241910] px-6 py-4 rounded-2xl border border-[#4A382B]">
                <span id="overall-avg-rating" class="text-[34px] font-extrabold text-[#FACC15]">★ {{ number_format($avgRating, 1, ',', '.') }}</span>
                <div class="text-[12.5px] text-[#C8BDB3]">
                    <p class="font-bold text-white">Rata-rata Rating</p>
                    <p id="overall-total-reviews" data-count="{{ $totalReviews }}">Dari {{ $totalReviews }} ulasan</p>
                </div>
            </div>
        </div>

        <!-- Form Tambah Ulasan & Rating 1-5 -->
        @include('reviews._form')

        <!-- Bar Pencarian & Filter Ulasan -->
        <form action="{{ route('reviews.index') }}" method="GET" class="relative flex items-center justify-center mb-10">
            <div class="w-full max-w-[520px]">
                <input type="text" name="q_ulasan" value="{{ request('q_ulasan') }}" placeholder="Cari Ulasan"
                    class="w-full h-[36px] px-6 rounded-full bg-[#D9D9D9] text-[#241910] placeholder-[#5A5A5A] text-[13.5px] font-medium text-center focus:outline-none">
            </div>
            <div class="sm:absolute sm:right-0 ml-4 flex items-center gap-3">
                <select name="bintang" onchange="this.form.submit()" class="bg-transparent text-[#F5EFE6] text-[14px] font-semibold focus:outline-none">
                    <option value="" class="bg-[#241910]">Filter</option>
                    @for($s = 5; $s >= 1; $s--)
                        <option value="{{ $s }}" class="bg-[#241910]" {{ request('bintang') == $s ? 'selected' : '' }}>★ {{ $s }} Bintang</option>
                    @endfor
                </select>
                @if(request()->hasAny(['q_ulasan', 'bintang']))
                    <a href="{{ route('reviews.index') }}" class="text-[12px] text-[#C89D4C] hover:underline">Reset</a>
                @endif
            </div>
        </form>

        <!-- Daftar Kartu Ulasan -->
        <div id="reviews-grid" class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-7">
            @forelse($reviews as $rev)
                <div class="rounded-[18px] bg-[#3A2D23] p-6 min-h-[210px] flex flex-col justify-between">
                    <div>
                        <div class="flex items-center gap-4">
                            <div class="w-[54px] h-[54px] rounded-full bg-[#D9D9D9] shrink-0"></div>
                            <div>
                                <h3 class="text-[#F5EFE6] font-bold text-[18px]">{{ $rev->user->name ?? 'Pengunjung' }}</h3>
                                <div class="flex items-center gap-3 text-[11px] text-[#9E9389]">
                                    <span>{{ $rev->created_at->format('H:i') }}</span>
                                    <span>{{ $rev->created_at->diffForHumans() }}</span>
                                </div>
                            </div>
                        </div>

                        <div class="flex items-center gap-2 mt-4 ml-3">
                            @for($i = 1; $i <= 5; $i++)
                                <svg class="w-5 h-5 {{ $i <= $rev->rating ? 'text-[#FACC15]' : 'text-[#8E8E8E]' }}" fill="currentColor" viewBox="0 0 20 20">
                                    <path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z"/>
                                </svg>
                            @endfor
                        </div>
                    </div>

                    <div class="mt-4 ml-3">
                        <div class="flex flex-wrap items-center justify-between gap-2">
                            <span class="text-[11px] text-[#C89D4C] font-semibold">Menu: {{ $rev->menu->name ?? '-' }}</span>
                            <span class="text-[10.5px] text-[#9E9389]">Rasa {{ $rev->taste_rating }}/5 · Penyajian {{ $rev->presentation_rating }}/5</span>
                        </div>
                        <p class="text-[#F5EFE6] text-[12.5px] font-medium mt-1.5">{{ $rev->comment }}</p>
                    </div>
                </div>
            @empty
                <p id="empty-reviews-msg" class="col-span-3 text-center text-[#C8BDB3] py-10">Belum ada ulasan.</p>
            @endforelse
        </div>
    </main>

    <script>
        function escapeHtml(text) {
            const div = document.createElement('div');
            div.textContent = text ?? '';
            return div.innerHTML;
        }

        function renderStarsSvg(rating) {
            let html = '';
            for (let i = 1; i <= 5; i++) {
                const colorClass = i <= rating ? 'text-[#FACC15]' : 'text-[#8E8E8E]';
                html += `<svg class="w-5 h-5 ${colorClass}" fill="currentColor" viewBox="0 0 20 20">
                    <path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z"/>
                </svg>`;
            }
            return html;
        }

        document.addEventListener('DOMContentLoaded', () => {
            const form = document.getElementById('review-api-form');
            if (!form) return;

            form.addEventListener('submit', async (e) => {
                e.preventDefault();

                const submitBtn = form.querySelector('button[type="submit"]');
                const feedbackEl = document.getElementById('review-api-feedback');
                const formData = new FormData(form);

                const payload = {
                    menu_id: Number(formData.get('menu_id')),
                    taste_rating: formData.get('taste_rating') ? Number(formData.get('taste_rating')) : null,
                    presentation_rating: formData.get('presentation_rating') ? Number(formData.get('presentation_rating')) : null,
                    rating: formData.get('rating') ? Number(formData.get('rating')) : null,
                    comment: formData.get('comment'),
                };

                submitBtn.disabled = true;
                submitBtn.textContent = 'Mengirim...';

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
                        const firstError = result.errors ? Object.values(result.errors)[0][0] : (result.message || 'Gagal mengirim ulasan.');
                        if (feedbackEl) {
                            feedbackEl.className = 'text-[12.5px] text-red-400 mt-3';
                            feedbackEl.textContent = firstError;
                        }
                        return;
                    }

                    // 1. Update rata-rata rating & total ulasan di header secara real-time
                    const avgEl = document.getElementById('overall-avg-rating');
                    const totalEl = document.getElementById('overall-total-reviews');
                    if (avgEl) {
                        avgEl.textContent = `★ ${Number(result.data.restaurant_average_rating).toFixed(1).replace('.', ',')}`;
                    }
                    if (totalEl) {
                        const nextCount = Number(totalEl.dataset.count || 0) + 1;
                        totalEl.dataset.count = nextCount;
                        totalEl.textContent = `Dari ${nextCount} ulasan`;
                    }

                    // 2. Sisipkan kartu ulasan baru ke daftar tanpa reload
                    const emptyMsg = document.getElementById('empty-reviews-msg');
                    if (emptyMsg) emptyMsg.remove();

                    const rev = result.data.review;
                    const grid = document.getElementById('reviews-grid');
                    const cardHtml = `
                        <div class="rounded-[18px] bg-[#3A2D23] border border-[#C89D4C]/40 p-6 min-h-[210px] flex flex-col justify-between">
                            <div>
                                <div class="flex items-center gap-4">
                                    <div class="w-[54px] h-[54px] rounded-full bg-[#D9D9D9] shrink-0"></div>
                                    <div>
                                        <h3 class="text-[#F5EFE6] font-bold text-[18px]">${escapeHtml(rev.user?.name || 'Pengunjung')}</h3>
                                        <div class="flex items-center gap-3 text-[11px] text-[#9E9389]">
                                            <span>Baru saja</span>
                                        </div>
                                    </div>
                                </div>
                                <div class="flex items-center gap-2 mt-4 ml-3">
                                    ${renderStarsSvg(rev.rating)}
                                </div>
                            </div>
                            <div class="mt-4 ml-3">
                                <div class="flex flex-wrap items-center justify-between gap-2">
                                    <span class="text-[11px] text-[#C89D4C] font-semibold">Menu: ${escapeHtml(rev.menu?.name || '-')}</span>
                                    <span class="text-[10.5px] text-[#9E9389]">Rasa ${rev.taste_rating}/5 · Penyajian ${rev.presentation_rating}/5</span>
                                </div>
                                <p class="text-[#F5EFE6] text-[12.5px] font-medium mt-1.5">${escapeHtml(rev.comment)}</p>
                            </div>
                        </div>
                    `;
                    grid.insertAdjacentHTML('afterbegin', cardHtml);

                    if (feedbackEl) {
                        feedbackEl.className = 'text-[12.5px] text-emerald-400 mt-3';
                        feedbackEl.textContent = result.message;
                    }
                    form.reset();
                } catch (err) {
                    if (feedbackEl) {
                        feedbackEl.className = 'text-[12.5px] text-red-400 mt-3';
                        feedbackEl.textContent = 'Terjadi kesalahan jaringan saat menghubungi API.';
                    }
                } finally {
                    submitBtn.disabled = false;
                    submitBtn.textContent = 'Kirim Ulasan';
                }
            });
        });
    </script>
</body>
</html>
