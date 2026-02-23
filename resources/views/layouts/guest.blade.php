<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>{{ config('app.name', 'Laravel') }}</title>

    <!-- Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>

    <!-- Scripts -->
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>

<body class="font-sans antialiased text-[#2C3E50]">
    <div
        class="min-h-screen flex flex-col sm:justify-center items-center pt-6 sm:pt-0 relative overflow-hidden bg-[#FAF9F6]">

        <!-- Vintage Grain Overlay -->
        <div class="fixed inset-0 pointer-events-none opacity-20 z-0 mix-blend-multiply"
            style="background-image: url('https://www.transparenttextures.com/patterns/cream-paper.png');"></div>

        <!-- Floral Borders -->
        <div class="fixed top-0 left-0 w-64 h-64 opacity-20 pointer-events-none -translate-x-10 -translate-y-10">
            <svg viewBox="0 0 200 200" xmlns="http://www.w3.org/2000/svg">
                <path fill="#8FBC8F"
                    d="M44.7,-76.4C58.9,-69.2,71.8,-59.1,79.6,-46.9C87.4,-34.7,90.1,-20.4,89.1,-6.6C88.1,7.2,83.4,20.5,75.4,32.4C67.4,44.3,56.1,54.8,43.6,63.3C31.1,71.8,17.4,78.3,2.9,73.3C-11.6,68.3,-26.9,51.8,-38.4,38.6C-49.9,25.4,-57.6,15.5,-61.6,3.4C-65.6,-8.7,-65.9,-23,-58.5,-34C-51.1,-45,-36,-52.7,-21.9,-59.9C-7.8,-67.1,5.3,-73.8,17.9,-75.6C30.5,-77.4,42.6,-74.3,44.7,-76.4Z"
                    transform="translate(100 100)" />
            </svg>
        </div>
        <div
            class="fixed bottom-0 right-0 w-64 h-64 opacity-20 pointer-events-none translate-x-10 translate-y-10 rotate-180">
            <svg viewBox="0 0 200 200" xmlns="http://www.w3.org/2000/svg">
                <path fill="#8FBC8F"
                    d="M44.7,-76.4C58.9,-69.2,71.8,-59.1,79.6,-46.9C87.4,-34.7,90.1,-20.4,89.1,-6.6C88.1,7.2,83.4,20.5,75.4,32.4C67.4,44.3,56.1,54.8,43.6,63.3C31.1,71.8,17.4,78.3,2.9,73.3C-11.6,68.3,-26.9,51.8,-38.4,38.6C-49.9,25.4,-57.6,15.5,-61.6,3.4C-65.6,-8.7,-65.9,-23,-58.5,-34C-51.1,-45,-36,-52.7,-21.9,-59.9C-7.8,-67.1,5.3,-73.8,17.9,-75.6C30.5,-77.4,42.6,-74.3,44.7,-76.4Z"
                    transform="translate(100 100)" />
            </svg>
        </div>

        <div class="z-10 mb-8 text-center animate-fade-in-up">
            <a href="/" class="group flex flex-col items-center gap-3">
                <div
                    class="w-16 h-16 bg-[#2F4F4F] rounded-full flex items-center justify-center text-[#FAF9F6] font-serif text-3xl border-4 border-[#8FBC8F] group-hover:scale-110 transition-transform shadow-lg">
                    I
                </div>
                <span class="font-serif text-3xl text-[#2F4F4F] tracking-wide mt-2">
                    Inventaris<span class="text-[#8FBC8F]">Sekolah</span>
                </span>
            </a>
        </div>

        <!-- Login Card as Vintage Invitation -->
        <div class="w-full sm:max-w-md mt-6 px-10 py-12 bg-[#FAF9F6] border-2 border-[#8FBC8F]/30 shadow-2xl relative z-10 animate-fade-in-up delay-100"
            style="box-shadow: 0 0 0 8px #F4E4BC inset;">
            <!-- Corner Decorations -->
            <div class="absolute top-2 left-2 w-4 h-4 border-l-2 border-t-2 border-[#556B2F]"></div>
            <div class="absolute top-2 right-2 w-4 h-4 border-r-2 border-t-2 border-[#556B2F]"></div>
            <div class="absolute bottom-2 left-2 w-4 h-4 border-l-2 border-b-2 border-[#556B2F]"></div>
            <div class="absolute bottom-2 right-2 w-4 h-4 border-r-2 border-b-2 border-[#556B2F]"></div>

            {{ $slot }}
        </div>

        <div class="mt-8 text-center text-[#556B2F] text-xs font-serif italic z-10 opacity-70">
            Est. 2026 - Menjaga Pengetahuan & Aset
        </div>
    </div>
</body>

</html>