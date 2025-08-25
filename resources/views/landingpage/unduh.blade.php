<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Teknik Informatika - Sistem Penjadwalan Matakuliah</title>
    <link rel="icon" href="{{ asset('img/unipma.png') }}" type="image/png">
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</head>
<body class="bg-gray-50">
    <!-- Komponen Navbar -->
    <nav class="bg-white shadow-sm sticky top-0 z-50">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex justify-between h-16">
                <!-- Logo dan Menu Utama -->
                <div class="flex items-center">
                    <!-- Logo -->
                    <div class="flex-shrink-0 flex items-center md:mr-10 lg:mr-40">
                        <img class="h-8 w-auto" src="{{ asset('img/unipma.png') }}" alt="Logo Unipma">
                        <span class="ml-2 text-sm md:text-lg font-semibold text-gray-900 whitespace-nowrap">Sistem Penjadwalan Teknik Informatika </span>
                    </div>

                    <!-- Menu Navigasi -->
                    <div class="hidden sm:flex items-center justify-center space-x-2 md:space-x-4">
                        <a href="{{ route('landingpage.dashboard') }}"
                        class="{{ request()->is('/') ? 'text-gray-900' : ' hover:text-gray-700' }} inline-flex items-center px-1 pt-1 text-xs md:text-sm font-medium">
                        Home
                        </a>
                        <a href="{{ route('landingpage.unduh') }}"
                        class="{{ request()->routeIs('landingpage.unduh') ? 'text-gray-900' : ' hover:text-gray-700' }} inline-flex items-center px-1 pt-1 text-xs md:text-sm font-medium">
                            Jadwal
                        </a>
                        <a href="https://tif.unipma.ac.id/"
                            target="_blank"
                            rel="noopener noreferrer"
                            class="{{ request()->is('/') ? 'text-gray-900' : ' hover:text-gray-700' }} inline-flex items-center px-1 pt-1 text-xs md:text-sm font-medium">
                            Profil
                        </a>
                    </div>
                </div>

                <!-- Menu Kanan (Login) -->
                <div class="hidden sm:ml-6 sm:flex sm:items-center">
                    <a href="{{ route('login') }}" target="_blank" rel="noopener noreferrer" class="text-white bg-gradient-to-r from-blue-500 via-blue-600 to-blue-700 hover:bg-gradient-to-br focus:ring-4 focus:outline-none focus:ring-blue-300 shadow-lg shadow-blue-500/50 font-medium rounded-lg text-xs md:text-sm px-3 md:px-5 py-2 text-center">
                        <i class="fas fa-sign-in-alt mr-1"></i> Login
                    </a>
                </div>

                <!-- Mobile menu button -->
                <div class="-mr-2 flex items-center sm:hidden">
                    <button type="button" class="inline-flex items-center justify-center p-2 rounded-md text-gray-400 hover:text-gray-500 hover:bg-gray-100 focus:outline-none focus:ring-2 focus:ring-inset focus:ring-blue-500" aria-controls="mobile-menu" aria-expanded="false" id="mobile-menu-button">
                        <span class="sr-only">Open main menu</span>
                        <!-- Icon menu burger -->
                        <svg class="block h-6 w-6" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor" aria-hidden="true">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16" />
                        </svg>
                        <!-- Icon X (close) -->
                        <svg class="hidden h-6 w-6" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor" aria-hidden="true">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
                        </svg>
                    </button>
                </div>
            </div>
        </div>

        <!-- Mobile menu -->
        <div class="hidden sm:hidden" id="mobile-menu">
            <div class="pt-2 pb-3 space-y-1">
                <a href="{{ route('landingpage.dashboard') }}" class="text-gray-900 hover:bg-gray-50 block pl-3 pr-4 py-2 border-l-4 border-blue-500 text-base font-medium">
                    Beranda
                </a>
                <a href="{{ route('landingpage.unduh') }}" class="{{ request()->routeIs('landingpage.unduh') ? 'text-gray-900 bg-gray-50 border-blue-500' : 'text-gray-500' }} hover:bg-gray-50 hover:border-gray-300 hover:text-gray-700 block pl-3 pr-4 py-2 border-l-4 border-transparent text-base font-medium">
                    Jadwal
                </a>
                <a href="https://tif.unipma.ac.id/" target="_blank"
                            rel="noopener noreferrer" class="text-gray-500 hover:bg-gray-50 hover:border-gray-300 hover:text-gray-700 block pl-3 pr-4 py-2 border-l-4 border-transparent text-base font-medium">
                    Profil
                </a>
                <div class="pt-4 pb-3 border-t border-gray-200">
                    <div class="mt-3 space-y-1">
                        <a href="{{ route('login') }}" class="block px-4 py-2 text-base font-medium text-white bg-gradient-to-r from-blue-500 to-blue-600 rounded-lg mx-3">
                            <i class="fas fa-sign-in-alt mr-2"></i>Login
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </nav>

    @if(request()->routeIs('landingpage.unduh'))
    <!-- Section Unduh Jadwal -->
    <section class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
        <div class="bg-white p-6 rounded-lg shadow">
            <h2 class="text-2xl font-bold mb-4">Unduh Jadwal</h2>

            @if($headers->isEmpty())
                <div class="p-4 bg-yellow-50 text-yellow-800 rounded">
                    Belum ada jadwal untuk diunduh.
                </div>
            @else
                <div class="overflow-x-auto">
                    <table class="w-full text-sm text-left text-gray-700">
                        <thead class="bg-gray-50 uppercase text-xs">
                            <tr>
                                <th class="px-4 py-2">#</th>
                                <th class="px-4 py-2">Tahun Akademik</th>
                                <th class="px-4 py-2">Semester</th>
                                {{-- <th class="px-4 py-2">Dibuat</th> --}}
                                <th class="px-4 py-2 text-right">Unduh</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($headers as $i => $h)
                            <tr class="@if($i%2) bg-gray-50 @endif">
                                <td class="px-4 py-2">{{ ($headers->firstItem() ?? 0) + $i }}</td>
                                <td class="px-4 py-2">{{ $h->tahun_akademik }}</td>
                                <td class="px-4 py-2 capitalize">{{ $h->semester }}</td>
                                {{-- <td class="px-4 py-2">{{ $h->generated_at->format('d/m/Y H:i') }}</td> --}}
                                <td class="px-4 py-2 text-right space-x-2">
                                    <a href="{{ route('schedule.pdf', $h) }}" class="px-3 py-1 bg-purple-500 hover:bg-purple-600 text-white rounded transition-colors">
                                        <i class="fas fa-file-pdf mr-1"></i>PDF
                                    </a>
                                    <a href="{{ route('schedule.excel', $h) }}" class="px-3 py-1 bg-green-500 hover:bg-green-600 text-white rounded transition-colors">
                                        <i class="fas fa-file-excel mr-1"></i>Excel
                                    </a>
                                </td>
                            </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>

                <div class="mt-4">
                    {{ $headers->links() }}
                </div>
            @endif
        </div>
    </section>
    @else
    <!-- Section 1: Hero Section -->
    <section class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-12 md:py-20">
        <div class="text-center px-2">
            <h1 class="text-3xl sm:text-4xl font-bold bg-gradient-to-r from-blue-600 to-purple-600 bg-clip-text text-transparent sm:text-5xl">
                Sistem Penjadwalan Mata Kuliah
            </h1>
            <p class="mt-4 sm:mt-6 text-lg sm:text-xl text-gray-600">
                Teknik Informatika Universitas PGRI Madiun
            </p>
            <div class="mt-8 sm:mt-10 flex justify-center gap-4">
                <a href="{{ route('landingpage.unduh') }}" class="text-white bg-gradient-to-r from-purple-500 via-purple-600 to-purple-700 hover:bg-gradient-to-br focus:ring-4 focus:outline-none focus:ring-purple-300 shadow-lg shadow-purple-500/50 font-medium rounded-lg text-xs sm:text-sm px-6 sm:px-8 py-2.5 sm:py-3.5 text-center">
                    Unduh Jadwal <i class="fas fa-download ml-2"></i>
                </a>
            </div>
            <div class="mt-8 sm:mt-10 max-w-3xl mx-auto px-4">
                <p class="mb-3 text-base sm:text-lg text-gray-500 md:text-xl">
                    Sistem penjadwalan terpadu yang memudahkan mahasiswa dan dosen mengakses jadwal perkuliahan
                    kapan saja dan di mana saja.
                </p>
                <p class="text-gray-500">
                    Dengan antarmuka yang intuitif, Anda dapat melihat jadwal kuliah, lokasi ruangan,
                    dan informasi pengajar secara real-time tanpa kesulitan.
                </p>
                <p class="text-gray-500">
                    Sistem ini dibangun sebagai salah satu bagian dari pemenuhan tugas akhir mahasiswa Teknik Informatika
                </p>
                <p class="text-gray-500">
                    Universitas PGRI Madiun
                </p>
            </div>
        </div>
    </section>
    @endif

    <script>
        // Toggle mobile menu
        document.getElementById('mobile-menu-button').addEventListener('click', function() {
            const menu = document.getElementById('mobile-menu');
            const isHidden = menu.classList.contains('hidden');

            // Toggle menu visibility
            if (isHidden) {
                menu.classList.remove('hidden');
                // Change icon to X
                this.querySelector('svg.block').classList.add('hidden');
                this.querySelector('svg.hidden').classList.remove('hidden');
            } else {
                menu.classList.add('hidden');
                // Change icon to menu
                this.querySelector('svg.block').classList.remove('hidden');
                this.querySelector('svg.hidden').classList.add('hidden');
            }
        });

        // Smooth scrolling for anchor links
        document.querySelectorAll('a[href^="#"]').forEach(anchor => {
            anchor.addEventListener('click', function (e) {
                e.preventDefault();

                const targetId = this.getAttribute('href');
                if (targetId === '#') return;

                const targetElement = document.querySelector(targetId);
                if (targetElement) {
                    targetElement.scrollIntoView({
                        behavior: 'smooth'
                    });
                }
            });
        });
    </script>
</body>
</html>
