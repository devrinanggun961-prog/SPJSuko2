<?php

namespace App\Http\Controllers;

use App\Models\Kegiatan;
use App\Models\Pegawai;
use Illuminate\Http\Request;
use Carbon\Carbon;

class JadwalDinasController extends Controller
{
    // Menampilkan kalender jadwal dinas
    public function index(Request $request)
    {
        $bulan = $request->query('bulan', now()->format('Y-m'));

        try {
            $awalBulan = Carbon::createFromFormat('!Y-m', $bulan);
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
            return $item->tanggal . '|' . $item->shift;
        });

        $jumlahHari = $awalBulan->daysInMonth;

        $bulanSebelumnya = $awalBulan->copy()
            ->subMonth()
            ->format('Y-m');

        $bulanBerikutnya = $awalBulan->copy()
            ->addMonth()
            ->format('Y-m');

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


    // Menambahkan kegiatan
    public function store(Request $request)
    {
        $data = $request->validate([
            'nama_kegiatan' => 'required|string|max:255',
            'tanggal' => 'required|date',
            'shift' => 'required|in:Pagi,Siang',
            'lokasi' => 'nullable|string|max:255',
            'maksud' => 'nullable|string',
            'keterangan' => 'nullable|string',
            'pegawai_ids' => 'required|array|min:1',
            'pegawai_ids.*' => 'required|exists:pegawai,id',
        ]);

        $pegawaiIds = $data['pegawai_ids'];

        unset($data['pegawai_ids']);

        $kegiatan = Kegiatan::create($data);

        $kegiatan->pegawai()->sync($pegawaiIds);

        return redirect()->route('admin.jadwal-pegawai', [
            'bulan' => substr($data['tanggal'], 0, 7)
        ])->with('success', 'Jadwal dinas berhasil ditambahkan.');
    }


    // Mengedit kegiatan
    public function update(Request $request, Kegiatan $kegiatan)
    {
        $data = $request->validate([
            'nama_kegiatan' => 'required|string|max:255',
            'tanggal' => 'required|date',
            'shift' => 'required|in:Pagi,Siang',
            'lokasi' => 'nullable|string|max:255',
            'maksud' => 'nullable|string',
            'keterangan' => 'nullable|string',
            'pegawai_ids' => 'required|array|min:1',
            'pegawai_ids.*' => 'required|exists:pegawai,id',
        ]);

        $pegawaiIds = $data['pegawai_ids'];

        unset($data['pegawai_ids']);

        $kegiatan->update($data);

        $kegiatan->pegawai()->sync($pegawaiIds);

        return redirect()->route('admin.jadwal-pegawai', [
            'bulan' => substr($data['tanggal'], 0, 7)
        ])->with('success', 'Jadwal dinas berhasil diperbarui.');
    }


    // Menghapus kegiatan
    public function destroy(Kegiatan $kegiatan)
    {
        $bulan = substr($kegiatan->tanggal, 0, 7);

        $kegiatan->delete();

        return redirect()->route('admin.jadwal-pegawai', [
            'bulan' => $bulan
        ])->with('success', 'Jadwal dinas berhasil dihapus.');
    }
}
