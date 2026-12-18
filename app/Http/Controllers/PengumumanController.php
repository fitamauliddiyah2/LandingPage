<?php

namespace App\Http\Controllers;

use App\Models\Pengumuman;

class PengumumanController extends Controller
{
    public function index()
    {
        $pengumumans = Pengumuman::latest()->paginate(9);

        return view('pengumuman.index', compact('pengumumans'));
    }

    public function show($id)
    {
        $pengumuman = Pengumuman::findOrFail($id);

        $pengumumanTerbaru = Pengumuman::latest()
            ->take(5)
            ->get();

        return view(
            'pengumuman.show',
            compact('pengumuman', 'pengumumanTerbaru')
        );
    }
}