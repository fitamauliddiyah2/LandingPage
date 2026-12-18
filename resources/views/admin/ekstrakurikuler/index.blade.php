@extends('adminlte::page')

@section('title', 'Data Ekstrakurikuler')

@section('content_header')
    <h1>Data Ekstrakurikuler</h1>
@stop

@section('content')
<div class="card">
    <div class="card-header">
        <a href="{{ route('admin.ekstrakurikuler.create') }}" class="btn btn-primary">
            <i class="fas fa-plus"></i> Tambah Ekstrakurikuler
        </a>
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
                    <th>Gambar</th>
                    <th>Nama Ekstrakurikuler</th>
                    <th>Pembina</th>
                    <th width="180">Aksi</th>
                </tr>
            </thead>

            <tbody>
                @forelse ($items as $item)
                    <tr>
                        <td>{{ $loop->iteration }}</td>
                        <td>
                            @if ($item->gambar)
                                <img src="{{ asset('storage/' . $item->gambar) }}" width="100" height="70" style="object-fit: cover;">
                            @elseif(file_exists(public_path('images/' . strtolower($item->nama) . '.jpeg')) || file_exists(public_path('images/' . strtolower($item->nama) . '.jpg')))
                                <img src="{{ asset('images/' . (file_exists(public_path('images/' . strtolower($item->nama) . '.jpeg')) ? strtolower($item->nama) . '.jpeg' : strtolower($item->nama) . '.jpg')) }}" width="100" height="70" style="object-fit: cover;">
                            @else
                                <span class="text-muted">Tidak ada gambar</span>
                            @endif
                        </td>
                        <td>{{ $item->nama }}</td>
                        <td>{{ $item->pembina ?? '-' }}</td>
                        <td class="text-center">
                            <a href="{{ route('admin.ekstrakurikuler.edit', $item->id) }}" class="btn btn-warning btn-sm text-dark font-weight-bold mr-1" title="Edit">
                                <i class="fas fa-edit mr-1"></i> Edit
                            </a>
                            <form action="{{ route('admin.ekstrakurikuler.destroy', $item->id) }}" method="POST" style="display:inline;">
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
                        <td colspan="5" class="text-center">Belum ada data ekstrakurikuler</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@stop
