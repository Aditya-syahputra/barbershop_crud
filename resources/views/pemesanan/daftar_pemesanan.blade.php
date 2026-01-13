@extends('layouts.public')

@section('content')
    <h2 class="text-center mb-4 fw-bold">Daftar Pemesanan</h2>

    <div class="alert alert-info text-center">
        Halaman ini menampilkan jadwal pelanggan yang sudah memesan agar tidak terjadi bentrok jadwal.
    </div>

    <div class="table-responsive">
        <table class="table table-bordered table-striped text-center align-middle">
            <thead class="table-dark">
                <tr>
                    <th>Nama Pelanggan</th>
                    <th>Tanggal</th>
                    <th>Jam</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($pemesanan as $p)
                    <tr>
                        <td>{{ $p->pelanggan->nama_pelanggan ?? '-' }}</td>
                        <td>{{ \Carbon\Carbon::parse($p->tanggal_pesan)->translatedFormat('d F Y') }}</td>
                        <td>{{ \Carbon\Carbon::parse($p->jam_pesan)->format('H:i') }}</td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="3" class="text-muted">Belum ada pemesanan</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
        <a href="{{ url('/') }}" class="btn btn-warning mb-3">
    ← Kembali ke Beranda
</a>

    </div>
@endsection
