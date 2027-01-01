@extends('layouts.admin')

@section('title', 'Pengaturan Akun')
@section('page-title', 'Pengaturan Akun')

@section('content')

<style>
    .pengaturan-akun { background: #fff; border: 1px solid #e8edf2; border-radius: 12px; padding: 25px; box-shadow: 0 2px 8px rgba(0,0,0,.04); }
    .pengaturan-akun h2 { color: #123b64; font-size: 23px; margin: 0 0 18px; }
    .akun-profil { border: 1px solid #e0e7ef; border-radius: 11px; padding: 20px 22px; margin-bottom: 18px; }
    .akun-identitas { display: flex; gap: 15px; align-items: center; padding-bottom: 17px; border-bottom: 1px solid #e5e7eb; }
    .akun-avatar { width: 58px; height: 58px; border-radius: 50%; background: #e9f0f8; color: #123b64; display: flex; align-items: center; justify-content: center; font-size: 24px; font-weight: 700; flex-shrink: 0; }
    .akun-identitas h3 { color: #123b64; margin: 0 0 6px; font-size: 18px; overflow-wrap: anywhere; }
    .akun-role { font-size: 12px; font-weight: 600; color: #167344; background: #e4f4e9; padding: 4px 9px; border-radius: 5px; display: inline-block; }
    .akun-info { margin: 0; }
    .akun-info > div { display: grid; grid-template-columns: minmax(125px, 1fr) minmax(0, 2fr); gap: 15px; padding: 13px 0; border-bottom: 1px solid #e5e7eb; align-items: center; }
    .akun-info > div:last-child { border-bottom: 0; padding-bottom: 0; }
    .akun-info dt { color: #64748b; font-size: 13px; }
    .akun-info dd { margin: 0; color: #263445; font-weight: 600; font-size: 14px; overflow-wrap: anywhere; }
    .akun-info .akun-date { font-size: 13px; font-weight: 400; color: #64748b; }
    .akun-notice { padding: 12px 15px; border-radius: 7px; background: #d1fae5; color: #065f46; font-size: 13px; margin-bottom: 18px; }
    .akun-panel { border: 1px solid #dce4ec; border-radius: 9px; margin-top: 14px; overflow: hidden; }
    .akun-panel summary { display: flex; align-items: center; justify-content: space-between; gap: 12px; list-style: none; cursor: pointer; padding: 15px 18px; font-size: 14px; font-weight: 600; color: #fff; background: #1e5b91; }
    .akun-panel summary:hover { background: #123b64; }
    .akun-panel summary::-webkit-details-marker { display: none; }
    .akun-panel summary::after { content: '+'; font-size: 19px; color: #fff; line-height: 1; font-weight: 500; }
    .akun-panel[open] summary::after { content: '−'; }
    .akun-panel[open] summary { border-bottom: 1px solid #dce4ec; }
    .akun-form { padding: 18px; }
    .akun-form label { display: block; color: #334155; font-weight: 600; font-size: 13px; margin: 0 0 7px; }
    .akun-field { margin-bottom: 16px; }
    .akun-field input { width: 100%; min-width: 0; height: 42px; border: 1px solid #d1dae4; border-radius: 7px; padding: 10px 12px; font-size: 13px; color: #263445; background: #fff; }
    .akun-field input:focus { outline: 2px solid #b9d5ee; border-color: #1e5b91; }
    .akun-password { position: relative; }
    .akun-password input { padding-right: 48px; }
    .akun-show-password { position: absolute; right: 7px; top: 50%; transform: translateY(-50%); background: none; border: 0; border-radius: 5px; color: #1e5b91; width: 34px; height: 34px; padding: 7px; display: flex; align-items: center; justify-content: center; cursor: pointer; }
    .akun-show-password:hover { background: #e9f0f8; }
    .akun-show-password svg { width: 20px; height: 20px; display: block; flex-shrink: 0; }
    .akun-show-password .akun-eye-open { display: none; }
    .akun-show-password[aria-pressed="true"] .akun-eye-open { display: block; }
    .akun-show-password[aria-pressed="true"] .akun-eye-closed { display: none; }
    .akun-hint { color: #64748b; font-size: 12px; margin: 6px 0 0; }
    .akun-error { background: #fef2f2; color: #b91c1c; padding: 12px 15px; border-radius: 7px; margin-bottom: 16px; font-size: 13px; }
    .akun-error ul { padding: 0 0 0 18px; margin: 0; }
    .akun-error li + li { margin-top: 4px; }
    .akun-save { display: inline-flex; align-items: center; justify-content: center; border: 0; background: #1e5b91; color: white; font-size: 13px; font-weight: 600; border-radius: 7px; padding: 11px 16px; cursor: pointer; }
    .akun-save:hover { background: #123b64; }
    .akun-save:focus-visible, .akun-show-password:focus-visible, .akun-panel summary:focus-visible { outline: 2px solid #2563eb; outline-offset: 2px; }
    .akun-supernote { color: #64748b; font-size: 12px; line-height: 1.6; margin: 16px 0 0; }
    @media(max-width:650px) {
        .pengaturan-akun { padding: 15px; }
        .akun-profil { padding: 15px; }
        .akun-info > div { grid-template-columns: 1fr; gap: 5px; }
        .akun-form { padding: 15px; }
    }
</style>

<section class="pengaturan-akun">
    <h2>Informasi Akun Administrator</h2>

    @if(session('success'))
        <div class="akun-notice" role="status">{{ session('success') }}</div>
    @endif

    <div class="akun-profil">
        <div class="akun-identitas">
            <div class="akun-avatar" aria-hidden="true">{{ mb_strtoupper(mb_substr($admin->name, 0, 1)) }}</div>
            <div>
                <h3>{{ $admin->name }}</h3>
                <span class="akun-role">Administrator</span>
            </div>
        </div>

        <dl class="akun-info">
            <div>
                <dt>Nama</dt>
                <dd>{{ $admin->name }}</dd>
            </div>
            <div>
                <dt>Username</dt>
                <dd>{{ $admin->email }}</dd>
            </div>
            <div>
                <dt>Role</dt>
                <dd>Admin</dd>
            </div>
            <div>
                <dt>Password</dt>
                <dd aria-label="Password tidak ditampilkan">••••••••</dd>
            </div>
            <div>
                <dt>Terakhir ganti password</dt>
                <dd class="akun-date">
                    {{ $admin->password_changed_at ? $admin->password_changed_at->copy()->timezone('Asia/Jakarta')->locale('id')->translatedFormat('d F Y, H:i') . ' WIB' : 'Belum tercatat' }}
                </dd>
            </div>
        </dl>
    </div>

    <details class="akun-panel" @if($errors->profil->any()) open @endif>
        <summary>Edit Profil</summary>
        <form class="akun-form" method="POST" action="{{ route('admin.manajemen-akun.profil') }}">
            @csrf
            @method('PUT')
            @if($errors->profil->any())
                <div class="akun-error" role="alert">
                    <ul>
                        @foreach($errors->profil->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <div class="akun-field">
                <label for="namaAdmin">Nama administrator</label>
                <input type="text" id="namaAdmin" name="name" value="{{ old('name', $admin->name) }}" autocomplete="name" maxlength="255" required>
            </div>
            <div class="akun-field">
                <label for="usernameAdmin">Username</label>
                <input type="text" id="usernameAdmin" name="username" value="{{ old('username', $admin->email) }}" autocomplete="username" minlength="3" maxlength="255" required>
            </div>
            <div class="akun-field">
                <label for="konfirmasiProfil">Password saat ini</label>
                <div class="akun-password">
                    <input type="password" id="konfirmasiProfil" name="current_password" autocomplete="current-password" required>
                    <button type="button" class="akun-show-password" data-password="konfirmasiProfil" aria-label="Tampilkan password" title="Tampilkan password" aria-pressed="false">
                        <svg class="akun-eye-open" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" focusable="false">
                            <path d="M2 12s3.6-7 10-7 10 7 10 7-3.6 7-10 7-10-7-10-7Z"/>
                            <circle cx="12" cy="12" r="3"/>
                        </svg>
                        <svg class="akun-eye-closed" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" focusable="false">
                            <path d="M3 3l18 18M10.6 10.7a2 2 0 0 0 2.7 2.7M9.8 5.2C10.5 5.1 11.2 5 12 5c6.4 0 10 7 10 7a17 17 0 0 1-2.6 3.4M6.1 6.1C3.5 8.1 2 12 2 12s3.6 7 10 7c1.9 0 3.6-.6 5-1.5"/>
                        </svg>
                    </button>
                </div>
                <p class="akun-hint">Masukkan password saat ini untuk mengonfirmasi perubahan profil.</p>
            </div>
            <button class="akun-save" type="submit">Simpan Profil</button>
        </form>
    </details>

    <details class="akun-panel" @if($errors->password->any()) open @endif>
        <summary>Ganti Password</summary>
        <form class="akun-form" method="POST" action="{{ route('admin.manajemen-akun.password') }}">
            @csrf
            @method('PUT')
            @if($errors->password->any())
                <div class="akun-error" role="alert">
                    <ul>
                        @foreach($errors->password->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <div class="akun-field">
                <label for="passwordLama">Password lama</label>
                <div class="akun-password">
                    <input type="password" id="passwordLama" name="current_password" autocomplete="current-password" required>
                    <button type="button" class="akun-show-password" data-password="passwordLama" aria-label="Tampilkan password" title="Tampilkan password" aria-pressed="false">
                        <svg class="akun-eye-open" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" focusable="false">
                            <path d="M2 12s3.6-7 10-7 10 7 10 7-3.6 7-10 7-10-7-10-7Z"/>
                            <circle cx="12" cy="12" r="3"/>
                        </svg>
                        <svg class="akun-eye-closed" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" focusable="false">
                            <path d="M3 3l18 18M10.6 10.7a2 2 0 0 0 2.7 2.7M9.8 5.2C10.5 5.1 11.2 5 12 5c6.4 0 10 7 10 7a17 17 0 0 1-2.6 3.4M6.1 6.1C3.5 8.1 2 12 2 12s3.6 7 10 7c1.9 0 3.6-.6 5-1.5"/>
                        </svg>
                    </button>
                </div>
            </div>
            <div class="akun-field">
                <label for="passwordBaru">Password baru</label>
                <div class="akun-password">
                    <input type="password" id="passwordBaru" name="password" autocomplete="new-password" minlength="8" maxlength="72" required>
                    <button type="button" class="akun-show-password" data-password="passwordBaru" aria-label="Tampilkan password" title="Tampilkan password" aria-pressed="false">
                        <svg class="akun-eye-open" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" focusable="false">
                            <path d="M2 12s3.6-7 10-7 10 7 10 7-3.6 7-10 7-10-7-10-7Z"/>
                            <circle cx="12" cy="12" r="3"/>
                        </svg>
                        <svg class="akun-eye-closed" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" focusable="false">
                            <path d="M3 3l18 18M10.6 10.7a2 2 0 0 0 2.7 2.7M9.8 5.2C10.5 5.1 11.2 5 12 5c6.4 0 10 7 10 7a17 17 0 0 1-2.6 3.4M6.1 6.1C3.5 8.1 2 12 2 12s3.6 7 10 7c1.9 0 3.6-.6 5-1.5"/>
                        </svg>
                    </button>
                </div>
                <p class="akun-hint">Minimal 8 karakter dan berbeda dari password lama.</p>
            </div>
            <div class="akun-field">
                <label for="konfirmasiPassword">Konfirmasi password baru</label>
                <div class="akun-password">
                    <input type="password" id="konfirmasiPassword" name="password_confirmation" autocomplete="new-password" minlength="8" maxlength="72" required>
                    <button type="button" class="akun-show-password" data-password="konfirmasiPassword" aria-label="Tampilkan password" title="Tampilkan password" aria-pressed="false">
                        <svg class="akun-eye-open" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" focusable="false">
                            <path d="M2 12s3.6-7 10-7 10 7 10 7-3.6 7-10 7-10-7-10-7Z"/>
                            <circle cx="12" cy="12" r="3"/>
                        </svg>
                        <svg class="akun-eye-closed" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" focusable="false">
                            <path d="M3 3l18 18M10.6 10.7a2 2 0 0 0 2.7 2.7M9.8 5.2C10.5 5.1 11.2 5 12 5c6.4 0 10 7 10 7a17 17 0 0 1-2.6 3.4M6.1 6.1C3.5 8.1 2 12 2 12s3.6 7 10 7c1.9 0 3.6-.6 5-1.5"/>
                        </svg>
                    </button>
                </div>
            </div>
            <button class="akun-save" type="submit">Simpan Password</button>
        </form>
    </details>

    <p class="akun-supernote">Pegawai tidak lagi memerlukan akun untuk mengakses portal jadwal. Data pegawai dikelola melalui menu Data Pegawai.</p>
</section>

<script>
    document.querySelectorAll('[data-password]').forEach(function (button) {
        button.addEventListener('click', function () {
            const input = document.getElementById(button.dataset.password);
            if (!input) return;
            const tampil = input.type === 'password';
            input.type = tampil ? 'text' : 'password';
            button.setAttribute('aria-pressed', String(tampil));
            button.setAttribute('aria-label', tampil ? 'Sembunyikan password' : 'Tampilkan password');
            button.title = tampil ? 'Sembunyikan password' : 'Tampilkan password';
        });
    });
</script>

@endsection
