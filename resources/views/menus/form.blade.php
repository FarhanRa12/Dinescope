<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ isset($menu) ? 'Edit Menu' : 'Tambah Menu' }} - Dinescope</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700&display=swap" rel="stylesheet">
    <style>body { background-color: #241910; color: #F5EFE6; font-family: 'Plus Jakarta Sans', sans-serif; }</style>
</head>
<body class="antialiased min-h-screen py-10 px-6">
    <div class="max-w-[600px] mx-auto rounded-[22px] border border-[#5A4433] bg-[#2B1D13] p-7">
        <div class="flex items-center justify-between mb-6">
            <h1 class="text-[22px] font-bold text-[#B48A3E]">
                {{ isset($menu) ? 'Edit Menu: ' . $menu->name : 'Tambah Menu Baru' }}
            </h1>
            <a href="{{ route('menus.index') }}" class="text-[12.5px] text-[#C8BDB3] hover:underline">Batal</a>
        </div>

        @if ($errors->any())
            <div class="mb-5 p-3.5 rounded-xl bg-red-900/50 border border-red-500 text-red-200 text-[12.5px]">
                <ul class="list-disc pl-4 space-y-1">
                    @foreach ($errors->all() as $error) <li>{{ $error }}</li> @endforeach
                </ul>
            </div>
        @endif

        <form action="{{ isset($menu) ? route('menus.update', $menu) : route('menus.store') }}" method="POST" enctype="multipart/form-data" class="space-y-4 text-[13px]">
            @csrf
            @if(isset($menu)) @method('PUT') @endif

            <div>
                <label class="block mb-1.5 text-[#D8CFC6] font-medium">Nama Menu</label>
                <input type="text" name="name" value="{{ old('name', $menu->name ?? '') }}" required
                    class="w-full h-10 px-3.5 rounded-lg bg-[#241910] border border-[#5A4433] text-white focus:border-[#B88935] focus:outline-none">
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <div>
                    <label class="block mb-1.5 text-[#D8CFC6] font-medium">Kategori</label>
                    <select name="category_id" required
                        class="w-full h-10 px-3.5 rounded-lg bg-[#241910] border border-[#5A4433] text-white focus:border-[#B88935] focus:outline-none">
                        @foreach($categories as $cat)
                            <option value="{{ $cat->id }}" {{ old('category_id', $menu->category_id ?? '') == $cat->id ? 'selected' : '' }}>
                                {{ $cat->nama_kategori }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <div>
                    <label class="block mb-1.5 text-[#D8CFC6] font-medium">Harga (Rp)</label>
                    <input type="number" name="price" value="{{ old('price', $menu->price ?? '') }}" placeholder="65000" required
                        class="w-full h-10 px-3.5 rounded-lg bg-[#241910] border border-[#5A4433] text-white focus:border-[#B88935] focus:outline-none">
                </div>
            </div>

            <div>
                <label class="block mb-1.5 text-[#D8CFC6] font-medium">Deskripsi Singkat</label>
                <textarea name="description" rows="3" required
                    class="w-full p-3.5 rounded-lg bg-[#241910] border border-[#5A4433] text-white focus:border-[#B88935] focus:outline-none">{{ old('description', $menu->description ?? '') }}</textarea>
            </div>

            <div>
                <label class="block mb-1.5 text-[#D8CFC6] font-medium">Foto Makanan</label>
                <input type="file" name="image" accept="image/*"
                    class="w-full text-[12px] text-[#C8BDB3] file:mr-4 file:py-2 file:px-4 file:rounded-lg file:border-0 file:bg-[#B88935] file:text-white file:font-semibold hover:file:bg-[#C7963E]">
            </div>

            <div class="flex items-center gap-2 pt-1">
                <input type="checkbox" id="is_available" name="is_available" value="1"
                    {{ old('is_available', $menu->is_available ?? true) ? 'checked' : '' }}
                    class="w-4 h-4 accent-[#B88935]">
                <label for="is_available" class="text-[#D8CFC6]">Menu tersedia (Ready Stock)</label>
            </div>

            <button type="submit" class="w-full h-11 mt-2 rounded-lg bg-[#B88935] hover:bg-[#C7963E] text-white font-semibold transition">
                {{ isset($menu) ? 'Simpan Perubahan' : 'Simpan Menu' }}
            </button>
        </form>
    </div>
</body>
</html>