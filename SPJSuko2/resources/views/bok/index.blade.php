
@extends('layouts.app')

@section('content')

<style>
    .dashboard {
        padding: 25px;
        color: #263746;
    }

    .dashboard-header {
        display: flex;
        justify-content: space-between;
        align-items: center;
        flex-wrap: wrap;
        gap: 15px;
        margin-bottom: 28px;
    }

    .dashboard-header h2 {
        font-size: 27px;
        font-weight: 800;
        margin: 0 0 6px;
        color: #1769aa;
    }

    .dashboard-header p {
        margin: 0;
        color: #84909b;
        font-size: 14px;
    }

    .system-badge {
        background: #e5f3fc;
        color: #1769aa;
        padding: 10px 16px;
        border-radius: 9px;
        font-size: 12px;
        font-weight: 700;
    }

    .welcome-card {
        background: linear-gradient(120deg, #0878ad, #16a6ca);
        color: white;
        border-radius: 16px;
        padding: 25px 28px;
        margin-bottom: 28px;
        box-shadow: 0 7px 20px rgba(8, 120, 173, 0.15);
    }

    .welcome-card h3 {
        font-size: 21px;
        font-weight: 700;
        margin: 0 0 8px;
    }

    .welcome-card p {
        font-size: 13px;
        margin: 0;
        color: #e1f5ff;
        line-height: 1.6;
    }

    .section-heading {
        font-size: 18px;
        font-weight: 800;
        margin-bottom: 17px;
        color: #263746;
    }

    .menu-grid {
        display: grid;
        grid-template-columns: repeat(3, minmax(0, 1fr));
        gap: 17px;
        margin-bottom: 35px;
    }

    .menu-card {
        display: flex;
        align-items: flex-start;
        gap: 15px;
        background: white;
        border: 1px solid #e9eef3;
        border-radius: 14px;
        padding: 21px 18px;
        min-height: 125px;
        box-shadow: 0 3px 12px rgba(30, 60, 90, 0.04);
        text-decoration: none;
        color: inherit;
        transition: 0.2s;
    }

    a.menu-card:hover {
        transform: translateY(-4px);
        border-color: #9bd4ee;
        box-shadow: 0 8px 22px rgba(30, 100, 150, 0.10);
        color: inherit;
    }

    .menu-icon {
        width: 48px;
        height: 48px;
        min-width: 48px;
        display: flex;
        align-items: center;
        justify-content: center;
        border-radius: 12px;
        background: #eaf5fc;
        color: #087db5;
        font-size: 23px;
    }

    .menu-info h4 {
        font-size: 14px;
        font-weight: 800;
        margin: 3px 0 7px;
        color: #263746;
    }

    .menu-info p {
        font-size: 12px;
        line-height: 1.5;
        color: #89939e;
        margin: 0;
    }

    .menu-status {
        display: inline-block;
        font-size: 10px;
        color: #168c78;
        background: #e6f7f1;
        padding: 4px 8px;
        border-radius: 20px;
        margin-top: 9px;
    }

    .menu-status.soon {
        color: #9a7525;
        background: #fff6df;
    }

    .content-card {
        background: white;
        border: 1px solid #e9eef3;
        border-radius: 14px;
        padding: 23px;
        margin-bottom: 25px;
        box-shadow: 0 3px 12px rgba(30, 60, 90, 0.04);
    }

    .content-card h4 {
        font-size: 17px;
        font-weight: 800;
        margin-bottom: 18px;
    }

    .pegawai-form {
        display: grid;
        grid-template-columns: 2fr 1.5fr 1.5fr auto;
        gap: 10px;
    }

    .pegawai-form input {
        width: 100%;
        padding: 11px 13px;
        border: 1px solid #dce3ea;
        border-radius: 8px;
        font-size: 13px;
    }

    .pegawai-form button {
        border: none;
        background: #087db5;
        color: white;
        padding: 11px 18px;
        border-radius: 8px;
        font-weight: 700;
        cursor: pointer;
    }

    .pegawai-item {
        display: flex;
        justify-content: space-between;
        align-items: center;
        gap: 15px;
        border: 1px solid #edf0f3;
        border-radius: 10px;
        padding: 15px;
        margin-bottom: 10px;
    }

    .pegawai-item h5 {
        margin: 0 0 5px;
        font-size: 14px;
        font-weight: 700;
    }

    .pegawai-item small {
        color: #89939e;
        font-size: 12px;
    }

    .btn-delete {
        border: 1px solid #f0b8b8;
        color: #c0392b;
        background: white;
        border-radius: 7px;
        padding: 7px 12px;
        font-size: 12px;
        cursor: pointer;
    }

    .empty-message {
        color: #89939e;
        text-align: center;
        padding: 20px;
        font-size: 13px;
    }

    @media (max-width: 900px) {
        .menu-grid {
            grid-template-columns: repeat(2, minmax(0, 1fr));
        }

        .pegawai-form {
            grid-template-columns: 1fr 1fr;
        }
    }

    @media (max-width: 550px) {
        .dashboard {
            padding: 15px;
        }

        .menu-grid {
            grid-template-columns: 1fr;
        }

        .pegawai-form {
            grid-template-columns: 1fr;
        }

        .welcome-card {
            padding: 20px;
        }
    }
</style>

<div class="dashboard">

    <!-- HEADER -->
    <div class="dashboard-header">
        <div>
            <h2>Dashboard SPJ</h2>
            <p>Sistem Pengelolaan Jadwal dan Surat Tugas BOK</p>
        </div>

        <span class="system-badge">
            SPJ Puskesmas Sukoharjo 2
        </span>
    </div>

    <!-- WELCOME -->
    <div class="welcome-card">
        <h3>Selamat Datang di Dashboard SPJ!</h3>
        <p>
            Kelola jadwal pegawai, data tenaga kesehatan,
            dan administrasi kegiatan BOK melalui satu sistem terpadu.
        </p>
    </div>

    <!-- MENU UTAMA -->
    <h3 class="section-heading">Menu Utama</h3>

    <div class="menu-grid">

        <div class="menu-card">
            <div class="menu-icon">📋</div>
            <div class="menu-info">
                <h4>Surat Perintah Tugas</h4>
                <p>Pengelolaan surat tugas pegawai dan kegiatan dinas.</p>
                <span class="menu-status soon">Tahap berikutnya</span>
            </div>
        </div>

        <a href="#jadwal-pegawai" class="menu-card">
            <div class="menu-icon">📅</div>
            <div class="menu-info">
                <h4>Jadwal Pegawai</h4>
                <p>Pengaturan jadwal tugas pegawai setiap bulan.</p>
                <span class="menu-status">Lihat bagian pegawai</span>
            </div>
        </a>

        <a href="#data-pegawai" class="menu-card">
            <div class="menu-icon">👥</div>
            <div class="menu-info">
                <h4>Data Pegawai</h4>
                <p>Pengelolaan data tenaga kesehatan dan pegawai.</p>
                <span class="menu-status">Tersedia</span>
            </div>
        </a>

        <div class="menu-card">
            <div class="menu-icon">📄</div>
            <div class="menu-info">
                <h4>Dokumen Digital</h4>
                <p>Pembuatan dan pengelolaan dokumen surat tugas.</p>
                <span class="menu-status soon">Tahap berikutnya</span>
            </div>
        </div>

        <div class="menu-card">
            <div class="menu-icon">📊</div>
            <div class="menu-info">
                <h4>Monitoring Kegiatan</h4>
                <p>Pemantauan jadwal dan pelaksanaan kegiatan.</p>
                <span class="menu-status soon">Tahap berikutnya</span>
            </div>
        </div>

        <a href="#data-desa-sekolah" class="menu-card">
    <div class="menu-icon">🏫</div>
    <div class="menu-info">
        <h4>Data Desa dan Sekolah</h4>
        <p>Daftar desa dan lembaga pendidikan wilayah kerja.</p>
        <span class="menu-status">Lihat Data</span>
    </div>
</a>

    </div>

    <!-- DATA PEGAWAI -->
    <div class="content-card" id="data-pegawai">

        <h4>👥 Data Pegawai</h4>

        <form action="{{ route('bok.pegawai.store') }}"
              method="POST"
              class="pegawai-form">

            @csrf

            <input type="text"
                   name="nama"
                   placeholder="Nama pegawai"
                   required>

            <input type="text"
                   name="nip"
                   placeholder="NIP">

            <input type="text"
                   name="jabatan"
                   placeholder="Jabatan">

            <button type="submit">+ Tambah</button>

        </form>

        <div style="margin-top: 23px;">

            <h4>Daftar Pegawai</h4>

            @forelse ($pegawai as $p)

                <div class="pegawai-item">

                    <div>
                        <h5>{{ $p->nama }}</h5>
                        <small>
                            {{ $p->nip ?: 'NIP belum diisi' }}
                            | {{ $p->jabatan ?: 'Jabatan belum diisi' }}
                        </small>
                    </div>

                    <form action="{{ route('bok.pegawai.destroy', $p->id) }}"
                          method="POST"
                          onsubmit="return confirm('Hapus pegawai ini?')">

                        @csrf
                        @method('DELETE')

                        <button type="submit" class="btn-delete">
                            Hapus
                        </button>

                    </form>

                </div>

            @empty

                <div class="empty-message">
                    Belum ada data pegawai. Silakan tambahkan pegawai.
                </div>

            @endforelse

        </div>

    </div>

    <!-- BAGIAN JADWAL -->
    <div class="content-card" id="jadwal-pegawai">
        <h4>📅 Jadwal Pegawai</h4>
        <p style="color:#89939e; font-size:13px; margin:0;">
            Bagian ini akan digunakan untuk menampilkan kalender
            dan pengaturan jadwal tugas pegawai.
        </p>
    </div>

<!-- DATA DESA DAN SEKOLAH -->
<div class="content-card" id="data-desa-sekolah">

    <h4>🏫 Data Desa dan Sekolah</h4>

    <p style="color:#89939e; font-size:13px; margin-bottom:20px;">
        Daftar desa dan lembaga pendidikan wilayah kerja
        Puskesmas Sukoharjo 2.
    </p>

    <div style="overflow-x:auto;">

        <table style="
            width:100%;
            border-collapse:collapse;
            font-size:13px;
        ">

            <thead>
                <tr style="background:#eaf5fc; color:#1769aa;">
                    <th style="padding:13px; border:1px solid #e1e8ef; width:65px;">
                        No.
                    </th>
                    <th style="padding:13px; border:1px solid #e1e8ef;">
                        Desa dan Sekolah
                    </th>
                </tr>
            </thead>

            <tbody>
                @php
                    $daftarWilayah = [
                        'Desa Tlogo',
                        'Desa Pucungwetan',
                        'Desa Pulus',
                        'Desa Kalibening',
                        'Desa Garunglor',
                        'Desa Kajeksan',
                        'Desa Kupangan',
                        'SDN 01 Tlogo',
                        'SDN 02 Tlogo',
                        'SDN 03 Tlogo',
                        'SDN 01 Pucungwetan',
                        'SDN 02 Pucungwetan',
                        'SDN Pulus',
                        'SDN 01 Kalibening',
                        'SDN 02 Kalibening',
                        'SDN 01 Garunglor',
                        'SDN 02 Garunglor',
                        'SDN Kajeksan',
                        'SDN Kupangan',
                        'SMP N 3 Sukoharjo',
                        'SMP N 4 Satu Atap Sukoharjo',
                        'MTs Al Fikri Sukoharjo',
                        'MA Andalusia',
                        'TK Melati Kupangan',
                        'TK Kalibening 2',
                        'TK Pertiwi 1 Tlogo',
                        'TK Pertiwi 2 Tlogo',
                        'TK Pertiwi 3 Tlogo',
                        'TK Tunas Harapan Kalibening',
                        'TK Setyarini Pucungwetan',
                        'TK Setiabudi Kajeksan',
                        'TK Garunglor 1',
                        'TK Garunglor 2',
                        'TK Pertiwi Pulus',
                        'RA Masyitoh Kalibening',
                        'RA Masyitoh Banaran',
                        'PAUD Melati Kupangan',
                        'PAUD Tunas Bangsa Tlogo',
                        'PAUD Mentari Pucungwetan',
                        'PAUD Setiabudi Kajeksan',
                        'PAUD Pelangiku',
                        'KB Mutiara Laut Kalibening',
                        'KB Tunas Harapan Kalibening',
                    ];
                @endphp

                @foreach ($daftarWilayah as $index => $wilayah)
                    <tr>
                        <td style="
                            padding:11px;
                            text-align:center;
                            border:1px solid #e1e8ef;
                        ">
                            {{ $index + 1 }}
                        </td>

                        <td style="
                            padding:11px 15px;
                            border:1px solid #e1e8ef;
                        ">
                            {{ $wilayah }}
                        </td>
                    </tr>
                @endforeach

            </tbody>

        </table>

    </div>

    <p style="font-size:12px; color:#89939e; margin-top:12px;">
        Jumlah keseluruhan: {{ count($daftarWilayah) }} desa dan lembaga pendidikan.
    </p>

</div>


</div>

@endsection
