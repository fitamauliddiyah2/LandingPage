@extends('layouts.app')

@section('title', $agenda->judul)

@section('content')

<div class="detail-wrapper">

    <div class="detail-page">

        <!-- CONTENT -->
        <main class="detail-main">

            <div class="breadcrumb">
                Home › Agenda › <b>{{ $agenda->judul }}</b>
            </div>

            <h1 class="agenda-title">
                {{ $agenda->judul }}
            </h1>

            <div class="detail-meta">
                <span>SMPN 02 BATEALIT</span>

                <small>
                    {{ \Carbon\Carbon::parse($agenda->tanggal)->format('d/m/Y') }}
                </small>
            </div>

            <div class="detail-isi">
                {!! nl2br(e($agenda->isi)) !!}
            </div>

            <a href="{{ route('agenda.index') }}" class="btn">
                Kembali
            </a>

        </main>

        <!-- SIDEBAR -->
        <aside class="detail-sidebar">

            <form class="search-box" action="{{ route('agenda.index') }}" method="GET">

                <input
                    type="text"
                    name="q"
                    placeholder="Cari agenda..."
                >

                <button type="submit">
                    Search
                </button>

            </form>

            <!-- AGENDA TERBARU -->
            <div class="sidebar-block">

                <h3>AGENDA TERBARU</h3>

                @forelse($agendaTerbaru as $item)

                    <a href="{{ route('agenda.show', $item->id) }}">
                        {{ $item->judul }}
                    </a>

                @empty

                    <p>Tidak ada agenda.</p>

                @endforelse

            </div>

            <!-- ARSIP -->
            <div class="sidebar-block">

                <h3>ARSIP</h3>

                <a href="{{ route('berita.index') }}">
                    Berita
                </a>

                <a href="{{ route('pengumuman.index') }}">
                    Pengumuman
                </a>

                <a href="{{ route('agenda.index') }}">
                    Agenda
                </a>

                <a href="{{ url('/galeri') }}">
                    Galeri
                </a>

            </div>

            <!-- KATEGORI -->
            <div class="sidebar-block">

                <h3>KATEGORI</h3>

                <a href="{{ route('agenda.index') }}">
                    Agenda Sekolah
                </a>

            </div>

            <!-- PENGUMUMAN -->
            <div class="sidebar-block">

                <h3>PENGUMUMAN</h3>

                @forelse($pengumumans as $pengumuman)

                    <a
                        href="{{ route('pengumuman.show', $pengumuman->id) }}"
                        class="side-list"
                    >

                        <span></span>

                        <div>

                            <small>
                                {{ $pengumuman->created_at->format('d/m/Y') }}
                            </small>

                            <p>
                                {{ $pengumuman->judul }}
                            </p>

                        </div>

                    </a>

                @empty

                    <p>Tidak ada pengumuman.</p>

                @endforelse

            </div>

        </aside>

    </div>

</div>


@endsection