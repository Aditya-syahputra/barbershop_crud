@extends('layouts.public')

@section('content')
    <h2 class="text-center mb-4 fw-bold">Daftar Pemesanan</h2>

    <p class="text-center text-muted mb-4">
        Halaman ini menampilkan jadwal pelanggan yang sudah memesan agar tidak terjadi bentrok jadwal.
    </p>

    <div class="table-responsive">
        <table class="table table-bordered table-striped table-hover shadow-sm">
            <thead class="table-dark text-center">
                <tr>
                    <th>Nama Pelanggan</th>
                    <th>Tanggal</th>
                    <th>Jam</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($pemesanan as $p)
                    <tr class="text-center align-middle">
                        <td>{{ $p->pelanggan->nama_pelanggan ?? '-' }}</td>
                        <td>{{ \Carbon\Carbon::parse($p->tanggal_pesan)->translatedFormat('d F Y') }}</td>
                        <td>{{ \Carbon\Carbon::parse($p->jam_pesan)->format('H:i') }}</td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="3" class="text-center text-muted">Belum ada pemesanan</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
@endsection
