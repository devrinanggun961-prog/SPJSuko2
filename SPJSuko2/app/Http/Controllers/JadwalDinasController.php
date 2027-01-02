<?php

namespace App\Http\Controllers;

use App\Models\Kegiatan;
use App\Models\Pegawai;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Schema;
use Illuminate\Validation\ValidationException;
use Carbon\Carbon;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Support\Str;
use PhpOffice\PhpSpreadsheet\Spreadsheet;
use PhpOffice\PhpSpreadsheet\Cell\DataType;
use PhpOffice\PhpSpreadsheet\Cell\Coordinate;
use PhpOffice\PhpSpreadsheet\Worksheet\Worksheet;
use PhpOffice\PhpSpreadsheet\Worksheet\PageSetup;
use PhpOffice\PhpSpreadsheet\Style\Alignment;
use PhpOffice\PhpSpreadsheet\Style\Border;
use PhpOffice\PhpSpreadsheet\Style\Fill;
use PhpOffice\PhpSpreadsheet\Writer\Xlsx;

class JadwalDinasController extends Controller
{
    // ==========================================
    // TAMPILAN JADWAL ADMIN
    // ==========================================

    public function index(Request $request)
    {
        // Gunakan route halaman kalender yang sudah ada. Permintaan ekspor
        // diproses sebelum membuat tampilan, sehingga tidak perlu route baru.
        if ($request->query('export') === 'excel') {
            return $this->unduhExcel($request);
        }

        $bulanBerjalan = now('Asia/Jakarta')->format('Y-m');
        $bulan = $request->query('bulan', $bulanBerjalan);

        try {
            $awalBulan = Carbon::createFromFormat('!Y-m', $bulan, 'Asia/Jakarta');
        } catch (\Exception $e) {
            $awalBulan = Carbon::createFromFormat('!Y-m', $bulanBerjalan, 'Asia/Jakarta');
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

        $tanggalMerah = self::tanggalMerahJadwal();

        return view('admin.jadwal-pegawai', compact(
            'pegawaiList',
            'kegiatanList',
            'kegiatanPerTanggal',
            'awalBulan',
            'jumlahHari',
            'bulan',
            'bulanBerjalan',
            'bulanSebelumnya',
            'bulanBerikutnya',
            'tanggalMerah'
        ));
    }

    // ==========================================
    // UNDUH JADWAL DALAM FORMAT EXCEL (.XLSX)
    // ==========================================

    // Sumber bersama kalender admin, portal pegawai, dan ekspor Excel.
    // Hari Minggu dihitung dari tanggal kalender, bukan dari daftar ini.
    // 2026: SKB No. 1497/2025, 2/2025, dan 5/2025.
    // https://www.setneg.go.id/baca/index/inilah_skb_3_menteri_libur_nasional_dan_cuti_bersama_2026
    // 2027: SKB No. 1205/2026, 3/2026, dan 2/2026 (15 September 2026).
    // https://setneg.go.id/baca/index/inilah_skb_3_menteri_libur_nasional_dan_cuti_bersama_2027
    // Tanggal untuk tahun berikutnya perlu ditambahkan setelah SKB resmi terbit.
    public static function tanggalMerahJadwal(): array
    {
        return [
            // Hari libur nasional dan cuti bersama 2026.
            '2026-01-01' => 'Tahun Baru Masehi',
            '2026-01-16' => 'Isra Mikraj Nabi Muhammad SAW',
            '2026-02-16' => 'Cuti Bersama Tahun Baru Imlek',
            '2026-02-17' => 'Tahun Baru Imlek',
            '2026-03-18' => 'Cuti Bersama Hari Suci Nyepi',
            '2026-03-19' => 'Hari Suci Nyepi',
            '2026-03-20' => 'Cuti Bersama Idulfitri',
            '2026-03-21' => 'Hari Raya Idulfitri',
            '2026-03-22' => 'Hari Raya Idulfitri',
            '2026-03-23' => 'Cuti Bersama Idulfitri',
            '2026-03-24' => 'Cuti Bersama Idulfitri',
            '2026-04-03' => 'Wafat Yesus Kristus',
            '2026-04-05' => 'Paskah',
            '2026-05-01' => 'Hari Buruh Internasional',
            '2026-05-14' => 'Kenaikan Yesus Kristus',
            '2026-05-15' => 'Cuti Bersama Kenaikan Yesus Kristus',
            '2026-05-27' => 'Hari Raya Iduladha',
            '2026-05-28' => 'Cuti Bersama Iduladha',
            '2026-05-31' => 'Hari Raya Waisak',
            '2026-06-01' => 'Hari Lahir Pancasila',
            '2026-06-16' => 'Tahun Baru Islam',
            '2026-08-17' => 'Hari Kemerdekaan RI',
            '2026-08-25' => 'Maulid Nabi Muhammad SAW',
            '2026-12-24' => 'Cuti Bersama Natal',
            '2026-12-25' => 'Hari Raya Natal',

            // 18 hari libur nasional dan 8 hari cuti bersama tahun 2027.
            '2027-01-01' => 'Tahun Baru Masehi',
            '2027-01-05' => 'Isra Mikraj Nabi Muhammad SAW',
            '2027-02-05' => 'Cuti Bersama Tahun Baru Imlek',
            '2027-02-06' => 'Tahun Baru Imlek',
            '2027-03-08' => 'Hari Suci Nyepi',
            '2027-03-09' => 'Cuti Bersama Idulfitri',
            '2027-03-10' => 'Hari Raya Idulfitri',
            '2027-03-11' => 'Hari Raya Idulfitri',
            '2027-03-12' => 'Cuti Bersama Idulfitri',
            '2027-03-15' => 'Cuti Bersama Idulfitri',
            '2027-03-25' => 'Cuti Bersama Wafat Yesus Kristus',
            '2027-03-26' => 'Wafat Yesus Kristus',
            '2027-03-28' => 'Paskah',
            '2027-05-01' => 'Hari Buruh Internasional',
            '2027-05-06' => 'Kenaikan Yesus Kristus',
            '2027-05-17' => 'Hari Raya Iduladha',
            '2027-05-18' => 'Cuti Bersama Iduladha',
            '2027-05-19' => 'Cuti Bersama Waisak',
            '2027-05-20' => 'Hari Raya Waisak',
            '2027-06-01' => 'Hari Lahir Pancasila',
            '2027-06-06' => 'Tahun Baru Islam',
            '2027-08-15' => 'Maulid Nabi Muhammad SAW',
            '2027-08-17' => 'Hari Kemerdekaan RI',
            '2027-12-24' => 'Cuti Bersama Natal',
            '2027-12-25' => 'Hari Raya Natal',
            '2027-12-26' => 'Isra Mikraj Nabi Muhammad SAW',
        ];
    }

    private function unduhExcel(Request $request)
    {
        abort_unless(auth('admin')->user()?->role === 'admin', 403);

        $cakupan = $request->validate([
            'cakupan' => 'required|in:bulan,tahun,pegawai',
        ])['cakupan'];

        $periode = $cakupan;
        $pegawai = null;
        if ($cakupan === 'pegawai') {
            $pilihan = $request->validate([
                'pegawai_id' => 'required|integer|exists:pegawai,id',
                'periode_pegawai' => 'required|in:bulan,tahun,semua',
            ]);
            $pegawai = Pegawai::query()->select('id', 'nama')->findOrFail($pilihan['pegawai_id']);
            $periode = $pilihan['periode_pegawai'];
        }

        $pegawaiList = $pegawai ? collect([$pegawai]) : Pegawai::orderBy('nama')->get(['id', 'nama']);
        $bulanList = [];
        $namaPeriode = 'semua-periode';
        $awal = null;
        $akhir = null;

        if ($periode === 'bulan') {
            $bulan = $request->validate([
                'bulan_export' => ['required', 'date_format:Y-m', 'regex:/^[1-9][0-9]{3}-(0[1-9]|1[0-2])$/D'],
            ])['bulan_export'];
            $awal = Carbon::createFromFormat('!Y-m', $bulan, 'Asia/Jakarta')->startOfMonth();
            $akhir = $awal->copy()->endOfMonth();
            $bulanList[] = $awal->format('Y-m');
            $namaPeriode = $awal->format('Y-m');
        } elseif ($periode === 'tahun') {
            $tahun = (int) $request->validate([
                'tahun_export' => 'required|integer|between:1900,9999',
            ])['tahun_export'];
            $awal = Carbon::create($tahun, 1, 1, 0, 0, 0, 'Asia/Jakarta');
            $akhir = $awal->copy()->endOfYear();
            for ($bulanKe = 1; $bulanKe <= 12; $bulanKe++) {
                $bulanList[] = $awal->copy()->month($bulanKe)->format('Y-m');
            }
            $namaPeriode = (string) $tahun;
        }

        // Gunakan penugasan dan status yang sama dengan kalender web.
        $query = DB::table('kegiatan_pegawai as kp')
            ->join('kegiatans as k', 'k.id', '=', 'kp.kegiatan_id')
            ->where(function ($q) {
                $q->whereNull('k.status')->orWhere('k.status', '!=', 'dibatalkan');
            })
            ->select('kp.pegawai_id', 'k.id', 'k.tanggal', 'k.shift', 'k.jam',
                'k.nama_kegiatan', 'k.lokasi', 'k.keterangan')
            ->orderBy('k.tanggal')->orderBy('k.jam')->orderBy('k.id');

        if ($awal && $akhir) {
            $query->whereBetween('k.tanggal', [$awal->toDateString(), $akhir->toDateString()]);
        }
        if ($pegawai) {
            $query->where('kp.pegawai_id', $pegawai->id);
        }

        $jadwal = [];
        foreach ($query->cursor() as $kegiatan) {
            $tanggal = Carbon::parse($kegiatan->tanggal, 'Asia/Jakarta');
            $jadwal[$tanggal->format('Y-m')][$tanggal->toDateString()][$kegiatan->shift][$kegiatan->pegawai_id][] = $kegiatan;
        }

        // Semua periode satu pegawai: tampilkan bulan yang mempunyai kegiatan.
        // Jika belum ada jadwal, tetap sediakan kalender bulan berjalan.
        if ($periode === 'semua') {
            $bulanList = array_keys($jadwal);
            sort($bulanList, SORT_STRING);
            if (!$bulanList) {
                $bulanList[] = now('Asia/Jakarta')->format('Y-m');
            }
        }

        $buku = new Spreadsheet();
        $buku->getDefaultStyle()->getFont()->setName('Calibri')->setSize(11);
        $fileSementara = null;

        try {
            $tanggalMerah = self::tanggalMerahJadwal();
            foreach ($bulanList as $index => $bulan) {
                $sheet = $index === 0 ? $buku->getActiveSheet() : $buku->createSheet();
                $this->buatSheetKalender(
                    $sheet,
                    Carbon::createFromFormat('!Y-m', $bulan, 'Asia/Jakarta'),
                    $pegawaiList,
                    $jadwal[$bulan] ?? [],
                    $tanggalMerah
                );
            }
            $buku->setActiveSheetIndex(0);

            // Selesaikan berkas dahulu. Jangan menulis arsip ZIP langsung ke
            // php://output karena sedikit keluaran PHP dapat merusak unduhan.
            $fileSementara = tempnam(sys_get_temp_dir(), 'sijoko_xlsx_');
            if ($fileSementara === false) {
                throw new \RuntimeException('Tidak dapat membuat file sementara Excel.');
            }
            $writer = new Xlsx($buku);
            $writer->setPreCalculateFormulas(false);
            $writer->save($fileSementara);
            clearstatcache(true, $fileSementara);

            // XLSX merupakan arsip ZIP dengan struktur Office Open XML.
            $zip = new \ZipArchive();
            if ($zip->open($fileSementara, \ZipArchive::CHECKCONS) !== true) {
                throw new \RuntimeException('File Excel yang dihasilkan bukan arsip ZIP valid.');
            }
            try {
                foreach (['[Content_Types].xml', '_rels/.rels', 'xl/workbook.xml', 'xl/worksheets/sheet1.xml'] as $bagian) {
                    if ($zip->locateName($bagian) === false) {
                        throw new \RuntimeException('Struktur file Excel tidak lengkap: ' . $bagian);
                    }
                }
            } finally {
                $zip->close();
            }

            // Buang hanya whitespace dari buffer jika masih ada, misalnya
            // baris kosong sebelum tag PHP. Jangan sembunyikan error PHP.
            if (ob_get_level() > 0) {
                $buffer = ob_get_contents();
                $statusBuffer = ob_get_status();
                if (is_string($buffer) && $buffer !== '' && trim($buffer) === ''
                    && (($statusBuffer['flags'] ?? 0) & PHP_OUTPUT_HANDLER_CLEANABLE)) {
                    ob_clean();
                }
            }

            $namaPegawai = $pegawai ? (Str::slug($pegawai->nama) ?: (string) $pegawai->id) . '_' : '';
            $namaFile = 'Jadwal Pegawai_' . $namaPegawai . $namaPeriode . '.xlsx';

            return response()->download($fileSementara, $namaFile, [
                'Content-Type' => 'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet',
                'Cache-Control' => 'private, no-store',
                'X-Content-Type-Options' => 'nosniff',
            ])->setPrivate()->deleteFileAfterSend(true);
        } catch (\Throwable $e) {
            if (is_string($fileSementara) && is_file($fileSementara)) {
                @unlink($fileSementara);
            }
            report($e);
            return redirect()->route('admin.jadwal-pegawai', [
                'bulan' => $bulanList[0] ?? now('Asia/Jakarta')->format('Y-m'),
            ])->withErrors(['excel' => 'Gagal membuat file Excel. Periksa kembali log Laravel.']);
        } finally {
            $buku->disconnectWorksheets();
        }
    }

    private function buatSheetKalender(Worksheet $sheet, Carbon $awalBulan, $pegawaiList, array $jadwal, array $tanggalMerah): void
    {
        $namaBulan = [1 => 'Januari', 'Februari', 'Maret', 'April', 'Mei', 'Juni',
            'Juli', 'Agustus', 'September', 'Oktober', 'November', 'Desember'];
        $namaHari = ['Minggu', 'Senin', 'Selasa', 'Rabu', 'Kamis', 'Jumat', 'Sabtu'];
        $judul = $namaBulan[$awalBulan->month] . ' ' . $awalBulan->year;
        $sheet->setTitle($judul);
        $sheet->setShowGridlines(false);
        $jumlahHari = $awalBulan->daysInMonth;
        $kolomAkhir = Coordinate::stringFromColumnIndex(2 + $jumlahHari * 2);
        $barisAwal = 7;
        $barisAkhir = max($barisAwal, $barisAwal + $pegawaiList->count() - 1);

        // Judul resmi dan tahun otomatis mengikuti bulan yang diekspor.
        $sheet->mergeCells('A1:O1');
        $sheet->setCellValue('A1', 'JADWAL KEGIATAN  UPTD PUSKESMAS SUKOHARJO 2');
        $sheet->getStyle('A1')->getFont()->setBold(true)->setSize(16)->getColor()->setRGB('123B64');
        $sheet->getRowDimension(1)->setRowHeight(28);

        $sheet->mergeCells('A2:O2');
        $sheet->setCellValue('A2', 'TAHUN ' . $awalBulan->year);
        $sheet->getStyle('A2')->getFont()->setBold(true)->setSize(14)->getColor()->setRGB('123B64');
        $sheet->getRowDimension(2)->setRowHeight(23);

        // Pertahankan penanda bulan supaya tiap sheet dan hasil cetak jelas.
        $sheet->mergeCells('A3:B3');
        $sheet->setCellValue('A3', strtoupper($namaBulan[$awalBulan->month]));
        $sheet->getStyle('A3')->getFont()->setBold(true)->setSize(11)->getColor()->setRGB('123B64');
        $sheet->getRowDimension(3)->setRowHeight(23);
        $sheet->getStyle('A1:' . $kolomAkhir . $barisAkhir)->getAlignment()->setVertical(Alignment::VERTICAL_CENTER);

        // Tiga baris header: nama hari, tanggal, lalu Pagi dan Siang.
        $sheet->mergeCells('A4:A6');
        $sheet->mergeCells('B4:B6');
        $sheet->setCellValue('A4', 'No.');
        $sheet->setCellValue('B4', 'Nama Pegawai');
        $sheet->getStyle('A4:' . $kolomAkhir . '6')->applyFromArray([
            'font' => ['bold' => true, 'color' => ['rgb' => '123B64']],
            'fill' => ['fillType' => Fill::FILL_SOLID, 'startColor' => ['rgb' => 'E9F0F6']],
            'alignment' => ['horizontal' => Alignment::HORIZONTAL_CENTER, 'vertical' => Alignment::VERTICAL_CENTER],
        ]);
        $sheet->getRowDimension(4)->setRowHeight(23);
        $sheet->getRowDimension(5)->setRowHeight(28);
        $sheet->getRowDimension(6)->setRowHeight(21);
        $sheet->getColumnDimension('A')->setWidth(6);
        $lebarNama = 35;
        foreach ($pegawaiList as $pegawai) {
            $lebarNama = max($lebarNama, mb_strlen($pegawai->nama) + 5);
        }
        $sheet->getColumnDimension('B')->setWidth($lebarNama);
        $sheet->getStyle('A7:' . $kolomAkhir . $barisAkhir)->getFill()->setFillType(Fill::FILL_SOLID)->getStartColor()->setRGB('FFFFFF');
        $sheet->getStyle('B7:B' . $barisAkhir)->applyFromArray([
            'font' => ['bold' => true, 'color' => ['rgb' => '123B64']],
            'fill' => ['fillType' => Fill::FILL_SOLID, 'startColor' => ['rgb' => 'F8FAFC']],
            'alignment' => ['horizontal' => Alignment::HORIZONTAL_LEFT, 'indent' => 1],
        ]);

        $barisPegawai = [];
        foreach ($pegawaiList->values() as $index => $pegawai) {
            $baris = $barisAwal + $index;
            $barisPegawai[$pegawai->id] = $baris;
            $sheet->setCellValue('A' . $baris, $index + 1);
            $sheet->setCellValueExplicit('B' . $baris, $pegawai->nama, DataType::TYPE_STRING);
            $sheet->getRowDimension($baris)->setRowHeight(24);
        }
        $sheet->getStyle('A7:A' . $barisAkhir)->getAlignment()->setHorizontal(Alignment::HORIZONTAL_CENTER);

        for ($hari = 1; $hari <= $jumlahHari; $hari++) {
            $tanggal = $awalBulan->copy()->day($hari);
            $key = $tanggal->toDateString();
            $libur = $tanggalMerah[$key] ?? ($tanggal->dayOfWeek === 0 ? 'Minggu' : null);
            $pagi = Coordinate::stringFromColumnIndex($hari * 2 + 1);
            $siang = Coordinate::stringFromColumnIndex($hari * 2 + 2);
            $sheet->getColumnDimension($pagi)->setWidth(6.5);
            $sheet->getColumnDimension($siang)->setWidth(6.5);
            $sheet->mergeCells($pagi . '4:' . $siang . '4');
            $sheet->mergeCells($pagi . '5:' . $siang . '5');
            $sheet->setCellValue($pagi . '4', $namaHari[$tanggal->dayOfWeek]);
            $sheet->setCellValue($pagi . '5', $libur ? $hari . "\n" . $libur : $hari);
            $sheet->getStyle($pagi . '5')->getAlignment()->setWrapText(true);
            $sheet->setCellValue($pagi . '6', 'Pagi');
            $sheet->setCellValue($siang . '6', 'Siang');

            if ($libur !== null) {
                $sheet->getStyle($pagi . '4:' . $siang . '5')->getFill()->setFillType(Fill::FILL_SOLID)->getStartColor()->setRGB('DC2626');
                $sheet->getStyle($pagi . '6:' . $siang . $barisAkhir)->getFill()->setFillType(Fill::FILL_SOLID)->getStartColor()->setRGB('EF4444');
                $sheet->getStyle($pagi . '4:' . $siang . '6')->getFont()->getColor()->setRGB('FFFFFF');
                if (mb_strlen($libur) > 10) {
                    $sheet->getStyle($pagi . '5')->getFont()->setSize(9);
                    $tinggi = 15 + 12 * (int) ceil(mb_strlen($libur) / 15);
                    $sheet->getRowDimension(5)->setRowHeight(max($sheet->getRowDimension(5)->getRowHeight(), $tinggi));
                }
            }

            // Jadwal aktif selalu hijau, termasuk jika terjadi pada hari libur.
            foreach (['Pagi' => $pagi, 'Siang' => $siang] as $shift => $kolom) {
                foreach ($jadwal[$key][$shift] ?? [] as $pegawaiId => $kegiatanList) {
                    if (!isset($barisPegawai[$pegawaiId])) {
                        continue;
                    }
                    $sel = $kolom . $barisPegawai[$pegawaiId];
                    $sheet->getStyle($sel)->getFill()->setFillType(Fill::FILL_SOLID)->getStartColor()->setRGB('22C55E');

                    // Sel tetap kosong seperti kalender. Rincian disimpan
                    // sebagai catatan Excel agar bisa dilihat saat dibutuhkan.
                    $rincian = [];
                    foreach ($kegiatanList as $kegiatan) {
                        $rincian[] = $kegiatan->nama_kegiatan
                            . ($kegiatan->jam ? "\nJam: " . substr((string) $kegiatan->jam, 0, 5) : '')
                            . ($kegiatan->lokasi ? "\nLokasi: " . $kegiatan->lokasi : '')
                            . ($kegiatan->keterangan ? "\nNomor surat: " . $kegiatan->keterangan : '');
                    }
                    $catatan = $sheet->getComment($sel);
                    $catatan->setAuthor('SI-JOKO 2')->setWidth('300pt')->setHeight('160pt');
                    $catatan->getText()->createText(implode("\n\n", $rincian));
                }
            }
        }

        if ($pegawaiList->isEmpty()) {
            $sheet->mergeCells('A7:' . $kolomAkhir . '7');
            $sheet->setCellValue('A7', 'Belum ada data pegawai.');
        }
        $sheet->getStyle('A4:' . $kolomAkhir . $barisAkhir)->getBorders()->getAllBorders()
            ->setBorderStyle(Border::BORDER_THIN)->getColor()->setRGB('E0E6ED');
        // Letakkan keterangan warna di bawah baris pegawai terakhir.
        $barisLegenda = $barisAkhir + 2;
        $sheet->getRowDimension($barisAkhir + 1)->setRowHeight(10);
        $sheet->getRowDimension($barisLegenda)->setRowHeight(20);
        $sheet->mergeCells('B' . $barisLegenda . ':F' . $barisLegenda);
        $sheet->setCellValue('B' . $barisLegenda, 'Hari Minggu / libur / cuti bersama');
        $sheet->mergeCells('H' . $barisLegenda . ':L' . $barisLegenda);
        $sheet->setCellValue('H' . $barisLegenda, 'Tidak ada dinas luar');
        $sheet->mergeCells('N' . $barisLegenda . ':U' . $barisLegenda);
        $sheet->setCellValue('N' . $barisLegenda, 'Ada dinas luar / kegiatan luar');
        foreach (['A' => 'EF4444', 'G' => 'FFFFFF', 'M' => '22C55E'] as $kolom => $warna) {
            $sel = $kolom . $barisLegenda;
            $sheet->getStyle($sel)->getFill()->setFillType(Fill::FILL_SOLID)->getStartColor()->setRGB($warna);
            $sheet->getStyle($sel)->getBorders()->getOutline()->setBorderStyle(Border::BORDER_THIN)->getColor()->setRGB('D1D5DB');
        }
        $sheet->getStyle('A' . $barisLegenda . ':U' . $barisLegenda)->getFont()->setSize(10);
        $sheet->getStyle('A' . $barisLegenda . ':U' . $barisLegenda)->getAlignment()->setVertical(Alignment::VERTICAL_CENTER);

        $sheet->freezePane('C7');
        $sheet->setSelectedCell('C7');
        $sheet->getPageSetup()->setOrientation(PageSetup::ORIENTATION_LANDSCAPE);
        $sheet->getPageSetup()->setPrintArea('A1:' . $kolomAkhir . $barisLegenda);
        $sheet->getPageSetup()->setRowsToRepeatAtTopByStartAndEnd(4, 6);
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
    // GET daftar agenda tanpa memuat ulang form jadwal.
    if ($request->query('aksi') === 'agenda_tahunan') {
        return $this->agendaTahunan($request, false);
    }

    $pegawaiList = Pegawai::orderBy('nama')->get();

    $tanggal = $request->query(
        'tanggal',
        now()->toDateString()
    );

    $shift = $request->query('shift', 'Pagi');

    $pegawaiId = $request->query('pegawai_id');

    $dasarSurat = self::dasarSuratDefault();
    $detailSurat = null;
    $agendaAwalForm = $this->agendaUntukForm(old('tanggal', $tanggal));

    return view('admin.jadwal-form', compact(
        'pegawaiList',
        'tanggal',
        'shift',
        'pegawaiId',
        'dasarSurat',
        'detailSurat',
        'agendaAwalForm'
    ));
}

    public function store(Request $request)
    {
        // Aksi pengaturan saja: tidak membuat jadwal atau nomor surat baru.
        if ($request->input('aksi') === 'simpan_agenda_tahunan') {
            return $this->agendaTahunan($request, true);
        }
        if ($request->input('aksi') === 'tetapkan_dasar') {
            return $this->tetapkanDasarSurat($request);
        }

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

        $detailDokumen = $this->validasiDetailDokumen($request);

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

        DB::transaction(function () use (&$kegiatan, $data, $pegawaiIds, $detailDokumen) {
            $kegiatan = Kegiatan::create($data);
            $kegiatan->pegawai()->sync($pegawaiIds);

            // Detail Surat Tugas menjadi sumber nomor untuk ketiga dokumen.
            if ($kegiatan->status !== 'dibatalkan') {
                $this->simpanDetailSuratOtomatis($kegiatan, $detailDokumen);
            }
        });

        if ($kegiatan->status !== 'dibatalkan') {
            return redirect()
                ->route('admin.paket-surat.index', $kegiatan->id)
                ->with('success', 'Jadwal berhasil disimpan. Paket PDF Surat Tugas, SPPD, dan Laporan Hasil siap dibuka.');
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
    // ==========================================
    // MASTER AGENDA KEGIATAN PER TAHUN
    // ==========================================

    private static function agendaAwal2027(): array
    {
        // Daftar lama dipertahankan sebagai agenda awal tahun 2027.
        return [
            'Fasilitasi pelaksanaan First Aider Pertolongan Pertama pada Luka Psikologis (P3LP) di sekolah',
            'Pelacakan dan pengawasan minum obat untuk ODGJ berat',
            'Pelacakan, pelaporan dan pelaksanaan otopsi verbal kematian ibu dan bayi/balita',
            'Pelaksanaan Kelas Ibu Hamil',
            'Pelaksanaan Kelas Ibu Balita',
            'Skrining Kesehatan ( CKG Sekolah )',
            'Pembinaan Kesehatan Di sekolah',
            'Pembinaan kesehatan di komunitas Remaja',
            'Pelaksanaan skrining dan intervensi hasil skrining masalah Kesehatan jiwa di UKBM/Lembaga',
            'Kunjungan Lapangan Pematauan Masalah Gizi Ibu',
            'Kunjungan Lapangan Pematauan Tumbuh Kembang dan Masalah Gizi Anak',
            'Pendampingan rujukan balita stunting/gizi buruk',
            'Kunjungan Rumah Penyandang Disabilitas atau Korban Kekerasan',
            'Pendampingan bagi penyandang disabilitas atau korban kekerasan dengan pemberian edukasi kesehatan, rehabilitasi medis dasar, serta rujukan psikologis',
            'Pemantauan Lansia Risti dan Pelayanan Homecare bagi Lansia pemerlu PJP',
            'Pelayanan kesehatan reproduksi bagi calon pengantin (catin) dalam kegiatan bimbingan perkawinan',
            'Pembekalan tim pendamping dalam pembinaan pasangan baru menikah/PUS yang berencana hamil',
            'Pembinaan pasangan baru menikah / PUS yang berencana hamil',
            'Optimalisasi Layanan Pemeriksaan Kesehatan Gratis Lansia di Masyarakat',
            'Kunjungan ke dapur SPPG dalam rangka pengawasan standar gizi dan makanan pada program Makan Bergizi Gratis (MBG)',
            'Pelaksanaan Imunisasi Rutin Lengkap',
            'Pelaksanaan Imunisasi KEJAR',
            'Sosialisasi Imunisasi di Desa',
            'Supervisi Suportif ke Posyandu/PUSTU',
            'Pelaksanaan Bias MR dan HPV',
            'Pelaksanaan sweeping Bias MR dan HPV',
            'Pelaksanaan Bias DT-TD',
            'Pelaksanaan sweeping Bias DT-TD',
            'Penemuan kasus PD3I',
            'Skreening Imunisasi WUS (Wanita Usia Subur)',
            'Pelacakan Kasus KIPI',
            'Pelaksanaan Survei cepat komunitas (SCK)',
            'Deteksi dini dan cek kesehatan gratis pemantauan penyakit tidak menular',
            'Pemantauan pada penderita  Diabetes Melitus yang mangkir berobat',
            'Kunjungan Paliatif care Untuk Penderita Kanker',
            'Follow Up klien UBM yang berhenti merokok',
            'Konsultasi dan Penanganan darah tinggi (KOPHI DARAT) sebagai tindak lanjut penemuan Hipertensi dengan CKG',
            'Inspeksi Kesling pada Tempat dan Fasilitas Umum (TFU)',
            'Inspeksi Kesling pada Tempat Pengelolaan Pangan (TPP)',
            'Inspeksi Kesling pada Sanitasi Air Minum (SAM)',
            'Desa Sehat Iklim',
            'Kegiatan kunjungan rumah untuk penemuan kasus kontak erat/ serumah',
            'Penjaringan suspek TBC',
            'Kunjungan langsung pada pasien TBC dan kasus ILTB yang menerima OAT atau TPT',
            'Care seeking pneumonia',
            'Pemberian Obat Pencegahan Massal (POPM) Kecacingan',
            'Kunjungan rumah penderita diare untuk memantau kepatuhan minum oralit dan zinc',
            'Kunjungan rumah bagi ODHIV untuk memantau kepatuhan minum obat',
            'Penemuan Kasus Aktif Kusta melalui kegiatan ICV/RVS/Pusling/Pemeriksaan Anak Sekolah',
            'Pemberian Kemoprofilaksis',
            'Pemantauan Sarang Nyamuk (PSN) 3 M Plus dengan Pemantauan jentik berkala',
            'Surveilans migrasi malaria',
            'Survei darah massal malaria',
            'Surveilans Kualitas Air Minum Rumah Tangga (KAMRT)',
            'Surveilans Kualitas Udara Dalam Ruang (SKUDR)',
            'Verifikasi Sinyal/ Rumor KLB/ Wabah/ PIE/ Kejadian Tidak Lazim (Belum Teridentifikasi Jenis Penyakitnya/ Penyakit Misterius), PD3I',
            'Penyelidikan Epidemiologi atau investigasi kasus termasuk pelacakan kontak penyakit berpokensi kaliB/ wabah/ PIE/ kejadian tidak lazim (belum teridentifikasi jenis penyakitnya/ penyakit misterius), PD3I',
            'Pemeriksaan Faktor Risiko Lingkungan Pada Lokasi KLB',
            'Makanan Tambahan Ibu hamil Kekurangan Energi',
            'Makanan Tambahan Balita Gizi Kurang',
            'Makanan Tambahan Balita BB Kurang',
            'Makanan Tambahan Balita Tidak Naik',
            'Pendampingan dan Evaluasi Peningkatan Kualitas Penyelenggaraan PMT Lokal Pemulihan',
            'Pendampingan pelaksanaan ILP di Pustu, PKD dan Posyandu',
            'Kunjungan Rumah Kader Posyandu',
            'Tindak lanjut kunjungan rumah di Unit Pelayanan Kesehatan Desa/Kelurahan (UPKD/K)',
            'Partisipasi dalam Musrenbangdes petugas UPKD/K',
            'Intervensi Pemberdayaan Masyarakat Berdasarkan siklus hidup di pustu dan unit pelayanan kesehatan Desa',
            'Lokakarya Mini Lintas Klaster',
            'Lokakarya Mini Lintas Sektor',
            'Pendampingan Petugas Puskesmas Dalam pembinaan Pos Upaya Kesehatan Kerja Pos UKK dan Upaya Kesehatan Pada Tatanan Tempat Kerja',
            'Pemberian Insentif UKM bagi Pegawai Puskesmas',
        ];
    }

    private static function pathAgenda(int $tahun): string
    {
        return storage_path('app/private/pengaturan/agenda-kegiatan/' . $tahun . '.json');
    }

    private static function bacaAgenda(int $tahun): array
    {
        $path = self::pathAgenda($tahun);
        if (!File::exists($path)) {
            // Tahun baru tidak otomatis memakai agenda tahun lalu.
            return $tahun === 2027 ? self::agendaAwal2027() : [];
        }

        $daftar = json_decode(File::get($path), true, 512, JSON_THROW_ON_ERROR);
        if (!is_array($daftar) || !array_is_list($daftar) || count($daftar) > 500) {
            throw new \RuntimeException('Format pengaturan agenda tidak valid.');
        }
        foreach ($daftar as $nama) {
            if (!is_string($nama) || trim($nama) === '' || mb_strlen($nama) > 255) {
                throw new \RuntimeException('Nama kegiatan pada pengaturan agenda tidak valid.');
            }
        }
        return $daftar;
    }

    private static function paketAgenda(int $tahun, array $daftar): array
    {
        return [
            'success' => true,
            'tahun' => $tahun,
            'agenda' => $daftar,
            'revision' => hash('sha256', json_encode($daftar, JSON_UNESCAPED_UNICODE | JSON_THROW_ON_ERROR)),
        ];
    }

    private function agendaUntukForm($tanggal): array
    {
        $tahun = is_string($tanggal) && preg_match('/^(\d{4})-/', $tanggal, $m)
            ? (int) $m[1] : (int) now('Asia/Jakarta')->format('Y');
        if ($tahun < 2000 || $tahun > 2100) {
            $tahun = (int) now('Asia/Jakarta')->format('Y');
        }
        try {
            return self::paketAgenda($tahun, self::bacaAgenda($tahun));
        } catch (\Throwable $e) {
            report($e);
            // Form jadwal tetap bisa digunakan melalui pilihan Lainnya.
            return ['success' => false, 'tahun' => $tahun, 'agenda' => [], 'revision' => ''];
        }
    }

    private function agendaTahunan(Request $request, bool $simpan)
    {
        abort_unless(auth('admin')->user()?->role === 'admin', 403);

        $aturan = ['tahun' => 'required|integer|min:2000|max:2100'];
        if ($simpan) {
            $aturan += [
                'agenda' => 'present|array|max:500',
                'agenda.*' => 'required|string|max:255',
                'revision' => 'required|string|regex:/^[a-f0-9]{64}$/',
            ];
        }
        $data = $request->validate($aturan, [
            'tahun.*' => 'Tahun harus antara 2000 dan 2100.',
            'agenda.max' => 'Maksimal 500 kegiatan dalam satu tahun.',
            'agenda.*.required' => 'Isi nama semua kegiatan atau hapus baris yang kosong.',
            'agenda.*.max' => 'Nama kegiatan maksimal 255 karakter.',
        ]);
        $tahun = (int) $data['tahun'];

        try {
            if (!$simpan) {
                return response()->json(self::paketAgenda($tahun, self::bacaAgenda($tahun)))
                    ->header('Cache-Control', 'private, no-store');
            }

            $daftar = [];
            $unik = [];
            foreach ($data['agenda'] as $nama) {
                $nama = trim($nama);
                $key = mb_strtolower(preg_replace('/\s+/u', ' ', $nama) ?? $nama, 'UTF-8');
                if ($key === '' || in_array($key, ['lainnya', '__lainnya__'], true)) {
                    throw ValidationException::withMessages(['agenda' => 'Nama kegiatan tidak boleh kosong atau Lainnya.']);
                }
                if (isset($unik[$key])) {
                    throw ValidationException::withMessages(['agenda' => 'Nama kegiatan tidak boleh sama dalam satu tahun.']);
                }
                $unik[$key] = true;
                $daftar[] = $nama;
            }

            $path = self::pathAgenda($tahun);
            File::ensureDirectoryExists(dirname($path));
            // Kunci per tahun dan revision mencegah perubahan tab lain tertimpa.
            $lock = fopen($path . '.lock', 'c');
            if ($lock === false) {
                throw new \RuntimeException('Tidak dapat membuka pengunci agenda.');
            }
            try {
                if (!flock($lock, LOCK_EX)) {
                    throw new \RuntimeException('Tidak dapat mengunci agenda.');
                }
                $lama = self::paketAgenda($tahun, self::bacaAgenda($tahun));
                if (!hash_equals($lama['revision'], $data['revision'])) {
                    return response()->json([
                        'success' => false,
                        'message' => 'Agenda sudah diubah oleh admin lain. Muat ulang daftar sebelum menyimpan.',
                    ], 409);
                }

                // Penyimpanan privat, terpisah dari tabel kegiatan/arsip surat.
                File::replace($path, json_encode($daftar, JSON_UNESCAPED_UNICODE | JSON_PRETTY_PRINT | JSON_THROW_ON_ERROR));
                $tersimpan = self::bacaAgenda($tahun);
                if ($tersimpan !== $daftar) {
                    throw new \RuntimeException('Agenda belum tersimpan sepenuhnya.');
                }
                return response()->json(self::paketAgenda($tahun, $tersimpan) + [
                    'message' => 'Agenda tahun ' . $tahun . ' berhasil disimpan.',
                ]);
            } finally {
                flock($lock, LOCK_UN);
                fclose($lock);
            }
        } catch (ValidationException $e) {
            throw $e;
        } catch (\Throwable $e) {
            report($e);
            return response()->json([
                'success' => false,
                'message' => 'Agenda belum dapat dibaca atau disimpan. Periksa izin penyimpanan aplikasi.',
            ], 500);
        }
    }

    private static function dasarSuratAwal(): array
    {
        // Teks cadangan untuk surat lama yang belum memiliki data dasar.
        return [
            'A' => 'Peraturan Menteri Keuangan Nomor 119 Tahun 2023 tanggal 10 November 2023 tentang Perubahan atas Peraturan Menteri Keuangan Nomor 113/PMK.05/2012 tentang Perjalanan Dinas Dalam Negeri Bagi Pejabat Negara, Pegawai Negeri, dan Pegawai Tidak Tetap.',
            'B' => 'Peraturan Daerah Kabupaten Wonosobo Nomor 12 Tahun 2025 tanggal 30 Desember 2025 tentang Anggaran Pendapatan dan Belanja Daerah Kabupaten Wonosobo Tahun 2026.',
            'C' => 'Peraturan Bupati Wonosobo Nomor 52 Tahun 2025 tanggal 30 Desember 2025 tentang Penjabaran Anggaran Pendapatan dan Belanja Daerah Kabupaten Wonosobo Tahun Anggaran 2026.',
        ];
    }

    private static function lokasiDasarTetap(): string
    {
        // File privat aplikasi, bukan cache dan bukan bagian dari data jadwal.
        return storage_path('app/private/pengaturan/dasar-surat.json');
    }

    private static function poinDasarLengkap(array $poin): bool
    {
        foreach (['A', 'B', 'C'] as $huruf) {
            if (!isset($poin[$huruf]) || !is_string($poin[$huruf])
                || trim($poin[$huruf]) === '' || mb_strlen(trim($poin[$huruf])) > 500) {
                return false;
            }
        }
        return true;
    }

    private static function simpanDasarTetap(array $poin): void
    {
        if (!self::poinDasarLengkap($poin)) {
            throw new \InvalidArgumentException('Dasar A, B, dan C harus terisi.');
        }
        $poin = [
            'A' => trim($poin['A']),
            'B' => trim($poin['B']),
            'C' => trim($poin['C']),
        ];
        $path = self::lokasiDasarTetap();
        File::ensureDirectoryExists(dirname($path));
        File::replace($path, json_encode($poin, JSON_UNESCAPED_UNICODE | JSON_PRETTY_PRINT | JSON_THROW_ON_ERROR));
    }

    public static function dasarSuratDefault(): array
    {
        $path = self::lokasiDasarTetap();
        if (File::exists($path)) {
            $poin = json_decode(File::get($path), true, 512, JSON_THROW_ON_ERROR);
            if (!is_array($poin) || !self::poinDasarLengkap($poin)) {
                throw new \RuntimeException('Pengaturan Dasar Surat tidak lengkap.');
            }
            return $poin;
        }

        // Instalasi pertama: ambil dasar lengkap paling baru yang sudah
        // tersimpan, agar perubahan sebelumnya tidak kembali ke teks lama.
        $poin = self::dasarSuratAwal();
        if (Schema::hasTable('surat_tugas_details')) {
            $riwayat = DB::table('surat_tugas_details')
                ->whereNotNull('dasar_surat')
                ->orderByDesc('updated_at')
                ->orderByDesc('kegiatan_id')
                ->select('dasar_surat')->cursor();
            foreach ($riwayat as $detail) {
                $calon = self::ambilPoinDasar($detail->dasar_surat);
                if (self::poinDasarLengkap($calon)) {
                    $poin = $calon;
                    break;
                }
            }
            unset($riwayat);
        }
        // Inisialisasi sekali. Setelah itu hanya tombol Tetapkan yang
        // mengubah nilai bawaan; penghapusan/edit jadwal tidak mengubahnya.
        if (!File::exists($path)) {
            self::simpanDasarTetap($poin);
        } else {
            return self::dasarSuratDefault();
        }
        return $poin;
    }

    private static function ambilPoinDasar(?string $dasar): array
    {
        $poin = [];
        if (blank($dasar)) {
            return $poin;
        }
        // Data lama berisi A-D; ambil A-C saja dan pertahankan baris lanjutan.
        $bagian = preg_split('/(?:^|\R)[ \t]*([A-D])[.)][ \t]*/u', trim($dasar), -1, PREG_SPLIT_DELIM_CAPTURE);
        if (count($bagian) > 1) {
            for ($i = 1; $i + 1 < count($bagian); $i += 2) {
                $huruf = $bagian[$i];
                $isi = trim($bagian[$i + 1]);
                if (in_array($huruf, ['A', 'B', 'C'], true) && $isi !== '') {
                    $poin[$huruf] = $isi;
                }
            }
        } else {
            $poin['A'] = trim($dasar);
        }
        return $poin;
    }

    public static function pecahDasarSurat(?string $dasar): array
    {
        // PDF dan form edit surat lama menggunakan isi surat itu sendiri.
        // Mengganti dasar bawaan tidak mengubah surat historis.
        return array_replace(self::dasarSuratAwal(), self::ambilPoinDasar($dasar));
    }

    private function tetapkanDasarSurat(Request $request)
    {
        abort_unless(auth('admin')->user()?->role === 'admin', 403);
        $data = $request->validate([
            'dasar_a' => 'required|string|max:500',
            'dasar_b' => 'required|string|max:500',
            'dasar_c' => 'required|string|max:500',
        ]);
        try {
            self::simpanDasarTetap([
                'A' => $data['dasar_a'],
                'B' => $data['dasar_b'],
                'C' => $data['dasar_c'],
            ]);
        } catch (\Throwable $e) {
            report($e);
            return response()->json([
                'success' => false,
                'message' => 'Dasar belum ditetapkan. Periksa izin penyimpanan aplikasi.',
            ], 500);
        }
        return response()->json([
            'success' => true,
            'message' => 'Dasar A, B, dan C berhasil ditetapkan untuk jadwal berikutnya.',
        ]);
    }

    private function validasiDetailDokumen(Request $request): array
    {
        if (!$request->boolean('detail_dokumen')) {
            return [];
        }

        $detail = $request->validate([
            'dasar_a' => 'required|string|max:500',
            'dasar_b' => 'required|string|max:500',
            'dasar_c' => 'required|string|max:500',
            'tanggal_surat' => 'required|date_format:Y-m-d',
            'alat_angkut_pilihan' => 'required|in:Kendaraan Dinas,Kendaraan Pribadi,Lainnya',
            'alat_angkut_lainnya' => 'required_if:alat_angkut_pilihan,Lainnya|nullable|string|max:100',
            'tanggal_kembali' => 'nullable|date_format:Y-m-d|after_or_equal:tanggal',
            'hasil_perjalanan' => 'nullable|string|max:1500',
            'detail_spd_form' => 'nullable|in:1',
            'spd_jam_kembali' => 'nullable|date_format:H:i',
            'spd_nama_pengikut' => 'nullable|string|max:100',
            'spd_tanggal_lahir' => 'nullable|date_format:Y-m-d',
            'spd_keterangan_pengikut' => 'nullable|string|max:120',
            'spd_instansi' => 'nullable|string|max:120',
            'spd_akun' => 'nullable|string|max:100',
            'spd_keterangan_lain' => 'nullable|string|max:255',
        ]);

        $dataDokumen = [
            'dasar_surat' => implode("\n", [
                'A. ' . trim($detail['dasar_a']),
                'B. ' . trim($detail['dasar_b']),
                'C. ' . trim($detail['dasar_c']),
            ]),
            'tanggal_surat' => $detail['tanggal_surat'],
            'alat_angkut' => $detail['alat_angkut_pilihan'] === 'Lainnya'
                ? trim($detail['alat_angkut_lainnya'])
                : $detail['alat_angkut_pilihan'],
            'tanggal_kembali' => $detail['tanggal_kembali'] ?? null,
            'hasil_perjalanan' => $detail['hasil_perjalanan'] ?? null,
        ];

        // Isian opsional SPD disimpan bersama detail surat yang sudah ada.
        // Form lama yang belum memiliki field ini tidak menghapus data SPD.
        if ($request->boolean('detail_spd_form')) {
            if (!Schema::hasColumn('surat_tugas_details', 'detail_spd')) {
                throw ValidationException::withMessages([
                    'detail_spd_form' => 'Kolom detail SPD belum tersedia. Jalankan php artisan migrate terlebih dahulu.',
                ]);
            }

            $dataDokumen['detail_spd'] = json_encode([
                'jam_kembali' => $detail['spd_jam_kembali'] ?? null,
                'nama_pengikut' => $detail['spd_nama_pengikut'] ?? null,
                'tanggal_lahir' => $detail['spd_tanggal_lahir'] ?? null,
                'keterangan_pengikut' => $detail['spd_keterangan_pengikut'] ?? null,
                'instansi' => $detail['spd_instansi'] ?? null,
                'akun' => $detail['spd_akun'] ?? null,
                'keterangan_lain' => $detail['spd_keterangan_lain'] ?? null,
            ], JSON_UNESCAPED_UNICODE | JSON_THROW_ON_ERROR);
        }

        return $dataDokumen;
    }

    private function simpanDetailSuratOtomatis(Kegiatan $kegiatan, array $detailDokumen = []): void
    {
        $tujuan = 'Melaksanakan kegiatan ' . $kegiatan->nama_kegiatan
            . ' pada tanggal ' . Carbon::parse($kegiatan->tanggal)->locale('id')->translatedFormat('d F Y')
            . ' pukul ' . substr((string) $kegiatan->jam, 0, 5)
            . ' di ' . $kegiatan->lokasi . '.';

        $detailLama = DB::table('surat_tugas_details')
            ->where('kegiatan_id', $kegiatan->id)
            ->first();

        $dasar = [];
        $poinDasar = filled($detailDokumen['dasar_surat'] ?? null)
            ? self::pecahDasarSurat($detailDokumen['dasar_surat'])
            : ($detailLama
                ? self::pecahDasarSurat($detailLama->dasar_surat ?? null)
                : self::dasarSuratDefault());
        foreach ($poinDasar as $huruf => $isi) {
            $dasar[] = $huruf . '. ' . $isi;
        }

        $dataSurat = [
            'nomor_surat' => $kegiatan->keterangan,
            'dasar_surat' => implode("\n", $dasar),
            'tujuan_tugas' => $tujuan,
            'tanggal_surat' => $detailLama->tanggal_surat ?? now('Asia/Jakarta')->toDateString(),
            'updated_at' => now(),
            'created_at' => $detailLama->created_at ?? now(),
        ];

        DB::table('surat_tugas_details')->updateOrInsert(
            ['kegiatan_id' => $kegiatan->id],
            array_replace($dataSurat, $detailDokumen)
        );
    }

    // ==========================================
    // TAMPILAN JADWAL PEGAWAI
    // ==========================================

    public function pegawaiIndex(Request $request)
    {
        abort_unless(auth()->user()->role === 'pegawai', 403);

        $bulanBerjalan = now('Asia/Jakarta')->format('Y-m');
        $bulan = $request->query('bulan', $bulanBerjalan);

        try {
            $awalBulan = Carbon::createFromFormat('!Y-m', $bulan, 'Asia/Jakarta');
        } catch (\Exception $e) {
            $awalBulan = Carbon::createFromFormat('!Y-m', $bulanBerjalan, 'Asia/Jakarta');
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
            'bulanBerjalan',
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

    public function edit(Kegiatan $kegiatan)
    {
        abort_unless(auth('admin')->user()?->role === 'admin', 403);

        $kegiatan->load('pegawai');
        $pegawaiList = Pegawai::orderBy('nama')->get();
        $tanggal = Carbon::parse($kegiatan->tanggal)->format('Y-m-d');
        $shift = $kegiatan->shift ?? 'Pagi';
        $pegawaiId = null;
        $pegawaiTerpilih = $kegiatan->pegawai->pluck('id')->all();

        $detailSurat = DB::table('surat_tugas_details')
            ->where('kegiatan_id', $kegiatan->id)
            ->first();
        $nomorSurat = filled($detailSurat->nomor_surat ?? null)
            ? $detailSurat->nomor_surat : $kegiatan->keterangan;
        $dasarSurat = self::pecahDasarSurat($detailSurat->dasar_surat ?? null);
        $agendaAwalForm = $this->agendaUntukForm(old('tanggal', $tanggal));

        return view('admin.jadwal-form', compact(
            'kegiatan', 'pegawaiList', 'tanggal', 'shift',
            'pegawaiId', 'pegawaiTerpilih', 'nomorSurat',
            'dasarSurat', 'detailSurat', 'agendaAwalForm'
        ));
    }

    public function update(Request $request, Kegiatan $kegiatan)
    {
        abort_unless(auth('admin')->user()?->role === 'admin', 403);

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

        $detailDokumen = $this->validasiDetailDokumen($request);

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

        DB::transaction(function () use ($kegiatan, $data, $pegawaiIds, $detailDokumen) {
            $kegiatan->update($data);
            $kegiatan->pegawai()->sync($pegawaiIds);

            if ($kegiatan->status !== 'dibatalkan') {
                $this->simpanDetailSuratOtomatis($kegiatan->fresh(), $detailDokumen);
            }
        });

        // Form edit kalender kembali ke bulan tanggal pelaksanaan yang baru.
        if ($request->boolean('kembali_ke_kalender')) {
            return redirect()
                ->route('admin.jadwal-pegawai', [
                    'bulan' => Carbon::parse($kegiatan->tanggal)->format('Y-m')
                ])
                ->with('success', 'Jadwal berhasil diperbarui. Ketiga dokumen mengikuti perubahan jadwal.');
        }

        if ($kegiatan->status !== 'dibatalkan') {
            return redirect()
                ->route('admin.paket-surat.index', $kegiatan->id)
                ->with('success', 'Jadwal berhasil diperbarui. Ketiga dokumen telah disinkronkan dengan jadwal.');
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
            ->where(function ($query) {
                $query->whereNull('status')->orWhere('status', '!=', 'dibatalkan');
            })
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
            $this->dataSurat($kegiatan),
            ['isPdf' => true]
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
                    $this->dataSurat($kegiatan),
                    ['isPdf' => true]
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