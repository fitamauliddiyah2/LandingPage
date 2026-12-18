@extends('adminlte::page')

@section('title', 'Dashboard Admin')

@section('content_header')
    <div class="d-flex justify-content-between align-items-center flex-wrap mb-2">
        <div>
            <h1 class="m-0 font-weight-bold text-dark"><i class="fas fa-tachometer-alt text-primary mr-2"></i>Dashboard</h1>
            <p class="text-muted mb-0 small">Ringkasan statistik dan aktivitas terkini Portal SMP Negeri 2 Batealit</p>
        </div>
        <div class="mt-2 mt-md-0">
            <span class="badge badge-light shadow-sm px-3 py-2 border text-secondary" style="font-size: 0.9rem;">
                <i class="far fa-calendar-alt text-primary mr-1"></i> <span id="current-date-display"></span>
            </span>
            <a href="{{ route('home') }}" target="_blank" class="btn btn-outline-primary btn-sm ml-2 font-weight-bold">
                <i class="fas fa-external-link-alt mr-1"></i> Lihat Website
            </a>
        </div>
    </div>
@stop

@section('content')

{{-- HERO WELCOME BANNER --}}
<div class="card border-0 shadow-sm overflow-hidden mb-4" style="background: linear-gradient(135deg, #0f172a 0%, #1e293b 40%, #0f766e 100%); border-radius: 16px;">
    <div class="card-body p-4 text-white position-relative">
        <div class="row align-items-center">
            <div class="col-lg-10 col-md-9">
                <div class="d-inline-flex align-items-center px-3 py-1 bg-white-10 rounded-pill mb-3" style="background: rgba(255,255,255,0.15); backdrop-filter: blur(8px);">
                    <i class="fas fa-school text-warning mr-2"></i>
                    <span class="small font-weight-bold text-uppercase tracking-wider">SMP Negeri 2 Batealit</span>
                </div>
                <h2 class="font-weight-bold mb-2" style="letter-spacing: -0.5px;">Selamat Datang, Admin! 👋</h2>
                <p class="text-white-50 mb-4 style-subtext pr-md-3" style="font-size: 0.98rem; line-height: 1.6; max-width: 100%;">
                    Kelola berita, pengumuman, agenda kegiatan, serta informasi sekolah dari satu dashboard.
                </p>
                <div class="d-flex flex-wrap gap-2">
                    <a href="{{ route('admin.berita.create') }}" class="btn btn-outline-light font-weight-bold px-4 py-2 mr-2 mb-2 rounded-pill">
                        <i class="fas fa-plus-circle mr-1"></i> Tambah Berita Baru
                    </a>
                    <a href="{{ route('admin.agenda.create') }}" class="btn btn-outline-light font-weight-bold px-4 py-2 mb-2 rounded-pill">
                        <i class="fas fa-calendar-plus mr-1"></i> Tambah Agenda
                    </a>
                </div>
            </div>
            <div class="col-lg-2 col-md-3 d-none d-md-block text-right">
                <img src="{{ asset('images/logo.png') }}" alt="Logo Sekolah" class="img-fluid floating-hero-logo" style="max-height: 130px; filter: drop-shadow(0 10px 20px rgba(0,0,0,0.3));" onError="this.style.display='none'">
            </div>
        </div>
    </div>
</div>

{{-- CHARTS ROW --}}
<div class="row mb-4">
    <!-- Chart Ringkasan Konten Portal -->
    <div class="col-12 mb-3">
        <div class="card border-0 shadow-sm h-100 rounded-lg">
            <div class="card-header bg-transparent border-0 pt-3 pb-0 d-flex justify-content-between align-items-center">
                <h6 class="font-weight-bold text-dark mb-0">
                    <i class="fas fa-chart-bar text-primary mr-2"></i>Ringkasan Data Portal Sekolah
                </h6>
                <span class="badge badge-primary px-2 py-1">Total Aktif</span>
            </div>
            <div class="card-body p-3">
                <div style="position: relative; height: 250px; width: 100%;">
                    <canvas id="portalContentChart"></canvas>
                </div>
            </div>
        </div>
    </div>
</div>

{{-- MAIN CONTENT GRID --}}
<div class="row">
    <!-- LEFT COLUMN: QUICK SHORTCUTS -->
    <div class="col-lg-8 mb-4">
        <!-- QUICK ACCESS GRID SHORTCUTS -->
        <h6 class="font-weight-bold text-dark mb-3">
            <i class="fas fa-th-large text-primary mr-2"></i>Pintas Pengelolaan Konten
        </h6>
        <div class="row">
            <div class="col-6 col-md-4 mb-3">
                <a href="{{ route('admin.berita.index') }}" class="card border-0 shadow-sm text-decoration-none quick-tile h-100 rounded-lg p-3 d-flex align-items-center">
                    <div class="quick-icon-bg bg-primary-light text-primary rounded-circle p-3 mr-3">
                        <i class="fas fa-newspaper fa-lg"></i>
                    </div>
                    <div>
                        <h6 class="font-weight-bold text-dark mb-0">Berita</h6>
                        <small class="text-muted">{{ $countBerita }} Artikel</small>
                    </div>
                </a>
            </div>

            <div class="col-6 col-md-4 mb-3">
                <a href="{{ route('admin.pengumuman.index') }}" class="card border-0 shadow-sm text-decoration-none quick-tile h-100 rounded-lg p-3 d-flex align-items-center">
                    <div class="quick-icon-bg bg-warning-light text-warning rounded-circle p-3 mr-3">
                        <i class="fas fa-bullhorn fa-lg"></i>
                    </div>
                    <div>
                        <h6 class="font-weight-bold text-dark mb-0">Pengumuman</h6>
                        <small class="text-muted">{{ $countPengumuman }} Informasi</small>
                    </div>
                </a>
            </div>

            <div class="col-6 col-md-4 mb-3">
                <a href="{{ route('admin.agenda.index') }}" class="card border-0 shadow-sm text-decoration-none quick-tile h-100 rounded-lg p-3 d-flex align-items-center">
                    <div class="quick-icon-bg bg-success-light text-success rounded-circle p-3 mr-3">
                        <i class="fas fa-calendar-alt fa-lg"></i>
                    </div>
                    <div>
                        <h6 class="font-weight-bold text-dark mb-0">Agenda</h6>
                        <small class="text-muted">{{ $countAgenda }} Jadwal</small>
                    </div>
                </a>
            </div>

            <div class="col-6 col-md-4 mb-3">
                <a href="{{ route('admin.guru.index') }}" class="card border-0 shadow-sm text-decoration-none quick-tile h-100 rounded-lg p-3 d-flex align-items-center">
                    <div class="quick-icon-bg bg-info-light text-info rounded-circle p-3 mr-3">
                        <i class="fas fa-chalkboard-teacher fa-lg"></i>
                    </div>
                    <div>
                        <h6 class="font-weight-bold text-dark mb-0">Guru & Staf</h6>
                        <small class="text-muted">{{ $countGuru }} Pengajar</small>
                    </div>
                </a>
            </div>

            <div class="col-6 col-md-4 mb-3">
                <a href="{{ route('admin.ekstrakurikuler.index') }}" class="card border-0 shadow-sm text-decoration-none quick-tile h-100 rounded-lg p-3 d-flex align-items-center">
                    <div class="quick-icon-bg bg-purple-light text-purple rounded-circle p-3 mr-3">
                        <i class="fas fa-running fa-lg"></i>
                    </div>
                    <div>
                        <h6 class="font-weight-bold text-dark mb-0">Ekstrakurikuler</h6>
                        <small class="text-muted">{{ $countEkstrakurikuler }} Ekskul</small>
                    </div>
                </a>
            </div>

            <div class="col-6 col-md-4 mb-3">
                <a href="{{ route('admin.galeri.index') }}" class="card border-0 shadow-sm text-decoration-none quick-tile h-100 rounded-lg p-3 d-flex align-items-center">
                    <div class="quick-icon-bg bg-rose-light text-rose rounded-circle p-3 mr-3">
                        <i class="fas fa-images fa-lg"></i>
                    </div>
                    <div>
                        <h6 class="font-weight-bold text-dark mb-0">Galeri Foto</h6>
                        <small class="text-muted">{{ $countGaleri }} Foto</small>
                    </div>
                </a>
            </div>
        </div>
    </div>

    <!-- RIGHT COLUMN: LATEST CONTENT & AGENDA -->
    <div class="col-lg-4 mb-4">
        <!-- Berita Terbaru -->
        <div class="card border-0 shadow-sm rounded-lg mb-4">
            <div class="card-header bg-white border-0 pt-3 pb-2 d-flex justify-content-between align-items-center">
                <h6 class="font-weight-bold text-dark mb-0">
                    <i class="fas fa-newspaper text-primary mr-2"></i>Berita Terbaru
                </h6>
                <a href="{{ route('admin.berita.index') }}" class="small font-weight-bold">Semua</a>
            </div>
            <div class="card-body p-0">
                <ul class="list-group list-group-flush">
                    @forelse($latestBerita as $berita)
                        <li class="list-group-item border-light px-3 py-2">
                            <div class="d-flex align-items-start">
                                <div class="badge-date-box bg-light text-center mr-3 rounded p-1" style="min-width: 45px;">
                                    <span class="d-block font-weight-bold text-primary" style="font-size: 0.85rem; line-height: 1;">
                                        {{ \Carbon\Carbon::parse($berita->created_at)->format('d') }}
                                    </span>
                                    <span class="d-block text-muted text-uppercase" style="font-size: 0.65rem;">
                                        {{ \Carbon\Carbon::parse($berita->created_at)->format('M') }}
                                    </span>
                                </div>
                                <div class="overflow-hidden">
                                    <a href="{{ route('admin.berita.edit', $berita->id) }}" class="text-dark font-weight-bold text-truncate d-block mb-0" style="font-size: 0.88rem;">
                                        {{ $berita->judul }}
                                    </a>
                                    <small class="text-muted">{{ \Carbon\Carbon::parse($berita->created_at)->diffForHumans() }}</small>
                                </div>
                            </div>
                        </li>
                    @empty
                        <li class="list-group-item text-center text-muted py-3">Belum ada berita.</li>
                    @endforelse
                </ul>
            </div>
        </div>

        <!-- Pengumuman Terbaru -->
        <div class="card border-0 shadow-sm rounded-lg mb-4">
            <div class="card-header bg-white border-0 pt-3 pb-2 d-flex justify-content-between align-items-center">
                <h6 class="font-weight-bold text-dark mb-0">
                    <i class="fas fa-bullhorn text-warning mr-2"></i>Pengumuman Terkini
                </h6>
                <a href="{{ route('admin.pengumuman.index') }}" class="small font-weight-bold">Semua</a>
            </div>
            <div class="card-body p-0">
                <ul class="list-group list-group-flush">
                    @forelse($latestPengumuman as $pengumuman)
                        <li class="list-group-item border-light px-3 py-2">
                            <div class="d-flex align-items-center">
                                <i class="fas fa-volume-up text-warning mr-3"></i>
                                <div class="overflow-hidden">
                                    <a href="{{ route('admin.pengumuman.edit', $pengumuman->id) }}" class="text-dark font-weight-bold text-truncate d-block mb-0" style="font-size: 0.88rem;">
                                        {{ $pengumuman->judul }}
                                    </a>
                                    <small class="text-muted">{{ \Carbon\Carbon::parse($pengumuman->created_at)->format('d M Y') }}</small>
                                </div>
                            </div>
                        </li>
                    @empty
                        <li class="list-group-item text-center text-muted py-3">Belum ada pengumuman.</li>
                    @endforelse
                </ul>
            </div>
        </div>

        <!-- Agenda Sekolah Mendatang -->
        <div class="card border-0 shadow-sm rounded-lg">
            <div class="card-header bg-white border-0 pt-3 pb-2 d-flex justify-content-between align-items-center">
                <h6 class="font-weight-bold text-dark mb-0">
                    <i class="fas fa-calendar-alt text-success mr-2"></i>Agenda Kegiatan
                </h6>
                <a href="{{ route('admin.agenda.index') }}" class="small font-weight-bold">Semua</a>
            </div>
            <div class="card-body p-0">
                <ul class="list-group list-group-flush">
                    @forelse($latestAgenda as $agenda)
                        <li class="list-group-item border-light px-3 py-2">
                            <div class="d-flex align-items-center">
                                <div class="badge-agenda bg-success-light text-success rounded-circle p-2 mr-3">
                                    <i class="fas fa-clock"></i>
                                </div>
                                <div class="overflow-hidden">
                                    <a href="{{ route('admin.agenda.edit', $agenda->id) }}" class="text-dark font-weight-bold text-truncate d-block mb-0" style="font-size: 0.88rem;">
                                        {{ $agenda->judul }}
                                    </a>
                                    <small class="text-muted">
                                        <i class="far fa-calendar mr-1"></i> {{ $agenda->tanggal ? \Carbon\Carbon::parse($agenda->tanggal)->format('d M Y') : '-' }}
                                        @if(!empty($agenda->jam)) • {{ $agenda->jam }} @endif
                                    </small>
                                </div>
                            </div>
                        </li>
                    @empty
                        <li class="list-group-item text-center text-muted py-3">Belum ada agenda sekolah.</li>
                    @endforelse
                </ul>
            </div>
        </div>
    </div>
</div>

@stop

@section('css')
<style>
    /* Custom Styling for Modern Dashboard */
    .bg-white-10 { background: rgba(255, 255, 255, 0.1); }
    .bg-white-20 { background: rgba(255, 255, 255, 0.2); }
    .bg-gradient-navy { background: linear-gradient(135deg, #1e3a8a 0%, #3b82f6 100%); }
    
    .bg-info-light { background-color: rgba(14, 165, 233, 0.12); }
    .bg-secondary-light { background-color: rgba(100, 116, 139, 0.12); }
    .bg-warning-light { background-color: rgba(245, 158, 11, 0.12); }
    .bg-success-light { background-color: rgba(16, 185, 129, 0.12); }
    .bg-primary-light { background-color: rgba(59, 130, 246, 0.12); }
    .bg-purple-light { background-color: rgba(139, 92, 246, 0.12); }
    .bg-rose-light { background-color: rgba(244, 63, 94, 0.12); }
    
    .text-purple { color: #8b5cf6; }
    .text-rose { color: #f43f5e; }

    .border-left-info { border-left: 4px solid #0ea5e9 !important; }
    .border-left-secondary { border-left: 4px solid #64748b !important; }
    .border-left-warning { border-left: 4px solid #f59e0b !important; }
    .border-left-success { border-left: 4px solid #10b981 !important; }

    .dash-stat-card {
        transition: transform 0.25s ease, box-shadow 0.25s ease;
    }
    .dash-stat-card:hover {
        transform: translateY(-4px);
        box-shadow: 0 10px 25px rgba(0,0,0,0.08) !important;
    }

    .quick-tile {
        transition: all 0.2s ease;
        background: #ffffff;
        border: 1px solid rgba(0,0,0,0.05) !important;
    }
    .quick-tile:hover {
        transform: translateY(-3px);
        box-shadow: 0 8px 20px rgba(0,0,0,0.06) !important;
        background: #fafafa;
    }

    .floating-hero-logo {
        animation: floatAnim 4s ease-in-out infinite;
    }

    @keyframes floatAnim {
        0%, 100% { transform: translateY(0px); }
        50% { transform: translateY(-8px); }
    }

    .font-mono {
        font-family: SFMono-Regular, Menlo, Monaco, Consolas, "Liberation Mono", "Courier New", monospace;
    }
</style>
@stop

@section('js')
<script src="https://cdn.jsdelivr.net/npm/chart.js@3.9.1/dist/chart.min.js"></script>
<script>
    document.addEventListener("DOMContentLoaded", function () {
        // Date Display
        const dateOptions = { weekday: 'long', year: 'numeric', month: 'long', day: 'numeric' };
        document.getElementById('current-date-display').innerText = new Date().toLocaleDateString('id-ID', dateOptions);

        // Portal Content Summary Bar Chart
        const ctxPortal = document.getElementById('portalContentChart').getContext('2d');
        new Chart(ctxPortal, {
            type: 'bar',
            data: {
                labels: ['Berita', 'Pengumuman', 'Agenda', 'Guru & Staf', 'Ekskul', 'Fasilitas', 'Galeri', 'Video'],
                datasets: [{
                    label: 'Jumlah Items',
                    data: [
                        {{ $countBerita }},
                        {{ $countPengumuman }},
                        {{ $countAgenda }},
                        {{ $countGuru }},
                        {{ $countEkstrakurikuler }},
                        {{ $countFasilitas }},
                        {{ $countGaleri }},
                        {{ $countVideo }}
                    ],
                    backgroundColor: [
                        'rgba(59, 130, 246, 0.85)',
                        'rgba(245, 158, 11, 0.85)',
                        'rgba(16, 185, 129, 0.85)',
                        'rgba(14, 165, 233, 0.85)',
                        'rgba(139, 92, 246, 0.85)',
                        'rgba(236, 72, 153, 0.85)',
                        'rgba(244, 63, 94, 0.85)',
                        'rgba(99, 102, 241, 0.85)'
                    ],
                    borderRadius: 6
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                plugins: {
                    legend: { display: false }
                },
                scales: {
                    y: {
                        beginAtZero: true,
                        ticks: { stepSize: 1 }
                    },
                    x: {
                        grid: { display: false }
                    }
                }
            }
        });
    });
</script>
@stop