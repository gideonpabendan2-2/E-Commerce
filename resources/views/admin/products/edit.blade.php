@extends('layouts.admin')

@section('page-title', 'Edit Produk: ' . $product->name)

@section('content')
    <div class="max-w-4xl">
        <a href="{{ route('admin.products.index') }}" class="btn btn-ghost mb-6">
            ← Kembali ke Produk
        </a>

        <div class="card card-body">
            <h2 class="text-2xl font-bold mb-6 text-neutral-900">Edit Produk</h2>

            <form action="{{ route('admin.products.update', $product) }}" method="POST" enctype="multipart/form-data" class="space-y-6">
                @csrf
                @method('PUT')

                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    <!-- Nama Produk -->
                    <div>
                        <label class="form-label">Nama Produk <span class="text-red-600">*</span></label>
                        <input type="text" name="name" value="{{ old('name', $product->name) }}" class="form-control @error('name') border-red-500 @enderror" placeholder="Masukkan nama produk" required>
                        @error('name')
                            <p class="form-error">{{ $message }}</p>
                        @enderror
                    </div>

                    <!-- SKU -->
                    <div>
                        <label class="form-label">SKU <span class="text-neutral-500">(Opsional)</span></label>
                        <input type="text" name="sku" value="{{ old('sku', $product->sku) }}" class="form-control @error('sku') border-red-500 @enderror" placeholder="Misal: PROD-001">
                        @error('sku')
                            <p class="form-error">{{ $message }}</p>
                        @enderror
                    </div>

                    <!-- Kategori -->
                    <div>
                        <label class="form-label">Kategori <span class="text-red-600">*</span></label>
                        <select name="category_id" class="form-control @error('category_id') border-red-500 @enderror" required>
                            <option value="">-- Pilih Kategori --</option>
                            @foreach($categories as $category)
                                <option value="{{ $category->id }}" {{ old('category_id', $product->category_id) == $category->id ? 'selected' : '' }}>
                                    {{ $category->name }}
                                </option>
                            @endforeach
                        </select>
                        @error('category_id')
                            <p class="form-error">{{ $message }}</p>
                        @enderror
                    </div>

                    <!-- Harga -->
                    <div>
                        <label class="form-label">Harga (Rp) <span class="text-red-600">*</span></label>
                        <input type="number" name="price" value="{{ old('price', $product->price) }}" class="form-control @error('price') border-red-500 @enderror" placeholder="0" min="0" step="0.01" required>
                        @error('price')
                            <p class="form-error">{{ $message }}</p>
                        @enderror
                    </div>

                    <!-- Stok -->
                    <div>
                        <label class="form-label">Stok <span class="text-red-600">*</span></label>
                        <input type="number" name="stock" value="{{ old('stock', $product->stock) }}" class="form-control @error('stock') border-red-500 @enderror" placeholder="0" min="0" required>
                        @error('stock')
                            <p class="form-error">{{ $message }}</p>
                        @enderror
                    </div>

                    <!-- Tags -->
                    <div>
                        <label class="form-label">Tag <span class="text-neutral-500">(Pisahkan dengan koma)</span></label>
                        <input type="text" name="tags" value="{{ old('tags', $product->tags) }}" class="form-control" placeholder="BARU, PREMIUM, POPULER">
                    </div>
                </div>

                <!-- Deskripsi -->
                <div>
                    <label class="form-label">Deskripsi <span class="text-neutral-500">(Opsional)</span></label>
                    <textarea name="description" rows="4" class="form-control @error('description') border-red-500 @enderror" placeholder="Deskripsikan produk dengan detail...">{{ old('description', $product->description) }}</textarea>
                    @error('description')
                        <p class="form-error">{{ $message }}</p>
                    @enderror
                </div>

                <!-- Upload Gambar -->
                <div>
                    <label class="form-label">Gambar Produk <span class="text-neutral-500">(Opsional - Max 2MB)</span></label>
                    
                    @if($product->getRawOriginal('image_path'))
                        <div class="mb-4">
                            <p class="text-sm text-neutral-600 mb-2">Gambar Saat Ini:</p>
                            <img src="{{ $product->image_url }}" alt="{{ $product->name }}" class="max-h-32 rounded border border-neutral-200">
                        </div>
                    @endif

                    <div class="border-2 border-dashed border-neutral-300 rounded-lg p-8 text-center hover:border-primary-600 transition-colors cursor-pointer" id="dropzone">
                        <input type="file" name="image" id="image" class="hidden" accept="image/*" onchange="handleFileSelect(event)">
                        <svg class="w-12 h-12 text-neutral-400 mx-auto mb-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"></path>
                        </svg>
                        <p class="text-neutral-900 font-semibold">Drag gambar ke sini atau <span class="text-primary-600">klik untuk upload</span></p>
                        <p class="text-xs text-neutral-600 mt-1">PNG, JPG, GIF, WebP (Max 2MB)</p>
                        <img id="preview" src="" alt="Preview" class="max-h-32 mx-auto mt-4 hidden rounded">
                    </div>
                    @error('image')
                        <p class="form-error">{{ $message }}</p>
                    @enderror
                </div>

                <!-- Status -->
                <div>
                    <label class="flex items-center gap-3 cursor-pointer">
                        <input type="checkbox" name="is_active" value="1" {{ old('is_active', $product->is_active) ? 'checked' : '' }} class="w-4 h-4 rounded">
                        <span class="text-neutral-900 font-semibold">Produk Aktif</span>
                    </label>
                </div>

                <!-- Submit Buttons -->
                <div class="flex gap-4 pt-6 border-t border-neutral-200">
                    <button type="submit" class="btn btn-primary flex-1">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path>
                        </svg>
                        Simpan Perubahan
                    </button>
                    <a href="{{ route('admin.products.index') }}" class="btn btn-secondary flex-1 justify-center">
                        Batal
                    </a>
                </div>
            </form>
        </div>
    </div>

    @push('scripts')
        <script>
            const dropzone = document.getElementById('dropzone');
            const imageInput = document.getElementById('image');
            const preview = document.getElementById('preview');

            dropzone.addEventListener('click', () => imageInput.click());

            dropzone.addEventListener('dragover', (e) => {
                e.preventDefault();
                dropzone.classList.add('border-primary-600', 'bg-primary-50');
            });

            dropzone.addEventListener('dragleave', () => {
                dropzone.classList.remove('border-primary-600', 'bg-primary-50');
            });

            dropzone.addEventListener('drop', (e) => {
                e.preventDefault();
                dropzone.classList.remove('border-primary-600', 'bg-primary-50');
                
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
                        preview.classList.remove('hidden');
                    };
                    reader.readAsDataURL(file);
                }
            }
        </script>
    @endpush
@endsection
