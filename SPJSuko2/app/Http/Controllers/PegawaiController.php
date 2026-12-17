<?php

namespace App\Http\Controllers;

use App\Models\Pegawai;
use Illuminate\Http\Request;

class PegawaiController extends Controller
{
    // MENAMPILKAN DATA PEGAWAI
    public function index()
    {
        $pegawaiList = Pegawai::orderBy('nama')->get();

        return view('admin.data-pegawai', compact('pegawaiList'));
    }

    // MENAMBAHKAN DATA PEGAWAI
    public function store(Request $request)
    {
        $data = $request->validate([
            'nama' => 'required|string|max:255',
            'nip' => 'nullable|string|max:255',
            'pangkat_gol' => 'nullable|string|max:100',
            'jabatan' => 'nullable|string|max:255',
        ]);

        Pegawai::create($data);

        return redirect()->route('admin.data-pegawai')
            ->with('success', 'Data pegawai berhasil ditambahkan.');
    }

    // MENAMPILKAN FORM EDIT PEGAWAI
    public function edit(Pegawai $pegawai)
    {
        $pegawaiList = Pegawai::orderBy('nama')->get();

        return view('admin.data-pegawai', compact('pegawaiList', 'pegawai'));
    }

    // MEMPERBARUI DATA PEGAWAI
    public function update(Request $request, Pegawai $pegawai)
    {
        $data = $request->validate([
            'nama' => 'required|string|max:255',
            'nip' => 'nullable|string|max:255',
            'pangkat_gol' => 'nullable|string|max:100',
            'jabatan' => 'nullable|string|max:255',
        ]);

        $pegawai->update($data);

        return redirect()->route('admin.data-pegawai')
            ->with('success', 'Data pegawai berhasil diperbarui.');
    }

    // MENGHAPUS DATA PEGAWAI
    public function destroy(Pegawai $pegawai)
    {
        $pegawai->delete();

        return redirect()->route('admin.data-pegawai')
            ->with('success', 'Data pegawai berhasil dihapus.');
    }
}
