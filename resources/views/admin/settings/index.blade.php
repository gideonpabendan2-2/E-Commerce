@extends('layouts.admin')

@section('title', 'Pengaturan Toko - ShopPro')

@section('content')
    <div class="max-w-4xl mx-auto">
        <div class="mb-6">
            <h1 class="text-2xl font-extrabold text-primary-900 font-display">Pengaturan Toko</h1>
            <p class="text-xs text-slate-400 mt-1">Sesuaikan informasi kontak, kalkulasi pajak, dan biaya pengiriman toko Anda</p>
        </div>

        <div class="bg-white border border-slate-100 rounded-xl shadow-sm overflow-hidden mb-8">
            <form action="{{ route('admin.settings.update') }}" method="POST" class="divide-y divide-slate-100">
                @csrf
                
                <!-- General Info Section -->
                <div class="p-6 space-y-6">
                    <h3 class="text-sm font-bold text-slate-800 font-display uppercase tracking-wider flex items-center gap-2">
                        <i class="fa-solid fa-store text-primary-900"></i>
                        <span>Profil Toko</span>
                    </h3>

                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        <!-- Shop Name -->
                        <div>
                            <label for="shop_name" class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-2">Nama Toko</label>
                            <input type="text" name="shop_name" id="shop_name" required value="{{ old('shop_name', $settings['shop_name']) }}" class="w-full bg-slate-50 border border-slate-200 focus:bg-white focus:border-slate-300 focus:ring-2 focus:ring-primary-100 rounded-lg px-4 py-2.5 text-xs transition-all outline-none text-slate-800">
                        </div>

                        <!-- Shop Email -->
                        <div>
                            <label for="shop_email" class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-2">Email Kontak Resmi</label>
                            <input type="email" name="shop_email" id="shop_email" required value="{{ old('shop_email', $settings['shop_email']) }}" class="w-full bg-slate-50 border border-slate-200 focus:bg-white focus:border-slate-300 focus:ring-2 focus:ring-primary-100 rounded-lg px-4 py-2.5 text-xs transition-all outline-none text-slate-800">
                        </div>

                        <!-- Shop Phone -->
                        <div>
                            <label for="shop_phone" class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-2">Nomor Telepon Kontak</label>
                            <input type="text" name="shop_phone" id="shop_phone" required value="{{ old('shop_phone', $settings['shop_phone']) }}" class="w-full bg-slate-50 border border-slate-200 focus:bg-white focus:border-slate-300 focus:ring-2 focus:ring-primary-100 rounded-lg px-4 py-2.5 text-xs transition-all outline-none text-slate-800">
                        </div>
                    </div>

                    <!-- Shop Address -->
                    <div>
                        <label for="shop_address" class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-2">Alamat Fisik Toko / Kantor</label>
                        <textarea name="shop_address" id="shop_address" rows="3" required class="w-full bg-slate-50 border border-slate-200 focus:bg-white focus:border-slate-300 focus:ring-2 focus:ring-primary-100 rounded-lg px-4 py-2.5 text-xs transition-all outline-none text-slate-800 resize-none">{{ old('shop_address', $settings['shop_address']) }}</textarea>
                    </div>
                </div>

                <!-- Financial & Shipping Calculations -->
                <div class="p-6 space-y-6">
                    <h3 class="text-sm font-bold text-slate-800 font-display uppercase tracking-wider flex items-center gap-2">
                        <i class="fa-solid fa-calculator text-primary-900"></i>
                        <span>Biaya & Pajak</span>
                    </h3>

                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        <!-- Tax Rate -->
                        <div>
                            <label for="tax_rate" class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-2">Tarif Pajak (%)</label>
                            <div class="relative">
                                <input type="number" step="0.01" name="tax_rate" id="tax_rate" required value="{{ old('tax_rate', $settings['tax_rate']) }}" class="w-full bg-slate-50 border border-slate-200 focus:bg-white focus:border-slate-300 focus:ring-2 focus:ring-primary-100 rounded-lg px-4 py-2.5 text-xs transition-all outline-none text-slate-800 pr-10">
                                <div class="absolute right-3.5 top-1/2 -translate-y-1/2 text-slate-400 font-bold text-xs">%</div>
                            </div>
                            <span class="text-[10px] text-slate-400 mt-1 block">Dihitung dari subtotal keranjang belanja</span>
                        </div>

                        <!-- Shipping Fee -->
                        <div>
                            <label for="shipping_fee" class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-2">Biaya Pengiriman Standar ($)</label>
                            <div class="relative">
                                <input type="number" step="0.01" name="shipping_fee" id="shipping_fee" required value="{{ old('shipping_fee', $settings['shipping_fee']) }}" class="w-full bg-slate-50 border border-slate-200 focus:bg-white focus:border-slate-300 focus:ring-2 focus:ring-primary-100 rounded-lg px-4 py-2.5 text-xs transition-all outline-none text-slate-800 pr-10">
                                <div class="absolute right-3.5 top-1/2 -translate-y-1/2 text-slate-400 font-bold text-xs">$</div>
                            </div>
                            <span class="text-[10px] text-slate-400 mt-1 block">Biaya pengiriman dasar untuk semua wilayah</span>
                        </div>
                    </div>
                </div>

                <!-- Footer Save Block -->
                <div class="p-6 bg-slate-50/50 flex justify-end gap-3">
                    <button type="reset" class="px-5 py-2.5 border border-slate-200 hover:bg-slate-100 text-slate-600 text-xs font-bold rounded-lg transition-colors">
                        Reset
                    </button>
                    <button type="submit" class="px-6 py-2.5 bg-primary-900 hover:bg-primary-800 text-white text-xs font-bold rounded-lg transition-colors flex items-center gap-2 shadow-sm">
                        <i class="fa-solid fa-floppy-disk text-xs"></i>
                        <span>Simpan Perubahan</span>
                    </button>
                </div>
            </form>
        </div>
    </div>
@endsection
