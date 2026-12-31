<?php

namespace App\Http\Controllers;

use App\Models\Pegawai;
use Illuminate\Http\Request;

class PegawaiController extends Controller
{
    /**
     * Menampilkan daftar pegawai dengan urutan jabatan.
     */
    public function index(Request $request)
    {
        // Halaman riwayat mandiri melalui route Data Pegawai yang sudah ada.
        // Contoh: /data-pegawai?riwayat=12
        if ($request->has('riwayat')) {
            abort_unless(auth('admin')->user()?->role === 'admin', 403);

            $id = $request->query('riwayat');
            abort_unless(is_string($id) && ctype_digit($id) && (int) $id > 0, 404);

            $pegawai = Pegawai::findOrFail($id);
            $riwayatKegiatan = $pegawai->kegiatan()
                ->orderBy('kegiatans.tanggal', 'asc')
                ->orderBy('kegiatans.jam', 'asc')
                ->orderBy('kegiatans.id', 'asc')
                ->get();

            return view('admin.riwayat-kegiatan-pegawai', compact(
                'pegawai',
                'riwayatKegiatan'
            ));
        }

        // Tidak lagi memuat seluruh riwayat dalam pop-up di daftar pegawai.
        $pegawaiList = Pegawai::orderByRaw("
            CASE
                WHEN LOWER(COALESCE(jabatan, '')) LIKE '%dokter%' THEN 1
                WHEN LOWER(COALESCE(jabatan, '')) LIKE '%perawat%' THEN 2
                WHEN LOWER(COALESCE(jabatan, '')) LIKE '%bidan%' THEN 3
                ELSE 4
            END
        ")
            ->orderBy('nama', 'asc')
            ->get();

        return view('admin.data-pegawai', compact('pegawaiList'));
    }

    /**
     * Menambahkan pegawai baru.
     */
    public function store(Request $request)
    {
        $data = $request->validate([
            'nama' => 'required|string|max:255',
            'nip' => 'nullable|string|max:30',
            'pangkat_gol' => 'nullable|string|max:100',
            'jabatan' => 'nullable|string|max:150',
        ]);

        Pegawai::create($data);

        return redirect()
            ->route('admin.data-pegawai')
            ->with('success', 'Data pegawai berhasil ditambahkan.');
    }

    /**
     * Mengambil data pegawai untuk proses edit.
     */
    public function edit(Pegawai $pegawai)
    {
        return response()->json($pegawai);
    }

    /**
     * Memperbarui data pegawai.
     */
    public function update(Request $request, Pegawai $pegawai)
    {
        $data = $request->validate([
            'nama' => 'required|string|max:255',
            'nip' => 'nullable|string|max:30',
            'pangkat_gol' => 'nullable|string|max:100',
            'jabatan' => 'nullable|string|max:150',
        ]);

        $pegawai->update($data);

        return redirect()
            ->route('admin.data-pegawai')
            ->with('success', 'Data pegawai berhasil diperbarui.');
    }

    /**
     * Menghapus data pegawai.
     */
    public function destroy(Pegawai $pegawai)
    {
        $pegawai->delete();

        return redirect()
            ->route('admin.data-pegawai')
            ->with('success', 'Data pegawai berhasil dihapus.');
    }
}
