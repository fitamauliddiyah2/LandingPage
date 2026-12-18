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

        return view('video.index', compact('videos'));
    }

    public function create()
    {
        return view('video.create');
    }
}