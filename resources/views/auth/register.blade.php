@extends('layouts.shop')

@section('title', 'Daftar - ShopPro')

@section('content')
    <div class="hero hero-gradient min-h-screen flex items-center justify-center">
        <div class="w-full max-w-md">
            <div class="card card-body">
                <div class="text-center mb-8">
                    <div class="w-16 h-16 bg-gradient-to-br from-primary-900 to-gold-900 rounded-lg flex items-center justify-center mx-auto mb-4">
                        <span class="text-white font-bold text-3xl">SP</span>
                    </div>
                    <h1 class="text-3xl font-bold text-neutral-900">Daftar ShopPro</h1>
                    <p class="text-neutral-600 mt-2">Buat akun baru untuk mulai berbelanja</p>
                </div>

                <form action="#" method="POST" class="space-y-4">
                    @csrf

                    <div>
                        <label class="form-label">Nama Lengkap</label>
                        <input type="text" name="name" value="{{ old('name') }}" class="form-control" placeholder="John Doe" required>
                    </div>

                    <div>
                        <label class="form-label">Email</label>
                        <input type="email" name="email" value="{{ old('email') }}" class="form-control" placeholder="you@example.com" required>
                    </div>

                    <div>
                        <label class="form-label">Password</label>
                        <input type="password" name="password" class="form-control" placeholder="••••••••" required>
                    </div>

                    <div>
                        <label class="form-label">Konfirmasi Password</label>
                        <input type="password" name="password_confirmation" class="form-control" placeholder="••••••••" required>
                    </div>

                    <div class="flex items-center gap-2">
                        <input type="checkbox" id="agree" name="agree" required>
                        <label for="agree" class="text-sm text-neutral-600">
                            Saya setuju dengan <a href="#" class="text-primary-600 hover:text-primary-700">Syarat & Ketentuan</a>
                        </label>
                    </div>

                    <button type="submit" class="btn btn-primary w-full btn-lg">
                        Daftar Sekarang
                    </button>
                </form>

                <div class="mt-6 text-center">
                    <p class="text-neutral-600">Sudah punya akun? <a href="{{ route('auth.login') }}" class="text-primary-600 font-semibold hover:text-primary-700">Masuk di sini</a></p>
                </div>

                <a href="{{ route('shop.landing') }}" class="btn btn-ghost w-full mt-4 justify-center">
                    ← Kembali ke Toko
                </a>
            </div>
        </div>
    </div>
@endsection
