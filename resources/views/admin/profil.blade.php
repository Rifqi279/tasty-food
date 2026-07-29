@extends('layouts.admin')

@section('title', 'Profil Perusahaan — Tasty Food CMS')
@section('page-title', 'Profil Perusahaan')

@section('content')

{{-- Page Header --}}
<div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4 mb-6">
    <div>
        <h2 class="text-xl font-bold text-gray-900">Profil Perusahaan</h2>
        <p class="text-sm text-gray-500 mt-0.5">Kelola informasi utama perusahaan yang ditampilkan pada seluruh halaman website.</p>
    </div>
</div>

{{-- Alert Error Validasi --}}
@if ($errors->any())
    <div class="mb-6 bg-red-50 border border-red-200 rounded-xl p-4 shadow-sm">
        <div class="flex items-center gap-2 mb-2">
            <svg class="w-5 h-5 text-red-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
            </svg>
            <h4 class="text-sm font-bold text-red-800">Gagal Memperbarui Profil!</h4>
        </div>
        <ul class="list-disc list-inside text-xs text-red-700 space-y-1">
            @foreach ($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    </div>
@endif

{{-- Alert Success --}}
@if (session('success'))
    <div class="mb-6 flex items-start gap-3 bg-white border border-green-200 rounded-xl px-4 py-3.5 shadow-sm">
        <div class="flex-shrink-0 w-5 h-5 rounded-full bg-green-100 flex items-center justify-center mt-0.5">
            <svg class="w-3 h-3 text-green-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M5 13l4 4L19 7"/>
            </svg>
        </div>
        <p class="text-sm text-gray-700 font-medium">{{ session('success') }}</p>
    </div>
@endif

<form action="{{ route('admin.profil.update') }}" method="POST" enctype="multipart/form-data" class="space-y-6">
    @csrf
    @method('PUT')

    {{-- Section 1: Informasi Perusahaan --}}
    <div class="bg-white rounded-2xl border border-gray-200 overflow-hidden">
        <div class="px-6 py-4 border-b border-gray-200 bg-gray-50/50">
            <h3 class="text-base font-bold text-gray-800">Informasi Perusahaan</h3>
            <p class="text-xs text-gray-500 mt-0.5">Identitas utama nama merek atau entitas.</p>
        </div>

        <div class="p-6">
            <div>
                <label for="nama_perusahaan" class="block text-xs font-semibold text-gray-500 uppercase tracking-wider mb-2">
                    Nama Perusahaan
                </label>
                <input
                    id="nama_perusahaan"
                    type="text"
                    name="nama_perusahaan"
                    value="{{ old('nama_perusahaan', $profil->nama_perusahaan) }}"
                    class="w-full px-4 py-2.5 text-sm text-gray-800 bg-gray-50 border border-gray-200 rounded-xl focus:bg-white focus:border-yellow-500 focus:ring-2 focus:ring-yellow-500/20 transition-all duration-150 outline-none"
                    placeholder="Masukkan nama perusahaan"
                >
            </div>
        </div>
    </div>

    {{-- Section 2: Hero & Banner --}}
    <div class="bg-white rounded-2xl border border-gray-200 overflow-hidden">
        <div class="px-6 py-4 border-b border-gray-200 bg-gray-50/50">
            <h3 class="text-base font-bold text-gray-800">Tampilan Hero & Banner</h3>
            <p class="text-xs text-gray-500 mt-0.5">Pengaturan teks dan gambar spanduk utama halaman depan.</p>
        </div>

        <div class="p-6 space-y-6">
            {{-- Judul Hero --}}
            <div>
                <label for="hero_title" class="block text-xs font-semibold text-gray-500 uppercase tracking-wider mb-2">
                    Judul Hero
                </label>
                <input
                    id="hero_title"
                    type="text"
                    name="hero_title"
                    value="{{ old('hero_title', $profil->hero_title) }}"
                    class="w-full px-4 py-2.5 text-sm text-gray-800 bg-gray-50 border border-gray-200 rounded-xl focus:bg-white focus:border-yellow-500 focus:ring-2 focus:ring-yellow-500/20 transition-all duration-150 outline-none"
                    placeholder="Judul utama hero section"
                >
            </div>

            {{-- Subtitle Hero --}}
            <div>
                <label for="hero_subtitle" class="block text-xs font-semibold text-gray-500 uppercase tracking-wider mb-2">
                    Subtitle Hero
                </label>
                <textarea
                    id="hero_subtitle"
                    name="hero_subtitle"
                    rows="3"
                    class="w-full px-4 py-2.5 text-sm text-gray-800 bg-gray-50 border border-gray-200 rounded-xl focus:bg-white focus:border-yellow-500 focus:ring-2 focus:ring-yellow-500/20 transition-all duration-150 outline-none leading-relaxed"
                    placeholder="Penjelasan singkat di bawah judul hero"
                >{{ old('hero_subtitle', $profil->hero_subtitle) }}</textarea>
            </div>

            {{-- Gambar Hero --}}
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6 pt-2">
                <div>
                    <label for="hero_image" class="block text-xs font-semibold text-gray-500 uppercase tracking-wider mb-2">
                        Gambar Hero
                    </label>

                    @if ($profil->hero_image)
                        <div class="mb-3 relative group w-fit">
                            <img src="{{ asset('assets/images/' . $profil->hero_image) }}?t={{ time() }}" alt="Gambar Hero"
                                class="w-48 h-32 object-cover rounded-xl border border-gray-200 shadow-sm">
                            <span class="text-[10px] text-gray-400 mt-1 block">Preview saat ini</span>
                        </div>
                    @endif

                    <input
                        id="hero_image"
                        type="file"
                        name="hero_image"
                        accept="image/*"
                        class="block w-full text-xs text-gray-500 file:mr-4 file:py-2 file:px-4 file:rounded-xl file:border-0 file:text-xs file:font-semibold file:bg-yellow-50 file:text-yellow-700 hover:file:bg-yellow-100 cursor-pointer border border-gray-200 rounded-xl bg-gray-50"
                    >
                </div>

                {{-- Banner --}}
                <div>
                    <label for="banner_image" class="block text-xs font-semibold text-gray-500 uppercase tracking-wider mb-2">
                        Gambar Banner Page
                    </label>

                    @if($profil->banner_image)
                        <div class="mb-3 relative group w-fit">
                            <img src="{{ asset('assets/images/' . $profil->banner_image) }}?t={{ time() }}" alt="Banner"
                                class="w-48 h-32 object-cover rounded-xl border border-gray-200 shadow-sm">
                            <span class="text-[10px] text-gray-400 mt-1 block">Preview saat ini</span>
                        </div>
                    @endif

                    <input
                        id="banner_image"
                        type="file"
                        name="banner_image"
                        accept="image/*"
                        class="block w-full text-xs text-gray-500 file:mr-4 file:py-2 file:px-4 file:rounded-xl file:border-0 file:text-xs file:font-semibold file:bg-yellow-50 file:text-yellow-700 hover:file:bg-yellow-100 cursor-pointer border border-gray-200 rounded-xl bg-gray-50"
                    >
                </div>
            </div>
        </div>
    </div>

    {{-- Section 3: Tentang & Visi Misi --}}
    <div class="bg-white rounded-2xl border border-gray-200 overflow-hidden">
        <div class="px-6 py-4 border-b border-gray-200 bg-gray-50/50">
            <h3 class="text-base font-bold text-gray-800">Tentang & Visi Misi</h3>
            <p class="text-xs text-gray-500 mt-0.5">Penjelasan narasi profil, visi, dan misi perusahaan.</p>
        </div>

        <div class="p-6 space-y-6">
            {{-- Tentang Singkat --}}
            <div>
                <label for="tentang_singkat" class="block text-xs font-semibold text-gray-500 uppercase tracking-wider mb-2">
                    Tentang Singkat (Ringkasan)
                </label>
                <textarea
                    id="tentang_singkat"
                    name="tentang_singkat"
                    rows="3"
                    class="w-full px-4 py-2.5 text-sm text-gray-800 bg-gray-50 border border-gray-200 rounded-xl focus:bg-white focus:border-yellow-500 focus:ring-2 focus:ring-yellow-500/20 transition-all duration-150 outline-none leading-relaxed"
                >{{ old('tentang_singkat', $profil->tentang_singkat) }}</textarea>
            </div>

            {{-- Tentang Lengkap --}}
            <div>
                <label for="tentang_lengkap" class="block text-xs font-semibold text-gray-500 uppercase tracking-wider mb-2">
                    Tentang Lengkap
                </label>
                <textarea
                    id="tentang_lengkap"
                    name="tentang_lengkap"
                    rows="5"
                    class="w-full px-4 py-2.5 text-sm text-gray-800 bg-gray-50 border border-gray-200 rounded-xl focus:bg-white focus:border-yellow-500 focus:ring-2 focus:ring-yellow-500/20 transition-all duration-150 outline-none leading-relaxed"
                >{{ old('tentang_lengkap', $profil->tentang_lengkap) }}</textarea>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                {{-- Visi --}}
                <div>
                    <label for="visi" class="block text-xs font-semibold text-gray-500 uppercase tracking-wider mb-2">
                        Visi Perusahaan
                    </label>
                    <textarea
                        id="visi"
                        name="visi"
                        rows="4"
                        class="w-full px-4 py-2.5 text-sm text-gray-800 bg-gray-50 border border-gray-200 rounded-xl focus:bg-white focus:border-yellow-500 focus:ring-2 focus:ring-yellow-500/20 transition-all duration-150 outline-none leading-relaxed"
                    >{{ old('visi', $profil->visi) }}</textarea>
                </div>

                {{-- Misi --}}
                <div>
                    <label for="misi" class="block text-xs font-semibold text-gray-500 uppercase tracking-wider mb-2">
                        Misi Perusahaan
                    </label>
                    <textarea
                        id="misi"
                        name="misi"
                        rows="4"
                        class="w-full px-4 py-2.5 text-sm text-gray-800 bg-gray-50 border border-gray-200 rounded-xl focus:bg-white focus:border-yellow-500 focus:ring-2 focus:ring-yellow-500/20 transition-all duration-150 outline-none leading-relaxed"
                    >{{ old('misi', $profil->misi) }}</textarea>
                </div>
            </div>
        </div>
    </div>

    {{-- Section 4: Informasi Kontak --}}
    <div class="bg-white rounded-2xl border border-gray-200 overflow-hidden">
        <div class="px-6 py-4 border-b border-gray-200 bg-gray-50/50">
            <h3 class="text-base font-bold text-gray-800">Informasi Kontak</h3>
            <p class="text-xs text-gray-500 mt-0.5">Detail alamat dan sarana komunikasi publik.</p>
        </div>

        <div class="p-6 space-y-6">
            {{-- Alamat --}}
            <div>
                <label for="alamat" class="block text-xs font-semibold text-gray-500 uppercase tracking-wider mb-2">
                    Alamat Lengkap
                </label>
                <textarea
                    id="alamat"
                    name="alamat"
                    rows="3"
                    class="w-full px-4 py-2.5 text-sm text-gray-800 bg-gray-50 border border-gray-200 rounded-xl focus:bg-white focus:border-yellow-500 focus:ring-2 focus:ring-yellow-500/20 transition-all duration-150 outline-none leading-relaxed"
                >{{ old('alamat', $profil->alamat) }}</textarea>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                {{-- Nomor Telepon --}}
                <div>
                    <label for="telepon" class="block text-xs font-semibold text-gray-500 uppercase tracking-wider mb-2">
                        Nomor Telepon
                    </label>
                    <input
                        id="telepon"
                        type="text"
                        name="telepon"
                        value="{{ old('telepon', $profil->telepon) }}"
                        class="w-full px-4 py-2.5 text-sm text-gray-800 bg-gray-50 border border-gray-200 rounded-xl focus:bg-white focus:border-yellow-500 focus:ring-2 focus:ring-yellow-500/20 transition-all duration-150 outline-none"
                    >
                </div>

                {{-- Email --}}
                <div>
                    <label for="email" class="block text-xs font-semibold text-gray-500 uppercase tracking-wider mb-2">
                        Email Perusahaan
                    </label>
                    <input
                        id="email"
                        type="email"
                        name="email"
                        value="{{ old('email', $profil->email) }}"
                        class="w-full px-4 py-2.5 text-sm text-gray-800 bg-gray-50 border border-gray-200 rounded-xl focus:bg-white focus:border-yellow-500 focus:ring-2 focus:ring-yellow-500/20 transition-all duration-150 outline-none"
                    >
                </div>
            </div>

            {{-- Google Maps URL --}}
            <div>
                <label for="google_maps_url" class="block text-xs font-semibold text-gray-500 uppercase tracking-wider mb-2">
                    URL Google Maps Embed / Link
                </label>
                <input
                    id="google_maps_url"
                    type="url"
                    name="google_maps_url"
                    value="{{ old('google_maps_url', $profil->google_maps_url) }}"
                    class="w-full px-4 py-2.5 text-sm text-gray-800 bg-gray-50 border border-gray-200 rounded-xl focus:bg-white focus:border-yellow-500 focus:ring-2 focus:ring-yellow-500/20 transition-all duration-150 outline-none"
                    placeholder="https://maps.google.com/..."
                >
            </div>
        </div>
    </div>

    {{-- Section 5: Footer & Media Sosial --}}
    <div class="bg-white rounded-2xl border border-gray-200 overflow-hidden">
        <div class="px-6 py-4 border-b border-gray-200 bg-gray-50/50">
            <h3 class="text-base font-bold text-gray-800">Footer & Media Sosial</h3>
            <p class="text-xs text-gray-500 mt-0.5">Pengaturan teks hak cipta/deskripsi bawah dan akun jejaring sosial.</p>
        </div>

        <div class="p-6 space-y-6">
            {{-- Deskripsi Footer --}}
            <div>
                <label for="footer_description" class="block text-xs font-semibold text-gray-500 uppercase tracking-wider mb-2">
                    Deskripsi Footer
                </label>
                <textarea
                    id="footer_description"
                    name="footer_description"
                    rows="3"
                    class="w-full px-4 py-2.5 text-sm text-gray-800 bg-gray-50 border border-gray-200 rounded-xl focus:bg-white focus:border-yellow-500 focus:ring-2 focus:ring-yellow-500/20 transition-all duration-150 outline-none leading-relaxed"
                >{{ old('footer_description', $profil->footer_description) }}</textarea>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                {{-- Facebook URL --}}
                <div>
                    <label for="facebook_url" class="block text-xs font-semibold text-gray-500 uppercase tracking-wider mb-2">
                        Facebook URL
                    </label>
                    <input
                        id="facebook_url"
                        type="url"
                        name="facebook_url"
                        value="{{ old('facebook_url', $profil->facebook_url) }}"
                        class="w-full px-4 py-2.5 text-sm text-gray-800 bg-gray-50 border border-gray-200 rounded-xl focus:bg-white focus:border-yellow-500 focus:ring-2 focus:ring-yellow-500/20 transition-all duration-150 outline-none"
                        placeholder="https://facebook.com/..."
                    >
                </div>

                {{-- Twitter URL --}}
                <div>
                    <label for="twitter_url" class="block text-xs font-semibold text-gray-500 uppercase tracking-wider mb-2">
                        Twitter URL
                    </label>
                    <input
                        id="twitter_url"
                        type="url"
                        name="twitter_url"
                        value="{{ old('twitter_url', $profil->twitter_url) }}"
                        class="w-full px-4 py-2.5 text-sm text-gray-800 bg-gray-50 border border-gray-200 rounded-xl focus:bg-white focus:border-yellow-500 focus:ring-2 focus:ring-yellow-500/20 transition-all duration-150 outline-none"
                        placeholder="https://twitter.com/..."
                    >
                </div>
            </div>
        </div>
    </div>

    {{-- Submit Action Bar --}}
    <div class="flex items-center justify-end pt-2">
        <button
            type="submit"
            class="inline-flex items-center gap-2 bg-yellow-500 hover:bg-yellow-600 text-white font-semibold text-sm px-6 py-3 rounded-xl shadow-sm transition-all duration-150 active:scale-[0.98]">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/>
            </svg>
            Simpan Perubahan
        </button>
    </div>

</form>

@endsection