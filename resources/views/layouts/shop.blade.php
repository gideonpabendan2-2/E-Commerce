<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'ShopPro - Premium E-Commerce')</title>
    <!-- FontAwesome for icons -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&family=Outfit:wght@500;600;700;800&display=swap" rel="stylesheet">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="antialiased bg-slate-50 text-slate-900 font-sans">
    <!-- Header Navigation -->
    <header class="bg-white border-b border-slate-100 sticky top-0 z-50">
        <nav class="max-w-7xl mx-auto px-6 py-4 flex flex-col lg:flex-row lg:items-center justify-between gap-4">
            <!-- Top Row on Mobile: Logo & Actions -->
            <div class="flex items-center justify-between w-full lg:w-auto">
                <!-- Logo -->
                <a href="{{ route('shop.landing') }}" class="flex items-center gap-2">
                    <span class="text-2xl font-extrabold text-primary-900 tracking-tight font-display">ShopPro</span>
                </a>
                
                @php
                    $cart = session()->get('cart', []);
                    $cartCount = count($cart);
                    $avatarUrl = auth()->check() && auth()->user()->avatar 
                        ? (\Illuminate\Support\Str::startsWith(auth()->user()->avatar, 'http') 
                            ? auth()->user()->avatar 
                            : asset('storage/' . auth()->user()->avatar)) 
                        : 'https://images.unsplash.com/photo-1535713875002-d1d0cf377fde?w=100&h=100&fit=crop&crop=faces';
                @endphp

                <!-- Mobile Actions (Cart, Account) -->
                <div class="flex items-center gap-4 lg:hidden">
                    <!-- Cart -->
                    <a href="{{ route('cart.index') }}" class="relative p-2 text-slate-700 hover:text-slate-900 transition-colors">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 11V7a4 4 0 00-8 0v4M5 9h14l1 12H4L5 9z"></path>
                        </svg>
                        @if($cartCount > 0)
                            <span class="absolute -top-0.5 -right-0.5 bg-amber-500 text-white text-[9px] font-bold w-4 h-4 rounded-full flex items-center justify-center border border-white" data-cart-count>
                                {{ $cartCount }}
                            </span>
                        @endif
                    </a>
                    <!-- Account -->
                    @auth
                        <a href="{{ route('admin.dashboard') }}" class="flex items-center gap-1.5 hover:opacity-90 transition-opacity">
                            <img src="{{ $avatarUrl }}" alt="Avatar" class="w-7 h-7 rounded-full border border-slate-200 object-cover">
                        </a>
                    @else
                        <a href="{{ route('auth.login') }}" class="w-7 h-7 rounded-full bg-slate-100 flex items-center justify-center text-slate-500 border border-slate-200">
                            <i class="fa-solid fa-user text-[10px]"></i>
                        </a>
                    @endauth
                </div>
            </div>

            <!-- Nav Links, Search Bar & Desktop Actions -->
            <div class="flex flex-col lg:flex-row items-center gap-4 w-full lg:w-auto flex-1 lg:justify-end">
                <!-- Nav Links (Desktop) -->
                <div class="hidden lg:flex items-center gap-6">
                    <a href="{{ route('shop.landing') }}" class="text-sm font-semibold text-primary-900 hover:text-primary-700 transition-colors">Produk Terbaru</a>
                    <a href="#categories" class="text-sm font-medium text-slate-600 hover:text-slate-900 transition-colors">Kategori</a>
                    <a href="#" class="text-sm font-medium text-slate-600 hover:text-slate-900 transition-colors">Promo</a>
                    <a href="{{ route('shop.bantuan') }}" class="text-sm font-medium text-slate-600 hover:text-slate-900 transition-colors">Bantuan</a>
                </div>

                <!-- Search Bar -->
                <div class="w-full lg:max-w-lg lg:mx-4">
                    <form action="{{ route('shop.search') }}" method="GET" class="relative w-full">
                        <input type="text" name="q" placeholder="Cari produk impian Anda..." class="w-full bg-slate-100 border border-transparent focus:bg-white focus:border-slate-300 focus:ring-2 focus:ring-primary-100 rounded-lg px-4 py-2.5 pl-10 text-sm transition-all outline-none text-slate-800" value="{{ request('q') }}" />
                        <button type="submit" class="absolute left-3.5 top-1/2 -translate-y-1/2 text-slate-400 hover:text-primary-900 hover:scale-110 transition-all focus:outline-none">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"></path>
                            </svg>
                        </button>
                    </form>
                </div>

                <!-- Desktop Actions -->
                <div class="hidden lg:flex items-center gap-6">
                    <!-- Cart -->
                    <a href="{{ route('cart.index') }}" class="relative p-2 text-slate-700 hover:text-slate-900 transition-colors">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 11V7a4 4 0 00-8 0v4M5 9h14l1 12H4L5 9z"></path>
                        </svg>
                        @if($cartCount > 0)
                            <span class="absolute -top-1.5 -right-1.5 bg-amber-500 text-white text-[10px] font-bold w-5 h-5 rounded-full flex items-center justify-center border-2 border-white" data-cart-count>
                                {{ $cartCount }}
                            </span>
                        @endif
                    </a>
                    <!-- Account -->
                    @auth
                        <a href="{{ route('admin.dashboard') }}" class="flex items-center gap-2 hover:opacity-90 transition-opacity">
                            <img src="{{ $avatarUrl }}" alt="Avatar" class="w-8 h-8 rounded-full border border-slate-200 object-cover">
                            <span class="text-xs font-semibold text-slate-700">Admin</span>
                        </a>
                    @else
                        <a href="{{ route('auth.login') }}" class="flex items-center gap-2 hover:opacity-90 transition-opacity">
                            <div class="w-8 h-8 rounded-full bg-slate-100 flex items-center justify-center text-slate-500 border border-slate-200">
                                <i class="fa-solid fa-user text-xs"></i>
                            </div>
                            <span class="text-xs font-semibold text-slate-700">Akun</span>
                        </a>
                    @endauth
                </div>
            </div>
        </nav>
    </header>

    <!-- Main Content -->
    <main class="min-h-[calc(100vh-280px)]">
        @yield('content')
    </main>

    <!-- Footer -->
    <footer class="bg-[#0B1528] text-slate-400 mt-20">
        <div class="max-w-7xl mx-auto px-6 py-16">
            <div class="grid grid-cols-1 md:grid-cols-4 gap-12 mb-12">
                <!-- Column 1 -->
                <div class="space-y-4">
                    <span class="text-xl font-bold text-white font-display">ShopPro</span>
                    <p class="text-xs leading-relaxed text-slate-400 font-light">Penyedia solusi perdagangan enterprise kelas dunia untuk kebutuhan modern bisnis Anda.</p>
                </div>
                <!-- Column 2 -->
                <div class="space-y-4">
                    <h4 class="text-xs font-bold text-white uppercase tracking-wider">Layanan</h4>
                    <ul class="space-y-2 text-xs">
                        <li><a href="#" class="hover:text-white transition-colors">Info Pengiriman</a></li>
                        <li><a href="#" class="hover:text-white transition-colors">Pengembalian</a></li>
                        <li><a href="{{ route('shop.bantuan') }}" class="hover:text-white transition-colors">Bantuan</a></li>
                    </ul>
                </div>
                <!-- Column 3 -->
                <div class="space-y-4">
                    <h4 class="text-xs font-bold text-white uppercase tracking-wider">Perusahaan</h4>
                    <ul class="space-y-2 text-xs">
                        <li><a href="{{ route('shop.about') }}" class="hover:text-white transition-colors">Tentang Kami</a></li>
                        <li><a href="#" class="hover:text-white transition-colors">Karir</a></li>
                        <li><a href="#" class="hover:text-white transition-colors">Kontak</a></li>
                    </ul>
                </div>
                <!-- Column 4 -->
                <div class="space-y-4">
                    <h4 class="text-xs font-bold text-white uppercase tracking-wider">Sosial Media</h4>
                    <div class="flex items-center gap-3">
                        <a href="#" class="w-8 h-8 rounded-full border border-slate-700 flex items-center justify-center text-slate-400 hover:text-white hover:border-slate-500 transition-all text-xs">
                            <i class="fa-brands fa-twitter"></i>
                        </a>
                        <a href="#" class="w-8 h-8 rounded-full border border-slate-700 flex items-center justify-center text-slate-400 hover:text-white hover:border-slate-500 transition-all text-xs">
                            <i class="fa-brands fa-instagram"></i>
                        </a>
                    </div>
                </div>
            </div>

            <div class="border-t border-slate-800 pt-8 flex flex-col md:flex-row justify-between items-center gap-4 text-xs">
                <p>&copy; 2024 ShopPro Enterprise. Hak cipta dilindungi undang-undang.</p>
                <div class="flex gap-6">
                    <a href="#" class="hover:text-white transition-colors">Kebijakan Privasi</a>
                    <a href="#" class="hover:text-white transition-colors">Syarat & Ketentuan</a>
                </div>
            </div>
        </div>
    </footer>

    @stack('scripts')
</body>
</html>
