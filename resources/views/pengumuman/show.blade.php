@extends('layouts.app')

@section('title', $pengumuman->judul)

@section('content')

<div class="detail-wrapper">
    <div class="detail-page">

        {{-- ─── MAIN CONTENT ─── --}}
        <main class="detail-main">

            <div class="breadcrumb">
                <a href="{{ url('/') }}">Home</a> ›
                <a href="{{ route('pengumuman.index') }}">Pengumuman</a> ›
                {{ $pengumuman->judul }}
            </div>

            <h1>{{ $pengumuman->judul }}</h1>

            

           @if($pengumuman->gambar)
    <img src="{{ asset('storage/' . $pengumuman->gambar) }}"
         alt="{{ $pengumuman->judul }}"
         style="max-width: 60%; height: auto; display: block; margin: 16px 0;">
@endif

            <div class="detail-isi">
                {!! nl2br(e($pengumuman->isi)) !!}
            </div>

            @if($pengumuman->file)
                <a href="{{ asset('storage/' . $pengumuman->file) }}"
                   target="_blank"
                   class="btn btn-download"
                   style="margin-right: 8px;">
                    Download Lampiran
                </a>
            @endif

            <a href="{{ route('pengumuman.index') }}" class="btn">
                Kembali
            </a>

        </main>

        {{-- ─── SIDEBAR ─── --}}
        <aside class="detail-sidebar">

            {{-- Search --}}
            <form class="search-box" action="{{ route('pengumuman.index') }}" method="GET">
                <input type="text" name="q"
                       value="{{ request('q') }}"
                       placeholder="Cari pengumuman...">
                <button type="submit">Search</button>
            </form>

            {{-- Postingan Terbaru --}}
            <div class="sidebar-block">
                <h3>POSTINGAN TERBARU</h3>
                @foreach($postinganTerbaru ?? [] as $post)
                    <a href="{{ $post['url'] }}">{{ $post['judul'] }}</a>
                @endforeach
            </div>

            {{-- Arsip --}}
            <div class="sidebar-block">
                <h3>ARSIP</h3>
                <a href="{{ route('berita.index') }}">Berita</a>
                <a href="{{ route('pengumuman.index') }}">Pengumuman</a>
                <a href="{{ url('/agenda') }}">Agenda</a>
                <a href="{{ url('/galeri') }}">Galeri</a>
            </div>

            {{-- Kategori --}}
            <div class="sidebar-block">
                <h3>KATEGORI</h3>
                <a href="{{ route('berita.index') }}">Berita</a>
                <a href="{{ route('pengumuman.index') }}">Pengumuman</a>
            </div>

            {{-- Pengumuman Terbaru --}}
            <div class="sidebar-block">
                <h3>PENGUMUMAN</h3>
                @foreach($pengumumanTerbaru ?? [] as $item)
                    <small class="tgl">{{ $item->created_at->format('d/m/Y') }}</small>
                    <a href="{{ route('pengumuman.show', $item->id) }}">{{ $item->judul }}</a>
                @endforeach
            </div>

        </aside>

    </div>
</div>

@endsection