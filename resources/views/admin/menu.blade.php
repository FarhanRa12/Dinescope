@extends('layouts.admin')
@section('title', 'Data Menu')

@section('content')
@php
    $isTambahError = $errors->any() && old('_modal') === 'tambah';
    $isEditError   = $errors->any() && old('_modal') === 'edit';
@endphp

@if (session('success'))
    <div class="mb-5 px-4 py-3 rounded-xl bg-green-900/40 border border-green-700 text-green-300 text-sm flex justify-between items-center">
        <span>{{ session('success') }}</span>
        <button type="button" onclick="this.parentElement.remove()" class="text-green-200 hover:text-white font-bold px-1">&times;</button>
    </div>
@endif

@if (session('error'))
    <div class="mb-5 px-4 py-3 rounded-xl bg-red-900/40 border border-red-700 text-red-300 text-sm flex justify-between items-center">
        <span>{{ session('error') }}</span>
        <button type="button" onclick="this.parentElement.remove()" class="text-red-200 hover:text-white font-bold px-1">&times;</button>
    </div>
@endif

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
        <button type="button"
                onclick="bukaModalTambah()"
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
            @php
                $imageUrl = null;
                if (!empty($menu->image)) {
                    $imageUrl = str_starts_with($menu->image, 'http')
                        ? $menu->image
                        : asset('storage/' . $menu->image);
                }
            @endphp

            <div class="py-4 flex flex-col sm:flex-row sm:items-center justify-between gap-3">
                <div class="flex items-center gap-3 min-w-0">
                    @if($imageUrl)
                        <img src="{{ $imageUrl }}"
                             alt="{{ $menu->name }}"
                             class="w-14 h-14 rounded-lg object-cover border border-[#52382A] flex-shrink-0 bg-[#1E120C]">
                    @else
                        <div class="w-14 h-14 rounded-lg border border-dashed border-[#52382A] bg-[#1E120C] flex items-center justify-center text-[10px] text-gray-400 text-center px-1 flex-shrink-0">
                            No Img
                        </div>
                    @endif

                    <div class="min-w-0">
                        <div class="font-medium text-white flex flex-wrap items-center gap-2">
                            <span>{{ $menu->name }}</span>

                            @if($menu->category)
                                <span class="text-[11px] px-2 py-0.5 rounded bg-amber-900/50 text-amber-200 border border-amber-700/40">
                                    {{ $menu->category->nama_kategori }}
                                </span>
                            @endif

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
                </div>

                <div class="flex items-center gap-4 flex-shrink-0">
                    <span class="font-semibold text-white">
                        Rp.{{ number_format($menu->price, 0, ',', '.') }}
                    </span>

                    <button type="button"
                            data-update-url="{{ url('/admin/menu/' . $menu->id) }}"
                            data-name="{{ $menu->name }}"
                            data-category-id="{{ $menu->category_id }}"
                            data-price="{{ (int) $menu->price }}"
                            data-description="{{ $menu->description ?? '' }}"
                            data-available="{{ ($menu->is_available ?? 1) ? '1' : '0' }}"
                            data-image-url="{{ $imageUrl ?? '' }}"
                            onclick="openEditMenu(this)"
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
<div id="modalTambahMenu" class="{{ $isTambahError ? '' : 'hidden' }} fixed inset-0 bg-black/70 flex items-center justify-center p-4 z-50">
    <div class="bg-[#2E1D14] border border-[#52382A] rounded-2xl w-full max-w-md max-h-[90vh] overflow-y-auto p-6">
        <h3 class="text-lg font-bold text-[#C59B27] mb-4">Tambah Menu Baru</h3>

        @if($isTambahError)
            <div class="mb-4 p-3 rounded-lg bg-red-900/40 border border-red-700 text-red-200 text-xs">
                <ul class="list-disc pl-4 space-y-1">
                    @foreach($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form action="{{ route('admin.menu.store') }}" method="POST" enctype="multipart/form-data" class="space-y-4">
            @csrf
            <input type="hidden" name="_modal" value="tambah">

            <!-- Upload Foto + Preview -->
            <div>
                <label class="block text-xs text-gray-300 mb-1">Foto Hidangan</label>
                <label for="tambah_image"
                       class="flex items-center gap-3 p-3 rounded-lg bg-[#1E120C] border border-dashed border-[#52382A] hover:border-[#C59B27] cursor-pointer transition">
                    <div id="tambah_placeholder"
                         class="w-16 h-16 rounded-lg bg-[#2E1D14] border border-[#52382A] flex items-center justify-center text-[10px] text-gray-400 text-center px-1 flex-shrink-0">
                        No Img
                    </div>
                    <img id="tambah_preview"
                         src=""
                         alt="Preview Foto"
                         class="hidden w-16 h-16 rounded-lg object-cover border border-[#52382A] flex-shrink-0">
                    <div class="min-w-0">
                        <div id="tambah_filename" class="text-xs font-semibold text-[#C59B27] truncate">
                            Pilih foto hidangan
                        </div>
                        <div class="text-[11px] text-gray-400 mt-0.5">
                            JPG, JPEG, PNG, atau WEBP (maks. 2 MB)
                        </div>
                    </div>
                </label>
                <input id="tambah_image"
                       type="file"
                       name="image"
                       accept="image/jpeg,image/png,image/webp"
                       onchange="previewFoto(event, 'tambah_preview', 'tambah_placeholder', 'tambah_filename')"
                       class="hidden">
            </div>

            <div>
                <label class="block text-xs text-gray-300 mb-1">Nama Hidangan</label>
                <input type="text"
                       name="name"
                       value="{{ $isTambahError ? old('name') : '' }}"
                       required
                       class="w-full px-3 py-2 rounded bg-[#1E120C] border border-[#52382A] text-white text-sm">
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                <div>
                    <label class="block text-xs text-gray-300 mb-1">Kategori</label>
                    <select name="category_id" required class="w-full px-3 py-2 rounded bg-[#1E120C] border border-[#52382A] text-white text-sm">
                        <option value="" disabled {{ ($isTambahError && old('category_id')) ? '' : 'selected' }}>Pilih kategori...</option>
                        @foreach($categories as $category)
                            <option value="{{ $category->id }}" {{ ($isTambahError && old('category_id') == $category->id) ? 'selected' : '' }}>
                                {{ $category->nama_kategori }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <div>
                    <label class="block text-xs text-gray-300 mb-1">Harga (Rp)</label>
                    <input type="number"
                           name="price"
                           min="0"
                           step="1"
                           value="{{ $isTambahError ? old('price') : '' }}"
                           required
                           class="w-full px-3 py-2 rounded bg-[#1E120C] border border-[#52382A] text-white text-sm">
                </div>
            </div>

            <div>
                <label class="block text-xs text-gray-300 mb-1">Deskripsi Singkat</label>
                <textarea name="description" rows="2" class="w-full px-3 py-2 rounded bg-[#1E120C] border border-[#52382A] text-white text-sm">{{ $isTambahError ? old('description') : '' }}</textarea>
            </div>

            <div>
                <label class="block text-xs text-gray-300 mb-1">Status Ketersediaan</label>
                <select name="is_available" class="w-full px-3 py-2 rounded bg-[#1E120C] border border-[#52382A] text-white text-sm">
                    <option value="1" {{ (!$isTambahError || old('is_available', '1') == '1') ? 'selected' : '' }}>Tersedia</option>
                    <option value="0" {{ ($isTambahError && old('is_available') === '0') ? 'selected' : '' }}>Tidak Tersedia</option>
                </select>
            </div>

            <div class="flex justify-end gap-2 pt-2">
                <button type="button" onclick="tutupModal('modalTambahMenu')" class="px-4 py-2 text-xs text-gray-300 hover:text-white">Batal</button>
                <button type="submit" class="px-4 py-2 bg-[#C59B27] hover:bg-[#a8821d] text-white text-xs font-semibold rounded-lg transition">Simpan</button>
            </div>
        </form>
    </div>
</div>

<!-- Modal Edit Menu -->
<div id="modalEditMenu" class="{{ $isEditError ? '' : 'hidden' }} fixed inset-0 bg-black/70 flex items-center justify-center p-4 z-50">
    <div class="bg-[#2E1D14] border border-[#52382A] rounded-2xl w-full max-w-md max-h-[90vh] overflow-y-auto p-6">
        <h3 class="text-lg font-bold text-[#C59B27] mb-4">Edit Menu</h3>

        @if($isEditError)
            <div class="mb-4 p-3 rounded-lg bg-red-900/40 border border-red-700 text-red-200 text-xs">
                <ul class="list-disc pl-4 space-y-1">
                    @foreach($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form id="formEditMenu"
              action="{{ $isEditError ? old('_edit_url') : '' }}"
              method="POST"
              enctype="multipart/form-data"
              class="space-y-4">
            @csrf
            @method('PUT')
            <input type="hidden" name="_modal" value="edit">
            <input type="hidden" id="edit_url" name="_edit_url" value="{{ $isEditError ? old('_edit_url') : '' }}">
            <input type="hidden" id="edit_img_old" name="_edit_img" value="{{ $isEditError ? old('_edit_img') : '' }}">

            <!-- Ganti Foto + Preview -->
            <div>
                <label class="block text-xs text-gray-300 mb-1">Foto Hidangan</label>
                <label for="edit_image"
                       class="flex items-center gap-3 p-3 rounded-lg bg-[#1E120C] border border-dashed border-[#52382A] hover:border-[#C59B27] cursor-pointer transition">
                    <div id="edit_placeholder"
                         class="{{ ($isEditError && old('_edit_img')) ? 'hidden' : 'flex' }} w-16 h-16 rounded-lg bg-[#2E1D14] border border-[#52382A] items-center justify-center text-[10px] text-gray-400 text-center px-1 flex-shrink-0">
                        No Img
                    </div>
                    <img id="edit_preview"
                         src="{{ $isEditError ? old('_edit_img') : '' }}"
                         data-original-src="{{ $isEditError ? old('_edit_img') : '' }}"
                         alt="Preview Foto"
                         class="{{ ($isEditError && old('_edit_img')) ? '' : 'hidden' }} w-16 h-16 rounded-lg object-cover border border-[#52382A] flex-shrink-0">
                    <div class="min-w-0">
                        <div id="edit_filename" class="text-xs font-semibold text-[#C59B27] truncate">
                            Ganti foto hidangan (opsional)
                        </div>
                        <div class="text-[11px] text-gray-400 mt-0.5">
                            Kosongkan jika tetap pakai foto lama (maks. 2 MB)
                        </div>
                    </div>
                </label>
                <input id="edit_image"
                       type="file"
                       name="image"
                       accept="image/jpeg,image/png,image/webp"
                       onchange="previewFoto(event, 'edit_preview', 'edit_placeholder', 'edit_filename')"
                       class="hidden">
            </div>

            <div>
                <label class="block text-xs text-gray-300 mb-1">Nama Hidangan</label>
                <input type="text"
                       id="edit_name"
                       name="name"
                       value="{{ $isEditError ? old('name') : '' }}"
                       required
                       class="w-full px-3 py-2 rounded bg-[#1E120C] border border-[#52382A] text-white text-sm">
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                <div>
                    <label class="block text-xs text-gray-300 mb-1">Kategori</label>
                    <select id="edit_category_id" name="category_id" required class="w-full px-3 py-2 rounded bg-[#1E120C] border border-[#52382A] text-white text-sm">
                        @foreach($categories as $category)
                            <option value="{{ $category->id }}" {{ ($isEditError && old('category_id') == $category->id) ? 'selected' : '' }}>
                                {{ $category->nama_kategori }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <div>
                    <label class="block text-xs text-gray-300 mb-1">Harga (Rp)</label>
                    <input type="number"
                           id="edit_price"
                           name="price"
                           min="0"
                           step="1"
                           value="{{ $isEditError ? old('price') : '' }}"
                           required
                           class="w-full px-3 py-2 rounded bg-[#1E120C] border border-[#52382A] text-white text-sm">
                </div>
            </div>

            <div>
                <label class="block text-xs text-gray-300 mb-1">Deskripsi Singkat</label>
                <textarea id="edit_description" name="description" rows="2" class="w-full px-3 py-2 rounded bg-[#1E120C] border border-[#52382A] text-white text-sm">{{ $isEditError ? old('description') : '' }}</textarea>
            </div>

            <div>
                <label class="block text-xs text-gray-300 mb-1">Status Ketersediaan</label>
                <select id="edit_available" name="is_available" class="w-full px-3 py-2 rounded bg-[#1E120C] border border-[#52382A] text-white text-sm">
                    <option value="1" {{ ($isEditError && old('is_available') == '1') ? 'selected' : '' }}>Tersedia</option>
                    <option value="0" {{ ($isEditError && old('is_available') === '0') ? 'selected' : '' }}>Tidak Tersedia</option>
                </select>
            </div>

            <div class="flex justify-end gap-2 pt-2">
                <button type="button" onclick="tutupModal('modalEditMenu')" class="px-4 py-2 text-xs text-gray-300 hover:text-white">Batal</button>
                <button type="submit" class="px-4 py-2 bg-[#C59B27] hover:bg-[#a8821d] text-white text-xs font-semibold rounded-lg transition">Update</button>
            </div>
        </form>
    </div>
</div>

<script>
    function bukaModalTambah() {
        document.getElementById('modalTambahMenu').classList.remove('hidden');
    }

    function openEditMenu(button) {
        const updateUrl = button.dataset.updateUrl || '';
        const imageUrl = button.dataset.imageUrl || '';
        const preview = document.getElementById('edit_preview');
        const placeholder = document.getElementById('edit_placeholder');
        const fileInput = document.getElementById('edit_image');
        const fileLabel = document.getElementById('edit_filename');

        document.getElementById('formEditMenu').action = updateUrl;
        document.getElementById('edit_url').value = updateUrl;
        document.getElementById('edit_img_old').value = imageUrl;

        document.getElementById('edit_name').value = button.dataset.name || '';
        document.getElementById('edit_category_id').value = button.dataset.categoryId || '';
        document.getElementById('edit_price').value = button.dataset.price || '';
        document.getElementById('edit_description').value = button.dataset.description || '';
        document.getElementById('edit_available').value = button.dataset.available ?? '1';

        if (preview.dataset.objectUrl) {
            URL.revokeObjectURL(preview.dataset.objectUrl);
            delete preview.dataset.objectUrl;
        }

        fileInput.value = '';
        fileLabel.textContent = 'Ganti foto hidangan (opsional)';
        preview.dataset.originalSrc = imageUrl;

        if (imageUrl) {
            preview.src = imageUrl;
            preview.classList.remove('hidden');
            placeholder.classList.add('hidden');
            placeholder.classList.remove('flex');
        } else {
            preview.src = '';
            preview.classList.add('hidden');
            placeholder.classList.remove('hidden');
            placeholder.classList.add('flex');
        }

        document.getElementById('modalEditMenu').classList.remove('hidden');
    }

    function tutupModal(modalId) {
        document.getElementById(modalId).classList.add('hidden');
    }

    function previewFoto(event, previewId, placeholderId, labelId) {
        const input = event.target;
        const preview = document.getElementById(previewId);
        const placeholder = document.getElementById(placeholderId);
        const label = document.getElementById(labelId);

        if (preview.dataset.objectUrl) {
            URL.revokeObjectURL(preview.dataset.objectUrl);
            delete preview.dataset.objectUrl;
        }

        if (input.files && input.files[0]) {
            const file = input.files[0];
            const objectUrl = URL.createObjectURL(file);
            preview.dataset.objectUrl = objectUrl;
            preview.src = objectUrl;
            preview.classList.remove('hidden');
            placeholder.classList.add('hidden');
            placeholder.classList.remove('flex');
            label.textContent = file.name;
        } else {
            const originalSrc = preview.dataset.originalSrc || '';
            if (originalSrc) {
                preview.src = originalSrc;
                preview.classList.remove('hidden');
                placeholder.classList.add('hidden');
                placeholder.classList.remove('flex');
            } else {
                preview.src = '';
                preview.classList.add('hidden');
                placeholder.classList.remove('hidden');
                placeholder.classList.add('flex');
            }
            label.textContent = previewId === 'edit_preview'
                ? 'Ganti foto hidangan (opsional)'
                : 'Pilih foto hidangan';
        }
    }

    // Tutup modal saat klik area gelap di luar kotak atau tekan Escape
    ['modalTambahMenu', 'modalEditMenu'].forEach(function (id) {
        const modal = document.getElementById(id);
        modal.addEventListener('click', function (e) {
            if (e.target === modal) {
                tutupModal(id);
            }
        });
    });

    document.addEventListener('keydown', function (e) {
        if (e.key === 'Escape') {
            tutupModal('modalTambahMenu');
            tutupModal('modalEditMenu');
        }
    });
</script>
@endsection