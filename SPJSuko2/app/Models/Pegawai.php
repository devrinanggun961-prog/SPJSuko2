<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Pegawai extends Model
{
    protected $table = 'pegawai';

    protected $fillable = ['nama', 'nip', 'pangkat_golongan', 'jabatan'];

    public function jadwal(): HasMany
    {
        return $this->hasMany(JadwalTugas::class, 'pegawai_id');
    }
}
