<!-- index.php (dashboard admin) -->
<?php session_start(); if (!isset($_SESSION['admin'])) header("Location: login.php"); ?>
<!DOCTYPE html>
<html>
<head>
    <title>Admin Barbershop Mubarok</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="p-4">
<div class="container">
    <h2 class="mb-4">👨‍💼 Dashboard Admin</h2>
    <div class="row g-3">
        <div class="col-md-3"><a href="Layanan/index.php" class="btn btn-outline-primary w-100">Kelola Layanan</a></div>
        <div class="col-md-3"><a href="Tukang_pangkas/index.php" class="btn btn-outline-success w-100">Kelola Tukang Pangkas</a></div>
        <div class="col-md-3"><a href="Pelanggan/index.php" class="btn btn-outline-info w-100">Kelola Pelanggan</a></div>
        <div class="col-md-3"><a href="pemesanan/index.php" class="btn btn-outline-warning w-100">Kelola Pemesanan</a></div>
        <div class="col-md-3 mt-3"><a href="landing_user_parrallax.php" class="btn btn-danger w-100">Logout</a></div>
    </div>
</div>
</body>
</html>
