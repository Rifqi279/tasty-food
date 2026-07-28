<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Tasty Food CMS')</title>

    {{-- Google Fonts: Inter --}}
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">

    @vite(['resources/css/app.css', 'resources/js/app.js'])

    @php
        $routePageTitles = [
            'admin.dashboard'     => 'Dashboard',
            'admin.profil'        => 'Profil Perusahaan',
            'admin.berita'        => 'Data Berita',
            'admin.berita.create' => 'Tambah Berita',
            'admin.berita.edit'   => 'Edit Berita',
            'admin.galeri'        => 'Data Galeri',
            'admin.galeri.create' => 'Tambah Galeri',
            'admin.galeri.edit'   => 'Edit Galeri',
            'admin.menu'          => 'Data Menu',
            'admin.menu.create'   => 'Tambah Menu',
            'admin.menu.edit'     => 'Edit Menu',
            'admin.pesan'         => 'Pesan Masuk',
            'admin.pesan.show'    => 'Detail Pesan',
        ];
        $currentRouteName = request()->route()?->getName() ?? '';
        $autoPageTitle = $routePageTitles[$currentRouteName] ?? 'Dashboard';
    @endphp

    <style>
        body { font-family: 'Inter', sans-serif; }

        /* Sidebar transition */
        #sidebar {
            transition: transform 0.25s ease, width 0.25s ease;
        }

        /* Scrollbar sidebar */
        #sidebar::-webkit-scrollbar { width: 4px; }
        #sidebar::-webkit-scrollbar-track { background: transparent; }
        #sidebar::-webkit-scrollbar-thumb { background: rgba(255,255,255,0.1); border-radius: 2px; }

        /* Active menu item */
        .nav-item-active {
            background: rgba(255,255,255,0.1);
            border-left: 2px solid #f59e0b;
            color: #ffffff;
        }

        /* Inactive menu item */
        .nav-item {
            border-left: 2px solid transparent;
            color: rgba(255,255,255,0.6);
            transition: all 0.2s ease;
        }

        .nav-item:hover {
            background: rgba(255,255,255,0.06);
            color: rgba(255,255,255,0.9);
            border-left-color: rgba(255,255,255,0.2);
        }

        /* Overlay */
        #sidebar-overlay {
            transition: opacity 0.25s ease;
        }
    </style>
</head>

<body class="bg-gray-50 text-gray-900 antialiased">

    {{-- Sidebar Overlay (Mobile) --}}
    <div id="sidebar-overlay"
        class="fixed inset-0 bg-black/50 z-20 hidden lg:hidden"
        onclick="closeSidebar()">
    </div>

    <div class="flex h-screen overflow-hidden">

        {{-- ===================== SIDEBAR ===================== --}}
        <aside id="sidebar"
            class="fixed top-0 left-0 z-30 h-full w-64 flex-shrink-0 flex flex-col overflow-y-auto
                   -translate-x-full lg:translate-x-0 lg:sticky lg:top-0 lg:h-screen lg:z-auto
                   bg-[#0a0a0a]">

            {{-- Logo --}}
            <div class="flex items-center gap-3 px-6 py-5 border-b border-white/10">

                {{-- Icon --}}
                <div class="flex-shrink-0 w-9 h-9 rounded-xl bg-amber-500/20 flex items-center justify-center">
                    <svg class="w-5 h-5 text-amber-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M17.657 18.657A8 8 0 016.343 7.343S7 9 9 10c0-2 .5-5 2.986-7C14 5 16.09 5.777 17.656 7.343A7.975 7.975 0 0120 13a7.975 7.975 0 01-2.343 5.657z"/>
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M9.879 16.121A3 3 0 1012.015 11L11 14H9c0 .768.293 1.536.879 2.121z"/>
                    </svg>
                </div>

                {{-- Text --}}
                <div>
                    <p class="text-white font-semibold text-sm leading-tight">Tasty Food</p>
                    <p class="text-white/40 text-xs">Admin CMS</p>
                </div>

                {{-- Close button (mobile) --}}
                <button onclick="closeSidebar()"
                    class="ml-auto lg:hidden text-white/40 hover:text-white/70 transition-colors">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
                    </svg>
                </button>
            </div>

            {{-- Navigation --}}
            <nav class="flex-1 px-3 py-5 space-y-1">

                {{-- Grup: Umum --}}
                <p class="px-3 mb-2 text-xs font-medium text-white/25 uppercase tracking-widest">Umum</p>

                {{-- Dashboard --}}
                <a href="{{ route('admin.dashboard') }}"
                    class="nav-item {{ request()->routeIs('admin.dashboard') ? 'nav-item-active' : '' }}
                    flex items-center gap-3 px-3 py-2.5 rounded-lg text-sm font-medium">
                    <svg class="w-4 h-4 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6"/>
                    </svg>
                    Dashboard
                </a>

                {{-- Profil --}}
                <a href="{{ route('admin.profil') }}"
                    class="nav-item {{ request()->routeIs('admin.profil*') ? 'nav-item-active' : '' }}
                    flex items-center gap-3 px-3 py-2.5 rounded-lg text-sm font-medium">
                    <svg class="w-4 h-4 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"/>
                    </svg>
                    Profil Perusahaan
                </a>

                {{-- Separator --}}
                <div class="pt-4 pb-1">
                    <p class="px-3 mb-2 text-xs font-medium text-white/25 uppercase tracking-widest">Konten</p>
                </div>

                {{-- Berita --}}
                <a href="{{ route('admin.berita') }}"
                    class="nav-item {{ request()->routeIs('admin.berita*') ? 'nav-item-active' : '' }}
                    flex items-center gap-3 px-3 py-2.5 rounded-lg text-sm font-medium">
                    <svg class="w-4 h-4 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M19 20H5a2 2 0 01-2-2V6a2 2 0 012-2h10a2 2 0 012 2v1m2 13a2 2 0 01-2-2V7m2 13a2 2 0 002-2V9a2 2 0 00-2-2h-2m-4-3H9M7 16h6M7 8h6v4H7V8z"/>
                    </svg>
                    Berita
                </a>

                {{-- Galeri --}}
                <a href="{{ route('admin.galeri') }}"
                    class="nav-item {{ request()->routeIs('admin.galeri*') ? 'nav-item-active' : '' }}
                    flex items-center gap-3 px-3 py-2.5 rounded-lg text-sm font-medium">
                    <svg class="w-4 h-4 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"/>
                    </svg>
                    Galeri
                </a>

                {{-- Menu --}}
                <a href="{{ route('admin.menu') }}"
                    class="nav-item {{ request()->routeIs('admin.menu*') ? 'nav-item-active' : '' }}
                    flex items-center gap-3 px-3 py-2.5 rounded-lg text-sm font-medium">
                    <svg class="w-4 h-4 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"/>
                    </svg>
                    Menu Makanan
                </a>

                {{-- Separator --}}
                <div class="pt-4 pb-1">
                    <p class="px-3 mb-2 text-xs font-medium text-white/25 uppercase tracking-widest">Interaksi</p>
                </div>

                {{-- Pesan --}}
                <a href="{{ route('admin.pesan') }}"
                    class="nav-item {{ request()->routeIs('admin.pesan*') ? 'nav-item-active' : '' }}
                    flex items-center gap-3 px-3 py-2.5 rounded-lg text-sm font-medium">
                    <svg class="w-4 h-4 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/>
                    </svg>
                    Pesan Masuk
                </a>

            </nav>

            {{-- Bottom: Lihat Website & Logout --}}
            <div class="px-3 py-4 border-t border-white/10 space-y-1">
                <a href="{{ url('/') }}" target="_blank"
                    class="flex items-center gap-3 px-3 py-2.5 rounded-lg text-sm font-medium
                           text-white/40 hover:text-white/70 hover:bg-white/5 transition-all duration-200">
                    <svg class="w-4 h-4 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M10 6H6a2 2 0 00-2 2v10a2 2 0 002 2h10a2 2 0 002-2v-4M14 4h6m0 0v6m0-6L10 14"/>
                    </svg>
                    Lihat Website
                </a>

                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button type="submit"
                        class="w-full flex items-center gap-3 px-3 py-2.5 rounded-lg text-sm font-medium
                               text-red-400 hover:text-red-300 hover:bg-red-500/10 transition-all duration-200">
                        <svg class="w-4 h-4 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1"/>
                        </svg>
                        Logout
                    </button>
                </form>
            </div>

        </aside>
        {{-- =================== END SIDEBAR =================== --}}


        {{-- =================== MAIN AREA =================== --}}
        <div class="flex-1 flex flex-col min-w-0 overflow-y-auto">

            {{-- =================== TOPBAR =================== --}}
            <header class="sticky top-0 z-10 bg-white border-b border-gray-200 h-16 flex items-center px-6 gap-4">

                {{-- Hamburger (Mobile) --}}
                <button onclick="openSidebar()"
                    class="lg:hidden flex-shrink-0 p-2 -ml-2 rounded-lg text-gray-500 hover:bg-gray-100 hover:text-gray-700 transition-colors">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"/>
                    </svg>
                </button>

                {{-- Page Title --}}
                <div class="flex-1 min-w-0">
                    <h1 class="text-sm font-semibold text-gray-900 truncate">
                        @yield('page-title', $autoPageTitle)
                    </h1>
                    <p class="text-xs text-gray-400 hidden sm:block">Tasty Food &mdash; Admin Panel</p>
                </div>

                {{-- Right Section --}}
                <div class="flex items-center gap-3 flex-shrink-0">

                    {{-- Lihat Website (Desktop Only) --}}
                    <a href="{{ url('/') }}" target="_blank"
                        class="hidden md:inline-flex items-center gap-2 text-xs font-medium text-gray-500
                               hover:text-gray-800 border border-gray-200 hover:border-gray-400
                               rounded-lg px-3 py-2 transition-all duration-200">
                        <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M10 6H6a2 2 0 00-2 2v10a2 2 0 002 2h10a2 2 0 002-2v-4M14 4h6m0 0v6m0-6L10 14"/>
                        </svg>
                        Lihat Website
                    </a>

                    {{-- Divider --}}
                    <div class="hidden md:block h-6 w-px bg-gray-200"></div>

                    {{-- Admin Avatar --}}
                    <div class="flex items-center gap-2.5">
                        <div class="w-8 h-8 rounded-full bg-gray-900 flex items-center justify-center flex-shrink-0">
                            <span class="text-xs font-semibold text-white">A</span>
                        </div>
                        <div class="hidden sm:block">
                            <p class="text-xs font-semibold text-gray-800 leading-tight">Administrator</p>
                            <p class="text-xs text-gray-400">Tasty Food</p>
                        </div>
                    </div>

                </div>
            </header>
            {{-- =================== END TOPBAR =================== --}}

            {{-- =================== CONTENT =================== --}}
            <main class="flex-1 p-6 lg:p-8 overflow-x-hidden">
                @yield('content')
            </main>
            {{-- =================== END CONTENT =================== --}}

        </div>
        {{-- =================== END MAIN AREA =================== --}}

    </div>

    {{-- JavaScript: Sidebar Toggle --}}
    <script>
        const sidebar = document.getElementById('sidebar');
        const overlay = document.getElementById('sidebar-overlay');

        function openSidebar() {
            sidebar.classList.remove('-translate-x-full');
            overlay.classList.remove('hidden');
            document.body.style.overflow = 'hidden';
        }

        function closeSidebar() {
            sidebar.classList.add('-translate-x-full');
            overlay.classList.add('hidden');
            document.body.style.overflow = '';
        }

        // Close sidebar on resize to desktop
        window.addEventListener('resize', function () {
            if (window.innerWidth >= 1024) {
                overlay.classList.add('hidden');
                document.body.style.overflow = '';
            }
        });
    </script>

</body>

</html>