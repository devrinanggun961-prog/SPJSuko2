@extends('layouts.admin')

@section('title', 'Semua Jadwal Kegiatan')
@section('page-title', 'Semua Jadwal Kegiatan')

@section('content')
<style>
    .semua-jadwal-card {
        background: #fff;
        border: 1px solid #e8edf2;
        border-radius: 12px;
        padding: 20px;
        box-shadow: 0 3px 12px rgba(0,0,0,.04);
    }

    .semua-jadwal-header {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 12px;
        flex-wrap: wrap;
        margin-bottom: 18px;
    }

    .semua-jadwal-keterangan {
        margin: 5px 0 0;
        color: #64748b;
        font-size: 13px;
    }

    .btn-kembali-jadwal {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        min-height: 38px;
        padding: 0 15px;
        border-radius: 7px;
        background: #1e5b91;
        color: #fff !important;
        text-decoration: none !important;
        font-size: 13px;
        font-weight: 600;
        white-space: nowrap;
    }

    .btn-kembali-jadwal:hover {
        background: #164570;
    }

    .semua-jadwal-table-wrap {
        width: 100%;
        overflow-x: auto;
        border: 1px solid #e2e8f0;
        border-radius: 9px;
    }

    .semua-jadwal-table {
        width: 100%;
        min-width: 720px;
        border-collapse: collapse;
        font-size: 13px;
    }

    .semua-jadwal-table th {
        padding: 12px 13px;
        background: #e8f1f8;
        color: #123b64;
        text-align: left;
        font-weight: 700;
        border-bottom: 1px solid #d8e2ec;
        white-space: nowrap;
    }

    .semua-jadwal-table td {
        padding: 12px 13px;
        color: #334155;
        border-bottom: 1px solid #edf1f5;
        vertical-align: top;
    }

    .semua-jadwal-table tbody tr:hover {
        background: #f8fbfe;
    }

    .semua-jadwal-table tbody tr:last-child td {
        border-bottom: none;
    }

    .jadwal-kosong {
        padding: 35px !important;
        color: #94a3b8 !important;
        text-align: center;
    }

    @media(max-width: 600px) {
        .semua-jadwal-card {
            padding: 13px;
        }

        .semua-jadwal-header {
            align-items: flex-start;
        }
    }
</style>

<div class="semua-jadwal-card">
    <div class="semua-jadwal-header">
        <div>
            <h3 style="margin:0;color:#123b64;font-size:18px;">Daftar Semua Jadwal Kegiatan</h3>
            <p class="semua-jadwal-keterangan">
                Menampilkan kegiatan seluruh pegawai yang tidak berstatus dibatalkan.
            </p>
        </div>

        <a href="{{ route('admin.jadwal-pegawai') }}" class="btn-kembali-jadwal">
            ← Kembali ke Jadwal Pegawai
        </a>
    </div>

    <div class="semua-jadwal-table-wrap">
        <table class="semua-jadwal-table">
            <thead>
                <tr>
                    <th style="width:55px;">No.</th>
                    <th>Nama Pegawai</th>
                    <th>Tanggal Pelaksanaan</th>
                    <th>Tempat</th>
                    <th>Kegiatan</th>
                </tr>
            </thead>
            <tbody>
                @php $nomor = 0; @endphp

                @foreach($kegiatanList as $kegiatan)
                    @foreach($kegiatan->pegawai as $pegawai)
                        @php $nomor++; @endphp
                        <tr>
                            <td>{{ $nomor }}</td>
                            <td>{{ $pegawai->nama }}</td>
                            <td>{{ \Carbon\Carbon::parse($kegiatan->tanggal)->format('d/m/Y') }}</td>
                            <td>{{ $kegiatan->lokasi ?: '-' }}</td>
                            <td>{{ $kegiatan->nama_kegiatan ?: '-' }}</td>
                        </tr>
                    @endforeach
                @endforeach

                @if($nomor === 0)
                    <tr>
                        <td colspan="5" class="jadwal-kosong">
                            Belum ada jadwal kegiatan yang dapat ditampilkan.
                        </td>
                    </tr>
                @endif
            </tbody>
        </table>
    </div>
</div>
@endsection
