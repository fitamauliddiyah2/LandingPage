@extends('adminlte::page')

@section('title', 'Tambah Agenda')

@section('content_header')
    <h1>Tambah Agenda</h1>
@stop

@section('content')

<form action="{{ route('admin.agenda.store') }}" method="POST" enctype="multipart/form-data">
    @csrf

    <div class="card">
        <div class="card-body">

            <div class="form-group">
                <label>Judul Agenda</label>
                <input type="text" name="judul" class="form-control" required>
            </div>

            <div class="form-group">
                <label>Isi Agenda</label>
                <textarea name="isi" rows="5" class="form-control"></textarea>
            </div>

            <div class="form-group">
                <label>Tanggal</label>
                <input type="date" name="tanggal" class="form-control">
            </div>

            <div class="form-group">
                <label>Jam</label>
                <input type="time" name="jam" class="form-control">
            </div>

           
        </div>

        <div class="card-footer">
            <button class="btn btn-primary">Simpan</button>
            <a href="{{ route('admin.agenda.index') }}" class="btn btn-secondary">
                Kembali
            </a>
        </div>

    </div>
</form>

@stop