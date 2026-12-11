@extends('layouts.admin')
@section('title', 'Data Menu')

@section('content')
<div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-8">
    <div class="bg-[#38251B] rounded-2xl p-6 text-center shadow">
        <div class="text-4xl font-bold text-orange-400">{{ $totalMenu }}</div>
        <div class="text-xs text-gray-300 mt-2">Total Menu</div>
    </div>
    <div class="bg-[#38251B] rounded-2xl p-6 text-center shadow">
        <div class="text-4xl font-bold text-green-500">{{ $tersedia }}</div>
        <div class="text-xs text-gray-300 mt-2">Tersedia</div>
    </div>
    <div class="bg-[#38251B] rounded-2xl p-6 text-center shadow">
        <div class="text-4xl font-bold text-red-500">{{ $tidakTersedia }}</div>
        <div class="text-xs text-gray-300 mt-2">Tidak Tersedia</div>
    </div>
</div>

<div class="flex justify-between items-center mb-3">
    <h2 class="text-lg font-semibold text-white">Daftar Menu Restoran</h2>
    <div class="flex items-center gap-4">
        <span class="text-sm font-semibold text-green-400">{{ $totalMenu }} Menu</span>
        <button onclick="document.getElementById('modalTambahMenu').classList.remove('hidden')"
                class="bg-[#C59B27] hover:bg-[#a8821d] text-white text-xs font-semibold px-4 py-2 rounded-lg transition">
            + Tambah Menu
        </button>
    </div>
</div>

<div class="bg-[#38251B] rounded-2xl p-5 shadow">
    <form method="GET" action="{{ route('admin.menu.index') }}" class="mb-4">
        <input type="text" name="q" value="{{ $search }}" placeholder="Cari Menu"
               class="w-full md:w-72 px-4 py-2 rounded-full bg-gray-200 text-gray-900 text-sm focus:outline-none">
    </form>

    <div class="divide-y divide-[#52382A]">
        @forelse($menus as $menu)
            <div class="py-4 flex flex-col sm:flex-row sm:items-center justify-between gap-3">
                <div>
                    <div class="font-medium text-white flex items-center gap-2">
                        <span>{{ $menu->name }}</span>
                        @if(isset($menu->is_available))
                            <span class="text-[11px] px-2 py-0.5 rounded {{ $menu->is_available ? 'bg-green-900 text-green-300' : 'bg-red-900 text-red-300' }}">
                                {{ $menu->is_available ? 'Tersedia' : 'Tidak Tersedia' }}
                            </span>
                        @endif
                    </div>
                    @if(!empty($menu->description))
                        <p class="text-xs text-gray-400 mt-0.5">{{ $menu->description }}</p>
                    @endif
                </div>

                <div class="flex items-center gap-4">
                    <span class="font-semibold text-white">
                        Rp.{{ number_format($menu->price, 0, ',', '.') }}
                    </span>

                    <button onclick="openEditMenu({{ $menu->id }}, '{{ addslashes($menu->name) }}', {{ $menu->price }}, '{{ addslashes($menu->description ?? '') }}', {{ $menu->is_available ?? 1 }})"
                            class="text-xs bg-amber-600/30 hover:bg-amber-600 text-amber-300 hover:text-white px-3 py-1.5 rounded transition">
                        Edit
                    </button>

                    <form action="{{ route('admin.menu.destroy', $menu->id) }}" method="POST" onsubmit="return confirm('Hapus menu ini?')">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="text-xs bg-red-600/30 hover:bg-red-600 text-red-300 hover:text-white px-3 py-1.5 rounded transition">
                            Hapus
                        </button>
                    </form>
                </div>
            </div>
        @empty
            <div class="py-8 text-center text-sm text-gray-400">
                Belum ada data menu. Klik <b>+ Tambah Menu</b> untuk menambahkan hidangan.
            </div>
        @endforelse
    </div>
</div>

<!-- Modal Tambah Menu -->
<div id="modalTambahMenu" class="hidden fixed inset-0 bg-black/70 flex items-center justify-center p-4 z-50">
    <div class="bg-[#2E1D14] border border-[#52382A] rounded-2xl w-full max-w-md p-6">
        <h3 class="text-lg font-bold text-[#C59B27] mb-4">Tambah Menu Baru</h3>
        <form action="{{ route('admin.menu.store') }}" method="POST" enctype="multipart/form-data" class="space-y-4">
            @csrf
            <div>
                <label class="block text-xs text-gray-300 mb-1">Nama Hidangan</label>
                <input type="text" name="name" required class="w-full px-3 py-2 rounded bg-[#1E120C] border border-[#52382A] text-white text-sm">
            </div>
            <div>
                <label class="block text-xs text-gray-300 mb-1">Harga (Rp)</label>
                <input type="number" name="price" required class="w-full px-3 py-2 rounded bg-[#1E120C] border border-[#52382A] text-white text-sm">
            </div>
            <div>
                <label class="block text-xs text-gray-300 mb-1">Deskripsi Singkat</label>
                <textarea name="description" rows="2" class="w-full px-3 py-2 rounded bg-[#1E120C] border border-[#52382A] text-white text-sm"></textarea>
            </div>
            <div>
                <label class="block text-xs text-gray-300 mb-1">Status Ketersediaan</label>
                <select name="is_available" class="w-full px-3 py-2 rounded bg-[#1E120C] border border-[#52382A] text-white text-sm">
                    <option value="1">Tersedia</option>
                    <option value="0">Tidak Tersedia</option>
                </select>
            </div>
            <div class="flex justify-end gap-2 pt-2">
                <button type="button" onclick="document.getElementById('modalTambahMenu').classList.add('hidden')" class="px-4 py-2 text-xs text-gray-300">Batal</button>
                <button type="submit" class="px-4 py-2 bg-[#C59B27] text-white text-xs font-semibold rounded-lg">Simpan</button>
            </div>
        </form>
    </div>
</div>

<!-- Modal Edit Menu -->
<div id="modalEditMenu" class="hidden fixed inset-0 bg-black/70 flex items-center justify-center p-4 z-50">
    <div class="bg-[#2E1D14] border border-[#52382A] rounded-2xl w-full max-w-md p-6">
        <h3 class="text-lg font-bold text-[#C59B27] mb-4">Edit Menu</h3>
        <form id="formEditMenu" method="POST" class="space-y-4">
            @csrf
            @method('PUT')
            <div>
                <label class="block text-xs text-gray-300 mb-1">Nama Hidangan</label>
                <input type="text" id="edit_name" name="name" required class="w-full px-3 py-2 rounded bg-[#1E120C] border border-[#52382A] text-white text-sm">
            </div>
            <div>
                <label class="block text-xs text-gray-300 mb-1">Harga (Rp)</label>
                <input type="number" id="edit_price" name="price" required class="w-full px-3 py-2 rounded bg-[#1E120C] border border-[#52382A] text-white text-sm">
            </div>
            <div>
                <label class="block text-xs text-gray-300 mb-1">Deskripsi Singkat</label>
                <textarea id="edit_description" name="description" rows="2" class="w-full px-3 py-2 rounded bg-[#1E120C] border border-[#52382A] text-white text-sm"></textarea>
            </div>
            <div>
                <label class="block text-xs text-gray-300 mb-1">Status Ketersediaan</label>
                <select id="edit_available" name="is_available" class="w-full px-3 py-2 rounded bg-[#1E120C] border border-[#52382A] text-white text-sm">
                    <option value="1">Tersedia</option>
                    <option value="0">Tidak Tersedia</option>
                </select>
            </div>
            <div class="flex justify-end gap-2 pt-2">
                <button type="button" onclick="document.getElementById('modalEditMenu').classList.add('hidden')" class="px-4 py-2 text-xs text-gray-300">Batal</button>
                <button type="submit" class="px-4 py-2 bg-[#C59B27] text-white text-xs font-semibold rounded-lg">Update</button>
            </div>
        </form>
    </div>
</div>

<script>
    function openEditMenu(id, name, price, desc, available) {
        document.getElementById('formEditMenu').action = '/admin/menu/' + id;
        document.getElementById('edit_name').value = name;
        document.getElementById('edit_price').value = price;
        document.getElementById('edit_description').value = desc;
        document.getElementById('edit_available').value = available ? 1 : 0;
        document.getElementById('modalEditMenu').classList.remove('hidden');
    }
</script>
@endsection