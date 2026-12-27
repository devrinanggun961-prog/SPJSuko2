<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;

class Kegiatan extends Model
{
    protected $table = 'kegiatans';

    protected $fillable = [
    'nama_kegiatan',
    'jenis_keperluan',
    'tanggal',
    'jam',
    'lokasi',
    'maksud',
    'keterangan',
    'status',
    'shift',
];

    public function pegawai(): BelongsToMany
    {
        return $this->belongsToMany(
            Pegawai::class,
            'kegiatan_pegawai',
            'kegiatan_id',
            'pegawai_id'
        )->withTimestamps();
    }
}
