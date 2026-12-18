<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Guru;
use Illuminate\Http\Request;

class GuruAdminController extends Controller
{
    public function index()
    {
        $gurus = Guru::orderBy('id', 'asc')->get();

        return view('admin.guru.index', compact('gurus'));
    }

    public function create()
    {
        return view('admin.guru.create');
    }

    public function store(Request $request)
    {
        $data = $request->all();

        Guru::create($data);

        return redirect()
            ->route('admin.guru.index')
            ->with('success', 'Data guru berhasil ditambahkan');
    }

    public function edit($id)
    {
        $item = Guru::findOrFail($id);

        return view('admin.guru.edit', compact('item'));
    }

    public function update(Request $request, $id)
    {
        $item = Guru::findOrFail($id);

        $data = $request->all();

        $item->update($data);

        return redirect()
            ->route('admin.guru.index')
            ->with('success', 'Data guru berhasil diupdate');
    }

    public function destroy($id)
    {
        $item = Guru::findOrFail($id);

        $item->delete();

        return redirect()
            ->route('admin.guru.index')
            ->with('success', 'Data guru berhasil dihapus');
    }
}