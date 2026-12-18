<?php

namespace App\Http\Controllers;

use App\Models\Kegiatan;
use App\Models\Pegawai;
use App\Models\Dokumen;
use App\Services\DokumenTemplateService;
use Illuminate\Http\Request;
use Carbon\Carbon;

class JadwalDinasController extends Controller
{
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
            ->get();

        $kegiatanPerTanggal = $kegiatanList->groupBy(function ($item) {
            return Carbon::parse($item->tanggal)->format('Y-m-d')
                . '|' . $item->shift;
        });

        $jumlahHari = $awalBulan->daysInMonth;

        $bulanSebelumnya = $awalBulan->copy()
            ->subMonth()->format('Y-m');

        $bulanBerikutnya = $awalBulan->copy()
            ->addMonth()->format('Y-m');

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

    public function store(Request $request)
{
    $data = $request->validate([
        'nama_kegiatan' => 'required|string|max:255',
        'jenis_keperluan' => 'required|in:surat_tugas,perjalanan_dinas,hasil_pyd,laporan_hasil,kegiatan',
        'tanggal' => 'required|date',
        'shift' => 'required|in:Pagi,Siang',
        'lokasi' => 'required|string|max:255',
        'maksud' => 'nullable|string',
        'keterangan' => 'nullable|string',
        'status' => 'required|in:terjadwal,belum_lengkap,lengkap,dibatalkan',
        'pegawai_ids' => 'required|array|min:1',
        'pegawai_ids.*' => 'required|exists:pegawai,id',
    ]);

    $pegawaiIds = $data['pegawai_ids'];

    unset($data['pegawai_ids']);

    // Simpan jadwal ke database
    $kegiatan = Kegiatan::create($data);

    // Simpan pegawai yang mengikuti kegiatan
    $kegiatan->pegawai()->sync($pegawaiIds);

    // Kembali ke kalender pada bulan jadwal dibuat
    $bulan = Carbon::parse($kegiatan->tanggal)->format('Y-m');

    return redirect()
        ->route('admin.jadwal-pegawai', ['bulan' => $bulan])
        ->with('success', 'Jadwal kegiatan berhasil ditambahkan.');
}

    public function update(Request $request, Kegiatan $kegiatan)
{
    $data = $request->validate([
        'nama_kegiatan' => 'required|string|max:255',
        'jenis_keperluan' => 'required|in:surat_tugas,perjalanan_dinas,hasil_pyd,laporan_hasil,kegiatan',
        'tanggal' => 'required|date',
        'shift' => 'required|in:Pagi,Siang',
        'lokasi' => 'required|string|max:255',
        'maksud' => 'nullable|string',
        'keterangan' => 'nullable|string',
        'status' => 'required|in:terjadwal,belum_lengkap,lengkap,dibatalkan',
        'pegawai_ids' => 'required|array|min:1',
        'pegawai_ids.*' => 'required|exists:pegawai,id',
    ]);

    $pegawaiIds = $data['pegawai_ids'];

    unset($data['pegawai_ids']);

    // Perbarui data jadwal
    $kegiatan->update($data);

    // Perbarui pegawai yang mengikuti kegiatan
    $kegiatan->pegawai()->sync($pegawaiIds);

    $bulan = Carbon::parse($kegiatan->tanggal)->format('Y-m');

    return redirect()
        ->route('admin.jadwal-pegawai', ['bulan' => $bulan])
        ->with('success', 'Jadwal kegiatan berhasil diperbarui.');
}

    // Menghapus jadwal
    public function destroy(Kegiatan $kegiatan)
    {
        $bulan = Carbon::parse($kegiatan->tanggal)->format('Y-m');

        $kegiatan->pegawai()->detach();
        $kegiatan->delete();

        return redirect()->route('admin.jadwal-pegawai', [
            'bulan' => $bulan
        ])->with('success', 'Jadwal berhasil dihapus.');
    }
    // Menampilkan surat tugas berdasarkan jadwal
public function suratTugas(Kegiatan $kegiatan)
{
    $kegiatan->load('pegawai');

    return view('documents.surat-tugas', [
        'kegiatan' => $kegiatan,
        'tanggalSurat' => now(),
    ]);
}
public function surat(Kegiatan $kegiatan)
{
    $kegiatan->load('pegawai');

    $logoPemkab = public_path('images/wonosobo.png');
    $logoPuskesmas = public_path('images/pkm.png');

    return view('admin.surat-tugas-preview', [
        'kegiatan' => $kegiatan,
        'logoPemkab' => file_exists($logoPemkab)
            ? 'data:image/png;base64,' . base64_encode(file_get_contents($logoPemkab))
            : null,
        'logoPuskesmas' => file_exists($logoPuskesmas)
            ? 'data:image/png;base64,' . base64_encode(file_get_contents($logoPuskesmas))
            : null,
    ]);
}

public function unduhSurat(Kegiatan $kegiatan)
{
    $kegiatan->load('pegawai');

    $logoPemkab = public_path('images/wonosobo.png');
    $logoPuskesmas = public_path('images/pkm.png');

    $data = [
        'kegiatan' => $kegiatan,
        'logoPemkab' => file_exists($logoPemkab)
            ? 'data:image/png;base64,' . base64_encode(file_get_contents($logoPemkab))
            : null,
        'logoPuskesmas' => file_exists($logoPuskesmas)
            ? 'data:image/png;base64,' . base64_encode(file_get_contents($logoPuskesmas))
            : null,
    ];

    $pdf = \Barryvdh\DomPDF\Facade\Pdf::loadView(
        'admin.surat-tugas-preview',
        $data
    )->setPaper('a4', 'portrait');

    return $pdf->download('Surat-Tugas-' . $kegiatan->id . '.pdf');
}
}

