<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Berita;
use App\Models\Pengumuman;
use App\Models\Agenda;
use App\Models\Guru;
use App\Models\Prestasi;
use App\Models\Ekstrakurikuler;
use App\Models\Fasilitas;
use App\Models\Galeri;
use App\Models\Video;

class DashboardAdminController extends Controller
{
    public function index()
    {
        // Content Metrics
        $countBerita = Berita::count();
        $latestBerita = Berita::latest()->take(4)->get();

        $countPengumuman = Pengumuman::count();
        $latestPengumuman = Pengumuman::latest()->take(4)->get();

        $countAgenda = Agenda::count();
        $latestAgenda = Agenda::latest()->take(4)->get();
        $countGuru = Guru::count();
        $countPrestasi = Prestasi::count();
        $countEkstrakurikuler = Ekstrakurikuler::count();
        $countFasilitas = Fasilitas::count();
        $countGaleri = Galeri::count();
        $countVideo = Video::count();

        return view('admin.dashboard', compact(
            'countBerita',
            'latestBerita',
            'countPengumuman',
            'latestPengumuman',
            'countAgenda',
            'latestAgenda',
            'countGuru',
            'countPrestasi',
            'countEkstrakurikuler',
            'countFasilitas',
            'countGaleri',
            'countVideo'
        ));
    }
}
