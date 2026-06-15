@extends('layouts.shop')

@section('title', 'Keranjang Belanja Anda - ShopPro')

@section('content')
    <div class="max-w-7xl mx-auto px-6 py-6 text-slate-500 text-xs">
        <a href="{{ route('shop.landing') }}" class="hover:text-slate-800">Beranda</a>
        <span class="mx-2">&gt;</span>
        <span class="text-slate-800 font-medium">Keranjang Belanja</span>
    </div>

    <div class="max-w-7xl mx-auto px-6 pb-16">
        <h1 class="text-2xl font-extrabold text-primary-900 font-display mb-8">Keranjang Belanja Anda</h1>

        @if(count($cartItems) > 0)
            <div class="grid grid-cols-1 lg:grid-cols-12 gap-8">
                <!-- Cart Items List -->
                <div class="lg:col-span-8 flex flex-col gap-4">
                    @foreach($cartItems as $item)
                        @php
                            $prod = $item['product'];
                            $slashedPrice = null;
                            $tagsText = '';
                            
                            if ($prod->slug === 'pro-glide-performance-runner') {
                                $slashedPrice = 149.99;
                                $tagsText = 'Warna: Crimson';
                            } elseif ($prod->slug === 'precision-chrono-smartwatch') {
                                $tagsText = 'Seri 5';
                            } elseif ($prod->slug === 'audiocore-anc-headphones') {
                                $tagsText = 'Warna: Midnight';
                            } else {
                                $tagsText = 'SKU: ' . ($prod->sku ?? 'N/A');
                            }
                        @endphp
                        <div class="bg-white border border-slate-100 rounded-xl p-5 flex flex-col sm:flex-row gap-5 relative">
                            <!-- Image -->
                            <a href="{{ route('shop.product.show', $prod->slug) }}" class="w-32 h-32 flex-shrink-0 bg-slate-50 rounded-lg overflow-hidden flex items-center justify-center border border-slate-100 hover:opacity-90 transition-opacity">
                                <img src="{{ $prod->image_path }}" alt="{{ $prod->name }}" class="h-full w-full object-cover">
                            </a>

                            <!-- Details -->
                            <div class="flex-1 flex flex-col justify-between">
                                <div class="pr-8">
                                    <h3 class="text-base font-extrabold text-slate-800 font-display hover:text-primary-700 transition-colors">
                                        <a href="{{ route('shop.product.show', $prod->slug) }}">{{ $prod->name }}</a>
                                    </h3>
                                    <p class="text-xs text-slate-400 mt-1">SKU: {{ $prod->sku ?? 'N/A' }} | {{ $tagsText }}</p>
                                </div>

                                <div class="flex flex-wrap items-center justify-between gap-4 mt-4">
                                    <!-- Qty Control -->
                                    <div class="flex items-center border border-slate-200 rounded-lg h-9 overflow-hidden bg-white">
                                        <button onclick="updateQuantity({{ $prod->id }}, Math.max(0, {{ $item['quantity'] }} - 1))" class="px-3 h-full hover:bg-slate-50 text-slate-600 font-bold transition-colors">-</button>
                                        <span class="px-4 text-xs font-bold text-slate-800">{{ $item['quantity'] }}</span>
                                        <button onclick="updateQuantity({{ $prod->id }}, {{ $item['quantity'] }} + 1)" class="px-3 h-full hover:bg-slate-50 text-slate-600 font-bold transition-colors">+</button>
                                    </div>

                                    <!-- Price -->
                                    <div class="text-right">
                                        @if($slashedPrice)
                                            <span class="text-xs text-slate-400 line-through mr-2">${{ number_format($slashedPrice * $item['quantity'], 2) }}</span>
                                        @endif
                                        <span class="text-base font-extrabold text-primary-900 font-display">${{ number_format($prod->price * $item['quantity'], 2) }}</span>
                                    </div>
                                </div>
                            </div>

                            <!-- Delete button -->
                            <button onclick="removeFromCart({{ $prod->id }})" class="absolute top-5 right-5 text-slate-400 hover:text-red-500 transition-colors">
                                <i class="fa-solid fa-trash-can text-sm"></i>
                            </button>
                        </div>
                    @endforeach

                    <!-- Free shipping banner -->
                    <div class="bg-emerald-50 border border-emerald-100 text-emerald-800 rounded-xl p-4 flex items-center gap-3 mt-4 text-xs font-medium">
                        <i class="fa-solid fa-truck-fast text-base"></i>
                        <span>Pesanan Anda memenuhi syarat untuk <strong class="font-bold">GRATIS Ongkir Ekspres</strong> ke lokasi Anda.</span>
                    </div>
                </div>

                <!-- Order Summary Sidebar -->
                <div class="lg:col-span-4 flex flex-col gap-6">
                    <div class="bg-blue-50/30 border border-slate-100 rounded-xl p-6">
                        <h2 class="text-lg font-bold text-primary-900 font-display mb-6">Ringkasan Pesanan</h2>

                        @php
                            $taxRate = 0.08;
                            $calculatedTax = $total * $taxRate;
                            $grandTotal = $total + $calculatedTax;
                        @endphp

                        <div class="space-y-4 text-xs font-medium text-slate-600 mb-6 pb-6 border-b border-slate-200">
                            <div class="flex justify-between">
                                <span>Subtotal ({{ count($cartItems) }} item)</span>
                                <span class="text-slate-800 font-semibold">${{ number_format($total, 2) }}</span>
                            </div>
                            <div class="flex justify-between">
                                <span>Estimasi Pengiriman</span>
                                <span class="text-emerald-600 font-bold">GRATIS</span>
                            </div>
                            <div class="flex justify-between">
                                <span>Pajak (Dihitung)</span>
                                <span class="text-slate-800 font-semibold">${{ number_format($calculatedTax, 2) }}</span>
                            </div>
                        </div>

                        <div class="flex justify-between items-baseline mb-6">
                            <span class="text-sm font-bold text-slate-800">Total</span>
                            <span class="text-2xl font-extrabold text-primary-900 font-display">${{ number_format($grandTotal, 2) }}</span>
                        </div>

                        <!-- Checkout Button -->
                        <a href="{{ route('cart.checkout.view') }}" class="w-full py-3.5 bg-[#855B00] hover:bg-[#6c4a00] text-white text-xs font-bold rounded-lg transition-colors text-center uppercase tracking-wider block mb-3">
                            Lanjut ke Pembayaran
                        </a>
                        <p class="text-[10px] text-slate-400 text-center mt-3">
                            Dengan membayar, Anda menyetujui <a href="#" class="underline hover:text-slate-600">Syarat & Ketentuan</a> kami.
                        </p>

                        <!-- Safe Checkout Logos -->
                        <div class="mt-8 pt-6 border-t border-slate-200 text-center">
                            <span class="text-[10px] uppercase font-bold text-slate-400 tracking-wider">PEMBAYARAN AMAN MELALUI</span>
                            <div class="flex items-center justify-center gap-4 mt-3 text-slate-400 text-lg">
                                <i class="fa-solid fa-credit-card"></i>
                                <i class="fa-solid fa-wallet"></i>
                                <i class="fa-solid fa-money-bill-wave"></i>
                            </div>
                        </div>

                        <!-- Discount Code -->
                        <div class="mt-6 pt-6 border-t border-slate-200">
                            <span class="text-[11px] font-bold text-slate-700 block mb-2">Kode Diskon</span>
                            <div class="flex gap-2">
                                <input type="text" placeholder="Masukkan kode" class="flex-1 bg-white border border-slate-200 rounded-lg px-3 py-2 text-xs outline-none focus:border-slate-300">
                                <button class="px-4 py-2 bg-primary-900 hover:bg-primary-800 text-white text-xs font-bold rounded-lg transition-colors">Terapkan</button>
                            </div>
                        </div>
                    </div>

                    <!-- Protection Badge -->
                    <div class="flex gap-3 text-xs text-slate-500">
                        <i class="fa-solid fa-shield-halved text-primary-900 text-base mt-0.5"></i>
                        <div>
                            <strong class="font-bold text-slate-700 block">Perlindungan Pembeli ShopPro</strong>
                            <p class="text-[11px] mt-1 leading-relaxed">Pengembalian dana penuh jika barang tidak sesuai deskripsi atau tidak sampai. Dukungan perusahaan handal 24/7.</p>
                        </div>
                    </div>
                </div>
            </div>
        @else
            <div class="bg-white border border-slate-100 rounded-2xl text-center py-16 px-4">
                <div class="w-16 h-16 bg-slate-50 rounded-full flex items-center justify-center mx-auto mb-4 border border-slate-100 text-slate-400">
                    <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 11V7a4 4 0 00-8 0v4M5 9h14l1 12H4L5 9z"></path>
                    </svg>
                </div>
                <h2 class="text-lg font-bold text-slate-800 mb-2 font-display">Keranjang Belanja Kosong</h2>
                <p class="text-xs text-slate-500 mb-6">Belum ada produk di keranjang Anda. Yuk, mulai berbelanja!</p>
                <a href="{{ route('shop.landing') }}" class="px-6 py-3 bg-[#855B00] hover:bg-[#6c4a00] text-white text-xs font-bold rounded-lg transition-colors inline-block">
                    Mulai Belanja
                </a>
            </div>
        @endif
    </div>

    @push('scripts')
        <script>
            function updateQuantity(productId, quantity) {
                fetch('{{ route("cart.update") }}', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': '{{ csrf_token() }}'
                    },
                    body: JSON.stringify({
                        product_id: productId,
                        quantity: parseInt(quantity)
                    })
                })
                .then(response => response.json())
                .then(data => {
                    if (data.success) {
                        location.reload();
                    }
                })
                .catch(error => console.error('Error:', error));
            }

            function removeFromCart(productId) {
                if (confirm('Hapus produk dari keranjang?')) {
                    fetch('{{ route("cart.destroy") }}', {
                        method: 'POST',
                        headers: {
                            'Content-Type': 'application/json',
                            'X-CSRF-TOKEN': '{{ csrf_token() }}'
                        },
                        body: JSON.stringify({
                            product_id: productId
                        })
                    })
                    .then(response => response.json())
                    .then(data => {
                        if (data.success) {
                            location.reload();
                        }
                    })
                    .catch(error => console.error('Error:', error));
                }
            }
        </script>
    @endpush
@endsection
