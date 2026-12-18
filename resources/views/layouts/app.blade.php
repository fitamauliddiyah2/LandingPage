<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>@yield('title', 'SMPN 02 Batealit')</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <link rel="icon" type="image/png" href="{{ asset('images/logo.png') }}">
    <link rel="stylesheet" href="{{ asset('css/style.css') }}">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons/font/bootstrap-icons.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Nunito+Sans:wght@400;600;700;800&display=swap" rel="stylesheet">
</head>
<body>

<div class="topbar">
    <div class="topbar-inner">
        <span>Hubungi Kami</span>
        <span>📞 +62291435733</span>
        <span>✉ smpn02batealit@gmail.com</span>
    </div>
</div>

<header class="navbar">
    <div class="nav-inner">
        <a href="{{ route('home') }}">
            <img src="{{ asset('images/logo.png') }}" class="logo" alt="Logo">
        </a>

        <nav>
    <a href="{{ route('home') }}">BERANDA</a>
    <a href="{{ route('profil') }}">PROFIL</a>

    
    <div class="dropdown">
        <a href="">INFORMASI ▾</a>

        <div class="dropdown-menu">
            <a href="{{ route('berita.index') }}">Berita</a>
             <a href="{{ route('prestasi.index') }}">Prestasi</a>
            <a href="{{ route('galeri.index') }}">Galeri</a>
            <a href="{{ route('agenda.index') }}">Agenda</a>
            <a href="{{ route('pengumuman.index') }}">Pengumuman</a>
        </div>
    </div>

    <a href="{{ route('kontak') }}">KONTAK</a>
    
    
</nav>
    </div>
</header>

<main>
    @yield('content')
</main>

<footer class="footer">
    <div class="footer-container">

        <!-- KOLOM 1 -->
        <div class="footer-box">
            <div class="footer-brand">
                <img src="{{ asset('images/logo.png') }}" alt="Logo" class="footer-logo">

                <div>
                    <h2>SMPN 02 BATEALIT</h2>
                    <p>
                        Sekolah Menengah Pertama Negeri unggulan
                        yang berkomitmen menghasilkan generasi
                        cerdas, berkarakter, dan berprestasi.
                    </p>

                    <div class="footer-info">
                        <p><strong>NPSN:</strong> 20330206</p>
                        <p><strong>Akreditasi:</strong> B</p>
                    </div>
                </div>
            </div>
        </div>

        <!-- KOLOM 2 -->
        <div class="footer-box">
            <h3>Kontak</h3>

            <p>📍 Desa Batealit RT. 12 RW. 03, Batealit, Kec. Batealit, Kab. Jepara, Jawa Tengah.</p>
            <p>📞 0812-3456-7890</p>
            <p>✉ smpn02batealit@gmail.com</p>

            <div class="jam">
                <strong>Jam Layanan TU:</strong>
                <p>Senin - Kamis: 07.00 - 15.00 WIB</p>
                <p>Jumat: 07.00 - 11.30 WIB</p>
            </div>
        </div>

        <!-- KOLOM 3 -->
        <div class="footer-box">
            <h3>Tautan Cepat</h3>

            <ul>
                <li><a href="{{ route('profil') }}">Sejarah Sekolah</a></li>
                <li><a href="{{ route('kontak') }}">Kontak</a></li>
            </ul>
        </div>

        <!-- KOLOM 4 -->
        <div class="footer-box">
            <h3>Informasi</h3>

            <ul>
                <li><a href="{{ route('berita.index') }}">Berita</a></li>
                <li><a href="{{ route('galeri.index') }}">Galeri</a></li>
                <li><a href="{{ route('prestasi.index') }}">Prestasi</a></li>
                <li><a href="{{ route('pengumuman.index') }}">Pengumuman</a></li>
                <li><a href="{{ route('agenda.index') }}">Agenda</a></li>
            </ul>

            <div class="footer-social">
                <h4>Ikuti Kami:</h4>

                <div class="social-icons">
                    <a href="#"><i class="bi bi-facebook"></i></a>
                    <a href="https://www.instagram.com/smpn2batealit/"><i class="bi bi-instagram"></i></a>
                    <a href="https://www.youtube.com/@SMPN2Batealit"><i class="bi bi-youtube"></i></a>
                </div>
            </div>
        </div>

    </div>

    <div class="footer-bottom">
        © {{ date('Y') }} SMPN 02 Batealit. Semua hak cipta dilindungi.
    </div>
</footer>

</body>
</html>
