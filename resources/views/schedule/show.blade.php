@extends('layouts.app')

@section('content')
<div class="flex justify-between items-center mb-4">
  <h1 class="text-2xl font-bold">
    Jadwal TA {{ $scheduleHeader->tahun_akademik }} | {{ ucfirst($scheduleHeader->periode) }}
  </h1>

<div class="flex flex-wrap gap-3 mb-4">
    <!-- Back Button -->
    <a href="{{ route('schedule.index') }}" class="text-white bg-gradient-to-r from-cyan-500 to-blue-500 hover:bg-gradient-to-bl focus:ring-4 focus:outline-none focus:ring-cyan-300 font-medium rounded-lg text-sm px-5 py-2.5 text-center inline-flex items-center">
        <svg class="w-5 h-5 mr-2" aria-hidden="true" xmlns="http://www.w3.org/2000/svg" width="24" height="24" fill="none" viewBox="0 0 24 24">
            <path stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 12h14M5 12l4-4m-4 4 4 4"/>
        </svg>
        Kembali
    </a>

    <!-- PDF Button -->
    <a href="{{ route('schedule.pdf', $scheduleHeader->id) }}" target="_blank" class="text-white bg-gradient-to-br from-purple-600 to-blue-500 hover:bg-gradient-to-bl focus:ring-4 focus:outline-none focus:ring-blue-300 font-medium rounded-lg text-sm px-5 py-2.5 text-center inline-flex items-center">
        <svg class="w-4 h-4 mr-2" aria-hidden="true" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24">
            <path stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 12h14M5 12l4-4m-4 4 4 4"/>
        </svg>
        Export PDF
    </a>

    <!-- Excel Button -->
    <a href="{{ route('schedule.excel', $scheduleHeader->id) }}" target="_blank" class="text-white bg-gradient-to-br from-green-600 to-green-700 hover:bg-gradient-to-bl focus:ring-4 focus:outline-none focus:ring-green-300 font-medium rounded-lg text-sm px-5 py-2.5 text-center inline-flex items-center">
        <svg class="w-4 h-4 mr-2" fill="currentColor" viewBox="0 0 20 20">
            <path d="M5 4v12h10V4H5zm2 2h6v2H7V6zm0 4h6v2H7v-2z"/>
        </svg>
        Export Excel
    </a>
</div>
</div>

@foreach($details as $hari => $list)
    <h2 class="text-xl font-semibold mt-6 mb-2 "> Jadwal Hari {{ $hari }}</h2>
    <div class="overflow-hidden rounded-lg shadow-sm"> <!-- Container untuk rounded corners -->
        <table class="w-full border mb-4 text-sm">
            <thead>
                <tr class="text-white bg-gradient-to-r from-cyan-500 to-blue-500">
                    <th class="px-4 py-3 text-left font-medium rounded-tl-lg">Mata Kuliah (Kelas)</th>
                    <th class="px-4 py-3 text-left font-medium">Dosen</th>
                    <th class="px-4 py-3 text-left font-medium">Ruangan</th>
                    <th class="px-4 py-3 text-left font-medium rounded-tr-lg">Jam</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-200">
                @foreach($list as $d)
                    <tr class="hover:bg-gray-50">
                        <td class="p-2">
                            {{ $d->kombinasiDetail->matakuliah->nama_matakuliah }}
                            ({{ $d->kombinasiDetail->kelas }})
                        </td>
                        <td class="p-2">{{ $d->kombinasiDetail->dosen->nama_dosen }}</td>
                        <td class="p-2">{{ $d->ruangan->nama_ruangan }}</td>
                        <td class="p-2">{{ $d->timeslot->mulai }}-{{ $d->timeslot->selesai }}</td>
                    </tr>
                @endforeach
                <!-- Baris terakhir untuk rounded bottom -->
                <tr>
                    <td class="rounded-bl-lg"></td>
                    <td></td>
                    <td></td>
                    <td class="rounded-br-lg"></td>
                </tr>
            </tbody>
        </table>
</div>
@endforeach
@endsection
