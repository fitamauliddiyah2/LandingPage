@extends('layouts.app')

@section('title', 'Kontak Kami')

@section('content')

<section class="kontak-section">

    <div class="kontak-title">
        <h1>Kontak Kami</h1>
    </div>

    <div class="kontak-wrapper">

        <!-- MAP -->
        <div class="kontak-map">
            <iframe
                src="{{ $kontak->map_url ?? 'https://www.google.com/maps?q=SMP+Negeri+2+Batealit&output=embed' }}"
                loading="lazy">
            </iframe>
        </div>

        <!-- INFO -->
        <div class="kontak-info">

            <div class="kontak-header">
                <img src="{{ asset('images/logo.png') }}" alt="Logo SMPN 2 Batealit">
            </div>

            <h2>Hubungi Kami</h2>

            <div class="kontak-item">
                <div class="kontak-icon">
                    <i class="bi bi-telephone-fill"></i>
                </div>

                <div class="kontak-text">
                    <h4>Telepon</h4>
                    <p>{{ $kontak->telepon ?? '0811-2767-122' }}</p>
                </div>
            </div>

            <div class="kontak-item">
                <div class="kontak-icon">
                    <i class="bi bi-envelope-fill"></i>
                </div>

                <div class="kontak-text">
                    <h4>Email</h4>
                    <p>{{ $kontak->email ?? 'smpn2batealit@yahoo.co.id' }}</p>
                </div>
            </div>

            <div class="kontak-item">
                <div class="kontak-icon">
                    <i class="bi bi-geo-alt-fill"></i>
                </div>

                <div class="kontak-text">
                    <h4>Alamat</h4>
                    <p>
                        {!! nl2br(e($kontak->alamat ?? "Jl. Setro Gondo Lumayu RT.12/03\nBatealit 59461, Jepara")) !!}
                    </p>
                </div>
            </div>

        </div>

    </div>

</section>

@endsection