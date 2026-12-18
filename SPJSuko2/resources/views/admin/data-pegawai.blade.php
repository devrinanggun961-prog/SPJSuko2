
@extends('layouts.admin')

@section('title', 'Data Pegawai')
@section('page-title', 'Data Pegawai')

@section('content')

<style>
    .pegawai-container {
        padding: 10px;
    }

    .pegawai-card {
        background: white;
        padding: 22px;
        border-radius: 12px;
        margin-bottom: 22px;
        box-shadow: 0 2px 8px rgba(0,0,0,0.05);
    }

    .pegawai-card h3 {
        margin-top: 0;
        margin-bottom: 20px;
        color: #263445;
    }

    .pegawai-form {
        display: grid;
        grid-template-columns: repeat(3, 1fr);
        gap: 15px;
    }

    .pegawai-form label,
    .modal-body label {
        display: block;
        margin-bottom: 7px;
        font-weight: 600;
        font-size: 13px;
        color: #334155;
    }

    .pegawai-form input,
    .modal-body input {
        width: 100%;
        padding: 11px;
        border: 1px solid #dce2e8;
        border-radius: 7px;
        box-sizing: border-box;
        font-size: 13px;
    }

    .pegawai-form input:focus,
    .modal-body input:focus {
        outline: 1px solid #2563eb;
        border-color: #2563eb;
    }

    .form-actions {
        grid-column: 1 / -1;
        display: flex;
        gap: 10px;
    }

    .btn {
        border: none;
        padding: 10px 17px;
        border-radius: 7px;
        cursor: pointer;
        text-decoration: none;
        font-size: 13px;
        display: inline-block;
    }

    .btn-tambah {
        background: #2563eb;
        color: white;
    }

    .btn-tambah:hover {
        background: #1d4ed8;
    }

    .btn-edit {
        background: #f59e0b;
        color: white;
    }

    .btn-hapus {
        background: #dc2626;
        color: white;
    }

    .btn-batal {
        background: #64748b;
        color: white;
    }

    .table-wrap {
        overflow-x: auto;
    }

    .pegawai-table {
        width: 100%;
        border-collapse: collapse;
        min-width: 700px;
    }

    .pegawai-table th,
    .pegawai-table td {
        padding: 13px;
        border-bottom: 1px solid #e5e7eb;
        text-align: left;
        font-size: 13px;
    }

    .pegawai-table th {
        background: #f1f5f9;
        color: #334155;
    }

    .pegawai-table tbody tr:hover {
        background: #f8fafc;
    }

    .aksi {
        display: flex;
        gap: 7px;
    }

    .alert-success {
        background: #dcfce7;
        color: #166534;
        padding: 12px;
        border-radius: 7px;
        margin-bottom: 18px;
    }

    .alert-error {
        background: #fee2e2;
        color: #991b1b;
        padding: 12px;
        border-radius: 7px;
        margin-bottom: 18px;
        font-size: 13px;
    }

    /* MODAL EDIT */
    .modal-edit {
        display: none;
        position: fixed;
        z-index: 9999;
        inset: 0;
        background: rgba(15, 23, 42, 0.6);
        justify-content: center;
        align-items: center;
        padding: 15px;
    }

    .modal-edit.aktif {
        display: flex;
    }

    .modal-content {
        background: white;
        width: 100%;
        max-width: 550px;
        border-radius: 13px;
        overflow: hidden;
        box-shadow: 0 15px 40px rgba(0,0,0,.2);
        animation: muncul .2s ease;
    }

    .modal-header {
        display: flex;
        justify-content: space-between;
        align-items: center;
        padding: 18px 22px;
        border-bottom: 1px solid #e5e7eb;
    }

    .modal-header h3 {
        margin: 0;
        color: #263445;
    }

    .btn-close {
        border: none;
        background: none;
        font-size: 28px;
        cursor: pointer;
        color: #64748b;
    }

    .modal-body {
        padding: 22px;
    }

    .modal-body .form-group {
        margin-bottom: 16px;
    }

    .modal-footer {
        display: flex;
        justify-content: flex-end;
        gap: 10px;
        padding: 15px 22px;
        border-top: 1px solid #e5e7eb;
    }

    @keyframes muncul {
        from {
            opacity: 0;
            transform: translateY(-15px);
        }
        to {
            opacity: 1;
            transform: translateY(0);
        }
    }

    @media(max-width: 750px) {
        .pegawai-form {
            grid-template-columns: 1fr;
        }
    }
</style>


<div class="pegawai-container">

    {{-- NOTIFIKASI BERHASIL --}}
    @if(session('success'))
        <div class="alert-success">
            {{ session('success') }}
        </div>
    @endif

    {{-- NOTIFIKASI ERROR --}}
    @if($errors->any())
        <div class="alert-error">
            <strong>Terjadi kesalahan:</strong>

            @foreach($errors->all() as $error)
                <div>{{ $error }}</div>
            @endforeach
        </div>
    @endif


    {{-- FORM TAMBAH PEGAWAI --}}
    <div class="pegawai-card">

        <h3>➕ Tambah Pegawai</h3>

        <form action="{{ route('admin.data-pegawai.store') }}" method="POST">
            @csrf

            <div class="pegawai-form">

                <div>
                    <label>Nama Pegawai</label>

                    <input
                        type="text"
                        name="nama"
                        value="{{ old('nama') }}"
                        placeholder="Masukkan nama pegawai"
                        required
                    >
                </div>

                <div>
                    <label>NIP</label>

                    <input
                        type="text"
                        name="nip"
                        value="{{ old('nip') }}"
                        placeholder="Masukkan NIP"
                    >
                </div>

                <div>
                    <label>Pangkat/Gol</label>

                    <input
                        type="text"
                        name="pangkat_gol"
                        value="{{ old('pangkat_gol') }}"
                        placeholder="Contoh: Penata/III.c"
                    >
                </div>

                <div>
                    <label>Jabatan</label>

                    <input
                        type="text"
                        name="jabatan"
                        value="{{ old('jabatan') }}"
                        placeholder="Masukkan jabatan"
                    >
                </div>

                <div class="form-actions">
                    <button type="submit" class="btn btn-tambah">
                        Tambah Pegawai
                    </button>
                </div>

            </div>
        </form>

    </div>


    {{-- TABEL DATA PEGAWAI --}}
    <div class="pegawai-card">

        <h3>👥 Daftar Pegawai Puskesmas Sukoharjo 2</h3>

        <div class="table-wrap">

            <table class="pegawai-table">

                <thead>
                    <tr>
                        <th>No</th>
                        <th>Nama Pegawai</th>
                        <th>NIP</th>
                        <th>Pangkat/Gol</th>
                        <th>Jabatan</th>
                        <th>Aksi</th>
                    </tr>
                </thead>

                <tbody>

                    @forelse($pegawaiList as $index => $item)

                        <tr>
                            <td>{{ $index + 1 }}</td>

                            <td>{{ $item->nama }}</td>

                            <td>{{ $item->nip ?: '-' }}</td>

                            <td>{{ $item->pangkat_gol ?: '-' }}</td>

                            <td>{{ $item->jabatan ?: '-' }}</td>

                            <td>
                                <div class="aksi">

                                    {{-- EDIT --}}
                                    <button
                                        type="button"
                                        class="btn btn-edit"
                                        onclick="bukaModalEdit(this)"

                                        data-id="{{ $item->id }}"
                                        data-nama="{{ $item->nama }}"
                                        data-nip="{{ $item->nip }}"
                                        data-pangkat="{{ $item->pangkat_gol }}"
                                        data-jabatan="{{ $item->jabatan }}"
                                    >
                                        Edit
                                    </button>


                                    {{-- HAPUS --}}
                                    <form
                                        action="{{ route('admin.data-pegawai.destroy', $item->id) }}"
                                        method="POST"
                                        onsubmit="return confirm('Yakin ingin menghapus pegawai ini?')"
                                    >
                                        @csrf
                                        @method('DELETE')

                                        <button type="submit" class="btn btn-hapus">
                                            Hapus
                                        </button>
                                    </form>

                                </div>
                            </td>
                        </tr>

                    @empty

                        <tr>
                            <td colspan="6" style="text-align:center;">
                                Belum ada data pegawai.
                            </td>
                        </tr>

                    @endforelse

                </tbody>

            </table>

        </div>

    </div>

</div>


{{-- MODAL EDIT PEGAWAI --}}
<div id="modalEdit" class="modal-edit">

    <div class="modal-content">

        <div class="modal-header">

            <h3>✏️ Edit Data Pegawai</h3>

            <button
                type="button"
                class="btn-close"
                onclick="tutupModalEdit()"
            >
                &times;
            </button>

        </div>


        <form
            id="formEditPegawai"
            method="POST"
            data-update-url="{{ route('admin.data-pegawai.update', ['pegawai' => '__ID__']) }}"
        >

            @csrf
            @method('PUT')

            <div class="modal-body">

                <div class="form-group">
                    <label>Nama Pegawai</label>

                    <input
                        type="text"
                        name="nama"
                        id="edit_nama"
                        required
                    >
                </div>

                <div class="form-group">
                    <label>NIP</label>

                    <input
                        type="text"
                        name="nip"
                        id="edit_nip"
                    >
                </div>

                <div class="form-group">
                    <label>Pangkat/Gol</label>

                    <input
                        type="text"
                        name="pangkat_gol"
                        id="edit_pangkat"
                        placeholder="Contoh: Penata/III.c"
                    >
                </div>

                <div class="form-group">
                    <label>Jabatan</label>

                    <input
                        type="text"
                        name="jabatan"
                        id="edit_jabatan"
                    >
                </div>

            </div>


            <div class="modal-footer">

                <button
                    type="button"
                    class="btn btn-batal"
                    onclick="tutupModalEdit()"
                >
                    Batal
                </button>

                <button type="submit" class="btn btn-tambah">
                    Simpan Perubahan
                </button>

            </div>

        </form>

    </div>

</div>


<script>

    // MEMBUKA MODAL EDIT
    function bukaModalEdit(button) {

        const modal = document.getElementById('modalEdit');

        const form = document.getElementById('formEditPegawai');

        const id = button.dataset.id;

        // Mengatur alamat update
        form.action = form.dataset.updateUrl.replace('__ID__', id);

        // Mengisi data pegawai
        document.getElementById('edit_nama').value =
            button.dataset.nama || '';

        document.getElementById('edit_nip').value =
            button.dataset.nip || '';

        document.getElementById('edit_pangkat').value =
            button.dataset.pangkat || '';

        document.getElementById('edit_jabatan').value =
            button.dataset.jabatan || '';

        modal.classList.add('aktif');
    }


    // MENUTUP MODAL EDIT
    function tutupModalEdit() {

        document.getElementById('modalEdit')
            .classList.remove('aktif');

    }


    // TUTUP MODAL JIKA AREA LUAR DIKLIK
    document.getElementById('modalEdit')
        .addEventListener('click', function(event) {

            if (event.target === this) {
                tutupModalEdit();
            }

        });


    // TUTUP MODAL DENGAN ESCAPE
    document.addEventListener('keydown', function(event) {

        if (event.key === 'Escape') {
            tutupModalEdit();
        }

    });

</script>

@endsection
