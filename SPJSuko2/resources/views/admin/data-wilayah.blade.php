
@extends('layouts.admin')

@section('title', 'Data Desa dan Sekolah')
@section('page-title', 'Data Desa dan Sekolah')

@section('content')

<style>
    .wilayah-grid {
        display: grid;
        grid-template-columns: 1fr 1fr;
        gap: 20px;
    }

    .wilayah-box {
        border: 1px solid #e5e9ef;
        border-radius: 10px;
        overflow: hidden;
    }

    .wilayah-box h3 {
        background: #123b64;
        color: white;
        padding: 15px;
        margin: 0;
    }

    .desa-nama {
        font-weight: bold;
        color: #555;
        margin-bottom: 8px;
    }

    .daftar-dusun {
        margin: 0;
        padding-left: 20px;
        color: #555;
        line-height: 1.8;
    }

    .daftar-dusun li {
        padding-left: 3px;
    }

    @media(max-width: 900px) {
        .wilayah-grid {
            grid-template-columns: 1fr;
        }
    }
</style>

<div class="content">

    <h2>🏫 Data Desa dan Sekolah</h2>
    <p>Daftar Desa, Dusun dan Sekolah di wilayah kerja Puskesmas Sukoharjo 2.</p>

    <div class="wilayah-grid">

        <!-- TABEL DESA -->
        <div class="wilayah-box">
            <h3>Data Desa</h3>

            <div class="table-wrap">
                <table>
                    <thead>
                        <tr>
                            <th>No</th>
                            <th>Nama Desa dan Dusun</th>
                        </tr>
                    </thead>

                    <tbody>
                        @php
                            $dataDesa = [
                                'Desa Tlogo' => [
                                    'Tlogo',
                                    'Gudang',
                                    'Tugon',
                                    'Tiyoso',
                                    'Plintaran'
                                ],

                                'Desa Pucungwetan' => [
                                    'Pandaklor',
                                    'Pandakkidul',
                                    'Pucungwetan',
                                    'Kalimangli'
                                ],

                                'Desa Pulus' => [
                                    'Tlodas',
                                    'Pulus'
                                ],

                                'Desa Kalibening' => [
                                    'Tembok',
                                    'Lamuk',
                                    'Kalibening',
                                    'Prumasan'
                                ],

                                'Desa Garunglor' => [
                                    'Karang Tengah',
                                    'Kalisalak',
                                    'Munggangsari'
                                ],

                                'Desa Kajeksan' => [
                                    'Kajeksan',
                                    'Wanalaga',
                                    'Slatri',
                                    'Banaran'
                                ],

                                'Desa Kupangan' => [
                                    'Kupangan',
                                    'Kedawung'
                                ],
                            ];
                        @endphp

                        @foreach ($dataDesa as $desa => $dusun)
                            <tr>
                                <td>{{ $loop->iteration }}</td>

                                <td>
                                    <div class="desa-nama">
                                        {{ $desa }}
                                    </div>

                                    <ul class="daftar-dusun">
                                        @foreach ($dusun as $namaDusun)
                                            <li>{{ $namaDusun }}</li>
                                        @endforeach
                                    </ul>
                                </td>
                            </tr>
                        @endforeach

                    </tbody>
                </table>
            </div>
        </div>

        <!-- TABEL SEKOLAH -->
        <div class="wilayah-box">
            <h3>Data Sekolah</h3>

            <div class="table-wrap">
                <table>
                    <thead>
                        <tr>
                            <th>No</th>
                            <th>Nama Sekolah</th>
                        </tr>
                    </thead>

                    <tbody>
                        @foreach ([
                            'SDN 01 Tlogo',
                            'SDN 02 Tlogo',
                            'SDN 03 Tlogo',
                            'SDN 01 Pucungwetan',
                            'SDN 02 Pucungwetan',
                            'SDN Pulus',
                            'SDN 01 Kalibening',
                            'SDN 02 Kalibening',
                            'SDN 01 Garunglor',
                            'SDN 02 Garunglor',
                            'SDN Kajeksan',
                            'SDN Kupangan',
                            'SMP N 3 Sukoharjo',
                            'SMP N 4 Satu Atap Sukoharjo',
                            'MTs Al Fikri Sukoharjo',
                            'MA Andalusia',
                            'TK Melati Kupangan',
                            'TK Kalibening 2',
                            'TK Pertiwi 1 Tlogo',
                            'TK Pertiwi 2 Tlogo',
                            'TK Pertiwi 3 Tlogo',
                            'TK Tunas Harapan Kalibening',
                            'TK Setyarini Pucungwetan',
                            'TK Setiabudi Kajeksan',
                            'TK Garunglor 1',
                            'TK Garunglor 2',
                            'TK Pertiwi Pulus',
                            'RA Masyitoh Kalibening',
                            'RA Masyitoh Banaran',
                            'PAUD Melati Kupangan',
                            'PAUD Tunas Bangsa Tlogo',
                            'PAUD Mentari Pucungwetan',
                            'PAUD Setiabudi Kajeksan',
                            'PAUD Pelangiku',
                            'KB Mutiara Laut Kalibening',
                            'KB Tunas Harapan Kalibening'
                        ] as $sekolah)

                            <tr>
                                <td>{{ $loop->iteration }}</td>
                                <td>{{ $sekolah }}</td>
                            </tr>

                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>

    </div>
</div>

@endsection
