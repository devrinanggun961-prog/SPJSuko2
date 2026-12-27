<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>@yield('title', 'Dashboard Pegawai') - SPJ Puskesmas</title>

    <style>
        * {
            box-sizing: border-box;
            margin: 0;
            padding: 0;
            font-family: Calibri, Arial, sans-serif;
        }

        body {
            background: #f1f5f9;
            color: #1e293b;
        }

        .sidebar {
            position: fixed;
            width: 245px;
            height: 100vh;
            background: #123b64;
            color: white;
            padding: 25px 18px;
        }

        .brand {
            font-size: 19px;
            font-weight: bold;
            padding: 5px 10px 25px;
            border-bottom: 1px solid #ffffff30;
        }

        .menu {
            margin-top: 25px;
        }

        .menu a {
            display: block;
            color: #dbeafe;
            text-decoration: none;
            padding: 13px 15px;
            margin-bottom: 8px;
            border-radius: 7px;
        }

        .menu a:hover,
        .menu a.active {
            background: #25834b;
            color: white;
        }

        .logout {
            position: absolute;
            bottom: 25px;
            left: 18px;
            right: 18px;
        }

        .logout button {
            width: 100%;
            padding: 12px;
            border: 0;
            border-radius: 7px;
            background: #ffffff20;
            color: white;
            cursor: pointer;
        }

        .main {
            margin-left: 245px;
            padding: 25px;
        }

        .topbar {
            background: white;
            padding: 18px 23px;
            border-radius: 10px;
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 25px;
            box-shadow: 0 2px 8px #00000008;
        }

        .content {
            background: white;
            padding: 25px;
            border-radius: 10px;
            box-shadow: 0 2px 8px #00000008;
        }

        .cards {
            display: grid;
            grid-template-columns: repeat(2, minmax(0, 1fr));
            gap: 18px;
            margin-bottom: 25px;
        }

        .card {
            background: white;
            padding: 23px;
            border-radius: 10px;
            border-left: 5px solid #25834b;
            box-shadow: 0 2px 8px #00000008;
        }

        .card h2 {
            font-size: 30px;
            margin-top: 10px;
            color: #176437;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 20px;
        }

        th, td {
            padding: 13px;
            border-bottom: 1px solid #e5e7eb;
            text-align: left;
        }

        th {
            background: #f1f5f9;
        }

        .badge {
            padding: 5px 11px;
            border-radius: 20px;
            background: #dcfce7;
            color: #166534;
            font-size: 13px;
        }

        .filter {
            padding: 9px 12px;
            border: 1px solid #cbd5e1;
            border-radius: 6px;
        }

        .btn {
            padding: 9px 16px;
            background: #176437;
            color: white;
            border: 0;
            border-radius: 6px;
            cursor: pointer;
            text-decoration: none;
        }

        @media(max-width: 768px) {
            .sidebar {
                position: relative;
                width: 100%;
                height: auto;
            }

            .logout {
                position: static;
                margin-top: 20px;
            }

            .main {
                margin-left: 0;
                padding: 15px;
            }

            .cards {
                grid-template-columns: 1fr;
            }

            .content {
                overflow-x: auto;
            }
        }
    </style>
</head>

<body>

    <aside class="sidebar">

        <div class="brand">
            SPJ PUSKESMAS
            <br>
            <small>Sukoharjo 2</small>
        </div>

        <nav class="menu">
            <a href="{{ route('bok.index') }}" class="active">
                🏠 Dashboard
            </a>

            <a href="{{ route('bok.index') }}">
                📅 Jadwal Saya
            </a>

            <a href="{{ route('bok.index') }}#jadwal">
                📄 Unduh Surat
            </a>
        </nav>

        <div class="logout">
            <form action="{{ route('logout') }}" method="POST">
                @csrf
                <button type="submit">↪ Keluar</button>
            </form>
        </div>

    </aside>

    <main class="main">

        <div class="topbar">
            <div>
                <strong>@yield('page-title', 'Dashboard Pegawai')</strong>
            </div>

            <div>
                {{ Auth::user()->name }}
            </div>
        </div>

        @yield('content')

    </main>

</body>
</html>