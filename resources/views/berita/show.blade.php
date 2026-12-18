@extends('layouts.app')

@section('title', $berita->judul)

@section('content')

<div class="detail-wrapper">
    <div class="detail-page">

        <main class="detail-main">
            <div class="breadcrumb">
                Home › Berita › <b>{{ $berita->judul }}</b>
            </div>

            <h1>{{ $berita->judul }}</h1>

            <div class="detail-meta">
                <span>SMPN 02 Batealit</span>
                <small>{{ $berita->created_at->format('d/m/Y') }}</small>
            </div>

           <div class="detail-image-box">
                 <img src="{{ $berita->gambar_url }}"
                        alt="{{ $berita->judul }}">
            </div>

            <div class="detail-isi">
                {!! nl2br(e($berita->isi)) !!}
            </div>

            <a href="{{ url('/') }}" class="btn">Kembali</a>
        </main>

        <aside class="detail-sidebar">
    <form class="search-box" action="{{ route('berita.index') }}" method="GET">
        <input type="text" name="q" placeholder="Cari berita...">
        <button type="submit">Search</button>
    </form>

    <div class="sidebar-block">
        <h3>POSTINGAN TERBARU</h3>
        @foreach($beritasTerbaru as $item)
            <a href="{{ route('berita.show', $item->id) }}">
                {{ $item->judul }}
            </a>
        @endforeach
    </div>

    <div class="sidebar-block">
        <h3>ARSIP</h3>
        <a href="{{ route('berita.index') }}">Berita</a>
        <a href="{{ route('pengumuman.index') }}">Pengumuman</a>
        <a href="{{ url('/agenda') }}">Agenda</a>
        <a href="{{ url('/galeri') }}">Galeri</a>
    </div>

    <div class="sidebar-block">
        <h3>KATEGORI</h3>
        <a href="{{ route('berita.index') }}">Berita</a>
        <a href="{{ route('pengumuman.index') }}">Pengumuman</a>
    </div>

    <div class="sidebar-block">
        <h3>PENGUMUMAN</h3>
        @foreach($pengumumans as $pengumuman)
            <a href="{{ route('pengumuman.show', $pengumuman->id) }}" class="side-list">
                <span></span>
                <div>
                    <small>{{ $pengumuman->created_at->format('d/m/Y') }}</small>
                    <p>{{ $pengumuman->judul }}</p>
                </div>
            </a>
        @endforeach
    </div>
</aside>

    </div>
</div>

@endsection