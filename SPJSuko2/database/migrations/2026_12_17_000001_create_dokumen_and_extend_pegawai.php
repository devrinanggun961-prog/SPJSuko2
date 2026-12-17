<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
return new class extends Migration {
    public function up(): void {
        Schema::table('pegawai', function (Blueprint $table) { $table->string('pangkat_golongan')->nullable()->after('nip'); });
        Schema::create('dokumen', function (Blueprint $table) {
            $table->id(); $table->string('jenis',40); $table->string('nomor')->nullable(); $table->date('tanggal')->nullable();
            $table->json('data'); $table->foreignId('created_by')->nullable()->constrained('users')->nullOnDelete(); $table->timestamps();
            $table->index(['jenis','created_at']);
        });
    }
    public function down(): void { Schema::dropIfExists('dokumen'); Schema::table('pegawai', function (Blueprint $table) { $table->dropColumn('pangkat_golongan'); }); }
};
