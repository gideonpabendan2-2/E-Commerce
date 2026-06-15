@extends('layouts.shop')

@section('title', 'ShopPro - Belanja Online Terpercaya')

@section('content')
    <!-- Hero Section -->
    <section class="px-6 py-4">
        <div class="max-w-7xl mx-auto rounded-2xl relative overflow-hidden flex flex-col justify-center min-h-[480px] bg-slate-950 text-white shadow-xl">
            <!-- Background Image with Overlay -->
            <div class="absolute inset-0 bg-cover bg-center" style="background-image: url('{{ asset('hero-bg.jpg') }}')"></div>
            <div class="absolute inset-0 bg-gradient-to-r from-[#03153d] via-[#051a4a]/95 to-[#0b2b70]/40"></div>
            
            <!-- SVG Geometrical Circular Wireframe decoration on the right -->
            <div class="absolute right-0 bottom-0 top-0 w-1/2 opacity-25 pointer-events-none hidden md:flex items-center justify-center">
                <svg class="w-full h-full max-w-lg" viewBox="0 0 400 400" fill="none" xmlns="http://www.w3.org/2000/svg">
                    <circle cx="250" cy="200" r="180" stroke="white" stroke-width="0.75" stroke-dasharray="3 3" />
                    <circle cx="250" cy="200" r="130" stroke="white" stroke-width="0.75" />
                    <circle cx="250" cy="200" r="80" stroke="white" stroke-width="0.75" stroke-dasharray="5 5" />
                    <line x1="250" y1="0" x2="250" y2="400" stroke="white" stroke-width="0.5" stroke-dasharray="4 4" />
                    <line x1="0" y1="200" x2="500" y2="200" stroke="white" stroke-width="0.5" stroke-dasharray="4 4" />
                </svg>
            </div>
            
            <!-- Content -->
            <div class="relative z-10 max-w-xl p-8 md:p-16">
                <span class="inline-flex items-center gap-1.5 bg-white/10 backdrop-blur-md text-white text-[10px] font-bold px-3 py-1.5 rounded-full uppercase tracking-wider border border-white/10">
                    <span class="w-1.5 h-1.5 rounded-full bg-[#F59E0B] animate-pulse"></span>
                    PENAWARAN WAKTU TERBATAS
                </span>
                
                <h1 class="text-4xl md:text-5xl font-extrabold mt-6 leading-tight font-display text-white">
                    Masa Depan<br><span class="text-[#F59E0B]">Perdagangan</span><br>Enterprise.
                </h1>
                
                <p class="text-sm md:text-base text-slate-200 mt-4 leading-relaxed font-light">
                    Rasakan efisiensi yang tak tertandingi dengan koleksi musim semi terbaru kami. Alat kelas profesional untuk pedagang modern yang visioner.
                </p>
                
                <div class="flex items-center gap-4 mt-8">
                    <a href="#products" class="px-6 py-3 bg-[#F59E0B] hover:bg-amber-500 active:bg-amber-600 text-slate-900 text-xs font-extrabold rounded-lg transition-all shadow-lg hover:shadow-xl shadow-amber-500/10 hover:shadow-amber-500/20 hover:scale-105 duration-200">
                        Belanja Koleksi
                    </a>
                    <a href="{{ route('shop.about') }}" class="px-6 py-3 bg-white/10 hover:bg-white/20 active:bg-white/30 text-white text-xs font-bold rounded-lg border border-white/15 backdrop-blur-md transition-all hover:scale-105 duration-200">
                        Pelajari Lebih Lanjut
                    </a>
                </div>
            </div>
        </div>
    </section>

    <!-- Categories Section -->
    <section id="categories" class="max-w-7xl mx-auto px-6 py-12">
        <div class="flex items-end justify-between mb-8">
            <div>
                <h2 class="text-xl font-bold text-primary-900 font-display">Telusuri Kategori</h2>
                <p class="text-xs text-slate-500 mt-1">Terorganisir untuk efisiensi administratif Anda</p>
            </div>
            <a href="#" class="text-xs font-bold text-primary-900 flex items-center gap-1 hover:underline">
                Lihat Semua <i class="fa-solid fa-arrow-right text-[10px]"></i>
            </a>
        </div>
        
        <div class="grid grid-cols-2 md:grid-cols-6 gap-4">
            @foreach($categories as $category)
                @php
                    $iconMap = [
                        'elektronik' => 'fa-laptop',
                        'mode' => 'fa-shirt',
                        'rumah-kantor' => 'fa-house',
                        'aksesoris' => 'fa-clock',
                        'olahraga' => 'fa-dumbbell',
                        'lainnya' => 'fa-ellipsis'
                    ];
                    $icon = $iconMap[$category->slug] ?? 'fa-box';
                @endphp
                <a href="{{ route('shop.search', ['category_id' => $category->id]) }}" class="bg-blue-50/50 hover:bg-blue-50 border border-slate-100 rounded-2xl p-6 text-center transition-all hover:shadow-sm">
                    <div class="w-12 h-12 bg-white rounded-xl shadow-sm border border-slate-100 flex items-center justify-center mx-auto mb-3 text-primary-900">
                        <i class="fa-solid {{ $icon }} text-base"></i>
                    </div>
                    <span class="text-xs font-bold text-slate-800 block">{{ $category->name }}</span>
                </a>
            @endforeach
        </div>
    </section>

    <!-- Terlaris Section -->
    @if($bestsellers->count() > 0)
        @php
            $paProduct = $bestsellers->firstWhere('slug', 'pro-audio-series-x1') ?? $bestsellers->first();
            $watchProduct = $bestsellers->firstWhere('slug', 'elite-watch-v4');
            $shoeProduct = $bestsellers->firstWhere('slug', 'velocity-runners');
        @endphp
        <section class="max-w-7xl mx-auto px-6 py-12">
            <div class="flex items-center gap-3 mb-8">
                <h2 class="text-xl font-bold text-primary-900 font-display">Terlaris</h2>
                <span class="bg-[#855B00] text-white text-[9px] font-bold px-2 py-0.5 rounded-full uppercase tracking-wider">GLOBAL FAVORITES</span>
            </div>
            
            <div class="grid grid-cols-1 lg:grid-cols-12 gap-6">
                <!-- Left: Pro-Audio Series X1 -->
                @if($paProduct)
                <div class="lg:col-span-6 bg-black text-white rounded-2xl overflow-hidden relative min-h-[450px] flex flex-col justify-end p-8 group">
                    <a href="{{ route('shop.product.show', $paProduct->slug) }}" class="absolute inset-0 w-full h-full">
                        <img src="{{ $paProduct->image_path }}" alt="{{ $paProduct->name }}" class="absolute inset-0 w-full h-full object-cover opacity-60 group-hover:scale-105 transition-transform duration-500">
                    </a>
                    <div class="absolute inset-0 bg-gradient-to-t from-black via-black/30 to-transparent pointer-events-none"></div>
                    
                    <div class="relative z-10">
                        <span class="bg-[#F59E0B] text-white text-[9px] font-bold px-2 py-0.5 rounded uppercase tracking-wider">BEST SELLER</span>
                        <h3 class="text-2xl font-extrabold mt-3 font-display hover:text-amber-400 transition-colors">
                            <a href="{{ route('shop.product.show', $paProduct->slug) }}">{{ $paProduct->name }}</a>
                        </h3>
                        <p class="text-xs text-slate-300 mt-1 leading-relaxed font-light">Suara studio murni dengan pembatalan bising aktif yang revolusioner.</p>
                        <p class="text-xl font-extrabold text-white mt-4">${{ number_format($paProduct->price, 2) }}</p>
                        <button onclick="addToCart({{ $paProduct->id }})" class="mt-6 px-5 py-2.5 bg-white text-black hover:bg-slate-100 text-xs font-bold rounded-lg transition-colors w-fit flex items-center gap-2">
                            <i class="fa-solid fa-cart-shopping text-xs"></i>
                            <span>Tambah ke Keranjang</span>
                        </button>
                    </div>
                </div>
                @endif

                <!-- Right Stack -->
                <div class="lg:col-span-6 flex flex-col gap-6">
                    <!-- Top Card (Elite Watch v4) -->
                    @if($watchProduct)
                    <div class="bg-white border border-slate-100 rounded-2xl p-6 flex items-center justify-between gap-6 min-h-[210px]">
                        <a href="{{ route('shop.product.show', $watchProduct->slug) }}" class="w-1/3 h-32 flex items-center justify-center overflow-hidden rounded-xl bg-slate-50 border border-slate-100 hover:opacity-95 transition-opacity">
                            <img src="{{ $watchProduct->image_path }}" alt="{{ $watchProduct->name }}" class="h-full object-contain">
                        </a>
                        <div class="flex-1">
                            <h4 class="text-base font-extrabold text-slate-800 font-display hover:text-primary-700 transition-colors">
                                <a href="{{ route('shop.product.show', $watchProduct->slug) }}">{{ $watchProduct->name }}</a>
                            </h4>
                            <p class="text-lg font-bold text-primary-900 mt-2">${{ number_format($watchProduct->price, 2) }}</p>
                            <button onclick="addToCart({{ $watchProduct->id }})" class="mt-4 px-5 py-2 border border-blue-600 hover:bg-blue-50 text-blue-600 text-xs font-bold rounded-lg transition-colors">
                                Tambah
                            </button>
                        </div>
                    </div>
                    @endif

                    <!-- Bottom Card (Velocity Runners) -->
                    @if($shoeProduct)
                    <div class="bg-gradient-to-r from-blue-700 to-blue-500 rounded-2xl p-6 flex items-center justify-between gap-6 min-h-[210px] overflow-hidden text-white relative">
                        <!-- Left Content -->
                        <div class="flex-1 z-10">
                            <span class="text-[9px] font-bold tracking-widest text-blue-200 uppercase">NEW ARRIVAL</span>
                            <h3 class="text-xl font-extrabold font-display mt-1 hover:text-amber-200 transition-colors">
                                <a href="{{ route('shop.product.show', $shoeProduct->slug) }}">{{ $shoeProduct->name }}</a>
                            </h3>
                            <p class="text-lg font-bold mt-2">${{ number_format($shoeProduct->price, 2) }}</p>
                            <button onclick="addToCart({{ $shoeProduct->id }})" class="mt-4 px-5 py-2 bg-[#F59E0B] hover:bg-amber-600 text-white text-xs font-bold rounded-lg transition-colors">
                                Beli Sekarang
                            </button>
                        </div>
                        <!-- Right Image on White Gradient Background -->
                        <a href="{{ route('shop.product.show', $shoeProduct->slug) }}" class="w-1/3 h-32 flex items-center justify-center overflow-hidden rounded-xl bg-white/20 backdrop-blur-sm relative border border-white/10 hover:opacity-95 transition-opacity">
                            <img src="{{ $shoeProduct->image_path }}" alt="{{ $shoeProduct->name }}" class="h-full object-contain">
                        </a>
                    </div>
                    @endif
                </div>
            </div>
        </section>
    @endif

    <!-- Newest Products Section -->
    @if($newest->count() > 0)
        @php
            $p1 = $newest->firstWhere('slug', 'ergopoint-wireless');
            $p2 = $newest->firstWhere('slug', 'aero-shade-classic');
            $p3 = $newest->firstWhere('slug', 'tabpro-elite-11');
            $p4 = $newest->firstWhere('slug', 'tas-kerja-eksekutif');
            
            $carouselProducts = collect([$p1, $p2, $p3, $p4])->filter();
            if($carouselProducts->isEmpty()) {
                $carouselProducts = $newest->take(4);
            }
        @endphp
        <section id="products" class="max-w-7xl mx-auto px-6 py-12">
            <div class="flex items-center justify-between mb-8">
                <h2 class="text-xl font-bold text-primary-900 font-display">Produk Terbaru</h2>
                <div class="flex items-center gap-2">
                    <button class="w-8 h-8 rounded-full border border-slate-200 flex items-center justify-center text-slate-600 hover:bg-slate-50 transition-colors">
                        <i class="fa-solid fa-chevron-left text-xs"></i>
                    </button>
                    <button class="w-8 h-8 rounded-full border border-slate-200 flex items-center justify-center text-slate-600 hover:bg-slate-50 transition-colors">
                        <i class="fa-solid fa-chevron-right text-xs"></i>
                    </button>
                </div>
            </div>
            
            <div class="grid grid-cols-1 md:grid-cols-4 gap-6">
                @foreach($carouselProducts as $prod)
                    @php
                        $catName = $prod->category->name ?? 'Lainnya';
                        $tags = explode(',', $prod->tags);
                        $subCat = count($tags) > 0 ? trim($tags[0]) : '';
                    @endphp
                    <div class="bg-white border border-slate-100 rounded-2xl p-4 flex flex-col justify-between relative group hover:shadow-md transition-shadow">
                        <!-- Heart / Wishlist Icon -->
                        <button class="absolute top-6 right-6 z-10 w-8 h-8 rounded-full bg-white shadow-sm flex items-center justify-center text-slate-400 hover:text-red-500 transition-colors border border-slate-100">
                            <i class="fa-regular fa-heart text-xs"></i>
                        </button>

                        <a href="{{ route('shop.product.show', $prod->slug) }}" class="block w-full h-48 bg-slate-50 rounded-xl overflow-hidden flex items-center justify-center mb-4">
                            <img src="{{ $prod->image_path }}" alt="{{ $prod->name }}" class="h-full w-full object-cover group-hover:scale-105 transition-transform duration-500">
                        </a>

                        <div>
                            <a href="{{ route('shop.product.show', $prod->slug) }}" class="block">
                                <h3 class="text-sm font-bold text-slate-800 hover:text-primary-700 transition-colors line-clamp-1">{{ $prod->name }}</h3>
                            </a>
                            <p class="text-[10px] text-slate-400 mt-1 uppercase font-semibold">
                                {{ $catName }} {{ $subCat ? '/ ' . $subCat : '' }}
                            </p>
                            <div class="flex items-center justify-between mt-4">
                                <span class="text-base font-extrabold text-slate-900">${{ number_format($prod->price, 2) }}</span>
                                <button onclick="addToCart({{ $prod->id }})" class="px-4 py-2 bg-amber-50 hover:bg-amber-100 text-amber-800 text-[11px] font-bold rounded-lg transition-colors">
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
                        // Update cart count in header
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
