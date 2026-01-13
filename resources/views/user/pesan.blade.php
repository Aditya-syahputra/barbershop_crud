@extends('layouts.user')

@section('content')
<div class="container d-flex justify-content-center align-items-center" style="min-height: 100vh;">
    <div class="card bg-dark text-white shadow-lg p-4" style="width: 500px; border-radius: 1rem;">
        <h3 class="text-center mb-4">Form Booking Pangkas Rambut</h3>

        @if (session('success'))
            <div class="alert alert-success text-center">
                {{ session('success') }}
            </div>
        @endif

        <form action="{{ route('pesan.store') }}" method="POST" enctype="multipart/form-data">
            @csrf

            {{-- Nama Pelanggan --}}
            <div class="mb-3">
                <label for="nama_pelanggan" class="form-label">Nama Pelanggan</label>
                <input type="text"
                       class="form-control @error('nama_pelanggan') is-invalid @enderror"
                       id="nama_pelanggan"
                       name="nama_pelanggan"
                       value="{{ old('nama_pelanggan', Auth::user()->nama_pelanggan) }}"
                       readonly>
                @error('nama_pelanggan')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            {{-- No HP --}}
            <div class="mb-3">
                <label for="no_hp" class="form-label">No HP</label>
                <input type="text"
                       class="form-control @error('no_hp') is-invalid @enderror"
                       id="no_hp"
                       name="no_hp"
                       value="{{ old('no_hp', Auth::user()->no_hp) }}"
                       readonly>
                @error('no_hp')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            {{-- Layanan --}}
            <div class="mb-3">
                <label for="id_layanan" class="form-label">Layanan</label>
                <select id="id_layanan" name="id_layanan"
                        class="form-select @error('id_layanan') is-invalid @enderror">
                    <option value="">-- Pilih Layanan --</option>
                    <option value="1" data-qris="{{ asset('images/qris/Pangkas Dewasa.jpeg') }}">Pangkas Dewasa</option>
                    <option value="2" data-qris="{{ asset('images/qris/Pangkas Anak.jpeg') }}">Pangkas Anak</option>
                    <option value="3" data-qris="{{ asset('images/qris/Shave.jpeg') }}">Shaveing</option>
                    <option value="4" data-qris="{{ asset('images/qris/Perm.jpeg') }}">Perming</option>
                </select>
                @error('id_layanan')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>


            {{-- Capster --}}
            <div class="mb-3">
                <label for="id_tukang" class="form-label">Capster</label>
                <select name="id_tukang"
                        class="form-select @error('id_tukang') is-invalid @enderror">
                    <option value="">-- Pilih Capster --</option>
                    @foreach($tukangs as $tukang)
                        <option value="{{ $tukang->id_tukang }}"
                            {{ old('id_tukang') == $tukang->id_tukang ? 'selected' : '' }}>
                            {{ $tukang->nama_tukang }}
                        </option>
                    @endforeach
                </select>
                @error('id_tukang')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            {{-- Tanggal --}}
            <div class="mb-3">
                <label for="tanggal_pesan" class="form-label">Tanggal</label>
                <input type="date"
                       name="tanggal_pesan"
                       value="{{ old('tanggal_pesan') }}"
                       class="form-control @error('tanggal_pesan') is-invalid @enderror">
                @error('tanggal_pesan')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            {{-- Jam --}}
            <div class="mb-3">
                <label for="jam_pesan" class="form-label">Jam operasional 9.30 - 20.30</label>
                <input type="time"
                    name="jam_pesan"
                    value="{{ old('jam_pesan') }}"
                    min="09:30" 
                    max="20:30"
                    class="form-control @error('jam_pesan') is-invalid @enderror">
                @error('jam_pesan')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            {{-- Bukti Pembayaran --}}
            <div class="mb-3">
                <label for="bukti_pembayaran" class="form-label">Upload Bukti Pembayaran</label>
                <input type="file"
                       name="bukti_pembayaran"
                       class="form-control @error('bukti_pembayaran') is-invalid @enderror">
                @error('bukti_pembayaran')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            {{-- Tombol Bayar --}}
            <div class="d-grid gap-2 mb-3">
                <button type="button" id="btnBayar" class="btn btn-success">Bayar</button>
            </div>

            {{-- Tempat menampilkan QRIS --}}
            <div id="qris-container" style="margin-top: 20px; display:none;">
                <img id="qris-image" src="" alt="QRIS" style="max-width:200px;">
            </div>

            {{-- Tombol Simpan dan Kembali --}}
            <div class="d-grid gap-2">
                <button type="submit" class="btn btn-warning w-100">Simpan</button>
                <a href="/" class="btn btn-secondary">Kembali ke Beranda</a>

                @if (session('struk_id'))
                    <a href="{{ route('struk.download', session('struk_id')) }}" class="btn btn-primary" target="_blank">
                        Download Struk Pemesanan
                    </a>
                @endif
            </div>
        </form>
    </div>
</div>

{{-- Script tombol bayar --}}
<script>
document.getElementById('id_layanan').addEventListener('change', function() {
    let qrisUrl = this.options[this.selectedIndex].getAttribute('data-qris');
    if (qrisUrl) {
        document.getElementById('qris-image').src = qrisUrl;
        document.getElementById('qris-container').style.display = 'block';
    } else {
        document.getElementById('qris-container').style.display = 'none';
    }
});
</script>
@endsection
