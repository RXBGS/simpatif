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
                        <span class="ml-2 text-sm md:text-lg font-semibold text-gray-900 whitespace-nowrap">Sistem Penjadwalan Teknik Informatika</span>
                    </div>

                    <!-- Menu Navigasi -->
                    <div class="hidden sm:flex items-center justify-center space-x-2 md:space-x-4">
                        <a href="{{ route('landingpage.dashboard') }}"
                        class="{{ request()->is('/') ? 'text-gray-900' : ' hover:text-gray-700' }} inline-flex items-center px-1 pt-1 text-xs md:text-sm font-medium">
                        Home
                        </a>
                        <a href="{{ route('landingpage.unduh') }}"
                        class="{{ request()->is('/') ? 'text-gray-900' : ' hover:text-gray-700' }} inline-flex items-center px-1 pt-1 text-xs md:text-sm font-medium">
                            Jadwal
                        </a>
                        <a href="#dosen-section"
                            class="{{ request()->is('/') ? 'text-gray-900' : ' hover:text-gray-700' }} inline-flex items-center px-1 pt-1 text-xs md:text-sm font-medium">
                            Dosen
                        </a>
                        <a href="https://tif.unipma.ac.id/"
                            target="_blank"
                            rel="noopener noreferrer"
                            class="{{ request()->is('/') ? 'text-gray-900' : 'text-gray-500 hover:text-gray-700' }} inline-flex items-center px-1 pt-1 text-xs md:text-sm font-medium">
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
                <a href="{{ route('landingpage.unduh') }}" class="text-gray-500 hover:bg-gray-50 hover:border-gray-300 hover:text-gray-700 block pl-3 pr-4 py-2 border-l-4 border-transparent text-base font-medium">
                    Jadwal Kuliah
                </a>
                <a href="#dosen-section" class="text-gray-500 hover:bg-gray-50 hover:border-gray-300 hover:text-gray-700 block pl-3 pr-4 py-2 border-l-4 border-transparent text-base font-medium">
                    Dosen
                </a>
                <a href="https://tif.unipma.ac.id/" class="text-gray-500 hover:bg-gray-50 hover:border-gray-300 hover:text-gray-700 block pl-3 pr-4 py-2 border-l-4 border-transparent text-base font-medium">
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

    <!-- Section 2: Dosen Section -->
    <section id="dosen-section" class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8 sm:py-12 bg-white rounded-lg shadow-sm scroll-mt-16">
        <div class="text-center mb-8 sm:mb-12 px-2">
            <h2 class="text-2xl sm:text-3xl font-bold text-gray-900">Dosen Teknik Informatika</h2>
            <p class="mt-2 sm:mt-4 text-base sm:text-lg text-gray-600 max-w-3xl mx-auto">
                Didukung dengan tenaga pengajar yang profesional di bidangnya
            </p>
        </div>
        <div class="max-w-7xl mx-auto px-2 sm:px-4 lg:px-8 py-4 sm:py-8">
            <!-- Dosen Grid -->
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-4 sm:gap-6 md:gap-8">
                @foreach($dosen as $dsn)
                <div class="bg-white rounded-lg shadow-md overflow-hidden hover:shadow-lg transition-shadow duration-300">
                    <div class="p-4 sm:p-6">
                        <div class="flex items-center space-x-3 sm:space-x-4">
                            <!-- Foto Dosen -->
                            <div class="flex-shrink-0">
                                <img class="h-12 w-12 sm:h-16 sm:w-16 rounded-full object-cover border-2 border-gray-200"
                                    src="{{ asset('storage/' . $dsn->foto) }}"
                                    onerror="this.src='{{ asset('images/default-avatar.jpg') }}'"
                                    alt="Foto {{ $dsn->nama_dosen }}">
                            </div>
                            <!-- Data Dosen -->
                            <div>
                                <h3 class="text-base sm:text-lg font-semibold text-gray-900">{{ $dsn->nama_dosen }}</h3>
                                <p class="text-xs sm:text-sm text-gray-600">{{ $dsn->jabatan }}</p>
                                <p class="text-xs text-gray-500 mt-1">NIDN: {{ $dsn->nidn }}</p>
                            </div>
                        </div>
                    </div>
                </div>
                @endforeach
            </div>

            <!-- Pagination -->
            <div class="mt-6 sm:mt-8 flex justify-center">
                <nav aria-label="Page navigation">
                    <ul class="flex items-center -space-x-px h-8 sm:h-10 text-xs sm:text-base">
                        {{-- Previous Page Link --}}
                        @if ($dosen->onFirstPage())
                            <li>
                                <span class="flex items-center justify-center px-2 sm:px-4 h-8 sm:h-10 ms-0 leading-tight text-gray-300 bg-white border border-e-0 border-gray-300 rounded-s-lg cursor-not-allowed">
                                    <span class="sr-only">Previous</span>
                                    <svg class="w-2 h-2 sm:w-3 sm:h-3 rtl:rotate-180" aria-hidden="true" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 6 10">
                                        <path stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 1 1 5l4 4"/>
                                    </svg>
                                </span>
                            </li>
                        @else
                            <li>
                                <a href="{{ $dosen->previousPageUrl() }}" class="flex items-center justify-center px-2 sm:px-4 h-8 sm:h-10 ms-0 leading-tight text-gray-500 bg-white border border-e-0 border-gray-300 rounded-s-lg hover:bg-gray-100 hover:text-gray-700">
                                    <span class="sr-only">Previous</span>
                                    <svg class="w-2 h-2 sm:w-3 sm:h-3 rtl:rotate-180" aria-hidden="true" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 6 10">
                                        <path stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 1 1 5l4 4"/>
                                    </svg>
                                </a>
                            </li>
                        @endif

                        {{-- Pagination Elements --}}
                        @foreach ($dosen->getUrlRange(1, $dosen->lastPage()) as $page => $url)
                            @if ($page == $dosen->currentPage())
                                <li>
                                    <span aria-current="page" class="z-10 flex items-center justify-center px-2 sm:px-4 h-8 sm:h-10 leading-tight text-blue-600 border border-blue-300 bg-blue-50 hover:bg-blue-100 hover:text-blue-700">{{ $page }}</span>
                                </li>
                            @else
                                <li>
                                    <a href="{{ $url }}" class="flex items-center justify-center px-2 sm:px-4 h-8 sm:h-10 leading-tight text-gray-500 bg-white border border-gray-300 hover:bg-gray-100 hover:text-gray-700">{{ $page }}</a>
                                </li>
                            @endif
                        @endforeach

                        {{-- Next Page Link --}}
                        @if ($dosen->hasMorePages())
                            <li>
                                <a href="{{ $dosen->nextPageUrl() }}" class="flex items-center justify-center px-2 sm:px-4 h-8 sm:h-10 leading-tight text-gray-500 bg-white border border-gray-300 rounded-e-lg hover:bg-gray-100 hover:text-gray-700">
                                    <span class="sr-only">Next</span>
                                    <svg class="w-2 h-2 sm:w-3 sm:h-3 rtl:rotate-180" aria-hidden="true" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 6 10">
                                        <path stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="m1 9 4-4-4-4"/>
                                    </svg>
                                </a>
                            </li>
                        @else
                            <li>
                                <span class="flex items-center justify-center px-2 sm:px-4 h-8 sm:h-10 leading-tight text-gray-300 bg-white border border-gray-300 rounded-e-lg cursor-not-allowed">
                                    <span class="sr-only">Next</span>
                                    <svg class="w-2 h-2 sm:w-3 sm:h-3 rtl:rotate-180" aria-hidden="true" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 6 10">
                                        <path stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="m1 9 4-4-4-4"/>
                                    </svg>
                                </span>
                            </li>
                        @endif
                    </ul>
                </nav>
            </div>
        </div>
    </section>

    <!-- Konten kosong -->
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8 sm:py-12">
        <!-- Area ini bisa diisi konten nanti -->
    </div>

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
