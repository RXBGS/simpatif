@extends('layouts.app')

@section('content')
<div class="flex flex-col md:flex-row items-start md:items-center justify-between gap-4 mb-6">
    <div>
        <h1 class="text-2xl md:text-3xl font-bold bg-gradient-to-r from-blue-600 to-purple-600 bg-clip-text text-transparent dark:from-blue-400 dark:to-purple-400">Riwayat Jadwal Otomatis</h1>
        <p class="text-gray-600">Daftar hasil generate jadwal perkuliahan</p>
    </div>

    <div class="flex flex-col sm:flex-row gap-3 w-full md:w-auto">
        <a href="{{ route('schedule.create') }}"
           class="text-white bg-gradient-to-r from-cyan-500 to-blue-500 hover:bg-gradient-to-bl focus:ring-4 focus:outline-none focus:ring-cyan-300 font-medium rounded-lg text-sm px-5 py-2.5 text-center transition-all inline-flex items-center">
            <svg class="w-6 h-6 mr-1 text-white dark:text-white" aria-hidden="true" xmlns="http://www.w3.org/2000/svg" width="24" height="24" fill="none" viewBox="0 0 24 24">
                <path stroke="currentColor" stroke-linecap="round" stroke-width="2" d="M8.737 8.737a21.49 21.49 0 0 1 3.308-2.724m0 0c3.063-2.026 5.99-2.641 7.331-1.3 1.827 1.828.026 6.591-4.023 10.64-4.049 4.049-8.812 5.85-10.64 4.023-1.33-1.33-.736-4.218 1.249-7.253m6.083-6.11c-3.063-2.026-5.99-2.641-7.331-1.3-1.827 1.828-.026 6.591 4.023 10.64m3.308-9.34a21.497 21.497 0 0 1 3.308 2.724m2.775 3.386c1.985 3.035 2.579 5.923 1.248 7.253-1.336 1.337-4.245.732-7.295-1.275M14 12a2 2 0 1 1-4 0 2 2 0 0 1 4 0Z"/>
            </svg>

            Generate Jadwal Baru
        </a>
    </div>
</div>

{{-- Flash message --}}
@if(session('success'))
    <div class="mb-6 p-4 text-sm text-green-800 rounded-lg bg-green-50">
        {{ session('success') }}
    </div>
@endif
@if(session('error'))
    <div class="mb-6 p-4 text-sm text-red-800 rounded-lg bg-red-50">
        {{ session('error') }}
    </div>
@endif

{{-- Search form --}}
<div class="bg-white rounded-lg shadow p-4 mb-6">
    <form action="{{ route('schedule.index') }}" method="GET" class="flex flex-col sm:flex-row gap-3">
        <div class="relative flex-grow">
            <div class="absolute inset-y-0 start-0 flex items-center ps-3 pointer-events-none">
                <svg class="w-5 h-5 text-gray-500" aria-hidden="true" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24">
                    <path stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="m19 19-4-4m0-7A7 7 0 1 1 1 8a7 7 0 0 1 14 0Z"/>
                </svg>
            </div>
            <input type="text" name="search" id="search"
                   class="bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-blue-500 focus:border-blue-500 block w-full ps-10 p-2.5"
                   placeholder="Cari berdasarkan tahun akademik..."
                   value="{{ request('search') }}">
        </div>

        <div class="flex gap-2">
            <button type="submit" class="text-white bg-gradient-to-r from-cyan-500 to-blue-500 hover:bg-gradient-to-bl focus:ring-4 focus:outline-none focus:ring-cyan-300 font-medium rounded-lg text-sm px-5 py-2.5 text-center transition-all inline-flex items-center">
                <svg class="w-4 h-4 mr-2" aria-hidden="true" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 20 20">
                    <path stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="m19 19-4-4m0-7A7 7 0 1 1 1 8a7 7 0 0 1 14 0Z"/>
                </svg>
                Cari
            </button>

            @if(request('search'))
                <a href="{{ route('schedule.index') }}"
                   class="text-white bg-gradient-to-r from-gray-600 to-gray-700 hover:bg-gradient-to-bl focus:ring-4 focus:outline-none focus:ring-gray-300 font-medium rounded-lg text-sm px-5 py-2.5 text-center transition-all inline-flex items-center">
                    <svg class="w-4 h-4 mr-2" aria-hidden="true" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 14 10">
                        <path stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 5H1m0 0 4 4M1 5l4-4"/>
                    </svg>
                    Reset
                </a>
            @endif
        </div>
    </form>
</div>

@if($headers->isEmpty() && request('search'))
    <div class="p-4 mb-6 text-sm text-yellow-800 rounded-lg bg-yellow-50">
        Data tidak ditemukan untuk pencarian "{{ request('search') }}"
    </div>
@endif

{{-- Tabel jadwal --}}
<div class="bg-white rounded-lg shadow overflow-hidden mb-6">
    <div class="overflow-x-auto">
        <table class="w-full text-sm text-left text-gray-700">
            <thead class="text-xs text-gray-700 uppercase bg-gray-50">
                <tr>
                    <th scope="col" class="px-4 py-3 text-center w-10">#</th>
                    <th scope="col" class="px-4 py-3">Tahun Akademik</th>
                    <th scope="col" class="px-4 py-3">Periode</th>
                    <th scope="col" class="px-4 py-3">Dibuat Pada</th>
                    <th scope="col" class="px-4 py-3 text-right">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse($headers as $i => $h)
                <tr class="bg-white border-b hover:bg-gray-50">
                    <td class="px-4 py-3 text-center">{{ ($headers->firstItem() ?? 0) + $i }}</td>
                    <td class="px-4 py-3 font-medium text-gray-900">
                        {{ $h->tahun_akademik }}
                    </td>
                    <td class="px-4 py-3 capitalize">
                        <span class="px-2 py-1 text-xs font-semibold bg-blue-100 text-blue-800 rounded-full">
                            {{ $h->semester }}
                        </span>
                    </td>
                    <td class="px-4 py-3">
                        <div class="text-gray-600">{{ $h->generated_at->format('d/m/Y H:i') }}</div>
                    </td>
                    {{-- <td class="px-4 py-3 text-center">
                        <span class="px-2 py-1 text-xs font-semibold bg-green-100 text-green-800 rounded-full">
                            {{ $h->details()->count() }}
                        </span>
                    </td> --}}
                    <td class="px-4 py-3 text-right">
                        <div class="flex justify-end gap-2">
                            <!-- View Button -->
                            <a href="{{ route('schedule.show', $h) }}"
                            class="text-white bg-gradient-to-r from-blue-500 to-blue-600 hover:bg-gradient-to-bl focus:ring-4 focus:outline-none focus:ring-blue-300 font-medium rounded-lg text-xs px-3 py-1.5 text-center inline-flex items-center">
                                <svg class="w-3 h-3 mr-1" aria-hidden="true" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24">
                                    <path stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 11h2v5m-2 0h4m-2.6-8.5h0M21 12a9 9 0 1 1-18 0 9 9 0 0 1 18 0Z"/>
                                </svg>
                                Lihat
                            </a>

                            <!-- Excel Button -->
                            <a href="{{ route('schedule.excel', $h) }}"
                            class="text-white bg-gradient-to-r from-green-500 to-green-600 hover:bg-gradient-to-bl focus:ring-4 focus:outline-none focus:ring-green-300 font-medium rounded-lg text-xs px-3 py-1.5 text-center inline-flex items-center">
                                <svg class="w-3 h-3 mr-1" aria-hidden="true" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24">
                                    <path stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 15v2a3 3 0 0 0 3 3h10a3 3 0 0 0 3-3v-2m-8 1V4m0 12-4-4m4 4 4-4"/>
                                </svg>
                                Excel
                            </a>

                            <!-- PDF Button -->
                            <a href="{{ route('schedule.pdf', $h) }}"
                            class="text-white bg-gradient-to-r from-purple-500 to-purple-600 hover:bg-gradient-to-bl focus:ring-4 focus:outline-none focus:ring-purple-300 font-medium rounded-lg text-xs px-3 py-1.5 text-center inline-flex items-center">
                                <svg class="w-3 h-3 mr-1" aria-hidden="true" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24">
                                    <path stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 15v2a3 3 0 0 0 3 3h10a3 3 0 0 0 3-3v-2m-8 1V4m0 12-4-4m4 4 4-4"/>
                                </svg>
                                PDF
                            </a>

                            <!-- Delete Button -->
                            <form action="{{ route('schedule.destroy', $h) }}" method="POST" onsubmit="return confirm('Hapus jadwal ini?');">
                                @csrf @method('DELETE')
                                <button type="submit"
                                        class="text-white bg-gradient-to-r from-red-500 to-red-600 hover:bg-gradient-to-bl focus:ring-4 focus:outline-none focus:ring-red-300 font-medium rounded-lg text-xs px-3 py-1.5 text-center inline-flex items-center">
                                    <svg class="w-3 h-3 mr-1" aria-hidden="true" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24">
                                        <path stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 7h14m-9 3v8m4-8v8M10 3h4a1 1 0 0 1 1 1v3H9V4a1 1 0 0 1 1-1ZM6 7h12v13a1 1 0 0 1-1 1H7a1 1 0 0 1-1-1V7Z"/>
                                    </svg>
                                    Hapus
                                </button>
                            </form>
                        </div>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="6" class="px-4 py-4 text-center text-gray-500">
                        Belum ada jadwal tersimpan.
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

{{-- Pagination --}}
<div class="mt-4">
    {{ $headers->links() }}
</div>
@endsection
