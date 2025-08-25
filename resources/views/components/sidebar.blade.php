<aside id="default-sidebar"
       class="fixed top-0 left-0 z-50 h-screen transition-all duration-200 bg-gradient-to-br from-cyan-500 to-blue-600 text-white w-70"
       :class="{
         '-translate-x-full': !sidebarOpen,
         'translate-x-0': sidebarOpen,
         'sm:translate-x-0': true,
         'sm:w-64': sidebarDesktopOpen,
         'sm:w-16': !sidebarDesktopOpen
       }"
       aria-label="Sidebar">
    <div class="h-full px-3 py-4 overflow-y-auto">
        <div class="flex items-center justify-between px-2 mb-6">
            <!-- Konten logo dan judul -->
            <div x-show="sidebarDesktopOpen" class="p-4 flex flex-col items-center text-center w-full">
                <div class="mb-2">
                    <img src="{{ asset('img/unipma.png') }}" alt="Logo UNIPMA" class="h-10 mx-auto">
                </div>
                <h2 class="text-xl font-bold">SIPA-TIF UNIPMA</h2>
                <p class="text-teal-100 text-sm mt-1">Sistem Penjadwalan Matakuliah</p>
            </div>

            <!-- Tombol close dipindahkan ke sini dan di-right -->
            <button @click="sidebarOpen = false" class="sm:hidden text-teal-100 hover:text-white ml-auto">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path>
                </svg>
            </button>
        </div>

        <ul class="space-y-2 font-medium">
            <!-- Menu Dashboard (Selalu Tampil) -->
            <li>
                <a href="{{ route('dashboard') }}" class="flex items-center p-2 rounded-lg transition {{ request()->routeIs('dashboard') ? 'bg-gradient-to-br from-cyan-700 to-blue-800' : 'hover:bg-gradient-to-br from-cyan-600 to-blue-700' }}">
                    <svg class="w-5 h-5 {{ request()->routeIs('dashboard') ? 'text-white' : 'text-teal-100' }}" aria-hidden="true" xmlns="http://www.w3.org/2000/svg" width="24" height="24" fill="currentColor" viewBox="0 0 24 24">
                        <path fill-rule="evenodd" d="M10.915 2.345a2 2 0 0 1 2.17 0l7 4.52A2 2 0 0 1 21 8.544V9.5a1.5 1.5 0 0 1-1.5 1.5H19v6h1a1 1 0 1 1 0 2H4a1 1 0 1 1 0-2h1v-6h-.5A1.5 1.5 0 0 1 3 9.5v-.955a2 2 0 0 1 .915-1.68l7-4.52ZM17 17v-6h-2v6h2Zm-6-6h2v6h-2v-6Zm-2 6v-6H7v6h2Z" clip-rule="evenodd"/>
                        <path d="M2 21a1 1 0 0 1 1-1h18a1 1 0 1 1 0 2H3a1 1 0 0 1-1-1Z"/>
                    </svg>
                    <span class="ml-3" x-show="sidebarDesktopOpen">Dashboard</span>
                </a>
            </li>

            <!-- Menu User/Operator (Hanya Tampil untuk Administrator) -->
            @if(auth()->user()->role === 'administrator')
                <li>
                    <a href="{{ route('profile.index') }}" class="flex items-center p-2 rounded-lg transition {{ request()->routeIs('profile.index') ? 'bg-gradient-to-br from-cyan-700 to-blue-800' : 'hover:bg-gradient-to-br from-cyan-600 to-blue-700' }}">
                        <svg class="w-5 h-5 {{ request()->routeIs('profile.index') ? 'text-white' : 'text-teal-100' }}" aria-hidden="true" xmlns="http://www.w3.org/2000/svg" width="24" height="24" fill="currentColor" viewBox="0 0 24 24">
                            <path fill-rule="evenodd" d="M12 4a4 4 0 1 0 0 8 4 4 0 0 0 0-8Zm-2 9a4 4 0 0 0-4 4v1a2 2 0 0 0 2 2h8a2 2 0 0 0 2-2v-1a4 4 0 0 0-4-4h-4Z" clip-rule="evenodd"/>
                        </svg>
                        <span class="ml-3" x-show="sidebarDesktopOpen">Manajemen Operator</span>
                    </a>
                </li>
            @endif

            <!-- Menu Lainnya (Hanya Tampil untuk Operator) -->
            @unless(auth()->user()->role === 'administrator')
                <!-- Menu Dosen -->
                <li>
                    <a href="{{ route('dosen.index') }}" class="flex items-center p-2 rounded-lg transition {{ request()->routeIs('dosen.index') ? 'bg-gradient-to-br from-cyan-700 to-blue-800' : 'hover:bg-gradient-to-br from-cyan-600 to-blue-700' }}">
                        <svg class="w-5 h-5 {{ request()->routeIs('dosen.index') ? 'text-white' : 'text-teal-100' }}" aria-hidden="true" xmlns="http://www.w3.org/2000/svg" width="24" height="24" fill="currentColor" viewBox="0 0 24 24">
                            <path d="M12.4472 2.10557c-.2815-.14076-.6129-.14076-.8944 0L5.90482 4.92956l.37762.11119c.01131.00333.02257.00687.03376.0106L12 6.94594l5.6808-1.89361.3927-.13363-5.6263-2.81313ZM5 10V6.74803l.70053.20628L7 7.38747V10c0 .5523-.44772 1-1 1s-1-.4477-1-1Zm3-1c0-.42413.06601-.83285.18832-1.21643l3.49538 1.16514c.2053.06842.4272.06842.6325 0l3.4955-1.16514C15.934 8.16715 16 8.57587 16 9c0 2.2091-1.7909 4-4 4-2.20914 0-4-1.7909-4-4Z"/>
                            <path d="M14.2996 13.2767c.2332-.2289.5636-.3294.8847-.2692C17.379 13.4191 19 15.4884 19 17.6488v2.1525c0 1.2289-1.0315 2.1428-2.2 2.1428H7.2c-1.16849 0-2.2-.9139-2.2-2.1428v-2.1525c0-2.1409 1.59079-4.1893 3.75163-4.6288.32214-.0655.65589.0315.89274.2595l2.34883 2.2606 2.3064-2.2634Z"/>
                        </svg>
                        <span class="ml-3" x-show="sidebarDesktopOpen">Dosen</span>
                    </a>
                </li>
                <li>
                    <a href="{{ route('matakuliah.index') }}" class="flex items-center p-2 rounded-lg transition {{ request()->routeIs('matakuliah.index') ? 'bg-gradient-to-br from-cyan-700 to-blue-800' : 'hover:bg-gradient-to-br from-cyan-600 to-blue-700' }}">
                        <svg class="w-5 h-5 {{ request()->routeIs('matakuliah.index') ? 'text-white' : 'text-teal-100' }}" aria-hidden="true" xmlns="http://www.w3.org/2000/svg" width="24" height="24" fill="currentColor" viewBox="0 0 24 24">
                            <path fill-rule="evenodd" d="M11 4.717c-2.286-.58-4.16-.756-7.045-.71A1.99 1.99 0 0 0 2 6v11c0 1.133.934 2.022 2.044 2.007 2.759-.038 4.5.16 6.956.791V4.717Zm2 15.081c2.456-.631 4.198-.829 6.956-.791A2.013 2.013 0 0 0 22 16.999V6a1.99 1.99 0 0 0-1.955-1.993c-2.885-.046-4.76.13-7.045.71v15.081Z" clip-rule="evenodd"/>
                        </svg>
                        <span class="ml-3" x-show="sidebarDesktopOpen">Mata Kuliah</span>
                    </a>
                </li>
                <li>
                    <a href="{{ route('ruangan.index') }}" class="flex items-center p-2 rounded-lg transition {{ request()->routeIs('ruangan.index') ? 'bg-gradient-to-br from-cyan-700 to-blue-800' : 'hover:bg-gradient-to-br from-cyan-600 to-blue-700' }}">
                        <svg class="w-5 h-5 {{ request()->routeIs('ruangan.index') ? 'text-white' : 'text-teal-100' }}" aria-hidden="true" xmlns="http://www.w3.org/2000/svg" width="24" height="24" fill="currentColor" viewBox="0 0 24 24">
                            <path d="m6 10.5237-2.27075.6386C3.29797 11.2836 3 11.677 3 12.125V20c0 .5523.44772 1 1 1h2V10.5237Zm12 0 2.2707.6386c.4313.1213.7293.5147.7293.9627V20c0 .5523-.4477 1-1 1h-2V10.5237Z"/>
                            <path fill-rule="evenodd" d="M12.5547 3.16795c-.3359-.22393-.7735-.22393-1.1094 0l-6.00002 4c-.45952.30635-.5837.92722-.27735 1.38675.30636.45953.92723.5837 1.38675.27735L8 7.86853V21h8V7.86853l1.4453.96352c.0143.00957.0289.01873.0435.02746.1597.09514.3364.14076.5112.1406.3228-.0003.6395-.15664.832-.44541.3064-.45953.1822-1.0804-.2773-1.38675l-6-4ZM10 12c0-.5523.4477-1 1-1h2c.5523 0 1 .4477 1 1s-.4477 1-1 1h-2c-.5523 0-1-.4477-1-1Zm1-4c-.5523 0-1 .44772-1 1s.4477 1 1 1h2c.5523 0 1-.44772 1-1s-.4477-1-1-1h-2Z" clip-rule="evenodd"/>
                        </svg>
                        <span class="ml-3" x-show="sidebarDesktopOpen">Ruangan</span>
                    </a>
                </li>
                <li>
                    <a href="{{ route('kombinasi.index') }}" class="flex items-center p-2 rounded-lg transition {{ request()->routeIs('kombinasi.index') ? 'bg-gradient-to-br from-cyan-700 to-blue-800' : 'hover:bg-gradient-to-br from-cyan-600 to-blue-700' }}">
                        <svg class="w-5 h-5 {{ request()->routeIs('kombinasi.index') ? 'text-white' : 'text-teal-100' }}" aria-hidden="true" xmlns="http://www.w3.org/2000/svg" width="24" height="24" fill="currentColor" viewBox="0 0 24 24">
                            <path fill-rule="evenodd" d="M5 5a1 1 0 0 0 1-1 1 1 0 1 1 2 0 1 1 0 0 0 1 1h1a1 1 0 0 0 1-1 1 1 0 1 1 2 0 1 1 0 0 0 1 1h1a1 1 0 0 0 1-1 1 1 0 1 1 2 0 1 1 0 0 0 1 1 2 2 0 0 1 2 2v1a1 1 0 0 1-1 1H4a1 1 0 0 1-1-1V7a2 2 0 0 1 2-2ZM3 19v-7a1 1 0 0 1 1-1h16a1 1 0 0 1 1 1v7a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2Zm6.01-6a1 1 0 1 0-2 0 1 1 0 0 0 2 0Zm2 0a1 1 0 1 1 2 0 1 1 0 0 1-2 0Zm6 0a1 1 0 1 0-2 0 1 1 0 0 0 2 0Zm-10 4a1 1 0 1 1 2 0 1 1 0 0 1-2 0Zm6 0a1 1 0 1 0-2 0 1 1 0 0 0 2 0Zm2 0a1 1 0 1 1 2 0 1 1 0 0 1-2 0Z" clip-rule="evenodd"/>
                        </svg>
                        <span class="ml-3" x-show="sidebarDesktopOpen">Penjadwalan</span>
                    </a>
                </li>
                <li>
                    <a href="{{ route('schedule.index') }}" class="flex items-center p-2 rounded-lg transition {{ request()->routeIs('schedule.index') ? 'bg-gradient-to-br from-cyan-700 to-blue-800' : 'hover:bg-gradient-to-br from-cyan-600 to-blue-700' }}">
                        <svg class="w-5 h-5 {{ request()->routeIs('schedule.index') ? 'text-white' : 'text-teal-100' }}" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/>
                        </svg>
                        <span class="ml-3" x-show="sidebarDesktopOpen">Validasi Jadwal</span>
                    </a>
                </li>


            @endunless
        </ul>
    </div>
</aside>
