
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Surat Tugas</title>

    <style>
       
@page {
    size: A4 portrait;
    margin: 12mm 18mm 12mm 22mm;
}

* {
    box-sizing: border-box;
}

body {
    font-family: "Times New Roman", serif;
    font-size: 10.5pt;
    color: #000;
    line-height: 1.15;
    margin: 0;
}

.surat {
    width: 100%;
}

.kop {
    display: flex;
    align-items: center;
    justify-content: center;
    position: relative;
    min-height: 85px;
    border-bottom: 3px double #000;
    padding-bottom: 6px;
    margin-bottom: 12px;
    text-align: center;
}

.logo {
    position: absolute;
    left: 0;
    top: 2px;
    width: 72px;
    height: 80px;
    object-fit: contain;
}

.kop-text {
    width: 100%;
    padding-left: 65px;
}

.kop-text p {
    margin: 1px 0;
}

.kabupaten,
.dinas {
    font-size: 11pt;
    font-weight: bold;
}

.puskesmas {
    font-size: 13pt;
    font-weight: bold;
}

.alamat {
    font-size: 8pt;
}

.judul {
    text-align: center;
    font-weight: bold;
    font-size: 12pt;
    text-decoration: underline;
    margin-top: 12px;
    margin-bottom: 2px;
}

.nomor {
    text-align: center;
    margin-bottom: 14px;
}

.isi {
    width: 100%;
    border-collapse: collapse;
}

.isi td {
    vertical-align: top;
    padding: 2px 1px;
}

.label {
    width: 75px;
}

.nomor-kecil {
    width: 25px;
}

.kolom-label {
    width: 95px;
}

.titik-dua {
    width: 12px;
}

.dasar {
    text-align: justify;
}

.perintah {
    font-weight: bold;
    letter-spacing: 2px;
    margin: 12px 0 7px;
}

.pegawai {
    margin-bottom: 5px;
    page-break-inside: avoid;
}

.pegawai table {
    width: 100%;
    border-collapse: collapse;
}

.pegawai td {
    padding: 1px;
}

.uraian {
    text-align: justify;
}

.penutup {
    margin-top: 20px;
    margin-left: 55%;
    width: 45%;
    text-align: left;
    page-break-inside: avoid;
}

.ttd {
    margin-top: 45px;
    font-weight: bold;
    text-decoration: underline;
}

.nip-kepala {
    margin-top: 2px;
}

.aksi {
    margin-bottom: 15px;
    text-align: right;
}

.aksi button {
    border: none;
    background: #176437;
    color: white;
    padding: 10px 18px;
    border-radius: 5px;
    cursor: pointer;
}

@media print {
    html,
    body {
        width: 210mm;
        margin: 0;
        padding: 0;
    }

    .aksi {
        display: none !important;
    }

    .surat {
        width: 100%;
    }
}
    </style>
</head>

<body>

@php
    use Carbon\Carbon;

    $bulanIndonesia = [
        1 => 'Januari', 2 => 'Februari', 3 => 'Maret',
        4 => 'April', 5 => 'Mei', 6 => 'Juni',
        7 => 'Juli', 8 => 'Agustus', 9 => 'September',
        10 => 'Oktober', 11 => 'November', 12 => 'Desember'
    ];

    $tanggalKegiatan = Carbon::parse($kegiatan->tanggal);

    $hariIndonesia = [
        'Minggu', 'Senin', 'Selasa', 'Rabu',
        'Kamis', 'Jumat', 'Sabtu'
    ];

    $tanggalTeks = $hariIndonesia[$tanggalKegiatan->dayOfWeek]
        . ', '
        . $tanggalKegiatan->day
        . ' '
        . $bulanIndonesia[$tanggalKegiatan->month]
        . ' '
        . $tanggalKegiatan->year;

    $tanggalSurat = $tanggalSurat ?? $tanggalKegiatan;

    $tanggalSuratTeks = Carbon::parse($tanggalSurat)->day
        . ' '
        . $bulanIndonesia[Carbon::parse($tanggalSurat)->month]
        . ' '
        . Carbon::parse($tanggalSurat)->year;

    $nomorInput = trim($kegiatan->keterangan ?? '');

    if (str_starts_with($nomorInput, '800.1.11.1/')) {
        $nomorSurat = $nomorInput;
    } else {
        $nomorSurat = '800.1.11.1/'
            . ($nomorInput !== '' ? $nomorInput : '................')
            . '/PKM.SKH2';
    }

    $daftarDasar = [
        'Peraturan Menteri Keuangan Nomor 119 Tahun 2023 tanggal 10 November 2023 Tentang Perubahan atas Peraturan Menteri Keuangan Nomor 113/PMK.05/2012 tentang Perjalanan Dinas Dalam Negeri Bagi Pejabat Negara, Pegawai Negeri, dan Pegawai Tidak Tetap.',

        'Peraturan Daerah Kabupaten Wonosobo Nomor 12 Tahun 2025 tanggal 30 Desember 2025 tentang Anggaran Pendapatan dan Belanja Daerah Kabupaten Wonosobo Tahun 2026.',

        'Peraturan Bupati Wonosobo Nomor 52 Tahun 2025 tanggal 30 Desember 2025 tentang Penjabaran Anggaran Pendapatan dan Belanja Daerah Kabupaten Wonosobo Tahun Anggaran 2026.',

        'Peraturan Bupati Wonosobo Nomor 21 Tahun 2025 tanggal 3 Juli 2025 tentang Standar Satuan Harga dan Standar Biaya Umum Pemerintah Tahun Anggaran 2026.'
    ];
@endphp

<div class="aksi">
    <button onclick="window.print()">Cetak / Simpan PDF</button>
</div>

<div class="surat">

    {{-- KOP SURAT --}}
    <div class="kop">

        <img
            src="{{ asset('images/wonosobo.png') }}"
            class="logo"
            alt="Logo Kabupaten Wonosobo"
        >

        <div class="kop-text">

            <p class="kabupaten">
                PEMERINTAH KABUPATEN WONOSOBO
            </p>

            <p class="dinas">
                DINAS KESEHATAN
            </p>

            <p class="puskesmas">
                UPTD PUSKESMAS SUKOHARJO 2
            </p>

            <p class="alamat">
                Desa Tlogo Kecamatan Sukoharjo Kabupaten Wonosobo
                Jawa Tengah 56363
            </p>

            <p class="alamat">
                Pos-el puskesmassukoharjo2@gmail.com
            </p>

        </div>

    </div>

    {{-- JUDUL SURAT --}}
    <div class="judul">
        SURAT TUGAS
    </div>

    <div class="nomor">
        Nomor: {{ $nomorSurat }}
    </div>

    {{-- DASAR HUKUM --}}
    <table class="isi">

        <tr>
            <td class="label">Dasar</td>
            <td class="titik-dua">:</td>
            <td></td>
        </tr>

        @foreach($daftarDasar as $dasar)

            <tr>
                <td></td>

                <td class="nomor-kecil">
                    {{ chr(65 + $loop->index) }}.
                </td>

                <td class="dasar">
                    {{ $dasar }}
                </td>
            </tr>

        @endforeach

    </table>

    {{-- MEMERINTAHKAN --}}
    <div class="perintah">
        M E M E R I N T A H K A N:
    </div>

    {{-- DAFTAR PEGAWAI --}}
    <table class="isi">

        <tr>
            <td class="label">Kepada</td>
            <td class="titik-dua">:</td>
            <td></td>
        </tr>

    </table>

    @foreach($kegiatan->pegawai as $pegawai)

        <div class="pegawai">

            <table>

                <tr>
                    <td class="nomor-kecil">
                        {{ $loop->iteration }}.
                    </td>

                    <td class="kolom-label">Nama</td>
                    <td class="titik-dua">:</td>

                    <td>
                        {{ $pegawai->nama }}
                    </td>
                </tr>

                <tr>
                    <td></td>
                    <td>NIP</td>
                    <td>:</td>
                    <td>{{ $pegawai->nip ?? '-' }}</td>
                </tr>

                <tr>
                    <td></td>
                    <td>Pangkat / gol</td>
                    <td>:</td>
                    <td>{{ $pegawai->pangkat_gol ?? '-' }}</td>
                </tr>

                <tr>
                    <td></td>
                    <td>Jabatan</td>
                    <td>:</td>
                    <td>{{ $pegawai->jabatan ?? '-' }}</td>
                </tr>

            </table>

        </div>

    @endforeach

    {{-- MAKSUD DAN TUJUAN --}}
    <table class="isi">

        <tr>
            <td class="label">Untuk</td>
            <td class="titik-dua">:</td>
            <td></td>
        </tr>

        <tr>
            <td></td>
            <td>1.</td>
            <td class="uraian">
                Melaksanakan kegiatan
                <strong>{{ $kegiatan->nama_kegiatan }}</strong>

                @if($kegiatan->maksud)
                    dalam rangka {{ $kegiatan->maksud }}
                @endif

                pada tanggal {{ $tanggalTeks }}

                @if(!empty($jamKegiatan))
                    pukul {{ $jamKegiatan }} WIB
                @else
                    pukul ................ WIB
                @endif

                di {{ $kegiatan->lokasi }}.
            </td>
        </tr>

        <tr>
            <td></td>
            <td>2.</td>
            <td>
                Menyampaikan hasilnya kepada pejabat yang bersangkutan.
            </td>
        </tr>

        <tr>
            <td></td>
            <td>3.</td>
            <td>
                Perintah ini dilaksanakan dengan penuh tanggung jawab.
            </td>
        </tr>

    </table>

    {{-- TANDA TANGAN --}}
    <div class="penutup">

        Wonosobo, {{ $tanggalSuratTeks }}

        <br><br>

        <strong>
            KEPALA UPTD PUSKESMAS SUKOHARJO 2
        </strong>

        <div class="ttd">
            dr. PURNOMO TEJOYUWONO
        </div>

        Penata

        <div class="nip-kepala">
            NIP. 19900820 201902 1 001
        </div>

    </div>

</div>

</body>
</html>
