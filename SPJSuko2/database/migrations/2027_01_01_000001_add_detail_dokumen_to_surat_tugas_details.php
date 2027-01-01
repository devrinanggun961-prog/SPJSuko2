<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // Tabel lama sudah dipakai untuk nomor, dasar, dan tanggal Surat Tugas.
        // Tambahkan hanya kolom baru; jangan hapus atau reset data jadwal.
        foreach (['alat_angkut', 'tanggal_kembali', 'hasil_perjalanan'] as $column) {
            if (!Schema::hasColumn('surat_tugas_details', $column)) {
                Schema::table('surat_tugas_details', function (Blueprint $table) use ($column) {
                    match ($column) {
                        'alat_angkut' => $table->string('alat_angkut', 100)->nullable(),
                        'tanggal_kembali' => $table->date('tanggal_kembali')->nullable(),
                        'hasil_perjalanan' => $table->text('hasil_perjalanan')->nullable(),
                    };
                });
            }
        }
    }

    public function down(): void
    {
        Schema::table('surat_tugas_details', function (Blueprint $table) {
            $table->dropColumn(['alat_angkut', 'tanggal_kembali', 'hasil_perjalanan']);
        });
    }
};
