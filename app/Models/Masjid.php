<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Masjid extends Model
{
    use HasFactory;

    protected $table = 'kegiatan';  // ← INI PENTING!
    protected $primaryKey = 'id';
    public $timestamps = false;

    protected $fillable = [
        'nama_kegiatan',
        'jenis',
        'deskripsi',
        'target',
        'progres_persen',
        'tanggal_mulai',
        'tanggal_selesai',
        'lokasi'
    ];
}
