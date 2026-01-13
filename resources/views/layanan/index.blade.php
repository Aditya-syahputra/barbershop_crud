@extends('layouts.app') {{-- Pastikan ada file layouts/app.blade.php --}}

@section('content')
<div class="container py-4">
    <h2>Data Layanan</h2>

    <a href="{{ route('layanan.create') }}" class="btn btn-primary mb-3">+ Tambah Layanan</a>

    <table class="table table-bordered">
        <thead>
            <tr>
                <th>ID</th>
                <th>Nama Layanan</th>
                <th>Deskripsi</th>
                <th>Harga</th>
                <th>Aksi</th>
            </tr>
        </thead>
        <tbody>
            @forelse ($layanan as $item)
                <tr>
                    <td>{{ $item->id_layanan }}</td>
                    <td>{{ $item->nama_layanan }}</td>
                    <td>{{ $item->deskripsi }}</td>
                    <td>Rp {{ number_format($item->harga, 0, ',', '.') }}</td>
                    <td>
                        <a href="{{ route('layanan.edit', $item->id_layanan) }}" class="btn btn-warning btn-sm">Ubah</a>
                        <form action="{{ route('layanan.destroy', $item->id_layanan) }}" method="POST" style="display:inline;">
                            @csrf
                            @method('DELETE')
                            <button onclick="return confirm('Yakin ingin hapus?')" class="btn btn-danger btn-sm">Hapus</button>
                        </form>
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="5" class="text-center">Tidak ada data layanan.</td>
                </tr>
            @endforelse
        </tbody>
    </table>
</div>
@endsection
