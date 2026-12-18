@extends('adminlte::page')

@section('title', 'Edit Berita')

@section('content_header')
    <h1>Edit Berita</h1>
@stop

@section('content')

<div class="card">
    <div class="card-body">

        <form action="{{ route('admin.berita.update', $berita->id) }}" method="POST" enctype="multipart/form-data">
            @csrf
            @method('PUT')

            <div class="form-group mb-3">
                <label>Judul</label>

                <input
                    type="text"
                    name="judul"
                    class="form-control"
                    value="{{ $berita->judul }}"
                    required
                >
            </div>

            <div class="form-group mb-3">
                <label>Isi Berita</label>

                <textarea
                    name="isi"
                    rows="5"
                    class="form-control"
                >{{ $berita->isi }}</textarea>
            </div>

            <div class="form-group mb-3">
                <label>Tanggal</label>

                <input
                    type="date"
                    name="tanggal"
                    class="form-control"
                    value="{{ $berita->tanggal }}"
                >
            </div>

            <div class="form-group mb-3">
                <label>Gambar Saat Ini</label>
                <br>

                @if($berita->gambar)

                    <img
                        src="{{ $berita->gambar_url }}"
                        width="180"
                        class="img-thumbnail"
                    >

                @else

                    <p class="text-muted">
                        Tidak ada gambar
                    </p>

                @endif
            </div>

            <div class="form-group mb-4">
                <label>Ganti Gambar</label>

                <input
                    type="file"
                    name="gambar"
                    class="form-control"
                >
            </div>

            <button type="submit" class="btn btn-primary">
                Update
            </button>

            <a href="{{ route('admin.berita.index') }}" class="btn btn-secondary">
                Kembali
            </a>

        </form>

    </div>
</div>

@stop