@extends('adminlte::page')

@section('title', 'Edit Video')

@section('content_header')
    <h1>Edit Video</h1>
@stop

@section('content')

<div class="card">
    <div class="card-body">

        <form 
            action="{{ route('admin.video.update', $item->id) }}" 
            method="POST" 
            enctype="multipart/form-data"
        >

            @csrf
            @method('PUT')

            <div class="form-group mb-3">
                <label>Judul Video</label>

                <input 
                    type="text"
                    name="judul"
                    class="form-control"
                    value="{{ $item->judul }}"
                    required
                >
            </div>

            <div class="form-group mb-4">
                <label>Video Saat Ini</label>
                <br>

                @if($item->video)

                    <video width="300" controls class="mt-2">
                        <source 
                            src="{{ asset('video/' . $item->video) }}" 
                            type="video/mp4"
                        >
                    </video>

                @else

                    <p class="text-muted">
                        Tidak ada video
                    </p>

                @endif
            </div>

            <div class="form-group mb-4">
                <label>Ganti Video</label>

                <input 
                    type="file"
                    name="video"
                    class="form-control"
                >
            </div>

            <button type="submit" class="btn btn-primary">
                Update
            </button>

            <a 
                href="{{ route('admin.video.index') }}" 
                class="btn btn-secondary"
            >
                Kembali
            </a>

        </form>

    </div>
</div>

@stop