
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>SPJ Puskesmas</title>

    <style>
        * {
            box-sizing: border-box;
        }

        body {
            margin: 0;
            font-family: Arial, sans-serif;
            background: #f4f7fb;
            color: #263238;
        }

        .navbar {
            background: #1769aa;
            color: white;
            padding: 20px 30px;
        }

        .navbar h2 {
            margin: 0;
        }

        .navbar p {
            margin: 5px 0 0;
            font-size: 13px;
        }

        .container-bok {
            padding: 25px;
            max-width: 1400px;
            margin: auto;
        }

        .header-bok {
            margin-bottom: 25px;
        }

        .header-bok h1 {
            margin: 0;
            font-size: 28px;
        }

        .header-bok p {
            color: #777;
        }

        .card-bok {
            background: white;
            padding: 22px;
            border-radius: 12px;
            margin-bottom: 25px;
            box-shadow: 0 2px 10px rgba(0,0,0,.06);
        }

        .card-bok h2 {
            font-size: 19px;
            margin-top: 0;
        }

        .form-grid {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 15px;
        }

        .form-grid label {
            display: block;
            margin-bottom: 8px;
            font-weight: 600;
        }

        .form-grid input {
            width: 100%;
            padding: 11px;
            border: 1px solid #ddd;
            border-radius: 7px;
        }

        .btn-tambah {
            background: #16834a;
            color: white;
            border: none;
            padding: 11px 18px;
            border-radius: 7px;
            cursor: pointer;
            margin-top: 18px;
        }

        .form-bulan {
            display: flex;
            align-items: center;
            gap: 12px;
            flex-wrap: wrap;
        }

        .btn-bulan {
            background: #1769aa;
            color: white;
            border: none;
            padding: 11px 18px;
            border-radius: 7px;
            cursor: pointer;
        }

        .keterangan {
            display: flex;
            gap: 20px;
            flex-wrap: wrap;
            margin: 20px 0;
        }

        .warna {
            width: 15px;
            height: 15px;
            display: inline-block;
            border: 1px solid #bbb;
            border-radius: 3px;
            vertical-align: middle;
        }

        .warna.hijau { background: #36b66b; }
        .warna.putih { background: white; }
        .warna.merah { background: #e65b5b; }

        .table-responsive {
            overflow-x: auto;
        }

        .tabel-jadwal {
            border-collapse: collapse;
            width: 100%;
            min-width: 850px;
            font-size: 12px;
        }

        .tabel-jadwal th,
        .tabel-jadwal td {
            border: 1px solid #ddd;
            padding: 7px;
            text-align: center;
        }

        .tabel-jadwal th {
            background: #f3f6f4;
        }

        .tabel-jadwal .kolom-nama {
            text-align: left;
            min-width: 145px;
        }

        .kotak-jadwal {
            display: block;
            width: 25px;
            height: 25px;
            border: 1px solid #bbb;
            border-radius: 4px;
            cursor: pointer;
            margin: auto;
        }

        .kotak-jadwal.hijau { background: #36b66b; }
        .kotak-jadwal.putih { background: white; }
        .kotak-jadwal.merah {
            background: #e65b5b;
            cursor: default;
        }

        .btn-hapus {
            background: #dc3545;
            color: white;
            border: none;
            padding: 7px 10px;
            border-radius: 5px;
            cursor: pointer;
        }

        .alert-success {
            background: #d8f3e2;
            color: #176b3a;
            padding: 12px;
            border-radius: 7px;
            margin-bottom: 18px;
        }

        .alert-error {
            background: #ffe1e1;
            color: #a32121;
            padding: 12px;
            border-radius: 7px;
        }

        .kosong {
            padding: 25px !important;
            color: #777;
        }

        @media (max-width: 700px) {
            .form-grid {
                grid-template-columns: 1fr;
            }

            .container-bok {
                padding: 12px;
            }
        }
    </style>
</head>

<body>

    <div class="navbar">
        <h2>SPJ PUSKESMAS</h2>
        <p>Sistem Pengelolaan Jadwal dan Surat Tugas BOK</p>
    </div>

    @yield('content')

</body>
</html>
