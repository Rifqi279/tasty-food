<!DOCTYPE html>
<html lang="en">
<head>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tasty Food</title>
    
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Montserrat:wght@300;400;500;600;700;900&display=swap" rel="stylesheet">

    <style>
        @layer base {
            :root {
                --font-sans: 'Montserrat', sans-serif;
            }
        }
        
        /* Cadangan: Paksa body menggunakan font-sans yang sudah kita timpa */
        body {
            font-family: 'Montserrat', sans-serif !important;
        }
    </style>
</head>
<body class="bg-gray-50 text-gray-800 font-sans antialiased">

    @if(!Route::is('home'))
    <header class="relative bg-cover bg-center h-100 flex flex-col justify-center py-6 px-12 text-white" style="background-image: url('{{ asset('assets/images/' . $profil->banner_image) }}');">
        <div class="absolute inset-0 bg-black/40 z-0"></div>
        
        <div class="absolute top-8 left-12 right-12 z-10 flex justify-between items-center">
            <span class="text-2xl font-bold tracking-normal text-white">{{ $profil->nama_perusahaan }}</span>
            <nav class="hidden md:flex items-center space-x-8 text-xs font-bold uppercase tracking-widest text-gray-white">
                <a href="{{ route('home') }}" class="hover:text-white">Home</a>
                <a href="{{ route('tentang') }}" class="hover:text-white">Tentang</a>
                <a href="{{ route('berita') }}" class="hover:text-white">Berita</a>
                <a href="{{ route('galeri') }}" class="hover:text-white">Galeri</a>
                <a href="{{ route('kontak') }}" class="hover:text-white">Kontak</a>
            </nav>
        </div>
        
        <h1 class="text- relative z-10 text-4xl font-black uppercase tracking-wider mb-2">
            @yield('page_title')
        </h1>
    </header>
    @endif

    <main>
        @yield('content')
    </main>

   <footer class="bg-black text-white pt-20 pb-10">
    <div class="container mx-auto px-6 lg:px-16">
        <div class="grid grid-cols-1 md:grid-cols-12 gap-10 pb-12">

            <!-- Tasty Food -->
            <div class="md:col-span-5 space-y-6">
                <h3 class="text-xl font-bold tracking-wide">{{ $profil->nama_perusahaan }}</h3>

                <p class="text-gray-400 text-xs leading-relaxed max-w-xs">
                {{ $profil->footer_description }}
                </p>

                <div class="flex items-center space-x-3 pt-2">
                    <a href="{{ $profil->facebook_url }}" class="hover:opacity-80 transition">
                        <img src="{{ asset('assets/images/001-facebook@2x.avif') }}" alt="Facebook" class="w-8 h-8">
                    </a>
                    <a href="{{ $profil->twitter_url }}" class="hover:opacity-80 transition">
                        <img src="{{ asset('assets/images/002-twitter@2x.avif') }}" alt="Twitter" class="w-8 h-8">
                    </a>
                </div>
            </div>

            <!-- Useful Links -->
            <div class="md:col-span-2 space-y-6">
                <h4 class="text-normal font-bold tracking-wide">Useful Links</h4>
                <ul class="space-y-6 text-xs text-gray-200">
                    <li><a href="#" class="hover:text-white">Blog</a></li>
                    <li><a href="#" class="hover:text-white">Hewan</a></li>
                    <li><a href="#" class="hover:text-white">Galeri</a></li>
                    <li><a href="#" class="hover:text-white">Testimonial</a></li>
                </ul>
            </div>

            <!-- Privacy -->
            <div class="md:col-span-2 space-y-6">
                <h4 class="text-normal font-bold tracking-wide">Privacy</h4>
                <ul class="space-y-6 text-xs text-gray-200">
                    <li><a href="#" class="hover:text-white">Karir</a></li>
                    <li><a href="#" class="hover:text-white">Tentang Kami</a></li>
                    <li><a href="#" class="hover:text-white">Kontak Kami</a></li>
                    <li><a href="#" class="hover:text-white">Servis</a></li>
                </ul>
            </div>

            <!-- Contact -->
            <div class="md:col-span-3 space-y-6">
                <h4 class="text-normal font-bold tracking-wide">
                    Contact Info
                </h4>

                <ul class="space-y-6 text-xs text-gray-200">

                    <li class="flex items-start gap-3">
                        <img src="{{ asset('assets/images/ic_markunread_24px@2x.avif') }}"
                            alt="Email"
                            class="w-3 h-3 object-contain mt-0.5">
                        <span>{{ $profil->email }}</span>
                    </li>

                    <li class="flex items-start gap-3">
                        <img src="{{ asset('assets/images/ic_call_24px@2x.avif') }}"
                            alt="Phone"
                            class="w-3 h-3 object-contain mt-0.5">
                        <span>{{ $profil->telepon }}</span>
                    </li>

                    <li class="flex items-start gap-3">
                        <img src="{{ asset('assets/images/ic_place_24px@2x.avif') }}"
                            alt="Location"
                            class="w-3 h-3 object-contain mt-0.5">
                        <span>{{ $profil->alamat }}</span>
                    </li>

                </ul>
            </div>
        </div>

        <div class="flex justify-center items-center pt-8">
            <p class="text-xs text-gray-500 tracking-wider">
                Copyright © {{ date('Y') }} All Rights Reserved.
            </p>
        </div>
</footer>

</body>
</html>