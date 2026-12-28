<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Surat Tugas - {{ $kegiatan->nama_kegiatan }}</title>
    <style>
        @page { size: A4 portrait; margin: 0; }
        * { box-sizing: border-box; }
        body { margin: 0; padding: 18px; background: #e9edf2; color: #000; font-family: Arial, sans-serif; }
        .toolbar { width: 210mm; max-width: 100%; margin: 0 auto 14px; display: flex; justify-content: flex-end; gap: 9px; }
        .toolbar a, .toolbar button { border: 0; border-radius: 5px; padding: 10px 15px; background: #174b78; color: #fff; text-decoration: none; font-size: 12px; cursor: pointer; }
        .toolbar .back { background: #64748b; }
        .success { width: 210mm; max-width: 100%; margin: 0 auto 12px; padding: 10px 13px; border-radius: 5px; background: #dcfce7; color: #166534; font-size: 13px; }
        .paper { width: 210mm; min-height: 297mm; margin: auto; padding: 18mm 22mm 18mm; background: #fff; font-size: 11pt; line-height: 1.25; }
        .header { width: 100%; border-collapse: collapse; margin-bottom: 5px; }
        .header td { vertical-align: middle; }
        .logo { width: 25mm; text-align: left; }
        .logo img { width: 23mm; height: 25mm; object-fit: contain; }
        .headtext { text-align: center; padding-right: 18mm; }
        .headtext div { margin: 1px 0; }
        .headtext .kab { font-weight: bold; font-size: 12pt; }
        .headtext .dinas { font-weight: bold; font-size: 12pt; }
        .headtext .upt { font-weight: bold; font-size: 14pt; }
        .headtext .alamat { font-size: 10.5pt; }
        .headtext .email { font-size: 10.5pt; }
        .rule { border-top: 3px solid #000; margin: 5px 0 17px; }
        .title { text-align: center; font-weight: bold; text-decoration: underline; margin: 0; font-size: 13pt; }
        .number { text-align: center; margin: 2px 0 22px; }
        .section { margin: 0 0 10px; }
        .basis { width: 100%; table-layout: fixed; border-collapse: collapse; margin: 2px 0 12mm; }
        .basis col.label { width: 18mm; }
        .basis col.colon { width: 5mm; }
        .basis col.letter { width: 8mm; }
        .basis col.content { width: auto; }
        .basis td { vertical-align: top; padding: 1.2mm 1mm; }
        .basis .content { text-align: justify; overflow-wrap: break-word; }
        .command { text-align: center; font-weight: bold; letter-spacing: 0.5px; margin: 4mm 0 4mm; }
        .recipient { width: 100%; table-layout: fixed; border-collapse: collapse; margin: 2px 0 9mm; }
        .recipient col.to { width: 20mm; }
        .recipient col.colon1 { width: 5mm; }
        .recipient col.numbering { width: 8mm; }
        .recipient col.field { width: 32mm; }
        .recipient col.colon2 { width: 5mm; }
        .recipient col.value { width: auto; }
        .recipient td { padding: 1mm 1px; vertical-align: top; }
        .recipient .to, .recipient .field { white-space: nowrap; }
        .recipient .value { overflow-wrap: break-word; }
        .purpose { width: 100%; table-layout: fixed; border-collapse: collapse; margin-top: 2mm; }
        .purpose col.for { width: 20mm; }
        .purpose col.colon { width: 5mm; }
        .purpose col.no { width: 8mm; }
        .purpose col.content { width: auto; }
        .purpose td { padding: 1mm 1px; vertical-align: top; }
        .purpose .for { white-space: nowrap; }
        .signature { width: 90mm; margin: 12mm 0 0 auto; text-align: left; white-space: nowrap; page-break-inside: avoid; font-size: 10.5pt; }
        .sign-name { margin-top: 18mm; font-weight: normal; text-decoration: underline; }
        @media print {
            @page { size: A4 portrait; margin: 0; }
            html, body { margin: 0 !important; padding: 0 !important; background: #fff !important; }
            .toolbar, .success { display: none !important; }
            .paper {
                width: 210mm;
                min-height: 297mm;
                margin: 0;
                padding: 18mm 22mm 18mm;
                font-size: 11pt;
                line-height: 1.25;
                page-break-inside: auto;
                break-inside: auto;
            }
            .header { margin-bottom: 4px; }
            .logo img { width: 23mm; height: 25mm; }
            .headtext { padding-right: 12mm; }
            .headtext .kab, .headtext .dinas { font-size: 11.5pt; }
            .headtext .upt { font-size: 13pt; }
            .headtext .alamat, .headtext .email { font-size: 9.5pt; }
            .rule { margin: 5px 0 14px; }
            .title { font-size: 13pt; }
            .number { margin: 2px 0 16px; }
            .section { margin-bottom: 8px; }
            .basis { margin: 2px 0 8mm; }
            .basis td { padding: .9mm 1mm; }
            .command { margin: 3mm 0 4mm; }
            .recipient { margin: 2px 0 6mm; }
            .recipient td, .purpose td { padding: .8mm 1px; }
            .recipient tr, .purpose tr { page-break-inside: avoid; break-inside: avoid; }
            .purpose { margin-top: 2mm; }
            .signature { margin-top: 9mm; font-size: 10.5pt; }
            .sign-name { margin-top: 16mm; }
        }
    </style>
</head>
<body>
@php
    $logo = public_path('images/wonosobo.png');
    $nomorSurat = $surat->nomor_surat ?? $kegiatan->keterangan ?? '';
    $tanggalSurat = $surat->tanggal_surat ?? now()->toDateString();
    $dasarSurat = [
        'Peraturan Menteri Keuangan Nomor 119 Tahun 2023 tanggal 10 November 2023 Tentang Perubahan atas Peraturan Menteri Keuangan Nomor 113/PMK.05/2012 tentang Perjalanan Dinas Dalam Negeri Bagi Pejabat Negara, Pegawai Negeri, dan Pegawai Tidak Tetap.',
        'Peraturan Daerah Kabupaten Wonosobo Nomor 12 Tahun 2025 tanggal 30 Desember 2025 tentang Anggaran Pendapatan dan Belanja Daerah Kabupaten Wonosobo Tahun 2026.',
        'Peraturan Bupati Wonosobo Nomor 52 Tahun 2025 tanggal 30 Desember 2025 tentang Penjabaran Anggaran Pendapatan dan Belanja Daerah Kabupaten Wonosobo Tahun Anggaran 2026.',
        'Peraturan Bupati Wonosobo Nomor 21 Tahun 2025 tanggal 3 Juli 2025 tentang Standar Satuan Harga dan Standar Biaya Umum Pemerintah Tahun Anggaran 2026.',
    ];
@endphp

@if(session('success'))
    <div class="success">{{ session('success') }}</div>
@endif
<div class="toolbar">
    <a class="back" href="{{ route('admin.jadwal-pegawai', ['bulan' => \Carbon\Carbon::parse($kegiatan->tanggal)->format('Y-m')]) }}">Kembali ke Jadwal</a>
    <button type="button" onclick="window.print()">Cetak Surat</button>
</div>

<div class="paper">
    <table class="header">
        <tr>
            <td class="logo">
                @if(file_exists($logo))
                    <img src="data:image/png;base64,{{ base64_encode(file_get_contents($logo)) }}" alt="Logo Kabupaten Wonosobo">
                @endif
            </td>
            <td class="headtext">
                <div class="kab">PEMERINTAH KABUPATEN WONOSOBO</div>
                <div class="dinas">DINAS KESEHATAN</div>
                <div class="upt">UPTD PUSKESMAS SUKOHARJO 2</div>
                <div class="alamat">Desa Tlogo Kecamatan Sukoharjo Kabupaten Wonosobo Jawa Tengah 56363</div>
                <div class="email">Pos-el puskesmassukoharjo2@gmail.com</div>
            </td>
        </tr>
    </table>
    <div class="rule"></div>

    <h3 class="title">SURAT TUGAS</h3>
    <div class="number">Nomor : {{ $nomorSurat }}</div>

    <table class="basis">
        <colgroup><col class="label"><col class="colon"><col class="letter"><col class="content"></colgroup>
        @foreach($dasarSurat as $i => $dasar)
            <tr>
                <td class="label">{{ $i === 0 ? 'Dasar' : '' }}</td>
                <td>{{ $i === 0 ? ':' : '' }}</td>
                <td class="letter">{{ chr(65 + $i) }}.</td>
                <td class="content">{{ $dasar }}</td>
            </tr>
        @endforeach
    </table>

    <div class="command">M E M E R I N T A H K A N:</div>

    <table class="recipient">
        <colgroup><col class="to"><col class="colon1"><col class="numbering"><col class="field"><col class="colon2"><col class="value"></colgroup>
        @forelse($kegiatan->pegawai as $i => $pegawai)
            <tr>
                <td class="to">{{ $i === 0 ? 'Kepada' : '' }}</td><td>{{ $i === 0 ? ':' : '' }}</td>
                <td>{{ $i + 1 }}.</td><td class="field">Nama</td><td>:</td><td class="value">{{ $pegawai->nama }}</td>
            </tr>
            <tr><td></td><td></td><td></td><td class="field">NIP</td><td>:</td><td class="value">{{ $pegawai->nip ?: '-' }}</td></tr>
            <tr><td></td><td></td><td></td><td class="field">Pangkat / gol</td><td>:</td><td class="value">{{ $pegawai->pangkat_gol ?: ($pegawai->pangkat_golongan ?? '-') }}</td></tr>
            <tr><td></td><td></td><td></td><td class="field">Jabatan</td><td>:</td><td class="value">{{ $pegawai->jabatan ?: '-' }}</td></tr>
            @if(!$loop->last)<tr><td colspan="6" style="height:2mm"></td></tr>@endif
        @empty
            <tr><td>Kepada</td><td>:</td><td colspan="4">Belum ada pegawai yang ditugaskan.</td></tr>
        @endforelse
    </table>

    <table class="purpose">
        <colgroup><col class="for"><col class="colon"><col class="no"><col class="content"></colgroup>
        <tr><td class="for">Untuk</td><td>:</td><td class="no">1.</td><td>Melaksanakan kegiatan {{ $kegiatan->nama_kegiatan }} pada tanggal {{ \Carbon\Carbon::parse($kegiatan->tanggal)->translatedFormat('d F Y') }} pukul {{ substr((string) $kegiatan->jam, 0, 5) }} di {{ $kegiatan->lokasi }}.</td></tr>
        <tr><td></td><td></td><td class="no">2.</td><td>Menyampaikan hasilnya kepada pejabat yang bersangkutan.</td></tr>
        <tr><td></td><td></td><td class="no">3.</td><td>Perintah ini dilaksanakan dengan penuh tanggung jawab.</td></tr>
    </table>

    <div class="signature">
        <div>Wonosobo, {{ \Carbon\Carbon::parse($tanggalSurat)->translatedFormat('d F Y') }}</div>
        <div>KEPALA UPTD PUSKESMAS SUKOHARJO 2</div>
        <div class="sign-name">dr. PURNOMO TEJOYUWONO</div>
        <div>Penata</div>
        <div>NIP. 19900820 201902 1 001</div>
    </div>
</div>
</body>
</html>