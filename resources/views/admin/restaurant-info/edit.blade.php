@extends('layouts.admin')

@section('title', 'Informasi Restoran')

@section('content')
    <div class="mb-6">
        <h1 class="text-2xl font-bold text-[#C59B27]">Informasi Restoran</h1>
        <p class="text-sm text-gray-300 mt-1">Kelola profil, kontak, jam operasional, fasilitas, status aktif, serta foto restoran DineScope.</p>
    </div>

    <form action="{{ route('admin.restaurant-info.update') }}" method="POST" enctype="multipart/form-data"
          class="bg-[#1E120C] border border-[#4A3224] rounded-xl p-6 space-y-6 max-w-4xl">
        @csrf
        @method('PUT')

        <div class="grid grid-cols-1 md:grid-cols-2 gap-5">
            <div>
                <label for="name" class="block text-sm font-medium text-gray-200 mb-1.5">Nama Restoran</label>
                <input type="text" id="name" name="name" value="{{ old('name', $restaurantInfo->name) }}" required
                       class="w-full rounded-lg bg-[#2A1B12] border border-[#4A3224] px-4 py-2.5 text-sm text-white focus:outline-none focus:border-[#C59B27]">
            </div>

            <div>
                <label for="email" class="block text-sm font-medium text-gray-200 mb-1.5">Email</label>
                <input type="email" id="email" name="email" value="{{ old('email', $restaurantInfo->email) }}"
                       class="w-full rounded-lg bg-[#2A1B12] border border-[#4A3224] px-4 py-2.5 text-sm text-white focus:outline-none focus:border-[#C59B27]">
            </div>
        </div>

        <div>
            <label for="description" class="block text-sm font-medium text-gray-200 mb-1.5">Deskripsi</label>
            <textarea id="description" name="description" rows="4"
                      class="w-full rounded-lg bg-[#2A1B12] border border-[#4A3224] px-4 py-2.5 text-sm text-white focus:outline-none focus:border-[#C59B27]">{{ old('description', $restaurantInfo->description) }}</textarea>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 gap-5">
            <div>
                <label for="address" class="block text-sm font-medium text-gray-200 mb-1.5">Alamat</label>
                <input type="text" id="address" name="address" value="{{ old('address', $restaurantInfo->address) }}" required
                       class="w-full rounded-lg bg-[#2A1B12] border border-[#4A3224] px-4 py-2.5 text-sm text-white focus:outline-none focus:border-[#C59B27]">
            </div>

            <div>
                <label for="phone" class="block text-sm font-medium text-gray-200 mb-1.5">Nomor Telepon</label>
                <input type="text" id="phone" name="phone" value="{{ old('phone', $restaurantInfo->phone) }}"
                       class="w-full rounded-lg bg-[#2A1B12] border border-[#4A3224] px-4 py-2.5 text-sm text-white focus:outline-none focus:border-[#C59B27]">
            </div>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 gap-5">
            <div>
                <label for="opening_hours" class="block text-sm font-medium text-gray-200 mb-1.5">Jam Operasional (Senin–Jumat)</label>
                <input type="text" id="opening_hours" name="opening_hours" value="{{ old('opening_hours', $restaurantInfo->opening_hours) }}"
                       placeholder="Contoh: 10.00–22.00"
                       class="w-full rounded-lg bg-[#2A1B12] border border-[#4A3224] px-4 py-2.5 text-sm text-white focus:outline-none focus:border-[#C59B27]">
            </div>

            <div>
                <label for="weekend_hours" class="block text-sm font-medium text-gray-200 mb-1.5">Jam Operasional (Sabtu–Minggu)</label>
                <input type="text" id="weekend_hours" name="weekend_hours" value="{{ old('weekend_hours', $restaurantInfo->weekend_hours) }}"
                       placeholder="Contoh: 10.00–23.59"
                       class="w-full rounded-lg bg-[#2A1B12] border border-[#4A3224] px-4 py-2.5 text-sm text-white focus:outline-none focus:border-[#C59B27]">
            </div>
        </div>

        @php
            $availableFacilities = ['Wi-Fi', 'Parking', 'AC', 'Outdoor', 'Dine-in', 'Takeaway', 'QRIS & Tunai'];
            $selectedFacilities = old('facilities', $restaurantInfo->facilities ?? []);
        @endphp

        <div>
            <span class="block text-sm font-medium text-gray-200 mb-2">Fasilitas Restoran</span>
            <div class="flex flex-wrap gap-3">
                @foreach($availableFacilities as $facility)
                    <label class="inline-flex items-center gap-2 px-3 py-2 rounded-lg bg-[#2A1B12] border border-[#4A3224] text-sm text-gray-200 cursor-pointer hover:border-[#C59B27]">
                        <input type="checkbox" name="facilities[]" value="{{ $facility }}"
                               {{ in_array($facility, $selectedFacilities, true) ? 'checked' : '' }}
                               class="rounded border-[#4A3224] text-[#C59B27] focus:ring-[#C59B27]">
                        <span>{{ $facility }}</span>
                    </label>
                @endforeach
            </div>
        </div>

        <div>
            <label class="inline-flex items-center gap-2 text-sm text-gray-200 cursor-pointer">
                <input type="hidden" name="is_active" value="0">
                <input type="checkbox" name="is_active" value="1"
                       {{ old('is_active', $restaurantInfo->exists ? $restaurantInfo->is_active : true) ? 'checked' : '' }}
                       class="rounded border-[#4A3224] text-[#C59B27] focus:ring-[#C59B27]">
                <span>Status Restoran Aktif</span>
            </label>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 gap-6 pt-2 border-t border-[#3A261B]">
            <div class="space-y-3">
                <label for="interior_image" class="block text-sm font-medium text-gray-200">Foto Interior</label>
                @if($restaurantInfo->interior_image)
                    <img src="{{ \Illuminate\Support\Facades\Storage::disk('public')->url($restaurantInfo->interior_image) }}"
                         alt="Preview foto interior"
                         class="w-full h-44 object-cover rounded-lg border border-[#4A3224]">
                @endif
                <input type="file" id="interior_image" name="interior_image" accept="image/jpeg,image/png,image/webp"
                       class="block w-full text-xs text-gray-300 file:mr-4 file:py-2 file:px-4 file:rounded-lg file:border-0 file:bg-[#C59B27] file:text-[#1E120C] file:font-semibold hover:file:bg-[#d8af3a]">
                <p class="text-xs text-gray-400">JPG, JPEG, PNG, atau WEBP maksimal 2 MB.</p>
            </div>

            <div class="space-y-3">
                <label for="exterior_image" class="block text-sm font-medium text-gray-200">Foto Eksterior</label>
                @if($restaurantInfo->exterior_image)
                    <img src="{{ \Illuminate\Support\Facades\Storage::disk('public')->url($restaurantInfo->exterior_image) }}"
                         alt="Preview foto eksterior"
                         class="w-full h-44 object-cover rounded-lg border border-[#4A3224]">
                @endif
                <input type="file" id="exterior_image" name="exterior_image" accept="image/jpeg,image/png,image/webp"
                       class="block w-full text-xs text-gray-300 file:mr-4 file:py-2 file:px-4 file:rounded-lg file:border-0 file:bg-[#C59B27] file:text-[#1E120C] file:font-semibold hover:file:bg-[#d8af3a]">
                <p class="text-xs text-gray-400">JPG, JPEG, PNG, atau WEBP maksimal 2 MB.</p>
            </div>
        </div>

        <div class="pt-4 border-t border-[#3A261B] flex justify-end">
            <button type="submit"
                    class="px-6 py-2.5 rounded-lg bg-[#C59B27] hover:bg-[#d8af3a] text-[#1E120C] text-sm font-bold transition">
                Simpan Perubahan
            </button>
        </div>
    </form>
@endsection
