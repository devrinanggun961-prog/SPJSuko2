<?php

namespace App\Http\Controllers;

use App\Models\Pegawai;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class PortalPegawaiController extends Controller
{
    public function dashboard()
    {
        return $this->tampilkan('dashboard');
    }

    public function jadwal(Request $request)
    {
        $sekarang = Carbon::now('Asia/Jakarta');
        $bulanBerjalan = $sekarang->format('Y-m');
        $bulan = $request->query('bulan', $bulanBerjalan);

        // Hanya terima format tahun-bulan yang sah; kembali ke bulan berjalan bila tidak valid.
        if (!is_string($bulan) || !preg_match('/^[1-9][0-9]{3}-(0[1-9]|1[0-2])$/D', $bulan)) {
            $bulan = $bulanBerjalan;
        }

        $awalBulan = Carbon::createFromFormat('!Y-m', $bulan, 'Asia/Jakarta');
        $akhirBulan = $awalBulan->copy()->endOfMonth();

        // Pilih hanya identitas yang diperlukan kalender. Jangan memuat NIP atau akun.
        $pegawaiList = Pegawai::query()
            ->select('id', 'nama')
            ->orderBy('nama', 'asc')
            ->get();

        // Baca tabel jadwal yang sama dengan admin. Tidak mengambil nomor surat,
        // maksud/catatan internal, dokumen, password, atau informasi akun.
        $kegiatanList = DB::table('kegiatan_pegawai as kp')
            ->join('kegiatans as k', 'k.id', '=', 'kp.kegiatan_id')
            ->whereBetween('k.tanggal', [
                $awalBulan->toDateString(),
                $akhirBulan->toDateString(),
            ])
            ->where(function ($query) {
                $query->whereNull('k.status')
                    ->orWhere('k.status', '!=', 'dibatalkan');
            })
            ->select('kp.pegawai_id', 'k.nama_kegiatan', 'k.tanggal', 'k.jam', 'k.shift', 'k.lokasi')
            ->orderBy('k.tanggal')
            ->orderBy('k.jam')
            ->get();

        // Indeks per pegawai, tanggal, shift; semua data detail dibatasi pada field publik.
        $jadwalPerSel = [];
        foreach ($kegiatanList as $kegiatan) {
            $tanggal = Carbon::parse($kegiatan->tanggal, 'Asia/Jakarta');
            $jam = $kegiatan->jam ? substr((string) $kegiatan->jam, 0, 5) : '';
            $shift = in_array($kegiatan->shift, ['Pagi', 'Siang'], true)
                ? $kegiatan->shift
                : ((int) substr($jam, 0, 2) < 12 ? 'Pagi' : 'Siang');

            $jadwalPerSel[$kegiatan->pegawai_id][$tanggal->format('Y-m-d')][$shift][] = [
                'nama' => $kegiatan->nama_kegiatan ?: '-',
                'tanggal' => $tanggal->locale('id')->translatedFormat('d F Y'),
                'jam' => $jam ?: '-',
                'shift' => $shift,
                'lokasi' => $kegiatan->lokasi ?: '-',
            ];
        }

        return $this->tampilkan('jadwal', [
            'pegawaiList' => $pegawaiList,
            'jadwalPerSel' => $jadwalPerSel,
            'awalBulan' => $awalBulan,
            'jumlahHari' => $awalBulan->daysInMonth,
            'bulan' => $bulan,
            'bulanBerjalan' => $bulanBerjalan,
        ]);
    }

    private function tampilkan(string $halaman, array $data = [])
    {
        // Portal tanpa login. Header ini mengurangi pengindeksan / penyimpanan
        // oleh cache, tetapi bukan pengganti pembatasan akses jaringan.
        return response()->view('pegawai.portal', ['halaman' => $halaman] + $data)
            ->header('X-Robots-Tag', 'noindex, nofollow, noarchive')
            ->header('Cache-Control', 'private, no-store')
            ->header('Referrer-Policy', 'no-referrer');
    }
}
