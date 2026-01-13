<!DOCTYPE html>
<html>
<head>
    <title>Jadwal Pemesanan - Barbershop</title>
    <link rel="stylesheet" href="{{ asset('css/app.css') }}"> {{-- sesuaikan jika kamu pakai CSS sendiri --}}
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body {
            font-family: Arial, sans-serif;
            background-color: #f5f7fa;
            margin: 0;
            padding: 0;
        }
        .container {
            max-width: 800px;
            margin: 50px auto;
            background: white;
            padding: 30px;
            box-shadow: 0px 0px 10px #ccc;
            border-radius: 8px;
        }
        .text-center {
            text-align: center;
        }
    </style>
</head>
<body>
    <div class="container">
        @yield('content')
    </div>
</body>
</html>
