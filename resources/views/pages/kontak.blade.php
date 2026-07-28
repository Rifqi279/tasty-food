@extends('layouts.app')
@section('page_title', 'Kontak Kami')

@section('content')

{{-- Contact --}}
<section class="bg-white py-20 overflow-hidden">
    <div class="container mx-auto px-6 lg:px-12">

        <h2 class="pb-8 text-left text-2xl lg:text-3xl font-bold uppercase tracking-wide mb-6 text-gray-950" data-aos="fade-up" data-aos-duration="800">
            KONTAK KAMI
        </h2>
        
        @if(session('success'))
            <div class="mb-5 rounded-lg bg-green-100 p-4 text-sm text-green-700" data-aos="fade-down" data-aos-duration="600">
                {{ session('success') }}
            </div>
        @endif

        {{-- Form --}}
    <form action="{{ route('kontak.store') }}" method="POST" class="space-y-6">
        @csrf

        <div class="grid grid-cols-1 md:grid-cols-2 gap-4 md:gap-2">

            {{-- Kiri --}}
            <div class="space-y-2" data-aos="fade-right" data-aos-duration="800">

                <input
                    type="text"
                    name="subjek"
                    value="{{ old('subjek') }}"
                    placeholder="Subject"
                    class="w-full rounded-xl border border-gray-950 px-5 py-5 text-xs shadow-sm focus:ring-2 focus:ring-amber-500 focus:outline-none transition-all duration-200">

                <input
                    type="text"
                    name="nama"
                    value="{{ old('nama') }}"
                    placeholder="Name"
                    class="w-full rounded-xl border border-gray-950 px-5 py-5 text-xs shadow-sm focus:ring-2 focus:ring-amber-500 focus:outline-none transition-all duration-200">

                <input
                    type="email"
                    name="email"
                    value="{{ old('email') }}"
                    placeholder="Email"
                    class="w-full rounded-xl border border-gray-950 px-5 py-5 text-xs shadow-sm focus:ring-2 focus:ring-amber-500 focus:outline-none transition-all duration-200">

            </div>

            {{-- Kanan --}}
            <div data-aos="fade-left" data-aos-duration="800" data-aos-delay="100">
                <textarea
                    name="pesan"
                    rows="9"
                    placeholder="Message"
                    class="w-full h-full resize-none rounded-xl border border-gray-950 px-5 py-4 text-xs shadow-sm focus:ring-2 focus:ring-amber-500 focus:outline-none transition-all duration-200">{{ old('pesan') }}</textarea>
            </div>

        </div>

        @if ($errors->any())
            <div class="mb-5 rounded-lg bg-red-100 p-4 text-sm text-red-700" data-aos="fade-down" data-aos-duration="600">
                <ul>
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <button
            type="submit"
            class="w-full rounded-xl bg-black py-4 text-xs font-bold uppercase tracking-widest text-white transition-all duration-300 hover:bg-gray-800 hover:-translate-y-0.5 active:scale-[0.99] shadow-md hover:shadow-lg cursor-pointer"
            data-aos="fade-up"
            data-aos-duration="800"
            data-aos-delay="200">
            KIRIM
        </button>

    </form>

        {{-- Contact Info --}}
        <div class="grid grid-cols-1 md:grid-cols-3 gap-10 text-center pt-20">

            {{-- Email --}}
            <div class="group flex flex-col items-center" data-aos="zoom-in" data-aos-duration="800" data-aos-delay="100">
                <div class="flex h-20 w-20 items-center justify-center rounded-full bg-black group-hover:bg-amber-500 group-hover:scale-110 transition-all duration-300 shadow-md">
                    <img src="{{ asset('assets/images/ic_markunread_24px@2x.avif') }}" alt="Email" class="w-6 h-6 object-contain">
                </div>

                <h4 class="mt-5 text-sm font-bold uppercase tracking-wider text-gray-950">
                    Email
                </h4>

                <p class="mt-2 text-xs text-gray-500">
                    {{ $profil->email }}
                </p>
            </div>

            {{-- Phone --}}
            <div class="group flex flex-col items-center" data-aos="zoom-in" data-aos-duration="800" data-aos-delay="200">
                <div class="flex h-20 w-20 items-center justify-center rounded-full bg-black group-hover:bg-amber-500 group-hover:scale-110 transition-all duration-300 shadow-md">
                    <img src="{{ asset('assets/images/ic_call_24px@2x.avif') }}" alt="Phone" class="w-6 h-6 object-contain">
                </div>

                <h4 class="mt-5 text-sm font-bold uppercase tracking-wider text-gray-950">
                    Phone
                </h4>

                <p class="mt-2 text-xs text-gray-500">
                    {{ $profil->telepon }}
                </p>
            </div>

            {{-- Location --}}
            <div class="group flex flex-col items-center" data-aos="zoom-in" data-aos-duration="800" data-aos-delay="300">
                <div class="flex h-20 w-20 items-center justify-center rounded-full bg-black group-hover:bg-amber-500 group-hover:scale-110 transition-all duration-300 shadow-md">
                    <img src="{{ asset('assets/images/ic_place_24px@2x.avif') }}" alt="Location" class="w-6 h-6 object-contain">
                </div>

                <h4 class="mt-5 text-sm font-bold uppercase tracking-wider text-gray-950">
                    Location
                </h4>

                <p class="mt-2 text-xs text-gray-500">
                    {{ $profil->alamat }}
                </p>
            </div>

        </div>

    </div>
</section>

{{-- Google Maps --}}
<section class="bg-gray-200 py-20 overflow-hidden">
    <div class="container mx-auto px-6 lg:px-12">

        <div class="overflow-hidden rounded-3xl border border-gray-300 shadow-inner" data-aos="fade-up" data-aos-duration="800">
            <iframe
                class="h-80 lg:h-120 w-full"
                src="{{ $profil->google_maps_url }}"
                frameborder="0"
                scrolling="no"
                loading="lazy"
                allowfullscreen>
            </iframe>
        </div>

    </div>
</section>

@endsection