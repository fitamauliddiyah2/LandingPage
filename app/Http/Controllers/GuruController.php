<?php

namespace App\Http\Controllers;

use App\Models\Guru;

class GuruController extends Controller
{
    public function index()
    {
        $gurus = Guru::latest()->get();

        return view('guru', compact('gurus'));

        $kependidikans = Guru::where('kategori', 'kependidikan')
                ->orderBy('id', 'asc')
                ->get();

        return view('admin.guru.index', compact('gurus', 'kependidikans'));
    }

}