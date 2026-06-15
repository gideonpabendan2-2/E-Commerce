@extends('layouts.admin')

@section('title', 'Manajemen Pelanggan - ShopPro')

@section('content')
    <!-- Stats Cards -->
    <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-8">
        <!-- Total Pelanggan -->
        <div class="bg-blue-50/30 border border-slate-100 rounded-xl p-6 flex flex-col justify-between min-h-[120px]">
            <span class="text-xs font-semibold text-slate-500 block">Total Pelanggan Terdaftar</span>
            <div class="flex items-baseline gap-2 mt-4">
                <span class="text-3xl font-extrabold text-primary-900 font-display">{{ number_format($totalCustomers) }}</span>
            </div>
        </div>

        <!-- Pelanggan Aktif -->
        <div class="bg-blue-50/30 border border-slate-100 rounded-xl p-6 flex flex-col justify-between min-h-[120px]">
            <span class="text-xs font-semibold text-slate-500 block">Pelanggan Aktif (Telah Berbelanja)</span>
            <div class="mt-4">
                <span class="text-3xl font-extrabold text-emerald-600 font-display">{{ $activeCustomers }}</span>
            </div>
        </div>
    </div>

    <!-- Customers Box -->
    <div class="bg-white border border-slate-100 rounded-xl shadow-sm overflow-hidden mb-8">
        <div class="p-6 border-b border-slate-100 flex flex-col sm:flex-row justify-between items-start sm:items-center gap-4">
            <div>
                <h2 class="text-lg font-bold text-primary-900 font-display">Daftar Pelanggan</h2>
                <p class="text-xs text-slate-400 mt-1">Lihat profil pelanggan dan rekam jejak belanja mereka</p>
            </div>
            
            <form action="{{ route('admin.customers.index') }}" method="GET" class="flex items-center gap-3 w-full sm:w-auto">
                <div class="relative flex-1 sm:flex-none sm:w-60">
                    <input type="text" name="q" value="{{ request('q') }}" placeholder="Cari nama atau email..." class="w-full bg-slate-50 border border-slate-200 focus:bg-white focus:border-slate-300 focus:ring-2 focus:ring-primary-100 rounded-lg px-3 py-2 pl-9 text-xs transition-all outline-none text-slate-800" />
                    <div class="absolute left-3 top-1/2 -translate-y-1/2 text-slate-400">
                        <i class="fa-solid fa-magnifying-glass text-[10px]"></i>
                    </div>
                </div>
                
                @if(request()->filled('q'))
                    <a href="{{ route('admin.customers.index') }}" class="text-xs text-red-500 hover:underline">Reset</a>
                @endif
            </form>
        </div>

        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse">
                <thead>
                    <tr class="bg-slate-50/70 border-b border-slate-100 text-xs font-bold text-slate-400 uppercase tracking-wider">
                        <th class="px-6 py-4">Nama Pelanggan</th>
                        <th class="px-6 py-4">Alamat Email</th>
                        <th class="px-6 py-4">Tanggal Mendaftar</th>
                        <th class="px-6 py-4 text-center">Total Transaksi</th>
                        <th class="px-6 py-4 text-right">Total Belanja</th>
                        <th class="px-6 py-4 text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100 text-xs text-slate-600 font-medium">
                    @forelse($customers as $cust)
                        <tr class="hover:bg-slate-50/50 transition-colors">
                            <td class="px-6 py-4">
                                <div class="flex items-center gap-3">
                                    <div class="w-8 h-8 rounded-full bg-slate-100 text-slate-500 border border-slate-200 flex items-center justify-center font-bold">
                                        {{ strtoupper(substr($cust->name, 0, 1)) }}
                                    </div>
                                    <span class="font-bold text-slate-800 text-sm block">{{ $cust->name }}</span>
                                </div>
                            </td>
                            <td class="px-6 py-4 font-mono text-slate-500">{{ $cust->email }}</td>
                            <td class="px-6 py-4 text-slate-500">{{ $cust->created_at->format('d M Y') }}</td>
                            <td class="px-6 py-4 text-center text-slate-800 font-bold">{{ $cust->orders_count }} kali</td>
                            <td class="px-6 py-4 text-right font-bold text-slate-800">${{ number_format($cust->total_spent, 2) }}</td>
                            <td class="px-6 py-4 text-right">
                                <form action="{{ route('admin.customers.destroy', $cust) }}" method="POST" onsubmit="return confirm('Hapus akun pelanggan ini? Tindakan ini tidak dapat dibatalkan.');" class="inline">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="text-slate-400 hover:text-red-500 transition-colors" title="Hapus Pelanggan">
                                        <i class="fa-solid fa-trash-can text-sm"></i>
                                    </button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="px-6 py-10 text-center text-slate-400">
                                <div class="w-12 h-12 rounded-full bg-slate-50 flex items-center justify-center mx-auto mb-3 border border-slate-100">
                                    <i class="fa-solid fa-user-group text-base text-slate-300"></i>
                                </div>
                                <p class="text-xs">Tidak ada pelanggan terdaftar.</p>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if($customers->hasPages())
            <div class="px-6 py-4 border-t border-slate-100 flex items-center justify-between">
                <span class="text-xs text-slate-400">Menampilkan 1 sampai {{ $customers->count() }} dari {{ $customers->total() }} hasil</span>
                <div class="flex items-center gap-1">
                    @if($customers->onFirstPage())
                        <span class="w-8 h-8 rounded border border-slate-100 flex items-center justify-center text-slate-300 pointer-events-none"><i class="fa-solid fa-chevron-left text-[10px]"></i></span>
                    @else
                        <a href="{{ $customers->appends(request()->query())->previousPageUrl() }}" class="w-8 h-8 rounded border border-slate-200 flex items-center justify-center text-slate-600 hover:bg-slate-50 transition-colors"><i class="fa-solid fa-chevron-left text-[10px]"></i></a>
                    @endif

                    @foreach(range(1, $customers->lastPage()) as $i)
                        @if($i === $customers->currentPage())
                            <span class="w-8 h-8 rounded bg-primary-900 flex items-center justify-center text-white font-bold text-xs">{{ $i }}</span>
                        @else
                            <a href="{{ $customers->appends(request()->query())->url($i) }}" class="w-8 h-8 rounded border border-slate-200 flex items-center justify-center text-slate-600 hover:bg-slate-50 transition-colors text-xs">{{ $i }}</a>
                        @endif
                    @endforeach

                    @if($customers->hasMorePages())
                        <a href="{{ $customers->appends(request()->query())->nextPageUrl() }}" class="w-8 h-8 rounded border border-slate-200 flex items-center justify-center text-slate-600 hover:bg-slate-50 transition-colors"><i class="fa-solid fa-chevron-right text-[10px]"></i></a>
                    @else
                        <span class="w-8 h-8 rounded border border-slate-100 flex items-center justify-center text-slate-300 pointer-events-none"><i class="fa-solid fa-chevron-right text-[10px]"></i></span>
                    @endif
                </div>
            </div>
        @endif
    </div>
@endsection
