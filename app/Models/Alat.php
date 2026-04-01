<?php

namespace App\Models;

use App\Http\Controllers\KategoriController;
use Dflydev\DotAccessData\Data;
use Illuminate\Database\Eloquent\Model;

class Alat extends Model
{
    protected $table = 'alats';

    protected $fillable =[
        'nama_alat',
        'kategori_id',
        'deskripsi',
        'kondisi',
        'status',
    ];

    public function kategori(){
        return $this->belongsTo(Kategori::class);
    }

    public function alat(){
        return $this->hasMany(DataPeminjaman::class, 'id_alat');
    }
}
