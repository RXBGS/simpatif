@extends('layouts.app')

@section('content')
<div class="max-w-2xl mx-auto bg-white p-8 rounded-xl shadow-sm border border-gray-100 dark:bg-gray-800 dark:border-gray-700">
    <div class="flex items-center mb-6">
        <div class="p-2 rounded-lg bg-blue-50 dark:bg-blue-900/30 mr-4">
            <svg xmlns="http://www.w3.org/2000/svg" class="h-8 w-8 text-blue-600 dark:text-blue-400" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z" />
            </svg>
        </div>
        <div>
            <h1 class="text-2xl font-bold text-gray-800 dark:text-white">Generate Jadwal Akademik</h1>
            <p class="text-sm text-gray-500 dark:text-gray-400">Buat jadwal perkuliahan otomatis</p>
        </div>
    </div>

    <form action="{{ route('schedule.store') }}" method="POST" class="space-y-6">
        @csrf

        <!-- Parameter Jadwal -->
        <div class="bg-blue-50/50 dark:bg-blue-900/10 p-6 rounded-xl border border-blue-100 dark:border-blue-900/20">
            <h2 class="text-lg font-semibold text-blue-800 dark:text-blue-400 mb-4 flex items-center">
                <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 mr-2" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z" />
                </svg>
                Parameter Jadwal
            </h2>

            <div class="space-y-5">
                <div>
                <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">
                    Tahun Akademik
                </label>
                <div class="relative">
                    <div
                    class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                    <svg xmlns="http://www.w3.org/2000/svg"
                        class="h-5 w-5 text-gray-400"
                        fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round"
                            stroke-linejoin="round"
                            stroke-width="2"
                            d="M8 7V3m8 4V3m-9
                                8h10M5 21h14a2 2 0 002-2V7a2
                                2 0 00-2-2H5a2 2 0 00-2
                                2v12a2 2 0 002 2z" />
                    </svg>
                    </div>

                    <select
                    name="tahun_akademik"
                    required
                    class="pl-10 w-full border border-gray-300 dark:border-gray-600
                            dark:bg-gray-700 dark:text-white rounded-lg p-3
                            focus:ring-2 focus:ring-blue-500 focus:border-blue-500
                            transition"
                    >
                    <option value="">— Pilih Tahun Ajaran —</option>
                    @foreach($tahunAjaranOptions as $tahun)
                        <option
                        value="{{ $tahun }}"
                        {{ old('tahun_akademik') == $tahun ? 'selected' : '' }}
                        >
                        {{ $tahun }}
                        </option>
                    @endforeach
                    </select>
                </div>
                <p class="mt-1 text-xs text-gray-500 dark:text-gray-400">
                    Pilih tahun akademik sesuai data kombinasi jadwal.
                </p>
                </div>

                <div>
                    <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">Periode Semester</label>
                    <div class="relative">
                        <select name="semester" class="appearance-none w-full border border-gray-300 dark:border-gray-600 dark:bg-gray-700 dark:text-white rounded-lg p-3 pr-8 focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition">
                            <option value="gasal">Gasal</option>
                            <option value="genap">Genap</option>
                        </select>
                        <div class="absolute inset-y-0 right-0 flex items-center pr-3 pointer-events-none">
                            <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 text-gray-400" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7" />
                            </svg>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Pilihan Ruangan Tersedia per Hari -->
        <div class="bg-green-50/50 dark:bg-green-900/10 p-6 rounded-xl border border-green-100 dark:border-green-900/20">
            <h2 class="text-lg font-semibold text-green-800 dark:text-green-400 mb-4 flex items-center">
                <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 mr-2" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4" />
                </svg>
                Pilih Ruangan Tersedia Per Hari
            </h2>
            @php
                $days = ['Senin', 'Selasa', 'Rabu', 'Kamis', 'Jumat'];
            @endphp
            <div class="space-y-4">
                @foreach ($days as $day)
                <div class="border p-4 rounded-lg">
                    <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">
                        {{ $day }}
                    </label>
                    <div class="flex flex-wrap gap-3">
                        @foreach($ruangan as $r)
                        <div class="flex items-center">
                            <input type="checkbox" id="{{ $day }}_{{ $r->id_ruangan }}" name="availabilities[{{ $day }}][]" value="{{ $r->id_ruangan }}"
                                   class="h-4 w-4 text-green-600 focus:ring-green-500 border-gray-300 rounded">
                            <label for="{{ $day }}_{{ $r->id_ruangan }}" class="ml-2 text-sm text-gray-600 dark:text-gray-300">
                                {{ $r->nama_ruangan }}
                            </label>
                        </div>
                        @endforeach
                    </div>
                </div>
                @endforeach
            </div>
            <p class="mt-2 text-xs text-gray-500 dark:text-gray-400">Centang ruangan yang tersedia untuk tiap hari. Jika tidak dicentang, dianggap semua ruangan tersedia.</p>
        </div>

        <!-- Tombol Submit dan Kembali -->
        <div class="flex flex-col sm:flex-row justify-end gap-4">
            <a href="{{ route('schedule.index') }}" class="text-white bg-gradient-to-r from-cyan-500 to-blue-500 hover:bg-gradient-to-bl focus:ring-4 focus:outline-none focus:ring-cyan-300 font-medium rounded-lg text-sm px-5 py-2.5 text-center transition-all inline-flex items-center">
                <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 mr-2" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18" />
                </svg>
                Kembali
            </a>
            <button type="submit" class="px-6 py-3 bg-gradient-to-r from-indigo-600 to-purple-600 dark:from-indigo-700 dark:to-purple-700 rounded-lg text-white font-medium hover:from-indigo-700 hover:to-purple-700 dark:hover:from-indigo-800 dark:hover:to-purple-800 transition-all shadow-md hover:shadow-lg flex items-center justify-center">
                <svg class="w-6 h-6 mr-1 text-white dark:text-white" aria-hidden="true" xmlns="http://www.w3.org/2000/svg" width="24" height="24" fill="none" viewBox="0 0 24 24">
                    <path stroke="currentColor" stroke-linecap="round" stroke-width="2" d="M8.737 8.737a21.49 21.49 0 0 1 3.308-2.724m0 0c3.063-2.026 5.99-2.641 7.331-1.3 1.827 1.828.026 6.591-4.023 10.64-4.049 4.049-8.812 5.85-10.64 4.023-1.33-1.33-.736-4.218 1.249-7.253m6.083-6.11c-3.063-2.026-5.99-2.641-7.331-1.3-1.827 1.828-.026 6.591 4.023 10.64m3.308-9.34a21.497 21.497 0 0 1 3.308 2.724m2.775 3.386c1.985 3.035 2.579 5.923 1.248 7.253-1.336 1.337-4.245.732-7.295-1.275M14 12a2 2 0 1 1-4 0 2 2 0 0 1 4 0Z"/>
                </svg>
                Generate Jadwal
            </button>
        </div>
    </form>
</div>
@endsection
