<?php

namespace App\Http\Controllers;

use App\Models\Laboratorium;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class LaboratoriumController extends Controller
{
    // Menampilkan semua data laboratorium
    public function index()
    {
        $laboratoriums = Laboratorium::latest()->paginate(10);

        return view('laboratorium.index', compact('laboratoriums'));
    }

    // Menampilkan form tambah data
    public function create()
    {
        return view('laboratorium.create');
    }

    // Menyimpan data laboratorium
    public function store(Request $request)
    {
        $validated = $request->validate([
            'kode_lab' => 'required|string|max:255|unique:laboratoriums,kode_lab',
            'nama_lab' => 'required|string|max:255',
            'kapasitas' => 'required|integer|min:1',
            'lokasi' => 'required|string|max:255',
            'keterangan' => 'nullable|string',
        ]);

        Laboratorium::create($validated);

        return redirect()->route('laboratoriums.index')
            ->with('success', 'Data laboratorium berhasil ditambahkan.');
    }

    // Menampilkan detail laboratorium
    public function show(Laboratorium $laboratorium)
    {
        return view('laboratorium.show', compact('laboratorium'));
    }

    // Menampilkan form edit
    public function edit(Laboratorium $laboratorium)
    {
        return view('laboratorium.edit', compact('laboratorium'));
    }

    // Memperbarui data laboratorium
    public function update(Request $request, Laboratorium $laboratorium)
    {
        $validated = $request->validate([
            'kode_lab' => [
                'required',
                'string',
                'max:255',
                Rule::unique('laboratoriums', 'kode_lab')->ignore($laboratorium->id),
            ],
            'nama_lab' => 'required|string|max:255',
            'kapasitas' => 'required|integer|min:1',
            'lokasi' => 'required|string|max:255',
            'keterangan' => 'nullable|string',
        ]);

        $laboratorium->update($validated);

        return redirect()->route('laboratoriums.index')
            ->with('success', 'Data laboratorium berhasil diperbarui.');
    }

    // Menghapus data laboratorium
    public function destroy(Laboratorium $laboratorium)
    {
        $laboratorium->delete();

        return redirect()->route('laboratoriums.index')
            ->with('success', 'Data laboratorium berhasil dihapus.');
    }
}
