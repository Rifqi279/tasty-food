@extends('layouts.app')
@section('page_title', 'Berita Kami')

@section('content')
    <section class="bg-gray-200 py-20 overflow-hidden">
        <div class="container mx-auto px-6 lg:px-12">

            <div class="flex flex-col md:flex-row gap-8 lg:gap-12 items-center">

                <div class="grid md:grid-cols-12 gap-8 items-center w-full">

                <div class="md:col-span-6 aspect-square space-y-6" data-aos="fade-right" data-aos-duration="800">
                    <div class="rounded-xl overflow-hidden aspect-square w-full shadow-md group">
                        <img src="{{ asset('assets/images/' . $beritaUtama->gambar) }}"
                            alt="{{ $beritaUtama->judul }}"
                            class="w-full h-full object-cover transition-transform duration-500 group-hover:scale-105">
                    </div>

                </div>

                <div class="md:col-span-6 space-y-6" data-aos="fade-left" data-aos-duration="800" data-aos-delay="150">

                    <h2 class="text-2xl lg:text-3xl font-bold text-gray-950 uppercase tracking-wide line-clamp-2">
                        {{ $beritaUtama->judul }}
                    </h2>

                    <p class="text-xs text-gray-950 font-normal leading-relaxed line-clamp-12">
                        {!! nl2br(e($beritaUtama->isi)) !!}
                    </p>
                    
                    <div class="pt-2">
                        <a href="{{ route('berita.detail', $beritaUtama->slug) }}"
                        target="_blank"
                        rel="noopener noreferrer"
                        class="inline-block bg-black text-white px-18 py-3.5 text-[11px] font-bold uppercase tracking-widest hover:bg-gray-800 transition-all duration-300 hover:-translate-y-0.5 shadow-sm hover:shadow-md">

                            Baca Selengkapnya

                        </a>
                    </div>

                </div>


            </div>

        </div>
    </section>

    <section class="bg-white py-24 max-w-[1440px] mx-auto overflow-hidden">
        <div class="container mx-auto px-6 lg:px-16">

            <h2 class="pb-8 text-left text-2xl lg:text-3xl font-bold uppercase tracking-wide mb-6 text-gray-950" data-aos="fade-up" data-aos-duration="800">Berita Lainnya</h2>
            

            <div class="md:col-span-3 grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4">
                @foreach($beritaLainnya as $item)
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

            <div class="mt-10 flex justify-center" data-aos="fade-up" data-aos-duration="800" data-aos-delay="200">
                {{ $beritaLainnya->links('vendor.pagination.tasty') }}
            </div>

        </div>
    </section>
@endsection