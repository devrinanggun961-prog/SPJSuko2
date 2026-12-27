<?php

namespace App\Http\Controllers;

use App\Models\Kegiatan;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Barryvdh\DomPDF\Facade\Pdf;

class SuratTugasController extends Controller
{
    public function form($id)
    {
        $kegiatan = Kegiatan::with('pegawai')->findOrFail($id);

        $surat = DB::table('surat_tugas_details')
            ->where('kegiatan_id', $id)
            ->first();

        return view('admin.form-surat-tugas', compact(
            'kegiatan',
            'surat'
        ));
    }

    public function simpan(Request $request, $id)
    {
        $kegiatan = Kegiatan::with('pegawai')->findOrFail($id);

        $data = $request->validate([
            'nomor_surat' => 'required|string|max:100',
            'dasar_surat' => 'required|string',
            'tujuan_tugas' => 'required|string',
            'tanggal_surat' => 'required|date',
        ]);

        DB::table('surat_tugas_details')->updateOrInsert(
            ['kegiatan_id' => $kegiatan->id],
            [
                'nomor_surat' => $data['nomor_surat'],
                'dasar_surat' => $data['dasar_surat'],
                'tujuan_tugas' => $data['tujuan_tugas'],
                'tanggal_surat' => $data['tanggal_surat'],
                'updated_at' => now(),
                'created_at' => now(),
            ]
        );

        return redirect()
            ->route('admin.surat-tugas.preview', $kegiatan->id)
            ->with('success', 'Data Surat Tugas berhasil disimpan.');
    }

    public function preview($id)
    {
        $kegiatan = Kegiatan::with('pegawai')->findOrFail($id);

        $surat = DB::table('surat_tugas_details')
            ->where('kegiatan_id', $id)
            ->first();

        if (!$surat) {
            return redirect()
                ->route('admin.surat-tugas.form', $id)
                ->with('error', 'Silakan lengkapi data Surat Tugas terlebih dahulu.');
        }

        return view('admin.surat-tugas-preview', compact(
            'kegiatan',
            'surat'
        ));
    }

    public function pdf($id)
    {
        $kegiatan = Kegiatan::with('pegawai')->findOrFail($id);

        $surat = DB::table('surat_tugas_details')
            ->where('kegiatan_id', $id)
            ->first();

        if (!$surat) {
            return redirect()->route('admin.surat-tugas.form', $id);
        }

        $pdf = Pdf::loadView('admin.surat-tugas-preview', compact(
            'kegiatan',
            'surat'
        ))->setPaper('a4', 'portrait');

        return $pdf->download('Surat-Tugas-' . $kegiatan->id . '.pdf');
    }
}