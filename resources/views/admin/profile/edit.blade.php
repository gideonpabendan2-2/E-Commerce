@extends('layouts.admin')

@section('title', 'Edit Profil - Admin Central')

@section('content')
    <div class="max-w-4xl">
        <div class="card card-body">
            <h2 class="text-2xl font-bold mb-6 text-neutral-900 font-display">Edit Profil</h2>

            <form action="{{ route('admin.profile.update') }}" method="POST" enctype="multipart/form-data" class="space-y-6">
                @csrf
                @method('PUT')

                <!-- Foto Profil (Avatar) -->
                <div>
                    <label class="form-label">Foto Profil <span class="text-neutral-500">(Opsional - Max 2MB)</span></label>
                    
                    <div class="flex items-center gap-6 mb-4">
                        <div class="relative w-20 h-20 rounded-full border border-neutral-200 overflow-hidden bg-slate-50 flex items-center justify-center flex-shrink-0">
                            @php
                                $avatarUrl = auth()->user()->avatar 
                                    ? (\Illuminate\Support\Str::startsWith(auth()->user()->avatar, 'http') 
                                        ? auth()->user()->avatar 
                                        : asset('storage/' . auth()->user()->avatar)) 
                                    : 'https://images.unsplash.com/photo-1535713875002-d1d0cf377fde?w=100&h=100&fit=crop&crop=faces';
                            @endphp
                            <img id="current-avatar-preview" src="{{ $avatarUrl }}" alt="Avatar" class="w-full h-full object-cover">
                        </div>
                        <div class="text-left">
                            <span class="text-xs font-bold text-slate-800 block">Foto Saat Ini</span>
                            <span class="text-[10px] text-slate-400 block mt-0.5">Akan digantikan oleh foto baru jika diunggah.</span>
                        </div>
                    </div>

                    <div class="border-2 border-dashed border-neutral-300 rounded-lg p-6 text-center hover:border-primary-600 transition-colors cursor-pointer" id="avatar-dropzone">
                        <input type="file" name="avatar" id="avatar-input" class="hidden" accept="image/*" onchange="handleAvatarSelect(event)">
                        <svg class="w-10 h-10 text-neutral-400 mx-auto mb-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-8l-4-4m0 0L8 8m4-4v12"></path>
                        </svg>
                        <p class="text-neutral-900 text-xs font-semibold">Tarik foto ke sini atau <span class="text-primary-600">klik untuk unggah</span></p>
                        <p class="text-[10px] text-neutral-600 mt-1">PNG, JPG, JPEG, WebP (Maks 2MB)</p>
                        <div id="new-avatar-container" class="mt-4 hidden">
                            <p class="text-[10px] text-neutral-600 mb-2 font-bold">Pratinjau Foto Baru:</p>
                            <img id="new-avatar-preview" src="" alt="Pratinjau Foto Baru" class="max-h-24 mx-auto rounded-full border border-primary-500 object-cover w-24 h-24">
                        </div>
                    </div>
                    @error('avatar')
                        <p class="form-error">{{ $message }}</p>
                    @enderror
                </div>

                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    <!-- Nama Lengkap -->
                    <div>
                        <label class="form-label">Nama Lengkap <span class="text-red-600">*</span></label>
                        <input type="text" name="name" value="{{ old('name', $user->name) }}" class="form-control @error('name') border-red-500 @enderror" placeholder="Masukkan nama lengkap" required>
                        @error('name')
                            <p class="form-error">{{ $message }}</p>
                        @enderror
                    </div>

                    <!-- Email -->
                    <div>
                        <label class="form-label">Alamat Email <span class="text-red-600">*</span></label>
                        <input type="email" name="email" value="{{ old('email', $user->email) }}" class="form-control @error('email') border-red-500 @enderror" placeholder="Masukkan email" required>
                        @error('email')
                            <p class="form-error">{{ $message }}</p>
                        @enderror
                    </div>

                    <!-- Password Baru -->
                    <div>
                        <label class="form-label">Password Baru <span class="text-neutral-500">(Opsional)</span></label>
                        <input type="password" name="password" class="form-control @error('password') border-red-500 @enderror" placeholder="Minimal 8 karakter">
                        @error('password')
                            <p class="form-error">{{ $message }}</p>
                        @enderror
                    </div>

                    <!-- Konfirmasi Password Baru -->
                    <div>
                        <label class="form-label">Konfirmasi Password Baru <span class="text-neutral-500">(Opsional)</span></label>
                        <input type="password" name="password_confirmation" class="form-control" placeholder="Ulangi password baru">
                    </div>
                </div>

                <!-- Submit Buttons -->
                <div class="flex gap-4 pt-6 border-t border-neutral-200">
                    <button type="submit" class="btn btn-primary flex-1 justify-center">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path>
                        </svg>
                        Simpan Perubahan
                    </button>
                    <a href="{{ route('admin.dashboard') }}" class="btn btn-secondary flex-1 justify-center">
                        Batal
                    </a>
                </div>
            </form>
        </div>
    </div>

    @push('scripts')
        <script>
            const avatarDropzone = document.getElementById('avatar-dropzone');
            const avatarInput = document.getElementById('avatar-input');
            const newAvatarContainer = document.getElementById('new-avatar-container');
            const newAvatarPreview = document.getElementById('new-avatar-preview');

            avatarDropzone.addEventListener('click', () => avatarInput.click());

            avatarDropzone.addEventListener('dragover', (e) => {
                e.preventDefault();
                avatarDropzone.classList.add('border-primary-600', 'bg-primary-50');
            });

            avatarDropzone.addEventListener('dragleave', () => {
                avatarDropzone.classList.remove('border-primary-600', 'bg-primary-50');
            });

            avatarDropzone.addEventListener('drop', (e) => {
                e.preventDefault();
                avatarDropzone.classList.remove('border-primary-600', 'bg-primary-50');
                
                const files = e.dataTransfer.files;
                if (files.length > 0) {
                    avatarInput.files = files;
                    handleAvatarSelect({ target: avatarInput });
                }
            });

            function handleAvatarSelect(event) {
                const file = event.target.files[0];
                if (file) {
                    const reader = new FileReader();
                    reader.onload = (e) => {
                        newAvatarPreview.src = e.target.result;
                        newAvatarContainer.classList.remove('hidden');
                    };
                    reader.readAsDataURL(file);
                }
            }
        </script>
    @endpush
@endsection
