<!DOCTYPE html>
<html>
<head>
    <title>Booking - Barbershop</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
</style>
</head>
<body>
    <main>
        @yield('content')
        <!-- Contoh navbar pelanggan -->
<nav class="navbar navbar-expand-lg navbar-light bg-light">
  <div class="container">
    <a class="navbar-brand" href="{{ route('home') }}"></a>

    <div class="collapse navbar-collapse">
      <ul class="navbar-nav ms-auto">
  @auth('pelanggan')
    <li class="nav-item">
      <a class="nav-link" href="{{ route('dashboard') }}">Dashboard</a>
    </li>
    <li class="nav-item">
      <form method="POST" action="{{ route('logout') }}">
        @csrf
        <button type="submit" class="btn btn-danger btn-sm">Logout</button>
      </form>
    </li>
  @else
    <li class="nav-item">
      <a class="btn btn-outline-primary btn-sm" href="{{ route('login') }}">Login</a>
    </li>
  @endauth
</ul>

    </div>
  </div>
</nav>
</body>
</html>
