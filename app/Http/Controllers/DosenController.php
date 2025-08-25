<?php

namespace App\Http\Controllers;

use App\Models\DosenModel;
use Illuminate\Http\Request;

class DosenController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $search = $request->input('search');

        $dosen = DosenModel::when($search, function ($query) use ($search) {
            $query->where('nama_dosen', 'like', "%{$search}%")
                ->orWhere('nidn', 'like', "%{$search}%");
        })
        ->orderBy('nama_dosen')
        ->paginate(10);

        return view('dosen.index', compact('dosen', 'search', ));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('dosen.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        try {
            $validatedData = $request->validate([
                'nama_dosen' => 'required|string|max:50',
                'nidn' => 'required|string|max:10|unique:dosen',
                'jabatan' => 'required|string|max:25',
                'email' => 'required|email|unique:dosen',
                'foto' => 'nullable|image|mimes:jpeg,png,jpg|max:2048',
            ], [
                'nama_dosen.required' => 'Nama dosen wajib diisi',
                'nama_dosen.max' => 'Nama dosen maksimal 35 karakter',
                'nidn.required' => 'NIDN wajib diisi',
                'nidn.max' => 'NIDN maksimal 10 karakter',
                'nidn.unique' => 'NIDN sudah terdaftar',
                'jabatan.required' => 'Jabatan wajib diisi',
                'jabatan.max' => 'Jabatan maksimal 25 karakter',
                'email.required' => 'Email wajib diisi',
                'email.email' => 'Format email tidak valid',
                'email.unique' => 'Email sudah terdaftar',
                'foto.image' => 'File harus berupa gambar',
                'foto.mimes' => 'Format gambar harus jpeg, png, atau jpg',
                'foto.max' => 'Ukuran gambar maksimal 2MB',
            ]);

            if ($request->hasFile('foto')) {
                $file = $request->file('foto');
                $filename = 'dosen_' . time() . '.' . $file->getClientOriginalExtension();

                $destinationPath = public_path('storage/foto_dosen');
                if (!file_exists($destinationPath)) {
                    mkdir($destinationPath, 0775, true);
                }

                $file->move($destinationPath, $filename);
                $validatedData['foto'] = 'foto_dosen/' . $filename;
            }

            DosenModel::create($validatedData);

            return redirect()->route('dosen.index')
                ->with('success', 'Data dosen berhasil ditambahkan!');

        } catch (\Exception $e) {
            return back()
                ->withInput()
                ->withErrors([
                    'error' => 'Gagal menambahkan data: ' . $e->getMessage()
                ]);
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
    public function edit(string $id_dosen)
    {
        $dosen = DosenModel::find($id_dosen);
        return view('dosen.update', compact('dosen'));
    }


    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id_dosen)
    {
        try {
            // Validasi data yang diterima
            $validatedData = $request->validate([
                'nama_dosen' => 'required|string|max:50',
                'nidn' => 'required|string|max:10|unique:dosen,nidn,' . $id_dosen . ',id_dosen',
                'jabatan' => 'required|string|max:25',
                'email' => 'required|email|unique:dosen,email,' . $id_dosen . ',id_dosen',
                'foto' => 'nullable|image|mimes:jpeg,png,jpg|max:2048',
            ]);

            // Ambil data dosen berdasarkan ID
            $dosen = DosenModel::find($id_dosen);

            if (!$dosen) {
                return redirect()->route('dosen.index')->with('error', 'Data dosen tidak ditemukan.');
            }

            // Jika ada file foto yang diunggah
            if ($request->hasFile('foto')) {
                $file = $request->file('foto');
                $filename = 'dosen_' . time() . '.' . $file->getClientOriginalExtension();

                // Pastikan folder tujuan ada
                $destinationPath = public_path('storage/foto_dosen');
                if (!file_exists($destinationPath)) {
                    mkdir($destinationPath, 0775, true); // Buat folder jika belum ada
                }

                // Pindahkan file ke folder penyimpanan
                $file->move($destinationPath, $filename);

                // Simpan nama file baru ke database
                $validatedData['foto'] = 'foto_dosen/' . $filename;

                // Hapus foto lama jika ada
                if ($dosen->foto && file_exists(public_path('storage/' . $dosen->foto))) {
                    unlink(public_path('storage/' . $dosen->foto));
                }
            }

            // Update data dosen
            $dosen->update($validatedData);

            return redirect()->route('dosen.index')->with('success', 'Data dosen berhasil diperbarui!');
        } catch (\Exception $e) {
            return back()->withInput()->with('error', 'Gagal memperbarui data: ' . $e->getMessage());
        }
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id_dosen)
    {
        try {
            // Ambil data dosen berdasarkan ID
            $dosen = DosenModel::find($id_dosen);

            if (!$dosen) {
                return redirect()->route('dosen.index')->with('error', 'Data dosen tidak ditemukan.');
            }

            // Hapus foto dari folder storage jika ada
            if ($dosen->foto && file_exists(public_path('storage/' . $dosen->foto))) {
                unlink(public_path('storage/' . $dosen->foto));
            }

            // Hapus data dosen dari database
            $dosen->delete();

            return redirect()->route('dosen.index')->with('success', 'Data dosen berhasil dihapus!');
        } catch (\Exception $e) {
            return redirect()->route('dosen.index')->with('error', 'Gagal menghapus data: ' . $e->getMessage());
        }
    }
}
