@extends('layouts.shop')

@section('title', 'Hasil Pencarian - ShopPro')

@section('content')
    <div class="max-w-7xl mx-auto px-6 py-12">
        @if($categoryName)
            <h1 class="text-3xl font-extrabold text-primary-900 font-display mb-2">Kategori: {{ $categoryName }}</h1>
            <p class="text-xs text-slate-500 mb-8">Menampilkan produk dalam kategori {{ $categoryName }}</p>
        @else
            <h1 class="text-3xl font-extrabold text-primary-900 font-display mb-2">Hasil Pencarian</h1>
            <p class="text-xs text-slate-500 mb-8">Menampilkan hasil untuk: <span class="font-semibold text-slate-800">"{{ $query }}"</span></p>
        @endif

        @if($products->count() > 0)
            <div class="grid grid-cols-1 md:grid-cols-4 gap-6 mb-12">
                @foreach($products as $product)
                    @php
                        $catName = $product->category->name ?? 'Lainnya';
                        $tags = explode(',', $product->tags);
                        $subCat = count($tags) > 0 ? trim($tags[0]) : '';
                    @endphp
                    <div class="bg-white border border-slate-100 rounded-2xl p-4 flex flex-col justify-between relative group hover:shadow-md transition-shadow">
                        <!-- Heart / Wishlist Icon -->
                        <button class="absolute top-6 right-6 z-10 w-8 h-8 rounded-full bg-white shadow-sm flex items-center justify-center text-slate-400 hover:text-red-500 transition-colors border border-slate-100">
                            <i class="fa-regular fa-heart text-xs"></i>
                        </button>

                        <a href="{{ route('shop.product.show', $product->slug) }}" class="block w-full h-48 bg-slate-50 rounded-xl overflow-hidden flex items-center justify-center mb-4">
                            <img src="{{ $product->image_path }}" alt="{{ $product->name }}" class="h-full w-full object-cover group-hover:scale-105 transition-transform duration-500">
                        </a>

                        <div>
                            <a href="{{ route('shop.product.show', $product->slug) }}" class="block">
                                <h3 class="text-sm font-bold text-slate-800 hover:text-primary-700 transition-colors line-clamp-1">{{ $product->name }}</h3>
                            </a>
                            <p class="text-[10px] text-slate-400 mt-1 uppercase font-semibold">
                                {{ $catName }} {{ $subCat ? '/ ' . $subCat : '' }}
                            </p>
                            <div class="flex items-center justify-between mt-4">
                                <span class="text-base font-extrabold text-slate-900">${{ number_format($product->price, 2) }}</span>
                                <button onclick="addToCart({{ $product->id }})" class="px-4 py-2 bg-amber-50 hover:bg-amber-100 text-amber-800 text-[11px] font-bold rounded-lg transition-colors">
                                    Tambah
                                </button>
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>

            <!-- Pagination -->
            <div class="flex justify-center gap-2">
                {{ $products->links() }}
            </div>
        @else
            <div class="card card-body text-center py-16">
                <svg class="w-24 h-24 text-neutral-300 mx-auto mb-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1" d="M9.172 16.172a4 4 0 015.656 0M9 10h.01M15 10h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                </svg>
                <h2 class="text-2xl font-bold text-neutral-900 mb-2">Tidak Ada Hasil</h2>
                <p class="text-neutral-600 mb-6">Produk yang Anda cari tidak ditemukan. Coba dengan kata kunci lain.</p>
                <a href="{{ route('shop.landing') }}" class="btn btn-primary inline-block">Kembali ke Beranda</a>
            </div>
        @endif
    </div>

    @push('scripts')
        <script>
            function addToCart(productId) {
                fetch('{{ route("cart.store") }}', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': '{{ csrf_token() }}'
                    },
                    body: JSON.stringify({
                        product_id: productId,
                        quantity: 1
                    })
                })
                .then(response => response.json())
                .then(data => {
                    if (data.success) {
                        alert('Produk berhasil ditambahkan ke keranjang!');
                    }
                })
                .catch(error => console.error('Error:', error));
            }
        </script>
    @endpush
@endsection
