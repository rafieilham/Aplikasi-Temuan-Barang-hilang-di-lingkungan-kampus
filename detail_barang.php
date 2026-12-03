<?php
require_once __DIR__ . '/api/helpers.php';
$appConfig = require __DIR__ . '/api/config.php';
?>
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>Detail Barang - FoundIt! Platform Kampus</title>
  
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet" />
  <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet" />
  
  <style>
    :root {
      --primary-color: #0f8a77;
      --primary-hover: #0c7262;
      --primary-mint: #2dd4bf;
      --bg-page: #f8fafc;
      --bg-surface: #ffffff;
      --border-color: #e2e8f0;
      --text-main: #0f172a;
      --text-muted: #64748b;
      --footer-navy: #0b1329;
    }
    * {
      box-sizing: border-box;
    }
    html {
      font-size: 17.5px;
    }
    @media (min-width: 1400px) {
      html {
        font-size: 18.5px;
      }
    }
    @media (min-width: 1800px) {
      html {
        font-size: 19.5px;
      }
    }
    body {
      font-family: 'Plus Jakarta Sans', 'Inter', sans-serif;
      background-color: var(--bg-page);
      color: var(--text-main);
      min-height: 100vh;
      display: flex;
      flex-direction: column;
      margin: 0;
      font-size: 1.05rem;
      line-height: 1.6;
    }
    
    /* Responsive Wide Container untuk Layar Besar */
    @media (min-width: 1400px) {
      .container, .container-lg, .container-xl, .container-xxl {
        max-width: 1480px;
      }
    }
    @media (min-width: 1800px) {
      .container, .container-lg, .container-xl, .container-xxl {
        max-width: 1620px;
      }
    }

    /* Top NavbarFoto */
    .navbar-custom {
      background-color: #ffffff;
      border-bottom: 1.5px solid var(--border-color);
      padding: 14px 0;
      position: sticky;
      top: 0;
      z-index: 1000;
      width: 100%;
      box-shadow: 0 2px 10px rgba(15, 23, 42, 0.03);
    }
    .navbar-container {
      width: 100%;
      padding: 0 20px;
      display: flex;
      align-items: center;
      justify-content: space-between;
      gap: 20px;
    }
    @media (min-width: 768px) {
      .navbar-container {
        padding: 0 40px;
      }
    }
    @media (min-width: 1400px) {
      .navbar-container {
        padding: 0 64px;
      }
    }
    .navbar-brand-wrap {
      flex: 0 0 auto;
    }
    .brand-logo-badge {
      width: 44px;
      height: 44px;
      background-color: var(--primary-color);
      color: #ffffff;
      border-radius: 12px;
      display: inline-flex;
      align-items: center;
      justify-content: center;
      box-shadow: 0 4px 12px rgba(15, 138, 119, 0.25);
      flex-shrink: 0;
    }
    .brand-text-group {
      display: flex;
      align-items: center;
      gap: 8px;
      white-space: nowrap;
    }
    .brand-title {
      font-size: 1.6rem;
      font-weight: 800;
      color: #0f172a;
      letter-spacing: -0.02em;
      line-height: 1;
      white-space: nowrap;
    }
    .brand-campus-badge {
      font-size: 0.82rem;
      font-weight: 700;
      color: var(--primary-color);
      background-color: #e6f7f4;
      border: 1px solid rgba(15, 138, 119, 0.2);
      padding: 3px 8px;
      border-radius: 6px;
      letter-spacing: 0.02em;
      text-transform: uppercase;
      white-space: nowrap;
    }

    /* Navbar Center Links */
    .navbar-nav-center {
      flex: 1 1 auto;
      display: flex;
      align-items: center;
      justify-content: center;
      gap: 32px;
    }
    @media (min-width: 1400px) {
      .navbar-nav-center {
        gap: 48px;
      }
    }
    .nav-link-custom {
      color: #475569;
      font-weight: 600;
      font-size: 1.05rem;
      text-decoration: none;
      padding: 8px 4px;
      white-space: nowrap; /* Mencegah teks terpotong atau turun baris */
      position: relative;
      transition: color 0.15s ease;
      letter-spacing: -0.01em;
    }
    .nav-link-custom:hover {
      color: var(--primary-color);
    }
    .nav-link-custom.active {
      color: var(--primary-color);
      font-weight: 700;
    }
    .nav-link-custom.active::after {
      content: '';
      position: absolute;
      bottom: -18px;
      left: 0;
      right: 0;
      height: 3px;
      background-color: var(--primary-color);
      border-radius: 3px;
    }

    /* Navbar Right Actions */
    .navbar-user-wrap {
      flex: 0 0 auto;
    }
    .btn-notification {
      width: 44px;
      height: 44px;
      border-radius: 50%;
      background: #f1f5f9;
      border: 1px solid var(--border-color);
      display: inline-flex;
      align-items: center;
      justify-content: center;
      color: #475569;
      position: relative;
      cursor: pointer;
      transition: background 0.15s ease;
    }
    .btn-notification:hover {
      background: #e2e8f0;
    }
    .notif-dot {
      position: absolute;
      top: 10px;
      right: 10px;
      width: 9px;
      height: 9px;
      background-color: #ef4444;
      border-radius: 50%;
      border: 2px solid #ffffff;
    }

    /* User Profile Chip */
    .user-profile-chip {
      display: flex;
      align-items: center;
      gap: 12px;
      text-decoration: none;
      color: var(--text-main);
      padding: 6px 14px;
      border-radius: 9999px;
      background: #ffffff;
      border: 1px solid transparent;
      transition: all 0.15s ease;
      cursor: pointer;
      white-space: nowrap;
    }
    .user-profile-chip:hover {
      background: #f8fafc;
      border-color: #e2e8f0;
    }
    .user-avatar {
      width: 44px;
      height: 44px;
      border-radius: 50%;
      background: #0f8a77;
      color: #ffffff;
      font-weight: 700;
      font-size: 1.15rem;
      display: flex;
      align-items: center;
      justify-content: center;
      flex-shrink: 0;
      box-shadow: 0 2px 8px rgba(15, 138, 119, 0.25);
    }
    .user-info-text {
      line-height: 1.25;
      text-align: left;
    }
    .user-name-label {
      font-size: 1.02rem;
      font-weight: 700;
      color: #0f172a;
      white-space: nowrap;
    }
    .user-sub-label {
      font-size: 0.85rem;
      color: var(--text-muted);
      white-space: nowrap;
    }

    /* Breadcrumb */
    .breadcrumb-nav {
      font-size: 0.88rem;
      color: var(--text-muted);
      margin-top: 32px;
      margin-bottom: 24px;
      display: flex;
      align-items: center;
      gap: 8px;
    }
    .breadcrumb-nav a {
      color: var(--text-muted);
      text-decoration: none;
      transition: color 0.15s ease;
    }
    .breadcrumb-nav a:hover {
      color: var(--primary-color);
    }
    .breadcrumb-nav .active {
      color: var(--primary-color);
      font-weight: 600;
    }

    /* Main Detail Layout */
    .detail-container-card {
      background: #ffffff;
      border: 1px solid var(--border-color);
      border-radius: 20px;
      box-shadow: 0 10px 32px rgba(15, 23, 42, 0.04);
      padding: 40px;
      margin-bottom: 48px;
    }

    /* Left Column: Image Showcase */
    .main-photo-wrap {
      width: 100%;
      height: 420px;
      border-radius: 16px;
      overflow: hidden;
      background: #f1f5f9;
      border: 1px solid var(--border-color);
      position: relative;
    }
    .main-photo-img {
      width: 100%;
      height: 100%;
      object-fit: cover;
      display: block;
      transition: transform 0.3s ease;
    }
    .thumbnails-row {
      display: flex;
      align-items: center;
      gap: 14px;
      margin-top: 16px;
    }
    .thumb-item {
      width: calc((100% - 28px) / 3);
      height: 90px;
      border-radius: 10px;
      overflow: hidden;
      border: 2px solid transparent;
      cursor: pointer;
      background: #f1f5f9;
      transition: all 0.15s ease;
    }
    .thumb-item:hover {
      opacity: 0.9;
    }
    .thumb-item.active {
      border-color: var(--primary-color);
    }
    .thumb-item img {
      width: 100%;
      height: 100%;
      object-fit: cover;
      display: block;
    }

    /* Right Column: Info & Details */
    .detail-header-badges {
      display: flex;
      align-items: center;
      justify-content: space-between;
      gap: 14px;
      margin-bottom: 14px;
    }
    .badge-status-pill {
      font-size: 0.88rem;
      font-weight: 800;
      letter-spacing: 0.04em;
      padding: 7px 16px;
      border-radius: 8px;
      text-transform: uppercase;
      display: inline-flex;
      align-items: center;
    }
    .badge-pill-temuan {
      background: #e6f9f4;
      color: var(--primary-color);
      border: 1.5px solid #99f6e4;
    }
    .badge-pill-hilang {
      background: #fee2e2;
      color: #991b1b;
      border: 1.5px solid #fecaca;
    }
    .badge-report-aktif {
      background: #e0f2fe;
      color: #0369a1;
      border: 1.5px solid #7dd3fc;
    }
    .badge-report-cocok {
      background: #fef3c7;
      color: #b45309;
      border: 1.5px solid #fcd34d;
    }
    .badge-report-dikembalikan {
      background: #dcfce7;
      color: #15803d;
      border: 1.5px solid #86efac;
    }
    .badge-report-ditutup {
      background: #f1f5f9;
      color: #475569;
      border: 1.5px solid #cbd5e1;
    }
    .category-text-label {
      font-size: 1.05rem;
      font-weight: 600;
      color: var(--text-muted);
    }

    .detail-item-title {
      font-size: 2.5rem;
      font-weight: 800;
      color: #0f172a;
      letter-spacing: -0.03em;
      margin-bottom: 24px;
      line-height: 1.25;
    }

    /* 3 Meta Rows With Rounded Icon Badges */
    .meta-spec-row {
      display: flex;
      align-items: center;
      gap: 16px;
      margin-bottom: 18px;
    }
    .meta-icon-box {
      width: 48px;
      height: 48px;
      border-radius: 12px;
      background: #f1f5f9;
      color: #475569;
      display: flex;
      align-items: center;
      justify-content: center;
      flex-shrink: 0;
    }
    .meta-text-title {
      font-size: 0.88rem;
      font-weight: 600;
      color: #94a3b8;
      text-transform: uppercase;
      letter-spacing: 0.04em;
      margin-bottom: 3px;
    }
    .meta-text-val {
      font-size: 1.12rem;
      font-weight: 700;
      color: #1e293b;
    }

    /* Section Subheadings: DESKRIPSI & CIRI KHUSUS */
    .section-spec-label {
      font-size: 0.96rem;
      font-weight: 800;
      color: #64748b;
      text-transform: uppercase;
      letter-spacing: 0.05em;
      margin-bottom: 10px;
    }
    .section-spec-body {
      font-size: 1.08rem;
      color: #334155;
      line-height: 1.75;
      margin-bottom: 22px;
    }
    .ciri-khusus-list {
      padding-left: 20px;
      margin-bottom: 30px;
      color: #334155;
      font-size: 1.08rem;
      line-height: 1.75;
    }
    .ciri-khusus-list li {
      margin-bottom: 8px;
    }

    /* Buttons */
    .btn-klaim-primary {
      background: var(--primary-color);
      color: #ffffff;
      font-weight: 700;
      font-size: 1.15rem;
      border-radius: 12px;
      padding: 16px 28px;
      text-align: center;
      text-decoration: none;
      display: block;
      width: 100%;
      border: none;
      box-shadow: 0 4px 14px rgba(15, 138, 119, 0.25);
      transition: background-color 0.15s ease;
      cursor: pointer;
      margin-bottom: 14px;
    }
    .btn-klaim-primary:hover {
      background: var(--primary-hover);
      color: #ffffff;
    }
    .btn-contact-outline {
      background: #ffffff;
      color: var(--primary-color);
      border: 1.5px solid var(--primary-color);
      font-weight: 700;
      font-size: 1.15rem;
      border-radius: 12px;
      padding: 15px 28px;
      text-align: center;
      text-decoration: none;
      display: block;
      width: 100%;
      transition: all 0.15s ease;
      cursor: pointer;
    }
    .btn-contact-outline:hover {
      background: #f0fdf9;
      color: var(--primary-hover);
      border-color: var(--primary-hover);
    }

    /* Bottom Section: Barang Serupa di Sekitar Anda */
    .section-similar-title {
      font-size: 1.75rem;
      font-weight: 800;
      color: #0f172a;
      letter-spacing: -0.02em;
      margin-top: 60px;
      margin-bottom: 26px;
    }

    .item-card {
      background: #ffffff;
      border: 1px solid var(--border-color);
      border-radius: 18px;
      overflow: hidden;
      display: flex;
      flex-direction: column;
      height: 100%;
      box-shadow: 0 4px 16px rgba(15, 23, 42, 0.03);
      transition: transform 0.2s ease, box-shadow 0.2s ease;
    }
    .item-card:hover {
      transform: translateY(-4px);
      box-shadow: 0 12px 28px rgba(15, 23, 42, 0.08);
    }
    .item-card-img-wrap {
      width: 100%;
      height: 200px;
      position: relative;
      background-color: #f1f5f9;
      overflow: hidden;
    }
    .item-card-img {
      width: 100%;
      height: 100%;
      object-fit: cover;
    }
    .badge-status-corner {
      position: absolute;
      top: 14px;
      left: 14px;
      font-size: 0.82rem;
      font-weight: 800;
      letter-spacing: 0.04em;
      padding: 6px 12px;
      border-radius: 8px;
      text-transform: uppercase;
      z-index: 2;
    }
    .badge-corner-temuan {
      background: #d1fae5;
      color: #065f46;
      border: 1px solid #a7f3d0;
    }
    .badge-corner-hilang {
      background: #fee2e2;
      color: #991b1b;
      border: 1px solid #fecaca;
    }
    .item-card-body {
      padding: 22px;
      display: flex;
      flex-direction: column;
      flex-grow: 1;
    }
    .item-title {
      font-size: 1.2rem;
      font-weight: 700;
      color: #0f172a;
      margin-bottom: 12px;
      line-height: 1.35;
      display: -webkit-box;
      -webkit-line-clamp: 1;
      -webkit-box-orient: vertical;
      overflow: hidden;
    }
    .item-meta-row {
      display: flex;
      align-items: center;
      gap: 10px;
      font-size: 0.96rem;
      color: #64748b;
      margin-bottom: 8px;
    }
    .item-meta-row svg {
      flex-shrink: 0;
      color: #94a3b8;
    }
    .btn-item-detail {
      background: #f1f5f9;
      color: #1e293b;
      font-weight: 700;
      font-size: 1rem;
      border-radius: 10px;
      padding: 11px 20px;
      text-align: center;
      text-decoration: none;
      display: block;
      margin-top: 16px;
      transition: all 0.15s ease;
      border: 1px solid transparent;
    }
    .btn-item-detail:hover {
      background: #e2e8f0;
      color: var(--primary-color);
      border-color: #cbd5e1;
    }

    /* Footer (Dark Navy) */
    .footer-custom {
      background-color: var(--footer-navy);
      color: #94a3b8;
      padding: 60px 0 32px 0;
      margin-top: 72px;
      font-size: 0.9rem;
    }
    .footer-brand-title {
      font-size: 1.4rem;
      font-weight: 800;
      color: #ffffff;
      letter-spacing: -0.02em;
    }
    .footer-desc {
      color: #94a3b8;
      font-size: 0.88rem;
      line-height: 1.6;
      max-width: 320px;
      margin-top: 14px;
    }
    .footer-col-title {
      font-size: 0.95rem;
      font-weight: 700;
      color: #ffffff;
      margin-bottom: 16px;
    }
    .footer-links {
      list-style: none;
      padding: 0;
      margin: 0;
    }
    .footer-links li {
      margin-bottom: 10px;
    }
    .footer-links a {
      color: #94a3b8;
      text-decoration: none;
      transition: color 0.15s ease;
    }
    .footer-links a:hover {
      color: #ffffff;
    }
    .security-badge {
      display: inline-flex;
      align-items: center;
      gap: 8px;
      color: #ffffff;
      font-weight: 600;
      font-size: 0.88rem;
    }
    .footer-divider {
      border-top: 1px solid rgba(255, 255, 255, 0.08);
      margin: 40px 0 24px 0;
    }
    .social-icon-link {
      color: #94a3b8;
      text-decoration: none;
      display: inline-flex;
      align-items: center;
      justify-content: center;
      transition: color 0.15s ease;
    }
    .social-icon-link:hover {
      color: #ffffff;
    }

    @media (max-width: 768px) {
      .detail-container-card {
        padding: 24px 18px;
      }
      .detail-item-title {
        font-size: 1.75rem;
      }
      .main-photo-wrap {
        height: 280px;
      }
    }
  </style>
  
  <script src="assets/js/config.js?v=3.2"></script>
  <script src="assets/js/notifications.js?v=3.2"></script>
</head>
<body>

  <!-- Top Navbar -->
  <header class="navbar-custom">
    <div class="navbar-container">
      
      <!-- 1. Left: Logo Brand -->
      <div class="navbar-brand-wrap">
        <a href="index.php" class="d-flex align-items-center gap-3 text-decoration-none">
          <div class="brand-logo-badge">
            <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.3" stroke-linecap="round" stroke-linejoin="round">
              <path d="M21 16V8a2 2 0 0 0-1-1.73l-7-4a2 2 0 0 0-2 0l-7 4A2 2 0 0 0 3 8v8a2 2 0 0 0 1 1.73l7 4a2 2 0 0 0 2 0l7-4A2 2 0 0 0 21 16z"></path>
              <polyline points="3.27 6.96 12 12.01 20.73 6.96"></polyline>
              <line x1="12" y1="22.08" x2="12" y2="12"></line>
            </svg>
          </div>
          <div class="brand-text-group">
            <span class="brand-title">FoundIt!</span>
            <span class="brand-campus-badge">Polibatam</span>
          </div>
        </a>
      </div>

      <!-- 2. Center: Navigation Menu Links -->
      <nav class="navbar-nav-center d-none d-lg-flex align-items-center">
        <a href="index.php" class="nav-link-custom active">Katalog Barang</a>
        <a href="daftar_laporan.php" class="nav-link-custom">Tampilan Tabel</a>
        <a href="laporkan_barang.php" class="nav-link-custom">Laporkan Barang</a>
        <a href="tentang.php" class="nav-link-custom">Tentang</a>
      </nav>

      <!-- 3. Right: Notification & Portal Admin -->
      <div class="navbar-user-wrap d-flex align-items-center gap-2">
        <div class="btn-notification" title="Notifikasi &amp; Status Laporan">
          <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
            <path d="M18 8A6 6 0 0 0 6 8c0 7-3 9-3 9h18s-3-2-3-9"></path>
            <path d="M13.73 21a2 2 0 0 1-3.46 0"></path>
          </svg>
        </div>
        <a href="admin/login_admin.php" class="btn btn-outline-secondary px-3 py-2 fw-bold d-inline-flex align-items-center gap-2" style="border-radius: 10px; font-size: 0.87rem; border-color: #cfe2da; background: #f5f9f7; color: #0f172a;">
          <svg width="16" height="16" viewBox="0 0 24 24" fill="none" style="color: #0f8a77;" aria-hidden="true"><rect x="3" y="5" width="18" height="14" rx="3.5" stroke="currentColor" stroke-width="2.1"/><circle cx="8.5" cy="12" r="2.1" fill="currentColor"/><path d="M13 10.5h4.5M13 13.8h3" stroke="currentColor" stroke-width="2" stroke-linecap="round"/></svg>
          <span>Portal Admin</span>
        </a>
      </div>

    </div>
  </header>

  <!-- Main Container -->
  <main class="container-xl px-3 px-lg-4">
    
    <!-- Breadcrumb-->
    <nav class="breadcrumb-nav">
      <a href="index.php">Katalog Barang</a>
      <span>&rsaquo;</span>
      <span class="active" id="breadcrumbItemName">Detail Barang</span>
    </nav>

    <div id="detailNotFoundAlert" class="alert alert-warning rounded-4 p-4 d-none">
      <h5 class="fw-bold mb-2">Barang Tidak Ditemukan / Belum Dipublikasikan</h5>
      <p class="mb-3 small">Laporan barang tidak ditemukan atau masih menunggu verifikasi petugas Posko K3 Polibatam.</p>
      <a href="index.php" class="btn btn-success fw-bold px-4" style="background: #0f8a77;">&larr; Kembali ke Katalog Utama</a>
    </div>

    <!-- Main Detail Card Container-->
    <div class="detail-container-card">
      <div class="row g-4 g-lg-5">
        
        <!-- Kolom Kiri: Showcase Foto Besar & Thumbnails -->
        <div class="col-lg-6 col-md-12">
          <div class="main-photo-wrap">
            <img id="mainDisplayPhoto" src="assets/images/dompet_kulit.jpg" alt="Foto Barang" class="main-photo-img" />
          </div>

          <!-- Thumbnails Row-->
          <div class="thumbnails-row">
            <div class="thumb-item active" onclick="switchThumbnail(this, 'mainDisplayPhoto')">
              <img id="thumb1" src="assets/images/dompet_kulit.jpg" alt="Thumbnail 1" />
            </div>
            <div class="thumb-item" onclick="switchThumbnail(this, 'mainDisplayPhoto')">
              <img id="thumb2" src="assets/images/dompet_kulit.jpg" alt="Thumbnail 2" />
            </div>
            <div class="thumb-item" onclick="switchThumbnail(this, 'mainDisplayPhoto')">
              <img id="thumb3" src="assets/images/dompet_kulit.jpg" alt="Thumbnail 3" />
            </div>
          </div>
        </div>

        <!-- Kolom Kanan: Detail Informasi Barang -->
        <div class="col-lg-6 col-md-12">
          
          <!-- Badges Status & Kategori -->
          <div class="detail-header-badges">
            <div class="d-flex flex-wrap align-items-center gap-2">
              <span id="badgeStatusPill" class="badge-status-pill badge-pill-temuan">DITEMUKAN</span>
              <span id="badgeStatusLaporan" class="badge-status-pill badge-report-aktif">AKTIF</span>
            </div>
            <span id="labelKategoriHeader" class="category-text-label">Aksesoris Pribadi</span>
          </div>

          <!-- Judul Nama Barang -->
          <h1 class="detail-item-title" id="itemTitleDisplay">
            Dompet Kulit Coklat
          </h1>

          <!-- 3 Meta Rows dengan Rounded Icon Badges -->
          <div class="meta-spec-row">
            <div class="meta-icon-box">
              <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                <rect x="3" y="4" width="18" height="18" rx="2" ry="2"></rect>
                <line x1="16" y1="2" x2="16" y2="6"></line>
                <line x1="8" y1="2" x2="8" y2="6"></line>
                <line x1="3" y1="10" x2="21" y2="10"></line>
              </svg>
            </div>
            <div>
              <div class="meta-text-title" id="labelTanggalKey">Tanggal Ditemukan</div>
              <div class="meta-text-val" id="valTanggal">15 September 2026</div>
            </div>
          </div>

          <div class="meta-spec-row">
            <div class="meta-icon-box">
              <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                <path d="M21 10c0 7-9 13-9 13s-9-6-9-13a9 9 0 0 1 18 0z"></path>
                <circle cx="12" cy="10" r="3"></circle>
              </svg>
            </div>
            <div>
              <div class="meta-text-title" id="labelLokasiKey">Lokasi Penemuan</div>
              <div class="meta-text-val" id="valLokasi">Gedung A - Lantai 2, Ruang 205</div>
            </div>
          </div>

          <div class="meta-spec-row">
            <div class="meta-icon-box">
              <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                <path d="M20 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2"></path>
                <circle cx="12" cy="7" r="4"></circle>
              </svg>
            </div>
            <div>
              <div class="meta-text-title">Dilaporkan Oleh</div>
              <div class="meta-text-val" id="valPelapor">Ahmad Rizki (Satpam)</div>
            </div>
          </div>

          <hr class="my-4" style="border-color: #f1f5f9;">

          <!-- Bagian DESKRIPSI -->
          <div class="section-spec-label">DESKRIPSI</div>
          <p class="section-spec-body" id="valDeskripsi">
            Ditemukan sebuah dompet lipat bahan kulit berwarna coklat tua di bawah meja baris ketiga Ruang 205 Gedung A. Kondisi dompet masih sangat bagus dan terisi beberapa kartu namun tanpa tanda pengenal mahasiswa yang jelas.
          </p>

          <!-- Bagian CIRI KHUSUS -->
          <div class="section-spec-label">CIRI KHUSUS</div>
          <ul class="ciri-khusus-list" id="valCiriKhusus">
            <li>Terdapat gantungan kunci kecil berbentuk logo klub sepak bola.</li>
            <li>Merk "Braun Buffel" tercetak samar di bagian sudut kanan bawah depan.</li>
            <li>Ada sisa tiket bioskop tanggal 12 September di salah satu slip kartu.</li>
          </ul>

          <!-- Tombol Aksi-->
          <div class="mt-4">
            <a href="javascript:void(0)" id="btnAjukanKlaim" class="btn-klaim-primary">
              Ajukan Klaim Barang Ini
            </a>
            <button type="button" id="btnHubungiPetugas" class="btn-contact-outline" onclick="hubungiWhatsApp()">
              Hubungi Petugas
            </button>
          </div>

        </div>

      </div>
    </div>

    <!-- Section Barang Serupa di Sekitar Anda-->
    <h2 class="section-similar-title">Barang Serupa di Sekitar Anda</h2>
    <div class="row row-cols-1 row-cols-md-3 g-4 mb-5" id="gridBarangSerupa">
      <!-- 3 item cards serupa -->
      <div class="col-12 text-center py-4 text-muted small">
        Memuat data barang serupa...
      </div>
    </div>

  </main>

  <!-- Footer Dark Navy-->
  <footer class="footer-custom">
    <div class="container-xl px-3 px-lg-4">
      <div class="row g-4 justify-content-between">
        
        <!-- Kolom 1: Brand & Penjelasan -->
        <div class="col-lg-4 col-md-6">
          <div class="d-flex align-items-center gap-2">
            <div class="brand-logo-badge" style="background-color: var(--primary-mint); color: #032b24;">
              <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
                <path d="M21 16V8a2 2 0 0 0-1-1.73l-7-4a2 2 0 0 0-2 0l-7 4A2 2 0 0 0 3 8v8a2 2 0 0 0 1 1.73l7 4a2 2 0 0 0 2 0l7-4A2 2 0 0 0 21 16z"></path>
                <polyline points="3.27 6.96 12 12.01 20.73 6.96"></polyline>
                <line x1="12" y1="22.08" x2="12" y2="12"></line>
              </svg>
            </div>
            <span class="footer-brand-title">FoundIt! Polibatam</span>
          </div>
          <p class="footer-desc">
            Sistem informasi penanganan barang hilang terintegrasi, membantu menjaga kebersamaan dan integritas mahasiswa Politeknik Negeri Batam.
          </p>
        </div>

        <!-- Kolom 2: Navigasi -->
        <div class="col-lg-2 col-md-6 col-6">
          <div class="footer-col-title">Navigasi</div>
          <ul class="footer-links">
            <li><a href="index.php">Katalog Barang</a></li>
            <li><a href="daftar_laporan.php">Tampilan Tabel</a></li>
            <li><a href="laporkan_barang.php">Laporkan Barang</a></li>
          </ul>
        </div>

        <!-- Kolom 3: Bantuan & Layanan Polibatam -->
        <div class="col-lg-3 col-md-6 col-6">
          <div class="footer-col-title">Bantuan & Layanan</div>
          <ul class="footer-links">
            <li><a href="tentang.php">Panduan Klaim Barang</a></li>
            <li><a href="tentang.php">Syarat &amp; Ketentuan</a></li>
            <li><a href="tentang.php">Posko Keamanan (Gedung Utama)</a></li>
          </ul>
        </div>

        <!-- Kolom 4: Sistem Resmi Kampus Polibatam -->
        <div class="col-lg-3 col-md-6">
          <div class="footer-col-title">Sistem Keamanan</div>
          <div class="security-badge">
            <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="#2dd4bf" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round">
              <path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10z"></path>
              <polyline points="9 12 11 14 15 10"></polyline>
            </svg>
            <span>Layanan Resmi Kampus Polibatam</span>
          </div>
        </div>

      </div>

      <!-- Garis Pemisah & Hak Cipta -->
      <div class="footer-divider"></div>
      <div class="d-flex flex-wrap justify-content-between align-items-center gap-3">
        <div style="font-size: 0.95rem; color: #94a3b8;">
          FoundIt! 2026 - Politeknik Negeri Batam. Hak Cipta Dilindungi.
        </div>
        <div style="font-size: 0.95rem; color: #94a3b8;">
          Kampus Utama: Jl. Ahmad Yani, Batam Kota, Batam
        </div>
      </div>

    </div>
  </footer>

  <!-- Bootstrap Bundle JS -->
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

  <script>
    const urlParams = new URLSearchParams(window.location.search);
    const itemId = urlParams.get('id');

    let currentItem = null;
    let poskoWhatsApp = '6281374414869';

    function switchThumbnail(thumbEl, targetImgId) {
      document.querySelectorAll('.thumb-item').forEach(el => el.classList.remove('active'));
      thumbEl.classList.add('active');
      const img = thumbEl.querySelector('img');
      if (img) {
        document.getElementById(targetImgId).src = img.src;
      }
    }

    function showNotFoundState() {
      const card = document.querySelector('.detail-container-card');
      if (card) card.classList.add('d-none');
      const rel = document.querySelector('.section-similar-title');
      if (rel) rel.classList.add('d-none');
      const grid = document.getElementById('gridBarangSerupa');
      if (grid) grid.classList.add('d-none');
      document.getElementById('detailNotFoundAlert').classList.remove('d-none');
    }

    async function loadItemDetail() {
      if (!itemId) {
        showNotFoundState();
        return;
      }

      try {
        const res = await apiFetch(`katalog.php?id=${encodeURIComponent(itemId)}`, { method: 'GET' });
        if (!res.data) {
          showNotFoundState();
          return;
        }
        currentItem = res.data;
        if (res.posko_wa) poskoWhatsApp = res.posko_wa;

        displayItemData(currentItem);
        renderSimilarItems(res.related || []);
      } catch (err) {
        console.error(err);
        showNotFoundState();
      }
    }

    function displayItemData(item) {
      const isTemuan = (item.jenis || '').toLowerCase() === 'temuan';

      document.getElementById('breadcrumbItemName').textContent = item.nama_barang || 'Detail Barang';
      document.getElementById('itemTitleDisplay').textContent = item.nama_barang || 'Tanpa Nama';

      const badgePill = document.getElementById('badgeStatusPill');
      badgePill.textContent = isTemuan ? 'DITEMUKAN' : 'HILANG';
      badgePill.className = `badge-status-pill ${isTemuan ? 'badge-pill-temuan' : 'badge-pill-hilang'}`;

      const normStatus = normalizeStatus(item.status);
      const statusLaporanBadge = document.getElementById('badgeStatusLaporan');
      const btnKlaim = document.getElementById('btnAjukanKlaim');

      if (normStatus === 'dikembalikan') {
        statusLaporanBadge.textContent = 'DIKEMBALIKAN (SELESAI)';
        statusLaporanBadge.className = 'badge-status-pill badge-report-dikembalikan';
        btnKlaim.className = 'btn btn-secondary w-100 py-3 fw-bold disabled';
        btnKlaim.style.pointerEvents = 'none';
        btnKlaim.removeAttribute('href');
        btnKlaim.textContent = 'Barang Telah Dikembalikan ke Pemilik Sah (Kasus Selesai)';
      } else if (normStatus === 'ditutup') {
        statusLaporanBadge.textContent = 'DITUTUP (SELESAI)';
        statusLaporanBadge.className = 'badge-status-pill badge-report-ditutup';
        btnKlaim.className = 'btn btn-secondary w-100 py-3 fw-bold disabled';
        btnKlaim.style.pointerEvents = 'none';
        btnKlaim.removeAttribute('href');
        btnKlaim.textContent = 'Laporan Kasus Ini Telah Ditutup (Selesai)';
      } else if (normStatus === 'cocok/ditemukan') {
        statusLaporanBadge.textContent = 'SEDANG DALAM KLAIM';
        statusLaporanBadge.className = 'badge-status-pill badge-report-cocok';
        btnKlaim.className = 'btn btn-warning w-100 py-3 fw-bold text-dark';
        btnKlaim.textContent = 'Sedang Dalam Klaim (Ajukan Bukti Jika Milik Anda)';
        btnKlaim.href = `klaim_barang.php?id=${item.id}`;
      } else {
        statusLaporanBadge.textContent = 'AKTIF';
        statusLaporanBadge.className = 'badge-status-pill badge-report-aktif';
        btnKlaim.className = 'btn-klaim-primary';
        btnKlaim.textContent = 'Ajukan Klaim Barang Ini';
        btnKlaim.href = `klaim_barang.php?id=${item.id}`;
      }

      document.getElementById('labelKategoriHeader').textContent = item.kategori || 'Umum';
      document.getElementById('labelTanggalKey').textContent = isTemuan ? 'Tanggal Ditemukan' : 'Tanggal Hilang';
      document.getElementById('valTanggal').textContent = item.tanggal || '-';
      document.getElementById('labelLokasiKey').textContent = isTemuan ? 'Lokasi Penemuan' : 'Lokasi Terakhir';
      document.getElementById('valLokasi').textContent = item.lokasi || '-';

      // Data pribadi pelapor dilindungi (tidak ditampilkan di katalog publik)
      document.getElementById('valPelapor').textContent = 'Terverifikasi Admin / Posko K3 Polibatam';
      document.getElementById('valDeskripsi').textContent = item.deskripsi || '-';

      const ciriContainer = document.getElementById('valCiriKhusus');
      ciriContainer.innerHTML = `
        <li>Penyimpanan / Pengawasan: <strong>${escapeHtml(item.penyimpanan && item.penyimpanan !== '-' ? item.penyimpanan : 'Posko K3 Gedung Utama Lt. 1 Polibatam')}</strong>.</li>
        <li>Bukti kepemilikan unik akan dicocokkan langsung oleh petugas Posko K3 sebelum serah terima fisik.</li>
        <li>Siapkan kartu identitas resmi (KTM/KTP) saat proses pengambilan barang di posko.</li>
      `;

      const imgSrc = getItemImageSrc(item);
      document.getElementById('mainDisplayPhoto').src = imgSrc;
      document.getElementById('thumb1').src = imgSrc;
      document.getElementById('thumb2').src = imgSrc;
      document.getElementById('thumb3').src = imgSrc;
    }

    function hubungiWhatsApp() {
      let nomor = String(poskoWhatsApp || '6281374414869').replace(/[^0-9]/g, '');
      if (nomor.startsWith('0')) nomor = '62' + nomor.slice(1);
      const nama = currentItem ? currentItem.nama_barang : 'Barang Kampus';
      const repId = currentItem ? formatReportId(currentItem.id) : '';
      const text = encodeURIComponent(`Halo Petugas Posko K3 Polibatam, saya ingin menanyakan perihal laporan barang "${nama}" (${repId}) di portal FoundIt!.`);
      window.open(`https://wa.me/${nomor}?text=${text}`, '_blank');
    }

    function renderSimilarItems(itemsToShow) {
      const container = document.getElementById('gridBarangSerupa');
      const defaultImg = 'assets/images/default_item.svg';

      if (!itemsToShow || itemsToShow.length === 0) {
        container.innerHTML = '<div class="col-12 text-center py-4 text-muted small">Belum ada barang serupa lainnya di katalog.</div>';
        return;
      }

      container.innerHTML = itemsToShow.map(it => {
        const isTemuan = (it.jenis || '').toLowerCase() === 'temuan';
        const badgeText = isTemuan ? 'DITEMUKAN' : 'HILANG';
        const badgeClass = isTemuan ? 'badge-corner-temuan' : 'badge-corner-hilang';
        const imgSrc = getItemImageSrc(it);

        return `
          <div class="col">
            <div class="item-card">
              <div class="item-card-img-wrap">
                <span class="badge-status-corner ${badgeClass}">${badgeText}</span>
                <img src="${escapeHtml(imgSrc)}" alt="${escapeHtml(it.nama_barang || 'Barang')}" class="item-card-img" onerror="this.src='${defaultImg}'" />
              </div>
              <div class="item-card-body">
                <h3 class="item-title" title="${escapeHtml(it.nama_barang || '')}">
                  ${escapeHtml(it.nama_barang || 'Tanpa Nama')}
                </h3>
                <div class="item-meta-row" title="${escapeHtml(it.lokasi || '-')}">
                  <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                    <path d="M21 10c0 7-9 13-9 13s-9-6-9-13a9 9 0 0 1 18 0z"></path>
                    <circle cx="12" cy="10" r="3"></circle>
                  </svg>
                  <span class="text-truncate">${escapeHtml(it.lokasi || '-')}</span>
                </div>
                <div class="item-meta-row">
                  <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                    <rect x="3" y="4" width="18" height="18" rx="2" ry="2"></rect>
                    <line x1="16" y1="2" x2="16" y2="6"></line>
                    <line x1="8" y1="2" x2="8" y2="6"></line>
                    <line x1="3" y1="10" x2="21" y2="10"></line>
                  </svg>
                  <span>${escapeHtml(it.tanggal || '-')}</span>
                </div>
                <div class="mt-auto">
                  <a href="detail_barang.php?id=${it.id}" class="btn-item-detail">
                    Lihat Detail
                  </a>
                </div>
              </div>
            </div>
          </div>
        `;
      }).join('');
    }

    loadItemDetail();
  </script>
</body>
</html>