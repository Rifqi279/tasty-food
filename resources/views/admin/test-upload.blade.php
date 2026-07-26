@extends('layouts.admin')

@section('title', 'Test Upload')
@section('page-title', 'Test Upload Gambar')

@section('content')

<div>
    <h1 class="text-3xl font-bold mb-4">Test Upload Gambar</h1>

    @if($errors->any())
        <div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded mb-4">
            <ul>
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    @if(session('success'))
        <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded mb-4">
            {{ session('success') }}
        </div>
    @endif

    <form action="{{ route('admin.test-upload') }}" method="POST" enctype="multipart/form-data" class="bg-white p-6 rounded-lg shadow">
        @csrf
        
        <div class="mb-4">
            <label class="block text-sm font-medium text-gray-700 mb-2">Upload Gambar Hero</label>
            <input type="file" name="hero_image" class="w-full border border-gray-300 rounded p-2">
            @error('hero_image')
                <span class="text-red-500 text-sm">{{ $message }}</span>
            @enderror
        </div>

        <div class="mb-4">
            <label class="block text-sm font-medium text-gray-700 mb-2">Upload Gambar Banner</label>
            <input type="file" name="banner_image" class="w-full border border-gray-300 rounded p-2">
            @error('banner_image')
                <span class="text-red-500 text-sm">{{ $message }}</span>
            @enderror
        </div>

        <button type="submit" class="bg-blue-500 hover:bg-blue-600 text-white px-4 py-2 rounded">
            Test Upload
        </button>
    </form>

    <div class="mt-6 p-4 bg-gray-100 rounded">
        <h2 class="font-bold mb-2">Data Saat Ini:</h2>
        <p>Hero Image: <strong>{{ $profil->hero_image }}</strong></p>
        <p>Banner Image: <strong>{{ $profil->banner_image }}</strong></p>
        <p>Updated At: <strong>{{ $profil->updated_at }}</strong></p>
    </div>
</div>

@endsection
