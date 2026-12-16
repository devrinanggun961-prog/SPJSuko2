<?php
namespace App\Http\Controllers;

use App\Models\Pegawai;
use App\Models\JadwalTugas;
use Illuminate\Http\Request;
use Carbon\Carbon;


class BokController extends Controller
{
    public function index(Request $request)
    {
        $bulan = $request->input('bulan', now()->format('Y-m'));

        try {
            $tanggalAwal = Carbon::createFromFormat('!Y-m', $bulan);
        } catch (\Exception $e) {
            $tanggalAwal = now()->startOfMonth();
            $bulan = $tanggalAwal->format('Y-m');
        }

        $tanggalAkhir = $tanggalAwal->copy()->endOfMonth();

        $pegawai = Pegawai::with(['jadwalTugas' => function ($query) use ($tanggalAwal, $tanggalAkhir) {
            $query->whereBetween('tanggal', [
                $tanggalAwal->toDateString(),
                $tanggalAkhir->toDateString()
            ]);
        }])->orderBy('nama')->get();

        return view('bok.index', compact(
            'pegawai',
            'bulan',
            'tanggalAwal',
            'tanggalAkhir'
        ));
    }

    public function storePegawai(Request $request)
    {
        $request->validate([
            'nama' => 'required|string|max:255',
            'nip' => 'nullable|string|max:255',
            'jabatan' => 'nullable|string|max:255',
        ]);

        Pegawai::create($request->only([
            'nama', 'nip', 'jabatan'
        ]));

        return redirect()->route('bok.index')
            ->with('success', 'Pegawai berhasil ditambahkan.');
    }

    public function destroyPegawai(Pegawai $pegawai)
    {
        $pegawai->delete();

        return redirect()->route('bok.index')
            ->with('success', 'Pegawai berhasil dihapus.');
    }

    public function toggleJadwal(Request $request, Pegawai $pegawai)
    {
        $request->validate([
            'tanggal' => 'required|date',
        ]);

        $tanggal = Carbon::parse($request->tanggal)->toDateString();

        $jadwal = JadwalTugas::firstOrCreate(
            [
                'pegawai_id' => $pegawai->id,
                'tanggal' => $tanggal,
            ],
            [
                'bertugas' => false,
            ]
        );

        $jadwal->update([
            'bertugas' => !$jadwal->bertugas,
        ]);

        return redirect()->route('bok.index', [
            'bulan' => Carbon::parse($tanggal)->format('Y-m'),
        ])->with('success', 'Jadwal tugas berhasil diperbarui.');
    }
}
