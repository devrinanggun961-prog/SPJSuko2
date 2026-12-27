
<?php

use Illuminate\Support\Facades\Route;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

use App\Http\Controllers\BokController;
use App\Http\Controllers\PegawaiController;
use App\Http\Controllers\JadwalDinasController;
use App\Http\Controllers\DokumenController;
use App\Http\Controllers\SuratTugasController;
use App\Http\Controllers\DokumenDigitalController;

use App\Models\Dokumen;
use App\Models\Pegawai;


// =====================================================
// HALAMAN AWAL
// =====================================================

Route::get('/', function () {
    return redirect()->route('login');
});


// =====================================================
// LOGIN
// =====================================================

Route::get('/login', function () {

    if (Auth::check()) {

        if (Auth::user()->role === 'admin') {
            return redirect()->route('admin.dashboard');
        }

        if (Auth::user()->role === 'pegawai') {
            return redirect()->route('bok.index');
        }

        Auth::logout();
    }

    return view('auth.login');

})->name('login');


// =====================================================
// PROSES LOGIN
// =====================================================

Route::post('/login', function (Request $request) {

    $request->validate([
        'username' => 'required',
        'password' => 'required',
    ]);

    if (Auth::attempt([
        'email' => $request->username,
        'password' => $request->password,
    ])) {

        $request->session()->regenerate();

        if (Auth::user()->role === 'admin') {
            return redirect()->route('admin.dashboard');
        }

        if (Auth::user()->role === 'pegawai') {
            return redirect()->route('bok.index');
        }

        Auth::logout();

        $request->session()->invalidate();
        $request->session()->regenerateToken();
    }

    return back()->withErrors([
        'username' => 'Username atau password salah.',
    ])->onlyInput('username');

})->name('login.process');


// =====================================================
// ROUTE ADMIN
// =====================================================

Route::middleware(['auth'])->group(function () {

    // =================================================
    // DASHBOARD ADMIN
    // =================================================

    Route::get('/admin', function () {

        abort_unless(Auth::user()->role === 'admin', 403);

        $totalDokumen = Dokumen::count();

        $jumlahSuratTugas = Dokumen::where('jenis', 'surat-tugas')->count();
        $jumlahSppd = Dokumen::where('jenis', 'sppd')->count();
        $jumlahLaporan = Dokumen::where('jenis', 'laporan')->count();
        $jumlahPyd = Dokumen::where('jenis', 'pyd')->count();

        return view('admin.dashboard', compact(
            'totalDokumen',
            'jumlahSuratTugas',
            'jumlahSppd',
            'jumlahLaporan',
            'jumlahPyd'
        ));

    })->name('admin.dashboard');


    // =================================================
    // JADWAL PEGAWAI
    // =================================================

    Route::get('/admin/jadwal-pegawai', [
        JadwalDinasController::class,
        'index'
    ])->name('admin.jadwal-pegawai');

    Route::post('/admin/jadwal-pegawai', [
        JadwalDinasController::class,
        'store'
    ])->name('admin.jadwal-pegawai.store');

    Route::put('/admin/jadwal-pegawai/{kegiatan}', [
        JadwalDinasController::class,
        'update'
    ])->name('admin.jadwal-pegawai.update');

    Route::delete('/admin/jadwal-pegawai/{kegiatan}', [
        JadwalDinasController::class,
        'destroy'
    ])->name('admin.jadwal-pegawai.destroy');


    // =================================================
    // UNDUH SURAT DARI JADWAL
    // =================================================

    Route::get('/admin/jadwal-pegawai/{kegiatan}/unduh', [
        JadwalDinasController::class,
        'unduhSurat'
    ])->name('admin.jadwal-pegawai.unduh');

    Route::get('/admin/jadwal-pegawai/{kegiatan}/surat', [
        JadwalDinasController::class,
        'surat'
    ])->name('admin.jadwal-pegawai.surat');

    Route::get('/admin/jadwal-pegawai/{kegiatan}/surat/download', [
        JadwalDinasController::class,
        'unduhSurat'
    ])->name('admin.jadwal-pegawai.surat.download');


    // =================================================
    // UNDUH SURAT PER ORANG / BULAN / TAHUN
    // =================================================

    Route::get('/admin/unduh-surat', function () {

        abort_unless(Auth::user()->role === 'admin', 403);

        $pegawaiList = Pegawai::orderBy('nama')->get();

        return view('admin.unduh-surat', compact('pegawaiList'));

    })->name('admin.unduh-surat');

    Route::get('/admin/unduh-surat/orang', [
        JadwalDinasController::class,
        'unduhSuratOrang'
    ])->name('admin.unduh-surat.orang');

    Route::get('/admin/unduh-surat/bulan', [
        JadwalDinasController::class,
        'unduhSuratBulan'
    ])->name('admin.unduh-surat.bulan');

    Route::get('/admin/unduh-surat/tahun', [
        JadwalDinasController::class,
        'unduhSuratTahun'
    ])->name('admin.unduh-surat.tahun');


    // =================================================
    // FORM DETAIL SURAT TUGAS
    // =================================================

    Route::get('/admin/jadwal-pegawai/{id}/surat-tugas', [
        SuratTugasController::class,
        'form'
    ])->name('admin.surat-tugas.form');

    Route::post('/admin/jadwal-pegawai/{id}/surat-tugas', [
        SuratTugasController::class,
        'simpan'
    ])->name('admin.surat-tugas.simpan');

    Route::get('/admin/jadwal-pegawai/{id}/surat-tugas/preview', [
        SuratTugasController::class,
        'preview'
    ])->name('admin.surat-tugas.preview');

    Route::get('/admin/jadwal-pegawai/{id}/surat-tugas/pdf', [
        SuratTugasController::class,
        'pdf'
    ])->name('admin.surat-tugas.pdf');


    // =================================================
    // DATA PEGAWAI
    // =================================================

    Route::get('/data-pegawai', [
        PegawaiController::class,
        'index'
    ])->name('admin.data-pegawai');

    Route::post('/data-pegawai', [
        PegawaiController::class,
        'store'
    ])->name('admin.data-pegawai.store');

    Route::get('/data-pegawai/{pegawai}/edit', [
        PegawaiController::class,
        'edit'
    ])->name('admin.data-pegawai.edit');

    Route::put('/data-pegawai/{pegawai}', [
        PegawaiController::class,
        'update'
    ])->name('admin.data-pegawai.update');

    Route::delete('/data-pegawai/{pegawai}', [
        PegawaiController::class,
        'destroy'
    ])->name('admin.data-pegawai.destroy');


    // =================================================
// DOKUMEN DIGITAL
// =================================================

Route::get('/admin/dokumentasi-kegiatan', [
    DokumenDigitalController::class,
    'index'
])->name('admin.dokumentasi-kegiatan');

// Lihat detail dokumen
Route::get('/admin/dokumen-digital/{kegiatanId}/{pegawaiId}/{jenis}', [
    DokumenDigitalController::class,
    'detail'
])->name('admin.dokumen-digital.detail');


// Preview dokumen untuk popup
Route::get('/admin/dokumen-digital/{kegiatanId}/{pegawaiId}/{jenis}/preview', [
    DokumenDigitalController::class,
    'preview'
])->name('admin.dokumen-digital.preview');

// Preview PDF untuk popup unduh
Route::get('/admin/dokumen-digital/{kegiatanId}/{pegawaiId}/{jenis}/pdf-preview', [
    DokumenDigitalController::class,
    'previewPdf'
])->name('admin.dokumen-digital.pdf-preview');


// Unduh SPPD dan PYD
Route::get('/admin/dokumen-digital/{kegiatanId}/{pegawaiId}/{jenis}/download', [
    DokumenDigitalController::class,
    'download'
])->name('admin.dokumen-digital.download');


    // =================================================
    // DATA DESA DAN SEKOLAH
    // =================================================

    Route::get('/admin/data-wilayah', function () {

        abort_unless(Auth::user()->role === 'admin', 403);

        return view('admin.data-wilayah');

    })->name('admin.data-wilayah');


    // =================================================
    // MANAJEMEN AKUN
    // =================================================

    Route::get('/admin/manajemen-akun', function () {

        abort_unless(Auth::user()->role === 'admin', 403);

        return view('admin.manajemen-akun');

    })->name('admin.manajemen-akun');


    // =================================================
    // ROUTE LAMA
    // =================================================

    Route::get('/admin/dokumen-digital', [
    DokumenDigitalController::class,
    'index'
])->name('admin.dokumen-digital');


    Route::get('/admin/monitoring', function () {

        abort_unless(Auth::user()->role === 'admin', 403);

        return view('admin.monitoring');

    })->name('admin.monitoring');


    Route::get('/admin/surat-tugas', function () {

        abort_unless(Auth::user()->role === 'admin', 403);

        return view('admin.surat-tugas');

    })->name('admin.surat-tugas');


    // =================================================
    // DOKUMEN DIGITAL
    // =================================================

    Route::get('/dokumen', [
        DokumenController::class,
        'index'
    ])->name('dokumen.index');

    Route::get('/dokumen/{type}/buat', [
        DokumenController::class,
        'create'
    ])->name('dokumen.create');

    Route::post('/dokumen/{type}', [
        DokumenController::class,
        'store'
    ])->name('dokumen.store');

    Route::get('/dokumen/hasil/{dokumen}', [
        DokumenController::class,
        'preview'
    ])->name('dokumen.preview');

});


// =====================================================
// HALAMAN PEGAWAI
// =====================================================

Route::middleware(['auth'])->group(function () {

    Route::get('/bok', function (Request $request) {

        abort_unless(Auth::user()->role === 'pegawai', 403);

        return app(BokController::class)->index($request);

    })->name('bok.index');

});


// =====================================================
// LOGOUT
// =====================================================

Route::post('/logout', function (Request $request) {

    Auth::logout();

    $request->session()->invalidate();
    $request->session()->regenerateToken();

    return redirect()->route('login');

})->middleware('auth')->name('logout');
