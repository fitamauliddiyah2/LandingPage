<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Storage;

class Berita extends Model
{
    protected $table = 'beritas';

    protected $fillable = [
        'judul',
        'gambar',
        'isi',
        'tanggal',
    ];

    protected $casts = [
        'tanggal' => 'date',
    ];

    public function getGambarUrlAttribute(): string
    {
        if ($this->gambar && Storage::disk('public')->exists($this->gambar)) {
            return asset('storage/' . $this->gambar);
        }

        return asset('images/a.jpeg');
    }
}