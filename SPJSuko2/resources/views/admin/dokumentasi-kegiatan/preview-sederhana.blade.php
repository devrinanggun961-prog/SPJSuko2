<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Preview Dokumen</title>
    <style>
        body {
            margin: 0;
            padding: 25px;
            background: #e9edf2;
            font-family: Arial, sans-serif;
        }
        .kertas {
            max-width: 750px;
            min-height: 500px;
            margin: auto;
            padding: 45px;
            background: white;
            box-shadow: 0 3px 18px rgba(0,0,0,.12);
        }
        h2 { text-align: center; }
        table { width: 100%; border-collapse: collapse; }
        td { padding: 12px 5px; vertical-align: top; }
        td:first-child { width: 180px; }
    </style>
</head>
<body>
    <div class="kertas">
        <h2>{{ strtoupper($jenis === 'sppd' ? 'PERJALANAN DINAS' : 'HASIL PERJALANAN DINAS') }}</h2>
        <hr style="border:1px solid #222; margin-bottom:30px;">

        <table>
            <tr>
                <td>Nama Pegawai</td>
                <td>: {{ $pegawai->nama }}</td>
            </tr>
            <tr>
                <td>Nama Kegiatan</td>
                <td>: {{ $kegiatan->nama_kegiatan }}</td>
            </tr>
            <tr>
                <td>Tanggal</td>
                <td>: {{ \Carbon\Carbon::parse($kegiatan->tanggal)->translatedFormat('d F Y') }}</td>
            </tr>
            <tr>
                <td>Lokasi</td>
                <td>: {{ $kegiatan->lokasi ?? '-' }}</td>
            </tr>
            <tr>
                <td>Maksud Kegiatan</td>
                <td>: {{ $kegiatan->maksud ?? '-' }}</td>
            </tr>
            <tr>
                <td>Keterangan</td>
                <td>: {{ $kegiatan->keterangan ?? '-' }}</td>
            </tr>
        </table>

        <p style="margin-top:50px; text-align:center; color:#777;">
            Template sementara. Format resmi akan disesuaikan setelah tersedia.
        </p>
    </div>
</body>
</html>
