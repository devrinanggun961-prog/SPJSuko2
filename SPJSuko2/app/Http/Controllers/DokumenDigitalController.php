<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Kegiatan;
use Illuminate\Support\Facades\DB;
use Barryvdh\DomPDF\Facade\Pdf;

class DokumenDigitalController extends Controller
{
    public function index(Request $request)
    {
        $jenisDokumen = [
            'surat_tugas' => 'Surat Tugas',
            'sppd' => 'Perjalanan Dinas',
            'pyd' => 'Hasil Perjalanan'
        ];

        $query = Kegiatan::with('pegawai')
            ->whereIn('jenis_keperluan', [
                'surat_tugas',
                'perjalanan_dinas',
                'hasil_pyd',
                'laporan_hasil',
                'kegiatan'
            ]);

        if ($request->filled('cari')) {
            $cari = $request->cari;

            $query->whereHas('pegawai', function ($q) use ($cari) {
                $q->where('nama', 'like', "%{$cari}%");
            });
        }

        $kegiatans = $query->orderBy('tanggal', 'desc')->get();

        $dokumen = collect();

        foreach ($kegiatans as $kegiatan) {
            foreach ($kegiatan->pegawai as $pegawai) {
                foreach ($jenisDokumen as $jenis => $namaJenis) {
                    if (
                        $request->filled('jenis') &&
                        $request->jenis !== 'semua' &&
                        $request->jenis !== $jenis
                    ) {
                        continue;
                    }

                    $dokumen->push((object) [
                        'kegiatan' => $kegiatan,
                        'pegawai' => $pegawai,
                        'jenis' => $jenis,
                        'nama_jenis' => $namaJenis
                    ]);
                }
            }
        }

        return view('admin.dokumentasi-kegiatan.index', [
            'dokumen' => $dokumen,
            'items' => $dokumen,
            'jenisDokumen' => $jenisDokumen,
            'cari' => $request->cari ?? '',
            'jenisTerpilih' => $request->jenis ?? ''
        ]);
    }

    // Preview surat dalam popup
    public function preview($kegiatanId, $pegawaiId, $jenis)
    {
        $kegiatan = Kegiatan::with('pegawai')->findOrFail($kegiatanId);

        $pegawai = $kegiatan->pegawai()
            ->where('pegawai.id', $pegawaiId)
            ->firstOrFail();

        if ($jenis === 'surat_tugas') {
            $surat = DB::table('surat_tugas_details')
                ->where('kegiatan_id', $kegiatanId)
                ->first();

            if (!$surat) {
                return response(
                    'Data Surat Tugas belum dilengkapi. Silakan lengkapi melalui menu Jadwal Pegawai.',
                    422
                );
            }

            return view('admin.surat-tugas-preview', [
                'kegiatan' => $kegiatan,
                'surat' => $surat,
                'modeModal' => true
            ]);
        }

        return view('admin.dokumentasi-kegiatan.preview-sederhana', [
            'kegiatan' => $kegiatan,
            'pegawai' => $pegawai,
            'jenis' => $jenis,
            'modeModal' => true
        ]);
    }

    // Preview PDF di dalam popup, bukan langsung mengunduh
    public function previewPdf($kegiatanId, $pegawaiId, $jenis)
    {
        $kegiatan = Kegiatan::with('pegawai')->findOrFail($kegiatanId);

        $kegiatan->pegawai()
            ->where('pegawai.id', $pegawaiId)
            ->firstOrFail();

        if ($jenis !== 'surat_tugas') {
            abort(404, 'Preview PDF untuk jenis dokumen ini belum tersedia.');
        }

        $surat = DB::table('surat_tugas_details')
            ->where('kegiatan_id', $kegiatanId)
            ->first();

        if (!$surat) {
            abort(404, 'Data Surat Tugas belum dilengkapi.');
        }

        $pdf = Pdf::loadView('admin.surat-tugas-preview', [
            'kegiatan' => $kegiatan,
            'surat' => $surat,
            'modeModal' => true
        ])->setPaper('a4', 'portrait');

        return response($pdf->output(), 200, [
            'Content-Type' => 'application/pdf',
            'Content-Disposition' => 'inline; filename="Surat-Tugas-' . $kegiatan->id . '.pdf"'
        ]);
    }
}
