
@extends('layouts.pegawai')

@section('title', 'Dashboard Pegawai')
@section('page-title', 'Dashboard')

@section('content')

<style>
    .welcome-card {
        background: linear-gradient(120deg, #ffffff, #edf5fc);
        padding: 28px;
        border-radius: 15px;
        margin-bottom: 25px;
        border-left: 5px solid #1769aa;
        box-shadow: 0 4px 15px rgba(18, 59, 100, .06);
    }

    .welcome-card h2 {
        color: #123b64;
        margin: 0 0 12px;
        font-size: 23px;
    }

    .welcome-card p {
        color: #64748b;
        margin: 7px 0;
        line-height: 1.6;
    }

    .card-grid {
        display: grid;
        grid-template-columns: repeat(3, minmax(0, 1fr));
        gap: 20px;
    }

    .info-card {
        position: relative;
        overflow: hidden;
        padding: 25px;
        min-height: 190px;
        border-radius: 16px;
        color: white;
        box-shadow: 0 7px 18px rgba(0, 0, 0, .12);
        transition: transform .25s ease, box-shadow .25s ease;
    }

    .info-card:hover {
        transform: translateY(-6px);
        box-shadow: 0 12px 25px rgba(0, 0, 0, .18);
    }

    .card-surat {
        background: linear-gradient(135deg, #1769aa, #268bd1);
    }

    .card-sppd {
        background: linear-gradient(135deg, #13866b, #25ad86);
    }

    .card-pyd {
        background: linear-gradient(135deg, #7652b5, #9874d5);
    }

    .card-header {
        display: flex;
        justify-content: space-between;
        align-items: center;
        position: relative;
        z-index: 2;
    }

    .card-icon {
        width: 48px;
        height: 48px;
        display: flex;
        align-items: center;
        justify-content: center;
        border-radius: 13px;
        background: rgba(255, 255, 255, .2);
        font-size: 25px;
    }

    .card-label {
        font-size: 14px;
        font-weight: 600;
        color: rgba(255, 255, 255, .95);
    }

    .card-number {
        font-size: 39px;
        font-weight: 800;
        margin: 18px 0 5px;
        color: white;
        position: relative;
        z-index: 2;
    }

    .card-description {
        font-size: 13px;
        color: rgba(255, 255, 255, .85);
        margin: 0;
        position: relative;
        z-index: 2;
    }

    .card-decoration {
        position: absolute;
        width: 140px;
        height: 140px;
        border-radius: 50%;
        background: rgba(255, 255, 255, .09);
        right: -35px;
        bottom: -65px;
    }

    .card-decoration::after {
        content: "";
        position: absolute;
        width: 90px;
        height: 90px;
        border-radius: 50%;
        background: rgba(255, 255, 255, .08);
        top: -65px;
        left: -45px;
    }

    @media(max-width: 900px) {
        .card-grid {
            grid-template-columns: repeat(2, minmax(0, 1fr));
        }
    }

    @media(max-width: 600px) {
        .card-grid {
            grid-template-columns: 1fr;
        }

        .welcome-card {
            padding: 20px;
        }

        .welcome-card h2 {
            font-size: 19px;
        }
    }
</style>

<!-- SAMBUTAN -->
<div class="welcome-card">

    <h2>
        Selamat Datang, {{ Auth::user()->name }}! 👋
    </h2>

    <p>
        Selamat datang di Sistem Informasi Surat Pertanggungjawaban
        Puskesmas Sukoharjo 2.
    </p>
</div>

<!-- CARD DOKUMEN -->
<div class="card-grid">

    <!-- SURAT TUGAS -->
    <div class="info-card card-surat">

        <div class="card-header">
            <div class="card-label">Surat Tugas</div>
            <div class="card-icon">📄</div>
        </div>

        <div class="card-number">
            {{ $jumlahSuratTugas }}
        </div>

        <p class="card-description">
            Jumlah kegiatan kategori Surat Tugas.
        </p>

        <div class="card-decoration"></div>

    </div>

    <!-- SURAT PERJALANAN DINAS -->
    <div class="info-card card-sppd">

        <div class="card-header">
            <div class="card-label">Surat Perjalanan Dinas</div>
            <div class="card-icon">🗂️</div>
        </div>

        <div class="card-number">
            {{ $jumlahSppd }}
        </div>

        <p class="card-description">
            Jumlah kegiatan kategori perjalanan dinas.
        </p>

        <div class="card-decoration"></div>

    </div>

    <!-- HASIL PYD -->
    <div class="info-card card-pyd">

        <div class="card-header">
            <div class="card-label">Hasil PYD</div>
            <div class="card-icon">📑</div>
        </div>

        <div class="card-number">
            {{ $jumlahPyd }}
        </div>

        <p class="card-description">
            Jumlah kegiatan kategori Hasil PYD.
        </p>

        <div class="card-decoration"></div>

    </div>

</div>

@endsection
