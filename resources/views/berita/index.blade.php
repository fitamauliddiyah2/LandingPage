@extends('layouts.app')

@section('title', 'Berita')

@section('content')

<div class="archive-wrapper">

    <div class="breadcrumb">
        Home › <b>News</b>
    </div>

    <div class="section-title">
        <span></span>
        <h2>ARCHIVES: <b>NEWS</b></h2>
    </div>

    <div class="berita-grid archive-grid">
        @foreach($beritas as $berita)
<a href="{{ route('berita.show', $berita->id) }}" class="berita-card-link">
    <div class="berita-card">

        <div class="news-image-full">
            <img src="{{ $berita->gambar_url }}" alt="{{ $berita->judul }}">
        </div>

        <div class="berita-body">
            <h3>{{ $berita->judul }}</h3>

            <div class="meta">
                <span>{{ $berita->created_at->format('d/m/Y') }}</span>
            </div>
        </div>

    </div>
</a>
        @endforeach
    </div>

    <div class="pagination-box">
        {{ $beritas->links() }}
    </div>

</div>

@endsection