@extends('layouts.admin')

@section('title', 'Manajemen Pesanan - ShopPro')

@section('content')
    <!-- Stats Cards -->
    <div class="grid grid-cols-1 md:grid-cols-4 gap-6 mb-8">
        <!-- Total Pesanan -->
        <div class="bg-blue-50/30 border border-slate-100 rounded-xl p-6 flex flex-col justify-between min-h-[120px]">
            <span class="text-xs font-semibold text-slate-500 block">Total Pesanan</span>
            <div class="flex items-baseline gap-2 mt-4">
                <span class="text-3xl font-extrabold text-primary-900 font-display">{{ number_format($totalOrders) }}</span>
            </div>
        </div>

        <!-- Pendapatan Total -->
        <div class="bg-blue-50/30 border border-slate-100 rounded-xl p-6 flex flex-col justify-between min-h-[120px]">
            <span class="text-xs font-semibold text-slate-500 block">Pendapatan Bersih</span>
            <div class="mt-4">
                <span class="text-3xl font-extrabold text-emerald-600 font-display">${{ number_format($totalRevenue, 2) }}</span>
            </div>
        </div>

        <!-- Pesanan Diproses -->
        <div class="bg-blue-50/30 border border-slate-100 rounded-xl p-6 flex flex-col justify-between min-h-[120px]">
            <span class="text-xs font-semibold text-slate-500 block">Pesanan Pending (Menunggu)</span>
            <div class="mt-4">
                <span class="text-3xl font-extrabold text-amber-600 font-display">{{ $pendingOrders }}</span>
            </div>
        </div>

        <!-- Pesanan Selesai -->
        <div class="bg-blue-50/30 border border-slate-100 rounded-xl p-6 flex flex-col justify-between min-h-[120px]">
            <span class="text-xs font-semibold text-slate-500 block">Pesanan Selesai</span>
            <div class="mt-4">
                <span class="text-3xl font-extrabold text-primary-900 font-display">{{ $completedOrders }}</span>
            </div>
        </div>
    </div>

    <!-- Orders Filter Box -->
    <div class="bg-white border border-slate-100 rounded-xl shadow-sm overflow-hidden mb-8">
        <div class="p-6 border-b border-slate-100 flex flex-col sm:flex-row justify-between items-start sm:items-center gap-4">
            <div>
                <h2 class="text-lg font-bold text-primary-900 font-display">Daftar Pesanan</h2>
                <p class="text-xs text-slate-400 mt-1">Kelola transaksi dan status pesanan pembeli</p>
            </div>
            
            <form action="{{ route('admin.orders.index') }}" method="GET" class="flex flex-wrap items-center gap-3 w-full sm:w-auto">
                <div class="relative flex-1 sm:flex-none sm:w-60">
                    <input type="text" name="q" value="{{ request('q') }}" placeholder="Cari nomor pesanan, nama, email..." class="w-full bg-slate-50 border border-slate-200 focus:bg-white focus:border-slate-300 focus:ring-2 focus:ring-primary-100 rounded-lg px-3 py-2 pl-9 text-xs transition-all outline-none text-slate-800" />
                    <div class="absolute left-3 top-1/2 -translate-y-1/2 text-slate-400">
                        <i class="fa-solid fa-magnifying-glass text-[10px]"></i>
                    </div>
                </div>

                <select name="status" onchange="this.form.submit()" class="bg-slate-50 border border-slate-200 focus:bg-white focus:border-slate-300 rounded-lg px-3 py-2 text-xs outline-none text-slate-600 font-medium">
                    <option value="">Semua Status</option>
                    <option value="pending" {{ request('status') == 'pending' ? 'selected' : '' }}>Pending</option>
                    <option value="processing" {{ request('status') == 'processing' ? 'selected' : '' }}>Diproses</option>
                    <option value="completed" {{ request('status') == 'completed' ? 'selected' : '' }}>Selesai</option>
                    <option value="cancelled" {{ request('status') == 'cancelled' ? 'selected' : '' }}>Dibatalkan</option>
                </select>

                @if(request()->anyFilled(['q', 'status']))
                    <a href="{{ route('admin.orders.index') }}" class="text-xs text-red-500 hover:underline">Reset</a>
                @endif
            </form>
        </div>

        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse">
                <thead>
                    <tr class="bg-slate-50/70 border-b border-slate-100 text-xs font-bold text-slate-400 uppercase tracking-wider">
                        <th class="px-6 py-4">Nomor Pesanan</th>
                        <th class="px-6 py-4">Pelanggan</th>
                        <th class="px-6 py-4">Tanggal</th>
                        <th class="px-6 py-4">Pembayaran</th>
                        <th class="px-6 py-4">Total</th>
                        <th class="px-6 py-4">Status</th>
                        <th class="px-6 py-4 text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100 text-xs text-slate-600 font-medium">
                    @forelse($orders as $order)
                        <tr class="hover:bg-slate-50/50 transition-colors">
                            <td class="px-6 py-4 font-mono text-slate-800 font-bold">#{{ $order->order_number }}</td>
                            <td class="px-6 py-4">
                                <span class="font-bold text-slate-800 block text-sm">{{ $order->customer_name }}</span>
                                <span class="text-[10px] text-slate-400 block mt-0.5">{{ $order->customer_email }}</span>
                            </td>
                            <td class="px-6 py-4 text-slate-500">{{ $order->created_at->format('d M Y, H:i') }}</td>
                            <td class="px-6 py-4 uppercase text-[10px] font-bold">
                                {{ str_replace('_', ' ', $order->payment_method) }}
                            </td>
                            <td class="px-6 py-4 font-bold text-slate-800">${{ number_format($order->total_amount, 2) }}</td>
                            <td class="px-6 py-4">
                                @if($order->status === 'pending')
                                    <span class="inline-flex items-center gap-1 bg-amber-50 text-amber-700 px-2.5 py-1 rounded-full text-[10px] font-bold">
                                        <span class="w-1.5 h-1.5 rounded-full bg-amber-500"></span>
                                        <span>Pending</span>
                                    </span>
                                @elseif($order->status === 'processing')
                                    <span class="inline-flex items-center gap-1 bg-blue-50 text-blue-700 px-2.5 py-1 rounded-full text-[10px] font-bold">
                                        <span class="w-1.5 h-1.5 rounded-full bg-blue-500"></span>
                                        <span>Diproses</span>
                                    </span>
                                @elseif($order->status === 'completed')
                                    <span class="inline-flex items-center gap-1 bg-emerald-50 text-emerald-700 px-2.5 py-1 rounded-full text-[10px] font-bold">
                                        <span class="w-1.5 h-1.5 rounded-full bg-emerald-500"></span>
                                        <span>Selesai</span>
                                    </span>
                                @else
                                    <span class="inline-flex items-center gap-1 bg-slate-100 text-slate-600 px-2.5 py-1 rounded-full text-[10px] font-bold">
                                        <span class="w-1.5 h-1.5 rounded-full bg-slate-400"></span>
                                        <span>Dibatalkan</span>
                                    </span>
                                @endif
                            </td>
                            <td class="px-6 py-4 text-right">
                                <div class="flex items-center justify-end gap-3">
                                    <a href="{{ route('admin.orders.show', $order) }}" class="text-slate-400 hover:text-primary-900 transition-colors" title="Detail Pesanan">
                                        <i class="fa-solid fa-eye text-sm"></i>
                                    </a>
                                    <form action="{{ route('admin.orders.destroy', $order) }}" method="POST" onsubmit="return confirm('Hapus pesanan ini secara permanen?');" class="inline">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="text-slate-400 hover:text-red-500 transition-colors" title="Hapus Pesanan">
                                            <i class="fa-solid fa-trash-can text-sm"></i>
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="px-6 py-10 text-center text-slate-400">
                                <div class="w-12 h-12 rounded-full bg-slate-50 flex items-center justify-center mx-auto mb-3 border border-slate-100">
                                    <i class="fa-solid fa-cart-shopping text-base text-slate-300"></i>
                                </div>
                                <p class="text-xs">Tidak ada pesanan ditemukan.</p>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if($orders->hasPages())
            <div class="px-6 py-4 border-t border-slate-100 flex items-center justify-between">
                <span class="text-xs text-slate-400">Menampilkan 1 sampai {{ $orders->count() }} dari {{ $orders->total() }} hasil</span>
                <div class="flex items-center gap-1">
                    @if($orders->onFirstPage())
                        <span class="w-8 h-8 rounded border border-slate-100 flex items-center justify-center text-slate-300 pointer-events-none"><i class="fa-solid fa-chevron-left text-[10px]"></i></span>
                    @else
                        <a href="{{ $orders->appends(request()->query())->previousPageUrl() }}" class="w-8 h-8 rounded border border-slate-200 flex items-center justify-center text-slate-600 hover:bg-slate-50 transition-colors"><i class="fa-solid fa-chevron-left text-[10px]"></i></a>
                    @endif

                    @foreach(range(1, $orders->lastPage()) as $i)
                        @if($i === $orders->currentPage())
                            <span class="w-8 h-8 rounded bg-primary-900 flex items-center justify-center text-white font-bold text-xs">{{ $i }}</span>
                        @else
                            <a href="{{ $orders->appends(request()->query())->url($i) }}" class="w-8 h-8 rounded border border-slate-200 flex items-center justify-center text-slate-600 hover:bg-slate-50 transition-colors text-xs">{{ $i }}</a>
                        @endif
                    @endforeach

                    @if($orders->hasMorePages())
                        <a href="{{ $orders->appends(request()->query())->nextPageUrl() }}" class="w-8 h-8 rounded border border-slate-200 flex items-center justify-center text-slate-600 hover:bg-slate-50 transition-colors"><i class="fa-solid fa-chevron-right text-[10px]"></i></a>
                    @else
                        <span class="w-8 h-8 rounded border border-slate-100 flex items-center justify-center text-slate-300 pointer-events-none"><i class="fa-solid fa-chevron-right text-[10px]"></i></span>
                    @endif
                </div>
            </div>
        @endif
    </div>
@endsection
