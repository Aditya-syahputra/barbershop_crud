@extends('layouts.app')
@section('content')
<div class="container">
    <h2>Data Pemesanan</h2>
    <a href="{{ route('pemesanan.create') }}" class="btn btn-primary mb-3">+ Tambah Pemesanan</a>
    <table class="table table-bordered">
        <thead>
            <tr>
                <th>ID</th><th>Pelanggan</th><th>Layanan</th><th>Tukang</th><th>Tanggal</th><th>Jam</th><th>Status</th><th>Bukti Pembayaran</th>
<th>Aksi</th>
            </tr>
        </thead>
        <tbody>
        @foreach ($pemesanan as $data)
<tr>
    <td>{{ $data->id_pemesanan }}</td>
    <td>
        @if ($data->pelanggan)
            {{ $data->pelanggan->nama_pelanggan }}
        @else
            <em>Pelanggan tidak ditemukan</em>
        @endif
    </td>
    <td>{{ $data->layanan->nama_layanan }}</td>
    <td>{{ $data->tukang->nama_tukang }}</td>
    <td>{{ $data->tanggal_pesan }}</td>
    <td>{{ $data->jam_pesan }}</td>
    <td>{{ $data->status }}</td>
    <td>
    @if ($data->bukti_pembayaran)
        <a href="{{ asset('storage/' . $data->bukti_pembayaran) }}" target="_blank">
            <img src="{{ asset('storage/' . $data->bukti_pembayaran) }}" alt="Bukti" width="60">
        </a>
    @else
        <span class="text-muted">Belum Upload</span>
    @endif
</td>

    <td>
        <a href="{{ route('pemesanan.edit', $data->id_pemesanan) }}" class="btn btn-warning btn-sm">Ubah</a>
        <form action="{{ route('pemesanan.destroy', $data->id_pemesanan) }}" method="POST" style="display:inline;">
            @csrf @method('DELETE')
            <button type="submit" class="btn btn-danger btn-sm" onclick="return confirm('Yakin ingin hapus?')">Hapus</button>
        </form>
    </td>
</tr>
@endforeach
        </tbody>
    </table>
</div>
@endsection