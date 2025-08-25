@extends('layouts.app')

@section('content')
    <header class="flex flex-col md:flex-row items-start md:items-center justify-between gap-4 mb-6">
        <div>
            <h1 class="text-2xl md:text-3xl font-bold bg-gradient-to-r from-blue-600 to-purple-600 bg-clip-text text-transparent dark:from-blue-400 dark:to-purple-400">Daftar Data Matakuliah</h1>
            <p class="text-gray-600">Pengelolaan data matakuliah</p>
        </div>

        <div class="flex flex-col sm:flex-row gap-3 w-full md:w-auto">
            <a href="{{ route('matakuliah.create') }}" class="text-white bg-gradient-to-r from-cyan-500 to-blue-500 hover:bg-gradient-to-bl focus:ring-4 focus:outline-none focus:ring-cyan-300 font-medium rounded-lg text-sm px-5 py-2.5 text-center inline-flex items-center">
                <svg class="w-5 h-5 mr-2" aria-hidden="true" xmlns="http://www.w3.org/2000/svg" fill="currentColor" viewBox="0 0 24 24">
                    <path fill-rule="evenodd" d="M11 4.717c-2.286-.58-4.16-.756-7.045-.71A1.99 1.99 0 0 0 2 6v11c0 1.133.934 2.022 2.044 2.007 2.759-.038 4.5.16 6.956.791V4.717Zm2 15.081c2.456-.631 4.198-.829 6.956-.791A2.013 2.013 0 0 0 22 16.999V6a1.99 1.99 0 0 0-1.955-1.993c-2.885-.046-4.76.13-7.045.71v15.081Z" clip-rule="evenodd"/>
                </svg>
                Tambah Data
            </a>
        </div>
    </header>

    <div class="bg-white rounded-lg shadow p-4 mb-6">
        <form action="{{ route('matakuliah.index') }}" method="GET" class="flex flex-col sm:flex-row gap-3">
            <div class="relative flex-grow">
                <div class="absolute inset-y-0 start-0 flex items-center ps-3 pointer-events-none">
                    <svg class="w-5 h-5 text-gray-500" aria-hidden="true" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24">
                        <path stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 19V4a1 1 0 0 1 1-1h12a1 1 0 0 1 1 1v13H7a2 2 0 0 0-2 2Zm0 0a2 2 0 0 0 2 2h12M9 3v14m7 0v4"/>
                    </svg>
                </div>
                <input type="text" name="search" id="search"
                       class="bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-blue-500 focus:border-blue-500 block w-full ps-10 p-2.5"
                       placeholder="Cari berdasarkan Nama Mata Kuliah atau Kode..."
                       value="{{ request('search') }}"
                       required>
            </div>

            <div class="flex gap-2">
                <button type="submit" class="text-white bg-gradient-to-r from-cyan-500 to-blue-500 hover:bg-gradient-to-bl focus:ring-4 focus:outline-none focus:ring-cyan-300 font-medium rounded-lg text-sm px-5 py-2.5 text-center inline-flex items-center">
                    <svg class="w-4 h-4 mr-2" aria-hidden="true" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 20 20">
                        <path stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="m19 19-4-4m0-7A7 7 0 1 1 1 8a7 7 0 0 1 14 0Z"/>
                    </svg>
                    Cari
                </button>

                @if(request('search'))
                    <a href="{{ route('matakuliah.index') }}"
                       class="text-white bg-gradient-to-r from-gray-500 to-gray-700 hover:bg-gradient-to-bl focus:ring-4 focus:outline-none focus:ring-gray-300 font-medium rounded-lg text-sm px-5 py-2.5 text-center inline-flex items-center">
                        <svg class="w-4 h-4 mr-2" aria-hidden="true" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 14 10">
                            <path stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 5H1m0 0 4 4M1 5l4-4"/>
                        </svg>
                        Reset
                    </a>
                @endif
            </div>
        </form>
    </div>

    @if($matakuliah->isEmpty() && request('search'))
        <div class="p-4 mb-6 text-sm text-yellow-800 rounded-lg bg-yellow-50">
            Data tidak ditemukan untuk pencarian "{{ request('search') }}"
        </div>
    @endif

    <!-- Group matakuliah by semester -->
    @php
        $groupedMatakuliah = $matakuliah->groupBy('semester_tempuh')->sortBy(function($item, $key) {
            return $key;
        });

        // Split into chunks of 2 semesters per row
        $semesterChunks = $groupedMatakuliah->chunk(2);
    @endphp

    @foreach($semesterChunks as $chunk)
    <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-6">
        @foreach($chunk as $semester => $matakuliahPerSemester)
        <div class="bg-white rounded-lg shadow overflow-hidden h-full flex flex-col">
            <div class="bg-gradient-to-r from-purple-500 to-blue-600 px-6 py-3 border-b">
                <h2 class="text-lg font-semibold text-white">Semester {{ $semester }}</h2>
            </div>

            <div class="overflow-x-auto flex-grow">
                <table class="w-full text-sm text-left text-gray-700">
                    <thead class="text-xs text-gray-700 uppercase bg-gray-50">
                        <tr>
                            <th scope="col" class="px-4 py-2 text-center w-10">No.</th>
                            <th scope="col" class="px-4 py-2">Mata Kuliah</th>
                            <th scope="col" class="px-4 py-2 text-center w-16">SKS</th>
                            <th scope="col" class="px-4 py-2 text-right w-20">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($matakuliahPerSemester as $data)
                            <tr class="bg-white border-b hover:bg-gray-50">
                                <td class="px-4 py-3 text-center">{{ $loop->iteration }}</td>
                                <td class="px-4 py-3">
                                    <div class="font-medium text-gray-900">{{ $data->nama_matakuliah }}</div>
                                    <div class="text-xs text-gray-500">{{ $data->kode_matakuliah }}</div>
                                </td>
                                <td class="px-4 py-3 text-center">{{ $data->sks }}</td>
                                <td class="px-4 py-3 text-right">
                                    <button data-modal-target="modal-{{ $data->id_matakuliah }}" data-modal-toggle="modal-{{ $data->id_matakuliah }}"
                                        class="text-white bg-gradient-to-r from-cyan-500 to-blue-500 hover:bg-gradient-to-bl focus:ring-4 focus:outline-none focus:ring-cyan-300 font-medium rounded-lg text-xs px-3 py-1.5 text-center inline-flex items-center">
                                        <svg class="w-3 h-3 mr-1" aria-hidden="true" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24">
                                            <path stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="m21 21-3.5-3.5M17 10a7 7 0 1 1-14 0 7 7 0 0 1 14 0Z"/>
                                        </svg>
                                        Detail
                                    </button>
                                </td>
                            </tr>

                            <!-- Modal for each mata kuliah -->
                            <div id="modal-{{ $data->id_matakuliah }}" data-modal-backdrop="static" tabindex="-1" aria-hidden="true"
                                class="hidden overflow-y-auto overflow-x-hidden fixed top-0 right-0 left-0 z-50 w-full md:inset-0 h-[calc(100%-1rem)] max-h-full">
                                <div class="relative p-4 w-full max-w-2xl max-h-full">
                                    <div class="relative bg-white rounded-lg shadow">
                                        <div class="flex items-center justify-between p-4 md:p-5 border-b rounded-t bg-gradient-to-r from-purple-500 to-blue-600">
                                            <h3 class="text-lg font-semibold text-white">
                                                Detail Mata Kuliah
                                            </h3>
                                            <button type="button" class="text-white bg-transparent hover:bg-gray-200 hover:text-gray-900 rounded-lg text-sm w-8 h-8 ms-auto inline-flex justify-center items-center" data-modal-hide="modal-{{ $data->id_matakuliah }}">
                                                <svg class="w-3 h-3" aria-hidden="true" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 14 14">
                                                    <path stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="m1 1 6 6m0 0 6 6M7 7l6-6M7 7l-6 6"/>
                                                </svg>
                                                <span class="sr-only">Close modal</span>
                                            </button>
                                        </div>
                                        <div class="p-4 md:p-5 space-y-3">
                                            <div class="grid grid-cols-2 gap-y-2 items-baseline">
                                                <p class="font-medium text-gray-900">Nama Mata Kuliah</p>
                                                <p class="text-gray-700">{{ $data->nama_matakuliah }}</p>

                                                <p class="font-medium text-gray-900">Kode Matakuliah</p>
                                                <p class="text-gray-700">{{ $data->kode_matakuliah }}</p>

                                                <p class="font-medium text-gray-900">SKS</p>
                                                <p class="text-gray-700">{{ $data->sks }}</p>

                                                <p class="font-medium text-gray-900">Semester Tempuh</p>
                                                <p class="text-gray-700">Semester {{ $data->semester_tempuh }}</p>

                                                <p class="font-medium text-gray-900">Praktikum</p>
                                                <p class="text-gray-700">{{ $data->praktikum }}</p>
                                            </div>
                                        </div>
                                        <div class="flex items-center justify-end p-4 md:p-5 border-t border-gray-200 rounded-b gap-2">
                                            <a href="{{ route('matakuliah.edit', $data->id_matakuliah) }}"
                                                class="text-white bg-gradient-to-r from-green-500 to-green-600 hover:bg-gradient-to-bl focus:ring-4 focus:outline-none focus:ring-green-300 font-medium rounded-lg text-xs px-3 py-2 text-center">
                                                Edit
                                            </a>
                                            <form action="{{ route('matakuliah.destroy', $data->id_matakuliah) }}" method="POST" class="inline-block">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit"
                                                        onclick="return confirm('Apakah Anda yakin ingin menghapus data ini?')"
                                                        class="text-white bg-gradient-to-r from-red-500 to-red-600 hover:bg-gradient-to-bl focus:ring-4 focus:outline-none focus:ring-red-300 font-medium rounded-lg text-xs px-3 py-2 text-center">
                                                    Hapus
                                                </button>
                                            </form>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
        @endforeach
    </div>
    @endforeach
@endsection
