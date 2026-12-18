@extends('adminlte::page')

@section('title', 'Edit Pengumuman')

@section('content_header')
<h1>Edit Pengumuman</h1>
@stop

@section('content')

<form action="{{ route('admin.pengumuman.update',$pengumuman->id) }}"
      method="POST"
      enctype="multipart/form-data">

    @csrf
    @method('PUT')

    <div class="card">

        <div class="card-body">

            <div class="form-group">
                <label>Judul</label>
                <input type="text"
                       name="judul"
                       class="form-control"
                       value="{{ $pengumuman->judul }}"
                       required>
            </div>

            <div class="form-group">
                <label>Isi</label>
                <textarea name="isi"
                          class="form-control"
                          rows="5">{{ $pengumuman->isi }}</textarea>
            </div>

            <div class="form-group">
                <label>Tanggal</label>
                <input type="date"
                       name="tanggal"
                       class="form-control"
                       value="{{ $pengumuman->tanggal }}">
            </div>

            @if($pengumuman->gambar)
            <div class="mb-3">
                <img src="{{ asset('storage/'.$pengumuman->gambar) }}"
                     width="200"
                     class="img-thumbnail">
            </div>
            @endif

            <div class="form-group">
                <label>Ganti Gambar</label>
                <input type="file"
                       name="gambar"
                       class="form-control">
            </div>

        </div>

        <div class="card-footer">

            <button class="btn btn-success">
                Update
            </button>

            <a href="{{ route('admin.pengumuman.index') }}"
               class="btn btn-secondary">
                Kembali
            </a>

        </div>

    </div>

</form>

@stop