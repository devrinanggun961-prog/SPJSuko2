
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
            font-family: "Times New Roman", serif;
            color: #000;
        }

        .toolbar {
            max-width: 210mm;
            margin: 0 auto 18px;
            display: flex;
            justify-content: space-between;
            gap: 10px;
            font-family: Arial, sans-serif;
        }

        .toolbar a,
        .toolbar button {
            border: 0;
            border-radius: 6px;
            padding: 10px 16px;
            text-decoration: none;
            color: white;
            background: #1e5b91;
            cursor: pointer;
            font-size: 13px;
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
            gap: 14px;
            text-align: center;
            min-height: 75px;
        }

        .kop img {
            width: 65px;
            height: 65px;
            object-fit: contain;
        }

        .kop-text {
            flex: 1;
        }

        .kop-text p {
            margin: 1px 0;
            font-size: 11pt;
        }

        .kop-text h2 {
            margin: 2px 0;
            font-size: 15pt;
            font-weight: bold;
        }

        .garis-kop {
            border-top: 3px solid #000;
            border-bottom: 1px solid #000;
            height: 5px;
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

        .pegawai {
            margin: 8px 0 15px 25px;
        }

        .pegawai li {
            padding: 2px 0;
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

        .ttd .nama-kepala {
            margin-top: 65px;
            font-weight: bold;
            text-decoration: underline;
        }

        @media print {
            body {
                padding: 0;
                background: white;
            }

            .toolbar {
                display: none !important;
            }

            .kertas {
                width: 210mm;
                min-height: 297mm;
                margin: 0;
                padding: 15mm 18mm;
                box-shadow: none;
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
        }
    </style>
</head>

<body>

    <div class="toolbar">
        <a href="{{ route('admin.jadwal-pegawai') }}" class="btn-kembali">
            Kembali ke Jadwal
        </a>

        <div style="display:flex;gap:8px;">
            <button type="button" onclick="window.print()">
                Cetak Surat
            </button>

            <a href="{{ route('admin.jadwal-pegawai.surat.download', $kegiatan->id) }}">
                Unduh PDF
            </a>
        </div>
    </div>

    <div class="kertas">

        <div class="kop">
            @if($logoPemkab)
                <img src="{{ $logoPemkab }}" alt="Logo Kabupaten">
            @endif

            <div class="kop-text">
                <p>PEMERINTAH KABUPATEN WONOSOBO</p>
                <h2>DINAS KESEHATAN</h2>
                <h2>PUSKESMAS SUKOHARJO 2</h2>
                <p>Alamat Puskesmas Sukoharjo 2</p>
            </div>

            @if($logoPuskesmas)
                <img src="{{ $logoPuskesmas }}" alt="Logo Puskesmas">
            @endif
        </div>

        <div class="garis-kop"></div>

        <h3 class="judul">
            {{ $kegiatan->jenis_keperluan === 'perjalanan_dinas'
                ? 'SURAT PERJALANAN DINAS'
                : 'SURAT TUGAS' }}
        </h3>

        <p class="nomor">
            Nomor: {{ $kegiatan->keterangan ?: '................................' }}
        </p>

        <div class="isi">

            <p>
                Yang bertanda tangan di bawah ini memberikan tugas kepada
                pegawai yang namanya tercantum di bawah ini:
            </p>

            <ol class="pegawai">
                @foreach($kegiatan->pegawai as $pegawai)
                    <li>{{ $pegawai->nama }}</li>
                @endforeach
            </ol>

            <p>Untuk melaksanakan tugas dengan keterangan sebagai berikut:</p>

            <table class="data-surat">
                <tr>
                    <td>Nama Kegiatan</td>
                    <td>:</td>
                    <td>{{ $kegiatan->nama_kegiatan }}</td>
                </tr>

                <tr>
                    <td>Maksud / Tujuan</td>
                    <td>:</td>
                    <td>{{ $kegiatan->maksud ?: '-' }}</td>
                </tr>

                <tr>
                    <td>Hari / Tanggal</td>
                    <td>:</td>
                    <td>
                        {{ \Carbon\Carbon::parse($kegiatan->tanggal)->locale('id')->translatedFormat('l, d F Y') }}
                    </td>
                </tr>

                <tr>
                    <td>Waktu</td>
                    <td>:</td>
                    <td>{{ $kegiatan->shift }}</td>
                </tr>

                <tr>
                    <td>Tempat Tujuan</td>
                    <td>:</td>
                    <td>{{ $kegiatan->lokasi }}</td>
                </tr>
            </table>

            <p class="penutup">
                Demikian surat tugas ini dibuat untuk dilaksanakan dengan
                penuh tanggung jawab.
            </p>

        </div>

        <div class="ttd">
            <p>
                Sukoharjo, {{ \Carbon\Carbon::now()->locale('id')->translatedFormat('d F Y') }}
            </p>

            <p>Kepala Puskesmas Sukoharjo 2</p>

            <p class="nama-kepala">
                ........................................
            </p>

            <p>NIP. ....................................</p>
        </div>

    </div>

</body>
</html>
