@extends('layouts.app')

@section('content')
<div class="container">
    <h2>Tambah Pelanggan</h2>
    <form method="POST" action="{{ route('pelanggan.store') }}">
        @csrf
        <input type="text" name="nama_pelanggan" class="form-control mb-2" placeholder="Nama" required>
        <input type="text" name="no_hp" class="form-control mb-2" placeholder="No HP" required>
        <input type="email" name="email" class="form-control mb-2" placeholder="Email" required>
        <input type="date" name="tanggal_daftar" class="form-control mb-2" required>
        <button class="btn btn-success">Simpan</button>
        <a href="{{ route('pelanggan.index') }}" class="btn btn-secondary">Kembali</a>
    </form>
</div>
@endsection
