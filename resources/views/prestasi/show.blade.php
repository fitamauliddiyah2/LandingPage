@extends('layouts.app')

@section('title', $prestasi->judul)

@section('content')

<div class="detail-wrapper">
    <div class="detail-page">

        <main class="detail-main">
            <div class="breadcrumb">
                <a href="{{ route('home') }}">Home</a> › <a href="{{ route('prestasi.index') }}">Prestasi</a> › <b>Detail</b>
            </div>

            <h1 class="prestasi-title">{{ $prestasi->judul }}</h1>

            <div class="detail-meta">
                <span class="meta-item">
                    <i class="bi bi-calendar3"></i> 
                    {{ $prestasi->tanggal ? \Carbon\Carbon::parse($prestasi->tanggal)->translatedFormat('d F Y') : '-' }}
                </span>
                <span class="meta-item">
                    <i class="bi bi-building"></i> SMPN 02 Batealit
                </span>
            </div>

            @if($prestasi->gambar)
                <div class="detail-image-box prestasi-image-box">
                    <img src="{{ asset('storage/' . $prestasi->gambar) }}" alt="{{ $prestasi->judul }}">
                </div>
            @else
                <div class="detail-image-box prestasi-image-box">
                    <img src="{{ asset('images/default.jpg') }}" alt="{{ $prestasi->judul }}">
                </div>
            @endif

            <div class="detail-isi prestasi-isi">
                @if($prestasi->isi)
                    {!! nl2br(e($prestasi->isi)) !!}
                @else
                    <p class="text-muted"><i>Tidak ada deskripsi tambahan untuk prestasi ini.</i></p>
                @endif
            </div>

            <div class="back-button-container">
                <a href="{{ route('prestasi.index') }}" class="btn-kembali-prestasi">
                    <i class="bi bi-arrow-left"></i> Kembali ke Daftar Prestasi
                </a>
            </div>
        </main>

        <aside class="detail-sidebar">
            <div class="sidebar-block">
                <h3>PRESTASI LAINNYA</h3>
                @forelse($prestasiTerbaru as $item)
                    <a href="{{ route('prestasi.show', $item->id) }}" class="side-prestasi-item">
                        <div class="side-prestasi-thumb">
                            <img src="{{ $item->gambar ? asset('storage/' . $item->gambar) : asset('images/default.jpg') }}" alt="{{ $item->judul }}">
                        </div>
                        <div class="side-prestasi-info">
                            <span class="side-prestasi-title">{{ $item->judul }}</span>
                            <small class="side-prestasi-date">
                                <i class="bi bi-calendar-event"></i> 
                                {{ $item->tanggal ? \Carbon\Carbon::parse($item->tanggal)->translatedFormat('d M Y') : '-' }}
                            </small>
                        </div>
                    </a>
                @empty
                    <p class="text-muted text-center py-3">Tidak ada prestasi lainnya.</p>
                @endforelse
            </div>

            <div class="sidebar-block">
                <h3>ARSIP & KATEGORI</h3>
                <a href="{{ route('berita.index') }}"><i class="bi bi-newspaper"></i> Berita Kegiatan</a>
                <a href="{{ route('prestasi.index') }}" class="active"><i class="bi bi-trophy"></i> Prestasi Sekolah</a>
                <a href="{{ route('galeri.index') }}"><i class="bi bi-images"></i> Galeri Foto</a>
                <a href="{{ route('agenda.index') }}"><i class="bi bi-calendar-check"></i> Agenda Sekolah</a>
                <a href="{{ route('pengumuman.index') }}"><i class="bi bi-bell"></i> Pengumuman</a>
            </div>
        </aside>

    </div>
</div>

@endsection