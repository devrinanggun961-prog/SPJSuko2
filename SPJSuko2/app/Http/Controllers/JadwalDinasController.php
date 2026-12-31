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
    // TAMPILAN JADWAL ADMIN
    // ==========================================

    public function index(Request $request)
    {
        $bulan = $request->query('bulan', now()->format('Y-m'));

        try {
            $awalBulan = Carbon::createFromFormat('!Y-m', $bulan);
        } catch (\Exception $e) {
            $awalBulan = now()->startOfMonth();
            $bulan = $awalBulan->format('Y-m');
        }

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

        $bulanSebelumnya = $awalBulan->copy()
            ->subMonth()
            ->format('Y-m');

        $bulanBerikutnya = $awalBulan->copy()
            ->addMonth()
            ->format('Y-m');

        return view('admin.jadwal-pegawai', compact(
            'pegawaiList',
            'kegiatanList',
            'kegiatanPerTanggal',
            'awalBulan',
            'jumlahHari',
            'bulan',
            'bulanSebelumnya',
            'bulanBerikutnya'
        ));
    }

    // ==========================================
    // DAFTAR SEMUA JADWAL KEGIATAN ADMIN
    // ==========================================

    public function semuaJadwal()
    {
        // Tampilkan semua kegiatan yang tidak dibatalkan,
        // termasuk kegiatan yang sudah, sedang, atau akan dilaksanakan.
        $kegiatanList = Kegiatan::with('pegawai')
            ->where(function ($query) {
                $query->whereNull('status')
                    ->orWhere('status', '!=', 'dibatalkan');
            })
            ->orderByDesc('tanggal')
            ->orderBy('jam')
            ->get();

        return view('admin.semua-jadwal', compact('kegiatanList'));
    }

    // ==========================================
    // TAMBAH JADWAL ADMIN
    // ==========================================

// ==========================================
// HALAMAN TAMBAH JADWAL PEGAWAI
// ==========================================

public function create(Request $request)
{
    $pegawaiList = Pegawai::orderBy('nama')->get();

    $tanggal = $request->query(
        'tanggal',
        now()->toDateString()
    );

    $shift = $request->query('shift', 'Pagi');

    $pegawaiId = $request->query('pegawai_id');

    return view('admin.jadwal-form', compact(
        'pegawaiList',
        'tanggal',
        'shift',
        'pegawaiId'
    ));
}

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
            'status' => 'nullable|in:terjadwal,belum_lengkap,lengkap,dibatalkan',
            'pegawai_ids' => 'required|array|min:1',
            'pegawai_ids.*' => 'required|integer|distinct|exists:pegawai,id',
        ]);

        $jamMulai = (int) substr($data['jam'], 0, 2);
        $data['shift'] = $jamMulai < 12 ? 'Pagi' : 'Siang';

        $data['status'] = $data['status'] ?? 'terjadwal';

        $pegawaiIds = $data['pegawai_ids'];
        unset($data['pegawai_ids']);

        // Satu pegawai hanya boleh mendapat satu kegiatan pada tanggal dan shift yang sama.
        // Shift berbeda (Pagi/Siang) tetap diperbolehkan.
        if ($data['status'] !== 'dibatalkan') {
            $namaBentrok = $this->namaPegawaiBentrok(
                $data['tanggal'],
                $data['shift'],
                $pegawaiIds
            );

            if ($namaBentrok->isNotEmpty()) {
                return back()->withErrors([
                    'pegawai_ids' => 'Pegawai berikut sudah memiliki kegiatan pada tanggal dan shift tersebut: '
                        . $namaBentrok->join(', ')
                        . '. Pilih pegawai lain atau gunakan shift yang berbeda.'
                ])->withInput();
            }
        }

        DB::transaction(function () use (&$kegiatan, $data, $pegawaiIds) {
            $kegiatan = Kegiatan::create($data);
            $kegiatan->pegawai()->sync($pegawaiIds);

            // Surat Tugas dibuat otomatis dari data jadwal yang baru disimpan.
            if ($kegiatan->jenis_keperluan === 'surat_tugas' && $kegiatan->status !== 'dibatalkan') {
                $this->simpanDetailSuratOtomatis($kegiatan);
            }
        });

        if ($kegiatan->jenis_keperluan === 'surat_tugas' && $kegiatan->status !== 'dibatalkan') {
            return redirect()
                ->route('admin.surat-tugas.preview', $kegiatan->id)
                ->with('success', 'Jadwal berhasil disimpan dan Surat Tugas otomatis dibuat. Silakan periksa pratinjau sebelum mencetak atau mengunduh.');
        }

        return redirect()
            ->route('admin.jadwal-pegawai', [
                'bulan' => Carbon::parse($kegiatan->tanggal)->format('Y-m')
            ])
            ->with('success', 'Jadwal kegiatan berhasil ditambahkan.');
    }

    /**
     * Membuat atau memperbarui data surat tugas dari form jadwal kegiatan.
     * Nomor surat diambil dari field keterangan; pegawai, tanggal, jam, dan
     * lokasi tetap dibaca dari relasi/data kegiatan saat surat ditampilkan.
     */
    private function simpanDetailSuratOtomatis(Kegiatan $kegiatan): void
    {
        $dasar = implode("\n", [
            'A. Peraturan Menteri Keuangan Nomor 119 Tahun 2023 tanggal 10 November 2023 tentang Perubahan atas Peraturan Menteri Keuangan Nomor 113/PMK.05/2012 tentang Perjalanan Dinas Dalam Negeri Bagi Pejabat Negara, Pegawai Negeri, dan Pegawai Tidak Tetap.',
            'B. Peraturan Daerah Kabupaten Wonosobo Nomor 12 Tahun 2025 tanggal 30 Desember 2025 tentang Anggaran Pendapatan dan Belanja Daerah Kabupaten Wonosobo Tahun 2026.',
            'C. Peraturan Bupati Wonosobo Nomor 52 Tahun 2025 tanggal 30 Desember 2025 tentang Penjabaran Anggaran Pendapatan dan Belanja Daerah Kabupaten Wonosobo Tahun Anggaran 2026.',
            'D. Peraturan Bupati Wonosobo Nomor 21 Tahun 2025 tanggal 3 Juli 2025 tentang Standar Satuan Harga dan Standar Biaya Umum Pemerintah Tahun Anggaran 2026.',
        ]);

        $tujuan = 'Melaksanakan kegiatan ' . $kegiatan->nama_kegiatan
            . ' pada tanggal ' . Carbon::parse($kegiatan->tanggal)->translatedFormat('d F Y')
            . ' pukul ' . substr((string) $kegiatan->jam, 0, 5)
            . ' di ' . $kegiatan->lokasi . '.';

        $detailLama = DB::table('surat_tugas_details')
            ->where('kegiatan_id', $kegiatan->id)
            ->first();

        DB::table('surat_tugas_details')->updateOrInsert(
            ['kegiatan_id' => $kegiatan->id],
            [
                'nomor_surat' => $kegiatan->keterangan,
                'dasar_surat' => $dasar,
                'tujuan_tugas' => $tujuan,
                'tanggal_surat' => $detailLama->tanggal_surat ?? now()->toDateString(),
                'updated_at' => now(),
                'created_at' => $detailLama->created_at ?? now(),
            ]
        );
    }

    // ==========================================
    // TAMPILAN JADWAL PEGAWAI
    // ==========================================

    public function pegawaiIndex(Request $request)
    {
        abort_unless(auth()->user()->role === 'pegawai', 403);

        $bulan = $request->query('bulan', now()->format('Y-m'));

        try {
            $awalBulan = Carbon::createFromFormat('!Y-m', $bulan);
        } catch (\Exception $e) {
            $awalBulan = now()->startOfMonth();
            $bulan = $awalBulan->format('Y-m');
        }

        $akhirBulan = $awalBulan->copy()->endOfMonth();

        $pegawaiId = auth()->user()->pegawai_id;

        abort_unless(
            $pegawaiId,
            403,
            'Akun belum terhubung dengan data pegawai.'
        );

        $pegawaiList = Pegawai::where('id', $pegawaiId)->get();

        $kegiatanList = Kegiatan::with('pegawai')
            ->whereBetween('tanggal', [
                $awalBulan->toDateString(),
                $akhirBulan->toDateString()
            ])
            ->whereHas('pegawai', function ($query) use ($pegawaiId) {
                $query->where('pegawai.id', $pegawaiId);
            })
            ->orderBy('tanggal')
            ->orderBy('shift')
            ->get();

        $kegiatanPerTanggal = $kegiatanList->groupBy(function ($kegiatan) {
            return Carbon::parse($kegiatan->tanggal)->format('Y-m-d')
                . '|' . $kegiatan->shift;
        });

        $jumlahHari = $awalBulan->daysInMonth;

        return view('pegawai.jadwal-pegawai', compact(
            'bulan',
            'awalBulan',
            'akhirBulan',
            'pegawaiList',
            'kegiatanPerTanggal',
            'jumlahHari'
        ));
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
            'pegawai_ids.*' => 'required|integer|distinct|exists:pegawai,id',
        ]);

        $jamMulai = (int) substr($data['jam'], 0, 2);
        $data['shift'] = $jamMulai < 12 ? 'Pagi' : 'Siang';

        $pegawaiIds = $data['pegawai_ids'];
        unset($data['pegawai_ids']);

        // Abaikan kegiatan yang sedang diedit agar tidak dianggap bentrok dengan dirinya sendiri.
        if ($data['status'] !== 'dibatalkan') {
            $namaBentrok = $this->namaPegawaiBentrok(
                $data['tanggal'],
                $data['shift'],
                $pegawaiIds,
                $kegiatan->id
            );

            if ($namaBentrok->isNotEmpty()) {
                return back()->withErrors([
                    'pegawai_ids' => 'Pegawai berikut sudah memiliki kegiatan lain pada tanggal dan shift tersebut: '
                        . $namaBentrok->join(', ')
                        . '. Pilih pegawai lain atau gunakan shift yang berbeda.'
                ])->withInput();
            }
        }

        DB::transaction(function () use ($kegiatan, $data, $pegawaiIds) {
            $kegiatan->update($data);
            $kegiatan->pegawai()->sync($pegawaiIds);

            if ($kegiatan->jenis_keperluan === 'surat_tugas' && $kegiatan->status !== 'dibatalkan') {
                $this->simpanDetailSuratOtomatis($kegiatan->fresh());
            }
        });

        if ($kegiatan->jenis_keperluan === 'surat_tugas' && $kegiatan->status !== 'dibatalkan') {
            return redirect()
                ->route('admin.surat-tugas.preview', $kegiatan->id)
                ->with('success', 'Jadwal berhasil diperbarui dan data Surat Tugas disinkronkan. Silakan periksa pratinjau.');
        }

        return redirect()
            ->route('admin.jadwal-pegawai', [
                'bulan' => Carbon::parse($kegiatan->tanggal)->format('Y-m')
            ])
            ->with('success', 'Jadwal kegiatan berhasil diperbarui.');
    }

    /**
     * Mengembalikan nama pegawai yang sudah terdaftar pada kegiatan lain
     * dengan tanggal dan shift yang sama. Kegiatan dibatalkan tidak dihitung.
     */
    private function namaPegawaiBentrok(string $tanggal, string $shift, array $pegawaiIds, ?int $kecualiKegiatanId = null)
    {
        $kegiatanBentrok = Kegiatan::query()
            ->whereDate('tanggal', $tanggal)
            ->where('shift', $shift)
            ->where('status', '!=', 'dibatalkan')
            ->when($kecualiKegiatanId, function ($query) use ($kecualiKegiatanId) {
                $query->where('id', '!=', $kecualiKegiatanId);
            })
            ->whereHas('pegawai', function ($query) use ($pegawaiIds) {
                $query->whereIn('pegawai.id', $pegawaiIds);
            })
            ->with(['pegawai' => function ($query) use ($pegawaiIds) {
                $query->whereIn('pegawai.id', $pegawaiIds);
            }])
            ->get();

        return $kegiatanBentrok
            ->flatMap(function ($kegiatan) {
                return $kegiatan->pegawai->pluck('nama');
            })
            ->unique()
            ->values();
    }

    // ==========================================
    // HAPUS JADWAL
    // ==========================================

    public function destroy(Kegiatan $kegiatan)
{
    $bulan = Carbon::parse($kegiatan->tanggal)->format('Y-m');

    DB::transaction(function () use ($kegiatan) {

        DB::table('surat_tugas_details')
            ->where('kegiatan_id', $kegiatan->id)
            ->delete();

        $kegiatan->pegawai()->detach();

        $kegiatan->delete();
    });

    return redirect()
        ->route('admin.jadwal-pegawai', ['bulan' => $bulan])
        ->with('success', 'Jadwal kegiatan dan dokumen terkait berhasil dihapus.');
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

        // Gunakan detail surat yang sama untuk halaman preview dan seluruh jalur PDF.
        // Dengan demikian nomor, dasar, dan tanggal surat tidak berbeda antarhalaman.
        $surat = DB::table('surat_tugas_details')
            ->where('kegiatan_id', $kegiatan->id)
            ->first();

        return [
            'kegiatan' => $kegiatan,
            'surat' => $surat,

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

        $idKegiatan = DB::table('kegiatan_pegawai')
            ->where('pegawai_id', $pegawaiId)
            ->select('kegiatan_id');

        $querySemua = Kegiatan::query()
            ->whereIn('id', $idKegiatan);

        $jenis = $request->input('jenis_surat')
            ?: $request->input('jenis', 'semua');

        if (!(clone $querySemua)->exists()) {
            return back()->with(
                'error',
                'Pegawai ini belum memiliki jadwal kegiatan yang terhubung.'
            );
        }

        $query = Kegiatan::with('pegawai')
            ->whereIn('id', $idKegiatan);

        $this->filterJenis($query, $jenis);

        if (!(clone $query)->exists()) {
            return back()->with(
                'error',
                'Tidak ada jadwal dengan jenis surat yang dipilih.'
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
                'Ekstensi PHP ZIP belum aktif.'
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