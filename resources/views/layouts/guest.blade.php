<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="csrf-token" content="{{ csrf_token() }}">

        <title>{{ config('app.name', 'Tasty Food Admin') }}</title>

        <!-- Fonts: Inter -->
        <link rel="preconnect" href="https://fonts.googleapis.com">
        <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
        <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">

        <!-- Scripts -->
        @vite(['resources/css/app.css', 'resources/js/app.js'])

        <style>
            body { font-family: 'Inter', sans-serif; }
        </style>
    </head>
    <body class="bg-[#0a0a0a] text-gray-100 antialiased selection:bg-amber-500 selection:text-black">
        <div class="min-h-screen flex flex-col justify-center items-center px-4 sm:px-6 py-12">
            
            <!-- Branding Header -->
            <div class="flex items-center gap-3 mb-8">
                <div class="w-10 h-10 rounded-xl bg-amber-500/20 border border-amber-500/30 flex items-center justify-center">
                    <svg class="w-6 h-6 text-amber-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M17.657 18.657A8 8 0 016.343 7.343S7 9 9 10c0-2 .5-5 2.986-7C14 5 16.09 5.777 17.656 7.343A7.975 7.975 0 0120 13a7.975 7.975 0 01-2.343 5.657z"/>
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M9.879 16.121A3 3 0 1012.015 11L11 14H9c0 .768.293 1.536.879 2.121z"/>
                    </svg>
                </div>
                <div>
                    <h1 class="text-lg font-bold text-white leading-none">Tasty Food</h1>
                    <p class="text-xs text-white/40 mt-1">Admin Content Management System</p>
                </div>
            </div>

            <!-- Card Box -->
            <div class="w-full sm:max-w-md bg-white/[0.02] border border-white/10 p-6 sm:p-8 rounded-2xl shadow-2xl backdrop-blur-sm">
                {{ $slot }}
            </div>

            <!-- Footer -->
            <p class="mt-8 text-center text-xs text-white/30">
                &copy; {{ date('Y') }} Tasty Food. All rights reserved.
            </p>
        </div>
    </body>
</html>