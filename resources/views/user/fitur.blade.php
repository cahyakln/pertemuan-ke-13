<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Fitur ForexTrend - Platform Trading Lengkap</title>

  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
  <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/aos/2.3.4/aos.css">

  <style>
    * {
      margin: 0;
      padding: 0;
      box-sizing: border-box;
    }

    body {
      font-family: 'Inter', sans-serif;
      background: #0a0a0f;
      color: #ffffff;
    }

    .navbar {
      background: rgba(10, 10, 15, 0.95);
      backdrop-filter: blur(10px);
      border-bottom: 1px solid rgba(108, 92, 231, 0.2);
      padding: 1rem 0;
    }

    .navbar-brand {
      font-size: 1.8rem;
      font-weight: 800;
      background: linear-gradient(135deg, #ffffff, #6c5ce7);
      -webkit-background-clip: text;
      background-clip: text;
      color: transparent;
    }

    .navbar-toggler {
      border-color: rgba(108, 92, 231, 0.5);
    }
    .navbar-toggler-icon {
      background-image: url("data:image/svg+xml,%3csvg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 30 30'%3e%3cpath stroke='rgba(108, 92, 231, 1)' stroke-linecap='round' stroke-miterlimit='10' stroke-width='2' d='M4 7h22M4 15h22M4 23h22'/%3e%3c/svg%3e");
    }

    .nav-link {
      color: #e0e0e0 !important;
      font-weight: 500;
      margin: 0 0.5rem;
      transition: 0.3s;
    }

    .nav-link:hover {
      color: #6c5ce7 !important;
    }

    .btn-outline-custom {
      border: 2px solid #6c5ce7;
      border-radius: 50px;
      padding: 8px 20px;
      font-weight: 600;
      color: #6c5ce7;
      background: transparent;
      transition: 0.3s;
      text-decoration: none;
    }

    .btn-outline-custom:hover {
      background: #6c5ce7;
      color: white;
    }

    .btn-primary-custom {
      background: linear-gradient(135deg, #6c5ce7, #a363d9);
      border: none;
      border-radius: 50px;
      padding: 8px 20px;
      font-weight: 600;
      transition: 0.3s;
      color: white;
      text-decoration: none;
    }

    .btn-primary-custom:hover {
      transform: translateY(-2px);
      box-shadow: 0 5px 15px rgba(108, 92, 231, 0.4);
    }

    .gradient-text {
      background: linear-gradient(135deg, #6c5ce7, #a363d9);
      -webkit-background-clip: text;
      background-clip: text;
      color: transparent;
    }

    .feature-header {
      padding: 120px 0 60px;
      background: radial-gradient(circle at 30% 20%, rgba(108, 92, 231, 0.15), transparent);
    }

    .feature-detail-card {
      background: linear-gradient(135deg, rgba(255, 255, 255, 0.05), rgba(255, 255, 255, 0.02));
      border: 1px solid rgba(108, 92, 231, 0.2);
      border-radius: 20px;
      padding: 30px;
      margin-bottom: 30px;
      transition: 0.3s;
    }

    .feature-detail-card:hover {
      transform: translateY(-5px);
      border-color: #6c5ce7;
    }

    .comparison-table {
      background: rgba(255, 255, 255, 0.03);
      border-radius: 20px;
      padding: 30px;
    }

    .comparison-table table {
      width: 100%;
      color: #e0e0e0;
    }

    .comparison-table td, .comparison-table th {
      padding: 15px;
      border-bottom: 1px solid rgba(108, 92, 231, 0.1);
    }

    .check-icon {
      color: #00d26a;
      font-size: 1.2rem;
    }

    .footer {
      background: #0a0a0f;
      border-top: 1px solid rgba(108, 92, 231, 0.2);
      padding: 60px 0 30px;
      margin-top: 80px;
    }

    .social-icons a {
      color: white;
      font-size: 1.5rem;
      margin-right: 20px;
      transition: 0.3s;
    }

    .social-icons a:hover {
      color: #6c5ce7;
    }
  </style>
</head>
<body>

<!-- NAVBAR dengan semua menu -->
<nav class="navbar fixed-top">
  <div class="container">
    <a class="navbar-brand" href="/beranda">Forex<span class="gradient-text">Trend</span></a>
    
    <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
      <span class="navbar-toggler-icon"></span>
    </button>
    
    <div class="collapse navbar-collapse" id="navbarNav">
      <ul class="navbar-nav mx-auto">
        <li class="nav-item"><a class="nav-link" href="/beranda">Beranda</a></li>
        <li class="nav-item"><a class="nav-link" href="/fitur">Fitur</a></li>
        <li class="nav-item"><a class="nav-link" href="/harga">Harga</a></li>
        <li class="nav-item"><a class="nav-link" href="/tentang">Tentang</a></li>
        <li class="nav-item"><a class="nav-link" href="/blog">Blog</a></li>
      </ul>
      
      <div class="d-flex gap-2">
        <a href="/login" class="btn btn-outline-custom btn-sm">Login</a>
        <a href="/daftar" class="btn btn-primary-custom btn-sm">Daftar</a>
      </div>
    </div>
  </div>
</nav>

<section class="feature-header text-center">
  <div class="container">
    <h1 class="display-4 fw-bold" data-aos="fade-up">Fitur <span class="gradient-text">Profesional</span></h1>
    <p class="lead" data-aos="fade-up" data-aos-delay="100">Dapatkan tools terbaik untuk memaksimalkan potensi trading Anda</p>
  </div>
</section>

<section class="container py-5">
  <div class="row">
    <div class="col-lg-6" data-aos="fade-right">
      <div class="feature-detail-card">
        <i class="bi bi-graph-up fs-1" style="color: #6c5ce7;"></i>
        <h3 class="mt-3">Advanced Charting Platform</h3>
        <p class="text-secondary">TradingView-powered chart dengan 100+ indikator, 50+ drawing tools, dan 15 timeframes.</p>
        <ul class="list-unstyled">
          <li><i class="bi bi-check-circle-fill text-success me-2"></i> Real-time price feed</li>
          <li><i class="bi bi-check-circle-fill text-success me-2"></i> Custom indicators & alerts</li>
          <li><i class="bi bi-check-circle-fill text-success me-2"></i> Multi-chart layout</li>
        </ul>
      </div>
    </div>

    <div class="col-lg-6" data-aos="fade-left">
      <div class="feature-detail-card">
        <i class="bi bi-robot fs-1" style="color: #6c5ce7;"></i>
        <h3 class="mt-3">AI Trading Signal</h3>
        <p class="text-secondary">Sinyal trading berbasis Artificial Intelligence dengan akurasi 85%+.</p>
        <ul class="list-unstyled">
          <li><i class="bi bi-check-circle-fill text-success me-2"></i> Akurasi 85%+</li>
          <li><i class="bi bi-check-circle-fill text-success me-2"></i> Entry, SL, TP lengkap</li>
          <li><i class="bi bi-check-circle-fill text-success me-2"></i> Notifikasi real-time</li>
        </ul>
      </div>
    </div>

    <div class="col-lg-6" data-aos="fade-right" data-aos-delay="100">
      <div class="feature-detail-card">
        <i class="bi bi-calendar-event fs-1" style="color: #6c5ce7;"></i>
        <h3 class="mt-3">Economic Calendar</h3>
        <p class="text-secondary">Kalender ekonomi lengkap dengan filter impact dan notifikasi event penting.</p>
        <ul class="list-unstyled">
          <li><i class="bi bi-check-circle-fill text-success me-2"></i> Data dari 30+ negara</li>
          <li><i class="bi bi-check-circle-fill text-success me-2"></i> Prediksi vs Aktual</li>
          <li><i class="bi bi-check-circle-fill text-success me-2"></i> Historical data</li>
        </ul>
      </div>
    </div>

    <div class="col-lg-6" data-aos="fade-left" data-aos-delay="100">
      <div class="feature-detail-card">
        <i class="bi bi-newspaper fs-1" style="color: #6c5ce7;"></i>
        <h3 class="mt-3">Live News Feed</h3>
        <p class="text-secondary">Berita ekonomi dan finansial langsung dari Reuters, Bloomberg, dan Dow Jones.</p>
        <ul class="list-unstyled">
          <li><i class="bi bi-check-circle-fill text-success me-2"></i> Breaking news alert</li>
          <li><i class="bi bi-check-circle-fill text-success me-2"></i> Sentiment analysis</li>
          <li><i class="bi bi-check-circle-fill text-success me-2"></i> Expert commentary</li>
        </ul>
      </div>
    </div>
  </div>
</section>

<section class="container py-5">
  <div class="text-center mb-5" data-aos="fade-up">
    <h2 class="display-6 fw-bold">Bandingkan <span class="gradient-text">Fitur</span></h2>
    <p>ForexTrend vs Platform Lainnya</p>
  </div>

  <div class="comparison-table" data-aos="fade-up">
    <table class="table table-dark table-borderless">
      <thead>
        <tr><th>Fitur</th><th>ForexTrend</th><th>Platform A</th><th>Platform B</th></tr>
      </thead>
      <tbody>
        <tr><td>Live Chart Pro</td><td><i class="bi bi-check-lg check-icon"></i></td><td><i class="bi bi-check-lg check-icon"></i></td><td><i class="bi bi-x-lg text-danger"></i></td></tr>
        <tr><td>AI Signal</td><td><i class="bi bi-check-lg check-icon"></i></td><td><i class="bi bi-x-lg text-danger"></i></td><td><i class="bi bi-x-lg text-danger"></i></td></tr>
        <tr><td>Economic Calendar</td><td><i class="bi bi-check-lg check-icon"></i></td><td><i class="bi bi-check-lg check-icon"></i></td><td><i class="bi bi-x-lg text-danger"></i></td></tr>
        <tr><td>Mobile App</td><td><i class="bi bi-check-lg check-icon"></i></td><td><i class="bi bi-check-lg check-icon"></i></td><td><i class="bi bi-check-lg check-icon"></i></td></tr>
        <tr><td>API Access</td><td><i class="bi bi-check-lg check-icon"></i></td><td><i class="bi bi-x-lg text-danger"></i></td><td><i class="bi bi-x-lg text-danger"></i></td></tr>
      </tbody>
    </table>
  </div>
</section>

<!-- Footer -->
<footer class="footer">
  <div class="container">
    <div class="row">
      <div class="col-md-4 mb-4">
        <h4 class="mb-3">Forex<span class="gradient-text">Trend</span></h4>
        <p class="text-secondary">Platform trading forex terpercaya di Indonesia dengan dukungan 24/7 dan tools profesional.</p>
        <div class="social-icons">
          <a href="#"><i class="bi bi-facebook"></i></a>
          <a href="#"><i class="bi bi-twitter-x"></i></a>
          <a href="#"><i class="bi bi-instagram"></i></a>
          <a href="#"><i class="bi bi-linkedin"></i></a>
        </div>
      </div>
      <div class="col-md-2 mb-4">
        <h6>Menu</h6>
        <ul class="list-unstyled">
          <li><a href="/beranda" class="text-decoration-none text-secondary">Beranda</a></li>
          <li><a href="/fitur" class="text-decoration-none text-secondary">Fitur</a></li>
          <li><a href="/harga" class="text-decoration-none text-secondary">Harga</a></li>
          <li><a href="/tentang" class="text-decoration-none text-secondary">Tentang</a></li>
          <li><a href="/blog" class="text-decoration-none text-secondary">Blog</a></li>
        </ul>
      </div>
      <div class="col-md-2 mb-4">
        <h6>Layanan</h6>
        <ul class="list-unstyled">
          <li><a href="#" class="text-decoration-none text-secondary">Trading Forex</a></li>
          <li><a href="#" class="text-decoration-none text-secondary">Signal Premium</a></li>
          <li><a href="#" class="text-decoration-none text-secondary">Konsultasi</a></li>
          <li><a href="#" class="text-decoration-none text-secondary">Demo Akun</a></li>
        </ul>
      </div>
      <div class="col-md-4 mb-4">
        <h6>Kontak</h6>
        <p class="text-secondary"><i class="bi bi-envelope"></i> support@forextrend.com</p>
        <p class="text-secondary"><i class="bi bi-telephone"></i> +62 21 1234 5678</p>
        <p class="text-secondary"><i class="bi bi-whatsapp"></i> +62 812 3456 7890</p>
      </div>
    </div>
    <hr class="border-secondary">
    <div class="text-center text-secondary">
      <small>© 2024 ForexTrend. All rights reserved. Trading forex memiliki risiko tinggi.</small>
    </div>
  </div>
</footer>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/aos/2.3.4/aos.js"></script>
<script>AOS.init({ duration: 1000, once: true });</script>
</body>
</html>