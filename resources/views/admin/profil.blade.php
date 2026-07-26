@extends('layouts.admin')
@section('title', 'Profil Perusahaan')
@section('page-title', 'Profil Perusahaan')
@section('content')

<div>

    <h1 class="text-3xl font-bold">
        Profil Perusahaan
    </h1>

    <p class="text-gray-500 mt-2">
        Kelola informasi perusahaan yang ditampilkan pada website.
    </p>

    <form action="{{ route('admin.profil.update') }}" method="POST" enctype="multipart/form-data" class="space-y-6 mt-8">

        @csrf
        @method('PUT')
        
        {{-- Informasi Perusahaan --}}
        <div class="bg-white rounded-xl shadow-md p-6">

            <h2 class="text-xl font-semibold mb-6">
                Informasi Perusahaan
            </h2>

            <div>
                <label class="block text-sm font-medium text-gray-700 mb-2" for="nama_perusahaan">
                    Nama Perusahaan
                </label>

                <input
                    type="text"
                    name="nama_perusahaan"
                    value="{{ old('nama_perusahaan', $profil->nama_perusahaan) }}"
                    class="w-full border-gray-300 rounded-md shadow-sm focus:ring-yellow-500"
                >
            </div>

        </div>

        {{-- Hero --}}
        <div class="bg-white rounded-xl shadow-md p-6">

            <h2 class="text-xl font-semibold mb-6">
                Hero
            </h2>

            <div>
                <label class="block text-sm font-medium text-gray-700 mb-2" for="hero">
                    Judul Hero
                </label>

                <input
                    type="text"
                    name="hero_title"
                    value="{{ old('hero_title', $profil->hero_title) }}"
                    class="w-full border-gray-300 rounded-md shadow-sm focus:ring-yellow-500"
                >
            </div>

            <div class="mt-4">
                <label class="block text-sm font-medium text-gray-700 mb-2">
                    Subtitle Hero
                </label>

                <textarea
                    name="hero_subtitle"
                    rows="3"
                    class="w-full border-gray-300 rounded-md shadow-sm focus:ring-yellow-500"
                >{{ old('hero_subtitle', $profil->hero_subtitle) }}</textarea>
            </div>
            
            <div class="mt-4">
                <label class="block text-sm font-medium text-gray-700 mb-2" for="hero_image">
                    Gambar Hero
                </label>

                @if ($profil->hero_image)
                    <img src="{{ asset('assets/images/' . $profil->hero_image) }}?t={{ time() }}" alt="Gambar Hero"
                        class="w-64 h-auto mb-4"
                    >
                @endif

                <input
                    id="hero_image"
                    type="file"
                    name="hero_image"
                    accept="image/*"
                    class="w-full border-gray-300 rounded-md shadow-sm focus:ring-yellow-500"
                >
            </div>

            <div class="mt-6">
                <label class="block text-sm font-medium text-gray-700 mb-2" for="banner_image">
                    Banner
                </label>

                @if($profil->banner_image)
                    <img
                        src="{{ asset('assets/images/' . $profil->banner_image) }}?t={{ time() }}" alt="Banner"
                        class="w-48 rounded-lg mb-3"
                    >
                @endif

                <input
                    id="banner_image"
                    type="file"
                    name="banner_image"
                    accept="image/*"
                    class="w-full border-gray-300 rounded-md"
                >
            </div>
        </div>

        {{-- Tentang --}}
        <div class="bg-white rounded-xl shadow-md p-6">

            <h2 class="text-xl font-semibold mb-6">
                Tentang
            </h2>

            <div class="space-y-6">

                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2" for="tentang_singkat">
                        Tentang Singkat
                    </label>

                    <textarea
                        id="tentang_singkat"
                        name="tentang_singkat"
                        rows="3"
                        class="w-full border-gray-300 rounded-md shadow-sm focus:ring-yellow-500"
                    >{{ old('tentang_singkat', $profil->tentang_singkat) }}</textarea>
                </div>

                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2" for="tentang_lengkap">
                        Tentang Lengkap
                    </label>

                    <textarea
                        id="tentang_lengkap"
                        name="tentang_lengkap"
                        rows="6"
                        class="w-full border-gray-300 rounded-md shadow-sm focus:ring-yellow-500"
                    >{{ old('tentang_lengkap', $profil->tentang_lengkap) }}</textarea>
                </div>

                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2" for="visi">
                        Visi
                    </label>

                    <textarea
                        id="visi"
                        name="visi"
                        rows="4"
                        class="w-full border-gray-300 rounded-md shadow-sm focus:ring-yellow-500"
                    >{{ old('visi', $profil->visi) }}</textarea>
                </div>

                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2" for="misi">
                        Misi
                    </label>

                    <textarea
                        id="misi"
                        name="misi"
                        rows="5"
                        class="w-full border-gray-300 rounded-md shadow-sm focus:ring-yellow-500"
                    >{{ old('misi', $profil->misi) }}</textarea>
                </div>

            </div>

        </div>

        {{-- Kontak --}}
        <div class="bg-white rounded-xl shadow-md p-6">

            <h2 class="text-xl font-semibold mb-6">
                Kontak
            </h2>

            <div class="space-y-6">

                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2" for="alamat">
                        Alamat
                    </label>

                    <textarea
                        id="alamat"
                        name="alamat"
                        rows="3"
                        class="w-full border-gray-300 rounded-md shadow-sm focus:ring-yellow-500"
                    >{{ old('alamat', $profil->alamat) }}</textarea>
                </div>

                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2" for="telepon">
                        Nomor Telepon
                    </label>

                    <input
                        id="telepon"
                        type="text"
                        name="telepon"
                        value="{{ old('telepon', $profil->telepon) }}"
                        class="w-full border-gray-300 rounded-md shadow-sm focus:ring-yellow-500"
                    >
                </div>

                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2" for="email">
                        Email
                    </label>

                    <input
                        id="email"
                        type="email"
                        name="email"
                        value="{{ old('email', $profil->email) }}"
                        class="w-full border-gray-300 rounded-md shadow-sm focus:ring-yellow-500"
                    >
                </div>

                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2" for="google_maps_url">
                        Google Maps URL
                    </label>

                    <input
                        id="google_maps_url"
                        type="url"
                        name="google_maps_url"
                        value="{{ old('google_maps_url', $profil->google_maps_url) }}"
                        class="w-full border-gray-300 rounded-md shadow-sm focus:ring-yellow-500"
                    >
                </div>
            </div>
        </div>

        {{-- Footer --}}
        <div class="bg-white rounded-xl shadow-md p-6">

            <h2 class="text-xl font-semibold mb-6">
                Footer
            </h2>

            <div class="space-y-6">

                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2" for="footer_description">
                        Deskripsi Footer
                    </label>

                    <textarea
                        id="footer_description"
                        name="footer_description"
                        rows="3"
                        class="w-full border-gray-300 rounded-md shadow-sm focus:ring-yellow-500"
                    >{{ old('footer_description', $profil->footer_description) }}</textarea>
                </div>
            </div>
        </div>

        {{-- Media Sosial --}}
        <div class="bg-white rounded-xl shadow-md p-6">

            <h2 class="text-xl font-semibold mb-6">
                Media Sosial
            </h2>

            <div class="space-y-6">
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2" for="facebook_url">
                        Facebook URL
                    </label>

                    <input
                        id="facebook_url"
                        type="url"
                        name="facebook_url"
                        value="{{ old('facebook_url', $profil->facebook_url) }}"
                        class="w-full border-gray-300 rounded-md shadow-sm focus:ring-yellow-500"
                    >
                </div>

                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2" for="twitter_url">
                        Twitter URL
                    </label>

                    <input
                        id="twitter_url"
                        type="url"
                        name="twitter_url"
                        value="{{ old('twitter_url', $profil->twitter_url) }}"
                        class="w-full border-gray-300 rounded-md shadow-sm focus:ring-yellow-500"
                    >
                </div>
            </div>
        </div>

        {{-- Tombol --}}
        <div class="flex justify-start">

            <button
                type="submit"
                class="bg-yellow-500 hover:bg-yellow-600 text-white font-semibold px-6 py-3 rounded-lg transition"
            >
                Simpan Perubahan
            </button>

        </div>

    </form>

</div>

@endsection