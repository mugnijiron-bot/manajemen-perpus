@extends('layouts.app')

@section('title', 'Dashboard - Perpustakaan')

@section('content')
<div class="max-w-7xl mx-auto">

    {{-- Header Dashboard --}}
    <div class="mb-6 flex items-center justify-between">
        <div>
            <h1 class="text-2xl sm:text-3xl font-black text-slate-900">
                Dashboard Perpustakaan
            </h1>
            <p class="text-sm text-slate-600 font-bold mt-1">
                Ringkasan sistem manajemen perpustakaan.
            </p>
        </div>

        <a href="{{ route('admin.links.index') }}"
           class="hidden sm:flex bg-green-500 hover:bg-green-400
                  text-slate-950 font-black py-2.5 px-5 rounded-xl
                  border-2 border-slate-900
                  shadow-[4px_4px_0px_0px_#0f172a]
                  hover:translate-x-1 hover:translate-y-1
                  hover:shadow-none transition-all items-center gap-2">
            Kelola Buku
            <i data-lucide="arrow-right" class="w-5 h-5"></i>
        </a>
    </div>


    {{-- Statistik --}}
    <div class="grid grid-cols-1 md:grid-cols-3 gap-5 mb-6">

        {{-- Total Buku --}}
        <div class="bg-green-200 border-2 border-slate-900
                    rounded-2xl p-5
                    shadow-[5px_5px_0px_0px_#0f172a]
                    relative overflow-hidden">

            <i data-lucide="book-open"
               class="w-16 h-16 text-green-300
                      absolute -bottom-2 -right-2"></i>

            <h3 class="text-xs font-black text-slate-700 uppercase">
                Total Buku
            </h3>

            <div class="flex items-baseline gap-2 mt-1">
                <span class="text-4xl font-black text-slate-900">
                    {{ $totalLinks }}
                </span>

                <span class="text-xs font-bold text-slate-600">
                    ({{ $activeLinks }} Tersedia)
                </span>
            </div>
        </div>


        {{-- Buku Tersedia --}}
        <div class="bg-emerald-200 border-2 border-slate-900
                    rounded-2xl p-5
                    shadow-[5px_5px_0px_0px_#0f172a]
                    relative overflow-hidden">

            <i data-lucide="library"
               class="w-16 h-16 text-emerald-300
                      absolute -bottom-2 -right-2"></i>

            <h3 class="text-xs font-black text-slate-700 uppercase">
                Buku Tersedia
            </h3>

            <span class="text-4xl font-black text-slate-900">
                {{ $activeLinks }}
            </span>
        </div>


        {{-- Total Peminjaman --}}
        <div class="bg-lime-200 border-2 border-slate-900
                    rounded-2xl p-5
                    shadow-[5px_5px_0px_0px_#0f172a]
                    relative overflow-hidden">

            <i data-lucide="book-marked"
               class="w-16 h-16 text-lime-300
                      absolute -bottom-2 -right-2"></i>

            <h3 class="text-xs font-black text-slate-700 uppercase">
                Aktivitas Peminjaman
            </h3>

            <span class="text-4xl font-black text-slate-900">
                {{ $totalClicks }}
            </span>
        </div>

    </div>


    {{-- Buku Terpopuler --}}
    <div class="bg-yellow-100 border-2 border-slate-900
                rounded-2xl p-5 mb-6
                shadow-[5px_5px_0px_0px_#0f172a]">

        <div class="flex items-center gap-3">

            <div class="bg-yellow-300 p-3 rounded-xl
                        border-2 border-slate-900">
                <i data-lucide="trophy" class="w-6 h-6"></i>
            </div>

            <div>
                <p class="text-xs font-black uppercase text-slate-600">
                    Buku Terpopuler
                </p>

                @if($topLink)
                    <h2 class="text-lg font-black text-slate-900">
                        {{ $topLink->title }}
                    </h2>

                    <span class="text-xs font-bold">
                        {{ $topLink->clicks }} Peminjaman
                    </span>
                @else
                    <h2 class="font-black text-slate-900">
                        Belum ada data buku
                    </h2>
                @endif
            </div>

        </div>
    </div>


    {{-- Grafik --}}
    <div class="grid grid-cols-1 lg:grid-cols-2 gap-5 mb-8">

        {{-- Grafik Buku --}}
        <div class="bg-white border-2 border-slate-900
                    rounded-2xl p-5
                    shadow-[5px_5px_0px_0px_#0f172a]">

            <h3 class="text-sm font-black text-slate-900
                       border-b-2 border-slate-900
                       pb-3 mb-4 uppercase">
                Statistik Buku
            </h3>

            <div class="relative w-full h-64">
                <canvas id="barChart"></canvas>
            </div>
        </div>


        {{-- Distribusi --}}
        <div class="bg-white border-2 border-slate-900
                    rounded-2xl p-5
                    shadow-[5px_5px_0px_0px_#0f172a]">

            <h3 class="text-sm font-black text-slate-900
                       border-b-2 border-slate-900
                       pb-3 mb-4 uppercase">
                Distribusi Koleksi
            </h3>

            <div class="relative w-full h-64
                        flex justify-center items-center">
                <canvas id="doughnutChart"></canvas>
            </div>
        </div>

    </div>

</div>


{{-- Chart.js --}}
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

<script>
    const chartLabels = @json($chartLabels);
    const chartData = @json($chartData);

    const bgColors = [
        '#86efac',
        '#6ee7b7',
        '#bef264',
        '#fde68a',
        '#a7f3d0'
    ];

    const borderColor = '#0f172a';

    Chart.defaults.font.family = 'Inter, sans-serif';
    Chart.defaults.font.weight = 'bold';
    Chart.defaults.color = '#0f172a';

    // Grafik Statistik Buku
    new Chart(document.getElementById('barChart'), {
        type: 'bar',
        data: {
            labels: chartLabels,
            datasets: [{
                data: chartData,
                backgroundColor: bgColors,
                borderColor: borderColor,
                borderWidth: 2,
                borderRadius: 5
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            scales: {
                y: {
                    beginAtZero: true,
                    ticks: { precision: 0 },
                    grid: { color: '#e2e8f0' }
                },
                x: {
                    grid: { display: false }
                }
            },
            plugins: {
                legend: { display: false }
            }
        }
    });

    // Grafik Distribusi Koleksi
    new Chart(document.getElementById('doughnutChart'), {
        type: 'doughnut',
        data: {
            labels: chartLabels,
            datasets: [{
                data: chartData,
                backgroundColor: bgColors,
                borderColor: borderColor,
                borderWidth: 2
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            plugins: {
                legend: {
                    position: 'right'
                }
            }
        }
    });
</script>

@endsection