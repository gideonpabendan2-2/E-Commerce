@extends('layouts.admin')

@section('page-title', 'Dashboard Admin')

@section('content')
    <!-- Dashboard Stats -->
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6 mb-8">
        <div class="card card-body">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-sm text-neutral-600 mb-1">Total Produk</p>
                    <p class="text-3xl font-bold text-neutral-900">{{ $totalProducts }}</p>
                </div>
                <div class="w-12 h-12 bg-primary-100 rounded-lg flex items-center justify-center">
                    <svg class="w-6 h-6 text-primary-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 7l-8-4-8 4m0 0l8 4m-8-4v10l8 4m0-10l8 4m-8-4v10M8 7l8 4"></path>
                    </svg>
                </div>
            </div>
        </div>

        <div class="card card-body">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-sm text-neutral-600 mb-1">Produk Aktif</p>
                    <p class="text-3xl font-bold text-neutral-900">{{ $activeProducts }}</p>
                </div>
                <div class="w-12 h-12 bg-green-100 rounded-lg flex items-center justify-center">
                    <svg class="w-6 h-6 text-green-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                    </svg>
                </div>
            </div>
        </div>

        <div class="card card-body">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-sm text-neutral-600 mb-1">Stok Rendah</p>
                    <p class="text-3xl font-bold text-neutral-900">{{ $lowStockProducts }}</p>
                </div>
                <div class="w-12 h-12 bg-orange-100 rounded-lg flex items-center justify-center">
                    <svg class="w-6 h-6 text-orange-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4m0 4v.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                    </svg>
                </div>
            </div>
        </div>

        <div class="card card-body">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-sm text-neutral-600 mb-1">Harga Rata-rata</p>
                    <p class="text-3xl font-bold text-neutral-900">Rp {{ number_format($avgPrice, 0, ',', '.') }}</p>
                </div>
                <div class="w-12 h-12 bg-gold-100 rounded-lg flex items-center justify-center">
                    <svg class="w-6 h-6 text-gold-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                    </svg>
                </div>
            </div>
        </div>
    </div>

    <!-- Grafik Penjualan -->
    <div class="card card-body mb-8">
        <div class="flex items-center justify-between mb-6">
            <div>
                <h3 class="text-lg font-bold text-neutral-900 font-display">Grafik Penjualan</h3>
                <p class="text-xs text-slate-400 mt-0.5">Ringkasan pendapatan harian 7 hari terakhir</p>
            </div>
            <span class="bg-blue-50 text-primary-900 text-[10px] font-bold px-2.5 py-1 rounded-full uppercase tracking-wider">Aktif</span>
        </div>
        <div class="w-full h-72">
            <canvas id="salesChart"></canvas>
        </div>
    </div>

    <!-- Quick Actions -->
    <div class="card card-body mb-8">
        <h3 class="text-lg font-bold mb-4">Aksi Cepat</h3>
        <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
            <a href="{{ route('admin.products.create') }}" class="btn btn-primary btn-lg justify-center">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"></path>
                </svg>
                Tambah Produk Baru
            </a>
            <a href="{{ route('admin.products.index') }}" class="btn btn-secondary btn-lg justify-center">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"></path>
                </svg>
                Kelola Inventaris
            </a>
            <a href="{{ route('shop.landing') }}" class="btn btn-ghost btn-lg justify-center">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 6H5a2 2 0 00-2 2v10a2 2 0 002 2h5M16 6h5a2 2 0 012 2v10a2 2 0 01-2 2h-5m-5-9l2 2m0 0l2-2m-2 2V3"></path>
                </svg>
                Lihat Toko
            </a>
        </div>
    </div>

    <!-- Overview -->
    <div class="card card-body">
        <h3 class="text-lg font-bold mb-6">Ringkasan Katalog</h3>
        <div class="grid grid-cols-1 md:grid-cols-2 gap-8">
            <div>
                <h4 class="font-semibold text-neutral-900 mb-4">Total Kategori</h4>
                <p class="text-4xl font-bold text-primary-600 mb-2">{{ $totalCategories }}</p>
                <p class="text-sm text-neutral-600">Kategori produk aktif</p>
            </div>
            <div>
                <h4 class="font-semibold text-neutral-900 mb-4">Status Sistem</h4>
                <div class="space-y-3">
                    <div class="flex items-center gap-3">
                        <span class="w-3 h-3 bg-green-500 rounded-full"></span>
                        <span class="text-sm text-neutral-600">Database: <span class="font-semibold text-green-600">Terhubung</span></span>
                    </div>
                    <div class="flex items-center gap-3">
                        <span class="w-3 h-3 bg-green-500 rounded-full"></span>
                        <span class="text-sm text-neutral-600">Storage: <span class="font-semibold text-green-600">Tersedia</span></span>
                    </div>
                    <div class="flex items-center gap-3">
                        <span class="w-3 h-3 bg-green-500 rounded-full"></span>
                        <span class="text-sm text-neutral-600">Admin: <span class="font-semibold text-green-600">Aktif</span></span>
                    </div>
                </div>
            </div>
        </div>
    </div>

    @push('scripts')
        <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
        <script>
            document.addEventListener('DOMContentLoaded', function() {
                const ctx = document.getElementById('salesChart').getContext('2d');
                
                // Create gradient for area fill
                const gradient = ctx.createLinearGradient(0, 0, 0, 280);
                gradient.addColorStop(0, 'rgba(59, 130, 246, 0.4)');
                gradient.addColorStop(1, 'rgba(59, 130, 246, 0.0)');
                
                new Chart(ctx, {
                    type: 'line',
                    data: {
                        labels: {!! json_encode($salesDates) !!},
                        datasets: [{
                            label: 'Pendapatan ($)',
                            data: {!! json_encode($salesTotals) !!},
                            borderColor: '#2d42d5', // Theme color
                            borderWidth: 3,
                            backgroundColor: gradient,
                            fill: true,
                            tension: 0.35, // Smooth curves
                            pointBackgroundColor: '#2d42d5',
                            pointBorderColor: '#ffffff',
                            pointBorderWidth: 2,
                            pointRadius: 5,
                            pointHoverRadius: 7,
                            pointHoverBackgroundColor: '#2d42d5',
                            pointHoverBorderColor: '#ffffff',
                            pointHoverBorderWidth: 2,
                        }]
                    },
                    options: {
                        responsive: true,
                        maintainAspectRatio: false,
                        plugins: {
                            legend: {
                                display: false
                            },
                            tooltip: {
                                backgroundColor: '#2e2e3e',
                                titleColor: '#ffffff',
                                bodyColor: '#ffffff',
                                padding: 12,
                                cornerRadius: 8,
                                displayColors: false,
                                callbacks: {
                                    label: function(context) {
                                        return ' Pendapatan: $' + context.raw.toFixed(2);
                                    }
                                }
                            }
                        },
                        scales: {
                            y: {
                                grid: {
                                    color: 'rgba(226, 232, 240, 0.6)',
                                    drawBorder: false
                                },
                                ticks: {
                                    color: '#8a8a9f',
                                    font: {
                                        family: 'Inter',
                                        size: 10,
                                        weight: '500'
                                    },
                                    callback: function(value) {
                                        return '$' + value;
                                    }
                                }
                            },
                            x: {
                                grid: {
                                    display: false
                                },
                                ticks: {
                                    color: '#8a8a9f',
                                    font: {
                                        family: 'Inter',
                                        size: 10,
                                        weight: '500'
                                    }
                                }
                            }
                        }
                    }
                });
            });
        </script>
    @endpush
@endsection
