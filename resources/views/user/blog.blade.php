<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Blog ForexTrend - Artikel & Edukasi Trading</title>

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

    .blog-header {
      padding: 120px 0 60px;
      text-align: center;
    }

    .blog-card {
      background: linear-gradient(135deg, rgba(255, 255, 255, 0.05), rgba(255, 255, 255, 0.02));
      border: 1px solid rgba(108, 92, 231, 0.2);
      border-radius: 20px;
      overflow: hidden;
      transition: 0.3s;
      height: 100%;
    }

    .blog-card:hover {
      transform: translateY(-5px);
      border-color: #6c5ce7;
    }

    .blog-image {
      height: 200px;
      background: linear-gradient(135deg, #6c5ce7, #a363d9);
      display: flex;
      align-items: center;
      justify-content: center;
      font-size: 3rem;
    }

    .blog-content {
      padding: 20px;
    }

    .blog-category {
      display: inline-block;
      padding: 4px 12px;
      background: rgba(108, 92, 231, 0.2);
      border-radius: 50px;
      font-size: 0.7rem;
      margin-bottom: 15px;
    }

    .blog-title {
      font-size: 1.3rem;
      font-weight: 700;
      margin-bottom: 10px;
    }

    .blog-meta {
      font-size: 0.8rem;
      color: #6c5ce7;
      margin-bottom: 15px;
    }

    .sidebar-card {
      background: rgba(255, 255, 255, 0.03);
      border-radius: 15px;
      padding: 20px;
      margin-bottom: 30px;
    }

    .search-box {
      background: rgba(255, 255, 255, 0.05);
      border: 1px solid rgba(108, 92, 231, 0.2);
      border-radius: 50px;
      padding: 10px 20px;
      width: 100%;
      color: white;
    }

    .category-list {
      list-style: none;
      padding: 0;
    }

    .category-list li {
      padding: 10px 0;
      border-bottom: 1px solid rgba(255, 255, 255, 0.05);
    }

    .category-list a {
      color: #e0e0e0;
      text-decoration: none;
      transition: 0.3s;
    }

    .category-list a:hover {
      color: #6c5ce7;
    }

    .pagination .page-link {
      background: rgba(255, 255, 255, 0.05);
      border: 1px solid rgba(108, 92, 231, 0.2);
      color: white;
    }

    .pagination .page-link:hover {
      background: #6c5ce7;
      border-color: #6c5ce7;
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

<section class="blog-header">
  <div class="container">
    <h1 class="display-4 fw-bold" data-aos="fade-up">Blog & <span class="gradient-text">Edukasi</span></h1>
    <p class="lead" data-aos="fade-up" data-aos-delay="100">Artikel, tutorial, dan analisa pasar dari para ahli</p>
  </div>
</section>

<section class="container py-4">
  <div class="row">
    <!-- Main Content -->
    <div class="col-lg-8">
      <div class="row g-4">
        <!-- Featured Post -->
        <div class="col-12" data-aos="fade-up">
          <div class="blog-card">
            <div class="blog-image">📊</div>
            <div class="blog-content">
              <span class="blog-category">Analisa Pasar</span>
              <h3 class="blog-title">Prediksi EUR/USD: Akankah Tembus 1.1000 di Q1 2024?</h3>
              <div class="blog-meta"><i class="bi bi-clock"></i> 15 Januari 2024 • <i class="bi bi-eye"></i> 2,345 views</div>
              <p class="text-secondary">Analisa teknikal dan fundamental untuk pasangan mata uang utama. ECB vs Fed, siapa yang lebih hawkish?</p>
              <a href="#" class="text-decoration-none" style="color: #6c5ce7;">Baca Selengkapnya →</a>
            </div>
          </div>
        </div>

        <!-- Regular Posts -->
        <div class="col-md-6" data-aos="fade-up" data-aos-delay="100">
          <div class="blog-card">
            <div class="blog-image">⚡</div>
            <div class="blog-content">
              <span class="blog-category">Strategi</span>
              <h4 class="blog-title">Strategi Scalping untuk Pemula: Profit Cepat dengan Risiko Terkelola</h4>
              <div class="blog-meta"><i class="bi bi-clock"></i> 12 Januari 2024</div>
              <a href="#" class="text-decoration-none" style="color: #6c5ce7;">Baca →</a>
            </div>
          </div>
        </div>

        <div class="col-md-6" data-aos="fade-up" data-aos-delay="200">
          <div class="blog-card">
            <div class="blog-image">📰</div>
            <div class="blog-content">
              <span class="blog-category">Fundamental</span>
              <h4 class="blog-title">Dampak Data NFP terhadap Volatilitas Forex</h4>
              <div class="blog-meta"><i class="bi bi-clock"></i> 10 Januari 2024</div>
              <a href="#" class="text-decoration-none" style="color: #6c5ce7;">Baca →</a>
            </div>
          </div>
        </div>

        <div class="col-md-6" data-aos="fade-up" data-aos-delay="300">
          <div class="blog-card">
            <div class="blog-image">💰</div>
            <div class="blog-content">
              <span class="blog-category">Psikologi</span>
              <h4 class="blog-title">Mengelola Emosi Trading: Kunci Konsistensi Profit</h4>
              <div class="blog-meta"><i class="bi bi-clock"></i> 8 Januari 2024</div>
              <a href="#" class="text-decoration-none" style="color: #6c5ce7;">Baca →</a>
            </div>
          </div>
        </div>

        <div class="col-md-6" data-aos="fade-up" data-aos-delay="400">
          <div class="blog-card">
            <div class="blog-image">📈</div>
            <div class="blog-content">
              <span class="blog-category">Teknikal</span>
              <h4 class="blog-title">Mengenal Pola Candlestick: Doji, Hammer, dan Engulfing</h4>
              <div class="blog-meta"><i class="bi bi-clock"></i> 5 Januari 2024</div>
              <a href="#" class="text-decoration-none" style="color: #6c5ce7;">Baca →</a>
            </div>
          </div>
        </div>
      </div>

      <!-- Pagination -->
      <div class="d-flex justify-content-center mt-5">
        <nav>
          <ul class="pagination">
            <li class="page-item disabled"><a class="page-link" href="#">Previous</a></li>
            <li class="page-item active"><a class="page-link" href="#" style="background: #6c5ce7; border-color: #6c5ce7;">1</a></li>
            <li class="page-item"><a class="page-link" href="#">2</a></li>
            <li class="page-item"><a class="page-link" href="#">3</a></li>
            <li class="page-item"><a class="page-link" href="#">Next</a></li>
          </ul>
        </nav>
      </div>
    </div>

    <!-- Sidebar -->
    <div class="col-lg-4">
      <div class="sidebar-card" data-aos="fade-left">
        <h5><i class="bi bi-search"></i> Cari Artikel</h5>
        <input type="text" class="search-box" placeholder="Cari judul atau topik...">
      </div>

      <div class="sidebar-card" data-aos="fade-left" data-aos-delay="100">
        <h5>Kategori</h5>
        <ul class="category-list">
          <li><a href="#">Analisa Pasar (24)</a></li>
          <li><a href="#">Strategi Trading (18)</a></li>
          <li><a href="#">Psikologi Trading (12)</a></li>
          <li><a href="#">Berita Ekonomi (30)</a></li>
          <li><a href="#">Tutorial Platform (8)</a></li>
        </ul>
      </div>

      <div class="sidebar-card" data-aos="fade-left" data-aos-delay="200">
        <h5>Populer Minggu Ini</h5>
        <div class="mb-3">
          <small class="text-secondary">1. Analisa Teknikal GBP/JPY</small>
          <div class="progress" style="height: 4px;">
            <div class="progress-bar bg-success" style="width: 95%"></div>
          </div>
        </div>
        <div class="mb-3">
          <small class="text-secondary">2. 5 Kesalahan Trader Pemula</small>
          <div class="progress" style="height: 4px;">
            <div class="progress-bar bg-info" style="width: 87%"></div>
          </div>
        </div>
        <div class="mb-3">
          <small class="text-secondary">3. Memahami Support & Resistance</small>
          <div class="progress" style="height: 4px;">
            <div class="progress-bar bg-warning" style="width: 82%"></div>
          </div>
        </div>
      </div>

      <div class="sidebar-card" data-aos="fade-left" data-aos-delay="300">
        <h5>Newsletter</h5>
        <p class="text-secondary">Dapatkan update artikel terbaru via email</p>
        <div class="input-group">
          <input type="email" class="form-control bg-transparent text-white" placeholder="Email Anda" style="border: 1px solid #6c5ce7;">
          <button class="btn btn-primary-custom">Subscribe</button>
        </div>
      </div>
    </div>
  </div>
</section>

<!-- Footer -->
<footer class="footer">
  <div class="container">
    <div class="row">
      <div class="col-md-4 mb-4">
        <h4 class="mb-3">Forex<span class="gradient-text">Trend</span></h4>
        <p class="text-secondary">Platform trading forex terpercaya di Indonesia.</p>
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
          <li><a href="#" class="text-decoration-none text-secondary">Demo Akun</a></li>
        </ul>
      </div>
      <div class="col-md-4 mb-4">
        <h6>Kontak</h6>
        <p class="text-secondary"><i class="bi bi-envelope"></i> support@forextrend.com</p>
        <p class="text-secondary"><i class="bi bi-telephone"></i> +62 21 1234 5678</p>
      </div>
    </div>
    <hr class="border-secondary">
    <div class="text-center text-secondary">
      <small>© 2024 ForexTrend. All rights reserved.</small>
    </div>
  </div>
</footer>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/aos/2.3.4/aos.js"></script>
<script>AOS.init({ duration: 1000, once: true });</script>
</body>
</html>