@extends('layouts.app')

@section('content')
    <section class="relative min-h-[100vh] bg-gray-200 overflow-hidden max-w-[1440px] mx-auto">
        <div class="container mx-auto px-16 relative z-10 flex flex-col justify-between min-h-[90vh]">
            
            <div class="flex items-center gap-10 py-12">
                <span class="text-2xl font-bold tracking-normal text-gray-950">TASTY FOOD</span>
                <nav class="hidden md:flex items-center space-x-8 text-xs font-bold uppercase tracking-widest text-gray-950">
                    <a href="{{ route('home') }}" class="text-gray-950">Home</a>
                    <a href="{{ route('tentang') }}" class="hover:text-gray-600 transition">Tentang</a>
                    <a href="{{ route('berita') }}" class="hover:text-gray-600 transition">Berita</a>
                    <a href="{{ route('galeri') }}" class="hover:text-gray-600 transition">Galeri</a>
                    <a href="{{ route('kontak') }}" class="hover:text-gray-600 transition">Kontak</a>
                </nav>
            </div>

            <div class="flex flex-col justify-center flex-grow py-12">
                <div class="max-w-lg space-y-5">
                    <div class="w-20 h-[2px] bg-gray-800"></div>
                    <h1 class="text-5xl md:text-5xl tracking-wide text-gray-950 leading-tight">
                        <span class="font-light block text-gray-950">HEALTHY</span>
                        <span class="font-black block -mt-1">TASTY FOOD</span>
                    </h1>
                    <p class="text-gray-950 text-xs leading-relaxed max-w-prose">
                        Lorem ipsum dolor sit amet, consectetur adipiscing elit, sed do eiusmod tempor incididunt ut labore et dolore magna aliqua. Ut enim ad minim veniam, quis nostrud exercitation ullamco laboris nisi ut aliquip ex ea commodo consequat.
                    </p>
                    <div class="pt-2">
                        <a href="{{ route('tentang') }}" class="inline-block bg-black text-white px-18 py-3.5 text-[11px] font-bold uppercase tracking-widest hover:bg-gray-800 transition">
                            Tentang Kami
                        </a>
                    </div>
                </div>
            </div>
        </div>

        <div class="absolute top-0 right-0 w-[45%] h-full hidden md:block pointer-events-none">
            <img src="{{ asset('assets/images/img-4-2000x2000.avif') }}"
                    alt="Hidangan lezat dan sehat"
                    class="w-[135%] max-w-none absolute -top-50 -right-60 object-cover drop-shadow-[-10px_10px_20px_rgba(0,0,0,0.08)]">
        </div>
    </section>

    <section class="bg-white py-24 border-t border-gray-100 max-w-[1440px] mx-auto">
        <div class="container mx-auto px-4 text-center max-w-2xl">
            <h2 class="text-3xl font-bold uppercase tracking-wide mb-6 text-gray-950">Tentang Kami</h2>
            <p class="text-gray-950 text-center text-xs max-w-prose mx-auto">
                Lorem ipsum dolor sit amet, consectetur adipiscing elit. Phasellus ac lorem augue. Juat orem ipsum dolor sit amet, consectetur adipiscing elit. Aliqam at dignissim nunc, id maximus ex. Etiam nec dignissim elit, at dignissim enim.
            </p>
            <div class="w-24 h-[2px] bg-gray-950 mx-auto mt-8"></div>
        </div>
    </section>

<section
    class="relative py-40 max-w-[1440px] mx-auto overflow-hidden bg-cover bg-center"
    style="background-image: url('{{ asset('assets/images/Group 70@2x.avif') }}')">
        
<div class="container mx-auto px-32 relative z-10">
            
        @php
        $cards = [
            [
                'gambar' => 'assets/images/img-1.avif',
                'judul' => 'LOREM IPSUM',
                'deskripsi' => 'Lorem ipsum dolor sit amet, consectetur adipiscing elit. Phasellusornare, augue eu rutrum commodo.',
            ],
            [
                'gambar' => 'assets/images/img-2.avif',
                'judul' => 'LOREM IPSUM',
                'deskripsi' => 'Lorem ipsum dolor sit amet, consectetur adipiscing elit. Phasellusornare, augue eu rutrum commodo.',
            ],
            [
                'gambar' => 'assets/images/img-3.avif',
                'judul' => 'LOREM IPSUM',
                'deskripsi' => 'Lorem ipsum dolor sit amet, consectetur adipiscing elit. Phasellusornare, augue eu rutrum commodo.',
            ],
            [
                'gambar' => 'assets/images/img-4.avif',
                'judul' => 'LOREM IPSUM',
                'deskripsi' => 'Lorem ipsum dolor sit amet, consectetur adipiscing elit. Phasellusornare, augue eu rutrum commodo.',
            ],
        ];
        @endphp

<div class="grid grid-cols-1 md:grid-cols-4 gap-6">

    @foreach($cards as $card)

    <div class="bg-white rounded-xl p-6 text-center shadow-xl pt-20 relative border border-gray-50">
        <div class="absolute -top-22 left-1/2 -translate-x-1/2 w-40 h-40 rounded-full overflow-hidden">
            <img
                src="{{ asset($card['gambar']) }}"
                alt="{{ $card['judul'] }}"
                loading="lazy"
                class="w-full h-full object-cover">
        </div>
        <h3 class="font-bold uppercase tracking-wide text-xl mb-4 text-gray-950">
            {{ $card['judul'] }}
        </h3>
        <p class="text-[12px] text-gray-950 leading-relaxed">
            {{ $card['deskripsi'] }}
        </p>
</div>
    @endforeach
</div>
</section>

    <section class="bg-gray-200 py-24 max-w-[1440px] mx-auto">
        <div class="container mx-auto px-16">

        @php
        $beritaUtama = [
            'gambar' => 'assets/images/fathul-abrar-T-qI_MI2EMA-unsplash.avif',
            'judul' => 'LOREM IPSUM DOLOR SIT AMET, CONSECTETUR ADIPISCING ELIT',
            'deskripsi' => 'Lorem ipsum dolor sit amet, consectetur adipiscing elit, sed do eiusmod tempor incididunt ut labore et dolore magna aliqua. Ut enim ad minim veniam, quis nostrud exercitation ullamco laboris nisi ut aliquip ex ea commodo consequat. Duis aute irure dolor in reprehenderit in voluptate velit esse cillum dolore eu fugiat nulla pariatur. Excepteur sint occaecat cupidatat non proident, sunt in culpa qui officia deserunt mollit anim id est laborum.',
        ];
        @endphp

        @php
        $beritaKecil = [
            [
                'gambar' => 'assets/images/sanket-shah-SVA7TyHxojY-unsplash.avif',
                'judul' => 'LOREM IPSUM',
                'deskripsi' => 'Lorem ipsum dolor sit amet, consectetur adipiscing elit. Phasellusornare, augue eu rutrum commodo.',
            ],
            [
                'gambar' => 'assets/images/sebastian-coman-photography-eBmyH7oO5wY-unsplash.avif',
                'judul' => 'LOREM IPSUM',
                'deskripsi' => 'Lorem ipsum dolor sit amet, consectetur adipiscing elit. Phasellusornare, augue eu rutrum commodo.',
            ],
            [
                'gambar' => 'assets/images/jimmy-dean-Jvw3pxgeiZw-unsplash.avif',
                'judul' => 'LOREM IPSUM',
                'deskripsi' => 'Lorem ipsum dolor sit amet, consectetur adipiscing elit. Phasellusornare, augue eu rutrum commodo.',
            ],
            [
                'gambar' => 'assets/images/luisa-brimble-HvXEbkcXjSk-unsplash.avif',
                'judul' => 'LOREM IPSUM',
                'deskripsi' => 'Lorem ipsum dolor sit amet, consectetur adipiscing elit. Phasellusornare, augue eu rutrum commodo.',
            ],
        ];
        @endphp

            <h2 class="pb-8 text-center text-3xl font-bold uppercase tracking-wide mb-6 text-gray-950">Berita Kami</h2>
            
            <div class="grid grid-cols-1 md:grid-cols-6 gap-4">
                <div class="md:col-span-3 bg-white rounded-xl shadow-md border border-gray-100 overflow-hidden flex flex-col justify-between h-full">
                    <img src="{{ asset($beritaUtama['gambar']) }}" alt="{{ $beritaUtama['judul'] }}" loading="lazy" class="w-full h-80 object-cover">
                    <div class="px-4 pb-4 pt-4 flex-grow flex flex-col justify-between space-y-4">
                        <h3 class="font-bold uppercase text-xl tracking-wide text-gray-950">
                            {{ $beritaUtama['judul'] }}
                        </h3>
                        <p class="text-[12px] text-gray-950 leading-relaxed flex-grow">
                            {{ $beritaUtama['deskripsi'] }}
                        </p>
                        
                        <div class="mt-auto flex justify-between items-center pt-4">
                            <a href="{{ route('berita') }}" class="text-[12px] text-amber-500 font-semibold tracking-wide hover:text-amber-600 transition translate-y-2">Baca selengkapnya</a>
                            <span class="text-gray-600 text-3xl translate-y-2">•••</span>
                        </div>
                    </div>
                </div>

                <div class="md:col-span-3 grid grid-cols-1 sm:grid-cols-2 gap-4">
                    @foreach($beritaKecil as $item)
                    <div class="bg-white rounded-xl shadow-sm border border-gray-100 overflow-hidden flex flex-col justify-between space-y-4">
                    <img src="{{ asset($item['gambar']) }}" alt="{{ $item['judul'] }}" loading="lazy" class="w-full h-36 object-cover">
                    <div class="px-4 pb-4 pt-0 flex-grow flex flex-col justify-between space-y-2">
                        <h4 class="font-bold uppercase text-xl tracking-wide text-gray-950">
                            {{ $item['judul'] }}
                        </h4>

                        <p class="text-[12px] text-gray-950 leading-relaxed">
                            {{ $item['deskripsi'] }}
                        </p>

                        <div class="mt-auto flex justify-between items-center pt-4">
                            <a href="{{ route('berita') }}"
                            class="text-[12px] text-amber-500 font-semibold tracking-wide hover:text-amber-600 transition translate-y-2">
                                Baca selengkapnya
                            </a>
                            <span class="text-gray-600 text-3xl translate-y-2">•••</span>
                        </div>

                    </div>

                </div>
                    @endforeach
                </div>
            </div>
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
        ];
        @endphp

            <h2 class="pb-8 text-center text-3xl font-bold uppercase tracking-wide mb-6 text-gray-950">Galeri Kami</h2>
            
            <div class="grid grid-cols-2 md:grid-cols-3 gap-4 mb-14">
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
            
            <a href="{{ route('galeri') }}" class="inline-block bg-black text-white px-12 py-3.5 text-[11px] font-bold uppercase tracking-widest hover:bg-gray-800 transition shadow-md">
                Lihat Lebih Banyak
            </a>
        </div>
    </section>


@endsection