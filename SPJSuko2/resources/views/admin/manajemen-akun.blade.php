
@extends('layouts.admin')

@section('title', 'Manajemen Akun')
@section('page-title', 'Manajemen Akun')

@section('content')

<div class="content">
    <h2>👤 Manajemen Akun</h2>
    <p>Halaman pengelolaan akun pengguna Sistem Informasi SPJ Puskesmas Sukoharjo 2.</p>

    <div class="table-wrap">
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
                <tr>
                    <td colspan="4" style="text-align:center;">
                        Belum ada data akun pengguna.
                    </td>
                </tr>
            </tbody>
        </table>
    </div>
</div>

@endsection
