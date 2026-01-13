@extends('layouts.app')

@section('content')
<div class="container">
    <h2 class="mb-4">Edit Pelanggan</h2>
    <form method="POST" action="{{ route('pelanggan.update', $pelanggan->id_pelanggan) }}">
        @csrf 
        @method('PUT')

        <div class="mb-3">
            <label for="nama_pelanggan" class="form-label">Nama Pelanggan</label>
            <input type="text" id="nama_pelanggan" name="nama_pelanggan" class="form-control" value="{{ $pelanggan->nama_pelanggan }}" required>
        </div>

        <div class="mb-3">
            <label for="no_hp" class="form-label">Nomor HP</label>
            <input type="text" id="no_hp" name="no_hp" class="form-control" value="{{ $pelanggan->no_hp }}" required>
        </div>

        <div class="mb-3">
            <label for="email" class="form-label">Email</label>
            <input type="email" id="email" name="email" class="form-control" value="{{ $pelanggan->email }}" required>
        </div>

        <div class="mb-3">
            <label for="tanggal_daftar" class="form-label">Tanggal Daftar</label>
            <input type="date" id="tanggal_daftar" name="tanggal_daftar" class="form-control" value="{{ $pelanggan->tanggal_daftar }}" required>
        </div>

        <button type="submit" class="btn btn-primary">Update</button>
        <a href="{{ route('pelanggan.index') }}" class="btn btn-secondary">Kembali</a>
    </form>
</div>
@endsection
