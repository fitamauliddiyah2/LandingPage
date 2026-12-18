@extends('layouts.app')

@section('title', 'Agenda')

@section('content')

<div class="archive-wrapper">

    <div class="breadcrumb">
        Home › <b>Agenda</b>
    </div>

    <div class="section-title">
        <span></span>
        <h2>ARCHIVES: <b>AGENDA</b></h2>
    </div>

    <div class="berita-grid archive-grid">

        @foreach($agendas as $agenda)

            <a href="{{ route('agenda.show', $agenda->id) }}" class="berita-card-link">

                <div class="berita-card">

                    <div class="news-image-box">

                        @if($agenda->gambar)
                            <img src="{{ asset('storage/'.$agenda->gambar) }}">
                        @else
                            <img src="{{ asset('images/logo.png') }}">
                        @endif


                    </div>

                    <div class="berita-body">

                        <h3>{{ $agenda->judul }}</h3>

                        <div class="meta">
                            <span>SMPN 02 BATEALIT</span>

                            <small>
                                {{ \Carbon\Carbon::parse($agenda->tanggal)->format('d/m/Y') }}
                            </small>
                        </div>

                    </div>

                </div>

            </a>

        @endforeach

    </div>

    <div class="pagination-box">
        {{ $agendas->links() }}
    </div>

</div>

@endsection