@extends('layouts.app')

@section('content')
    <div class="flex justify-between items-center mb-4">
        <h1 class="text-2xl font-bold bg-gradient-to-r from-blue-600 to-purple-600 bg-clip-text text-transparent dark:from-blue-400 dark:to-purple-400">EDIT DATA RUANGAN</h1>
    </div>
    <a href="{{ route('ruangan.index') }}" class="text-white bg-gradient-to-r from-cyan-500 to-blue-500 hover:bg-gradient-to-bl focus:ring-4 focus:outline-none focus:ring-cyan-300 font-medium rounded-lg text-sm px-5 py-2.5 text-center inline-flex items-center">
        <svg class="w-5 h-5 mr-2" aria-hidden="true" xmlns="http://www.w3.org/2000/svg" width="24" height="24" fill="none" viewBox="0 0 24 24">
            <path stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 12h14M5 12l4-4m-4 4 4 4"/>
        </svg>
        Kembali
    </a>

    <div class="bg-white p-6 rounded-lg shadow-md mt-4">
        <form action="{{ route('ruangan.update', $ruangan->id_ruangan) }}" method="POST">
            @csrf
            @method('PUT')

            <!-- Tambahkan field ID Ruangan (readonly karena tidak boleh diubah) -->
            <div class="mb-4">
                <label for="id_ruangan" class="block mb-2 text-sm font-bold text-gray-900">
                    ID Ruangan <span class="text-red-500">*</span>
                </label>
                <input type="text" id="id_ruangan" name="id_ruangan" value="{{ old('id_ruangan', $ruangan->id_ruangan) }}"
                       class="bg-gray-100 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-blue-500 focus:border-blue-500 block w-full p-2.5 cursor-not-allowed"
                       readonly>
                @error('id_ruangan')
                    <p class="mt-2 text-sm text-red-600">{{ $message }}</p>
                @enderror
            </div>

            <div class="mb-4">
                <label for="nama_ruangan" class="block mb-2 text-sm font-bold text-gray-900">
                    Nama Ruangan <span class="text-red-500">*</span>
                </label>
                <input type="text" id="nama_ruangan" name="nama_ruangan" value="{{ old('nama_ruangan', $ruangan->nama_ruangan) }}"
                       class="bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-blue-500 focus:border-blue-500 block w-full p-2.5"
                       placeholder="Contoh: A301" required>
                @error('nama_ruangan')
                    <p class="mt-2 text-sm text-red-600">{{ $message }}</p>
                @enderror
            </div>

            @php
                $defaultCampuses = ['Kampus 1','Kampus 2','Kampus 3','Kampus 4','Kampus Terpadu'];
                $current         = old('lokasi_ruangan', $ruangan->lokasi_ruangan);
            @endphp

            <div class="mb-4">
                <label for="lokasi_ruangan" class="block mb-2 text-sm font-bold text-gray-900">
                    Lokasi Kampus <span class="text-red-500">*</span>
                </label>

                <select id="lokasi_ruangan" name="lokasi_ruangan"
                        class="bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg
                            focus:ring-blue-500 focus:border-blue-500 block w-full p-2.5"
                        required>
                    <option value="">Pilih Lokasi Kampus</option>
                    @foreach ($defaultCampuses as $campus)
                        <option value="{{ $campus }}" {{ $current == $campus ? 'selected' : '' }}>
                            {{ $campus }}
                        </option>
                    @endforeach
                    <option value="other" {{ $current == 'other' || !in_array($current,$defaultCampuses) ? 'selected' : '' }}>
                        Lainnya…
                    </option>
                </select>
                @error('lokasi_ruangan')
                    <p class="mt-2 text-sm text-red-600">{{ $message }}</p>
                @enderror

                {{-- Input kampus lain --}}
                <div id="other-campus-container"
                    class="mt-2 {{ $current == 'other' || !in_array($current,$defaultCampuses) ? '' : 'hidden' }}">
                    <label for="other_campus" class="block mb-2 text-sm font-bold text-gray-900">
                        Nama Kampus Lainnya <span class="text-red-500">*</span>
                    </label>
                    <input type="text" id="other_campus" name="other_campus"
                        value="{{ $current == 'other' || !in_array($current,$defaultCampuses) ? old('other_campus', $current) : '' }}"
                        class="bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg
                                focus:ring-blue-500 focus:border-blue-500 block w-full p-2.5">
                </div>
            </div>

            <div class="mb-4">
                <label for="lantai" class="block mb-2 text-sm font-bold text-gray-900">
                    Lantai <span class="text-red-500">*</span>
                </label>
                <select id="lantai" name="lantai"
                        class="bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-blue-500 focus:border-blue-500 block w-full p-2.5" required>
                    <option value="">Pilih Lantai</option>
                    @for($i = 1; $i <= 10; $i++)
                        <option value="Lantai {{ $i }}" {{ old('lantai', $ruangan->lantai) == "Lantai $i" ? 'selected' : '' }}>Lantai {{ $i }}</option>
                    @endfor
                </select>
                @error('lantai')
                    <p class="mt-2 text-sm text-red-600">{{ $message }}</p>
                @enderror
            </div>

            <div class="mb-4">
                <label for="kapasitas"
                    class="block mb-2 text-sm font-bold text-gray-900">
                    Kapasitas (jumlah kursi) <span class="text-red-500">*</span>
                </label>
                <input type="number" id="kapasitas" name="kapasitas" min="1"
                    value="{{ old('kapasitas', $ruangan->kapasitas ?? 40) }}"
                    class="bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg
                            focus:ring-blue-500 focus:border-blue-500 block w-full p-2.5"
                    placeholder="Contoh: 40" required>
                @error('kapasitas')
                    <p class="mt-2 text-sm text-red-600">{{ $message }}</p>
                @enderror
            </div>

            {{-- CHECKBOX LAB --}}
            <div class="mb-6">
                <label class="inline-flex items-center">
                    <input type="checkbox" name="is_lab" value="1"
                        class="rounded border-gray-300 text-blue-600 shadow-sm focus:ring-blue-500"
                        {{ old('is_lab', $ruangan->is_lab) ? 'checked' : '' }}>
                    <span class="ml-2 text-sm text-gray-700">
                        Tandai sebagai Laboratorium
                    </span>
                </label>
            </div>

            <button type="submit" class="text-white bg-gradient-to-r from-cyan-500 to-blue-500 hover:bg-gradient-to-bl focus:ring-4 focus:outline-none focus:ring-cyan-300 font-medium rounded-lg text-sm px-5 py-2.5 text-center inline-flex items-center">
                <svg class="w-5 h-5 mr-2" aria-hidden="true" xmlns="http://www.w3.org/2000/svg" width="24" height="24" fill="currentColor" viewBox="0 0 24 24">
                    <path fill-rule="evenodd" d="M5 3a2 2 0 0 0-2 2v14a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2V7.414A2 2 0 0 0 20.414 6L18 3.586A2 2 0 0 0 16.586 3H5Zm3 11a1 1 0 0 1 1-1h6a1 1 0 0 1 1 1v6H8v-6Zm1-7V5h6v2a1 1 0 0 1-1 1h-4a1 1 0 1-1-1Z" clip-rule="evenodd"/>
                    <path fill-rule="evenodd" d="M14 17h-4v-2h4v2Z" clip-rule="evenodd"/>
                </svg>
                Simpan Perubahan
            </button>
        </form>
    </div>

    <script>
        document.getElementById('lokasi_ruangan').addEventListener('change', function() {
            const otherCampusContainer = document.getElementById('other-campus-container');
            if (this.value === 'other') {
                otherCampusContainer.classList.remove('hidden');
            } else {
                otherCampusContainer.classList.add('hidden');
            }
        });
    </script>
@endsection
