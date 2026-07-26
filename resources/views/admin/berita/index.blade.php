@extends('layouts.admin')

@section('content')

<div class="p-6">

    <div class="flex justify-between items-center mb-6">
        <h1 class="text-2xl font-bold">Data Berita</h1>

        <a href="{{ route('admin.berita.create') }}"
            class="bg-blue-600 text-white px-4 py-2 rounded-lg hover:bg-blue-700">
            + Tambah Berita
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
                <th class="px-4 py-3 text-left">Berita Utama</th>
                <th class="px-4 py-3 text-left">Tanggal</th>
                <th class="px-4 py-3 text-center">Aksi</th>
            </tr>
        </thead>

            <tbody>

                @forelse($beritas as $berita)

                    <tr class="border-b">

                        <td class="px-4 py-3">
                            {{ $loop->iteration }}
                        </td>

                        <td class="px-4 py-3">
                            @if($berita->gambar)
                                <img src="{{ asset('assets/images/' . $berita->gambar) }}"
                                    alt="{{ $berita->judul }}"
                                    class="w-20 h-14 object-cover rounded">
                            @else
                                <span class="text-gray-500 text-sm">
                                    Belum ada gambar
                                </span>
                            @endif
                        </td>

                        <td class="px-4 py-3">
                            {{ $berita->judul }}
                        </td>

                        <td class="px-4 py-3">
                            @if($berita->is_utama)
                                <span class="bg-green-100 text-green-700 px-2 py-1 rounded text-sm">
                                    Ya
                                </span>
                            @else
                                <span class="bg-gray-100 text-gray-700 px-2 py-1 rounded text-sm">
                                    Tidak
                                </span>
                            @endif
                        </td>

                        <td class="px-4 py-3">
                            {{ $berita->created_at->format('d M Y') }}
                        </td>

                        <td class="px-4 py-3 text-center">

                            <div class="flex justify-center gap-2">

                                <a href="{{ route('admin.berita.edit', $berita) }}"
                                    class="bg-yellow-500 text-white px-3 py-1 rounded">
                                    Edit
                                </a>

                                <form action="{{ route('admin.berita.destroy', $berita) }}"
                                    method="POST">

                                    @csrf
                                    @method('DELETE')

                                    <button
                                        type="submit"
                                        class="bg-red-600 text-white px-3 py-1 rounded"
                                        onclick="return confirm('Yakin ingin menghapus berita ini?')">

                                        Hapus

                                    </button>

                                </form>

                            </div>

                        </td>

                    </tr>

                @empty

                    <tr>

                        <td colspan="6" class="text-center py-5">
                            Belum ada data berita.
                        </td>

                    </tr>

                @endforelse

            </tbody>

        </table>
    </div>

</div>

@endsection