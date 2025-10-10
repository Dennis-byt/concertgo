@extends('layouts.admin')

@section('title', 'Dashboard Admin')
@section('content')
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Admin Dashboard</title>
    <link rel="preconnect" href="https://fonts.gstatic.com/" crossorigin />
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <script src="https://cdn.tailwindcss.com?plugins=forms,typography"></script>
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <link href="{{ asset('css/admin_dashboard.css') }}" rel="stylesheet">
</head>
<body class="bg-gradient-to-br from-gray-50 via-blue-50 to-indigo-50 min-h-screen">

<main class="container mx-auto px-4 sm:px-6 lg:px-8 py-8">
    <!-- Header Section -->
    <div class="mb-8 animate-fade-in-up">
        <h2 class="text-4xl font-extrabold text-transparent bg-clip-text bg-gradient-to-r from-blue-600 to-indigo-600 mb-2">
            Dashboard
        </h2>
        <p class="text-gray-600 text-sm">Monitoring dan analisis penjualan tiket event</p>
    </div>

    {{-- Statistics Cards --}}
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6 mb-8">
        {{-- Total Uang Masuk --}}
        <div class="glass-effect rounded-2xl p-6 hover-lift card-shadow-lg animate-fade-in-up" style="animation-delay: 0.1s">
            <div class="flex items-center justify-between">
                <div class="flex-1"> 
                    <div class="flex items-center gap-2 mb-2">
                        <div class="w-2 h-2 rounded-full bg-blue-500 badge-pulse"></div>
                        <h3 class="text-xs font-semibold text-gray-500 uppercase tracking-wide">Total Uang Masuk</h3>
                    </div>
                    <p class="text-3xl font-extrabold text-gray-900 mb-1">
                        Rp{{ number_format($totalPaidAmount, 0, ',', '.') }}
                    </p>
                    <p class="text-xs text-gray-500">Dari pembayaran berhasil</p>
                </div>
                <div class="gradient-blue w-16 h-16 flex items-center justify-center rounded-2xl shadow-lg transform rotate-3">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-8 w-8 text-white" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.592 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.592-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                    </svg>
                </div>
            </div>
        </div>

        {{-- Total Tiket Terjual --}}
        <div class="glass-effect rounded-2xl p-6 hover-lift card-shadow-lg animate-fade-in-up" style="animation-delay: 0.2s">
            <div class="flex items-center justify-between">
                <div class="flex-1">
                    <div class="flex items-center gap-2 mb-2">
                        <div class="w-2 h-2 rounded-full bg-purple-500 badge-pulse"></div>
                        <h3 class="text-xs font-semibold text-gray-500 uppercase tracking-wide">Total Tiket Terjual</h3>
                    </div>
                    <p class="text-3xl font-extrabold text-gray-900 mb-1">{{ number_format($totalTicketsSold) }}</p>
                    <p class="text-xs text-gray-500">Tiket telah dibeli</p>
                </div>
                <div class="gradient-purple w-16 h-16 flex items-center justify-center rounded-2xl shadow-lg transform -rotate-3">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-8 w-8 text-white" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M15 5v2m0 4v2m0 4v2M5 5a2 2 0 00-2 2v3a2 2 0 110 4v3a2 2 0 002 2h14a2 2 0 002-2v-3a2 2 0 110-4V7a2 2 0 00-2-2H5z" />
                    </svg>
                </div>
            </div>
        </div>

        {{-- Total Paid --}}
        <div class="glass-effect rounded-2xl p-6 hover-lift card-shadow-lg animate-fade-in-up" style="animation-delay: 0.3s">
            <div class="flex items-center justify-between">
                <div class="flex-1">
                    <div class="flex items-center gap-2 mb-2">
                        <div class="w-2 h-2 rounded-full bg-green-500 badge-pulse"></div>
                        <h3 class="text-xs font-semibold text-gray-500 uppercase tracking-wide">Pembayaran Berhasil</h3>
                    </div>
                    <p class="text-3xl font-extrabold text-gray-900 mb-1">{{ $totalPaidCount }}</p>
                    <p class="text-xs text-gray-500">Transaksi selesai</p>
                </div>
                <div class="gradient-green w-16 h-16 flex items-center justify-center rounded-2xl shadow-lg transform rotate-3">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-8 w-8 text-white" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" />
                    </svg>
                </div>
            </div>
        </div>

        {{-- Total Unpaid --}}
        <div class="glass-effect rounded-2xl p-6 hover-lift card-shadow-lg animate-fade-in-up" style="animation-delay: 0.4s">
            <div class="flex items-center justify-between">
                <div class="flex-1">
                    <div class="flex items-center gap-2 mb-2">
                        <div class="w-2 h-2 rounded-full bg-red-500 badge-pulse"></div>
                        <h3 class="text-xs font-semibold text-gray-500 uppercase tracking-wide">Belum Dibayar</h3>
                    </div>
                    <p class="text-3xl font-extrabold text-gray-900 mb-1">{{ $totalUnpaidCount }}</p>
                    <p class="text-xs text-gray-500">Menunggu pembayaran</p>
                </div>
                <div class="gradient-red w-16 h-16 flex items-center justify-center rounded-2xl shadow-lg transform -rotate-3">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-8 w-8 text-white" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                    </svg>
                </div>
            </div>
        </div>
    </div>

    {{-- Charts Section --}}
    <div class="grid grid-cols-1 lg:grid-cols-2 gap-6 mb-8">
        {{-- Grafik Penjualan --}}
        <div class="glass-effect rounded-2xl p-6 card-shadow-lg animate-slide-in">
            <h3 class="text-lg font-bold text-gray-900 mb-4 flex items-center gap-2">
                <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 text-blue-600" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z" />
                </svg>
                Grafik Penjualan (6 Bulan Terakhir)
            </h3>
            <canvas id="salesChart"></canvas>
        </div>

        {{-- Top 5 Events --}}
        <div class="glass-effect rounded-2xl p-6 card-shadow-lg animate-slide-in" style="animation-delay: 0.1s">
            <h3 class="text-lg font-bold text-gray-900 mb-4 flex items-center gap-2">
                <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 text-blue-600" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11.049 2.927c.3-.921 1.603-.921 1.902 0l1.519 4.674a1 1 0 00.95.69h4.915c.969 0 1.371 1.24.588 1.81l-3.976 2.888a1 1 0 00-.363 1.118l1.518 4.674c.3.922-.755 1.688-1.538 1.118l-3.976-2.888a1 1 0 00-1.176 0l-3.976 2.888c-.783.57-1.838-.197-1.538-1.118l1.518-4.674a1 1 0 00-.363-1.118l-3.976-2.888c-.784-.57-.38-1.81.588-1.81h4.914a1 1 0 00.951-.69l1.519-4.674z" />
                </svg>
                Top 5 Event Terlaris
            </h3>
            <div class="space-y-3">
                @forelse($topEvents as $index => $event)
                    <div class="flex items-center justify-between p-3 bg-gray-50 rounded-lg hover:bg-gray-100 transition-colors">
                        <div class="flex items-center gap-3">
                            <div class="w-8 h-8 rounded-full bg-gradient-to-r from-blue-600 to-indigo-600 flex items-center justify-center text-white font-bold text-sm">
                                {{ $index + 1 }}
                            </div>
                            <div>
                                <p class="font-semibold text-gray-900 text-sm">{{ $event->title }}</p>
                                <p class="text-xs text-gray-500">{{ $event->transactions_count }} transaksi</p>
                            </div>
                        </div>
                        <div class="text-right">
                            <p class="font-bold text-blue-600 text-sm">Rp{{ number_format($event->transactions_sum_total_amount ?? 0, 0, ',', '.') }}</p>
                        </div>
                    </div>
                @empty
                    <div class="text-center py-8">
                        <p class="text-gray-500">Belum ada data penjualan</p>
                    </div>
                @endforelse
            </div>
        </div>
    </div>

    {{-- Quick Actions --}}
    <div class="glass-effect rounded-2xl p-6 card-shadow-lg animate-fade-in-up">
        <h3 class="text-lg font-bold text-gray-900 mb-4 flex items-center gap-2">
            <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 text-blue-600" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z" />
            </svg>
            Aksi Cepat
        </h3>
        <div class="flex flex-wrap gap-3">
            <a href="{{ route('admin.transaksi') }}" 
               class="btn-ripple px-6 py-3 bg-gradient-to-r from-blue-600 to-indigo-600 hover:from-blue-700 hover:to-indigo-700 text-white rounded-lg font-semibold text-sm shadow-lg hover:shadow-xl transition-all duration-300 flex items-center gap-2">
                <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2" />
                </svg>
                Lihat Semua Transaksi
            </a>
            <a href="{{ route('admin.absensi') }}" 
               class="btn-ripple px-6 py-3 bg-gradient-to-r from-green-600 to-emerald-600 hover:from-green-700 hover:to-emerald-700 text-white rounded-lg font-semibold text-sm shadow-lg hover:shadow-xl transition-all duration-300 flex items-center gap-2">
                <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" />
                </svg>
                Kelola Absensi
            </a>
        </div>
    </div>
</main>

<script>
    // Chart.js - Grafik Penjualan
    const ctx = document.getElementById('salesChart').getContext('2d');
    const salesChart = new Chart(ctx, {
        type: 'line',
        data: {
            labels: @json($salesChart['labels']),
            datasets: [{
                label: 'Penjualan (Rp)',
                data: @json($salesChart['data']),
                borderColor: 'rgb(59, 130, 246)',
                backgroundColor: 'rgba(59, 130, 246, 0.1)',
                tension: 0.4,
                fill: true,
                pointBackgroundColor: 'rgb(59, 130, 246)',
                pointBorderColor: '#fff',
                pointBorderWidth: 2,
                pointRadius: 4,
                pointHoverRadius: 6
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: true,
            plugins: {
                legend: {
                    display: false
                },
                tooltip: {
                    callbacks: {
                        label: function(context) {
                            return 'Rp' + context.parsed.y.toLocaleString('id-ID');
                        }
                    }
                }
            },
            scales: {
                y: {
                    beginAtZero: true,
                    ticks: {
                        callback: function(value) {
                            return 'Rp' + value.toLocaleString('id-ID');
                        }
                    }
                }
            }
        }
    });
</script>

</body>
@endsection
</html>