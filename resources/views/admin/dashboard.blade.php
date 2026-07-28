@extends('layouts.admin')

@section('title', 'Dashboard — Tasty Food CMS')
@section('page-title', 'Dashboard')

@section('content')

{{-- Welcome Header --}}
<div class="mb-8">
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3">
        <div>
            <h2 class="text-2xl font-bold text-gray-900">Selamat datang kembali 👋</h2>
            <p class="text-gray-500 mt-1 text-sm">
                Berikut ringkasan konten website <span class="font-medium text-gray-700">Tasty Food</span>.
            </p>
        </div>
        <div class="flex-shrink-0">
            <span class="inline-flex items-center gap-2 text-xs font-medium text-gray-500 bg-white border border-gray-200 rounded-xl px-4 py-2.5">
                <svg class="w-3.5 h-3.5 text-amber-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                        d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/>
                </svg>
                {{ now()->translatedFormat('l, d F Y') }}
            </span>
        </div>
    </div>
</div>

{{-- Stat Cards --}}
<div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-6 mb-8">

    {{-- Card: Total Berita --}}
    <div class="bg-white rounded-2xl border border-gray-200 p-6 hover:shadow-md hover:-translate-y-0.5 transition-all duration-200">
        <div class="flex items-start justify-between">
            <div class="flex-1 min-w-0">
                <p class="text-xs font-semibold text-gray-400 uppercase tracking-widest">Total Berita</p>
                <p class="text-4xl font-bold text-gray-900 mt-3 leading-none">{{ $totalBerita }}</p>
                <p class="text-xs text-gray-400 mt-2">Artikel dipublikasikan</p>
            </div>
            <div class="flex-shrink-0 w-11 h-11 rounded-xl bg-amber-50 flex items-center justify-center ml-4">
                <svg class="w-5 h-5 text-amber-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                        d="M19 20H5a2 2 0 01-2-2V6a2 2 0 012-2h10a2 2 0 012 2v1m2 13a2 2 0 01-2-2V7m2 13a2 2 0 002-2V9a2 2 0 00-2-2h-2m-4-3H9M7 16h6M7 8h6v4H7V8z"/>
                </svg>
            </div>
        </div>
        <div class="mt-5 pt-4 border-t border-gray-100">
            <a href="{{ route('admin.berita') }}"
                class="inline-flex items-center gap-1.5 text-xs font-semibold text-gray-600 hover:text-gray-900 transition-colors duration-150">
                Kelola Berita
                <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/>
                </svg>
            </a>
        </div>
    </div>

    {{-- Card: Total Galeri --}}
    <div class="bg-white rounded-2xl border border-gray-200 p-6 hover:shadow-md hover:-translate-y-0.5 transition-all duration-200">
        <div class="flex items-start justify-between">
            <div class="flex-1 min-w-0">
                <p class="text-xs font-semibold text-gray-400 uppercase tracking-widest">Total Galeri</p>
                <p class="text-4xl font-bold text-gray-900 mt-3 leading-none">{{ $totalGaleri }}</p>
                <p class="text-xs text-gray-400 mt-2">Foto & media</p>
            </div>
            <div class="flex-shrink-0 w-11 h-11 rounded-xl bg-amber-50 flex items-center justify-center ml-4">
                <svg class="w-5 h-5 text-amber-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                        d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"/>
                </svg>
            </div>
        </div>
        <div class="mt-5 pt-4 border-t border-gray-100">
            <a href="{{ route('admin.galeri') }}"
                class="inline-flex items-center gap-1.5 text-xs font-semibold text-gray-600 hover:text-gray-900 transition-colors duration-150">
                Kelola Galeri
                <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/>
                </svg>
            </a>
        </div>
    </div>

    {{-- Card: Total Menu --}}
    <div class="bg-white rounded-2xl border border-gray-200 p-6 hover:shadow-md hover:-translate-y-0.5 transition-all duration-200">
        <div class="flex items-start justify-between">
            <div class="flex-1 min-w-0">
                <p class="text-xs font-semibold text-gray-400 uppercase tracking-widest">Total Menu</p>
                <p class="text-4xl font-bold text-gray-900 mt-3 leading-none">{{ $totalMenu }}</p>
                <p class="text-xs text-gray-400 mt-2">Item menu makanan</p>
            </div>
            <div class="flex-shrink-0 w-11 h-11 rounded-xl bg-amber-50 flex items-center justify-center ml-4">
                <svg class="w-5 h-5 text-amber-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                        d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"/>
                </svg>
            </div>
        </div>
        <div class="mt-5 pt-4 border-t border-gray-100">
            <a href="{{ route('admin.menu') }}"
                class="inline-flex items-center gap-1.5 text-xs font-semibold text-gray-600 hover:text-gray-900 transition-colors duration-150">
                Kelola Menu
                <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/>
                </svg>
            </a>
        </div>
    </div>

</div>

{{-- Quick Actions --}}
<div class="bg-white rounded-2xl border border-gray-200 p-6 mb-8">

    <div class="flex items-center gap-2 mb-5">
        <h3 class="text-sm font-semibold text-gray-900">Aksi Cepat</h3>
        <span class="text-xs text-gray-400 font-normal">— tambah konten baru langsung dari sini</span>
    </div>

    <div class="grid grid-cols-2 sm:grid-cols-3 lg:grid-cols-5 gap-3">

        <a href="{{ route('admin.berita.create') }}"
            class="group flex flex-col items-center gap-2.5 p-4 rounded-xl border border-gray-200
                   hover:border-amber-300 hover:bg-amber-50 transition-all duration-200">
            <div class="w-9 h-9 rounded-lg bg-gray-100 group-hover:bg-amber-100 flex items-center justify-center transition-colors duration-200">
                <svg class="w-4.5 h-4.5 text-gray-500 group-hover:text-amber-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/>
                </svg>
            </div>
            <span class="text-xs font-medium text-gray-600 group-hover:text-amber-700 text-center leading-tight">Berita Baru</span>
        </a>

        <a href="{{ route('admin.galeri.create') }}"
            class="group flex flex-col items-center gap-2.5 p-4 rounded-xl border border-gray-200
                   hover:border-amber-300 hover:bg-amber-50 transition-all duration-200">
            <div class="w-9 h-9 rounded-lg bg-gray-100 group-hover:bg-amber-100 flex items-center justify-center transition-colors duration-200">
                <svg class="w-4.5 h-4.5 text-gray-500 group-hover:text-amber-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/>
                </svg>
            </div>
            <span class="text-xs font-medium text-gray-600 group-hover:text-amber-700 text-center leading-tight">Galeri Baru</span>
        </a>

        <a href="{{ route('admin.menu.create') }}"
            class="group flex flex-col items-center gap-2.5 p-4 rounded-xl border border-gray-200
                   hover:border-amber-300 hover:bg-amber-50 transition-all duration-200">
            <div class="w-9 h-9 rounded-lg bg-gray-100 group-hover:bg-amber-100 flex items-center justify-center transition-colors duration-200">
                <svg class="w-4.5 h-4.5 text-gray-500 group-hover:text-amber-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/>
                </svg>
            </div>
            <span class="text-xs font-medium text-gray-600 group-hover:text-amber-700 text-center leading-tight">Menu Baru</span>
        </a>

        <a href="{{ route('admin.profil') }}"
            class="group flex flex-col items-center gap-2.5 p-4 rounded-xl border border-gray-200
                   hover:border-amber-300 hover:bg-amber-50 transition-all duration-200">
            <div class="w-9 h-9 rounded-lg bg-gray-100 group-hover:bg-amber-100 flex items-center justify-center transition-colors duration-200">
                <svg class="w-4.5 h-4.5 text-gray-500 group-hover:text-amber-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                        d="M10.325 4.317c.426-1.756 2.924-1.756 3.35 0a1.724 1.724 0 002.573 1.066c1.543-.94 3.31.826 2.37 2.37a1.724 1.724 0 001.065 2.572c1.756.426 1.756 2.924 0 3.35a1.724 1.724 0 00-1.066 2.573c.94 1.543-.826 3.31-2.37 2.37a1.724 1.724 0 00-2.572 1.065c-.426 1.756-2.924 1.756-3.35 0a1.724 1.724 0 00-2.573-1.066c-1.543.94-3.31-.826-2.37-2.37a1.724 1.724 0 00-1.065-2.572c-1.756-.426-1.756-2.924 0-3.35a1.724 1.724 0 001.066-2.573c-.94-1.543.826-3.31 2.37-2.37.996.608 2.296.07 2.572-1.065z"/>
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/>
                </svg>
            </div>
            <span class="text-xs font-medium text-gray-600 group-hover:text-amber-700 text-center leading-tight">Edit Profil</span>
        </a>

        <a href="{{ route('admin.pesan') }}"
            class="group flex flex-col items-center gap-2.5 p-4 rounded-xl border border-gray-200
                   hover:border-amber-300 hover:bg-amber-50 transition-all duration-200">
            <div class="w-9 h-9 rounded-lg bg-gray-100 group-hover:bg-amber-100 flex items-center justify-center transition-colors duration-200">
                <svg class="w-4.5 h-4.5 text-gray-500 group-hover:text-amber-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                        d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/>
                </svg>
            </div>
            <span class="text-xs font-medium text-gray-600 group-hover:text-amber-700 text-center leading-tight">Lihat Pesan</span>
        </a>

    </div>
</div>

{{-- Info Bar --}}
<div class="bg-gray-900 rounded-2xl p-5 flex flex-col sm:flex-row sm:items-center gap-4">
    <div class="flex-1">
        <p class="text-sm font-semibold text-white">Tasty Food &mdash; Company Profile CMS</p>
        <p class="text-xs text-gray-400 mt-0.5">Kelola seluruh konten website Anda dari panel ini. Perubahan langsung tampil di website.</p>
    </div>
    <a href="{{ url('/') }}" target="_blank"
        class="flex-shrink-0 inline-flex items-center gap-2 bg-white text-gray-900 text-xs font-semibold
               px-4 py-2.5 rounded-xl hover:bg-gray-100 transition-colors duration-200 whitespace-nowrap">
        <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                d="M10 6H6a2 2 0 00-2 2v10a2 2 0 002 2h10a2 2 0 002-2v-4M14 4h6m0 0v6m0-6L10 14"/>
        </svg>
        Lihat Website
    </a>
</div>

@endsection