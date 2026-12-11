@extends('layouts.admin')
@section('title', 'Pantau Ulasan')

@section('content')
<div class="mb-6">
    <h1 class="text-2xl font-bold text-[#C59B27]">Pantau Rating & Ulasan Pelanggan</h1>
    <p class="text-xs text-gray-400 mt-1">Sesuai kebijakan DineScope, ulasan bersifat permanen (hanya-lihat).</p>
</div>

<div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-5">
    @forelse($reviews as $rev)
        <div class="bg-[#38251B] rounded-2xl p-5 border border-[#52382A]">
            <div class="flex justify-between items-start mb-2">
                <div>
                    <div class="font-semibold text-white">{{ $rev->user_name ?? 'Pelanggan' }}</div>
                    <div class="text-xs text-[#C59B27]">Menu: {{ $rev->menu_name ?? '-' }}</div>
                </div>
                <span class="text-xs text-gray-400">{{ \Carbon\Carbon::parse($rev->created_at)->diffForHumans() }}</span>
            </div>
            <div class="text-yellow-400 text-sm mb-2">
                ★ {{ $rev->rating ?? $rev->taste_rating ?? 5 }} / 5
            </div>
            <p class="text-sm text-gray-200">{{ $rev->comment ?? $rev->ulasan ?? '-' }}</p>
        </div>
    @empty
        <div class="col-span-3 bg-[#38251B] rounded-2xl p-8 text-center text-sm text-gray-400">
            Belum ada data ulasan dari pelanggan.
        </div>
    @endforelse
</div>
@endsection