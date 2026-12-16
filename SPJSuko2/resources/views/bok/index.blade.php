
@extends('layouts.app')

@section('content')
<div class="container py-4">

    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h2 class="fw-bold text-primary">Dashboard BOK</h2>
            <p class="text-muted">Sistem Penjadwalan Pegawai Puskesmas</p>
        </div>
        <span class="badge bg-primary p-2">SPJ Puskesmas Sukoharjo 2</span>
    </div>

    <div class="card shadow-sm border-0 mb-4">
        <div class="card-body">
            <h5 class="fw-bold mb-3">Tambah Pegawai</h5>

            <form action="{{ route('bok.pegawai.store') }}" method="POST">
                @csrf

                <div class="row g-2">
                    <div class="col-md-4">
                        <input type="text" name="nama" class="form-control"
                            placeholder="Nama pegawai" required>
                    </div>

                    <div class="col-md-3">
                        <input type="text" name="nip" class="form-control"
                            placeholder="NIP">
                    </div>

                    <div class="col-md-3">
                        <input type="text" name="jabatan" class="form-control"
                            placeholder="Jabatan">
                    </div>

                    <div class="col-md-2">
                        <button class="btn btn-primary w-100">
                            + Tambah
                        </button>
                    </div>
                </div>
            </form>
        </div>
    </div>

    <div class="card shadow-sm border-0">
        <div class="card-body">
            <h5 class="fw-bold mb-3">Daftar Pegawai</h5>

            @forelse ($pegawai as $p)
                <div class="border rounded p-3 mb-3">
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <h6 class="fw-bold mb-1">{{ $p->nama }}</h6>
                            <small class="text-muted">
                                {{ $p->nip ?: 'NIP belum diisi' }}
                                | {{ $p->jabatan }}
                            </small>
                        </div>

                        <form action="{{ route('bok.pegawai.destroy', $p->id) }}"
                              method="POST"
                              onsubmit="return confirm('Hapus pegawai ini?')">
                            @csrf
                            @method('DELETE')
                            <button class="btn btn-outline-danger btn-sm">
                                Hapus
                            </button>
                        </form>
                    </div>
                </div>
            @empty
                <p class="text-muted text-center">
                    Belum ada data pegawai. Silakan tambahkan pegawai.
                </p>
            @endforelse
        </div>
    </div>

</div>
@endsection
