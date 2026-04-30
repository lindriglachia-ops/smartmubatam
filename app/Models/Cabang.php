<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Cabang extends Model
{
    use HasFactory;

    protected $table = 'cabang';
    protected $primaryKey = 'id';
    public $timestamps = false;

    protected $fillable = [
        'nama_cabang',
        'status'
    ];

    public function rantings()
    {
        return $this->hasMany(Ranting::class, 'cabang_id');
    }

    public function anggotas()
    {
        return $this->hasMany(Anggota::class, 'cabang_id');
    }
}