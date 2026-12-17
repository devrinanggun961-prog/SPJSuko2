
@extends('layouts.admin')

@section('title', 'Dokumen Digital')
@section('page-title', 'Dokumen Digital')

@section('content')

<div class="content">
    <h2>📁 Dokumen Digital</h2>
    <p>Halaman penyimpanan dan pengelolaan dokumen digital SPJ.</p>

    <div class="table-wrap">
        <table>
            <thead>
                <tr>
                    <th>No</th>
                    <th>Nama Dokumen</th>
                    <th>Jenis Dokumen</th>
                    <th>Tanggal Upload</th>
                    <th>Keterangan</th>
                </tr>
            </thead>
            <tbody>
                <tr>
                    <td colspan="5" style="text-align:center;">
                        Belum ada dokumen digital.
                    </td>
                </tr>
            </tbody>
        </table>
    </div>
</div>

@endsection
