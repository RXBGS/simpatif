<?php

namespace App\Http\Controllers;

use App\Models\KombinasiJadwal;
use App\Models\KombinasiDetail;
use App\Models\MatakuliahModel;
use App\Models\DosenModel;
use Illuminate\Http\Request;

class KombinasiJadwalController extends Controller
{

    public function show($id)
    {
       $detail = KombinasiDetail::with(['kombinasi', 'matakuliah', 'dosen'])->findOrFail($id);

        $dosenOptions = DosenModel::orderBy('nama_dosen', 'asc')->get();
        $kelasOptions = ['A', 'B', 'C', 'D', 'E', 'F'];

        return view('kombinasi.update', compact('detail', 'dosenOptions', 'kelasOptions'));
    }

    public function index(Request $request)
    {

        $allTahunAjaran = KombinasiJadwal::select('tahun_akademik')
        ->distinct()
        ->orderBy('tahun_akademik', 'desc')
        ->pluck('tahun_akademik');

        $kombinasiJadwals = KombinasiJadwal::latest()->get();
        $query = KombinasiDetail::with(['kombinasi', 'matakuliah', 'dosen'])
                    ->latest();

        // Filter by dosen
        if ($request->has('dosen_filter') && $request->dosen_filter != '') {
            $query->where('id_dosen', $request->dosen_filter);
        }

        // Filter by matakuliah
        if ($request->has('matakuliah_filter') && $request->matakuliah_filter != '') {
            $query->where('id_matakuliah', $request->matakuliah_filter);
        }

        // Filter by semester
        if ($request->has('semester_filter') && $request->semester_filter != '') {
            $query->whereHas('kombinasi', function($q) use ($request) {
                $q->where('semester', $request->semester_filter);
            });
        }

        if ($request->filled('tahun_ajaran_filter')) {
            $query->whereHas('kombinasi', fn($q) =>
                $q->where('tahun_akademik', $request->tahun_ajaran_filter)
            );
        }


        $kombinasiDetails = $query->paginate(12);
        $allDosen = DosenModel::orderBy('nama_dosen')->get();
        $allMatakuliah = MatakuliahModel::orderBy('nama_matakuliah')->get();

        return view('kombinasi.index', compact('kombinasiDetails', 'allDosen', 'allMatakuliah','allTahunAjaran','kombinasiJadwals'));
    }

    public function create()
    {
        // Opsi semester dalam bentuk angka 1 sampai 8
        $semesterOptions = [
            1 => 'Semester 1',
            2 => 'Semester 2',
            3 => 'Semester 3',
            4 => 'Semester 4',
            5 => 'Semester 5',
            6 => 'Semester 6',
            7 => 'Semester 7',
            8 => 'Semester 8',
        ];

        // Ambil semua matakuliah dan grup berdasarkan kolom 'semester_tempuh'
        // Pastikan di kolom ini data tersimpan dalam bentuk angka sesuai semester
        $matakuliahGroup = MatakuliahModel::all()->groupBy('semester_tempuh');

        // Opsi kelas (sesuaikan dengan kebutuhan)
        $kelasOptions = ['A', 'B', 'C', 'D', 'E', 'F'];

        // Data dosen untuk dropdown
        $dosenOptions = DosenModel::orderBy('nama_dosen', 'asc')->get();
        // $dosenOptions = DosenModel::all();

        return view('kombinasi.create', compact(
            'semesterOptions',
            'matakuliahGroup',
            'kelasOptions',
            'dosenOptions'
        ));
    }

    public function store(Request $request)
    {
        // Validasi input termasuk semester yang dalam hal ini diharapkan berupa angka
        $validated = $request->validate([
            'nama_jadwal'      => 'required|string',
            'tahun_akademik'   => 'nullable|string',
            'semester'         => 'required|integer|between:1,8',
            'matakuliah_ids'   => 'required|array',
            'matakuliah_ids.*' => 'exists:matakuliah,id_matakuliah',
            // Input "kelas" dan "dosen_assign" akan dicek secara manual di bawah
        ]);

        // Mapping input numerik ke enum
        $semesterInput = $validated['semester'];
        $semesterEnum  = ($semesterInput % 2 == 0) ? 'genap' : 'gasal';

        // Simpan header kombinasi dengan semester yang sudah dikonversi
        $kombinasi = KombinasiJadwal::create([
            'nama_jadwal'     => $validated['nama_jadwal'],
            'tahun_akademik'  => $validated['tahun_akademik'] ?? null,
            'semester'        => $semesterEnum  // Menyimpan string "genap" atau "gasal"
        ]);

        // Proses penyimpanan detail kombinasi
        $matakuliahIds = $validated['matakuliah_ids'];
        foreach ($matakuliahIds as $mkId) {
            if (!isset($request->kelas[$mkId]) || !is_array($request->kelas[$mkId])) {
                continue;
            }
            foreach ($request->kelas[$mkId] as $kelas) {
                if (!isset($request->dosen_assign[$mkId][$kelas]) || empty($request->dosen_assign[$mkId][$kelas])) {
                    continue;
                }
                KombinasiDetail::create([
                    'kombinasi_jadwal_id' => $kombinasi->id,
                    'id_matakuliah'       => $mkId,
                    'kelas'               => $kelas,
                    'id_dosen'            => $request->dosen_assign[$mkId][$kelas]
                ]);
            }
        }

        return redirect()->route('kombinasi.index')->with('success', 'Kombinasi jadwal berhasil disimpan');
    }

    // app/Http/Controllers/KombinasiJadwalController.php

    public function edit($id)
    {
        $kombinasi = KombinasiJadwal::findOrFail($id);

        // Opsi semester
        $semesterOptions = [
            'gasal' => 'Semester Gasal',
            'genap' => 'Semester Genap',
        ];

        return view('kombinasi.updateHeader', compact(
            'kombinasi',
            'semesterOptions'
        ));
    }

    public function updateHeader(Request $request, $id)
    {
        $data = $request->validate([
            'nama_jadwal'    => 'required|string',
            'tahun_akademik' => 'required|string',
            'semester'       => 'required|in:gasal,genap',
        ]);

        $kombinasi = KombinasiJadwal::findOrFail($id);
        $kombinasi->update($data);

        return redirect()
            ->route('kombinasi.index')
            ->with('success', 'Header jadwal berhasil diperbarui');
    }

    public function update(Request $request, $id)
    {
        $validated = $request->validate([
            'kelas' => 'required|string|max:1',
            'id_dosen' => 'required|exists:dosen,id_dosen'
        ]);

        $detail = KombinasiDetail::findOrFail($id);
        $detail->update($validated);

        return redirect()->route('kombinasi.index')
            ->with('success', 'Detail kombinasi berhasil diperbarui');
    }
}
