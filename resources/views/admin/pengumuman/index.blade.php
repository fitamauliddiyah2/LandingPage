@extends('adminlte::page')

@section('title', 'Data Pengumuman')

@section('content_header')
    <h1>Data Pengumuman</h1>
@stop

@section('content')

@if(session('success'))
<div class="alert alert-success">
    {{ session('success') }}
</div>
@endif

<div class="card">
    <div class="card-header">
        <a href="{{ route('admin.pengumuman.create') }}"
           class="btn btn-primary">
            <i class="fas fa-plus"></i> Tambah Pengumuman
        </a>
    </div>

    <div class="card-body table-responsive">

        <table class="table table-bordered table-striped">

            <thead>
                <tr>
                    <th width="80">No</th>
                    <th width="150">Gambar</th>
                    <th>Judul</th>
                    <th width="150">Tanggal</th>
                    <th width="180">Aksi</th>
                </tr>
            </thead>

            <tbody>

            @forelse($pengumumans as $key => $item)

            <tr>

                <td>{{ $key + 1 }}</td>

                <td>
                    @if($item->gambar)
                        <img src="{{ asset('storage/'.$item->gambar) }}"
                             width="120"
                             class="img-thumbnail">
                    @else
                        -
                    @endif
                </td>

                <td>{{ $item->judul }}</td>

                <td>{{ $item->tanggal }}</td>

                <td class="text-center">
                    <a href="{{ route('admin.pengumuman.edit',$item->id) }}"
                       class="btn btn-warning btn-sm text-dark font-weight-bold mr-1" title="Edit">
                        <i class="fas fa-edit mr-1"></i> Edit
                    </a>

                    <form action="{{ route('admin.pengumuman.destroy',$item->id) }}"
                          method="POST"
                          style="display:inline">
                        @csrf
                        @method('DELETE')
                        <button class="btn btn-danger btn-sm font-weight-bold"
                                title="Hapus"
                                onclick="return confirm('Yakin hapus data?')">
                            <i class="fas fa-trash-alt mr-1"></i> Hapus
                        </button>
                    </form>
                </td>

            </tr>

            @empty

            <tr>
                <td colspan="5" class="text-center">
                    Tidak ada data
                </td>
            </tr>

            @endforelse

            </tbody>

        </table>

    </div>
</div>

@stop