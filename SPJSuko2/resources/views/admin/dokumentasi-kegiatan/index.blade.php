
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
    <form method="GET"
          action="{{ route('admin.dokumentasi-kegiatan') }}"
          style="
              display:flex;
              gap:10px;
              margin:25px 0;
              flex-wrap:wrap;
          ">

        <input
            type="text"
            name="cari"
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
                onchange="this.form.submit()"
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

    </form>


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

            <tbody>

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


                            {{-- TOMBOL HAPUS --}}
                            <form
                                method="POST"
                                action="{{ route(
                                    'admin.dokumen-digital.destroy',
                                    $item->kegiatan->id
                                ) }}"
                                style="display:inline-block;"
                                onsubmit="return confirm(
                                    'Yakin ingin menghapus jadwal ini?\n\nSeluruh relasi pegawai dan dokumen Surat Tugas terkait juga akan dihapus. Tindakan ini tidak dapat dibatalkan.'
                                );"
                            >

                                @csrf
                                @method('DELETE')

                                <button
                                    type="submit"
                                    title="Hapus Jadwal dan Dokumen"
                                    style="
                                        display:inline-flex;
                                        align-items:center;
                                        justify-content:center;
                                        width:34px;
                                        height:34px;
                                        border-radius:6px;
                                        background:#fee2e2;
                                        color:#dc2626;
                                        border:1px solid #fca5a5;
                                        cursor:pointer;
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
                                        <polyline points="3 6 5 6 21 6"/>
                                        <path d="M19 6l-1 14H6L5 6"/>
                                        <path d="M10 11v6"/>
                                        <path d="M14 11v6"/>
                                        <path d="M9 6V4h6v2"/>
                                    </svg>

                                </button>

                            </form>

                        </td>

                    </tr>

                @empty

                    <tr>
                        <td
                            colspan="5"
                            style="text-align:center; padding:25px;"
                        >
                            Belum ada dokumen digital.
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

@endsection
