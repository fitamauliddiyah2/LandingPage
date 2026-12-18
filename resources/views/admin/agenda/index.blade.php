@extends('adminlte::page')

@section('title', 'Data Agenda')

@section('content_header')
    <h1>Data Agenda</h1>
@stop

@section('content')

<div class="card">

    <div class="card-header">

        <a href="{{ route('admin.agenda.create') }}"
           class="btn btn-primary">
            Tambah Agenda
        </a>

    </div>

    <div class="card-body">

        @if(session('success'))
            <div class="alert alert-success">
                {{ session('success') }}
            </div>
        @endif

        <table class="table table-bordered">
    <thead>
    <tr>
        <th width="50">No</th>
        <th>Judul</th>
        <th>Tanggal</th>
        <th>Jam</th>
        <th width="180">Aksi</th>
    </tr>
</thead>

<tbody>
    @forelse($agendas as $agenda)
    <tr>
        <td>{{ $loop->iteration }}</td>

        <td>{{ $agenda->judul }}</td>

        <td>{{ $agenda->tanggal }}</td>

        <td>{{ $agenda->waktu ?? '-' }}</td>

        <td class="text-center">
            <a href="{{ route('admin.agenda.edit', $agenda->id) }}"
               class="btn btn-warning btn-sm text-dark font-weight-bold mr-1" title="Edit">
                <i class="fas fa-edit mr-1"></i> Edit
            </a>

            <form action="{{ route('admin.agenda.destroy', $agenda->id) }}"
                  method="POST" style="display:inline">
                @csrf
                @method('DELETE')
                <button class="btn btn-danger btn-sm font-weight-bold" title="Hapus"
                        onclick="return confirm('Yakin hapus data?')">
                    <i class="fas fa-trash-alt mr-1"></i> Hapus
                </button>
            </form>
        </td>
    </tr>
    @empty
    <tr>
        <td colspan="5" class="text-center">Belum ada data agenda</td>
    </tr>
    @endforelse
</tbody>
</table>

    </div>

</div>

@stop