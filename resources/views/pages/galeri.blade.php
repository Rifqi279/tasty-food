@extends('layouts.app')
@section('page_title', 'Galeri Kami')

@section('content')
<section class="bg-gray-200 py-20 overflow-hidden">

    <div class="container mx-auto px-6 lg:px-12">

        <div class="relative" data-aos="fade-up" data-aos-duration="800">

            <div class="rounded-3xl overflow-hidden h-[250px] lg:h-[400px] shadow-lg">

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
                aria-label="Previous Slide"
                class="galeri-prev absolute left-2 lg:-left-6 top-1/2 -translate-y-1/2
                w-10 h-10 lg:w-12 lg:h-12 rounded-full bg-white text-gray-950 font-bold
                shadow-lg flex items-center justify-center
                hover:bg-amber-500 hover:text-white active:scale-95 transition-all duration-300 z-10 cursor-pointer"
                data-aos="zoom-in" data-aos-delay="200" data-aos-duration="800">
                ❮
            </button>


            <button
                aria-label="Next Slide"
                class="galeri-next absolute right-2 lg:-right-6 top-1/2 -translate-y-1/2
                w-10 h-10 lg:w-12 lg:h-12 rounded-full bg-white text-gray-950 font-bold
                shadow-lg flex items-center justify-center
                hover:bg-amber-500 hover:text-white active:scale-95 transition-all duration-300 z-10 cursor-pointer"
                data-aos="zoom-in" data-aos-delay="200" data-aos-duration="800">
                ❯
            </button>


        </div>

    </div>

</section>
<section class="bg-white py-24 text-center max-w-[1440px] mx-auto overflow-hidden">
    <div class="container mx-auto px-6 lg:px-16">
            
        <div class="grid grid-cols-2 md:grid-cols-4 gap-4 mb-14">
            @foreach ($galeri as $foto)
                <div class="group aspect-square rounded-xl overflow-hidden shadow-sm border border-gray-100"
                     data-aos="zoom-in" 
                     data-aos-duration="800" 
                     data-aos-delay="{{ 100 + (($loop->index % 8) * 50) }}">
                    <img
                        src="{{ asset('assets/images/' . $foto->gambar) }}"
                        alt="{{ $foto->judul ?? 'Foto galeri makanan' }}"
                        loading="lazy"
                        class="w-full h-full object-cover transition-transform duration-500 group-hover:scale-105">
                </div>
            @endforeach
        </div>

        <div class="mt-10 flex justify-center" data-aos="fade-up" data-aos-duration="800" data-aos-delay="200">
            {{ $galeri->links('vendor.pagination.tasty') }}
        </div>
        
    </div>
</section>

@endsection