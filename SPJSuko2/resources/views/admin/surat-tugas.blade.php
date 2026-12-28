{{-- resources/views/admin/surat-tugas-preview.blade.php --}}

@php
    use Carbon\Carbon;

    $tanggalKegiatan = $kegiatan->tanggal
        ? Carbon::parse($kegiatan->tanggal)->locale('id')
        : null;

    $tanggalSurat = $kegiatan->created_at
        ? Carbon::parse($kegiatan->created_at)->locale('id')
        : Carbon::now()->locale('id');

    $daftarPegawai = $kegiatan->pegawai ?? collect();

    $nomorSurat = $kegiatan->nomor_surat
        ?? '................................';

    $namaKegiatan = $kegiatan->nama_kegiatan ?? '................................';
    $maksud = $kegiatan->maksud ?? '';
    $lokasi = $kegiatan->lokasi ?? '................................';
    $shift = $kegiatan->shift ?? '';

    $logoPath = public_path('images/wonosobo.png');

    $logoBase64 = file_exists($logoPath)
        ? 'data:image/png;base64,' . base64_encode(file_get_contents($logoPath))
        : null;
@endphp

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Surat Tugas</title>

    <style>
        @page {
    size: A4 portrait;
    margin: 12mm 18mm;
}

body {
    margin: 0;
    padding: 0;
    background: white;
    font-family: Calibri, Arial, sans-serif;
    color: #000;
}

.kertas {
    width: 100%;
    min-height: 0;
    margin: 0;
    padding: 0;
    background: white;
    box-shadow: none;
    font-size: 10.5pt;
    line-height: 1.2;
}

.toolbar,
.tombol-cetak {
    display: none;
}

.kop {
    min-height: 80px;
}

.garis-kop {
    margin: 5px 0 12px;
}

.nomor {
    margin-bottom: 15px;
}

.isi p {
    margin-bottom: 7px;
}

.dasar {
    margin-top: 5px;
    margin-bottom: 10px;
}

.daftar-pegawai {
    margin-top: 7px;
    margin-bottom: 10px;
}

.pegawai-item {
    margin-bottom: 7px;
}

.ttd {
    margin-top: 20px;
}

.nama-kepala {
    margin-top: 45px;
}
        .kop {
            width: 100%;
            border-bottom: 3px solid #000;
            padding-bottom: 10px;
            margin-bottom: 22px;
        }

        .kop-tabel {
            width: 100%;
            border-collapse: collapse;
        }

        .kop-tabel td {
            vertical-align: middle;
        }

        .logo {
            width: 95px;
            height: 105px;
            object-fit: contain;
        }

        .kop-teks {
            text-align: center;
            font-weight: bold;
            line-height: 1.25;
        }

        .kop-teks .pemkab {
            font-size: 15pt;
        }

        .kop-teks .dinas {
            font-size: 14pt;
        }

        .kop-teks .puskesmas {
            font-size: 16pt;
        }

        .kop-teks .alamat {
            font-size: 9pt;
            font-weight: normal;
        }

        .judul {
            text-align: center;
            margin-top: 20px;
            margin-bottom: 28px;
        }

        .judul h2 {
            font-size: 14pt;
            text-decoration: underline;
            margin: 0 0 5px 0;
        }

        .nomor {
            font-size: 12pt;
        }

        table.isi {
            width: 100%;
            border-collapse: collapse;
        }

        table.isi td {
            vertical-align: top;
            padding: 2px 3px;
        }

        .kolom-label {
            width: 95px;
        }

        .kolom-titik {
            width: 20px;
            text-align: center;
        }

        .dasar {
            margin-top: 4px;
            text-align: justify;
        }

        .dasar-item {
            display: table;
            width: 100%;
            margin-bottom: 5px;
        }

        .dasar-huruf {
            display: table-cell;
            width: 25px;
            vertical-align: top;
        }

        .dasar-isi {
            display: table-cell;
            text-align: justify;
        }

        .perintah {
            text-align: center;
            font-weight: bold;
            letter-spacing: 5px;
            margin-top: 22px;
            margin-bottom: 18px;
        }

        .pegawai {
            margin-bottom: 12px;
        }

        .pegawai table {
            border-collapse: collapse;
            margin-left: 20px;
        }

        .pegawai td {
            padding: 1px 4px;
        }

        .pegawai .label-pegawai {
            width: 105px;
        }

        .tujuan {
            text-align: justify;
            margin-top: 12px;
        }

        .tujuan-item {
            display: table;
            width: 100%;
            margin-bottom: 5px;
        }

        .tujuan-nomor {
            display: table-cell;
            width: 25px;
            vertical-align: top;
        }

        .tujuan-isi {
            display: table-cell;
            text-align: justify;
        }

        .halaman-kedua {
            page-break-before: always;
            position: relative;
            min-height: 25.7cm;
        }

        .ttd {
            width: 48%;
            margin-left: auto;
            text-align: center;
            line-height: 1.5;
            padding-top: 10px;
        }

        .ttd .nama-kepala {
            font-weight: bold;
            text-decoration: underline;
        }

        .jarak-ttd {
            height: 85px;
        }

        .footer {
            position: absolute;
            bottom: 0;
            left: 0;
            font-size: 8pt;
        }

        @media screen {
            body {
                background: #e5e7eb;
                padding: 20px;
            }

            .halaman,
            .halaman-kedua {
                background: white;
                width: 21cm;
                min-height: 29.7cm;
                padding: 2cm;
                margin: 0 auto 20px auto;
                box-shadow: 0 2px 10px rgba(0,0,0,.15);
            }
        }
    </style>
</head>

<body>

    {{-- HALAMAN 1 --}}
    <div class="halaman">

        <div class="kop">
            <table class="kop-tabel">
                <tr>
                    <td style="width: 110px; text-align: center;">
                        @if($logoBase64)
                            <img src="{{ $logoBase64 }}" class="logo">
                        @endif
                    </td>

                    <td class="kop-teks">
                        <div class="pemkab">
                            PEMERINTAH KABUPATEN WONOSOBO
                        </div>

                        <div class="dinas">
                            DINAS KESEHATAN
                        </div>

                        <div class="puskesmas">
                            UPTD PUSKESMAS SUKOHARJO 2
                        </div>

                        <div class="alamat">
                            Desa Tlogo Kecamatan Sukoharjo Kabupaten Wonosobo Jawa Tengah 56363
                        </div>

                        <div class="alamat">
                            Pos-el puskesmassukoharjo2@gmail.com
                        </div>
                    </td>

                    <td style="width: 20px;"></td>
                </tr>
            </table>
        </div>

        <div class="judul">
            <h2>SURAT TUGAS</h2>

            <div class="nomor">
                Nomor: {{ $nomorSurat }}/PKM.SKH2
            </div>
        </div>

        {{-- DASAR --}}
        <table class="isi">
            <tr>
                <td class="kolom-label">Dasar</td>
                <td class="kolom-titik">:</td>
                <td>
                    <div class="dasar">

                        <div class="dasar-item">
                            <div class="dasar-huruf">A.</div>
                            <div class="dasar-isi">
                                Peraturan Menteri Keuangan Nomor 119 Tahun 2023 tanggal
                                10 November 2023 Tentang Perubahan atas Peraturan Menteri
                                Keuangan Nomor 113/PMK.05/2012 tentang Perjalanan Dinas
                                Dalam Negeri Bagi Pejabat Negara, Pegawai Negeri, dan
                                Pegawai Tidak Tetap.
                            </div>
                        </div>

                        <div class="dasar-item">
                            <div class="dasar-huruf">B.</div>
                            <div class="dasar-isi">
                                Peraturan Daerah Kabupaten Wonosobo Nomor 12 Tahun 2025
                                tanggal 30 Desember 2025 tentang Anggaran Pendapatan dan
                                Belanja Daerah Kabupaten Wonosobo Tahun 2026.
                            </div>
                        </div>

                        <div class="dasar-item">
                            <div class="dasar-huruf">C.</div>
                            <div class="dasar-isi">
                                Peraturan Bupati Wonosobo Nomor 52 Tahun 2025 tanggal
                                30 Desember 2025 tentang Penjabaran Anggaran Pendapatan
                                dan Belanja Daerah Kabupaten Wonosobo Tahun Anggaran 2026.
                            </div>
                        </div>

                        <div class="dasar-item">
                            <div class="dasar-huruf">D.</div>
                            <div class="dasar-isi">
                                Peraturan Bupati Wonosobo Nomor 21 Tahun 2025 tanggal
                                3 Juli 2025 tentang Standar Satuan Harga dan Standar
                                Biaya Umum Pemerintah Tahun Anggaran 2026.
                            </div>
                        </div>

                    </div>
                </td>
            </tr>
        </table>

        <div class="perintah">
            M E M E R I N T A H K A N:
        </div>

        {{-- KEPADA --}}
        <table class="isi">
            <tr>
                <td class="kolom-label">Kepada</td>
                <td class="kolom-titik">:</td>
                <td>

                    @forelse($daftarPegawai as $index => $pegawai)
                        <div class="pegawai">

                            <div style="margin-left: 0;">
                                {{ $index + 1 }}.
                            </div>

                            <table>
                                <tr>
                                    <td class="label-pegawai">Nama</td>
                                    <td>:</td>
                                    <td>{{ $pegawai->nama ?? '-' }}</td>
                                </tr>

                                <tr>
                                    <td>NIP</td>
                                    <td>:</td>
                                    <td>{{ $pegawai->nip ?? '-' }}</td>
                                </tr>

                                <tr>
                                    <td>Pangkat / gol</td>
                                    <td>:</td>
                                    <td>{{ $pegawai->pangkat_gol ?? '-' }}</td>
                                </tr>

                                <tr>
                                    <td>Jabatan</td>
                                    <td>:</td>
                                    <td>{{ $pegawai->jabatan ?? '-' }}</td>
                                </tr>
                            </table>

                        </div>
                    @empty
                        <p>Belum ada pegawai yang dipilih.</p>
                    @endforelse

                </td>
            </tr>
        </table>

        {{-- UNTUK --}}
        <table class="isi tujuan">
            <tr>
                <td class="kolom-label">Untuk</td>
                <td class="kolom-titik">:</td>
                <td>

                    <div class="tujuan-item">
                        <div class="tujuan-nomor">1.</div>
                        <div class="tujuan-isi">
                            Melaksanakan kegiatan
                            <strong>{{ $namaKegiatan }}</strong>

                            @if($maksud)
                                dalam rangka {{ $maksud }}
                            @endif

                            @if($tanggalKegiatan)
                                pada tanggal
                                {{ $tanggalKegiatan->translatedFormat('l, d F Y') }}
                            @endif

                            @if($shift)
                                ({{ $shift }})
                            @endif

                            di {{ $lokasi }}.
                        </div>
                    </div>

                    <div class="tujuan-item">
                        <div class="tujuan-nomor">2.</div>
                        <div class="tujuan-isi">
                            Menyampaikan hasilnya kepada pejabat yang bersangkutan.
                        </div>
                    </div>

                    <div class="tujuan-item">
                        <div class="tujuan-nomor">3.</div>
                        <div class="tujuan-isi">
                            Perintah ini dilaksanakan dengan penuh tanggung jawab.
                        </div>
                    </div>

                </td>
            </tr>
        </table>

    </div>


    {{-- HALAMAN 2: TANDA TANGAN --}}
    <div class="halaman-kedua">

        <div class="ttd">

            Wonosobo,
            {{ $tanggalSurat->translatedFormat('d F Y') }}

            <br><br>

            <strong>
                KEPALA UPTD PUSKESMAS
                <br>
                SUKOHARJO 2
            </strong>

            <div class="jarak-ttd"></div>

            <div class="nama-kepala">
                dr. PURNOMO TEJOYUWONO
            </div>

            Penata

            <br>

            NIP. 19900820 201902 1 001

        </div>

    </div>

</body>
</html>