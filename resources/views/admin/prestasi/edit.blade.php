@extends('adminlte::page')

@section('title', 'Edit Prestasi')

@section('content_header')
    <h1>Edit Prestasi</h1>
@stop

@section('content')

<div class="card">
    <div class="card-body">

        <form action="{{ route('admin.prestasi.update', $item->id) }}" method="POST" enctype="multipart/form-data">
            @csrf
            @method('PUT')

            <div class="form-group mb-3">
                <label>Judul Prestasi</label>

                <input 
                    type="text"
                    name="judul"
                    class="form-control"
                    value="{{ $item->judul }}"
                    required
                >
            </div>

            

            <div class="form-group mb-3">
                <label>Tanggal</label>

                <input 
                    type="date"
                    name="tanggal"
                    class="form-control"
                    value="{{ $item->tanggal }}"
                >
            </div>

            <div class="form-group mb-3">
                <label>Deskripsi / Isi Prestasi</label>
                <textarea 
                    name="isi"
                    class="form-control"
                    rows="5"
                    placeholder="Masukkan deskripsi atau isi prestasi"
                >{{ old('isi', $item->isi) }}</textarea>
            </div>

            <div class="form-group mb-3">
                <label>Gambar Saat Ini</label>
                <br>

                @if($item->gambar)

                    <img 
                        src="{{ asset('storage/' . $item->gambar) }}"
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

            <a href="{{ route('admin.prestasi.index') }}" class="btn btn-secondary">
                Kembali
            </a>

        </form>

    </div>
</div>

@stop