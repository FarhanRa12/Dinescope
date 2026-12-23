<!DOCTYPE html>
<html lang="id" class="scroll-smooth">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>About Us - Dinescope</title>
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
                    <a href="{{ route('menus.index') }}" class="text-[#8E7D70] hover:text-[#D5C7BA] transition">Jelajah restoran</a>
                    <a href="{{ route('reviews.my') }}" class="text-[#8E7D70] hover:text-[#D5C7BA] transition">Ulasan saya</a>
                    <a href="{{ route('about') }}" class="text-[#C89D4C] hover:text-[#E0B35C] transition">About Us</a>
                </nav>
            </div>

            <div class="flex items-center gap-3.5">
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
                        <button type="submit"
                            class="h-[38px] px-4 rounded-full border border-[#3D2B1F] text-[#D5C7BA] hover:text-white hover:border-[#C89D4C] text-[12.5px] font-medium transition">
                            Keluar
                        </button>
                    </form>
                @else
                    <a href="{{ route('login') }}"
                        class="h-[38px] px-5 rounded-full bg-[#C89D4C] hover:bg-[#E0B35C] text-[#1E140B] text-[13px] font-bold flex items-center transition">
                        Masuk
                    </a>
                @endauth
            </div>
        </div>
    </header>

    <!-- KONTEN UTAMA -->
    <main class="max-w-[1100px] mx-auto px-6 pt-12 space-y-12">

        <!-- Hero Section -->
        <section class="rounded-[24px] bg-[#2F1E14] border border-[#3D2B1F] p-8 md:p-12">
            <span class="inline-block text-[11px] font-bold tracking-[0.18em] uppercase text-[#C89D4C] mb-3">
                Tentang Dinescope
            </span>
            <h1 class="text-[28px] md:text-[38px] font-extrabold text-[#F5EFE6] leading-tight max-w-2xl">
                Menemukan Hidangan Terbaik Melalui Ulasan yang Jujur dan Terpercaya
            </h1>
            <p class="mt-4 text-[14.5px] leading-relaxed text-[#C8BDB3] max-w-3xl">
                Dinescope adalah platform katalog menu dan ulasan kuliner yang dirancang untuk membantu pengunjung
                mengenal kualitas setiap hidangan sebelum memesan. Melalui informasi menu yang terstruktur dan
                penilaian langsung dari pelanggan, setiap pengalaman bersantap menjadi lebih terarah.
            </p>
        </section>

        <!-- Nilai & Fitur Utama -->
        <section class="grid grid-cols-1 md:grid-cols-3 gap-6">
            <div class="rounded-[20px] bg-[#3A2D23] border border-[#4A382B] p-6 space-y-3">
                <div class="w-10 h-10 rounded-xl bg-[#241910] border border-[#B88935]/50 flex items-center justify-center text-[#C89D4C] font-extrabold">
                    01
                </div>
                <h2 class="text-[17px] font-bold text-[#F5EFE6]">Katalog Menu</h2>
                <p class="text-[13.5px] leading-relaxed text-[#C8BDB3]">
                    Jelajahi daftar menu berdasarkan kategori, pencarian kata kunci, serta rata-rata rating untuk
                    menemukan hidangan yang sesuai dengan selera Anda.
                </p>
            </div>

            <div class="rounded-[20px] bg-[#3A2D23] border border-[#4A382B] p-6 space-y-3">
                <div class="w-10 h-10 rounded-xl bg-[#241910] border border-[#B88935]/50 flex items-center justify-center text-[#C89D4C] font-extrabold">
                    02
                </div>
                <h2 class="text-[17px] font-bold text-[#F5EFE6]">Penilaian Terperinci</h2>
                <p class="text-[13.5px] leading-relaxed text-[#C8BDB3]">
                    Setiap ulasan mencakup rating keseluruhan, penilaian cita rasa, penilaian penyajian, serta komentar
                    langsung dari pelanggan yang telah mencoba menu tersebut.
                </p>
            </div>

            <div class="rounded-[20px] bg-[#3A2D23] border border-[#4A382B] p-6 space-y-3">
                <div class="w-10 h-10 rounded-xl bg-[#241910] border border-[#B88935]/50 flex items-center justify-center text-[#C89D4C] font-extrabold">
                    03
                </div>
                <h2 class="text-[17px] font-bold text-[#F5EFE6]">Integritas Ulasan</h2>
                <p class="text-[13.5px] leading-relaxed text-[#C8BDB3]">
                    Setiap akun hanya dapat memberikan satu ulasan untuk setiap menu. Mekanisme ini membantu menjaga
                    konsistensi penilaian dan kualitas masukan dari pelanggan.
                </p>
            </div>
        </section>

        <!-- CTA -->
        <section class="rounded-[20px] bg-[#2F1E14] border border-[#3D2B1F] p-8 flex flex-col md:flex-row md:items-center justify-between gap-6">
            <div>
                <h2 class="text-[20px] font-extrabold text-[#F5EFE6]">Siap menjelajahi menu kami?</h2>
                <p class="text-[13.5px] text-[#C8BDB3] mt-1">
                    Lihat daftar hidangan lengkap beserta rating dan ulasan dari pelanggan lainnya.
                </p>
            </div>
            <a href="{{ route('menus.index') }}"
                class="shrink-0 h-[42px] px-6 rounded-full bg-[#C89D4C] hover:bg-[#E0B35C] text-[#1E140B] text-[13.5px] font-bold inline-flex items-center justify-center transition">
                Jelajah Restoran
            </a>
        </section>

    </main>

</body>
</html>
