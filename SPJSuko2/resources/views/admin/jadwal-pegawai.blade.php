@extends('layouts.admin')

@section('title', 'Jadwal Pegawai')
@section('page-title', 'Jadwal Pegawai')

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

    $awalBulan = $awalBulan ?? now()->startOfMonth();
    $jumlahHari = $awalBulan->daysInMonth;
    $bulan = $awalBulan->format('Y-m');

    $pegawaiList = $pegawaiList ?? collect();
    $kegiatanPerTanggal = $kegiatanPerTanggal ?? collect();

    $bulanSebelumnya = $awalBulan->copy()->subMonth()->format('Y-m');
    $bulanBerikutnya = $awalBulan->copy()->addMonth()->format('Y-m');

    /*
    |--------------------------------------------------------------------------
    | HARI LIBUR NASIONAL DAN CUTI BERSAMA INDONESIA 2026
    |--------------------------------------------------------------------------
    */

    $tanggalMerah = [
        '2026-01-01' => 'Libur Nasional - Tahun Baru Masehi',
        '2026-01-16' => 'Libur Nasional - Isra Mikraj',

        '2026-02-16' => 'Cuti Bersama - Tahun Baru Imlek',
        '2026-02-17' => 'Libur Nasional - Tahun Baru Imlek',

        '2026-03-18' => 'Cuti Bersama - Hari Suci Nyepi',
        '2026-03-19' => 'Libur Nasional - Hari Suci Nyepi',
        '2026-03-20' => 'Cuti Bersama - Idulfitri',
        '2026-03-21' => 'Libur Nasional - Idulfitri',
        '2026-03-22' => 'Libur Nasional - Idulfitri',
        '2026-03-23' => 'Cuti Bersama - Idulfitri',
        '2026-03-24' => 'Cuti Bersama - Idulfitri',

        '2026-04-03' => 'Libur Nasional - Wafat Yesus Kristus',
        '2026-04-05' => 'Libur Nasional - Paskah',

        '2026-05-01' => 'Libur Nasional - Hari Buruh',
        '2026-05-14' => 'Libur Nasional - Kenaikan Yesus Kristus',
        '2026-05-15' => 'Cuti Bersama - Kenaikan Yesus Kristus',
        '2026-05-27' => 'Libur Nasional - Iduladha',
        '2026-05-28' => 'Cuti Bersama - Iduladha',
        '2026-05-31' => 'Libur Nasional - Hari Raya Waisak',

        '2026-06-01' => 'Libur Nasional - Hari Lahir Pancasila',
        '2026-06-16' => 'Libur Nasional - Tahun Baru Islam',

        '2026-08-17' => 'Libur Nasional - Hari Kemerdekaan RI',
        '2026-08-25' => 'Libur Nasional - Maulid Nabi Muhammad',

        '2026-12-24' => 'Cuti Bersama - Hari Natal',
        '2026-12-25' => 'Libur Nasional - Hari Natal',
    ];

    $editKegiatan = $editKegiatan ?? null;
@endphp


<style>
    .jadwal-wrapper {
        width: 100%;
    }

    .jadwal-header {
        display: flex;
        justify-content: space-between;
        align-items: center;
        flex-wrap: wrap;
        gap: 12px;
        margin-bottom: 20px;
    }

    .jadwal-header h2 {
        color: #123b64;
        font-size: 23px;
        margin: 0 0 5px;
    }

    .jadwal-header p {
        color: #7b8490;
        font-size: 13px;
        margin: 0;
    }

    .jadwal-card {
        background: white;
        border: 1px solid #e8edf2;
        border-radius: 12px;
        padding: 20px;
        margin-bottom: 20px;
        box-shadow: 0 3px 12px rgba(0,0,0,.04);
    }

    .btn-jadwal {
        border: none;
        background: #1e5b91;
        color: white;
        padding: 10px 16px;
        border-radius: 7px;
        cursor: pointer;
        font-size: 13px;
        font-weight: 600;
    }

    .btn-jadwal:hover {
        background: #164570;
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

    /* PILIH BULAN */

    .filter-bulan {
        display: flex;
        align-items: center;
        justify-content: space-between;
        flex-wrap: wrap;
        gap: 12px;
        margin-bottom: 18px;
    }

    .filter-bulan form {
        display: flex;
        align-items: center;
        gap: 8px;
        flex-wrap: wrap;
    }

    .filter-bulan input {
        border: 1px solid #dce3eb;
        border-radius: 7px;
        padding: 9px 11px;
        color: #123b64;
        font-size: 13px;
    }

    .btn-navigasi {
        display: inline-block;
        text-decoration: none;
        background: #edf3f8;
        color: #24547e;
        border-radius: 7px;
        padding: 9px 12px;
        font-size: 13px;
        font-weight: 600;
    }

    .btn-navigasi:hover {
        background: #dce9f5;
    }

    .judul-bulan {
        color: #123b64;
        font-weight: 700;
        font-size: 20px;
    }

    /* LEGENDA */

    .legenda {
        display: flex;
        flex-wrap: wrap;
        gap: 15px;
        margin-bottom: 17px;
    }

    .legenda-item {
        display: flex;
        align-items: center;
        gap: 7px;
        color: #596779;
        font-size: 12px;
    }

    .legenda-warna {
        width: 16px;
        height: 16px;
        border-radius: 4px;
    }

    /* TABEL */

    .table-scroll {
        width: 100%;
        overflow: auto;
        border: 1px solid #dfe6ed;
        border-radius: 9px;
    }

    .calendar-table {
        width: 100%;
        min-width: 1250px;
        border-collapse: separate;
        border-spacing: 0;
        font-size: 11px;
    }

    .calendar-table th,
    .calendar-table td {
        border-right: 1px solid #e0e6ed;
        border-bottom: 1px solid #e0e6ed;
        padding: 7px 5px;
        text-align: center;
    }

    .calendar-table thead th {
        background: #123b64;
        color: white;
        position: sticky;
        top: 0;
        z-index: 3;
    }

    .calendar-table thead tr:nth-child(2) th {
        background: #24547e;
    }

    .calendar-table thead tr:nth-child(3) th {
        background: #416789;
        font-size: 10px;
    }

    .calendar-table th.col-no {
        position: sticky;
        left: 0;
        z-index: 7;
        min-width: 45px;
        width: 45px;
    }

    .calendar-table th.col-nama {
        position: sticky;
        left: 45px;
        z-index: 7;
        min-width: 190px;
        width: 190px;
    }

    .calendar-table td.col-no {
        position: sticky;
        left: 0;
        z-index: 2;
        width: 45px;
        min-width: 45px;
        background: #f8fafc;
        color: #123b64;
        font-weight: 700;
    }

    .calendar-table th.col-nama-body {
        position: sticky;
        left: 45px;
        z-index: 2;
        min-width: 190px;
        text-align: left;
        background: #f8fafc;
        padding: 10px;
    }

    .nama-pegawai {
        display: block;
        font-size: 12px;
        color: #263b50;
        font-weight: 700;
        margin-bottom: 7px;
    }

    .btn-tambah-pegawai {
        border: none;
        background: #e5eff8;
        color: #24547e;
        padding: 5px 8px;
        border-radius: 5px;
        font-size: 10px;
        cursor: pointer;
    }

    .calendar-table td.jadwal-cell {
        min-width: 64px;
        height: 66px;
        cursor: pointer;
        vertical-align: middle;
        background: #f1f3f5;
        color: #87919d;
    }

    .calendar-table td.jadwal-cell:hover {
        outline: 2px solid #2563eb;
        outline-offset: -2px;
    }

    /* TANGGAL MERAH */

    .calendar-table th.tanggal-merah {
        background: #b91c1c !important;
        color: white;
    }

    .calendar-table th.tanggal-merah-sub {
        background: #dc2626 !important;
        color: white;
    }

    .calendar-table td.hari-libur {
        background: #fee2e2 !important;
        color: #991b1b;
    }

    .keterangan-libur {
        display: block;
        font-size: 9px;
        font-weight: 700;
        color: #991b1b;
        margin-top: 3px;
    }

    /* STATUS JADWAL */

    .jadwal-cell.terjadwal {
        background: #3b82f6 !important;
        color: white !important;
    }

    .jadwal-cell.belum-lengkap {
        background: #facc15 !important;
        color: #513d00 !important;
    }

    .jadwal-cell.lengkap {
        background: #22c55e !important;
        color: white !important;
    }

    .jadwal-cell.dibatalkan {
        background: #ef4444 !important;
        color: white !important;
    }

    .nama-kegiatan {
        display: block;
        font-size: 10px;
        font-weight: 700;
        overflow-wrap: anywhere;
        margin-bottom: 4px;
    }

    .event-actions {
        display: flex;
        justify-content: center;
        gap: 4px;
    }

    .event-actions form {
        margin: 0;
    }

    .event-actions button {
        border: 0;
        background: rgba(255,255,255,.9);
        border-radius: 4px;
        padding: 3px 5px;
        cursor: pointer;
        font-size: 10px;
    }

    .empty-message {
        padding: 25px;
        color: #84909d;
        text-align: center;
    }

    .lokasi-lainnya {
        display: none;
        margin-top: 10px;
    }

    .lokasi-lainnya.tampil {
        display: block;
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
    }

    .modal-overlay.show {
        display: flex;
    }

    .modal-box {
        width: 100%;
        max-width: 600px;
        max-height: 90vh;
        overflow-y: auto;
        background: white;
        border-radius: 12px;
        box-shadow: 0 15px 40px rgba(0,0,0,.2);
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

    .pegawai-options {
        display: grid;
        grid-template-columns: 1fr 1fr;
        gap: 8px;
        max-height: 170px;
        overflow-y: auto;
        padding: 10px;
        border: 1px solid #e2e8f0;
        border-radius: 7px;
    }

    .pegawai-option {
        display: flex !important;
        align-items: center;
        gap: 7px;
        padding: 7px;
        background: #f8fafc;
        border-radius: 5px;
        font-weight: 400 !important;
        cursor: pointer;
        margin: 0;
    }

    .pegawai-option input {
        accent-color: #1e5b91;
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

    .catatan {
        margin-top: 13px;
        color: #7b8490;
        font-size: 11px;
    }

    @media(max-width: 600px) {
        .jadwal-card {
            padding: 12px;
        }

        .form-row,
        .pegawai-options {
            grid-template-columns: 1fr;
        }
    }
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


    {{-- HEADER --}}
    <div class="jadwal-header">
    </div>


    <div class="jadwal-card">

        {{-- PILIH BULAN DAN TAHUN --}}
        <div class="filter-bulan">

            <a class="btn-navigasi"
               href="{{ route('admin.jadwal-pegawai', ['bulan' => $bulanSebelumnya]) }}">
                ‹ Bulan Sebelumnya
            </a>

            <div class="judul-bulan">
                {{ $namaBulan[$awalBulan->month] }}
                {{ $awalBulan->year }}
            </div>

            <a class="btn-navigasi"
               href="{{ route('admin.jadwal-pegawai', ['bulan' => $bulanBerikutnya]) }}">
                Bulan Berikutnya ›
            </a>

            <form method="GET"
                  action="{{ route('admin.jadwal-pegawai') }}">

                <input type="month"
                       name="bulan"
                       value="{{ $bulan }}"
                       required>

                <button type="submit" class="btn-jadwal">
                    Tampilkan
                </button>
            </form>

        </div>


        {{-- LEGENDA --}}
        <div class="legenda">

            <div class="legenda-item">
                <span class="legenda-warna" style="background:#fee2e2"></span>
                Libur nasional / cuti bersama
            </div>

            <div class="legenda-item">
                <span class="legenda-warna" style="background:#f1f3f5"></span>
                Belum ada jadwal
            </div>

            <div class="legenda-item">
                <span class="legenda-warna" style="background:#3b82f6"></span>
                Ada kegiatan
            </div>

            <div class="legenda-item">
                <span class="legenda-warna" style="background:#facc15"></span>
                SPJ belum lengkap
            </div>

            <div class="legenda-item">
                <span class="legenda-warna" style="background:#22c55e"></span>
                SPJ lengkap
            </div>

            <div class="legenda-item">
                <span class="legenda-warna" style="background:#ef4444"></span>
                Dibatalkan
            </div>

        </div>


        {{-- SATU KALENDER YANG MENYATU DENGAN TABEL --}}
        <div class="table-scroll">

            <table class="calendar-table">

                <thead>

                    {{-- BARIS NAMA HARI --}}
                    <tr>
                        <th rowspan="3" class="col-no">No.</th>
                        <th rowspan="3" class="col-nama">Nama Pegawai</th>

                        @for($hari = 1; $hari <= $jumlahHari; $hari++)

                            @php
                                $tanggalObj = $awalBulan->copy()->day($hari);
                                $tanggalKey = $tanggalObj->format('Y-m-d');
                                $isLibur = isset($tanggalMerah[$tanggalKey]);
                            @endphp

                            <th colspan="2"
                                class="{{ $isLibur ? 'tanggal-merah' : '' }}"
                                title="{{ $tanggalMerah[$tanggalKey] ?? '' }}">

                                {{ $namaHari[$tanggalObj->dayOfWeek] }}

                            </th>

                        @endfor
                    </tr>


                    {{-- BARIS ANGKA TANGGAL --}}
                    <tr>

                        @for($hari = 1; $hari <= $jumlahHari; $hari++)

                            @php
                                $tanggalObj = $awalBulan->copy()->day($hari);
                                $tanggalKey = $tanggalObj->format('Y-m-d');
                                $isLibur = isset($tanggalMerah[$tanggalKey]);
                            @endphp

                            <th colspan="2"
                                class="{{ $isLibur ? 'tanggal-merah' : '' }}"
                                title="{{ $tanggalMerah[$tanggalKey] ?? '' }}">

                                {{ $hari }}

                                @if($isLibur)
                                    <span style="display:block;font-size:9px;font-weight:400;">
                                        {{ str_contains($tanggalMerah[$tanggalKey], 'Cuti Bersama') ? 'Cuti Bersama' : 'Libur' }}
                                    </span>
                                @endif

                            </th>

                        @endfor

                    </tr>


                    {{-- BARIS SHIFT --}}
                    <tr>

                        @for($hari = 1; $hari <= $jumlahHari; $hari++)

                            @php
                                $tanggalObj = $awalBulan->copy()->day($hari);
                                $isLibur = isset($tanggalMerah[$tanggalObj->format('Y-m-d')]);
                            @endphp

                            <th class="{{ $isLibur ? 'tanggal-merah-sub' : '' }}">
                                Pagi
                            </th>

                            <th class="{{ $isLibur ? 'tanggal-merah-sub' : '' }}">
                                Siang
                            </th>

                        @endfor

                    </tr>

                </thead>


                <tbody>

                    @forelse($pegawaiList as $pegawai)

                        <tr>

                            {{-- NOMOR --}}
                            <td class="col-no">
                                {{ $loop->iteration }}
                            </td>


                            {{-- NAMA --}}
                            <th class="col-nama-body">

                                <span class="nama-pegawai">
                                    {{ $pegawai->nama }}
                                </span>

                            </th>


                            {{-- TANGGAL DAN SHIFT --}}
                            @for($hari = 1; $hari <= $jumlahHari; $hari++)

                                @php
                                    $tanggalObj = $awalBulan->copy()->day($hari);
                                    $tanggalLengkap = $tanggalObj->format('Y-m-d');
                                    $namaLibur = $tanggalMerah[$tanggalLengkap] ?? null;
                                @endphp


                                @foreach(['Pagi', 'Siang'] as $shift)

                                    @php
                                        $daftarKegiatan = $kegiatanPerTanggal
                                            ->get($tanggalLengkap . '|' . $shift, collect())
                                            ->filter(function ($kegiatan) use ($pegawai) {
                                                return $kegiatan->pegawai->contains('id', $pegawai->id);
                                            });

                                        $kelasWarna = $namaLibur ? 'hari-libur' : '';

                                        if ($daftarKegiatan->isNotEmpty()) {
                                            $kelasWarna = 'terjadwal';

                                            if ($daftarKegiatan->contains('status', 'dibatalkan')) {
                                                $kelasWarna = 'dibatalkan';

                                            } elseif ($daftarKegiatan->contains('status', 'belum_lengkap')) {
                                                $kelasWarna = 'belum-lengkap';

                                            } elseif ($daftarKegiatan->every(function ($kegiatan) {
                                                return $kegiatan->status === 'lengkap';
                                            })) {
                                                $kelasWarna = 'lengkap';
                                            }
                                        }
                                    @endphp


                                    <td class="jadwal-cell {{ $kelasWarna }}"
                                        title="{{ $namaLibur ?? 'Klik untuk menambah jadwal' }}"
                                        onclick="bukaTambahSel(
                                            '{{ $tanggalLengkap }}',
                                            '{{ $shift }}',
                                            {{ $pegawai->id }}
                                        )">

                                        @if($daftarKegiatan->isEmpty())

                                            @if($namaLibur)
                                                <span style="font-size:10px;font-weight:700;">
                                                    LIBUR
                                                </span>
                                            @else
                                                +
                                            @endif

                                        @else

                                            @foreach($daftarKegiatan as $kegiatan)

                                                <span class="nama-kegiatan">
                                                    {{ $kegiatan->nama_kegiatan }}
                                                </span>

                                                <div class="event-actions">

                                                    <button type="button"
                                                            onclick="event.stopPropagation(); bukaEdit(this)"
                                                            data-kegiatan="{{ json_encode([
                                                                'id' => $kegiatan->id,
                                                                'nama_kegiatan' => $kegiatan->nama_kegiatan,
                                                                'jenis_keperluan' => $kegiatan->jenis_keperluan ?? 'surat_tugas',
                                                                'tanggal' => Carbon::parse($kegiatan->tanggal)->format('Y-m-d'),
                                                                'shift' => $kegiatan->shift,
                                                                'lokasi' => $kegiatan->lokasi,
                                                                'maksud' => $kegiatan->maksud,
                                                                'keterangan' => $kegiatan->keterangan,
                                                                'status' => $kegiatan->status,
                                                                'pegawai_ids' => $kegiatan->pegawai->pluck('id')->values()
                                                            ], JSON_HEX_APOS | JSON_HEX_QUOT | JSON_HEX_TAG | JSON_HEX_AMP) }}">
                                                        ✏️
                                                    </button>

                                                    <form method="POST"
                                                          action="{{ route('admin.jadwal-pegawai.destroy', $kegiatan->id) }}"
                                                          onclick="event.stopPropagation()"
                                                          onsubmit="return confirm('Yakin ingin menghapus jadwal ini?')">

                                                        @csrf
                                                        @method('DELETE')

                                                        <button type="submit">🗑️</button>

                                                    </form>

                                                </div>

                                            @endforeach

                                        @endif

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

        <div class="catatan">
            * Tanggal merah menandakan libur nasional atau cuti bersama.
            Sabtu dan Minggu tidak otomatis diberi warna merah.
            Daftar tanggal merah yang dimasukkan saat ini adalah untuk tahun 2026.
        </div>

    </div>

</div>



{{-- MODAL TAMBAH / EDIT --}}

<div class="modal-overlay" id="modalJadwal">

    <div class="modal-box">

        <div class="modal-header">
            <h3 id="judulModal">Tambah Jadwal Dinas</h3>

            <button type="button"
                    class="modal-close"
                    onclick="tutupModal()">
                &times;
            </button>
        </div>

        <form id="formJadwal"
              action="{{ route('admin.jadwal-pegawai.store') }}"
              method="POST">

            @csrf

            <input type="hidden"
                   name="_method"
                   id="formMethod"
                   value="POST">

            <div class="modal-body">

                {{-- PILIH JENIS SURAT --}}
                <div class="form-group">
                    <label>Jenis Surat / Keperluan *</label>

                    <select name="jenis_keperluan"
                            id="jenis_keperluan"
                            class="form-control"
                            required>

                        <option value="surat_tugas">Surat Tugas</option>
                        <option value="perjalanan_dinas">Surat Perjalanan Dinas</option>

                    </select>
                </div>

                {{-- NAMA KEGIATAN --}}
                <div class="form-group">
                    <label>Nama Kegiatan / Dinas *</label>

                    <input type="text"
                           name="nama_kegiatan"
                           id="nama_kegiatan"
                           class="form-control"
                           placeholder="Contoh: Penyuluhan Kesehatan"
                           required>
                </div>

                {{-- TANGGAL DAN SHIFT --}}
                <div class="form-row">

                    <div class="form-group">
                        <label>Tanggal *</label>

                        <input type="date"
                               name="tanggal"
                               id="tanggal"
                               class="form-control"
                               required>
                    </div>

                    <div class="form-group">
                        <label>Shift *</label>

                        <select name="shift"
                                id="shift"
                                class="form-control"
                                required>

                            <option value="Pagi">Pagi</option>
                            <option value="Siang">Siang</option>

                        </select>
                    </div>

                </div>

                {{-- PILIH LOKASI --}}
                <div class="form-group">
                    <label>Lokasi / Tujuan Dinas *</label>

                    <select id="lokasi_pilihan"
                            class="form-control"
                            required
                            onchange="ubahLokasi()">

                        <option value="">-- Pilih Desa / Sekolah --</option>

                        <optgroup label="DESA">
                            <option value="Desa Tlogo">Desa Tlogo</option>
                            <option value="Desa Pucungwetan">Desa Pucungwetan</option>
                            <option value="Desa Pulus">Desa Pulus</option>
                            <option value="Desa Kalibening">Desa Kalibening</option>
                            <option value="Desa Garunglor">Desa Garunglor</option>
                            <option value="Desa Kajeksan">Desa Kajeksan</option>
                            <option value="Desa Kupangan">Desa Kupangan</option>
                        </optgroup>

                        <optgroup label="SEKOLAH DASAR">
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
                        </optgroup>

                        <optgroup label="SMP / MADRASAH">
                            <option value="SMP N 3 Sukoharjo">SMP N 3 Sukoharjo</option>
                            <option value="SMP N 4 Satu Atap Sukoharjo">SMP N 4 Satu Atap Sukoharjo</option>
                            <option value="MTs Al Fikri Sukoharjo">MTs Al Fikri Sukoharjo</option>
                            <option value="MA Andalusia">MA Andalusia</option>
                        </optgroup>

                        <optgroup label="TAMAN KANAK-KANAK">
                            <option value="TK Melati Kupangan">TK Melati Kupangan</option>
                            <option value="TK Kalibening 2">TK Kalibening 2</option>
                            <option value="TK Pertiwi 1 Tlogo">TK Pertiwi 1 Tlogo</option>
                            <option value="TK Pertiwi 2 Tlogo">TK Pertiwi 2 Tlogo</option>
                            <option value="TK Pertiwi 3 Tlogo">TK Pertiwi 3 Tlogo</option>
                            <option value="TK Tunas Harapan Kalibening">TK Tunas Harapan Kalibening</option>
                            <option value="TK Setyarini Pucungwetan">TK Setyarini Pucungwetan</option>
                            <option value="TK Setiabudi Kajeksan">TK Setiabudi Kajeksan</option>
                            <option value="TK Garunglor 1">TK Garunglor 1</option>
                            <option value="TK Garunglor 2">TK Garunglor 2</option>
                            <option value="TK Pertiwi Pulus">TK Pertiwi Pulus</option>
                        </optgroup>

                        <optgroup label="RA / PAUD">
                            <option value="RA Masyitoh Kalibening">RA Masyitoh Kalibening</option>
                            <option value="RA Masyitoh Banaran">RA Masyitoh Banaran</option>
                            <option value="PAUD Melati Kupangan">PAUD Melati Kupangan</option>
                            <option value="PAUD Tunas Bangsa Tlogo">PAUD Tunas Bangsa Tlogo</option>
                            <option value="PAUD Mentari Pucungwetan">PAUD Mentari Pucungwetan</option>
                            <option value="PAUD Setiabudi Kajeksan">PAUD Setiabudi Kajeksan</option>
                            <option value="PAUD Pelangiku">PAUD Pelangiku</option>
                        </optgroup>

                        <optgroup label="KELOMPOK BERMAIN">
                            <option value="KB Mutiara Laut Kalibening">KB Mutiara Laut Kalibening</option>
                            <option value="KB Tunas Harapan Kalibening">KB Tunas Harapan Kalibening</option>
                        </optgroup>

                        <option value="__lainnya__">Lainnya (Isi Sendiri)</option>

                    </select>

                    {{-- INPUT LOKASI LAINNYA --}}
                    <div class="lokasi-lainnya" id="lokasiLainnya">

                        <label style="margin-top:10px;">
                            Ketik Lokasi / Tujuan Dinas *
                        </label>

                        <input type="text"
                               id="lokasi_manual"
                               class="form-control"
                               placeholder="Contoh: Kabupaten Wonosobo">

                    </div>

                    {{-- NILAI LOKASI YANG DIKIRIM KE CONTROLLER --}}
                    <input type="hidden"
                           name="lokasi"
                           id="lokasi"
                           required>

                </div>

                {{-- MAKSUD --}}
                <div class="form-group">
                    <label>Maksud / Keperluan</label>

                    <textarea name="maksud"
                              id="maksud"
                              class="form-control"
                              rows="2"
                              placeholder="Tuliskan maksud dan tujuan kegiatan"></textarea>
                </div>

                {{-- KETERANGAN --}}
                <div class="form-group">
                    <label>Keterangan / Nomor Surat</label>

                    <textarea name="keterangan"
                              id="keterangan"
                              class="form-control"
                              rows="2"
                              placeholder="Masukkan nomor surat atau keterangan lainnya"></textarea>
                </div>

                {{-- PEGAWAI --}}
                <div class="form-group">
                    <label>Pilih Pegawai yang Bertugas *</label>

                    <div class="pegawai-options">

                        @foreach($pegawaiList as $pegawai)

                            <label class="pegawai-option">

                                <input type="checkbox"
                                       name="pegawai_ids[]"
                                       value="{{ $pegawai->id }}">

                                {{ $pegawai->nama }}

                            </label>

                        @endforeach

                    </div>
                </div>

                {{-- STATUS --}}
                <div class="form-group">
                    <label>Status Jadwal</label>

                    <select name="status"
                            id="status"
                            class="form-control">

                        <option value="terjadwal">🔵 Ada Kegiatan</option>
                        <option value="belum_lengkap">🟡 SPJ Belum Lengkap</option>
                        <option value="lengkap">🟢 SPJ Lengkap</option>
                        <option value="dibatalkan">🔴 Dibatalkan</option>

                    </select>
                </div>

            </div>

            <div class="modal-footer">

                <button type="button"
                        class="btn-batal"
                        onclick="tutupModal()">
                    Batal
                </button>

                <button type="submit"
                        class="btn-simpan">
                    Simpan Jadwal
                </button>

            </div>

        </form>

    </div>

</div>


<script>
    
const modalJadwal = document.getElementById('modalJadwal');
const formJadwal = document.getElementById('formJadwal');

const urlStore = @json(route('admin.jadwal-pegawai.store'));
const urlUpdate = @json(url('/admin/jadwal-pegawai'));

const pilihanLokasi = document.getElementById('lokasi_pilihan');
const lokasiManual = document.getElementById('lokasi_manual');
const lokasiTersembunyi = document.getElementById('lokasi');
const kotakLokasiLainnya = document.getElementById('lokasiLainnya');


function ubahLokasi() {
    const pilihan = pilihanLokasi.value;

    if (pilihan === '__lainnya__') {
        kotakLokasiLainnya.classList.add('tampil');
        lokasiManual.required = true;
        lokasiTersembunyi.value = lokasiManual.value;
    } else {
        kotakLokasiLainnya.classList.remove('tampil');
        lokasiManual.required = false;
        lokasiManual.value = '';
        lokasiTersembunyi.value = pilihan;
    }
}


// Sinkronkan input lokasi manual
lokasiManual.addEventListener('input', function() {
    if (pilihanLokasi.value === '__lainnya__') {
        lokasiTersembunyi.value = this.value.trim();
    }
});


// Reset formulir untuk jadwal baru
function bukaTambah() {
    formJadwal.reset();

    formJadwal.action = urlStore;

    document.getElementById('formMethod').value = 'POST';
    document.getElementById('judulModal').innerText = 'Tambah Jadwal Dinas';

    pilihanLokasi.value = '';
    lokasiManual.value = '';
    lokasiTersembunyi.value = '';

    kotakLokasiLainnya.classList.remove('tampil');
    lokasiManual.required = false;

    document.getElementById('status').value = 'terjadwal';
    document.getElementById('jenis_keperluan').value = 'surat_tugas';

    modalJadwal.classList.add('show');
}


// Tambah dari kotak kalender
function bukaTambahSel(tanggal, shift, pegawaiId) {
    bukaTambah();

    document.getElementById('tanggal').value = tanggal;
    document.getElementById('shift').value = shift;

    if (pegawaiId) {
        pilihPegawai(pegawaiId);
    }
}


// Memilih pegawai otomatis
function pilihPegawai(id) {
    document.querySelectorAll('input[name="pegawai_ids[]"]')
        .forEach(function(input) {
            input.checked = Number(input.value) === Number(id);
        });
}


// Edit jadwal
function bukaEdit(button) {
    let data;

    try {
        data = JSON.parse(button.dataset.kegiatan);
    } catch (error) {
        alert('Data jadwal tidak dapat dibaca.');
        return;
    }

    formJadwal.reset();

    formJadwal.action = urlUpdate + '/' + data.id;

    document.getElementById('formMethod').value = 'PUT';
    document.getElementById('judulModal').innerText = 'Edit Jadwal Dinas';

    document.getElementById('jenis_keperluan').value =
        data.jenis_keperluan || 'surat_tugas';

    document.getElementById('nama_kegiatan').value =
        data.nama_kegiatan || '';

    document.getElementById('tanggal').value =
        data.tanggal || '';

    document.getElementById('shift').value =
        data.shift || 'Pagi';

    document.getElementById('maksud').value =
        data.maksud || '';

    document.getElementById('keterangan').value =
        data.keterangan || '';

    document.getElementById('status').value =
        data.status || 'terjadwal';

    // Cocokkan lokasi dengan daftar dropdown
    const opsiLokasi = Array.from(pilihanLokasi.options)
        .some(option => option.value === data.lokasi);

    if (opsiLokasi && data.lokasi !== '__lainnya__') {
        pilihanLokasi.value = data.lokasi;
        lokasiManual.value = '';
        lokasiTersembunyi.value = data.lokasi;
        kotakLokasiLainnya.classList.remove('tampil');
        lokasiManual.required = false;
    } else {
        pilihanLokasi.value = '__lainnya__';
        lokasiManual.value = data.lokasi || '';
        lokasiTersembunyi.value = data.lokasi || '';
        kotakLokasiLainnya.classList.add('tampil');
        lokasiManual.required = true;
    }

    // Pilih pegawai yang sudah terhubung
    document.querySelectorAll('input[name="pegawai_ids[]"]')
        .forEach(function(input) {
            input.checked = (data.pegawai_ids || [])
                .map(Number)
                .includes(Number(input.value));
        });

    modalJadwal.classList.add('show');
}


// Validasi lokasi sebelum disimpan
formJadwal.addEventListener('submit', function(event) {
    ubahLokasi();

    if (!lokasiTersembunyi.value.trim()) {
        event.preventDefault();
        alert('Silakan pilih atau isi lokasi tujuan dinas.');
        return;
    }

    if (pilihanLokasi.value === '__lainnya__' &&
        !lokasiManual.value.trim()) {
        event.preventDefault();
        alert('Silakan isi lokasi lainnya.');
    }
});


// Tutup modal
function tutupModal() {
    modalJadwal.classList.remove('show');
}


// Klik bagian luar modal
modalJadwal.addEventListener('click', function(event) {
    if (event.target === modalJadwal) {
        tutupModal();
    }
});


// Tombol Escape
document.addEventListener('keydown', function(event) {
    if (event.key === 'Escape') {
        tutupModal();
    }
});
</script>

@endsection