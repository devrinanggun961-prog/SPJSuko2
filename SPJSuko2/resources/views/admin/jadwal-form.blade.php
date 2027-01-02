
@extends('layouts.admin')

@php
    $isEdit = isset($kegiatan) && $kegiatan !== null;
    $judulForm = $isEdit ? 'Edit Jadwal Kegiatan' : 'Tambah Jadwal Kegiatan';
    $pegawaiDefault = $isEdit ? ($pegawaiTerpilih ?? []) : ($pegawaiId ? [$pegawaiId] : []);
    $alatAngkutLama = $detailSurat->alat_angkut ?? ($isEdit ? 'Kendaraan Umum' : '');
    $pilihanAngkut = in_array($alatAngkutLama, ['Kendaraan Dinas', 'Kendaraan Pribadi'], true)
        ? $alatAngkutLama : ($alatAngkutLama !== '' ? 'Lainnya' : '');
    $pilihanAngkut = old('alat_angkut_pilihan', $pilihanAngkut);
    $angkutLainnya = old('alat_angkut_lainnya', in_array($alatAngkutLama, ['Kendaraan Dinas', 'Kendaraan Pribadi'], true) ? '' : $alatAngkutLama);
    $detailSpd = json_decode((string) ($detailSurat->detail_spd ?? ''), true);
    $detailSpd = is_array($detailSpd) ? $detailSpd : [];
    $pegawaiDipilih = array_map('strval', (array) old(
        'pegawai_ids',
        session()->hasOldInput() ? [] : $pegawaiDefault
    ));
@endphp

@section('title', $judulForm)
@section('page-title', $judulForm)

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

    .bagian-surat {
        border: 1px solid #d5dce5;
        border-radius: 10px;
        margin: 0 0 24px;
        padding: 20px;
        min-width: 0;
    }

    .bagian-surat legend {
        color: #fff;
        background: #1e5b91;
        border-radius: 6px;
        padding: 8px 14px;
        font-weight: 700;
        font-size: 16px;
    }

    .bagian-surat .form-group:last-child {
        margin-bottom: 0;
    }

    .surat-note {
        margin: 0 0 16px;
        color: #526579;
        font-size: 13px;
    }

    .dasar-input { resize: vertical; min-height: 90px; }

    .dasar-label-row {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 10px;
        flex-wrap: wrap;
        margin-bottom: 6px;
    }
    .dasar-label-row label { margin: 0; }
    .btn-tetapkan-dasar {
        display: inline-flex;
        align-items: center;
        gap: 6px;
        padding: 6px 11px;
        border: 1px solid #a9d9bb;
        background: #eaf7ef;
        color: #166534;
        border-radius: 6px;
        font-size: 12px;
        font-weight: 700;
        cursor: pointer;
    }
    .btn-tetapkan-dasar:hover { background: #d9f2e3; }
    .btn-tetapkan-dasar:disabled { opacity: .6; cursor: wait; }
    .status-dasar { font-size: 12px; color: #166534; margin: 3px 0 8px; }
    .status-dasar[data-error="true"] { color: #b91c1c; }
    .status-dasar:empty { display: none; }


    .spd-subjudul {
        grid-column: 1 / -1;
        color: #1e5b91;
        font-weight: 700;
        font-size: 14px;
        border-bottom: 1px solid #d5dce5;
        padding-bottom: 8px;
        margin: 0;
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

    .lokasi-search-wrap {
        position: relative;
    }

    .lokasi-dropdown {
        display: none;
        position: absolute;
        top: calc(100% + 5px);
        left: 0;
        right: 0;
        max-height: 280px;
        overflow-y: auto;
        background: white;
        border: 1px solid #d5dce5;
        border-radius: 8px;
        box-shadow: 0 8px 20px rgba(0,0,0,.12);
        z-index: 1000;
    }

    .lokasi-dropdown.tampil {
        display: block;
    }

    .lokasi-group-title {
        padding: 10px 13px;
        background: #eef3f8;
        color: #123b64;
        font-size: 12px;
        font-weight: 700;
    }

    .lokasi-option {
        display: block;
        width: 100%;
        padding: 11px 13px;
        border: none;
        border-bottom: 1px solid #eee;
        background: white;
        text-align: left;
        cursor: pointer;
        color: #334155;
        font-size: 14px;
    }

    .lokasi-option:hover {
        background: #eaf2fa;
        color: #123b64;
    }

    .lokasi-info {
        margin-top: 10px;
        padding: 10px 12px;
        border-radius: 7px;
        background: #f0fdf4;
        color: #166534;
        font-size: 13px;
        display: none;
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

    .error-text {
        color: #dc2626;
        font-size: 13px;
        margin-top: 5px;
    }

    .form-help {
        color: #64748b;
        font-size: 12px;
        margin-top: 6px;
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

    <h2>📅 {{ $judulForm }}</h2>

    <p>
        @if($isEdit)
            Ubah informasi kegiatan atau pegawai yang bertugas. Data surat mengikuti perubahan setelah disimpan.
        @else
            Masukkan informasi kegiatan dan pegawai yang bertugas.
            Surat Tugas, SPPD (depan dan belakang), dan Laporan Hasil akan tersedia otomatis setelah jadwal disimpan.
        @endif
    </p>

    <div class="form-card">

        <form id="formJadwal"
              action="{{ $isEdit ? route('admin.jadwal-pegawai.update', $kegiatan->id) : route('admin.jadwal-pegawai.store') }}"
              method="POST">

            @csrf

            @if($isEdit)
                @method('PUT')
            @endif

            @if($errors->any())
                <div role="alert" style="color:#991b1b;background:#fef2f2;border:1px solid #fecaca;padding:12px 16px;margin-bottom:18px;border-radius:8px;">
                    <strong>Periksa kembali data jadwal:</strong>
                    <ul style="margin:6px 0 0;padding-left:20px;">
                        @foreach($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            {{-- JENIS SURAT OTOMATIS --}}
            <input type="hidden"
                   name="jenis_keperluan"
                   value="{{ old('jenis_keperluan', $kegiatan->jenis_keperluan ?? 'surat_tugas') }}">

            <input type="hidden"
                   name="status"
                   value="{{ old('status', $kegiatan->status ?? 'terjadwal') }}">

            <input type="hidden"
                   name="shift"
                   id="shift"
                   value="{{ old('shift', $shift) }}">

            <input type="hidden"
                   name="maksud"
                   value="{{ old('maksud', $kegiatan->maksud ?? '') }}">

            <input type="hidden" name="detail_dokumen" value="1">

            <fieldset class="bagian-surat">
                <legend>Surat Tugas</legend>
                <p class="surat-note">Identitas kegiatan berikut juga otomatis digunakan pada SPD dan Laporan Hasil.</p>
            <div class="form-grid">

                {{-- NOMOR SURAT --}}
                <div class="form-group full">

                    <label>Nomor Surat *</label>

                    <input type="text"
                           name="keterangan"
                           class="form-control"
                           value="{{ old('keterangan', $nomorSurat ?? '') }}"
                           placeholder="Contoh: 800.1.11.1/001/PKM.SKH2"
                           required>

                    @error('keterangan')
                        <div class="error-text">{{ $message }}</div>
                    @enderror

                </div>


                <div class="form-group full">
                    <label for="tanggal_surat">Tanggal Surat Dibuat *</label>
                    <input type="date" name="tanggal_surat" id="tanggal_surat" class="form-control"
                           value="{{ old('tanggal_surat', isset($detailSurat->tanggal_surat) ? substr((string) $detailSurat->tanggal_surat, 0, 10) : ($isEdit ? '' : now('Asia/Jakarta')->toDateString())) }}" required>
                    <small class="form-help">Tanggal ini dicantumkan setelah tulisan Wonosobo pada tanda tangan Surat Tugas dan SPD.</small>
                    @error('tanggal_surat') <div class="error-text">{{ $message }}</div> @enderror
                </div>

                @foreach(['A', 'B', 'C'] as $poin)
                    <div class="form-group full">
                        @if($poin === 'A')
                            <div class="dasar-label-row">
                                <label for="dasar_a">Dasar A *</label>
                                <button type="button" id="tetapkanDasar" class="btn-tetapkan-dasar"
                                        title="Tetapkan isi Dasar A, B, dan C sebagai bawaan jadwal baru"
                                        aria-label="Tetapkan Dasar A, B, dan C">
                                    <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                        <path d="M16 9V4h1a1 1 0 0 0 0-2H7a1 1 0 0 0 0 2h1v5a4 4 0 0 1-4 4v2h16v-2a4 4 0 0 1-4-4Z"/>
                                        <path d="M12 15v7"/>
                                    </svg>
                                    Tetapkan
                                </button>
                            </div>
                            <div id="statusDasar" class="status-dasar" role="status" aria-live="polite"></div>
                        @else
                            <label for="dasar_{{ strtolower($poin) }}">Dasar {{ $poin }} *</label>
                        @endif
                        <textarea id="dasar_{{ strtolower($poin) }}" name="dasar_{{ strtolower($poin) }}" class="form-control dasar-input" rows="3" maxlength="500" required>{{ old('dasar_' . strtolower($poin), $dasarSurat[$poin] ?? '') }}</textarea>
                        @error('dasar_' . strtolower($poin)) <div class="error-text">{{ $message }}</div> @enderror
                    </div>
                @endforeach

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
                                       @checked(in_array((string) $pegawai->id, $pegawaiDipilih, true))>

                                <span>{{ $pegawai->nama }}</span>

                            </label>

                        @endforeach

                    </div>

                    @error('pegawai_ids')
                        <div class="error-text">{{ $message }}</div>
                    @enderror

                    <div class="form-help">
                        Centang satu atau beberapa pegawai yang bertugas.
                    </div>

                </div>


                {{-- NAMA KEGIATAN --}}
                <div class="form-group full">

                    <label>Nama Kegiatan / Untuk *</label>

                    <textarea name="nama_kegiatan"
                              class="form-control"
                              rows="3"
                              placeholder="Masukkan nama kegiatan..."
                              required>{{ old('nama_kegiatan', $kegiatan->nama_kegiatan ?? '') }}</textarea>

                    @error('nama_kegiatan')
                        <div class="error-text">{{ $message }}</div>
                    @enderror

                </div>


                {{-- TANGGAL --}}
                <div class="form-group">

                    <label>Tanggal Pelaksanaan *</label>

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
                           value="{{ old('jam', substr((string) ($kegiatan->jam ?? ''), 0, 5)) }}"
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

                    <label>Lokasi Kegiatan *</label>

                    <select id="lokasi_pilihan" class="form-control" required>
                        <option value="">-- Pilih Desa, Sekolah, atau Lainnya --</option>

                        <optgroup label="Desa">

                            <option value="Tlogo">Desa Tlogo</option>

                            <option value="Pucungwetan">
                                Desa Pucungwetan
                            </option>

                            <option value="Pulus">Desa Pulus</option>

                            <option value="Kalibening">
                                Desa Kalibening
                            </option>

                            <option value="Garunglor">
                                Desa Garunglor
                            </option>

                            <option value="Kajeksan">
                                Desa Kajeksan
                            </option>

                            <option value="Kupangan">Desa Kupangan</option>

                        </optgroup>


                        <optgroup label="Sekolah">

                            <option value="SDN 01 Tlogo">SDN 01 Tlogo</option>
                            <option value="SDN 02 Tlogo">SDN 02 Tlogo</option>
                            <option value="SDN 03 Tlogo">SDN 03 Tlogo</option>

                            <option value="SDN 01 Pucungwetan">
                                SDN 01 Pucungwetan
                            </option>

                            <option value="SDN 02 Pucungwetan">
                                SDN 02 Pucungwetan
                            </option>

                            <option value="SDN Pulus">SDN Pulus</option>

                            <option value="SDN 01 Kalibening">
                                SDN 01 Kalibening
                            </option>

                            <option value="SDN 02 Kalibening">
                                SDN 02 Kalibening
                            </option>

                            <option value="SDN 01 Garunglor">
                                SDN 01 Garunglor
                            </option>

                            <option value="SDN 02 Garunglor">
                                SDN 02 Garunglor
                            </option>

                            <option value="SDN Kajeksan">SDN Kajeksan</option>
                            <option value="SDN Kupangan">SDN Kupangan</option>

                            <option value="SMP N 3 Sukoharjo">
                                SMP N 3 Sukoharjo
                            </option>

                            <option value="SMP N 4 Satu Atap Sukoharjo">
                                SMP N 4 Satu Atap Sukoharjo
                            </option>

                            <option value="MTs Al Fikri Sukoharjo">
                                MTs Al Fikri Sukoharjo
                            </option>

                            <option value="MA Andalusia">MA Andalusia</option>

                            <option value="TK Melati Kupangan">
                                TK Melati Kupangan
                            </option>

                            <option value="TK Kalibening 2">
                                TK Kalibening 2
                            </option>

                            <option value="TK Pertiwi 1 Tlogo">
                                TK Pertiwi 1 Tlogo
                            </option>

                            <option value="TK Pertiwi 2 Tlogo">
                                TK Pertiwi 2 Tlogo
                            </option>

                            <option value="TK Pertiwi 3 Tlogo">
                                TK Pertiwi 3 Tlogo
                            </option>

                            <option value="TK Tunas Harapan Kalibening">
                                TK Tunas Harapan Kalibening
                            </option>

                            <option value="TK Setyarini Pucungwetan">
                                TK Setyarini Pucungwetan
                            </option>

                            <option value="TK Setiabudi Kajeksan">
                                TK Setiabudi Kajeksan
                            </option>

                            <option value="TK Garunglor 1">
                                TK Garunglor 1
                            </option>

                            <option value="TK Garunglor 2">
                                TK Garunglor 2
                            </option>

                            <option value="TK Pertiwi Pulus">
                                TK Pertiwi Pulus
                            </option>

                            <option value="RA Masyitoh Kalibening">
                                RA Masyitoh Kalibening
                            </option>

                            <option value="RA Masyitoh Banaran">
                                RA Masyitoh Banaran
                            </option>

                            <option value="PAUD Melati Kupangan">
                                PAUD Melati Kupangan
                            </option>

                            <option value="PAUD Tunas Bangsa Tlogo">
                                PAUD Tunas Bangsa Tlogo
                            </option>

                            <option value="PAUD Mentari Pucungwetan">
                                PAUD Mentari Pucungwetan
                            </option>

                            <option value="PAUD Setiabudi Kajeksan">
                                PAUD Setiabudi Kajeksan
                            </option>

                            <option value="PAUD Pelangiku">
                                PAUD Pelangiku
                            </option>

                            <option value="KB Mutiara Laut Kalibening">
                                KB Mutiara Laut Kalibening
                            </option>

                            <option value="KB Tunas Harapan Kalibening">
                                KB Tunas Harapan Kalibening
                            </option>

                        </optgroup>

                        <optgroup label="Lainnya">

                            <option value="__lainnya__">
                                Lokasi lainnya
                            </option>

                        </optgroup>

                    </select>

                    {{-- PILIH DUSUN --}}
                    <div id="dusunContainer"
                         style="display:none; margin-top:15px;">

                        <label>Pilih Dusun *</label>

                        <select id="dusun_pilihan"
                                class="form-control">

                            <option value="">Pilih dusun</option>

                        </select>

                    </div>


                    {{-- INPUT LOKASI YANG DIKIRIM --}}
                    <input type="hidden"
                           name="lokasi"
                           id="lokasi"
                           value="{{ old('lokasi', $kegiatan->lokasi ?? '') }}">

                    {{-- LOKASI LAINNYA --}}
                    <div id="lokasiLainnya"
                         style="display:none; margin-top:12px;">

                        <input type="text"
                               id="lokasi_manual"
                               class="form-control"
                               placeholder="Masukkan nama lokasi lainnya">

                    </div>

                    <div class="lokasi-info" id="lokasiInfo"></div>

                    @error('lokasi')
                        <div class="error-text">{{ $message }}</div>
                    @enderror

                    <small class="form-help">
                        Pilih desa untuk menampilkan daftar dusun. Sekolah dapat dipilih langsung. Pilih lainnya jika ingin mengetik lokasi sendiri.
                    </small>

                </div>

            </div>
            </fieldset>

            <fieldset class="bagian-surat">
                <legend>SPD</legend>
                <p class="surat-note">Nama, NIP, pangkat, jabatan, lokasi dan tanggal pelaksanaan mengikuti Surat Tugas.</p>
                <input type="hidden" name="detail_spd_form" value="1">
                @error('detail_spd_form') <div class="error-text">{{ $message }}</div> @enderror
                <div class="form-grid">
                    <div class="form-group full">
                        <label for="alatAngkut">Alat Angkut yang Dipergunakan *</label>
                        <select name="alat_angkut_pilihan" id="alatAngkut" class="form-control" required>
                            <option value="">-- Pilih alat angkut --</option>
                            @foreach(['Kendaraan Dinas', 'Kendaraan Pribadi', 'Lainnya'] as $opsi)
                                <option value="{{ $opsi }}" @selected($pilihanAngkut === $opsi)>{{ $opsi }}</option>
                            @endforeach
                        </select>
                        @error('alat_angkut_pilihan') <div class="error-text">{{ $message }}</div> @enderror
                        <div id="angkutLainnyaWrap" style="margin-top:10px;{{ $pilihanAngkut === 'Lainnya' ? '' : 'display:none;' }}">
                            <label for="alatAngkutLainnya">Jenis Alat Angkut Lainnya *</label>
                            <input type="text" name="alat_angkut_lainnya" id="alatAngkutLainnya" class="form-control"
                                   value="{{ $angkutLainnya }}" maxlength="100" placeholder="Contoh: Kendaraan Umum"
                                   @if($pilihanAngkut === 'Lainnya') required @endif>
                            @error('alat_angkut_lainnya') <div class="error-text">{{ $message }}</div> @enderror
                        </div>
                    </div>
                    <div class="form-group">
                        <label for="tanggal_kembali">Tanggal Harus Kembali / Tiba di Tempat Baru (opsional)</label>
                        <input type="date" name="tanggal_kembali" id="tanggal_kembali" class="form-control"
                               value="{{ old('tanggal_kembali', isset($detailSurat->tanggal_kembali) ? substr((string) $detailSurat->tanggal_kembali, 0, 10) : '') }}">
                        <small class="form-help">Jika kosong, SPD memakai tanggal pelaksanaan dan lama perjalanan 1 hari.</small>
                        @error('tanggal_kembali') <div class="error-text">{{ $message }}</div> @enderror
                    </div>
                    <div class="form-group">
                        <label for="spd_jam_kembali">Jam Kembali (opsional)</label>
                        <input type="time" name="spd_jam_kembali" id="spd_jam_kembali" class="form-control"
                               value="{{ old('spd_jam_kembali', $detailSpd['jam_kembali'] ?? '') }}">
                        @error('spd_jam_kembali') <div class="error-text">{{ $message }}</div> @enderror
                    </div>

                    <h3 class="spd-subjudul">8. Pengikut (opsional)</h3>
                    <div class="form-group">
                        <label for="spd_nama_pengikut">Nama Pengikut</label>
                        <input type="text" id="spd_nama_pengikut" name="spd_nama_pengikut" class="form-control" maxlength="100"
                               value="{{ old('spd_nama_pengikut', $detailSpd['nama_pengikut'] ?? '') }}" placeholder="Nama pengikut">
                        @error('spd_nama_pengikut') <div class="error-text">{{ $message }}</div> @enderror
                    </div>
                    <div class="form-group">
                        <label for="spd_tanggal_lahir">Tanggal Lahir</label>
                        <input type="date" id="spd_tanggal_lahir" name="spd_tanggal_lahir" class="form-control"
                               value="{{ old('spd_tanggal_lahir', $detailSpd['tanggal_lahir'] ?? '') }}">
                        @error('spd_tanggal_lahir') <div class="error-text">{{ $message }}</div> @enderror
                    </div>
                    <div class="form-group full">
                        <label for="spd_keterangan_pengikut">Keterangan Pengikut</label>
                        <input type="text" id="spd_keterangan_pengikut" name="spd_keterangan_pengikut" class="form-control" maxlength="120"
                               value="{{ old('spd_keterangan_pengikut', $detailSpd['keterangan_pengikut'] ?? '') }}" placeholder="Keterangan pengikut (jika ada)">
                        @error('spd_keterangan_pengikut') <div class="error-text">{{ $message }}</div> @enderror
                    </div>

                    <h3 class="spd-subjudul">9. Pembebanan Anggaran (opsional)</h3>
                    <div class="form-group">
                        <label for="spd_instansi">Instansi</label>
                        <input type="text" id="spd_instansi" name="spd_instansi" class="form-control" maxlength="120"
                               value="{{ old('spd_instansi', $detailSpd['instansi'] ?? 'Dinas Kesehatan Kab. Wonosobo') }}" placeholder="Dinas Kesehatan Kab. Wonosobo">
                        <small class="form-help">Jika kosong, tetap menggunakan Dinas Kesehatan Kab. Wonosobo.</small>
                        @error('spd_instansi') <div class="error-text">{{ $message }}</div> @enderror
                    </div>
                    <div class="form-group">
                        <label for="spd_akun">Akun</label>
                        <input type="text" id="spd_akun" name="spd_akun" class="form-control" maxlength="100"
                               value="{{ old('spd_akun', $detailSpd['akun'] ?? '') }}" placeholder="Kode akun">
                        @error('spd_akun') <div class="error-text">{{ $message }}</div> @enderror
                    </div>

                    <h3 class="spd-subjudul">10. Keterangan Lain-lain (opsional)</h3>
                    <div class="form-group full">
                        <label for="spd_keterangan_lain">Keterangan Lain-lain</label>
                        <textarea id="spd_keterangan_lain" name="spd_keterangan_lain" class="form-control" rows="3" maxlength="255"
                                  placeholder="Masukkan keterangan lain jika diperlukan">{{ old('spd_keterangan_lain', $detailSpd['keterangan_lain'] ?? '') }}</textarea>
                        @error('spd_keterangan_lain') <div class="error-text">{{ $message }}</div> @enderror
                    </div>
                </div>
            </fieldset>

            <fieldset class="bagian-surat">
                <legend>Hasil</legend>
                <p class="surat-note">Isi hasil perjalanan dinas setelah kegiatan selesai. Boleh dikosongkan saat membuat jadwal.</p>
                <div class="form-group full">
                    <label for="hasil_perjalanan">Hasil Kegiatan (opsional)</label>
                    <textarea name="hasil_perjalanan" id="hasil_perjalanan" class="form-control" rows="6" maxlength="1500"
                              placeholder="Masukkan hasil pelaksanaan kegiatan...">{{ old('hasil_perjalanan', $detailSurat->hasil_perjalanan ?? '') }}</textarea>
                    @error('hasil_perjalanan') <div class="error-text">{{ $message }}</div> @enderror
                </div>
            </fieldset>

            {{-- TOMBOL --}}
            <div class="form-actions">

                <a href="{{ $isEdit ? route('admin.jadwal-pegawai', ['bulan' => substr($tanggal, 0, 7)]) : route('admin.jadwal-pegawai') }}"
                   class="btn-kembali">
                    Kembali
                </a>

                <button type="submit"
                        class="btn-simpan">
                    💾 {{ $isEdit ? 'Simpan Perubahan' : 'Simpan Jadwal' }}
                </button>

            </div>

        </form>

    </div>

</div>


<script>
document.addEventListener('DOMContentLoaded', function () {

    // ======================================
    // PILIHAN ALAT ANGKUT
    // ======================================
    const alatAngkut = document.getElementById('alatAngkut');
    const alatAngkutLainnya = document.getElementById('alatAngkutLainnya');
    const angkutLainnyaWrap = document.getElementById('angkutLainnyaWrap');

    function tampilkanAlatAngkutLainnya() {
        const lainnya = alatAngkut.value === 'Lainnya';
        angkutLainnyaWrap.style.display = lainnya ? 'block' : 'none';
        alatAngkutLainnya.required = lainnya;
        alatAngkutLainnya.disabled = !lainnya;
    }

    alatAngkut.addEventListener('change', tampilkanAlatAngkutLainnya);
    tampilkanAlatAngkutLainnya();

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
    // DATA LOKASI
    // ======================================

    const pilihanLokasi =
        document.getElementById('lokasi_pilihan');

    const lokasi =
        document.getElementById('lokasi');

    const dusunContainer =
        document.getElementById('dusunContainer');

    const pilihanDusun =
        document.getElementById('dusun_pilihan');

    const lokasiLainnya =
        document.getElementById('lokasiLainnya');

    const lokasiManual =
        document.getElementById('lokasi_manual');

    const lokasiInfo =
        document.getElementById('lokasiInfo');


    // ======================================
    // DAFTAR DUSUN SESUAI GAMBAR
    // ======================================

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
    // PILIH DESA / SEKOLAH
    // ======================================

    function pilihLokasi(value) {

        pilihanLokasi.value = value;

        dusunContainer.style.display = 'none';

        pilihanDusun.innerHTML =
            '<option value="">Pilih dusun</option>';

        lokasiLainnya.style.display = 'none';

        lokasiManual.value = '';

        lokasi.value = '';

        lokasiInfo.style.display = 'none';

        // Jika memilih desa

        if (daftarDusun[value]) {

            dusunContainer.style.display = 'block';

            daftarDusun[value].forEach(function (dusun) {

                const option = document.createElement('option');

                option.value = dusun;

                option.textContent = 'Dusun ' + dusun;

                pilihanDusun.appendChild(option);

            });

            return;

        }


        // Jika memilih lokasi lainnya

        if (value === '__lainnya__') {

            lokasiLainnya.style.display = 'block';

            lokasiManual.focus();

            return;

        }


        // Jika memilih sekolah

        if (!value) return;
        lokasi.value = value;

        tampilkanInfo(value);

    }


    // ======================================
    // PILIH DUSUN
    // ======================================

    pilihanDusun.addEventListener('change', function () {

        const desa = pilihanLokasi.value;

        const dusun = this.value;

        if (!desa || !dusun) {

            lokasi.value = '';

            lokasiInfo.style.display = 'none';

            return;

        }

        lokasi.value =
            'Dusun ' + dusun + ' Desa ' + desa;

        tampilkanInfo(lokasi.value);

    });


    // ======================================
    // LOKASI LAINNYA
    // ======================================

    lokasiManual.addEventListener('input', function () {

        lokasi.value = this.value.trim();

        if (lokasi.value) {

            tampilkanInfo(lokasi.value);

        } else {

            lokasiInfo.style.display = 'none';

        }

    });


    // ======================================
    // INFORMASI LOKASI TERPILIH
    // ======================================

    function tampilkanInfo(teks) {

        lokasiInfo.textContent =
            '✓ Lokasi terpilih: ' + teks;

        lokasiInfo.style.display = 'block';

    }


    // ======================================
    // EVENT PILIH LOKASI
    // ======================================

    pilihanLokasi.addEventListener('change', function () {
        pilihLokasi(this.value);
    });


    // ======================================
    // VALIDASI FORM
    // ======================================

    const form = document.getElementById('formJadwal');

    form.addEventListener('submit', function (event) {

        const pegawaiDipilih =
            document.querySelectorAll(
                'input[name="pegawai_ids[]"]:checked'
            );

        if (pegawaiDipilih.length === 0) {

            event.preventDefault();

            alert('Silakan pilih minimal satu pegawai.');

            cariPegawai.focus();

            return;

        }

        if (!lokasi.value.trim()) {

            event.preventDefault();

            alert(
                'Silakan pilih desa dan dusun, sekolah, atau isi lokasi lainnya.'
            );

            pilihanLokasi.focus();

            return;

        }

    });


    // ======================================
    // MEMULIHKAN LOKASI JIKA VALIDASI GAGAL
    // ======================================

    const lokasiLama = lokasi.value.trim();

    if (lokasiLama) {

        let ditemukan = false;

        Array.from(pilihanLokasi.options).forEach(function (option) {

            if (option.value === lokasiLama && !daftarDusun[option.value] && option.value !== '__lainnya__') {

                pilihanLokasi.value = option.value;

                ditemukan = true;

            }

        });

        // Memulihkan lokasi desa dan dusun

        if (!ditemukan) {

            Object.keys(daftarDusun).forEach(function (desa) {

                daftarDusun[desa].forEach(function (dusun) {

                    const formatLokasi = [
                        'Dusun ' + dusun + ' Desa ' + desa,
                        'Dusun ' + dusun + ', Desa ' + desa,
                        'Desa ' + desa + ' - Dusun ' + dusun
                    ];

                    if (!ditemukan && formatLokasi.some(format => format.toLowerCase() === lokasiLama.toLowerCase())) {

                        pilihanLokasi.value = desa;

                        dusunContainer.style.display = 'block';

                        daftarDusun[desa].forEach(function (namaDusun) {

                            const option =
                                document.createElement('option');

                            option.value = namaDusun;

                            option.textContent =
                                'Dusun ' + namaDusun;

                            pilihanDusun.appendChild(option);

                        });

                        pilihanDusun.value = dusun;

                        ditemukan = true;

                    }

                });

            });

        }

        if (!ditemukan) {

            pilihanLokasi.value = '__lainnya__';

            lokasiLainnya.style.display = 'block';

            lokasiManual.value = lokasiLama;

        }

        tampilkanInfo(lokasiLama);

    }

});
</script>

<script>
(function () {
    'use strict';

    function initDropdownKegiatan() {
        const field = document.querySelector('textarea[name="nama_kegiatan"]');
        if (!field || field.dataset.dropdownKegiatan === 'aktif') return;
        field.dataset.dropdownKegiatan = 'aktif';

        const initialAgenda = @json($agendaAwalForm ?? null) || { success: false, tahun: new Date().getFullYear(), agenda: [] };
        const OTHER = '__lainnya__';
        let choices = (initialAgenda.agenda || []).map(name => ({ value: name, label: name }));
        choices.push({ value: OTHER, label: 'Lainnya' });

        const style = document.createElement('style');
        style.textContent = `
            .nk-combo { position:relative; min-width:0; }
            .nk-combo [hidden], .nk-manual[hidden] { display:none !important; }
            .nk-combo .nk-search { display:block; width:100%; padding-right:46px; }
            .nk-combo .nk-arrow { position:absolute; right:5px; top:4px; width:34px; height:34px; border:0; border-radius:5px; background:transparent; color:#123b64; cursor:pointer; font-size:18px; line-height:1; display:grid; place-items:center; }
            .nk-combo .nk-arrow:hover { background:#eaf2fa; }
            .nk-combo .nk-arrow:focus-visible { outline:2px solid #2563eb; outline-offset:1px; }
            .nk-combo .nk-menu { position:absolute; z-index:1200; top:calc(100% + 5px); left:0; right:0; max-height:290px; overflow-y:auto; overscroll-behavior:contain; padding:4px 0; background:#fff; border:1px solid #d5dce5; border-radius:8px; box-shadow:0 8px 20px rgba(0,0,0,.12); }
            .nk-combo .nk-option { display:block; width:100%; text-align:left; white-space:normal; overflow-wrap:anywhere; line-height:1.45; background:#fff; color:#334155; border:0; border-bottom:1px solid #eef2f5; padding:10px 13px; font:inherit; font-size:14px; cursor:pointer; }
            .nk-combo .nk-option[aria-selected="true"] { background:#e8f1fb; color:#123b64; font-weight:600; }
            .nk-combo .nk-option:hover, .nk-combo .nk-option.nk-active, .nk-combo .nk-option:focus-visible { background:#1e5b91; color:#fff; outline:none; }
            .nk-combo .nk-option.nk-other { border-top:1px solid #d5dce5; border-bottom:0; font-weight:600; }
            .nk-combo .nk-empty { padding:10px 13px; font-size:13px; color:#64748b; }
            .nk-manual { margin-top:12px; }
            .nk-manual textarea { min-height:75px; resize:vertical; }
            .nk-picked { font-size:12px; line-height:1.5; color:#475569; margin-top:6px; overflow-wrap:anywhere; }
            .nk-picked[hidden] { display:none !important; }

            .nk-labelbar { display:flex; align-items:center; justify-content:space-between; gap:8px; flex-wrap:wrap; margin-bottom:7px; }
            .nk-labelbar label { margin:0; }
            .nk-kelola { background:#e8f1fb; border:1px solid #ccdeee; border-radius:6px; color:#1e5b91; font:inherit; font-size:12px; font-weight:600; padding:6px 10px; cursor:pointer; }
            .nk-kelola:hover { background:#1e5b91; color:white; }
            .nk-agenda-hint { font-size:12px; color:#64748b; margin-top:7px; }
            .nk-agenda-hint[data-error="true"] { color:#b91c1c; }
            .nk-agenda-hint[hidden] { display:none !important; }
            .nk-editor { width:min(760px, calc(100vw - 28px)); max-height:90vh; border:0; border-radius:12px; padding:0; background:white; color:#334155; box-shadow:0 15px 40px rgba(15,39,65,.26); box-sizing:border-box; overflow:auto; }
            .nk-editor::backdrop { background:rgba(15,23,42,.53); }
            .nk-editor-head { display:flex; align-items:center; justify-content:space-between; background:#123b64; color:#fff; padding:15px 20px; gap:12px; }
            .nk-editor-head h3 { font-size:18px; color:#fff; margin:0; }
            .nk-editor-close { border:0; background:none; color:#fff; font-size:26px; line-height:1; cursor:pointer; }
            .nk-editor-body { padding:16px 20px; }
            .nk-editor-year, .nk-editor-tools { display:flex; gap:9px; align-items:center; margin-bottom:12px; flex-wrap:wrap; }
            .nk-editor-year label { font-size:13px; font-weight:600; color:#123b64; }
            .nk-editor select, .nk-editor input, .nk-editor textarea { border:1px solid #d6dfe8; border-radius:6px; padding:9px 11px; font:inherit; font-size:13px; color:#334155; background:white; box-sizing:border-box; min-width:0; }
            .nk-editor select:focus, .nk-editor input:focus, .nk-editor textarea:focus { border-color:#1e5b91; outline:2px solid #dcebf9; }
            .nk-editor-count { font-size:12px; color:#64748b; margin-left:auto; }
            .nk-editor-tools input { flex:1 1 220px; }
            .nk-editor-list { max-height:min(44vh,420px); overflow:auto; border:1px solid #dce5ed; border-radius:7px; padding:5px 10px; }
            .nk-editor-row { display:flex; gap:9px; align-items:center; padding:8px 0; border-bottom:1px solid #edf1f5; }
            .nk-editor-row:last-child { border-bottom:0; }
            .nk-editor-row textarea { width:100%; min-height:48px; flex:1; resize:vertical; line-height:1.4; }
            .nk-editor-add, .nk-editor-delete, .nk-editor-copy, .nk-editor-cancel, .nk-editor-save { font:inherit; font-size:13px; font-weight:600; border:0; border-radius:6px; padding:9px 12px; cursor:pointer; }
            .nk-editor-add { background:#1e5b91; color:#fff; }
            .nk-editor-delete { background:#fee2e2; color:#b91c1c; flex-shrink:0; }
            .nk-editor-copy { background:#e8f1fb; color:#1e5b91; margin-top:10px; }
            .nk-editor-copy[hidden] { display:none !important; }
            .nk-editor-note, .nk-editor-empty, .nk-editor-status { font-size:12px; line-height:1.5; margin:9px 0 0; color:#64748b; }
            .nk-editor-status { color:#166534; }
            .nk-editor-status:empty { display:none; }
            .nk-editor-status[data-error="true"] { color:#b91c1c; }
            .nk-editor-empty { padding:12px 5px; text-align:center; }
            .nk-editor-footer { display:flex; justify-content:flex-end; gap:9px; border-top:1px solid #e8edf2; padding:12px 20px; }
            .nk-editor-cancel { color:#334155; background:#e8edf2; }
            .nk-editor-save { background:#176437; color:#fff; }
            .nk-editor button:disabled { opacity:.55; cursor:not-allowed; }
            @media (max-width:550px) { .nk-editor-body { padding:12px; } .nk-editor-row { gap:5px; } .nk-editor-delete { padding:8px; } .nk-editor-list { max-height:38vh; } }
        `;
        document.head.appendChild(style);

        const element = (tag, className, text) => {
            const node = document.createElement(tag);
            if (className) node.className = className;
            if (text !== undefined) node.textContent = text;
            return node;
        };
        const parent = field.parentElement;
        const oldLabel = parent.querySelector('label');
        const originalValue = field.value;

        const combo = element('div', 'nk-combo');
        const search = element('input', 'form-control nk-search');
        search.type = 'text';
        search.id = 'namaKegiatanCari';
        search.placeholder = 'Cari atau pilih nama kegiatan...';
        search.autocomplete = 'off';
        search.required = true;
        search.setAttribute('role', 'combobox');
        search.setAttribute('aria-autocomplete', 'list');
        search.setAttribute('aria-haspopup', 'listbox');
        search.setAttribute('aria-expanded', 'false');
        search.setAttribute('aria-controls', 'namaKegiatanDaftar');

        const arrow = element('button', 'nk-arrow', '⌄');
        arrow.type = 'button';
        arrow.setAttribute('aria-label', 'Buka daftar kegiatan');
        arrow.setAttribute('aria-controls', 'namaKegiatanDaftar');
        arrow.setAttribute('aria-expanded', 'false');

        const menu = element('div', 'nk-menu');
        menu.id = 'namaKegiatanDaftar';
        menu.setAttribute('role', 'listbox');
        menu.setAttribute('aria-label', 'Daftar kegiatan');
        menu.hidden = true;
        combo.append(search, arrow, menu);

        const picked = element('div', 'nk-picked');
        picked.hidden = true;
        const manual = element('div', 'nk-manual');
        manual.hidden = true;
        const manualLabel = element('label', '', 'Isi Nama Kegiatan Lainnya *');
        field.id = field.id || 'namaKegiatanManual';
        manualLabel.htmlFor = field.id;
        field.maxLength = 255;
        field.placeholder = 'Masukkan nama kegiatan lainnya...';

        field.before(combo);
        field.before(picked);
        field.before(manual);
        manual.append(manualLabel, field);
        if (oldLabel) oldLabel.htmlFor = search.id;

        let selected = '';
        let manualDraft = '';
        let activeIndex = -1;
        let options = [];
        const normalized = value => value.toLocaleLowerCase('id-ID').trim().replace(/\s+/g, ' ');

        function validateSelection() {
            search.setCustomValidity(selected ? '' : 'Pilih nama kegiatan dari daftar, atau pilih Lainnya.');
            if (selected === OTHER) {
                field.required = true;
                field.setCustomValidity(field.value.trim() ? '' : 'Isi nama kegiatan lainnya.');
            } else {
                field.required = false;
                field.setCustomValidity('');
            }
        }

        function closeMenu() {
            menu.hidden = true;
            search.setAttribute('aria-expanded', 'false');
            arrow.setAttribute('aria-expanded', 'false');
            arrow.setAttribute('aria-label', 'Buka daftar kegiatan');
            search.removeAttribute('aria-activedescendant');
            activeIndex = -1;
        }

        function setActive(index, scroll = true) {
            activeIndex = index;
            options.forEach((option, i) => option.classList.toggle('nk-active', i === index));
            if (index >= 0 && options[index]) {
                search.setAttribute('aria-activedescendant', options[index].id);
                if (scroll) options[index].scrollIntoView({ block: 'nearest' });
            } else {
                search.removeAttribute('aria-activedescendant');
            }
        }

        function renderMenu(query = '') {
            const term = normalized(query);
            const visible = choices.filter(choice => choice.value === OTHER || normalized(choice.label).includes(term));
            menu.replaceChildren();
            options = [];
            if (visible.length === 1 && term && !normalized('Lainnya').includes(term)) {
                menu.append(element('div', 'nk-empty', 'Kegiatan tidak ditemukan. Pilih Lainnya untuk mengisi sendiri.'));
            }
            visible.forEach((choice, index) => {
                const option = element('button', 'nk-option' + (choice.value === OTHER ? ' nk-other' : ''), choice.label);
                option.type = 'button';
                option.tabIndex = -1;
                option.id = 'namaKegiatanOpsi' + index;
                option.setAttribute('role', 'option');
                option.setAttribute('aria-selected', String(selected === choice.value));
                option.addEventListener('mousedown', event => event.preventDefault());
                option.addEventListener('click', () => choose(choice));
                menu.append(option);
                options.push(option);
            });
            setActive(-1, false);
            menu.scrollTop = 0;
        }

        function openMenu() {
            renderMenu(selected ? '' : search.value);
            menu.hidden = false;
            search.setAttribute('aria-expanded', 'true');
            arrow.setAttribute('aria-expanded', 'true');
            arrow.setAttribute('aria-label', 'Tutup daftar kegiatan');
        }

        function choose(choice, focus = true) {
            if (selected === OTHER) manualDraft = field.value;
            selected = choice.value;
            search.value = choice.label;
            search.title = choice.label;

            if (selected === OTHER) {
                manual.hidden = false;
                field.value = manualDraft;
                picked.hidden = true;
            } else {
                manual.hidden = true;
                field.value = choice.value; // Tetap dikirim sebagai nama_kegiatan.
                picked.textContent = choice.label;
                picked.hidden = choice.label.length <= 70;
            }

            validateSelection();
            if (focus) {
                if (selected === OTHER) field.focus();
                else search.focus();
            }
            closeMenu();
        }

        function resetChoice() {
            if (selected === OTHER) manualDraft = field.value;
            selected = '';
            field.value = '';
            manual.hidden = true;
            picked.hidden = true;
            search.title = '';
            validateSelection();
        }

        search.addEventListener('focus', openMenu);
        search.addEventListener('click', () => {
            if (menu.hidden) openMenu();
        });
        search.addEventListener('input', () => {
            resetChoice();
            openMenu();
        });
        arrow.addEventListener('click', () => {
            if (menu.hidden) {
                search.focus();
                if (menu.hidden) openMenu();
            } else closeMenu();
        });
        search.addEventListener('keydown', event => {
            if (event.key === 'ArrowDown' || event.key === 'ArrowUp') {
                event.preventDefault();
                if (menu.hidden) openMenu();
                if (!options.length) return;
                if (activeIndex < 0) {
                    setActive(event.key === 'ArrowDown' ? 0 : options.length - 1);
                } else {
                    const step = event.key === 'ArrowDown' ? 1 : -1;
                    setActive((activeIndex + step + options.length) % options.length);
                }
            } else if (event.key === 'Enter' && !menu.hidden) {
                event.preventDefault();
                if (activeIndex >= 0) options[activeIndex].click();
            } else if (event.key === 'Escape' && !menu.hidden) {
                event.preventDefault();
                closeMenu();
            } else if (event.key === 'Tab') {
                closeMenu();
            }
        });
        search.addEventListener('invalid', () => {
            if (!selected) openMenu();
        });
        document.addEventListener('pointerdown', event => {
            if (!combo.contains(event.target)) closeMenu();
        });
        field.addEventListener('input', () => {
            if (selected === OTHER) {
                manualDraft = field.value;
                validateSelection();
            }
        });

        // Pulihkan data jika server mengembalikan form dengan kesalahan validasi.
        if (originalValue.trim()) {
            const existing = choices.find(choice => choice.value !== OTHER && choice.value === originalValue);
            if (existing) choose(existing, false);
            else {
                manualDraft = originalValue;
                choose(choices[choices.length - 1], false);
            }
        } else {
            resetChoice();
        }

        // Pengaturan master agenda tahunan: modal privat, tidak menyimpan jadwal.
        const formJadwal = document.getElementById('formJadwal');
        const tanggalPelaksanaan = formJadwal?.querySelector('input[name="tanggal"]');
        const urlBaca = @json(route('admin.jadwal-pegawai.create'));
        const urlSimpan = @json(route('admin.jadwal-pegawai.store'));
        const tahunValid = n => Number.isInteger(n) && n >= 2000 && n <= 2100;
        const tahunTanggal = () => {
            const match = /^(\d{4})-/.exec(tanggalPelaksanaan?.value || '');
            const n = match ? Number(match[1]) : Number(initialAgenda.tahun);
            return tahunValid(n) ? n : new Date().getFullYear();
        };
        let tahunForm = Number(initialAgenda.tahun) || tahunTanggal();
        let versiBacaForm = 0;

        const barisLabel = element('div', 'nk-labelbar');
        const kelola = element('button', 'nk-kelola');
        kelola.type = 'button';
        const petunjukAgenda = element('div', 'nk-agenda-hint');
        petunjukAgenda.setAttribute('role', 'status');
        petunjukAgenda.hidden = true;
        if (oldLabel) {
            oldLabel.before(barisLabel);
            barisLabel.append(oldLabel, kelola);
        } else {
            combo.before(barisLabel);
            barisLabel.append(kelola);
        }
        picked.after(petunjukAgenda);

        function labelTahunForm() {
            kelola.textContent = '✎ Kelola Agenda ' + tahunForm;
        }
        function pesanForm(text = '', error = false) {
            petunjukAgenda.textContent = text;
            petunjukAgenda.hidden = !text;
            petunjukAgenda.dataset.error = String(error);
        }

        async function bacaAgenda(tahun) {
            const url = new URL(urlBaca, window.location.href);
            url.searchParams.set('aksi', 'agenda_tahunan');
            url.searchParams.set('tahun', String(tahun));
            const response = await fetch(url, {
                headers: { 'Accept': 'application/json' },
                credentials: 'same-origin',
                cache: 'no-store'
            });
            const data = await response.json().catch(() => null);
            if (!response.ok || !data?.success || !Array.isArray(data.agenda) || Number(data.tahun) !== tahun) {
                throw new Error(data?.message || 'Agenda tahun ' + tahun + ' belum dapat dimuat.');
            }
            return data;
        }

        // Pertahankan nilai surat/jadwal yang sudah dipilih. Jika tidak ada
        // pada agenda tahun baru, nilai lama menjadi isian manual (Lainnya).
        function pakaiAgenda(list) {
            const nilai = field.value;
            const sedangManual = selected === OTHER;
            const pencarian = search.value;
            const terbuka = !menu.hidden;
            choices = list.map(name => ({ value: name, label: name }));
            choices.push({ value: OTHER, label: 'Lainnya' });

            if (nilai.trim()) {
                const cocok = choices.find(choice => choice.value !== OTHER && choice.value === nilai);
                if (cocok) choose(cocok, false);
                else {
                    manualDraft = nilai;
                    choose(choices[choices.length - 1], false);
                }
            } else if (sedangManual) {
                choose(choices[choices.length - 1], false);
            } else {
                resetChoice();
                search.value = pencarian;
                if (terbuka) openMenu();
            }
        }

        function infoAgenda(list) {
            if (!list.length) {
                pesanForm('Belum ada agenda tahun ' + tahunForm + '. Klik Kelola Agenda untuk menambahkan, atau pilih Lainnya.');
            } else {
                pesanForm('');
            }
        }

        async function muatTahunForm(tahun, paksa = false) {
            if (!tahunValid(tahun) || (tahun === tahunForm && !paksa)) return;
            tahunForm = tahun;
            labelTahunForm();
            const versi = ++versiBacaForm;
            pakaiAgenda([]);
            pesanForm('Memuat agenda tahun ' + tahun + '...');
            try {
                const data = await bacaAgenda(tahun);
                if (versi !== versiBacaForm) return;
                pakaiAgenda(data.agenda);
                infoAgenda(data.agenda);
            } catch (error) {
                if (versi !== versiBacaForm) return;
                pesanForm(error.message + ' Kamu tetap dapat memilih Lainnya.', true);
            }
        }
        tanggalPelaksanaan?.addEventListener('change', () => muatTahunForm(tahunTanggal()));
        labelTahunForm();
        if (!initialAgenda.success || tahunTanggal() !== tahunForm) {
            muatTahunForm(tahunTanggal(), true);
        } else {
            infoAgenda(initialAgenda.agenda || []);
        }

        const dialog = element('dialog', 'nk-editor');
        dialog.id = 'editorAgendaTahunan';
        dialog.setAttribute('aria-labelledby', 'judulAgendaTahunan');
        const kepala = element('div', 'nk-editor-head');
        const judul = element('h3', '', 'Kelola Agenda Kegiatan');
        judul.id = 'judulAgendaTahunan';
        const tutup = element('button', 'nk-editor-close', '×');
        tutup.type = 'button';
        tutup.setAttribute('aria-label', 'Tutup pengaturan agenda');
        kepala.append(judul, tutup);

        const isi = element('div', 'nk-editor-body');
        const tahunBar = element('div', 'nk-editor-year');
        const labelTahun = element('label', '', 'Tahun');
        labelTahun.htmlFor = 'pilihTahunAgenda';
        const pilihTahun = element('select');
        pilihTahun.id = 'pilihTahunAgenda';
        for (let y = 2000; y <= 2100; y++) {
            const opsi = element('option', '', String(y));
            opsi.value = String(y);
            pilihTahun.append(opsi);
        }
        const jumlah = element('span', 'nk-editor-count');
        tahunBar.append(labelTahun, pilihTahun, jumlah);

        const bar = element('div', 'nk-editor-tools');
        const filter = element('input');
        filter.type = 'search';
        filter.placeholder = 'Cari kegiatan dalam daftar...';
        filter.setAttribute('aria-label', 'Cari agenda');
        const tambah = element('button', 'nk-editor-add', '+ Tambah Kegiatan');
        tambah.type = 'button';
        bar.append(filter, tambah);

        const daftar = element('div', 'nk-editor-list');
        const salin = element('button', 'nk-editor-copy', 'Salin agenda tahun sebelumnya');
        salin.type = 'button';
        const status = element('p', 'nk-editor-status');
        status.setAttribute('role', 'status');
        const catatan = element('p', 'nk-editor-note', 'Perubahan hanya berlaku pada pilihan agenda tahun ini. Surat dan jadwal yang sudah dibuat tetap sama.');
        isi.append(tahunBar, bar, daftar, salin, status, catatan);

        const footer = element('div', 'nk-editor-footer');
        const batal = element('button', 'nk-editor-cancel', 'Batal');
        batal.type = 'button';
        const simpan = element('button', 'nk-editor-save', 'Simpan Agenda');
        simpan.type = 'button';
        footer.append(batal, simpan);
        dialog.append(kepala, isi, footer);
        document.body.append(dialog);

        let tahunEditor = tahunForm;
        let draft = [];
        let terakhir = [];
        let revision = '';
        let sibuk = false;

        const berubah = () => JSON.stringify(draft) !== JSON.stringify(terakhir);
        function pesanModal(teks = '', error = false) {
            status.textContent = teks;
            status.dataset.error = String(error);
        }
        function aturTombol() {
            pilihTahun.disabled = sibuk;
            tambah.disabled = sibuk || !revision || draft.length >= 500;
            filter.disabled = sibuk;
            simpan.disabled = sibuk || !revision || !berubah();
            salin.hidden = draft.length > 0 || tahunEditor <= 2000 || !revision;
            salin.disabled = sibuk || !revision;
            batal.disabled = sibuk;
            tutup.disabled = sibuk;
            daftar.querySelectorAll('textarea, button').forEach(node => { node.disabled = sibuk || !revision; });
            jumlah.textContent = draft.length + ' kegiatan';
        }

        function renderAgenda(fokusIndex = null) {
            daftar.replaceChildren();
            const term = normalized(filter.value);
            let ditemukan = 0;
            draft.forEach((nama, i) => {
                if (term && !normalized(nama).includes(term) && i !== fokusIndex) return;
                ditemukan++;
                const row = element('div', 'nk-editor-row');
                const inputNama = element('textarea');
                inputNama.value = nama;
                inputNama.rows = 2;
                inputNama.maxLength = 255;
                inputNama.setAttribute('aria-label', 'Nama kegiatan ' + (i + 1));
                inputNama.placeholder = 'Masukkan nama kegiatan...';
                const hapus = element('button', 'nk-editor-delete', 'Hapus');
                hapus.type = 'button';
                hapus.setAttribute('aria-label', 'Hapus kegiatan ' + (i + 1));
                inputNama.addEventListener('input', () => {
                    draft[i] = inputNama.value;
                    pesanModal('');
                    aturTombol();
                });
                hapus.addEventListener('click', () => {
                    draft.splice(i, 1);
                    renderAgenda();
                    pesanModal('Perubahan belum disimpan.');
                });
                row.append(inputNama, hapus);
                daftar.append(row);
                if (i === fokusIndex) requestAnimationFrame(() => {
                    inputNama.focus();
                    inputNama.scrollIntoView({ block: 'nearest' });
                });
            });
            if (!ditemukan) {
                daftar.append(element('p', 'nk-editor-empty', term
                    ? 'Tidak ada kegiatan yang cocok.'
                    : 'Belum ada agenda untuk tahun ini.'));
            }
            aturTombol();
        }

        async function muatEditor(tahun) {
            tahunEditor = tahun;
            pilihTahun.value = String(tahun);
            draft = [];
            terakhir = [];
            revision = '';
            sibuk = true;
            filter.value = '';
            renderAgenda();
            pesanModal('Memuat agenda tahun ' + tahun + '...');
            try {
                const data = await bacaAgenda(tahun);
                if (typeof data.revision !== 'string' || !data.revision) throw new Error('Versi agenda tidak tersedia.');
                draft = data.agenda.slice();
                terakhir = data.agenda.slice();
                revision = data.revision;
                pesanModal('');
            } catch (error) {
                pesanModal(error.message, true);
            } finally {
                sibuk = false;
                renderAgenda();
            }
        }

        function bolehTinggal() {
            return !sibuk && (!berubah() || window.confirm('Perubahan agenda belum disimpan. Buang perubahan ini?'));
        }
        function tutupEditor() {
            if (bolehTinggal()) {
                dialog.close();
                kelola.focus();
            }
        }
        kelola.addEventListener('click', () => {
            closeMenu();
            dialog.showModal();
            muatEditor(tahunForm);
        });
        tutup.addEventListener('click', tutupEditor);
        batal.addEventListener('click', tutupEditor);
        dialog.addEventListener('cancel', event => {
            event.preventDefault();
            tutupEditor();
        });
        pilihTahun.addEventListener('change', () => {
            const baru = Number(pilihTahun.value);
            if (!bolehTinggal()) {
                pilihTahun.value = String(tahunEditor);
                return;
            }
            if (tahunValid(baru)) muatEditor(baru);
        });
        filter.addEventListener('input', () => renderAgenda());
        tambah.addEventListener('click', () => {
            if (sibuk || !revision || draft.length >= 500) return;
            draft.unshift('');
            filter.value = '';
            daftar.scrollTop = 0;
            renderAgenda(0);
            pesanModal('Isi nama kegiatan baru, lalu simpan agenda.');
        });
        salin.addEventListener('click', async () => {
            if (sibuk || !revision || draft.length || tahunEditor <= 2000) return;
            sibuk = true;
            aturTombol();
            pesanModal('Memuat agenda tahun ' + (tahunEditor - 1) + '...');
            try {
                const prev = await bacaAgenda(tahunEditor - 1);
                draft = prev.agenda.slice();
                pesanModal(draft.length ? 'Daftar disalin. Edit seperlunya, lalu simpan.' : 'Tahun sebelumnya belum memiliki agenda.');
            } catch (error) {
                pesanModal(error.message, true);
            } finally {
                sibuk = false;
                renderAgenda();
            }
        });

        simpan.addEventListener('click', async () => {
            if (sibuk || !revision || !berubah()) return;
            const daftarBaru = draft.map(nama => nama.trim());
            if (daftarBaru.some(nama => !nama || nama.length > 255 || ['lainnya', '__lainnya__'].includes(normalized(nama)))) {
                pesanModal('Isi semua nama kegiatan (maksimal 255 karakter) atau hapus baris kosong. Nama Lainnya tidak digunakan.', true);
                return;
            }
            if (new Set(daftarBaru.map(normalized)).size !== daftarBaru.length) {
                pesanModal('Ada nama kegiatan yang sama. Hapus salah satu sebelum menyimpan.', true);
                return;
            }
            if (!daftarBaru.length && terakhir.length && !window.confirm('Kosongkan seluruh agenda tahun ' + tahunEditor + '? Jadwal dan surat lama tidak berubah.')) return;

            sibuk = true;
            aturTombol();
            pesanModal('Menyimpan agenda...');
            try {
                const token = formJadwal?.querySelector('input[name="_token"]')?.value;
                if (!token) throw new Error('Sesi form tidak tersedia. Muat ulang halaman.');
                const respon = await fetch(urlSimpan, {
                    method: 'POST',
                    headers: { 'Accept': 'application/json', 'Content-Type': 'application/json', 'X-CSRF-TOKEN': token },
                    credentials: 'same-origin',
                    body: JSON.stringify({ aksi: 'simpan_agenda_tahunan', tahun: tahunEditor, agenda: daftarBaru, revision })
                });
                const data = await respon.json().catch(() => null);
                if (!respon.ok || !data?.success || !Array.isArray(data.agenda)) {
                    throw new Error(data?.message || 'Agenda belum tersimpan. Coba lagi.');
                }
                draft = data.agenda.slice();
                terakhir = data.agenda.slice();
                revision = data.revision;
                if (Number(data.tahun) === tahunForm) {
                    ++versiBacaForm;
                    pakaiAgenda(data.agenda);
                    infoAgenda(data.agenda);
                }
                pesanModal(data.message || 'Agenda berhasil disimpan.');
            } catch (error) {
                pesanModal(error.message, true);
            } finally {
                sibuk = false;
                renderAgenda();
            }
        });
    }

    if (document.readyState === 'loading') {
        document.addEventListener('DOMContentLoaded', initDropdownKegiatan);
    } else {
        initDropdownKegiatan();
    }
})();
</script>

<script>
(function () {
    const tombol = document.getElementById('tetapkanDasar');
    const status = document.getElementById('statusDasar');
    const form = document.getElementById('formJadwal');
    if (!tombol || !status || !form) return;
    const fields = ['dasar_a', 'dasar_b', 'dasar_c'].map(id => document.getElementById(id));
    if (fields.some(field => !field)) return;

    function pesan(teks, error = false) {
        status.textContent = teks;
        status.dataset.error = String(error);
    }

    fields.forEach(field => field.addEventListener('input', () => {
        if (!tombol.disabled) pesan('');
    }));
    tombol.addEventListener('click', async function () {
        const kosong = fields.find(field => !field.value.trim() || field.value.trim().length > 500);
        if (kosong) {
            pesan('Isi Dasar A, B, dan C terlebih dahulu (maksimal 500 karakter per poin).', true);
            kosong.focus();
            return;
        }
        const isi = fields.map(field => field.value.trim());
        const data = new URLSearchParams({
            aksi: 'tetapkan_dasar',
            dasar_a: isi[0],
            dasar_b: isi[1],
            dasar_c: isi[2],
            _token: form.querySelector('input[name="_token"]').value
        });
        tombol.disabled = true;
        pesan('Menyimpan dasar...');
        try {
            const respon = await fetch(@json(route('admin.jadwal-pegawai.store')), {
                method: 'POST',
                headers: { 'Accept': 'application/json' },
                credentials: 'same-origin',
                body: data
            });
            const hasil = await respon.json().catch(() => null);
            if (!respon.ok || !hasil || !hasil.success) {
                throw new Error(hasil?.message || 'Dasar belum tersimpan. Coba muat ulang halaman dan ulangi.');
            }
            pesan(fields.some((field, i) => field.value.trim() !== isi[i])
                ? 'Dasar berhasil ditetapkan. Perubahan baru di kolom belum ditetapkan.'
                : hasil.message);
        } catch (error) {
            pesan(error.message || 'Gagal menetapkan dasar. Coba lagi.', true);
        } finally {
            tombol.disabled = false;
        }
    });
})();
</script>

@endsection
