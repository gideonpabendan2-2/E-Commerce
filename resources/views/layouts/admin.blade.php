<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Admin Central - ShopPro')</title>
    <!-- FontAwesome for icons -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&family=Outfit:wght@500;600;700;800&display=swap" rel="stylesheet">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <style>
        /* Cart bounce and wiggle animation */
        @keyframes cartShake {
            0%, 100% { transform: rotate(0) scale(1); }
            15% { transform: rotate(-15deg) scale(1.25); }
            30% { transform: rotate(12deg) scale(1.25); }
            45% { transform: rotate(-10deg) scale(1.25); }
            60% { transform: rotate(8deg) scale(1.25); }
            75% { transform: rotate(-4deg) scale(1.1); }
            90% { transform: rotate(2deg) scale(1.1); }
        }
        
        .animate-cart-shake {
            animation: cartShake 0.8s ease-in-out;
            color: #f43f5e !important; /* Rose-500 */
        }

        /* Pulsing badge ring animation */
        @keyframes badgePulse {
            0% { box-shadow: 0 0 0 0 rgba(244, 63, 94, 0.7); }
            70% { box-shadow: 0 0 0 6px rgba(244, 63, 94, 0); }
            100% { box-shadow: 0 0 0 0 rgba(244, 63, 94, 0); }
        }

        .animate-badge-pulse {
            animation: badgePulse 2s infinite;
        }
    </style>
</head>
<body class="antialiased bg-slate-50 text-slate-900 font-sans">
    <div class="flex h-screen overflow-hidden relative">
        <!-- Sidebar Backdrop (Mobile Only) -->
        <div id="sidebar-backdrop" class="fixed inset-0 bg-slate-900/50 z-40 hidden transition-opacity duration-300"></div>

        <!-- Sidebar -->
        <aside id="admin-sidebar" class="fixed inset-y-0 left-0 w-64 bg-blue-50/50 border-r border-slate-100 flex flex-col justify-between h-full flex-shrink-0 z-50 transform -translate-x-full lg:translate-x-0 lg:static transition-transform duration-300">
            <div>
                <!-- Sidebar Header -->
                <div class="p-6">
                    <span class="text-lg font-extrabold text-primary-900 font-display block">Admin Central</span>
                    <span class="text-xs text-slate-400 block mt-1">Manajer Perusahaan</span>
                </div>

                <!-- Sidebar Nav Links -->
                <nav class="px-4 py-2 space-y-1">
                    <a href="{{ route('admin.dashboard') }}" class="flex items-center gap-3 px-4 py-3 rounded-lg text-sm transition-colors {{ request()->routeIs('admin.dashboard') ? 'font-bold text-primary-900 bg-blue-50/70 border-r-4 border-primary-900' : 'font-semibold text-slate-600 hover:bg-slate-100 hover:text-slate-800' }}">
                        <i class="fa-solid fa-border-all w-5 text-center"></i>
                        <span>Dashboard</span>
                    </a>

                    <a href="{{ route('admin.products.index') }}" class="flex items-center gap-3 px-4 py-3 rounded-lg text-sm transition-colors {{ request()->routeIs('admin.products.*') ? 'font-bold text-primary-900 bg-blue-50/70 border-r-4 border-primary-900' : 'font-semibold text-slate-600 hover:bg-slate-100 hover:text-slate-800' }}">
                        <i class="fa-solid fa-box-open w-5 text-center"></i>
                        <span>Produk</span>
                    </a>

                    @php
                        $initialPendingCount = \App\Models\Order::where('status', 'pending')->count();
                    @endphp
                    <a href="{{ route('admin.orders.index') }}" class="flex items-center justify-between px-4 py-3 rounded-lg text-sm transition-colors {{ request()->routeIs('admin.orders.*') ? 'font-bold text-primary-900 bg-blue-50/70 border-r-4 border-primary-900' : 'font-semibold text-slate-600 hover:bg-slate-100 hover:text-slate-800' }}">
                        <div class="flex items-center gap-3">
                            <div class="relative flex items-center justify-center">
                                <i id="sidebar-cart-icon" class="fa-solid fa-cart-shopping w-5 text-center transition-all duration-300"></i>
                                <!-- Pulsing red dot badge on the cart icon corner -->
                                <span id="sidebar-cart-dot" class="absolute -top-1 -right-1.5 w-2.5 h-2.5 bg-rose-500 rounded-full border-2 border-white {{ $initialPendingCount > 0 ? '' : 'hidden' }} animate-ping"></span>
                                <span id="sidebar-cart-dot-solid" class="absolute -top-1 -right-1.5 w-2.5 h-2.5 bg-rose-500 rounded-full border-2 border-white {{ $initialPendingCount > 0 ? '' : 'hidden' }}"></span>
                            </div>
                            <span>Pesanan</span>
                        </div>
                        <!-- Number of pending orders badge -->
                        <span id="sidebar-cart-badge" class="bg-rose-500 text-white text-[10px] font-extrabold px-2 py-0.5 rounded-full {{ $initialPendingCount > 0 ? '' : 'hidden' }} animate-badge-pulse">{{ $initialPendingCount }}</span>
                    </a>

                    <a href="{{ route('admin.customers.index') }}" class="flex items-center gap-3 px-4 py-3 rounded-lg text-sm transition-colors {{ request()->routeIs('admin.customers.*') ? 'font-bold text-primary-900 bg-blue-50/70 border-r-4 border-primary-900' : 'font-semibold text-slate-600 hover:bg-slate-100 hover:text-slate-800' }}">
                        <i class="fa-solid fa-user-group w-5 text-center"></i>
                        <span>Pelanggan</span>
                    </a>

                    <a href="{{ route('admin.settings.index') }}" class="flex items-center gap-3 px-4 py-3 rounded-lg text-sm transition-colors {{ request()->routeIs('admin.settings.*') ? 'font-bold text-primary-900 bg-blue-50/70 border-r-4 border-primary-900' : 'font-semibold text-slate-600 hover:bg-slate-100 hover:text-slate-800' }}">
                        <i class="fa-solid fa-gear w-5 text-center"></i>
                        <span>Pengaturan</span>
                    </a>
                </nav>
            </div>

            <!-- Sidebar Bottom: Lihat Toko & Logout -->
            <div class="p-6 border-t border-slate-100/50 flex flex-col gap-3">
                <a href="{{ route('shop.landing') }}" class="flex items-center justify-center gap-2 w-full py-3 bg-primary-900 hover:bg-primary-800 text-white text-xs font-bold rounded-lg transition-colors shadow-sm">
                    <i class="fa-solid fa-store text-xs"></i>
                    <span>Lihat Toko</span>
                </a>

                <form method="POST" action="{{ route('auth.logout') }}">
                    @csrf
                    <button type="submit" class="flex items-center justify-center gap-2 w-full py-2.5 border border-slate-200 hover:bg-slate-50 text-slate-600 text-xs font-bold rounded-lg transition-colors">
                        <i class="fa-solid fa-right-from-bracket text-xs"></i>
                        <span>Logout</span>
                    </button>
                </form>
            </div>
        </aside>

        <!-- Main Content -->
        <div class="flex-1 flex flex-col overflow-hidden">
            <!-- Header/Topbar -->
            <header class="bg-white border-b border-slate-100 h-20 flex items-center justify-between px-4 lg:px-8 flex-shrink-0">
                <!-- Sidebar Toggle & Search Bar -->
                <div class="flex items-center flex-1 max-w-lg">
                    <!-- Hamburger Menu Button for Mobile -->
                    <button id="sidebar-toggle-btn" class="lg:hidden p-2 text-slate-500 hover:text-slate-700 hover:bg-slate-50 rounded-lg mr-2 transition-colors focus:outline-none">
                        <i class="fa-solid fa-bars text-lg"></i>
                    </button>
                    <form action="{{ route('admin.products.index') }}" method="GET" class="relative w-full" id="global-search-form">
                        <input type="text" name="q" id="global-search-input" value="{{ request('q') }}" placeholder="Cari produk berdasarkan nama atau SKU..." class="w-full bg-slate-100 border border-transparent focus:bg-white focus:border-slate-300 focus:ring-2 focus:ring-primary-100 rounded-lg px-4 py-2.5 pl-10 text-xs transition-all outline-none text-slate-800" />
                        <div class="absolute left-3.5 top-1/2 -translate-y-1/2 text-slate-400">
                            <i class="fa-solid fa-magnifying-glass text-xs"></i>
                        </div>
                    </form>
                </div>

                <!-- Right Side Actions & User Profile -->
                <div class="flex items-center gap-6">
                    <!-- Notifications Icon with Dropdown -->
                    <div class="relative inline-block" id="notification-dropdown-wrapper">
                        <button id="notification-btn" class="text-slate-400 hover:text-slate-600 relative p-1.5 rounded-lg hover:bg-slate-50 transition-colors focus:outline-none">
                            <i class="fa-regular fa-bell text-sm"></i>
                            <span id="notification-badge" class="absolute top-0 right-0 bg-red-500 text-white text-[9px] font-bold w-4 h-4 rounded-full flex items-center justify-center hidden">0</span>
                        </button>
                        
                        <!-- Dropdown Menu -->
                        <div id="notification-menu" class="absolute right-0 mt-2 w-80 bg-white border border-slate-100 rounded-xl shadow-lg py-2 z-50 hidden transition-all duration-200 origin-top-right">
                            <div class="px-4 py-2.5 border-b border-slate-100 flex items-center justify-between">
                                <span class="text-xs font-bold text-slate-800">Notifikasi Pesanan</span>
                                <span id="notification-status-text" class="text-[10px] text-primary-900 font-semibold bg-blue-50/70 px-2 py-0.5 rounded-full">0 Pending</span>
                            </div>
                            <div id="notification-list" class="divide-y divide-slate-50 max-h-64 overflow-y-auto">
                                <div class="px-4 py-6 text-center text-slate-400">
                                    <i class="fa-regular fa-bell block text-lg mb-2"></i>
                                    <p class="text-[10px]">Memuat notifikasi...</p>
                                </div>
                            </div>
                            <div class="px-4 pt-2 border-t border-slate-100">
                                <a href="{{ route('admin.orders.index') }}" class="block text-center text-[10px] font-bold text-primary-900 hover:text-primary-800 transition-colors py-1.5">
                                    Lihat Semua Pesanan
                                </a>
                            </div>
                        </div>
                    </div>

                    <!-- Help Icon -->
                    <button class="text-slate-400 hover:text-slate-600 p-1.5 rounded-lg hover:bg-slate-50 transition-colors">
                        <i class="fa-regular fa-circle-question text-sm"></i>
                    </button>

                    <div class="w-px h-8 bg-slate-200"></div>

                    <!-- User Account Dropdown -->
                    <div class="relative inline-block text-left" id="user-dropdown-wrapper">
                        <button id="user-dropdown-btn" class="flex items-center gap-3 hover:bg-slate-50 p-1.5 rounded-xl transition-all duration-200 focus:outline-none">
                            @php
                                $avatarUrl = auth()->user()->avatar 
                                    ? (\Illuminate\Support\Str::startsWith(auth()->user()->avatar, 'http') 
                                        ? auth()->user()->avatar 
                                        : asset('storage/' . auth()->user()->avatar)) 
                                    : 'https://images.unsplash.com/photo-1535713875002-d1d0cf377fde?w=100&h=100&fit=crop&crop=faces';
                            @endphp
                            <img src="{{ $avatarUrl }}" alt="{{ auth()->user()->name }}" class="w-9 h-9 rounded-full border border-slate-200 object-cover">
                            <div class="hidden md:block text-left mr-1">
                                <p class="text-xs font-bold text-slate-800 block">{{ auth()->user()->name }}</p>
                                <p class="text-[10px] text-slate-400 block mt-0.5">Admin Sistem</p>
                            </div>
                            <i class="fa-solid fa-chevron-down text-[10px] text-slate-400 hidden md:block"></i>
                        </button>

                        <!-- Dropdown Menu -->
                        <div id="user-dropdown-menu" class="absolute right-0 mt-2 w-48 bg-white border border-slate-100 rounded-xl shadow-lg py-2 z-50 hidden transition-all duration-200 origin-top-right">
                            <a href="{{ route('admin.profile.edit') }}" class="flex items-center gap-2 px-4 py-2 text-xs font-semibold text-slate-700 hover:bg-slate-50 hover:text-slate-900 transition-colors">
                                <i class="fa-solid fa-user-gear w-4 text-center"></i>
                                <span>Edit Profil</span>
                            </a>
                            <a href="{{ route('shop.landing') }}" class="flex items-center gap-2 px-4 py-2 text-xs font-semibold text-slate-700 hover:bg-slate-50 hover:text-slate-900 transition-colors">
                                <i class="fa-solid fa-store w-4 text-center"></i>
                                <span>Lihat Toko</span>
                            </a>
                            <div class="h-px bg-slate-100 my-1"></div>
                            <form method="POST" action="{{ route('auth.logout') }}">
                                @csrf
                                <button type="submit" class="flex items-center gap-2 w-full text-left px-4 py-2 text-xs font-semibold text-rose-600 hover:bg-rose-50/50 hover:text-rose-700 transition-colors">
                                    <i class="fa-solid fa-right-from-bracket w-4 text-center"></i>
                                    <span>Logout</span>
                                </button>
                            </form>
                        </div>
                    </div>
                </div>
            </header>

            <!-- Page Content -->
            <main class="flex-1 overflow-auto bg-slate-50/50">
                <div class="max-w-7xl mx-auto px-8 py-8" id="main-content-wrapper">
                    @if($errors->any())
                        <div class="mb-6 p-4 bg-red-50 border border-red-200 rounded-xl">
                            <h3 class="font-bold text-red-900 text-xs mb-2">Terjadi kesalahan:</h3>
                            <ul class="list-disc list-inside text-red-800 text-[11px] space-y-1">
                                @foreach($errors->all() as $error)
                                    <li>{{ $error }}</li>
                                @endforeach
                            </ul>
                        </div>
                    @endif

                    @if(session('success'))
                        <div class="mb-6 p-4 bg-emerald-50 border border-emerald-200 rounded-xl text-emerald-800 text-xs font-bold flex items-center gap-2">
                            <i class="fa-solid fa-circle-check"></i>
                            <span>{{ session('success') }}</span>
                        </div>
                    @endif

                    @yield('content')
                </div>
            </main>
        </div>
    </div>

    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const btn = document.getElementById('notification-btn');
            const menu = document.getElementById('notification-menu');
            const badge = document.getElementById('notification-badge');
            const statusText = document.getElementById('notification-status-text');
            const list = document.getElementById('notification-list');
            
            const sidebarBadge = document.getElementById('sidebar-cart-badge');
            const sidebarDot = document.getElementById('sidebar-cart-dot');
            const sidebarDotSolid = document.getElementById('sidebar-cart-dot-solid');
            const cartIcon = document.getElementById('sidebar-cart-icon');
            
            let lastOrderCount = null;
            const knownOrderIds = new Set();
            
            // User dropdown toggle
            const userBtn = document.getElementById('user-dropdown-btn');
            const userMenu = document.getElementById('user-dropdown-menu');
            if (userBtn && userMenu) {
                userBtn.addEventListener('click', function(e) {
                    e.stopPropagation();
                    userMenu.classList.toggle('hidden');
                    if (menu) menu.classList.add('hidden'); // close notifications menu if open
                });
                
                document.addEventListener('click', function(e) {
                    if (!userMenu.contains(e.target) && !userBtn.contains(e.target)) {
                        userMenu.classList.add('hidden');
                    }
                });
            }
            
            // Toggle dropdown (Notifications)
            if (btn && menu) {
                btn.addEventListener('click', function(e) {
                    e.stopPropagation();
                    menu.classList.toggle('hidden');
                    if (userMenu) userMenu.classList.add('hidden'); // close user menu if open
                });
                
                document.addEventListener('click', function(e) {
                    if (!menu.contains(e.target) && e.target !== btn) {
                        menu.classList.add('hidden');
                    }
                });
            }
            
            // Web Audio API Sound Chime
            function playNotificationSound() {
                try {
                    const audioCtx = new (window.AudioContext || window.webkitAudioContext)();
                    
                    // Note 1
                    const osc1 = audioCtx.createOscillator();
                    const gain1 = audioCtx.createGain();
                    osc1.connect(gain1);
                    gain1.connect(audioCtx.destination);
                    osc1.type = 'sine';
                    osc1.frequency.value = 523.25; // C5
                    gain1.gain.setValueAtTime(0, audioCtx.currentTime);
                    gain1.gain.linearRampToValueAtTime(0.3, audioCtx.currentTime + 0.1);
                    gain1.gain.exponentialRampToValueAtTime(0.01, audioCtx.currentTime + 0.4);
                    osc1.start(audioCtx.currentTime);
                    osc1.stop(audioCtx.currentTime + 0.4);
                    
                    // Note 2
                    const osc2 = audioCtx.createOscillator();
                    const gain2 = audioCtx.createGain();
                    osc2.connect(gain2);
                    gain2.connect(audioCtx.destination);
                    osc2.type = 'sine';
                    osc2.frequency.value = 659.25; // E5
                    gain2.gain.setValueAtTime(0, audioCtx.currentTime + 0.15);
                    gain2.gain.linearRampToValueAtTime(0.3, audioCtx.currentTime + 0.25);
                    gain2.gain.exponentialRampToValueAtTime(0.01, audioCtx.currentTime + 0.65);
                    osc2.start(audioCtx.currentTime + 0.15);
                    osc2.stop(audioCtx.currentTime + 0.65);
                } catch (e) {
                    console.error("Audio error:", e);
                }
            }
            
            // Show toast notification
            function showToastNotification(order) {
                let container = document.getElementById('toast-container');
                if (!container) {
                    container = document.createElement('div');
                    container.id = 'toast-container';
                    container.className = 'fixed bottom-5 right-5 flex flex-col gap-3 z-50';
                    document.body.appendChild(container);
                }
                
                const toast = document.createElement('div');
                toast.className = 'bg-white border border-slate-100 rounded-xl shadow-2xl p-4 w-80 translate-y-5 opacity-0 transition-all duration-300 flex gap-3 border-l-4 border-l-primary-900';
                
                toast.innerHTML = `
                    <div class="w-8 h-8 rounded-full bg-blue-50 flex items-center justify-center text-primary-900 flex-shrink-0 mt-0.5">
                        <i class="fa-solid fa-shopping-bag text-xs"></i>
                    </div>
                    <div class="flex-1 min-w-0">
                        <span class="text-xs font-bold text-slate-800 block">Pesanan Baru Masuk!</span>
                        <span class="text-[10px] text-slate-400 block mt-0.5">#${order.order_number} oleh ${order.customer_name}</span>
                        <span class="text-[10px] font-bold text-primary-900 block mt-1">Total: $${order.total_amount}</span>
                        <a href="${order.url}" class="inline-block text-[10px] font-bold text-primary-900 hover:underline mt-2">Detail Pesanan &rarr;</a>
                    </div>
                    <button class="text-slate-300 hover:text-slate-500 self-start text-xs"><i class="fa-solid fa-xmark"></i></button>
                `;
                
                toast.querySelector('button').addEventListener('click', () => {
                    toast.classList.add('opacity-0', 'translate-y-2');
                    setTimeout(() => toast.remove(), 300);
                });
                
                container.appendChild(toast);
                setTimeout(() => {
                    toast.classList.remove('opacity-0', 'translate-y-5');
                }, 10);
                
                setTimeout(() => {
                    if (toast.parentNode) {
                        toast.classList.add('opacity-0', 'translate-y-2');
                        setTimeout(() => toast.remove(), 300);
                    }
                }, 8000);
            }
            
            // Check notifications
            function checkNotifications(isInitial = false) {
                fetch('{{ route('admin.api.notifications') }}')
                    .then(response => response.json())
                    .then(data => {
                        const pendingCount = data.pending_count;
                        const orders = data.recent_orders;
                        
                        // Update badge
                        if (badge) {
                            if (pendingCount > 0) {
                                badge.textContent = pendingCount;
                                badge.classList.remove('hidden');
                            } else {
                                badge.classList.add('hidden');
                            }
                        }
                        
                        // Update sidebar badge and dots
                        if (sidebarBadge && sidebarDot && sidebarDotSolid) {
                            if (pendingCount > 0) {
                                sidebarBadge.textContent = pendingCount;
                                sidebarBadge.classList.remove('hidden');
                                sidebarDot.classList.remove('hidden');
                                sidebarDotSolid.classList.remove('hidden');
                            } else {
                                sidebarBadge.classList.add('hidden');
                                sidebarDot.classList.add('hidden');
                                sidebarDotSolid.classList.add('hidden');
                            }
                        }
                        
                        // Update status text
                        if (statusText) {
                            statusText.textContent = `${pendingCount} Pending`;
                        }
                        
                        // Build list items
                        if (list) {
                            if (orders.length === 0) {
                                list.innerHTML = `
                                    <div class="px-4 py-6 text-center text-slate-400">
                                        <i class="fa-regular fa-bell block text-lg mb-2"></i>
                                        <p class="text-[10px]">Tidak ada pesanan.</p>
                                    </div>
                                `;
                            } else {
                                let html = '';
                                orders.forEach(order => {
                                    let statusBadgeColor = 'bg-slate-100 text-slate-600';
                                    if (order.status === 'pending') statusBadgeColor = 'bg-amber-50 text-amber-700';
                                    else if (order.status === 'processing') statusBadgeColor = 'bg-blue-50 text-blue-700';
                                    else if (order.status === 'completed') statusBadgeColor = 'bg-emerald-50 text-emerald-700';
                                    
                                    html += `
                                        <a href="${order.url}" class="block px-4 py-3 hover:bg-slate-50/80 transition-colors">
                                            <div class="flex items-center justify-between">
                                                <span class="text-[11px] font-mono font-bold text-slate-800">#${order.order_number}</span>
                                                <span class="text-[9px] uppercase font-bold px-1.5 py-0.5 rounded-full ${statusBadgeColor}">${order.status}</span>
                                            </div>
                                            <p class="text-[10px] text-slate-600 mt-1 truncate">Dari: ${order.customer_name}</p>
                                            <div class="flex items-center justify-between mt-1 text-[9px] text-slate-400">
                                                <span>$${order.total_amount}</span>
                                                <span>${order.time_ago}</span>
                                            </div>
                                        </a>
                                    `;
                                });
                                list.innerHTML = html;
                            }
                        }
                        
                        // Check for new orders
                        let hasNewOrder = false;
                        orders.forEach(order => {
                            if (!knownOrderIds.has(order.id)) {
                                knownOrderIds.add(order.id);
                                if (!isInitial) {
                                    hasNewOrder = true;
                                    showToastNotification(order);
                                }
                            }
                        });
                        
                        if (hasNewOrder && !isInitial) {
                            playNotificationSound();
                            
                            // Trigger sidebar cart icon wiggle animation
                            if (cartIcon) {
                                cartIcon.classList.add('animate-cart-shake');
                                setTimeout(() => {
                                    cartIcon.classList.remove('animate-cart-shake');
                                }, 1000);
                            }
                        }
                        
                        lastOrderCount = pendingCount;
                    })
                    .catch(err => console.error("Error fetching notifications:", err));
            }
            
            // Initial check
            checkNotifications(true);
            
            // Poll every 8 seconds
            setInterval(() => {
                checkNotifications(false);
            }, 8000);

            // Real-time Search Handler
            let searchTimeout = null;
            
            // Function to perform search
            function performSearch(inputElement, formElement) {
                const query = inputElement.value;
                const url = new URL(formElement.action || window.location.href);
                
                // If it is the global search and we are NOT on the products index, redirect to products index
                if (inputElement.id === 'global-search-input' && !window.location.pathname.includes('/admin/products')) {
                    url.pathname = '/admin/products';
                    url.searchParams.set('q', query);
                    window.location.href = url.toString();
                    return;
                }
                
                // Set query parameter
                url.searchParams.set('q', query);
                
                // Keep other parameters if they exist (like status)
                const statusSelect = formElement.querySelector('select[name="status"]');
                if (statusSelect && statusSelect.value) {
                    url.searchParams.set('status', statusSelect.value);
                } else {
                    url.searchParams.delete('status');
                }
                
                // Reset page to 1 on new search
                url.searchParams.delete('page');

                // Add loading class to wrapper to show visual feedback
                const wrapper = document.getElementById('main-content-wrapper');
                if (wrapper) {
                    wrapper.classList.add('opacity-50', 'pointer-events-none', 'transition-opacity', 'duration-200');
                }

                // Fetch new content
                fetch(url.toString(), {
                    headers: {
                        'X-Requested-With': 'XMLHttpRequest'
                    }
                })
                .then(response => response.text())
                .then(html => {
                    const parser = new DOMParser();
                    const doc = parser.parseFromString(html, 'text/html');
                    const newContent = doc.getElementById('main-content-wrapper');
                    
                    if (newContent && wrapper) {
                        wrapper.innerHTML = newContent.innerHTML;
                        // Restore URL state
                        window.history.replaceState({ path: url.toString() }, '', url.toString());
                    }
                })
                .catch(error => console.error('Error during search:', error))
                .finally(() => {
                    if (wrapper) {
                        wrapper.classList.remove('opacity-50', 'pointer-events-none');
                    }
                });
            }

            // Bind search listeners
            function bindSearchListeners() {
                // Find all search inputs
                const searchInputs = document.querySelectorAll('input[name="q"], #global-search-input');
                
                searchInputs.forEach(input => {
                    if (input.dataset.searchBound) return;
                    input.dataset.searchBound = 'true';
                    
                    const form = input.closest('form');
                    
                    if (form) {
                        form.addEventListener('submit', function(e) {
                            e.preventDefault();
                            clearTimeout(searchTimeout);
                            performSearch(input, form);
                        });
                    }
                    
                    input.addEventListener('input', function() {
                        clearTimeout(searchTimeout);
                        searchTimeout = setTimeout(() => {
                            performSearch(input, form);
                        }, 300); // 300ms debounce
                    });
                });

                // Bind select dropdown changes (like status filters) for real-time update
                const selectFilters = document.querySelectorAll('select[name="status"]');
                selectFilters.forEach(select => {
                    if (select.dataset.selectBound) return;
                    select.dataset.selectBound = 'true';
                    
                    const form = select.closest('form');
                    const associatedInput = form ? form.querySelector('input[name="q"]') : null;
                    
                    select.addEventListener('change', function(e) {
                        e.preventDefault();
                        if (form && associatedInput) {
                            performSearch(associatedInput, form);
                        } else if (form) {
                            const url = new URL(form.action || window.location.href);
                            url.searchParams.set('status', select.value);
                            url.searchParams.delete('page');
                            
                            const wrapper = document.getElementById('main-content-wrapper');
                            if (wrapper) wrapper.classList.add('opacity-50', 'pointer-events-none');
                            
                            fetch(url.toString(), {
                                headers: {
                                    'X-Requested-With': 'XMLHttpRequest'
                                }
                            })
                            .then(response => response.text())
                            .then(html => {
                                const parser = new DOMParser();
                                const doc = parser.parseFromString(html, 'text/html');
                                const newContent = doc.getElementById('main-content-wrapper');
                                if (newContent && wrapper) {
                                    wrapper.innerHTML = newContent.innerHTML;
                                    window.history.replaceState({ path: url.toString() }, '', url.toString());
                                }
                            })
                            .finally(() => {
                                if (wrapper) wrapper.classList.remove('opacity-50', 'pointer-events-none');
                            });
                        }
                    });
                });
            }

            // Initial binding
            bindSearchListeners();
            
            // Intercept pagination clicks
            document.addEventListener('click', function(e) {
                const paginationLink = e.target.closest('#main-content-wrapper a[href*="page="]');
                if (paginationLink) {
                    e.preventDefault();
                    const url = new URL(paginationLink.href);
                    
                    const wrapper = document.getElementById('main-content-wrapper');
                    if (wrapper) {
                        wrapper.classList.add('opacity-50', 'pointer-events-none', 'transition-opacity', 'duration-200');
                    }
                    
                    fetch(url.toString(), {
                        headers: {
                            'X-Requested-With': 'XMLHttpRequest'
                        }
                    })
                    .then(response => response.text())
                    .then(html => {
                        const parser = new DOMParser();
                        const doc = parser.parseFromString(html, 'text/html');
                        const newContent = doc.getElementById('main-content-wrapper');
                        if (newContent && wrapper) {
                            wrapper.innerHTML = newContent.innerHTML;
                            window.history.replaceState({ path: url.toString() }, '', url.toString());
                            
                            // Sync input values (like global search)
                            const newGlobalSearch = doc.getElementById('global-search-input');
                            const currentGlobalSearch = document.getElementById('global-search-input');
                            if (newGlobalSearch && currentGlobalSearch) {
                                currentGlobalSearch.value = newGlobalSearch.value;
                            }
                        }
                    })
                    .catch(error => console.error('Error during pagination:', error))
                    .finally(() => {
                        if (wrapper) {
                            wrapper.classList.remove('opacity-50', 'pointer-events-none');
                        }
                    });
                }
            });
            
            // Re-bind when content is updated via AJAX
            const observer = new MutationObserver(() => {
                bindSearchListeners();
            });
            const wrapper = document.getElementById('main-content-wrapper');
            if (wrapper) {
                observer.observe(wrapper, { childList: true, subtree: true });
            }

            // Sidebar mobile toggle
            const sidebar = document.getElementById('admin-sidebar');
            const toggleBtn = document.getElementById('sidebar-toggle-btn');
            const backdrop = document.getElementById('sidebar-backdrop');
            
            if (sidebar && toggleBtn && backdrop) {
                function openSidebar() {
                    sidebar.classList.remove('-translate-x-full');
                    backdrop.classList.remove('hidden');
                    document.body.classList.add('overflow-hidden');
                }
                
                function closeSidebar() {
                    sidebar.classList.add('-translate-x-full');
                    backdrop.classList.add('hidden');
                    document.body.classList.remove('overflow-hidden');
                }
                
                toggleBtn.addEventListener('click', function(e) {
                    e.stopPropagation();
                    openSidebar();
                });
                
                backdrop.addEventListener('click', closeSidebar);
                
                // Close sidebar on window resize if it goes to desktop
                window.addEventListener('resize', function() {
                    if (window.innerWidth >= 1024) {
                        closeSidebar();
                    }
                });
            }
        });
    </script>
    @stack('scripts')
</body>
</html>
