@extends('layouts.app')

@section('content')
<div class="py-4 sm:py-6">
    <div class="mx-auto px-4 sm:px-6 lg:px-8 w-full max-w-[calc(100%-32px)] sm:max-w-7xl">
        <!-- Header Section -->
        <div class="flex flex-col md:flex-row items-start md:items-center justify-between gap-4 mb-6">
            <div>
                <h2 class="font-semibold text-xl bg-gradient-to-r from-blue-600 to-purple-600 bg-clip-text text-transparent dark:from-blue-400 dark:to-purple-400 dark:text-gray-200 leading-tight">
                    Data Dosen
                </h2>
                <p class="text-gray-600 dark:text-gray-400 mt-1">Pengelolaan data dosen</p>
            </div>

            <!-- Add Button with improved gradient design -->
            <a href="{{ route('dosen.create') }}" class="flex items-center justify-center px-5 py-2.5 text-sm font-medium text-white bg-gradient-to-r from-cyan-500 to-blue-500 hover:bg-gradient-to-bl focus:ring-4 focus:outline-none focus:ring-cyan-300 rounded-lg shadow-md transition-all duration-300 transform hover:scale-105 w-full md:w-auto">
                <svg class="w-5 h-5 mr-2 -ml-1" aria-hidden="true" xmlns="http://www.w3.org/2000/svg" fill="currentColor" viewBox="0 0 24 24">
                    <path fill-rule="evenodd" d="M9 4a4 4 0 1 0 0 8 4 4 0 0 0 0-8Zm-2 9a4 4 0 0 0-4 4v1a2 2 0 0 0 2 2h8a2 2 0 0 0 2-2v-1a4 4 0 0 0-4-4H7Zm8-1a1 1 0 0 1 1-1h1v-1a1 1 0 1 1 2 0v1h1a1 1 0 1 1 0 2h-1v1a1 1 0 1 1-2 0v-1h-1a1 1 0 0 1-1-1Z" clip-rule="evenodd"/>
                </svg>
                Tambah Data
            </a>
        </div>

        <!-- Search Form with improved design -->
        <form action="{{ route('dosen.index') }}" method="GET" class="flex flex-col sm:flex-row items-center gap-2 mb-6">
            <div class="relative w-full">
                <div class="absolute inset-y-0 start-0 flex items-center ps-3 pointer-events-none">
                    <svg class="w-5 h-5 text-gray-500 dark:text-gray-400" aria-hidden="true" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24">
                        <path stroke="currentColor" stroke-linecap="round" stroke-width="2" d="M4.5 17H4a1 1 0 0 1-1-1 3 3 0 0 1 3-3h1m0-3.05A2.5 2.5 0 1 1 9 5.5M19.5 17h.5a1 1 0 0 0 1-1 3 3 0 0 0-3-3h-1m0-3.05a2.5 2.5 0 1 0-2-4.45m.5 13.5h-7a1 1 0 0 1-1-1 3 3 0 0 1 3-3h3a3 3 0 0 1 3 3 1 1 0 0 1-1 1Zm-1-9.5a2.5 2.5 0 1 1-5 0 2.5 2.5 0 0 1 5 0Z"/>
                    </svg>
                </div>
                <input type="text" name="search" id="search"
                       class="bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-blue-500 focus:border-blue-500 block w-full ps-10 p-2.5 dark:bg-gray-700 dark:border-gray-600 dark:placeholder-gray-400 dark:text-white"
                       placeholder="Cari berdasarkan Nama atau NIDN..."
                       value="{{ request('search') }}"
                       required>
            </div>

            <button type="submit" class="w-full sm:w-auto inline-flex items-center justify-center px-4 py-2.5 text-sm font-medium text-white bg-gradient-to-r from-cyan-500 to-blue-500 rounded-lg shadow-md hover:bg-gradient-to-bl focus:ring-4 focus:outline-none focus:ring-cyan-300 transition-all duration-300">
                <svg class="w-4 h-4 mr-2" aria-hidden="true" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 20 20">
                    <path stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="m19 19-4-4m0-7A7 7 0 1 1 1 8a7 7 0 0 1 14 0Z"/>
                </svg>
                Search
            </button>

            @if(request('search'))
                <a href="{{ route('dosen.index') }}"
                   class="w-full sm:w-auto inline-flex items-center justify-center px-4 py-2.5 text-sm font-medium text-white bg-gradient-to-r from-gray-600 to-gray-700 rounded-lg shadow-md hover:from-gray-700 hover:to-gray-800 focus:ring-4 focus:outline-none focus:ring-gray-300 dark:focus:ring-gray-800 transition-all duration-300">
                    <svg class="w-4 h-4 mr-2" aria-hidden="true" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 14 10">
                        <path stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 5H1m0 0 4 4M1 5l4-4"/>
                    </svg>
                    Reset
                </a>
            @endif
        </form>

        @if(session('success'))
        <div class="p-4 mb-6 text-sm text-green-800 rounded-lg bg-green-50 border border-green-200 dark:bg-gray-800 dark:text-green-400 dark:border-green-800">
            <div class="flex items-center">
                <svg class="w-5 h-5 mr-2" aria-hidden="true" xmlns="http://www.w3.org/2000/svg" fill="currentColor" viewBox="0 0 20 20">
                    <path d="M10 .5a9.5 9.5 0 1 0 9.5 9.5A9.51 9.51 0 0 0 10 .5Zm3.707 8.207-4 4a1 1 0 0 1-1.414 0l-2-2a1 1 0 0 1 1.414-1.414L9 10.586l3.293-3.293a1 1 0 0 1 1.414 1.414Z"/>
                </svg>
                <span class="font-medium">{{ session('success') }}</span>
            </div>
        </div>
        @endif

        @if($dosen->isEmpty() && request('search'))
            <div class="p-4 mb-6 text-sm text-yellow-800 rounded-lg bg-yellow-50 border border-yellow-200 dark:bg-gray-800 dark:text-yellow-400 dark:border-yellow-800">
                <div class="flex items-center">
                    <svg class="w-5 h-5 mr-2" aria-hidden="true" xmlns="http://www.w3.org/2000/svg" fill="currentColor" viewBox="0 0 20 20">
                        <path d="M10 .5a9.5 9.5 0 1 0 9.5 9.5A9.51 9.51 0 0 0 10 .5ZM10 15a1 1 0 0 1 0-2 1 1 0 0 1 0 2Zm1-4a1 1 0 0 1-2 0V6a1 1 0 0 1 2 0v5Z"/>
                    </svg>
                    <span class="font-medium">Data tidak ditemukan untuk pencarian "{{ request('search') }}"</span>
                </div>
            </div>
        @endif

        <div class="bg-white dark:bg-gray-800 rounded-lg shadow-md border border-gray-200 dark:border-gray-700 overflow-hidden">
            <div class="overflow-x-auto">
                <table class="w-full text-sm text-left text-gray-500 dark:text-gray-400">
                    <thead class="text-xs text-white uppercase bg-gradient-to-r from-purple-500 to-blue-600 dark:text-white">
                        <tr>
                            <th scope="col" class="px-4 py-3 text-center sm:px-6 sm:py-3">
                                No.
                            </th>
                            <th scope="col" class="px-4 py-3 sm:px-6 sm:py-3">
                                Nama Dosen
                            </th>
                            <th scope="col" class="px-4 py-3 sm:px-6 sm:py-3">
                                NIDN
                            </th>
                            <th scope="col" class="px-4 py-3 text-right sm:px-6 sm:py-3">
                                Aksi
                            </th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($dosen as $data)
                            <tr class="bg-white border-b dark:bg-gray-800 dark:border-gray-700 hover:bg-gray-50 dark:hover:bg-gray-600">
                                <td class="px-4 py-4 text-center sm:px-6">
                                    {{ $loop->iteration }}
                                </td>
                                <td class="px-4 py-4 font-medium text-gray-900 dark:text-white sm:px-6">
                                    {{ $data->nama_dosen }}
                                </td>
                                <td class="px-4 py-4 sm:px-6">
                                    {{ $data->nidn }}
                                </td>
                                <td class="px-4 py-4 text-right space-x-1 sm:space-x-2 sm:px-6">
                                    <!-- View Button -->
                                    <button data-modal-target="modal-{{ $data->id_dosen }}" data-modal-toggle="modal-{{ $data->id_dosen }}"
                                        class="inline-flex items-center px-2 py-1.5 sm:px-3 sm:py-2 text-xs font-medium text-center text-white bg-gradient-to-r from-cyan-500 to-blue-500 rounded-lg hover:bg-gradient-to-bl focus:ring-4 focus:outline-none focus:ring-cyan-300 shadow-sm transition-all duration-300">
                                        <svg class="w-3 h-3 sm:w-4 sm:h-4 mr-1" aria-hidden="true" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24">
                                            <path stroke="currentColor" stroke-linecap="round" stroke-width="2" d="m21 21-3.5-3.5M17 10a7 7 0 1 1-14 0 7 7 0 0 1 14 0Z"/>
                                        </svg>
                                        <span class="hidden sm:inline">Detail</span>
                                    </button>
                                    <!-- Edit Button -->
                                    <a href="{{ route('dosen.edit', $data->id_dosen) }}"
                                        class="inline-flex items-center px-2 py-1.5 sm:px-3 sm:py-2 text-xs font-medium text-center text-white bg-gradient-to-r from-green-500 to-green-600 rounded-lg hover:from-green-600 hover:to-green-700 focus:ring-4 focus:outline-none focus:ring-green-300 dark:focus:ring-green-800 shadow-sm transition-all duration-300">
                                        <svg class="w-3 h-3 sm:w-4 sm:h-4 mr-1" aria-hidden="true" xmlns="http://www.w3.org/2000/svg" fill="currentColor" viewBox="0 0 24 24">
                                            <path fill-rule="evenodd" d="M8 7V2.221a2 2 0 0 0-.5.365L3.586 6.5a2 2 0 0 0-.365.5H8Zm2 0V2h7a2 2 0 0 1 2 2v.126a5.087 5.087 0 0 0-4.74 1.368v.001l-6.642 6.642a3 3 0 0 0-.82 1.532l-.74 3.692a3 3 0 0 0 3.53 3.53l3.694-.738a3 3 0 0 0 1.532-.82L19 15.149V20a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2V9h5a2 2 0 0 0 2-2Z" clip-rule="evenodd"/>
                                        </svg>
                                        <span class="hidden sm:inline">Edit</span>
                                    </a>

                                    <!-- Delete Button -->
                                    <form action="{{ route('dosen.destroy', $data->id_dosen) }}" method="POST" class="inline-block">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit"
                                                onclick="return confirm('Apakah Anda yakin ingin menghapus data ini?')"
                                                class="inline-flex items-center px-2 py-1.5 sm:px-3 sm:py-2 text-xs font-medium text-center text-white bg-gradient-to-r from-red-500 to-red-600 rounded-lg hover:from-red-600 hover:to-red-700 focus:ring-4 focus:outline-none focus:ring-red-300 dark:focus:ring-red-800 shadow-sm transition-all duration-300">
                                            <svg class="w-3 h-3 sm:w-4 sm:h-4 mr-1" aria-hidden="true" xmlns="http://www.w3.org/2000/svg" fill="currentColor" viewBox="0 0 24 24">
                                                <path fill-rule="evenodd" d="M8.586 2.586A2 2 0 0 1 10 2h4a2 2 0 0 1 2 2v2h3a1 1 0 1 1 0 2v12a2 2 0 0 1-2 2H7a2 2 0 0 1-2-2V8a1 1 0 0 1 0-2h3V4a2 2 0 0 1 .586-1.414ZM10 6h4V4h-4v2Zm1 4a1 1 0 1 0-2 0v8a1 1 0 1 0 2 0v-8Zm4 0a1 1 0 1 0-2 0v8a1 1 0 1 0 2 0v-8Z" clip-rule="evenodd"/>
                                            </svg>
                                            <span class="hidden sm:inline">Hapus</span>
                                        </button>
                                    </form>
                                </td>
                            </tr>

                            <!-- Modal for each lecturer -->
                            <div id="modal-{{ $data->id_dosen }}" tabindex="-1" aria-hidden="true"
                                class="fixed top-0 left-0 right-0 z-[60] hidden w-full p-4 overflow-x-hidden overflow-y-auto md:inset-0 h-[calc(100%-1rem)] max-h-full">
                                <div class="relative p-4 w-full max-w-2xl max-h-full">
                                    <div class="relative bg-white rounded-lg shadow dark:bg-gray-700">
                                        <div class="flex items-center justify-between p-4 md:p-5 border-b rounded-t dark:border-gray-600">
                                            <h3 class="text-xl font-semibold text-gray-900 dark:text-white">
                                                Detail Dosen: {{ $data->nama_dosen }}
                                            </h3>
                                            <button type="button" class="text-gray-400 bg-transparent hover:bg-gray-200 hover:text-gray-900 rounded-lg text-sm w-8 h-8 ms-auto inline-flex justify-center items-center dark:hover:bg-gray-600 dark:hover:text-white" data-modal-hide="modal-{{ $data->id_dosen }}">
                                                <svg class="w-3 h-3" aria-hidden="true" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 14 14">
                                                    <path stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="m1 1 6 6m0 0 6 6M7 7l6-6M7 7l-6 6"/>
                                                </svg>
                                                <span class="sr-only">Close modal</span>
                                            </button>
                                        </div>
                                        <div class="p-4 md:p-5 space-y-4">
                                            <div class="flex flex-col sm:flex-row">
                                                <div class="mr-4 mb-4 sm:mb-0">
                                                    @if ($data->foto)
                                                        <img src="{{ asset('storage/' . $data->foto) }}" alt="Foto Dosen" class="rounded-lg w-32 h-32 object-cover border border-gray-200 dark:border-gray-600">
                                                    @else
                                                        <div class="w-32 h-32 bg-gray-100 rounded-lg flex items-center justify-center border border-gray-200 dark:bg-gray-600 dark:border-gray-500">
                                                            <span class="text-gray-500 dark:text-gray-300">No Photo</span>
                                                        </div>
                                                    @endif
                                                </div>
                                                <div class="grid grid-cols-2 gap-y-2 items-center text-gray-900 dark:text-gray-300">
                                                    <p class="text-left font-bold">Nama Dosen</p>
                                                    <p class="-ml-2">: {{ $data->nama_dosen }}</p>

                                                    <p class="text-left font-bold">NIDN</p>
                                                    <p class="-ml-2">: {{ $data->nidn }}</p>

                                                    <p class="text-left font-bold">Jabatan</p>
                                                    <p class="-ml-2">: {{ $data->jabatan }}</p>

                                                    <p class="text-left font-bold">Email</p>
                                                    <p class="-ml-2">: {{ $data->email }}</p>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="flex items-center p-4 md:p-5 border-t border-gray-200 dark:border-gray-600 rounded-b space-x-2">
                                            <!-- Edit Button -->
                                            <a href="{{ route('dosen.edit', $data->id_dosen) }}"
                                                class="inline-flex items-center px-3 py-2 text-xs font-medium text-center text-white bg-gradient-to-r from-green-500 to-green-600 rounded-lg hover:from-green-600 hover:to-green-700 focus:ring-4 focus:outline-none focus:ring-green-300 dark:focus:ring-green-800 shadow-sm transition-all duration-300">
                                                <svg class="w-4 h-4 mr-1" aria-hidden="true" xmlns="http://www.w3.org/2000/svg" fill="currentColor" viewBox="0 0 24 24">
                                                    <path fill-rule="evenodd" d="M8 7V2.221a2 2 0 0 0-.5.365L3.586 6.5a2 2 0 0 0-.365.5H8Zm2 0V2h7a2 2 0 0 1 2 2v.126a5.087 5.087 0 0 0-4.74 1.368v.001l-6.642 6.642a3 3 0 0 0-.82 1.532l-.74 3.692a3 3 0 0 0 3.53 3.53l3.694-.738a3 3 0 0 0 1.532-.82L19 15.149V20a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2V9h5a2 2 0 0 0 2-2Z" clip-rule="evenodd"/>
                                                </svg>
                                                Edit
                                            </a>

                                            <!-- Delete Button -->
                                            <form action="{{ route('dosen.destroy', $data->id_dosen) }}" method="POST" class="inline-block">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit"
                                                        onclick="return confirm('Apakah Anda yakin ingin menghapus data ini?')"
                                                        class="inline-flex items-center px-3 py-2 text-xs font-medium text-center text-white bg-gradient-to-r from-red-500 to-red-600 rounded-lg hover:from-red-600 hover:to-red-700 focus:ring-4 focus:outline-none focus:ring-red-300 dark:focus:ring-red-800 shadow-sm transition-all duration-300">
                                                    <svg class="w-4 h-4 mr-1" aria-hidden="true" xmlns="http://www.w3.org/2000/svg" fill="currentColor" viewBox="0 0 24 24">
                                                        <path fill-rule="evenodd" d="M8.586 2.586A2 2 0 0 1 10 2h4a2 2 0 0 1 2 2v2h3a1 1 0 1 1 0 2v12a2 2 0 0 1-2 2H7a2 2 0 0 1-2-2V8a1 1 0 0 1 0-2h3V4a2 2 0 0 1 .586-1.414ZM10 6h4V4h-4v2Zm1 4a1 1 0 1 0-2 0v8a1 1 0 1 0 2 0v-8Zm4 0a1 1 0 1 0-2 0v8a1 1 0 1 0 2 0v-8Z" clip-rule="evenodd"/>
                                                    </svg>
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

            <!-- Pagination -->
            <div class="mt-6 sm:mt-8 flex flex-col items-center">
                <!-- Help text -->
                <span class="text-xs sm:text-sm text-gray-700 dark:text-gray-400">
                    Showing <span class="font-semibold text-gray-900 dark:text-white">{{ $dosen->firstItem() }}</span> to <span class="font-semibold text-gray-900 dark:text-white">{{ $dosen->lastItem() }}</span> of <span class="font-semibold text-gray-900 dark:text-white">{{ $dosen->total() }}</span> Entries
                </span>

                <!-- Buttons -->
                <div class="inline-flex mt-2 xs:mt-0">
                    @if ($dosen->onFirstPage())
                        <span class="flex items-center justify-center px-3 h-8 sm:px-4 sm:h-10 text-xs sm:text-base font-medium text-white bg-gray-400 rounded-s cursor-not-allowed dark:bg-gray-700 dark:text-gray-400">
                            Prev
                        </span>
                    @else
                        <a href="{{ $dosen->previousPageUrl() }}" class="flex items-center justify-center px-3 h-8 sm:px-4 sm:h-10 text-xs sm:text-base font-medium text-white bg-gray-800 rounded-s hover:bg-gray-900 dark:bg-gray-800 dark:border-gray-700 dark:text-gray-400 dark:hover:bg-gray-700 dark:hover:text-white">
                            Prev
                        </a>
                    @endif

                    @if ($dosen->hasMorePages())
                        <a href="{{ $dosen->nextPageUrl() }}" class="flex items-center justify-center px-3 h-8 sm:px-4 sm:h-10 text-xs sm:text-base font-medium text-white bg-gray-800 border-0 border-s border-gray-700 rounded-e hover:bg-gray-900 dark:bg-gray-800 dark:border-gray-700 dark:text-gray-400 dark:hover:bg-gray-700 dark:hover:text-white">
                            Next
                        </a>
                    @else
                        <span class="flex items-center justify-center px-3 h-8 sm:px-4 sm:h-10 text-xs sm:text-base font-medium text-white bg-gray-400 border-0 border-s border-gray-700 rounded-e cursor-not-allowed dark:bg-gray-700 dark:text-gray-400">
                            Next
                        </span>
                    @endif
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
