@extends('adminlte::page')

@section('title', 'Tambah video')

@section('content_header')
    <h1>Tambah video</h1>
@stop

@section('content')
<form action="{{ route('admin.video.store') }}" method="POST" enctype="multipart/form-data">
    @csrf

    <div class="card">
        <div class="card-body">

            <div class="form-group">
                <label>Judul</label>
                <input type="text" name="judul" class="form-control" value="{{ old('judul') }}" required>
            </div>

            <div class="form-group">
                <label>Video</label>
                <input type="file" name="video" class="form-control" required>
            </div>

        </div>

        <div class="card-footer">
            <button class="btn btn-primary">Simpan</button>
            <a href="{{ route('admin.video.index') }}" class="btn btn-secondary">Kembali</a>
        </div>
    </div>
</form>
@stop