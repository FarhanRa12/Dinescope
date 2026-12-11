<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login Admin - DineScope</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@600;700&family=Plus+Jakarta+Sans:wght@400;500;600&display=swap" rel="stylesheet">
    <style>
        body { font-family: 'Plus Jakarta Sans', sans-serif; background-color: #24160F; color: #FFFFFF; }
        .font-serif-gold { font-family: 'Playfair Display', serif; }
    </style>
</head>
<body class="min-h-screen flex flex-col justify-center items-center relative px-4">

    <div class="absolute top-6 right-8 border border-[#C59B27] rounded-full px-6 py-3 text-center">
        <div class="font-serif-gold text-xl tracking-widest text-[#C59B27] font-bold">
            D<span class="text-white">I</span>NE
        </div>
        <div class="font-serif-gold text-base text-[#C59B27] -mt-1">Scope</div>
    </div>

    <div class="w-full max-w-md">
        <h1 class="font-serif-gold text-5xl text-[#B8860B] font-bold text-center mb-10">
            Login Admin
        </h1>

        @if($errors->any())
            <div class="mb-4 bg-red-900/60 border border-red-500 text-red-200 px-4 py-2.5 rounded text-sm text-center">
                {{ $errors->first() }}
            </div>
        @endif

        <form action="{{ route('admin.login.post') }}" method="POST" class="space-y-5">
            @csrf
            <div>
                <label class="block text-xs text-[#C59B27] mb-1.5">Email</label>
                <input type="email" name="email" value="{{ old('email') }}" required
                       placeholder="admin@dinescope.com"
                       class="w-full px-4 py-2.5 rounded bg-white text-gray-900 text-sm focus:outline-none focus:ring-2 focus:ring-[#C59B27]">
            </div>

            <div>
                <label class="block text-xs text-[#C59B27] mb-1.5">Password</label>
                <input type="password" name="password" required
                       placeholder="Masukkan password"
                       class="w-full px-4 py-2.5 rounded bg-white text-gray-900 text-sm focus:outline-none focus:ring-2 focus:ring-[#C59B27]">
            </div>

            <div class="pt-3 flex justify-center">
                <button type="submit"
                        class="w-44 py-2.5 rounded bg-[#A67C1E] hover:bg-[#C59B27] text-white font-semibold text-sm transition">
                    Login
                </button>
            </div>
        </form>
    </div>

</body>
</html>