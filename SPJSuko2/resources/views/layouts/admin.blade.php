
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>@yield('title', 'Admin') - SPJ Puskesmas Sukoharjo 2</title>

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

        /* ================= SIDEBAR ================= */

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
            transition: transform 0.3s ease;
            z-index: 1000;
        }

        /* LOGO */
        .logo-container {
            display: flex;
            justify-content: center;
            align-items: center;
            gap: 15px;
            margin-bottom: 15px;
        }

        .logo-container img {
            width: 65px;
            height: 65px;
            object-fit: contain;
            background: white;
            border-radius: 10px;
            padding: 5px;
        }

        /* BRAND */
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

        /* JUDUL MENU */
        .menu-title {
            font-size: 12px;
            color: #a9c3dc;
            text-transform: uppercase;
            font-weight: bold;
            margin: 18px 10px 10px;
            letter-spacing: 1px;
        }

        /* MENU */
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
            transition: 0.2s;
        }

        .menu a:hover {
            background: #24547e;
            color: white;
        }

        /* MENU AKTIF */
        .menu a.active {
            background: white;
            color: #123b64;
            font-weight: bold;
        }

        /* IKON EMOJI TETAP WARNA ASLI */
        .menu-icon {
            width: 22px;
            min-width: 22px;
            text-align: center;
            font-size: 17px;
            display: inline-block;
            filter: none;
        }

        /* ================= TOMBOL SIDEBAR ================= */

        .sidebar-toggle {
            position: fixed;
            top: 15px;
            left: 15px;
            width: 42px;
            height: 42px;
            background: #123b64;
            color: white;
            border: 1px solid white;
            border-radius: 9px;
            font-size: 24px;
            cursor: pointer;
            display: flex;
            align-items: center;
            justify-content: center;
            z-index: 1200;
            box-shadow: 0 2px 8px rgba(0,0,0,.2);
            transition: background 0.2s;
        }

        .sidebar-toggle:hover {
            background: #24547e;
        }

        /* ================= SIDEBAR TERTUTUP ================= */

        body.sidebar-collapsed .sidebar {
            transform: translateX(-100%);
        }

        body.sidebar-collapsed .main {
            margin-left: 0;
        }

        /* ================= KONTEN UTAMA ================= */

        .main {
            margin-left: 260px;
            padding: 30px;
            min-height: 100vh;
            transition: margin-left 0.3s ease;
        }

        /* TOPBAR */
        .topbar {
            background: white;
            padding: 12px 22px !important;
            min-height: 65px;
            border-radius: 12px;
            margin-bottom: 25px;
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 15px;
            box-shadow: 0 2px 8px rgba(0,0,0,.04);
        }

        .topbar h1 {
            margin: 0;
            font-size: 25px;
            color: #123b64;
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
            font-size: 14px;
            font-weight: 600;
            color: #123b64;
        }

        /* CONTENT */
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

        /* CARD */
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
        }

        .info-card h3 {
            margin: 0 0 10px;
            color: #123b64;
            font-size: 16px;
        }

        .info-card p {
            margin: 0;
            color: #777;
            font-size: 14px;
        }

        /* TABEL */
        .table-wrap {
            width: 100%;
            overflow-x: auto;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 15px;
        }

        th, td {
            padding: 12px;
            border-bottom: 1px solid #e5e9ef;
            text-align: left;
            font-size: 14px;
        }

        th {
            background: #edf3f8;
            color: #123b64;
        }

        /* FOOTER */
        .footer {
            text-align: center;
            color: #888;
            font-size: 12px;
            margin-top: 30px;
        }

        /* ================= DROPDOWN ADMIN ================= */

        .admin-dropdown {
            position: relative;
        }

        .admin-button {
            background: white;
            border: 1px solid #e0e5ec;
            border-radius: 8px;
            padding: 9px 13px;
            cursor: pointer;
            font-size: 13px;
            color: #263445;
        }

        .admin-button:hover {
            background: #f1f5f9;
        }

        .admin-menu {
            display: none;
            position: absolute;
            right: 0;
            top: calc(100% + 8px);
            width: 140px;
            background: white;
            border: 1px solid #e0e5ec;
            border-radius: 8px;
            box-shadow: 0 5px 15px rgba(0,0,0,0.12);
            z-index: 1300;
        }

        .admin-menu.show {
            display: block;
        }

        .admin-menu form {
            margin: 0;
        }

        .admin-menu button {
            width: 100%;
            padding: 11px 14px;
            border: none;
            background: white;
            color: #dc2626;
            text-align: left;
            cursor: pointer;
            border-radius: 8px;
        }

        .admin-menu button:hover {
            background: #fef2f2;
        }

        /* ================= RESPONSIVE ================= */

        @media(max-width: 900px) {
            .sidebar {
                width: 260px;
            }

            .main {
                margin-left: 260px;
                padding: 18px;
            }

            .card-grid {
                grid-template-columns: repeat(2, minmax(0, 1fr));
            }
        }

        @media(max-width: 650px) {
            .sidebar {
                width: 260px;
                height: 100vh;
                position: fixed;
            }

            .main {
                margin-left: 0;
                padding: 15px;
            }

            body.sidebar-collapsed .main {
                margin-left: 0;
            }

            .card-grid {
                grid-template-columns: 1fr;
            }

            .topbar {
                align-items: flex-start;
                flex-direction: column;
            }
        }

    </style>

    @stack('styles')

</head>

<body>

    <!-- TOMBOL TIGA GARIS -->
    <button
        type="button"
        class="sidebar-toggle"
        onclick="toggleSidebar()"
        title="Buka / Tutup Sidebar"
        aria-label="Buka atau tutup sidebar"
        aria-expanded="true"
    >
        ☰
    </button>

    <!-- SIDEBAR -->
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

            <a href="{{ route('admin.dashboard') }}"
               class="{{ request()->routeIs('admin.dashboard') ? 'active' : '' }}">
                <span class="menu-icon">🏠</span>
                Dashboard
            </a>

            <a href="{{ route('admin.surat-tugas') }}"
               class="{{ request()->routeIs('admin.surat-tugas') ? 'active' : '' }}">
                <span class="menu-icon">📄</span>
                Surat Perintah Tugas
            </a>

            <a href="{{ route('admin.jadwal-pegawai') }}"
               class="{{ request()->routeIs('admin.jadwal-pegawai') ? 'active' : '' }}">
                <span class="menu-icon">📅</span>
                Jadwal Pegawai
            </a>

            <a href="{{ route('admin.data-pegawai') }}"
               class="{{ request()->routeIs('admin.data-pegawai') ? 'active' : '' }}">
                <span class="menu-icon">👥</span>
                Data Pegawai
            </a>

            <a href="{{ route('admin.dokumen-digital') }}"
               class="{{ request()->routeIs('admin.dokumen-digital') ? 'active' : '' }}">
                <span class="menu-icon">📁</span>
                Dokumen Digital
            </a>

            <a href="{{ route('admin.monitoring') }}"
               class="{{ request()->routeIs('admin.monitoring') ? 'active' : '' }}">
                <span class="menu-icon">📊</span>
                Monitoring Kegiatan
            </a>

            <a href="{{ route('admin.data-wilayah') }}"
               class="{{ request()->routeIs('admin.data-wilayah') ? 'active' : '' }}">
                <span class="menu-icon">🏫</span>
                Data Desa dan Sekolah
            </a>

        </nav>

        <div class="menu-title">Pengaturan</div>

        <nav class="menu">

            <a href="{{ route('admin.manajemen-akun') }}"
               class="{{ request()->routeIs('admin.manajemen-akun') ? 'active' : '' }}">
                <span class="menu-icon">👤</span>
                Manajemen Akun
            </a>

        </nav>

    </aside>

    <!-- KONTEN UTAMA -->
    <main class="main">

        <header class="topbar">

            <div class="topbar-title">
                <h2>@yield('page-title', 'Dashboard')</h2>
                <p>Sistem Informasi SPJ Puskesmas Sukoharjo 2</p>
            </div>

            <div class="admin-dropdown">

                <button
                    type="button"
                    class="admin-button"
                    onclick="toggleAdminMenu()"
                >
                    👤 {{ Auth::user()->name }}
                    <span>▾</span>
                </button>

                <div class="admin-menu" id="adminMenu">

                    <form action="{{ route('logout') }}" method="POST">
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

        // BUKA DAN TUTUP SIDEBAR
        function toggleSidebar() {

            document.body.classList.toggle('sidebar-collapsed');

            const button = document.querySelector('.sidebar-toggle');

            const isOpen = !document.body.classList.contains('sidebar-collapsed');

            button.setAttribute('aria-expanded', isOpen);

        }

        // DROPDOWN ADMIN
        function toggleAdminMenu() {

            document.getElementById('adminMenu').classList.toggle('show');

        }

        // TUTUP DROPDOWN JIKA KLIK DI LUAR
        document.addEventListener('click', function(event) {

            const dropdown = document.querySelector('.admin-dropdown');
            const menu = document.getElementById('adminMenu');

            if (dropdown && !dropdown.contains(event.target)) {
                menu.classList.remove('show');
            }

        });

    </script>

</body>
</html>
