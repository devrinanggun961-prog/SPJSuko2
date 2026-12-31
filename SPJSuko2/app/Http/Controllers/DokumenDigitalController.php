<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Kegiatan;
use Illuminate\Support\Facades\DB;

class DokumenDigitalController extends Controller
{
    public function index(Request $request)
    {
        $jenisDokumen = [
            'surat_tugas' => 'Surat Tugas',
            'sppd' => 'SPPD',
            'pyd' => 'Laporan Hasil Kegiatan'
        ];

        $query = Kegiatan::with('pegawai')
            ->where(function ($query) {
                $query->whereNull('status')->orWhere('status', '!=', 'dibatalkan');
            })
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

        $kegiatans = $query
            ->orderBy('tanggal', 'desc')
            ->get();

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


    // ==========================================
    // HAPUS JADWAL DAN DOKUMEN TERKAIT
    // ==========================================

    public function destroy($kegiatanId)
    {
        $kegiatan = Kegiatan::findOrFail($kegiatanId);

        DB::transaction(function () use ($kegiatan) {

            // Hapus detail Surat Tugas.
            DB::table('surat_tugas_details')
                ->where('kegiatan_id', $kegiatan->id)
                ->delete();

            // Hapus relasi pegawai.
            $kegiatan->pegawai()->detach();

            // Hapus jadwal kegiatan.
            $kegiatan->delete();
        });

        return redirect()
            ->route('admin.dokumen-digital')
            ->with(
                'success',
                'Jadwal dan dokumen terkait berhasil dihapus.'
            );
    }


    // ==========================================
    // PREVIEW SURAT
    // ==========================================

    public function preview($kegiatanId, $pegawaiId, $jenis)
    {
        // Gunakan PDF yang sama persis dengan hasil unduh dari menu Jadwal Pegawai.
        // Preview inline membuka PDF di iframe, bukan template HTML yang berbeda.
        return $this->previewPdf($kegiatanId, $pegawaiId, $jenis);
    }

    public function previewPdf($kegiatanId, $pegawaiId, $jenis)
    {
        $kegiatan = Kegiatan::findOrFail($kegiatanId);
        $kegiatan->pegawai()->where('pegawai.id', $pegawaiId)->firstOrFail();

        return app(PaketSuratController::class)->pdf($kegiatan, $this->jenisPaket($jenis), true);
    }

    private function jenisPaket(string $jenis): string
    {
        return match ($jenis) {
            'surat_tugas' => 'surat_tugas',
            'sppd' => 'sppd',
            'pyd' => 'laporan',
            default => abort(404),
        };
    }
}
