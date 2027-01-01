
@extends('layouts.admin')

@section('title', 'Dokumen Digital')
@section('page-title', 'Dokumen Digital')

@section('content')

<style>
    .dokumen-heading {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 14px;
        flex-wrap: wrap;
    }

    .dokumen-heading h2 {
        margin: 0;
    }

    .btn-spreadsheet-surat {
        display: inline-flex;
        justify-content: center;
        align-items: center;
        gap: 9px;
        padding: 11px 15px;
        min-height: 40px;
        border-radius: 7px;
        color: #fff;
        background: #176437;
        font-size: 13px;
        font-weight: 600;
        text-decoration: none;
    }

    .btn-spreadsheet-surat:hover { background: #11532d; }
    .btn-spreadsheet-surat:focus-visible { outline: 2px solid #176437; outline-offset: 3px; }


    .dokumen-header-actions {
        display: flex;
        align-items: center;
        justify-content: flex-end;
        flex-wrap: wrap;
        gap: 8px;
    }

    .dokumen-unduh-massal { position: relative; }
    .dokumen-unduh-massal summary {
        display: inline-flex;
        align-items: center;
        gap: 8px;
        padding: 10px 13px;
        min-height: 40px;
        background: #1e5b91;
        color: #fff;
        font-size: 13px;
        font-weight: 600;
        border-radius: 7px;
        cursor: pointer;
        list-style: none;
        white-space: nowrap;
    }
    .dokumen-unduh-massal summary::-webkit-details-marker { display: none; }
    .dokumen-unduh-massal summary::marker { content: ''; }
    .dokumen-unduh-massal summary:hover,
    .dokumen-unduh-massal[open] summary { background: #123b64; }
    .dokumen-unduh-massal summary:focus-visible { outline: 2px solid #75a9d8; outline-offset: 2px; }

    .dokumen-unduh-panel {
        position: absolute;
        top: calc(100% + 8px);
        right: 0;
        z-index: 40;
        box-sizing: border-box;
        width: min(320px, calc(100vw - 36px));
        padding: 16px;
        background: #fff;
        border: 1px solid #dce5ed;
        border-radius: 9px;
        box-shadow: 0 8px 24px rgba(18, 59, 100, .15);
        text-align: left;
    }
    .dokumen-unduh-panel label {
        display: block;
        color: #123b64;
        margin: 0 0 6px;
        font-size: 13px;
        font-weight: 600;
    }
    .dokumen-unduh-panel select,
    .dokumen-unduh-panel input:not([type="hidden"]) {
        display: block;
        width: 100%;
        min-width: 0;
        box-sizing: border-box;
        min-height: 38px;
        font: inherit;
        font-size: 13px;
        color: #263445;
        padding: 8px 10px;
        margin: 0 0 13px;
        background: #fff;
        border: 1px solid #d5dce5;
        border-radius: 6px;
    }
    .dokumen-unduh-panel select:focus,
    .dokumen-unduh-panel input:focus { outline: 2px solid #c6ddf3; border-color: #1e5b91; }
    .dokumen-unduh-panel .dokumen-unduh-hint {
        font-size: 11.5px;
        color: #64748b;
        line-height: 1.45;
        margin: 0 0 12px;
    }
    .dokumen-unduh-panel button {
        width: 100%;
        border: 0;
        padding: 10px 12px;
        color: #fff;
        background: #176437;
        font-size: 13px;
        font-weight: 600;
        border-radius: 6px;
        cursor: pointer;
    }
    .dokumen-unduh-panel button:hover { background: #11532d; }
    @media (max-width: 550px) {
        .dokumen-header-actions { width: 100%; justify-content: flex-start; align-items: flex-start; flex-direction: column; }
        .dokumen-unduh-massal[open] { width: 100%; }
        .dokumen-unduh-panel { position: static; width: min(320px, 100%); margin-top: 8px; }
    }

    /* Dropdown terkontrol supaya warna hover seragam, tidak bergantung pada sistem operasi. */
    .filter-jenis-dokumen {
        position: relative;
        flex: 0 0 auto;
        width: 170px;
        max-width: 100%;
    }

    .filter-jenis-dokumen select { width: 100%; }
    .filter-jenis-dokumen [hidden] { display: none !important; }

    .filter-jenis-trigger {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 8px;
        width: 100%;
        min-height: 41px;
        padding: 10px 13px;
        border: 1px solid #d5dce5;
        border-radius: 7px;
        color: #263445;
        background: #fff;
        text-align: left;
        font-size: 13px;
        cursor: pointer;
    }

    .filter-jenis-trigger:hover { border-color: #6a9ee8; }
    .filter-jenis-trigger:focus-visible,
    .filter-jenis-trigger[aria-expanded="true"] {
        border-color: #1765ce;
        outline: 2px solid #dbeafe;
        outline-offset: 1px;
    }

    .filter-jenis-label { overflow: hidden; white-space: nowrap; text-overflow: ellipsis; }
    .filter-jenis-chevron { font-size: 14px; color: #334155; flex-shrink: 0; }

    .filter-jenis-list {
        position: absolute;
        z-index: 30;
        top: calc(100% + 3px);
        left: 0;
        min-width: 100%;
        width: max-content;
        max-width: min(260px, calc(100vw - 32px));
        padding: 4px;
        background: #fff;
        border: 1px solid #d5dce5;
        border-radius: 7px;
        box-shadow: 0 6px 16px rgba(15, 23, 42, .14);
    }

    .filter-jenis-option {
        display: block;
        width: 100%;
        text-align: left;
        color: #263445;
        background: #fff;
        border: none;
        border-radius: 4px;
        padding: 9px 10px;
        font-size: 13px;
        cursor: pointer;
    }

    .filter-jenis-option[aria-selected="true"] {
        background: #dbeafe;
        color: #174ea6;
        font-weight: 600;
    }

    .filter-jenis-option:hover,
    .filter-jenis-option:focus-visible,
    .filter-jenis-option:active {
        background: #1765ce;
        color: #fff;
        outline: none;
    }

    @media (max-width: 550px) {
        .dokumen-heading { align-items: flex-start; }
        .filter-jenis-dokumen { flex: 1 1 170px; }
    }
</style>

<div class="content">

    <div class="dokumen-heading">
        <h2>📁 Dokumen Digital</h2>
        <div class="dokumen-header-actions">
        <a class="btn-spreadsheet-surat"
           href="https://docs.google.com/spreadsheets/d/1BiJPUvGIa-HB3kZfo5w0F04tYesbak3I/edit?usp=sharing&amp;ouid=116963095063936991712&amp;rtpof=true&amp;sd=true"
           target="_blank" rel="noopener noreferrer"
           title="Buka Spreadsheet Surat Keluar di tab baru">
            <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18"
                 viewBox="0 0 24 24" fill="none" stroke="currentColor"
                 stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                <rect x="3" y="3" width="18" height="18" rx="2"/>
                <path d="M3 9h18M3 15h18M9 9v12M15 9v12"/>
            </svg>
            Lihat Spreadsheet Surat Keluar
        </a>

        <details class="dokumen-unduh-massal" id="menuUnduhMassal"
                 @if($errors->hasAny(['unduh_massal', 'jenis_unduh', 'tanggal_unduh', 'pegawai_unduh'])) open @endif>
            <summary>
                <svg width="16" height="16" viewBox="0 0 24 24" fill="none"
                     stroke="currentColor" stroke-width="1.8" stroke-linecap="round"
                     stroke-linejoin="round" aria-hidden="true">
                    <path d="M12 3v12m-5-5 5 5 5-5M4 16v4h16v-4"/>
                </svg>
                Unduh Dokumen <span aria-hidden="true">⌄</span>
            </summary>

            <form class="dokumen-unduh-panel" method="GET" action="{{ route('admin.dokumen-digital') }}">
                <input type="hidden" name="unduh_massal" value="1">

                <label for="jenisUnduh">Jenis dokumen</label>
                <select name="jenis_unduh" id="jenisUnduh" required>
                    <option value="semua" @selected(old('jenis_unduh', 'semua') === 'semua')>Unduh Semua</option>
                    <option value="sppd" @selected(old('jenis_unduh') === 'sppd')>Unduh Semua SPPD</option>
                    <option value="surat_tugas" @selected(old('jenis_unduh') === 'surat_tugas')>Unduh Surat Tugas</option>
                    <option value="pyd" @selected(old('jenis_unduh') === 'pyd')>Unduh Surat Hasil</option>
                </select>

                <label for="tanggalUnduh">Tanggal pelaksanaan (opsional)</label>
                <input type="date" name="tanggal_unduh" id="tanggalUnduh" value="{{ old('tanggal_unduh') }}">

                <label for="pegawaiUnduh">Nama pegawai (opsional)</label>
                <select name="pegawai_unduh" id="pegawaiUnduh">
                    <option value="">Semua Pegawai</option>
                    @foreach($pegawaiUnduh as $orang)
                        <option value="{{ $orang->id }}" @selected((string) old('pegawai_unduh') === (string) $orang->id)>
                            {{ $orang->nama }}
                        </option>
                    @endforeach
                </select>

                <p class="dokumen-unduh-hint">Kosongkan filter untuk semua tanggal dan pegawai. Dokumen diunduh sebagai ZIP berisi PDF.</p>
                <button type="submit">Unduh ZIP</button>
            </form>
        </details>
        </div>
    </div>

    <p>Penyimpanan dan pencarian dokumen perjalanan dinas pegawai.</p>

    {{-- PESAN BERHASIL --}}
    @if(session('success'))
        <div style="
            padding:12px 16px;
            background:#dcfce7;
            color:#166534;
            border:1px solid #86efac;
            border-radius:7px;
            margin:15px 0;
        ">
            {{ session('success') }}
        </div>
    @endif

    {{-- PESAN ERROR --}}
    @if($errors->any())
        <div style="
            padding:12px 16px;
            background:#fee2e2;
            color:#991b1b;
            border:1px solid #fca5a5;
            border-radius:7px;
            margin:15px 0;
        ">
            {{ $errors->first() }}
        </div>
    @endif


    {{-- PENCARIAN DAN FILTER --}}
    <form id="formCariDokumen" method="GET"
          action="{{ route('admin.dokumen-digital') }}"
          style="
              display:flex;
              gap:10px;
              margin:25px 0;
              flex-wrap:wrap;
          ">

        <input
            type="search"
            id="cariDokumen"
            name="cari"
            aria-label="Cari nama pegawai"
            autocomplete="off"
            value="{{ $cari }}"
            placeholder="Cari nama pegawai..."
            style="
                flex:1;
                min-width:200px;
                padding:10px 13px;
                border:1px solid #d5dce5;
                border-radius:7px;
                outline:none;
            "
        >

        <div class="filter-jenis-dokumen" id="filterJenisDokumen">
            <select
                name="jenis"
                aria-label="Jenis dokumen"
                style="
                    padding:10px 13px;
                    border:1px solid #d5dce5;
                    border-radius:7px;
                    background:white;
                    min-width:170px;
                "
            >

                <option value="semua"
                    {{ $jenisTerpilih == 'semua' || $jenisTerpilih == '' ? 'selected' : '' }}>
                    Semua Dokumen
                </option>

                <option value="surat_tugas"
                    {{ $jenisTerpilih == 'surat_tugas' ? 'selected' : '' }}>
                    Surat Tugas
                </option>

                <option value="sppd"
                    {{ $jenisTerpilih == 'sppd' ? 'selected' : '' }}>
                    Perjalanan Dinas
                </option>

                <option value="pyd"
                    {{ $jenisTerpilih == 'pyd' ? 'selected' : '' }}>
                    Hasil Perjalanan
                </option>

            </select>
        </div>

        <noscript>
        <button
            type="submit"
            style="
                padding:10px 18px;
                border:0;
                border-radius:7px;
                background:#176437;
                color:white;
                cursor:pointer;
            "
        >
            Cari
        </button>
        </noscript>

    </form>

    <p id="pesanCariDokumen" role="status" aria-live="polite" hidden
       style="margin:-10px 0 15px; color:#9f1239; font-size:13px;"></p>

    {{-- TABEL DOKUMEN --}}
    <div class="table-wrap">

        <table>

            <thead>
                <tr>
                    <th>No</th>
                    <th>Nama Pegawai</th>
                    <th>Tanggal</th>
                    <th>Jenis Dokumen</th>
                    <th>Aksi</th>
                </tr>
            </thead>

            <tbody id="barisDokumen">

                @forelse($items as $item)

                    @php

                        $previewUrl = route(
                            'admin.dokumen-digital.preview',
                            [
                                $item->kegiatan->id,
                                $item->pegawai->id,
                                $item->jenis
                            ]
                        );

                        // Jenis dokumen sama dengan kode paket surat dari Jadwal Pegawai.
                        $jenisPaket = match ($item->jenis) {
                            'surat_tugas' => 'surat_tugas',
                            'sppd' => 'sppd',
                            'pyd' => 'laporan',
                        };
                        $downloadUrl = route('admin.paket-surat.pdf', [
                            'kegiatan' => $item->kegiatan->id,
                            'jenis' => $jenisPaket,
                        ]);

                    @endphp

                    <tr>

                        <td>{{ $loop->iteration }}</td>

                        <td>{{ $item->pegawai->nama }}</td>

                        <td>
                            {{ \Carbon\Carbon::parse(
                                $item->kegiatan->tanggal
                            )->format('d/m/Y') }}
                        </td>

                        <td>{{ $item->nama_jenis }}</td>

                        <td style="white-space:nowrap;">

                            {{-- TOMBOL LIHAT DETAIL --}}
                            <button
                                type="button"
                                onclick="bukaPopup(
                                    '{{ $previewUrl }}',
                                    '',
                                    'detail'
                                )"
                                title="Lihat Detail"
                                style="
                                    display:inline-flex;
                                    align-items:center;
                                    justify-content:center;
                                    width:34px;
                                    height:34px;
                                    border-radius:6px;
                                    background:#dbeafe;
                                    color:#1d4ed8;
                                    border:1px solid #93c5fd;
                                    cursor:pointer;
                                    margin-right:5px;
                                "
                            >

                                <svg
                                    xmlns="http://www.w3.org/2000/svg"
                                    width="18"
                                    height="18"
                                    viewBox="0 0 24 24"
                                    fill="none"
                                    stroke="currentColor"
                                    stroke-width="2"
                                    stroke-linecap="round"
                                    stroke-linejoin="round"
                                >
                                    <path d="M2 12s3.5-7 10-7 10 7 10 7-3.5 7-10 7S2 12 2 12z"/>
                                    <circle cx="12" cy="12" r="3"/>
                                </svg>

                            </button>


                            {{-- TOMBOL UNDUH --}}
                            <button
                                type="button"
                                onclick="bukaPopup(
                                    '{{ $previewUrl }}',
                                    '{{ $downloadUrl }}',
                                    'unduh'
                                )"
                                title="Unduh Dokumen"
                                style="
                                    display:inline-flex;
                                    align-items:center;
                                    justify-content:center;
                                    width:34px;
                                    height:34px;
                                    border-radius:6px;
                                    background:#dcfce7;
                                    color:#15803d;
                                    border:1px solid #86efac;
                                    cursor:pointer;
                                    margin-right:5px;
                                "
                            >

                                <svg
                                    xmlns="http://www.w3.org/2000/svg"
                                    width="18"
                                    height="18"
                                    viewBox="0 0 24 24"
                                    fill="none"
                                    stroke="currentColor"
                                    stroke-width="2"
                                    stroke-linecap="round"
                                    stroke-linejoin="round"
                                >
                                    <path d="M21 15v4a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2v-4"/>
                                    <polyline points="7 10 12 15 17 10"/>
                                    <line x1="12" y1="15" x2="12" y2="3"/>
                                </svg>

                            </button>




                        </td>

                    </tr>

                @empty

                    <tr>
                        <td
                            colspan="5"
                            style="text-align:center; padding:25px;"
                        >
                            {{ ($cari !== '' || ($jenisTerpilih !== '' && $jenisTerpilih !== 'semua')) ? 'Tidak ada dokumen yang sesuai dengan pencarian.' : 'Belum ada dokumen digital.' }}
                        </td>
                    </tr>

                @endforelse

            </tbody>

        </table>

    </div>

</div>


{{-- POPUP PREVIEW DOKUMEN --}}
<div
    id="popupDokumen"
    style="
        display:none;
        position:fixed;
        inset:0;
        background:rgba(0,0,0,0.6);
        z-index:9999;
        align-items:center;
        justify-content:center;
        padding:20px;
    "
>

    <div
        style="
            width:100%;
            max-width:950px;
            height:90vh;
            background:white;
            border-radius:10px;
            overflow:hidden;
            display:flex;
            flex-direction:column;
            box-shadow:0 10px 35px rgba(0,0,0,0.25);
        "
    >

        {{-- HEADER POPUP --}}
        <div
            style="
                display:flex;
                align-items:center;
                justify-content:space-between;
                padding:13px 18px;
                border-bottom:1px solid #e5e7eb;
                background:#f8fafc;
            "
        >

            <strong id="judulPopup">
                Preview Dokumen
            </strong>

            <button
                type="button"
                onclick="tutupPopup()"
                style="
                    border:0;
                    background:transparent;
                    font-size:25px;
                    cursor:pointer;
                    color:#64748b;
                "
            >
                &times;
            </button>

        </div>


        {{-- ISI PREVIEW --}}
        <iframe
            id="frameDokumen"
            src=""
            style="
                width:100%;
                flex:1;
                border:0;
                background:#e5e7eb;
            "
        ></iframe>


        {{-- FOOTER POPUP --}}
        <div
            id="footerPopup"
            style="
                display:none;
                justify-content:flex-end;
                gap:10px;
                padding:13px 18px;
                border-top:1px solid #e5e7eb;
                background:white;
            "
        >

            <button
                type="button"
                onclick="tutupPopup()"
                style="
                    padding:9px 18px;
                    border:1px solid #d1d5db;
                    border-radius:6px;
                    background:white;
                    cursor:pointer;
                "
            >
                Tutup
            </button>

            <a
                id="tombolUnduhPopup"
                href="#"
                style="
                    display:inline-block;
                    padding:9px 18px;
                    border-radius:6px;
                    background:#15803d;
                    color:white;
                    text-decoration:none;
                    font-weight:600;
                "
            >
                ↓ Unduh PDF
            </a>

        </div>

    </div>

</div>


<script>

    function bukaPopup(previewUrl, downloadUrl, mode) {

        const popup = document.getElementById('popupDokumen');
        const frame = document.getElementById('frameDokumen');
        const footer = document.getElementById('footerPopup');
        const tombolUnduh = document.getElementById('tombolUnduhPopup');
        const judul = document.getElementById('judulPopup');

        frame.src = previewUrl;

        popup.style.display = 'flex';

        if (mode === 'unduh') {

            judul.innerText = 'Preview dan Unduh Dokumen';

            if (downloadUrl) {
                footer.style.display = 'flex';
                tombolUnduh.href = downloadUrl;
            } else {
                footer.style.display = 'none';
            }

        } else {

            judul.innerText = 'Detail Surat (PDF)';
            footer.style.display = 'none';

        }
    }


    function tutupPopup() {

        document.getElementById('popupDokumen').style.display = 'none';

        document.getElementById('frameDokumen').src = '';

    }


    document.getElementById('popupDokumen')
        .addEventListener('click', function(event) {

            if (event.target === this) {
                tutupPopup();
            }

        });


    document.addEventListener('keydown', function(event) {

        if (event.key === 'Escape') {
            tutupPopup();
        }

    });

</script>


<script>
    // Dropdown asli tetap ada untuk submit GET; menu visual memberi hover biru
    // dan mendukung klik, sentuhan, serta pilihan melalui keyboard.
    (function () {
        const wrapper = document.getElementById('filterJenisDokumen');
        const select = wrapper && wrapper.querySelector('select[name="jenis"]');
        if (!select) return;

        const trigger = document.createElement('button');
        trigger.type = 'button';
        trigger.className = 'filter-jenis-trigger';
        trigger.setAttribute('aria-haspopup', 'listbox');
        trigger.setAttribute('aria-expanded', 'false');

        const label = document.createElement('span');
        label.className = 'filter-jenis-label';
        const chevron = document.createElement('span');
        chevron.className = 'filter-jenis-chevron';
        chevron.textContent = '⌄';
        chevron.setAttribute('aria-hidden', 'true');
        trigger.append(label, chevron);

        const list = document.createElement('div');
        list.id = 'daftarJenisDokumen';
        list.className = 'filter-jenis-list';
        list.setAttribute('role', 'listbox');
        list.setAttribute('aria-label', 'Jenis dokumen');
        list.hidden = true;
        trigger.setAttribute('aria-controls', list.id);

        const options = Array.from(select.options).map(function (sourceOption) {
            const option = document.createElement('button');
            option.type = 'button';
            option.className = 'filter-jenis-option';
            option.tabIndex = -1;
            option.setAttribute('role', 'option');
            option.dataset.value = sourceOption.value;
            option.textContent = sourceOption.textContent.trim();
            option.addEventListener('click', function () { pilihJenis(option); });
            list.append(option);
            return option;
        });

        function sinkronkan() {
            const current = select.options[select.selectedIndex];
            label.textContent = current ? current.textContent.trim() : 'Semua Dokumen';
            trigger.setAttribute('aria-label', 'Jenis dokumen: ' + label.textContent);
            options.forEach(function (option) {
                option.setAttribute('aria-selected', String(option.dataset.value === select.value));
            });
        }

        function tutup(kembalikanFokus) {
            list.hidden = true;
            trigger.setAttribute('aria-expanded', 'false');
            if (kembalikanFokus) trigger.focus();
        }

        function buka(index) {
            list.hidden = false;
            trigger.setAttribute('aria-expanded', 'true');
            options[Math.max(0, Math.min(index, options.length - 1))]?.focus();
        }

        function pilihJenis(option) {
            const berubah = select.value !== option.dataset.value;
            select.value = option.dataset.value;
            sinkronkan();
            tutup(true);
            if (berubah) select.dispatchEvent(new Event('change', { bubbles: true }));
        }

        trigger.addEventListener('click', function () {
            if (list.hidden) buka(Math.max(0, select.selectedIndex));
            else tutup(true);
        });

        trigger.addEventListener('keydown', function (event) {
            if (event.key === 'ArrowDown' || event.key === 'ArrowUp') {
                event.preventDefault();
                buka(event.key === 'ArrowUp' ? options.length - 1 : Math.max(0, select.selectedIndex));
            }
        });

        list.addEventListener('keydown', function (event) {
            const index = options.indexOf(document.activeElement);
            if (event.key === 'ArrowDown' || event.key === 'ArrowUp' || event.key === 'Home' || event.key === 'End') {
                event.preventDefault();
                let berikut = index;
                if (event.key === 'ArrowDown') berikut = Math.min(index + 1, options.length - 1);
                if (event.key === 'ArrowUp') berikut = Math.max(index - 1, 0);
                if (event.key === 'Home') berikut = 0;
                if (event.key === 'End') berikut = options.length - 1;
                options[berikut]?.focus();
            } else if (event.key === 'Escape') {
                event.preventDefault();
                event.stopPropagation();
                tutup(true);
            } else if (event.key === 'Tab') {
                tutup(true);
            }
        });

        document.addEventListener('pointerdown', function (event) {
            if (!wrapper.contains(event.target)) tutup(false);
        });

        wrapper.addEventListener('focusout', function (event) {
            if (event.relatedTarget && !wrapper.contains(event.relatedTarget)) tutup(false);
        });

        select.addEventListener('change', sinkronkan);
        sinkronkan();
        wrapper.append(trigger, list);
        select.hidden = true;
    })();
</script>

<script>
    // Pencarian langsung tanpa reload halaman; query tetap diproses oleh Laravel.
    (function () {
        const form = document.getElementById('formCariDokumen');
        const input = document.getElementById('cariDokumen');
        const jenis = form && form.querySelector('select[name="jenis"]');
        const rows = document.getElementById('barisDokumen');
        const pesan = document.getElementById('pesanCariDokumen');
        if (!form || !input || !jenis || !rows || !pesan) return;

        let timer;
        let controller;
        let versi = 0;

        function jadwalkan(jeda) {
            clearTimeout(timer);
            if (controller) controller.abort();
            const versiSaatIni = ++versi;
            pesan.hidden = true;
            rows.setAttribute('aria-busy', 'true');
            timer = setTimeout(() => cariDokumen(versiSaatIni), jeda);
        }

        async function cariDokumen(versiSaatIni) {
            const request = new AbortController();
            controller = request;

            const url = new URL(form.action, window.location.href);
            const data = new URLSearchParams(new FormData(form));
            data.set('cari', input.value.trim());
            if (!data.get('cari')) data.delete('cari');
            if (data.get('jenis') === 'semua') data.delete('jenis');
            url.search = data.toString();

            try {
                const response = await fetch(url, {
                    signal: request.signal,
                    headers: { 'Accept': 'text/html' },
                    credentials: 'same-origin',
                    cache: 'no-store'
                });
                if (!response.ok) throw new Error('Pencarian gagal.');

                const html = await response.text();
                const hasil = new DOMParser().parseFromString(html, 'text/html');
                const barisBaru = hasil.getElementById('barisDokumen');
                if (!barisBaru) throw new Error('Tabel tidak ditemukan.');

                // Jangan tampilkan respons lama jika pengguna sudah mengetik lagi.
                if (versiSaatIni !== versi) return;

                rows.replaceChildren(...Array.from(barisBaru.children, function (row) {
                    return document.importNode(row, true);
                }));
                const lokasi = new URL(window.location.href);
                lokasi.search = data.toString();
                window.history.replaceState(window.history.state, '', lokasi);
            } catch (error) {
                if (error.name === 'AbortError' || versiSaatIni !== versi) return;
                pesan.textContent = 'Pencarian belum berhasil. Coba ketik kembali atau muat ulang halaman.';
                pesan.hidden = false;
            } finally {
                if (versiSaatIni === versi) {
                    rows.removeAttribute('aria-busy');
                    controller = null;
                }
            }
        }

        input.addEventListener('input', () => jadwalkan(200));
        jenis.addEventListener('change', () => jadwalkan(0));
        form.addEventListener('submit', function (event) {
            event.preventDefault();
            jadwalkan(0);
        });
    })();
</script>

<script>
    (function () {
        const menu = document.getElementById('menuUnduhMassal');
        if (!menu) return;
        document.addEventListener('pointerdown', function (event) {
            if (menu.open && !menu.contains(event.target)) menu.open = false;
        });
        menu.addEventListener('keydown', function (event) {
            if (event.key === 'Escape' && menu.open) {
                event.preventDefault();
                event.stopPropagation();
                menu.open = false;
                menu.querySelector('summary').focus();
            }
        });
    })();
</script>

@endsection
