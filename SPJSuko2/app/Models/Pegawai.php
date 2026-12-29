<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use App\Models\Kegiatan;

class Pegawai extends Model
{
    protected $table = 'pegawai';

    protected $fillable = [
        'nama',
        'nip',
        'pangkat_gol',
        'jabatan',
    ];

    public function kegiatan(): BelongsToMany
    {
        return $this->belongsToMany(
            Kegiatan::class,
            'kegiatan_pegawai',
            'pegawai_id',
            'kegiatan_id'
        )->withTimestamps();
    }
}
