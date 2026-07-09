@extends('layouts.app')
@section('page_title', 'Tentang Kami')

@section('content')

    {{-- About Tasty Food --}}
    <section class="bg-gray-200 py-20">
        <div class="container mx-auto px-12">

            <div class="flex flex-col md:flex-row gap-12 items-center">

                <div class="md:w-1/2 space-y-6">
                    <h2 class="text-3xl font-bold text-gray-950 uppercase tracking-wide">
                        TASTY FOOD
                    </h2>

                    <p class="text-xs text-gray-950 font-bold leading-relaxed">
                        Lorem ipsum dolor sit amet, consectetur adipiscing elit. Aliquam at dignissim nunc, id maximus ex. Etiam nec dignissim elit, at dignissim enim. Integer massa diam, sed finibus id, finibus non elit. Phasellus ornare, augue eu rutrum commodo, dui diam convallis arcu, eget.
                    </p>

                    <p class="text-xs text-gray-950 font-normal leading-relaxed">
                        Lorem ipsum dolor sit amet, consectetur adipiscing elit. Aliquam at dignissim nunc, id maximus ex. Etiam nec dignissim elit, at dignissim enim. Integer massa diam, sed finibus id, finibus non elit. Phasellus ornare, augue eu rutrum commodo, dui diam convallis arcu, eget.
                    </p>
                </div>

                <div class="md:w-1/2 grid grid-cols-2 gap-2">

                    <div class="rounded-xl overflow-hidden h-100 shadow-md">
                        <img src="{{ asset('assets/images/brooke-lark-oaz0raysASk-unsplash.avif') }}"
                            class="w-full h-full object-cover"
                            alt="Penyajian makanan sehat">
                    </div>

                    <div class="rounded-xl overflow-hidden h-100 shadow-md">
                        <img src="{{ asset('assets/images/sebastian-coman-photography-eBmyH7oO5wY-unsplash.avif') }}"
                            class="w-full h-full object-cover"
                            alt="Masakan Nusantara yang menggugah selera">
                    </div>

                </div>

            </div>

        </div>
    </section>

    {{-- VISI --}}
    <section class="bg-white py-20">
        <div class="container mx-auto px-12">

            <div class="grid md:grid-cols-2 gap-16 items-center">

                {{-- 2 Gambar --}}
                <div class="grid grid-cols-2 gap-2">

                    <div class="rounded-xl overflow-hidden aspect-square shadow-md">
                        <img src="{{ asset('assets/images/fathul-abrar-T-qI_MI2EMA-unsplash.avif') }}"
                            alt="Makanan khas dengan penyajian menarik"
                            loading="lazy"
                            class="w-full h-full object-cover">
                    </div>

                    <div class="rounded-xl overflow-hidden aspect-square shadow-md">
                        <img src="{{ asset('assets/images/michele-blackwell-rAyCBQTH7ws-unsplash.avif') }}"
                            alt="Olahan makanan sehat"
                            loading="lazy"
                            class="w-full h-full object-cover">
                    </div>

                </div>

                {{-- Text --}}
                <div class="space-y-6">

                    <h2 class="text-3xl font-bold text-gray-950 uppercase tracking-wide">
                        VISI
                    </h2>

                    <p class="text-xs text-gray-950 font-normal leading-relaxed">
                    Lorem ipsum dolor sit amet consectetur adipiscing elit. Vitae pellentesque sem placerat in id cursus mi. Tempus leo eu aenean sed diam urna tempor. Nec metus bibendum egestas iaculis massa nisl malesuada. Ut hendrerit semper vel class aptent taciti sociosqu. Conubia nostra inceptos himenaeos orci varius natoque penatibus. Montes nascetur ridiculus mus donec rhoncus eros lobortis. Maximus eget fermentum odio phasellus non purus est. Vestibulum fusce dictum risus blandit quis suspendisse aliquet. Ante condimentum neque at luctus nibh finibus facilisis. Ligula congue sollicitudin erat viverra ac tincidunt nam. Euismod quam justo lectus commodo augue arcu dignissim.
                    </p>

                </div>

            </div>

        </div>
    </section>

    {{-- MISI --}}
    <section class="bg-white py-20">
        <div class="container mx-auto px-12">

            <div class="grid md:grid-cols-2 gap-16 items-center">

                {{-- Text --}}
                <div class="space-y-6">

                    <h2 class="text-3xl font-bold text-gray-950 uppercase tracking-wide">
                        MISI
                    </h2>

                    <p class="text-xs text-gray-950 font-normal leading-relaxed">
                    Lorem ipsum dolor sit amet consectetur adipiscing elit. Vitae pellentesque sem placerat in id cursus mi. Tempus leo eu aenean sed diam urna tempor. Nec metus bibendum egestas iaculis massa nisl malesuada. Ut hendrerit semper vel class aptent taciti sociosqu. Conubia nostra inceptos himenaeos orci varius natoque penatibus. Montes nascetur ridiculus mus donec rhoncus eros lobortis. Maximus eget fermentum odio phasellus non purus est. Vestibulum fusce dictum risus blandit quis suspendisse aliquet. Ante condimentum neque at luctus nibh finibus facilisis. Ligula congue sollicitudin erat viverra ac tincidunt nam. Euismod quam justo lectus commodo augue arcu dignissim.
                    </p>

                </div>

                {{-- Gambar Landscape --}}
                <div class="rounded-xl overflow-hidden h-64 shadow-md">

                    <img src="{{ asset('assets/images/sanket-shah-SVA7TyHxojY-unsplash.avif') }}"
                        alt="Penyajian hidangan Nusantara"
                        loading="lazy"
                        class="w-full h-full object-cover">

                </div>

            </div>

        </div>
    </section>
@endsection