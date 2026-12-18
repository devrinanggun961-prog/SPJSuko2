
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

    $tanggalMerah = [
        '2026-01-01' => 'Tahun Baru Masehi',
        '2026-01-16' => 'Isra Mikraj Nabi Muhammad SAW',
        '2026-02-16' => 'Cuti Bersama Tahun Baru Imlek',
        '2026-02-17' => 'Tahun Baru Imlek',
        '2026-03-18' => 'Cuti Bersama Hari Suci Nyepi',
        '2026-03-19' => 'Hari Suci Nyepi',
        '2026-03-20' => 'Cuti Bersama Idulfitri',
        '2026-03-21' => 'Hari Raya Idulfitri',
        '2026-03-22' => 'Hari Raya Idulfitri',
        '2026-03-23' => 'Cuti Bersama Idulfitri',
        '2026-03-24' => 'Cuti Bersama Idulfitri',
        '2026-04-03' => 'Wafat Yesus Kristus',
        '2026-04-05' => 'Paskah',
        '2026-05-01' => 'Hari Buruh Internasional',
        '2026-05-14' => 'Kenaikan Yesus Kristus',
        '2026-05-15' => 'Cuti Bersama Kenaikan Yesus Kristus',
        '2026-05-27' => 'Hari Raya Iduladha',
        '2026-05-28' => 'Cuti Bersama Iduladha',
        '2026-05-31' => 'Hari Raya Waisak',
        '2026-06-01' => 'Hari Lahir Pancasila',
        '2026-06-16' => 'Tahun Baru Islam',
        '2026-08-17' => 'Hari Kemerdekaan RI',
        '2026-08-25' => 'Maulid Nabi Muhammad SAW',
        '2026-12-24' => 'Cuti Bersama Natal',
        '2026-12-25' => 'Hari Raya Natal',
    ];
@endphp

<style>
    .jadwal-wrapper {
        width: 100%;
    }

    .jadwal-card {
        background: #fff;
        border: 1px solid #e8edf2;
        border-radius: 12px;
        padding: 20px;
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

    /* FILTER BULAN */
    .filter-bulan {
        display: flex;
        justify-content: space-between;
        align-items: center;
        flex-wrap: wrap;
        gap: 12px;
        margin-bottom: 20px;
    }

    .judul-bulan {
        color: #123b64;
        font-size: 21px;
        font-weight: 700;
    }

    .filter-bulan form {
        display: flex;
        align-items: center;
        gap: 8px;
        margin: 0;
    }

    .filter-bulan input {
        border: 1px solid #dce3eb;
        border-radius: 7px;
        padding: 10px;
        height: 38px;
        box-sizing: border-box;
        font-size: 13px;
        color: #123b64;
    }

    /* TOMBOL TAMPILKAN */
    .btn-jadwal {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        height: 38px;
        box-sizing: border-box;
        border: none;
        background: #1e5b91;
        color: white;
        padding: 0 16px;
        border-radius: 7px;
        cursor: pointer;
        font-size: 13px;
        font-weight: 600;
        white-space: nowrap;
    }

    .btn-jadwal:hover {
        background: #164570;
    }

    /* TOMBOL TAMBAH - UKURAN SAMA DENGAN TAMPILKAN */
    .btn-tambah-jadwal {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        height: 38px;
        box-sizing: border-box;
        gap: 7px;
        background: #1e5b91;
        color: white;
        border: none;
        padding: 0 16px;
        border-radius: 7px;
        font-size: 13px;
        font-weight: 600;
        cursor: pointer;
        transition: .2s;
        white-space: nowrap;
    }

    .btn-tambah-jadwal:hover {
        background: #164570;
    }

    .legenda {
        display: flex;
        flex-wrap: wrap;
        gap: 18px;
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
        flex-shrink: 0;
    }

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
    }

    .calendar-table td.jadwal-cell {
        min-width: 64px;
        height: 66px;
        cursor: pointer;
        vertical-align: middle;
        transition: .15s;
    }

    .calendar-table td.jadwal-cell:hover {
        outline: 2px solid #2563eb;
        outline-offset: -2px;
    }

    .calendar-table td.jadwal-cell.kosong {
        background: #ffffff !important;
        color: #9ca3af;
    }

    .calendar-table td.jadwal-cell.ada-dinas {
        background: #22c55e !important;
        color: #ffffff !important;
    }

    .calendar-table td.jadwal-cell.hari-libur {
        background: #ef4444 !important;
        color: #ffffff !important;
        cursor: not-allowed;
    }

    .calendar-table th.tanggal-merah {
        background: #dc2626 !important;
        color: #ffffff !important;
    }

    .calendar-table th.tanggal-merah-sub {
        background: #ef4444 !important;
        color: #ffffff !important;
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
        display: inline-block;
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

    .event-actions button:hover {
        background: #fff;
        transform: scale(1.05);
    }

    .empty-message {
        padding: 25px;
        color: #84909d;
        text-align: center;
    }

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

    @media(max-width: 600px) {
        .jadwal-card {
            padding: 12px;
        }

        .filter-bulan {
            align-items: flex-start;
            flex-direction: column;
        }

        .filter-bulan form {
            width: 100%;
            flex-wrap: wrap;
        }

        .filter-bulan input {
            flex: 1;
            min-width: 0;
        }

        .btn-jadwal,
        .btn-tambah-jadwal {
            flex: 1;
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

    <div class="jadwal-card">

        {{-- FILTER BULAN DAN TOMBOL TAMBAH --}}
        <div class="filter-bulan">

            <div class="judul-bulan">
                {{ $namaBulan[$awalBulan->month] }}
                {{ $awalBulan->year }}
            </div>

            <form method="GET" action="{{ route('admin.jadwal-pegawai') }}">

                <input type="month"
                       name="bulan"
                       value="{{ $bulan }}"
                       required>

                <button type="submit" class="btn-jadwal">
                    Tampilkan
                </button>

                <button type="button"
                        class="btn-tambah-jadwal"
                        onclick="bukaTambah()">
                    ＋ Tambah Jadwal Kegiatan
                </button>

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
                      style="background:#ffffff;border:1px solid #d1d5db"></span>
                Tidak ada dinas luar
            </div>

            <div class="legenda-item">
                <span class="legenda-warna" style="background:#22c55e"></span>
                Ada dinas luar / kegiatan luar
            </div>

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
                                        Libur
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

                                        $kegiatanAktif = $daftarKegiatan->filter(function ($kegiatan) {
                                            return $kegiatan->status !== 'dibatalkan';
                                        });

                                        if ($isTanggalMerah) {
                                            $kelasWarna = 'hari-libur';
                                        } elseif ($kegiatanAktif->isNotEmpty()) {
                                            $kelasWarna = 'ada-dinas';
                                        } else {
                                            $kelasWarna = 'kosong';
                                        }
                                    @endphp

                                    <td class="jadwal-cell {{ $kelasWarna }}"
                                        title="{{ $namaLibur ?? ($isMinggu ? 'Hari Minggu' : ($kegiatanAktif->isNotEmpty() ? 'Ada dinas luar / kegiatan luar' : 'Tidak ada dinas luar')) }}"
                                        @if(!$isTanggalMerah && $kegiatanAktif->isEmpty())
                                            onclick="bukaTambahSel('{{ $tanggalLengkap }}','{{ $shift }}',{{ $pegawai->id }})"
                                        @endif
                                    >

                                        @if($isTanggalMerah)

                                            <span style="font-size:10px;font-weight:700;">
                                                {{ $isLibur ? 'LIBUR' : 'MINGGU' }}
                                            </span>

                                            @foreach($kegiatanAktif as $kegiatan)
                                                <span class="nama-kegiatan">
                                                    {{ $kegiatan->nama_kegiatan }}
                                                </span>
                                            @endforeach

                                        @elseif($kegiatanAktif->isEmpty())

                                            &nbsp;

                                        @else

                                            @foreach($kegiatanAktif as $kegiatan)

                                                <span class="nama-kegiatan">
                                                    {{ $kegiatan->nama_kegiatan }}
                                                </span>

                                                <div class="event-actions">

                                                    {{-- EDIT --}}
                                                    <button type="button"
                                                            title="Edit jadwal"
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

                                                    {{-- UNDUH --}}
                                                    <a href="{{ route('admin.jadwal-pegawai.unduh', $kegiatan->id) }}"
                                                       title="Unduh dokumen"
                                                       onclick="event.stopPropagation()"
                                                       style="
                                                           display:inline-block;
                                                           background:white;
                                                           color:#166534;
                                                           padding:3px 6px;
                                                           border-radius:4px;
                                                           text-decoration:none;
                                                           font-size:10px;
                                                       ">
                                                        ⬇
                                                    </a>

                                                    {{-- HAPUS --}}
                                                    <form method="POST"
                                                          action="{{ route('admin.jadwal-pegawai.destroy', $kegiatan->id) }}"
                                                          onclick="event.stopPropagation()"
                                                          onsubmit="return confirm('Yakin ingin menghapus jadwal ini? Data yang dihapus tidak dapat dikembalikan.')">

                                                        @csrf
                                                        @method('DELETE')

                                                        <button type="submit"
                                                                onclick="event.stopPropagation()"
                                                                title="Hapus jadwal">
                                                            🗑️
                                                        </button>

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

    </div>

</div>

{{-- MODAL TAMBAH / EDIT JADWAL --}}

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

                <div class="form-group">
                    <label>Jenis Surat / Keperluan *</label>

                    <select name="jenis_keperluan"
                            id="jenis_keperluan"
                            class="form-control"
                            required>

                        <option value="surat_tugas">Surat Tugas</option>
                        <option value="perjalanan_dinas">Surat Perjalanan Dinas</option>
                        <option value="hasil_pyd">Hasil PYD</option>
                        <option value="laporan_hasil">Laporan Hasil</option>
                        <option value="kegiatan">Kegiatan</option>

                    </select>
                </div>

                <div class="form-group">
                    <label>Nama Kegiatan / Dinas *</label>

                    <input type="text"
                           name="nama_kegiatan"
                           id="nama_kegiatan"
                           class="form-control"
                           placeholder="Contoh: Penyuluhan Kesehatan"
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

                    <div class="lokasi-lainnya" id="lokasiLainnya">

                        <label style="margin-top:10px;">
                            Ketik Lokasi / Tujuan Dinas *
                        </label>

                        <input type="text"
                               id="lokasi_manual"
                               class="form-control"
                               placeholder="Contoh: Kabupaten Wonosobo">

                    </div>

                    <input type="hidden"
                           name="lokasi"
                           id="lokasi"
                           required>

                </div>

                <div class="form-group">
                    <label>Maksud / Keperluan</label>

                    <textarea name="maksud"
                              id="maksud"
                              class="form-control"
                              rows="2"
                              placeholder="Tuliskan maksud dan tujuan kegiatan"></textarea>
                </div>

                <div class="form-group">
                    <label>Keterangan / Nomor Surat</label>

                    <textarea name="keterangan"
                              id="keterangan"
                              class="form-control"
                              rows="2"
                              placeholder="Masukkan nomor surat atau keterangan lainnya"></textarea>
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
                </div>

                <div class="form-group">
                    <label>Status Jadwal</label>

                    <select name="status"
                            id="status"
                            class="form-control">

                        <option value="terjadwal">Ada Kegiatan</option>
                        <option value="belum_lengkap">SPJ Belum Lengkap</option>
                        <option value="lengkap">SPJ Lengkap</option>
                        <option value="dibatalkan">Dibatalkan</option>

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
const bulanTerpilih = @json($bulan);

const pilihanLokasi = document.getElementById('lokasi_pilihan');
const lokasiManual = document.getElementById('lokasi_manual');
const lokasiTersembunyi = document.getElementById('lokasi');
const kotakLokasiLainnya = document.getElementById('lokasiLainnya');

function ubahLokasi() {
    const pilihan = pilihanLokasi.value;

    if (pilihan === '__lainnya__') {
        kotakLokasiLainnya.classList.add('tampil');
        lokasiManual.required = true;
        lokasiTersembunyi.value = lokasiManual.value.trim();
    } else {
        kotakLokasiLainnya.classList.remove('tampil');
        lokasiManual.required = false;
        lokasiManual.value = '';
        lokasiTersembunyi.value = pilihan;
    }
}

lokasiManual.addEventListener('input', function() {
    if (pilihanLokasi.value === '__lainnya__') {
        lokasiTersembunyi.value = this.value.trim();
    }
});

function bukaTambah() {
    formJadwal.reset();

    formJadwal.action = urlStore;

    document.getElementById('formMethod').value = 'POST';
    document.getElementById('judulModal').innerText = 'Tambah Jadwal Dinas';

    document.getElementById('tanggal').value = bulanTerpilih + '-01';
    document.getElementById('shift').value = 'Pagi';

    pilihanLokasi.value = '';
    lokasiManual.value = '';
    lokasiTersembunyi.value = '';

    kotakLokasiLainnya.classList.remove('tampil');
    lokasiManual.required = false;

    document.getElementById('status').value = 'terjadwal';
    document.getElementById('jenis_keperluan').value = 'surat_tugas';

    document.querySelectorAll('input[name="pegawai_ids[]"]')
        .forEach(function(input) {
            input.checked = false;
        });

    modalJadwal.classList.add('show');
}

function bukaTambahSel(tanggal, shift, pegawaiId) {
    bukaTambah();

    document.getElementById('tanggal').value = tanggal;
    document.getElementById('shift').value = shift;

    if (pegawaiId) {
        pilihPegawai(pegawaiId);
    }
}

function pilihPegawai(id) {
    document.querySelectorAll('input[name="pegawai_ids[]"]')
        .forEach(function(input) {
            input.checked = Number(input.value) === Number(id);
        });
}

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

    document.querySelectorAll('input[name="pegawai_ids[]"]')
        .forEach(function(input) {
            input.checked = (data.pegawai_ids || [])
                .map(Number)
                .includes(Number(input.value));
        });

    modalJadwal.classList.add('show');
}

formJadwal.addEventListener('submit', function(event) {
    ubahLokasi();

    if (!lokasiTersembunyi.value.trim()) {
        event.preventDefault();
        alert('Silakan pilih atau isi lokasi tujuan dinas.');
        return;
    }

    if (
        pilihanLokasi.value === '__lainnya__' &&
        !lokasiManual.value.trim()
    ) {
        event.preventDefault();
        alert('Silakan isi lokasi lainnya.');
        return;
    }

    const pegawaiTerpilih = document.querySelectorAll(
        'input[name="pegawai_ids[]"]:checked'
    );

    if (pegawaiTerpilih.length === 0) {
        event.preventDefault();
        alert('Silakan pilih minimal satu pegawai.');
    }
});

function tutupModal() {
    modalJadwal.classList.remove('show');
}

modalJadwal.addEventListener('click', function(event) {
    if (event.target === modalJadwal) {
        tutupModal();
    }
});

document.addEventListener('keydown', function(event) {
    if (event.key === 'Escape') {
        tutupModal();
    }
});

document.addEventListener('DOMContentLoaded', function() {
    const tabelKalender = document.getElementById('tableScroll');

    if (tabelKalender) {
        tabelKalender.scrollLeft = 0;
    }
});
</script>

@endsection
