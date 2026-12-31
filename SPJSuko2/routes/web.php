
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

use App\Models\Pegawai;
use App\Models\User;
use App\Models\Kegiatan;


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
    return view('auth.login');
})->name('login');


Route::post('/login', function (Request $request) {

    $request->validate([
        'username' => 'required',
        'password' => 'required',
    ]);

    $user = User::where('email', $request->username)->first();

    if (!$user || !Hash::check($request->password, $user->password)) {
        return back()
            ->withErrors([
                'username' => 'Username atau password salah.',
            ])
            ->onlyInput('username');
    }

    if ($user->role === 'admin') {
        $guard = 'admin';
        $destination = 'admin.dashboard';

    } elseif ($user->role === 'pegawai') {
        $guard = 'pegawai';
        $destination = 'pegawai.dashboard';

    } else {
        return back()->withErrors([
            'username' => 'Role akun tidak dikenali.',
        ]);
    }

    Auth::guard($guard)->login($user);

    $request->session()->regenerate();

    return redirect()->route($destination);

})->name('login.process');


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

        $totalDokumen = Kegiatan::count();

        $jumlahSuratTugas = Kegiatan::where(
            'jenis_keperluan',
            'surat_tugas'
        )->count();

        $jumlahSppd = Kegiatan::where(
            'jenis_keperluan',
            'perjalanan_dinas'
        )->count();

        $jumlahLaporan = Kegiatan::where(
            'jenis_keperluan',
            'laporan_hasil'
        )->count();

        $jumlahPyd = Kegiatan::where(
            'jenis_keperluan',
            'hasil_pyd'
        )->count();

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


    // EDIT JADWAL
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
    // MANAJEMEN AKUN
    // =================================================

    Route::get('/admin/manajemen-akun', function () {

        $pegawaiSudahMemilikiAkun = User::whereNotNull('pegawai_id')
            ->pluck('pegawai_id')
            ->toArray();

        $pegawaiBelumMemilikiAkun = Pegawai::whereNotIn(
            'id',
            $pegawaiSudahMemilikiAkun
        )->orderBy('nama')->get();

        $akun = User::with('pegawai')->orderBy('name')->get();

        return view('admin.manajemen-akun', compact(
            'pegawaiBelumMemilikiAkun',
            'akun'
        ));

    })->name('admin.manajemen-akun');


    // TAMBAH AKUN PEGAWAI
    Route::post('/admin/manajemen-akun', function (Request $request) {

        $request->validate([
            'pegawai_id' => 'required|exists:pegawai,id|unique:users,pegawai_id',
            'username' => 'required|string|max:255|unique:users,email',
            'password' => 'required|string|min:8',
        ], [
            'pegawai_id.required' => 'Silakan pilih pegawai.',
            'pegawai_id.unique' => 'Pegawai tersebut sudah memiliki akun.',
            'username.required' => 'Username wajib diisi.',
            'username.unique' => 'Username sudah digunakan.',
            'password.min' => 'Password minimal 8 karakter.',
        ]);

        $pegawai = Pegawai::findOrFail($request->pegawai_id);

        User::create([
            'name' => $pegawai->nama,
            'email' => $request->username,
            'password' => $request->password,
            'username_changed_at' => now(),
            'password_changed_at' => now(),
            'role' => 'pegawai',
            'pegawai_id' => $pegawai->id,
        ]);

        return redirect()
            ->route('admin.manajemen-akun')
            ->with('success', 'Akun pegawai berhasil dibuat.');

    })->name('admin.manajemen-akun.store');


    // EDIT / UPDATE AKUN
    Route::put('/admin/manajemen-akun/{user}', function (
        Request $request,
        User $user
    ) {

        $admin = Auth::guard('admin')->user();

        abort_unless(
            $user->role === 'pegawai' ||
            ($user->role === 'admin' && $user->id === $admin->id),
            403
        );

        $request->validate([
            'username' => 'required|string|max:255|unique:users,email,' . $user->id,
            'password' => 'nullable|string|min:8',
        ], [
            'username.required' => 'Username wajib diisi.',
            'username.unique' => 'Username sudah digunakan.',
            'password.min' => 'Password minimal 8 karakter.',
        ]);

        if ($user->email !== $request->username) {
            $user->email = $request->username;
            $user->username_changed_at = now();
        }

        if ($request->filled('password')) {
            $user->password = $request->password;
            $user->password_changed_at = now();
        }

        $user->save();

        return redirect()
            ->route('admin.manajemen-akun')
            ->with(
                'success',
                $user->role === 'admin'
                    ? 'Akun Admin Anda berhasil diperbarui.'
                    : 'Akun pegawai berhasil diperbarui.'
            );

    })->name('admin.manajemen-akun.update');


    // HAPUS AKUN
    Route::delete('/admin/manajemen-akun/{user}', function (
        Request $request,
        User $user
    ) {

        $admin = Auth::guard('admin')->user();

        $hapusAkunSendiri = (
            $user->role === 'admin' &&
            $user->id === $admin->id
        );

        abort_unless(
            $user->role === 'pegawai' || $hapusAkunSendiri,
            403
        );

        // Jangan menghapus admin terakhir.
        if (
            $hapusAkunSendiri &&
            User::where('role', 'admin')
                ->where('id', '!=', $admin->id)
                ->doesntExist()
        ) {
            return redirect()
                ->route('admin.manajemen-akun')
                ->withErrors([
                    'akun' => 'Akun Admin ini tidak dapat dihapus karena merupakan satu-satunya akun Admin. Buat akun Admin pengganti terlebih dahulu.'
                ]);
        }

        if ($hapusAkunSendiri) {

            Auth::guard('admin')->logout();

            $user->delete();

            return redirect()
                ->route('login')
                ->with(
                    'success',
                    'Akun Admin Anda berhasil dihapus. Silakan login menggunakan akun Admin lain.'
                );
        }

        $user->delete();

        return redirect()
            ->route('admin.manajemen-akun')
            ->with('success', 'Akun pegawai berhasil dihapus.');

    })->name('admin.manajemen-akun.destroy');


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
// ROUTE PEGAWAI
// =====================================================

Route::middleware(['auth:pegawai'])->group(function () {


    // =================================================
    // DASHBOARD PEGAWAI
    // =================================================

    Route::get('/pegawai/dashboard', function () {

        $pegawai = Auth::guard('pegawai')->user();

        abort_unless($pegawai && $pegawai->role === 'pegawai', 403);

        $pegawaiId = $pegawai->pegawai_id;

        abort_unless(
            $pegawaiId,
            403,
            'Akun belum terhubung dengan data pegawai.'
        );

        $jumlahSuratTugas = Kegiatan::whereHas(
            'pegawai',
            function ($query) use ($pegawaiId) {
                $query->where('pegawai.id', $pegawaiId);
            }
        )->where('jenis_keperluan', 'surat_tugas')->count();


        $jumlahSppd = Kegiatan::whereHas(
            'pegawai',
            function ($query) use ($pegawaiId) {
                $query->where('pegawai.id', $pegawaiId);
            }
        )->where('jenis_keperluan', 'perjalanan_dinas')->count();


        $jumlahPyd = Kegiatan::whereHas(
            'pegawai',
            function ($query) use ($pegawaiId) {
                $query->where('pegawai.id', $pegawaiId);
            }
        )->where('jenis_keperluan', 'hasil_pyd')->count();


        return view('pegawai.dashboard', compact(
            'jumlahSuratTugas',
            'jumlahSppd',
            'jumlahPyd'
        ));

    })->name('pegawai.dashboard');


    // =================================================
    // JADWAL PEGAWAI (HANYA MELIHAT)
    // =================================================

    Route::get('/pegawai/jadwal-pegawai', [
        JadwalDinasController::class,
        'pegawaiIndex'
    ])->name('pegawai.jadwal-pegawai');


    // UNDUH SURAT PEGAWAI
    Route::get(
        '/pegawai/jadwal-pegawai/{kegiatan}/unduh-surat',
        function (Kegiatan $kegiatan) {

            $pegawai = Auth::guard('pegawai')->user();

            abort_unless(
                $pegawai && $pegawai->role === 'pegawai',
                403
            );

            abort_unless(
                $pegawai->pegawai_id,
                403,
                'Akun belum terhubung dengan data pegawai.'
            );

            abort_unless(
                $kegiatan->pegawai()
                    ->where('pegawai.id', $pegawai->pegawai_id)
                    ->exists(),
                403
            );

            return app(JadwalDinasController::class)
                ->unduhSurat($kegiatan);

        }
    )->name('pegawai.jadwal-pegawai.unduh-surat');


    // =================================================
    // GANTI USERNAME PEGAWAI
    // =================================================

    Route::put('/pegawai/ganti-username', function (Request $request) {

        $user = Auth::guard('pegawai')->user();

        $data = $request->validate([
            'username' => 'required|string|min:3|max:255|unique:users,email,' . $user->id,
            'password_lama' => 'required|string',
        ], [
            'username.required' => 'Username baru wajib diisi.',
            'username.min' => 'Username minimal 3 karakter.',
            'username.unique' => 'Username sudah digunakan akun lain.',
            'password_lama.required' => 'Masukkan password saat ini untuk konfirmasi.',
        ]);

        if (!Hash::check($data['password_lama'], $user->password)) {
            return back()
                ->withErrors([
                    'password_lama' => 'Password saat ini tidak sesuai.'
                ])
                ->withInput();
        }

        $user->email = $data['username'];
        $user->username_changed_at = now();
        $user->save();

        return redirect()
            ->route('pegawai.ganti-password')
            ->with('success', 'Username berhasil diperbarui.');

    })->name('pegawai.ganti-username.update');


    // =================================================
    // GANTI PASSWORD PEGAWAI
    // =================================================

    Route::get('/pegawai/ganti-password', function () {
        return view('pegawai.ganti-password');
    })->name('pegawai.ganti-password');


    Route::put('/pegawai/ganti-password', function (Request $request) {

        $user = Auth::guard('pegawai')->user();

        $data = $request->validate([
            'password_lama' => 'required|string',
            'password' => 'required|string|min:8|confirmed',
        ], [
            'password.min' => 'Password baru minimal 8 karakter.',
            'password.confirmed' => 'Konfirmasi password baru tidak sama.',
        ]);

        if (!Hash::check($data['password_lama'], $user->password)) {
            return back()->withErrors([
                'password_lama' => 'Password lama tidak sesuai.'
            ]);
        }

        $user->password = $data['password'];
        $user->password_changed_at = now();
        $user->save();

        return redirect()
            ->route('pegawai.ganti-password')
            ->with('success', 'Password berhasil diperbarui.');

    })->name('pegawai.ganti-password.update');

});


// =====================================================
// LOGOUT ADMIN
// =====================================================

Route::post('/admin/logout', function () {

    Auth::guard('admin')->logout();

    return redirect()
        ->route('login')
        ->with('success', 'Admin berhasil logout.');

})->middleware('auth:admin')->name('admin.logout');


// =====================================================
// LOGOUT PEGAWAI
// =====================================================

Route::post('/pegawai/logout', function () {

    Auth::guard('pegawai')->logout();

    return redirect()
        ->route('login')
        ->with('success', 'Pegawai berhasil logout.');

})->middleware('auth:pegawai')->name('pegawai.logout');
