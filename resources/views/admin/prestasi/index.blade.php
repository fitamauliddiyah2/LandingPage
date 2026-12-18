@extends('adminlte::page')

@section('title', 'Data Prestasi')

@section('content_header')
    <h1>Data Prestasi</h1>
@stop

@section('content')
<div class="card">
    <div class="card-header">
        <a href="{{ route('admin.prestasi.create') }}" class="btn btn-primary">
            Tambah Prestasi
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
                    <th>Judul</th>
                    <th>Tanggal</th>
                    <th width="180">Aksi</th>
                </tr>
            </thead>

            <tbody>
                @forelse ($prestasis as $prestasi)
                    <tr>

                        <td>{{ $loop->iteration }}</td>

                        <td>
                            @if ($prestasi->gambar)

                                <img 
                                    src="{{ asset('storage/' . $prestasi->gambar) }}"
                                    width="100"
                                    height="70"
                                    style="object-fit: cover;"
                                >

                            @else

                                <span class="text-muted">
                                    Tidak ada gambar
                                </span>

                            @endif
                        </td>

                        <td>{{ $prestasi->judul }}</td>

                        <td>
                            {{ $prestasi->tanggal ?? $prestasi->created_at->format('d-m-Y') }}
                        </td>

                        <td class="text-center">
                            <a 
                                href="{{ route('admin.prestasi.edit', $prestasi->id) }}"
                                class="btn btn-warning btn-sm text-dark font-weight-bold mr-1"
                                title="Edit"
                            >
                                <i class="fas fa-edit mr-1"></i> Edit
                            </a>

                            <form 
                                action="{{ route('admin.prestasi.destroy', $prestasi->id) }}"
                                method="POST"
                                style="display:inline;"
                            >
                                @csrf
                                @method('DELETE')

                                <button 
                                    class="btn btn-danger btn-sm font-weight-bold"
                                    title="Hapus"
                                    onclick="return confirm('Yakin hapus data?')"
                                >
                                    <i class="fas fa-trash-alt mr-1"></i> Hapus
                                </button>
                            </form>
                        </td>

                    </tr>

                @empty

                    <tr>
                        <td colspan="5" class="text-center">
                            Belum ada data prestasi
                        </td>
                    </tr>

                @endforelse
            </tbody>
        </table>
    </div>
</div>
@stop