@extends('layouts.app')
@section('page_title', 'Berita Kami')

@section('content')
    <section class="bg-gray-200 py-20">
        <div class="container mx-auto px-12">

            <div class="flex flex-col md:flex-row gap-12 items-center">

                <div class="grid md:grid-cols-12 gap-8 items-center">

                <div class="md:col-span-6 aspect-square space-y-6">
                    <div class="rounded-xl overflow-hidden aspect-square w-full shadow-md">
                        <img src="{{ asset('assets/images/eiliv-aceron-ZuIDLSz3XLg-unsplash.avif') }}"
                            alt="Makanan khas Nusantara"
                            class="w-full h-full object-cover">
                    </div>

                </div>

                <div class="md:col-span-6 space-y-6">

                    <h2 class="text-3xl font-bold text-gray-950 uppercase tracking-wide">
                        APA SAJA MAKANAN KHAS NUSANTARA?
                    </h2>

                    <p class="text-xs text-gray-950 font-normal leading-relaxed">
                        Lorem ipsum dolor sit amet consectetur adipiscing elit. Vitae pellentesque sem placerat in id cursus mi. Tempus leo eu aenean sed diam urna tempor. Nec metus bibendum egestas iaculis massa nisl malesuada. Ut hendrerit semper vel class aptent taciti sociosqu. Conubia nostra inceptos himenaeos orci varius natoque penatibus. Montes nascetur ridiculus mus donec rhoncus eros lobortis. Maximus eget fermentum odio phasellus non purus est. Vestibulum fusce dictum risus blandit quis suspendisse aliquet. Ante condimentum neque at luctus nibh finibus facilisis. Ligula congue sollicitudin erat viverra ac tincidunt nam. Euismod quam justo lectus commodo augue arcu dignissim.
                    </p>

                    <p class="text-xs text-gray-950 font-normal leading-relaxed">
                        Lorem ipsum dolor sit amet consectetur adipiscing elit. Vitae pellentesque sem placerat in id cursus mi. Tempus leo eu aenean sed diam urna tempor. Nec metus bibendum egestas iaculis massa nisl malesuada. Ut hendrerit semper vel class aptent taciti sociosqu. Conubia nostra inceptos himenaeos orci varius natoque penatibus. Montes nascetur ridiculus mus donec rhoncus eros lobortis. Maximus eget fermentum odio phasellus non purus est. Vestibulum fusce dictum risus blandit quis suspendisse aliquet. Ante condimentum neque at luctus nibh finibus facilisis. Ligula congue sollicitudin erat viverra ac tincidunt nam. Euismod quam justo lectus commodo augue arcu dignissim.
                    </p>
                    
                    <div class="pt-2">
                        <a href="#" class="inline-block bg-black text-white px-18 py-3.5 text-[11px] font-bold uppercase tracking-widest hover:bg-gray-800 transition">
                            Baca Selengkapnya
                        </a>
                    </div>

                </div>


            </div>

        </div>
    </section>

        <section class="bg-white py-24 max-w-[1440px] mx-auto">
        <div class="container mx-auto px-16">

        @php
        $beritaLainnya = [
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

            <h2 class="pb-8 text-left text-3xl font-bold uppercase tracking-wide mb-6 text-gray-950">Berita Lainnya</h2>
            

                <div class="md:col-span-3 grid grid-cols-1 sm:grid-cols-4 gap-4">
                    @foreach($beritaLainnya as $item)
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
@endsection