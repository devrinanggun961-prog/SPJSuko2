
@extends('layouts.admin')

@section('title', 'Tambah Jadwal Kegiatan')
@section('page-title', 'Tambah Jadwal Kegiatan')

@section('content')

<style>
    .form-card {
        background: #fff;
        border-radius: 12px;
        padding: 25px;
        box-shadow: 0 3px 15px rgba(0,0,0,.05);
        max-width: 1100px;
        margin: auto;
    }

    .form-grid {
        display: grid;
        grid-template-columns: 1fr 1fr;
        gap: 18px;
    }

    .form-group {
        margin-bottom: 18px;
    }

    .form-group.full {
        grid-column: 1 / -1;
    }

    .form-group label {
        display: block;
        font-weight: 600;
        margin-bottom: 8px;
        color: #334155;
    }

    .form-control {
        width: 100%;
        padding: 11px 13px;
        border: 1px solid #d5dce5;
        border-radius: 7px;
        box-sizing: border-box;
        font-size: 14px;
        background: white;
    }

    .form-control:focus {
        outline: none;
        border-color: #17633f;
        box-shadow: 0 0 0 3px rgba(23,99,63,.10);
    }

    .pegawai-list {
        display: grid;
        grid-template-columns: 1fr 1fr;
        gap: 10px;
        max-height: 250px;
        overflow-y: auto;
        padding: 12px;
        border: 1px solid #d5dce5;
        border-radius: 8px;
        margin-top: 10px;
    }

    .pegawai-item {
        padding: 9px;
        background: #f8fafc;
        border-radius: 6px;
        display: flex;
        gap: 8px;
        align-items: center;
        cursor: pointer;
    }

    .pegawai-item:hover {
        background: #eaf2fa;
    }

    .lokasi-info {
        display: none;
        margin-top: 10px;
        padding: 11px 13px;
        border-radius: 7px;
        background: #f0fdf4;
        border: 1px solid #bbf7d0;
        color: #166534;
        font-size: 13px;
        font-weight: 600;
    }

    .lokasi-info.tampil {
        display: block;
    }

    .form-help {
        color: #64748b;
        font-size: 12px;
        margin-top: 6px;
        display: block;
    }

    .error-text {
        color: #dc2626;
        font-size: 13px;
        margin-top: 5px;
    }

    .form-actions {
        display: flex;
        justify-content: flex-end;
        gap: 10px;
        margin-top: 25px;
    }

    .btn-kembali,
    .btn-simpan {
        padding: 11px 18px;
        border: none;
        border-radius: 7px;
        text-decoration: none;
        cursor: pointer;
        font-weight: 600;
    }

    .btn-kembali {
        background: #e5e7eb;
        color: #334155;
    }

    .btn-simpan {
        background: #17633f;
        color: white;
    }

    .btn-simpan:hover {
        background: #125232;
    }

    @media(max-width: 700px) {
        .form-grid,
        .pegawai-list {
            grid-template-columns: 1fr;
        }

        .form-card {
            padding: 16px;
        }
    }
</style>

<div class="content">

    <h2>📅 Tambah Jadwal Kegiatan</h2>

    <p>
        Masukkan informasi kegiatan dan pegawai yang bertugas.
        Surat akan dibuat otomatis setelah jadwal disimpan.
    </p>

    <div class="form-card">

        <form id="formJadwal"
              action="{{ route('admin.jadwal-pegawai.store') }}"
              method="POST">

            @csrf

            {{-- JENIS SURAT OTOMATIS --}}
            <input type="hidden"
                   name="jenis_keperluan"
                   value="surat_tugas">

            <input type="hidden"
                   name="status"
                   value="terjadwal">

            <input type="hidden"
                   name="shift"
                   id="shift"
                   value="{{ old('shift', $shift) }}">

            <input type="hidden"
                   name="maksud"
                   value="">

            <div class="form-grid">

                {{-- NOMOR SURAT --}}
                <div class="form-group full">

                    <label>Nomor Surat *</label>

                    <input type="text"
                           name="keterangan"
                           class="form-control"
                           value="{{ old('keterangan') }}"
                           placeholder="Contoh: 800.1.11.1/001/PKM.SKH2"
                           required>

                    @error('keterangan')
                        <div class="error-text">{{ $message }}</div>
                    @enderror

                </div>

                {{-- PEGAWAI --}}
                <div class="form-group full">

                    <label>Nama Pegawai yang Bertugas *</label>

                    <input type="text"
                           id="cariPegawai"
                           class="form-control"
                           placeholder="🔍 Cari nama pegawai...">

                    <div class="pegawai-list" id="pegawaiList">

                        @foreach($pegawaiList as $pegawai)

                            <label class="pegawai-item">

                                <input type="checkbox"
                                       name="pegawai_ids[]"
                                       value="{{ $pegawai->id }}"
                                       @checked(
                                           in_array(
                                               $pegawai->id,
                                               old(
                                                   'pegawai_ids',
                                                   $pegawaiId ? [$pegawaiId] : []
                                               )
                                           )
                                       )>

                                <span>{{ $pegawai->nama }}</span>

                            </label>

                        @endforeach

                    </div>

                    @error('pegawai_ids')
                        <div class="error-text">{{ $message }}</div>
                    @enderror

                    <small class="form-help">
                        Centang satu atau beberapa pegawai yang bertugas.
                    </small>

                </div>

                {{-- NAMA KEGIATAN --}}
                <div class="form-group full">

                    <label>Nama Kegiatan / Untuk *</label>

                    <textarea name="nama_kegiatan"
                              class="form-control"
                              rows="3"
                              placeholder="Masukkan nama kegiatan..."
                              required>{{ old('nama_kegiatan') }}</textarea>

                    @error('nama_kegiatan')
                        <div class="error-text">{{ $message }}</div>
                    @enderror

                </div>

                {{-- TANGGAL --}}
                <div class="form-group">

                    <label>Tanggal Kegiatan *</label>

                    <input type="date"
                           name="tanggal"
                           class="form-control"
                           value="{{ old('tanggal', $tanggal) }}"
                           required>

                    @error('tanggal')
                        <div class="error-text">{{ $message }}</div>
                    @enderror

                </div>

                {{-- JAM --}}
                <div class="form-group">

                    <label>Jam Mulai Kegiatan *</label>

                    <input type="time"
                           name="jam"
                           id="jam"
                           class="form-control"
                           value="{{ old('jam') }}"
                           required>

                    <small class="form-help">
                        Shift ditentukan otomatis berdasarkan jam.
                    </small>

                    @error('jam')
                        <div class="error-text">{{ $message }}</div>
                    @enderror

                </div>

                {{-- LOKASI --}}
                <div class="form-group full">

                    <label for="lokasi_pilihan">
                        Lokasi Kegiatan *
                    </label>

                    {{-- PILIH DESA / SEKOLAH / LAINNYA --}}
                    <select id="lokasi_pilihan"
                            class="form-control">

                        <option value="">
                            -- Pilih Desa, Sekolah, atau Lainnya --
                        </option>

                        <optgroup label="Desa">

                            <option value="desa:Tlogo">Desa Tlogo</option>
                            <option value="desa:Pucungwetan">Desa Pucungwetan</option>
                            <option value="desa:Pulus">Desa Pulus</option>
                            <option value="desa:Kalibening">Desa Kalibening</option>
                            <option value="desa:Garunglor">Desa Garunglor</option>
                            <option value="desa:Kajeksan">Desa Kajeksan</option>
                            <option value="desa:Kupangan">Desa Kupangan</option>

                        </optgroup>

                        <optgroup label="Sekolah">

                            <option value="SDN 01 Tlogo">SDN 01 Tlogo</option>
                            <option value="SDN 02 Tlogo">SDN 02 Tlogo</option>
                            <option value="SDN 03 Tlogo">SDN 03 Tlogo</option>
                            <option value="SDN 01 Pucungwetan">SDN 01 Pucungwetan</option>
                            <option value="SDN 02 Pucungwetan">SDN 02 Pucungwetan</option>
                            <option value="SDN Pulus">SDN Pulus</option>
                            <option value="SDN 01 Kalibening">SDN 01 Kalibening</option>
                            <option value="SDN 02 Kalibening">SDN 02 Kalibening</option>
                            <option value="SDN 01 Garunglor">SDN 01 Garunglor</option>
                            <option value="SDN 02 Garunglor">SDN 02 Garunglor</option>
                            <option value="SDN Kajeksan">SDN Kajeksan</option>
                            <option value="SDN Kupangan">SDN Kupangan</option>

                            <option value="SMP N 3 Sukoharjo">SMP N 3 Sukoharjo</option>
                            <option value="SMP N 4 Satu Atap Sukoharjo">SMP N 4 Satu Atap Sukoharjo</option>
                            <option value="MTs Al Fikri Sukoharjo">MTs Al Fikri Sukoharjo</option>
                            <option value="MA Andalusia">MA Andalusia</option>

                            <option value="TK Melati Kupangan">TK Melati Kupangan</option>
                            <option value="TK Kalibening 2">TK Kalibening 2</option>
                            <option value="TK Pertiwi 1 Tlogo">TK Pertiwi 1 Tlogo</option>
                            <option value="TK Pertiwi 2 Tlogo">TK Pertiwi 2 Tlogo</option>
                            <option value="TK Pertiwi 3 Tlogo">TK Pertiwi 3 Tlogo</option>
                            <option value="TK Tunas Harapan Kalibening">TK Tunas Harapan Kalibening</option>
                            <option value="TK Setyarini Pucungwetan">TK Setyarini Pucungwetan</option>
                            <option value="TK Setiabudi Kajeksan">TK Setiabudi Kajeksan</option>
                            <option value="TK Garunglor 1">TK Garunglor 1</option>
                            <option value="TK Garunglor 2">TK Garunglor 2</option>
                            <option value="TK Pertiwi Pulus">TK Pertiwi Pulus</option>

                            <option value="RA Masyitoh Kalibening">RA Masyitoh Kalibening</option>
                            <option value="RA Masyitoh Banaran">RA Masyitoh Banaran</option>

                            <option value="PAUD Melati Kupangan">PAUD Melati Kupangan</option>
                            <option value="PAUD Tunas Bangsa Tlogo">PAUD Tunas Bangsa Tlogo</option>
                            <option value="PAUD Mentari Pucungwetan">PAUD Mentari Pucungwetan</option>
                            <option value="PAUD Setiabudi Kajeksan">PAUD Setiabudi Kajeksan</option>
                            <option value="PAUD Pelangiku">PAUD Pelangiku</option>

                            <option value="KB Mutiara Laut Kalibening">KB Mutiara Laut Kalibening</option>
                            <option value="KB Tunas Harapan Kalibening">KB Tunas Harapan Kalibening</option>

                        </optgroup>

                        <option value="__lainnya__">
                            Lainnya (Ketik Lokasi Sendiri)
                        </option>

                    </select>

                    {{-- PILIH DUSUN --}}
                    <div id="dusunContainer"
                         style="display:none; margin-top:15px;">

                        <label for="dusun_pilihan">
                            Pilih Dusun *
                        </label>

                        <select id="dusun_pilihan"
                                class="form-control">

                            <option value="">
                                -- Pilih Dusun --
                            </option>

                        </select>

                    </div>

                    {{-- INPUT LOKASI LAINNYA --}}
                    <div id="lokasiLainnya"
                         style="display:none; margin-top:15px;">

                        <label for="lokasi_manual">
                            Masukkan Lokasi *
                        </label>

                        <input type="text"
                               id="lokasi_manual"
                               class="form-control"
                               placeholder="Masukkan nama lokasi lainnya...">

                    </div>

                    {{-- INPUT LOKASI UNTUK DATABASE --}}
                    <input type="hidden"
                           name="lokasi"
                           id="lokasi"
                           value="{{ old('lokasi') }}">

                    {{-- NOTIFIKASI HIJAU --}}
                    <div class="lokasi-info"
                         id="lokasiInfo"></div>

                    @error('lokasi')
                        <div class="error-text">{{ $message }}</div>
                    @enderror

                    <small class="form-help">
                        Pilih desa untuk menampilkan daftar dusun.
                        Sekolah dapat dipilih langsung. Pilih lainnya
                        jika ingin mengetik lokasi sendiri.
                    </small>

                </div>

            </div>

            {{-- TOMBOL --}}
            <div class="form-actions">

                <a href="{{ route('admin.jadwal-pegawai') }}"
                   class="btn-kembali">
                    Kembali
                </a>

                <button type="submit"
                        class="btn-simpan">
                    💾 Simpan Jadwal
                </button>

            </div>

        </form>

    </div>

</div>

<script>
document.addEventListener('DOMContentLoaded', function () {

    // ======================================
    // PENCARIAN PEGAWAI
    // ======================================

    const cariPegawai = document.getElementById('cariPegawai');

    cariPegawai.addEventListener('input', function () {

        const kata = this.value.toLowerCase();

        document.querySelectorAll('.pegawai-item').forEach(function (item) {

            item.style.display =
                item.textContent.toLowerCase().includes(kata)
                    ? 'flex'
                    : 'none';

        });

    });


    // ======================================
    // SHIFT OTOMATIS
    // ======================================

    const jam = document.getElementById('jam');
    const shift = document.getElementById('shift');

    function updateShift() {

        if (!jam.value) return;

        const jamMulai = parseInt(
            jam.value.split(':')[0],
            10
        );

        shift.value = jamMulai < 12 ? 'Pagi' : 'Siang';

    }

    jam.addEventListener('change', updateShift);

    updateShift();


    // ======================================
    // DATA LOKASI DAN DUSUN
    // ======================================

    const pilihanLokasi = document.getElementById('lokasi_pilihan');
    const inputLokasi = document.getElementById('lokasi');

    const dusunContainer = document.getElementById('dusunContainer');
    const pilihanDusun = document.getElementById('dusun_pilihan');

    const lokasiLainnya = document.getElementById('lokasiLainnya');
    const lokasiManual = document.getElementById('lokasi_manual');

    const lokasiInfo = document.getElementById('lokasiInfo');

    const daftarDusun = {

        Tlogo: [
            'Tlogo',
            'Gudang',
            'Tugon',
            'Tiyoso',
            'Plintaran'
        ],

        Pucungwetan: [
            'Pandaklor',
            'Pandakkidul',
            'Pucungwetan',
            'Kalimangli'
        ],

        Pulus: [
            'Tlodas',
            'Pulus'
        ],

        Kalibening: [
            'Tembok',
            'Lamuk',
            'Kalibening',
            'Prumasan'
        ],

        Garunglor: [
            'Karang Tengah',
            'Kalisalak',
            'Munggangsari'
        ],

        Kajeksan: [
            'Kajeksan',
            'Wanalaga',
            'Slatri',
            'Banaran'
        ],

        Kupangan: [
            'Kupangan',
            'Kedawung'
        ]

    };


    // ======================================
    // NOTIFIKASI LOKASI
    // ======================================

    function tampilkanInfo(teks) {

        lokasiInfo.textContent = '✓ Lokasi terpilih: ' + teks;

        lokasiInfo.classList.add('tampil');

    }

    function sembunyikanInfo() {

        lokasiInfo.textContent = '';

        lokasiInfo.classList.remove('tampil');

    }


    // ======================================
    // RESET PILIHAN LOKASI
    // ======================================

    function resetPilihanLokasi() {

        dusunContainer.style.display = 'none';

        pilihanDusun.innerHTML =
            '<option value="">-- Pilih Dusun --</option>';

        lokasiLainnya.style.display = 'none';

        lokasiManual.value = '';

        inputLokasi.value = '';

        sembunyikanInfo();

    }


    // ======================================
    // ISI DROPDOWN DUSUN
    // ======================================

    function isiDaftarDusun(desa, dusunTerpilih = '') {

        pilihanDusun.innerHTML =
            '<option value="">-- Pilih Dusun --</option>';

        if (!daftarDusun[desa]) return;

        daftarDusun[desa].forEach(function (dusun) {

            const option = document.createElement('option');

            option.value = dusun;
            option.textContent = 'Dusun ' + dusun;

            pilihanDusun.appendChild(option);

        });

        pilihanDusun.value = dusunTerpilih;

        dusunContainer.style.display = 'block';

    }


    // ======================================
    // PILIH DESA / SEKOLAH / LAINNYA
    // ======================================

    pilihanLokasi.addEventListener('change', function () {

        const value = this.value;

        resetPilihanLokasi();

        if (!value) return;


        // JIKA MEMILIH DESA
        if (value.startsWith('desa:')) {

            const desa = value.replace('desa:', '');

            isiDaftarDusun(desa);

            return;

        }


        // JIKA MEMILIH LAINNYA
        if (value === '__lainnya__') {

            lokasiLainnya.style.display = 'block';

            lokasiManual.focus();

            return;

        }


        // JIKA MEMILIH SEKOLAH
        inputLokasi.value = value;

        tampilkanInfo(value);

    });


    // ======================================
    // PILIH DUSUN
    // ======================================

    pilihanDusun.addEventListener('change', function () {

        const desa = pilihanLokasi.value.replace('desa:', '');

        const dusun = this.value;

        if (!dusun) {

            inputLokasi.value = '';

            sembunyikanInfo();

            return;

        }

        inputLokasi.value =
            'Dusun ' + dusun + ', Desa ' + desa;

        tampilkanInfo(inputLokasi.value);

    });


    // ======================================
    // INPUT LOKASI MANUAL
    // ======================================

    lokasiManual.addEventListener('input', function () {

        const nilai = this.value.trim();

        inputLokasi.value = nilai;

        if (nilai) {

            tampilkanInfo(nilai);

        } else {

            sembunyikanInfo();

        }

    });


    // ======================================
    // MEMULIHKAN LOKASI LAMA
    // JIKA VALIDASI FORM GAGAL
    // ======================================

    function pulihkanLokasi() {

        const lokasiLama = inputLokasi.value.trim();

        if (!lokasiLama) return;

        let ditemukan = false;


        // PERIKSA FORMAT DUSUN
        const cocokDusun = lokasiLama.match(
            /^Dusun (.+), Desa (.+)$/
        );

        if (cocokDusun) {

            const namaDusun = cocokDusun[1];
            const namaDesa = cocokDusun[2];

            if (
                daftarDusun[namaDesa] &&
                daftarDusun[namaDesa].includes(namaDusun)
            ) {

                pilihanLokasi.value = 'desa:' + namaDesa;

                isiDaftarDusun(namaDesa, namaDusun);

                ditemukan = true;

            }

        }


        // PERIKSA FORMAT LOKASI LAMA TANPA KOMA
        if (!ditemukan) {

            const cocokLama = lokasiLama.match(
                /^Dusun (.+) Desa (.+)$/
            );

            if (cocokLama) {

                const namaDusun = cocokLama[1];
                const namaDesa = cocokLama[2];

                if (
                    daftarDusun[namaDesa] &&
                    daftarDusun[namaDesa].includes(namaDusun)
                ) {

                    pilihanLokasi.value = 'desa:' + namaDesa;

                    isiDaftarDusun(namaDesa, namaDusun);

                    inputLokasi.value =
                        'Dusun ' + namaDusun + ', Desa ' + namaDesa;

                    ditemukan = true;

                }

            }

        }


        // PERIKSA LOKASI SEKOLAH
        if (!ditemukan) {

            const opsi = Array.from(pilihanLokasi.options).find(
                option => option.value === lokasiLama
            );

            if (opsi) {

                pilihanLokasi.value = lokasiLama;

                ditemukan = true;

            }

        }


        // JIKA BUKAN DESA/DUSUN/SEKOLAH,
        // MAKA DIANGGAP LOKASI MANUAL
        if (!ditemukan) {

            pilihanLokasi.value = '__lainnya__';

            lokasiLainnya.style.display = 'block';

            lokasiManual.value = lokasiLama;

        }


        tampilkanInfo(inputLokasi.value);

    }

    pulihkanLokasi();


    // ======================================
    // VALIDASI FORM SEBELUM SIMPAN
    // ======================================

    const form = document.getElementById('formJadwal');

    form.addEventListener('submit', function (event) {

        const pegawaiDipilih = document.querySelectorAll(
            'input[name="pegawai_ids[]"]:checked'
        );

        if (pegawaiDipilih.length === 0) {

            event.preventDefault();

            alert('Silakan pilih minimal satu pegawai.');

            cariPegawai.focus();

            return;

        }


        if (!inputLokasi.value.trim()) {

            event.preventDefault();

            alert(
                'Silakan pilih desa dan dusun, sekolah, atau isi lokasi lainnya.'
            );

            pilihanLokasi.focus();

            return;

        }

    });

});
</script>

@endsection
