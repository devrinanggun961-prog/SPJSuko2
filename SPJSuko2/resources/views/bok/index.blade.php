@extends('layouts.pegawai')

@section('title', 'Dashboard Pegawai')
@section('page-title', 'Dashboard Pegawai')

@section('content')

<div style="margin-bottom:25px;">
    <h2>Selamat Datang, {{ $user->pegawai->nama }}</h2>

    <p style="color:#64748b; margin-top:7px;">
        Berikut informasi jadwal perjalanan dinas Anda.
    </p>
</div>

{{-- RINGKASAN --}}
<div class="cards">

    <div class="card">
        <p style="color:#64748b;">Jadwal Bulan Ini</p>
        <h2>{{ $jumlahJadwal }}</h2>
        <small>Jumlah kegiatan perjalanan dinas</small>
    </div>

    <div class="card">
        <p style="color:#64748b;">Jadwal Mendatang</p>
        <h2>{{ $jadwalMendatang->count() }}</h2>
        <small>Jadwal terdekat yang akan dilaksanakan</small>
    </div>

</div>

{{-- JADWAL --}}
<div class="content" id="jadwal">

    <div style="display:flex; justify-content:space-between; align-items:center; flex-wrap:wrap; gap:15px;">

        <div>
            <h3>📅 Jadwal Kegiatan Saya</h3>
            <p style="color:#64748b; margin-top:5px;">
                Daftar jadwal perjalanan dinas Anda.
            </p>
        </div>

        <form method="GET" action="{{ route('bok.index') }}" style="display:flex; gap:8px;">
            <input
                type="month"
                name="bulan"
                value="{{ $bulan }}"
                class="filter"
            >

            <button type="submit" class="btn">Tampilkan</button>
        </form>

    </div>

    <table>

        <thead>
            <tr>
                <th>No</th>
                <th>Tanggal</th>
                <th>Nama Kegiatan</th>
                <th>Waktu</th>
                <th>Lokasi</th>
                <th>Status</th>
            </tr>
        </thead>

        <tbody>

            @forelse($kegiatan as $item)

                <tr>
                    <td>{{ $loop->iteration }}</td>

                    <td>
                        {{ \Carbon\Carbon::parse($item->tanggal)->translatedFormat('d F Y') }}
                    </td>

                    <td>{{ $item->nama_kegiatan }}</td>

                    <td>
                        <span class="badge">
                            {{ $item->shift ?? '-' }}
                        </span>
                    </td>

                    <td>{{ $item->lokasi ?? '-' }}</td>

                    <td>
                        {{ ucfirst($item->status ?? 'Terjadwal') }}
                    </td>
                </tr>

            @empty

                <tr>
                    <td colspan="6" style="text-align:center; padding:25px;">
                        Belum ada jadwal kegiatan pada bulan ini.
                    </td>
                </tr>

            @endforelse

        </tbody>

    </table>

</div>

@endsection