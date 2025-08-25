<?php

namespace App\Http\Controllers;

use App\Models\RuanganModel;
use Illuminate\Http\Request;

class RuanganController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $search = $request->input('search');

        $ruangan = RuanganModel::when($search, function ($query) use ($search) {
            $query->where('nama_ruangan', 'like', "%{$search}%")
                ->orWhere('lokasi_ruangan', 'like', "%{$search}%");
        })
        ->orderBy('nama_ruangan')
        ->get();
        return view('ruangan.index', compact('ruangan','search'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('ruangan.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'id_ruangan' => 'required|string|unique:ruangan,id_ruangan', // Tambahkan validasi untuk ID
            'nama_ruangan' => 'required|string|max:255',
            'lokasi_ruangan' => 'required|string|max:255',
            'lantai' => 'required|string|max:255',
            'kapasitas'      => 'required|integer|min:1',
            'is_lab'         => 'sometimes|boolean',
            'other_campus' => 'nullable|string|max:255|required_if:lokasi_ruangan,other',
        ]);

        if ($request->lokasi_ruangan === 'other') {
            $validated['lokasi_ruangan'] = $request->other_campus;
        }

        RuanganModel::create([
            'id_ruangan' => $validated['id_ruangan'], // Tambahkan ID manual
            'nama_ruangan' => $validated['nama_ruangan'],
            'lokasi_ruangan' => $validated['lokasi_ruangan'],
            'is_lab' => $request->boolean('is_lab'),
            'lantai' => $validated['lantai'],
        ]);

        return redirect()->route('ruangan.index')
            ->with('success', 'Ruangan berhasil ditambahkan!');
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
    public function edit(string $id_ruangan)
    {
        $ruangan = RuanganModel::find($id_ruangan);
        return view('ruangan.update', compact('ruangan'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, RuanganModel $ruangan)
    {
        $validated = $request->validate([
            'nama_ruangan'   => 'required|string|max:255',
            'lokasi_ruangan' => 'required|string|max:255',
            'kapasitas'      => 'required|integer|min:1',
            'is_lab'         => 'sometimes|boolean',
            'lantai'         => 'required|string|max:255',
            'other_campus'   => 'nullable|string|max:255|required_if:lokasi_ruangan,other',
        ]);

        if ($validated['lokasi_ruangan'] === 'other') {
            $validated['lokasi_ruangan'] = $validated['other_campus'];
        }
        unset($validated['other_campus']);

        $validated['is_lab'] = $request->boolean('is_lab');

        $ruangan->update($validated);

        return redirect()
            ->route('ruangan.index')
            ->with('success', 'Data ruangan berhasil diperbarui!');
    }


    /**
     * Remove the specified resource from storage.
     */
    public function destroy(RuanganModel $ruangan)
    {
        try {
            // Delete the ruangan
            $ruangan->delete();

            return redirect()->route('ruangan.index')
                ->with('success', 'Ruangan berhasil dihapus!');

        } catch (\Exception $e) {
            return redirect()->back()
                ->with('error', 'Gagal menghapus ruangan: ' . $e->getMessage());
        }
    }
}
