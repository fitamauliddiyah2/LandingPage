@extends('adminlte::page')

@section('title', 'Edit Agenda')

@section('content_header')
    <h1>Edit Agenda</h1>
@stop

@section('content')

<div class="card">
    <div class="card-body">

        <form action="{{ route('admin.agenda.update',$agenda->id) }}" method="POST" enctype="multipart/form-data">

            @csrf
            @method('PUT')

            <div class="form-group mb-3">
                <label>Judul Agenda</label>
                <input type="text"
                       name="judul"
                       class="form-control"
                       value="{{ $agenda->judul }}"
                       required>
            </div>

            <div class="form-group mb-3">
                <label>Isi Agenda</label>
                <textarea name="isi"
                          rows="5"
                          class="form-control">{{ $agenda->isi }}</textarea>
            </div>

            <div class="form-group mb-3">
                <label>Tanggal</label>
                <input type="date"
                       name="tanggal"
                       class="form-control"
                       value="{{ $agenda->tanggal }}">
            </div>

            <div class="form-group mb-3">
                <label>Waktu / Jam</label>
                <input type="text"
                       name="waktu"
                       class="form-control"
                       value="{{ $agenda->waktu }}"
                       placeholder="Contoh: 08:00 - 10:00 WIB">
            </div>
            <button class="btn btn-primary">
                Update
            </button>

            <a href="{{ route('admin.agenda.index') }}"
               class="btn btn-secondary">
                Kembali
            </a>

        </form>

    </div>
</div>

@stop