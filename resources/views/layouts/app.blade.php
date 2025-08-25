<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>Teknik Informatika - Sistem Penjadwalan Matakuliah</title>
    <link rel="icon" type="image/png" href="{{ asset('img/unipma.png') }}">


    <!-- Fonts -->
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=figtree:400,500,600&display=swap" rel="stylesheet" />

    <!-- Scripts -->
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>
    <style>
        .transition-all {
            transition-property: all;
            transition-timing-function: cubic-bezier(0.4, 0, 0.2, 1);
            transition-duration: 300ms;
        }
        .sidebar-overlay {
            display: none;
        }
        @media (max-width: 640px) {
            .sidebar-overlay {
                display: block;
            }
        }
    </style>
</head>
<body x-data="{ sidebarOpen: false, sidebarDesktopOpen: true }" class="flex min-h-screen bg-gray-100">
    <!-- Overlay untuk mobile -->
    <div x-show="sidebarOpen" @click="sidebarOpen = false"
         class="sidebar-overlay fixed inset-0 z-30 bg-black bg-opacity-50 transition-opacity"
         :class="sidebarOpen ? 'opacity-100' : 'opacity-0 pointer-events-none'"
         x-transition:enter="ease-out duration-300"
         x-transition:enter-start="opacity-0"
         x-transition:enter-end="opacity-100"
         x-transition:leave="ease-in duration-200"
         x-transition:leave-start="opacity-100"
         x-transition:leave-end="opacity-0">
    </div>

    @include('components.sidebar')

    <!-- Konten utama -->
    <div class="flex-1 flex flex-col min-h-screen transition-all duration-300"
     :class="{
       'ml-0': !sidebarOpen,
       'ml-64': sidebarOpen,
       'sm:ml-64': sidebarDesktopOpen,
       'sm:ml-16': !sidebarDesktopOpen
     }">

        @include('layouts.navigation')

        @isset($header)
        <header class="bg-white shadow">
            <div class="max-w-7xl mx-auto py-6 px-4 sm:px-6 lg:px-8">
                {{ $header }}
            </div>
        </header>
        @endisset

        <main class="flex-1">
            <div class="py-6">
                <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
                    @yield('content')
                </div>
            </div>
        </main>

        <footer class="bg-white border-t border-gray-200 mt-auto">
            <div class="max-w-7xl mx-auto py-6 px-4 sm:px-6 lg:px-8">
                <p class="text-center text-sm text-gray-500">© {{ date('Y') }} Sistem Informasi Penjadwalan - Teknik Informatika. All rights reserved.</p>
            </div>
        </footer>
    </div>
    @yield('script')
    <script src="https://cdnjs.cloudflare.com/ajax/libs/flowbite/2.3.0/flowbite.min.js"></script>


</body>
</html>
