@extends('layouts.admin')

@php
    use Illuminate\Support\Str;
@endphp

@section('content')

<div class="p-6">

    <div class="flex justify-between items-center mb-6">
        <h1 class="text-2xl font-bold">Data Galeri</h1>

        <a href="{{ route('admin.galeri.create') }}"
            class="bg-blue-600 text-white px-4 py-2 rounded-lg hover:bg-blue-700">
            + Tambah Galeri
        </a>
    </div>

    @if (session('success'))
        <div class="mb-4 rounded-lg bg-green-100 border border-green-400 text-green-700 px-4 py-3">
            {{ session('success') }}
        </div>
    @endif

    <div class="overflow-x-auto bg-white rounded-lg shadow">
        <table class="min-w-full">

        <thead class="bg-gray-100">
            <tr>
                <th class="px-4 py-3 text-left">No</th>
                <th class="px-4 py-3 text-left">Gambar</th>
                <th class="px-4 py-3 text-left">Judul</th>
                <th class="px-4 py-3 text-left">Deskripsi</th>
                <th class="px-4 py-3 text-left">Tanggal</th>
                <th class="px-4 py-3 text-center">Aksi</th>
            </tr>
        </thead>

            <tbody>

                @forelse($galeris as $galeri)

                    <tr class="border-b">

                        <td class="px-4 py-3">
                            {{ $loop->iteration }}
                        </td>

                        <td class="px-4 py-3">
                            @if($galeri->gambar)
                                <img src="{{ asset('assets/images/' . $galeri->gambar) }}"
                                    alt="{{ $galeri->judul }}"
                                    class="w-20 h-14 object-cover rounded">
                            @else
                                <span class="text-gray-500 text-sm">
                                    Belum ada gambar
                                </span>
                            @endif
                        </td>

                        <td class="px-4 py-3">
                            {{ $galeri->judul ?? '-' }}
                        </td>

                        <td class="px-4 py-3">
                            {{ $galeri->deskripsi ? Str::limit($galeri->deskripsi, 50) : '-' }}
                        </td>

                        <td class="px-4 py-3">
                            {{ $galeri->created_at->format('d M Y') }}
                        </td>

                        <td class="px-4 py-3 text-center">

                            <div class="flex justify-center gap-2">

                                <a href="{{ route('admin.galeri.edit', $galeri) }}"
                                    class="bg-yellow-500 text-white px-3 py-1 rounded">
                                    Edit
                                </a>

                                <form action="{{ route('admin.galeri.destroy', $galeri) }}"
                                    method="POST">

                                    @csrf
                                    @method('DELETE')

                                    <button
                                        type="submit"
                                        class="bg-red-600 text-white px-3 py-1 rounded"
                                        onclick="return confirm('Yakin ingin menghapus galeri ini?')">

                                        Hapus

                                    </button>

                                </form>

                            </div>

                        </td>

                    </tr>

                @empty

                    <tr>

                        <td colspan="6" class="text-center py-5">
                            Belum ada data galeri.
                        </td>

                    </tr>

                @endforelse

            </tbody>

        </table>
    </div>

</div>

@endsection