@extends('layouts.shop')

@section('title', 'Login Admin - ShopPro')

@section('content')
    <div class="min-h-[70vh] flex flex-col items-center justify-center py-12 px-6">
        <div class="w-full max-w-md bg-white border border-slate-100 rounded-2xl shadow-sm p-8">
            <div class="text-center mb-8">
                <span class="text-2xl font-extrabold text-primary-900 font-display block">Pusat Admin</span>
                <span class="text-xs text-slate-400 block mt-1">Kelola katalog produk ShopPro Anda</span>
            </div>

            @if($errors->any())
                <div class="mb-6 p-4 bg-red-50 border border-red-200 rounded-xl text-red-800 text-xs font-medium">
                    <ul class="list-disc list-inside space-y-1">
                        @foreach($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <form action="{{ route('auth.login.post') }}" method="POST" class="space-y-6">
                @csrf

                <!-- Email -->
                <div>
                    <label class="block text-xs font-bold text-slate-500 uppercase mb-2">Email</label>
                    <input type="email" name="email" value="{{ old('email') }}" class="w-full bg-slate-50 border border-slate-200 focus:bg-white focus:border-slate-300 focus:ring-2 focus:ring-primary-100 rounded-lg px-4 py-3 text-xs transition-all outline-none text-slate-800" placeholder="Masukkan email Anda" required>
                </div>

                <!-- Password -->
                <div>
                    <label class="block text-xs font-bold text-slate-500 uppercase mb-2">Password</label>
                    <div class="relative">
                        <input type="password" id="password" name="password" class="w-full bg-slate-50 border border-slate-200 focus:bg-white focus:border-slate-300 focus:ring-2 focus:ring-primary-100 rounded-lg px-4 py-3 text-xs transition-all outline-none text-slate-800 pr-10" placeholder="Masukkan password Anda" required>
                        <button type="button" onclick="togglePasswordVisibility()" class="absolute inset-y-0 right-0 pr-3 flex items-center text-slate-400 hover:text-slate-600 transition-colors focus:outline-none">
                            <i id="password-toggle-icon" class="fa-solid fa-eye text-xs"></i>
                        </button>
                    </div>
                </div>

                <button type="submit" class="w-full py-3.5 bg-primary-900 hover:bg-primary-800 text-white text-xs font-bold rounded-lg transition-colors text-center uppercase tracking-wider shadow-sm">
                    Masuk ke Dashboard
                </button>
            </form>

            <div class="mt-8 pt-6 border-t border-slate-100 text-center">
                <p class="text-[11px] text-slate-400">Hanya untuk administrator terdaftar</p>
                <a href="{{ route('shop.landing') }}" class="inline-block mt-4 text-xs font-bold text-slate-500 hover:text-slate-800 transition-colors">
                    ← Kembali ke Toko
                </a>
            </div>
        </div>
    </div>

    @push('scripts')
        <script>
            function togglePasswordVisibility() {
                const passwordInput = document.getElementById('password');
                const toggleIcon = document.getElementById('password-toggle-icon');
                if (passwordInput.type === 'password') {
                    passwordInput.type = 'text';
                    toggleIcon.classList.remove('fa-eye');
                    toggleIcon.classList.add('fa-eye-slash');
                } else {
                    passwordInput.type = 'password';
                    toggleIcon.classList.remove('fa-eye-slash');
                    toggleIcon.classList.add('fa-eye');
                }
            }
        </script>
    @endpush
@endsection
