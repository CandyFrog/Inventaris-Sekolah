<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>{{ config('app.name', 'Laravel') }}</title>

    <!-- Fonts -->
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=figtree:400,500,600&display=swap" rel="stylesheet" />

    <!-- Scripts -->
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>

<body class="font-sans antialiased">
    <div class="min-h-screen relative overflow-hidden flex flex-col">
        <!-- Vintage Grain Overlay -->
        <div class="fixed inset-0 pointer-events-none opacity-20 z-50 mix-blend-multiply"
            style="background-image: url('https://www.transparenttextures.com/patterns/cream-paper.png');"></div>

        <!-- Floral Decor Top Left -->
        <div class="fixed top-0 left-0 w-64 h-64 opacity-10 pointer-events-none -translate-x-1/4 -translate-y-1/4 z-0">
            <svg viewBox="0 0 200 200" xmlns="http://www.w3.org/2000/svg">
                <path fill="#8FBC8F"
                    d="M44.7,-76.4C58.9,-69.2,71.8,-59.1,79.6,-46.9C87.4,-34.7,90.1,-20.4,89.1,-6.6C88.1,7.2,83.4,20.5,75.4,32.4C67.4,44.3,56.1,54.8,43.6,63.3C31.1,71.8,17.4,78.3,2.9,73.3C-11.6,68.3,-26.9,51.8,-38.4,38.6C-49.9,25.4,-57.6,15.5,-61.6,3.4C-65.6,-8.7,-65.9,-23,-58.5,-34C-51.1,-45,-36,-52.7,-21.9,-59.9C-7.8,-67.1,5.3,-73.8,17.9,-75.6C30.5,-77.4,42.6,-74.3,44.7,-76.4Z"
                    transform="translate(100 100)" />
            </svg>
        </div>

        @include('layouts.navigation')

        @include('components.flash-messages')

        <!-- Page Content -->
        <main class="flex-grow relative z-10">
            {{ $slot }}
        </main>

        <footer class="py-6 text-center text-[#556B2F] text-sm font-serif opacity-60">
            &copy; {{ date('Y') }} Inventaris Sekolah. Est. 2026.
        </footer>
    </div>
</body>

</html>