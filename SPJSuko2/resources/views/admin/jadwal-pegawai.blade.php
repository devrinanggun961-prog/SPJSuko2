
@extends('layouts.admin')

@section('title', 'Jadwal Pegawai')
@section('page-title', 'Jadwal Pegawai')

@section('content')

@php
    $namaBulan = [
        1 => 'Januari', 2 => 'Februari', 3 => 'Maret',
        4 => 'April', 5 => 'Mei', 6 => 'Juni',
        7 => 'Juli', 8 => 'Agustus', 9 => 'September',
        10 => 'Oktober', 11 => 'November', 12 => 'Desember'
    ];

    $awalBulan = $awalBulan ?? now()->startOfMonth();
    $jumlahHari = $jumlahHari ?? $awalBulan->daysInMonth;
    $pegawaiList = $pegawaiList ?? collect();
    $kegiatanPerTanggal = $kegiatanPerTanggal ?? collect();

    $bulanSebelumnya = $bulanSebelumnya ?? $awalBulan->copy()->subMonth()->format('Y-m');
    $bulanBerikutnya = $bulanBerikutnya ?? $awalBulan->copy()->addMonth()->format('Y-m');

    $tanggalSekarang = now();
    $bulanPrev = $awalBulan->copy()->subMonth();
    $bulanNext = $awalBulan->copy()->addMonth();
@endphp

<style>
    .jadwal-container {
        color: #263238;
        padding: 5px 0;
    }

    .jadwal-header {
        display: flex;
        justify-content: space-between;
        align-items: center;
        flex-wrap: wrap;
        gap: 15px;
        margin-bottom: 22px;
    }

    .jadwal-header h2 {
        margin: 0 0 6px;
        color: #123b64;
        font-size: 23px;
    }

    .jadwal-header p {
        margin: 0;
        color: #7b8490;
        font-size: 13px;
    }

    .jadwal-card {
        background: white;
        padding: 21px;
        border-radius: 13px;
        box-shadow: 0 3px 12px rgba(0,0,0,.045);
        margin-bottom: 20px;
        border: 1px solid #edf0f4;
    }

    .btn-primary-jadwal {
        border: none;
        background: #1e5b91;
        color: white;
        padding: 11px 17px;
        border-radius: 8px;
        cursor: pointer;
        font-size: 13px;
        font-weight: 600;
    }

    .btn-primary-jadwal:hover {
        background: #164570;
    }

    .card-heading {
        display: flex;
        justify-content: space-between;
        align-items: center;
        gap: 10px;
        flex-wrap: wrap;
        margin-bottom: 17px;
    }

    .card-heading h3 {
        margin: 0;
        color: #123b64;
        font-size: 17px;
    }

    /* LEGENDA */

    .legend {
        display: flex;
        flex-wrap: wrap;
        gap: 17px;
        margin-top: 17px;
    }

    .legend-item {
        display: flex;
        align-items: center;
        gap: 8px;
        font-size: 12px;
        color: #536171;
    }

    .legend-color {
        width: 17px;
        height: 17px;
        border-radius: 5px;
    }

    /* NAVIGASI KALENDER MINI */

    .calendar-navigation {
        display: flex;
        justify-content: space-between;
        align-items: center;
        gap: 15px;
        flex-wrap: wrap;
        margin-bottom: 20px;
    }

    .calendar-navigation strong {
        font-size: 20px;
        color: #123b64;
        text-align: center;
    }

    .mini-calendar-wrapper {
        display: flex;
        align-items: flex-start;
        gap: 12px;
    }

    .mini-calendar {
        width: 175px;
        padding: 10px;
        background: #f8fafc;
        border: 1px solid #e5eaf0;
        border-radius: 10px;
    }

    .mini-calendar-title {
        display: flex;
        justify-content: space-between;
        align-items: center;
        margin-bottom: 8px;
        color: #123b64;
        font-size: 12px;
        font-weight: 700;
    }

    .mini-calendar-title a {
        color: #1e5b91;
        text-decoration: none;
        font-size: 11px;
    }

    .mini-calendar table {
        width: 100%;
        table-layout: fixed;
        border-collapse: separate;
        border-spacing: 3px;
    }

    .mini-calendar th {
        color: #8390a0;
        font-size: 9px;
        font-weight: 600;
        padding: 2px 0;
    }

    .mini-calendar td {
        height: 19px;
        padding: 0;
        text-align: center;
        font-size: 10px;
        border-radius: 4px;
        background: white;
        color: #425466;
    }

    .mini-calendar td.empty {
        background: transparent;
    }

    .mini-calendar td.today {
        background: #2563eb;
        color: white;
        font-weight: bold;
    }

    .mini-calendar td.selected {
        background: #dbeafe;
        color: #1d4ed8;
        font-weight: bold;
        outline: 1px solid #60a5fa;
    }

    .mini-calendar td.today.selected {
        background: #2563eb;
        color: white;
        outline: 2px solid #93c5fd;
    }

    .mini-calendar td.other-month {
        color: #cbd5e1;
    }

    /* TABEL UTAMA */

    .calendar-scroll {
        width: 100%;
        overflow: auto;
        border: 1px solid #e5eaf0;
        border-radius: 9px;
    }

    .calendar-table {
        border-collapse: separate;
        border-spacing: 0;
        min-width: 1150px;
        width: 100%;
        font-size: 12px;
    }

    .calendar-table th,
    .calendar-table td {
        border-right: 1px solid #e5eaf0;
        border-bottom: 1px solid #e5eaf0;
        padding: 7px;
        text-align: center;
    }

    .calendar-table thead th {
        background: #123b64;
        color: white;
        height: 38px;
        position: sticky;
        top: 0;
        z-index: 3;
    }

    .calendar-table thead tr:nth-child(2) th {
        background: #31577f;
        font-size: 11px;
    }

    .calendar-table tbody th {
        min-width: 185px;
        text-align: left;
        background: #f8fafc;
        position: sticky;
        left: 0;
        z-index: 2;
        padding: 10px;
    }

    .calendar-table thead th:first-child {
        position: sticky;
        left: 0;
        z-index: 5;
        min-width: 185px;
    }

    .calendar-table td {
        min-width: 62px;
        height: 70px;
        vertical-align: middle;
        cursor: pointer;
        transition: .2s;
    }

    .calendar-table tbody td:hover {
        outline: 2px solid #2563eb;
        outline-offset: -2px;
    }

    .nama-pegawai {
        font-weight: 700;
        color: #263b50;
        display: block;
        margin-bottom: 7px;
    }

    .btn-pegawai {
        border: none;
        background: #e6eff8;
        color: #24547e;
        border-radius: 5px;
        padding: 5px 8px;
        font-size: 10px;
        cursor: pointer;
    }

    .btn-pegawai:hover {
        background: #cfe0f1;
    }

    /* WARNA STATUS */

    .kosong {
        background: #f1f3f5 !important;
        color: #a0a7af;
    }

    .terjadwal {
        background: #3b82f6 !important;
        color: white;
    }

    .belum-lengkap {
        background: #facc15 !important;
        color: #513d00;
    }

    .lengkap {
        background: #22c55e !important;
        color: white;
    }

    .dibatalkan {
        background: #ef4444 !important;
        color: white;
    }

    .nama-kegiatan {
        display: block;
        font-size: 10px;
        font-weight: 700;
        margin-bottom: 4px;
        overflow-wrap: anywhere;
    }

    .event-actions {
        display: flex;
        justify-content: center;
        align-items: center;
        gap: 4px;
        margin-top: 5px;
    }

    .event-actions button {
        border: none;
        background: rgba(255,255,255,.9);
        color: #263238;
        border-radius: 4px;
        padding: 3px 5px;
        font-size: 10px;
        cursor: pointer;
    }

    .event-actions form {
        margin: 0;
    }

    .event-actions button:hover {
        background: white;
    }

    .shift-label {
        font-size: 10px;
        color: #6b7280;
    }

    /* MODAL */

    .modal-overlay {
        display: none;
        position: fixed;
        inset: 0;
        background: rgba(15, 23, 42, .55);
        z-index: 5000;
        align-items: center;
        justify-content: center;
        padding: 15px;
    }

    .modal-overlay.show {
        display: flex;
    }

    .modal-box {
        background: white;
        width: 100%;
        max-width: 600px;
        max-height: 90vh;
        overflow-y: auto;
        border-radius: 13px;
        box-shadow: 0 15px 40px rgba(0,0,0,.2);
    }

    .modal-header {
        background: #123b64;
        color: white;
        padding: 17px 21px;
        display: flex;
        justify-content: space-between;
        align-items: center;
        border-radius: 13px 13px 0 0;
    }

    .modal-header h3 {
        margin: 0;
        font-size: 17px;
    }

    .modal-close {
        background: transparent;
        color: white;
        border: none;
        font-size: 25px;
        cursor: pointer;
    }

    .modal-body {
        padding: 22px;
    }

    .form-group {
        margin-bottom: 16px;
    }

    .form-group > label {
        display: block;
        margin-bottom: 7px;
        font-size: 13px;
        font-weight: 600;
        color: #34465a;
    }

    .form-control {
        width: 100%;
        padding: 10px 12px;
        border: 1px solid #dce2e9;
        border-radius: 7px;
        outline: none;
        font-size: 13px;
        background: white;
        box-sizing: border-box;
    }

    .form-control:focus {
        border-color: #2563eb;
        box-shadow: 0 0 0 3px rgba(37,99,235,.08);
    }

    .form-row {
        display: grid;
        grid-template-columns: repeat(2, minmax(0, 1fr));
        gap: 13px;
    }

    .pegawai-options {
        display: grid;
        grid-template-columns: repeat(2, minmax(0, 1fr));
        gap: 8px;
        max-height: 180px;
        overflow-y: auto;
        padding: 10px;
        border: 1px solid #e2e8f0;
        border-radius: 8px;
    }

    .pegawai-option {
        display: flex;
        align-items: center;
        gap: 7px;
        font-size: 12px;
        font-weight: normal !important;
        padding: 7px;
        border-radius: 5px;
        background: #f8fafc;
        cursor: pointer;
        margin: 0 !important;
    }

    .pegawai-option input {
        accent-color: #1e5b91;
    }

    .modal-footer {
        display: flex;
        justify-content: flex-end;
        gap: 9px;
        padding: 15px 22px;
        border-top: 1px solid #edf0f4;
    }

    .btn-batal {
        padding: 10px 16px;
        background: #edf0f4;
        color: #475569;
        border: none;
        border-radius: 7px;
        cursor: pointer;
    }

    .btn-simpan {
        padding: 10px 17px;
        background: #1e5b91;
        color: white;
        border: none;
        border-radius: 7px;
        cursor: pointer;
    }

    .info-bantuan {
        color: #8290a0;
        font-size: 11px;
        margin-top: 5px;
    }

    .empty-message {
        padding: 30px;
        color: #84909d;
        text-align: center;
    }

    .alert-jadwal {
        padding: 12px 15px;
        margin-bottom: 16px;
        border-radius: 7px;
        font-size: 13px;
    }

    .alert-success {
        background: #dcfce7;
        color: #166534;
    }

    .alert-danger {
        background: #fee2e2;
        color: #991b1b;
    }

    @media(max-width: 700px) {
        .calendar-navigation {
            justify-content: center;
        }

        .mini-calendar-wrapper {
            width: 100%;
            justify-content: center;
        }

        .mini-calendar {
            width: 145px;
        }
    }

    @media(max-width: 600px) {
        .jadwal-card {
            padding: 13px;
        }

        .form-row,
        .pegawai-options {
            grid-template-columns: 1fr;
        }
    }
</style>

<div class="jadwal-container">

    @if(session('success'))
        <div class="alert-jadwal alert-success">
            ✓ {{ session('success') }}
        </div>
    @endif

    @if($errors->any())
        <div class="alert-jadwal alert-danger">
            <strong>Terjadi kesalahan:</strong>
            <ul style="margin:7px 0 0 18px;">
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <!-- HEADER -->
    <div class="jadwal-header">
        <div>
            <h2>📅 Jadwal Dinas Pegawai</h2>
            <p>Kelola jadwal kegiatan, dinas luar, dan surat tugas pegawai.</p>
        </div>

        <button type="button" class="btn-primary-jadwal" onclick="bukaTambah()">
            + Tambah Jadwal
        </button>
    </div>

    <!-- LEGENDA -->
    <div class="jadwal-card">
        <div class="card-heading">
            <h3>🎨 Keterangan Warna Jadwal</h3>
        </div>

        <div class="legend">
            <div class="legend-item">
                <span class="legend-color" style="background:#f1f3f5"></span>
                Belum ada jadwal
            </div>

            <div class="legend-item">
                <span class="legend-color" style="background:#3b82f6"></span>
                Ada kegiatan
            </div>

            <div class="legend-item">
                <span class="legend-color" style="background:#facc15"></span>
                SPJ belum lengkap
            </div>

            <div class="legend-item">
                <span class="legend-color" style="background:#22c55e"></span>
                SPJ lengkap
            </div>

            <div class="legend-item">
                <span class="legend-color" style="background:#ef4444"></span>
                Dibatalkan
            </div>
        </div>
    </div>

    <!-- KALENDER -->
    <div class="jadwal-card">

        <div class="card-heading">
            <h3>🗓️ Kalender Jadwal Bulanan</h3>
            <span class="shift-label">Klik kotak untuk menambah jadwal</span>
        </div>

        <!-- NAVIGASI BULAN DENGAN KALENDER MINI -->
        <div class="calendar-navigation">

            <!-- BULAN SEBELUMNYA -->
            <div class="mini-calendar-wrapper">

                <div class="mini-calendar">

                    <div class="mini-calendar-title">
                        <span>{{ $namaBulan[$bulanPrev->month] }} {{ $bulanPrev->year }}</span>

                        <a href="{{ route('admin.jadwal-pegawai', ['bulan' => $bulanSebelumnya]) }}">
                            ←
                        </a>
                    </div>

                    <table>
                        <thead>
                            <tr>
                                <th>Min</th>
                                <th>Sen</th>
                                <th>Sel</th>
                                <th>Rab</th>
                                <th>Kam</th>
                                <th>Jum</th>
                                <th>Sab</th>
                            </tr>
                        </thead>

                        <tbody>
                            @php
                                $hariAwalPrev = $bulanPrev->copy()->startOfMonth()->dayOfWeek;
                                $jumlahHariPrev = $bulanPrev->daysInMonth;
                                $hariPrev = 1;
                            @endphp

                            @for($baris = 0; $baris < 6; $baris++)
                                @if($hariPrev <= $jumlahHariPrev)
                                    <tr>
                                        @for($kolom = 0; $kolom < 7; $kolom++)
                                            @if(($baris == 0 && $kolom < $hariAwalPrev) || $hariPrev > $jumlahHariPrev)
                                                <td class="empty"></td>
                                            @else
                                                @php
                                                    $isTodayPrev =
                                                        $tanggalSekarang->day == $hariPrev &&
                                                        $tanggalSekarang->month == $bulanPrev->month &&
                                                        $tanggalSekarang->year == $bulanPrev->year;
                                                @endphp

                                                <td class="{{ $isTodayPrev ? 'today' : '' }}">
                                                    {{ $hariPrev }}
                                                </td>

                                                @php $hariPrev++; @endphp
                                            @endif
                                        @endfor
                                    </tr>
                                @endif
                            @endfor
                        </tbody>
                    </table>

                </div>

            </div>

            <!-- BULAN UTAMA -->
            <strong>
                {{ $namaBulan[$awalBulan->month] }}
                {{ $awalBulan->year }}
            </strong>

            <!-- BULAN BERIKUTNYA -->
            <div class="mini-calendar-wrapper">

                <div class="mini-calendar">

                    <div class="mini-calendar-title">
                        <span>{{ $namaBulan[$bulanNext->month] }} {{ $bulanNext->year }}</span>

                        <a href="{{ route('admin.jadwal-pegawai', ['bulan' => $bulanBerikutnya]) }}">
                            →
                        </a>
                    </div>

                    <table>
                        <thead>
                            <tr>
                                <th>Min</th>
                                <th>Sen</th>
                                <th>Sel</th>
                                <th>Rab</th>
                                <th>Kam</th>
                                <th>Jum</th>
                                <th>Sab</th>
                            </tr>
                        </thead>

                        <tbody>
                            @php
                                $hariAwalNext = $bulanNext->copy()->startOfMonth()->dayOfWeek;
                                $jumlahHariNext = $bulanNext->daysInMonth;
                                $hariNext = 1;
                            @endphp

                            @for($baris = 0; $baris < 6; $baris++)
                                @if($hariNext <= $jumlahHariNext)
                                    <tr>
                                        @for($kolom = 0; $kolom < 7; $kolom++)
                                            @if(($baris == 0 && $kolom < $hariAwalNext) || $hariNext > $jumlahHariNext)
                                                <td class="empty"></td>
                                            @else
                                                @php
                                                    $isTodayNext =
                                                        $tanggalSekarang->day == $hariNext &&
                                                        $tanggalSekarang->month == $bulanNext->month &&
                                                        $tanggalSekarang->year == $bulanNext->year;
                                                @endphp

                                                <td class="{{ $isTodayNext ? 'today' : '' }}">
                                                    {{ $hariNext }}
                                                </td>

                                                @php $hariNext++; @endphp
                                            @endif
                                        @endfor
                                    </tr>
                                @endif
                            @endfor
                        </tbody>
                    </table>

                </div>

            </div>

        </div>

        <!-- TABEL JADWAL UTAMA -->
        <div class="calendar-scroll">

            <table class="calendar-table">

                <thead>
                    <tr>
                        <th rowspan="2">Nama Pegawai</th>

                        @for($tanggal = 1; $tanggal <= $jumlahHari; $tanggal++)
                            <th colspan="2">{{ $tanggal }}</th>
                        @endfor
                    </tr>

                    <tr>
                        @for($tanggal = 1; $tanggal <= $jumlahHari; $tanggal++)
                            <th>Pagi</th>
                            <th>Siang</th>
                        @endfor
                    </tr>
                </thead>

                <tbody>

                    @forelse($pegawaiList as $pegawai)

                        <tr>

                            <th>
                                <span class="nama-pegawai">
                                    {{ $pegawai->nama }}
                                </span>

                                <button type="button"
                                        class="btn-pegawai"
                                        onclick="bukaTambahPegawai({{ $pegawai->id }})">
                                    + Tambah Jadwal
                                </button>
                            </th>

                            @for($tanggal = 1; $tanggal <= $jumlahHari; $tanggal++)

                                @php
                                    $tanggalLengkap = $awalBulan->copy()
                                        ->day($tanggal)
                                        ->toDateString();
                                @endphp

                                @foreach(['Pagi', 'Siang'] as $shift)

                                    @php
                                        $daftarKegiatan = $kegiatanPerTanggal
                                            ->get($tanggalLengkap . '|' . $shift, collect())
                                            ->filter(function ($kegiatan) use ($pegawai) {
                                                return $kegiatan->pegawai->contains('id', $pegawai->id);
                                            });

                                        $kelasWarna = 'kosong';

                                        if ($daftarKegiatan->isNotEmpty()) {
                                            $kelasWarna = 'terjadwal';

                                            if ($daftarKegiatan->contains('status', 'dibatalkan')) {
                                                $kelasWarna = 'dibatalkan';
                                            } elseif ($daftarKegiatan->contains('status', 'belum_lengkap')) {
                                                $kelasWarna = 'belum-lengkap';
                                            } elseif ($daftarKegiatan->every(fn($k) => $k->status === 'lengkap')) {
                                                $kelasWarna = 'lengkap';
                                            }
                                        }
                                    @endphp

                                    <td class="{{ $kelasWarna }}"
                                        onclick="bukaTambahSel('{{ $tanggalLengkap }}', '{{ $shift }}', {{ $pegawai->id }})"
                                        title="Klik untuk menambah jadwal">

                                        @if($daftarKegiatan->isEmpty())
                                            +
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
                                                            'tanggal' => \Carbon\Carbon::parse($kegiatan->tanggal)->format('Y-m-d'),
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
                                                        onsubmit="event.stopPropagation(); return confirm('Yakin ingin menghapus jadwal ini?')"
                                                        onclick="event.stopPropagation()">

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
                            <td colspan="{{ 1 + ($jumlahHari * 2) }}">
                                <div class="empty-message">
                                    Belum ada data pegawai.
                                    Silakan tambahkan pegawai melalui menu Data Pegawai.
                                </div>
                            </td>
                        </tr>

                    @endforelse

                </tbody>

            </table>

        </div>

        <p class="info-bantuan">
            💡 Pegawai pada kalender diambil langsung dari database Data Pegawai.
            Klik tanda + untuk menambahkan kegiatan.
        </p>

    </div>

</div>


<!-- MODAL TAMBAH / EDIT -->

<div class="modal-overlay" id="modalJadwal">

    <div class="modal-box">

        <div class="modal-header">
            <h3 id="judulModal">Tambah Jadwal Dinas</h3>

            <button type="button" class="modal-close" onclick="tutupModal()">
                &times;
            </button>
        </div>

        <form id="formJadwal"
              action="{{ route('admin.jadwal-pegawai.store') }}"
              method="POST">

            @csrf

            <input type="hidden" name="_method" id="formMethod" value="POST">

            <div class="modal-body">

                <div class="form-group">
                    <label>Nama Kegiatan / Dinas *</label>

                    <input type="text"
                           name="nama_kegiatan"
                           id="nama_kegiatan"
                           class="form-control"
                           placeholder="Contoh: Dinas Luar, Rapat Koordinasi"
                           required>
                </div>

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
                        <label>Waktu Tugas *</label>

                        <select name="shift" id="shift" class="form-control" required>
                            <option value="Pagi">Pagi</option>
                            <option value="Siang">Siang</option>
                        </select>
                    </div>

                </div>

                <div class="form-group">
                    <label>Lokasi / Tujuan Dinas</label>

                    <input type="text"
                           name="lokasi"
                           id="lokasi"
                           class="form-control"
                           placeholder="Masukkan lokasi atau tujuan dinas">
                </div>

                <div class="form-group">
                    <label>Maksud / Keperluan</label>

                    <textarea name="maksud"
                              id="maksud"
                              class="form-control"
                              rows="2"
                              placeholder="Tuliskan maksud perjalanan dinas"></textarea>
                </div>

                <div class="form-group">
                    <label>Nomor Surat Tugas / Keterangan</label>

                    <textarea name="keterangan"
                              id="keterangan"
                              class="form-control"
                              rows="2"
                              placeholder="Nomor surat tugas atau keterangan lainnya"></textarea>
                </div>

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

                    <div class="info-bantuan">
                        Pilih satu atau beberapa pegawai.
                        Daftar ini mengikuti Data Pegawai.
                    </div>
                </div>

                <div class="form-group">
                    <label>Status / Warna Jadwal</label>

                    <select name="status" id="status" class="form-control" required>
                        <option value="terjadwal">🔵 Ada Kegiatan</option>
                        <option value="belum_lengkap">🟡 SPJ Belum Lengkap</option>
                        <option value="lengkap">🟢 SPJ Lengkap</option>
                        <option value="dibatalkan">🔴 Dibatalkan</option>
                    </select>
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
    const modalJadwal = document.getElementById('modalJadwal');
    const formJadwal = document.getElementById('formJadwal');

    const urlStore = @json(route('admin.jadwal-pegawai.store'));
    const urlUpdate = @json(url('/admin/jadwal-pegawai'));

    // BUKA MODAL TAMBAH
    function bukaTambah() {

        formJadwal.reset();

        formJadwal.action = urlStore;

        document.getElementById('formMethod').value = 'POST';

        document.getElementById('judulModal').innerText =
            'Tambah Jadwal Dinas';

        document.getElementById('status').value = 'terjadwal';

        modalJadwal.classList.add('show');
    }

    // TAMBAH DARI NAMA PEGAWAI
    function bukaTambahPegawai(id) {

        bukaTambah();

        pilihPegawai(id);
    }

    // TAMBAH DARI KOTAK KALENDER
    function bukaTambahSel(tanggal, shift, pegawaiId) {

        bukaTambah();

        document.getElementById('tanggal').value = tanggal;
        document.getElementById('shift').value = shift;

        if (pegawaiId) {
            pilihPegawai(pegawaiId);
        }
    }

    // MEMILIH PEGAWAI
    function pilihPegawai(id) {

        document.querySelectorAll('input[name="pegawai_ids[]"]')
            .forEach(function(input) {
                input.checked = Number(input.value) === Number(id);
            });
    }

    // EDIT JADWAL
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

        document.getElementById('judulModal').innerText =
            'Edit Jadwal Dinas';

        document.getElementById('nama_kegiatan').value =
            data.nama_kegiatan || '';

        document.getElementById('tanggal').value =
            data.tanggal || '';

        document.getElementById('shift').value =
            data.shift || 'Pagi';

        document.getElementById('lokasi').value =
            data.lokasi || '';

        document.getElementById('maksud').value =
            data.maksud || '';

        document.getElementById('keterangan').value =
            data.keterangan || '';

        document.getElementById('status').value =
            data.status || 'terjadwal';

        document.querySelectorAll('input[name="pegawai_ids[]"]')
            .forEach(function(input) {

                input.checked = (data.pegawai_ids || [])
                    .map(Number)
                    .includes(Number(input.value));

            });

        modalJadwal.classList.add('show');
    }

    // TUTUP MODAL
    function tutupModal() {
        modalJadwal.classList.remove('show');
    }

    // KLIK DI LUAR MODAL
    modalJadwal.addEventListener('click', function(event) {

        if (event.target === modalJadwal) {
            tutupModal();
        }

    });

    // TUTUP DENGAN ESC
    document.addEventListener('keydown', function(event) {

        if (event.key === 'Escape') {
            tutupModal();
        }

    });
</script>

@endsection
