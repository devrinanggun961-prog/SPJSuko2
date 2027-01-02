
@extends('layouts.pegawai')

@section('title', 'Jadwal Pegawai')
@section('page-title', 'Jadwal Pegawai')

@section('content')

<style>
    .jadwal-container {
        background: white;
        padding: 22px;
        border-radius: 12px;
        box-shadow: 0 2px 8px rgba(0,0,0,.04);
    }

    .jadwal-header {
        display: flex;
        justify-content: space-between;
        align-items: center;
        gap: 15px;
        flex-wrap: wrap;
        margin-bottom: 18px;
    }

    .jadwal-header h2 {
        color: #123b64;
        margin: 0;
    }

    /* BARIS PENCARIAN DAN BULAN */
    .filter-jadwal {
        display: flex;
        justify-content: space-between;
        align-items: center;
        gap: 12px;
        margin-bottom: 15px;
        flex-wrap: wrap;
    }

    .cari-nama {
        width: 260px;
        max-width: 100%;
        padding: 10px 12px;
        border: 1px solid #d8dee8;
        border-radius: 7px;
        font-size: 14px;
        outline: none;
    }

    .cari-nama:focus,
    .filter-bulan input:focus {
        border-color: #123b64;
    }

    .filter-bulan {
        display: flex;
        gap: 8px;
        align-items: center;
    }

    .filter-bulan input {
        padding: 10px 12px;
        border: 1px solid #d8dee8;
        border-radius: 7px;
        font-size: 14px;
    }

    .filter-bulan button {
        padding: 10px 15px;
        border: none;
        border-radius: 7px;
        background: #123b64;
        color: white;
        cursor: pointer;
    }

    .filter-bulan button:hover {
        background: #194e7d;
    }

    /* TABEL */
    .table-jadwal-wrap {
        width: 100%;
        overflow-x: auto;
    }

    .table-jadwal {
        border-collapse: collapse;
        min-width: 1100px;
        width: 100%;
        font-size: 12px;
    }

    .table-jadwal th,
    .table-jadwal td {
        border: 1px solid #dce2e9;
        padding: 8px 5px;
        text-align: center;
        vertical-align: middle;
    }

    .table-jadwal thead th {
        background: #123b64;
        color: white;
    }

    .table-jadwal .kolom-nama {
        min-width: 180px;
        text-align: left;
        position: sticky;
        left: 0;
        background: #edf3f8;
        color: #123b64;
        z-index: 2;
    }

    .table-jadwal thead .kolom-nama {
        background: #123b64;
        color: white;
        z-index: 3;
    }

    .sel-kosong {
        background: white;
    }

    .sel-jadwal {
        background: #b9e7c5;
        color: #14532d;
        font-weight: 600;
    }

    .sel-libur {
        background: #f8caca;
        color: #991b1b;
        font-weight: 600;
    }

    .nama-kegiatan {
        display: block;
        font-size: 10px;
        margin-top: 3px;
        font-weight: normal;
    }

    .keterangan-warna {
        display: flex;
        flex-wrap: wrap;
        gap: 16px;
        margin-top: 18px;
        font-size: 13px;
        color: #475569;
    }

    .keterangan-item {
        display: flex;
        align-items: center;
        gap: 7px;
    }

    .warna {
        width: 15px;
        height: 15px;
        border: 1px solid #d1d5db;
        border-radius: 3px;
    }

    @media(max-width: 650px) {
        .jadwal-header {
            align-items: stretch;
        }

        .filter-jadwal {
            flex-direction: column;
            align-items: stretch;
        }

        .cari-nama {
            width: 100%;
        }

        .filter-bulan {
            width: 100%;
            flex-wrap: wrap;
        }

        .filter-bulan input {
            flex: 1;
            min-width: 150px;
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

<div class="jadwal-container">

    <div class="jadwal-header">
        <div>
            <h2>📅 Kalender Jadwal Pegawai</h2>
            <p>Jadwal seluruh pegawai yang tercatat pada sistem.</p>
        </div>
    </div>

    <!-- PENCARIAN DI KIRI, PILIHAN BULAN DI KANAN -->
    <div class="filter-jadwal">

        <input
            type="text"
            id="cariNamaJadwal"
            class="cari-nama"
            placeholder="🔍 Cari nama pegawai..."
            autocomplete="off"
        >

        <form method="GET"
              action="{{ route('pegawai.jadwal-pegawai') }}"
              class="filter-bulan">

            <input
                type="month"
                name="bulan"
                value="{{ $bulan }}"
            >

            <button type="submit">Tampilkan</button>

        </form>

    </div>

    <!-- TABEL JADWAL -->
    <div class="table-jadwal-wrap">

        <table class="table-jadwal" id="tabelJadwal">

            <thead>
                <tr>
                    <th rowspan="2" class="kolom-nama">
                        Nama Pegawai
                    </th>

                    @for($hari = 1; $hari <= $jumlahHari; $hari++)
                        @php
                            $tanggal = $awalBulan->copy()->day($hari);
                        @endphp

                        <th colspan="2">
                            {{ $hari }}
                            <br>
                            {{ $tanggal->translatedFormat('D') }}
                        </th>
                    @endfor
                </tr>

                <tr>
                    @for($hari = 1; $hari <= $jumlahHari; $hari++)
                        <th>Pagi</th>
                        <th>Siang</th>
                    @endfor
                </tr>
            </thead>

            <tbody>

                @forelse($pegawaiList as $pegawai)

                    <tr>
                        <td class="kolom-nama col-nama-body">
                            {{ $pegawai->nama }}
                        </td>

                        @for($hari = 1; $hari <= $jumlahHari; $hari++)

                            @php
                                $tanggal = $awalBulan->copy()->day($hari);
                                $tanggalLengkap = $tanggal->format('Y-m-d');
                                $isMinggu = $tanggal->dayOfWeek === 0;
                            @endphp

                            @foreach(['Pagi', 'Siang'] as $shift)

                                @php
                                    $daftarKegiatan = $kegiatanPerTanggal
                                        ->get($tanggalLengkap . '|' . $shift, collect())
                                        ->filter(function ($kegiatan) use ($pegawai) {
                                            return $kegiatan->pegawai->contains('id', $pegawai->id);
                                        });

                                    $kegiatanAktif = $daftarKegiatan->filter(function ($kegiatan) {
                                        return strtolower($kegiatan->status ?? '') !== 'dibatalkan';
                                    });

                                    $adaJadwal = $kegiatanAktif->isNotEmpty();

                                    $class = $isMinggu
                                        ? 'sel-libur'
                                        : ($adaJadwal ? 'sel-jadwal' : 'sel-kosong');
                                @endphp

                                <td class="{{ $class }}">

                                    @if($adaJadwal)
                                        @foreach($kegiatanAktif as $kegiatan)
                                            <span class="nama-kegiatan">
                                                {{ $kegiatan->nama_kegiatan }}
                                            </span>
                                        @endforeach
                                    @elseif($isMinggu)
                                        Libur
                                    @endif

                                </td>

                            @endforeach

                        @endfor
                    </tr>

                @empty
                    <tr>
                        <td colspan="{{ 1 + ($jumlahHari * 2) }}">
                            Belum ada data pegawai.
                        </td>
                    </tr>
                @endforelse

            </tbody>
        </table>

    </div>

    <!-- KETERANGAN WARNA -->
    <div class="keterangan-warna">

        <div class="keterangan-item">
            <span class="warna" style="background:#b9e7c5;"></span>
            Ada jadwal dinas luar
        </div>

        <div class="keterangan-item">
            <span class="warna" style="background:white;"></span>
            Tidak ada jadwal
        </div>

        <div class="keterangan-item">
            <span class="warna" style="background:#f8caca;"></span>
            Hari Minggu
        </div>

    </div>

</div>

@endsection

@push('scripts')
<script>
    document.addEventListener('DOMContentLoaded', function () {

        const inputCari = document.getElementById('cariNamaJadwal');

        inputCari.addEventListener('input', function () {

            const kataKunci = this.value.toLowerCase().trim();

            const baris = document.querySelectorAll(
                '#tabelJadwal tbody tr'
            );

            baris.forEach(function (tr) {

                const kolomNama = tr.querySelector('.col-nama-body');

                if (!kolomNama) {
                    return;
                }

                const nama = kolomNama.textContent.toLowerCase();

                tr.style.display = nama.includes(kataKunci) ? '' : 'none';

            });

        });

    });
</script>
@endpush
