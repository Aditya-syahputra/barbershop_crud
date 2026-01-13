@extends('layouts.user')

@section('content')
<div class="min-vh-100 d-flex justify-content-center align-items-center bg-light">
<div class="card bg-dark text-white shadow-lg p-4" style="width: 400px; border-radius: 1rem;">
    <!-- Logo -->
    <div class="text-center mb-3">
    <img src="{{ asset('images/logo.png') }}" alt="Logo Barbershop" style="max-width: 160px; border-radius: 10px;">
    </div>

    <h4 class="text-center mb-3">Login Pelanggan</h4>

   <!-- Alert Gagal -->
@if (session('error'))
  <div class="alert alert-danger">{{ session('error') }}</div>
@endif

<!-- Alert Berhasil -->
@if (session('success'))
  <div class="alert alert-success">{{ session('success') }}</div>
@endif


    <form method="POST" action="{{ route('login') }}">
      @csrf
      <div class="mb-3">
        <label for="email" class="form-label">Email</label>
        <input type="email" name="email" class="form-control @error('email') is-invalid @enderror" required autofocus>
        @error('email')
          <div class="invalid-feedback">{{ $message }}</div>
        @enderror
      </div>

      <div class="mb-3">
        <label for="password" class="form-label">Password</label>
        <input type="password" name="password" class="form-control @error('password') is-invalid @enderror" required>
        @error('password')
          <div class="invalid-feedback">{{ $message }}</div>
        @enderror
      </div>

      <button type="submit" class="btn btn-warning w-100">Login</button>
    </form>

    <div class="mt-3 text-center">
      Belum punya akun? <a href="{{ route('register') }}">Daftar sekarang</a>
    </div>
  </div>
</div>
@endsection
