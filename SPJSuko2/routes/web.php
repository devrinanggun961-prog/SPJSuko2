
<?php

use Illuminate\Support\Facades\Route;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Http\Controllers\BokController;

// Halaman awal
Route::get('/', function () {
    return redirect()->route('login');
});

// Form login
Route::get('/login', function () {
    return view('auth.login');
})->name('login');

// Proses login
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

        return redirect()->route('bok.index');
    }

    return back()->withErrors([
        'username' => 'Username atau password salah.',
    ])->onlyInput('username');
});

// Dashboard hanya untuk pengguna yang sudah login
Route::middleware('auth')->group(function () {

    Route::get('/bok', [BokController::class, 'index'])
        ->name('bok.index');

    Route::post('/bok/pegawai', [BokController::class, 'storePegawai'])
        ->name('bok.pegawai.store');

    Route::delete('/bok/pegawai/{pegawai}', [BokController::class, 'destroyPegawai'])
        ->name('bok.pegawai.destroy');

    Route::post('/bok/jadwal/{pegawai}', [BokController::class, 'toggleJadwal'])
        ->name('bok.jadwal.toggle');

    Route::post('/logout', function (Request $request) {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('login');
    })->name('logout');

});
