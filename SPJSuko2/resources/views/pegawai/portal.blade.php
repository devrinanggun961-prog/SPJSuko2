<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="robots" content="noindex,nofollow,noarchive">
    <title>{{ $halaman === 'dashboard' ? 'Dashboard Pegawai' : 'Jadwal dan Pelaksanaan' }} - SI-JOKO 2</title>
    <style>
        :root { --navy: #123b64; --blue: #1e5b91; --border: #dfe6ed; --sidebar-width: 260px; }
        * { box-sizing: border-box; }
        body { margin: 0; font-family: 'Segoe UI', Arial, sans-serif; background: #f3f5f8; color: #263238; }
        button, input { font: inherit; }
        a { color: inherit; }
        button, a, input { -webkit-tap-highlight-color: transparent; }
        button:focus-visible, a:focus-visible, input:focus-visible { outline: 2px solid #2563eb; outline-offset: 3px; }

        .sidebar {
            position: fixed; inset: 0 auto 0 0; width: var(--sidebar-width);
            background: var(--navy); color: #fff; z-index: 20;
            padding: 65px 15px 22px; overflow-y: auto; transition: transform .2s ease;
        }
        .sidebar-toggle {
            position: fixed; top: 15px; left: 15px; width: 32px; height: 32px;
            z-index: 25; border: 1px solid #fff; border-radius: 7px; background: var(--navy);
            color: #fff; display: grid; place-items: center; cursor: pointer; font-size: 18px;
        }
        .logos { display: flex; align-items: center; justify-content: center; gap: 18px; margin-bottom: 15px; }
        .logos img { width: 50px; height: 50px; object-fit: contain; }
        .brand { text-align: center; margin-bottom: 38px; }
        .brand h2 { font-size: 18px; margin: 0 0 6px; }
        .brand p { font-size: 14px; margin: 0; color: #d5e5f5; }
        .menu-label { color: #adc7df; font-size: 12px; font-weight: 700; letter-spacing: 1px; margin: 0 10px 12px; }
        .menu { display: grid; gap: 6px; }
        .menu a { display: flex; gap: 12px; align-items: center; padding: 14px 12px; border-radius: 8px; text-decoration: none; font-size: 14px; }
        .menu a:hover { background: #24547e; }
        .menu a.active { background: #fff; color: var(--navy); font-weight: 700; }
        .menu-icon { width: 22px; text-align: center; font-size: 17px; }
        .main { min-width: 0; margin-left: var(--sidebar-width); min-height: 100vh; padding: 30px; transition: margin-left .2s ease; }
        body.sidebar-collapsed .sidebar { transform: translateX(-100%); }
        body.sidebar-collapsed .main { margin-left: 0; }
        .topbar { display: flex; align-items: center; justify-content: space-between; gap: 12px; padding: 13px 22px; min-height: 65px; margin-bottom: 25px; border-radius: 12px; background: #fff; box-shadow: 0 2px 8px #152e4609; }
        .topbar h1 { margin: 0 0 4px; font-size: 21px; color: var(--navy); }
        .topbar p { margin: 0; color: #64748b; font-size: 12px; }
        .footer { text-align: center; color: #888; padding: 26px 0 10px; font-size: 12px; }

        .welcome-card, .calendar-card { background: #fff; border: 1px solid #e8edf2; border-radius: 12px; box-shadow: 0 3px 12px #00000008; }
        .welcome-card { padding: 28px; border-left: 5px solid #1769aa; background: linear-gradient(120deg, #fff, #edf5fc); }
        .welcome-card h2 { margin: 0 0 12px; color: var(--navy); font-size: 24px; }
        .welcome-card p { color: #526477; margin: 0 0 20px; line-height: 1.7; font-size: 14px; max-width: 700px; }
        .action { display: inline-flex; align-items: center; justify-content: center; background: var(--blue); color: #fff; height: 38px; padding: 0 14px; font-size: 13px; font-weight: 600; cursor: pointer; text-decoration: none; border: 0; border-radius: 7px; white-space: nowrap; }
        .action:hover { background: #164570; }
        .calendar-card { padding: 18px; min-width: 0; }
        .toolbar { display: flex; align-items: center; flex-wrap: wrap; gap: 10px; margin-bottom: 13px; }
        .toolbar h2 { color: var(--navy); font-size: 21px; white-space: nowrap; margin: 0; }
        .search { flex: 1 1 160px; min-width: 140px; max-width: 230px; }
        .search input, .month-picker input { min-width: 0; height: 38px; border: 1px solid var(--border); border-radius: 7px; padding: 8px 10px; color: var(--navy); font-size: 13px; background: #fff; }
        .search input { width: 100%; }
        .month-picker { display: flex; align-items: center; justify-content: flex-end; flex-wrap: wrap; gap: 8px; margin-left: auto; max-width: 100%; }
        .month-picker input { width: 150px; }
        .legend { display: flex; align-items: center; flex-wrap: wrap; gap: 10px 18px; margin: 0 0 10px; color: #596779; font-size: 12px; }
        .legend span { display: inline-flex; align-items: center; gap: 6px; }
        .swatch { width: 15px; height: 15px; border-radius: 4px; display: inline-block; border: 1px solid #d1d5db; }
        .swatch.red { background: #ef4444; border-color: #ef4444; }
        .swatch.green { background: #22c55e; border-color: #22c55e; }
        .calendar-hint { margin: 0 0 10px; font-size: 12px; color: #64748b; }
        .table-scroll { width: 100%; overflow: auto; position: relative; border: 1px solid var(--border); border-radius: 9px; }
        .calendar-table { border-collapse: separate; border-spacing: 0; table-layout: fixed; width: max-content; min-width: 100%; font-size: 11px; --name-width: 170px; }
        .calendar-table th, .calendar-table td { border-right: 1px solid #e0e6ed; border-bottom: 1px solid #e0e6ed; padding: 4px 2px; text-align: center; }
        .calendar-table thead th { background: #eaf0f6; color: var(--navy); font-weight: 700; }
        .calendar-table .col-no { width: 40px; min-width: 40px; position: sticky; left: 0; z-index: 2; background: #fff; }
        .calendar-table .col-nama { width: var(--name-width); min-width: var(--name-width); max-width: var(--name-width); position: sticky; left: 40px; z-index: 2; background: #f5f8fb; color: var(--navy); overflow-wrap: anywhere; }
        .calendar-table tbody .col-nama { text-align: left; padding: 8px; line-height: 1.5; }
        .calendar-table thead .col-no, .calendar-table thead .col-nama { background: #eaf0f6; z-index: 3; }
        .calendar-table .hari { width: 80px; min-width: 80px; max-width: 80px; }
        .calendar-table .kolom-shift, .calendar-table .jadwal-cell { width: 40px; min-width: 40px; max-width: 40px; }
        .calendar-table .jadwal-cell { height: 35px; padding: 0; background: #fff; vertical-align: middle; }
        .calendar-table .tanggal-merah { background: #dc2626; color: #fff; }
        .calendar-table .hari-libur { background: #ef4444; color: #fff; }
        .calendar-table .ada-dinas { background: #22c55e; }
        .nama-libur { display: block; font-size: 9px; font-weight: 400; line-height: 1.3; overflow-wrap: anywhere; margin-top: 2px; }
        .lihat-sel { display: block; width: 100%; min-height: 34px; border: 0; background: #22c55e; color: #fff; font-size: 17px; font-weight: 700; cursor: pointer; }
        .lihat-sel:hover { background: #16a34a; }
        .lihat-sel:focus-visible { outline-offset: -3px; }
        .calendar-table .empty-message { text-align: center; color: #64748b; padding: 24px 12px; }
        .hasil-cari { margin: 10px 0 0; font-size: 12px; color: #64748b; }

        .detail-dialog { width: min(560px, calc(100vw - 28px)); padding: 0; border: none; border-radius: 12px; background: #fff; color: #263238; box-shadow: 0 16px 45px #0f172a3d; max-height: 85vh; overflow: auto; }
        .detail-dialog::backdrop { background: #0f172a99; }
        .detail-header { background: var(--navy); color: #fff; display: flex; align-items: center; justify-content: space-between; padding: 16px 20px; }
        .detail-header h2 { font-size: 17px; margin: 0; }
        .detail-close { padding: 0 5px; border: 0; background: transparent; color: #fff; font-size: 25px; cursor: pointer; }
        .detail-body { padding: 18px 20px; }
        #namaPegawaiDetail { margin: 0 0 14px; color: var(--navy); font-weight: 700; }
        .detail-item { border: 1px solid var(--border); border-radius: 8px; padding: 12px; margin-top: 10px; }
        .detail-item h3 { font-size: 14px; color: var(--navy); margin: 0 0 10px; overflow-wrap: anywhere; }
        .detail-item dl { margin: 0; display: grid; grid-template-columns: 105px minmax(0, 1fr); gap: 8px; font-size: 13px; }
        .detail-item dt { color: #64748b; }
        .detail-item dd { margin: 0; overflow-wrap: anywhere; }
        .detail-footer { border-top: 1px solid #e5e7eb; padding: 14px 20px; text-align: right; }
        .detail-footer .action { background: #64748b; }
        .sidebar-backdrop { display: none; }

        @media (max-width: 900px) { .main { padding: 20px; } }
        @media (max-width: 650px) {
            .main { margin-left: 0; padding: 60px 12px 12px; }
            .sidebar { z-index: 22; }
            .sidebar-backdrop { position: fixed; inset: 0; background: #0f172a66; z-index: 21; display: block; }
            body.sidebar-collapsed .sidebar-backdrop { display: none; }
            .topbar { padding: 12px 15px; align-items: flex-start; flex-wrap: wrap; }
            .topbar h1 { font-size: 19px; }
            .calendar-card { padding: 12px; }
            .welcome-card { padding: 20px; }
            .welcome-card h2 { font-size: 20px; }
            .toolbar h2 { width: 100%; }
            .search { flex-basis: 100%; max-width: none; }
            .month-picker { margin-left: 0; justify-content: flex-start; }
            .calendar-table { --name-width: 140px; }
        }
    </style>
</head>
<body>
    <button type="button" id="sidebarToggle" class="sidebar-toggle" aria-label="Buka atau tutup menu" aria-controls="sidebar" aria-expanded="true">☰</button>
    <div class="sidebar-backdrop" id="sidebarBackdrop" aria-hidden="true"></div>
    <aside class="sidebar" id="sidebar">
        <div class="logos">
            <img src="{{ asset('images/wonosobo.png') }}" alt="Logo Kabupaten Wonosobo">
            <img src="{{ asset('images/pkm.png') }}" alt="Logo Puskesmas">
        </div>
        <div class="brand">
            <h2>SI-JOKO 2</h2>
            <p>Puskesmas Sukoharjo 2</p>
        </div>
        <div class="menu-label">MENU UTAMA</div>
        <nav class="menu" aria-label="Menu pegawai">
            <a href="{{ route('pegawai.dashboard') }}" class="{{ $halaman === 'dashboard' ? 'active' : '' }}" @if($halaman === 'dashboard') aria-current="page" @endif>
                <span class="menu-icon" aria-hidden="true">🏠</span> Dashboard
            </a>
            <a href="{{ route('pegawai.jadwal-pegawai') }}" class="{{ $halaman === 'jadwal' ? 'active' : '' }}" @if($halaman === 'jadwal') aria-current="page" @endif>
                <span class="menu-icon" aria-hidden="true">📅</span> Jadwal dan Pelaksanaan
            </a>
        </nav>
    </aside>

    <main class="main">
        <header class="topbar">
            <div>
                <h1>{{ $halaman === 'dashboard' ? 'Dashboard' : 'Jadwal dan Pelaksanaan' }}</h1>
                <p>Sistem Informasi Pertanggungjawaban Keuangan Puskesmas Sukoharjo 2</p>
            </div>
        </header>

        @if($halaman === 'dashboard')
            <section class="welcome-card">
                <h2>Selamat Datang, Pegawai Puskesmas Sukoharjo 2!</h2>
                <p>Melalui SI-JOKO 2, seluruh pegawai dapat melihat jadwal kegiatan dan pelaksanaan, mencari nama pegawai, serta melihat rincian kegiatan tanpa perlu login.</p>
                <a class="action" href="{{ route('pegawai.jadwal-pegawai') }}">Lihat Jadwal dan Pelaksanaan →</a>
            </section>
        @else
            @php
                $namaBulan = [
                    1 => 'Januari', 2 => 'Februari', 3 => 'Maret',
                    4 => 'April', 5 => 'Mei', 6 => 'Juni',
                    7 => 'Juli', 8 => 'Agustus', 9 => 'September',
                    10 => 'Oktober', 11 => 'November', 12 => 'Desember',
                ];
                $namaHari = ['Minggu', 'Senin', 'Selasa', 'Rabu', 'Kamis', 'Jumat', 'Sabtu'];
                // Daftar mengikuti kalender admin yang sudah tersedia di proyek.
                $tanggalMerah = [
                    '2026-01-01' => 'Tahun Baru Masehi',
                    '2026-01-16' => 'Isra Mikraj Nabi Muhammad SAW',
                    '2026-02-16' => 'Cuti Bersama Tahun Baru Imlek',
                    '2026-02-17' => 'Tahun Baru Imlek',
                    '2026-03-18' => 'Cuti Bersama Hari Suci Nyepi',
                    '2026-03-19' => 'Hari Suci Nyepi',
                    '2026-03-20' => 'Cuti Bersama Idulfitri',
                    '2026-03-21' => 'Hari Raya Idulfitri',
                    '2026-03-22' => 'Hari Raya Idulfitri',
                    '2026-03-23' => 'Cuti Bersama Idulfitri',
                    '2026-03-24' => 'Cuti Bersama Idulfitri',
                    '2026-04-03' => 'Wafat Yesus Kristus',
                    '2026-04-05' => 'Paskah',
                    '2026-05-01' => 'Hari Buruh Internasional',
                    '2026-05-14' => 'Kenaikan Yesus Kristus',
                    '2026-05-15' => 'Cuti Bersama Kenaikan Yesus Kristus',
                    '2026-05-27' => 'Hari Raya Iduladha',
                    '2026-05-28' => 'Cuti Bersama Iduladha',
                    '2026-05-31' => 'Hari Raya Waisak',
                    '2026-06-01' => 'Hari Lahir Pancasila',
                    '2026-06-16' => 'Tahun Baru Islam',
                    '2026-08-17' => 'Hari Kemerdekaan RI',
                    '2026-08-25' => 'Maulid Nabi Muhammad SAW',
                    '2026-12-24' => 'Cuti Bersama Natal',
                    '2026-12-25' => 'Hari Raya Natal',
                ];

                $hariList = [];
                for ($hari = 1; $hari <= $jumlahHari; $hari++) {
                    $tanggalObj = $awalBulan->copy()->day($hari);
                    $key = $tanggalObj->format('Y-m-d');
                    $namaLibur = $tanggalMerah[$key] ?? ($tanggalObj->dayOfWeek === 0 ? 'Minggu' : null);
                    $hariList[] = [
                        'hari' => $hari,
                        'key' => $key,
                        'namaHari' => $namaHari[$tanggalObj->dayOfWeek],
                        'libur' => $namaLibur,
                    ];
                }
            @endphp

            <section class="calendar-card">
                <div class="toolbar">
                    <h2>{{ $namaBulan[$awalBulan->month] }} {{ $awalBulan->year }}</h2>
                    <div class="search">
                        <input type="search" id="cariNamaJadwal" placeholder="⌕ Cari nama pegawai..." aria-label="Cari nama pegawai" autocomplete="off">
                    </div>
                    <form class="month-picker" method="GET" action="{{ route('pegawai.jadwal-pegawai') }}">
                        <input type="month" name="bulan" value="{{ $bulan }}" aria-label="Pilih bulan dan tahun" required>
                        <button class="action" type="submit">Tampilkan</button>
                        <a class="action" href="{{ route('pegawai.jadwal-pegawai') }}">Bulan ini</a>
                    </form>
                </div>

                <div class="legend">
                    <span><i class="swatch red"></i> Hari Minggu / libur / cuti bersama</span>
                    <span><i class="swatch"></i> Tidak ada dinas luar</span>
                    <span><i class="swatch green"></i> Ada jadwal kegiatan</span>
                </div>
                <p class="calendar-hint">Klik kotak hijau untuk melihat rincian jadwal. Geser tabel ke kanan untuk melihat tanggal berikutnya.</p>

                <div class="table-scroll" tabindex="0" aria-label="Kalender jadwal seluruh pegawai">
                    <table class="calendar-table">
                        <thead>
                            <tr>
                                <th class="col-no" rowspan="3" scope="col">No.</th>
                                <th class="col-nama" rowspan="3" scope="col">Nama Pegawai</th>
                                @foreach($hariList as $hari)
                                    <th colspan="2" class="hari {{ $hari['libur'] ? 'tanggal-merah' : '' }}" scope="colgroup">{{ $hari['namaHari'] }}</th>
                                @endforeach
                            </tr>
                            <tr>
                                @foreach($hariList as $hari)
                                    <th colspan="2" class="hari {{ $hari['libur'] ? 'tanggal-merah' : '' }}" scope="colgroup">
                                        {{ $hari['hari'] }}
                                        @if($hari['libur'])
                                            <span class="nama-libur">{{ $hari['libur'] }}</span>
                                        @endif
                                    </th>
                                @endforeach
                            </tr>
                            <tr>
                                @foreach($hariList as $hari)
                                    @foreach(['Pagi', 'Siang'] as $shift)
                                        <th class="kolom-shift {{ $hari['libur'] ? 'hari-libur' : '' }}" scope="col">{{ $shift }}</th>
                                    @endforeach
                                @endforeach
                            </tr>
                        </thead>
                        <tbody id="barisJadwal">
                            @forelse($pegawaiList as $pegawai)
                                <tr class="baris-pegawai">
                                    <td class="col-no nomor-pegawai">{{ $loop->iteration }}</td>
                                    <th class="col-nama nama-pegawai" scope="row">{{ $pegawai->nama }}</th>
                                    @foreach($hariList as $hari)
                                        @foreach(['Pagi', 'Siang'] as $shift)
                                            @php
                                                $detail = $jadwalPerSel[$pegawai->id][$hari['key']][$shift] ?? [];
                                                $kelas = count($detail) > 0 ? 'ada-dinas' : ($hari['libur'] ? 'hari-libur' : '');
                                            @endphp
                                            <td class="jadwal-cell {{ $kelas }}">
                                                @if(count($detail) > 0)
                                                    <button type="button" class="lihat-sel"
                                                        data-pegawai="{{ $pegawai->nama }}"
                                                        data-detail="{{ json_encode($detail, JSON_HEX_TAG | JSON_HEX_AMP | JSON_HEX_APOS | JSON_HEX_QUOT | JSON_INVALID_UTF8_SUBSTITUTE) }}"
                                                        aria-label="Lihat jadwal {{ $pegawai->nama }}, {{ $hari['key'] }}, {{ $shift }}"
                                                        title="Lihat rincian jadwal">
                                                        <span aria-hidden="true">•</span>
                                                    </button>
                                                @else
                                                    <span aria-hidden="true"></span>
                                                @endif
                                            </td>
                                        @endforeach
                                    @endforeach
                                </tr>
                            @empty
                                <tr><td class="empty-message" colspan="{{ 2 + ($jumlahHari * 2) }}">Belum ada data pegawai.</td></tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
                <p class="hasil-cari" id="hasilCari" aria-live="polite">Menampilkan {{ $pegawaiList->count() }} pegawai.</p>
            </section>

            <dialog id="detailJadwal" class="detail-dialog" aria-labelledby="judulDetail">
                <header class="detail-header">
                    <h2 id="judulDetail">Detail Jadwal Kegiatan</h2>
                    <button type="button" class="detail-close" data-close-detail aria-label="Tutup rincian">&times;</button>
                </header>
                <div class="detail-body">
                    <p id="namaPegawaiDetail"></p>
                    <div id="isiDetail"></div>
                </div>
                <footer class="detail-footer">
                    <button type="button" class="action" data-close-detail>Tutup</button>
                </footer>
            </dialog>
        @endif

        <footer class="footer">© {{ now('Asia/Jakarta')->year }} SI-JOKO 2 · Puskesmas Sukoharjo 2</footer>
    </main>

    <script>
        (function () {
            const tombol = document.getElementById('sidebarToggle');
            const backdrop = document.getElementById('sidebarBackdrop');
            const kecil = window.matchMedia('(max-width:650px)');
            function aturSidebar(tutup) {
                document.body.classList.toggle('sidebar-collapsed', tutup);
                tombol.setAttribute('aria-expanded', String(!tutup));
            }
            aturSidebar(kecil.matches);
            tombol.addEventListener('click', () => aturSidebar(!document.body.classList.contains('sidebar-collapsed')));
            backdrop.addEventListener('click', () => aturSidebar(true));
            kecil.addEventListener('change', e => aturSidebar(e.matches));
        })();
    </script>

    @if($halaman === 'jadwal')
        <script>
            document.addEventListener('DOMContentLoaded', function () {
                const pencarian = document.getElementById('cariNamaJadwal');
                const rows = Array.from(document.querySelectorAll('.baris-pegawai'));
                const hasil = document.getElementById('hasilCari');
                pencarian.addEventListener('input', function () {
                    const kata = pencarian.value.toLocaleLowerCase('id').trim();
                    let jumlah = 0;
                    rows.forEach(function (baris) {
                        const nama = baris.querySelector('.nama-pegawai').textContent.toLocaleLowerCase('id').trim();
                        const cocok = nama.includes(kata);
                        baris.hidden = !cocok;
                        if (cocok) baris.querySelector('.nomor-pegawai').textContent = ++jumlah;
                    });
                    hasil.textContent = jumlah === 0
                        ? (kata ? 'Tidak ditemukan pegawai yang sesuai.' : 'Belum ada data pegawai.')
                        : 'Menampilkan ' + jumlah + ' pegawai.';
                });

                const dialog = document.getElementById('detailJadwal');
                const isi = document.getElementById('isiDetail');
                const nama = document.getElementById('namaPegawaiDetail');

                document.getElementById('barisJadwal').addEventListener('click', function (e) {
                    const tombol = e.target.closest('.lihat-sel');
                    if (!tombol) return;
                    let detail;
                    try { detail = JSON.parse(tombol.dataset.detail); }
                    catch (error) { return; }
                    nama.textContent = tombol.dataset.pegawai;
                    isi.replaceChildren();
                    detail.forEach(function (item) {
                        const card = document.createElement('section');
                        card.className = 'detail-item';
                        const title = document.createElement('h3');
                        title.textContent = item.nama;
                        const dl = document.createElement('dl');
                        [['Tanggal', item.tanggal], ['Waktu', item.jam], ['Shift', item.shift], ['Lokasi', item.lokasi]].forEach(function (field) {
                            const dt = document.createElement('dt');
                            const dd = document.createElement('dd');
                            dt.textContent = field[0];
                            dd.textContent = field[1] || '-';
                            dl.append(dt, dd);
                        });
                        card.append(title, dl);
                        isi.append(card);
                    });
                    dialog.showModal();
                });
                document.querySelectorAll('[data-close-detail]').forEach(function (button) {
                    button.addEventListener('click', () => dialog.close());
                });
                dialog.addEventListener('click', function (e) {
                    if (e.target === dialog) {
                        const r = dialog.getBoundingClientRect();
                        if (e.clientX < r.left || e.clientX > r.right || e.clientY < r.top || e.clientY > r.bottom) dialog.close();
                    }
                });

                // Kalender berpindah otomatis ke bulan baru WIB saat sedang menampilkan bulan berjalan.
                const bulanTampil = @json($bulan);
                const bulanSaatRender = @json($bulanBerjalan);
                if (bulanTampil !== bulanSaatRender) return;
                const urlBulanIni = new URL(window.location.href);
                urlBulanIni.searchParams.delete('bulan');
                if (urlBulanIni.href !== window.location.href) window.history.replaceState(window.history.state, '', urlBulanIni.href);
                const format = new Intl.DateTimeFormat('en-CA', {timeZone: 'Asia/Jakarta', year: 'numeric', month: '2-digit'});
                function periksaBulan() {
                    if (document.hidden || dialog.open) return;
                    const bagian = format.formatToParts(new Date());
                    const tahun = bagian.find(item => item.type === 'year').value;
                    const bulan = bagian.find(item => item.type === 'month').value;
                    const input = document.querySelector('input[name="bulan"]');
                    if (tahun + '-' + bulan !== bulanTampil && document.activeElement !== input && input.value === bulanTampil) {
                        window.location.replace(urlBulanIni.href);
                    }
                }
                periksaBulan();
                window.setInterval(periksaBulan, 15000);
                document.addEventListener('visibilitychange', periksaBulan);
                window.addEventListener('pageshow', periksaBulan);
            });
        </script>
    @endif
</body>
</html>
