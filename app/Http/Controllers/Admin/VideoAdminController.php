<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Video;
use Illuminate\Http\Request;

class VideoAdminController extends Controller
{
    public function index()
    {
        $videos = Video::latest()->get();

        return view('admin.video.index', compact('videos'));
    }

    public function create()
    {
        return view('admin.video.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'judul' => 'required',
            'video' => 'required|mimes:mp4,mov,avi|max:50000'
        ]);

        $file = $request->file('video');

        $namaVideo = time() . '.' . $file->getClientOriginalExtension();

        $file->move(public_path('video'), $namaVideo);

        Video::create([
            'judul' => $request->judul,
            'video' => $namaVideo
        ]);

        return redirect()
            ->route('admin.video.index')
            ->with('success', 'Video berhasil ditambahkan');
    }

    public function edit($id)
    {
        $item = Video::findOrFail($id);

        return view('admin.video.edit', compact('item'));
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'judul' => 'required',
            'video' => 'nullable|mimes:mp4,mov,avi|max:50000'
        ]);

        $item = Video::findOrFail($id);

        $item->judul = $request->judul;

        if ($request->hasFile('video')) {

            $file = $request->file('video');

            $namaVideo = time() . '.' . $file->getClientOriginalExtension();

            $file->move(public_path('video'), $namaVideo);

            $item->video = $namaVideo;
        }

        $item->save();

        return redirect()
            ->route('admin.video.index')
            ->with('success', 'Video berhasil diupdate');
    }

    public function destroy($id)
    {
        $item = Video::findOrFail($id);

        $item->delete();

        return redirect()
            ->route('admin.video.index')
            ->with('success', 'Video berhasil dihapus');
    }
}