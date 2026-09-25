@extends('layouts.app')

@section('content')
    @php($menuBackground = asset('assets/images/Group 70@2x.avif'))

    {{-- Hero Section --}}
    <section class="relative min-h-[100vh] bg-gray-200 overflow-x-clip w-full">
        <div class="max-w-[1440px] mx-auto relative min-h-[100vh] flex flex-col justify-between">
            <div class="container mx-auto px-6 lg:px-16 relative z-10 flex flex-col justify-between min-h-[90vh]">
                
                <div class="flex items-center justify-between md:justify-start md:gap-10 py-12 relative">

                    <span class="text-xl md:text-2xl font-bold tracking-normal text-gray-950">
                        {{ $profil->nama_perusahaan }}
                    </span>

                    <nav class="hidden md:flex items-center space-x-8 text-xs font-bold uppercase tracking-widest text-gray-950">
                        <a href="{{ route('home') }}" class="pb-1 transition-all duration-200 {{ Route::is('home') ? 'border-b-2 border-gray-950' : 'hover:text-gray-600' }}">Home</a>
                        <a href="{{ route('tentang') }}" class="pb-1 transition-all duration-200 {{ Route::is('tentang*') ? 'border-b-2 border-gray-950' : 'hover:text-gray-600' }}">Tentang</a>
                        <a href="{{ route('berita') }}" class="pb-1 transition-all duration-200 {{ Route::is('berita*') ? 'border-b-2 border-gray-950' : 'hover:text-gray-600' }}">Berita</a>
                        <a href="{{ route('galeri') }}" class="pb-1 transition-all duration-200 {{ Route::is('galeri*') ? 'border-b-2 border-gray-950' : 'hover:text-gray-600' }}">Galeri</a>
                        <a href="{{ route('kontak') }}" class="pb-1 transition-all duration-200 {{ Route::is('kontak*') ? 'border-b-2 border-gray-950' : 'hover:text-gray-600' }}">Kontak</a>
                    </nav>

                    <!-- Mobile Menu Button -->
                    <button id="mobile-menu-btn" class="md:hidden text-gray-950 focus:outline-none">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"></path>
                        </svg>
                    </button>
                    
                    <!-- Mobile Navigation Menu -->
                    <nav id="mobile-menu" class="hidden absolute top-24 left-0 right-0 bg-white/95 backdrop-blur-sm z-50 flex-col p-4 rounded-xl shadow-lg border border-gray-100 space-y-4 text-xs font-bold uppercase tracking-widest text-gray-950 md:hidden">
                        <a href="{{ route('home') }}" class="pb-1 w-max transition-all duration-200 {{ Route::is('home') ? 'border-b-2 border-gray-950' : 'hover:text-gray-600' }}">Home</a>
                        <a href="{{ route('tentang') }}" class="pb-1 w-max transition-all duration-200 {{ Route::is('tentang*') ? 'border-b-2 border-gray-950' : 'hover:text-gray-600' }}">Tentang</a>
                        <a href="{{ route('berita') }}" class="pb-1 w-max transition-all duration-200 {{ Route::is('berita*') ? 'border-b-2 border-gray-950' : 'hover:text-gray-600' }}">Berita</a>
                        <a href="{{ route('galeri') }}" class="pb-1 w-max transition-all duration-200 {{ Route::is('galeri*') ? 'border-b-2 border-gray-950' : 'hover:text-gray-600' }}">Galeri</a>
                        <a href="{{ route('kontak') }}" class="pb-1 w-max transition-all duration-200 {{ Route::is('kontak*') ? 'border-b-2 border-gray-950' : 'hover:text-gray-600' }}">Kontak</a>
                    </nav>
                </div>

                <div class="flex flex-col justify-center flex-grow py-12">
                    <div class="max-w-lg space-y-5 flex flex-col items-center text-center lg:items-start lg:text-left mx-auto lg:mx-0" data-aos="fade-right" data-aos-duration="800">
                        <div class="w-20 h-[2px] bg-gray-800"></div>
                        <h1 class="text-4xl lg:text-5xl tracking-wide text-gray-950 leading-tight">
                            <span class="font-light block text-gray-950">{{ $words[0] ?? '' }}</span>
                            <span class="font-black block -mt-1">{{ count($words) > 1 ? implode(' ', array_slice($words, 1)) : '' }}</span>
                        </h1>
                        <p class="text-gray-950 text-xs leading-relaxed max-w-prose">
                            {{ $profil->hero_subtitle }}
                        </p>
                        <div class="pt-2">
                            <a href="{{ route('tentang') }}" class="inline-block bg-black text-white px-18 py-3.5 text-[11px] font-bold uppercase tracking-widest hover:bg-gray-800 transition-all duration-300 hover:-translate-y-0.5 shadow-sm hover:shadow-md">
                                Tentang Kami
                            </a>
                        </div>
                        
                        <!-- Mobile Image -->
                        <div class="pt-10 flex justify-center lg:hidden w-full" data-aos="zoom-in" data-aos-delay="200" data-aos-duration="800">
                            <img src="{{ asset('assets/images/' . $profil->hero_image) }}"
                                 alt="Hidangan lezat dan sehat"
                                 class="w-80 md:w-96 object-cover drop-shadow-[-10px_10px_20px_rgba(0,0,0,0.08)]">
                        </div>
                    </div>
                </div>
            </div>

            <!-- Desktop Image -->
            <div class="absolute top-0 right-0 w-[45%] h-full hidden lg:block pointer-events-none z-0" data-aos="fade-left" data-aos-duration="1000" data-aos-delay="200">
                <img src="{{ asset('assets/images/' . $profil->hero_image) }}"
                     alt="Hidangan lezat dan sehat"
                     class="w-[135%] max-w-none absolute -top-50 -right-60 object-cover drop-shadow-[-10px_10px_20px_rgba(0,0,0,0.08)]">
            </div>
        </div>
    </section>

    {{-- Tentang Kami Section --}}
    <section class="bg-white py-24 border-t border-gray-100 w-full">
        <div class="max-w-[1440px] mx-auto px-4">
            <div class="container mx-auto text-center max-w-2xl" data-aos="fade-up" data-aos-duration="800">
                <h2 class="text-3xl font-bold uppercase tracking-wide mb-6 text-gray-950">Tentang Kami</h2>
                <p class="text-gray-950 text-center text-xs max-w-prose mx-auto">
                    {{ $profil->tentang_singkat }}
                </p>
                <div class="w-24 h-[2px] bg-gray-950 mx-auto mt-8"></div>
            </div>
        </div>
    </section>

    {{-- Menu Kami Section --}}
    <section class="relative py-40 w-full overflow-hidden bg-cover bg-center"
        style="background-image: url('{{ $menuBackground }}')">
        
        <div class="absolute inset-0 bg-black/20"></div>

        <div class="max-w-[1440px] mx-auto relative z-10">
            <div class="container mx-auto px-6 md:px-12">
                <div class="flex justify-between items-center mb-16" data-aos="fade-up" data-aos-duration="800">
                    <h2 class="text-3xl font-bold uppercase tracking-wide text-white">
                        Menu Kami
                    </h2>

                    <div class="flex gap-3">
                        <button aria-label="Previous Slide"
                            class="menu-prev w-12 h-12 rounded-full bg-white/90 text-black text-lg font-bold shadow-md hover:bg-amber-500 hover:text-white transition duration-300 flex items-center justify-center active:scale-95 cursor-pointer">
                            ❮
                        </button>
                        <button aria-label="Next Slide"
                            class="menu-next w-12 h-12 rounded-full bg-white/90 text-black text-lg font-bold shadow-md hover:bg-amber-500 hover:text-white transition duration-300 flex items-center justify-center active:scale-95 cursor-pointer">
                            ❯
                        </button>
                    </div>
                </div>

                <div class="swiper menuSwiper !pt-20 !pb-8 !px-2" data-aos="fade-up" data-aos-delay="200" data-aos-duration="800">
                    <div class="swiper-wrapper">
                        @foreach($cards as $index => $card)
                        <div class="swiper-slide !h-auto">
                            <div class="group bg-white/95 backdrop-blur-sm rounded-2xl p-6 min-h-[260px] text-center shadow-xl pt-26 relative border border-white/20 h-full flex flex-col justify-between transition-all duration-300 hover:-translate-y-2 hover:shadow-2xl">
                                <div class="absolute -top-20 left-1/2 -translate-x-1/2 w-40 h-40 md:w-44 md:h-44 rounded-full overflow-hidden">
                                    <img src="{{ asset('assets/images/' . $card->gambar) }}" 
                                        alt="{{ $card->nama }}"
                                        loading="lazy" 
                                        class="w-full h-full object-cover transition-transform duration-300 group-hover:scale-105">
                                </div>

                                <div class="flex-grow flex flex-col justify-start">
                                    <h3 class="font-bold uppercase tracking-wide text-lg md:text-xl mb-3 text-gray-950">
                                        {{ $card->nama }}
                                    </h3>
                                    <p class="text-xs text-gray-950 leading-relaxed line-clamp-4">
                                        {{ $card->deskripsi }}
                                    </p>
                                </div>
                            </div>
                        </div>
                        @endforeach
                    </div>
                </div>
            </div>
        </div>
    </section>

    {{-- Berita Kami Section --}}
    <section class="bg-gray-200 py-24 w-full overflow-hidden">
        <div class="max-w-[1440px] mx-auto">
            <div class="container mx-auto px-6 lg:px-16">

                <h2 class="pb-8 text-center text-3xl font-bold uppercase tracking-wide mb-6 text-gray-950" data-aos="fade-up" data-aos-duration="800">Berita Kami</h2>
                
                <div class="grid grid-cols-1 md:grid-cols-6 gap-4">
                    {{-- Berita Utama --}}
                    <div class="group md:col-span-3 bg-white rounded-xl shadow-md border border-gray-100 overflow-hidden flex flex-col justify-between h-full transition-all duration-300 hover:shadow-xl hover:-translate-y-1" 
                         data-aos="fade-up" 
                         data-aos-duration="800">
                        <div class="overflow-hidden h-40 md:h-80">
                            <img src="{{ asset('assets/images/' . $beritaUtama->gambar) }}" alt="{{ $beritaUtama->judul }}" loading="lazy" class="w-full h-full object-cover transition-transform duration-500 group-hover:scale-105">
                        </div>
                        <div class="px-4 pb-4 pt-4 flex-grow flex flex-col justify-between space-y-4">
                            <h3 class="font-bold uppercase text-xl tracking-wide text-gray-950 line-clamp-2">
                                {{ $beritaUtama->judul }}
                            </h3>
                            <p class="text-[12px] text-gray-950 leading-relaxed line-clamp-8">
                                {{ $beritaUtama->isi }}
                            </p>
                            
                            <div class="mt-auto flex justify-between items-center pt-4">
                                <a href="{{ route('berita.detail', $beritaUtama->slug) }}"
                                   target="_blank"
                                   rel="noopener noreferrer"
                                   class="text-[12px] text-amber-500 font-semibold tracking-wide hover:text-amber-600 transition-colors duration-200 translate-y-2">Baca selengkapnya</a>
                                <span class="text-gray-600 text-3xl translate-y-2">•••</span>
                            </div>
                        </div>
                    </div>

                    {{-- Berita Kecil --}}
                    <div class="md:col-span-3 grid grid-cols-1 sm:grid-cols-2 gap-4">
                        @foreach($beritaKecil as $item)
                        <div class="group bg-white rounded-xl shadow-sm border border-gray-100 overflow-hidden flex flex-col justify-between space-y-4 transition-all duration-300 hover:shadow-lg hover:-translate-y-1" 
                             data-aos="fade-up" 
                             data-aos-duration="800" 
                             data-aos-delay="{{ 100 + ($loop->index * 100) }}">
                            <div class="overflow-hidden h-40">
                                <img src="{{ asset('assets/images/' . $item->gambar) }}" alt="{{ $item->judul }}" loading="lazy" class="w-full h-full object-cover transition-transform duration-500 group-hover:scale-105">
                            </div>
                            <div class="px-4 pb-4 pt-0 flex-grow flex flex-col justify-between space-y-2">
                                <h4 class="font-bold uppercase text-xl tracking-wide text-gray-950 line-clamp-2">
                                    {{ $item->judul }}
                                </h4>

                                <p class="text-[12px] text-gray-950 leading-relaxed line-clamp-4">
                                    {{ $item->isi }}
                                </p>

                                <div class="mt-auto flex justify-between items-center pt-4">
                                    <a href="{{ route('berita.detail', $item->slug) }}"
                                       target="_blank"
                                       rel="noopener noreferrer"
                                       class="text-[12px] text-amber-500 font-semibold tracking-wide hover:text-amber-600 transition-colors duration-200 translate-y-2">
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
        </div>
    </section>

    {{-- Galeri Kami Section --}}
    <section class="bg-white py-24 text-center w-full">
        <div class="max-w-[1440px] mx-auto">
            <div class="container mx-auto px-6 lg:px-16">

                <h2 class="pb-8 text-center text-3xl font-bold uppercase tracking-wide mb-6 text-gray-950" data-aos="fade-up" data-aos-duration="800">Galeri Kami</h2>
                
                <div class="grid grid-cols-2 md:grid-cols-3 gap-4 mb-14">
                    @foreach($galeri as $index => $foto)
                    <div class="aspect-square rounded-xl overflow-hidden shadow-sm border border-gray-100" data-aos="zoom-in" data-aos-delay="{{ 100 + (($index % 6) * 50) }}" data-aos-duration="800">
                        <img
                            src="{{ asset('assets/images/' . $foto->gambar) }}"
                            alt="Foto galeri makanan"
                            loading="lazy"
                            class="w-full h-full object-cover transition duration-300 hover:scale-105">
                    </div>
                    @endforeach
                </div>
                
                <a href="{{ route('galeri') }}" class="inline-block bg-black text-white px-12 py-3.5 text-[11px] font-bold uppercase tracking-widest hover:bg-gray-800 transition-all duration-300 hover:-translate-y-0.5 shadow-md hover:shadow-lg" data-aos="fade-up" data-aos-duration="800">
                    Lihat Lebih Banyak
                </a>
            </div>
        </div>
    </section>

@endsection