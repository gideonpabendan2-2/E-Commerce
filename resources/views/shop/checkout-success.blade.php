@extends('layouts.shop')

@section('title', 'Pesanan Berhasil - ShopPro')

@section('content')
    <div class="container-custom py-20">
        <div class="max-w-md mx-auto card card-body text-center">
            <div class="w-20 h-20 bg-green-100 rounded-full flex items-center justify-center mx-auto mb-6">
                <svg class="w-10 h-10 text-green-600" fill="currentColor" viewBox="0 0 20 20">
                    <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"></path>
                </svg>
            </div>

            <h1 class="text-3xl font-bold text-neutral-900 mb-2">Pesanan Berhasil!</h1>
            <p class="text-neutral-600 mb-6">Terima kasih telah berbelanja di ShopPro. Pesanan Anda akan segera diproses.</p>

            <div class="bg-neutral-50 p-4 rounded-lg mb-6 text-left">
                <p class="text-sm text-neutral-600 mb-1">Nomor Pesanan</p>
                <p class="text-lg font-bold text-neutral-900">#{{ session('order_number') ?? rand(100000, 999999) }}</p>
            </div>

            <div class="bg-blue-50 p-4 rounded-lg mb-6 text-sm text-blue-900 flex items-start gap-3">
                <svg class="w-5 h-5 flex-shrink-0 mt-0.5" fill="currentColor" viewBox="0 0 20 20">
                    <path fill-rule="evenodd" d="M18 5v8a2 2 0 01-2 2h-5l-5 4v-4H4a2 2 0 01-2-2V5a2 2 0 012-2h12a2 2 0 012 2zM7 8H5v2h2V8zm2 0h2v2H9V8zm6 0h-2v2h2V8z" clip-rule="evenodd"></path>
                </svg>
                <div>
                    <p class="font-semibold">Pesanan sedang diproses</p>
                    <p class="text-xs mt-1">Anda akan menerima notifikasi email ketika pesanan Anda dikirim.</p>
                </div>
            </div>

            <a href="{{ route('shop.landing') }}" class="btn btn-primary w-full mb-3">Kembali ke Belanja</a>
            <a href="{{ route('shop.search') }}" class="btn btn-secondary w-full">Lihat Produk Lainnya</a>
        </div>
    </div>
@endsection
