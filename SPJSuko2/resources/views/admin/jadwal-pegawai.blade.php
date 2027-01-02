@extends('layouts.admin')

@section('title', 'Jadwal Kegiatan UPTD Puskesmas Sukoharjo 2')
@section('page-title', 'Jadwal Kegiatan UPTD Puskesmas Sukoharjo 2')

@section('content')

@php
    use Carbon\Carbon;

    $namaBulan = [
        1 => 'Januari', 2 => 'Februari', 3 => 'Maret',
        4 => 'April', 5 => 'Mei', 6 => 'Juni',
        7 => 'Juli', 8 => 'Agustus', 9 => 'September',
        10 => 'Oktober', 11 => 'November', 12 => 'Desember'
    ];

    $namaHari = [
        'Minggu', 'Senin', 'Selasa', 'Rabu',
        'Kamis', 'Jumat', 'Sabtu'
    ];

    $awalBulan = $awalBulan ?? now('Asia/Jakarta')->startOfMonth();
    $jumlahHari = $awalBulan->daysInMonth;
    $bulan = $awalBulan->format('Y-m');
    $bulanBerjalan = $bulanBerjalan ?? now('Asia/Jakarta')->format('Y-m');

    $pegawaiList = $pegawaiList ?? collect();
    $kegiatanPerTanggal = $kegiatanPerTanggal ?? collect();

    // Daftar hari libur diberikan controller dan dipakai juga oleh Excel.
    $tanggalMerah = $tanggalMerah ?? [];
@endphp

<style>
    .jadwal-wrapper {
        width: 100%;
    }

    .jadwal-card {
        background: #fff;
        border: 1px solid #e8edf2;
        border-radius: 12px;
        padding: 18px;
        margin-bottom: 20px;
        box-shadow: 0 3px 12px rgba(0,0,0,.04);
    }

    .alert-jadwal {
        padding: 12px 15px;
        border-radius: 7px;
        margin-bottom: 15px;
        font-size: 13px;
    }

    .alert-success {
        color: #166534;
        background: #dcfce7;
    }

    .alert-danger {
        color: #991b1b;
        background: #fee2e2;
    }

    /* FILTER BULAN DAN TOMBOL */

    .filter-bulan {
        display: flex;
        justify-content: flex-start;
        align-items: center;
        flex-wrap: wrap;
        gap: 10px;
        margin-bottom: 8px;
    }

    .judul-bulan {
        color: #123b64;
        font-size: 21px;
        font-weight: 700;
        flex: 0 0 auto;
        white-space: nowrap;
    }

    .pencarian-jadwal {
        display: flex;
        align-items: center;
        gap: 8px;
        /* Pencarian boleh mengecil agar seluruh toolbar tetap sejajar. */
        flex: 1 1 150px;
        min-width: 140px;
        max-width: 230px;
        margin: 0;
    }

    .pencarian-jadwal input {
        width: 100%;
        min-width: 0;
        height: 38px;
        box-sizing: border-box;
        padding: 9px 12px;
        border: 1px solid #dce3eb;
        border-radius: 7px;
        font-size: 13px;
        outline: none;
    }

    .pencarian-jadwal input:focus {
        border-color: #2563eb;
        box-shadow: 0 0 0 2px rgba(37,99,235,.10);
    }

    @media(max-width:600px) {
        .pencarian-jadwal {
            width: 100%;
            flex: 0 0 auto;
            max-width: none;
            margin: 0;
        }

        .pencarian-jadwal input {
            width: 100%;
        }
    }

    .filter-bulan form {
        display: flex;
        align-items: center;
        justify-content: flex-end;
        flex-wrap: wrap;
        gap: 8px;
        flex: 0 0 auto;
        max-width: 100%;
        /* Pilihan bulan dan seluruh tombol rata kanan tanpa margin tetap. */
        margin: 0 0 0 auto;
    }

    .filter-bulan form input[type="month"] {
        width: 150px;
        min-width: 140px;
    }

    .filter-bulan input {
        border: 1px solid #dce3eb;
        border-radius: 7px;
        padding: 9px;
        height: 38px;
        box-sizing: border-box;
        font-size: 13px;
        color: #123b64;
    }

    .btn-jadwal,
    .btn-tambah-jadwal {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        height: 38px;
        box-sizing: border-box;
        border: none;
        background: #1e5b91;
        color: white;
        padding: 0 15px;
        border-radius: 7px;
        cursor: pointer;
        font-size: 13px;
        font-weight: 600;
        white-space: nowrap;
        text-decoration: none;
    }

    .btn-tambah-jadwal {
        width: 191px;
        min-width: 191px;
        box-sizing: border-box;
    }

    .btn-jadwal:hover,
    .btn-tambah-jadwal:hover {
        background: #164570;
    }

    /* TOMBOL CETAK PDF */

    .btn-cetak-pdf {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: 8px;
        height: 38px;
        box-sizing: border-box;
        background: #1e5b91;
        color: #fff !important;
        padding: 0 15px;
        border-radius: 7px;
        text-decoration: none !important;
        font-size: 13px;
        font-weight: 600;
        border: none;
        cursor: pointer;
        white-space: nowrap;
        transition: .2s;
    }

    .btn-cetak-pdf:hover {
        background: #164570;
        box-shadow: 0 4px 10px rgba(30,91,145,.2);
    }

    /* TOMBOL LIHAT SEMUA JADWAL */

    .tambah-jadwal-group {
        display: flex;
        flex-direction: column;
        align-items: flex-start;
        gap: 6px;
    }

    .btn-lihat-semua {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        width: 191px;
        min-width: 191px;
        height: 38px;
        box-sizing: border-box;
        padding: 0 15px;
        border: none;
        border-radius: 7px;
        background: #1e5b91;
        color: #fff !important;
        font-size: 13px;
        font-weight: 600;
        text-decoration: none !important;
        white-space: nowrap;
        cursor: pointer;
        transition: .2s;
    }

    .btn-lihat-semua:hover {
        background: #164570;
    }

    /* LEGENDA */

    .legenda {
        display: flex;
        align-items: center;
        flex-wrap: wrap;
        gap: 8px 18px;
        margin-bottom: 10px;
    }

    /* Satu tombol ringkas, rata kanan pada baris legenda. */
    .btn-excel {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: 5px;
        margin-left: auto;
        padding: 5px 10px;
        min-height: 28px;
        white-space: nowrap;
        border: 1px solid #b8ddc8;
        border-radius: 6px;
        background: #e8f5ec;
        color: #166534;
        cursor: pointer;
        font-size: 12px;
        font-weight: 600;
    }

    .btn-excel:hover { background: #d5f0df; }

    .excel-dialog {
        width: 410px;
        max-width: calc(100vw - 32px);
        max-height: 90vh;
        padding: 0;
        border: 0;
        border-radius: 12px;
        box-shadow: 0 15px 40px rgba(0,0,0,.2);
        overflow-y: auto;
        background: #fff;
    }

    .excel-dialog::backdrop { background: rgba(15, 23, 42, .55); }
    .excel-dialog [hidden] { display: none !important; }
    .excel-dialog .modal-body { padding-bottom: 6px; }
    .excel-dialog .form-control { font: inherit; font-size: 13px; }
    .excel-dialog .excel-note { font-size: 12px; color: #64748b; margin: 0 0 12px; }
    .excel-dialog .btn-ekspor { background: #176437; color: #fff; font-weight: 600; }
    .excel-dialog .btn-ekspor:hover { background: #14532d; }

    .legenda-item {
        display: flex;
        align-items: center;
        gap: 7px;
        color: #596779;
        font-size: 12px;
    }

    .legenda-warna {
        width: 15px;
        height: 15px;
        border-radius: 4px;
        flex-shrink: 0;
    }

    /* TABEL KALENDER */

    .table-scroll {
        width: 100%;
        overflow: auto;
        border: 1px solid #dfe6ed;
        border-radius: 9px;
        position: relative;
    }

    .calendar-table {
        width: max-content;
        min-width: 100%;
        border-collapse: separate;
        border-spacing: 0;
        table-layout: auto;
        font-size: 11px;
    }

    .calendar-table th,
    .calendar-table td {
        border-right: 1px solid #e0e6ed;
        border-bottom: 1px solid #e0e6ed;
        padding: 3px 2px;
        text-align: center;
    }

    .calendar-table th.col-no,
    .calendar-table td.col-no {
        width: 40px;
        min-width: 40px;
    }

    .calendar-table th.col-nama {
        width: 170px;
        min-width: 170px;
        white-space: nowrap;
    }

    .calendar-table th.col-nama-body {
        width: 170px;
        min-width: 170px;
        text-align: left;
        background: #f8fafc;
        padding: 8px;
        white-space: nowrap;
    }

    .calendar-table td.jadwal-cell {
        width: 40px;
        min-width: 40px;
        height: 30px;
        padding: 2px;
        cursor: pointer;
        vertical-align: middle;
        position: relative;
    }

    .calendar-table td.jadwal-cell.kosong {
        background: #fff !important;
    }

    .calendar-table td.jadwal-cell.ada-dinas {
        background: #22c55e !important;
        color: white !important;
    }

    .calendar-table td.jadwal-cell.hari-libur {
        background: #ef4444 !important;
        color: white !important;
        cursor: not-allowed;
    }

    .calendar-table th.tanggal-merah {
        background: #dc2626 !important;
        color: white !important;
    }

    .calendar-table th.tanggal-merah-sub {
        background: #ef4444 !important;
        color: white !important;
    }

    .calendar-table td.jadwal-cell:hover:not(.hari-libur) {
        outline: 2px solid #2563eb;
        outline-offset: -2px;
    }

    .calendar-table td.jadwal-cell.ada-dinas:hover {
        background: #16a34a !important;
    }

    .nama-pegawai {
        font-size: 11px;
        font-weight: 700;
        white-space: nowrap;
    }

    .calendar-table thead th {
        padding: 5px 2px;
        font-size: 11px;
    }

    .empty-message {
        padding: 25px;
        color: #84909d;
        text-align: center;
    }

    /* MODAL */

    .modal-overlay {
        display: none;
        position: fixed;
        inset: 0;
        background: rgba(15,23,42,.58);
        z-index: 5000;
        align-items: center;
        justify-content: center;
        padding: 15px;
        box-sizing: border-box;
    }

    .modal-box {
        width: 100%;
        max-width: 600px;
        max-height: 90vh;
        overflow-y: auto;
        background: white;
        border-radius: 12px;
        box-shadow: 0 15px 40px rgba(0,0,0,.2);
        position: relative;
        z-index: 5001;
    }

    .modal-header {
        display: flex;
        justify-content: space-between;
        align-items: center;
        padding: 16px 20px;
        color: white;
        background: #123b64;
    }

    .modal-header h3 {
        font-size: 17px;
        margin: 0;
    }

    .modal-close {
        background: none;
        border: none;
        color: white;
        font-size: 25px;
        cursor: pointer;
    }

    .modal-body {
        padding: 20px;
    }

    .form-group {
        margin-bottom: 15px;
    }

    .form-group label {
        display: block;
        margin-bottom: 6px;
        color: #34465a;
        font-size: 13px;
        font-weight: 600;
    }

    .form-control {
        width: 100%;
        box-sizing: border-box;
        padding: 10px 12px;
        border: 1px solid #dce2e9;
        border-radius: 7px;
        font-size: 13px;
        outline: none;
        background: white;
    }

    .form-control:focus {
        border-color: #2563eb;
    }

    .form-row {
        display: grid;
        grid-template-columns: 1fr 1fr;
        gap: 12px;
    }

    /* PEGAWAI */

    .pegawai-search-wrap,
    .lokasi-search-wrap {
        position: relative;
        width: 100%;
        margin-bottom: 10px;
    }

    .pegawai-search-icon,
    .lokasi-search-icon {
        position: absolute;
        left: 13px;
        top: 50%;
        transform: translateY(-50%);
        font-size: 21px;
        color: #64748b;
        pointer-events: none;
        z-index: 2;
    }

    .pegawai-search,
    .lokasi-search {
        width: 100%;
        box-sizing: border-box;
        padding: 11px 14px 11px 42px;
        border: 1px solid #dce2e9;
        border-radius: 7px;
        font-size: 13px;
        outline: none;
        background: #fff;
    }

    .pegawai-search:focus,
    .lokasi-search:focus {
        border-color: #2563eb;
        box-shadow: 0 0 0 2px rgba(37,99,235,.10);
    }

    .pegawai-options {
        display: grid;
        grid-template-columns: 1fr 1fr;
        gap: 8px;
        max-height: 250px;
        overflow-y: auto;
        padding: 10px;
        border: 1px solid #e2e8f0;
        border-radius: 7px;
    }

    .pegawai-option {
        display: flex;
        align-items: center;
        gap: 10px;
        padding: 9px 12px;
        background: #f8fafc;
        border-radius: 5px;
        font-size: 12px;
        font-weight: 400;
        cursor: pointer;
        margin: 0;
    }

    .pegawai-option:hover {
        background: #f0f7ff;
    }

    .pegawai-option input {
        width: 16px;
        height: 16px;
        accent-color: #1e5b91;
        cursor: pointer;
        flex-shrink: 0;
    }

    .pegawai-option[hidden] {
        display: none !important;
    }

    .pegawai-search-empty {
        display: none;
        padding: 12px;
        color: #dc2626;
        text-align: center;
        font-size: 12px;
        grid-column: 1 / -1;
    }

    /* LOKASI */

    .lokasi-dropdown {
        display: none;
        position: absolute;
        bottom: calc(100% + 5px);
        top: auto;
        left: 0;
        right: 0;
        max-height: 230px;
        overflow-y: auto;
        background: white;
        border: 1px solid #dce2e9;
        border-radius: 8px;
        box-shadow: 0 8px 20px rgba(0,0,0,.12);
        z-index: 6000;
    }

    .lokasi-dropdown.tampil {
        display: block;
    }

    .lokasi-group-title {
        padding: 9px 12px 5px;
        background: #f1f5f9;
        color: #64748b;
        font-size: 10px;
        font-weight: 700;
        text-transform: uppercase;
    }

    .lokasi-option {
        display: block;
        width: 100%;
        box-sizing: border-box;
        padding: 10px 13px;
        font-size: 13px;
        color: #334155;
        cursor: pointer;
        border: none;
        border-bottom: 1px solid #f1f5f9;
        background: #fff;
        text-align: left;
    }

    .lokasi-option:hover {
        background: #eff6ff;
        color: #1d4ed8;
    }

    .lokasi-option.terpilih {
        background: #dbeafe;
        color: #1d4ed8;
        font-weight: 600;
    }

    .lokasi-empty {
        padding: 13px;
        text-align: center;
        font-size: 12px;
        color: #94a3b8;
    }

    .lokasi-select-hidden {
        display: none !important;
    }

    .lokasi-lainnya {
        display: none;
        margin-top: 10px;
    }

    .lokasi-lainnya.tampil {
        display: block;
    }

    .modal-footer {
        display: flex;
        justify-content: flex-end;
        gap: 9px;
        padding: 15px 20px;
        border-top: 1px solid #edf0f4;
    }

    .btn-batal,
    .btn-simpan {
        padding: 10px 16px;
        border: none;
        border-radius: 7px;
        cursor: pointer;
    }

    .btn-batal {
        background: #edf0f4;
        color: #475569;
    }

    .btn-simpan {
        background: #1e5b91;
        color: white;
    }

    .btn-simpan:hover {
        background: #164570;
    }

    /* MODAL AKSI */

    .aksi-box {
        max-width: 460px;
    }

    .aksi-unduhan {
        display: grid;
        grid-template-columns: repeat(2, minmax(0, 1fr));
        gap: 7px;
        width: 100%;
        margin-bottom: 5px;
    }

    .aksi-unduhan a {
        min-height: 38px;
        box-sizing: border-box;
        text-align: center;
        line-height: 1.35;
    }

    .aksi-unduhan .btn-unduh-semua {
        background: #176437;
        color: #fff;
    }

    .aksi-unduhan .btn-unduh:hover {
        background: #bbf7d0;
    }

    .aksi-unduhan .btn-unduh-semua:hover {
        background: #14532d;
    }

    @media (max-width: 360px) {
        .aksi-unduhan {
            grid-template-columns: 1fr;
        }
    }

    .aksi-info {
        padding: 18px 20px;
        color: #475569;
        font-size: 13px;
        background: #f8fafc;
        border-bottom: 1px solid #e5e7eb;
    }

    .aksi-list {
        padding: 15px 20px;
    }

    .aksi-item {
        padding: 12px;
        border: 1px solid #e2e8f0;
        border-radius: 8px;
        margin-bottom: 10px;
    }

    .aksi-item:last-child {
        margin-bottom: 0;
    }

    .aksi-item strong {
        display: block;
        color: #123b64;
        font-size: 13px;
        margin-bottom: 10px;
    }

    .aksi-buttons {
        display: flex;
        gap: 7px;
        flex-wrap: wrap;
    }

    .aksi-buttons button,
    .aksi-buttons a {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        padding: 8px 12px;
        border: none;
        border-radius: 6px;
        font-size: 12px;
        font-weight: 600;
        cursor: pointer;
        text-decoration: none;
    }

    .btn-edit {
        background: #1e5b91;
        color: #fff !important;
        width: 100%;
        min-height: 38px;
        box-sizing: border-box;
    }

    .btn-edit:hover {
        background: #164570;
    }

    .btn-unduh {
        background: #dcfce7;
        color: #166534;
    }

    .aksi-kelola {
        display: grid;
        grid-template-columns: repeat(2, minmax(0, 1fr));
        gap: 7px;
        width: 100%;
    }

    .aksi-kelola .form-hapus {
        width: 100%;
        min-width: 0;
    }

    .aksi-kelola .btn-hapus {
        background: #dc2626;
        color: #fff;
        width: 100%;
        min-height: 38px;
        box-sizing: border-box;
    }

    .aksi-kelola .btn-hapus:hover {
        background: #b91c1c;
    }

    .aksi-kelola .btn-hapus:disabled {
        opacity: .65;
        cursor: wait;
    }

    .aksi-buttons form {
        margin: 0;
    }

    /* RESPONSIVE */

    @media(max-width:600px) {
        .jadwal-card {
            padding: 12px;
        }

        .filter-bulan {
            align-items: flex-start;
            flex-direction: column;
        }

        .filter-bulan form {
            width: 100%;
            justify-content: flex-start;
            flex-wrap: wrap;
            margin-left: 0;
        }

        .filter-bulan input {
            flex: 1;
            min-width: 0;
        }

        .btn-jadwal,
        .btn-tambah-jadwal,
        .btn-cetak-pdf {
            flex: 1;
        }

        .form-row,
        .pegawai-options {
            grid-template-columns: 1fr;
        }
    }

/* SI-JOKO 2: nama pegawai satu baris */
.calendar-table {
    table-layout: auto;
    width: max-content;
    min-width: 100%;
}
.calendar-table .col-nama,
.calendar-table .col-nama-body {
    width: auto;
    min-width: 170px;
    max-width: none;
    white-space: nowrap;
    overflow-wrap: normal;
    word-break: normal;
}
.calendar-table .nama-pegawai {
    white-space: nowrap;
    overflow-wrap: normal;
    word-break: normal;
}
.calendar-table .col-no,
.calendar-table .kolom-shift,
.calendar-table thead tr:first-child th {
    white-space: nowrap;
}
.table-jadwal {
    table-layout: auto;
    width: max-content;
    min-width: 100%;
}
.table-jadwal .kolom-nama {
    width: auto;
    max-width: none;
    white-space: nowrap;
    overflow-wrap: normal;
    word-break: normal;
}
@media (max-width: 650px) {
    .calendar-table .col-nama,
    .calendar-table .col-nama-body,
    .table-jadwal .kolom-nama {
        position: static;
    }
}
/* AKHIR SI-JOKO 2: nama pegawai satu baris */
</style>

<div class="jadwal-wrapper">

    @if(session('success'))
        <div class="alert-jadwal alert-success">
            ✓ {{ session('success') }}
        </div>
    @endif

    @if($errors->any())
        <div class="alert-jadwal alert-danger">
            <strong>Terjadi kesalahan:</strong>
            <ul>
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <div class="jadwal-card">

        {{-- BARIS JUDUL BULAN DAN TOMBOL --}}

        <div class="filter-bulan">

            <div class="judul-bulan">
                {{ $namaBulan[$awalBulan->month] }}
                {{ $awalBulan->year }}
            </div>

            <div class="pencarian-jadwal">
                <input
                    type="text"
                    id="cariNamaJadwal"
                    placeholder="⌕ Cari nama pegawai..."
                    autocomplete="off"
                >
            </div>

            <form method="GET" action="{{ route('admin.jadwal-pegawai') }}">

                <input type="month"
                       name="bulan"
                       value="{{ $bulan }}"
                       required>

                <button type="submit" class="btn-jadwal">
                    Tampilkan
                </button>
                <a href="{{ route('admin.jadwal-pegawai') }}" class="btn-jadwal">Bulan ini</a>

                <div class="tambah-jadwal-group">
                    <button type="button"
                            class="btn-tambah-jadwal"
                            onclick="bukaTambah()">
                        ＋ Tambah Jadwal Kegiatan
                    </button>
                </div>

            </form>
        </div>

        {{-- LEGENDA --}}

        <div class="legenda">

            <div class="legenda-item">
                <span class="legenda-warna" style="background:#ef4444"></span>
                Hari Minggu / libur / cuti bersama
            </div>

            <div class="legenda-item">
                <span class="legenda-warna"
                      style="background:white;border:1px solid #d1d5db"></span>
                Tidak ada dinas luar
            </div>

            <div class="legenda-item">
                <span class="legenda-warna" style="background:#22c55e"></span>
                Ada dinas luar / kegiatan luar
            </div>

            <button type="button" class="btn-excel" id="bukaExcel"
                    aria-haspopup="dialog" aria-controls="dialogExcel"
                    title="Unduh data jadwal dalam format Excel">
                <span aria-hidden="true">↓</span> Unduh Excel
            </button>

        </div>

        {{-- TABEL KALENDER --}}

        <div class="table-scroll" id="tableScroll">

            <table class="calendar-table">

                <thead>
                    <tr>
                        <th rowspan="3" class="col-no">No.</th>
                        <th rowspan="3" class="col-nama">Nama Pegawai</th>

                        @for($hari = 1; $hari <= $jumlahHari; $hari++)
                            @php
                                $tanggalObj = $awalBulan->copy()->day($hari);
                                $tanggalKey = $tanggalObj->format('Y-m-d');
                                $isMinggu = $tanggalObj->dayOfWeek === 0;
                                $isLibur = isset($tanggalMerah[$tanggalKey]);
                                $isTanggalMerah = $isMinggu || $isLibur;
                            @endphp

                            <th colspan="2"
                                class="{{ $isTanggalMerah ? 'tanggal-merah' : '' }}"
                                title="{{ $tanggalMerah[$tanggalKey] ?? ($isMinggu ? 'Hari Minggu' : '') }}">
                                {{ $namaHari[$tanggalObj->dayOfWeek] }}
                            </th>
                        @endfor
                    </tr>

                    <tr>
                        @for($hari = 1; $hari <= $jumlahHari; $hari++)
                            @php
                                $tanggalObj = $awalBulan->copy()->day($hari);
                                $tanggalKey = $tanggalObj->format('Y-m-d');
                                $isMinggu = $tanggalObj->dayOfWeek === 0;
                                $isLibur = isset($tanggalMerah[$tanggalKey]);
                                $isTanggalMerah = $isMinggu || $isLibur;
                            @endphp

                            <th colspan="2"
                                class="{{ $isTanggalMerah ? 'tanggal-merah' : '' }}"
                                title="{{ $tanggalMerah[$tanggalKey] ?? ($isMinggu ? 'Hari Minggu' : '') }}">

                                {{ $hari }}

                                @if($isLibur)
                                    <span style="display:block;font-size:9px;font-weight:400;">
                                        {{ $tanggalMerah[$tanggalKey] }}
                                    </span>
                                @elseif($isMinggu)
                                    <span style="display:block;font-size:9px;font-weight:400;">
                                        Minggu
                                    </span>
                                @endif

                            </th>
                        @endfor
                    </tr>

                    <tr>
                        @for($hari = 1; $hari <= $jumlahHari; $hari++)
                            @php
                                $tanggalObj = $awalBulan->copy()->day($hari);
                                $tanggalKey = $tanggalObj->format('Y-m-d');

                                $isTanggalMerah =
                                    $tanggalObj->dayOfWeek === 0 ||
                                    isset($tanggalMerah[$tanggalKey]);
                            @endphp

                            <th class="{{ $isTanggalMerah ? 'tanggal-merah-sub' : '' }}">
                                Pagi
                            </th>

                            <th class="{{ $isTanggalMerah ? 'tanggal-merah-sub' : '' }}">
                                Siang
                            </th>
                        @endfor
                    </tr>
                </thead>

                <tbody>

                    @forelse($pegawaiList as $pegawai)

                        <tr>

                            <td class="col-no">
                                {{ $loop->iteration }}
                            </td>

                            <th class="col-nama-body">
                                <span class="nama-pegawai">
                                    {{ $pegawai->nama }}
                                </span>
                            </th>

                            @for($hari = 1; $hari <= $jumlahHari; $hari++)

                                @php
                                    $tanggalObj = $awalBulan->copy()->day($hari);
                                    $tanggalLengkap = $tanggalObj->format('Y-m-d');

                                    $namaLibur = $tanggalMerah[$tanggalLengkap] ?? null;
                                    $isMinggu = $tanggalObj->dayOfWeek === 0;
                                    $isLibur = !is_null($namaLibur);
                                    $isTanggalMerah = $isMinggu || $isLibur;
                                @endphp

                                @foreach(['Pagi', 'Siang'] as $shift)

                                    @php
                                        $daftarKegiatan = $kegiatanPerTanggal
                                            ->get($tanggalLengkap . '|' . $shift, collect())
                                            ->filter(function ($kegiatan) use ($pegawai) {
                                                return $kegiatan->pegawai->contains('id', $pegawai->id);
                                            });

                                        $kegiatanAktif = $daftarKegiatan
                                            ->filter(function ($kegiatan) {
                                                return $kegiatan->status !== 'dibatalkan';
                                            });

                                        if ($kegiatanAktif->isNotEmpty()) {
                                            $kelasWarna = 'ada-dinas';
                                        } elseif ($isTanggalMerah) {
                                            $kelasWarna = 'hari-libur';
                                        } else {
                                            $kelasWarna = 'kosong';
                                        }

                                        $dataKegiatan = $kegiatanAktif->map(function ($kegiatan) {
                                            return [
                                                'id' => $kegiatan->id,
                                                'nama_kegiatan' => $kegiatan->nama_kegiatan,
                                                'jenis_keperluan' => $kegiatan->jenis_keperluan ?? 'surat_tugas',
                                                'tanggal' => Carbon::parse($kegiatan->tanggal)->format('Y-m-d'),
                                                'jam' => $kegiatan->jam
                                                    ? Carbon::parse($kegiatan->jam)->format('H:i')
                                                    : '',
                                                'shift' => $kegiatan->shift,
                                                'lokasi' => $kegiatan->lokasi,
                                                'maksud' => $kegiatan->maksud,
                                                'keterangan' => $kegiatan->keterangan,
                                                'status' => $kegiatan->status,
                                                'pegawai_ids' => $kegiatan->pegawai->pluck('id')->values(),
                                                'edit_url' => route('admin.jadwal-pegawai.edit', $kegiatan->id),
                                                'delete_url' => route('admin.jadwal-pegawai.destroy', $kegiatan->id),
                                            ];
                                        })->values();
                                    @endphp

                                    <td class="jadwal-cell {{ $kelasWarna }}"
                                        title="{{ $kegiatanAktif->isNotEmpty() ? 'Klik untuk mengedit, menghapus, atau mengunduh surat' : ($namaLibur ?? ($isMinggu ? 'Hari Minggu' : 'Klik untuk menambahkan jadwal')) }}"

                                        @if(!$isTanggalMerah || $kegiatanAktif->isNotEmpty())

                                            @if($kegiatanAktif->isNotEmpty())

                                                onclick="bukaAksi(this)"

                                                data-kegiatan="{{ json_encode($dataKegiatan, JSON_HEX_APOS | JSON_HEX_QUOT | JSON_HEX_TAG | JSON_HEX_AMP) }}"

                                            @else

                                                onclick="bukaTambahSel('{{ $tanggalLengkap }}','{{ $shift }}',{{ $pegawai->id }})"

                                            @endif

                                        @endif>
                                    </td>

                                @endforeach

                            @endfor

                        </tr>

                    @empty

                        <tr>
                            <td colspan="{{ 2 + ($jumlahHari * 2) }}">
                                <div class="empty-message">
                                    Belum ada data pegawai.
                                    Tambahkan pegawai melalui menu Data Pegawai.
                                </div>
                            </td>
                        </tr>

                    @endforelse

                </tbody>

            </table>

        </div>
    </div>
</div>

{{-- PILIH CAKUPAN UNDUHAN EXCEL --}}
<dialog class="excel-dialog" id="dialogExcel" aria-labelledby="judulExcel">
    <div class="modal-header">
        <h3 id="judulExcel">Unduh Excel</h3>
        <button type="button" class="modal-close" id="tutupExcelAtas" aria-label="Tutup">&times;</button>
    </div>

    <form id="formExcel" action="{{ route('admin.jadwal-pegawai') }}" method="GET">
        <input type="hidden" name="export" value="excel">

        <div class="modal-body">
            <div class="form-group">
                <label for="cakupanExcel">Data yang diunduh</label>
                <select class="form-control" id="cakupanExcel" name="cakupan" required>
                    <option value="bulan">Per bulan</option>
                    <option value="tahun">Per tahun</option>
                    <option value="pegawai">Per pegawai</option>
                </select>
            </div>

            <div id="pilihanPegawaiExcel" hidden>
                <div class="form-group">
                    <label for="pegawaiExcel">Nama pegawai</label>
                    <select class="form-control" id="pegawaiExcel" name="pegawai_id" disabled>
                        <option value="">-- Pilih pegawai --</option>
                        @foreach($pegawaiList as $pegawaiExcel)
                            <option value="{{ $pegawaiExcel->id }}">{{ $pegawaiExcel->nama }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="form-group">
                    <label for="periodePegawaiExcel">Periode</label>
                    <select class="form-control" id="periodePegawaiExcel" name="periode_pegawai" disabled>
                        <option value="semua">Semua periode</option>
                        <option value="bulan">Per bulan</option>
                        <option value="tahun">Per tahun</option>
                    </select>
                </div>
            </div>

            <div class="form-group" id="pilihanBulanExcel">
                <label for="bulanExcel">Bulan dan tahun</label>
                <input type="month" class="form-control" id="bulanExcel" name="bulan_export"
                       value="{{ $bulan }}" required>
            </div>

            <div class="form-group" id="pilihanTahunExcel" hidden>
                <label for="tahunExcel">Tahun</label>
                <input type="number" class="form-control" id="tahunExcel" name="tahun_export"
                       min="1900" max="9999" step="1" value="{{ $awalBulan->year }}" disabled>
            </div>
            <p class="excel-note">File .xlsx mengikuti tabel kalender. Setiap bulan memiliki sheet tersendiri.</p>
        </div>

        <div class="modal-footer">
            <button type="button" class="btn-batal" id="tutupExcelBawah">Batal</button>
            <button type="submit" class="btn-simpan btn-ekspor">Unduh Excel</button>
        </div>
    </form>
</dialog>

{{-- MODAL AKSI JADWAL --}}

<div class="modal-overlay" id="modalAksi">

    <div class="modal-box aksi-box">

        <div class="modal-header">
            <h3>Kelola Jadwal Kegiatan</h3>

            <button type="button"
                    class="modal-close"
                    onclick="tutupAksi()">
                &times;
            </button>
        </div>

        <div class="aksi-info" id="infoAksi">
            Pilih edit, hapus, atau unduh surat kegiatan.
        </div>

        <div class="aksi-list" id="daftarAksi"></div>

        <div class="modal-footer">
            <button type="button"
                    class="btn-batal"
                    onclick="tutupAksi()">
                Tutup
            </button>
        </div>

    </div>
</div>

{{-- MODAL TAMBAH / EDIT JADWAL --}}

<div class="modal-overlay" id="modalJadwal">
    <div class="modal-box">

        <div class="modal-header">
            <h3 id="judulModal">Tambah Jadwal Kegiatan</h3>
            <button type="button" class="modal-close" onclick="tutupModal()">&times;</button>
        </div>

        <form id="formJadwal"
              action="{{ route('admin.jadwal-pegawai.store') }}"
              method="POST">

            @csrf

            <input type="hidden" name="_method" id="formMethod" value="POST">
            <input type="hidden" name="status" id="status" value="terjadwal">
            <input type="hidden" name="shift" id="shift" value="Pagi">
            <input type="hidden" name="maksud" id="maksud" value="">

            <div class="modal-body">

                <input type="hidden" name="jenis_keperluan" id="jenis_keperluan" value="surat_tugas">


                <div class="form-group">
                    <label>Nomor Surat *</label>
                    <input type="text" name="keterangan" id="keterangan"
                           class="form-control"
                           placeholder="Contoh: 800.1.11.1/2041/PKM.SKH2"
                           required>
                </div>

                <div class="form-group">
                    <label>Dasar</label>
                    <textarea class="form-control" rows="3" readonly>Otomatis tercantum pada hasil cetak surat tugas sesuai dasar hukum yang telah ditetapkan.</textarea>
                    <small>Dasar hukum akan dicantumkan pada hasil cetak surat.</small>
                </div>

                <div class="form-group">
                    <label>Nama Pegawai yang Bertugas *</label>

                    <div class="pegawai-search-wrap">
                        <span class="pegawai-search-icon">⌕</span>
                        <input type="text"
                               id="inputCariPegawai"
                               class="pegawai-search"
                               placeholder="Cari nama pegawai..."
                               autocomplete="off">
                    </div>

                    <div class="pegawai-options" id="daftarPegawaiOptions">

                        @foreach($pegawaiList as $pegawai)
                            <label class="pegawai-option">
                                <input type="checkbox"
                                       name="pegawai_ids[]"
                                       value="{{ $pegawai->id }}">
                                <span>{{ $pegawai->nama }}</span>
                            </label>
                        @endforeach

                        <div class="pegawai-search-empty" id="pegawaiSearchEmpty">
                            Nama pegawai tidak ditemukan.
                        </div>
                    </div>
                </div>

                <div class="form-group">
                    <label>Kegiatan / Untuk *</label>
                    <textarea name="nama_kegiatan" id="nama_kegiatan"
                              class="form-control" rows="3"
                              placeholder="Contoh: Menghadiri kegiatan Kelas Ibu Balita"
                              required></textarea>
                </div>

                <div class="form-row">

                    <div class="form-group">
                        <label>Tanggal Kegiatan *</label>
                        <input type="date" name="tanggal" id="tanggal"
                               class="form-control" required>
                    </div>

                    <div class="form-group">
                        <label>Jam Mulai Kegiatan *</label>
                        <input type="time" name="jam" id="jam"
                               class="form-control" required>
                        <small style="color:#64748b;">
                            Otomatis menentukan kolom Pagi atau Siang.
                        </small>
                    </div>

                </div>

                <div class="form-group">
                    <label>Lokasi *</label>

                    <div class="lokasi-search-wrap">

                        <span class="lokasi-search-icon">⌕</span>

                        <input type="text"
                               id="inputCariLokasi"
                               class="lokasi-search"
                               placeholder="Cari desa atau sekolah..."
                               autocomplete="off">

                        <div class="lokasi-dropdown" id="daftarLokasi"></div>
                    </div>

                    <div class="form-group" id="dusunContainer" style="display:none; margin-top:12px;">
                        <label>Dusun *</label>

                        <select id="dusun_pilihan" class="form-control">
                            <option value="">Pilih dusun</option>
                        </select>
                    </div>

                    <select id="lokasi_pilihan" class="lokasi-select-hidden">
                        <option value="">Pilih lokasi</option>

                        <optgroup label="Desa">
                            <option value="Tlogo">Desa Tlogo</option>
                            <option value="Pucungwetan">Desa Pucungwetan</option>
                            <option value="Pulus">Desa Pulus</option>
                            <option value="Kalibening">Desa Kalibening</option>
                            <option value="Garunglor">Desa Garunglor</option>
                            <option value="Kajeksan">Desa Kajeksan</option>
                            <option value="Kupangan">Desa Kupangan</option>
                        </optgroup>

                        <optgroup label="Sekolah">
                            <option value="SDN 01 Tlogo">SDN 01 Tlogo</option>
                            <option value="SDN 02 Tlogo">SDN 02 Tlogo</option>
                            <option value="SDN 03 Tlogo">SDN 03 Tlogo</option>
                            <option value="SDN 01 Pucungwetan">SDN 01 Pucungwetan</option>
                            <option value="SDN 02 Pucungwetan">SDN 02 Pucungwetan</option>
                            <option value="SDN Pulus">SDN Pulus</option>
                            <option value="SDN 01 Kalibening">SDN 01 Kalibening</option>
                            <option value="SDN 02 Kalibening">SDN 02 Kalibening</option>
                            <option value="SDN 01 Garunglor">SDN 01 Garunglor</option>
                            <option value="SDN 02 Garunglor">SDN 02 Garunglor</option>
                            <option value="SDN Kajeksan">SDN Kajeksan</option>
                            <option value="SDN Kupangan">SDN Kupangan</option>
                            <option value="SMP N 3 Sukoharjo">SMP N 3 Sukoharjo</option>
                            <option value="SMP N 4 Satu Atap Sukoharjo">SMP N 4 Satu Atap Sukoharjo</option>
                            <option value="MTs Al Fikri Sukoharjo">MTs Al Fikri Sukoharjo</option>
                        </optgroup>

                        <optgroup label="Lainnya">
                            <option value="__lainnya__">Lainnya (Isi Sendiri)</option>
                        </optgroup>
                    </select>

                    <input type="hidden" name="lokasi" id="lokasi">

                    <div class="lokasi-lainnya" id="lokasiLainnya">
                        <input type="text"
                               id="lokasi_manual"
                               class="form-control"
                               placeholder="Masukkan nama lokasi lainnya">
                    </div>
                </div>

            </div>

            <div class="modal-footer">
                <button type="button" class="btn-batal" onclick="tutupModal()">
                    Batal
                </button>

                <button type="submit" class="btn-simpan">
                    Simpan Jadwal
                </button>
            </div>

        </form>
    </div>
</div>

<script>

document.addEventListener('DOMContentLoaded', function () {

    const modalJadwal = document.getElementById('modalJadwal');
    const modalAksi = document.getElementById('modalAksi');
    const formJadwal = document.getElementById('formJadwal');

    const urlStore = @json(route('admin.jadwal-pegawai.store'));
    const urlUpdate = @json(url('/admin/jadwal-pegawai'));
    const bulanTerpilih = @json($bulan);
    const tokenCSRF = @json(csrf_token());

    const judulModal = document.getElementById('judulModal');
    const inputJam = document.getElementById('jam');
    const inputShift = document.getElementById('shift');

    const pilihanLokasi = document.getElementById('lokasi_pilihan');
    const inputLokasi = document.getElementById('inputCariLokasi');
    const daftarLokasi = document.getElementById('daftarLokasi');
    const lokasiManual = document.getElementById('lokasi_manual');
    const lokasiTersembunyi = document.getElementById('lokasi');
    const kotakLokasiLainnya = document.getElementById('lokasiLainnya');
    const dusunContainer = document.getElementById('dusunContainer');
    const pilihanDusun = document.getElementById('dusun_pilihan');

    // Daftar dusun berdasarkan desa
    const daftarDusun = {
        Tlogo: [
            'Tlogo',
            'Gudang',
            'Tugon',
            'Tiyoso',
            'Plintaran'
        ],

        Pucungwetan: [
            'Pandaklor',
            'Pandakkidul',
            'Pucungwetan',
            'Kalimangli'
        ],

        Pulus: [
            'Tlodas',
            'Pulus'
        ],

        Kalibening: [
            'Tembok',
            'Lamuk',
            'Kalibening',
            'Prumasan'
        ],

        Garunglor: [
            'Karang Tengah',
            'Kalisalak',
            'Munggangsari'
        ],

        Kajeksan: [
            'Kajeksan',
            'Wanalaga',
            'Slatri',
            'Banaran'
        ],

        Kupangan: [
            'Kupangan',
            'Kedawung'
        ]
    };

    const inputPegawai = document.getElementById('inputCariPegawai');
    const daftarPegawai = document.getElementById('daftarPegawaiOptions');
    const pesanPegawaiKosong = document.getElementById('pegawaiSearchEmpty');

    const daftarAksi = document.getElementById('daftarAksi');

    function isiNilai(id, nilai) {
        const item = document.getElementById(id);

        if (!item) return;

        if (item.tagName === 'H3') {
            item.textContent = nilai ?? '';
        } else {
            item.value = nilai ?? '';
        }
    }

    inputJam.addEventListener('change', function () {
        if (!this.value) return;

        const jamMulai = parseInt(this.value.split(':')[0], 10);

        inputShift.value = jamMulai < 12 ? 'Pagi' : 'Siang';
    });

    // =========================================
    // PENCARIAN DAN PILIH LOKASI
    // =========================================

    function filterLokasi() {

        const kata = inputLokasi.value
            .trim()
            .toLocaleLowerCase('id');

        daftarLokasi.innerHTML = '';

        let jumlah = 0;

        Array.from(pilihanLokasi.children).forEach(function (group) {

            if (group.tagName !== 'OPTGROUP') return;

            const pilihanCocok = Array.from(group.querySelectorAll('option'))
                .filter(function (option) {
                    return option.textContent
                        .toLocaleLowerCase('id')
                        .includes(kata);
                });

            if (pilihanCocok.length === 0) return;

            const judul = document.createElement('div');
            judul.className = 'lokasi-group-title';
            judul.textContent = group.label;

            daftarLokasi.appendChild(judul);

            pilihanCocok.forEach(function (option) {

                const tombol = document.createElement('button');

                tombol.type = 'button';
                tombol.className = 'lokasi-option';
                tombol.textContent = option.textContent;

                if (pilihanLokasi.value === option.value) {
                    tombol.classList.add('terpilih');
                }

                tombol.addEventListener('click', function () {
                    pilihLokasi(option.value, option.textContent);
                });

                daftarLokasi.appendChild(tombol);

                jumlah++;
            });

        });

        if (jumlah === 0) {

            const kosong = document.createElement('div');

            kosong.className = 'lokasi-empty';
            kosong.textContent = 'Lokasi tidak ditemukan.';

            daftarLokasi.appendChild(kosong);
        }

        daftarLokasi.classList.add('tampil');
    }

    function pilihLokasi(value, nama) {

        pilihanLokasi.value = value;
        inputLokasi.value = nama;

        // Jika memilih desa, tampilkan pilihan dusun
        if (daftarDusun[value]) {

            dusunContainer.style.display = 'block';

            pilihanDusun.innerHTML =
                '<option value="">Pilih dusun</option>';

            daftarDusun[value].forEach(function (dusun) {

                const option = document.createElement('option');

                option.value = dusun;
                option.textContent = 'Dusun ' + dusun;

                pilihanDusun.appendChild(option);

            });

            pilihanDusun.value = '';
            lokasiTersembunyi.value = '';

            kotakLokasiLainnya.classList.remove('tampil');
            lokasiManual.required = false;

            daftarLokasi.classList.remove('tampil');

            return;
        }

        // Jika bukan desa, sembunyikan pilihan dusun
        dusunContainer.style.display = 'none';
        pilihanDusun.innerHTML = '<option value="">Pilih dusun</option>';

        if (value === '__lainnya__') {

            kotakLokasiLainnya.classList.add('tampil');
            lokasiManual.required = true;

            lokasiTersembunyi.value = lokasiManual.value.trim();

            daftarLokasi.classList.remove('tampil');

            lokasiManual.focus();

            return;
        }

        kotakLokasiLainnya.classList.remove('tampil');

        lokasiManual.required = false;
        lokasiManual.value = '';

        lokasiTersembunyi.value = value;

        daftarLokasi.classList.remove('tampil');
    }

    function ubahLokasi() {

    const desa = pilihanLokasi.value;

    // Jika desa dipilih, dusun wajib dipilih
    if (daftarDusun[desa]) {

        const dusun = pilihanDusun.value;

        if (!dusun) {
            lokasiTersembunyi.value = '';
            return;
        }

        // Format baru: Dusun Lamuk Desa Kalibening
        lokasiTersembunyi.value =
            'Dusun ' + dusun + ' Desa ' + desa;

        return;
    }

    if (desa === '__lainnya__') {

        lokasiTersembunyi.value = lokasiManual.value.trim();

    } else {

        lokasiTersembunyi.value = desa;
    }
}

    function resetPencarianLokasi() {

    inputLokasi.value = '';
    pilihanLokasi.value = '';

    lokasiManual.value = '';
    lokasiManual.required = false;

    lokasiTersembunyi.value = '';

    kotakLokasiLainnya.classList.remove('tampil');

    dusunContainer.style.display = 'none';
    pilihanDusun.innerHTML =
        '<option value="">Pilih dusun</option>';

    daftarLokasi.innerHTML = '';
    daftarLokasi.classList.remove('tampil');
}

// =========================================
// EVENT PENCARIAN LOKASI
// =========================================

// Tampilkan daftar lokasi ketika kolom diklik
inputLokasi.addEventListener('focus', function () {
    filterLokasi();
});

// Filter lokasi ketika pengguna mengetik
inputLokasi.addEventListener('input', function () {
    filterLokasi();
});

// Tampilkan daftar lokasi ketika kolom diklik kembali
inputLokasi.addEventListener('click', function () {
    filterLokasi();
});

// Perbarui lokasi ketika dusun dipilih
pilihanDusun.addEventListener('change', function () {
    ubahLokasi();
});

    // =========================================
    // PENCARIAN PEGAWAI
    // =========================================

    function filterPegawai() {

        const kata = inputPegawai.value
            .toLocaleLowerCase('id')
            .trim()
            .replace(/\s+/g, ' ');

        const semuaPegawai =
            daftarPegawai.querySelectorAll('.pegawai-option');

        let jumlah = 0;

        semuaPegawai.forEach(function (item) {

            const nama = item.textContent
                .toLocaleLowerCase('id')
                .replace(/\s+/g, ' ')
                .trim();

            const cocok = nama.includes(kata);

            item.hidden = !cocok;

            if (cocok) jumlah++;
        });

        pesanPegawaiKosong.style.display =
            jumlah === 0 ? 'block' : 'none';
    }

    function resetPencarianPegawai() {

        inputPegawai.value = '';

        daftarPegawai.querySelectorAll('.pegawai-option').forEach(function (item) {
            item.hidden = false;
        });

        pesanPegawaiKosong.style.display = 'none';
    }

    function pilihPegawai(id) {

        const checkbox = document.querySelector(
            'input[name="pegawai_ids[]"][value="' + id + '"]'
        );

        if (checkbox) checkbox.checked = true;
    }

    inputPegawai.addEventListener('input', filterPegawai);

    // =========================================
    // TAMBAH JADWAL
    // =========================================

    
function bukaTambah() {
    window.location.href = "{{ route('admin.jadwal-pegawai.create') }}";
}

function bukaTambahSel(tanggal, shift, pegawaiId) {

    const params = new URLSearchParams({
        tanggal: tanggal,
        shift: shift,
        pegawai_id: pegawaiId
    });

    window.location.href =
        "{{ route('admin.jadwal-pegawai.create') }}?" + params.toString();
}


    
function bukaTambah() {
    window.location.href = "{{ route('admin.jadwal-pegawai.create') }}";
}

function bukaTambahSel(tanggal, shift, pegawaiId) {

    const params = new URLSearchParams({
        tanggal: tanggal,
        shift: shift,
        pegawai_id: pegawaiId
    });

    window.location.href =
        "{{ route('admin.jadwal-pegawai.create') }}?" + params.toString();
}


    // =========================================
    // EDIT JADWAL
    // =========================================

    function bukaEdit(data) {

        formJadwal.reset();

        resetPencarianLokasi();
        resetPencarianPegawai();

        formJadwal.action = urlUpdate + '/' + data.id;

        isiNilai('formMethod', 'PUT');
        isiNilai('judulModal', 'Edit Jadwal Kegiatan');
        isiNilai('jenis_keperluan', data.jenis_keperluan || 'surat_tugas');
        isiNilai('nama_kegiatan', data.nama_kegiatan);
        isiNilai('tanggal', data.tanggal);
        isiNilai('shift', data.shift || 'Pagi');
        isiNilai('maksud', data.maksud);
        isiNilai('keterangan', data.keterangan);
        isiNilai('status', data.status || 'terjadwal');
        isiNilai('jam', data.jam || '');

        const lokasi = data.lokasi || '';

// Membaca format baru: Dusun Lamuk Desa Kalibening
const lokasiBaru = lokasi.match(
    /^Dusun (.+?) Desa (.+)$/
);

// Membaca format lama: Desa Kalibening - Dusun Lamuk
const lokasiLama = lokasi.match(
    /^Desa (.+?) - Dusun (.+)$/
);

if (lokasiBaru || lokasiLama) {

    let dusun;
    let desa;

    if (lokasiBaru) {
        dusun = lokasiBaru[1];
        desa = lokasiBaru[2];
    } else {
        desa = lokasiLama[1];
        dusun = lokasiLama[2];
    }

    const optionDesa = Array.from(pilihanLokasi.options)
        .find(function (item) {
            return item.value === desa;
        });

    if (optionDesa && daftarDusun[desa]) {

        pilihLokasi(desa, optionDesa.textContent.trim());

        pilihanDusun.value = dusun;

        // Simpan menggunakan format baru
        lokasiTersembunyi.value =
            'Dusun ' + dusun + ' Desa ' + desa;
    }

} else {

    const option = Array.from(pilihanLokasi.options)
        .find(function (item) {
            return item.value === lokasi;
        });

    if (option && lokasi !== '__lainnya__') {

        pilihLokasi(lokasi, option.textContent.trim());

    } else {

        pilihLokasi('__lainnya__', 'Lainnya (Isi Sendiri)');

        lokasiManual.value = lokasi;
        lokasiTersembunyi.value = lokasi;

    }
}

        const pegawaiTerpilih = (data.pegawai_ids || []).map(String);

        document.querySelectorAll('input[name="pegawai_ids[]"]').forEach(function (item) {
            item.checked = pegawaiTerpilih.includes(item.value);
        });

        modalJadwal.style.display = 'flex';
    }

    // =========================================
    // MODAL AKSI
    // =========================================

    function bukaAksi(element) {

        let data;

        try {
            data = JSON.parse(element.dataset.kegiatan);
        } catch (error) {
            alert('Data kegiatan gagal dibaca.');
            return;
        }

        daftarAksi.innerHTML = '';

        data.forEach(function (kegiatan) {

            const item = document.createElement('div');
            item.className = 'aksi-item';

            const nama = document.createElement('strong');
            nama.textContent = kegiatan.nama_kegiatan || 'Kegiatan';

            const tanggal = document.createElement('p');
            tanggal.textContent = 'Tanggal: ' + (kegiatan.tanggal || '-');

            const lokasi = document.createElement('p');
            lokasi.textContent = 'Lokasi: ' + (kegiatan.lokasi || '-');

            const jam = document.createElement('p');
            jam.textContent = 'Jam mulai: ' + (kegiatan.jam || '-');

            const tombol = document.createElement('div');
            tombol.className = 'aksi-buttons';

            // EDIT DAN HAPUS BERADA DALAM SATU BARIS
            const grupKelola = document.createElement('div');
            grupKelola.className = 'aksi-kelola';

            const edit = document.createElement('a');
            edit.className = 'btn-edit';
            edit.href = kegiatan.edit_url;
            edit.textContent = 'Edit Jadwal';
            grupKelola.appendChild(edit);

            const formHapus = document.createElement('form');
            formHapus.className = 'form-hapus';
            formHapus.method = 'POST';
            formHapus.action = kegiatan.delete_url;

            const token = document.createElement('input');
            token.type = 'hidden';
            token.name = '_token';
            token.value = tokenCSRF;
            formHapus.appendChild(token);

            const metode = document.createElement('input');
            metode.type = 'hidden';
            metode.name = '_method';
            metode.value = 'DELETE';
            formHapus.appendChild(metode);

            const hapus = document.createElement('button');
            hapus.type = 'submit';
            hapus.className = 'btn-hapus';
            hapus.textContent = 'Hapus';
            formHapus.appendChild(hapus);

            formHapus.addEventListener('submit', function (event) {
                const yakin = window.confirm(
                    'Hapus jadwal "' + (kegiatan.nama_kegiatan || 'Kegiatan') +
                    '"? Jadwal seluruh pegawai yang terkait dan surat kegiatan ini juga akan dihapus.'
                );

                if (!yakin) {
                    event.preventDefault();
                    return;
                }

                hapus.disabled = true;
                hapus.textContent = 'Menghapus...';
            });

            grupKelola.appendChild(formHapus);
            tombol.appendChild(grupKelola);

            // TOMBOL UNDUH DOKUMEN PDF LANGSUNG
            if (kegiatan.status !== 'dibatalkan') {

                const urlKegiatan = urlUpdate + '/' + encodeURIComponent(String(kegiatan.id));
                const urlPaketSurat = urlKegiatan + '/paket-surat';

                const grupUnduhan = document.createElement('div');
                grupUnduhan.className = 'aksi-unduhan';

                const pilihanDokumen = [
                    { jenis: 'surat_tugas', judul: 'Unduh Surat Tugas' },
                    { jenis: 'sppd', judul: 'Unduh SPD' },
                    { jenis: 'laporan', judul: 'Unduh Hasil' },
                    { jenis: 'semua', judul: 'Unduh Semua (1 PDF)' }
                ];

                pilihanDokumen.forEach(function (dokumen) {
                    const tautan = document.createElement('a');
                    tautan.className = dokumen.jenis === 'semua' ? 'btn-unduh-semua' : 'btn-unduh';
                    tautan.href = urlPaketSurat + '/' + dokumen.jenis + '/pdf';
                    tautan.textContent = dokumen.judul;
                    grupUnduhan.appendChild(tautan);
                });

                tombol.appendChild(grupUnduhan);
            }

            item.appendChild(nama);
            item.appendChild(tanggal);
            item.appendChild(jam);
            item.appendChild(lokasi);
            item.appendChild(tombol);

            daftarAksi.appendChild(item);
        });

        modalAksi.style.display = 'flex';
    }

    function tutupAksi() {
        modalAksi.style.display = 'none';
    }

    function tutupModal() {
        modalJadwal.style.display = 'none';
    }

    // =========================================
    // VALIDASI DAN SIMPAN
    // =========================================

    formJadwal.addEventListener('submit', function (event) {

        ubahLokasi();

        if (pilihanLokasi.value === '__lainnya__' && !lokasiManual.value.trim()) {

            event.preventDefault();

            alert('Silakan isi lokasi kegiatan.');
            lokasiManual.focus();

            return;
        }

        if (!lokasiTersembunyi.value.trim()) {

            event.preventDefault();

            alert('Silakan pilih lokasi kegiatan.');

            inputLokasi.focus();

            return;
        }

        const pegawaiTerpilih = document.querySelectorAll(
            'input[name="pegawai_ids[]"]:checked'
        );

        if (pegawaiTerpilih.length === 0) {

            event.preventDefault();

            alert('Silakan pilih minimal satu pegawai.');

            inputPegawai.focus();

            return;
        }

    });

    // =========================================
    // TUTUP MODAL
    // =========================================

    window.addEventListener('click', function (event) {

        if (event.target === modalJadwal) {
            tutupModal();
        }

        if (event.target === modalAksi) {
            tutupAksi();
        }

        if (!event.target.closest('.lokasi-search-wrap')) {
            daftarLokasi.classList.remove('tampil');
        }

    });

    document.addEventListener('keydown', function (event) {

        if (event.key === 'Escape') {
            tutupModal();
            tutupAksi();
            daftarLokasi.classList.remove('tampil');
        }

    });

    // =========================================
    // SCROLL KALENDER
    // =========================================

    const tabel = document.querySelector('.table-scroll');

    if (tabel) {
        tabel.scrollLeft = 0;
    }

    // =========================================
    // PENCARIAN NAMA PEGAWAI PADA TABEL JADWAL
    // =========================================

    const cariNamaJadwal = document.getElementById('cariNamaJadwal');

    cariNamaJadwal.addEventListener('input', function () {

        const kataKunci = this.value
            .toLocaleLowerCase('id')
            .trim()
            .replace(/\s+/g, ' ');

        const semuaBaris = document.querySelectorAll(
            '.calendar-table tbody tr'
        );

        semuaBaris.forEach(function (baris) {

            const kolomNama = baris.querySelector('.col-nama-body');

            // Baris pesan ketika belum ada data pegawai
            if (!kolomNama) return;

            const nama = kolomNama.textContent
                .toLocaleLowerCase('id')
                .trim()
                .replace(/\s+/g, ' ');

            baris.style.display = nama.includes(kataKunci) ? '' : 'none';

        });

    });

    // =========================================
    // FUNGSI GLOBAL
    // =========================================

    window.bukaTambah = bukaTambah;
    window.bukaTambahSel = bukaTambahSel;
    window.bukaEdit = bukaEdit;
    window.bukaAksi = bukaAksi;
    window.tutupModal = tutupModal;
    window.tutupAksi = tutupAksi;
    window.filterLokasi = filterLokasi;
    window.pilihLokasi = pilihLokasi;
    window.ubahLokasi = ubahLokasi;
    window.filterPegawai = filterPegawai;
    window.resetPencarianPegawai = resetPencarianPegawai;
    window.pilihPegawai = pilihPegawai;

});

</script>

{{-- Interaksi pilihan unduhan Excel; tidak mengubah kalender. --}}
<script>
document.addEventListener('DOMContentLoaded', function () {
    const dialog = document.getElementById('dialogExcel');
    const form = document.getElementById('formExcel');
    const cakupan = document.getElementById('cakupanExcel');
    const pegawai = document.getElementById('pegawaiExcel');
    const periodePegawai = document.getElementById('periodePegawaiExcel');
    const bulan = document.getElementById('bulanExcel');
    const tahun = document.getElementById('tahunExcel');

    function sinkronPilihanExcel() {
        const individual = cakupan.value === 'pegawai';
        document.getElementById('pilihanPegawaiExcel').hidden = !individual;
        pegawai.disabled = !individual;
        pegawai.required = individual;
        periodePegawai.disabled = !individual;
        periodePegawai.required = individual;

        const periode = individual ? periodePegawai.value : cakupan.value;
        const bulanan = periode === 'bulan';
        const tahunan = periode === 'tahun';

        document.getElementById('pilihanBulanExcel').hidden = !bulanan;
        bulan.disabled = !bulanan;
        bulan.required = bulanan;

        document.getElementById('pilihanTahunExcel').hidden = !tahunan;
        tahun.disabled = !tahunan;
        tahun.required = tahunan;
    }

    document.getElementById('bukaExcel').addEventListener('click', function () {
        sinkronPilihanExcel();
        dialog.showModal();
    });
    document.getElementById('tutupExcelAtas').addEventListener('click', () => dialog.close());
    document.getElementById('tutupExcelBawah').addEventListener('click', () => dialog.close());
    cakupan.addEventListener('change', sinkronPilihanExcel);
    periodePegawai.addEventListener('change', sinkronPilihanExcel);
    form.addEventListener('submit', function () {
        // URL unduh mengembalikan lampiran .xlsx sehingga halaman tetap sama.
        dialog.close();
    });

    sinkronPilihanExcel();
});
</script>

{{-- Kalender mengikuti waktu WIB selama menampilkan bulan berjalan. --}}
<script>
document.addEventListener('DOMContentLoaded', function () {
    const bulanTampil = @json($bulan);
    const bulanSaatRender = @json($bulanBerjalan);

    // Bulan yang berbeda dari bulan berjalan adalah pilihan manual.
    if (bulanTampil !== bulanSaatRender) return;

    const urlBulanIni = new URL(window.location.href);
    urlBulanIni.searchParams.delete('bulan');
    if (urlBulanIni.href !== window.location.href) {
        // Jika bulan berjalan dipilih, lepaskan filter agar refresh tetap dinamis.
        window.history.replaceState(window.history.state, '', urlBulanIni.href);
    }

    const formatBulan = new Intl.DateTimeFormat('en-CA', {
        timeZone: 'Asia/Jakarta',
        year: 'numeric',
        month: '2-digit'
    });

    function periksaBulan() {
        if (document.hidden) return;

        const bagian = formatBulan.formatToParts(new Date());
        const tahun = bagian.find(function (item) { return item.type === 'year'; }).value;
        const bulan = bagian.find(function (item) { return item.type === 'month'; }).value;
        if (tahun + '-' + bulan === bulanTampil) return;

        // Jangan mengganggu pengisian atau pengubahan jadwal yang sedang berlangsung.
        const modalAktif = Array.from(document.querySelectorAll('.modal-overlay'))
            .some(function (modal) { return window.getComputedStyle(modal).display !== 'none'; });
        if (modalAktif || document.getElementById('dialogExcel')?.open) return;

        const inputBulan = document.querySelector('input[name="bulan"]');
        if (inputBulan && (document.activeElement === inputBulan || inputBulan.value !== bulanTampil)) {
            return;
        }

        window.location.replace(urlBulanIni.href);
    }

    periksaBulan();
    window.setInterval(periksaBulan, 15000);
    window.addEventListener('pageshow', periksaBulan);
    document.addEventListener('visibilitychange', periksaBulan);
});
</script>

@endsection