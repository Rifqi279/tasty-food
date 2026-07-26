@extends('layouts.admin')

@section('content')
<div class="p-6">
    <h1 class="text-2xl font-bold">Edit Galeri</h1>
</div>

    @if ($errors->any())
        <div class="mb-4 rounded-lg bg-red-100 border border-red-400 text-red-700 p-4">
            <ul class="list-disc pl-5">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

<form action="{{ route('admin.galeri.update', $galeri) }}" method="POST" enctype="multipart/form-data">

    @csrf
    @method('PUT')
    <div class="mb-5">
        <label class="block mb-2 font-medium">
            Judul
        </label>

        <input
            type="text"
            name="judul"
            value="{{ old('judul', $galeri->judul) }}"
            class="w-full border rounded-lg px-4 py-2">

            @error('judul')
                <p class="text-red-500 text-sm mt-1">
                    {{ $message }}
                </p>
            @enderror
    </div>

    <div class="mb-5">
        <label class="block mb-2 font-medium">
            Gambar
        </label>

        <input
            type="file"
            name="gambar"
            class="w-full">

            @if($galeri->gambar)

                <p class="text-sm text-gray-500 mt-3 mb-2">
                    Gambar saat ini
                </p>

                <div class="mt-3">
                    <img
                        src="{{ asset('assets/images/' . $galeri->gambar) }}"
                        alt="{{ $galeri->judul }}"
                        class="w-40 rounded-lg border">
                </div>
            @endif

            @error('gambar')
                <p class="text-red-500 text-sm mt-1">
                    {{ $message }}
                </p>
            @enderror
    </div>

    <div class="mb-5">
        <label class="block mb-2 font-medium">
            Deskripsi
        </label>

        <textarea
            name="deskripsi"
            rows="8"
            class="w-full border rounded-lg px-4 py-2">{{ old('deskripsi', $galeri->deskripsi) }}</textarea>

        @error('deskripsi')
            <p class="text-red-500 text-sm mt-1">
                {{ $message }}
            </p>
        @enderror
    </div>

    <div class="flex gap-3">
        <button
            type="submit"
            class="bg-blue-600 text-white px-5 py-2 rounded-lg">

            Update
        </button>
    </div>

</form>

@endsection