
@extends('layouts.admin')

@section('title', 'Monitoring Kegiatan')
@section('page-title', 'Monitoring Kegiatan')

@section('content')

<div class="content">
    <h2>📊 Monitoring Kegiatan</h2>
    <p>Halaman untuk memantau pelaksanaan kegiatan dan tugas pegawai.</p>

    <div class="table-wrap">
        <table>
            <thead>
                <tr>
                    <th>No</th>
                    <th>Nama Kegiatan</th>
                    <th>Tanggal</th>
                    <th>Pelaksana</th>
                    <th>Status</th>
                </tr>
            </thead>
            <tbody>
                <tr>
                    <td colspan="5" style="text-align:center;">
                        Belum ada kegiatan yang dimonitor.
                    </td>
                </tr>
            </tbody>
        </table>
    </div>
</div>

@endsection
