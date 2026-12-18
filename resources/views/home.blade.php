@extends('layouts.app')

@section('title', 'SMPN 02 Batealit')

@section('content')

<section class="hero" id="hero"
    style="background-image: linear-gradient(rgba(0,0,0,.1), rgba(0,0,0,.1)), url('{{ asset('images/b.jpeg') }}');">

    <div class="hero-text">
        <p>Selamat Datang di</p>
        <h1>SMPN 02 Batealit</h1>
        <a href="{{ route('profil') }}" class="btn">SELENGKAPNYA</a>
    </div>

    <div class="hero-menu">
        <div class="menu-card">
            <div class="icon">🎭</div>
            <div>
                <h3>EKSTRAKURIKULER</h3>
                <a href="{{ url('/ekstrakurikuler') }}">SELENGKAPNYA</a>
            </div>
        </div>

        <div class="menu-card">
            <div class="icon">🏫</div>
            <div>
                <h3>FASILITAS</h3>
                <a href="{{ url('/fasilitas') }}">SELENGKAPNYA</a>
            </div>
        </div>

        <div class="menu-card">
            <div class="icon">🏅</div>
            <div>
                <h3>PRESTASI</h3>
                <a href="{{ route('prestasi.index') }}">SELENGKAPNYA</a>
            </div>
        </div>
    </div>
</section>

<section class="berita-section">
    <div class="section-title">
        <span></span>
        <h2>BERITA <b>TERBARU</b></h2>
        <p>Update terkini seputar sekolah</p>
    </div>

    <div class="berita-grid">
        @forelse($beritas as $berita)
            <a href="{{ route('berita.show', $berita->id) }}" class="berita-card-link">
                <div class="berita-card">

<div class="news-image-full">
    <img
        src="{{ $berita->gambar_url }}"
        alt="{{ $berita->judul }}"
    >
</div>

                    <div class="berita-body">
                        <h3>{{ $berita->judul }}</h3>

                        <div class="meta">
                            <span>{{ $berita->created_at->format('d/m/Y') }}</span>
                            
                        </div>
                    </div>

                </div>
            </a>
        @empty
            <p>Belum ada berita.</p>
        @endforelse
    </div>
</section>

<section class="info-section">

    <!-- PENGUMUMAN -->
     
    <div class="info-box">

        <div class="section-heading">
            <span></span>
            <h2>PENGUMUMAN</h2>

            <a href="#" class="arrow-btn">›</a>
        </div>

        <div class="pengumuman-grid">

            @forelse($pengumumans as $pengumuman)

                <a href="{{ route('pengumuman.show', $pengumuman->id) }}"
                   class="pengumuman-item">

                    <span class="dot"></span>

                    <div>
                        <small>
                            {{ $pengumuman->created_at->format('d/m/Y') }}
                        </small>

                        <h4>{{ $pengumuman->judul }}</h4>
                    </div>

                </a>

            @empty

                <p>Belum ada pengumuman.</p>

            @endforelse

        </div>

    </div>

    <!-- AGENDA -->
    <div class="info-box">

        <div class="section-heading">
            <span></span>
            <h2>AGENDA</h2>

            <a href="#" class="arrow-btn">›</a>
        </div>

        @forelse($agendas as $agenda)

<a href="{{ route('agenda.show', $agenda->id) }}" class="agenda-item">

    <div class="date-box">
        <small>{{ $agenda->created_at->format('M') }}</small>
        <strong>{{ $agenda->created_at->format('d') }}</strong>
    </div>

    <div class="agenda-content">
        <h4>{{ $agenda->judul }}</h4>

        <div class="agenda-meta">
            <span>🕒 15:00 - 23:59</span>
            <span>📍 Web SMPN 02 Batealit</span>
        </div>
    </div>

</a>

@empty

<p>Belum ada agenda.</p>

@endforelse

    </div>

</section>

<!-- VIDEO TERBARU -->
<section class="video-section">

    <div class="section-title left">
        <span></span>
        <h2>VIDEO <b>TERBARU</b></h2>
        <p>Update video terbaru</p>
    </div>

    <div class="video-grid">

        @forelse($videos as $video)

            <div class="video-box" onclick="openVideo('{{ asset('video/' . $video->video) }}', '{{ addslashes($video->judul) }}')">

                <div class="video-thumbnail-wrapper">
                    <video preload="metadata">
                        <source src="{{ asset('video/' . $video->video) }}#t=0.5" type="video/mp4">
                    </video>
                    <div class="play-overlay">
                        <div class="play-icon">▶</div>
                    </div>
                </div>

                <h3>{{ $video->judul }}</h3>

            </div>

        @empty

            <p>Belum ada video.</p>

        @endforelse

    </div>

</section>

<!-- MODAL VIDEO -->
<div id="videoModal" class="video-modal">

    <div class="video-modal-content">
        <div class="video-modal-header">
            <h3 id="modalVideoTitle" class="video-modal-title">Video</h3>
            <span class="close-modal" onclick="closeVideo()">&times;</span>
        </div>
        <div class="video-wrapper">
            <video id="popupVideo" controls></video>
        </div>
    </div>

</div>

<!-- GURU -->
<section class="guru-slider-section">

    <div class="guru-overlay"></div>

    <div class="guru-content">

        <div class="guru-slider-title">

            <h2>GURU & TENAGA PENDIDIK</h2>

            <a href="{{ url('/guru-tenaga-kependidikan') }}" class="lihat-semua-btn">
                Lihat Semua
            </a>

        </div>

        
        <div class="swiper guruSwiper">
            <div class="swiper-wrapper">

                @forelse($gurus as $guru)
                    <div class="swiper-slide">
                        <div class="guru-slide-card">
                            <h4>{{ $guru->nama }}</h4>
                            <p>
                                {{ $guru->mata_pelajaran ?: $guru->jabatan }}
                            </p>
                        </div>
                    </div>
                @empty
                    <div class="swiper-slide">
                        <div class="guru-slide-card">
                            <h4>Belum ada data</h4>
                            <p>Guru & Tenaga Pendidik</p>
                        </div>
                    </div>
                @endforelse

            </div>

            <div class="swiper-button-next"></div>
            <div class="swiper-button-prev"></div>
        </div>

    </div>

</section>

<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.css">

<script src="https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.js"></script>

<script>
document.addEventListener('DOMContentLoaded', function () {

    new Swiper(".guruSwiper", {
        slidesPerView: 5,
        spaceBetween: 20,
        loop: true,
        autoplay: {
            delay: 2500,
            disableOnInteraction: false,
        },
        navigation: {
            nextEl: ".swiper-button-next",
            prevEl: ".swiper-button-prev",
        },
        breakpoints: {
            0: { slidesPerView: 1 },
            576: { slidesPerView: 2 },
            768: { slidesPerView: 3 },
            992: { slidesPerView: 5 }
        }
    });

});

// buka modal video
function openVideo(src, title) {

    // ambil video popup
    const modal = document.getElementById('videoModal');
    const popupVideo = document.getElementById('popupVideo');
    const modalTitle = document.getElementById('modalVideoTitle');

    if (modalTitle && title) {
        modalTitle.textContent = title;
    }

    // set source video
    popupVideo.src = src;

    // tampilkan modal
    modal.classList.add('show');

    // play video popup
    popupVideo.play();
}

// tutup modal
function closeVideo() {

    const modal = document.getElementById('videoModal');
    const popupVideo = document.getElementById('popupVideo');

    // pause popup
    popupVideo.pause();

    // reset popup
    popupVideo.currentTime = 0;

    // hapus source
    popupVideo.src = "";

    // sembunyikan modal
    modal.classList.remove('show');
}

// klik luar modal untuk close
window.addEventListener('click', function(event) {
    const modal = document.getElementById('videoModal');
    if (event.target === modal) {
        closeVideo();
    }
});

// tombol Escape untuk close modal
document.addEventListener('keydown', function(e) {
    if (e.key === 'Escape') {
        closeVideo();
    }
});
</script>
@endsection