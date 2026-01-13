@extends('layouts.user')

@section('content')
<div class="min-vh-100 d-flex justify-content-center align-items-center bg-light">
<div class="card bg-dark text-white shadow-lg p-4" style="width: 400px; border-radius: 1rem;">
    <!-- Logo -->
    <div class="text-center mb-3">
    <img src="{{ asset('images/logo.png') }}" alt="Logo Barbershop" style="max-width: 160px; border-radius: 10px;">
    </div>

    <h4 class="text-center mb-3">Daftar Akun Baru</h4>

   <!-- Alert Error -->
@if ($errors->any())
  <div class="alert alert-danger">
    <ul class="mb-0">
      @foreach ($errors->all() as $error)
        <li>{{ $error }}</li>
      @endforeach
    </ul>
  </div>
@endif

<!-- Alert Berhasil -->
@if (session('success'))
  <div class="alert alert-success">
    {{ session('success') }}
  </div>
@endif


    <form method="POST" action="{{ route('register') }}">
      @csrf
      <div class="mb-3">
        <label class="form-label">Nama Lengkap</label>
        <input type="text" name="nama_pelanggan" class="form-control @error('nama_pelanggan') is-invalid @enderror" required>
        @error('nama_pelanggan')
          <div class="invalid-feedback">{{ $message }}</div>
        @enderror
      </div>

      <div class="mb-3">
        <label class="form-label">Email</label>
        <input type="email" name="email" class="form-control @error('email') is-invalid @enderror" required>
        @error('email')
          <div class="invalid-feedback">{{ $message }}</div>
        @enderror
      </div>

      <div class="mb-3">
        <label class="form-label">No HandPhone</label>
        <input type="no_hp" name="no_hp" class="form-control @error('no_hp') is-invalid @enderror" required>
        @error('no_hp')
          <div class="invalid-feedback">{{ $message }}</div>
        @enderror
      </div>

      <div class="mb-3">
        <label class="form-label">Password</label>
        <input type="password" name="password" class="form-control @error('password') is-invalid @enderror" required>
        @error('password')
          <div class="invalid-feedback">{{ $message }}</div>
        @enderror
      </div>

      <div class="mb-3">
        <label class="form-label">Konfirmasi Password</label>
        <input type="password" name="password_confirmation" class="form-control" required>
      </div>

      <button type="submit" class="btn btn-warning w-100">Daftar</button>
    </form>

    <div class="mt-3 text-center">
      Sudah punya akun? <a href="{{ route('login') }}">Login di sini</a>
    </div>
  </div>
</div>
@endsection
