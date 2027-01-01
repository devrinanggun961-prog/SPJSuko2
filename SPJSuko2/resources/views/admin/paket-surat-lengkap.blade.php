<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>{{ $namaDokumen }} - {{ $kegiatan->nama_kegiatan }}</title>
    <style>
        /* Ukuran dan margin mengikuti template Word (A4). */
        @page {
            size: A4 portrait;
            margin: 30pt 36pt 26pt 36pt;
        }

        html, body {
            margin: 0;
            padding: 0;
            color: #000;
            background: #fff;
            font-family: Helvetica, Arial, sans-serif;
            font-size: 11.5pt;
            line-height: 14.2pt;
        }

        .paper {
            display: block;
            width: auto;
            margin: 0;
            padding: 0;
            background: #fff;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            table-layout: fixed;
        }

        td {
            padding: 0;
            vertical-align: top;
        }

        /* Kop: logo dan ukuran huruf dari dokumen Word. */
        .header { page-break-inside: avoid; }

        .logo {
            width: 76pt;
            vertical-align: middle;
        }

        .logo img {
            display: block;
            width: 61.4pt;
            height: 70.7pt;
            margin-left: 8.2pt;
        }

        .headtext {
            text-align: center;
            line-height: 15pt;
        }

        .kab, .dinas {
            font-size: 11.5pt;
            font-weight: bold;
        }

        .upt {
            font-size: 15pt;
            line-height: 19pt;
            font-weight: bold;
        }

        .alamat, .email {
            font-size: 11.5pt;
            font-weight: normal;
        }

        .rule {
            border-top: 3pt solid #000;
            margin-top: 3pt;
            margin-bottom: 14pt;
        }

        .title {
            font-size: 11.5pt;
            line-height: 14.2pt;
            text-align: center;
            font-weight: bold;
            text-decoration: underline;
            margin: 0;
        }

        /* Pada Word, awalan Nomor berada di kiri bawah judul. */
        .number {
            text-align: center;
            margin: 0 0 13pt 0;
            line-height: 13.5pt;
            overflow-wrap: break-word;
        }

        /* Posisi kolom Dasar, Kepada, dan Untuk sama (satuan pt). */
        .letter-table td {
            padding-left: 2pt;
            padding-right: 2pt;
            line-height: 13.5pt;
            overflow-wrap: break-word;
        }

        .letter-table .label { width: 39pt; }
        .letter-table .colon { width: 10pt; }
        .letter-table .list-no { width: 15pt; }
        .letter-table .field { width: 112.7pt; }
        .letter-table .field-colon { width: 10pt; }
        .letter-table .label, .letter-table .field { white-space: nowrap; }

        .basis td {
            padding-bottom: 3pt;
        }

        .basis tr:last-child td {
            padding-bottom: 0;
        }

        .basis .content {
            text-align: left;
            padding-right: 10pt;
        }

        .basis .justify { text-align: justify; padding-right: 12pt; }

        .command {
            text-align: center;
            font-weight: bold;
            margin: 12pt 0 11pt;
            line-height: 14.2pt;
        }

        /* Satu tabel untuk satu pegawai supaya identitas tidak terpecah. */
        .recipient tr {
            page-break-inside: avoid;
        }

        .recipient td {
            line-height: 13.4pt;
        }

        .recipient-next td {
            padding-top: 5pt;
        }

        /* Untuk, nomor 1, dan kalimat dimulai pada baris dan ukuran font yang sama. */
        .purpose {
            margin-top: 11pt;
        }

        .purpose td {
            font-size: 11.5pt;
            line-height: 14pt;
            padding-bottom: 1pt;
        }

        .purpose .first-purpose td {
            padding-bottom: 2pt;
        }

        .purpose .content {
            padding-right: 10pt;
        }

        /* Ruang tanda tangan tetap mengikuti aliran isi, bukan posisi absolut. */
        .signature {
            margin: 14pt 0 0 245pt;
            page-break-inside: avoid;
            line-height: 14.2pt;
        }

        .sign-name {
            margin-top: 31pt;
            text-decoration: underline;
        }

        /* Tampilan layar; media cetak dan DomPDF mengatur ulang margin di bawah. */
        @media screen {
            body {
                padding: 18px;
                background: #e9edf2;
            }

            .paper {
                box-sizing: border-box;
                width: 210mm;
                min-height: 297mm;
                padding: 30pt 36pt 26pt 36pt;
                margin: 0 auto;
                box-shadow: 0 2px 12px rgba(0, 0, 0, .10);
            }

            .toolbar, .success {
                box-sizing: border-box;
                width: 210mm;
                margin: 0 auto 14px;
                font-size: 12px;
                line-height: 1.4;
            }

            .toolbar {
                display: flex;
                justify-content: flex-end;
                gap: 9px;
            }

            .toolbar a, .toolbar button {
                border: 0;
                border-radius: 5px;
                padding: 10px 15px;
                background: #174b78;
                color: #fff;
                text-decoration: none;
                font: inherit;
                cursor: pointer;
            }

            .toolbar .back { background: #64748b; }

            .success {
                padding: 10px 13px;
                border-radius: 5px;
                background: #dcfce7;
                color: #166534;
            }
        }

        /* Satu file kompatibel dengan cetak browser dan DomPDF lama maupun baru. */
        @media print, dompdf {
            html, body {
                margin: 0 !important;
                padding: 0 !important;
                background: #fff !important;
            }
            .paper {
                width: auto !important;
                min-height: 0 !important;
                margin: 0 !important;
                padding: 0 !important;
                box-shadow: none !important;
            }
            .toolbar, .success { display: none !important; }
        }
                    .sp-title { font-size: 11.5pt; line-height: 14pt; text-align: center; text-decoration: underline; margin: 4pt 0 4pt; font-weight: normal; }
        .spd-front, .spd-back { font-size: 10.5pt; line-height: 12.7pt; }
        .spd-front .headtext { font-size: 11pt; }
        .spd-front .alamat, .spd-front .email { font-size: 10pt; }
        .spd-front .header .logo img { width: 56pt; height: 64.5pt; }
        .spd-front .headtext { line-height: 14pt; }
        .spd-front .rule { margin-bottom: 4pt; }
        .sp-meta { width: 56%; margin-left: 44%; line-height: 12pt; border-spacing: 0; }
        .sp-meta td { padding: 0 1pt; }
        .sp-meta .meta-label { width: 83pt; white-space: nowrap; }
        .sp-meta .meta-colon { width: 9pt; }
        .sp-table { table-layout: fixed; width: 100%; border-collapse: collapse; border-spacing: 0; }
        .sp-table td { border: .75pt solid #000; padding: 1pt 2pt; vertical-align: top; overflow-wrap: break-word; font-size: 10.5pt; line-height: 11.8pt; }
        .sp-table .col-n { width: 5%; text-align: center; white-space: nowrap; padding-left: 0; padding-right: 0; }
        .sp-table .col-label { width: 36%; }
        .sp-table .col-colon { width: 2.5%; text-align: center; padding-left: 0; padding-right: 0; }
        .sp-table .merge-top { border-bottom: 0; }
        .sp-table .merge-mid { border-top: 0; border-bottom: 0; }
        .sp-table .merge-bottom { border-top: 0; }
        .sp-table .spd-person { padding: 0 0 0 10pt; text-indent: -10pt; line-height: 11.8pt; }
        .sp-table .nip { white-space: nowrap; }
        .sp-table .sub { padding-left: 8pt; }
        .sp-table .pair { width: 100%; table-layout: fixed; border-collapse: collapse; }
        .sp-table .pair td { border: 0; padding: 0; vertical-align: top; }
        .sp-table .pair .marker { width: 13pt; }
        .sp-table .pair .person { white-space: normal; }
        .sp-table .pair .nip { white-space: nowrap; }
        .sp-table .pair tr + tr td { padding-top: 1.5pt; }
        .sp-row { page-break-inside: avoid; }
        .sp-signature { margin: 4pt 0 0 45%; text-align: left; page-break-inside: avoid; }
        .sp-signature .kepala-sign { margin-top: 5pt; }
        .spd-front .kepala-name { margin-top: 23pt; }
        .kepala-sign { text-align: center; line-height: 13pt; }
        .kepala-name { margin-top: 32pt; }
        .sp-note { font-size: 10pt; line-height: 12pt; margin: 2pt 0 0; }

        /* Halaman belakang SPPD: formulir pengesahan, bagian aktual tetap kosong. */
        .sp-back-table { border-collapse: collapse; table-layout: fixed; width: 100%; }
        .sp-back-table td { border: .75pt solid #000; padding: 3pt 5pt; vertical-align: top; }
        .sp-back-table .back-left, .sp-back-table .back-right { width: 50%; }
        .sp-back-table .back-top > td { height: 128pt; }
        .sp-back-table .back-middle > td { height: 111pt; }
        .sp-back-table .back-bottom > td { height: 106pt; }
        .back-field { table-layout: fixed; width: 100%; border-collapse: collapse; }
        .sp-back-table .back-field td { border: 0; padding: 0; height: auto; }
        .back-field .back-label { width: 103pt; }
        .back-field .back-colon { width: 8pt; }
        .back-blank { border-bottom: .5pt dotted #777; min-height: 11pt; }
        .sp-back-table .kepala-name { margin-top: 27pt; }
        .sp-back-catatan { margin-top: 0; }
        .sp-back-catatan tr:first-child td { border-top: 0; }
        .back-ppk { margin: 10pt 0 0 51%; text-align: center; page-break-inside: avoid; }
        .back-ppk .kepala-name { margin-top: 34pt; }

        .report-paper .rule { margin-bottom: 14pt; }
        .report-title { text-align: center; font-size: 11.5pt; text-decoration: underline; margin: 0 0 15pt; }
        .report-intro { margin: 0 0 6pt; line-height: 14.4pt; }
        .report-table { width: 100%; table-layout: fixed; margin-top: 3pt; }
        .report-table td { padding: 1.2pt 0; vertical-align: top; overflow-wrap: break-word; }
        .report-table .rep-num { width: 16pt; }
        .report-table .rep-label { width: 170pt; }
        .report-table .rep-colon { width: 9pt; }
        .report-purpose { min-height: 38pt; }
        .report-result { min-height: 125pt; overflow-wrap: break-word; }
        .report-sign { margin-top: 15pt; page-break-inside: avoid; }
        .report-sign td { text-align: center; width: 50%; padding: 0 5pt; }
        .report-sign .kepala-name { margin-top: 42pt; }
        .report-sign .pelaksana-name { margin-top: 42pt; }
        .report-sign .pelaksana-name div { margin-bottom: 2pt; }
        @media screen { .paper + .paper { margin-top: 18px; } }
        @media print, dompdf {
            .new-page { page-break-before: always; break-before: page; }
        }
    </style>
</head>
<body>
@php
    // Logo asli pada template Word, disematkan agar tidak perlu menyalin file gambar.
    $logoBase64 = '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';

@endphp

@unless($isPdf ?? false)
    @if(session('success'))
        <div class="success">{{ session('success') }}</div>
    @endif

    <div class="toolbar">
        <a class="back"
           href="{{ route('admin.jadwal-pegawai', ['bulan' => \Carbon\Carbon::parse($kegiatan->tanggal)->format('Y-m')]) }}">
            Kembali ke Jadwal
        </a>
        @if($jenis === 'semua')
            <a href="{{ route('admin.paket-surat.pdf', [$kegiatan->id, 'surat_tugas']) }}">Unduh Surat Tugas</a>
            <a href="{{ route('admin.paket-surat.pdf', [$kegiatan->id, 'sppd']) }}">Unduh SPPD</a>
            <a href="{{ route('admin.paket-surat.pdf', [$kegiatan->id, 'laporan']) }}">Unduh Hasil</a>
            <a href="{{ route('admin.paket-surat.pdf', [$kegiatan->id, 'semua']) }}">Unduh Semua (1 PDF)</a>
        @else
            <a href="{{ route('admin.paket-surat.index', $kegiatan->id) }}">Lihat Semua Surat</a>
            <a href="{{ route('admin.paket-surat.pdf', [$kegiatan->id, $jenis]) }}">Unduh PDF</a>
        @endif
        <button type="button" onclick="window.print()">{{ $jenis === 'semua' ? 'Cetak Semua Surat' : 'Cetak Surat' }}</button>
    </div>
@endunless

@if(in_array($jenis, ['surat_tugas', 'semua'], true))
    @foreach($kelompokPegawai as $kelompok)
    @php
        $petugas = $kelompok->values();
        $offsetPegawai = $loop->index * 3;
        $halamanLanjutan = !$loop->first;
    @endphp
    <div class="paper st-paper {{ $halamanLanjutan ? 'new-page' : '' }}">
    {{-- KOP SURAT --}}
    <table class="header">
        <tr>
            <td class="logo">
                <img src="data:image/jpeg;base64,{{ $logoBase64 }}"
                     alt="Logo Kabupaten Wonosobo">
            </td>
            <td class="headtext">
                <div class="kab">PEMERINTAH KABUPATEN WONOSOBO</div>
                <div class="dinas">DINAS KESEHATAN</div>
                <div class="upt">UPTD PUSKESMAS SUKOHARJO 2</div>
                <div class="alamat">Desa Tlogo Kecamatan Sukoharjo Kabupaten.Wonosobo Jawa Tengah 56363</div>
                <div class="email">Pos-el puskesmassukoharjo2@gmail.com</div>
            </td>
        </tr>
    </table>
    <div class="rule"></div>

    <h3 class="title">SURAT TUGAS</h3>
    <div class="number">Nomor : {{ $nomorSurat }}</div>

    {{-- DASAR --}}
    <table class="letter-table basis">
        @foreach($dasarSurat as $huruf => $dasar)
            <tr>
                <td class="label">{{ $loop->first ? 'Dasar' : '' }}</td>
                <td class="colon">{{ $loop->first ? ':' : '' }}</td>
                <td class="list-no">{{ $huruf }}.</td>
                <td class="content">{!! nl2br(e($dasar)) !!}</td>
            </tr>
        @endforeach
    </table>

    <div class="command">M E M E R I N T A H K A N:</div>

    {{-- KEPADA: jumlah pegawai dinamis. --}}
    <table class="letter-table recipient">
    @forelse($petugas as $i => $pegawai)
            <tr class="{{ $loop->first ? '' : 'recipient-next' }}">
                <td class="label">{{ $loop->first ? 'Kepada' : '' }}</td>
                <td class="colon">{{ $loop->first ? ':' : '' }}</td>
                <td class="list-no">{{ $offsetPegawai + $loop->iteration }}.</td>
                <td class="field">Nama</td>
                <td class="field-colon">:</td>
                <td class="value">{{ $pegawai->nama }}</td>
            </tr>
            <tr>
                <td></td><td></td><td></td>
                <td>NIP</td><td>:</td>
                <td>{{ $pegawai->nip ?: '-' }}</td>
            </tr>
            <tr>
                <td></td><td></td><td></td>
                <td>Pangkat / gol</td><td>:</td>
                <td>{{ $pegawai->pangkat_gol ?: ($pegawai->pangkat_golongan ?? '-') }}</td>
            </tr>
            <tr>
                <td></td><td></td><td></td>
                <td>Jabatan</td><td>:</td>
                <td>{{ $pegawai->jabatan ?: '-' }}</td>
            </tr>
    @empty
            <tr>
                <td class="label">Kepada</td>
                <td class="colon">:</td>
                <td colspan="4">Belum ada pegawai yang ditugaskan.</td>
            </tr>
    @endforelse
    </table>

    {{-- UNTUK --}}
    <table class="letter-table purpose">
        <tr class="first-purpose">
            <td class="label">Untuk</td>
            <td class="colon">:</td>
            <td class="list-no">1.</td>
            <td class="content">{{ $maksudPerjalanan }}</td>
        </tr>
        <tr>
            <td></td><td></td>
            <td>2.</td>
            <td class="content">Menyampaikan hasilnya kepada pejabat yang bersangkutan.</td>
        </tr>
        <tr>
            <td></td><td></td>
            <td>3.</td>
            <td class="content">Perintah ini dilaksanakan dengan penuh tanggung jawab.</td>
        </tr>
    </table>

    {{-- Tanggal penerbitan dipisahkan dari tanggal pelaksanaan. --}}
    <div class="signature">
        <div>Wonosobo, {{ $tanggalSurat }}</div>
        <div>KEPALA UPTD PUSKESMAS SUKOHARJO 2</div>
        <div class="sign-name">dr. PURNOMO TEJOYUWONO</div>
        <div>Penata</div>
        <div>NIP. 19900820 201902 1 001</div>
    </div>
</div>
@endforeach
@endif

@if(in_array($jenis, ['sppd', 'semua'], true))
    @foreach($kelompokPegawai as $kelompok)
    @php
        $petugas = $kelompok->values();
        $kelompokKe = $loop->iteration;
        $halamanDepanLanjutan = $jenis === 'semua' || !$loop->first;
    @endphp
    <div class="paper spd-front {{ $halamanDepanLanjutan ? 'new-page' : '' }}">
        <table class="header">
    <tr>
        <td class="logo"><img src="data:image/jpeg;base64,{{ $logoBase64 }}" alt="Logo Kabupaten Wonosobo"></td>
        <td class="headtext">
            <div class="kab">PEMERINTAH KABUPATEN WONOSOBO</div>
            <div class="dinas">DINAS KESEHATAN</div>
            <div class="upt">UPTD PUSKESMAS SUKOHARJO 2</div>
            <div class="alamat">Desa Tlogo Kecamatan Sukoharjo Kabupaten.Wonosobo Jawa Tengah 56363</div>
            <div class="email">Pos-el puskesmassukoharjo2@gmail.com</div>
        </td>
    </tr>
</table>
<div class="rule"></div>
        <table class="sp-meta">
            <tr><td class="meta-label" width="83">Lembar ke</td><td>: {{ $kelompokKe }}</td></tr>
            <tr><td class="meta-label">Kode No.</td><td>: 800.1.11.1</td></tr>
            <tr><td class="meta-label">Nomor</td><td>: {{ $nomorSurat }}</td></tr>
        </table>

        <h3 class="sp-title">SURAT PERJALANAN DINAS (SPD)</h3>

        <table class="sp-table" width="100%" cellspacing="0" cellpadding="0">
            <colgroup>
                <col width="5%">
                <col width="36%">
                <col width="2.5%">
                <col width="56.5%">
            </colgroup>
            <tr class="sp-row">
                <td width="5%" class="col-n">1</td>
                <td width="36%" class="col-label">Pejabat Pembuat Komitmen</td>
                <td width="2.5%" class="col-colon">:</td>
                <td width="56.5%">KEPALA UPTD PUSKESMAS SUKOHARJO 2</td>
            </tr>
            <tr class="sp-row">
                <td class="col-n">2</td><td class="col-label">Nama/NIP Pegawai yang Melaksanakan perjalanan dinas</td><td class="col-colon">:</td>
                <td>
                    @foreach($petugas as $pegawai)
                        <div class="spd-person">{{ chr(97 + $loop->index) }}. {{ $pegawai->nama }} / <span class="nip">{{ $pegawai->nip ?: '-' }}</span></div>
                    @endforeach
                </td>
            </tr>
            <tr class="sp-row">
                <td class="col-n merge-top">3</td><td class="col-label">a. &nbsp; Pangkat dan Golongan</td><td class="col-colon">:</td>
                <td>
                    @foreach($petugas as $pegawai)
                        <div class="spd-person">{{ chr(97 + $loop->index) }}. {{ $pegawai->pangkat_gol ?: ($pegawai->pangkat_golongan ?? '-') }}</div>
                    @endforeach
                </td>
            </tr>
            <tr class="sp-row">
                <td class="col-n merge-mid">&nbsp;</td><td class="col-label">b. &nbsp; Jabatan / Instansi</td><td class="col-colon">:</td>
                <td>
                    @foreach($petugas as $pegawai)
                        <div class="spd-person">{{ chr(97 + $loop->index) }}. {{ $pegawai->jabatan ?: '-' }} / UPTD Puskesmas Sukoharjo 2</div>
                    @endforeach
                </td>
            </tr>
            <tr class="sp-row">
                <td class="col-n merge-bottom">&nbsp;</td><td class="col-label">c. &nbsp; Tingkat Biaya Perjalanan Dinas</td><td class="col-colon">:</td>
                <td>
                    @foreach($petugas as $pegawai)
                        <div class="spd-person">{{ chr(97 + $loop->index) }}. &nbsp;</div>
                    @endforeach
                </td>
            </tr>
            <tr class="sp-row"><td class="col-n">4</td><td class="col-label">Maksud Perjalanan Dinas</td><td class="col-colon">:</td><td>{{ $maksudPerjalanan }}</td></tr>
            <tr class="sp-row"><td class="col-n">5</td><td class="col-label">Alat angkut yang dipergunakan</td><td class="col-colon">:</td><td>{{ $alatAngkut }}</td></tr>
            <tr class="sp-row"><td class="col-n merge-top">6</td><td class="col-label">a. &nbsp; Tempat berangkat</td><td class="col-colon">:</td><td>a. &nbsp; Puskesmas Sukoharjo 2</td></tr>
            <tr class="sp-row"><td class="col-n merge-bottom">&nbsp;</td><td class="col-label">b. &nbsp; Tempat tujuan</td><td class="col-colon">:</td><td>b. &nbsp; {{ $tujuanKegiatan }}</td></tr>
            <tr class="sp-row"><td class="col-n merge-top">7</td><td class="col-label">a. &nbsp; Lama Perjalanan Dinas</td><td class="col-colon">:</td><td>a. &nbsp; {{ $lamaPerjalanan }} Hari</td></tr>
            <tr class="sp-row"><td class="col-n merge-mid">&nbsp;</td><td class="col-label">b. &nbsp; Tanggal berangkat</td><td class="col-colon">:</td><td>b. &nbsp; {{ $tanggalKegiatan }} &nbsp; Jam {{ $jamKegiatan }}</td></tr>
            <tr class="sp-row"><td class="col-n merge-bottom">&nbsp;</td><td class="col-label">c. &nbsp; Tanggal harus kembali / tiba di tempat baru *)</td><td class="col-colon">:</td><td>c. &nbsp; {{ $tanggalKembali ?: $tanggalKegiatan }} &nbsp; Jam ............</td></tr>
            <tr class="sp-row">
                <td class="col-n merge-top">8</td><td class="col-label">Pengikut : Nama</td><td class="col-colon"></td>
                <td style="padding:0"><table class="pair"><tr><td width="50%" style="width:50%;border-right:.75pt solid #000;text-align:center">Tanggal Lahir</td><td width="50%" style="text-align:center">Keterangan</td></tr></table></td>
            </tr>
            <tr class="sp-row">
                <td class="col-n merge-bottom">&nbsp;</td><td class="col-label">&nbsp;</td><td class="col-colon">:</td>
                <td style="padding:0"><table class="pair"><tr><td width="50%" style="width:50%;border-right:.75pt solid #000">&nbsp;</td><td width="50%">&nbsp;</td></tr></table></td>
            </tr>
            <tr class="sp-row"><td class="col-n merge-top">9</td><td class="col-label">Pembebanan Anggaran</td><td class="col-colon"></td><td>&nbsp;</td></tr>
            <tr class="sp-row"><td class="col-n merge-mid">&nbsp;</td><td class="col-label">a. &nbsp; Instansi</td><td class="col-colon">:</td><td>a. &nbsp; Dinas Kesehatan Kab. Wonosobo</td></tr>
            <tr class="sp-row"><td class="col-n merge-bottom">&nbsp;</td><td class="col-label">b. &nbsp; Akun</td><td class="col-colon">:</td><td>b.</td></tr>
            <tr class="sp-row"><td class="col-n">10</td><td class="col-label">Keterangan lain-lain</td><td class="col-colon">:</td><td>&nbsp;</td></tr>
        </table>
        <p class="sp-note">*coret yang tidak perlu</p>

        <div class="sp-signature">
            <table>
                <tr><td style="width:82pt">Dikeluarkan di</td><td style="width:9pt">:</td><td>Wonosobo</td></tr>
                <tr><td>Pada tanggal</td><td>:</td><td>{{ $tanggalSurat }}</td></tr>
            </table>
            <div class="kepala-sign">
    <div>KEPALA UPTD PUSKESMAS SUKOHARJO 2</div>
    <div class="kepala-name"><u>dr. PURNOMO TEJOYUWONO</u></div>
    <div>Penata</div>
    <div>NIP. 19900820 201902 1 001</div>
</div>
        </div>
    </div>

    <div class="paper spd-back new-page">
        <table class="sp-back-table">
    <tr class="back-top">
        <td class="back-left" width="50%"></td>
        <td class="back-right" width="50%">
            <table class="back-field">
                <tr><td class="back-label">I. &nbsp; Berangkat dari</td><td class="back-colon">:</td><td>Puskesmas Sukoharjo 2</td></tr>
                <tr><td>&nbsp;&nbsp;&nbsp;&nbsp;(Tempat kedudukan)</td><td></td><td></td></tr>
                <tr><td>&nbsp;&nbsp;&nbsp;&nbsp;Ke</td><td>:</td><td>{{ $tujuanKegiatan }}</td></tr>
                <tr><td>&nbsp;&nbsp;&nbsp;&nbsp;Pada tanggal</td><td>:</td><td>{{ $tanggalKegiatan }}</td></tr>
            </table>
            <div class="kepala-sign">
    <div>KEPALA UPTD PUSKESMAS SUKOHARJO 2</div>
    <div class="kepala-name"><u>dr. PURNOMO TEJOYUWONO</u></div>
    <div>Penata</div>
    <div>NIP. 19900820 201902 1 001</div>
</div>
        </td>
    </tr>
    <tr class="back-top">
        <td>
            <table class="back-field">
                <tr><td class="back-label">II. &nbsp; Tiba di</td><td class="back-colon">:</td><td>{{ $tujuanKegiatan }}</td></tr>
                <tr><td>&nbsp;&nbsp;&nbsp;&nbsp;Pada tanggal</td><td>:</td><td><div class="back-blank">&nbsp;</div></td></tr>
                <tr><td>&nbsp;&nbsp;&nbsp;&nbsp;Kepala</td><td>:</td><td><div class="back-blank">&nbsp;</div></td></tr>
            </table>
        </td>
        <td>
            <table class="back-field">
                <tr><td class="back-label">Berangkat dari</td><td class="back-colon">:</td><td>{{ $tujuanKegiatan }}</td></tr>
                <tr><td>(Tempat kedudukan)</td><td></td><td></td></tr>
                <tr><td>Ke</td><td>:</td><td>Puskesmas Sukoharjo 2</td></tr>
                <tr><td>Pada tanggal</td><td>:</td><td><div class="back-blank">&nbsp;</div></td></tr>
                <tr><td>Kepala</td><td>:</td><td><div class="back-blank">&nbsp;</div></td></tr>
            </table>
        </td>
    </tr>
    <tr class="back-middle">
        <td>
            <table class="back-field">
                <tr><td class="back-label">III. Tiba di</td><td class="back-colon">:</td><td><div class="back-blank">&nbsp;</div></td></tr>
                <tr><td>&nbsp;&nbsp;&nbsp;&nbsp;Pada tanggal</td><td>:</td><td><div class="back-blank">&nbsp;</div></td></tr>
                <tr><td>&nbsp;&nbsp;&nbsp;&nbsp;Kepala</td><td>:</td><td><div class="back-blank">&nbsp;</div></td></tr>
            </table>
        </td>
        <td>
            <table class="back-field">
                <tr><td class="back-label">Berangkat dari</td><td class="back-colon">:</td><td><div class="back-blank">&nbsp;</div></td></tr>
                <tr><td>(Tempat kedudukan)</td><td></td><td></td></tr>
                <tr><td>Ke</td><td>:</td><td><div class="back-blank">&nbsp;</div></td></tr>
                <tr><td>Pada tanggal</td><td>:</td><td><div class="back-blank">&nbsp;</div></td></tr>
                <tr><td>Kepala</td><td>:</td><td><div class="back-blank">&nbsp;</div></td></tr>
            </table>
        </td>
    </tr>
    <tr class="back-bottom">
        <td>
            <table class="back-field">
                <tr><td class="back-label">IV. Tiba di</td><td class="back-colon">:</td><td>Puskesmas Sukoharjo 2</td></tr>
                <tr><td>&nbsp;&nbsp;&nbsp;&nbsp;Pada tanggal</td><td>:</td><td><div class="back-blank">&nbsp;</div></td></tr>
            </table>
            <div class="kepala-sign">
    <div>KEPALA UPTD PUSKESMAS SUKOHARJO 2</div>
    <div class="kepala-name"><u>dr. PURNOMO TEJOYUWONO</u></div>
    <div>Penata</div>
    <div>NIP. 19900820 201902 1 001</div>
</div>
        </td>
        <td>Telah diperiksa, dengan keterangan bahwa perjalanan tersebut di atas benar dilakukan atas perintahnya dan semata-mata untuk kepentingan jabatan dalam waktu yang sesingkat-singkatnya.</td>
    </tr>
</table>
<table class="sp-back-table sp-back-catatan">
    <tr><td>V. &nbsp; Catatan Lain-lain</td></tr>
    <tr><td>
        VI. &nbsp; PERHATIAN:<br>
        PPK yang menerbitkan SPD, pegawai yang melakukan perjalanan dinas, serta para pejabat yang mengesahkan tanggal berangkat / tiba, serta bendahara pengeluaran bertanggung jawab berdasarkan peraturan-peraturan Keuangan Negara apabila negara menderita rugi akibat kesalahan, kelalaian dan kealpaannya.
    </td></tr>
</table>
<div class="back-ppk">
    <div>Pejabat Pembuat Komitmen</div>
    <div class="kepala-name"><u>dr. PURNOMO TEJOYUWONO</u></div>
    <div>Penata</div>
    <div>NIP. 19900820 201902 1 001</div>
</div>
    </div>
@endforeach
@endif

@if(in_array($jenis, ['laporan', 'semua'], true))
    @foreach($kelompokPegawai as $kelompok)
    @php
        $petugas = $kelompok->values();
        $offsetPegawai = $loop->index * 3;
        $halamanLanjutan = $jenis === 'semua' || !$loop->first;
    @endphp
    <div class="paper report-paper {{ $halamanLanjutan ? 'new-page' : '' }}">
    <table class="header">
    <tr>
        <td class="logo"><img src="data:image/jpeg;base64,{{ $logoBase64 }}" alt="Logo Kabupaten Wonosobo"></td>
        <td class="headtext">
            <div class="kab">PEMERINTAH KABUPATEN WONOSOBO</div>
            <div class="dinas">DINAS KESEHATAN</div>
            <div class="upt">UPTD PUSKESMAS SUKOHARJO 2</div>
            <div class="alamat">Desa Tlogo Kecamatan Sukoharjo Kabupaten.Wonosobo Jawa Tengah 56363</div>
            <div class="email">Pos-el puskesmassukoharjo2@gmail.com</div>
        </td>
    </tr>
</table>
<div class="rule"></div>
    <h3 class="report-title">LAPORAN HASIL PERJALANAN DINAS</h3>
    <p class="report-intro">Dengan hormat, kami laporkan hasil Pelaksanaan Perjalanan Dinas :</p>
    <p class="report-intro">Dasar : Surat Perintah Tugas Nomor : {{ $nomorSurat }}</p>

    <div>Pelaksanaan:</div>
    <table class="report-table">
        <tr>
            <td class="rep-num">1.</td><td class="rep-label">Nama</td><td class="rep-colon">:</td>
            <td>
                @foreach($petugas as $pegawai)
                    <div>{{ $offsetPegawai + $loop->iteration }}. {{ $pegawai->nama }}</div>
                @endforeach
            </td>
        </tr>
        <tr><td>2.</td><td>Tujuan</td><td>:</td><td>{{ $tujuanKegiatan }}</td></tr>
        <tr><td>3.</td><td>Tanggal berangkat</td><td>:</td><td>{{ $tanggalKegiatan }}</td></tr>
        <tr><td>4.</td><td>Tanggal kembali</td><td>:</td><td>{{ $tanggalKembali }}</td></tr>
        <tr><td>5.</td><td>Maksud Perjalanan Dinas</td><td>:</td><td><div class="report-purpose">{{ $maksudPerjalanan }}</div></td></tr>
        <tr><td>6.</td><td>Hasil</td><td>:</td><td><div class="report-result">{!! nl2br(e($hasilPerjalanan)) !!}&nbsp;</div></td></tr>
    </table>
    <table class="report-sign">
        <tr>
            <td>
                <div>MENGETAHUI,</div>
                <div class="kepala-sign">
    <div>KEPALA UPTD PUSKESMAS SUKOHARJO 2</div>
    <div class="kepala-name"><u>dr. PURNOMO TEJOYUWONO</u></div>
    <div>Penata</div>
    <div>NIP. 19900820 201902 1 001</div>
</div>
            </td>
            <td>
                <div>&nbsp;</div>
                <div>Pelaksana</div>
                <div class="pelaksana-name">
                    @foreach($petugas as $pegawai)
                        <div>{{ $pegawai->nama }}</div>
                        @if($pegawai->nip)<div>NIP. {{ $pegawai->nip }}</div>@endif
                    @endforeach
                </div>
            </td>
        </tr>
    </table>
</div>
@endforeach
@endif
@if(!($isPdf ?? false) && !($modeModal ?? false) && request()->boolean('print'))
    <script>
        window.addEventListener('load', function () {
            window.print();
        });
    </script>
@endif
</body>
</html>
