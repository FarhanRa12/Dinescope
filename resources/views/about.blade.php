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
    <main class="max-w-[1120px] mx-auto px-6 pt-8 space-y-14">

        <!-- Breadcrumb -->
        <nav aria-label="Breadcrumb" class="text-[12.5px] text-[#8E7D70] flex items-center gap-2">
            <a href="{{ route('menus.index') }}" class="text-[#C89D4C] hover:underline">Beranda</a>
            <span>/</span>
            <span class="text-[#F5EFE6] font-medium">About Us</span>
        </nav>

        <!-- Panel Utama -->
        <section class="relative overflow-hidden rounded-[26px] border border-[#5A4433] min-h-[320px] flex items-center justify-center text-center">
            <img src="{{ asset('images/interior.jpg') }}"
                 alt="Interior restoran Dinescope"
                 class="absolute inset-0 w-full h-full object-cover">
            <div class="absolute inset-0 bg-[#1B120B]/75 backdrop-blur-[1px]"></div>

            <div class="relative z-10 max-w-2xl px-6 py-14 space-y-4">
                <h1 class="text-[36px] md:text-[48px] font-extrabold tracking-[0.12em] text-[#C89D4C] leading-none">
                    DINESCOPE
                </h1>
                <p class="text-[18px] md:text-[22px] font-semibold text-[#F5EFE6]">
                    Tentang Kita
                </p>
                <p class="text-[14px] md:text-[15px] leading-relaxed text-[#D8CCC0]">
                    Dinescope dikembangkan sebagai platform katalog menu dan ulasan kuliner yang membantu pengunjung
                    mengenal kualitas hidangan secara lebih terarah melalui informasi menu, rating, serta pengalaman
                    langsung dari pelanggan.
                </p>
            </div>
        </section>

        <!-- Bagian Profil Tim -->
        @php
            $leadMember = [
                'initials' => 'EK',
                'name' => 'Elsya Kania Dewi',
                'nim' => '2450081016',
            ];

            $teamMembers = [
                ['initials' => 'VA', 'name' => 'Vilka Arya Alfian', 'nim' => '2450081021'],
                ['initials' => 'FT', 'name' => 'Fariz Tubagus Ishak', 'nim' => '2450081030'],
                ['initials' => 'BN', 'name' => 'Bayu Nugroho', 'nim' => '2450081026'],
                ['initials' => 'FR', 'name' => 'Farhan Ramadan', 'nim' => '2450081027'],
            ];
        @endphp

        <section class="space-y-8">
            <div class="text-center space-y-2">
                <span class="inline-block text-[11px] font-bold tracking-[0.18em] uppercase text-[#C89D4C]">
                    Tim Pengembang
                </span>
                <h2 class="text-[24px] md:text-[28px] font-extrabold text-[#F5EFE6]">
                    Profil Anggota Kelompok
                </h2>
                <p class="text-[13.5px] text-[#C8BDB3] max-w-xl mx-auto">
                    Dinescope dirancang dan dikembangkan bersama oleh tim pengembang Tugas Besar Pemrograman Web Lanjut.
                </p>
            </div>

            <!-- Baris Atas: 1 Kartu di Tengah -->
            <div class="flex justify-center">
                <article class="w-full max-w-[270px] rounded-[20px] bg-[#2F1E14] border border-[#5A4433] p-6 text-center space-y-4 hover:border-[#C89D4C] transition">
                    <div class="w-20 h-20 mx-auto rounded-full bg-[#241910] border-2 border-[#C89D4C] flex items-center justify-center text-[22px] font-extrabold text-[#C89D4C]">
                        {{ $leadMember['initials'] }}
                    </div>
                    <div class="space-y-1">
                        <h3 class="text-[16px] font-bold text-[#F5EFE6]">{{ $leadMember['name'] }}</h3>
                        <p class="text-[12.5px] text-[#C8BDB3]">{{ $leadMember['nim'] }}</p>
                    </div>
                </article>
            </div>

            <!-- Baris Bawah: 4 Kartu -->
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6">
                @foreach($teamMembers as $member)
                    <article class="rounded-[20px] bg-[#2F1E14] border border-[#4A382B] p-6 text-center space-y-4 hover:border-[#C89D4C] transition">
                        <div class="w-20 h-20 mx-auto rounded-full bg-[#241910] border-2 border-[#B88935]/70 flex items-center justify-center text-[22px] font-extrabold text-[#C89D4C]">
                            {{ $member['initials'] }}
                        </div>
                        <div class="space-y-1">
                            <h3 class="text-[16px] font-bold text-[#F5EFE6]">{{ $member['name'] }}</h3>
                            <p class="text-[12.5px] text-[#C8BDB3]">{{ $member['nim'] }}</p>
                        </div>
                    </article>
                @endforeach
            </div>
        </section>

    </main>

</body>
</html>
