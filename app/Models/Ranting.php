<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Ranting extends Model
{
    protected $table = 'ranting';
    public $timestamps = false;
    protected $fillable = ['cabang_id', 'nama_ranting', 'status'];

    public function cabang()
    {
        return $this->belongsTo(Cabang::class, 'cabang_id');
    }

    public function anggotas()
    {
        return $this->hasMany(Anggota::class, 'ranting_id');
    }
}