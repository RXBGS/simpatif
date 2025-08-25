@extends('layouts.app')

@section('content')
    <div class="flex justify-between items-center mb-6">
        <h1 class="text-2xl font-bold bg-gradient-to-r from-blue-600 to-purple-600 bg-clip-text text-transparent dark:from-blue-400 dark:to-purple-400">EDIT DATA MATAKULIAH</h1>
    </div>

    <div class="mb-6">
        <a href="{{ route('matakuliah.index') }}" class="text-white bg-gradient-to-r from-cyan-500 to-blue-500 hover:bg-gradient-to-bl focus:ring-4 focus:outline-none focus:ring-cyan-300 font-medium rounded-lg text-sm px-5 py-2.5 text-center inline-flex items-center">
            <svg class="w-5 h-5 mr-2" aria-hidden="true" xmlns="http://www.w3.org/2000/svg" width="24" height="24" fill="none" viewBox="0 0 24 24">
                <path stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 12h14M5 12l4-4m-4 4 4 4"/>
            </svg>
            Kembali
        </a>
    </div>

    <div class="bg-white p-6 rounded-lg shadow-md">
        <form method="POST" action="{{ route('matakuliah.update', $matakuliah->id_matakuliah) }}" enctype="multipart/form-data">
            @csrf
            @method('PUT')
            <div class="mb-4">
                <div class="grid gap-6 mb-6 md:grid-cols-2">
                    <!-- Nama Matakuliah -->
                    <div>
                        <label for="nama_matakuliah" class="block mb-2 text-sm font-bold text-gray-900">Nama Matakuliah</label>
                        <input type="text" id="nama_matakuliah" name="nama_matakuliah"
                               value="{{ old('nama_matakuliah', $matakuliah->nama_matakuliah) }}"
                               class="bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-blue-500 focus:border-blue-500 block w-full p-2.5"
                               placeholder="Masukkan Nama Matakuliah" required />
                        @error('nama_matakuliah')
                            <p class="mt-1 text-sm text-red-500">{{ $message }}</p>
                        @enderror
                    </div>

                    <!-- Kode Matakuliah -->
                    <div>
                        <label for="kode_matakuliah" class="block mb-2 text-sm font-bold text-gray-900">Kode Matakuliah</label>
                        <input type="text" id="kode_matakuliah" name="kode_matakuliah"
                               value="{{ old('kode_matakuliah', $matakuliah->kode_matakuliah) }}"
                               class="bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-blue-500 focus:border-blue-500 block w-full p-2.5"
                               placeholder="Masukkan Kode Matakuliah" required />
                        @error('kode_matakuliah')
                            <p class="mt-1 text-sm text-red-500">{{ $message }}</p>
                        @enderror
                    </div>

                    <!-- SKS -->
                    <div>
                        <label for="sks" class="block mb-2 text-sm font-bold text-gray-900">SKS (Sistem Kredit Semester)</label>
                        <input type="number" id="sks" name="sks"
                               value="{{ old('sks', $matakuliah->sks) }}"
                               class="bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-blue-500 focus:border-blue-500 block w-full p-2.5"
                               placeholder="Masukkan SKS" required />
                        @error('sks')
                            <p class="mt-1 text-sm text-red-500">{{ $message }}</p>
                        @enderror
                    </div>

                    <!-- Semester -->
                    <div>
                        <label for="semester_tempuh" class="block mb-2 text-sm font-bold text-gray-900">Semester</label>
                        <select id="semester_tempuh" name="semester_tempuh"
                                class="bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-blue-500 focus:border-blue-500 block w-full p-2.5" required>
                            <option value="" disabled>Pilih Semester</option>
                            @for($i = 1; $i <= 8; $i++)
                                <option value="{{ $i }}" {{ old('semester_tempuh', $matakuliah->semester_tempuh) == $i ? 'selected' : '' }}>
                                    Semester {{ $i }}
                                </option>
                            @endfor
                        </select>
                        @error('semester_tempuh')
                            <p class="mt-1 text-sm text-red-500">{{ $message }}</p>
                        @enderror
                    </div>

                    <!-- Praktikum -->
                    <div>
                        <label for="praktikum" class="block mb-2 text-sm font-bold text-gray-900">Mata Kuliah Praktikum</label>
                        <select id="praktikum" name="praktikum"
                                class="bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-blue-500 focus:border-blue-500 block w-full p-2.5" required>
                            <option value="Iya" {{ old('praktikum', $matakuliah->praktikum) == 'Iya' ? 'selected' : '' }}>Iya</option>
                            <option value="Tidak" {{ old('praktikum', $matakuliah->praktikum) == 'Tidak' ? 'selected' : '' }}>Tidak</option>
                        </select>
                        @error('praktikum')
                            <p class="mt-1 text-sm text-red-500">{{ $message }}</p>
                        @enderror
                    </div>
                </div>
            </div>

            <button type="submit" class="text-white bg-gradient-to-r from-green-500 to-green-600 hover:bg-gradient-to-bl focus:ring-4 focus:outline-none focus:ring-green-300 font-medium rounded-lg text-sm px-5 py-2.5 text-center inline-flex items-center">
                <svg class="w-5 h-5 mr-2" aria-hidden="true" xmlns="http://www.w3.org/2000/svg" width="24" height="24" fill="currentColor" viewBox="0 0 24 24">
                    <path fill-rule="evenodd" d="M5 3a2 2 0 0 0-2 2v14a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2V7.414A2 2 0 0 0 20.414 6L18 3.586A2 2 0 0 0 16.586 3H5Zm3 11a1 1 0 0 1 1-1h6a1 1 0 0 1 1 1v6H8v-6Zm1-7V5h6v2a1 1 0 0 1-1 1h-4a1 1 0 1-1-1Z" clip-rule="evenodd"/>
                    <path fill-rule="evenodd" d="M14 17h-4v-2h4v2Z" clip-rule="evenodd"/>
                </svg>
                Update
            </button>
        </form>
    </div>
@endsection
