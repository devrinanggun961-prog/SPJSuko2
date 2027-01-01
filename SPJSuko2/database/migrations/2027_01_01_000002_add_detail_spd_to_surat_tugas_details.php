<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // Cukup tambahkan satu kolom nullable. Data dan nomor surat lama tetap utuh.
        if (!Schema::hasColumn('surat_tugas_details', 'detail_spd')) {
            Schema::table('surat_tugas_details', function (Blueprint $table) {
                $table->text('detail_spd')->nullable();
            });
        }
    }

    public function down(): void
    {
        if (Schema::hasColumn('surat_tugas_details', 'detail_spd')) {
            Schema::table('surat_tugas_details', function (Blueprint $table) {
                $table->dropColumn('detail_spd');
            });
        }
    }
};
