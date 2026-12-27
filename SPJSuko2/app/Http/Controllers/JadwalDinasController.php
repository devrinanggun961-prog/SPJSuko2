<?php

namespace App\Http\Controllers;

use App\Models\Kegiatan;
use App\Models\Pegawai;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;
use Barryvdh\DomPDF\Facade\Pdf;

class JadwalDinasController extends Controller
{
    // ==========================================
    // TAMPILAN JADWAL
    // ==========================================

    public function index(Request $request)
    {
        $bulan = $request->query('bulan', now()->format('Y-m'));

        try {
            $awalBulan = Carbon::createFromFormat('!Y-m', $bulan);

            if (!$awalBulan || $awalBulan->format('Y-m') !== $bulan) {
                throw new \Exception('Bulan tidak valid');
            }
        } catch (\Exception $e) {
            $awalBulan = now()->startOfMonth();
            $bulan = $awalBulan->format('Y-m');
        }

        $awalBulan->startOfMonth();
        $akhirBulan = $awalBulan->copy()->endOfMonth();

        $pegawaiList = Pegawai::orderBy('nama')->get();

        $kegiatanList = Kegiatan::with('pegawai')
            ->whereBetween('tanggal', [
                $awalBulan->toDateString(),
                $akhirBulan->toDateString()
            ])
            ->orderBy('tanggal')
            ->orderBy('shift')
            ->get();

        $kegiatanPerTanggal = $kegiatanList->groupBy(function ($item) {
            return Carbon::parse($item->tanggal)->format('Y-m-d')
                . '|' . $item->shift;
        });

        $jumlahHari = $awalBulan->daysInMonth;

        $bulanSebelumnya = $awalBulan->copy()->subMonth()->format('Y-m');
        $bulanBerikutnya = $awalBulan->copy()->addMonth()->format('Y-m');

        $editKegiatan = null;

        if ($request->filled('edit')) {
            $editKegiatan = Kegiatan::with('pegawai')
                ->findOrFail($request->query('edit'));
        }

        return view('admin.jadwal-pegawai', compact(
            'pegawaiList',
            'kegiatanList',
            'kegiatanPerTanggal',
            'awalBulan',
            'jumlahHari',
            'bulan',
            'bulanSebelumnya',
            'bulanBerikutnya',
            'editKegiatan'
        ));
    }


    // ==========================================
    // SIMPAN JADWAL
    // ==========================================

    public function store(Request $request)
    {
        $data = $request->validate([
            'nama_kegiatan' => 'required|string|max:255',
            'jenis_keperluan' => 'required|in:surat_tugas,perjalanan_dinas,hasil_pyd,laporan_hasil,kegiatan',
            'tanggal' => 'required|date',
            'jam' => 'required|date_format:H:i',
            'lokasi' => 'required|string|max:255',
            'maksud' => 'nullable|string',
            'keterangan' => 'required|string|max:255',
            'status' => 'required|in:terjadwal,belum_lengkap,lengkap,dibatalkan',
            'pegawai_ids' => 'required|array|min:1',
            'pegawai_ids.*' => 'required|exists:pegawai,id',
        ]);

        // Tentukan shift berdasarkan jam mulai.
        $jamMulai = (int) substr($data['jam'], 0, 2);
        $data['shift'] = $jamMulai < 12 ? 'Pagi' : 'Siang';

        $pegawaiIds = $data['pegawai_ids'];
        unset($data['pegawai_ids']);

        $kegiatan = Kegiatan::create($data);

        $kegiatan->pegawai()->sync($pegawaiIds);

        return redirect()
            ->route('admin.jadwal-pegawai', [
                'bulan' => Carbon::parse($kegiatan->tanggal)->format('Y-m')
            ])
            ->with('success', 'Jadwal kegiatan berhasil ditambahkan.');
    }


    // ==========================================
    // UPDATE JADWAL
    // ==========================================

    public function update(Request $request, Kegiatan $kegiatan)
    {
        $data = $request->validate([
            'nama_kegiatan' => 'required|string|max:255',
            'jenis_keperluan' => 'required|in:surat_tugas,perjalanan_dinas,hasil_pyd,laporan_hasil,kegiatan',
            'tanggal' => 'required|date',
            'jam' => 'required|date_format:H:i',
            'lokasi' => 'required|string|max:255',
            'maksud' => 'nullable|string',
            'keterangan' => 'required|string|max:255',
            'status' => 'required|in:terjadwal,belum_lengkap,lengkap,dibatalkan',
            'pegawai_ids' => 'required|array|min:1',
            'pegawai_ids.*' => 'required|exists:pegawai,id',
        ]);

        // Shift otomatis mengikuti jam yang diinput.
        $jamMulai = (int) substr($data['jam'], 0, 2);
        $data['shift'] = $jamMulai < 12 ? 'Pagi' : 'Siang';

        $pegawaiIds = $data['pegawai_ids'];
        unset($data['pegawai_ids']);

        $kegiatan->update($data);
        $kegiatan->pegawai()->sync($pegawaiIds);

        return redirect()
            ->route('admin.jadwal-pegawai', [
                'bulan' => Carbon::parse($kegiatan->tanggal)->format('Y-m')
            ])
            ->with('success', 'Jadwal kegiatan berhasil diperbarui.');
    }


    // ==========================================
    // HAPUS JADWAL
    // ==========================================

    public function destroy(Kegiatan $kegiatan)
    {
        $bulan = Carbon::parse($kegiatan->tanggal)->format('Y-m');

        $kegiatan->pegawai()->detach();
        $kegiatan->delete();

        return redirect()
            ->route('admin.jadwal-pegawai', ['bulan' => $bulan])
            ->with('success', 'Jadwal berhasil dihapus.');
    }


    // ==========================================
    // PREVIEW SURAT
    // ==========================================

    public function surat(Kegiatan $kegiatan)
    {
        $kegiatan->load('pegawai');

        return view(
            'admin.surat-tugas-preview',
            $this->dataSurat($kegiatan)
        );
    }


    // ==========================================
    // DOWNLOAD SATU SURAT
    // ==========================================

    public function unduhSurat(Kegiatan $kegiatan)
    {
        $kegiatan->load('pegawai');

        $pdf = Pdf::loadView(
            'admin.surat-tugas-preview',
            $this->dataSurat($kegiatan)
        )->setPaper('a4', 'portrait');

        return $pdf->download(
            'Surat-Tugas-' . $kegiatan->id . '.pdf'
        );
    }


    // ==========================================
    // DATA TEMPLATE SURAT
    // ==========================================

    private function dataSurat(Kegiatan $kegiatan)
    {
        $kegiatan->load('pegawai');

        $logoPemkab = public_path('images/wonosobo.png');
        $logoPuskesmas = public_path('images/pkm.png');

        return [
            'kegiatan' => $kegiatan,
            'surat' => null,

            'logoPemkab' => file_exists($logoPemkab)
                ? 'data:image/png;base64,' . base64_encode(file_get_contents($logoPemkab))
                : null,

            'logoPuskesmas' => file_exists($logoPuskesmas)
                ? 'data:image/png;base64,' . base64_encode(file_get_contents($logoPuskesmas))
                : null,
        ];
    }


    // ==========================================
    // DOWNLOAD SURAT PER ORANG
    // ==========================================

    public function unduhSuratOrang(Request $request)
    {
        $request->validate([
            'pegawai_id' => 'required|exists:pegawai,id',

            'jenis' => 'nullable|in:semua,surat_tugas,perjalanan_dinas,hasil_pyd,laporan_hasil,kegiatan',

            'jenis_surat' => 'nullable|in:semua,surat_tugas,perjalanan_dinas,hasil_pyd,laporan_hasil,kegiatan',
        ]);

        $pegawaiId = $request->pegawai_id;

        // Ambil ID kegiatan dari tabel penghubung.
        $idKegiatan = DB::table('kegiatan_pegawai')
            ->where('pegawai_id', $pegawaiId)
            ->select('kegiatan_id');

        $querySemua = Kegiatan::query()
            ->whereIn('id', $idKegiatan);

        // Tentukan jenis surat.
        $jenis = $request->input('jenis_surat')
            ?: $request->input('jenis', 'semua');

        // Periksa apakah pegawai mempunyai jadwal.
        if (!(clone $querySemua)->exists()) {
            return back()->with(
                'error',
                'Pegawai ini belum memiliki jadwal kegiatan yang terhubung.'
            );
        }

        // Ambil jadwal beserta relasi pegawai.
        $query = Kegiatan::with('pegawai')
            ->whereIn('id', $idKegiatan);

        // Filter berdasarkan jenis surat.
        $this->filterJenis($query, $jenis);

        // Periksa hasil filter.
        if (!(clone $query)->exists()) {
            return back()->with(
                'error',
                'Jadwal pegawai ditemukan, tetapi tidak ada jadwal dengan jenis surat yang dipilih. Coba pilih Semua Jenis Surat.'
            );
        }

        return $this->buatZipSurat(
            $query,
            'Surat-Pegawai-' . $pegawaiId
        );
    }


    // ==========================================
    // DOWNLOAD SURAT PER BULAN
    // ==========================================

    public function unduhSuratBulan(Request $request)
    {
        $request->validate([
            'bulan' => 'required|date_format:Y-m',
        ]);

        $tanggal = Carbon::createFromFormat('Y-m', $request->bulan);

        $jenis = $request->input('jenis_surat', $request->input('jenis'));

        $query = Kegiatan::with('pegawai')
            ->whereYear('tanggal', $tanggal->year)
            ->whereMonth('tanggal', $tanggal->month);

        $this->filterJenis($query, $jenis);

        return $this->buatZipSurat(
            $query,
            'Surat-Bulan-' . $request->bulan
        );
    }


    // ==========================================
    // DOWNLOAD SURAT PER TAHUN
    // ==========================================

    public function unduhSuratTahun(Request $request)
    {
        $request->validate([
            'tahun' => 'required|digits:4',
        ]);

        $jenis = $request->input('jenis_surat', $request->input('jenis'));

        $query = Kegiatan::with('pegawai')
            ->whereYear('tanggal', $request->tahun);

        $this->filterJenis($query, $jenis);

        return $this->buatZipSurat(
            $query,
            'Surat-Tahun-' . $request->tahun
        );
    }


    // ==========================================
    // FILTER JENIS SURAT
    // ==========================================

    private function filterJenis($query, $jenis)
    {
        if (!$jenis || $jenis === 'semua') {
            return;
        }

        $jenisDiizinkan = [
            'surat_tugas',
            'perjalanan_dinas',
            'hasil_pyd',
            'laporan_hasil',
            'kegiatan',
        ];

        abort_unless(
            in_array($jenis, $jenisDiizinkan, true),
            422,
            'Jenis surat tidak valid.'
        );

        $query->where('jenis_keperluan', $jenis);
    }


    // ==========================================
    // MEMBUAT ZIP BERISI PDF
    // ==========================================

    private function buatZipSurat($query, $namaFile)
    {
        $kegiatanList = $query
            ->with('pegawai')
            ->orderBy('tanggal')
            ->orderBy('shift')
            ->get();

        if ($kegiatanList->isEmpty()) {
            return back()->with(
                'error',
                'Tidak ada jadwal atau surat yang ditemukan.'
            );
        }

        if (!class_exists(\ZipArchive::class)) {
            return back()->with(
                'error',
                'Ekstensi PHP ZIP belum aktif. Aktifkan extension=zip di php.ini Laragon.'
            );
        }

        $zipPath = tempnam(sys_get_temp_dir(), 'surat_');

        if ($zipPath === false) {
            return back()->with(
                'error',
                'Gagal menyiapkan file ZIP.'
            );
        }

        $zip = new \ZipArchive();

        if ($zip->open($zipPath, \ZipArchive::OVERWRITE) !== true) {
            @unlink($zipPath);

            return back()->with(
                'error',
                'Gagal membuat file ZIP.'
            );
        }

        try {
            foreach ($kegiatanList as $kegiatan) {

                $pdf = Pdf::loadView(
                    'admin.surat-tugas-preview',
                    $this->dataSurat($kegiatan)
                )->setPaper('a4', 'portrait');

                $namaPdf = 'Surat-' . $kegiatan->id . '.pdf';

                $zip->addFromString(
                    $namaPdf,
                    $pdf->output()
                );
            }

            $zip->close();

        } catch (\Throwable $e) {

            $zip->close();
            @unlink($zipPath);

            report($e);

            return back()->with(
                'error',
                'Gagal membuat PDF. Periksa template surat dan data jadwal.'
            );
        }

        return response()
            ->download($zipPath, $namaFile . '.zip')
            ->deleteFileAfterSend(true);
    }
}
