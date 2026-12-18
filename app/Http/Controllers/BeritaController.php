<?php

namespace App\Http\Controllers;

use App\Models\Berita;
use App\Models\Pengumuman;

class BeritaController extends Controller
{
    public function index()
    {
        $beritas = Berita::latest()->paginate(8);

        return view('berita.index', compact('beritas'));
    }

    public function show($id)
    {
        $berita = Berita::findOrFail($id);

        $beritasTerbaru = Berita::latest()->take(5)->get();
        $pengumumans = Pengumuman::latest()->take(5)->get();

        return view('berita.show', compact(
            'berita',
            'beritasTerbaru',
            'pengumumans'
        ));
    }
}