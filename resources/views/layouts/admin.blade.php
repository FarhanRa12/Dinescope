<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Admin Panel') - DineScope</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@600;700&family=Plus+Jakarta+Sans:wght@400;500;600;700&display=swap" rel="stylesheet">
    <style>
        body { font-family: 'Plus Jakarta Sans', sans-serif; background-color: #24160F; color: #FFFFFF; }
        .font-serif-logo { font-family: 'Playfair Display', serif; }
    </style>
</head>
<body class="min-h-screen flex">

    <aside class="w-64 bg-[#1E120C] border-r border-[#4A3224] flex flex-col justify-between min-h-screen shrink-0">
        <div>
            <div class="p-6 flex justify-center border-b border-[#3A261B]">
                <div class="border border-[#C59B27] rounded-full px-6 py-3 text-center">
                    <div class="font-serif-logo text-xl tracking-widest text-[#C59B27] font-bold">
                        D<span class="text-white">I</span>NE
                    </div>
                    <div class="font-serif-logo text-base text-[#C59B27] -mt-1">Scope</div>
                </div>
            </div>

            <nav class="mt-6 px-4 space-y-2">
                <a href="{{ route('admin.dashboard') }}"
                   class="block px-4 py-3 rounded-lg text-sm font-medium transition {{ request()->routeIs('admin.dashboard') ? 'bg-[#3A261B] text-[#C59B27] border-l-4 border-[#C59B27]' : 'text-gray-200 hover:bg-[#2E1D14]' }}">
                    Dashboard
                </a>
                <a href="{{ route('admin.menu.index') }}"
                   class="block px-4 py-3 rounded-lg text-sm font-medium transition {{ request()->routeIs('admin.menu.*') ? 'bg-[#3A261B] text-[#C59B27] border-l-4 border-[#C59B27]' : 'text-gray-200 hover:bg-[#2E1D14]' }}">
                    Data Menu
                </a>
                <a href="{{ route('admin.users.index') }}"
                   class="block px-4 py-3 rounded-lg text-sm font-medium transition {{ request()->routeIs('admin.users.*') ? 'bg-[#3A261B] text-[#C59B27] border-l-4 border-[#C59B27]' : 'text-gray-200 hover:bg-[#2E1D14]' }}">
                    Data Pengguna
                </a>
                <a href="{{ route('admin.reviews.index') }}"
                   class="block px-4 py-3 rounded-lg text-sm font-medium transition {{ request()->routeIs('admin.reviews.*') ? 'bg-[#3A261B] text-[#C59B27] border-l-4 border-[#C59B27]' : 'text-gray-200 hover:bg-[#2E1D14]' }}">
                    Pantau Ulasan
                </a>
                <a href="{{ route('admin.restaurant-info.edit') }}"
                   class="block px-4 py-3 rounded-lg text-sm font-medium transition {{ request()->routeIs('admin.restaurant-info.*') ? 'bg-[#3A261B] text-[#C59B27] border-l-4 border-[#C59B27]' : 'text-gray-200 hover:bg-[#2E1D14]' }}">
                    Info Restoran
                </a>

                <form action="{{ route('admin.logout') }}" method="POST" class="pt-4">
                    @csrf
                    <button type="submit"
                            class="w-full text-left px-4 py-3 rounded-lg text-sm font-semibold text-red-500 hover:bg-red-950/30 transition">
                        Logout
                    </button>
                </form>
            </nav>
        </div>

        <div class="p-4 text-xs text-gray-400 border-t border-[#3A261B]">
            Login sebagai: <span class="text-[#C59B27] font-semibold">{{ Auth::user()->name }}</span>
        </div>
    </aside>

    <main class="flex-1 p-8 overflow-y-auto">
        @if(session('success'))
            <div class="mb-6 bg-emerald-900/60 border border-emerald-500 text-emerald-200 px-4 py-3 rounded-lg text-sm">
                {{ session('success') }}
            </div>
        @endif

        @if($errors->any())
            <div class="mb-6 bg-red-900/60 border border-red-500 text-red-200 px-4 py-3 rounded-lg text-sm">
                <ul class="list-disc pl-5">
                    @foreach($errors->all() as $err)
                        <li>{{ $err }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        @yield('content')
    </main>

</body>
</html>