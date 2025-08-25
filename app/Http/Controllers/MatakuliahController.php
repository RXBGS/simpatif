<?php

namespace App\Http\Controllers;

use App\Models\MataKuliahModel;
use Illuminate\Http\Request;
use Illuminate\Validation\ValidationException;

class MataKuliahController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $search = $request->input('search');

        $matakuliah = MataKuliahModel::when($search, function ($query) use ($search) {
            $query->where('nama_matakuliah', 'like', "%{$search}%")
                ->orWhere('kode_matakuliah', 'like', "%{$search}%");
        })
        ->orderBy('nama_matakuliah')
        ->get();
        return view('matakuliah.index', compact('matakuliah','search'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('matakuliah.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        try {
            // Validasi input
            $validatedData = $request->validate([
                'nama_matakuliah' => 'required|string|max:255',
                'kode_matakuliah' => 'required|string|max:10|unique:matakuliah,kode_matakuliah',
                'sks' => 'required|integer|min:1|max:6',
                'semester_tempuh' => 'required|integer|min:1|max:8',
                'praktikum' => 'required|in:Iya,Tidak',
            ]);

            // Simpan data matakuliah ke database
            MatakuliahModel::create($validatedData);

            return redirect()->route('matakuliah.index')->with('success', 'Data matakuliah berhasil ditambahkan!');
        } catch (\Exception $e) {
            return back()->withInput()->with('error', 'Gagal menambahkan data matakuliah: ' . $e->getMessage());
        }
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id_matakuliah)
    {
        $matakuliah = MataKuliahModel::find($id_matakuliah);
        return view ('matakuliah.update', compact('matakuliah'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, $id)
    {
        try {
            // Validasi data
            $validatedData = $request->validate([
                'nama_matakuliah' => 'required|string|max:255',
                'kode_matakuliah' => 'required|string|max:10|unique:matakuliah,kode_matakuliah,'.$id.',id_matakuliah',
                'sks' => 'required|integer|min:1|max:6',
                'semester_tempuh' => 'required|integer|min:1|max:8',
                'praktikum' => 'required|in:Iya,Tidak',
            ]);

            // Temukan data atau return 404
            $matakuliah = MatakuliahModel::findOrFail($id);

            // Update data
            $matakuliah->update([
                'nama_matakuliah' => $validatedData['nama_matakuliah'],
                'kode_matakuliah' => $validatedData['kode_matakuliah'],
                'sks' => $validatedData['sks'],
                'semester_tempuh' => $validatedData['semester_tempuh'],
                'praktikum' => $validatedData['praktikum']
            ]);

            return redirect()->route('matakuliah.index')
                ->with('success', 'Data matakuliah berhasil diperbarui!');

        } catch (ValidationException $e) {
            return back()->withErrors($e->validator)->withInput();
        } catch (\Exception $e) {
            return back()->with('error', 'Gagal memperbarui data: ' . $e->getMessage());
        }
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        try {
            // Cari matakuliah berdasarkan ID
            $matakuliah = MatakuliahModel::findOrFail($id);

            // Hapus data matakuliah dari database
            $matakuliah->delete();

            return redirect()->route('matakuliah.index')->with('success', 'Data matakuliah berhasil dihapus!');
        } catch (\Exception $e) {
            return redirect()->route('matakuliah.index')->with('error', 'Gagal menghapus data matakuliah: ' . $e->getMessage());
        }
    }
}
