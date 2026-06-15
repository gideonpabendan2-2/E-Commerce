@extends('layouts.shop')

@section('title', 'Checkout Pesanan - ShopPro')

@section('content')
    <div class="max-w-7xl mx-auto px-6 py-6 text-slate-500 text-xs">
        <a href="{{ route('shop.landing') }}" class="hover:text-slate-800">Beranda</a>
        <span class="mx-2">&gt;</span>
        <a href="{{ route('cart.index') }}" class="hover:text-slate-800">Keranjang Belanja</a>
        <span class="mx-2">&gt;</span>
        <span class="text-slate-800 font-medium">Checkout</span>
    </div>

    <div class="max-w-7xl mx-auto px-6 pb-20">
        <h1 class="text-2xl font-extrabold text-primary-900 font-display mb-8">Checkout Pesanan</h1>

        @if ($errors->any())
            <div class="mb-6 p-4 bg-red-50 border border-red-200 rounded-xl">
                <h3 class="font-bold text-red-900 text-xs mb-2">Terjadi kesalahan pengisian form:</h3>
                <ul class="list-disc list-inside text-red-800 text-[11px] space-y-1">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <div class="grid grid-cols-1 lg:grid-cols-12 gap-10">
            <!-- Left Side: Shipping & Payment Form -->
            <div class="lg:col-span-7">
                <form action="{{ route('cart.checkout') }}" method="POST" class="space-y-6" id="checkout-form">
                    @csrf
                    
                    <!-- Information Card -->
                    <div class="bg-white border border-slate-100 rounded-2xl p-6 shadow-sm">
                        <h2 class="text-base font-bold text-slate-800 font-display mb-6 flex items-center gap-2">
                            <i class="fa-regular fa-address-card text-primary-900"></i>
                            <span>Detail Pengiriman</span>
                        </h2>

                        <div class="space-y-4">
                            <!-- Name -->
                            <div>
                                <label for="customer_name" class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-2">Nama Lengkap</label>
                                <input type="text" name="customer_name" id="customer_name" required value="{{ old('customer_name') }}" placeholder="Masukkan nama lengkap Anda" class="w-full bg-slate-50 border border-slate-200 focus:bg-white focus:border-slate-300 focus:ring-2 focus:ring-primary-100 rounded-lg px-4 py-2.5 text-xs transition-all outline-none text-slate-800">
                            </div>

                            <!-- Grid Email & Phone -->
                            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                                <div>
                                    <label for="customer_email" class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-2">Alamat Email</label>
                                    <input type="email" name="customer_email" id="customer_email" required value="{{ old('customer_email') }}" placeholder="contoh@domain.com" class="w-full bg-slate-50 border border-slate-200 focus:bg-white focus:border-slate-300 focus:ring-2 focus:ring-primary-100 rounded-lg px-4 py-2.5 text-xs transition-all outline-none text-slate-800">
                                </div>
                                <div>
                                    <label for="customer_phone" class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-2">Nomor Telepon</label>
                                    <input type="text" name="customer_phone" id="customer_phone" required value="{{ old('customer_phone') }}" placeholder="0812xxxxxxxx" class="w-full bg-slate-50 border border-slate-200 focus:bg-white focus:border-slate-300 focus:ring-2 focus:ring-primary-100 rounded-lg px-4 py-2.5 text-xs transition-all outline-none text-slate-800">
                                </div>
                            </div>

                            <!-- Address -->
                            <div>
                                <label for="shipping_address" class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-2">Alamat Lengkap Pengiriman</label>
                                <textarea name="shipping_address" id="shipping_address" rows="4" required placeholder="Tuliskan alamat lengkap beserta kode pos..." class="w-full bg-slate-50 border border-slate-200 focus:bg-white focus:border-slate-300 focus:ring-2 focus:ring-primary-100 rounded-lg px-4 py-2.5 text-xs transition-all outline-none text-slate-800 resize-none">{{ old('shipping_address') }}</textarea>
                            </div>
                        </div>
                    </div>

                    <!-- Payment Method Card -->
                    <div class="bg-white border border-slate-100 rounded-2xl p-6 shadow-sm">
                        <h2 class="text-base font-bold text-slate-800 font-display mb-6 flex items-center gap-2">
                            <i class="fa-solid fa-wallet text-primary-900"></i>
                            <span>Metode Pembayaran</span>
                        </h2>

                        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                            <!-- Bank Transfer -->
                            <label class="border border-slate-200 hover:border-slate-300 rounded-xl p-4 flex items-start gap-3 cursor-pointer transition-all bg-slate-50/50 hover:bg-slate-50">
                                <input type="radio" name="payment_method" value="bank_transfer" checked class="mt-0.5 text-primary-900 focus:ring-primary-900">
                                <div>
                                    <span class="text-xs font-bold text-slate-800 block">Transfer Bank</span>
                                    <span class="text-[10px] text-slate-400 block mt-0.5">Transfer manual melalui ATM/M-Banking</span>
                                </div>
                            </label>

                            <!-- Credit Card -->
                            <label class="border border-slate-200 hover:border-slate-300 rounded-xl p-4 flex items-start gap-3 cursor-pointer transition-all bg-slate-50/50 hover:bg-slate-50">
                                <input type="radio" name="payment_method" value="credit_card" class="mt-0.5 text-primary-900 focus:ring-primary-900">
                                <div>
                                    <span class="text-xs font-bold text-slate-800 block">Kartu Kredit/Debit</span>
                                    <span class="text-[10px] text-slate-400 block mt-0.5">Mendukung Visa, MasterCard, JCB, dll.</span>
                                </div>
                            </label>

                            <!-- E-Wallet -->
                            <label class="border border-slate-200 hover:border-slate-300 rounded-xl p-4 flex items-start gap-3 cursor-pointer transition-all bg-slate-50/50 hover:bg-slate-50">
                                <input type="radio" name="payment_method" value="e_wallet" class="mt-0.5 text-primary-900 focus:ring-primary-900">
                                <div>
                                    <span class="text-xs font-bold text-slate-800 block">E-Wallet</span>
                                    <span class="text-[10px] text-slate-400 block mt-0.5">OVO, GoPay, Dana, LinkAja, ShopeePay</span>
                                </div>
                            </label>

                            <!-- COD -->
                            <label class="border border-slate-200 hover:border-slate-300 rounded-xl p-4 flex items-start gap-3 cursor-pointer transition-all bg-slate-50/50 hover:bg-slate-50">
                                <input type="radio" name="payment_method" value="cod" class="mt-0.5 text-primary-900 focus:ring-primary-900">
                                <div>
                                    <span class="text-xs font-bold text-slate-800 block">Bayar di Tempat (COD)</span>
                                    <span class="text-[10px] text-slate-400 block mt-0.5">Bayar tunai saat kurir mengantar pesanan</span>
                                </div>
                            </label>
                        </div>
                    </div>

                    <!-- Submit Button -->
                    <button type="submit" id="btn-submit-checkout" class="w-full py-4 bg-[#855B00] hover:bg-[#6c4a00] text-white text-xs font-bold rounded-lg transition-colors text-center uppercase tracking-wider shadow-sm flex items-center justify-center gap-2">
                        <i class="fa-solid fa-lock text-xs"></i>
                        <span>Proses Pesanan Sekarang</span>
                    </button>
                </form>
            </div>

            <!-- Right Side: Order Summary -->
            <div class="lg:col-span-5">
                <div class="bg-blue-50/30 border border-slate-100 rounded-xl p-6 sticky top-24">
                    <h2 class="text-base font-bold text-primary-900 font-display mb-6">Ringkasan Pesanan</h2>

                    <!-- Items Scroll Area -->
                    <div class="divide-y divide-slate-100 max-h-[300px] overflow-y-auto pr-2 mb-6">
                        @foreach ($cartItems as $item)
                            @php $prod = $item['product']; @endphp
                            <div class="py-3 flex gap-4">
                                <div class="w-12 h-12 bg-white rounded border border-slate-100 flex-shrink-0 overflow-hidden flex items-center justify-center">
                                    <img src="{{ $prod->image_path }}" alt="{{ $prod->name }}" class="object-cover w-full h-full">
                                </div>
                                <div class="flex-1 min-w-0">
                                    <span class="text-xs font-bold text-slate-800 block truncate">{{ $prod->name }}</span>
                                    <span class="text-[10px] text-slate-400 block mt-0.5">{{ $item['quantity'] }} x ${{ number_format($prod->price, 2) }}</span>
                                </div>
                                <span class="text-xs font-bold text-slate-800 flex-shrink-0">${{ number_format($prod->price * $item['quantity'], 2) }}</span>
                            </div>
                        @endforeach
                    </div>

                    <!-- Price breakdown -->
                    <div class="space-y-4 text-xs font-medium text-slate-600 mb-6 pb-6 border-b border-slate-200">
                        <div class="flex justify-between">
                            <span>Subtotal ({{ $cartCount }} item)</span>
                            <span class="text-slate-800 font-semibold">${{ number_format($subtotal, 2) }}</span>
                        </div>
                        <div class="flex justify-between">
                            <span>Estimasi Pengiriman</span>
                            @if ($shippingFee == 0)
                                <span class="text-emerald-600 font-bold">GRATIS</span>
                            @else
                                <span class="text-slate-800 font-semibold">${{ number_format($shippingFee, 2) }}</span>
                            @endif
                        </div>
                        <div class="flex justify-between">
                            <span>Pajak ({{ $taxRate }}%)</span>
                            <span class="text-slate-800 font-semibold">${{ number_format($calculatedTax, 2) }}</span>
                        </div>
                    </div>

                    <div class="flex justify-between items-baseline mb-6">
                        <span class="text-sm font-bold text-slate-800">Total</span>
                        <span class="text-2xl font-extrabold text-primary-900 font-display">${{ number_format($total, 2) }}</span>
                    </div>

                    <!-- Protection Notice -->
                    <div class="mt-8 pt-6 border-t border-slate-200/50 flex gap-3 text-xs text-slate-500">
                        <i class="fa-solid fa-shield-halved text-primary-900 text-base mt-0.5 flex-shrink-0"></i>
                        <div>
                            <strong class="font-bold text-slate-700 block">Jaminan Keamanan Pembelian</strong>
                            <p class="text-[10px] mt-1 leading-relaxed">Semua transaksi dienkripsi dengan standar industri SSL. Informasi data diri Anda aman bersama kami.</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const form = document.getElementById('checkout-form');
            const btn = document.getElementById('btn-submit-checkout');
            
            if (form && btn) {
                form.addEventListener('submit', function() {
                    btn.disabled = true;
                    btn.classList.add('opacity-75', 'cursor-not-allowed');
                    btn.innerHTML = `<i class="fa-solid fa-circle-notch animate-spin text-xs"></i> <span>Sedang Memproses...</span>`;
                });
            }
        });
    </script>
@endsection
