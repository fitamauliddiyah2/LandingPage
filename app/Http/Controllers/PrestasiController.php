<?php

namespace App\Http\Controllers;

use App\Models\Prestasi;

class PrestasiController extends Controller
{
    public function index()
    {
        $prestasis = Prestasi::latest()->get();

        return view('prestasi.index', compact('prestasis'));
    }

    public function show($id)
    {
        $prestasi = Prestasi::findOrFail($id);
        $prestasiTerbaru = Prestasi::where('id', '!=', $id)->latest()->take(5)->get();

        return view('prestasi.show', compact('prestasi', 'prestasiTerbaru'));
    }
}