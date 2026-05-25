<?php
include 'koneksi.php';

requireLogin();

$username = $_SESSION['username'];
?>

<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Dashboard - DeltaForce Joki</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
  <style>
    body {
      background-color: #0a0a0a;
      color: #fff;
      font-family: 'Poppins', sans-serif;
      overflow-x: hidden;
    }
    .hero-section {
      position: relative;
      background: url('assets/banner.jpg') center/cover no-repeat;
      height: 600px;
      display: flex;
      align-items: center;
      justify-content: center;
      text-align: center;
    }
    .hero-overlay {
      position: absolute;
      inset: 0;
      background: rgba(0, 0, 0, 0.55);
    }
    .hero-content {
      position: relative;
      z-index: 2;
    }
    .hero-content h1 {
      font-weight: 700;
      font-size: 2.8rem;
    }
    .hero-content p {
      font-size: 1.2rem;
      color: #cfd3d7;
    }
    /* Card service section */
    .services {
      background-color: #111;
      padding: 60px 0;
    }
    .service-card {
      background-color: #1b1b1b;
      border-radius: 15px;
      padding: 25px;
      text-align: center;
      transition: all 0.3s ease;
      box-shadow: 0 4px 10px rgba(0,0,0,0.4);
    }
    .service-card:hover {
      transform: translateY(-8px);
      box-shadow: 0 8px 20px rgba(0,0,0,0.6);
    }
    .service-card img {
      width: 100%;
      border-radius: 10px;
      margin-bottom: 15px;
    }
    .btn-custom {
      border: none;
      background: linear-gradient(90deg, #007bff, #6610f2);
      color: #fff;
      border-radius: 30px;
      padding: 10px 20px;
      font-weight: 500;
      text-transform: uppercase;
      transition: 0.3s;
    }
    .btn-custom:hover {
      opacity: 0.85;
    }
    footer {
      background-color: #0d0d0d;
      color: #888;
      text-align: center;
      padding: 15px;
      font-size: 0.9rem;
    }
  </style>
</head>
<body>

  <!-- Hero Banner -->
  <section class="hero-section">
    <div class="hero-overlay"></div>
    <div class="hero-content">
      <img src="assets/logo_delta.png" alt="DeltaForce" width="300" class="mb-3">
      <h1>SELAMAT DATANG - <?= htmlspecialchars($username); ?> 👋</h1>
      <p>Joki Rank Cepat, Aman, dan Profesional</p>
    </div>
  </section>

  <!-- Services Section -->
  <section class="services">
    <div class="container">
      <div class="row g-4 justify-content-center">
        <div class="col-md-4">
          <div class="service-card">
            <img src="assets/order.jpg" alt="Pesan Joki">
            <h4 class="fw-bold mt-2 mb-3 text-white">Pesan Joki</h4>
            <p class="text-light mb-4">Buat pesanan joki baru sesuai rank kamu saat ini.</p>
            <a href="pesan.php" class="btn btn-custom">Mulai Pesan</a>
          </div>
        </div>

        <div class="col-md-4">
          <div class="service-card">
            <img src="assets/status.jpg" alt="Status Pesanan">
            <h4 class="fw-bold mt-2 mb-3 text-white">Status Pesanan</h4>
            <p class="text-light mb-4">Lihat progres joki kamu secara real-time.</p>
            <a href="status_pesanan.php" class="btn btn-custom">Lihat Status</a>
          </div>
        </div>

        <div class="col-md-4">
          <div class="service-card">
            <img src="assets/logout.jpg" alt="Logout">
            <h4 class="fw-bold mt-2 mb-3 text-white">Logout</h4>
            <p class="text-light mb-4">Keluar dari akun dan kembali ke halaman utama.</p>
            <a href="logout.php" class="btn btn-danger">Logout</a>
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
