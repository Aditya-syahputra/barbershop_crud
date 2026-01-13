<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Struk Pemesanan</title>
    <style>
        body {
            font-family: 'Arial', sans-serif;
            font-size: 14px;
            color: #333;
            padding: 30px;
        }

        .header {
            text-align: center;
            border-bottom: 2px solid #333;
            margin-bottom: 20px;
        }

        .header h2 {
            margin: 0;
            font-size: 24px;
            color: #000;
        }

        .header p {
            margin: 5px 0 0 0;
            font-size: 14px;
        }

        .info-box {
            border: 1px solid #ccc;
            padding: 15px;
            margin-bottom: 20px;
            border-radius: 6px;
            background-color: #f9f9f9;
        }

        .info-box table {
            width: 100%;
        }

        .info-box td {
            padding: 6px 0;
        }

        .footer {
            text-align: center;
            font-style: italic;
            margin-top: 30px;
            color: #666;
        }
    </style>
</head>
<body>

    <div class="header">
        <h2>Barbershop Mubarok</h2>
        <p><strong>Struk Bukti Pemesanan</strong></p>
    </div>

    <div class="info-box">
        <table>
            <tr>
                <td><strong>Nama</strong></td>
                <td>: {{ $pemesanan->pelanggan->nama_pelanggan }}</td>
            </tr>
            <tr>
                <td><strong>No HP</strong></td>
                <td>: {{ $pemesanan->pelanggan->no_hp }}</td>
            </tr>
            <tr>
                <td><strong>Layanan</strong></td>
                <td>: {{ $pemesanan->layanan->nama_layanan }}</td>
            </tr>
            <tr>
                <td><strong>Tukang Pangkas</strong></td>
                <td>: {{ $pemesanan->tukang->nama_tukang }}</td>
            </tr>
            <tr>
                <td><strong>Tanggal</strong></td>
                <td>: {{ $pemesanan->tanggal_pesan }}</td>
            </tr>
            <tr>
                <td><strong>Jam</strong></td>
                <td>: {{ $pemesanan->jam_pesan }}</td>
            </tr>
            
        </table>
    </div>

    <div class="footer">
        Tunjukkan struk ini kepada capster atau admin saat datang.  
        <br>Terima kasih telah mempercayakan gaya rambut Anda pada Barbershop Mubarok.
    </div>

</body>
</html>
