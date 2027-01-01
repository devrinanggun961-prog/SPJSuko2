<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>@yield('title', 'Pegawai') - SPJ Puskesmas Sukoharjo 2</title>

    <style>
        * {
            box-sizing: border-box;
            font-family: 'Segoe UI', Arial, sans-serif;
        }

        body {
            margin: 0;
            background: #f4f6f9;
            color: #263238;
        }

        .sidebar {
            width: 260px;
            height: 100vh;
            background: #123b64;
            color: white;
            position: fixed;
            top: 0;
            left: 0;
            padding: 65px 15px 22px;
            display: flex;
            flex-direction: column;
            overflow-y: auto;
            transition: transform .3s ease;
            z-index: 1000;
        }

        .logo-container {
            display: flex;
            justify-content: center;
            align-items: center;
            gap: 15px;
            margin-bottom: 15px;
        }

        .logo-container img {
            width: 50px;
            height: 50px;
            object-fit: contain;
        }

        .brand {
            text-align: center;
            margin-bottom: 25px;
        }

        .brand h2 {
            font-size: 18px;
            margin: 0;
        }

        .brand p {
            font-size: 14px;
            margin: 5px 0;
            color: #d5e5f5;
        }

        .menu-title {
            font-size: 12px;
            color: #a9c3dc;
            text-transform: uppercase;
            font-weight: bold;
            margin: 18px 10px 10px;
            letter-spacing: 1px;
        }

        .menu {
            display: flex;
            flex-direction: column;
            gap: 6px;
        }

        .menu a {
            display: flex;
            align-items: center;
            gap: 12px;
            color: #eaf2f9;
            text-decoration: none;
            padding: 12px;
            border-radius: 8px;
            font-size: 14px;
            transition: .2s;
        }

        .menu a:hover {
            background: #24547e;
            color: white;
        }

        .menu a.active {
            background: white;
            color: #123b64;
            font-weight: bold;
        }

        .menu-icon {
            width: 22px;
            min-width: 22px;
            text-align: center;
            font-size: 17px;
        }

        .sidebar-toggle {
            position: fixed;
            top: 15px;
            left: 15px;
            width: 32px;
            height: 32px;
            background: #123b64;
            color: white;
            border: 1px solid white;
            border-radius: 7px;
            font-size: 17px;
            cursor: pointer;
            display: flex;
            align-items: center;
            justify-content: center;
            z-index: 1200;
        }

        body.sidebar-collapsed .sidebar {
            transform: translateX(-100%);
        }

        body.sidebar-collapsed .main {
            margin-left: 0;
        }

        .main {
            margin-left: 260px;
            padding: 30px;
            min-height: 100vh;
            transition: margin-left .3s ease;
        }

        .topbar {
            background: white;
            padding: 12px 22px;
            min-height: 65px;
            border-radius: 12px;
            margin-bottom: 25px;
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 15px;
            box-shadow: 0 2px 8px rgba(0,0,0,.04);
        }

        .topbar-title h2 {
            font-size: 21px;
            margin: 0 0 3px;
            color: #123b64;
        }

        .topbar-title p {
            font-size: 12px;
            margin: 0;
            color: #777;
        }

        .profile {
            position: relative;
        }

        .profile-button {
            background: white;
            border: 1px solid #e0e5ec;
            border-radius: 8px;
            padding: 9px 13px;
            cursor: pointer;
            font-size: 13px;
            color: #263445;
        }

        .profile-menu {
            display: none;
            position: absolute;
            right: 0;
            top: calc(100% + 8px);
            width: 140px;
            background: white;
            border: 1px solid #e0e5ec;
            border-radius: 8px;
            box-shadow: 0 5px 15px rgba(0,0,0,.12);
            z-index: 1300;
        }

        .profile-menu.show {
            display: block;
        }

        .profile-menu form {
            margin: 0;
        }

        .profile-menu button {
            width: 100%;
            padding: 11px 14px;
            border: none;
            background: white;
            color: #dc2626;
            text-align: left;
            cursor: pointer;
            border-radius: 8px;
        }

        .profile-menu button:hover {
            background: #fef2f2;
        }

        .content {
            background: white;
            padding: 25px;
            border-radius: 12px;
            box-shadow: 0 2px 8px rgba(0,0,0,.04);
        }

        .content h2 {
            color: #123b64;
            margin-top: 0;
        }

        .content p {
            color: #6b7280;
        }

        .card-grid {
            display: grid;
            grid-template-columns: repeat(3, minmax(0, 1fr));
            gap: 18px;
        }

        .info-card {
            background: white;
            padding: 22px;
            border-radius: 12px;
            border: 1px solid #e5e9ef;
            box-shadow: 0 2px 8px rgba(0,0,0,.03);
        }

        .info-card h3 {
            margin: 0 0 10px;
            color: #123b64;
            font-size: 16px;
        }

        .info-card .angka {
            margin: 0;
            color: #123b64;
            font-size: 30px;
            font-weight: bold;
        }

        .footer {
            text-align: center;
            color: #888;
            font-size: 12px;
            margin-top: 30px;
        }

        @media(max-width: 900px) {
            .main {
                padding: 18px;
            }

            .card-grid {
                grid-template-columns: repeat(2, minmax(0, 1fr));
            }
        }

        @media(max-width: 650px) {
            .main {
                margin-left: 0;
                padding: 15px;
            }

            .topbar {
                align-items: flex-start;
                flex-direction: column;
            }

            .card-grid {
                grid-template-columns: 1fr;
            }
        }
    </style>

    @stack('styles')
</head>

<body>

<button type="button"
        class="sidebar-toggle"
        onclick="toggleSidebar()"
        title="Buka / Tutup Sidebar">
    ☰
</button>

<aside class="sidebar">

    <div class="logo-container">
        <img src="{{ asset('images/wonosobo.png') }}" alt="Logo Wonosobo">
        <img src="{{ asset('images/pkm.png') }}" alt="Logo Puskesmas">
    </div>

    <div class="brand">
        <h2>SPJ PUSKESMAS</h2>
        <p>Sukoharjo 2</p>
    </div>

    <div class="menu-title">Menu Utama</div>

    <nav class="menu">
        <a href="{{ route('pegawai.dashboard') }}"
           class="{{ request()->routeIs('pegawai.dashboard') ? 'active' : '' }}">
            <span class="menu-icon">🏠</span>
            Dashboard
        </a>

        <a href="{{ route('pegawai.jadwal-pegawai') }}"
           class="{{ request()->routeIs('pegawai.jadwal-pegawai') ? 'active' : '' }}">
            <span class="menu-icon">📅</span>
            Jadwal Pegawai
        </a>
    </nav>

</aside>

<main class="main">

    <header class="topbar">

        <div class="topbar-title">
            <h2>@yield('page-title', 'Dashboard')</h2>
            <p>Sistem Informasi Surat Pertanggungjawaban Keuangan Puskesmas Sukoharjo 2</p>
        </div>

        <div class="profile">
            <button type="button"
                    class="profile-button"
                    onclick="toggleProfileMenu()">
                👤 {{ Auth::user()->name }} ▾
            </button>

            <div class="profile-menu" id="profileMenu">
                <a href="{{ route('pegawai.ganti-password') }}" style="display:block;padding:11px 14px;color:#263445;text-decoration:none;font-size:13px;">⚙️ Pengaturan Akun</a>
                <form action="{{ route('pegawai.logout') }}" method="POST">
                    @csrf
                    <button type="submit">Logout</button>
                </form>
            </div>
        </div>

    </header>

    @yield('content')

    <div class="footer">
        © {{ date('Y') }} SPJ Puskesmas Sukoharjo 2
    </div>

</main>

@stack('scripts')

<script>
    function toggleSidebar() {
        document.body.classList.toggle('sidebar-collapsed');
    }

    function toggleProfileMenu() {
        document.getElementById('profileMenu').classList.toggle('show');
    }

    document.addEventListener('click', function(event) {
        const profile = document.querySelector('.profile');
        const menu = document.getElementById('profileMenu');

        if (profile && !profile.contains(event.target)) {
            menu.classList.remove('show');
        }
    });
</script>

</body>
</html>