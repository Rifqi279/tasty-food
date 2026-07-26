<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Tasty Food CMS')</title>

    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>

<body class="bg-gray-100 text-gray-950">

    <div class="flex min-h-screen">

        @php
        $menuClass = 'block py-2 px-4 rounded transition-all duration-200 hover:bg-gray-800 hover:translate-x-1';
        $activeClass = 'bg-gray-800 font-semibold';
        @endphp

        {{-- Sidebar --}}
        <aside class="w-48 bg-black text-white flex flex-col">

        {{--Logo--}}
        <div class="p-6 border-b border-gray-800">
            <h1 class="text-2xl font-bold text-white">Tasty Food CMS</h1>
        </div>

        {{--Menu--}}
        <nav class="flex-1 p-6">
            <ul class="space-y-4">
                <li>
                    <a href="{{ route('admin.dashboard') }}" class="{{ $menuClass }} {{ request()->routeIs('admin.dashboard') ? $activeClass : '' }}">
                        Dashboard
                    </a>
                </li>
                <li>
                    <a href="{{ route('admin.profil') }}" class="{{ $menuClass }} {{ request()->routeIs('admin.profil*') ? $activeClass : '' }}">
                        Profil
                    </a>
                </li>
                <li>
                    <a href="{{ route('admin.berita') }}" class="{{ $menuClass }} {{ request()->routeIs('admin.berita*') ? $activeClass : '' }}">
                        Berita
                    </a>
                </li>
                <li>
                    <a href="{{ route('admin.galeri') }}" class="{{ $menuClass }} {{ request()->routeIs('admin.galeri*') ? $activeClass : '' }}">
                        Galeri
                    </a>
                </li>
                <li>
                    <a href="{{ route('admin.menu') }}" class="{{ $menuClass }} {{ request()->routeIs('admin.menu*') ? $activeClass : '' }}">
                        Menu
                    </a>
                </li>
                <li>
                    <a href="{{ route('admin.pesan') }}" class="{{ $menuClass }} {{ request()->routeIs('admin.pesan*') ? $activeClass : '' }}">
                        Pesan
                    </a>
                </li>
            </ul>
        </nav>
        </aside>

        {{-- Content --}}
        <div class="flex-1 flex flex-col">

            {{-- Navbar --}}
        <header class="bg-white shadow h-16 flex items-center justify-between px-6">

            {{-- Judul Halaman --}}
            <div>
                <h2 class="text-xl font-semibold">
                    @yield('page-title', 'Dashboard')
                </h2>
            </div>

            {{-- Admin --}}
            <div>
                <span class="text-gray-600">
                    Admin
                </span>
            </div>

        </header>

            {{-- Main --}}
            <main class="flex-1 p-6 overflow-y-auto">
                @yield('content')
            </main>

        </div>

    </div>

</body>

</html>