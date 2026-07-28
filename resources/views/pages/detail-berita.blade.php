@extends('layouts.app')

@section('page_title', $berita->judul)

@section('content')

<section class="bg-white py-16 mb-20">

    <div class="container mx-auto px-6">

        <div class="max-w-4xl mx-auto">

        <img
            src="{{ asset('assets/images/' . $berita->gambar) }}"
            alt="{{ $berita->judul }}"
            class="w-full h-64 md:h-[400px] lg:h-[520px] rounded-2xl shadow-lg object-cover"
            data-aos="zoom-in"
            data-aos-duration="800">

            <h2 class="mt-8 lg:mt-10 text-2xl lg:text-4xl font-bold text-gray-950 leading-tight" data-aos="fade-up" data-aos-delay="100" data-aos-duration="800">
                {{ $berita->judul }}
            </h2>

            <p class="mt-3 text-sm text-gray-500" data-aos="fade-up" data-aos-delay="200" data-aos-duration="800">
                Dipublikasikan pada
                {{ $berita->created_at->format('d F Y') }}
            </p>

            <div class="mt-10 text-gray-950 text-normal leading-9 break-words" data-aos="fade-up" data-aos-delay="300" data-aos-duration="800">
                {!! nl2br(e($berita->isi)) !!}
            </div>

            <div class="mt-12" data-aos="fade-up" data-aos-delay="400" data-aos-duration="800">

                <a href="{{ route('berita') }}"
                    class="inline-flex items-center text-amber-500 font-semibold hover:text-amber-600 hover:underline transition-all duration-300 hover:-translate-x-1">

                    ← Kembali ke Daftar Berita

                </a>

            </div>

        </div>

    </div>

</section>

@endsection