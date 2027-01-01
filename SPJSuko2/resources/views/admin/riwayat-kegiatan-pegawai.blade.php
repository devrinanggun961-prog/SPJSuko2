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

    .riwayat-total {
        margin: 0 0 14px;
        color: #64748b;
        font-size: 14px;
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

        <p class="riwayat-total">
            Total kegiatan yang diikuti:
            <strong>{{ $riwayatKegiatan->count() }} kegiatan</strong>
        </p>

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
                        <tr>
                            <td>{{ $loop->iteration }}</td>
                            <td>{{ $kegiatan->nama_kegiatan ?: '-' }}</td>
                            <td>{{ ucwords(str_replace('_', ' ', $kegiatan->jenis_keperluan ?? '-')) }}</td>
                            <td class="riwayat-nowrap">
                                {{ $kegiatan->tanggal
                                    ? \Carbon\Carbon::parse($kegiatan->tanggal)->locale('id')->translatedFormat('d F Y')
                                    : '-' }}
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
                </tbody>
            </table>
        </div>
    </section>
</div>
@endsection
