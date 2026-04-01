<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class LogAktifitas extends Model
{
    protected $table = 'LogAktifitas';
    protected $fillable = ['aksi','deskripsi'];
}
