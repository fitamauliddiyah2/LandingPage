<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Kontak;
use Illuminate\Http\Request;

class KontakAdminController extends Controller
{
    public function index()
    {
        $items = Kontak::all();

        return view('admin.kontak.index', compact('items'));
    }

    public function create()
    {
        return view('admin.kontak.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'telepon' => 'required|string|max:255',
            'email' => 'required|email|max:255',
            'alamat' => 'required|string',
            'map_url' => 'nullable|string',
        ]);

        Kontak::create($request->only(['telepon', 'email', 'alamat', 'map_url']));

        return redirect()
            ->route('admin.kontak.index')
            ->with('success', 'Kontak berhasil ditambahkan');
    }

    public function edit($id)
    {
        $item = Kontak::findOrFail($id);

        return view('admin.kontak.edit', compact('item'));
    }

    public function update(Request $request, $id)
    {
        $item = Kontak::findOrFail($id);

        $request->validate([
            'telepon' => 'required|string|max:255',
            'email' => 'required|email|max:255',
            'alamat' => 'required|string',
            'map_url' => 'nullable|string',
        ]);

        $item->update($request->only(['telepon', 'email', 'alamat', 'map_url']));

        return redirect()
            ->route('admin.kontak.index')
            ->with('success', 'Kontak berhasil diupdate');
    }

    public function destroy($id)
    {
        $item = Kontak::findOrFail($id);
        $item->delete();

        return redirect()
            ->route('admin.kontak.index')
            ->with('success', 'Kontak berhasil dihapus');
    }
}
