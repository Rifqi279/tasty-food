@extends('layouts.app')
@section('page_title', 'Galeri Kami')

@section('content')
<section class="bg-gray-200 py-20">
    <div class="container mx-auto px-12">
    <div class="relative">

        <div class="rounded-3xl overflow-hidden h-[400px] shadow-lg">
            <img src="{{ asset('assets/images/ella-olsson-mmnKI8kMxpc-unsplash.avif') }}"
                    alt="Galeri makanan khas Nusantara"
                    class="w-full h-full object-cover">
        </div>

    <button
        class="absolute -left-6 top-1/2 -translate-y-1/2
                w-12 h-12 rounded-full bg-white
                shadow-lg flex items-center justify-center
                hover:bg-gray-100 transition z-10">
        ❮
    </button>

    <button
        class="absolute -right-6 top-1/2 -translate-y-1/2
                w-12 h-12 rounded-full bg-white
                shadow-lg flex items-center justify-center
                hover:bg-gray-100 transition z-10">
        ❯
    </button>
    </div>
</section>

<section class="bg-white py-24 text-center max-w-[1440px] mx-auto">
        <div class="container mx-auto px-16">

        @php
        $galeri = [
            'assets/images/brooke-lark-oaz0raysASk-unsplash.avif',
            'assets/images/ella-olsson-mmnKI8kMxpc-unsplash.avif',
            'assets/images/eiliv-aceron-ZuIDLSz3XLg-unsplash.avif',
            'assets/images/jonathan-borba-Gkc_xM3VY34-unsplash.avif',
            'assets/images/mariana-medvedeva-iNwCO9ycBlc-unsplash.avif',
            'assets/images/monika-grabkowska-P1aohbiT-EY-unsplash.avif',
            'assets/images/brooke-lark-oaz0raysASk-unsplash.avif',
            'assets/images/ella-olsson-mmnKI8kMxpc-unsplash.avif',
            'assets/images/eiliv-aceron-ZuIDLSz3XLg-unsplash.avif',
            'assets/images/jonathan-borba-Gkc_xM3VY34-unsplash.avif',
            'assets/images/mariana-medvedeva-iNwCO9ycBlc-unsplash.avif',
            'assets/images/monika-grabkowska-P1aohbiT-EY-unsplash.avif',
        ];
        @endphp
            
            <div class="grid grid-cols-2 md:grid-cols-4 gap-4 mb-14">
                @foreach($galeri as $foto)
                <div class="aspect-square rounded-xl overflow-hidden shadow-sm border border-gray-100">
                    <img
                        src="{{ asset($foto) }}"
                        alt="Foto galeri makanan"
                        loading="lazy"
                        class="w-full h-full object-cover transition duration-300 hover:scale-105">
                </div>
                @endforeach
            </div>

</section>

@endsection