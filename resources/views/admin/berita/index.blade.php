@extends('adminlte::page')

@section('title', 'Data Berita')

@section('content_header')
    <h1>Data Berita</h1>
@stop

@section('content')
<div class="card">
    <div class="card-header">
        <a href="{{ route('admin.berita.create') }}" class="btn btn-primary">
            Tambah Berita
        </a>
    </div>

    <div class="card-body">
        @if(session('success'))
            <div class="alert alert-success">{{ session('success') }}</div>
        @endif

        <table class="table table-bordered table-striped">
            <thead>
                <tr>
                    <th>No</th>
                    <th>Gambar</th>
                    <th>Judul</th>
                    <th>Tanggal</th>
                    <th width="180">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($beritas as $berita)
                    <tr>
                        <td>{{ $loop->iteration }}</td>

                        <td>
                            @if ($berita->gambar)
                                <img src="{{ $berita->gambar_url }}" width="100" height="70" style="object-fit: cover;">
                            @else
                                <span class="text-muted">Tidak ada gambar</span>
                            @endif
                        </td>

                        <td>{{ $berita->judul }}</td>
                        <td>{{ $berita->tanggal ?? $berita->created_at->format('d-m-Y') }}</td>

                        <td class="text-center">
                            <a href="{{ route('admin.berita.edit', $berita->id) }}" class="btn btn-warning btn-sm text-dark font-weight-bold mr-1" title="Edit">
                                <i class="fas fa-edit mr-1"></i> Edit
                            </a>

                            <form action="{{ route('admin.berita.destroy', $berita->id) }}" method="POST" style="display:inline;">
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
                        <td colspan="5" class="text-center">Belum ada data berita</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@stop