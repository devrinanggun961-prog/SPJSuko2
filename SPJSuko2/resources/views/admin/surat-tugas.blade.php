
@extends('layouts.admin')

@section('title', 'Surat Perintah Tugas')
@section('page-title', 'Surat Perintah Tugas')

@section('content')

<div class="content">
    <h2>📄 Surat Perintah Tugas</h2>
    <p>Halaman untuk mengelola surat perintah tugas Puskesmas Sukoharjo 2.</p>

    <div class="table-wrap">
        <table>
            <thead>
                <tr>
                    <th>No</th>
                    <th>Nomor Surat</th>
                    <th>Tanggal</th>
                    <th>Nama Pegawai</th>
                    <th>Kegiatan</th>
                    <th>Status</th>
                </tr>
            </thead>
            <tbody>
                <tr>
                    <td colspan="6" style="text-align:center;">
                        Belum ada data surat perintah tugas.
                    </td>
                </tr>
            </tbody>
        </table>
    </div>
</div>

@endsection
