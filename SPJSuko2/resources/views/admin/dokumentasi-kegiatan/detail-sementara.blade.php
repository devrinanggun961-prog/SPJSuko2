
@extends('layouts.admin')

@section('title', $label)
@section('page-title', $label)

@section('content')

<div class="content">

    <h2>📄 {{ $label }}</h2>

    <p>Detail dokumen perjalanan dinas pegawai.</p>

    <div class="table-wrap" style="padding:20px;">

        <table>
            <tr>
                <th style="width:220px;">Nama Pegawai</th>
                <td>{{ $pegawai->nama }}</td>
            </tr>

            <tr>
                <th>Nama Kegiatan</th>
                <td>{{ $kegiatan->nama_kegiatan }}</td>
            </tr>

            <tr>
                <th>Tanggal</th>
                <td>{{ \Carbon\Carbon::parse($kegiatan->tanggal)->format('d F Y') }}</td>
            </tr>

            <tr>
                <th>Waktu</th>
                <td>{{ $kegiatan->jam }}</td>
            </tr>

            <tr>
                <th>Shift</th>
                <td>{{ $kegiatan->shift }}</td>
            </tr>

            <tr>
                <th>Lokasi Tujuan</th>
                <td>{{ $kegiatan->lokasi }}</td>
            </tr>

            <tr>
                <th>Maksud Kegiatan</th>
                <td>{{ $kegiatan->maksud ?: '-' }}</td>
            </tr>

            <tr>
                <th>Keterangan</th>
                <td>{{ $kegiatan->keterangan }}</td>
            </tr>
        </table>

    </div>

    <div style="margin-top:20px; display:flex; gap:10px;">

        <a href="{{ route('admin.dokumentasi-kegiatan') }}"
           style="
                padding:10px 16px;
                background:#e5e7eb;
                color:#333;
                border-radius:6px;
                text-decoration:none;
           ">
            ← Kembali
        </a>

        <a href="{{ route('admin.dokumen-digital.download', [
            $kegiatan->id,
            $pegawai->id,
            $jenis
        ]) }}"
           style="
                padding:10px 16px;
                background:#176437;
                color:white;
                border-radius:6px;
                text-decoration:none;
           ">
            ⬇ Unduh PDF
        </a>

    </div>

</div>

@endsection
