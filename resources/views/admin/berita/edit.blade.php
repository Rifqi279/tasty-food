@extends('layouts.admin')

@section('title', 'Edit Berita — Tasty Food CMS')
@section('page-title', 'Edit Berita')

@section('content')

{{-- Page Header --}}
<div class="flex items-center gap-4 mb-6">
    <a href="{{ route('admin.berita') }}"
        class="flex-shrink-0 w-9 h-9 rounded-xl border border-gray-200 bg-white flex items-center justify-center
               text-gray-500 hover:text-gray-800 hover:border-gray-400 transition-all duration-200">
        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"/>
        </svg>
    </a>
    <div>
        <h2 class="text-xl font-bold text-gray-900">Edit Berita</h2>
        <p class="text-sm text-gray-500 mt-0.5">Perbarui informasi artikel berita.</p>
    </div>
</div>

{{-- Validation Errors --}}
@if ($errors->any())
    <div class="mb-5 bg-white border border-red-200 rounded-xl p-4 shadow-sm">
        <div class="flex items-start gap-3">
            <div class="flex-shrink-0 w-5 h-5 rounded-full bg-red-100 flex items-center justify-center mt-0.5">
                <svg class="w-3 h-3 text-red-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M6 18L18 6M6 6l12 12"/>
                </svg>
            </div>
            <div class="flex-1">
                <p class="text-sm font-semibold text-gray-800 mb-1.5">Terdapat kesalahan pada form:</p>
                <ul class="space-y-1">
                    @foreach ($errors->all() as $error)
                        <li class="text-sm text-red-600 flex items-center gap-1.5">
                            <span class="w-1 h-1 rounded-full bg-red-400 flex-shrink-0"></span>
                            {{ $error }}
                        </li>
                    @endforeach
                </ul>
            </div>
        </div>
    </div>
@endif

{{-- Form Card --}}
<form action="{{ route('admin.berita.update', $berita) }}" method="POST" enctype="multipart/form-data">
    @csrf
    @method('PUT')

    <div class="bg-white rounded-2xl border border-gray-200 overflow-hidden">

        {{-- Form Body --}}
        <div class="p-6 space-y-6">

            {{-- Field: Judul --}}
            <div>
                <label for="judul" class="block text-sm font-semibold text-gray-700 mb-2">
                    Judul Berita
                    <span class="text-red-400 ml-0.5">*</span>
                </label>
                <input
                    type="text"
                    id="judul"
                    name="judul"
                    value="{{ old('judul', $berita->judul) }}"
                    placeholder="Masukkan judul berita..."
                    class="w-full px-4 py-3 text-sm text-gray-900 bg-gray-50 border rounded-xl
                           transition-all duration-200 outline-none placeholder:text-gray-400
                           {{ $errors->has('judul') ? 'border-red-300 focus:border-red-400 focus:ring-2 focus:ring-red-100' : 'border-gray-200 focus:border-amber-400 focus:ring-2 focus:ring-amber-100 focus:bg-white' }}">
                @error('judul')
                    <p class="mt-1.5 text-xs text-red-500 flex items-center gap-1">
                        <svg class="w-3.5 h-3.5 flex-shrink-0" fill="currentColor" viewBox="0 0 20 20">
                            <path fill-rule="evenodd" d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-7 4a1 1 0 11-2 0 1 1 0 012 0zm-1-9a1 1 0 00-1 1v4a1 1 0 102 0V6a1 1 0 00-1-1z" clip-rule="evenodd"/>
                        </svg>
                        {{ $message }}
                    </p>
                @enderror
            </div>

            {{-- Field: Gambar --}}
            <div>
                <label for="gambar" class="block text-sm font-semibold text-gray-700 mb-2">
                    Gambar Berita
                    <span class="text-gray-400 text-xs font-normal ml-1">(kosongkan jika tidak ingin mengganti)</span>
                </label>

                {{-- Gambar Saat Ini --}}
                @if($berita->gambar)
                    <div class="mb-3" id="current-image-container">
                        <p class="text-xs text-gray-500 mb-2 font-medium">Gambar saat ini:</p>
                        <div class="relative inline-block">
                            <img src="{{ asset('assets/images/' . $berita->gambar) }}"
                                alt="{{ $berita->judul }}"
                                id="current-image"
                                class="h-40 w-auto max-w-xs object-cover rounded-xl border border-gray-200 shadow-sm">
                        </div>
                    </div>
                @endif

                {{-- Upload Area --}}
                <div class="relative">
                    <input
                        type="file"
                        id="gambar"
                        name="gambar"
                        accept="image/*"
                        onchange="previewImage(this, 'preview-gambar')"
                        class="w-full px-4 py-3 text-sm text-gray-600 bg-gray-50 border border-gray-200 rounded-xl
                               file:mr-4 file:py-1.5 file:px-3 file:rounded-lg file:border-0
                               file:text-xs file:font-semibold file:bg-gray-900 file:text-white
                               hover:file:bg-gray-700 file:transition-colors file:cursor-pointer
                               focus:outline-none focus:border-amber-400 focus:ring-2 focus:ring-amber-100 focus:bg-white
                               transition-all duration-200 cursor-pointer">
                </div>
                <p class="mt-1.5 text-xs text-gray-400">Format: JPG, PNG, WEBP. Maks 2MB.</p>

                {{-- Preview Gambar Baru --}}
                <div id="preview-gambar" class="hidden mt-3">
                    <p class="text-xs text-amber-600 font-medium mb-2">Preview gambar baru:</p>
                    <div class="relative inline-block">
                        <img id="preview-gambar-img" src="" alt="Preview"
                            class="h-40 w-auto max-w-xs object-cover rounded-xl border border-amber-200 shadow-sm">
                        <button type="button"
                            onclick="removePreview('gambar', 'preview-gambar')"
                            class="absolute -top-2 -right-2 w-6 h-6 bg-red-500 hover:bg-red-600 text-white
                                   rounded-full flex items-center justify-center transition-colors duration-150 shadow">
                            <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M6 18L18 6M6 6l12 12"/>
                            </svg>
                        </button>
                    </div>
                    <p id="preview-gambar-name" class="mt-2 text-xs text-gray-500"></p>
                </div>

            </div>

            {{-- Field: Isi Berita --}}
            <div>
                <label for="isi" class="block text-sm font-semibold text-gray-700 mb-2">
                    Isi Berita
                    <span class="text-red-400 ml-0.5">*</span>
                </label>
                <textarea
                    id="isi"
                    name="isi"
                    rows="10"
                    placeholder="Tulis isi berita di sini..."
                    class="w-full px-4 py-3 text-sm text-gray-900 bg-gray-50 border rounded-xl
                           transition-all duration-200 outline-none placeholder:text-gray-400 resize-y
                           {{ $errors->has('isi') ? 'border-red-300 focus:border-red-400 focus:ring-2 focus:ring-red-100' : 'border-gray-200 focus:border-amber-400 focus:ring-2 focus:ring-amber-100 focus:bg-white' }}">{{ old('isi', $berita->isi) }}</textarea>
                @error('isi')
                    <p class="mt-1.5 text-xs text-red-500 flex items-center gap-1">
                        <svg class="w-3.5 h-3.5 flex-shrink-0" fill="currentColor" viewBox="0 0 20 20">
                            <path fill-rule="evenodd" d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-7 4a1 1 0 11-2 0 1 1 0 012 0zm-1-9a1 1 0 00-1 1v4a1 1 0 102 0V6a1 1 0 00-1-1z" clip-rule="evenodd"/>
                        </svg>
                        {{ $message }}
                    </p>
                @enderror
            </div>

            {{-- Field: Berita Utama --}}
            <div class="bg-gray-50 rounded-xl border border-gray-200 p-4">
                <label class="flex items-start gap-3 cursor-pointer">
                    <div class="relative flex-shrink-0 mt-0.5">
                        <input
                            type="checkbox"
                            name="is_utama"
                            id="is_utama"
                            value="1"
                            {{ old('is_utama', $berita->is_utama) ? 'checked' : '' }}
                            class="peer sr-only">
                        <div class="w-5 h-5 rounded-md border-2 border-gray-300 bg-white
                                    peer-checked:bg-gray-900 peer-checked:border-gray-900
                                    transition-all duration-150">
                        </div>
                        <svg class="absolute top-0.5 left-0.5 w-4 h-4 text-white pointer-events-none
                                   {{ old('is_utama', $berita->is_utama) ? '' : 'hidden' }} check-icon"
                            fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="M5 13l4 4L19 7"/>
                        </svg>
                    </div>
                    <div>
                        <p class="text-sm font-semibold text-gray-800">Jadikan Berita Utama</p>
                        <p class="text-xs text-gray-500 mt-0.5">Berita ini akan ditampilkan sebagai berita unggulan di halaman utama website.</p>
                    </div>
                </label>
            </div>

        </div>

        {{-- Form Footer --}}
        <div class="px-6 py-4 bg-gray-50 border-t border-gray-200 flex flex-col sm:flex-row items-center justify-end gap-3">

            <a href="{{ route('admin.berita') }}"
                class="w-full sm:w-auto inline-flex items-center justify-center gap-2 text-sm font-medium text-gray-600
                       border border-gray-300 bg-white hover:bg-gray-100 hover:text-gray-800
                       px-5 py-2.5 rounded-xl transition-all duration-200">
                Batal
            </a>

            <button
                type="submit"
                class="w-full sm:w-auto inline-flex items-center justify-center gap-2 text-sm font-semibold text-white
                       bg-gray-900 hover:bg-gray-700 px-6 py-2.5 rounded-xl transition-colors duration-200">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/>
                </svg>
                Simpan Perubahan
            </button>

        </div>

    </div>

</form>

{{-- JavaScript: Image Preview + Checkbox --}}
<script>
    function previewImage(input, containerId) {
        const container = document.getElementById(containerId);
        const img = document.getElementById(containerId + '-img');
        const nameEl = document.getElementById(containerId + '-name');
        const currentContainer = document.getElementById('current-image-container');

        if (input.files && input.files[0]) {
            const file = input.files[0];
            const reader = new FileReader();

            reader.onload = function (e) {
                img.src = e.target.result;
                const sizeKB = (file.size / 1024).toFixed(0);
                const sizeMB = (file.size / (1024 * 1024)).toFixed(2);
                nameEl.textContent = file.name + ' (' + (file.size > 1024 * 1024 ? sizeMB + ' MB' : sizeKB + ' KB') + ')';
                container.classList.remove('hidden');
                // Redup gambar lama saat ada gambar baru
                if (currentContainer) {
                    currentContainer.style.opacity = '0.4';
                }
            };

            reader.readAsDataURL(file);
        }
    }

    function removePreview(inputId, containerId) {
        const input = document.getElementById(inputId);
        const container = document.getElementById(containerId);
        const img = document.getElementById(containerId + '-img');
        const nameEl = document.getElementById(containerId + '-name');
        const currentContainer = document.getElementById('current-image-container');

        input.value = '';
        img.src = '';
        nameEl.textContent = '';
        container.classList.add('hidden');
        // Kembalikan gambar lama
        if (currentContainer) {
            currentContainer.style.opacity = '1';
        }
    }

    // Checkbox visual sync
    const checkbox = document.getElementById('is_utama');
    if (checkbox) {
        checkbox.addEventListener('change', function () {
            const icon = this.closest('label').querySelector('.check-icon');
            if (icon) {
                icon.classList.toggle('hidden', !this.checked);
            }
        });
    }
</script>

@endsection