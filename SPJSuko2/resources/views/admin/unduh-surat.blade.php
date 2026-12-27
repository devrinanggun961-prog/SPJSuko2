
@extends('layouts.admin')

@section('title', 'Unduh Surat')
@section('page-title', 'Unduh Surat')

@section('content')

<style>
    .unduh-container {
        max-width: 850px;
        margin: 10px auto;
    }

    .unduh-header { margin-bottom: 22px; }

    .unduh-header h3 {
        font-size: 21px;
        font-weight: 700;
        color: #1e293b;
        margin-bottom: 6px;
    }

    .unduh-header p {
        color: #64748b;
        font-size: 13px;
        margin: 0;
    }

    .unduh-card {
        background: #fff;
        border: 1px solid #e2e8f0;
        border-radius: 12px;
        padding: 19px;
        margin-bottom: 14px;
        display: flex;
        align-items: center;
        gap: 15px;
        flex-wrap: wrap;
        transition: .2s;
    }

    .unduh-card:hover {
        border-color: #2563eb;
        box-shadow: 0 5px 16px rgba(0,0,0,.06);
    }

    .unduh-icon {
        width: 46px;
        height: 46px;
        min-width: 46px;
        border-radius: 10px;
        background: #eff6ff;
        color: #2563eb;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 19px;
    }

    .unduh-info { flex: 1; }

    .unduh-info h5 {
        font-size: 15px;
        font-weight: 700;
        color: #1e293b;
        margin: 0 0 5px;
    }

    .unduh-info p {
        font-size: 12px;
        color: #64748b;
        margin: 0;
    }

    .unduh-action,
    .btn-unduh {
        border: none;
        background: #2563eb;
        color: white;
        padding: 10px 16px;
        border-radius: 7px;
        font-size: 12px;
        font-weight: 600;
        cursor: pointer;
        text-decoration: none;
    }

    .unduh-action:hover,
    .btn-unduh:hover { background: #1d4ed8; }

    .unduh-form {
        display: none;
        width: 100%;
        margin-top: 15px;
        padding-top: 15px;
        border-top: 1px solid #e2e8f0;
    }

    .unduh-form.active { display: block; }

    .unduh-form label {
        display: block;
        font-size: 12px;
        font-weight: 600;
        margin-bottom: 6px;
        color: #475569;
    }

    .unduh-form select,
    .unduh-form input {
        width: 100%;
        padding: 10px;
        border: 1px solid #cbd5e1;
        border-radius: 7px;
        font-size: 13px;
        margin-bottom: 12px;
    }

    .btn-kembali {
        display: inline-block;
        color: #64748b;
        text-decoration: none;
        font-size: 13px;
        margin-bottom: 18px;
    }

    .pesan-unduh {
        padding: 12px 15px;
        border-radius: 8px;
        margin-bottom: 15px;
        font-size: 13px;
    }

    .pesan-sukses {
        background: #dcfce7;
        color: #166534;
    }

    .pesan-error {
        background: #fee2e2;
        color: #991b1b;
    }

    @media(max-width: 600px) {
        .unduh-action { width: 100%; }
    }
</style>

<div class="unduh-container">

    <a href="{{ route('admin.jadwal-pegawai') }}" class="btn-kembali">
        <i class="fas fa-arrow-left"></i> Kembali ke Jadwal
    </a>

    <div class="unduh-header">
        <h3><i class="fas fa-file-download" style="color:#2563eb"></i> Unduh Surat</h3>
        <p>Pilih jenis unduhan surat berdasarkan jadwal kegiatan pegawai.</p>
    </div>

    @if(session('error'))
        <div class="pesan-unduh pesan-error">
            {{ session('error') }}
        </div>
    @endif

    @if(session('success'))
        <div class="pesan-unduh pesan-sukses">
            {{ session('success') }}
        </div>
    @endif

    {{-- UNDUH PER ORANG --}}
    <div class="unduh-card">
        <div class="unduh-icon">
            <i class="fas fa-user"></i>
        </div>

        <div class="unduh-info">
            <h5>Unduh Surat Per Orang</h5>
            <p>Unduh seluruh surat berdasarkan pegawai yang dipilih.</p>
        </div>

        <button type="button" class="unduh-action"
            onclick="bukaForm('formOrang')">
            Pilih <i class="fas fa-chevron-down"></i>
        </button>

        <form class="unduh-form" id="formOrang"
              method="GET"
              action="{{ route('admin.unduh-surat.orang') }}">

            <label>Nama Pegawai</label>
            <select name="pegawai_id" required>
                <option value="">-- Pilih Pegawai --</option>
                @foreach($pegawaiList as $pegawai)
                    <option value="{{ $pegawai->id }}">
                        {{ $pegawai->nama }}
                    </option>
                @endforeach
            </select>

            <label>Jenis Surat</label>
            <select name="jenis" required>
                <option value="semua">Semua Jenis Surat</option>
                <option value="surat_tugas">Surat Tugas</option>
                <option value="perjalanan_dinas">Surat Perjalanan Dinas (SPD)</option>
                <option value="hasil_pyd">Hasil PYD</option>
                <option value="laporan_hasil">Laporan Hasil</option>
            </select>

            <button type="submit" class="btn-unduh">
                <i class="fas fa-download"></i> Unduh Surat
            </button>
        </form>
    </div>

    {{-- UNDUH BULAN --}}
    <div class="unduh-card">
        <div class="unduh-icon">
            <i class="fas fa-calendar-alt"></i>
        </div>

        <div class="unduh-info">
            <h5>Unduh Surat Bulan Tertentu</h5>
            <p>Unduh surat dari seluruh jadwal pada bulan yang dipilih.</p>
        </div>

        <button type="button" class="unduh-action"
            onclick="bukaForm('formBulan')">
            Pilih <i class="fas fa-chevron-down"></i>
        </button>

        <form class="unduh-form" id="formBulan"
              method="GET"
              action="{{ route('admin.unduh-surat.bulan') }}">

            <label>Pilih Bulan</label>
            <input type="month" name="bulan"
                   value="{{ now()->format('Y-m') }}" required>

            <label>Jenis Surat</label>
            <select name="jenis" required>
                <option value="semua">Semua Jenis Surat</option>
                <option value="surat_tugas">Surat Tugas</option>
                <option value="perjalanan_dinas">Surat Perjalanan Dinas (SPD)</option>
                <option value="hasil_pyd">Hasil PYD</option>
                <option value="laporan_hasil">Laporan Hasil</option>
            </select>

            <button type="submit" class="btn-unduh">
                <i class="fas fa-download"></i> Unduh Surat
            </button>
        </form>
    </div>

    {{-- UNDUH TAHUN --}}
    <div class="unduh-card">
        <div class="unduh-icon">
            <i class="fas fa-calendar-check"></i>
        </div>

        <div class="unduh-info">
            <h5>Unduh Surat Tahun Tertentu</h5>
            <p>Unduh surat dari seluruh jadwal dalam satu tahun.</p>
        </div>

        <button type="button" class="unduh-action"
            onclick="bukaForm('formTahun')">
            Pilih <i class="fas fa-chevron-down"></i>
        </button>

        <form class="unduh-form" id="formTahun"
              method="GET"
              action="{{ route('admin.unduh-surat.tahun') }}">

            <label>Pilih Tahun</label>
            <input type="number" name="tahun"
                   value="{{ now()->year }}"
                   min="2000" max="2100" required>

            <label>Jenis Surat</label>
            <select name="jenis" required>
                <option value="semua">Semua Jenis Surat</option>
                <option value="surat_tugas">Surat Tugas</option>
                <option value="perjalanan_dinas">Surat Perjalanan Dinas (SPD)</option>
                <option value="hasil_pyd">Hasil PYD</option>
                <option value="laporan_hasil">Laporan Hasil</option>
            </select>

            <button type="submit" class="btn-unduh">
                <i class="fas fa-download"></i> Unduh Surat
            </button>
        </form>
    </div>

</div>

<script>
    function bukaForm(id) {
        const form = document.getElementById(id);
        const sedangTerbuka = form.classList.contains('active');

        document.querySelectorAll('.unduh-form').forEach(function(item) {
            item.classList.remove('active');
        });

        if (!sedangTerbuka) {
            form.classList.add('active');
        }
    }
</script>

@endsection
