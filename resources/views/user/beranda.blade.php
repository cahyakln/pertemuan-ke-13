<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>ForexTrend - Platform Trading Forex #1 di Indonesia</title>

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
      overflow-x: hidden;
    }

    /* Navbar */
    .navbar {
      background: rgba(10, 10, 15, 0.95);
      backdrop-filter: blur(10px);
      border-bottom: 1px solid rgba(108, 92, 231, 0.2);
      padding: 1rem 0;
      transition: all 0.3s;
    }

    .navbar.scrolled {
      padding: 0.5rem 0;
    }

    .navbar-brand {
      font-size: 1.8rem;
      font-weight: 800;
      background: linear-gradient(135deg, #ffffff, #6c5ce7);
      -webkit-background-clip: text;
      background-clip: text;
      color: transparent;
    }

    .nav-link {
      color: #e0e0e0 !important;
      font-weight: 500;
      margin: 0 0.5rem;
      transition: 0.3s;
      position: relative;
    }

    .nav-link:hover {
      color: #6c5ce7 !important;
    }

    .nav-link::after {
      content: '';
      position: absolute;
      bottom: -5px;
      left: 50%;
      transform: translateX(-50%);
      width: 0;
      height: 2px;
      background: #6c5ce7;
      transition: 0.3s;
    }

    .nav-link:hover::after {
      width: 80%;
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
      color: white;
    }

    /* Hero Section */
    .hero-section {
      padding: 120px 0 80px;
      position: relative;
    }

    .hero-title {
      font-size: 3.5rem;
      font-weight: 800;
      line-height: 1.2;
      margin-bottom: 1.5rem;
    }

    .gradient-text {
      background: linear-gradient(135deg, #6c5ce7, #a363d9, #e84393);
      -webkit-background-clip: text;
      background-clip: text;
      color: transparent;
    }

    .btn-main {
      background: linear-gradient(135deg, #6c5ce7, #a363d9);
      border-radius: 50px;
      padding: 12px 35px;
      font-weight: 600;
      transition: 0.3s;
      color: white;
      text-decoration: none;
      display: inline-block;
    }

    .btn-main:hover {
      transform: translateY(-3px);
      box-shadow: 0 10px 30px rgba(108, 92, 231, 0.4);
      color: white;
    }

    /* Hero Stats */
    .hero-stats {
      background: rgba(255, 255, 255, 0.05);
      backdrop-filter: blur(10px);
      border-radius: 20px;
      padding: 20px;
      margin-top: 40px;
    }

    .stat-number {
      font-size: 2rem;
      font-weight: 800;
      color: #6c5ce7;
    }

    /* Feature Cards */
    .feature-card {
      background: linear-gradient(135deg, rgba(255, 255, 255, 0.05), rgba(255, 255, 255, 0.02));
      backdrop-filter: blur(10px);
      border: 1px solid rgba(108, 92, 231, 0.2);
      border-radius: 20px;
      padding: 30px;
      transition: 0.4s;
      height: 100%;
    }

    .feature-card:hover {
      transform: translateY(-10px);
      border-color: #6c5ce7;
      box-shadow: 0 20px 40px rgba(108, 92, 231, 0.2);
    }

    .feature-icon {
      font-size: 3rem;
      margin-bottom: 20px;
      display: inline-block;
    }

    /* Market Ticker */
    .market-ticker {
      background: rgba(0, 0, 0, 0.5);
      padding: 15px 0;
      border-top: 1px solid rgba(108, 92, 231, 0.2);
      border-bottom: 1px solid rgba(108, 92, 231, 0.2);
      overflow: hidden;
      margin-top: 70px;
    }

    .ticker-wrap {
      width: 100%;
      overflow: hidden;
      white-space: nowrap;
      animation: ticker 20s linear infinite;
    }

    @keyframes ticker {
      0% { transform: translateX(0); }
      100% { transform: translateX(-50%); }
    }

    .ticker-item {
      display: inline-block;
      padding: 0 30px;
      font-size: 0.9rem;
    }

    .ticker-symbol {
      font-weight: 700;
      color: #6c5ce7;
    }

    .ticker-up {
      color: #00d26a;
    }

    .ticker-down {
      color: #ff4757;
    }

    /* Chart Preview */
    .chart-preview {
      background: rgba(0, 0, 0, 0.3);
      border-radius: 20px;
      padding: 20px;
      border: 1px solid rgba(108, 92, 231, 0.3);
    }

    /* CTA Section */
    .cta-section {
      background: linear-gradient(135deg, #6c5ce7, #a363d9);
      border-radius: 30px;
      padding: 60px;
      margin: 50px 0;
    }

    /* Footer */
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
      transform: translateY(-3px);
    }
  </style>
</head>
<body>

<!-- NAVBAR dengan semua menu -->
<nav class="navbar fixed-top" id="navbar">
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

<!-- Market Ticker -->
<div class="market-ticker">
  <div class="ticker-wrap">
    <div class="ticker-item"><span class="ticker-symbol">EUR/USD</span> <span class="ticker-up">▲ 1.0892</span> (+0.23%)</div>
    <div class="ticker-item"><span class="ticker-symbol">GBP/JPY</span> <span class="ticker-up">▲ 186.45</span> (+0.15%)</div>
    <div class="ticker-item"><span class="ticker-symbol">XAU/USD</span> <span class="ticker-up">▲ 2,345.67</span> (+0.45%)</div>
    <div class="ticker-item"><span class="ticker-symbol">USD/IDR</span> <span class="ticker-down">▼ 15,650</span> (-0.08%)</div>
    <div class="ticker-item"><span class="ticker-symbol">BTC/USD</span> <span class="ticker-up">▲ 65,432</span> (+2.34%)</div>
    <div class="ticker-item"><span class="ticker-symbol">ETH/USD</span> <span class="ticker-up">▲ 3,456</span> (+1.23%)</div>
    <!-- Duplicate for seamless loop -->
    <div class="ticker-item"><span class="ticker-symbol">EUR/USD</span> <span class="ticker-up">▲ 1.0892</span> (+0.23%)</div>
    <div class="ticker-item"><span class="ticker-symbol">GBP/JPY</span> <span class="ticker-up">▲ 186.45</span> (+0.15%)</div>
    <div class="ticker-item"><span class="ticker-symbol">XAU/USD</span> <span class="ticker-up">▲ 2,345.67</span> (+0.45%)</div>
    <div class="ticker-item"><span class="ticker-symbol">USD/IDR</span> <span class="ticker-down">▼ 15,650</span> (-0.08%)</div>
    <div class="ticker-item"><span class="ticker-symbol">BTC/USD</span> <span class="ticker-up">▲ 65,432</span> (+2.34%)</div>
    <div class="ticker-item"><span class="ticker-symbol">ETH/USD</span> <span class="ticker-up">▲ 3,456</span> (+1.23%)</div>
  </div>
</div>

<!-- Hero Section -->
<section class="hero-section">
  <div class="container">
    <div class="row align-items-center">
      <div class="col-lg-6" data-aos="fade-right">
        <h1 class="hero-title">
          Pantau & Trading <br>
          <span class="gradient-text">Forex Real-Time</span>
        </h1>
        <p class="lead mb-4">Analisa profesional, signal akurat, dan data trading instan dalam satu platform. Bergabung dengan 500,000+ trader di Indonesia.</p>
        <div class="d-flex gap-3 flex-wrap">
          <a href="/fitur" class="btn-main">Mulai Trading →</a>
          <a href="/demo" class="btn btn-outline-custom">Demo Gratis</a>
        </div>

        <div class="hero-stats">
          <div class="row text-center">
            <div class="col-4">
              <div class="stat-number">500K+</div>
              <small>Trader Aktif</small>
            </div>
            <div class="col-4">
              <div class="stat-number">Rp 50M+</div>
              <small>Volume Trading</small>
            </div>
            <div class="col-4">
              <div class="stat-number">99.8%</div>
              <small>Uptime</small>
            </div>
          </div>
        </div>
      </div>

      <div class="col-lg-6" data-aos="fade-left">
        <div class="chart-preview">
          <img src="https://via.placeholder.com/600x400/1a1a26/6c5ce7?text=Live+Chart+Preview" alt="Chart Preview" class="img-fluid rounded">
        </div>
      </div>
    </div>
  </div>
</section>

<!-- Features Section -->
<section class="container py-5">
  <div class="text-center mb-5" data-aos="fade-up">
    <h2 class="display-5 fw-bold">Fitur <span class="gradient-text">Unggulan</span></h2>
    <p class="lead">Nikmati tools profesional untuk meningkatkan profit trading Anda</p>
  </div>

  <div class="row g-4">
    <div class="col-md-4" data-aos="fade-up" data-aos-delay="100">
      <div class="feature-card text-center">
        <div class="feature-icon">📈</div>
        <h4>Live Chart Pro</h4>
        <p>Chart interaktif real-time dengan 50+ indikator teknikal dan drawing tools lengkap</p>
      </div>
    </div>

    <div class="col-md-4" data-aos="fade-up" data-aos-delay="200">
      <div class="feature-card text-center">
        <div class="feature-icon">💡</div>
        <h4>AI Signal</h4>
        <p>Signal trading akurat dengan akurasi 85%+ berdasarkan analisa AI dan market depth</p>
      </div>
    </div>

    <div class="col-md-4" data-aos="fade-up" data-aos-delay="300">
      <div class="feature-card text-center">
        <div class="feature-icon">🌍</div>
        <h4>Economic Calendar</h4>
        <p>Update berita dan data ekonomi global real-time dari Reuters & Bloomberg</p>
      </div>
    </div>

    <div class="col-md-4" data-aos="fade-up" data-aos-delay="400">
      <div class="feature-card text-center">
        <div class="feature-icon">🔒</div>
        <h4>Keamanan Terjamin</h4>
        <p>SSL Enkripsi 256-bit & regulasi BAPPEBTI untuk keamanan dana Anda</p>
      </div>
    </div>

    <div class="col-md-4" data-aos="fade-up" data-aos-delay="500">
      <div class="feature-card text-center">
        <div class="feature-icon">⚡</div>
        <h4>Eksekusi Cepat</h4>
        <p>Latency < 10ms dengan server-tier 1 di London & New York</p>
      </div>
    </div>

    <div class="col-md-4" data-aos="fade-up" data-aos-delay="600">
      <div class="feature-card text-center">
        <div class="feature-icon">📱</div>
        <h4>Mobile Trading</h4>
        <p>Aplikasi iOS & Android dengan full features tanpa batasan</p>
      </div>
    </div>
  </div>
</section>

<!-- CTA Section -->
<div class="container" data-aos="zoom-in">
  <div class="cta-section text-center">
    <h2 class="display-6 fw-bold mb-3">Siap Memulai Trading?</h2>
    <p class="mb-4">Daftar sekarang dan dapatkan bonus deposit 20% + 1 minggu premium signal gratis!</p>
    <a href="/daftar" class="btn-main btn-lg">Buka Akun Gratis →</a>
  </div>
</div>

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
<script>
  AOS.init({ duration: 1000, once: true });

  window.addEventListener('scroll', function() {
    const navbar = document.getElementById('navbar');
    if (window.scrollY > 50) {
      navbar.classList.add('scrolled');
    } else {
      navbar.classList.remove('scrolled');
    }
  });
</script>
</body>
</html>