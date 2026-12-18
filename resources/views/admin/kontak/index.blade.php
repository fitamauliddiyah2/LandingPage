@extends('adminlte::page')

@section('title', 'Data Informasi Kontak')

@section('content_header')
    <h1>Data Informasi Kontak</h1>
@stop

@section('content')
<div class="card">
    <div class="card-header">
        @if($items->isEmpty())
            <a href="{{ route('admin.kontak.create') }}" class="btn btn-primary">
                <i class="fas fa-plus"></i> Tambah Informasi Kontak
            </a>
        @endif
    </div>

    <div class="card-body">
        @if(session('success'))
            <div class="alert alert-success">
                {{ session('success') }}
            </div>
        @endif

        <table class="table table-bordered table-striped">
            <thead>
                <tr>
                    <th>No</th>
                    <th>Telepon</th>
                    <th>Email</th>
                    <th>Alamat</th>
                    <th width="180">Aksi</th>
                </tr>
            </thead>

            <tbody>
                @forelse ($items as $item)
                    <tr>
                        <td>{{ $loop->iteration }}</td>
                        <td>{{ $item->telepon }}</td>
                        <td>{{ $item->email }}</td>
                        <td>{!! nl2br(e($item->alamat)) !!}</td>
                        <td class="text-center">
                            <a href="{{ route('admin.kontak.edit', $item->id) }}" class="btn btn-warning btn-sm text-dark font-weight-bold mr-1" title="Edit">
                                <i class="fas fa-edit mr-1"></i> Edit
                            </a>
                            <form action="{{ route('admin.kontak.destroy', $item->id) }}" method="POST" style="display:inline;">
                                @csrf
                                @method('DELETE')
                                <button class="btn btn-danger btn-sm font-weight-bold" title="Hapus" onclick="return confirm('Yakin hapus data?')">
                                    <i class="fas fa-trash-alt mr-1"></i> Hapus
                                </button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="5" class="text-center">Belum ada data kontak. Silakan tambahkan data kontak baru.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@stop
