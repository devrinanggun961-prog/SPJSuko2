@extends('layouts.admin')

@section('title', 'Detail Dokumen')
@section('page-title', 'Detail Dokumen')

@section('content')

\<div class="content">
&#x20;   \<h2>Detail Dokumen\</h2>
&#x20;   \<p>Informasi dokumen perjalanan dinas pegawai.\</p>

```
<div style="background:white; padding:25px; border-radius:10px; margin-top:20px;">
    <table style="width:100%; border-collapse:collapse;">
        <tr>
            <td style="padding:12px; width:200px;">Nama Pegawai</td>
            <td style="padding:12px;">: {{ $pegawai->nama }}</td>
        </tr>
        <tr>
            <td style="padding:12px;">Tanggal Kegiatan</td>
            <td style="padding:12px;">: {{ \Carbon\Carbon::parse($kegiatan->tanggal)->format('d/m/Y') }}</td>
        </tr>
        <tr>
            <td style="padding:12px;">Jenis Dokumen</td>
            <td style="padding:12px;">: {{ $namaJenis[$jenis] ?? $jenis }}</td>
        </tr>
        <tr>
            <td style="padding:12px;">Nama Kegiatan</td>
            <td style="padding:12px;">: {{ $kegiatan->nama_kegiatan }}</td>
        </tr>
        <tr>
            <td style="padding:12px;">Lokasi</td>
            <td style="padding:12px;">: {{ $kegiatan->lokasi ?? '-' }}</td>
        </tr>
        <tr>
            <td style="padding:12px;">Maksud Kegiatan</td>
            <td style="padding:12px;">: {{ $kegiatan->maksud ?? '-' }}</td>
        </tr>
        <tr>
            <td style="padding:12px;">Keterangan</td>
            <td style="padding:12px;">: {{ $kegiatan->keterangan ?? '-' }}</td>
        </tr>
    </table>

    @if($detailSurat)
        <hr style="margin:20px 0;">
        <h3>Informasi Surat Tugas</h3>

        @foreach((array) $detailSurat as $kolom => $nilai)
            @if($kolom !== 'id' && $kolom !== 'kegiatan_id')
                <div style="padding:10px 0; border-bottom:1px solid #eee;">
                    <strong>{{ ucwords(str_replace('_', ' ', $kolom)) }}</strong>
                    <div>{{ $nilai ?? '-' }}</div>
                </div>
            @endif
        @endforeach
    @endif

    <a href="{{ route('admin.dokumentasi-kegiatan') }}"
       style="display:inline-block; margin-top:20px; padding:10px 18px; background:#176437; color:white; border-radius:6px; text-decoration:none;">
        Kembali
    </a>
</div>
```

\</div> @endsection
