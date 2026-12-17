<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;
class Dokumen extends Model
{
    protected $table = 'dokumen';
    protected $fillable = ['jenis','nomor','tanggal','data','created_by'];
    protected function casts(): array { return ['tanggal'=>'date','data'=>'array']; }
}
