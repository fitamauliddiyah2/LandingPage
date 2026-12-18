<?php

namespace App\Http\Controllers;

use App\Models\Agenda;
use App\Models\Pengumuman;

class AgendaController extends Controller
{
    public function index()
    {
        $agendas = Agenda::latest()->paginate(10);

        return view('agenda.index', compact('agendas'));
    }

    public function show($id)
    {
        $agenda = Agenda::findOrFail($id);

        $agendaTerbaru = Agenda::where('id', '!=', $id)
            ->latest()
            ->take(5)
            ->get();

        $pengumumans = Pengumuman::latest()
            ->take(5)
            ->get();

        return view('agenda.show', compact(
            'agenda',
            'agendaTerbaru',
            'pengumumans'
        ));
    }
}