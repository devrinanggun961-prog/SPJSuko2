
@extends('layouts.admin')

@section('title', 'Dashboard')
@section('page-title', 'Dashboard')

@push('styles')
<style>
    /* ==============================
       WELCOME SECTION
    ============================== */

    .welcome-section {
        margin-bottom: 22px;
    }

    .welcome-section h2 {
        color: #123b64;
        margin: 0 0 7px;
        font-size: 22px;
        font-weight: 700;
    }

    .welcome-section p {
        color: #777;
        margin: 0;
        font-size: 13px;
        line-height: 1.6;
    }


    /* ==============================
       DASHBOARD CARDS
    ============================== */

    .dashboard-cards {
        display: grid;
        grid-template-columns: repeat(5, minmax(0, 1fr));
        gap: 12px;
        width: 100%;
    }

    .stat-card {
        background: white;
        padding: 15px 13px;
        border-radius: 11px;
        box-shadow: 0 2px 8px rgba(0,0,0,.045);
        border-left: 4px solid;
        min-width: 0;
        min-height: 105px;

        display: flex;
        flex-direction: row;
        align-items: center;
        gap: 10px;

        transition: .2s ease;
    }

    .stat-card:hover {
        transform: translateY(-3px);
        box-shadow: 0 5px 14px rgba(0,0,0,.08);
    }


    /* WARNA CARD */

    .stat-card.blue {
        border-color: #2878b5;
    }

    .stat-card.green {
        border-color: #249b69;
    }

    .stat-card.orange {
        border-color: #e99a32;
    }

    .stat-card.purple {
        border-color: #8062bd;
    }

    .stat-card.teal {
        border-color: #159b9b;
    }


    /* ICON */

    .stat-icon {
        width: 37px;
        height: 37px;
        min-width: 37px;

        display: flex;
        justify-content: center;
        align-items: center;

        border-radius: 9px;
        font-size: 19px;
    }

    .blue .stat-icon {
        background: #e5f2fc;
    }

    .green .stat-icon {
        background: #e5f7ee;
    }

    .orange .stat-icon {
        background: #fff2df;
    }

    .purple .stat-icon {
        background: #f0eaff;
    }

    .teal .stat-icon {
        background: #e0f7f7;
    }


    /* CONTENT CARD */

    .stat-content {
        min-width: 0;
        flex: 1;
    }

    .stat-number {
        font-size: 23px;
        font-weight: 800;
        color: #263238;
        line-height: 1.2;
        margin-bottom: 4px;
    }

    .stat-label {
        font-size: 11px;
        color: #687482;
        line-height: 1.4;
        font-weight: 600;
        overflow-wrap: break-word;
    }


    /* ==============================
       INFORMASI SISTEM
    ============================== */

    .dashboard-info {
        margin-top: 22px;
        background: white;
        padding: 22px;
        border-radius: 11px;
        box-shadow: 0 2px 8px rgba(0,0,0,.04);
    }

    .dashboard-info h3 {
        color: #123b64;
        margin: 0 0 10px;
        font-size: 17px;
    }

    .dashboard-info p {
        color: #777;
        line-height: 1.7;
        font-size: 13px;
        margin-bottom: 0;
    }


    /* ==============================
       RESPONSIVE TABLET
    ============================== */

    @media(max-width: 1100px) {
        .dashboard-cards {
            grid-template-columns: repeat(3, minmax(0, 1fr));
        }
    }


    /* ==============================
       RESPONSIVE HP
    ============================== */

    @media(max-width: 650px) {
        .dashboard-cards {
            grid-template-columns: repeat(2, minmax(0, 1fr));
            gap: 10px;
        }

        .stat-card {
            padding: 12px 10px;
            min-height: 85px;
            gap: 8px;
        }

        .stat-icon {
            width: 32px;
            height: 32px;
            min-width: 32px;
            font-size: 16px;
        }

        .stat-number {
            font-size: 20px;
        }

        .stat-label {
            font-size: 10px;
        }

        .welcome-section h2 {
            font-size: 19px;
        }

        .dashboard-info {
            padding: 17px;
        }
    }

    @media(max-width: 360px) {
        .dashboard-cards {
            grid-template-columns: 1fr;
        }
    }

</style>
@endpush


@section('content')

{{-- ==============================
     WELCOME
============================== --}}

<div class="welcome-section">

    <h2>
        Selamat Datang, {{ Auth::user()->name }}!
    </h2>

    <p>
        Berikut adalah ringkasan data Surat Pertanggungjawaban
        Puskesmas Sukoharjo 2.
    </p>

</div>


{{-- ==============================
     STATISTIK DASHBOARD
============================== --}}

<div class="dashboard-cards">

    {{-- TOTAL DOKUMEN --}}

    <div class="stat-card blue">

        <div class="stat-icon">
            📁
        </div>

        <div class="stat-content">

            <div class="stat-number">
                {{ $totalDokumen }}
            </div>

            <div class="stat-label">
                Total Dokumen Dibuat
            </div>

        </div>

    </div>


    {{-- SURAT TUGAS --}}

    <div class="stat-card orange">

        <div class="stat-icon">
            📄
        </div>

        <div class="stat-content">

            <div class="stat-number">
                {{ $jumlahSuratTugas }}
            </div>

            <div class="stat-label">
                Surat Tugas
            </div>

        </div>

    </div>


    {{-- SPPD --}}

    <div class="stat-card green">

        <div class="stat-icon">
            🚗
        </div>

        <div class="stat-content">

            <div class="stat-number">
                {{ $jumlahSppd }}
            </div>

            <div class="stat-label">
                Surat Perjalanan Dinas (SPPD)
            </div>

        </div>

    </div>


    {{-- LAPORAN HASIL --}}

    <div class="stat-card purple">

        <div class="stat-icon">
            📊
        </div>

        <div class="stat-content">

            <div class="stat-number">
                {{ $jumlahLaporan }}
            </div>

            <div class="stat-label">
                Laporan Hasil Perjalanan Dinas
            </div>

        </div>

    </div>


    {{-- HASIL PYD --}}

    <div class="stat-card teal">

        <div class="stat-icon">
            📋
        </div>

        <div class="stat-content">

            <div class="stat-number">
                {{ $jumlahPyd }}
            </div>

            <div class="stat-label">
                Hasil PYD
            </div>

        </div>

    </div>

</div>


{{-- ==============================
     INFORMASI SISTEM
============================== --}}

<div class="dashboard-info">

    <h3>Informasi Sistem</h3>

    <p>
        Dashboard ini digunakan untuk memantau pengelolaan
        dokumen Surat Pertanggungjawaban (SPJ), meliputi Surat Tugas,
        Surat Perjalanan Dinas (SPPD), Laporan Hasil Perjalanan Dinas,
        dan Hasil PYD di Puskesmas Sukoharjo 2.
    </p>

</div>

@endsection
