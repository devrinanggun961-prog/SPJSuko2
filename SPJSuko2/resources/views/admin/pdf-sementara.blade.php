
<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">

    <title>{{ $label }}</title>

    <style>
        @page {
            margin: 35px 45px;
        }

        body {
            font-family: DejaVu Sans, sans-serif;
            font-size: 12px;
            color: #222;
        }

        .judul {
            text-align: center;
            font-weight: bold;
            font-size: 16px;
            margin-bottom: 5px;
            text-transform: uppercase;
        }

        .subjudul {
            text-align: center;
            font-size: 12px;
            margin-bottom: 30px;
        }

        table {
            width: 100%;
            border-collapse: collapse;
        }

        td {
            padding: 9px 5px;
            vertical-align: top;
        }

        .label {
            width: 175px;
        }

        .ttd {
            margin-top: 60px;
            width: 100%;
        }

        .kanan {
            text-align: right;
            padding-right: 30px;
        }
    </style>
</head>

<body>

    <div class="judul">
        {{ $label }}
    </div>

    <div class="subjudul">
        PUSKESMAS SUKOHARJO 2
    </div>

    <table>

        <tr>
            <td class="label">Nama Pegawai</td>
            <td>: {{ $pegawai->nama }}</td>
        </tr>

        <tr>
            <td class="label">Nama Kegiatan</td>
            <td>: {{ $kegiatan->nama_kegiatan }}</td>
        </tr>

        <tr>
            <td class="label">Tanggal Kegiatan</td>
            <td>: {{ \Carbon\Carbon::parse($kegiatan->tanggal)->format('d-m-Y') }}</td>
        </tr>

        <tr>
            <td class="label">Waktu</td>
            <td>: {{ $kegiatan->jam }}</td>
        </tr>

        <tr>
            <td class="label">Tempat Tujuan</td>
            <td>: {{ $kegiatan->lokasi }}</td>
        </tr>

        <tr>
            <td class="label">Maksud Kegiatan</td>
            <td>: {{ $kegiatan->maksud ?: '-' }}</td>
        </tr>

        <tr>
            <td class="label">Keterangan</td>
            <td>: {{ $kegiatan->keterangan }}</td>
        </tr>

    </table>

    <div class="ttd">

        <div class="kanan">
            Sukoharjo, {{ \Carbon\Carbon::parse($kegiatan->tanggal)->format('d-m-Y') }}
            <br>
            Petugas,
            <br><br><br><br>

            <strong>{{ $pegawai->nama }}</strong>
        </div>

    </div>

</body>
</html>
