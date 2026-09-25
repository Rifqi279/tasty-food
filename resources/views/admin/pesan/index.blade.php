@extends('layouts.admin')

@section('title', 'Daftar Pesan — Tasty Food CMS')
@section('page-title', 'Daftar Pesan')

@section('content')

{{-- Page Header --}}
<div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4 mb-6">
    <div>
        <h2 class="text-xl font-bold text-gray-900">Daftar Pesan</h2>
        <p class="text-sm text-gray-500 mt-0.5">Kelola semua pesan dan masukan yang dikirim oleh pengunjung website.</p>
    </div>
</div>

{{-- Alert Success --}}
@if (session('success'))
    <div class="mb-5 flex items-start gap-3 bg-white border border-green-200 rounded-xl px-4 py-3.5 shadow-sm">
        <div class="flex-shrink-0 w-5 h-5 rounded-full bg-green-100 flex items-center justify-center mt-0.5">
            <svg class="w-3 h-3 text-green-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M5 13l4 4L19 7"/>
            </svg>
        </div>
        <p class="text-sm text-gray-700 font-medium">{{ session('success') }}</p>
    </div>
@endif

{{-- Table Container --}}
<div class="bg-white rounded-2xl border border-gray-200 overflow-hidden">

    <div class="overflow-x-auto">
        <table class="w-full min-w-[640px]">

            {{-- Table Head --}}
            <thead>
                <tr class="border-b border-gray-200 bg-gray-50">
                    <th class="text-left text-xs font-semibold text-gray-500 uppercase tracking-wider px-5 py-3.5 w-12">
                        No
                    </th>
                    <th class="text-left text-xs font-semibold text-gray-500 uppercase tracking-wider px-5 py-3.5 w-48">
                        Nama
                    </th>
                    <th class="text-left text-xs font-semibold text-gray-500 uppercase tracking-wider px-5 py-3.5 w-56">
                        Email
                    </th>
                    <th class="text-left text-xs font-semibold text-gray-500 uppercase tracking-wider px-5 py-3.5">
                        Subjek
                    </th>
                    <th class="text-left text-xs font-semibold text-gray-500 uppercase tracking-wider px-5 py-3.5 w-36">
                        Tanggal
                    </th>
                    <th class="text-center text-xs font-semibold text-gray-500 uppercase tracking-wider px-5 py-3.5 w-36">
                        Aksi
                    </th>
                </tr>
            </thead>

            {{-- Table Body --}}
            <tbody class="divide-y divide-gray-100">

                @forelse($pesans as $pesan)

                    <tr class="hover:bg-gray-50/70 transition-colors duration-150 {{ $loop->even ? 'bg-gray-50/30' : 'bg-white' }}">

                        {{-- No --}}
                        <td class="px-5 py-4 relative">
                            {{-- Line aksen di tepi kiri untuk pesan baru (sesuai tema Amber) --}}
                            @unless ($pesan->is_read)
                                <span class="absolute left-0 top-0 bottom-0 w-1 bg-amber-500 rounded-r"></span>
                            @endunless
                            <span class="text-sm text-gray-400 font-medium">
                                {{ $pesans->firstItem() + $loop->index }}
                            </span>
                        </td>

                        {{-- Nama --}}
                        <td class="px-5 py-4">
                            <div class="flex items-center gap-2.5">
                                @unless ($pesan->is_read)
                                    <span class="w-2 h-2 rounded-full bg-amber-500 flex-shrink-0" title="Belum dibaca"></span>
                                @endunless
                                <p class="text-sm font-medium text-gray-800 line-clamp-2">
                                    {{ $pesan->nama }}
                                </p>
                            </div>
                        </td>

                        {{-- Email --}}
                        <td class="px-5 py-4">
                            <span class="text-sm text-gray-500 line-clamp-1">
                                {{ $pesan->email }}
                            </span>
                        </td>

                        {{-- Subjek --}}
                        <td class="px-5 py-4">
                            <div class="flex items-center gap-2">
                                    <p class="text-sm font-medium text-gray-800 line-clamp-1">
                                    {{ $pesan->subjek }}
                                </p>
                                @unless ($pesan->is_read)
                                    <span class="inline-flex items-center text-[10px] font-semibold text-amber-700 bg-amber-100 px-2 py-0.5 rounded-md border border-amber-200/60">
                                        Baru
                                    </span>
                                @endunless
                            </div>
                        </td>

                        {{-- Tanggal --}}
                        <td class="px-5 py-4">
                            <span class="text-sm text-gray-500">
                                {{ $pesan->created_at->format('d M Y') }}
                            </span>
                        </td>

                        {{-- Aksi --}}
                        <td class="px-5 py-4">
                            <div class="flex items-center justify-center gap-2">

                                {{-- Detail Button --}}
                                <a href="{{ route('admin.pesan.show', $pesan) }}"
                                     class="inline-flex items-center gap-1.5 text-xs font-semibold text-amber-700
                                         border border-amber-300 bg-amber-50 hover:bg-amber-100
                                         px-3 py-1.5 rounded-lg transition-colors duration-150">
                                    <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                            d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/>
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                            d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/>
                                    </svg>
                                    Detail
                                </a>

                                {{-- Delete Button --}}
                                <form action="{{ route('admin.pesan.destroy', $pesan) }}" method="POST">
                                    @csrf
                                    @method('DELETE')
                                    <button
                                        type="submit"
                                        onclick="return confirm('Yakin ingin menghapus pesan ini?')"
                                        class="inline-flex items-center gap-1.5 text-xs font-semibold text-red-600
                                               border border-red-200 bg-red-50 hover:bg-red-100
                                               px-3 py-1.5 rounded-lg transition-colors duration-150">
                                        <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/>
                                        </svg>
                                        Hapus
                                    </button>
                                </form>

                            </div>
                        </td>

                    </tr>

                @empty

                    <tr>
                        <td colspan="6" class="px-5 py-16 text-center">
                            <div class="flex flex-col items-center gap-3">
                                <div class="w-14 h-14 rounded-2xl bg-gray-100 flex items-center justify-center">
                                    <svg class="w-7 h-7 text-gray-300" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                            d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/>
                                    </svg>
                                </div>
                                <div>
                                    <p class="text-sm font-semibold text-gray-700">Belum ada pesan</p>
                                    <p class="text-xs text-gray-400 mt-0.5">Pesan yang dikirim melalui form kontak akan muncul di sini.</p>
                                </div>
                            </div>
                        </td>
                    </tr>

                @endforelse

            </tbody>

        </table>
    </div>

    @if ($pesans->hasPages())
        <div class="px-5 py-4 border-t border-gray-200">
            {{ $pesans->links('vendor.pagination.tasty') }}
        </div>
    @endif

</div>

@endsection