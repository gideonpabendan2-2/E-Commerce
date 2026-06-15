@extends('layouts.admin')

@section('title', 'Detail Pesanan #' . $order->order_number . ' - ShopPro')

@section('content')
    <div class="mb-6 flex flex-col sm:flex-row justify-between items-start sm:items-center gap-4">
        <div>
            <a href="{{ route('admin.orders.index') }}" class="text-xs text-slate-400 hover:text-slate-600 flex items-center gap-1.5 mb-2 font-medium">
                <i class="fa-solid fa-arrow-left text-[10px]"></i>
                <span>Kembali ke Daftar Pesanan</span>
            </a>
            <h1 class="text-2xl font-extrabold text-primary-900 font-display">Pesanan #{{ $order->order_number }}</h1>
            <p class="text-xs text-slate-400 mt-1">Dibuat pada {{ $order->created_at->format('d F Y, H:i') }}</p>
        </div>

        <div class="flex items-center gap-2">
            @if($order->status === 'pending')
                <span class="inline-flex items-center gap-1.5 bg-amber-50 text-amber-700 px-3 py-1.5 rounded-full text-xs font-bold">
                    <span class="w-1.5 h-1.5 rounded-full bg-amber-500"></span>
                    <span>Menunggu Pembayaran / Pending</span>
                </span>
            @elseif($order->status === 'processing')
                <span class="inline-flex items-center gap-1.5 bg-blue-50 text-blue-700 px-3 py-1.5 rounded-full text-xs font-bold">
                    <span class="w-1.5 h-1.5 rounded-full bg-blue-500"></span>
                    <span>Sedang Diproses</span>
                </span>
            @elseif($order->status === 'completed')
                <span class="inline-flex items-center gap-1.5 bg-emerald-50 text-emerald-700 px-3 py-1.5 rounded-full text-xs font-bold">
                    <span class="w-1.5 h-1.5 rounded-full bg-emerald-500"></span>
                    <span>Selesai</span>
                </span>
            @else
                <span class="inline-flex items-center gap-1.5 bg-slate-100 text-slate-600 px-3 py-1.5 rounded-full text-xs font-bold">
                    <span class="w-1.5 h-1.5 rounded-full bg-slate-400"></span>
                    <span>Dibatalkan</span>
                </span>
            @endif
        </div>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-12 gap-8">
        <!-- Left Side: Order Items & Customer Details -->
        <div class="lg:col-span-8 space-y-6">
            <!-- Customer Details Card -->
            <div class="bg-white border border-slate-100 rounded-xl p-6 shadow-sm">
                <h3 class="text-sm font-bold text-slate-800 font-display mb-4 uppercase tracking-wider">Detail Pelanggan & Pengiriman</h3>
                <div class="grid grid-cols-1 md:grid-cols-2 gap-6 text-xs text-slate-600 font-medium">
                    <div class="space-y-2">
                        <p class="text-[10px] uppercase font-bold text-slate-400">Nama Pelanggan</p>
                        <p class="text-slate-800 font-semibold text-sm">{{ $order->customer_name }}</p>

                        <p class="text-[10px] uppercase font-bold text-slate-400 mt-4 block">Alamat Email</p>
                        <p>{{ $order->customer_email }}</p>

                        <p class="text-[10px] uppercase font-bold text-slate-400 mt-4 block">Nomor Telepon</p>
                        <p>{{ $order->customer_phone }}</p>
                    </div>
                    <div class="space-y-2">
                        <p class="text-[10px] uppercase font-bold text-slate-400">Alamat Pengiriman</p>
                        <p class="text-slate-800 leading-relaxed font-semibold">{{ $order->shipping_address }}</p>

                        <p class="text-[10px] uppercase font-bold text-slate-400 mt-4 block">Metode Pembayaran</p>
                        <p class="uppercase font-bold text-primary-950 mt-1">{{ str_replace('_', ' ', $order->payment_method) }}</p>
                    </div>
                </div>
            </div>

            <!-- Order Items List -->
            <div class="bg-white border border-slate-100 rounded-xl shadow-sm overflow-hidden">
                <div class="p-6 border-b border-slate-100">
                    <h3 class="text-sm font-bold text-slate-800 font-display uppercase tracking-wider">Daftar Produk Dibeli</h3>
                </div>

                <div class="overflow-x-auto">
                    <table class="w-full text-left border-collapse">
                        <thead>
                            <tr class="bg-slate-50/70 border-b border-slate-100 text-xs font-bold text-slate-400 uppercase tracking-wider">
                                <th class="px-6 py-4">Gambar</th>
                                <th class="px-6 py-4">Nama Produk</th>
                                <th class="px-6 py-4 text-center">Harga</th>
                                <th class="px-6 py-4 text-center">Jumlah</th>
                                <th class="px-6 py-4 text-right">Subtotal</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-slate-100 text-xs text-slate-600 font-medium">
                            @foreach($order->items as $item)
                                @php $prod = $item->product; @endphp
                                <tr class="hover:bg-slate-50/50 transition-colors">
                                    <td class="px-6 py-4">
                                        <div class="w-12 h-12 rounded-lg overflow-hidden border border-slate-100 bg-slate-50 flex items-center justify-center">
                                            @if($prod)
                                                <img src="{{ $prod->image_path }}" alt="{{ $prod->name }}" class="object-cover w-full h-full">
                                            @else
                                                <i class="fa-solid fa-box text-slate-300"></i>
                                            @endif
                                        </div>
                                    </td>
                                    <td class="px-6 py-4">
                                        @if($prod)
                                            <span class="font-bold text-slate-800 block text-sm">{{ $prod->name }}</span>
                                            <span class="text-[10px] text-slate-400 block mt-0.5">SKU: {{ $prod->sku ?? 'N/A' }}</span>
                                        @else
                                            <span class="font-bold text-slate-400 block text-sm">Produk Terhapus</span>
                                        @endif
                                    </td>
                                    <td class="px-6 py-4 text-center font-bold text-slate-800">${{ number_format($item->price, 2) }}</td>
                                    <td class="px-6 py-4 text-center text-slate-800 font-bold">{{ $item->quantity }}x</td>
                                    <td class="px-6 py-4 text-right font-bold text-slate-800">${{ number_format($item->price * $item->quantity, 2) }}</td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
        </div>

        <!-- Right Side: Order Status Action & Calculations -->
        <div class="lg:col-span-4 space-y-6">
            <!-- Status Update Action Card -->
            <div class="bg-white border border-slate-100 rounded-xl p-6 shadow-sm">
                <h3 class="text-sm font-bold text-slate-800 font-display mb-4 uppercase tracking-wider">Perbarui Status</h3>
                
                <form action="{{ route('admin.orders.update', $order) }}" method="POST" class="space-y-4">
                    @csrf
                    @method('PUT')
                    
                    <div>
                        <label for="status" class="block text-[10px] font-bold text-slate-400 uppercase tracking-wider mb-2">Status Pesanan</label>
                        <select name="status" id="status" class="w-full bg-slate-50 border border-slate-200 focus:bg-white focus:border-slate-300 rounded-lg px-3 py-2.5 text-xs outline-none text-slate-700 font-bold">
                            <option value="pending" {{ $order->status === 'pending' ? 'selected' : '' }}>Pending (Menunggu Pembayaran)</option>
                            <option value="processing" {{ $order->status === 'processing' ? 'selected' : '' }}>Diproses (Sedang Disiapkan)</option>
                            <option value="completed" {{ $order->status === 'completed' ? 'selected' : '' }}>Selesai (Pesanan Sampai)</option>
                            <option value="cancelled" {{ $order->status === 'cancelled' ? 'selected' : '' }}>Dibatalkan</option>
                        </select>
                    </div>

                    <button type="submit" class="w-full py-2.5 bg-primary-900 hover:bg-primary-800 text-white text-xs font-bold rounded-lg transition-colors flex items-center justify-center gap-2 shadow-sm">
                        <i class="fa-solid fa-check"></i>
                        <span>Simpan Status</span>
                    </button>
                </form>
            </div>

            <!-- Billing Summary Card -->
            <div class="bg-blue-50/30 border border-slate-100 rounded-xl p-6 shadow-sm">
                <h3 class="text-sm font-bold text-slate-800 font-display mb-4 uppercase tracking-wider">Rincian Pembayaran</h3>
                
                <div class="space-y-3 text-xs font-medium text-slate-600 pb-4 border-b border-slate-200">
                    <div class="flex justify-between">
                        <span>Subtotal</span>
                        <span class="text-slate-800 font-semibold">${{ number_format($order->subtotal, 2) }}</span>
                    </div>
                    <div class="flex justify-between">
                        <span>Pajak</span>
                        <span class="text-slate-800 font-semibold">${{ number_format($order->tax, 2) }}</span>
                    </div>
                    <div class="flex justify-between">
                        <span>Pengiriman</span>
                        @if($order->shipping_fee == 0)
                            <span class="text-emerald-600 font-bold">GRATIS</span>
                        @else
                            <span class="text-slate-800 font-semibold">${{ number_format($order->shipping_fee, 2) }}</span>
                        @endif
                    </div>
                </div>

                <div class="flex justify-between items-baseline mt-4 mb-2">
                    <span class="text-xs font-bold text-slate-800">Total Pembayaran</span>
                    <span class="text-xl font-extrabold text-primary-900 font-display">${{ number_format($order->total_amount, 2) }}</span>
                </div>
            </div>

            <!-- Delete Form -->
            <div class="bg-red-50 border border-red-100 rounded-xl p-6 shadow-sm">
                <h3 class="text-xs font-bold text-red-800 font-display mb-2 uppercase tracking-wider">Zona Bahaya</h3>
                <p class="text-[10px] text-red-600 leading-relaxed mb-4">Menghapus pesanan ini akan menghilangkan datanya secara permanen dari database.</p>

                <form action="{{ route('admin.orders.destroy', $order) }}" method="POST" onsubmit="return confirm('Hapus pesanan ini secara permanen?');">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="w-full py-2 bg-red-600 hover:bg-red-700 text-white text-xs font-bold rounded-lg transition-colors flex items-center justify-center gap-2">
                        <i class="fa-solid fa-trash-can"></i>
                        <span>Hapus Pesanan Ini</span>
                    </button>
                </form>
            </div>
        </div>
    </div>
@endsection
