@extends('layouts.admin')

@section('content')

<div class="p-6">

    <div class="flex justify-between items-center mb-6">
        <h1 class="text-2xl font-bold">
            Daftar Pesan
        </h1>
    </div>

    @if(session('success'))

        <div class="mb-4 rounded-lg bg-green-100 border border-green-400 text-green-700 p-4">

            {{ session('success') }}

        </div>

    @endif

    <div class="bg-white rounded-xl shadow overflow-hidden">

        <table class="w-full">

            <thead class="bg-gray-100">

                <tr>
                    <th class="px-4 py-3 text-left">No</th>
                    <th class="px-4 py-3 text-left">Nama</th>
                    <th class="px-4 py-3 text-left">Email</th>
                    <th class="px-4 py-3 text-left">Subjek</th>
                    <th class="px-4 py-3 text-left">Tanggal</th>
                    <th class="px-4 py-3 text-center">Aksi</th>
                </tr>

            </thead>

            <tbody>

                @forelse ($pesans as $pesan)

                <tr class="border-t">

                    <td class="px-4 py-3">
                        {{ $loop->iteration }}
                    </td>

                    <td class="px-4 py-3">
                        {{ $pesan->nama }}
                    </td>

                    <td class="px-4 py-3">
                        {{ $pesan->email }}
                    </td>

                    <td class="px-4 py-3">
                        {{ $pesan->subjek }}
                    </td>

                    <td class="px-4 py-3">
                        {{ $pesan->created_at->format('d M Y') }}
                    </td>

                    <td class="px-4 py-3">

                        <div class="flex justify-center gap-2">

                            <a href="{{ route('admin.pesan.show', $pesan) }}"
                            class="bg-blue-600 text-white px-3 py-1 rounded hover:bg-blue-700">

                                Detail

                            </a>

                            <form action="{{ route('admin.pesan.destroy', $pesan) }}"
                                method="POST">

                                @csrf
                                @method('DELETE')

                                <button
                                    type="submit"
                                    class="bg-red-600 text-white px-3 py-1 rounded hover:bg-red-700">

                                    Hapus

                                </button>

                            </form>

                        </div>

                    </td>

                </tr>

                @empty

                <tr>

                    <td colspan="6" class="text-center py-8 text-gray-500">

                        Belum ada pesan.

                    </td>

                </tr>

                @endforelse

            </tbody>

        </table>

    </div>

</div>

@endsection