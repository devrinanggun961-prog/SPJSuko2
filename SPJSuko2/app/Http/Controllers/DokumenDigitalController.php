<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Kegiatan;
use App\Models\Pegawai;
use Carbon\Carbon;
use Illuminate\Support\Str;
use ZipArchive;
use Illuminate\Support\Facades\DB;

class DokumenDigitalController extends Controller
{
    public function index(Request $request)
    {
        // Gunakan route Dokumen Digital yang sudah dilindungi middleware admin.
        if ($request->boolean('unduh_massal')) {
            return $this->unduhMassal($request);
        }

        $jenisDokumen = [
            'surat_tugas' => 'Surat Tugas',
            'sppd' => 'SPPD',
            'pyd' => 'Laporan Hasil Kegiatan'
        ];

        $query = $this->queryDokumen()->with('pegawai');

        $cari = $request->input('cari', '');
        $cari = is_string($cari) ? trim($cari) : '';

        if ($cari !== '') {
            // Hanya tampilkan pegawai yang cocok, termasuk pada kegiatan bersama.
            $filterPegawai = function ($q) use ($cari) {
                $q->where('nama', 'like', "%{$cari}%");
            };

            $query->whereHas('pegawai', $filterPegawai)
                ->with(['pegawai' => $filterPegawai]);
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
            'cari' => $cari,
            'jenisTerpilih' => $request->jenis ?? '',
            'pegawaiUnduh' => Pegawai::query()->orderBy('nama')->get(['id', 'nama'])
        ]);
    }


    // ==========================================
    // UNDUH MASSAL DOKUMEN (ZIP)
    // ==========================================

    private function queryDokumen()
    {
        return Kegiatan::query()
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
    }

    private function unduhMassal(Request $request)
    {
        abort_unless(auth('admin')->user()?->role === 'admin', 403);

        $data = $request->validate([
            'jenis_unduh' => 'required|in:semua,surat_tugas,sppd,pyd',
            'tanggal_unduh' => 'nullable|date_format:Y-m-d',
            'pegawai_unduh' => 'nullable|integer|exists:pegawai,id',
        ], [
            'jenis_unduh.required' => 'Pilih jenis dokumen yang akan diunduh.',
            'jenis_unduh.in' => 'Jenis dokumen tidak tersedia.',
            'tanggal_unduh.date_format' => 'Tanggal pelaksanaan tidak valid.',
            'pegawai_unduh.exists' => 'Pegawai yang dipilih tidak ditemukan.',
        ]);

        $jenisDipilih = $data['jenis_unduh'];
        $tanggal = $data['tanggal_unduh'] ?? null;
        $pegawaiId = $data['pegawai_unduh'] ?? null;

        $namaJenis = [
            'surat_tugas' => 'Surat Tugas',
            'sppd' => 'Surat Perjalanan Dinas',
            'pyd' => 'Laporan Hasil Perjalanan Dinas',
        ];
        $jenisList = $jenisDipilih === 'semua'
            ? array_keys($namaJenis)
            : [$jenisDipilih];

        // Satu dokumen adalah milik satu kegiatan, bukan satu baris pegawai.
        // Filter nama memilih kegiatan terkait tanpa mengubah isi surat aslinya.
        $query = $this->queryDokumen()->whereHas('pegawai', function ($q) use ($pegawaiId) {
            if ($pegawaiId) {
                $q->where('pegawai.id', $pegawaiId);
            }
        });

        if ($tanggal) {
            $query->whereDate('tanggal', $tanggal);
        }

        if (!$query->exists()) {
            return $this->gagalUnduh('Tidak ada dokumen yang sesuai dengan pilihan unduh.');
        }

        if (!class_exists(ZipArchive::class)) {
            return $this->gagalUnduh('Ekstensi ZIP pada PHP belum aktif. Aktifkan extension=zip di php.ini.');
        }

        // Buat PDF di folder sementara, bukan di folder publik. Simpan ke disk
        // secara bertahap agar isi semua PDF tidak ditumpuk di memori.
        $arsipPath = tempnam(sys_get_temp_dir(), 'sijoko_zip_');
        if ($arsipPath === false) {
            return $this->gagalUnduh('Tidak dapat menyiapkan file ZIP sementara.');
        }

        $zip = new ZipArchive();
        $filePdf = [];
        $zipTerbuka = false;
        $siapDikirim = false;
        $jumlah = 0;

        // Tangkap keluaran tak sengaja selama pembuatan PDF/ZIP.
        // Bahkan satu karakter baris kosong di depan PK dapat merusak arsip.
        $levelBufferAwal = ob_get_level();
        ob_start();

        try {
            if ($zip->open($arsipPath, ZipArchive::CREATE | ZipArchive::OVERWRITE) !== true) {
                throw new \RuntimeException('File ZIP tidak dapat dibuat.');
            }
            $zipTerbuka = true;

            // Beri waktu untuk menyiapkan banyak PDF pada instalasi lokal.
            if (function_exists('set_time_limit')) {
                @set_time_limit(300);
            }

            foreach ($query->lazyById(25) as $kegiatan) {
                $tanggalFile = Carbon::parse($kegiatan->tanggal)->format('d-m-Y');

                foreach ($jenisList as $jenis) {
                    // Pakai generator PDF yang sama dengan halaman Jadwal Kegiatan.
                    $responsePdf = app(PaketSuratController::class)
                        ->pdf($kegiatan, $this->jenisPaket($jenis));
                    $isiPdf = $responsePdf->getContent();

                    if (!is_string($isiPdf) || !str_starts_with($isiPdf, '%PDF-')) {
                        throw new \RuntimeException('Generator tidak menghasilkan PDF yang valid.');
                    }

                    $pathPdf = tempnam(sys_get_temp_dir(), 'sijoko_pdf_');
                    if ($pathPdf === false) {
                        throw new \RuntimeException('Tidak dapat menyiapkan file PDF sementara.');
                    }
                    $filePdf[] = $pathPdf;

                    if (file_put_contents($pathPdf, $isiPdf) !== strlen($isiPdf)) {
                        throw new \RuntimeException('PDF tidak dapat disimpan.');
                    }

                    $prefix = $jenisDipilih === 'semua' ? $namaJenis[$jenis] . '/' : '';
                    $namaDasar = $prefix . $namaJenis[$jenis] . '_' . $tanggalFile;
                    $namaPdf = $namaDasar . '.pdf';
                    if ($zip->locateName($namaPdf) !== false) {
                        $namaPdf = $namaDasar . '_Kegiatan-' . $kegiatan->id . '.pdf';
                    }

                    if (!$zip->addFile($pathPdf, $namaPdf)) {
                        throw new \RuntimeException('PDF tidak dapat ditambahkan ke ZIP.');
                    }

                    $jumlah++;
                    unset($responsePdf, $isiPdf);
                }
            }

            if ($jumlah === 0) {
                return $this->gagalUnduh('Tidak ada dokumen yang sesuai dengan pilihan unduh.');
            }

            if (!$zip->close()) {
                throw new \RuntimeException('File ZIP tidak dapat diselesaikan.');
            }
            $zipTerbuka = false;

            // Periksa arsip dari disk setelah close(), sebelum diunduh.
            clearstatcache(true, $arsipPath);
            $this->periksaArsipZip($arsipPath, $jumlah);
            $ukuranArsip = filesize($arsipPath);
            if ($ukuranArsip === false || $ukuranArsip <= 0) {
                throw new \RuntimeException('File ZIP kosong atau tidak dapat dibaca.');
            }

            $namaArsip = $jenisDipilih === 'semua' ? 'Surat Dinas' : $namaJenis[$jenisDipilih];
            $namaArsip .= '_' . ($tanggal ? Carbon::parse($tanggal)->format('d-m-Y') : 'Semua Tanggal');
            if ($pegawaiId) {
                $namaPegawai = Pegawai::query()->whereKey($pegawaiId)->value('nama');
                $namaArsip .= '_' . (Str::limit(Str::slug((string) $namaPegawai), 70, '') ?: 'Pegawai-' . $pegawaiId);
            }
            $namaArsip .= '.zip';

            // Hapus keluaran tambahan sebelum header dikirim. File ZIP harus
            // dimulai dengan PK, bukan BOM, spasi, baris kosong, atau warning.
            $this->bersihkanBufferUnduh();

            $unduhan = response()->streamDownload(function () use ($arsipPath) {
                // Antisipasi keluaran middleware sebelum callback dijalankan,
                // tanpa menghapus buffer kosong yang dipakai untuk streaming.
                $status = ob_get_status();
                if (ob_get_level() > 0 && ob_get_length() > 0
                    && (($status['flags'] ?? 0) & PHP_OUTPUT_HANDLER_CLEANABLE)) {
                    ob_clean();
                }

                try {
                    // readfile menulis byte asli ke respons; jangan gunakan echo readfile.
                    @readfile($arsipPath);
                } finally {
                    @unlink($arsipPath);
                }
            }, $namaArsip, [
                'Content-Type' => 'application/zip',
                'Content-Length' => (string) $ukuranArsip,
                'Cache-Control' => 'private, no-store',
                'X-Content-Type-Options' => 'nosniff',
            ]);
            $siapDikirim = true;

            return $unduhan;
        } catch (\Throwable $error) {
            report($error);
            return $this->gagalUnduh('Dokumen belum dapat diunduh. Coba lagi dengan tanggal atau pegawai yang lebih spesifik.');
        } finally {
            // Jika terjadi error sebelum pengiriman, tutup hanya buffer lokal.
            while (ob_get_level() > $levelBufferAwal) {
                if (!ob_end_clean()) break;
            }

            // ZipArchive membutuhkan sumber PDF sampai close() selesai.
            if ($zipTerbuka) {
                try {
                    @$zip->close();
                } catch (\Throwable $error) {
                    report($error);
                }
            }
            unset($zip);
            foreach ($filePdf as $pathPdf) {
                @unlink($pathPdf);
            }
            if (!$siapDikirim) {
                @unlink($arsipPath);
            }
        }
    }

    private function periksaArsipZip(string $path, int $jumlah): void
    {
        $verifikasi = new ZipArchive();
        if ($verifikasi->open($path, ZipArchive::CHECKCONS | ZipArchive::RDONLY) !== true) {
            throw new \RuntimeException('Struktur arsip ZIP tidak valid.');
        }

        try {
            if ($verifikasi->numFiles !== $jumlah) {
                throw new \RuntimeException('Jumlah dokumen dalam ZIP tidak sesuai.');
            }
            for ($i = 0; $i < $jumlah; $i++) {
                $stat = $verifikasi->statIndex($i);
                $pdf = $verifikasi->getFromIndex($i);
                if ($stat === false || !is_string($pdf)
                    || !str_starts_with($pdf, '%PDF-')
                    || strlen($pdf) !== $stat['size']
                    || sprintf('%u', crc32($pdf)) !== sprintf('%u', $stat['crc'])) {
                    throw new \RuntimeException('Salah satu PDF dalam ZIP rusak.');
                }
                unset($pdf);
            }
        } finally {
            $verifikasi->close();
        }
    }

    private function bersihkanBufferUnduh(): void
    {
        // Hanya dipanggil ketika arsip sudah berhasil dibuat. Bersihkan semua
        // lapisan buffer yang bisa ditutup, agar tidak ada byte ekstra.
        while (ob_get_level() > 0) {
            $status = ob_get_status();
            $flags = $status['flags'] ?? 0;
            if ($flags & PHP_OUTPUT_HANDLER_REMOVABLE) {
                if (!ob_end_clean()) break;
            } else {
                if ($flags & PHP_OUTPUT_HANDLER_CLEANABLE) {
                    ob_clean();
                }
                break;
            }
        }
        // Hindari kompresi tambahan yang dapat mengubah panjang respons ZIP.
        @ini_set('zlib.output_compression', '0');
    }

    private function gagalUnduh(string $pesan)
    {
        return redirect()->route('admin.dokumen-digital')
            ->withErrors(['unduh_massal' => $pesan])
            ->withInput(request()->only(['jenis_unduh', 'tanggal_unduh', 'pegawai_unduh']));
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
