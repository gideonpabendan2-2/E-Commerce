@extends('layouts.shop')

@section('title', 'Pusat Bantuan - ShopPro')

@section('content')
    <!-- Hero FAQ Section -->
    <section class="relative bg-gradient-to-br from-primary-900 to-primary-800 text-white py-16 px-6 overflow-hidden">
        <!-- SVG Geometrical decoration -->
        <div class="absolute right-0 bottom-0 top-0 w-1/3 opacity-10 pointer-events-none hidden md:flex items-center justify-center">
            <svg class="w-full h-full max-w-sm" viewBox="0 0 400 400" fill="none" xmlns="http://www.w3.org/2000/svg">
                <circle cx="200" cy="200" r="150" stroke="white" stroke-width="2" stroke-dasharray="5 5" />
                <circle cx="200" cy="200" r="100" stroke="white" stroke-width="1.5" />
                <line x1="200" y1="0" x2="200" y2="400" stroke="white" stroke-width="1" stroke-dasharray="3 3" />
            </svg>
        </div>

        <div class="max-w-4xl mx-auto text-center relative z-10">
            <span class="inline-flex items-center gap-1.5 bg-white/10 backdrop-blur-md text-white text-[10px] font-bold px-3.5 py-1.5 rounded-full uppercase tracking-wider border border-white/10 mb-4 animate-pulse-soft">
                Layanan Dukungan Pelanggan
            </span>
            <h1 class="text-3xl md:text-5xl font-extrabold font-display text-white">Ada yang Bisa Kami Bantu?</h1>
            <p class="text-sm md:text-base text-slate-200 mt-3 max-w-xl mx-auto font-light">
                Temukan jawaban cepat untuk pertanyaan umum Anda atau hubungi tim customer service profesional kami.
            </p>

            <!-- Search input on Help page to filter FAQs -->
            <div class="max-w-2xl mx-auto mt-8 relative">
                <input type="text" id="faq-search" placeholder="Cari pertanyaan bantuan..." class="w-full bg-white text-slate-800 border-none rounded-xl px-5 py-4 pl-12 shadow-lg outline-none text-sm focus:ring-2 focus:ring-amber-400 transition-all font-sans" />
                <div class="absolute left-4 top-1/2 -translate-y-1/2 text-slate-400">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"></path>
                    </svg>
                </div>
            </div>
        </div>
    </section>

    <!-- Support Categories Grid -->
    <section class="max-w-7xl mx-auto px-6 py-12">
        <div class="grid grid-cols-1 md:grid-cols-4 gap-6">
            <div class="bg-white border border-slate-100 rounded-2xl p-6 shadow-sm hover:shadow-md transition-shadow group cursor-pointer" onclick="filterCategory('pengiriman')">
                <div class="w-12 h-12 bg-primary-50 rounded-xl flex items-center justify-center text-primary-600 mb-4 group-hover:bg-primary-900 group-hover:text-white transition-colors duration-300">
                    <i class="fa-solid fa-truck-fast text-lg"></i>
                </div>
                <h3 class="text-sm font-bold text-slate-800">Pengiriman & Pelacakan</h3>
                <p class="text-xs text-slate-500 mt-2 font-light">Status pesanan, estimasi waktu, tarif, dan kurir partner kami.</p>
            </div>
            
            <div class="bg-white border border-slate-100 rounded-2xl p-6 shadow-sm hover:shadow-md transition-shadow group cursor-pointer" onclick="filterCategory('pembayaran')">
                <div class="w-12 h-12 bg-amber-50 rounded-xl flex items-center justify-center text-amber-600 mb-4 group-hover:bg-amber-500 group-hover:text-white transition-colors duration-300">
                    <i class="fa-solid fa-credit-card text-lg"></i>
                </div>
                <h3 class="text-sm font-bold text-slate-800">Pembayaran & Promo</h3>
                <p class="text-xs text-slate-500 mt-2 font-light">Metode pembayaran, kartu kredit, e-wallet, dan kode diskon.</p>
            </div>

            <div class="bg-white border border-slate-100 rounded-2xl p-6 shadow-sm hover:shadow-md transition-shadow group cursor-pointer" onclick="filterCategory('pengembalian')">
                <div class="w-12 h-12 bg-emerald-50 rounded-xl flex items-center justify-center text-emerald-600 mb-4 group-hover:bg-emerald-600 group-hover:text-white transition-colors duration-300">
                    <i class="fa-solid fa-arrows-rotate text-lg"></i>
                </div>
                <h3 class="text-sm font-bold text-slate-800">Pengembalian & Garansi</h3>
                <p class="text-xs text-slate-500 mt-2 font-light">Kebijakan pengembalian produk 14 hari dan klaim garansi resmi.</p>
            </div>

            <div class="bg-white border border-slate-100 rounded-2xl p-6 shadow-sm hover:shadow-md transition-shadow group cursor-pointer" onclick="filterCategory('akun')">
                <div class="w-12 h-12 bg-purple-50 rounded-xl flex items-center justify-center text-purple-600 mb-4 group-hover:bg-purple-600 group-hover:text-white transition-colors duration-300">
                    <i class="fa-solid fa-user-shield text-lg"></i>
                </div>
                <h3 class="text-sm font-bold text-slate-800">Keamanan & Akun</h3>
                <p class="text-xs text-slate-500 mt-2 font-light">Pengaturan profil, verifikasi data, ganti password, dan privasi.</p>
            </div>
        </div>
    </section>

    <!-- FAQ Accordion & Contact Form Section -->
    <section class="max-w-7xl mx-auto px-6 py-8">
        <div class="grid grid-cols-1 lg:grid-cols-12 gap-12">
            <!-- FAQ Accordion -->
            <div class="lg:col-span-7">
                <div class="flex items-center justify-between mb-6">
                    <h2 class="text-xl font-bold text-primary-900 font-display">Pertanyaan yang Sering Diajukan (FAQ)</h2>
                    <button id="reset-filter" class="hidden text-xs font-semibold text-primary-600 hover:text-primary-800 flex items-center gap-1">
                        <i class="fa-solid fa-rotate-left"></i> Lihat Semua FAQ
                    </button>
                </div>
                
                <div class="space-y-4" id="faq-list">
                    <!-- FAQ 1 (Pengiriman) -->
                    <div class="faq-item bg-white border border-slate-100 rounded-xl overflow-hidden transition-all duration-200 hover:border-slate-200 shadow-sm" data-category="pengiriman">
                        <button class="w-full text-left px-6 py-4 flex items-center justify-between gap-4 select-none focus:outline-none" onclick="toggleFaq(this)">
                            <span class="text-sm font-bold text-slate-800">Bagaimana cara melacak pesanan saya?</span>
                            <span class="w-6 h-6 rounded-full bg-slate-50 text-slate-500 flex items-center justify-center flex-shrink-0 border border-slate-100 transition-transform duration-200 icon-arrow">
                                <i class="fa-solid fa-chevron-down text-[10px]"></i>
                            </span>
                        </button>
                        <div class="max-h-0 overflow-hidden transition-all duration-300 ease-in-out bg-slate-50/50 content-area">
                            <div class="px-6 py-4 text-xs text-slate-600 leading-relaxed font-light border-t border-slate-50">
                                Setelah pesanan Anda dikirim, Anda akan menerima nomor resi pelacakan melalui email atau menu <a href="{{ route('admin.dashboard') }}" class="font-bold text-primary-600 hover:underline">Dashboard Akun</a> Anda. Anda dapat memasukkan nomor resi tersebut di situs kurir partner yang bersangkutan untuk melacak status pengiriman real-time.
                            </div>
                        </div>
                    </div>

                    <!-- FAQ 2 (Pembayaran) -->
                    <div class="faq-item bg-white border border-slate-100 rounded-xl overflow-hidden transition-all duration-200 hover:border-slate-200 shadow-sm" data-category="pembayaran">
                        <button class="w-full text-left px-6 py-4 flex items-center justify-between gap-4 select-none focus:outline-none" onclick="toggleFaq(this)">
                            <span class="text-sm font-bold text-slate-800">Apa saja metode pembayaran yang didukung?</span>
                            <span class="w-6 h-6 rounded-full bg-slate-50 text-slate-500 flex items-center justify-center flex-shrink-0 border border-slate-100 transition-transform duration-200 icon-arrow">
                                <i class="fa-solid fa-chevron-down text-[10px]"></i>
                            </span>
                        </button>
                        <div class="max-h-0 overflow-hidden transition-all duration-300 ease-in-out bg-slate-50/50 content-area">
                            <div class="px-6 py-4 text-xs text-slate-600 leading-relaxed font-light border-t border-slate-50">
                                Kami menerima berbagai metode pembayaran termasuk: 
                                <ul class="list-disc pl-4 mt-2 space-y-1">
                                    <li>Transfer Bank Otomatis (Virtual Account)</li>
                                    <li>Kartu Kredit & Debit (Visa, Mastercard, JCB)</li>
                                    <li>E-Wallet modern seperti GoPay, OVO, ShopeePay, dan DANA</li>
                                </ul>
                            </div>
                        </div>
                    </div>

                    <!-- FAQ 3 (Pengembalian) -->
                    <div class="faq-item bg-white border border-slate-100 rounded-xl overflow-hidden transition-all duration-200 hover:border-slate-200 shadow-sm" data-category="pengembalian">
                        <button class="w-full text-left px-6 py-4 flex items-center justify-between gap-4 select-none focus:outline-none" onclick="toggleFaq(this)">
                            <span class="text-sm font-bold text-slate-800">Bagaimana kebijakan pengembalian barang di ShopPro?</span>
                            <span class="w-6 h-6 rounded-full bg-slate-50 text-slate-500 flex items-center justify-center flex-shrink-0 border border-slate-100 transition-transform duration-200 icon-arrow">
                                <i class="fa-solid fa-chevron-down text-[10px]"></i>
                            </span>
                        </button>
                        <div class="max-h-0 overflow-hidden transition-all duration-300 ease-in-out bg-slate-50/50 content-area">
                            <div class="px-6 py-4 text-xs text-slate-600 leading-relaxed font-light border-t border-slate-50">
                                Kami berkomitmen memberikan kepuasan 100%. Barang dapat dikembalikan dalam waktu maksimal 14 hari sejak diterima, asalkan produk dalam kondisi orisinal (belum dibuka segelnya), lengkap dengan kemasan asli dan nota pembelian. Pengembalian dana akan diproses dalam 3-5 hari kerja setelah barang kami terima kembali.
                            </div>
                        </div>
                    </div>

                    <!-- FAQ 4 (Pengiriman) -->
                    <div class="faq-item bg-white border border-slate-100 rounded-xl overflow-hidden transition-all duration-200 hover:border-slate-200 shadow-sm" data-category="pengiriman">
                        <button class="w-full text-left px-6 py-4 flex items-center justify-between gap-4 select-none focus:outline-none" onclick="toggleFaq(this)">
                            <span class="text-sm font-bold text-slate-800">Berapa lama estimasi waktu pengiriman produk?</span>
                            <span class="w-6 h-6 rounded-full bg-slate-50 text-slate-500 flex items-center justify-center flex-shrink-0 border border-slate-100 transition-transform duration-200 icon-arrow">
                                <i class="fa-solid fa-chevron-down text-[10px]"></i>
                            </span>
                        </button>
                        <div class="max-h-0 overflow-hidden transition-all duration-300 ease-in-out bg-slate-50/50 content-area">
                            <div class="px-6 py-4 text-xs text-slate-600 leading-relaxed font-light border-t border-slate-50">
                                Estimasi pengiriman tergantung pada metode yang Anda pilih saat checkout:
                                <ul class="list-disc pl-4 mt-2 space-y-1">
                                    <li><strong>Pengiriman Kilat (Express):</strong> 1 - 2 hari kerja.</li>
                                    <li><strong>Pengiriman Standar:</strong> 3 - 5 hari kerja (Tergantung lokasi Anda).</li>
                                    <li><strong>Luar Pulau Jawa:</strong> 5 - 10 hari kerja.</li>
                                </ul>
                            </div>
                        </div>
                    </div>

                    <!-- FAQ 5 (Akun) -->
                    <div class="faq-item bg-white border border-slate-100 rounded-xl overflow-hidden transition-all duration-200 hover:border-slate-200 shadow-sm" data-category="akun">
                        <button class="w-full text-left px-6 py-4 flex items-center justify-between gap-4 select-none focus:outline-none" onclick="toggleFaq(this)">
                            <span class="text-sm font-bold text-slate-800">Bagaimana cara memperbarui informasi profil akun saya?</span>
                            <span class="w-6 h-6 rounded-full bg-slate-50 text-slate-500 flex items-center justify-center flex-shrink-0 border border-slate-100 transition-transform duration-200 icon-arrow">
                                <i class="fa-solid fa-chevron-down text-[10px]"></i>
                            </span>
                        </button>
                        <div class="max-h-0 overflow-hidden transition-all duration-300 ease-in-out bg-slate-50/50 content-area">
                            <div class="px-6 py-4 text-xs text-slate-600 leading-relaxed font-light border-t border-slate-50">
                                Anda dapat mengelola detail akun Anda dengan masuk (login) terlebih dahulu, lalu mengunjungi halaman <a href="{{ route('admin.dashboard') }}" class="font-bold text-primary-600 hover:underline">Dashboard Akun > Profile</a>. Di sana Anda dapat memperbarui foto avatar, nama lengkap, detail kontak, dan mengubah sandi keamanan Anda.
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Empty State for FAQ Search -->
                <div id="faq-empty-state" class="hidden text-center py-12 bg-white border border-slate-100 rounded-xl shadow-sm">
                    <i class="fa-regular fa-face-frown text-4xl text-slate-300 mb-3 block"></i>
                    <h3 class="text-sm font-bold text-slate-800">Pertanyaan tidak ditemukan</h3>
                    <p class="text-xs text-slate-500 mt-1 font-light">Coba cari dengan kata kunci lain atau hubungi kami melalui formulir.</p>
                </div>
            </div>

            <!-- Contact Form -->
            <div class="lg:col-span-5">
                <div class="bg-white border border-slate-100 rounded-2xl p-6 shadow-sm relative overflow-hidden">
                    <!-- Top accent border line -->
                    <div class="absolute top-0 left-0 right-0 h-1.5 bg-gradient-to-r from-amber-500 to-amber-600"></div>

                    <h3 class="text-lg font-bold text-slate-800 font-display mb-2">Kirim Pertanyaan Langsung</h3>
                    <p class="text-xs text-slate-500 mb-6 font-light">Punya masalah spesifik? Kirim pesan dan agen support kami akan menghubungi Anda sesegera mungkin.</p>
                    
                    <form id="contact-form" class="space-y-4">
                        @csrf
                        <div>
                            <label for="name" class="block text-xs font-semibold text-slate-700 mb-1.5">Nama Lengkap</label>
                            <input type="text" id="name" required class="w-full bg-slate-50 border border-slate-200 focus:bg-white focus:border-primary-500 focus:ring-2 focus:ring-primary-100 rounded-lg px-4 py-2.5 text-xs transition-all outline-none text-slate-800 font-sans" placeholder="Nama Anda..." />
                        </div>

                        <div>
                            <label for="email" class="block text-xs font-semibold text-slate-700 mb-1.5">Alamat Email</label>
                            <input type="email" id="email" required class="w-full bg-slate-50 border border-slate-200 focus:bg-white focus:border-primary-500 focus:ring-2 focus:ring-primary-100 rounded-lg px-4 py-2.5 text-xs transition-all outline-none text-slate-800 font-sans" placeholder="email@domain.com" />
                        </div>

                        <div>
                            <label for="subject" class="block text-xs font-semibold text-slate-700 mb-1.5">Subjek / Topik</label>
                            <select id="subject" required class="w-full bg-slate-50 border border-slate-200 focus:bg-white focus:border-primary-500 focus:ring-2 focus:ring-primary-100 rounded-lg px-4 py-2.5 text-xs transition-all outline-none text-slate-800 font-sans">
                                <option value="" disabled selected>Pilih Topik...</option>
                                <option value="Klaim Garansi">Klaim Garansi & Retur</option>
                                <option value="Masalah Pembayaran">Kendala Pembayaran</option>
                                <option value="Status Pengiriman">Status Pengiriman Barang</option>
                                <option value="Kerjasama Bisnis">Kemitraan & Bisnis</option>
                                <option value="Lainnya">Lainnya</option>
                            </select>
                        </div>

                        <div>
                            <label for="message" class="block text-xs font-semibold text-slate-700 mb-1.5">Isi Pesan</label>
                            <textarea id="message" rows="4" required class="w-full bg-slate-50 border border-slate-200 focus:bg-white focus:border-primary-500 focus:ring-2 focus:ring-primary-100 rounded-lg px-4 py-2.5 text-xs transition-all outline-none text-slate-800 font-sans resize-none" placeholder="Tuliskan detail pertanyaan atau masalah Anda secara jelas..."></textarea>
                        </div>

                        <button type="submit" class="w-full py-3 bg-[#F59E0B] hover:bg-amber-500 active:bg-amber-600 text-slate-900 text-xs font-extrabold rounded-lg transition-all shadow-md hover:shadow-lg flex items-center justify-center gap-2">
                            <i class="fa-solid fa-paper-plane"></i>
                            <span>Kirim Pertanyaan</span>
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </section>

    <!-- Support Contacts details cards -->
    <section class="max-w-7xl mx-auto px-6 py-12 mt-6">
        <div class="border-t border-slate-100 pt-12">
            <h2 class="text-xl font-bold text-primary-900 font-display text-center mb-8">Hubungi Kami Secara Langsung</h2>
            
            <div class="grid grid-cols-1 md:grid-cols-3 gap-8 text-center">
                <div class="bg-white border border-slate-100 rounded-2xl p-6 shadow-sm">
                    <div class="w-10 h-10 bg-blue-50 text-blue-600 rounded-full flex items-center justify-center mx-auto mb-4">
                        <i class="fa-solid fa-envelope text-sm"></i>
                    </div>
                    <h4 class="text-xs font-bold text-slate-800 uppercase tracking-wider">Email Support</h4>
                    <p class="text-xs font-semibold text-primary-900 mt-2 font-display">support@shoppro.com</p>
                    <p class="text-[10px] text-slate-500 mt-1 font-light">Kami membalas dalam waktu maksimal 24 jam kerja.</p>
                </div>

                <div class="bg-white border border-slate-100 rounded-2xl p-6 shadow-sm">
                    <div class="w-10 h-10 bg-amber-50 text-amber-600 rounded-full flex items-center justify-center mx-auto mb-4">
                        <i class="fa-solid fa-phone text-sm"></i>
                    </div>
                    <h4 class="text-xs font-bold text-slate-800 uppercase tracking-wider">Hotline Pelanggan</h4>
                    <p class="text-xs font-semibold text-primary-900 mt-2 font-display">+62 (21) 500-9988</p>
                    <p class="text-[10px] text-slate-500 mt-1 font-light">Tersedia Senin - Jumat, pukul 08.00 - 17.00 WIB.</p>
                </div>

                <div class="bg-white border border-slate-100 rounded-2xl p-6 shadow-sm">
                    <div class="w-10 h-10 bg-emerald-50 text-emerald-600 rounded-full flex items-center justify-center mx-auto mb-4">
                        <i class="fa-solid fa-location-dot text-sm"></i>
                    </div>
                    <h4 class="text-xs font-bold text-slate-800 uppercase tracking-wider">Kantor Pusat</h4>
                    <p class="text-xs font-semibold text-primary-900 mt-2 font-display">ShopPro Enterprise Tower</p>
                    <p class="text-[10px] text-slate-500 mt-1 font-light">Lt. 12-14 Sudirman Park, Jakarta, Indonesia.</p>
                </div>
            </div>
        </div>
    </section>

    <!-- Success Toast Notification component -->
    <div id="toast" class="fixed bottom-6 right-6 z-50 bg-[#0B1528] text-white border border-slate-800 rounded-xl px-5 py-4 flex items-center gap-3 shadow-2xl transition-all duration-300 translate-y-12 opacity-0 pointer-events-none">
        <div class="w-7 h-7 bg-amber-500 text-slate-900 rounded-full flex items-center justify-center">
            <i class="fa-solid fa-check text-xs"></i>
        </div>
        <div>
            <h4 class="text-xs font-bold font-display">Pesan Terkirim!</h4>
            <p class="text-[10px] text-slate-400 font-light mt-0.5">Pertanyaan Anda telah kami terima. Kami akan segera menghubungi Anda.</p>
        </div>
        <button onclick="hideToast()" class="text-slate-400 hover:text-white ml-4 text-xs font-semibold">
            <i class="fa-solid fa-xmark"></i>
        </button>
    </div>

    @push('scripts')
        <script>
            // FAQ accordion script
            function toggleFaq(btn) {
                const parent = btn.parentElement;
                const content = parent.querySelector('.content-area');
                const arrow = btn.querySelector('.icon-arrow');
                const isOpen = content.style.maxHeight && content.style.maxHeight !== '0px';

                // Close all other FAQs
                document.querySelectorAll('.content-area').forEach(el => {
                    el.style.maxHeight = '0px';
                });
                document.querySelectorAll('.icon-arrow').forEach(el => {
                    el.style.transform = 'rotate(0deg)';
                });
                document.querySelectorAll('.faq-item').forEach(el => {
                    el.classList.remove('border-primary-200');
                    el.classList.remove('ring-1');
                    el.classList.remove('ring-primary-100');
                });

                if (!isOpen) {
                    content.style.maxHeight = content.scrollHeight + 'px';
                    arrow.style.transform = 'rotate(180deg)';
                    parent.classList.add('border-primary-200');
                    parent.classList.add('ring-1');
                    parent.classList.add('ring-primary-100');
                } else {
                    content.style.maxHeight = '0px';
                    arrow.style.transform = 'rotate(0deg)';
                }
            }

            // FAQ live search filtering
            const faqSearch = document.getElementById('faq-search');
            const faqItems = document.querySelectorAll('.faq-item');
            const faqEmptyState = document.getElementById('faq-empty-state');
            const resetFilterBtn = document.getElementById('reset-filter');

            faqSearch.addEventListener('input', function() {
                const query = this.value.toLowerCase().trim();
                let visibleCount = 0;

                faqItems.forEach(item => {
                    const question = item.querySelector('.faq-item span').textContent.toLowerCase();
                    const answer = item.querySelector('.content-area').textContent.toLowerCase();
                    
                    if (question.includes(query) || answer.includes(query)) {
                        item.classList.remove('hidden');
                        visibleCount++;
                    } else {
                        item.classList.add('hidden');
                    }
                });

                toggleEmptyState(visibleCount);
                toggleResetButton();
            });

            // FAQ Category Filter buttons
            function filterCategory(category) {
                let visibleCount = 0;
                faqItems.forEach(item => {
                    if (item.getAttribute('data-category') === category) {
                        item.classList.remove('hidden');
                        visibleCount++;
                    } else {
                        item.classList.add('hidden');
                    }
                });

                toggleEmptyState(visibleCount);
                toggleResetButton(true);

                // Smooth scroll down to FAQ section list
                document.getElementById('faq-list').scrollIntoView({ behavior: 'smooth', block: 'center' });
            }

            // Reset FAQ filter
            resetFilterBtn.addEventListener('click', function() {
                faqSearch.value = '';
                faqItems.forEach(item => item.classList.remove('hidden'));
                toggleEmptyState(faqItems.length);
                this.classList.add('hidden');
            });

            function toggleEmptyState(count) {
                if (count === 0) {
                    faqEmptyState.classList.remove('hidden');
                } else {
                    faqEmptyState.classList.add('hidden');
                }
            }

            function toggleResetButton(forceShow = false) {
                if (forceShow || faqSearch.value.trim() !== '') {
                    resetFilterBtn.classList.remove('hidden');
                } else {
                    resetFilterBtn.classList.add('hidden');
                }
            }

            // Contact Form Submit mock with toast callback
            const contactForm = document.getElementById('contact-form');
            contactForm.addEventListener('submit', function(e) {
                e.preventDefault();
                
                // Show loader or disable button
                const btnSubmit = this.querySelector('button[type="submit"]');
                const btnContent = btnSubmit.innerHTML;
                btnSubmit.disabled = true;
                btnSubmit.innerHTML = '<i class="fa-solid fa-circle-notch animate-spin"></i><span>Mengirim...</span>';

                // Simulate network latency
                setTimeout(() => {
                    // Show success toast
                    showToast();
                    
                    // Reset form and submit button
                    contactForm.reset();
                    btnSubmit.disabled = false;
                    btnSubmit.innerHTML = btnContent;
                }, 1200);
            });

            // Success Toast operations
            function showToast() {
                const toast = document.getElementById('toast');
                toast.classList.remove('translate-y-12', 'opacity-0', 'pointer-events-none');
                toast.classList.add('translate-y-0', 'opacity-100');

                // Auto hide after 5 seconds
                setTimeout(() => {
                    hideToast();
                }, 5000);
            }

            function hideToast() {
                const toast = document.getElementById('toast');
                toast.classList.remove('translate-y-0', 'opacity-100');
                toast.classList.add('translate-y-12', 'opacity-0', 'pointer-events-none');
            }
        </script>
    @endpush
@endsection
