@extends('layouts.admin')

@php
    use Illuminate\Support\Str;
@endphp

@section('title', 'Data Menu — Tasty Food CMS')
@section('page-title', 'Data Menu')

@section('content')

{{-- Page Header --}}
<div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4 mb-6">

    <div>
        <h2 class="text-xl font-bold text-gray-900">Data Menu</h2>
        <p class="text-sm text-gray-500 mt-0.5">Kelola semua daftar menu makanan dan minuman website.</p>
    </div>

    <a href="{{ route('admin.menu.create') }}"
        class="inline-flex items-center gap-2 bg-gray-900 text-white text-sm font-medium
               px-4 py-2.5 rounded-xl hover:bg-gray-700 transition-colors duration-200 whitespace-nowrap self-start sm:self-auto">
        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/>
        </svg>
        Tambah Menu
    </a>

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
                    <th class="text-left text-xs font-semibold text-gray-500 uppercase tracking-wider px-5 py-3.5 w-24">
                        Gambar
                    </th>
                    <th class="text-left text-xs font-semibold text-gray-500 uppercase tracking-wider px-5 py-3.5">
                        Nama Menu
                    </th>
                    <th class="text-left text-xs font-semibold text-gray-500 uppercase tracking-wider px-5 py-3.5">
                        Deskripsi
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

                @forelse($menus as $menu)

                    <tr class="hover:bg-gray-50/70 transition-colors duration-150 {{ $loop->even ? 'bg-gray-50/30' : 'bg-white' }}">

                        {{-- No --}}
                        <td class="px-5 py-4">
                            <span class="text-sm text-gray-400 font-medium">
                                {{ $menus->firstItem() ? $menus->firstItem() + $loop->index : $loop->iteration }}
                            </span>
                        </td>

                        {{-- Gambar --}}
                        <td class="px-5 py-4">
                            @if($menu->gambar)
                                <img src="{{ asset('assets/images/' . $menu->gambar) }}"
                                     alt="{{ $menu->nama }}"
                                     class="w-20 h-13 object-cover rounded-lg border border-gray-200">
                            @else
                                <div class="w-20 h-13 rounded-lg bg-gray-100 border border-gray-200 flex items-center justify-center">
                                    <svg class="w-5 h-5 text-gray-300" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                            d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"/>
                                    </svg>
                                </div>
                            @endif
                        </td>

                        {{-- Nama --}}
                        <td class="px-5 py-4">
                            <p class="text-sm font-medium text-gray-800 line-clamp-2">{{ $menu->nama ?? '-' }}</p>
                        </td>

                        {{-- Deskripsi --}}
                        <td class="px-5 py-4">
                            <p class="text-sm text-gray-500 line-clamp-2">
                                {{ $menu->deskripsi ? Str::limit($menu->deskripsi, 50) : '-' }}
                            </p>
                        </td>

                        {{-- Tanggal --}}
                        <td class="px-5 py-4">
                            <span class="text-sm text-gray-500">{{ $menu->created_at ? $menu->created_at->format('d M Y') : '-' }}</span>
                        </td>

                        {{-- Aksi --}}
                        <td class="px-5 py-4">
                            <div class="flex items-center justify-center gap-2">

                                <a href="{{ route('admin.menu.edit', $menu) }}"
                                    class="inline-flex items-center gap-1.5 text-xs font-semibold text-amber-700
                                           border border-amber-300 bg-amber-50 hover:bg-amber-100
                                           px-3 py-1.5 rounded-lg transition-colors duration-150">
                                    <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                            d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/>
                                    </svg>
                                    Edit
                                </a>

                                <form action="{{ route('admin.menu.destroy', $menu) }}" method="POST">
                                    @csrf
                                    @method('DELETE')
                                    <button
                                        type="submit"
                                        onclick="return confirm('Yakin ingin menghapus menu ini?')"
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
                                            d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253"/>
                                    </svg>
                                </div>
                                <div>
                                    <p class="text-sm font-semibold text-gray-700">Belum ada data menu</p>
                                    <p class="text-xs text-gray-400 mt-0.5">Mulai tambahkan menu makanan atau minuman pertama Anda.</p>
                                </div>
                                <a href="{{ route('admin.menu.create') }}"
                                    class="mt-1 inline-flex items-center gap-1.5 bg-gray-900 text-white text-xs font-medium
                                           px-4 py-2 rounded-lg hover:bg-gray-700 transition-colors duration-150">
                                    <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/>
                                    </svg>
                                    Tambah Menu
                                </a>
                            </div>
                        </td>
                    </tr>

                @endforelse

            </tbody>

        </table>
    </div>

    {{-- Pagination Links --}}
    @if($menus->hasPages())
        <div class="px-5 py-4 border-t border-gray-200">
            {{ $menus->links('vendor.pagination.tasty') }}
        </div>
    @endif

</div>

@endsection