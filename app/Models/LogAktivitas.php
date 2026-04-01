<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class LogAktivitas extends Model
{
    protected $table = 'LogAktivitas';
    protected $fillable = [
        'aksi',
        'deskripsi'
    ];
}
