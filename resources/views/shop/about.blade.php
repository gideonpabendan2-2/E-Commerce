@extends('layouts.shop')

@section('title', 'Tentang Kami - ShopPro')

@section('content')
    <!-- Hero Section -->
    <section class="relative bg-gradient-to-br from-primary-900 to-primary-800 text-white py-20 px-6 overflow-hidden">
        <!-- SVG Geometrical Circular Wireframe decoration on the right -->
        <div class="absolute right-0 bottom-0 top-0 w-1/2 opacity-15 pointer-events-none hidden md:flex items-center justify-center">
            <svg class="w-full h-full max-w-lg" viewBox="0 0 400 400" fill="none" xmlns="http://www.w3.org/2000/svg">
                <circle cx="250" cy="200" r="180" stroke="white" stroke-width="0.75" stroke-dasharray="3 3" />
                <circle cx="250" cy="200" r="130" stroke="white" stroke-width="0.75" />
                <line x1="250" y1="0" x2="250" y2="400" stroke="white" stroke-width="0.5" stroke-dasharray="4 4" />
            </svg>
        </div>

        <div class="max-w-4xl mx-auto text-center relative z-10">
            <span class="inline-flex items-center gap-1.5 bg-white/10 backdrop-blur-md text-white text-[10px] font-bold px-3.5 py-1.5 rounded-full uppercase tracking-wider border border-white/10 mb-4 animate-pulse-soft">
                Mengenal ShopPro
            </span>
            <h1 class="text-4xl md:text-6xl font-extrabold font-display leading-tight text-white">
                Masa Depan <span class="text-amber-400">E-Commerce</span><br>Enterprise.
            </h1>
            <p class="text-sm md:text-base text-slate-200 mt-4 max-w-2xl mx-auto font-light leading-relaxed">
                Kami membangun platform perdagangan terintegrasi kelas dunia untuk membantu bisnis skala kecil hingga korporasi besar mengelola transaksi secara efisien, aman, dan tanpa batas.
            </p>
        </div>
    </section>

    <!-- Company Story Section -->
    <section class="max-w-7xl mx-auto px-6 py-16">
        <div class="grid grid-cols-1 lg:grid-cols-12 gap-12 items-center">
            <!-- Image / Visual Banner -->
            <div class="lg:col-span-6 relative">
                <div class="absolute -top-4 -left-4 w-72 h-72 bg-amber-400/10 rounded-full blur-3xl pointer-events-none"></div>
                <div class="relative overflow-hidden rounded-2xl border border-slate-100 shadow-xl aspect-video lg:aspect-square">
                    <img src="https://images.unsplash.com/photo-1522071820081-009f0129c71c?w=800&q=80" alt="Tim ShopPro" class="w-full h-full object-cover">
                </div>
            </div>
            
            <!-- Narrative Content -->
            <div class="lg:col-span-6 space-y-6">
                <h2 class="text-2xl md:text-3xl font-extrabold text-primary-900 font-display">Mengapa Kami Berbeda</h2>
                <p class="text-sm text-slate-600 leading-relaxed font-light">
                    Didirikan pada tahun 2024, <strong>ShopPro</strong> lahir dari visi sederhana untuk menyederhanakan proses perdagangan digital yang kompleks bagi semua orang. Kami memahami tantangan administrasi dan operasional yang dihadapi oleh pedagang modern di era digital saat ini.
                </p>
                <p class="text-sm text-slate-600 leading-relaxed font-light">
                    Melalui pengembangan produk yang berfokus pada pengalaman pengguna, integrasi sistem pembayaran yang aman, serta manajemen pergudangan yang cerdas, kami menawarkan solusi lengkap untuk mendorong pertumbuhan bisnis Anda ke level berikutnya.
                </p>
                <div class="pt-4 flex gap-4">
                    <a href="{{ route('shop.landing') }}#products" class="px-5 py-3 bg-primary-900 hover:bg-primary-800 text-white text-xs font-bold rounded-lg transition-all shadow-md">
                        Mulai Belanja
                    </a>
                    <a href="{{ route('shop.bantuan') }}" class="px-5 py-3 border border-slate-200 hover:bg-slate-50 text-slate-700 text-xs font-bold rounded-lg transition-all">
                        Hubungi Support
                    </a>
                </div>
            </div>
        </div>
    </section>

    <!-- Core Values Section -->
    <section class="bg-slate-50 border-y border-slate-100 py-16 px-6">
        <div class="max-w-7xl mx-auto">
            <h2 class="text-2xl font-bold text-primary-900 font-display text-center mb-12">Nilai Inti Perusahaan Kami</h2>
            
            <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
                <div class="bg-white border border-slate-100 rounded-2xl p-8 shadow-sm">
                    <div class="w-12 h-12 bg-blue-50 text-blue-600 rounded-xl flex items-center justify-center mb-6">
                        <i class="fa-solid fa-gem text-lg"></i>
                    </div>
                    <h3 class="text-base font-bold text-slate-800 font-display">Kualitas Tanpa Kompromi</h3>
                    <p class="text-xs text-slate-500 mt-3 font-light leading-relaxed">Kami memastikan setiap produk yang kami tawarkan telah melewati pemeriksaan kualitas yang ketat agar sesuai dengan standar keunggulan profesional.</p>
                </div>

                <div class="bg-white border border-slate-100 rounded-2xl p-8 shadow-sm">
                    <div class="w-12 h-12 bg-amber-50 text-amber-600 rounded-xl flex items-center justify-center mb-6">
                        <i class="fa-solid fa-lightbulb text-lg"></i>
                    </div>
                    <h3 class="text-base font-bold text-slate-800 font-display">Inovasi Berkelanjutan</h3>
                    <p class="text-xs text-slate-500 mt-3 font-light leading-relaxed">Kami selalu memperbarui platform kami dengan fitur-fitur mutakhir untuk menyelaraskan operasi bisnis Anda dengan teknologi terkini.</p>
                </div>

                <div class="bg-white border border-slate-100 rounded-2xl p-8 shadow-sm">
                    <div class="w-12 h-12 bg-emerald-50 text-emerald-600 rounded-xl flex items-center justify-center mb-6">
                        <i class="fa-solid fa-headset text-lg"></i>
                    </div>
                    <h3 class="text-base font-bold text-slate-800 font-display">Dukungan Berdedikasi</h3>
                    <p class="text-xs text-slate-500 mt-3 font-light leading-relaxed">Tim customer support kami selalu siap sedia membantu mengatasi masalah operasional Anda agar transaksi berjalan mulus tanpa gangguan.</p>
                </div>
            </div>
        </div>
    </section>

    <!-- Interactive Stats Section -->
    <section class="max-w-7xl mx-auto px-6 py-16">
        <div class="bg-primary-900 rounded-3xl p-8 md:p-12 text-white relative overflow-hidden shadow-xl">
            <div class="absolute inset-0 bg-cover bg-center opacity-10" style="background-image: url('https://images.unsplash.com/photo-1454165804606-c3d57bc86b40?w=1200')"></div>
            
            <div class="relative z-10 grid grid-cols-2 md:grid-cols-4 gap-8 text-center divide-x-0 divide-y md:divide-y-0 md:divide-x divide-slate-700/50">
                <div class="pt-6 md:pt-0">
                    <span class="text-3xl md:text-5xl font-extrabold font-display block text-amber-400">10K+</span>
                    <span class="text-xs text-slate-300 uppercase tracking-widest mt-2 block font-light">Koleksi Produk</span>
                </div>
                <div class="pt-6 md:pt-0">
                    <span class="text-3xl md:text-5xl font-extrabold font-display block text-amber-400">50K+</span>
                    <span class="text-xs text-slate-300 uppercase tracking-widest mt-2 block font-light">Pengguna Aktif</span>
                </div>
                <div class="pt-6 md:pt-0">
                    <span class="text-3xl md:text-5xl font-extrabold font-display block text-amber-400">99.9%</span>
                    <span class="text-xs text-slate-300 uppercase tracking-widest mt-2 block font-light">Uptime Server</span>
                </div>
                <div class="pt-6 md:pt-0">
                    <span class="text-3xl md:text-5xl font-extrabold font-display block text-amber-400">15+</span>
                    <span class="text-xs text-slate-300 uppercase tracking-widest mt-2 block font-light">Negara Mitra</span>
                </div>
            </div>
        </div>
    </section>

    <!-- Leadership/Team Section -->
    <section class="max-w-7xl mx-auto px-6 py-12 mb-12">
        <h2 class="text-2xl font-bold text-primary-900 font-display text-center mb-2">Tim Kepemimpinan Kami</h2>
        <p class="text-xs text-slate-500 mt-1 text-center mb-12 font-light">Para visioner di balik layar yang memandu misi perdagangan ShopPro</p>
        
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6">
            <!-- Member 1 -->
            <div class="bg-white border border-slate-100 rounded-2xl p-4 text-center group hover:shadow-md transition-shadow">
                <div class="w-32 h-32 rounded-full overflow-hidden mx-auto mb-4 border-2 border-slate-100 group-hover:border-primary-100 transition-colors">
                    <img src="https://images.unsplash.com/photo-1507003211169-0a1dd7228f2d?w=200&h=200&fit=crop&crop=faces" alt="Founder" class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-300">
                </div>
                <h3 class="text-sm font-bold text-slate-800">Alexander Wright</h3>
                <span class="text-[10px] text-primary-600 uppercase font-bold tracking-wider block mt-1">Chief Executive Officer</span>
                <p class="text-[10px] text-slate-500 mt-3 font-light leading-relaxed">Lebih dari 12 tahun memimpin inovasi produk digital skala global.</p>
            </div>

            <!-- Member 2 -->
            <div class="bg-white border border-slate-100 rounded-2xl p-4 text-center group hover:shadow-md transition-shadow">
                <div class="w-32 h-32 rounded-full overflow-hidden mx-auto mb-4 border-2 border-slate-100 group-hover:border-primary-100 transition-colors">
                    <img src="https://images.unsplash.com/photo-1494790108377-be9c29b29330?w=200&h=200&fit=crop&crop=faces" alt="CTO" class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-300">
                </div>
                <h3 class="text-sm font-bold text-slate-800">Sarah Chen</h3>
                <span class="text-[10px] text-primary-600 uppercase font-bold tracking-wider block mt-1">Chief Technology Officer</span>
                <p class="text-[10px] text-slate-500 mt-3 font-light leading-relaxed">Ahli arsitektur komputasi awan dan sistem keamanan enterprise.</p>
            </div>

            <!-- Member 3 -->
            <div class="bg-white border border-slate-100 rounded-2xl p-4 text-center group hover:shadow-md transition-shadow">
                <div class="w-32 h-32 rounded-full overflow-hidden mx-auto mb-4 border-2 border-slate-100 group-hover:border-primary-100 transition-colors">
                    <img src="https://images.unsplash.com/photo-1500648767791-00dcc994a43e?w=200&h=200&fit=crop&crop=faces" alt="COO" class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-300">
                </div>
                <h3 class="text-sm font-bold text-slate-800">Marcus Sterling</h3>
                <span class="text-[10px] text-primary-600 uppercase font-bold tracking-wider block mt-1">Chief Operating Officer</span>
                <p class="text-[10px] text-slate-500 mt-3 font-light leading-relaxed">Berfokus pada efisiensi logistik internasional dan kemitraan kurir.</p>
            </div>

            <!-- Member 4 -->
            <div class="bg-white border border-slate-100 rounded-2xl p-4 text-center group hover:shadow-md transition-shadow">
                <div class="w-32 h-32 rounded-full overflow-hidden mx-auto mb-4 border-2 border-slate-100 group-hover:border-primary-100 transition-colors">
                    <img src="https://images.unsplash.com/photo-1438761681033-6461ffad8d80?w=200&h=200&fit=crop&crop=faces" alt="CMO" class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-300">
                </div>
                <h3 class="text-sm font-bold text-slate-800">Emily Thorne</h3>
                <span class="text-[10px] text-primary-600 uppercase font-bold tracking-wider block mt-1">VP of Growth & Marketing</span>
                <p class="text-[10px] text-slate-500 mt-3 font-light leading-relaxed">Menggerakkan strategi keterlibatan pelanggan dan retensi pasar global.</p>
            </div>
        </div>
    </section>
@endsection
