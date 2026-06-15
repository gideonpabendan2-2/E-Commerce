@extends('layouts.admin')

@section('title', 'Tambah Produk Baru - ShopPro')

@section('content')
    <form action="{{ route('admin.products.store') }}" method="POST" enctype="multipart/form-data">
        @csrf

        <!-- Top Header Navigation -->
        <div class="flex items-center justify-between mb-8 pb-4 border-b border-slate-100">
            <div class="flex items-center gap-3">
                <a href="{{ route('admin.products.index') }}" class="text-slate-400 hover:text-slate-600 transition-colors">
                    <i class="fa-solid fa-arrow-left text-base"></i>
                </a>
                <h1 class="text-2xl font-extrabold text-primary-900 font-display">Produk Baru</h1>
            </div>
            
            <div class="flex items-center gap-3">
                <a href="{{ route('admin.products.index') }}" class="px-5 py-2.5 border border-slate-200 hover:bg-slate-50 text-slate-600 text-xs font-bold rounded-lg transition-colors">
                    Batal
                </a>
                <button type="submit" class="px-5 py-2.5 bg-[#855B00] hover:bg-[#6c4a00] text-white text-xs font-bold rounded-lg transition-colors shadow-sm">
                    Simpan Produk
                </button>
            </div>
        </div>

        <div class="grid grid-cols-1 lg:grid-cols-12 gap-8">
            <!-- Left Column: General Info & Media -->
            <div class="lg:col-span-8 flex flex-col gap-6">
                <!-- Informasi Umum Card -->
                <div class="bg-white border border-slate-100 rounded-xl p-6">
                    <div class="flex items-center gap-2 mb-6">
                        <i class="fa-regular fa-circle-question text-primary-900 text-base"></i>
                        <h2 class="text-sm font-bold text-slate-800">Informasi Umum</h2>
                    </div>

                    <div class="space-y-6">
                        <!-- Nama Produk -->
                        <div>
                            <label class="block text-xs font-bold text-slate-500 uppercase mb-2">Nama Produk</label>
                            <input type="text" name="name" value="{{ old('name') }}" class="w-full bg-slate-50 border border-slate-200 focus:bg-white focus:border-slate-300 focus:ring-2 focus:ring-primary-100 rounded-lg px-4 py-3 text-xs transition-all outline-none text-slate-800" placeholder="misal: Kursi Kantor Ergonomis Premium" required>
                        </div>

                        <!-- Deskripsi -->
                        <div>
                            <label class="block text-xs font-bold text-slate-500 uppercase mb-2">Deskripsi</label>
                            <textarea name="description" rows="6" class="w-full bg-slate-50 border border-slate-200 focus:bg-white focus:border-slate-300 focus:ring-2 focus:ring-primary-100 rounded-lg px-4 py-3 text-xs transition-all outline-none text-slate-800 resize-none" placeholder="Jelaskan fitur utama dan keunggulan produk Anda...">{{ old('description') }}</textarea>
                        </div>
                    </div>
                </div>

                <!-- Media Produk Card -->
                <div class="bg-white border border-slate-100 rounded-xl p-6">
                    <div class="flex items-center gap-2 mb-6">
                        <i class="fa-regular fa-image text-primary-900 text-base"></i>
                        <h2 class="text-sm font-bold text-slate-800">Media Produk</h2>
                    </div>

                    <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                        <!-- Upload Box -->
                        <div class="border-2 border-dashed border-slate-200 hover:border-slate-300 rounded-xl p-6 text-center cursor-pointer bg-slate-50/50 flex flex-col items-center justify-center min-h-[140px]" id="dropzone">
                            <input type="file" name="image" id="image" class="hidden" accept="image/*" onchange="handleFileSelect(event)">
                            <i class="fa-solid fa-cloud-arrow-up text-slate-400 text-xl mb-2"></i>
                            <span class="text-xs font-bold text-slate-700 block">Unggah Gambar</span>
                            <span class="text-[10px] text-slate-400 block mt-1">Hingga 5MB, JPG/PNG</span>
                        </div>

                        <!-- Preview Box -->
                        <div class="bg-slate-50 border border-slate-100 rounded-xl overflow-hidden flex items-center justify-center min-h-[140px] relative hidden" id="preview-container">
                            <img id="preview" src="" alt="Preview" class="h-full w-full object-cover">
                            <button type="button" onclick="removeImage()" class="absolute top-2 right-2 bg-red-500 hover:bg-red-600 text-white w-6 h-6 rounded-full flex items-center justify-center text-[10px] shadow-md transition-colors">
                                <i class="fa-solid fa-times"></i>
                            </button>
                        </div>

                        <!-- Empty Box (Placeholder) -->
                        <div class="border border-slate-100 rounded-xl bg-slate-50/20 flex items-center justify-center min-h-[140px]">
                            <i class="fa-regular fa-image text-slate-300 text-lg"></i>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Right Column: Price, Status & Tags -->
            <div class="lg:col-span-4 flex flex-col gap-6">
                <!-- Harga & Status Card -->
                <div class="bg-white border border-slate-100 rounded-xl p-6">
                    <div class="flex items-center gap-2 mb-6">
                        <i class="fa-solid fa-tags text-primary-900 text-base"></i>
                        <h2 class="text-sm font-bold text-slate-800">Harga & Status</h2>
                    </div>

                    <div class="space-y-6">
                        <!-- Harga Dasar -->
                        <div>
                            <label class="block text-xs font-bold text-slate-500 uppercase mb-2">Harga Dasar ($)</label>
                            <div class="relative">
                                <span class="absolute left-4 top-1/2 -translate-y-1/2 text-xs font-bold text-slate-400">$</span>
                                <input type="number" name="price" value="{{ old('price', '0.00') }}" step="0.01" min="0" class="w-full bg-slate-50 border border-slate-200 focus:bg-white focus:border-slate-300 focus:ring-2 focus:ring-primary-100 rounded-lg pl-8 pr-4 py-3 text-xs font-bold transition-all outline-none text-slate-800" required>
                            </div>
                        </div>

                        <!-- Stok -->
                        <div>
                            <label class="block text-xs font-bold text-slate-500 uppercase mb-2">Stok Inventaris</label>
                            <input type="number" name="stock" value="{{ old('stock', '0') }}" min="0" class="w-full bg-slate-50 border border-slate-200 focus:bg-white focus:border-slate-300 focus:ring-2 focus:ring-primary-100 rounded-lg px-4 py-3 text-xs transition-all outline-none text-slate-800 font-bold" required>
                        </div>

                        <!-- Kategori -->
                        <div>
                            <label class="block text-xs font-bold text-slate-500 uppercase mb-2">Kategori</label>
                            <select name="category_id" class="w-full bg-slate-50 border border-slate-200 focus:bg-white focus:border-slate-300 focus:ring-2 focus:ring-primary-100 rounded-lg px-4 py-3 text-xs transition-all outline-none text-slate-800 font-bold" required>
                                <option value="">Tanpa Kategori</option>
                                @foreach($categories as $category)
                                    <option value="{{ $category->id }}" {{ old('category_id') == $category->id ? 'selected' : '' }}>
                                        {{ $category->name }}
                                    </option>
                                @endforeach
                            </select>
                        </div>

                        <!-- Status Toggle (mock toggle like mockup) -->
                        <div class="flex items-center justify-between pt-4 border-t border-slate-100">
                            <div>
                                <span class="text-xs font-bold text-slate-800 block">Aktif di Toko</span>
                                <span class="text-[10px] text-slate-400 block mt-0.5">Terlihat oleh pelanggan</span>
                            </div>
                            <label class="relative inline-flex items-center cursor-pointer">
                                <input type="checkbox" name="is_active" value="1" checked class="sr-only peer">
                                <div class="w-11 h-6 bg-slate-200 peer-focus:outline-none rounded-full peer peer-checked:after:translate-x-full peer-checked:after:border-white after:content-[''] after:absolute after:top-[2px] after:left-[2px] after:bg-white after:border-slate-300 after:border after:rounded-full after:h-5 after:w-5 after:transition-all peer-checked:bg-primary-900"></div>
                            </label>
                        </div>
                    </div>
                </div>

                <!-- Tag & SKU Card -->
                <div class="bg-white border border-slate-100 rounded-xl p-6">
                    <div class="flex items-center gap-2 mb-6">
                        <i class="fa-solid fa-barcode text-primary-900 text-base"></i>
                        <h2 class="text-sm font-bold text-slate-800">Tag & SKU</h2>
                    </div>

                    <div class="space-y-6">
                        <!-- Kode SKU -->
                        <div>
                            <label class="block text-xs font-bold text-slate-500 uppercase mb-2">Kode SKU</label>
                            <input type="text" name="sku" value="{{ old('sku') }}" class="w-full bg-slate-50 border border-slate-200 focus:bg-white focus:border-slate-300 focus:ring-2 focus:ring-primary-100 rounded-lg px-4 py-3 text-xs transition-all outline-none text-slate-800 font-mono" placeholder="misal: FURN-CH-001">
                        </div>

                        <!-- Tag Input -->
                        <div>
                            <label class="block text-xs font-bold text-slate-500 uppercase mb-2">Tag</label>
                            <div class="flex flex-wrap gap-1.5 mb-2" id="tags-chips">
                                <span class="inline-flex items-center gap-1 bg-blue-50 text-primary-900 text-[10px] font-bold px-2 py-0.5 rounded">PRODUK BARU <i class="fa-solid fa-times text-[8px] cursor-pointer opacity-70"></i></span>
                                <span class="inline-flex items-center gap-1 bg-amber-50 text-amber-800 text-[10px] font-bold px-2 py-0.5 rounded">PREMIUM <i class="fa-solid fa-times text-[8px] cursor-pointer opacity-70"></i></span>
                            </div>
                            <input type="text" name="tags" value="{{ old('tags', 'PRODUK BARU,PREMIUM') }}" class="w-full bg-slate-50 border border-slate-200 focus:bg-white focus:border-slate-300 focus:ring-2 focus:ring-primary-100 rounded-lg px-4 py-3 text-xs transition-all outline-none text-slate-800" placeholder="Tambah tag (pisahkan dengan koma)">
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </form>

    @push('scripts')
        <script>
            const dropzone = document.getElementById('dropzone');
            const imageInput = document.getElementById('image');
            const preview = document.getElementById('preview');
            const previewContainer = document.getElementById('preview-container');

            dropzone.addEventListener('click', () => imageInput.click());

            dropzone.addEventListener('dragover', (e) => {
                e.preventDefault();
                dropzone.classList.add('border-primary-900', 'bg-blue-50/50');
            });

            dropzone.addEventListener('dragleave', () => {
                dropzone.classList.remove('border-primary-900', 'bg-blue-50/50');
            });

            dropzone.addEventListener('drop', (e) => {
                e.preventDefault();
                dropzone.classList.remove('border-primary-900', 'bg-blue-50/50');
                
                const files = e.dataTransfer.files;
                if (files.length > 0) {
                    imageInput.files = files;
                    handleFileSelect({ target: imageInput });
                }
            });

            function handleFileSelect(event) {
                const file = event.target.files[0];
                if (file) {
                    const reader = new FileReader();
                    reader.onload = (e) => {
                        preview.src = e.target.result;
                        previewContainer.classList.remove('hidden');
                    };
                    reader.readAsDataURL(file);
                }
            }

            function removeImage() {
                imageInput.value = '';
                preview.src = '';
                previewContainer.classList.add('hidden');
            }
        </script>
    @endpush
@endsection
