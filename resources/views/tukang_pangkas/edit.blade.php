@extends('layouts.app')

@section('content')
<div class="container">
    <h1>Edit Tukang Pangkas</h1>

    @if ($errors->any())
        <div class="alert alert-danger">
            <ul>@foreach ($errors->all() as $error)<li>{{ $error }}</li>@endforeach</ul>
        </div>
    @endif

    <form action="{{ route('tukang_pangkas.update', $tukang->id_tukang) }}" method="POST" enctype="multipart/form-data">
        @csrf
        @method('PUT')

        <div class="mb-3">
            <label for="nama_tukang" class="form-label">Nama Tukang</label>
            <input type="text" name="nama_tukang" value="{{ $tukang->nama_tukang }}" class="form-control" required>
        </div>

        <div class="form-group">
            <label>Status</label>
            <input type="text" name="status" value="{{ $tukang->status }}" class="form-control" required>
        </div>

        <div class="form-group">
            <label>No. Telepon</label>
            <input type="text" name="no_hp" value="{{ $tukang->no_hp }}" class="form-control" required>
        </div>

        <div class="form-group">
            <label>Foto</label><br>
            @if ($tukang->foto)
                <img src="{{ asset('storage/' . $tukang->foto) }}" width="100" class="mb-2"><br>
            @endif
            <input type="file" name="foto" class="form-control">
        </div>

        <button type="submit" class="btn btn-primary mt-2">Update</button>
        <a href="{{ route('tukang_pangkas.index') }}" class="btn btn-secondary mt-2">Kembali</a>
    </form>
</div>
@endsection
