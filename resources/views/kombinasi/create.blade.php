@extends('layouts.app')

@section('content')
<div class="container mx-auto px-4 py-6">
    <!-- Header -->
    <div class="flex justify-between items-center mb-6">
        <h1 class="text-2xl font-bold bg-gradient-to-r from-blue-600 to-purple-600 bg-clip-text text-transparent dark:from-blue-400 dark:to-purple-400 dark:text-white">Form Pengaturan Kombinasi Matakuliah</h1>
        <a href="{{ route('kombinasi.index') }}" class="flex items-center text-white bg-gradient-to-r from-purple-500 to-blue-600 hover:bg-gradient-to-bl focus:ring-4 focus:outline-none focus:ring-blue-300 dark:focus:ring-blue-800 font-medium rounded-lg text-sm px-5 py-2.5 text-center transition-all duration-300 transform hover:scale-105 shadow-lg">
            <svg class="w-5 h-5 mr-2" aria-hidden="true" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 14 10">
                <path stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 5H1m0 0l4 4M1 5l4-4"/>
            </svg>
            Kembali ke Daftar
        </a>
    </div>

    <!-- Form Kombinasi -->
    <div class="bg-white dark:bg-gray-800 rounded-lg shadow-md p-6">
        <form id="kombinasiForm" method="POST" action="{{ route('kombinasi.store') }}">
            @csrf
            <!-- Nama Kombinasi -->
            <div class="mb-6">
                <label for="nama_jadwal" class="block mb-2 text-sm font-medium text-gray-900 dark:text-white">
                    Nama Kombinasi Jadwal (mis. Jadwal Semester 1 2025/2026)
                </label>
                <input type="text" id="nama_jadwal" name="nama_jadwal" required
                    class="w-full p-2.5 bg-gray-50 border border-gray-300 rounded-lg focus:ring-blue-500 focus:border-blue-500 dark:bg-gray-700 dark:border-gray-600 dark:text-white"
                    placeholder="Masukkan nama kombinasi">
            </div>

            <!-- Tahun Akademik -->
            <div class="mb-6">
                <label for="tahun_akademik" class="block mb-2 text-sm font-medium text-gray-900 dark:text-white">
                    Tahun Akademik
                </label>
                <input type="text" id="tahun_akademik" name="tahun_akademik"
                    class="w-full p-2.5 bg-gray-50 border border-gray-300 rounded-lg focus:ring-blue-500 focus:border-blue-500 dark:bg-gray-700 dark:border-gray-600 dark:text-white"
                    placeholder="Contoh: 2025/2026">
            </div>

            <!-- Pilih Semester -->
            <div class="mb-6">
                <label for="semester" class="block mb-2 text-sm font-medium text-gray-900 dark:text-white">
                    Semester *
                </label>
                <select id="semester" name="semester" required
                    class="w-full p-2.5 bg-gray-50 border border-gray-300 rounded-lg focus:ring-blue-500 focus:border-blue-500 dark:bg-gray-700 dark:border-gray-600 dark:text-white">
                    <option value="">Pilih Semester</option>
                    @foreach($semesterOptions as $key => $option)
                        <option value="{{ $key }}">{{ $option }}</option>
                    @endforeach
                </select>
            </div>

            <!-- Container Matakuliah -->
            <div id="matakuliahContainer" class="hidden">
                <!-- Tampilkan data matakuliah berdasarkan semester yang dipilih -->
                <div id="matakuliahCards" class="space-y-6">
                    @foreach($matakuliahGroup as $semesterKey => $matakuliahs)
                        <div class="matakuliah-group" data-semester="{{ $semesterKey }}">
                            <h3 class="text-lg font-bold mb-4 dark:text-white">Semester {{ $semesterKey }}</h3>
                            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-4">
                                @foreach($matakuliahs as $matakuliah)
                                    <div class="card bg-gray-50 dark:bg-gray-700 rounded-lg shadow p-4 border border-gray-200 dark:border-gray-600">
                                        <div class="flex items-start">
                                            <input type="checkbox"
                                                   id="mk_{{ $matakuliah->id_matakuliah }}"
                                                   name="matakuliah_ids[]"
                                                   value="{{ $matakuliah->id_matakuliah }}"
                                                   class="mr-2 matakuliah-checkbox"
                                                   data-nama="{{ $matakuliah->nama_matakuliah }}"
                                                   data-kode="{{ $matakuliah->kode_matakuliah }}"
                                                   data-praktikum="{{ $matakuliah->praktikum }}">
                                            <div class="w-full">
                                                <label for="mk_{{ $matakuliah->id_matakuliah }}" class="font-bold dark:text-white cursor-pointer">
                                                    {{ $matakuliah->kode_matakuliah }} - {{ $matakuliah->nama_matakuliah }}
                                                </label>
                                                <p class="text-sm text-gray-600 dark:text-gray-300">SKS: {{ $matakuliah->sks }}</p>
                                                <!-- Detail Pilihan Kombinasi: pilih kelas & dosen -->
                                                <div class="matakuliah-details mt-3 hidden" id="details_{{ $matakuliah->id_matakuliah }}">
                                                    <label class="block text-sm font-medium dark:text-white mb-1">
                                                        Pilih Kelas & Pemetaan Dosen
                                                    </label>
                                                    <div class="space-y-2" id="kelas-container-{{ $matakuliah->id_matakuliah }}">
                                                        @foreach($kelasOptions as $kelas)
                                                            <div class="flex items-center kelas-row">
                                                                <input type="checkbox"
                                                                       id="kelas_{{ $matakuliah->id_matakuliah }}_{{ $kelas }}"
                                                                       name="kelas[{{ $matakuliah->id_matakuliah }}][]"
                                                                       value="{{ $kelas }}"
                                                                       class="mr-1 kelas-checkbox">
                                                                <label for="kelas_{{ $matakuliah->id_matakuliah }}_{{ $kelas }}" class="text-sm dark:text-white">
                                                                    Kelas {{ $kelas }}
                                                                </label>
                                                                <select name="dosen_assign[{{ $matakuliah->id_matakuliah }}][{{ $kelas }}]"
                                                                        class="ml-2 p-1 w-full max-w-xs rounded text-sm border border-gray-300 dark:bg-gray-700 dark:border-gray-600 dark:text-white">
                                                                    <option value="">Pilih Dosen</option>
                                                                    @foreach($dosenOptions as $dosen)
                                                                        <option value="{{ $dosen->id_dosen }}">{{ $dosen->nama_dosen }}</option>
                                                                    @endforeach
                                                                </select>
                                                            </div>
                                                        @endforeach
                                                    </div>
                                                    <p id="kelas_error_{{ $matakuliah->id_matakuliah }}" class="text-xs text-red-500 hidden">
                                                        Pilih minimal satu kelas dan dosen
                                                    </p>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                @endforeach
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>

            <!-- Tombol Aksi -->
            <div class="mt-6 flex flex-col md:flex-row gap-4">
                <button type="submit"
                        class="text-white bg-gradient-to-r from-cyan-500 to-blue-500 hover:bg-gradient-to-bl focus:ring-4 focus:outline-none focus:ring-cyan-300 font-medium rounded-lg text-sm px-5 py-2.5 text-center">
                    Simpan Kombinasi
                </button>
            </div>
        </form>
    </div>
</div>

<!-- Script untuk mengatur tampilan dinamis -->
<script>
document.addEventListener('DOMContentLoaded', function() {
    const semesterSelect = document.getElementById('semester');
    const matakuliahContainer = document.getElementById('matakuliahContainer');
    const matakuliahGroups = document.querySelectorAll('.matakuliah-group');
    const kombinasiForm = document.getElementById('kombinasiForm');

    // Tampilkan atau sembunyikan container matakuliah ketika semester dipilih
    semesterSelect.addEventListener('change', function() {
        const selectedSemester = this.value;
        // Sembunyikan semua grup matakuliah terlebih dahulu
        matakuliahGroups.forEach(group => group.classList.add('hidden'));
        // Jika semester dipilih, tampilkan container dan grup yang sesuai
        if (selectedSemester) {
            matakuliahContainer.classList.remove('hidden');
            document.querySelector(`.matakuliah-group[data-semester="${selectedSemester}"]`)?.classList.remove('hidden');
        } else {
            matakuliahContainer.classList.add('hidden');
        }
    });

    // Tampilkan detail pemilihan kelas & dosen ketika matakuliah dicentang
    document.addEventListener('change', function(e) {
        if (e.target.classList.contains('matakuliah-checkbox')) {
            const mkId = e.target.value;
            const detailDiv = document.getElementById('details_' + mkId);
            if (e.target.checked) {
                detailDiv.classList.remove('hidden');
            } else {
                detailDiv.classList.add('hidden');
            }
        }
    });

    // Atur atribut required pada select dosen ketika checkbox kelas aktif
    document.querySelectorAll('.kelas-checkbox').forEach(chk => {
        chk.addEventListener('change', function() {
            const row = this.closest('.kelas-row');
            const select = row.querySelector('select');
            if (this.checked) {
                select.setAttribute('required', 'required');
            } else {
                select.removeAttribute('required');
                select.value = "";
            }
        });
    });

    // Validasi form (opsional)
    kombinasiForm.addEventListener('submit', function(e) {
        let valid = true;
        const errorMessages = [];

        document.querySelectorAll('.matakuliah-checkbox:checked').forEach(checkbox => {
            const mkId = checkbox.value;
            const detailDiv = document.getElementById(`details_${mkId}`);
            const kelasChecked = detailDiv.querySelectorAll('.kelas-checkbox:checked');
            if (kelasChecked.length === 0) {
                document.getElementById(`kelas_error_${mkId}`).classList.remove('hidden');
                errorMessages.push(`Matakuliah ${checkbox.dataset.nama} harus memiliki minimal satu kelas`);
                valid = false;
            } else {
                document.getElementById(`kelas_error_${mkId}`).classList.add('hidden');
            }
            kelasChecked.forEach(kelasCheckbox => {
                const kelas = kelasCheckbox.value;
                const select = detailDiv.querySelector(`select[name="dosen_assign[${mkId}][${kelas}]"]`);
                if (!select.value) {
                    select.classList.add('border-red-500');
                    errorMessages.push(`Matakuliah ${checkbox.dataset.nama} kelas ${kelas} belum memilih dosen`);
                    valid = false;
                } else {
                    select.classList.remove('border-red-500');
                }
            });
        });

        if (!valid) {
            e.preventDefault();
            alert('Terjadi kesalahan:\n' + errorMessages.join('\n'));
        }
    });
});
</script>
@endsection
