@extends('layouts.admin')

@section('title', 'Dashboard')

@section('page-title', 'Dashboard')

@section('content')

<div>
    <h1 class="text-3xl font-bold">
        Dashboard
    </h1>

    <p class="text-gray-500 mt-2">
        Selamat datang di CMS Tasty Food.
    </p>

    <div class="grid grid-cols-3 gap-6 mt-8">

        <div class="bg-white rounded-xl shadow-md p-6 transition-all duration-200 hover:-translate-y-1 hover:shadow-lg">
            <h3 class="text-sm uppercase tracking-wide text-gray-500">
                Total Berita
            </h3>

            <p class="text-4xl font-bold mt-3">
                {{ $totalBerita }}
            </p>
        </div>

        <div class="bg-white rounded-xl shadow-md p-6 transition-all duration-200 hover:-translate-y-1 hover:shadow-lg">
            <h3 class="text-sm uppercase tracking-wide text-gray-500">
                Total Galeri
            </h3>

            <p class="text-4xl font-bold mt-3">
                {{ $totalGaleri }}
            </p>
        </div>

        <div class="bg-white rounded-xl shadow-md p-6 transition-all duration-200 hover:-translate-y-1 hover:shadow-lg">
            <h3 class="text-sm uppercase tracking-wide text-gray-500">
                Total Menu
            </h3>

            <p class="text-4xl font-bold mt-3">
                {{ $totalMenu }}
            </p>
        </div>

    </div>
</div>

@endsection