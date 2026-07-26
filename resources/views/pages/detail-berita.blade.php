@extends('layouts.app')

@section('page_title', $berita->judul)

@section('content')

<section class="bg-white py-16 mb-20">

    <div class="container mx-auto px-6">

        <div class="max-w-4xl mx-auto">

        <img
            src="{{ asset('assets/images/' . $berita->gambar) }}"
            alt="{{ $berita->judul }}"
            class="w-full h-[420px] md:h-[520px] rounded-2xl shadow-lg object-cover">

            <h2 class="mt-10 text-4xl font-bold text-gray-950 leading-tight">
                {{ $berita->judul }}
            </h2>

            <p class="mt-3 text-sm text-gray-500">
                Dipublikasikan pada
                {{ $berita->created_at->format('d F Y') }}
            </p>

            <div class="mt-10 text-gray-950 text-normal leading-9 break-words">
                {!! nl2br(e($berita->isi)) !!}
            </div>

            <div class="mt-12">

                <a href="{{ route('berita') }}"
                    class="inline-flex items-center text-amber-500 font-semibold hover:text-amber-600 hover:underline transition">

                    ← Kembali ke Daftar Berita

                </a>

            </div>

        </div>

    </div>

</section>

@endsection