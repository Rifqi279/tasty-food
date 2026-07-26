@extends('layouts.app')
@section('page_title', 'Tentang Kami')

@section('content')

    {{-- About Tasty Food --}}
    <section class="bg-gray-200 py-20">
        <div class="container mx-auto px-12">

            <div class="flex flex-col md:flex-row gap-12 items-center">

                <div class="md:w-1/2 space-y-6">
                    <h2 class="text-3xl font-bold text-gray-950 uppercase tracking-wide">
                        {{ $profil->nama_perusahaan }}
                    </h2>

                    @php
                        $paragraf = preg_split('/\R{2,}/', trim($profil->tentang_lengkap));
                    @endphp


                    @if(isset($paragraf[0]))
                        <p class="text-sm font-bold leading-relaxed text-gray-950">
                            {{ $paragraf[0] }}
                        </p>
                    @endif

                    @if(isset($paragraf[1]))
                        <p class="mt-6 text-sm font-normal leading-relaxed text-gray-950">
                            {{ $paragraf[1] }}
                        </p>
                    @endif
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
                    {{ $profil->visi }}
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
                    {{ $profil->misi }}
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