@extends('layouts.admin')

@section('title', 'Manajemen Produk - ShopPro')

@section('content')
    <!-- Dashboard Stats Widgets -->
    <div class="grid grid-cols-1 md:grid-cols-4 gap-6 mb-8">
        <!-- Total Katalog -->
        <div class="bg-blue-50/30 border border-slate-100 rounded-xl p-6 flex flex-col justify-between min-h-[120px]">
            <span class="text-xs font-semibold text-slate-500 block">Total Katalog</span>
            <div class="flex items-baseline gap-2 mt-4">
                <span class="text-3xl font-extrabold text-primary-900 font-display">{{ number_format($totalCatalog) }}</span>
                <span class="text-[10px] font-bold text-emerald-600 bg-emerald-50 px-1.5 py-0.5 rounded">+12%</span>
            </div>
        </div>

        <!-- Peringatan Stok Rendah -->
        <div class="bg-blue-50/30 border border-slate-100 rounded-xl p-6 flex flex-col justify-between min-h-[120px]">
            <span class="text-xs font-semibold text-slate-500 block">Peringatan Stok Rendah</span>
            <div class="mt-4">
                <span class="text-3xl font-extrabold text-red-600 font-display">{{ $lowStock }} item</span>
            </div>
        </div>

        <!-- Harga Rata-rata -->
        <div class="bg-blue-50/30 border border-slate-100 rounded-xl p-6 flex flex-col justify-between min-h-[120px]">
            <span class="text-xs font-semibold text-slate-500 block">Harga Rata-rata</span>
            <div class="mt-4">
                <span class="text-3xl font-extrabold text-primary-900 font-display">${{ number_format($avgPrice, 2) }}</span>
            </div>
        </div>

        <!-- Kategori Aktif -->
        <div class="bg-blue-50/30 border border-slate-100 rounded-xl p-6 flex flex-col justify-between min-h-[120px]">
            <span class="text-xs font-semibold text-slate-500 block">Kategori Aktif</span>
            <div class="mt-4">
                <span class="text-3xl font-extrabold text-primary-900 font-display">{{ $activeCategories }}</span>
            </div>
        </div>
    </div>

    <!-- Inventaris Produk Box -->
    <div class="bg-white border border-slate-100 rounded-xl shadow-sm overflow-hidden mb-8">
        <div class="p-6 border-b border-slate-100 flex flex-col sm:flex-row justify-between items-start sm:items-center gap-4">
            <div>
                <h2 class="text-lg font-bold text-primary-900 font-display">Inventaris Produk</h2>
                <p class="text-xs text-slate-400 mt-1">Kelola data produk dan ketersediaan toko Anda</p>
            </div>
            <a href="{{ route('admin.products.create') }}" class="px-5 py-3 bg-[#855B00] hover:bg-[#6c4a00] text-white text-xs font-bold rounded-lg transition-colors flex items-center gap-2">
                <i class="fa-solid fa-plus text-xs"></i>
                <span>Tambah Produk Baru</span>
            </a>
        </div>

        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse">
                <thead>
                    <tr class="bg-slate-50/70 border-b border-slate-100 text-xs font-bold text-slate-400 uppercase tracking-wider">
                        <th class="px-6 py-4">ID</th>
                        <th class="px-6 py-4">Gambar</th>
                        <th class="px-6 py-4">Nama Produk</th>
                        <th class="px-6 py-4">Kategori</th>
                        <th class="px-6 py-4">Harga</th>
                        <th class="px-6 py-4">Stok</th>
                        <th class="px-6 py-4">Status</th>
                        <th class="px-6 py-4 text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100 text-xs text-slate-600 font-medium">
                    @foreach($products as $product)
                        <tr class="hover:bg-slate-50/50 transition-colors">
                            <td class="px-6 py-4 font-mono text-slate-400">#{{ $product->sku ?? 'PRD-'.$product->id }}</td>
                            <td class="px-6 py-4">
                                <div class="w-10 h-10 rounded-lg overflow-hidden border border-slate-100 bg-slate-50 flex items-center justify-center">
                                    <img src="{{ $product->image_path }}" alt="{{ $product->name }}" class="object-cover w-full h-full">
                                </div>
                            </td>
                            <td class="px-6 py-4">
                                <span class="font-bold text-slate-800 block text-sm">{{ $product->name }}</span>
                                <span class="text-[10px] text-slate-400 block mt-0.5">SKU: {{ $product->sku ?? 'N/A' }}</span>
                            </td>
                            <td class="px-6 py-4">
                                <span class="bg-slate-100 text-slate-600 px-2.5 py-1 rounded text-[10px] font-bold uppercase">{{ $product->category->name ?? 'N/A' }}</span>
                            </td>
                            <td class="px-6 py-4 font-bold text-slate-800">${{ number_format($product->price, 2) }}</td>
                            <td class="px-6 py-4">
                                <span class="font-bold {{ $product->stock < 10 ? 'text-red-500' : 'text-slate-800' }}">
                                    {{ $product->stock }} unit
                                </span>
                            </td>
                            <td class="px-6 py-4">
                                @if($product->is_active)
                                    <span class="inline-flex items-center gap-1.5 bg-emerald-50 text-emerald-700 px-2.5 py-1 rounded-full text-[10px] font-bold">
                                        <span class="w-1.5 h-1.5 rounded-full bg-emerald-500"></span>
                                        <span>Aktif</span>
                                    </span>
                                @else
                                    <span class="inline-flex items-center gap-1.5 bg-slate-100 text-slate-600 px-2.5 py-1 rounded-full text-[10px] font-bold">
                                        <span class="w-1.5 h-1.5 rounded-full bg-slate-400"></span>
                                        <span>Nonaktif</span>
                                    </span>
                                @endif
                            </td>
                            <td class="px-6 py-4 text-right">
                                <div class="flex items-center justify-end gap-3">
                                    <a href="{{ route('admin.products.edit', $product) }}" class="text-slate-400 hover:text-primary-900 transition-colors">
                                        <i class="fa-solid fa-pencil text-sm"></i>
                                    </a>
                                    <form action="{{ route('admin.products.destroy', $product) }}" method="POST" onsubmit="return confirm('Hapus produk ini?');" class="inline">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="text-slate-400 hover:text-red-500 transition-colors">
                                            <i class="fa-solid fa-trash-can text-sm"></i>
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>

        <!-- Custom styled Pagination Footer -->
        <div class="px-6 py-4 border-t border-slate-100 flex items-center justify-between">
            <span class="text-xs text-slate-400">Menampilkan 1 sampai {{ $products->count() }} dari {{ $products->total() }} hasil</span>
            <div class="flex items-center gap-1">
                @if($products->onFirstPage())
                    <span class="w-8 h-8 rounded border border-slate-100 flex items-center justify-center text-slate-300 pointer-events-none"><i class="fa-solid fa-chevron-left text-[10px]"></i></span>
                @else
                    <a href="{{ $products->previousPageUrl() }}" class="w-8 h-8 rounded border border-slate-200 flex items-center justify-center text-slate-600 hover:bg-slate-50 transition-colors"><i class="fa-solid fa-chevron-left text-[10px]"></i></a>
                @endif

                @foreach(range(1, $products->lastPage()) as $i)
                    @if($i === $products->currentPage())
                        <span class="w-8 h-8 rounded bg-primary-900 flex items-center justify-center text-white font-bold text-xs">{{ $i }}</span>
                    @else
                        <a href="{{ $products->url($i) }}" class="w-8 h-8 rounded border border-slate-200 flex items-center justify-center text-slate-600 hover:bg-slate-50 transition-colors text-xs">{{ $i }}</a>
                    @endif
                @endforeach

                @if($products->hasMorePages())
                    <a href="{{ $products->nextPageUrl() }}" class="w-8 h-8 rounded border border-slate-200 flex items-center justify-center text-slate-600 hover:bg-slate-50 transition-colors"><i class="fa-solid fa-chevron-right text-[10px]"></i></a>
                @else
                    <span class="w-8 h-8 rounded border border-slate-100 flex items-center justify-center text-slate-300 pointer-events-none"><i class="fa-solid fa-chevron-right text-[10px]"></i></span>
                @endif
            </div>
        </div>
    </div>

    <!-- Company footer block -->
    <div class="flex flex-col md:flex-row justify-between items-center gap-4 text-xs text-slate-400 mt-16 pt-8 border-t border-slate-200/50">
        <div>
            <strong class="font-bold text-slate-700 block text-sm">ShopPro Enterprise</strong>
            <span class="text-[11px] block mt-1">&copy; 2024 ShopPro Enterprise. Hak cipta dilindungi undang-undang.</span>
        </div>
        <div class="flex gap-6 text-[11px] font-semibold text-slate-500">
            <a href="#" class="hover:text-slate-800 transition-colors">Kebijakan Privasi</a>
            <a href="#" class="hover:text-slate-800 transition-colors">Syarat & Ketentuan</a>
            <a href="#" class="hover:text-slate-800 transition-colors">Info Pengiriman</a>
            <a href="#" class="hover:text-slate-800 transition-colors">Pengembalian</a>
        </div>
    </div>
@endsection
