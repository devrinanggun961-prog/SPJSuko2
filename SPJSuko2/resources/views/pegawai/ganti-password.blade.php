@extends('layouts.pegawai')

@section('title', 'Pengaturan Akun')
@section('page-title', 'Pengaturan Akun')

@section('content')
<div class="content" style="max-width:620px;">
    <h2>⚙️ Pengaturan Akun</h2>
    <p>Perbarui username atau password akun Anda. Setiap perubahan akan langsung tercatat pada Manajemen Akun admin.</p>

    <div style="padding:14px 16px;background:#f8fafc;border:1px solid #e2e8f0;border-radius:8px;margin:18px 0;">
        <div style="font-size:13px;color:#64748b;">Username saat ini</div>
        <strong style="font-size:17px;color:#123b64;">{{ Auth::user()->email }}</strong>
    </div>

    @if(session('success'))
        <div style="padding:12px 15px;margin:15px 0;background:#ecfdf5;color:#166534;border:1px solid #bbf7d0;border-radius:8px;">{{ session('success') }}</div>
    @endif
    @if($errors->any())
        <div style="padding:12px 15px;margin:15px 0;background:#fef2f2;color:#991b1b;border:1px solid #fecaca;border-radius:8px;">
            <ul style="margin:0;padding-left:20px;">@foreach($errors->all() as $error)<li>{{ $error }}</li>@endforeach</ul>
        </div>
    @endif

    <h3 style="color:#123b64;margin-top:24px;">👤 Ganti Username</h3>
    <form method="POST" action="{{ route('pegawai.ganti-username.update') }}">
        @csrf @method('PUT')
        <div style="margin:18px 0;"><label for="username" style="display:block;margin-bottom:7px;font-weight:600;">Username Baru</label><input id="username" name="username" type="text" required minlength="3" maxlength="255" value="{{ old('username', Auth::user()->email) }}" autocomplete="username" style="width:100%;padding:12px;border:1px solid #d1d5db;border-radius:8px;"></div>
        <div style="margin:18px 0;"><label for="password_lama_username" style="display:block;margin-bottom:7px;font-weight:600;">Password Saat Ini (konfirmasi)</label><input id="password_lama_username" name="password_lama" type="password" required autocomplete="current-password" style="width:100%;padding:12px;border:1px solid #d1d5db;border-radius:8px;"></div>
        <button type="submit" style="padding:11px 18px;background:#2563eb;color:#fff;border:0;border-radius:8px;font-weight:600;cursor:pointer;">Simpan Username</button>
    </form>

    <hr style="border:0;border-top:1px solid #e5e7eb;margin:28px 0;">
    <h3 style="color:#123b64;">🔐 Ganti Password</h3>
    <p>Gunakan password baru minimal 8 karakter.</p>
    <form method="POST" action="{{ route('pegawai.ganti-password.update') }}">
        @csrf @method('PUT')
        <div style="margin:18px 0;"><label for="password_lama" style="display:block;margin-bottom:7px;font-weight:600;">Password Lama</label><input id="password_lama" name="password_lama" type="password" required autocomplete="current-password" style="width:100%;padding:12px;border:1px solid #d1d5db;border-radius:8px;"></div>
        <div style="margin:18px 0;"><label for="password" style="display:block;margin-bottom:7px;font-weight:600;">Password Baru</label><input id="password" name="password" type="password" required minlength="8" autocomplete="new-password" style="width:100%;padding:12px;border:1px solid #d1d5db;border-radius:8px;"></div>
        <div style="margin:18px 0;"><label for="password_confirmation" style="display:block;margin-bottom:7px;font-weight:600;">Konfirmasi Password Baru</label><input id="password_confirmation" name="password_confirmation" type="password" required minlength="8" autocomplete="new-password" style="width:100%;padding:12px;border:1px solid #d1d5db;border-radius:8px;"></div>
        <button type="submit" style="padding:12px 20px;background:#123b64;color:#fff;border:0;border-radius:8px;font-weight:600;cursor:pointer;">Simpan Password Baru</button>
    </form>
</div>
@endsection