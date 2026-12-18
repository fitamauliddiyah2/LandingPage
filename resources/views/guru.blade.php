@extends('layouts.app')

@section('title', 'Guru dan Tenaga Kependidikan')

@section('content')

<link rel="stylesheet" href="{{ asset('css/guru.css') }}">

<div class="guru-page">

    {{-- HEADER --}}
    <section class="hero-section">

        <div class="container">

            <div class="hero-title">

                <h2>Guru & Tenaga Kependidikan</h2>

                <p>
                    SMP Negeri 02 Batealit didukung oleh guru profesional
                    dan tenaga kependidikan yang berdedikasi tinggi
                </p>

            </div>

            {{-- STATISTIK --}}
            <div class="stats-grid">

                <div class="stat-box">
                    <h1>13</h1>
                    <h4>Guru</h4>
                    <p>Profesional & Bersertifikat</p>
                </div>

                <div class="stat-box">
                    <h1>3</h1>
                    <h4>Tenaga Kependidikan</h4>
                    <p>Staff Administrasi & Layanan</p>
                </div>

                <div class="stat-box">
                    <h1>15+</h1>
                    <h4>Pengalaman Rata-rata</h4>
                    <p>Tahun Mengajar</p>
                </div>

            </div>

        </div>

    </section>

    {{-- PIMPINAN --}}
    <section class="pimpinan-section">

    <div class="container">

        <h3 class="section-title">
            Pimpinan Sekolah
        </h3>

        <div class="pimpinan-grid">

            @php
                $pimpinans = [
                    ['nama' => 'Krisno Prastyo Wibowo, M.Pd', 'jabatan' => 'Kepala Sekolah'],
                    ['nama' => 'Tri Jumiati, S.Pd', 'jabatan' => 'Wakil Kepala Sekolah'],
                    ['nama' => 'Novano Azzakiy, S.Pd', 'jabatan' => 'Waka Kurikulum'],
                    ['nama' => 'Widiharto, S.Pd', 'jabatan' => 'Waka Kesiswaan'],
                    ['nama' => 'M. Rohim, M.Pd.I', 'jabatan' => 'Waka Sarpras'],
                    ['nama' => 'Eko Sulistyanto, S.Or', 'jabatan' => 'Waka Humas'],
                ];
            @endphp

            @foreach($pimpinans as $pimpinan)

                <div class="pimpinan-card">

                    <div class="avatar-circle">
                        👨‍🏫
                    </div>

                    <h5>{{ $pimpinan['nama'] }}</h5>

                    <span class="badge-jabatan">
                        {{ $pimpinan['jabatan'] }}
                    </span>

                </div>

            @endforeach

        </div>

    </div>

</section>

    {{-- DAFTAR GURU --}}
<section class="guru-table-section">

    <div class="container">

        @php
            $dataGuru = $gurus->where('kategori', 'guru');
            $dataKependidikan = $gurus->where('kategori', 'kependidikan');
        @endphp

        {{-- TABEL GURU --}}
        <h3 class="section-title">
            Daftar Guru
        </h3>

        <div class="table-container mb-5">

            <table class="guru-table">

                <thead>
                    <tr>
                        <th>No</th>
                        <th>Nama</th>
                        <th>Mata Pelajaran</th>
                        <th>Pendidikan</th>
                        <th>Status</th>
                    </tr>
                </thead>

                <tbody>
                    @foreach($dataGuru as $guru)
                        <tr>
                            <td>{{ $loop->iteration }}</td>
                            <td>{{ $guru->nama }}</td>
                            <td>{{ $guru->mata_pelajaran }}</td>
                            <td>{{ $guru->pendidikan }}</td>
                            <td>
                                <span class="status-badge">
                                    {{ $guru->status }}
                                </span>
                            </td>
                        </tr>
                    @endforeach
                </tbody>

            </table>

        </div>

        {{-- TABEL TENAGA KEPENDIDIKAN --}}
        <div class="kependidikan-box">
        <h3 class="section-title">
            Tenaga Kependidikan
        </h3>

        <div class="table-container">

            <table class="guru-table">

                <thead>
                    <tr>
                        <th>No</th>
                        <th>Nama</th>
                        <th>Jabatan</th>
                        <th>Unit Kerja</th>
                    </tr>
                </thead>

                <tbody>
                    @foreach($dataKependidikan as $item)
                        <tr>
                            <td>{{ $loop->iteration }}</td>
                            <td>{{ $item->nama }}</td>
                            <td>{{ $item->mata_pelajaran }}</td>
                            <td>{{ $item->pendidikan }}</td>
                        </tr>
                    @endforeach
                </tbody>

            </table>

        </div>

    </div>

</section>

</div>

@endsection