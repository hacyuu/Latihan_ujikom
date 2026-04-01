<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Kategori extends Model
{
    protected $tabke = 'kategoris';

    protected $fillable = [
        'nama_kategori',

        
    ];

    public function kategori(){
        return $this->hasMany(Alat::class, 'kategori_id');
    }
}
