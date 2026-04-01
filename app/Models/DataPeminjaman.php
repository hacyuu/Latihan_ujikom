<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class DataPeminjaman extends Model
{
    protected $table = 'data_peminjamen';

    protected $fillable = [
        'id_alat',
        'nama_peminjam',
        'tgl_pinjam',
        'tgl_kembali',
        'kondisi',
        'status',
    ];

    public function alat(){
        return $this->belongsTo(Alat::class, 'id_alat');
    }

}


