@extends('layouts.app')

@section('content')
<div class="container mx-auto px-4 py-6">
    <!-- Header -->
    <div class="flex justify-between items-center mb-6">
        <h1 class="text-2xl font-bold dark:text-white">Form Pengaturan Jadwal Perkuliahan</h1>
        {{-- <a href="{{ route('jadwal.index') }}" class="flex items-center text-white bg-gradient-to-r from-cyan-500 to-blue-500 hover:bg-gradient-to-bl focus:ring-4 focus:outline-none focus:ring-cyan-300 font-medium rounded-lg text-sm px-5 py-2.5 text-center transition-all">
            <svg class="w-5 h-5 mr-2" aria-hidden="true" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"/>
            </svg>
            Kembali
        </a> --}}
    </div>

    <!-- Form Utama -->
    <div class="bg-white dark:bg-gray-800 rounded-lg shadow-md p-6">
        <form id="jadwalForm" method="POST" action="{{ route('jadwal.store') }}">
            @csrf
            <!-- Nama Jadwal -->
            <div class="mb-6">
                <label for="nama_jadwal" class="block mb-2 text-sm font-medium text-gray-900 dark:text-white">Nama Jadwal *</label>
                <input type="text" id="nama_jadwal" name="nama_jadwal" required
                    class="w-full p-2.5 bg-gray-50 border border-gray-300 rounded-lg focus:ring-blue-500 focus:border-blue-500 dark:bg-gray-700 dark:border-gray-600 dark:text-white"
                    placeholder="Masukkan nama jadwal">
            </div>

            <!-- Tahun Akademik -->
            <div class="mb-6">
                <label for="tahun_akademik" class="block mb-2 text-sm font-medium text-gray-900 dark:text-white">Tahun Akademik</label>
                <input type="text" id="tahun_akademik" name="tahun_akademik"
                    class="w-full p-2.5 bg-gray-50 border border-gray-300 rounded-lg focus:ring-blue-500 focus:border-blue-500 dark:bg-gray-700 dark:border-gray-600 dark:text-white"
                    placeholder="Contoh: 2023/2024">
            </div>

            <!-- Pilih Semester -->
            <div class="mb-6">
                <label for="semester" class="block mb-2 text-sm font-medium text-gray-900 dark:text-white">Semester *</label>
                <select id="semester" name="semester" required
                    class="w-full p-2.5 bg-gray-50 border border-gray-300 rounded-lg focus:ring-blue-500 focus:border-blue-500 dark:bg-gray-700 dark:border-gray-600 dark:text-white">
                    <option value="">Pilih Semester</option>
                    @foreach($semesterOptions as $key => $value)
                        <option value="{{ $key }}">{{ $value }}</option>
                    @endforeach
                </select>
            </div>

            <!-- Container Matakuliah -->
            <div id="matakuliahContainer" class="hidden">
                <!-- Card untuk Semester Genap -->
                <div id="genapCards" class="hidden space-y-6">
                    @foreach($matakuliahGenap as $semester => $matakuliahs)
                        <div>
                            <h3 class="text-lg font-bold mb-4 dark:text-white">Semester {{ $semester }}</h3>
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
                                                <!-- Detail Pemilihan Kelas dan Pemetaan Dosen -->
                                                <div class="matakuliah-details mt-3 hidden" id="details_{{ $matakuliah->id_matakuliah }}">
                                                    <label class="block text-sm font-medium dark:text-white mb-1">Pilih Kelas & Pemetaan Dosen</label>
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
                                                                <!-- Hilangkan atribut "required" secara statis -->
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
                                                    <p id="kelas_error_{{ $matakuliah->id_matakuliah }}" class="text-xs text-red-500 hidden">Pilih minimal satu kelas dan dosen</p>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                @endforeach
                            </div>
                        </div>
                    @endforeach
                </div>

                <!-- Card untuk Semester Gasal -->
                <div id="gasalCards" class="hidden space-y-6">
                    @foreach($matakuliahGasal as $semester => $matakuliahs)
                        <div>
                            <h3 class="text-lg font-bold mb-4 dark:text-white">Semester {{ $semester }}</h3>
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
                                                <!-- Detail pemilihan kelas dan dosen -->
                                                <div class="matakuliah-details mt-3 hidden" id="details_{{ $matakuliah->id_matakuliah }}">
                                                    <label class="block text-sm font-medium dark:text-white mb-1">Pilih Kelas & Pemetaan Dosen</label>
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
                                                    <p id="kelas_error_{{ $matakuliah->id_matakuliah }}" class="text-xs text-red-500 hidden">Pilih minimal satu kelas dan dosen</p>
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
                <button type="button" id="generateBtn"
                    class="text-white bg-gradient-to-r from-green-500 to-green-700 hover:bg-gradient-to-bl focus:ring-4 focus:outline-none focus:ring-green-300 dark:focus:ring-green-800 font-medium rounded-lg text-sm px-5 py-2.5 text-center">
                    Generate Jadwal (PDF)
                </button>
                {{-- <button type="submit"
                    class="text-white bg-gradient-to-r from-cyan-500 to-blue-500 hover:bg-gradient-to-bl focus:ring-4 focus:outline-none focus:ring-cyan-300 font-medium rounded-lg text-sm px-5 py-2.5 text-center transition-all">
                    Simpan Jadwal
                </button> --}}
            </div>
        </form>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function() {
    const semesterSelect = document.getElementById('semester');
    const matakuliahContainer = document.getElementById('matakuliahContainer');
    const genapCards = document.getElementById('genapCards');
    const gasalCards = document.getElementById('gasalCards');
    const generateBtn = document.getElementById('generateBtn');
    const jadwalForm = document.getElementById('jadwalForm');

    // Tampilkan kartu matakuliah berdasarkan semester
    semesterSelect.addEventListener('change', function() {
        const semester = this.value;
        matakuliahContainer.classList.add('hidden');
        genapCards.classList.add('hidden');
        gasalCards.classList.add('hidden');

        if (semester === 'genap') {
            matakuliahContainer.classList.remove('hidden');
            genapCards.classList.remove('hidden');
        } else if (semester === 'gasal') {
            matakuliahContainer.classList.remove('hidden');
            gasalCards.classList.remove('hidden');
        }
    });

    // Toggle tampilan detail pemilihan kelas & dosen ketika matakuliah dicentang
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

    // Atur atribut required pada select dosen berdasarkan status checkbox
    document.querySelectorAll('.kelas-checkbox').forEach(chk => {
        chk.addEventListener('change', function() {
            const row = this.closest('.kelas-row');
            const select = row.querySelector('select');
            if (this.checked) {
                select.setAttribute('required', 'required');
            } else {
                select.removeAttribute('required');
                select.value = ""; // Reset nilai jika tidak dipilih
            }
        });
    });

    // Sebelum submit, disable elemen tidak aktif agar tidak tersubmit
    jadwalForm.addEventListener('submit', function(e) {
        document.querySelectorAll('.kelas-row').forEach(row => {
            const checkbox = row.querySelector('.kelas-checkbox');
            const select = row.querySelector('select');
            if (!checkbox.checked) {
                select.disabled = true;
            }
        });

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

    // Generate PDF
    // Generate PDF
    generateBtn.addEventListener('click', async function(e) {
        e.preventDefault();
        e.stopPropagation();

        // Validasi input
        const semester = document.getElementById('semester').value;
        const namaJadwal = document.getElementById('nama_jadwal').value;
        const tahunAkademik = document.getElementById('tahun_akademik').value || "2023/2024";

        if (!namaJadwal || !semester) {
            alert('Nama jadwal dan semester harus diisi');
            return;
        }

        // Kumpulkan data matakuliah
        const selectedMatakuliah = [];
        let hasError = false;

        document.querySelectorAll('.matakuliah-checkbox:checked').forEach(checkbox => {
            const mkId = checkbox.value;
            const detailDiv = document.getElementById(`details_${mkId}`);
            const kelasData = [];
            const dosenAssign = {};
            const isPrak = checkbox.dataset.praktikum === 'Iya';

            // Validasi kelas dan dosen
            detailDiv.querySelectorAll('.kelas-checkbox:checked').forEach(kelasCheckbox => {
                const kelas = kelasCheckbox.value;
                const select = detailDiv.querySelector(`select[name="dosen_assign[${mkId}][${kelas}]"]`);

                if (!select.value) {
                    alert(`Harap pilih dosen untuk ${checkbox.dataset.nama} kelas ${kelas}`);
                    hasError = true;
                    return;
                }

                kelasData.push(kelas);
                dosenAssign[kelas] = select.value;
            });

            // Validasi praktikum
            if (isPrak && kelasData.length === 0) {
                alert(`Praktikum ${checkbox.dataset.nama} harus memiliki minimal satu kelas`);
                hasError = true;
                return;
            }

            if (kelasData.length > 0 && !hasError) {
                selectedMatakuliah.push({
                    id: mkId,
                    nama: checkbox.dataset.nama,
                    kode: checkbox.dataset.kode,
                    praktikum: isPrak,
                    kelas: kelasData,
                    dosen_assign: dosenAssign
                });
            }
        });

        if (hasError || selectedMatakuliah.length === 0) {
            if (!hasError) alert('Pilih minimal satu matakuliah dengan kelas dan dosen yang valid');
            return;
        }

        // Tampilkan loading
        generateBtn.disabled = true;
        generateBtn.innerHTML = '<i class="fas fa-spinner fa-spin"></i> Membuat PDF...';

        try {
            // Create FormData instead of JSON
            const formData = new FormData();
            formData.append('nama_jadwal', namaJadwal);
            formData.append('semester', semester);
            formData.append('tahun_akademik', tahunAkademik);
            formData.append('matakuliah', JSON.stringify(selectedMatakuliah));

            const response = await fetch('{{ route("jadwal.preview-pdf") }}', {
                method: 'POST',
                headers: {
                    'X-CSRF-TOKEN': '{{ csrf_token() }}',
                    'Accept': 'application/pdf'
                },
                body: formData
            });

            if (!response.ok) {
                throw new Error('Terjadi kesalahan pada server');
            }

            // Create blob from response
            const blob = await response.blob();
            const pdfUrl = URL.createObjectURL(blob);

            // Open in new tab
            const newWindow = window.open(pdfUrl, '_blank');
            if (!newWindow) {
                // Fallback for blocked popups
                const link = document.createElement('a');
                link.href = pdfUrl;
                link.target = '_blank';
                document.body.appendChild(link);
                link.click();
                document.body.removeChild(link);
            }

            // Clean up memory
            setTimeout(() => URL.revokeObjectURL(pdfUrl), 60000);

        } catch (error) {
            console.error('Error:', error);
            alert(error.message || 'Terjadi kesalahan saat membuat PDF');
        } finally {
            generateBtn.disabled = false;
            generateBtn.innerHTML = 'Generate Jadwal (PDF)';
        }
    });
});
</script>
@endsection
