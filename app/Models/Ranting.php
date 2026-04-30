<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Ranting extends Model
{
    use HasFactory;

    protected $table = 'ranting';
    protected $primaryKey = 'id';
    public $timestamps = false;

    protected $fillable = [
        'cabang_id',
        'nama_ranting',
        'status'
    ];

    public function cabang()
    {
        return $this->belongsTo(Cabang::class, 'cabang_id');
    }

    public function anggotas()
    {
        return $this->hasMany(Anggota::class, 'ranting_id');
    }
}