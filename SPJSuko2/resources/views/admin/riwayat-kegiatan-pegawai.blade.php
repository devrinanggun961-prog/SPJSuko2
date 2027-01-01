@extends('layouts.admin')

@section('title', 'Riwayat Kegiatan')
@section('page-title', 'Riwayat Kegiatan')

@section('content')
<style>
    .riwayat-pegawai {
        padding: 10px;
        min-width: 0;
    }

    .riwayat-card {
        background: #fff;
        border-radius: 12px;
        padding: 22px;
        margin-bottom: 22px;
        box-shadow: 0 2px 8px rgba(0, 0, 0, 0.05);
    }

    .riwayat-kembali {
        display: inline-flex;
        align-items: center;
        gap: 8px;
        color: #fff;
        background: #163b60;
        padding: 10px 16px;
        font-size: 13px;
        font-weight: 600;
        border-radius: 7px;
        text-decoration: none;
    }

    .riwayat-kembali:hover {
        background: #204d78;
        color: #fff;
    }

    .riwayat-kembali:focus-visible {
        outline: 2px solid #2563eb;
        outline-offset: 3px;
    }

    .riwayat-header {
        display: flex;
        align-items: flex-start;
        justify-content: space-between;
        flex-wrap: wrap;
        gap: 16px;
        border-bottom: 1px solid #e5e7eb;
        padding-bottom: 18px;
        margin-bottom: 19px;
    }

    .riwayat-header h3 {
        margin: 0 0 7px;
        color: #163b60;
        font-size: 20px;
        overflow-wrap: anywhere;
    }

    .riwayat-identitas {
        display: grid;
        grid-template-columns: repeat(3, minmax(0, 1fr));
        gap: 16px;
        margin: 0 0 22px;
        padding: 16px;
        border: 1px solid #bad5ed;
        background: #e8f2fd;
        border-radius: 8px;
        box-shadow: 0 3px 11px rgba(30, 91, 145, 0.15);
    }

    .riwayat-identitas dt {
        color: #35628b;
        font-size: 12px;
        margin-bottom: 5px;
    }

    .riwayat-identitas dd {
        margin: 0;
        font-size: 14px;
        font-weight: 600;
        color: #163b60;
        overflow-wrap: anywhere;
    }

    .riwayat-toolbar {
        display: flex;
        align-items: center;
        justify-content: space-between;
        flex-wrap: wrap;
        gap: 10px 16px;
        margin-bottom: 14px;
    }

    .riwayat-total {
        margin: 0;
        color: #64748b;
        font-size: 14px;
    }

    .riwayat-search {
        display: flex;
        align-items: center;
        gap: 9px;
        flex: 0 1 410px;
        min-width: 0;
        padding: 0 12px;
        background: #fff;
        border: 1px solid #d3dce8;
        border-radius: 7px;
        color: #64748b;
    }

    .riwayat-search:focus-within {
        border-color: #2563eb;
        box-shadow: 0 0 0 2px rgba(37, 99, 235, 0.12);
    }

    .riwayat-search input {
        width: 100%;
        min-width: 0;
        min-height: 38px;
        padding: 8px 0;
        border: 0;
        outline: none;
        background: transparent;
        font: inherit;
        font-size: 13px;
        color: #263445;
    }

    .riwayat-hasil-cari {
        display: block;
        margin-top: 4px;
        font-size: 12px;
        color: #64748b;
    }

    .riwayat-table tr[hidden], .riwayat-hasil-cari[hidden] {
        display: none !important;
    }

    .riwayat-total strong {
        color: #163b60;
    }

    .riwayat-table-wrap {
        width: 100%;
        overflow-x: auto;
        border: 1px solid #e5e7eb;
        border-radius: 8px;
    }

    .riwayat-table {
        width: 100%;
        min-width: 690px;
        border-collapse: collapse;
    }

    .riwayat-table th,
    .riwayat-table td {
        padding: 13px 12px;
        text-align: left;
        border-bottom: 1px solid #e5e7eb;
        font-size: 13px;
        vertical-align: top;
        color: #263445;
    }

    .riwayat-table th {
        background: #ecf2f7;
        color: #163b60;
        font-weight: 700;
    }

    .riwayat-table tbody tr:hover {
        background: #f8fafc;
    }

    .riwayat-table tbody tr:last-child td {
        border-bottom: 0;
    }

    .riwayat-nowrap {
        white-space: nowrap;
    }

    .riwayat-kosong {
        text-align: center !important;
        padding: 30px 16px !important;
        color: #64748b !important;
    }

    @media (max-width: 750px) {
        .riwayat-card {
            padding: 15px;
        }

        .riwayat-identitas {
            grid-template-columns: 1fr;
        }
    }
</style>

<div class="riwayat-pegawai">
    <section class="riwayat-card">
        <div class="riwayat-header">
            <div>
                <h3>{{ $pegawai->nama }}</h3>
            </div>
            <a class="riwayat-kembali" href="{{ route('admin.data-pegawai') }}">
                <span aria-hidden="true">&larr;</span> Kembali ke Data
            </a>
        </div>

        <dl class="riwayat-identitas">
            <div>
                <dt>NIP</dt>
                <dd>{{ $pegawai->nip ?: '-' }}</dd>
            </div>
            <div>
                <dt>Pangkat/Golongan</dt>
                <dd>{{ $pegawai->pangkat_gol ?: '-' }}</dd>
            </div>
            <div>
                <dt>Jabatan</dt>
                <dd>{{ $pegawai->jabatan ?: '-' }}</dd>
            </div>
        </dl>

        <div class="riwayat-toolbar">
            <div>
                <p class="riwayat-total">
                    Total kegiatan yang diikuti:
                    <strong>{{ $riwayatKegiatan->count() }} kegiatan</strong>
                </p>
                <span class="riwayat-hasil-cari" id="hasilCariRiwayat" aria-live="polite" hidden></span>
            </div>
            <div class="riwayat-search">
                <svg width="17" height="17" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" aria-hidden="true">
                    <circle cx="11" cy="11" r="7"/><path d="m20 20-4-4"/>
                </svg>
                <input type="search" id="cariRiwayat" placeholder="Cari kegiatan, jenis, tanggal, jam, lokasi..."
                       aria-label="Cari riwayat berdasarkan kegiatan, jenis, tanggal, waktu, atau lokasi"
                       autocomplete="off">
            </div>
        </div>

        <div class="riwayat-table-wrap">
            <table class="riwayat-table" aria-label="Riwayat kegiatan pegawai">
                <thead>
                    <tr>
                        <th scope="col">No</th>
                        <th scope="col">Nama Kegiatan</th>
                        <th scope="col">Jenis Kegiatan</th>
                        <th scope="col">Tanggal</th>
                        <th scope="col">Waktu</th>
                        <th scope="col">Lokasi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($riwayatKegiatan as $kegiatan)
                        @php
                            $tanggalRiwayat = $kegiatan->tanggal ? \Carbon\Carbon::parse($kegiatan->tanggal)->locale('id') : null;
                            $tanggalCari = $tanggalRiwayat ? implode(' ', [
                                $tanggalRiwayat->format('Y-m-d'),
                                $tanggalRiwayat->format('d/m/Y'),
                                $tanggalRiwayat->format('j/n/Y'),
                                $tanggalRiwayat->format('d-m-Y'),
                                $tanggalRiwayat->format('j-n-Y'),
                                $tanggalRiwayat->format('m/Y'),
                                $tanggalRiwayat->translatedFormat('j F Y'),
                            ]) : '';
                        @endphp
                        <tr class="baris-riwayat" data-tanggal-cari="{{ $tanggalCari }}">
                            <td>{{ $loop->iteration }}</td>
                            <td>{{ $kegiatan->nama_kegiatan ?: '-' }}</td>
                            <td>{{ ucwords(str_replace('_', ' ', $kegiatan->jenis_keperluan ?? '-')) }}</td>
                            <td class="riwayat-nowrap">
                                {{ $tanggalRiwayat ? $tanggalRiwayat->translatedFormat('d F Y') : '-' }}
                            </td>
                            <td class="riwayat-nowrap">{{ $kegiatan->jam ?: '-' }}</td>
                            <td>{{ $kegiatan->lokasi ?: '-' }}</td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="riwayat-kosong">
                                Belum memiliki riwayat kegiatan.
                            </td>
                        </tr>
                    @endforelse
                    <tr id="riwayatTidakDitemukan" hidden>
                        <td colspan="6" class="riwayat-kosong">Tidak ditemukan kegiatan yang sesuai dengan pencarian.</td>
                    </tr>
                </tbody>
            </table>
        </div>
    </section>
</div>
<script>
(function () {
    const input = document.getElementById('cariRiwayat');
    const hasil = document.getElementById('hasilCariRiwayat');
    const kosong = document.getElementById('riwayatTidakDitemukan');
    const baris = Array.from(document.querySelectorAll('.riwayat-table .baris-riwayat'));
    if (!input || !hasil || !kosong) return;

    function normalisasi(teks) {
        return String(teks || '').normalize('NFKC').toLocaleLowerCase('id').trim().replace(/\s+/g, ' ');
    }

    // Jangan sertakan nomor urut dalam pencarian: nomor 1 bukan tanggal 1.
    const daftar = baris.map(row => ({
        row,
        teks: normalisasi(Array.from(row.cells).slice(1).map(cell => cell.textContent).join(' ') + ' ' + (row.dataset.tanggalCari || ''))
    }));

    function filterRiwayat() {
        const kata = normalisasi(input.value).split(' ').filter(Boolean);
        let jumlah = 0;
        daftar.forEach(({row, teks}) => {
            const cocok = kata.every(kunci => teks.includes(kunci));
            row.hidden = !cocok;
            if (cocok) jumlah++;
        });
        hasil.hidden = kata.length === 0;
        hasil.textContent = 'Menampilkan ' + jumlah + ' dari ' + baris.length + ' kegiatan.';
        kosong.hidden = baris.length === 0 || kata.length === 0 || jumlah > 0;
    }
    input.addEventListener('input', filterRiwayat);
    filterRiwayat();
})();
</script>
@endsection
