<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Guru extends Model
{
    protected $fillable = [
        'nama',
        'kategori',
        'mata_pelajaran',
        'pendidikan',
        'status',
    ];
}