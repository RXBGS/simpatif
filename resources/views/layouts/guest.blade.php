<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <title>Teknik Informatika - Sistem Penjadwalan Matakuliah</title>
        <link rel="icon" type="image/png" href="{{ asset('img/unipma.png') }}">

        @vite(['resources/css/app.css', 'resources/js/app.js'])

    </head>
    <body class="relative min-h-screen flex flex-col items-center justify-center overflow-hidden text-white">

        <!-- Layer Gambar dengan Overlay -->
        <div class="absolute inset-0">
            <img src="{{ asset('img/background_login.png') }}" alt="Background" class="w-full h-full object-cover" />
            <div class="absolute inset-0 bg-black/60"></div>
        </div>

        <!-- Logo dan Teks -->
        <div class="relative flex flex-col items-center mb-2 font-sans">
        <img src="{{ asset('img/unipma.png') }}"
            alt="Logo"
            class="w-16 h-16 mb-3 drop-shadow-lg">

        <h2 class="font-md text-3xl">
            Sistem Penjadwalan Matakuliah
        </h2>
        <h4 class="font-sm text-lg">
            Universitas PGRI Madiun
        </h4>
        </div>

        <!-- Form -->
        <div class="relative z-10 w-full max-w-md ">
            {{ $slot }}
        </div>

    </body>
</html>
