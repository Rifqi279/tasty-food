@extends('layouts.app')
@section('page_title', 'Galeri Kami')

@section('content')
<section class="bg-gray-200 py-20">

    <div class="container mx-auto px-12">

        <div class="relative">

            <div class="rounded-3xl overflow-hidden h-[400px] shadow-lg">

                <div class="swiper galeriSwiper h-full">

                    <div class="swiper-wrapper">

                        @foreach($galeri as $foto)

                        <div class="swiper-slide h-full">

                            <img
                                src="{{ asset('assets/images/' . $foto->gambar) }}"
                                alt="Foto galeri makanan"
                                class="w-full h-full object-cover">

                        </div>

                        @endforeach

                    </div>

                </div>

            </div>


            <button
                class="galeri-prev absolute -left-6 top-1/2 -translate-y-1/2
                w-12 h-12 rounded-full bg-white
                shadow-lg flex items-center justify-center
                hover:bg-gray-100 transition z-10">
                ❮
            </button>


            <button
                class="galeri-next absolute -right-6 top-1/2 -translate-y-1/2
                w-12 h-12 rounded-full bg-white
                shadow-lg flex items-center justify-center
                hover:bg-gray-100 transition z-10">
                ❯
            </button>


        </div>

    </div>

</section>
<section class="bg-white py-24 text-center max-w-[1440px] mx-auto">
    <div class="container mx-auto px-16">
            
        <div class="grid grid-cols-2 md:grid-cols-4 gap-4 mb-14">
            @foreach ($galeri as $foto)
                <div class="aspect-square rounded-xl overflow-hidden shadow-sm border border-gray-100">
                    <img
                        src="{{ asset('assets/images/' . $foto->gambar) }}"
                        alt="{{ $foto->judul ?? 'Foto galeri makanan' }}"
                        loading="lazy"
                        class="w-full h-full object-cover transition duration-300 hover:scale-105">
                </div>
            @endforeach
        </div>

        <div class="mt-10 flex justify-center">
            {{ $galeri->links('vendor.pagination.tasty') }}
        </div>
        
    </div>
</section>

@endsection