@extends('adminlte::page')

@section('title', 'Tambah Prestasi')

@section('content_header')
    <h1>Tambah Prestasi</h1>
@stop

@section('content')

<div class="card">
    <div class="card-body">

        <form action="{{ route('admin.prestasi.store') }}" method="POST" enctype="multipart/form-data">
            @csrf

            <div class="form-group mb-3">
                <label>Judul Prestasi</label>

                <input 
                    type="text"
                    name="judul"
                    class="form-control"
                    placeholder="Masukkan judul prestasi"
                    required
                >
            </div>



            <div class="form-group mb-3">
                <label>Tanggal</label>

                <input 
                    type="date"
                    name="tanggal"
                    class="form-control"
                >
            </div>

            <div class="form-group mb-3">
                <label>Deskripsi / Isi Prestasi</label>
                <textarea 
                    name="isi"
                    class="form-control"
                    rows="5"
                    placeholder="Masukkan deskripsi atau isi prestasi"
                >{{ old('isi') }}</textarea>
            </div>

            <div class="form-group mb-4">
                <label>Gambar</label>

                <input 
                    type="file"
                    name="gambar"
                    class="form-control"
                >
            </div>

            <button type="submit" class="btn btn-primary">
                Simpan
            </button>

            <a href="{{ route('admin.prestasi.index') }}" class="btn btn-secondary">
                Kembali
            </a>

        </form>

    </div>
</div>

@stop