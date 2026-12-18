@extends('adminlte::page')

@section('title',
    request('kategori') == 'kependidikan'
        ? 'Tambah Tenaga Kependidikan'
        : 'Tambah Guru')

@section('content_header')
    <h1>
        {{ request('kategori') == 'kependidikan'
            ? 'Tambah Tenaga Kependidikan'
            : 'Tambah Guru' }}
    </h1>
@stop

@section('content')

<div class="card">
    <div class="card-body">

        <form action="{{ route('admin.guru.store') }}" method="POST">
            @csrf

            <input type="hidden" name="kategori" value="{{ request('kategori') }}">

            <div class="form-group mb-3">
                <label>Nama</label>
                <input type="text" name="nama" class="form-control" required>
            </div>

            {{-- FORM GURU --}}
            @if(request('kategori') == 'guru')

                <div class="form-group mb-3">
                    <label>Mata Pelajaran</label>
                    <input type="text" name="mata_pelajaran" class="form-control" required>
                </div>

                <div class="form-group mb-3">
                    <label>Pendidikan</label>
                    <input type="text" name="pendidikan" class="form-control" required>
                </div>

                <div class="form-group mb-4">
                    <label>Status</label>
                    <input type="text" name="status" class="form-control">
                </div>

            @else

    {{-- FORM TENAGA KEPENDIDIKAN --}}

    <div class="form-group mb-3">
        <label>Jabatan</label>
        <input type="text" name="mata_pelajaran" class="form-control" required>
    </div>

    <div class="form-group mb-3">
        <label>Unit Kerja</label>
        <input type="text" name="pendidikan" class="form-control" required>
    </div>

    <input type="hidden" name="status" value="-">

@endif

            <button type="submit" class="btn btn-primary">
                <i class="fas fa-save"></i> Simpan
            </button>

            <a href="{{ route('admin.guru.index') }}" class="btn btn-secondary">
                Kembali
            </a>

        </form>

    </div>
</div>

@stop