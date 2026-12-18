<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Berita;
use App\Models\Pengumuman;
use App\Models\Agenda;
use App\Models\Video;
use App\Models\Guru;

class HomeController extends Controller
{
    public function index()
    {
        return view('home', [
            'beritas' => Berita::latest()->take(4)->get(),
            'pengumumans' => Pengumuman::latest()->take(6)->get(),
            'agendas' => Agenda::latest()->take(3)->get(),
            'videos' => Video::latest()->take(4)->get(),
            'gurus' => Guru::latest()->take(6)->get(),
        ]);
    }
}