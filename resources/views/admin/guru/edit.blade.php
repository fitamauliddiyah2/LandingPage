@extends('adminlte::page')

@section('title', 'Edit Guru')

@section('content_header')
    <h1>Edit Guru</h1>
@stop

@section('content')

<div class="card">
    <div class="card-body">

        <form action="{{ route('admin.guru.update', $item->id) }}" method="POST">
            @csrf
            @method('PUT')

            <div class="form-group mb-3">
                <label>Kategori</label>
                <select name="kategori" class="form-control" required>
                    <option value="guru" {{ $item->kategori == 'guru' ? 'selected' : '' }}>
                        Data Guru
                    </option>

                    <option value="kependidikan" {{ $item->kategori == 'kependidikan' ? 'selected' : '' }}>
                        Tenaga Kependidikan
                    </option>
                </select>
            </div>

            <div class="form-group mb-3">
                <label>Nama Guru</label>
                <input type="text" name="nama" class="form-control" value="{{ $item->nama }}" required>
            </div>

            <div class="form-group mb-3">
                <label>Mata Pelajaran / Jabatan</label>
                <input type="text" name="mata_pelajaran" class="form-control" value="{{ $item->mata_pelajaran }}" required>
            </div>

            <div class="form-group mb-3">
                <label>Pendidikan</label>
                <input type="text" name="pendidikan" class="form-control" value="{{ $item->pendidikan }}" required>
            </div>

            <div class="form-group mb-4">
                <label>Status</label>
                <input type="text" name="status" class="form-control" value="{{ $item->status }}">
            </div>

            <button type="submit" class="btn btn-primary">
                <i class="fas fa-save"></i> Update
            </button>

            <a href="{{ route('admin.guru.index') }}" class="btn btn-secondary">
                Kembali
            </a>

        </form>

    </div>
</div>

@stop