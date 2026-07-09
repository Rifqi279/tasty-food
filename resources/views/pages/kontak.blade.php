@extends('layouts.app')
@section('page_title', 'Kontak Kami')

@section('content')

{{-- Contact --}}
<section class="bg-white py-20">
    <div class="container mx-auto px-12">

        <h2 class="pb-8 text-left text-3xl font-bold uppercase tracking-wide mb-6 text-gray-950">
            KONTAK KAMI
        </h2>

        {{-- Form --}}
    <form action="#" method="GET" class="space-y-6">

        <div class="grid grid-cols-2 gap-2">

            {{-- Kiri --}}
            <div class="space-y-2">

                <input
                    type="text"
                    placeholder="Subject"
                    class="w-full rounded-xl border border-gray-950 px-5 py-5 text-xs shadow-sm">

                <input
                    type="text"
                    placeholder="Name"
                    class="w-full rounded-xl border border-gray-950 px-5 py-5 text-xs shadow-sm">

                <input
                    type="email"
                    placeholder="Email"
                    class="w-full rounded-xl border border-gray-950 px-5 py-5 text-xs shadow-sm">

            </div>

            {{-- Kanan --}}
            <div>
                <textarea
                    rows="9"
                    placeholder="Message"
                    class="w-full h-full resize-none rounded-xl border border-gray-950 px-5 py-4 text-xs shadow-sm"></textarea>
            </div>

        </div>

        <button
            type="button"
            class="w-full rounded-xl bg-black py-4 text-xs font-bold uppercase tracking-widest text-white transition hover:bg-gray-800">
            KIRIM
        </button>

    </form>

        {{-- Contact Info --}}
        <div class="grid grid-cols-3 gap-10 text-center pt-20">

            {{-- Email --}}
            <div class="flex flex-col items-center">
                <div class="flex h-20 w-20 items-center justify-center rounded-full bg-black">
                    <img src="{{ asset('assets/images/ic_markunread_24px@2x.avif') }}" alt="Email" class="w-6 h-6 object-contain">
                </div>

                <h4 class="mt-5 text-sm font-bold uppercase tracking-wider">
                    Email
                </h4>

                <p class="mt-2 text-xs text-gray-500">
                    tastyfood@gmail.com
                </p>
            </div>

            {{-- Phone --}}
            <div class="flex flex-col items-center">
                <div class="flex h-20 w-20 items-center justify-center rounded-full bg-black">
                    <img src="{{ asset('assets/images/ic_call_24px@2x.avif') }}" alt="Phone" class="w-6 h-6 object-contain">
                </div>

                <h4 class="mt-5 text-sm font-bold uppercase tracking-wider">
                    Phone
                </h4>

                <p class="mt-2 text-xs text-gray-500">
                    +62 812 3456 7890
                </p>
            </div>

            {{-- Location --}}
            <div class="flex flex-col items-center">
                <div class="flex h-20 w-20 items-center justify-center rounded-full bg-black">
                    <img src="{{ asset('assets/images/ic_place_24px@2x.avif') }}" alt="Location" class="w-6 h-6 object-contain">
                </div>

                <h4 class="mt-5 text-sm font-bold uppercase tracking-wider">
                    Location
                </h4>

                <p class="mt-2 text-xs text-gray-500">
                    Bandung, Indonesia
                </p>
            </div>

        </div>

    </div>
</section>

{{-- Google Maps --}}
<section class="bg-gray-200 py-20">
    <div class="container mx-auto px-12">

        <div class="overflow-hidden rounded-3xl border border-gray-300 shadow-inner">
            <iframe
                class="h-120 w-full"
                src="https://maps.google.com/maps?q=bandung&t=&z=13&ie=UTF-8&iwloc=&output=embed"
                frameborder="0"
                scrolling="no">
            </iframe>
        </div>

    </div>
</section>

@endsection