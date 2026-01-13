@extends('layouts.app') {{-- sesuaikan dengan layout kamu --}}

@section('content')
<div class="container">
    <h1>Data Tukang Pangkas</h1>
    <a href="{{ route('tukang_pangkas.create') }}" class="btn btn-primary mb-3">+ Tambah Tukang</a>

    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    <table class="table table-bordered">
        <thead>
            <tr>
                <th>Nama</th>
                <th>No HP</th>
                <th>Status</th>
                <th>Foto</th>
                <th>Aksi</th>
            </tr>
        </thead>
        <tbody>
        @foreach ($tukang as $tp)
    <tr>
        <td>{{ $tp->nama_tukang }}</td>
        <td>{{ $tp->no_hp }}</td>
        <td>{{ $tp->status }}</td>
        <td>
    @if ($tp->foto)
        <img src="{{ Storage::url($tp->foto) }}" width="80">
    @else
        <span class="text-muted">Tidak ada foto</span>
    @endif
    </td>

        <td>
            <a href="{{ route('tukang_pangkas.edit', $tp->id_tukang) }}" class="btn btn-warning btn-sm">Ubah</a>
            <form action="{{ route('tukang_pangkas.destroy', $tp->id_tukang) }}" method="POST" style="display:inline;">
                @csrf
                @method('DELETE')
                <button class="btn btn-danger btn-sm" onclick="return confirm('Yakin hapus?')">Hapus</button>
            </form>
        </td>
    </tr>
@endforeach

        </tbody>
    </table>
</div>
@endsection
