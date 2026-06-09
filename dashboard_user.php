<?php
session_start();
if (!isset($_SESSION['username'])) {
    header("Location: login");
    exit;
}
$username = $_SESSION['username'];
?>

<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Dashboard - DeltaForce Joki</title>
  <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700&display=swap" rel="stylesheet">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.2/css/all.min.css">
  <style>
    body {
      background-color: #070a12;
      color: #f8fafc;
      font-family: 'Poppins', sans-serif;
      overflow-x: hidden;
    }

    /* --- NAVIGATION BAR --- */
    .navbar {
      background-color: rgba(15, 23, 42, 0.8) !important;
      backdrop-filter: blur(12px);
      -webkit-backdrop-filter: blur(12px);
      border-bottom: 1px solid rgba(255, 255, 255, 0.05);
      padding: 15px 0;
    }
    .navbar-brand {
      font-weight: 700;
      color: #3b82f6 !important;
      letter-spacing: -0.5px;
    }
    .navbar-brand span { color: #ffffff; }
    .nav-link {
      color: #94a3b8 !important;
      font-weight: 500;
      transition: color 0.3s ease;
      font-size: 0.95rem;
    }
    .nav-link:hover, .nav-link.active {
      color: #3b82f6 !important;
    }
    .social-icons a {
      color: #94a3b8;
      margin-left: 15px;
      font-size: 1.1rem;
      transition: color 0.3s ease, transform 0.3s ease;
      display: inline-block;
    }
    .social-icons a:hover {
      transform: translateY(-2px);
    }
    .social-icons a[title="WhatsApp"]:hover { color: #25d366 !important; }
    .social-icons a[title="Discord"]:hover { color: #5865F2 !important; }
    .social-icons a[title="TikTok"]:hover { color: #fe2c55 !important; }

    /* --- HERO BANNER --- */
    .hero-section {
      position: relative;
      background: url('assets/banner.jpg') center/cover no-repeat;
      height: 550px;
      display: flex;
      align-items: center;
      justify-content: center;
      text-align: center;
    }
    .hero-overlay {
      position: absolute;
      inset: 0;
      background: linear-gradient(180deg, rgba(7, 10, 18, 0.4) 0%, #070a12 100%);
    }
    .hero-content {
      position: relative;
      z-index: 2;
      animation: fadeInUp 0.8s ease-out;
    }
    .hero-logo {
      width: 230px;
      height: auto;
      filter: drop-shadow(0 0 20px rgba(59, 130, 246, 0.6));
    }
    .hero-content h1 {
      font-weight: 700;
      font-size: 3rem;
      letter-spacing: -1px;
      margin-top: 15px;
      color: #ffffff;
    }
    .hero-content h1 span {
      background: linear-gradient(90deg, #3b82f6, #8b5cf6);
      -webkit-background-clip: text;
      -webkit-text-fill-color: transparent;
    }
    .hero-content p {
      font-size: 1.25rem;
      color: #94a3b8;
      max-width: 600px;
      margin: 10px auto 0;
    }

    /* --- SERVICES SECTION --- */
    .services {
      padding: 60px 0;
      position: relative;
    }
    .section-title {
      font-weight: 700;
      position: relative;
      margin-bottom: 50px;
      letter-spacing: -0.5px;
    }
    .section-title::after {
      content: '';
      position: absolute;
      bottom: -10px; left: 50%;
      transform: translateX(-50%);
      width: 50px; height: 3px;
      background-color: #3b82f6;
      border-radius: 2px;
    }
    .service-card {
      background-color: rgba(15, 23, 42, 0.4);
      border: 1px solid rgba(255, 255, 255, 0.05);
      border-radius: 20px;
      padding: 35px 24px;
      text-align: center;
      transition: all 0.4s cubic-bezier(0.16, 1, 0.3, 1);
      backdrop-filter: blur(10px);
      height: 100%;
      display: flex;
      flex-direction: column;
      justify-content: space-between;
    }
    .service-card:hover {
      transform: translateY(-8px);
      border-color: rgba(59, 130, 246, 0.3);
      box-shadow: 0 20px 40px rgba(0,0,0,0.5), 0 0 30px rgba(59, 130, 246, 0.15);
    }

    /* --- BUTTONS --- */
    .btn-custom {
      border: none;
      background: linear-gradient(90deg, #3b82f6, #6366f1);
      color: #fff;
      border-radius: 12px;
      padding: 12px 28px;
      font-weight: 600;
      transition: all 0.3s ease;
      box-shadow: 0 4px 15px rgba(59, 130, 246, 0.25);
    }
    .btn-custom:hover {
      transform: translateY(-1px);
      box-shadow: 0 6px 20px rgba(59, 130, 246, 0.4);
      color: #fff;
    }
    .btn-logout {
      border: 1px solid rgba(239, 68, 68, 0.4);
      background-color: rgba(239, 68, 68, 0.05);
      color: #ef4444;
      border-radius: 12px;
      padding: 12px 28px;
      font-weight: 600;
      transition: all 0.3s ease;
    }
    .btn-logout:hover {
      background-color: #ef4444;
      color: #fff;
      box-shadow: 0 4px 15px rgba(239, 68, 68, 0.3);
    }

    /* --- PRO BOOSTER SECTION --- */
    .boosters {
      padding: 80px 0;
      background-color: rgba(15, 23, 42, 0.1);
      border-top: 1px solid rgba(255, 255, 255, 0.03);
    }
    .booster-card {
      background-color: rgba(15, 23, 42, 0.4);
      border: 1px solid rgba(255, 255, 255, 0.05);
      border-radius: 20px;
      padding: 30px 20px;
      transition: all 0.4s cubic-bezier(0.16, 1, 0.3, 1);
      backdrop-filter: blur(10px);
      height: 100%;
    }
    .booster-card:hover {
      transform: translateY(-8px);
      border-color: rgba(59, 130, 246, 0.3);
      box-shadow: 0 20px 40px rgba(0,0,0,0.5), 0 0 25px rgba(59, 130, 246, 0.15);
    }
    .booster-header {
      display: flex;
      align-items: center;
      justify-content: center;
      gap: 15px;
      margin-bottom: 20px;
    }
    .booster-avatar-wrapper {
      position: relative;
      width: 90px;
      height: 90px;
      border-radius: 50%;
      overflow: hidden;
      border: 2px solid #3b82f6;
      box-shadow: 0 0 15px rgba(59, 130, 246, 0.3);
    }
    .booster-avatar {
      width: 100%;
      height: 100%;
      object-fit: cover;
      transition: transform 0.4s ease;
    }
    .booster-card:hover .booster-avatar {
      transform: scale(1.1);
    }
    .team-badge {
      font-size: 0.7rem;
      background-color: rgba(59, 130, 246, 0.15);
      color: #60a5fa;
      padding: 6px 12px;
      border-radius: 12px;
      font-weight: 600;
      text-transform: uppercase;
      letter-spacing: 0.5px;
      border: 1px solid rgba(59, 130, 246, 0.2);
    }

    /* --- ABOUT & CONTACT SECTION --- */
    .info-section {
      padding: 80px 0;
      background-color: rgba(15, 23, 42, 0.3);
      border-top: 1px solid rgba(255, 255, 255, 0.03);
    }
    .about-box, .contact-box {
      background-color: rgba(15, 23, 42, 0.4);
      border: 1px solid rgba(255, 255, 255, 0.03);
      border-radius: 20px;
      padding: 40px;
      height: 100%;
    }
    .contact-item {
      display: flex;
      align-items: center;
      margin-bottom: 15px;
    }
    .contact-item i {
      font-size: 1.2rem;
      color: #3b82f6;
      margin-right: 15px;
      width: 25px;
    }

    .text-light-custom {
      color: #cbd5e1;
    }
    .text-muted-custom {
      color: #64748b;
    }

    /* --- ANIMATION --- */
    @keyframes fadeInUp {
      from { opacity: 0; transform: translateY(30px); }
      to { opacity: 1; transform: translateY(0); }
    }
    
    footer {
      text-align: center;
      padding: 25px 0;
      color: #64748b;
      font-size: 0.85rem;
      border-top: 1px solid rgba(255, 255, 255, 0.03);
    }
      /* --- COMMUNITY BANNER BUTTONS --- */
    .btn-discord {
      background-color: #5865F2;
      color: #ffffff;
      border: none;
      border-radius: 12px;
      font-weight: 600;
      transition: all 0.3s ease;
      box-shadow: 0 4px 15px rgba(88, 101, 242, 0.3);
    }
    .btn-discord:hover {
      background-color: #4752C4;
      color: #ffffff;
      transform: translateY(-2px);
      box-shadow: 0 6px 20px rgba(88, 101, 242, 0.5);
    }
    .btn-tiktok {
      background-color: #fe2c55;
      color: #ffffff;
      border: none;
      border-radius: 12px;
      font-weight: 600;
      transition: all 0.3s ease;
      box-shadow: 0 4px 15px rgba(254, 44, 85, 0.3);
    }
    .btn-tiktok:hover {
      background-color: #e22246;
      color: #ffffff;
      transform: translateY(-2px);
      box-shadow: 0 6px 20px rgba(254, 44, 85, 0.5);
    }
      /* --- SECURITY WARRANTY CARDS --- */
    .warranty-card {
      background: linear-gradient(145deg, rgba(30, 41, 59, 0.4) 0%, rgba(15, 23, 42, 0.6) 100%);
      border: 1px solid rgba(59, 130, 246, 0.1);
      border-radius: 20px;
      padding: 30px 25px;
      text-align: center;
      height: 100%;
      backdrop-filter: blur(10px);
      transition: all 0.4s cubic-bezier(0.16, 1, 0.3, 1);
    }
    .warranty-card:hover {
      transform: translateY(-5px);
      border-color: rgba(59, 130, 246, 0.4);
      box-shadow: 0 15px 30px rgba(0, 0, 0, 0.4), 0 0 20px rgba(59, 130, 246, 0.1);
    }
    .warranty-icon-box {
      width: 60px;
      height: 60px;
      background-color: rgba(59, 130, 246, 0.1);
      border-radius: 15px;
      display: flex;
      align-items: center;
      justify-content: center;
      margin: 0 auto;
      border: 1px solid rgba(59, 130, 246, 0.2);
    }
    .warranty-icon-box i {
      font-size: 1.5rem;
      color: #3b82f6;
    }
    .warranty-card h5 {
      font-size: 1.05rem;
      letter-spacing: -0.3px;
    }
    .warranty-card p {
      line-height: 1.6;
    }
  </style>
</head>
<body>

  <!-- Navigation Bar -->
  <nav class="navbar navbar-expand-lg navbar-dark sticky-top">
    <div class="container">
      <a class="navbar-brand" href="#">GEMINK<span>STORE</span></a>
      <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
        <span class="navbar-toggler-icon"></span>
      </button>
      <div class="collapse navbar-collapse" id="navbarNav">
        <ul class="navbar-nav me-auto mb-2 mb-lg-0 ms-lg-4">
          <li class="nav-item"><a class="nav-link active" href="#">Dashboard</a></li>
          <li class="nav-item"><a class="nav-link" href="#layanan">Layanan</a></li>
          <li class="nav-item"><a class="nav-link" href="#boosters">Pro Boosters</a></li>
          <li class="nav-item"><a class="nav-link" href="#tentang">Tentang Kami</a></li>
          <li class="nav-item"><a class="nav-link" href="#kontak">Hubungi Kami</a></li>
        </ul>
        <div class="social-icons d-flex align-items-center">
          <a href="https://wa.me/6283824931726" target="_blank" title="WhatsApp"><i class="fab fa-whatsapp"></i></a>
          <a href="https://discord.com/invite/pfc4SX5UY" target="_blank" title="Discord"><i class="fab fa-discord"></i></a>
          <a href="https://www.tiktok.com/@eastgemink?is_from_webapp=1&sender_device=pc" target="_blank" title="TikTok"><i class="fab fa-tiktok"></i></a>
        </div>
      </div>
    </div>
  </nav>

  <!-- Hero Banner -->
  <section class="hero-section">
    <div class="hero-overlay"></div>
    <div class="hero-content">
      <img src="assets/logo2.png" alt="DeltaForce Logo" class="hero-logo mb-2">
      <h1>SELAMAT DATANG, <span><?= htmlspecialchars($username); ?></span> 👋</h1>
      <p>Upgrade tier kompetitif kamu bersama jajaran profesional terbaik dengan sistem keamanan akun yang terjamin.</p>
    </div>
  </section>

  <!-- Services Section -->
  <section class="services" id="layanan">
    <div class="container">
      <h3 class="text-center section-title">PILIH LAYANAN</h3>
      <div class="row g-4 justify-content-center">
        <div class="col-md-4">
          <div class="service-card">
            <div class="mb-4">
              <h4 class="fw-bold text-white mb-3">Pesan</h4>
              <p class="text-light-custom small mb-0">Mulai tingkatkan peringkat atau rank divisi game kamu secara instan sekarang.</p>
            </div>
            <a href="pesan" class="btn btn-custom w-100">Mulai Pesan</a>
          </div>
        </div>

        <div class="col-md-4">
          <div class="service-card">
            <div class="mb-4">
              <h4 class="fw-bold text-white mb-3">Status Pesanan</h4>
              <p class="text-light-custom small mb-0">Pantau status pengerjaan pesanan aktif kamu secara real-time kapan saja.</p>
            </div>
            <a href="status_pesanan" class="btn btn-custom w-100">Lihat Status</a>
          </div>
        </div>

        <div class="col-md-4">
          <div class="service-card">
            <div class="mb-4">
              <h4 class="fw-bold text-white mb-3">Keluar Sesi</h4>
              <p class="text-light-custom small mb-0">Akhiri sesi login kamu saat ini dengan aman dari perangkat ini.</p>
            </div>
            <a href="logout" class="btn btn-logout w-100">Logout</a>
          </div>
        </div>
      </div>
    </div>
  </section>

  <!-- Pro Boosters Section -->
    <!-- --- SECURITY WARRANTY SECTION (SECTION NO 3) --- -->
  <section class="security-warranty py-5" style="background-color: rgba(15, 23, 42, 0.2);">
    <div class="container">
      <h3 class="text-center section-title">JAMINAN KEAMANAN</h3>
      <p class="text-center text-light-custom small mb-5" style="margin-top: -35px;">Prioritas utama kami adalah menjaga privasi dan keamanan penuh pada akun Anda.</p>
      
      <div class="row g-4 justify-content-center">
        <!-- Garansi 1 -->
        <div class="col-md-4">
          <div class="warranty-card">
            <div class="warranty-icon-box mb-3">
              <i class="fa-solid fa-user-shield"></i>
            </div>
            <h5 class="fw-bold text-white mb-2">100% Murni Skill & Anti-Cheat</h5>
            <p class="text-light-custom small mb-0">
              Seluruh pro booster kami bermain bersih tanpa menggunakan program pihak ketiga, cheat, maupun exploit makro. Akun Anda sepenuhnya aman dari risiko banned sistem.
            </p>
          </div>
        </div>

        <!-- Garansi 2 -->
        <div class="col-md-4">
          <div class="warranty-card">
            <div class="warranty-icon-box mb-3">
              <i class="fa-solid fa-key"></i>
            </div>
            <h5 class="fw-bold text-white mb-2">Perlindungan Enkripsi Sandi</h5>
            <p class="text-light-custom small mb-0">
              Data login dan password Anda di-hash dengan enkripsi ketat pada database kami. Kami menjamin kerahasiaan data privasi dan tidak akan menyebarluaskannya ke pihak luar.
            </p>
          </div>
        </div>

        <!-- Garansi 3 -->
        <div class="col-md-4">
          <div class="warranty-card">
            <div class="warranty-icon-box mb-3">
              <i class="fa-solid fa-hand-holding-dollar"></i>
            </div>
            <h5 class="fw-bold text-white mb-2">Garansi Penuh Uang Kembali</h5>
            <p class="text-light-custom small mb-0">
              Kami memberikan jaminan kompensasi atau garansi pengembalian dana 100% jika terjadi kelalaian atau kendala teknis dari tim kami selama proses pengerjaan joki berjalan.
            </p>
          </div>
        </div>
      </div>
    </div>
  </section>
  <section class="boosters" id="boosters">
    <div class="container">
      <h3 class="text-center section-title">PRO BOOSTERS</h3>
      <p class="text-center text-light-custom small mb-5" style="margin-top: -35px;">Akun kamu akan ditangani langsung oleh jajaran pemain profesional berpengalaman.</p>
      
      <div class="row g-4">
        <!-- Booster 1 -->
        <div class="col-sm-6 col-lg-3">
          <div class="booster-card text-center">
            <div class="booster-header">
              <div class="booster-avatar-wrapper">
                <img src="assets/booster1.jpg" alt="Pro Player" class="booster-avatar">
              </div>
            </div>
            <div class="mb-2">
              <span class="team-badge">NAVI ESPORTS</span>
            </div>
            <h5 class="fw-bold text-white mb-1">Ggie</h5>
            <p class="text-muted-custom small mb-0"><i class="fab fa-tiktok me-1"></i> @giepssss</p>
          </div>
        </div>

        <!-- Booster 2 -->
        <div class="col-sm-6 col-lg-3">
          <div class="booster-card text-center">
            <div class="booster-header">
              <div class="booster-avatar-wrapper">
                <img src="assets/booster2.jpg" alt="Pro Player" class="booster-avatar">
              </div>
            </div>
            <div class="mb-2">
              <span class="team-badge">NAVI ESPORTS</span>
            </div>
            <h5 class="fw-bold text-white mb-1">N4yr</h5>
            <p class="text-muted-custom small mb-0"><i class="fab fa-tiktok me-1"></i> @ryanalhasani</p>
          </div>
        </div>

        <!-- Booster 3 -->
        <div class="col-sm-6 col-lg-3">
          <div class="booster-card text-center">
            <div class="booster-header">
              <div class="booster-avatar-wrapper">
                <img src="assets/booster3.jpg" alt="Pro Player" class="booster-avatar">
              </div>
            </div>
            <div class="mb-2">
              <span class="team-badge">EX-EVOS ESPORTS</span>
            </div>
            <h5 class="fw-bold text-white mb-1">Aphrodi</h5>
            <p class="text-muted-custom small mb-0"><i class="fab fa-tiktok me-1"></i> @aphrodii</p>
          </div>
        </div>

        <!-- Booster 4 -->
        <div class="col-sm-6 col-lg-3">
          <div class="booster-card text-center">
            <div class="booster-header">
              <div class="booster-avatar-wrapper">
                <img src="assets/booster4.jpg" alt="Pro Player" class="booster-avatar">
              </div>
            </div>
            <div class="mb-2">
              <span class="team-badge">EVOS ESPORTS</span>
            </div>
            <h5 class="fw-bold text-white mb-1">Evanesia</h5>
            <p class="text-muted-custom small mb-0"><i class="fab fa-tiktok me-1"></i> -</p>
          </div>
        </div>
      </div>
    </div>
  </section>

  <section class="community-banner py-5" style="background: linear-gradient(135deg, rgba(88, 101, 242, 0.1) 0%, rgba(254, 44, 85, 0.1) 100%); border-top: 1px solid rgba(255, 255, 255, 0.03); border-bottom: 1px solid rgba(255, 255, 255, 0.03);">
    <div class="container text-center py-4">
      <h3 class="fw-bold text-white mb-3">MASIH RAGU DENGAN LAYANAN KAMI?</h3>
      <p class="text-light-custom mx-auto mb-4" style="max-width: 650px; font-size: 0.95rem;">
        Yuk, gabung ke Discord komunitas resmi kami! Kamu bisa berinteraksi langsung dengan ratusan pelanggan aktif, mabar bareng tim pro player, dan melihat ratusan testimoni sukses setiap harinya.
      </p>
      <div class="d-flex flex-wrap justify-content-center gap-3">
        <a href="https://discord.com/invite/pfc4SX5UY" target="_blank" class="btn btn-discord px-4 py-2fw-bold">
          <i class="fab fa-discord me-2"></i> Join Discord Komunitas
        </a>
        <a href="https://www.tiktok.com/@eastgemink?is_from_webapp=1&sender_device=pc" target="_blank" class="btn btn-tiktok px-4 py-2 fw-bold">
          <i class="fab fa-tiktok me-2"></i> Cek TikTok
        </a>
      </div>
    </div>
  </section>
  <section class="info-section">
    <div class="container">
      <div class="row g-4">
        <div class="col-lg-7" id="tentang">
          <div class="about-box">
            <h4 class="fw-bold text-white mb-3"><i class="fa-solid fa-shield-halved text-primary me-2"></i> Tentang Kami</h4>
            <p class="text-light-custom small" style="line-height: 1.8;">
              Gemink Store adalah platform penyedia layanan optimasi peringkat (rank boosting) terpercaya untuk game Delta Force. Kami berkomitmen memberikan layanan yang cepat, profesional, dan mengutamakan kerahasiaan data privasi serta keamanan akun pelanggan kami dengan penanganan langsung oleh talenta pemain profesional pilihan.
            </p>
          </div>
        </div>
        <div class="col-lg-5" id="kontak">
          <div class="contact-box">
            <h4 class="fw-bold text-white mb-3"><i class="fa-solid fa-headset text-primary me-2"></i> Layanan Bantuan</h4>
            <div class="contact-item">
              <i class="fab fa-whatsapp"></i>
              <div>
                <div class="small text-white fw-bold">WhatsApp Support</div>
                <div class="text-light-custom">+62 838-2493-1726</div>
              </div>
            </div>
            <div class="contact-item">
              <i class="far fa-envelope"></i>
              <div>
                <div class="small text-white fw-bold">Email</div>
                <div class="text-light-custom">geminkstoreid@gmail.com</div>
              </div>
            </div>
          </div>
        </div>
      </div>
    </div>
  </section>

  <footer>
    © <?= date('Y'); ?> DeltaForce Boost — All Rights Reserved.
  </footer>

  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>