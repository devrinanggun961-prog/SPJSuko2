<?php

use Illuminate\Support\Facades\Route;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

use App\Http\Controllers\PegawaiController;
use App\Http\Controllers\JadwalDinasController;
use App\Http\Controllers\DokumenDigitalController;
use App\Http\Controllers\SuratTugasController;
use App\Http\Controllers\PaketSuratController;
use App\Http\Controllers\PortalPegawaiController;
use App\Http\Controllers\AdminPasswordRecoveryController;

use App\Models\Pegawai;
use App\Models\User;
use App\Models\Kegiatan;


// =====================================================
// HALAMAN AWAL
// =====================================================

Route::get('/', function () {
    return redirect()->route('pegawai.dashboard');
});


// =====================================================
// LOGIN
// =====================================================

Route::get('/login', function () {
    return view('auth.login');
})->name('login');


Route::post('/login', function (Request $request) {

    $request->validate([
        'username' => 'required',
        'password' => 'required',
    ]);

    $user = User::where('email', $request->username)->first();

    // Hanya administrator yang mempunyai akses login.
    // Pegawai membaca jadwal melalui portal umum, tanpa sesi akun.
    if (!$user || $user->role !== 'admin' || !Hash::check($request->password, $user->password)) {
        return back()
            ->withErrors([
                'username' => 'Username atau password admin salah.',
            ])
            ->onlyInput('username');
    }

    Auth::guard('admin')->login($user);

    $request->session()->regenerate();

    return redirect()->route('admin.dashboard');

})->name('login.process');


// =====================================================
// PEMULIHAN PASSWORD ADMIN (TANPA LOGIN, DENGAN CSRF)
// =====================================================
Route::get('/admin/lupa-password', [AdminPasswordRecoveryController::class, 'forgot'])
    ->name('admin.password.request');
Route::post('/admin/lupa-password', [AdminPasswordRecoveryController::class, 'sendLink'])
    ->middleware('throttle:5,10')->name('admin.password.email');
Route::get('/admin/reset-password/link/{token}', [AdminPasswordRecoveryController::class, 'open'])
    ->where('token', '[a-f0-9]{64}')->middleware('throttle:20,1')->name('admin.password.open');
Route::get('/admin/reset-password', [AdminPasswordRecoveryController::class, 'form'])
    ->middleware('throttle:30,1')->name('admin.password.form');
Route::post('/admin/reset-password', [AdminPasswordRecoveryController::class, 'reset'])
    ->middleware('throttle:10,10')->name('admin.password.update');


// =====================================================
// ROUTE ADMIN
// =====================================================

Route::middleware(['auth:admin'])->group(function () {


    // =================================================
    // DASHBOARD ADMIN
    // =================================================

    Route::get('/admin', function () {

        $admin = Auth::guard('admin')->user();

        abort_unless($admin && $admin->role === 'admin', 403);

        // Satu jadwal aktif yang memiliki pegawai menghasilkan satu paket:
        // Surat Tugas, SPD, dan Laporan Hasil. PDF dibentuk dari jadwal yang
        // sama saat dibuka/diunduh, bukan tiga record kegiatan terpisah.
        $jumlahPaket = Kegiatan::query()
            ->where(function ($query) {
                $query->whereNull('status')
                    ->orWhere('status', '!=', 'dibatalkan');
            })
            ->whereIn('jenis_keperluan', [
                'surat_tugas', 'perjalanan_dinas', 'hasil_pyd',
                'laporan_hasil', 'kegiatan',
            ])
            ->whereHas('pegawai')
            ->count();

        $jumlahSuratTugas = $jumlahPaket;
        $jumlahSppd = $jumlahPaket;
        $jumlahLaporan = $jumlahPaket;
        $totalDokumen = $jumlahSuratTugas + $jumlahSppd + $jumlahLaporan;

        // Alias lama untuk kompatibilitas view; bukan dokumen keempat.
        $jumlahPyd = $jumlahLaporan;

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

    // HALAMAN KALENDER JADWAL
    Route::get('/admin/jadwal-pegawai', [
        JadwalDinasController::class,
        'index'
    ])->name('admin.jadwal-pegawai');


    // HALAMAN TAMBAH JADWAL BARU
    Route::get('/admin/jadwal-pegawai/tambah', [
        JadwalDinasController::class,
        'create'
    ])->name('admin.jadwal-pegawai.create');


    // DAFTAR SEMUA JADWAL
    Route::get('/admin/semua-jadwal', [
        JadwalDinasController::class,
        'semuaJadwal'
    ])->name('admin.semua-jadwal');


    // SIMPAN JADWAL BARU
    Route::post('/admin/jadwal-pegawai', [
        JadwalDinasController::class,
        'store'
    ])->name('admin.jadwal-pegawai.store');


    // HALAMAN EDIT JADWAL (khusus admin)
    Route::get('/admin/jadwal-pegawai/{kegiatan}/edit', [
        JadwalDinasController::class,
        'edit'
    ])->name('admin.jadwal-pegawai.edit');

    // SIMPAN PERUBAHAN JADWAL
    Route::put('/admin/jadwal-pegawai/{kegiatan}', [
        JadwalDinasController::class,
        'update'
    ])->name('admin.jadwal-pegawai.update');


    // HAPUS JADWAL
    Route::delete('/admin/jadwal-pegawai/{kegiatan}', [
        JadwalDinasController::class,
        'destroy'
    ])->name('admin.jadwal-pegawai.destroy');


    // UNDUH SURAT DARI JADWAL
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


    // Paket dokumen otomatis per kegiatan (ketiganya satu sumber jadwal).
    Route::get('/admin/jadwal-pegawai/{kegiatan}/paket-surat', [PaketSuratController::class, 'index'])
        ->name('admin.paket-surat.index');
    Route::get('/admin/jadwal-pegawai/{kegiatan}/paket-surat/{jenis}/preview', [PaketSuratController::class, 'preview'])
        ->whereIn('jenis', ['surat_tugas', 'sppd', 'laporan', 'semua'])
        ->name('admin.paket-surat.preview');
    Route::get('/admin/jadwal-pegawai/{kegiatan}/paket-surat/{jenis}/pdf', [PaketSuratController::class, 'pdf'])
        ->whereIn('jenis', ['surat_tugas', 'sppd', 'laporan', 'semua'])
        ->name('admin.paket-surat.pdf');

    // =================================================
    // FORM DAN EDIT SURAT TUGAS
    // =================================================

    Route::get('/admin/jadwal-pegawai/{id}/surat-tugas', [
        SuratTugasController::class,
        'form'
    ])->name('admin.surat-tugas.form');


    Route::post('/admin/jadwal-pegawai/{id}/surat-tugas', [
        SuratTugasController::class,
        'simpan'
    ])->name('admin.surat-tugas.simpan');


    // PREVIEW SURAT TUGAS
    Route::get('/admin/jadwal-pegawai/{id}/surat-tugas/preview', [
        SuratTugasController::class,
        'preview'
    ])->name('admin.surat-tugas.preview');


    // DOWNLOAD PDF SURAT TUGAS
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


    Route::get('/admin/dokumen-digital', [
        DokumenDigitalController::class,
        'index'
    ])->name('admin.dokumen-digital');


    // PREVIEW DOKUMEN
    Route::get(
        '/admin/dokumen-digital/{kegiatanId}/{pegawaiId}/{jenis}/preview',
        [
            DokumenDigitalController::class,
            'preview'
        ]
    )->name('admin.dokumen-digital.preview');


    // PREVIEW PDF
    Route::get(
        '/admin/dokumen-digital/{kegiatanId}/{pegawaiId}/{jenis}/pdf-preview',
        [
            DokumenDigitalController::class,
            'previewPdf'
        ]
    )->name('admin.dokumen-digital.pdf-preview');


    // HAPUS DOKUMEN
    Route::delete('/admin/dokumen-digital/{kegiatanId}', [
        DokumenDigitalController::class,
        'destroy'
    ])->name('admin.dokumen-digital.destroy');


    // =================================================
    // DATA DESA DAN SEKOLAH
    // =================================================

    Route::get('/admin/data-wilayah', function () {
        return view('admin.data-wilayah');
    })->name('admin.data-wilayah');


    // =================================================
    // PENGATURAN AKUN ADMIN (akun sendiri)
    // =================================================

    // Nama route dan alamat lama dipertahankan agar sidebar tetap berfungsi.
    Route::get('/admin/manajemen-akun', function () {
        $admin = Auth::guard('admin')->user();
        abort_unless($admin && $admin->role === 'admin', 403);

        return view('admin.manajemen-akun', compact('admin'));
    })->name('admin.manajemen-akun');


    // UBAH USERNAME DAN/ATAU PASSWORD ADMIN DALAM SATU FORM.
    Route::put('/admin/manajemen-akun', function (Request $request) {
        $admin = Auth::guard('admin')->user();
        abort_unless($admin && $admin->role === 'admin', 403);

        $data = $request->validateWithBag('akun', [
            'current_username' => ['bail', 'required', 'string', 'max:255'],
            'current_password' => ['bail', 'required', 'string', 'current_password:admin'],
            'username' => [
                'bail', 'nullable', 'string', 'min:3', 'max:255',
                \Illuminate\Validation\Rule::unique('users', 'email')->ignore($admin->getKey()),
            ],
            'password' => [
                'bail', 'nullable', 'required_with:password_confirmation', 'string', 'min:8', 'max:72',
                'confirmed', 'different:current_password',
                function (string $attribute, mixed $value, \Closure $fail) {
                    if (strlen($value) > 72 || str_contains($value, "\0")) {
                        $fail('Password baru terlalu panjang dalam byte atau mengandung karakter yang tidak didukung.');
                    }
                },
            ],
            'password_confirmation' => ['nullable', 'required_with:password', 'string', 'max:72'],
        ], [
            'current_username.required' => 'Username lama wajib diisi.',
            'current_password.required' => 'Masukkan password lama untuk konfirmasi.',
            'current_password.current_password' => 'Password lama tidak sesuai.',
            'username.min' => 'Username baru minimal 3 karakter.',
            'username.max' => 'Username baru maksimal 255 karakter.',
            'username.unique' => 'Username sudah digunakan akun lain.',
            'password.required_with' => 'Isi password baru jika mengisi konfirmasi.',
            'password.min' => 'Password baru minimal 8 karakter.',
            'password.max' => 'Password baru maksimal 72 karakter.',
            'password.confirmed' => 'Konfirmasi password baru tidak sama.',
            'password.different' => 'Password baru harus berbeda dari password lama.',
            'password_confirmation.required_with' => 'Isi konfirmasi password baru.',
        ]);

        // Simpan kedua perubahan secara atomik, verifikasi ulang akun dalam transaksi.
        $akun = \Illuminate\Support\Facades\DB::transaction(function () use ($admin, $data) {
            $akun = User::query()->whereKey($admin->getKey())->lockForUpdate()->firstOrFail();
            abort_unless($akun->role === 'admin', 403);

            if (!hash_equals((string) $akun->email, $data['current_username'])) {
                throw \Illuminate\Validation\ValidationException::withMessages([
                    'current_username' => 'Username lama tidak sesuai. Muat ulang halaman.',
                ])->errorBag('akun');
            }
            if (!Hash::check($data['current_password'], $akun->password)) {
                throw \Illuminate\Validation\ValidationException::withMessages([
                    'current_password' => 'Password lama tidak sesuai.',
                ])->errorBag('akun');
            }

            $usernameBaru = $data['username'] ?? null;
            $passwordBaru = $data['password'] ?? null;
            $ubahUsername = is_string($usernameBaru) && $usernameBaru !== '' && $usernameBaru !== $akun->email;
            $ubahPassword = is_string($passwordBaru) && $passwordBaru !== '';

            if (!$ubahUsername && !$ubahPassword) {
                throw \Illuminate\Validation\ValidationException::withMessages([
                    'username' => 'Isi username baru atau password baru yang berbeda dari sebelumnya.',
                ])->errorBag('akun');
            }

            // Hapus tautan reset lama sebelum mengganti username.
            \Illuminate\Support\Facades\Password::broker('users')->deleteToken($akun);
            if ($ubahUsername) {
                $akun->email = $usernameBaru;
                $akun->username_changed_at = now();
            }
            if ($ubahPassword) {
                // Hash eksplisit juga melindungi jika input menyerupai hash.
                $akun->password = Hash::make($passwordBaru);
                $akun->password_changed_at = now();
            }
            $akun->setRememberToken(\Illuminate\Support\Str::random(60));
            $akun->save();

            if ($ubahUsername) {
                \Illuminate\Support\Facades\Password::broker('users')->deleteToken($akun);
            }

            return $akun;
        });

        Auth::guard('admin')->setUser($akun);
        $request->session()->regenerate();

        return redirect()->route('admin.manajemen-akun')
            ->with('success', 'Pengaturan akun berhasil diperbarui.');
    })->middleware('throttle:10,1')->name('admin.manajemen-akun.update');


    // UBAH PROFIL ADMIN
    Route::put('/admin/manajemen-akun/profil', function (Request $request) {
        $admin = Auth::guard('admin')->user();
        abort_unless($admin && $admin->role === 'admin', 403);

        $data = $request->validateWithBag('profil', [
            'name' => ['required', 'string', 'max:255'],
            'username' => [
                'bail', 'required', 'string', 'min:3', 'max:255',
                \Illuminate\Validation\Rule::unique('users', 'email')->ignore($admin->getKey()),
            ],
            'current_password' => ['bail', 'required', 'string', 'current_password:admin'],
        ], [
            'name.required' => 'Nama administrator wajib diisi.',
            'name.max' => 'Nama maksimal 255 karakter.',
            'username.required' => 'Username wajib diisi.',
            'username.min' => 'Username minimal 3 karakter.',
            'username.max' => 'Username maksimal 255 karakter.',
            'username.unique' => 'Username sudah digunakan akun lain.',
            'current_password.required' => 'Masukkan password saat ini untuk konfirmasi.',
            'current_password.current_password' => 'Password saat ini tidak sesuai.',
        ]);

        $admin->name = $data['name'];

        if ($admin->email !== $data['username']) {
            \Illuminate\Support\Facades\Password::broker('users')->deleteToken($admin);
            $admin->email = $data['username'];
            $admin->username_changed_at = now();
        }

        $admin->save();
        $request->session()->regenerate();

        return redirect()->route('admin.manajemen-akun')
            ->with('success', 'Profil administrator berhasil diperbarui.');
    })->name('admin.manajemen-akun.profil');


    // GANTI PASSWORD ADMIN
    Route::put('/admin/manajemen-akun/password', function (Request $request) {
        $admin = Auth::guard('admin')->user();
        abort_unless($admin && $admin->role === 'admin', 403);

        $data = $request->validateWithBag('password', [
            'current_password' => ['bail', 'required', 'string', 'current_password:admin'],
            'password' => [
                'bail', 'required', 'string', 'min:8', 'max:72', 'confirmed', 'different:current_password',
                function (string $attribute, mixed $value, \Closure $fail) {
                    if (strlen($value) > 72 || str_contains($value, "\0")) {
                        $fail('Password baru terlalu panjang dalam byte atau mengandung karakter yang tidak didukung.');
                    }
                },
            ],
        ], [
            'current_password.required' => 'Masukkan password lama.',
            'current_password.current_password' => 'Password lama tidak sesuai.',
            'password.required' => 'Password baru wajib diisi.',
            'password.min' => 'Password baru minimal 8 karakter.',
            'password.max' => 'Password baru maksimal 72 karakter.',
            'password.confirmed' => 'Konfirmasi password baru tidak sama.',
            'password.different' => 'Password baru harus berbeda dari password lama.',
        ]);

        // Model User menggunakan cast hashed. Password tidak pernah disimpan dalam bentuk asli.
        \Illuminate\Support\Facades\Password::broker('users')->deleteToken($admin);
        $admin->password = $data['password'];
        $admin->password_changed_at = now();
        $admin->save();
        $request->session()->regenerate();

        return redirect()->route('admin.manajemen-akun')
            ->with('success', 'Password administrator berhasil diperbarui.');
    })->name('admin.manajemen-akun.password');


    // =================================================
    // MONITORING
    // =================================================

    Route::get('/admin/monitoring', function () {
        return view('admin.monitoring');
    })->name('admin.monitoring');


    // =================================================
    // SURAT TUGAS
    // =================================================

    Route::get('/admin/surat-tugas', function () {
        return view('admin.surat-tugas');
    })->name('admin.surat-tugas');

});


// =====================================================
// PORTAL PEGAWAI TANPA LOGIN (HANYA BACA)
// =====================================================
// Route ini berdiri sendiri, di luar grup auth:admin.
// Tidak menyediakan aksi tambah, edit, hapus, unduh surat, atau pengaturan akun.
Route::get('/pegawai', function () {
    return redirect()->route('pegawai.dashboard');
});

Route::get('/pegawai/dashboard', [PortalPegawaiController::class, 'dashboard'])
    ->name('pegawai.dashboard');

Route::get('/pegawai/jadwal-pegawai', [PortalPegawaiController::class, 'jadwal'])
    ->name('pegawai.jadwal-pegawai');


// =====================================================
// LOGOUT ADMIN
// =====================================================

Route::post('/admin/logout', function () {

    Auth::guard('admin')->logout();

    return redirect()
        ->route('login')
        ->with('success', 'Admin berhasil logout.');

})->middleware('auth:admin')->name('admin.logout');
