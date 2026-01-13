<!DOCTYPE html>
<html>
<head>
    <title>Admin - Barbershop</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
      body {
        background-color: #f8f9fa;
      }
    </style>
</head>
<body>
    <!-- Navbar Admin -->
    <nav class="navbar navbar-expand-lg navbar-dark bg-dark">
      <div class="container">
        <a class="navbar-brand" href="#">Admin Barbershop</a>

        {{-- Tampilkan tombol hanya jika BUKAN di halaman login admin --}}
        @if (!request()->is('admin/login'))
        <div class="collapse navbar-collapse justify-content-end">
          <ul class="navbar-nav">
            @auth('admin')
              <li class="nav-item">
                <a class="nav-link" href="{{ route('admin.dashboard') }}">Dashboard</a>
              </li>
              <li class="nav-item">
                <form method="POST" action="{{ route('admin.logout') }}">
                  @csrf
                  <button type="submit" class="btn btn-danger btn-sm ms-2">Logout</button>
                </form>
              </li>
            @endauth
          </ul>
        </div>
        @endif
      </div>
    </nav>

    <main class="py-4">
        @yield('content')
    </main>
</body>
</html>
