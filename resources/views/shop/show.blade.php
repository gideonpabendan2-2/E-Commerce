@extends('layouts.shop')

@section('title', $product->name . ' - ShopPro')

@section('content')
    <!-- Breadcrumbs -->
    <div class="max-w-7xl mx-auto px-6 py-6 text-slate-500 text-xs">
        <a href="{{ route('shop.landing') }}" class="hover:text-slate-800 transition-colors">Beranda</a>
        <span class="mx-2">&gt;</span>
        <a href="{{ route('shop.search', ['category_id' => $product->category_id]) }}" class="hover:text-slate-800 transition-colors">
            {{ $product->category->name ?? 'Kategori' }}
        </a>
        <span class="mx-2">&gt;</span>
        <span class="text-slate-800 font-medium">{{ $product->name }}</span>
    </div>

    <!-- Product Main Detail Info -->
    <section class="max-w-7xl mx-auto px-6 pb-16">
        <div class="grid grid-cols-1 lg:grid-cols-12 gap-12 bg-white border border-slate-100 rounded-3xl p-6 md:p-10 shadow-sm">
            
            <!-- Left Side: Product Image -->
            <div class="lg:col-span-6 flex items-center justify-center bg-slate-50 rounded-2xl overflow-hidden border border-slate-100 relative aspect-square p-6">
                @if(str_contains($product->tags, 'POPULER'))
                    <span class="absolute top-4 left-4 bg-amber-500 text-white text-[9px] font-bold px-2.5 py-1 rounded uppercase tracking-wider shadow-sm z-10">
                        POPULER
                    </span>
                @elseif(str_contains($product->tags, 'BARU'))
                    <span class="absolute top-4 left-4 bg-blue-600 text-white text-[9px] font-bold px-2.5 py-1 rounded uppercase tracking-wider shadow-sm z-10">
                        BARU
                    </span>
                @endif
                
                <img src="{{ $product->image_path }}" alt="{{ $product->name }}" class="max-h-full object-contain rounded-lg hover:scale-105 transition-transform duration-300">
            </div>

            <!-- Right Side: Details & Actions -->
            <div class="lg:col-span-6 flex flex-col justify-between space-y-6">
                <div>
                    <!-- Category & Rating Row -->
                    <div class="flex items-center justify-between gap-4 flex-wrap">
                        <a href="{{ route('shop.search', ['category_id' => $product->category_id]) }}" class="text-[10px] font-extrabold uppercase tracking-widest text-primary-600 hover:text-primary-800 bg-primary-50 px-2.5 py-1 rounded-md transition-colors">
                            {{ $product->category->name ?? 'Lainnya' }}
                        </a>
                        
                        <!-- Rating Stars (Mocked Premium Rating) -->
                        <div class="flex items-center gap-1.5 text-xs text-amber-500">
                            <div class="flex">
                                <i class="fa-solid fa-star"></i>
                                <i class="fa-solid fa-star"></i>
                                <i class="fa-solid fa-star"></i>
                                <i class="fa-solid fa-star"></i>
                                <i class="fa-solid fa-star-half-stroke"></i>
                            </div>
                            <span class="font-bold text-slate-700">4.8</span>
                            <span class="text-slate-400 font-light">(124 ulasan)</span>
                        </div>
                    </div>

                    <!-- Title -->
                    <h1 class="text-2xl md:text-4xl font-extrabold text-slate-900 font-display mt-4 leading-tight">{{ $product->name }}</h1>
                    
                    <!-- SKU and Stock Badges -->
                    <div class="flex items-center gap-3 mt-3 text-xs">
                        <span class="text-slate-400 font-light">SKU: <strong class="font-semibold text-slate-600">{{ $product->sku ?? 'N/A' }}</strong></span>
                        <span class="w-1.5 h-1.5 rounded-full bg-slate-300"></span>
                        @if($product->stock > 0)
                            <span class="text-emerald-600 font-semibold flex items-center gap-1">
                                <span class="w-1.5 h-1.5 rounded-full bg-emerald-500 inline-block animate-pulse"></span>
                                Stok Tersedia ({{ $product->stock }} unit)
                            </span>
                        @else
                            <span class="text-red-500 font-semibold flex items-center gap-1">
                                <span class="w-1.5 h-1.5 rounded-full bg-red-500 inline-block"></span>
                                Stok Habis
                            </span>
                        @endif
                    </div>

                    <!-- Price -->
                    <div class="mt-6 flex items-baseline gap-3">
                        <span class="text-3xl font-extrabold text-primary-900 font-display">${{ number_format($product->price, 2) }}</span>
                    </div>

                    <!-- Description -->
                    <div class="mt-6 border-t border-slate-100 pt-6">
                        <h3 class="text-xs font-bold uppercase text-slate-400 tracking-wider">Deskripsi Produk</h3>
                        <p class="text-sm text-slate-600 mt-2 font-light leading-relaxed">
                            {{ $product->description ?? 'Tidak ada deskripsi untuk produk ini.' }}
                        </p>
                    </div>
                </div>

                <!-- Add to Cart Controls -->
                <div class="border-t border-slate-100 pt-6 space-y-4">
                    @if($product->stock > 0)
                        <div class="flex items-center gap-4">
                            <!-- Qty Selector -->
                            <div class="flex flex-col">
                                <span class="text-[10px] font-bold text-slate-400 uppercase tracking-wider mb-1.5">Jumlah</span>
                                <div class="flex items-center border border-slate-200 rounded-lg h-11 overflow-hidden bg-slate-50">
                                    <button onclick="changeQty(-1)" class="px-4 h-full hover:bg-slate-200 text-slate-600 font-bold transition-colors focus:outline-none">-</button>
                                    <input type="number" id="quantity" value="1" min="1" max="{{ $product->stock }}" class="w-12 text-center text-sm font-bold bg-transparent border-none outline-none text-slate-800 [appearance:textfield] [&::-webkit-outer-spin-button]:appearance-none [&::-webkit-inner-spin-button]:appearance-none" readonly />
                                    <button onclick="changeQty(1)" class="px-4 h-full hover:bg-slate-200 text-slate-600 font-bold transition-colors focus:outline-none">+</button>
                                </div>
                            </div>

                            <!-- Cart Button -->
                            <div class="flex-1 flex flex-col justify-end h-full pt-[18px]">
                                <button onclick="addProductToCart({{ $product->id }})" class="w-full h-11 bg-[#F59E0B] hover:bg-amber-500 active:bg-amber-600 text-slate-900 text-xs font-extrabold rounded-lg transition-all shadow-md hover:shadow-lg flex items-center justify-center gap-2">
                                    <i class="fa-solid fa-cart-plus text-xs"></i>
                                    <span>Tambah ke Keranjang</span>
                                </button>
                            </div>
                        </div>
                    @else
                        <button disabled class="w-full py-3.5 bg-slate-200 text-slate-400 text-xs font-bold rounded-lg cursor-not-allowed flex items-center justify-center gap-2">
                            <i class="fa-solid fa-ban"></i>
                            <span>Stok Habis / Tidak Tersedia</span>
                        </button>
                    @endif
                </div>

            </div>
        </div>
    </section>

    <!-- Related Products Section -->
    @if($relatedProducts->count() > 0)
        <section class="max-w-7xl mx-auto px-6 py-8 border-t border-slate-100">
            <h2 class="text-xl font-bold text-primary-900 font-display mb-8">Produk Terkait</h2>
            
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6">
                @foreach($relatedProducts as $rel)
                    @php
                        $catName = $rel->category->name ?? 'Lainnya';
                        $tags = explode(',', $rel->tags);
                        $subCat = count($tags) > 0 ? trim($tags[0]) : '';
                    @endphp
                    <div class="bg-white border border-slate-100 rounded-2xl p-4 flex flex-col justify-between relative group hover:shadow-md transition-shadow">
                        <!-- Clickable image area -->
                        <a href="{{ route('shop.product.show', $rel->slug) }}" class="block w-full h-48 bg-slate-50 rounded-xl overflow-hidden flex items-center justify-center mb-4">
                            <img src="{{ $rel->image_path }}" alt="{{ $rel->name }}" class="h-full w-full object-cover group-hover:scale-105 transition-transform duration-500">
                        </a>

                        <div>
                            <!-- Clickable title -->
                            <a href="{{ route('shop.product.show', $rel->slug) }}" class="block">
                                <h3 class="text-sm font-bold text-slate-800 hover:text-primary-700 transition-colors line-clamp-1">{{ $rel->name }}</h3>
                            </a>
                            <p class="text-[10px] text-slate-400 mt-1 uppercase font-semibold">
                                {{ $catName }} {{ $subCat ? '/ ' . $subCat : '' }}
                            </p>
                            <div class="flex items-center justify-between mt-4">
                                <span class="text-base font-extrabold text-slate-900">${{ number_format($rel->price, 2) }}</span>
                                <button onclick="addProductToCart({{ $rel->id }}, 1)" class="px-4 py-2 bg-amber-50 hover:bg-amber-100 text-amber-800 text-[11px] font-bold rounded-lg transition-colors">
                                    Tambah
                                </button>
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>
        </section>
    @endif

    @push('scripts')
        <script>
            // Handle Quantity Selector Change
            const qtyInput = document.getElementById('quantity');
            const maxStock = qtyInput ? parseInt(qtyInput.getAttribute('max')) : 1;

            function changeQty(amount) {
                if (!qtyInput) return;
                let currentVal = parseInt(qtyInput.value);
                let newVal = currentVal + amount;
                if (newVal >= 1 && newVal <= maxStock) {
                    qtyInput.value = newVal;
                }
            }

            // Add product to cart with dynamic quantity
            function addProductToCart(productId, fixedQty = null) {
                const quantity = fixedQty !== null ? fixedQty : (qtyInput ? parseInt(qtyInput.value) : 1);
                
                fetch('{{ route("cart.store") }}', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': '{{ csrf_token() }}'
                    },
                    body: JSON.stringify({
                        product_id: productId,
                        quantity: quantity
                    })
                })
                .then(response => response.json())
                .then(data => {
                    if (data.success) {
                        // Update cart count badge
                        document.querySelectorAll('[data-cart-count]').forEach(el => {
                            el.textContent = data.cartCount;
                            el.classList.remove('hidden');
                        });
                        alert('Produk berhasil ditambahkan ke keranjang!');
                    }
                })
                .catch(error => console.error('Error:', error));
            }
        </script>
    @endpush
@endsection
