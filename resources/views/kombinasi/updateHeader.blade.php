@extends('layouts.app')

@section('content')
<div class="container mx-auto px-4 py-8">
    <div class="max-w-4xl mx-auto">
        <!-- Header with gradient -->
        <div class="flex justify-between items-center mb-8">
            <div>
                <h1 class="text-3xl font-bold bg-gradient-to-r from-blue-600 to-purple-600 bg-clip-text text-transparent dark:from-blue-400 dark:to-purple-400">
                    Edit Header Jadwal
                </h1>
                <p class="text-sm text-gray-500 dark:text-gray-400 mt-1">
                    Update informasi header jadwal perkuliahan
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

        <!-- Card with glass morphism effect -->
        <div class="bg-white/80 backdrop-blur-sm dark:bg-gray-800/90 rounded-xl shadow-lg border border-gray-200/70 dark:border-gray-700 overflow-hidden">
            <div class="p-6">
                <form action="{{ route('kombinasi.updateheader', $kombinasi->id) }}" method="POST">
                    @csrf
                    @method('PUT')

                    <!-- Nama Jadwal -->
                    <div class="mb-6">
                        <label for="nama_jadwal" class="block mb-2 text-sm font-medium text-gray-700 dark:text-gray-300">
                            Nama Jadwal
                            <span class="text-red-500">*</span>
                        </label>
                        <input
                            type="text"
                            id="nama_jadwal"
                            name="nama_jadwal"
                            value="{{ old('nama_jadwal', $kombinasi->nama_jadwal) }}"
                            class="w-full px-4 py-2.5 text-sm bg-white dark:bg-gray-700 border border-gray-300 dark:border-gray-600 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 dark:focus:ring-blue-500 dark:focus:border-blue-500 shadow-sm transition duration-200"
                            placeholder="Masukkan nama jadwal"
                        >
                        @error('nama_jadwal')
                            <p class="mt-1 text-red-500 text-xs">{{ $message }}</p>
                        @enderror
                    </div>

                    <!-- Tahun Akademik -->
                    <div class="mb-6">
                        <label for="tahun_akademik" class="block mb-2 text-sm font-medium text-gray-700 dark:text-gray-300">
                            Tahun Akademik
                            <span class="text-red-500">*</span>
                        </label>
                        <input
                            type="text"
                            id="tahun_akademik"
                            name="tahun_akademik"
                            value="{{ old('tahun_akademik', $kombinasi->tahun_akademik) }}"
                            class="w-full px-4 py-2.5 text-sm bg-white dark:bg-gray-700 border border-gray-300 dark:border-gray-600 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 dark:focus:ring-blue-500 dark:focus:border-blue-500 shadow-sm transition duration-200"
                            placeholder="Contoh: 2024/2025"
                        >
                        @error('tahun_akademik')
                            <p class="mt-1 text-red-500 text-xs">{{ $message }}</p>
                        @enderror
                    </div>

                    <!-- Semester -->
                    <div class="mb-8">
                        <label for="semester" class="block mb-2 text-sm font-medium text-gray-700 dark:text-gray-300">
                            Semester
                            <span class="text-red-500">*</span>
                        </label>
                        <select
                            id="semester"
                            name="semester"
                            class="w-full px-4 py-2.5 text-sm bg-white dark:bg-gray-700 border border-gray-300 dark:border-gray-600 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 dark:focus:ring-blue-500 dark:focus:border-blue-500 shadow-sm transition duration-200"
                        >
                            @foreach($semesterOptions as $value => $label)
                                <option
                                    value="{{ $value }}"
                                    {{ (old('semester', $kombinasi->semester) === $value ? 'selected' : '' )}}
                                >
                                    {{ $label }}
                                </option>
                            @endforeach
                        </select>
                        @error('semester')
                            <p class="mt-1 text-red-500 text-xs">{{ $message }}</p>
                        @enderror
                    </div>

                    <!-- Submit Button -->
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
