@extends('layouts.admin')

@section('title', 'Detail Pesan — Tasty Food CMS')
@section('page-title', 'Detail Pesan')

@section('content')

{{-- Page Header --}}
<div class="flex items-center gap-4 mb-6">
    <a href="{{ route('admin.pesan') }}"
        class="flex-shrink-0 w-9 h-9 rounded-xl border border-gray-200 bg-white flex items-center justify-center
               text-gray-500 hover:text-gray-800 hover:border-gray-400 transition-all duration-200">
        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"/>
        </svg>
    </a>
    <div>
        <h2 class="text-xl font-bold text-gray-900">Detail Pesan</h2>
        <p class="text-sm text-gray-500 mt-0.5">Melihat informasi rinci isi pesan masukan pengunjung.</p>
    </div>
</div>

{{-- Detail Card --}}
<div class="bg-white rounded-2xl border border-gray-200 overflow-hidden">

    {{-- Body Content --}}
    <div class="p-6 space-y-6">

        {{-- Row: Nama & Email --}}
        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
            
            {{-- Nama --}}
            <div>
                <label class="block text-xs font-semibold text-gray-400 uppercase tracking-wider mb-2">
                    Nama Pengirim
                </label>
                <div class="w-full px-4 py-3 text-sm font-semibold text-gray-900 bg-gray-50 border border-gray-200 rounded-xl">
                    {{ $pesan->nama }}
                </div>
            </div>

            {{-- Email --}}
            <div>
                <label class="block text-xs font-semibold text-gray-400 uppercase tracking-wider mb-2">
                    Email
                </label>
                <div class="w-full px-4 py-3 text-sm font-medium text-gray-800 bg-gray-50 border border-gray-200 rounded-xl flex items-center gap-2">
                    <svg class="w-4 h-4 text-gray-400 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/>
                    </svg>
                    <span>{{ $pesan->email }}</span>
                </div>
            </div>

        </div>

        {{-- Row: Subjek & Tanggal --}}
        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">

            {{-- Subjek --}}
            <div>
                <label class="block text-xs font-semibold text-gray-400 uppercase tracking-wider mb-2">
                    Subjek
                </label>
                <div class="w-full px-4 py-3 text-sm font-medium text-gray-800 bg-gray-50 border border-gray-200 rounded-xl">
                    {{ $pesan->subjek }}
                </div>
            </div>

            {{-- Tanggal --}}
            <div>
                <label class="block text-xs font-semibold text-gray-400 uppercase tracking-wider mb-2">
                    Waktu Pengiriman
                </label>
                <div class="w-full px-4 py-3 text-sm text-gray-600 bg-gray-50 border border-gray-200 rounded-xl flex items-center gap-2">
                    <svg class="w-4 h-4 text-gray-400 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/>
                    </svg>
                    <span>{{ $pesan->created_at->format('d F Y — H:i') }} WIB</span>
                </div>
            </div>

        </div>

        {{-- Isi Pesan --}}
        <div>
            <label class="block text-xs font-semibold text-gray-400 uppercase tracking-wider mb-2">
                Isi Pesan
            </label>
            <div class="w-full px-4 py-3.5 text-sm text-gray-800 bg-gray-50 border border-gray-200 rounded-xl whitespace-pre-line leading-relaxed min-h-[140px]">
                {{ $pesan->pesan }}
            </div>
        </div>

    </div>

    {{-- Footer Actions --}}
    <div class="px-6 py-4 bg-gray-50 border-t border-gray-200 flex items-center justify-between">
        
        <a href="{{ route('admin.pesan') }}"
            class="inline-flex items-center gap-2 text-sm font-medium text-gray-600
                   border border-gray-300 bg-white hover:bg-gray-100 hover:text-gray-800
                   px-5 py-2.5 rounded-xl transition-all duration-200">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"/>
            </svg>
            Kembali ke Daftar Pesan
        </a>

        <form action="{{ route('admin.pesan.destroy', $pesan) }}" method="POST">
            @csrf
            @method('DELETE')
            <button
                type="submit"
                onclick="return confirm('Yakin ingin menghapus pesan ini?')"
                class="inline-flex items-center gap-1.5 text-sm font-semibold text-red-600
                       border border-red-200 bg-red-50 hover:bg-red-100
                       px-4 py-2.5 rounded-xl transition-colors duration-150">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                        d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/>
                </svg>
                Hapus Pesan
            </button>
        </form>

    </div>

</div>

@endsection