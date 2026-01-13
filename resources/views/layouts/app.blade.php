<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Dashboard Admin - Barbershop Mubarok</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css">
    <style>
        html, body {
            height: 100%;
            margin: 0;
            font-family: 'Segoe UI', sans-serif;
        }

        .wrapper {
            display: flex;
            min-height: 100vh;
        }

        .sidebar {
            width: 250px;
            background-color: #1f2d3d;
            color: white;
            padding-top: 20px;
            box-shadow: 2px 0 5px rgba(0,0,0,0.1);
        }

        .sidebar .nav-title {
            text-align: center;
            font-size: 20px;
            font-weight: bold;
            margin-bottom: 30px;
        }

        .sidebar a {
            color: #ddd;
            padding: 12px 20px;
            display: flex;
            align-items: center;
            text-decoration: none;
            font-size: 15px;
            transition: all 0.2s ease;
        }

        .sidebar a i {
            margin-right: 12px;
            font-size: 18px;
        }

        .sidebar a:hover {
            background-color: #2d3e50;
            color: #fff;
        }

        .content-wrapper {
            flex: 1;
            display: flex;
            flex-direction: column;
        }

        .main {
            padding: 25px;
            background-color: #f4f6f9;
            flex: 1;
        }

        footer {
            background-color: #1f2d3d;
            color: #ccc;
            text-align: center;
            padding: 12px 0;
        }
    </style>
</head>
<body>

<div class="wrapper">
    <div class="sidebar">
        <div class="nav-title">🧔 Admin Panel</div>
        <a href="{{ route('layanan.index') }}"><i class="bi bi-card-list"></i>Kelola Layanan</a>
        <a href="{{ route('pelanggan.index') }}"><i class="bi bi-people-fill"></i>Kelola Pelanggan</a>
        <a href="{{ route('pemesanan.index') }}"><i class="bi bi-calendar-check-fill"></i>Kelola Pemesanan</a>
        <a href="{{ route('tukang_pangkas.index') }}"><i class="bi bi-scissors"></i>Kelola Capster</a>
    </div>

    <div class="content-wrapper">
        <div class="main">
            @yield('content')
        </div>
        <footer>
            &copy; 2025 Barbershop Mubarok. All rights reserved.
        </footer>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
