@extends('adminlte::page')

@section('title', 'Data Guru & Tenaga Kependidikan')

@section('content_header')
@stop

@section('content')

@if(session('success'))
    <div class="alert alert-success">
        {{ session('success') }}
    </div>
@endif

<div class="mb-3">
    <a href="{{ route('admin.guru.create', ['kategori' => 'guru']) }}" class="btn btn-primary">
        <i class="fas fa-plus"></i> Tambah Guru
    </a>

    <a href="{{ route('admin.guru.create', ['kategori' => 'kependidikan']) }}" class="btn btn-success">
        <i class="fas fa-plus"></i> Tambah Tenaga Kependidikan
    </a>
</div>

@php
    $dataGuru = $gurus->where('kategori', 'guru');
    $dataKependidikan = $gurus->where('kategori', 'kependidikan');
@endphp

{{-- DATA GURU --}}
<div class="card mb-5">
    <div class="card-body">

        <h3 class="text-center mb-4">Daftar Guru</h3>


        <table class="table table-bordered table-striped">
            <thead class="bg-primary text-white text-center">
                <tr>
                    <th width="50">No</th>
                    <th>Nama</th>
                    <th>Mata Pelajaran</th>
                    <th>Pendidikan</th>
                    <th>Status</th>
                    <th width="180">Aksi</th>
                </tr>
            </thead>

            <tbody>
                @forelse($dataGuru as $guru)
                    <tr>
                        <td class="text-center">{{ $loop->iteration }}</td>
                        <td>{{ $guru->nama }}</td>
                        <td>{{ $guru->mata_pelajaran }}</td>
                        <td>{{ $guru->pendidikan }}</td>
                        <td class="text-center">
                            <span class="badge badge-primary">
                                {{ $guru->status }}
                            </span>
                        </td>
                        <td class="text-center">
                            <a href="{{ route('admin.guru.edit', $guru->id) }}" class="btn btn-warning btn-sm text-dark font-weight-bold mr-1" title="Edit">
                                <i class="fas fa-edit mr-1"></i> Edit
                            </a>

                            <form action="{{ route('admin.guru.destroy', $guru->id) }}" method="POST" class="d-inline">
                                @csrf
                                @method('DELETE')

                                <button type="submit" class="btn btn-danger btn-sm font-weight-bold" title="Hapus"
                                    onclick="return confirm('Yakin hapus data ini?')">
                                    <i class="fas fa-trash-alt mr-1"></i> Hapus
                                </button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="6" class="text-center">
                            Belum ada data guru
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>

    </div>
</div>

{{-- TENAGA KEPENDIDIKAN --}}
<div class="card">
    <div class="card-body">

        <h3 class="text-center mb-4">Tenaga Kependidikan</h3>

        <table class="table table-bordered table-striped">
            <thead class="bg-primary text-white text-center">
                <tr>
                    <th width="50">No</th>
                    <th>Nama</th>
                    <th>Jabatan</th>
                    <th>Unit Kerja</th>
                    <th width="180">Aksi</th>
                </tr>
            </thead>

            <tbody>
                @forelse($dataKependidikan as $item)
                    <tr>
                        <td class="text-center">{{ $loop->iteration }}</td>
                        <td>{{ $item->nama }}</td>
                        <td>{{ $item->mata_pelajaran }}</td>
                        <td>{{ $item->pendidikan }}</td>
                        <td class="text-center">
                            <a href="{{ route('admin.guru.edit', $item->id) }}" class="btn btn-warning btn-sm text-dark font-weight-bold mr-1" title="Edit">
                                <i class="fas fa-edit mr-1"></i> Edit
                            </a>

                            <form action="{{ route('admin.guru.destroy', $item->id) }}" method="POST" class="d-inline">
                                @csrf
                                @method('DELETE')

                                <button type="submit" class="btn btn-danger btn-sm font-weight-bold" title="Hapus"
                                    onclick="return confirm('Yakin hapus data ini?')">
                                    <i class="fas fa-trash-alt mr-1"></i> Hapus
                                </button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="5" class="text-center">
                            Belum ada data tenaga kependidikan
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>

    </div>
</div>

@stop