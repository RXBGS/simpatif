@extends('layouts.app')

@section('content')
<div class="container mx-auto px-4 py-8">
    <div class="max-w-4xl mx-auto">
        <!-- Header with gradient and subtle animation -->
        <div class="flex justify-between items-center mb-8">
            <div>
                <h1 class="text-3xl font-bold bg-gradient-to-r from-blue-600 to-purple-600 bg-clip-text text-transparent dark:from-blue-400 dark:to-purple-400 transition-all duration-300 transform hover:scale-[1.01]">
                    Edit Detail Kombinasi
                </h1>
                <p class="text-sm text-gray-500 dark:text-gray-400 mt-1">
                    Update informasi kelas dan dosen pengampu
                </p>
            </div>
            <a href="{{ route('kombinasi.index') }}"
                class="flex items-center justify-center px-5 py-2.5 text-sm font-medium text-white bg-gradient-to-r from-cyan-500 to-blue-500 hover:bg-gradient-to-bl focus:ring-4 focus:outline-none focus:ring-cyan-300 rounded-lg shadow-md transition-all duration-300 transform hover:scale-105">
                <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 mr-1" viewBox="0 0 20 20" fill="currentColor">
                    <path fill-rule="evenodd" d="M9.707 16.707a1 1 0 01-1.414 0l-6-6a1 1 0 010-1.414l6-6a1 1 0 011.414 1.414L5.414 9H17a1 1 0 110 2H5.414l4.293 4.293a1 1 0 010 1.414z" clip-rule="evenodd" />
                </svg>
                Kembali
            </a>
        </div>

        <!-- Card with glass morphism effect in light mode and deeper contrast in dark -->
        <div class="bg-white/80 backdrop-blur-sm dark:bg-gray-800/90 rounded-xl shadow-lg border border-gray-200/70 dark:border-gray-700 overflow-hidden transition-all duration-300 hover:shadow-xl">
            <!-- Matakuliah Info with accent border -->
            <div class="border-l-4 border-blue-500 bg-gradient-to-r from-gray-50 to-gray-100 dark:from-gray-700 dark:to-gray-800 p-5">
                <div class="flex items-start space-x-4">
                    <div class="flex-shrink-0 p-3 bg-blue-100 dark:bg-blue-900/50 rounded-lg">
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6 text-blue-600 dark:text-blue-400" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253" />
                        </svg>
                    </div>
                    <div>
                        <h3 class="text-xl font-semibold text-gray-800 dark:text-white mb-1">
                            {{ $detail->matakuliah->nama_matakuliah }}
                        </h3>
                        <div class="flex flex-wrap gap-2 mt-2">
                            <span class="px-2.5 py-0.5 text-xs font-medium rounded-full bg-blue-100 text-blue-800 dark:bg-blue-900 dark:text-blue-200">
                                {{ $detail->matakuliah->kode_matakuliah }}
                            </span>
                            <span class="px-2.5 py-0.5 text-xs font-medium rounded-full bg-purple-100 text-purple-800 dark:bg-purple-900 dark:text-purple-200">
                                {{ $detail->matakuliah->sks }} SKS
                            </span>
                            <span class="px-2.5 py-0.5 text-xs font-medium rounded-full bg-green-100 text-green-800 dark:bg-green-900 dark:text-green-200">
                                Kelas {{ $detail->kelas }}
                            </span>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Form section -->
            <div class="p-6">
                <form action="{{ route('kombinasi.update', $detail->id) }}" method="POST">
                    @csrf
                    @method('PUT')

                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        <!-- Kelas Input -->
                        <div>
                            <label for="kelas" class="block mb-2 text-sm font-medium text-gray-700 dark:text-gray-300">
                                Kelas
                                <span class="text-red-500">*</span>
                            </label>
                            <select id="kelas" name="kelas" required
                                class="w-full px-4 py-2.5 text-sm bg-white dark:bg-gray-700 border border-gray-300 dark:border-gray-600 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 dark:focus:ring-blue-500 dark:focus:border-blue-500 shadow-sm transition duration-200">
                                <option value="">Pilih Kelas</option>
                                @foreach($kelasOptions as $kelas)
                                    <option value="{{ $kelas }}" @selected($detail->kelas == $kelas)>
                                        Kelas {{ $kelas }}
                                    </option>
                                @endforeach
                            </select>
                        </div>

                        <!-- Dosen Input -->
                        <div>
                            <label for="id_dosen" class="block mb-2 text-sm font-medium text-gray-700 dark:text-gray-300">
                                Dosen Pengampu
                                <span class="text-red-500">*</span>
                            </label>
                            <select id="id_dosen" name="id_dosen" required
                                class="w-full px-4 py-2.5 text-sm bg-white dark:bg-gray-700 border border-gray-300 dark:border-gray-600 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 dark:focus:ring-blue-500 dark:focus:border-blue-500 shadow-sm transition duration-200">
                                <option value="">Pilih Dosen</option>
                                @foreach($dosenOptions as $dosen)
                                    <option value="{{ $dosen->id_dosen }}" @selected($detail->id_dosen == $dosen->id_dosen)>
                                        {{ $dosen->nama_dosen }}
                                    </option>
                                @endforeach
                            </select>
                        </div>
                    </div>

                    <!-- Submit Button with gradient and animation -->
                    <div class="mt-10 flex justify-end">
                        <button type="submit"
                            class="px-6 py-3 text-sm font-medium text-white bg-gradient-to-r from-blue-500 to-purple-600 hover:from-blue-600 hover:to-purple-700 rounded-lg shadow-md focus:outline-none focus:ring-2 focus:ring-blue-300 dark:focus:ring-blue-800 transition-all duration-300 transform hover:scale-[1.02] active:scale-95 flex items-center">
                            <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 mr-2" viewBox="0 0 20 20" fill="currentColor">
                                <path fill-rule="evenodd" d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z" clip-rule="evenodd" />
                            </svg>
                            Simpan Perubahan
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection
