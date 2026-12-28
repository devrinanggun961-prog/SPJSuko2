
@extends('layouts.admin')

@section('title', 'Manajemen Akun')
@section('page-title', 'Manajemen Akun')

@section('content')

{{-- CSS TOM SELECT --}}
<link href="https://cdn.jsdelivr.net/npm/tom-select@2.4.3/dist/css/tom-select.css" rel="stylesheet">

<style>
    .ts-wrapper {
        margin-top: 6px;
    }

    .ts-control {
        padding: 10px !important;
        border: 1px solid #ccc !important;
        border-radius: 5px !important;
        box-shadow: none !important;
        font-size: 14px;
    }

    .ts-dropdown {
        border-radius: 5px;
    }

    .ts-dropdown .option {
        padding: 9px 10px;
    }

    .ts-dropdown .active {
        background: #176437;
        color: white;
    }
</style>

<div class="content">

    <h2>👤 Manajemen Akun</h2>
    <p>Halaman pengelolaan akun pengguna Sistem Informasi SPJ Puskesmas Sukoharjo 2.</p>

    {{-- PESAN BERHASIL --}}
    @if(session('success'))
        <div style="background:#d1fae5; color:#065f46; padding:12px 15px; border-radius:6px; margin-bottom:15px;">
            {{ session('success') }}
        </div>
    @endif

    {{-- PESAN ERROR --}}
    @if($errors->any())
        <div style="background:#fee2e2; color:#991b1b; padding:12px 15px; border-radius:6px; margin-bottom:15px;">
            <ul style="margin:0; padding-left:20px;">
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    {{-- FORM TAMBAH AKUN --}}
    <div class="table-wrap" style="padding:20px; margin-bottom:25px;">

        <h3 style="margin-top:0;">Tambah Akun Pegawai</h3>

        <form action="{{ route('admin.manajemen-akun.store') }}" method="POST">
            @csrf

            {{-- NAMA PEGAWAI --}}
            <div style="margin-bottom:15px;">
                <label for="pegawai_id">Nama Pegawai</label>

                <select name="pegawai_id" id="pegawai_id" required
                    style="width:100%;">

                    <option value="">-- Pilih Pegawai --</option>

                    @foreach($pegawaiBelumMemilikiAkun as $pegawai)
                        <option value="{{ $pegawai->id }}"
                            {{ old('pegawai_id') == $pegawai->id ? 'selected' : '' }}>
                            {{ $pegawai->nama }}
                        </option>
                    @endforeach

                </select>
            </div>

            {{-- USERNAME --}}
            <div style="margin-bottom:15px;">
                <label>Username</label>

                <input type="text"
                    name="username"
                    value="{{ old('username') }}"
                    placeholder="Masukkan username"
                    required
                    style="width:100%; padding:10px; margin-top:6px; border:1px solid #ccc; border-radius:5px; box-sizing:border-box;">
            </div>

            {{-- PASSWORD --}}
            <div style="margin-bottom:15px;">
                <label>Password</label>

                <div style="position:relative; margin-top:6px;">

                    <input type="password"
                        name="password"
                        id="passwordTambah"
                        placeholder="Masukkan password"
                        required
                        style="width:100%; padding:10px 45px 10px 10px; border:1px solid #ccc; border-radius:5px; box-sizing:border-box;">

                    <button type="button"
                        onclick="togglePassword('passwordTambah', this)"
                        style="position:absolute; right:10px; top:50%; transform:translateY(-50%); border:none; background:none; cursor:pointer; font-size:18px;"
                        title="Lihat password">
                        <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M2 12s3.6-7 10-7 10 7 10 7-3.6 7-10 7-10-7-10-7Z"/><circle cx="12" cy="12" r="3"/></svg>
                    </button>

                </div>

                <small style="color:#64748b;">
                    Password minimal 8 karakter.
                </small>
            </div>

            <button type="submit"
                style="background:#176437; color:white; padding:10px 18px; border:none; border-radius:5px; cursor:pointer;">
                + Buat Akun
            </button>

        </form>
    </div>

    {{-- DAFTAR AKUN PENGGUNA --}}
    <div class="table-wrap">

        <h3 style="padding:15px 15px 0;">
            Daftar Akun Pengguna
        </h3>
        <p style="padding:0 15px;color:#64748b;font-size:13px;">Perubahan username dan password yang dilakukan pegawai maupun admin akan tercatat otomatis di sini. Password asli tidak ditampilkan demi keamanan.</p>

        <div style="overflow-x:auto; padding:0 15px 15px;">

            <table style="width:100%; border-collapse:collapse;">

                <thead>
                    <tr>
                        <th>No</th>
                        <th>Nama Pengguna</th>
                        <th>Username</th>
                        <th>Password</th>
                        <th>Username Terakhir Diubah</th>
                        <th>Password Terakhir Diubah</th>
                        <th>Role</th>
                        <th>Aksi</th>
                    </tr>
                </thead>

                <tbody>

                    @forelse($akun as $index => $user)
                        <tr>

                            <td>{{ $index + 1 }}</td>

                            <td>{{ $user->name }}</td>

                            <td>{{ $user->email }}</td>

                            {{-- PASSWORD --}}
                            <td style="color:#64748b;">
                                Tersimpan
                            </td>

                            <td style="font-size:12px;color:#64748b;">
                                {{ $user->username_changed_at ? $user->username_changed_at->format('d/m/Y H:i') : 'Belum ada catatan' }}
                            </td>

                            <td style="font-size:12px;color:#64748b;">
                                {{ $user->password_changed_at ? $user->password_changed_at->format('d/m/Y H:i') : 'Belum ada catatan' }}
                            </td>

                            {{-- ROLE --}}
                            <td>
                                {{ ucfirst($user->role) }}
                            </td>

                            {{-- AKSI --}}
                            <td style="white-space:nowrap;">

                                @if($user->role === 'pegawai' || ($user->role === 'admin' && $user->id === auth()->id()))

                                    <button type="button"
                                        class="btn-edit-akun"
                                        data-name="{{ $user->name }}"
                                        data-username="{{ $user->email }}"
                                        data-url="{{ route('admin.manajemen-akun.update', $user->id) }}"
                                        style="background:#2563eb; color:white; padding:7px 12px; border:none; border-radius:5px; cursor:pointer;">
                                        ✏️ Edit
                                    </button>

                                    <form action="{{ route('admin.manajemen-akun.destroy', $user->id) }}"
                                        method="POST"
                                        style="display:inline;"
                                        onsubmit="return confirm('{{ $user->role === 'admin' ? 'PERINGATAN: Anda akan menghapus akun Admin sendiri dan otomatis keluar dari aplikasi. Lanjutkan?' : 'Yakin ingin menghapus akun pegawai ini?' }}')">

                                        @csrf
                                        @method('DELETE')

                                        <button type="submit"
                                            style="background:#dc2626; color:white; padding:7px 12px; border:none; border-radius:5px; cursor:pointer;">
                                            🗑 {{ $user->role === 'admin' ? 'Hapus Akun Saya' : 'Hapus' }}
                                        </button>

                                    </form>

                                @else

                                    <span style="color:#64748b;">
                                        Akun Admin Lain
                                    </span>

                                @endif

                            </td>

                        </tr>

                    @empty
                        <tr>
                            <td colspan="8" style="text-align:center; padding:20px;">
                                Belum ada data akun pengguna.
                            </td>
                        </tr>
                    @endforelse

                </tbody>
            </table>

        </div>
    </div>

</div>

{{-- MODAL EDIT AKUN PEGAWAI --}}
<div id="modalEditAkun"
    style="display:none; position:fixed; inset:0; background:rgba(0,0,0,.5); z-index:9999; align-items:center; justify-content:center; padding:15px;">

    <div style="background:white; width:100%; max-width:480px; border-radius:10px; padding:25px; box-sizing:border-box;">

        <div style="display:flex; justify-content:space-between; align-items:center; margin-bottom:20px;">

            <h3 style="margin:0;">
                ✏️ Edit Akun
            </h3>

            <button type="button"
                onclick="tutupModalEdit()"
                style="border:none; background:none; font-size:24px; cursor:pointer;">
                &times;
            </button>

        </div>

        <form id="formEditAkun" method="POST">

            @csrf
            @method('PUT')

            {{-- NAMA PEGAWAI --}}
            <div style="margin-bottom:15px;">
                <label>Nama Pegawai</label>

                <input type="text"
                    id="editNama"
                    readonly
                    style="width:100%; padding:10px; margin-top:6px; border:1px solid #ccc; border-radius:5px; background:#f3f4f6; box-sizing:border-box;">
            </div>

            {{-- USERNAME --}}
            <div style="margin-bottom:15px;">
                <label>Username</label>

                <input type="text"
                    name="username"
                    id="editUsername"
                    required
                    style="width:100%; padding:10px; margin-top:6px; border:1px solid #ccc; border-radius:5px; box-sizing:border-box;">
            </div>

            {{-- PASSWORD LAMA --}}
            <div style="margin-bottom:15px;">
                <label>Password Lama</label>

                <input type="text"
                    value="Password tersimpan"
                    readonly
                    style="width:100%; padding:10px; margin-top:6px; border:1px solid #ccc; border-radius:5px; background:#f3f4f6; box-sizing:border-box;">

                <small style="color:#64748b;">
                    Password lama tidak dapat ditampilkan kembali karena tersimpan dalam bentuk hash.
                </small>
            </div>

            {{-- PASSWORD BARU --}}
            <div style="margin-bottom:8px;">
                <label>Password Baru</label>

                <div style="position:relative; margin-top:6px;">

                    <input type="password"
                        name="password"
                        id="passwordEdit"
                        placeholder="Masukkan password baru"
                        style="width:100%; padding:10px 45px 10px 10px; border:1px solid #ccc; border-radius:5px; box-sizing:border-box;">

                    <button type="button"
                        onclick="togglePassword('passwordEdit', this)"
                        style="position:absolute; right:10px; top:50%; transform:translateY(-50%); border:none; background:none; cursor:pointer; font-size:18px;"
                        title="Lihat password">
                        <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M2 12s3.6-7 10-7 10 7 10 7-3.6 7-10 7-10-7-10-7Z"/><circle cx="12" cy="12" r="3"/></svg>
                    </button>

                </div>

                <small style="color:#64748b;">
                    Kosongkan jika tidak ingin mengganti password.
                    Minimal 8 karakter jika diisi.
                </small>
            </div>

            {{-- TOMBOL MODAL --}}
            <div style="display:flex; justify-content:flex-end; gap:10px; margin-top:25px;">

                <button type="button"
                    onclick="tutupModalEdit()"
                    style="background:#e5e7eb; color:#333; padding:10px 16px; border:none; border-radius:5px; cursor:pointer;">
                    Batal
                </button>

                <button type="submit"
                    style="background:#176437; color:white; padding:10px 16px; border:none; border-radius:5px; cursor:pointer;">
                    Simpan Perubahan
                </button>

            </div>

        </form>
    </div>
</div>

{{-- JAVASCRIPT TOM SELECT --}}
<script src="https://cdn.jsdelivr.net/npm/tom-select@2.4.3/dist/js/tom-select.complete.min.js"></script>

<script>

// DROPDOWN NAMA PEGAWAI YANG BISA DIKETIK
document.addEventListener('DOMContentLoaded', function () {

    new TomSelect('#pegawai_id', {
        create: false,
        placeholder: '-- Ketik nama pegawai --',
        searchField: ['text'],
        sortField: {
            field: 'text',
            direction: 'asc'
        },
        allowEmptyOption: true
    });

});


// IKON MATA UNTUK LIHAT DAN SEMBUNYIKAN PASSWORD
function ikonMata(terbuka) {
    if (terbuka) {
        return `<svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M2 12s3.6-7 10-7 10 7 10 7-3.6 7-10 7-10-7-10-7Z"/><circle cx="12" cy="12" r="3"/></svg>`;
    }
    return `<svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M3 3l18 18"/><path d="M10.6 10.6a2 2 0 0 0 2.8 2.8"/><path d="M9.9 5.2A10.8 10.8 0 0 1 12 5c6.4 0 10 7 10 7a14.7 14.7 0 0 1-3 3.8"/><path d="M6.2 6.2C3.5 8 2 12 2 12s3.6 7 10 7a10.5 10.5 0 0 0 4-.8"/></svg>`;
}

function togglePassword(id, tombol) {

    const input = document.getElementById(id);

    if (input.type === 'password') {
        input.type = 'text';
        tombol.innerHTML = ikonMata(false);
        tombol.title = 'Sembunyikan password';
    } else {
        input.type = 'password';
        tombol.innerHTML = ikonMata(true);
        tombol.title = 'Lihat password';
    }
}


// BUKA MODAL EDIT
function bukaModalEdit(nama, username, url) {

    document.getElementById('editNama').value = nama;
    document.getElementById('editUsername').value = username;
    document.getElementById('passwordEdit').value = '';
    document.getElementById('formEditAkun').action = url;

    document.getElementById('passwordEdit').type = 'password';

    const tombolMata = document.querySelector(
        '#passwordEdit + button'
    );

    if (tombolMata) {
        tombolMata.innerHTML = ikonMata(true);
    }

    document.getElementById('modalEditAkun').style.display = 'flex';
}


// TUTUP MODAL EDIT
function tutupModalEdit() {

    document.getElementById('modalEditAkun').style.display = 'none';

    document.getElementById('passwordEdit').value = '';

}


// EVENT TOMBOL EDIT
document.querySelectorAll('.btn-edit-akun').forEach(function(tombol) {

    tombol.addEventListener('click', function() {

        bukaModalEdit(
            this.dataset.name,
            this.dataset.username,
            this.dataset.url
        );

    });

});


// TUTUP MODAL JIKA KLIK BAGIAN LUAR
document.getElementById('modalEditAkun').addEventListener('click', function(event) {

    if (event.target === this) {
        tutupModalEdit();
    }

});

</script>

@endsection
