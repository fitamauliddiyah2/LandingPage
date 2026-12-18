@extends('adminlte::page')

@section('title', 'Tambah Pengumuman')

@section('content_header')
<h1>Tambah Pengumuman</h1>
@stop

@section('content')

<form action="{{ route('admin.pengumuman.store') }}"
      method="POST"
      enctype="multipart/form-data">

    @csrf

    <div class="card">

        <div class="card-body">

            <div class="form-group">
                <label>Judul</label>
                <input type="text"
                       name="judul"
                       class="form-control"
                       value="{{ old('judul') }}"
                       required>
            </div>

            <div class="form-group">
                <label>Isi</label>
                <textarea name="isi"
                          class="form-control"
                          rows="5">{{ old('isi') }}</textarea>
            </div>

            <div class="form-group">
                <label>Tanggal</label>
                <input type="date"
                       name="tanggal"
                       class="form-control"
                       value="{{ old('tanggal') }}">
            </div>

            <div class="form-group">
                <label>Gambar</label>
                <input type="file"
                       name="gambar"
                       class="form-control">
            </div>

        </div>

        <div class="card-footer">

            <button class="btn btn-primary">
                Simpan
            </button>

            <a href="{{ route('admin.pengumuman.index') }}"
               class="btn btn-secondary">
                Kembali
            </a>

        </div>

    </div>

</form>

@stop