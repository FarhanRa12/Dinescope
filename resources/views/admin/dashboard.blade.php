@extends('layouts.admin')
@section('title', 'Dashboard Admin')

@section('content')
<div class="bg-gradient-to-br from-[#8C7B5B] to-[#5E4F38] p-6 rounded-2xl shadow-xl">
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6 mb-6">
        <div class="bg-[#24160F] rounded-2xl p-6 shadow-md">
            <div class="text-4xl font-bold text-white">{{ $totalMenu }}</div>
            <div class="text-sm text-gray-300 mt-2">Menu</div>
        </div>

        <div class="bg-[#24160F] rounded-2xl p-6 shadow-md">
            <div class="text-4xl font-bold text-white">{{ $totalPengguna }}</div>
            <div class="text-sm text-gray-300 mt-2">Pengguna</div>
        </div>

        <div class="bg-[#24160F] rounded-2xl p-6 shadow-md">
            <div class="text-4xl font-bold text-white">{{ $totalUlasan }}</div>
            <div class="text-sm text-gray-300 mt-2">Ulasan</div>
        </div>

        <div class="bg-[#24160F] rounded-2xl p-6 shadow-md">
            <div class="text-4xl font-bold text-white">{{ number_format($avgRating, 1, ',', '.') }}</div>
            <div class="text-sm text-gray-300 mt-2">Rating</div>
        </div>
    </div>

    <div class="bg-[#24160F] rounded-2xl p-6 shadow-md">
        <h2 class="text-sm font-semibold text-gray-200 mb-4">Grafik statistik Ulasan</h2>
        <div class="h-72">
            <canvas id="ulasanChart"></canvas>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
    const ctx = document.getElementById('ulasanChart').getContext('2d');
    new Chart(ctx, {
        type: 'line',
        data: {
            labels: @json($chartLabels),
            datasets: [{
                label: 'Jumlah Ulasan',
                data: @json($chartData),
                borderColor: '#FFFFFF',
                backgroundColor: 'rgba(197, 155, 39, 0.2)',
                borderWidth: 2,
                tension: 0.1,
                pointBackgroundColor: '#C59B27',
                pointRadius: 4
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            plugins: { legend: { display: false } },
            scales: {
                x: { ticks: { color: '#E5E7EB' }, grid: { color: 'rgba(255,255,255,0.08)' } },
                y: { beginAtZero: true, ticks: { color: '#E5E7EB', precision: 0 }, grid: { color: 'rgba(255,255,255,0.08)' } }
            }
        }
    });
</script>
@endsection