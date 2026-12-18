@extends('layouts.app')

@section('title', 'Prestasi')

@section('content')

<div class="prestasi-container-wrapper">
    <div class="prestasi-content-inner">

        <div class="breadcrumb-container">
            <div class="breadcrumb">
                <a href="{{ route('home') }}">Home</a> › <b>Prestasi</b>
            </div>
        </div>

        <div class="prestasi-header-section">
            <h1 class="prestasi-main-title">PRESTASI SMPN 02 BATEALIT</h1>
            <p class="prestasi-sub-title">Apresiasi yang sebesar-besarnya atas pencapaian yang telah diraih dan semoga semakin lebih baik pada lomba-lomba berikutnya</p>
        </div>

        <div class="prestasi-card-grid">

            @foreach($prestasis as $prestasi)

                <a href="{{ route('prestasi.show', $prestasi->id) }}" class="prestasi-card-link">

                    <div class="prestasi-poster-card">

                        <div class="prestasi-poster-image-box">
                            <img
                                src="{{ $prestasi->gambar ? asset('storage/'.$prestasi->gambar) : asset('images/default.jpg') }}"
                                alt="{{ $prestasi->judul }}">
                        </div>

                        <div class="prestasi-poster-body">
                            <h3>{{ $prestasi->judul }}</h3>
                        </div>

                    </div>

                </a>

            @endforeach

        </div>

    </div>
</div>

@endsection