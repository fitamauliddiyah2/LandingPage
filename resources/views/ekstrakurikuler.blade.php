@extends('layouts.app')

@section('title', 'Ekstrakurikuler')

@section('content')

<section class="ekskul-section">

    <div class="ekskul-title">
        <h1>Ekstrakurikuler</h1>

        <p>
            Di sekolah SMP Negeri 2 Batealit terdapat berbagai kegiatan ekstrakurikuler,
            kalian dapat bergabung dan temukan pengalaman lebih.
        </p>
    </div>

    <div class="ekskul-wrapper">

        @forelse ($ekstrakurikulers as $item)
            <div class="ekskul-card">
                @if ($item->gambar)
                    <img src="{{ asset('storage/' . $item->gambar) }}" alt="{{ $item->nama }}">
                @elseif(file_exists(public_path('images/' . strtolower($item->nama) . '.jpeg')))
                    <img src="{{ asset('images/' . strtolower($item->nama) . '.jpeg') }}" alt="{{ $item->nama }}">
                @elseif(file_exists(public_path('images/' . strtolower($item->nama) . '.jpg')))
                    <img src="{{ asset('images/' . strtolower($item->nama) . '.jpg') }}" alt="{{ $item->nama }}">
                @else
                    <img src="{{ asset('images/logo.png') }}" alt="{{ $item->nama }}">
                @endif

                <h3>{{ $item->nama }}</h3>

                @if($item->pembina)
                    <span>Pembina</span>
                    <p>{{ $item->pembina }}</p>
                @endif

                @if($item->deskripsi)
                    <p class="mt-2 text-muted" style="font-size: 0.9rem;">{{ $item->deskripsi }}</p>
                @endif
            </div>
        @empty
            <div class="w-100 text-center py-4">
                <p>Belum ada data ekstrakurikuler yang ditambahkan.</p>
            </div>
        @endforelse

    </div>

</section>

@endsection