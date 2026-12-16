<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;


class JadwalTugas extends Model
{
    protected $table = 'jadwal_tugas';

    protected $fillable = [
        'pegawai_id',
        'tanggal',
        'bertugas',
    ];

    protected function casts(): array
    {
        return [
            'tanggal' => 'date',
            'bertugas' => 'boolean',
        ];
    }

    public function pegawai(): BelongsTo
    {
        return $this->belongsTo(Pegawai::class, 'pegawai_id');
    }
}
