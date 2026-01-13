@extends('layouts.app')

@section('content')
<div class="container">
    <h2>Edit Pemesanan</h2>
    <form method="POST" action="{{ route('pemesanan.update', $pemesanan->id_pemesanan) }}">
        @csrf
        @method('PUT')

        <label>Pelanggan</label>
        <select name="id_pelanggan" class="form-control mb-2">
            @foreach ($pelanggan as $p)
                <option value="{{ $p->id_pelanggan }}" {{ $p->id_pelanggan == $pemesanan->id_pelanggan ? 'selected' : '' }}>
                    {{ $p->nama_pelanggan }}
                </option>
            @endforeach
        </select>

        <label>Layanan</label>
        <select name="id_layanan" class="form-control mb-2">
            @foreach ($layanan as $l)
                <option value="{{ $l->id_layanan }}" {{ $l->id_layanan == $pemesanan->id_layanan ? 'selected' : '' }}>
                    {{ $l->nama_layanan }}
                </option>
            @endforeach
        </select>

        <label>Tukang Pangkas</label>
        <select name="id_tukang" class="form-control mb-2">
            @foreach ($tukang as $t)
                <option value="{{ $t->id_tukang }}" {{ $t->id_tukang == $pemesanan->id_tukang ? 'selected' : '' }}>
                    {{ $t->nama_tukang }}
                </option>
            @endforeach
        </select>

        <label>Tanggal Pesan</label>
        <input type="date" name="tanggal_pesan" class="form-control mb-2" value="{{ $pemesanan->tanggal_pesan }}" required>

        <label>Jam Pesan</label>
        <input type="time" name="jam_pesan" class="form-control mb-2" value="{{ $pemesanan->jam_pesan }}" required>

        <label>Status</label>
        <select name="status" class="form-control mb-2">
            <option value="Menunggu" {{ $pemesanan->status == 'Menunggu' ? 'selected' : '' }}>Menunggu</option>
            <option value="Dikerjakan" {{ $pemesanan->status == 'Dikerjakan' ? 'selected' : '' }}>Dikerjakan</option>
            <option value="Selesai" {{ $pemesanan->status == 'Selesai' ? 'selected' : '' }}>Selesai</option>
        </select>

        <button type="submit" class="btn btn-primary">Update</button>
        <a href="{{ route('pemesanan.index') }}" class="btn btn-secondary">Kembali</a>
    </form>
</div>
@endsection
