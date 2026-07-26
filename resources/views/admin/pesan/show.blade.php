@extends('layouts.admin')

@section('content')

<div class="p-6">
    <h1 class="text-2xl font-bold mb-6">
        Detail Pesan
    </h1>

    <div class="mb-5">
        <label class="block mb-2 font-medium">
            Nama
        </label>

        <div class="w-full border rounded-lg px-4 py-2 bg-gray-50">
            {{ $pesan->nama }}
        </div>
    </div>

    <div class="mb-5">
        <label class="block mb-2 font-medium">
            Email
        </label>

        <div class="w-full border rounded-lg px-4 py-2 bg-gray-50">
            {{ $pesan->email }}
        </div>
    </div>

    <div class="mb-5">
        <label class="block mb-2 font-medium">
            Subjek
        </label>

        <div class="w-full border rounded-lg px-4 py-2 bg-gray-50">
            {{ $pesan->subjek }}
        </div>
    </div>

    <div class="mb-5">
        <label class="block mb-2 font-medium">
            Tanggal
        </label>

        <div class="w-full border rounded-lg px-4 py-2 bg-gray-50">
            {{ $pesan->created_at->format('d F Y H:i') }}
        </div>
    </div>

    <div class="mb-6">
        <label class="block mb-2 font-medium">
            Isi Pesan
        </label>

        <div class="w-full border rounded-lg px-4 py-3 bg-gray-50 whitespace-pre-line">{{ $pesan->pesan }}</div>
    </div>

    <a href="{{ route('admin.pesan') }}"
        class="bg-gray-600 text-white px-5 py-2 rounded-lg hover:bg-gray-700">
        Kembali
    </a>

</div>

@endsection