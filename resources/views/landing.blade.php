<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Barbershop Mubarok</title>
  <!-- Tambahkan ini di <head> -->
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;600;700&display=swap" rel="stylesheet">
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css">

  <style>
    html {
      scroll-behavior: smooth;
    }
    
    body {
      margin: 0;
      font-family: 'Quicksand', sans-serif;
    }
 /* Hapus bullet, tata spacing */
/* Sidebar dari atas */
.sidebar {
    position: fixed;
    top: 0;
    left: 0;
    width: 100%;
    background-color: #f1c40f;
    transform: translateY(-100%);
    transition: transform 0.4s ease;
    z-index: 1050;
    padding: 60px 20px 20px 20px;
    display: flex;
    flex-direction: column;
    justify-content: center; /* Tengah vertikal */
    align-items: center;     /* Tengah horizontal */
    text-align: center;
}

/* Saat sidebar terbuka */
.sidebar.open {
    transform: translateY(0);
}

/* Overlay */
.sidebar-overlay {
    position: fixed;
    top: 0;
    left: 0;
    width: 100vw;
    height: 100vh;
    background-color: rgba(0,0,0,0.5);
    z-index: 1040;
    display: none;
}

.sidebar-overlay.active {
    display: block;
}

/* Hamburger tetap di atas */
.hamburger {
    position: fixed;
    top: 15px;
    left: 15px;
    font-size: 28px;
    z-index: 1100;
    cursor: pointer;
    color: black;
}

/* Style menu item */
.sidebar ul {
    list-style: none;
    padding: 0;
}

.sidebar li {
    margin: 10px 0;
    font-weight: bold;
}
.sidebar a {
    color: black;
    text-decoration: none;
    font-size: 20px;
    font-weight: bold;
    transition: color 0.3s ease;
}


    .content {
        transition: margin-left 0.3s;
        padding: 20px;
    }

    @media (max-width: 768px) {
        .content {
            margin-left: 0;
        }
    }
  
    .hero {
      position: relative;
      height: 100vh;
      background-size:100% auto;
      background-position: center;
      background-repeat: no-repeat;
      transition: background-image 1s ease-in-out;
      display: flex;
      flex-direction: column;
      justify-content: center;
      align-items: center;
    }
    .hero img {
      width: 250px;
    }
    .hero p {
      font-style: italic;
      font-size: 18px;
    }
    .btn {
      margin-top: 25px;
      background: #fcd535;
      color: #000;
      padding: 12px 24px;
      border: none;
      border-radius: 8px;
      text-decoration: none;
      transition: 0.3s;
    }
    .btn:hover {
      background: #333;
    }
    .parallax {
      min-height: 400px;
      background-attachment: fixed;
      background-position: center;
      background-size: cover;
      display: flex;
      align-items: center;
      justify-content: center;
      color: white;
      font-size: 28px;
      font-weight: bold;
      text-shadow: 2px 2px 5px #000;
      text-align: center;
      padding: 20px;
    }
    .layanan {
      background-image: url('layanan.jpg');
    }
    .tukang {
      background-image: url('tukang.jpg');
    }
    .kontak {
      padding: 60px 20px;
      background: #eee;
      text-align: center;
    }
    footer {
      text-align: center;
      background: #222;
      color: white;
      padding: 20px;
    }
    .fade {
      opacity: 0;
      transform: translateY(30px);
      transition: 0.6s ease-in-out;
    }
    .fade.show {
      opacity: 1;
      transform: translateY(0);
    }
    .service-card {
    width: 250px; /* Sesuaikan lebar */
    padding: 20px;
    margin: 20px auto;
    background-color: #fff;
    border-radius: 10px;
    box-shadow: 0 5px 15px rgba(0,0,0,0.1);
    text-align: center;
    word-wrap: break-word; /* Membantu membungkus teks */
    white-space: normal;   /* Hindari teks memanjang satu huruf per baris */
}
.card:hover {
  transform: scale(1.05);
  transition: 0.3s ease;
  box-shadow: 0 10px 20px rgba(0,0,0,0.2);
}

.card-title {
    font-size: 18px;
}

.card-text {
    font-size: 16px;
}
.fade {
  opacity: 0;
  transform: translateY(30px);
  transition: opacity 0.6s ease-out, transform 0.6s ease-out;
}

.fade.show {
  opacity: 1;
  transform: translateY(0);
  
}

  </style>
</head>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>

<body>
<div class="hamburger" onclick="toggleSidebar()">
    &#9776; <!-- Icon hamburger -->
</div>

<div class="sidebar" id="sidebar">
    <ul>
        <li><a href="#beranda">Beranda</a></li>
        <li><a href="#layanan">Layanan</a></li>
        <li><a href="#tukang">Capster</a></li>
        <li><a href="#tentang">Tentang Kami</a></li>
        <li><a href="{{ route('daftar.pemesanan') }}">Daftar Pemesanan</a></li>

        @if(Auth::guard('pelanggan')->check())
            <li style="font-weight: bold;">
                <i class="bi bi-person-fill"></i> {{ Auth::guard('pelanggan')->user()->nama_pelanggan }}
            </li>
            <li>
                <a href="#" onclick="event.preventDefault(); document.getElementById('logout-form').submit();">
                    Logout
                </a>
                <form id="logout-form" action="{{ route('logout') }}" method="POST" style="display: none;">
                    @csrf
                </form>
            </li>
        @else
            <li><a href="{{ route('register') }}">Daftar</a></li>
            <li><a href="{{ route('login') }}">Login</a></li>
        @endif
    </ul>
</div>
<div id="sidebar-overlay" class="sidebar-overlay" onclick="toggleSidebar()"></div>


<section class="hero fade" id="beranda">
<img src="{{ asset('images/logo.png') }}" alt="Logo Barbershop" style="max-width: 300px; border-radius: 10px;">
  <p>Rambut adalah mahkotamu kings, kesini aja</p>
  <a href="{{ route('pesan.create') }}" class="btn btn-warning fw-bold">💈 Pesan Sekarang</a>
</section>

<section class="py-5 bg-light" id="layanan">
  <div class="container">
      <h2 class="text-center mb-5 fw-bold">Daftar Layanan Kami</h2>
      <div class="row justify-content-center">
          @foreach ($layanans as $layanan)
          <div class="col-md-4 col-sm-6 mb-4 fade">
    <div class="card h-100 shadow-sm border-0">
        <div class="card-body text-center">
            @php
                $namaFile = strtolower(str_replace(' ', '_', $layanan->nama_layanan)) . '.png';
            @endphp
            <img src="{{ asset('images/layanan/' . $namaFile) }}" alt="{{ $layanan->nama_layanan }}" class="img-fluid mb-3" style="height: 100px; object-fit: contain;">
            <h5 class="card-title fw-semibold text-primary">{{ $layanan->nama_layanan }}</h5>
            <p class="card-text">Harga: <span class="text-success fw-bold">Rp{{ number_format($layanan->harga, 0, ',', '.') }}</span></p>
        </div>
    </div>
</div>

          @endforeach
      </div>
  </div>
</section>

<section class="py-5 bg-light" id="tukang">
    <div class="container">
        <h2 class="text-center mb-5 fw-bold">Capster Kami</h2>
        <div class="row justify-content-center">
            @foreach($tukangs as $tukang)
                <div class="col-md-3 mb-4 fade">
                    <div class="card shadow-sm h-100">
                        <img src="{{ asset('storage/' . $tukang->foto) }}" class="card-img-top" alt="{{ $tukang->nama_tukang }}">
                        <div class="card-body text-center">
                            <h5 class="card-title">{{ $tukang->nama_tukang }}</h5>
                            <p class="card-text"><span class="badge bg-success">{{ $tukang->status }}</span></p>
                        </div>
                    </div>
                </div>
            @endforeach
        </div>
    </div>
</section>

<section id="tentang" class="bg-light py-5">
  <div class="container">
    <div class="row align-items-center">

      <div class="col-md-6 mb-4 mb-md-0 text-center">
        <img src="{{ asset('images/tentangkami.jpeg') }}" alt="Tentang Kami" 
             class="img-fluid rounded-4 shadow mx-auto" 
             style="max-width: 300px; border-radius: 10px;">
      </div>

      <div class="col-md-6">
        <h2 class="mb-3 text-dark">Tentang Kami</h2>
         <p class="text-secondary" style="text-align: justify;">
          <strong>Barbershop Mubarok</strong> adalah tempat terbaik untuk Anda yang ingin tampil rapi dan stylish. Kami menghadirkan layanan premium dengan harga terjangkau.
        </p>
        <p class="text-secondary">
          Dipotong oleh capster profesional dalam suasana nyaman dan bersih, kami siap menjadi tempat grooming langganan Anda.
        </p>
      </div>

    </div>
  </div>
</section>




<footer style="background-color: #fcd535; color: #333; padding: 40px 0; margin-top: 60px; font-family: 'Segoe UI', sans-serif;">
  <div style="max-width: 1200px; margin: auto; display: grid; grid-template-columns: repeat(auto-fit, minmax(250px, 1fr)); gap: 30px; padding: 0 20px;">


    <!-- Kontak -->
    <div>
      <h4 style="margin-bottom: 15px;">Kontak</h4>
      <p>📍 Jl. Irian No.44, Sanggau</p>
      <p>📞 0812-3456-7890</p>
      <p>✉️ mubarok@barbershop.com</p>
    </div>

    <!-- Sosial Media -->
    <div>
      <h4 style="margin-bottom: 15px;">Ikuti Kami</h4>
      <a href="https://www.instagram.com/mubarok.haircut" target="_blank" style="display: inline-flex; align-items: center; color: #333; text-decoration: none; margin-bottom: 10px;">
        <i class="bi bi-instagram" style="font-size: 1.2rem; margin-right: 8px;"></i> Instagram
      </a>
    </div>

    <!-- Google Maps -->
    <div>
      <h4 style="margin-bottom: 15px;">Lokasi Kami</h4>
      <iframe src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3989.809137469299!2d110.61007529999999!3d0.1229279!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x31fd8e0cb0723c71%3A0x2fa9bcf310d03f1b!2sMubarok%20Hair%20Cut!5e0!3m2!1sid!2sid!4v1751609640417!5m2!1sid!2sid"
        width="100%" height="200" style="border:0; border-radius: 10px;" allowfullscreen="" loading="lazy"
        referrerpolicy="no-referrer-when-downgrade"></iframe>
    </div>

  </div>

  <!-- Running Text -->
  <div style="margin-top: 30px;">
    <marquee behavior="scroll" direction="left" scrollamount="8" style="color: #black; font-size: 18px; font-weight: bold;">
      TERIMAKASIH TELAH BERKUNJUNG DI MEDIA INFORMASI KAMI - RAMBUTMU ADALAH MAHKOTAMU KINGS, KESINI AJA - TERIMAKASIH TELAH BERKUNJUNG DI MEDIA INFORMASI KAMI
    </marquee>
  </div>
</footer>






<script>
  // Animasi saat scroll
  const observer = new IntersectionObserver(entries => {
    entries.forEach(entry => {
      if (entry.isIntersecting) {
        entry.target.classList.add('show');
      }
    });
  });

  document.querySelectorAll('.fade').forEach(el => observer.observe(el));
</script>
<script>
  const heroSection = document.querySelector('.hero');
  const backgrounds = [
    "{{ asset('images/slider1.jpeg') }}",
    "{{ asset('images/slider2.jpeg') }}",
    "{{ asset('images/slider3.jpeg') }}",
    "{{ asset('images/slider4.jpeg') }}"
  ];
  let index = 0;

  function changeBackground() {
    heroSection.style.backgroundImage = `url('${backgrounds[index]}')`;
    index = (index + 1) % backgrounds.length;
  }

  // Ganti background setiap 5 detik
  changeBackground();
  setInterval(changeBackground, 5000);
</script>
<script>
  function toggleSidebar() {
    const sidebar = document.getElementById('sidebar');
    const overlay = document.getElementById('sidebar-overlay');

    sidebar.classList.toggle('open');
    overlay.classList.toggle('active');
  }

  // Tutup sidebar saat klik link
  document.addEventListener("DOMContentLoaded", () => {
    document.querySelectorAll(".sidebar a").forEach(link => {
      link.addEventListener("click", () => {
        document.getElementById("sidebar").classList.remove("open");
        document.getElementById("sidebar-overlay").classList.remove("active");
      });
    });
  });
</script>



</body>
</html>
