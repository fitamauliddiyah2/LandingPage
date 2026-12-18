@extends('layouts.app')

@section('title', 'Fasilitas Sekolah')

@section('content')

<div class="fasilitas-title">
    <h1>Fasilitas Sekolah</h1>

    <p>
        SMP Negeri 2 Batealit memiliki berbagai fasilitas yang mendukung
        kegiatan belajar mengajar dan aktivitas siswa.
    </p>
</div>

<div class="fasilitas-wrapper">

    @forelse ($fasilitas as $item)
        <div class="fasilitas-item">
            @if ($item->gambar)
                <img src="{{ asset('storage/' . $item->gambar) }}" alt="{{ $item->nama }}">
            @elseif(file_exists(public_path('images/' . strtolower($item->nama) . '.jpeg')))
                <img src="{{ asset('images/' . strtolower($item->nama) . '.jpeg') }}" alt="{{ $item->nama }}">
            @elseif(file_exists(public_path('images/' . strtolower($item->nama) . '.jpg')))
                <img src="{{ asset('images/' . strtolower($item->nama) . '.jpg') }}" alt="{{ $item->nama }}">
            @else
                <img src="{{ asset('images/logo.png') }}" alt="{{ $item->nama }}">
            @endif

            <div class="fasilitas-overlay">
                <span>{{ $item->nama }}</span>
            </div>
        </div>
    @empty
        <div class="w-100 text-center py-4">
            <p>Belum ada data fasilitas yang ditambahkan.</p>
        </div>
    @endforelse

</div>

@endsection