
<?php

use Illuminate\Support\Facades\Route;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

use App\Http\Controllers\BokController;
use App\Http\Controllers\PegawaiController;
use App\Http\Controllers\JadwalDinasController;
use App\Http\Controllers\DokumenController;

// HALAMAN AWAL
Route::get('/', function () {
    return redirect()->route('login');
});

// LOGIN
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

// PROSES LOGIN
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

// ROUTE ADMIN
Route::middleware(['auth'])->group(function () {

    Route::get('/admin', function () {
        abort_unless(Auth::user()->role === 'admin', 403);
        return view('admin.dashboard');
    })->name('admin.dashboard');

    Route::get('/admin/surat-tugas', function () {
        abort_unless(Auth::user()->role === 'admin', 403);
        return view('admin.surat-tugas');
    })->name('admin.surat-tugas');

    // JADWAL DINAS
    Route::get('/admin/jadwal-pegawai',
        [JadwalDinasController::class, 'index']
    )->name('admin.jadwal-pegawai');

    Route::post('/admin/jadwal-pegawai',
        [JadwalDinasController::class, 'store']
    )->name('admin.jadwal-pegawai.store');

    Route::put('/admin/jadwal-pegawai/{kegiatan}',
        [JadwalDinasController::class, 'update']
    )->name('admin.jadwal-pegawai.update');

    Route::delete('/admin/jadwal-pegawai/{kegiatan}',
        [JadwalDinasController::class, 'destroy']
    )->name('admin.jadwal-pegawai.destroy');

    // DATA PEGAWAI
    Route::get('/data-pegawai',
        [PegawaiController::class, 'index']
    )->name('admin.data-pegawai');

    Route::post('/data-pegawai',
        [PegawaiController::class, 'store']
    )->name('admin.data-pegawai.store');

    Route::get('/data-pegawai/{pegawai}/edit',
        [PegawaiController::class, 'edit']
    )->name('admin.data-pegawai.edit');

    Route::put('/data-pegawai/{pegawai}',
        [PegawaiController::class, 'update']
    )->name('admin.data-pegawai.update');

    Route::delete('/data-pegawai/{pegawai}',
        [PegawaiController::class, 'destroy']
    )->name('admin.data-pegawai.destroy');

    // MENU ADMIN LAINNYA
    Route::get('/admin/dokumen-digital', function () {
        abort_unless(Auth::user()->role === 'admin', 403);
        return view('admin.dokumen-digital');
    })->name('admin.dokumen-digital');

    Route::get('/admin/monitoring', function () {
        abort_unless(Auth::user()->role === 'admin', 403);
        return view('admin.monitoring');
    })->name('admin.monitoring');

    Route::get('/admin/data-wilayah', function () {
        abort_unless(Auth::user()->role === 'admin', 403);
        return view('admin.data-wilayah');
    })->name('admin.data-wilayah');

    Route::get('/admin/manajemen-akun', function () {
        abort_unless(Auth::user()->role === 'admin', 403);
        return view('admin.manajemen-akun');
    })->name('admin.manajemen-akun');

    // DOKUMEN DIGITAL
    Route::get('/dokumen', [DokumenController::class, 'index'])
        ->name('dokumen.index');

    Route::get('/dokumen/{type}/buat', [DokumenController::class, 'create'])
        ->name('dokumen.create');

    Route::post('/dokumen/{type}', [DokumenController::class, 'store'])
        ->name('dokumen.store');

    Route::get('/dokumen/hasil/{dokumen}', [DokumenController::class, 'preview'])
        ->name('dokumen.preview');

});

// HALAMAN PEGAWAI
Route::middleware(['auth'])->group(function () {

    Route::get('/bok', function () {
        abort_unless(Auth::user()->role === 'pegawai', 403);
        return app(BokController::class)->index(request());
    })->name('bok.index');

    Route::post('/bok/pegawai',
        [BokController::class, 'storePegawai']
    )->name('bok.pegawai.store');

    Route::delete('/bok/pegawai/{pegawai}',
        [BokController::class, 'destroyPegawai']
    )->name('bok.pegawai.destroy');

    Route::post('/bok/jadwal/{pegawai}',
        [BokController::class, 'toggleJadwal']
    )->name('bok.jadwal.toggle');

});

// LOGOUT
Route::post('/logout', function (Request $request) {

    Auth::logout();

    $request->session()->invalidate();
    $request->session()->regenerateToken();

    return redirect()->route('login');

})->middleware('auth')->name('logout');
