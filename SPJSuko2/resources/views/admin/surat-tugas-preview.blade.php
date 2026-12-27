
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Pratinjau Surat Tugas</title>

    <style>
        @page {
            size: A4 portrait;
            margin: 0;
        }

        * {
            box-sizing: border-box;
        }

        body {
    margin: 0;
    padding: 25px;
    background: #e9edf2;
    font-family: Calibri, Arial, sans-serif;
    color: #000;
}

        .toolbar,
        .tombol-cetak {
            width: 210mm;
            max-width: 100%;
            margin: 20px auto;
            display: flex;
            justify-content: flex-end;
            align-items: center;
            flex-wrap: wrap;
            gap: 10px;
            font-family: Arial, sans-serif;
        }

        .toolbar a,
        .tombol-cetak button,
        .tombol-cetak a {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            padding: 10px 18px;
            border: none;
            border-radius: 6px;
            background: #123b64;
            color: white;
            text-decoration: none;
            cursor: pointer;
            font-size: 13px;
            font-weight: 600;
        }

        .toolbar .btn-kembali {
            background: #64748b;
        }

        .kertas {
            width: 210mm;
            min-height: 297mm;
            margin: auto;
            padding: 15mm 18mm;
            background: white;
            box-shadow: 0 3px 18px rgba(0,0,0,.15);
            font-size: 12pt;
            line-height: 1.35;
        }

       .kop {
    display: flex;
    align-items: center;
    justify-content: center;
    gap: 15px;
    text-align: center;
    min-height: 95px;
    padding-bottom: 5px;
    font-family: Calibri, Arial, sans-serif;
}

.kop img {
    width: 75px;
    height: 85px;
    object-fit: contain;
    flex-shrink: 0;
}

.kop-text {
    flex: 1;
    text-align: center;
}

.kop-text p {
    margin: 1px 0;
    font-size: 10pt;
}

.kop-text h2 {
    margin: 2px 0;
    font-size: 13pt;
    font-weight: bold;
}

.kop-text h2.nama-puskesmas {
    font-size: 15pt;
}

.garis-kop {
    border-top: 3px solid #000;
    height: 0;
    margin: 8px 0 20px;
}

        .judul {
            text-align: center;
            margin: 0 0 2px;
            font-size: 14pt;
            text-decoration: underline;
            font-weight: bold;
        }

        .nomor {
            text-align: center;
            margin: 0 0 25px;
        }

        .isi {
            text-align: justify;
        }

        .isi p {
            margin: 0 0 12px;
            text-indent: 35px;
        }

        .dasar {
            margin: 8px 0 15px 25px;
            padding-left: 20px;
        }

        .dasar li {
            padding: 2px 0;
        }

        .data-surat {
            width: 100%;
            margin: 8px 0 15px 25px;
            border-collapse: collapse;
        }

        .data-surat td {
            padding: 3px 4px;
            vertical-align: top;
        }

        .data-surat td:first-child {
            width: 125px;
        }

        .data-surat td:nth-child(2) {
            width: 15px;
        }

        .pegawai {
            width: 100%;
            margin: 8px 0 15px 25px;
            border-collapse: collapse;
        }

        .pegawai th,
        .pegawai td {
            border: 1px solid #000;
            padding: 5px;
            text-align: left;
            vertical-align: top;
        }

        .pegawai th {
            text-align: center;
            font-weight: bold;
        }

        .penutup {
            margin-top: 15px;
        }

        .ttd {
            width: 48%;
            margin-left: auto;
            margin-top: 35px;
            text-align: center;
        }

        .nama-kepala {
            margin-top: 65px;
            font-weight: bold;
            text-decoration: underline;
        }

        @media print {
            html,
            body {
                width: 210mm;
                margin: 0 !important;
                padding: 0 !important;
                background: white !important;
            }

            .toolbar,
            .tombol-cetak {
                display: none !important;
            }

            .kertas {
                width: 210mm !important;
                min-height: 297mm !important;
                margin: 0 !important;
                padding: 15mm 18mm !important;
                box-shadow: none !important;
            }
        }

        @media screen and (max-width: 850px) {
            body {
                padding: 10px;
            }

            .kertas {
                width: 100%;
                min-height: auto;
                padding: 25px;
            }

            .toolbar,
            .tombol-cetak {
                width: 100%;
                justify-content: center;
            }
        }

        .daftar-pegawai {
    margin: 12px 0 18px 35px;
}

.pegawai-item {
    margin-bottom: 12px;
    line-height: 1.4;
    page-break-inside: avoid;
}

.pegawai-nama {
    font-weight: bold;
    margin-bottom: 2px;
}

.pegawai-detail {
    margin-left: 18px;
}
    </style>
</head>

<body>

@php
    $nomorSurat = $kegiatan->keterangan ?: '........................';

    $dasarSurat = [
        'Peraturan Menteri Keuangan Nomor 119 Tahun 2023 tanggal 10 November 2023 tentang Perubahan atas Peraturan Menteri Keuangan Nomor 113/PMK.05/2012 tentang Perjalanan Dinas Dalam Negeri bagi Pejabat Negara, Pegawai Negeri, dan Pegawai Tidak Tetap.',

        'Peraturan Daerah Kabupaten Wonosobo Nomor 12 Tahun 2025 tanggal 30 Desember 2025 tentang Anggaran Pendapatan dan Belanja Daerah Kabupaten Wonosobo Tahun 2026.',

        'Peraturan Bupati Wonosobo Nomor 52 Tahun 2025 tanggal 30 Desember 2025 tentang Penjabaran Anggaran Pendapatan dan Belanja Daerah Kabupaten Wonosobo Tahun Anggaran 2026.',
    ];

    $isPerjalananDinas = $kegiatan->jenis_keperluan === 'perjalanan_dinas';
@endphp

@if(empty($modeModal))
    <div class="toolbar">
        <a href="{{ route('admin.jadwal-pegawai') }}" class="btn-kembali">
            Kembali ke Jadwal
        </a>
    </div>

    <div class="tombol-cetak">
        <button type="button" onclick="window.print()">
            🖨️ Cetak Surat
        </button>

        <a href="{{ route('admin.jadwal-pegawai.surat.download', $kegiatan->id) }}">
            📄 Unduh PDF
        </a>
    </div>
@endif

<div class="kertas">

    <div class="kop">

    <img src="{{ asset('images/wonosobo.png') }}"
         alt="Logo Kabupaten Wonosobo">

    <div class="kop-text">
        <p>PEMERINTAH KABUPATEN WONOSOBO</p>
        <h2>DINAS KESEHATAN</h2>
        <h2 class="nama-puskesmas">UPTD PUSKESMAS SUKOHARJO 2</h2>

        <p>
            Desa Tlogo Kecamatan Sukoharjo Kabupaten Wonosobo
            Jawa Tengah 56363
        </p>

        <p>Pos-el: puskesmassukoharjo2@gmail.com</p>
    </div>

</div>

<div class="garis-kop"></div>

    <h3 class="judul">
        {{ $isPerjalananDinas ? 'SURAT PERJALANAN DINAS' : 'SURAT TUGAS' }}
    </h3>

    <p class="nomor">
        Nomor: {{ $nomorSurat }}
    </p>

    <div class="isi">

        <p style="text-indent:0; margin-bottom:5px;">Dasar:</p>

        <ol class="dasar" type="A">
            @foreach($dasarSurat as $dasar)
                <li>{{ $dasar }}</li>
            @endforeach
        </ol>

        <p>
            Yang bertanda tangan di bawah ini memberikan tugas kepada
            pegawai yang namanya tercantum di bawah ini:
        </p>

        <div class="daftar-pegawai">

    @forelse($kegiatan->pegawai as $index => $pegawai)

        <div class="pegawai-item">

            <div class="pegawai-nama">
                {{ $index + 1 }}. {{ $pegawai->nama }}
            </div>

            <div class="pegawai-detail">
                <div>
                    NIP : {{ $pegawai->nip ?: '-' }}
                </div>

                <div>
                    Pangkat/Golongan : {{ $pegawai->pangkat_gol ?? '-' }}
                </div>

                <div>
                    Jabatan : {{ $pegawai->jabatan ?: '-' }}
                </div>
            </div>

        </div>

    @empty

        <p>Belum ada pegawai yang ditambahkan.</p>

    @endforelse

</div>

            <tbody>
                @forelse($kegiatan->pegawai as $index => $pegawai)
                    <tr>
                        <td style="text-align:center;">
                            {{ $index + 1 }}
                        </td>
                        <td>{{ $pegawai->nama }}</td>
                        <td>{{ $pegawai->nip ?: '-' }}</td>
                        <td>{{ $pegawai->pangkat_gol ?? '-' }}</td>
                        <td>{{ $pegawai->jabatan ?: '-' }}</td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="5" style="text-align:center;">
                            Belum ada pegawai yang ditambahkan.
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>

        <p>
            Untuk melaksanakan tugas dengan keterangan sebagai berikut:
        </p>

        <table class="data-surat">
            <tr>
                <td>Untuk</td>
                <td>:</td>
                <td>{{ $kegiatan->nama_kegiatan }}</td>
            </tr>

            <tr>
                <td>Tanggal</td>
                <td>:</td>
                <td>
                    {{ \Carbon\Carbon::parse($kegiatan->tanggal)->translatedFormat('d F Y') }}
                </td>
            </tr>

            <tr>
                <td>Tempat</td>
                <td>:</td>
                <td>{{ $kegiatan->lokasi }}</td>
            </tr>

            @if($kegiatan->maksud)
                <tr>
                    <td>Maksud</td>
                    <td>:</td>
                    <td>{{ $kegiatan->maksud }}</td>
                </tr>
            @endif

            @if($kegiatan->shift)
                <tr>
                    <td>Waktu</td>
                    <td>:</td>
                    <td>{{ $kegiatan->shift }}</td>
                </tr>
            @endif
        </table>

        <p class="penutup">
            Demikian surat tugas ini dibuat untuk dilaksanakan dengan
            penuh tanggung jawab.
        </p>

    </div>

    <div class="ttd">
        <p>Kepala UPTD Puskesmas Sukoharjo 2</p>

        <p class="nama-kepala">
            dr. PURNOMO TEJOYUWONO
        </p>

        <p>Penata</p>
        <p>NIP. 19900820 201902 1 001</p>
    </div>

</div>

</body>
</html>
