@extends('adminlte::page')

@section('title', 'Data Galeri')

@section('content_header')
    <h1>Data Galeri</h1>
@stop

@section('content')
<div class="card">
    <div class="card-header">
        <a href="{{ route('admin.galeri.create') }}" class="btn btn-primary">
            <i class="fas fa-plus"></i> Tambah Foto Galeri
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
                    <th>Judul / Caption</th>
                    <th>Tampilan Wide (2 Kolom)</th>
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
                            @else
                                <span class="text-muted">Tidak ada gambar</span>
                            @endif
                        </td>
                        <td>{{ $item->judul }}</td>
                        <td>
                            @if($item->is_wide)
                                <span class="badge badge-info">Ya</span>
                            @else
                                <span class="badge badge-secondary">Tidak</span>
                            @endif
                        </td>
                        <td class="text-center">
                            <a href="{{ route('admin.galeri.edit', $item->id) }}" class="btn btn-warning btn-sm text-dark font-weight-bold mr-1" title="Edit">
                                <i class="fas fa-edit mr-1"></i> Edit
                            </a>
                            <form action="{{ route('admin.galeri.destroy', $item->id) }}" method="POST" style="display:inline;">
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
                        <td colspan="5" class="text-center">Belum ada data galeri</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@stop
