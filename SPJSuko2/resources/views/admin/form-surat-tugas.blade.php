@extends('layouts.admin')

@section('title', 'Form Surat Tugas')
@section('page-title', 'FORM SURAT TUGAS')

@section('content')

<style>
    .surat-container {
        max-width: 850px;
        margin: auto;
        background: white;
        border-radius: 12px;
        padding: 25px;
        box-shadow: 0 3px 15px rgba(0,0,0,.06);
    }

    .surat-container h3 {
        color: #123b64;
        margin-top: 0;
    }

    .surat-group {
        margin-bottom: 18px;
    }

    .surat-group label {
        display: block;
        font-weight: 600;
        margin-bottom: 7px;
        font-size: 13px;
    }

    .surat-control {
        width: 100%;
        padding: 11px;
        border: 1px solid #dce2e9;
        border-radius: 7px;
        box-sizing: border-box;
        font-size: 13px;
    }

    .surat-control:focus {
        outline: none;
        border-color: #2563eb;
    }

    .pegawai-terpilih {
        padding: 12px;
        background: #f1f5f9;
        border-radius: 7px;
        margin-bottom: 8px;
        font-size: 13px;
    }

    .btn-surat {
        display: inline-block;
        padding: 11px 17px;
        border: 0;
        border-radius: 7px;
        background: #1e5b91;
        color: white;
        text-decoration: none;
        cursor: pointer;
        font-weight: 600;
    }

    .btn-kembali {
        display: inline-block;
        padding: 11px 17px;
        border-radius: 7px;
        background: #e5e7eb;
        color: #334155;
        text-decoration: none;
        margin-right: 7px;
    }
</style>

<div class="surat-container">

    <h3>Data Surat Tugas</h3>

    <p style="color:#64748b;font-size:13px;">
        Data pegawai dan jadwal diambil otomatis dari jadwal kegiatan.
    </p>

    <form method="POST"
          action="{{ route('admin.surat-tugas.simpan', $kegiatan->id) }}">

        @csrf

        <div class="surat-group">
            <label>Nomor Surat *</label>
            <input
                type="text"
                name="nomor_surat"
                class="surat-control"
                value="{{ old('nomor_surat', $surat->nomor_surat ?? '') }}"
                placeholder="Contoh: 800.1.11.1/2445"
                required>
        </div>

        <div class="surat-group">
            <label>Dasar Surat *</label>
            <textarea
                name="dasar_surat"
                class="surat-control"
                rows="5"
                required>{{ old('dasar_surat', $surat->dasar_surat ?? "A. Peraturan Menteri Keuangan tentang Perjalanan Dinas Dalam Negeri.\nB. Peraturan Daerah Kabupaten Wonosobo tentang Anggaran Pendapatan dan Belanja Daerah.\nC. Peraturan Bupati Wonosobo tentang Penjabaran Anggaran Pendapatan dan Belanja Daerah.") }}</textarea>
        </div>

        <div class="surat-group">
            <label>Daftar Pegawai yang Ditugaskan</label>

            @forelse($kegiatan->pegawai as $pegawai)
                <div class="pegawai-terpilih">
                    <strong>{{ $loop->iteration }}. {{ $pegawai->nama }}</strong><br>
                    NIP: {{ $pegawai->nip ?? '-' }}<br>
                    Pangkat/Golongan: {{ $pegawai->pangkat_gol ?? '-' }}<br>
                    Jabatan: {{ $pegawai->jabatan ?? '-' }}
                </div>
            @empty
                <p>Belum ada pegawai yang dipilih.</p>
            @endforelse
        </div>

        <div class="surat-group">
            <label>Nama Kegiatan</label>
            <input
                type="text"
                class="surat-control"
                value="{{ $kegiatan->nama_kegiatan }}"
                readonly>
        </div>

        <div class="surat-group">
            <label>Tanggal Kegiatan</label>
            <input
                type="date"
                class="surat-control"
                value="{{ \Carbon\Carbon::parse($kegiatan->tanggal)->format('Y-m-d') }}"
                readonly>
        </div>

        <div class="surat-group">
            <label>Shift</label>
            <input
                type="text"
                class="surat-control"
                value="{{ $kegiatan->shift }}"
                readonly>
        </div>

        <div class="surat-group">
            <label>Lokasi Kegiatan</label>
            <input
                type="text"
                class="surat-control"
                value="{{ $kegiatan->lokasi }}"
                readonly>
        </div>

        <div class="surat-group">
            <label>Tujuan / Perintah Tugas *</label>
            <textarea
                name="tujuan_tugas"
                class="surat-control"
                rows="4"
                required>{{ old('tujuan_tugas', $surat->tujuan_tugas ?? ('Melaksanakan kegiatan ' . $kegiatan->nama_kegiatan . ' di ' . $kegiatan->lokasi . '. ' . ($kegiatan->maksud ?? ''))) }}</textarea>
        </div>

        <div class="surat-group">
            <label>Tanggal Penerbitan Surat *</label>
            <input
                type="date"
                name="tanggal_surat"
                class="surat-control"
                value="{{ old('tanggal_surat', $surat->tanggal_surat ?? now()->format('Y-m-d')) }}"
                required>
        </div>

        <a href="{{ route('admin.jadwal-pegawai') }}" class="btn-kembali">
            Kembali
        </a>

        <button type="submit" class="btn-surat">
            Simpan dan Buat Surat Tugas
        </button>

    </form>

</div>

@endsection