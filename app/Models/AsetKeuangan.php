<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class AsetKeuangan extends Model
{
    use HasFactory;

    protected $table = 'aset_keuangan';  // ← INI YANG PALING PENTING
    protected $primaryKey = 'id';
    public $timestamps = false;

    protected $fillable = [
        'jenis',
        'jumlah',
        'keterangan',
        'lokasi',
        'status_pajak',
        'masjid_id',
        'tanggal'
    ];

    public function masjid()
    {
        return $this->belongsTo(Masjid::class, 'masjid_id');
    }
}