
@extends('layouts.admin')

@section('title', 'Manajemen Akun')
@section('page-title', 'Manajemen Akun')

@section('content')

<div class="content">

    <h2>👤 Manajemen Akun</h2>
    <p>Halaman pengelolaan akun pengguna Sistem Informasi SPJ Puskesmas Sukoharjo 2.</p>

    @if(session('success'))
        <div style="background:#d1fae5; color:#065f46; padding:12px 15px; border-radius:6px; margin-bottom:15px;">
            {{ session('success') }}
        </div>
    @endif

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

            <div style="margin-bottom:15px;">
                <label>Nama Pegawai</label>
                <select name="pegawai_id" required
                    style="width:100%; padding:10px; margin-top:6px; border:1px solid #ccc; border-radius:5px;">
                    <option value="">-- Pilih Pegawai --</option>

                    @foreach($pegawaiBelumMemilikiAkun as $pegawai)
                        <option value="{{ $pegawai->id }}" {{ old('pegawai_id') == $pegawai->id ? 'selected' : '' }}>
                            {{ $pegawai->nama }}
                        </option>
                    @endforeach
                </select>
            </div>

            <div style="margin-bottom:15px;">
                <label>Username</label>
                <input type="text" name="username" value="{{ old('username') }}"
                    placeholder="Masukkan username"
                    required
                    style="width:100%; padding:10px; margin-top:6px; border:1px solid #ccc; border-radius:5px;">
            </div>

            <div style="margin-bottom:15px;">
                <label>Password</label>
                <input type="password" name="password"
                    placeholder="Masukkan password"
                    required
                    style="width:100%; padding:10px; margin-top:6px; border:1px solid #ccc; border-radius:5px;">
            </div>

            <button type="submit"
                style="background:#176437; color:white; padding:10px 18px; border:none; border-radius:5px; cursor:pointer;">
                + Buat Akun
            </button>
        </form>
    </div>

    {{-- DAFTAR AKUN --}}
    <div class="table-wrap">
        <h3 style="padding:15px 15px 0;">Daftar Akun Pengguna</h3>

        <table>
            <thead>
                <tr>
                    <th>No</th>
                    <th>Nama Pengguna</th>
                    <th>Username</th>
                    <th>Role</th>
                </tr>
            </thead>

            <tbody>
                @forelse($akun as $index => $user)
                    <tr>
                        <td>{{ $index + 1 }}</td>
                        <td>{{ $user->name }}</td>
                        <td>{{ $user->email }}</td>
                        <td>{{ ucfirst($user->role) }}</td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="4" style="text-align:center;">
                            Belum ada data akun pengguna.
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

</div>

@endsection
