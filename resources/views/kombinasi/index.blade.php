@extends('layouts.app')

@section('content')
<div class="container mx-auto px-4 py-6">
    <!-- Header untuk Data Header Kombinasi -->
    <header class="flex flex-col md:flex-row items-start md:items-center justify-between gap-4 mb-6">
        <div>
            <h1 class="text-2xl sm:text-3xl font-bold bg-gradient-to-r from-blue-600 to-purple-600 bg-clip-text text-transparent dark:from-blue-400 dark:to-purple-400">Data Kombinasi Jadwal</h1>
            <p class="text-sm sm:text-base text-gray-600 dark:text-gray-400">Kelola Data Penjadwalan</p>
        </div>
        <a href="{{ route('kombinasi.create') }}"
           class="w-full md:w-auto flex items-center justify-center px-4 py-2 sm:px-5 sm:py-2.5 text-sm font-medium text-white bg-gradient-to-r from-cyan-500 to-blue-500 hover:bg-gradient-to-bl focus:ring-4 focus:outline-none focus:ring-cyan-300 rounded-lg shadow-md transition-all duration-300 transform hover:scale-105">
            <svg class="w-4 h-4 sm:w-5 sm:h-5 mr-2 -ml-1" aria-hidden="true" xmlns="http://www.w3.org/2000/svg" fill="currentColor" viewBox="0 0 24 24">
                <path fill-rule="evenodd" d="M12 4a1 1 0 0 1 1 1v6h6a1 1 0 1 1 0 2h-6v6a1 1 0 1 1-2 0v-6H5a1 1 0 1 1 0-2h6V5a1 1 0 0 1 1-1Z" clip-rule="evenodd"/>
            </svg>
            Tambah Kombinasi
        </a>
    </header>

    <!-- Pesan Sukses -->
    @if(session('success'))
        <div class="p-4 mb-6 text-sm text-green-800 rounded-lg bg-green-50 border border-green-200 dark:bg-gray-800 dark:text-green-400 dark:border-green-800">
            <div class="flex items-center">
                <svg class="w-4 h-4 sm:w-5 sm:h-5 mr-2" aria-hidden="true" xmlns="http://www.w3.org/2000/svg" fill="currentColor" viewBox="0 0 20 20">
                    <path d="M10 18a8 8 0 100-16 8 8 0 000 16zm-1-11a1 1 0 112 0v4a1 1 0 01-2 0V7zm1 8a1.5 1.5 0 110-3 1.5 1.5 0 010 3z"/>
                </svg>
                <span class="font-medium">{{ session('success') }}</span>
            </div>
        </div>
    @endif

    <!-- Tabel Data Header Kombinasi -->
    <div class="relative overflow-x-auto shadow-md sm:rounded-lg border border-gray-200 dark:border-gray-700 mb-8">
        <div class="overflow-x-auto">
            <table class="w-full text-sm text-left text-gray-500 dark:text-gray-400">
                <thead class="text-xs text-gray-700 uppercase bg-gray-50 dark:bg-gray-700 dark:text-gray-400">
                    <tr>
                        <th scope="col" class="px-4 py-3 sm:px-6 sm:py-3 text-center">No.</th>
                        <th scope="col" class="px-4 py-3 sm:px-6 sm:py-3">Nama Kombinasi</th>
                        <th scope="col" class="px-4 py-3 sm:px-6 sm:py-3 hidden sm:table-cell">Tahun Akademik</th>
                        <th scope="col" class="px-4 py-3 sm:px-6 sm:py-3 hidden md:table-cell">Semester</th>
                        <th scope="col" class="px-4 py-3 sm:px-6 sm:py-3 hidden lg:table-cell">Tanggal Dibuat</th>
                        <th scope="col" class="px-4 py-3 sm:px-6 sm:py-3 text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($kombinasiJadwals as $index => $jadwal)
                        <tr class="bg-white border-b dark:bg-gray-800 dark:border-gray-700 hover:bg-gray-50 dark:hover:bg-gray-600">
                            <td class="px-4 py-4 sm:px-6 sm:py-4 text-center">{{ $loop->iteration }}</td>
                            <td class="px-4 py-4 sm:px-6 sm:py-4 font-medium text-gray-900 dark:text-white">
                                <div class="flex flex-col">
                                    <span>{{ $jadwal->nama_jadwal }}</span>
                                    <span class="text-xs text-gray-500 sm:hidden">{{ $jadwal->tahun_akademik }} • {{ $jadwal->semester }}</span>
                                </div>
                            </td>
                            <td class="px-4 py-4 sm:px-6 sm:py-4 hidden sm:table-cell">{{ $jadwal->tahun_akademik }}</td>
                            <td class="px-4 py-4 sm:px-6 sm:py-4 hidden md:table-cell">{{ $jadwal->semester }}</td>
                            <td class="px-4 py-4 sm:px-6 sm:py-4 hidden lg:table-cell">{{ $jadwal->created_at->format('d-m-Y') }}</td>
                            <td class="px-4 py-4 sm:px-6 sm:py-4">
                                <div class="flex justify-end space-x-1 sm:space-x-2">
                                    <!-- Edit Button -->
                                    <a href="{{ route('kombinasi.edit', $jadwal->id) }}"
                                       class="inline-flex items-center px-2 py-1 sm:px-3 sm:py-2 text-xs font-medium text-center text-white bg-gradient-to-r from-green-500 to-green-600 rounded-lg hover:from-green-600 hover:to-green-700 focus:ring-4 focus:outline-none focus:ring-green-300 dark:focus:ring-green-800 shadow-sm transition-all duration-300 transform hover:scale-105 whitespace-nowrap">
                                        <svg class="w-3 h-3 sm:w-4 sm:h-4 mr-1" aria-hidden="true" xmlns="http://www.w3.org/2000/svg" fill="currentColor"
                                             viewBox="0 0 24 24">
                                            <path fill-rule="evenodd"
                                                  d="M8 7V2.221a2 2 0 0 0-.5.365L3.586 6.5a2 2 0 0 0-.365.5H8Zm2 0V2h7a2 2 0 0 1 2 2v.126a5.087 5.087 0 0 0-4.74 1.368v.001l-6.642 6.642a3 3 0 0 0-.82 1.532l-.74 3.692a3 3 0 0 0 3.53 3.53l3.694-.738a3 3 0 0 0 1.532-.82L19 15.149V20a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2V9h5a2 2 0 0 0 2-2Z"
                                                  clip-rule="evenodd"/>
                                        </svg>
                                        <span class="hidden xs:inline">Edit</span>
                                    </a>

                                    <!-- Delete Button -->
                                    <form action="{{ route('kombinasi.destroy', $jadwal->id) }}" method="POST" class="inline-block"
                                          onsubmit="return confirm('Yakin ingin menghapus data kombinasi ini?')">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit"
                                                class="inline-flex items-center px-2 py-1 sm:px-3 sm:py-2 text-xs font-medium text-center text-white bg-gradient-to-r from-red-500 to-red-600 rounded-lg hover:from-red-600 hover:to-red-700 focus:ring-4 focus:outline-none focus:ring-red-300 dark:focus:ring-red-800 shadow-sm transition-all duration-300 transform hover:scale-105 whitespace-nowrap">
                                            <svg class="w-3 h-3 sm:w-4 sm:h-4 mr-1" aria-hidden="true" xmlns="http://www.w3.org/2000/svg" fill="currentColor"
                                                 viewBox="0 0 24 24">
                                                <path fill-rule="evenodd"
                                                      d="M9 2a1 1 0 00-.894.553L7.382 4H4a1 1 0 000 2h1v12a2 2 0 002 2h8a2 2 0 002-2V6h1a1 1 0 100-2h-3.382l-.724-1.447A1 1 0 0015 2H9zm2 4a1 1 0 112 0v8a1 1 0 11-2 0V6zm-4 0a1 1 0 112 0v8a1 1 0 11-2 0V6z"
                                                      clip-rule="evenodd"/>
                                            </svg>
                                            <span class="hidden xs:inline">Hapus</span>
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>

    <!-- Bagian Card untuk Data Detail Kombinasi -->
    <section class="mt-12">
        <div class="flex flex-col gap-6 mb-6">
            <!-- Search and Filter Section -->
            <div class="w-full bg-white dark:bg-gray-800 p-4 rounded-lg shadow-md border border-gray-200 dark:border-gray-700">
                <h2 class="text-2xl sm:text-3xl font-bold bg-gradient-to-r from-blue-600 to-purple-600 bg-clip-text text-transparent dark:from-blue-400 dark:to-purple-400 dark:text-white">Detail Kombinasi</h2>
                <form action="{{ route('kombinasi.index') }}" method="GET" class="grid grid-cols-1 md:grid-cols-3 gap-4 mt-4">
                    <!-- Dosen Filter -->
                    <div>
                        <label for="dosen_filter" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">Cari Dosen</label>
                        <select id="dosen_filter" name="dosen_filter" class="w-full rounded-lg border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500 dark:bg-gray-700 dark:border-gray-600 dark:text-white text-sm sm:text-base">
                            <option value="">Semua Dosen</option>
                            @foreach($allDosen as $dosen)
                                <option value="{{ $dosen->id_dosen }}" {{ request('dosen_filter') == $dosen->id_dosen ? 'selected' : '' }}>{{ $dosen->nama_dosen }}</option>
                            @endforeach
                        </select>
                    </div>

                    <!-- Matakuliah Filter -->
                    <div>
                        <label for="matakuliah_filter" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">Cari Matakuliah</label>
                        <select id="matakuliah_filter" name="matakuliah_filter" class="w-full rounded-lg border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500 dark:bg-gray-700 dark:border-gray-600 dark:text-white text-sm sm:text-base">
                            <option value="">Semua Matakuliah</option>
                            @foreach($allMatakuliah as $matakuliah)
                                <option value="{{ $matakuliah->id_matakuliah }}" {{ request('matakuliah_filter') == $matakuliah->id_matakuliah ? 'selected' : '' }}>{{ $matakuliah->nama_matakuliah }}</option>
                            @endforeach
                        </select>
                    </div>

                    <div>
                        <label for="tahun_ajaran_filter"
                            class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">
                        Tahun Ajaran
                        </label>
                        <select id="tahun_ajaran_filter"
                                name="tahun_ajaran_filter"
                                class="w-full rounded-lg border-gray-300 shadow-sm
                                    focus:border-blue-500 focus:ring-blue-500
                                    dark:bg-gray-700 dark:border-gray-600 dark:text-white
                                    text-sm sm:text-base">
                        <option value="">Semua Tahun</option>
                        @foreach($allTahunAjaran as $th)
                            <option value="{{ $th }}"
                            {{ request('tahun_ajaran_filter') == $th ? 'selected' : '' }}>
                            {{ $th }}
                            </option>
                        @endforeach
                        </select>
                    </div>

                    <!-- Semester Filter -->
                    <div>
                        <label for="semester_filter" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">Semester</label>
                        <select id="semester_filter" name="semester_filter" class="w-full rounded-lg border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500 dark:bg-gray-700 dark:border-gray-600 dark:text-white text-sm sm:text-base">
                            <option value="">Semua Semester</option>
                            <option value="gasal" {{ request('semester_filter') == 'gasal' ? 'selected' : '' }}>Gasal</option>
                            <option value="genap" {{ request('semester_filter') == 'genap' ? 'selected' : '' }}>Genap</option>
                        </select>
                    </div>

                    <div class="md:col-span-3 flex flex-col sm:flex-row justify-end gap-2">
                        <button type="submit" class="flex items-center justify-center px-4 py-2 bg-gradient-to-r from-purple-500 to-blue-600 hover:from-purple-600 hover:to-blue-700 text-white font-medium rounded-lg transition-all duration-300 transform hover:scale-105 shadow-md text-sm sm:text-base">
                            <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"></path>
                            </svg>
                            Filter
                        </button>
                        <a href="{{ route('kombinasi.index') }}" class="flex items-center justify-center px-4 py-2 bg-gradient-to-r from-gray-500 to-gray-600 hover:from-gray-600 hover:to-gray-700 text-white font-medium rounded-lg transition-all duration-300 transform hover:scale-105 shadow-md text-sm sm:text-base">
                            Reset
                        </a>
                    </div>
                </form>
            </div>
        </div>

        <!-- Cards Grid -->
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-4 sm:gap-6">
            @foreach ($kombinasiDetails as $detail)
                <div class="bg-white dark:bg-gray-800 rounded-lg sm:rounded-xl shadow-md sm:shadow-lg border border-gray-200 dark:border-gray-700 overflow-hidden flex flex-col transform transition-all duration-300 hover:scale-[1.02] hover:shadow-xl">
                    <!-- Header with gradient background -->
                    <div class="px-4 py-3 sm:px-6 sm:py-4 bg-gradient-to-r from-purple-500 to-blue-600">
                        <h3 class="text-base sm:text-lg font-semibold text-white truncate">
                            {{ $detail->matakuliah->nama_matakuliah }}
                        </h3>
                        <p class="text-xs sm:text-sm text-purple-100 truncate">{{ $detail->kombinasi->nama_jadwal }}</p>
                    </div>

                    <!-- Card Content -->
                    <div class="p-4 sm:p-5 flex-grow space-y-2">
                        <div class="flex items-center">
                            <svg class="w-3 h-3 sm:w-4 sm:h-4 text-purple-500 mr-2" fill="currentColor" viewBox="0 0 20 20" xmlns="http://www.w3.org/2000/svg">
                                <path d="M9 6a3 3 0 11-6 0 3 3 0 016 0zM17 6a3 3 0 11-6 0 3 3 0 016 0zM12.93 17c.046-.327.07-.66.07-1a6.97 6.97 0 00-1.5-4.33A5 5 0 0119 16v1h-6.07zM6 11a5 5 0 015 5v1H1v-1a5 5 0 015-5z"></path>
                            </svg>
                            <span class="text-xs sm:text-sm text-gray-600 dark:text-gray-300 truncate">{{ $detail->dosen->nama_dosen }}</span>
                        </div>

                        <div class="flex items-center">
                            <svg class="w-3 h-3 sm:w-4 sm:h-4 text-blue-500 mr-2" fill="currentColor" viewBox="0 0 20 20" xmlns="http://www.w3.org/2000/svg">
                                <path fill-rule="evenodd" d="M4 4a2 2 0 012-2h8a2 2 0 012 2v12a1 1 0 110 2H5a1 1 0 010-2h12V4H4zm3 2a1 1 0 011-1h4a1 1 0 110 2H8a1 1 0 01-1-1z" clip-rule="evenodd"></path>
                            </svg>
                            <span class="text-xs sm:text-sm text-gray-600 dark:text-gray-300">Kelas {{ $detail->kelas }}</span>
                        </div>

                        <div class="flex items-center">
                            <svg class="w-3 h-3 sm:w-4 sm:h-4 text-green-500 mr-2" fill="currentColor" viewBox="0 0 20 20" xmlns="http://www.w3.org/2000/svg">
                                <path fill-rule="evenodd" d="M12 1.586l-4 4v12.828l4-4V1.586zM3.707 3.293A1 1 0 002 4v10a1 1 0 00.293.707L6 18.414V5.586L3.707 3.293zM17.707 5.293L14 1.586v12.828l2.293 2.293A1 1 0 0018 16V6a1 1 0 00-.293-.707z" clip-rule="evenodd"></path>
                            </svg>
                            <span class="text-xs sm:text-sm text-gray-600 dark:text-gray-300">{{ $detail->matakuliah->kode_matakuliah }} • {{ $detail->matakuliah->sks }} SKS</span>
                        </div>

                        <div class="flex items-center">
                            <svg class="w-3 h-3 sm:w-4 sm:h-4 text-orange-500 mr-2" fill="currentColor" viewBox="0 0 20 20" xmlns="http://www.w3.org/2000/svg">
                                <path fill-rule="evenodd" d="M6 2a1 1 0 00-1 1v1H4a2 2 0 00-2 2v10a2 2 0 002 2h12a2 2 0 002-2V6a2 2 0 00-2-2h-1V3a1 1 0 10-2 0v1H7V3a1 1 0 00-1-1zm0 5a1 1 0 000 2h8a1 1 0 100-2H6z" clip-rule="evenodd"></path>
                            </svg>
                            <span class="text-xs sm:text-sm text-gray-600 dark:text-gray-300 capitalize">{{ $detail->kombinasi->semester }} • {{ $detail->kombinasi->tahun_akademik }}</span>
                        </div>
                    </div>

                    <!-- Card Footer -->
                    <div class="px-4 py-3 sm:px-5 sm:py-3 border-t border-gray-200 dark:border-gray-700 flex justify-end">
                        <a href="{{ route('kombinasi.show', $detail->id) }}"
                            class="inline-flex items-center px-3 py-1 sm:px-4 sm:py-2 bg-gradient-to-r from-yellow-500 to-yellow-600 hover:from-yellow-600 hover:to-yellow-700 text-white text-xs sm:text-sm font-medium rounded-lg transition-all duration-300 transform hover:scale-105 shadow-md">
                                <svg class="w-3 h-3 sm:w-4 sm:h-4 mr-1" fill="currentColor" viewBox="0 0 20 20" xmlns="http://www.w3.org/2000/svg">
                                    <path fill-rule="evenodd" d="M8 7V2.221a2 2 0 0 0-.5.365L3.586 6.5a2 2 0 0 0-.365.5H8Zm2 0V2h7a2 2 0 0 1 2 2v.126a5.087 5.087 0 0 0-4.74 1.368v.001l-6.642 6.642a3 3 0 0 0-.82 1.532l-.74 3.692a3 3 0 0 0 3.53 3.53l3.694-.738a3 3 0 0 0 1.532-.82L19 15.149V20a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2V9h5a2 2 0 0 0 2-2Z" clip-rule="evenodd"/>
                                </svg>
                                Edit
                        </a>
                    </div>
                </div>
            @endforeach
        </div>

        <!-- Enhanced Pagination -->
        <div class="mt-6 sm:mt-8 flex flex-col items-center">
            <!-- Help text -->
            <span class="text-xs sm:text-sm text-gray-700 dark:text-gray-400">
                Showing <span class="font-semibold text-gray-900 dark:text-white">{{ $kombinasiDetails->firstItem() }}</span> to <span class="font-semibold text-gray-900 dark:text-white">{{ $kombinasiDetails->lastItem() }}</span> of <span class="font-semibold text-gray-900 dark:text-white">{{ $kombinasiDetails->total() }}</span> Entries
            </span>

            <!-- Buttons -->
            <div class="inline-flex mt-2 xs:mt-0">
                @if ($kombinasiDetails->onFirstPage())
                    <span class="flex items-center justify-center px-3 h-8 sm:px-4 sm:h-10 text-xs sm:text-base font-medium text-white bg-gray-400 rounded-s cursor-not-allowed dark:bg-gray-700 dark:text-gray-400">
                        Prev
                    </span>
                @else
                    <a href="{{ $kombinasiDetails->previousPageUrl() }}" class="flex items-center justify-center px-3 h-8 sm:px-4 sm:h-10 text-xs sm:text-base font-medium text-white bg-gray-800 rounded-s hover:bg-gray-900 dark:bg-gray-800 dark:border-gray-700 dark:text-gray-400 dark:hover:bg-gray-700 dark:hover:text-white">
                        Prev
                    </a>
                @endif

                @if ($kombinasiDetails->hasMorePages())
                    <a href="{{ $kombinasiDetails->nextPageUrl() }}" class="flex items-center justify-center px-3 h-8 sm:px-4 sm:h-10 text-xs sm:text-base font-medium text-white bg-gray-800 border-0 border-s border-gray-700 rounded-e hover:bg-gray-900 dark:bg-gray-800 dark:border-gray-700 dark:text-gray-400 dark:hover:bg-gray-700 dark:hover:text-white">
                        Next
                    </a>
                @else
                    <span class="flex items-center justify-center px-3 h-8 sm:px-4 sm:h-10 text-xs sm:text-base font-medium text-white bg-gray-400 border-0 border-s border-gray-700 rounded-e cursor-not-allowed dark:bg-gray-700 dark:text-gray-400">
                        Next
                    </span>
                @endif
            </div>
        </div>
    </section>
</div>
@endsection
