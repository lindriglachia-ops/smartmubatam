<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Aum extends Model
{
    use HasFactory;

    protected $table = 'aum';  // ← INI PENTING! Mencegah Laravel mencari tabel 'aums'
    protected $primaryKey = 'id';
    public $timestamps = false;

    protected $fillable = [
        'nama_aum',
        'jenis',
        'cabang_id',
        'ranting_id',
        'alamat',
        'status',
        'jumlah_siswa',
        'jumlah_guru',
        'akreditasi',
        'tahun',
        'jumlah_pasien',
        'kapasitas_bed',
        'status_perizinan',
        'bulan'
    ];

    public function cabang()
    {
        return $this->belongsTo(Cabang::class, 'cabang_id');
    }

    public function ranting()
    {
        return $this->belongsTo(Ranting::class, 'ranting_id');
    }
}