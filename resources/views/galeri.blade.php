@extends('layouts.app')

@section('title', 'Galeri')

@section('content')

<section class="galeri-section">

    <div class="section-title">
        <span></span>
        <h2>ARCHIVES: <b>GALERI</b></h2>
    </div>

    <div class="galeri-grid" id="galeriGrid">

        @forelse ($galeris as $item)
            <div class="galeri-item {{ $item->is_wide ? 'wide' : '' }}">
                @if ($item->gambar)
                    <img src="{{ asset('storage/' . $item->gambar) }}" alt="{{ $item->judul }}">
                @else
                    <img src="{{ asset('images/logo.png') }}" alt="{{ $item->judul }}">
                @endif
                <div class="overlay">
                    <span>{{ $item->judul }}</span>
                </div>
            </div>
        @empty
            <div class="w-100 text-center py-4">
                <p>Belum ada foto dalam galeri.</p>
            </div>
        @endforelse

    </div>

</section>

<script>
    // Klik item → tampilkan overlay (berguna di HP)
    document.querySelectorAll('.galeri-item').forEach(function(item) {
        item.addEventListener('click', function() {
            var isActive = this.classList.contains('active');
            document.querySelectorAll('.galeri-item').forEach(function(i) {
                i.classList.remove('active');
            });
            if (!isActive) {
                this.classList.add('active');
            }
        });
    });

    // Klik di luar → sembunyikan semua overlay
    document.addEventListener('click', function(e) {
        if (!e.target.closest('.galeri-item')) {
            document.querySelectorAll('.galeri-item').forEach(function(i) {
                i.classList.remove('active');
            });
        }
    });
</script>

@endsection