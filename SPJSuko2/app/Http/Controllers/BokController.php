<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\Kegiatan;
use Carbon\Carbon;

class BokController extends Controller
{
    public function index(Request $request)
    {
        $user = Auth::user();

        // Pastikan akun sudah terhubung dengan data pegawai
        abort_unless($user->pegawai_id, 403, 'Akun belum terhubung dengan data pegawai.');

        $bulan = $request->input('bulan', now()->format('Y-m'));

        try {
            $tanggalAwal = Carbon::createFromFormat('!Y-m', $bulan);
        } catch (\Exception $e) {
            $tanggalAwal = now()->startOfMonth();
            $bulan = $tanggalAwal->format('Y-m');
        }

        $tanggalAkhir = $tanggalAwal->copy()->endOfMonth();

        // Hanya mengambil jadwal milik pegawai yang login
        $kegiatan = Kegiatan::whereHas('pegawai', function ($query) use ($user) {
                $query->where('pegawai.id', $user->pegawai_id);
            })
            ->whereBetween('tanggal', [
                $tanggalAwal->toDateString(),
                $tanggalAkhir->toDateString()
            ])
            ->orderBy('tanggal')
            ->orderBy('shift')
            ->get();

        $jumlahJadwal = $kegiatan->count();

        $jadwalMendatang = Kegiatan::whereHas('pegawai', function ($query) use ($user) {
                $query->where('pegawai.id', $user->pegawai_id);
            })
            ->whereDate('tanggal', '>=', today())
            ->orderBy('tanggal')
            ->orderBy('shift')
            ->take(5)
            ->get();

        return view('bok.index', compact(
            'user',
            'kegiatan',
            'jumlahJadwal',
            'jadwalMendatang',
            'bulan',
            'tanggalAwal',
            'tanggalAkhir'
        ));
    }
}