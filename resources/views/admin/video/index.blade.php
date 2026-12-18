@extends('adminlte::page')

@section('title', 'Data Video')

@section('content_header')
    <h1>Data Video</h1>
@stop

@section('content')

<div class="card">

    <div class="card-header">

        <a 
            href="{{ route('admin.video.create') }}" 
            class="btn btn-primary"
        >
            Tambah Video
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
                    <th width="70">No</th>
                    <th>Judul</th>
                    <th width="250">Video</th>
                    <th width="180">Aksi</th>
                </tr>
            </thead>

            <tbody>

                @forelse ($videos as $item)

                    <tr>

                        <td>
                            {{ $loop->iteration }}
                        </td>

                        <td>
                            {{ $item->judul }}
                        </td>

                        <td>

                            @if($item->video)

                                <video width="220" controls>
                                    <source 
                                        src="{{ asset('video/' . $item->video) }}" 
                                        type="video/mp4"
                                    >
                                </video>

                            @else

                                <span class="text-muted">
                                    Tidak ada video
                                </span>

                            @endif

                        </td>

                        <td class="text-center">

                            <a 
                                href="{{ route('admin.video.edit', $item->id) }}" 
                                class="btn btn-warning btn-sm text-dark font-weight-bold mr-1"
                                title="Edit"
                            >
                                <i class="fas fa-edit mr-1"></i> Edit
                            </a>

                            <form 
                                action="{{ route('admin.video.destroy', $item->id) }}" 
                                method="POST" 
                                style="display:inline;"
                            >

                                @csrf
                                @method('DELETE')

                                <button 
                                    type="submit"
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
                        <td colspan="4" class="text-center">
                            Belum ada data video
                        </td>
                    </tr>

                @endforelse

            </tbody>

        </table>

    </div>

</div>

@stop