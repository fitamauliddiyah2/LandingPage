@extends('layouts.app')

@section('title', 'Pengumuman')

@section('content')

<div class="archive-wrapper">

    <div class="breadcrumb">
        Home › <b>Pengumuman</b>
    </div>

    <div class="section-title">
        <span></span>
        <h2>ARCHIVES: <b>PENGUMUMAN</b></h2>
    </div>

    <div class="berita-grid archive-grid">

        @forelse($pengumumans as $item)

            <a href="{{ route('pengumuman.show', $item->id) }}" class="berita-card-link">

                <div class="berita-card">

                    <div class="news-image-box">

                        <img src="{{ $item->gambar ? asset('storage/'.$item->gambar) : asset('images/logo.png') }}"
                             alt="{{ $item->judul }}">

                        

                    </div>

                    <div class="berita-body">

                        <h3>{{ $item->judul }}</h3>

                        <div class="meta">
                            <span>SMPN 02 Batealit</span>
                            <small>{{ $item->created_at->format('d/m/Y') }}</small>
                        </div>

                    </div>

                </div>

            </a>

        @empty

            <p style="padding:20px;">
                Belum ada pengumuman.
            </p>

        @endforelse

    </div>

    <div class="pagination-box">
        {{ $pengumumans->links() }}
    </div>

</div>

@endsection