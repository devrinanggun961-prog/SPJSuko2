
@extends('layouts.admin')

@section('title', 'Dashboard')
@section('page-title', 'Dashboard')

@push('styles')
<style>
    .welcome-section {
        margin-bottom: 25px;
    }

    .welcome-section h2 {
        color: #123b64;
        margin: 0 0 8px;
        font-size: 23px;
    }

    .welcome-section p {
        color: #777;
        margin: 0;
    }

    .dashboard-cards {
        display: grid;
        grid-template-columns: repeat(4, minmax(0, 1fr));
        gap: 20px;
    }

    .stat-card {
        background: white;
        padding: 23px;
        border-radius: 12px;
        box-shadow: 0 2px 8px rgba(0,0,0,.05);
        border-left: 5px solid;
        min-height: 155px;
        display: flex;
        flex-direction: column;
        justify-content: space-between;
    }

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

    .stat-top {
        display: flex;
        justify-content: space-between;
        align-items: center;
    }

    .stat-icon {
        width: 45px;
        height: 45px;
        display: flex;
        justify-content: center;
        align-items: center;
        border-radius: 10px;
        font-size: 23px;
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

    .stat-number {
        font-size: 30px;
        font-weight: bold;
        color: #263238;
        margin-top: 15px;
    }

    .stat-label {
        font-size: 14px;
        color: #687482;
        margin-top: 5px;
        font-weight: 600;
    }

    .dashboard-info {
        margin-top: 28px;
        background: white;
        padding: 25px;
        border-radius: 12px;
        box-shadow: 0 2px 8px rgba(0,0,0,.04);
    }

    .dashboard-info h3 {
        color: #123b64;
        margin-top: 0;
    }

    .dashboard-info p {
        color: #777;
        line-height: 1.7;
        margin-bottom: 0;
    }

    @media(max-width: 1100px) {
        .dashboard-cards {
            grid-template-columns: repeat(2, minmax(0, 1fr));
        }
    }

    @media(max-width: 600px) {
        .dashboard-cards {
            grid-template-columns: 1fr;
        }
    }
</style>
@endpush

@section('content')

<!-- UCAPAN SELAMAT DATANG -->
<div class="welcome-section">
    <h2>Selamat Datang, {{ Auth::user()->name }}!</h2>
    <p>
        Berikut adalah ringkasan data Sistem Informasi SPJ
        Puskesmas Sukoharjo 2.
    </p>
</div>

<!-- CARD STATISTIK -->
<div class="dashboard-cards">

    <!-- JUMLAH DOKUMEN -->
    <div class="stat-card blue">
        <div class="stat-top">
            <div class="stat-icon">📁</div>
        </div>

        <div>
            <div class="stat-number">0</div>
            <div class="stat-label">Jumlah Dokumen yang Dibuat</div>
        </div>
    </div>

    <!-- JUMLAH SPD -->
    <div class="stat-card green">
        <div class="stat-top">
            <div class="stat-icon">🚗</div>
        </div>

        <div>
            <div class="stat-number">0</div>
            <div class="stat-label">Jumlah Surat Perjalanan Dinas (SPD)</div>
        </div>
    </div>

    <!-- JUMLAH SURAT TUGAS -->
    <div class="stat-card orange">
        <div class="stat-top">
            <div class="stat-icon">📄</div>
        </div>

        <div>
            <div class="stat-number">0</div>
            <div class="stat-label">Jumlah Surat Tugas</div>
        </div>
    </div>

    <!-- LAPORAN HASIL PERJALANAN DINAS -->
    <div class="stat-card purple">
        <div class="stat-top">
            <div class="stat-icon">📊</div>
        </div>

        <div>
            <div class="stat-number">0</div>
            <div class="stat-label">Laporan Hasil Perjalanan Dinas</div>
        </div>
    </div>

</div>

<!-- INFORMASI DASHBOARD -->
<div class="dashboard-info">
    <h3>Informasi Sistem</h3>
    <p>
        Dashboard ini digunakan untuk memantau pengelolaan
        dokumen Surat Pertanggungjawaban (SPJ), Surat Perjalanan
        Dinas (SPD), Surat Tugas, dan Laporan Hasil Perjalanan
        Dinas di Puskesmas Sukoharjo 2.
    </p>
</div>

@endsection
