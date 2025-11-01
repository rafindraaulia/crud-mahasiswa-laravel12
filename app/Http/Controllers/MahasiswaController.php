<?php

namespace App\Http\Controllers;

use App\Models\Mahasiswa;
use Illuminate\Http\Request;

class MahasiswaController extends Controller
{
    public function index()
    {
        $mahasiswas = Mahasiswa::orderBy('nim')->get();
        return view('mahasiswa.index', compact('mahasiswas'));
    }

    public function create()
    {
        return view('mahasiswa.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'nim' => 'required|string|unique:mahasiswas,nim',
            'nama' => 'required|string',
            'fakultas' => 'required|string',
        ], [
            'nim.unique' => 'Nim sudah dipakai',
            'fakultas.required' => 'Jurusan tidak boleh kosong',
        ]);

        Mahasiswa::create($validated);
        return redirect()->route('mahasiswa.index')->with('success','Data berhasil ditambah');
    }

    public function show($id)
    {
        // tidak diperlukan untuk sekarang
    }

    public function edit(Mahasiswa $mahasiswa)
    {
        return view('mahasiswa.edit', compact('mahasiswa'));
    }

    public function update(Request $request, Mahasiswa $mahasiswa)
    {
        $validated = $request->validate([
            'nim' => 'required|string|unique:mahasiswas,nim,' . $mahasiswa->id,
            'nama' => 'required|string',
            'fakultas' => 'required|string',
        ]);

        $mahasiswa->update($validated);
        return redirect()->route('mahasiswa.index')->with('success','Data berhasil diupdate');
    }

    public function destroy(Mahasiswa $mahasiswa)
    {
        $mahasiswa->delete();
        return redirect()->route('mahasiswa.index')->with('success','Data berhasil dihapus');
    }
}
