<?php
require_once __DIR__ . '/api/helpers.php';
$appConfig = require __DIR__ . '/api/config.php';
?>
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>Katalog & Daftar Laporan - FoundIt! Platform Kampus</title>
  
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
      margin-bottom: 20px;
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

    /* Header */
    .page-title {
      font-size: 2.45rem;
      font-weight: 800;
      color: #0f172a;
      letter-spacing: -0.03em;
      margin-bottom: 8px;
    }
    .page-subtitle {
      font-size: 1.15rem;
      color: var(--text-muted);
      margin-bottom: 0;
      line-height: 1.6;
    }
    .btn-create-report {
      background: var(--primary-color);
      color: #ffffff;
      font-weight: 700;
      font-size: 1.08rem;
      border-radius: 12px;
      padding: 13px 28px;
      text-decoration: none;
      display: inline-flex;
      align-items: center;
      gap: 10px;
      transition: background 0.15s ease;
      box-shadow: 0 4px 14px rgba(15, 138, 119, 0.25);
    }
    .btn-create-report:hover {
      background: var(--primary-hover);
      color: #ffffff;
    }

    /* Filter Card */
    .filter-card {
      background: #ffffff;
      border: 1px solid var(--border-color);
      border-radius: 18px;
      padding: 32px;
      box-shadow: 0 6px 20px rgba(15, 23, 42, 0.03);
      margin-top: 32px;
      margin-bottom: 36px;
    }
    .form-label-filter {
      font-size: 1.02rem;
      font-weight: 700;
      color: #334155;
      margin-bottom: 8px;
      display: block;
    }
    .input-filter-custom, .select-filter-custom {
      width: 100%;
      border: 1.5px solid var(--border-color);
      border-radius: 10px;
      padding: 12px 16px;
      font-size: 1.05rem;
      color: var(--text-main);
      background-color: #ffffff;
      outline: none;
      transition: border-color 0.15s ease;
      font-family: inherit;
      min-height: 50px;
    }
    .input-filter-custom:focus, .select-filter-custom:focus {
      border-color: var(--primary-color);
      box-shadow: 0 0 0 3px rgba(15, 138, 119, 0.15);
    }
    .btn-apply-filter {
      background: var(--primary-color);
      color: #ffffff;
      font-weight: 700;
      font-size: 1.05rem;
      border: none;
      border-radius: 10px;
      padding: 12px 24px;
      cursor: pointer;
      transition: background-color 0.15s ease;
      display: inline-flex;
      align-items: center;
      justify-content: center;
      min-height: 50px;
    }
    .btn-apply-filter:hover {
      background: var(--primary-hover);
    }
    .btn-reset-filter {
      background: #ffffff;
      color: #475569;
      border: 1.5px solid var(--border-color);
      font-weight: 600;
      font-size: 1.05rem;
      border-radius: 10px;
      padding: 12px 22px;
      cursor: pointer;
      transition: all 0.15s ease;
      display: inline-flex;
      align-items: center;
      justify-content: center;
      min-height: 50px;
    }
    .btn-reset-filter:hover {
      background: #f1f5f9;
      color: var(--text-main);
    }

    /* Table Container */
    .table-container {
      background: #ffffff;
      border: 1px solid var(--border-color);
      border-radius: 18px;
      box-shadow: 0 6px 20px rgba(15, 23, 42, 0.03);
      overflow: hidden;
      margin-bottom: 36px;
    }
    .table-custom {
      margin-bottom: 0;
      width: 100%;
    }
    .table-custom th {
      background-color: #f8fafc;
      color: #334155;
      font-size: 1.02rem;
      font-weight: 700;
      padding: 18px 22px;
      border-bottom: 1.5px solid var(--border-color);
    }
    .table-custom td {
      padding: 18px 22px;
      vertical-align: middle;
      font-size: 1.05rem;
      color: var(--text-main);
      border-bottom: 1px solid var(--border-color);
    }
    .table-custom tr:last-child td {
      border-bottom: none;
    }
    .table-custom tr:hover td {
      background-color: #fbfcfd;
    }

    .table-item-img {
      width: 56px;
      height: 56px;
      border-radius: 10px;
      object-fit: cover;
      background: #f1f5f9;
      border: 1px solid var(--border-color);
    }

    /* Badges */
    .badge-jenis {
      font-size: 0.85rem;
      font-weight: 700;
      padding: 6px 14px;
      border-radius: 8px;
      display: inline-block;
    }
    .badge-ditemukan {
      background-color: #d1fae5;
      color: #065f46;
      border: 1.5px solid #a7f3d0;
    }
    .badge-hilang {
      background-color: #fee2e2;
      color: #991b1b;
      border: 1.5px solid #fecaca;
    }
    .badge-status {
      font-size: 0.85rem;
      font-weight: 700;
      padding: 6px 14px;
      border-radius: 8px;
      display: inline-block;
    }
    .badge-aktif {
      background-color: #e0f2fe;
      color: #0369a1;
      border: 1.5px solid #bae6fd;
    }
    .badge-cocok, .badge-proses {
      background-color: #fef3c7;
      color: #b45309;
      border: 1.5px solid #fde68a;
    }
    .badge-dikembalikan, .badge-selesai {
      background-color: #dcfce7;
      color: #15803d;
      border: 1.5px solid #bbf7d0;
    }
    .badge-ditutup {
      background-color: #f1f5f9;
      color: #475569;
      border: 1.5px solid #cbd5e1;
    }

    .btn-action-detail {
      background: #f1f5f9;
      color: #1e293b;
      font-weight: 700;
      font-size: 0.96rem;
      border-radius: 8px;
      padding: 9px 18px;
      text-decoration: none;
      display: inline-flex;
      align-items: center;
      gap: 8px;
      transition: all 0.15s ease;
      border: 1px solid var(--border-color);
      white-space: nowrap;
    }
    .btn-action-detail:hover {
      background: var(--primary-color);
      color: #ffffff;
      border-color: var(--primary-color);
    }

    /* Pagination */
    .pagination-bar {
      display: flex;
      justify-content: space-between;
      align-items: center;
      margin-bottom: 64px;
    }
    .page-btn {
      width: 44px;
      height: 44px;
      display: inline-flex;
      align-items: center;
      justify-content: center;
      border: 1.5px solid var(--border-color);
      border-radius: 10px;
      background-color: #ffffff;
      color: var(--text-main);
      font-size: 1rem;
      font-weight: 700;
      text-decoration: none;
      margin: 0 4px;
    }
    .page-btn.active {
      background-color: var(--primary-color);
      color: #ffffff;
      border-color: var(--primary-color);
    }

    /* Footer (Dark Navy) */
    .footer-custom {
      background-color: var(--footer-navy);
      color: #94a3b8;
      padding: 60px 0 32px 0;
      margin-top: auto;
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
        <a href="index.php" class="nav-link-custom">Katalog Barang</a>
        <a href="daftar_laporan.php" class="nav-link-custom active">Tampilan Tabel</a>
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
    
    <!-- Breadcrumb -->
    <nav class="breadcrumb-nav">
      <a href="index.php">Katalog Utama</a>
      <span>&rsaquo;</span>
      <span class="active">Daftar Tabel Laporan</span>
    </nav>

    <!-- Header Section -->
    <div class="d-flex flex-wrap justify-content-between align-items-center gap-3">
      <div>
        <h1 class="page-title">Katalog & Daftar Laporan</h1>
        <p class="page-subtitle">Telusuri seluruh laporan barang hilang dan temuan di lingkungan kampus.</p>
      </div>
      <div>
        <a href="laporkan_barang.php" class="btn-create-report">
          <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
            <line x1="12" y1="5" x2="12" y2="19"></line>
            <line x1="5" y1="12" x2="19" y2="12"></line>
          </svg>
          <span>Laporkan Barang</span>
        </a>
      </div>
    </div>

    <!-- Filter Card -->
    <div class="filter-card">
      <div class="mb-3">
        <label for="filterNama" class="form-label-filter">Cari Berdasarkan Nama Barang</label>
        <div class="d-flex gap-2">
          <input 
            type="text" 
            id="filterNama" 
            class="input-filter-custom" 
            placeholder="Ketik kata kunci nama barang..." 
            onkeydown="if(event.key === 'Enter') applyFilters()"
          />
          <button type="button" class="btn-apply-filter" onclick="applyFilters()">
            Cari
          </button>
        </div>
      </div>

      <div class="row g-3 align-items-end">
        <div class="col-md-3 col-sm-6">
          <label for="filterKategori" class="form-label-filter">Kategori</label>
          <select id="filterKategori" class="select-filter-custom">
            <option value="semua">Semua Kategori</option>
            <option value="Aksesoris & Dompet">Aksesoris & Dompet</option>
            <option value="Elektronik & Gadget">Elektronik & Gadget</option>
            <option value="Dokumen & Identitas">Dokumen & Identitas</option>
            <option value="Pakaian & Jaket">Pakaian & Jaket</option>
            <option value="Kunci & Kendaraan">Kunci & Kendaraan</option>
            <option value="Perlengkapan Kuliah">Perlengkapan Kuliah</option>
          </select>
        </div>

        <div class="col-md-3 col-sm-6">
          <label for="filterLokasi" class="form-label-filter">Lokasi Kampus</label>
          <select id="filterLokasi" class="select-filter-custom">
            <option value="semua">Semua Lokasi</option>
            <option value="Gedung PES / Gedung Utama (GU)">Gedung PES / Gedung Utama (GU)</option>
            <option value="Tower A (Gedung Mohammad Nasir)">Tower A (Gedung Mohammad Nasir)</option>
            <option value="Tower B">Tower B</option>
            <option value="Gedung Technopreneur Centre (TC)">Gedung Technopreneur Centre (TC)</option>
            <option value="Gedung Student Center (SC)">Gedung Student Center (SC)</option>
            <option value="Perpustakaan">Perpustakaan</option>
            <option value="Kantin">Kantin</option>
            <option value="Area Parkir">Area Parkir</option>
            <option value="Masjid Kampus">Masjid Kampus</option>
            <option value="Hanggar Pesawat">Hanggar Pesawat</option>
            <option value="Fasilitas Olahraga / Lapangan">Fasilitas Olahraga / Lapangan</option>
          </select>
        </div>

        <div class="col-md-2 col-sm-6">
          <label for="filterJenis" class="form-label-filter">Jenis Laporan</label>
          <select id="filterJenis" class="select-filter-custom">
            <option value="semua">Semua Jenis</option>
            <option value="temuan">Ditemukan</option>
            <option value="hilang">Hilang</option>
          </select>
        </div>

        <div class="col-md-2 col-sm-6">
          <label for="filterStatus" class="form-label-filter">Status</label>
          <select id="filterStatus" class="select-filter-custom">
            <option value="semua">Semua Status</option>
            <option value="aktif">Aktif</option>
            <option value="cocok/ditemukan">Cocok/Ditemukan</option>
            <option value="dikembalikan">Dikembalikan</option>
            <option value="ditutup">Ditutup</option>
          </select>
        </div>

        <div class="col-md-2 col-sm-12 d-flex gap-2">
          <button type="button" class="btn-apply-filter w-100" onclick="applyFilters()">
            Terapkan
          </button>
          <button type="button" class="btn-reset-filter w-100" onclick="resetFilters()">
            Reset
          </button>
        </div>
      </div>
    </div>

    <!-- Table Container -->
    <div class="table-container">
      <div class="table-responsive">
        <table class="table table-custom align-middle">
          <thead>
            <tr>
              <th style="width: 70px;">Foto</th>
              <th>Nama Barang</th>
              <th>Kategori</th>
              <th>Tanggal</th>
              <th>Lokasi Kampus</th>
              <th>Jenis</th>
              <th>Status</th>
              <th style="width: 120px;" class="text-end">Aksi</th>
            </tr>
          </thead>
          <tbody id="tabelLaporanBody">
            <tr>
              <td colspan="8" class="text-center py-5 text-muted small">
                Memuat data katalog laporan...
              </td>
            </tr>
          </tbody>
        </table>
      </div>
    </div>

    <!-- Pagination Bar -->
    <div class="pagination-bar">
      <div id="paginationInfo" class="small text-muted fw-semibold">
        Menampilkan 0 laporan
      </div>
      <div class="d-flex align-items-center gap-1" id="paginationControls">
        <button class="btn-reset-filter btn-sm py-1 px-3" disabled>Sebelumnya</button>
        <button class="page-btn active">1</button>
        <button class="btn-reset-filter btn-sm py-1 px-3" disabled>Berikutnya</button>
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
    let allItems = [];
    let filteredItems = [];
    let currentPage = 1;
    const itemsPerPage = 8;

    const urlParams = new URLSearchParams(window.location.search);
    const initialQuery = urlParams.get('q');
    if (initialQuery) {
      document.getElementById('filterNama').value = initialQuery;
    }

    async function loadLaporanData() {
      try {
        const res = await apiFetch('katalog.php', { method: 'GET' });
        allItems = res.data || [];

        const katSelect = document.getElementById('filterKategori');
        const cats = res.categories || [];
        if (cats.length > 0) {
          katSelect.innerHTML = '<option value="semua">Semua Kategori</option>' +
            cats.map(c => `<option value="${escapeHtml(c.nama)}">${escapeHtml(c.nama)}</option>`).join('');
        }

        applyFilters();
      } catch (err) {
        console.error(err);
        document.getElementById('tabelLaporanBody').innerHTML = `
          <tr>
            <td colspan="8" class="text-center py-5 text-danger">
              Gagal memuat data katalog dari database MySQL: ${escapeHtml(err.message)}
            </td>
          </tr>
        `;
      }
    }

    function applyFilters() {
      const q = document.getElementById('filterNama').value.toLowerCase().trim();
      const kat = document.getElementById('filterKategori').value;
      const lok = document.getElementById('filterLokasi').value;
      const jen = document.getElementById('filterJenis').value;
      const sta = document.getElementById('filterStatus').value;

      filteredItems = allItems.filter(item => {
        const matchNama = !q || (item.nama_barang || '').toLowerCase().includes(q) || (item.deskripsi || '').toLowerCase().includes(q);
        const matchKat = kat === 'semua' || (item.kategori || '').toLowerCase().includes(kat.toLowerCase());
        
        let matchLok = true;
        if (lok !== 'semua') {
          const lLow = (item.lokasi || '').toLowerCase();
          const target = lok.toLowerCase();
          if (target.includes('pes') || target.includes('utama')) {
            matchLok = lLow.includes('pes') || lLow.includes('utama') || lLow.includes('gu');
          } else if (target.includes('tower a')) {
            matchLok = lLow.includes('tower a') || lLow.includes('mohammad nasir');
          } else if (target.includes('tower b')) {
            matchLok = lLow.includes('tower b');
          } else if (target.includes('technopreneur')) {
            matchLok = lLow.includes('technopreneur') || lLow.includes('tc');
          } else if (target.includes('student center')) {
            matchLok = lLow.includes('student center') || lLow.includes('sc');
          } else if (target.includes('perpustakaan')) {
            matchLok = lLow.includes('perpustakaan');
          } else if (target.includes('kantin')) {
            matchLok = lLow.includes('kantin');
          } else if (target.includes('parkir')) {
            matchLok = lLow.includes('parkir');
          } else if (target.includes('masjid')) {
            matchLok = lLow.includes('masjid');
          } else if (target.includes('hanggar')) {
            matchLok = lLow.includes('hanggar');
          } else if (target.includes('olahraga') || target.includes('lapangan')) {
            matchLok = lLow.includes('olahraga') || lLow.includes('lapangan') || lLow.includes('gazebo');
          } else {
            matchLok = lLow.includes(target);
          }
        }

        const matchJen = jen === 'semua' || (item.jenis || '').toLowerCase() === jen.toLowerCase();
        const normStatus = normalizeStatus(item.status);
        const matchSta = sta === 'semua' || normStatus === sta.toLowerCase();

        return matchNama && matchKat && matchLok && matchJen && matchSta;
      });

      currentPage = 1;
      renderTable();
    }

    function resetFilters() {
      document.getElementById('filterNama').value = '';
      document.getElementById('filterKategori').value = 'semua';
      document.getElementById('filterLokasi').value = 'semua';
      document.getElementById('filterJenis').value = 'semua';
      document.getElementById('filterStatus').value = 'semua';
      applyFilters();
    }

    function renderTable() {
      const tbody = document.getElementById('tabelLaporanBody');
      const defaultImg = 'assets/images/default_item.svg';

      if (filteredItems.length === 0) {
        tbody.innerHTML = `
          <tr>
            <td colspan="8" class="text-center py-5 text-muted">
              Tidak ada laporan barang yang sesuai dengan filter pencarian.
            </td>
          </tr>
        `;
        document.getElementById('paginationInfo').textContent = 'Menampilkan 0 laporan';
        document.getElementById('paginationControls').innerHTML = '';
        return;
      }

      const totalItems = filteredItems.length;
      const totalPages = Math.ceil(totalItems / itemsPerPage);
      const startIndex = (currentPage - 1) * itemsPerPage;
      const endIndex = Math.min(startIndex + itemsPerPage, totalItems);
      const pageItems = filteredItems.slice(startIndex, endIndex);

      document.getElementById('paginationInfo').textContent = 
        `Menampilkan ${startIndex + 1} - ${endIndex} dari ${totalItems} laporan`;

      tbody.innerHTML = pageItems.map(item => {
        const isTemuan = (item.jenis || '').toLowerCase() === 'temuan';
        const jenisBadge = isTemuan ? 
          '<span class="badge-jenis badge-ditemukan">Ditemukan</span>' : 
          '<span class="badge-jenis badge-hilang">Hilang</span>';

        const normStatus = normalizeStatus(item.status);
        let statusBadge = '<span class="badge-status badge-aktif">Aktif</span>';
        if (normStatus === 'cocok/ditemukan') {
          statusBadge = '<span class="badge-status badge-cocok">Cocok/Ditemukan</span>';
        } else if (normStatus === 'dikembalikan') {
          statusBadge = '<span class="badge-status badge-dikembalikan">Dikembalikan</span>';
        } else if (normStatus === 'ditutup') {
          statusBadge = '<span class="badge-status badge-ditutup">Ditutup</span>';
        }

        const imgSrc = getItemImageSrc(item);

        return `
          <tr>
            <td>
              <img src="${escapeHtml(imgSrc)}" alt="${escapeHtml(item.nama_barang || 'Barang')}" class="table-item-img" onerror="this.src='${defaultImg}'" />
            </td>
            <td>
              <div class="fw-bold text-dark">${escapeHtml(item.nama_barang || 'Tanpa Nama')}</div>
            </td>
            <td>
              <span class="text-secondary small fw-medium">${escapeHtml(item.kategori || 'Umum')}</span>
            </td>
            <td>
              <span class="text-secondary small">${escapeHtml(item.tanggal || '-')}</span>
            </td>
            <td>
              <span class="text-secondary small">${escapeHtml(item.lokasi || '-')}</span>
            </td>
            <td>${jenisBadge}</td>
            <td>${statusBadge}</td>
            <td class="text-end">
              <a href="detail_barang.php?id=${item.id}" class="btn-action-detail">
                <span>Detail</span>
                <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round">
                  <polyline points="9 18 15 12 9 6"></polyline>
                </svg>
              </a>
            </td>
          </tr>
        `;
      }).join('');

      renderPagination(totalPages);
    }

    function renderPagination(totalPages) {
      const controls = document.getElementById('paginationControls');
      if (totalPages <= 1) {
        controls.innerHTML = '';
        return;
      }

      let html = `
        <button class="btn-reset-filter btn-sm py-1 px-3" ${currentPage === 1 ? 'disabled' : ''} onclick="goToPage(${currentPage - 1})">
          Sebelumnya
        </button>
      `;

      for (let i = 1; i <= totalPages; i++) {
        html += `
          <button class="page-btn ${i === currentPage ? 'active' : ''}" onclick="goToPage(${i})">
            ${i}
          </button>
        `;
      }

      html += `
        <button class="btn-reset-filter btn-sm py-1 px-3" ${currentPage === totalPages ? 'disabled' : ''} onclick="goToPage(${currentPage + 1})">
          Berikutnya
        </button>
      `;

      controls.innerHTML = html;
    }

    function goToPage(page) {
      currentPage = page;
      renderTable();
      window.scrollTo({ top: 200, behavior: 'smooth' });
    }

    loadLaporanData();
  </script>
</body>
</html>
