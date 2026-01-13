@extends('layouts.app')

@section('content')
<div class="container">
    <h2>Tambah Pemesanan</h2>

    {{-- Tampilkan pesan error jika ada --}}
    @if ($errors->any())
        <div class="alert alert-danger">
            <ul>
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    {{-- FORM PEMESANAN --}}
    <form method="POST" action="{{ route('pemesanan.store') }}" enctype="multipart/form-data">
        @csrf

        <div class="mb-3">
            <label for="nama_pelanggan">Nama Pelanggan</label>
            <input type="text" name="nama_pelanggan" class="form-control mb-2" required>
        </div>

        <div class="mb-3">
            <label>No HP</label>
            <input type="text" name="no_hp" class="form-control" required>
        </div>

        <div class="mb-3">
            <label for="id_layanan">Layanan</label>
            <select name="id_layanan" class="form-control" required>
                @foreach ($layanan as $l)
                    <option value="{{ $l->id_layanan }}">{{ $l->nama_layanan }}</option>
                @endforeach
            </select>
        </div>

        <div class="mb-3">
            <label for="id_tukang">Tukang Pangkas</label>
            <select name="id_tukang" class="form-control" required>
                @foreach ($tukang as $t)
                    <option value="{{ $t->id_tukang }}">{{ $t->nama_tukang }}</option>
                @endforeach
            </select>
        </div>

        <div class="mb-3">
            <label for="tanggal_pesan">Tanggal</label>
            <input type="date" name="tanggal_pesan" class="form-control" required>
        </div>

        <div class="mb-3">
            <label for="jam_pesan">Jam</label>
            <input type="time" name="jam_pesan" class="form-control" required>
        </div>

        <div class="mb-3">
            <label for="status">Status</label>
            <select name="status" class="form-control" required>
            <option value="Menunggu">Menunggu</option>
            <option value="Dikerjakan">Dikerjakan</option>
            <option value="Selesai">Selesai</option>
            <option value="Dibatalkan">Dibatalkan</option>
            </select>
        </div>

        <div class="mb-3">
            <label for="bukti_pembayaran">Upload Bukti Pembayaran (opsional)</label>
            <input type="file" name="bukti_pembayaran" class="form-control">
        </div>

        <button type="submit" class="btn btn-success">Simpan</button>
        <a href="{{ route('home') }}" class="btn btn-secondary">Kembali ke Beranda</a>
    </form>
</div>
@endsection
