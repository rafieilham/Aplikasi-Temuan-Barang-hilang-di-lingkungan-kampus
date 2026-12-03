<?php
require_once __DIR__ . '/api/helpers.php';
$appConfig = require __DIR__ . '/api/config.php';
?>
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>Formulir Pelaporan Barang - FoundIt! Platform Kampus</title>
  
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
      font-size: 0.98rem;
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

    /* Page Header */
    .page-main-title {
      font-size: 2.45rem;
      font-weight: 800;
      color: #0f172a;
      letter-spacing: -0.03em;
      margin-bottom: 8px;
    }
    .page-sub-title {
      font-size: 1.15rem;
      color: var(--text-muted);
      margin-bottom: 36px;
      max-width: 860px;
      line-height: 1.6;
    }

    /* Form Card Container */
    .main-form-card {
      background: #ffffff;
      border: 1px solid var(--border-color);
      border-radius: 20px;
      box-shadow: 0 10px 32px rgba(15, 23, 42, 0.04);
      padding: 48px;
      margin-bottom: 64px;
    }

    /* Toggle Status Pelaporan Pill Switcher */
    .status-toggle-wrap {
      margin-bottom: 28px;
    }
    .status-toggle-label {
      font-size: 1.05rem;
      font-weight: 700;
      color: #0f172a;
      margin-bottom: 12px;
      display: block;
    }
    .status-toggle-group {
      display: inline-flex;
      background: #f1f5f9;
      padding: 5px;
      border-radius: 14px;
      border: 1px solid var(--border-color);
    }
    .btn-status-toggle {
      border: none;
      background: transparent;
      padding: 12px 28px;
      font-weight: 700;
      font-size: 1.02rem;
      color: #64748b;
      border-radius: 10px;
      cursor: pointer;
      transition: all 0.2s ease;
    }
    .btn-status-toggle.active {
      background: var(--primary-color);
      color: #ffffff;
      box-shadow: 0 4px 12px rgba(15, 138, 119, 0.25);
    }

    /* Form Fields */
    .form-field-label {
      font-size: 1.05rem;
      font-weight: 700;
      color: #1e293b;
      margin-bottom: 10px;
      display: block;
    }
    .form-field-label .required-star {
      color: #ef4444;
      margin-left: 2px;
    }
    .form-control-custom, .form-select-custom {
      width: 100%;
      border: 1.5px solid var(--border-color);
      border-radius: 12px;
      padding: 14px 18px;
      font-size: 1.05rem;
      color: var(--text-main);
      background-color: #ffffff;
      outline: none;
      transition: border-color 0.15s ease, box-shadow 0.15s ease;
      font-family: inherit;
    }
    .form-control-custom:focus, .form-select-custom:focus {
      border-color: var(--primary-color);
      box-shadow: 0 0 0 4px rgba(15, 138, 119, 0.15);
    }
    .form-control-custom::placeholder {
      color: #94a3b8;
    }

    /* Mint Dashed Upload Box */
    .upload-dropzone {
      border: 2px dashed #5eead4;
      background-color: #f0fdf9;
      border-radius: 16px;
      padding: 48px 24px;
      text-align: center;
      cursor: pointer;
      transition: background-color 0.2s ease, border-color 0.2s ease;
      min-height: 280px;
      display: flex;
      flex-direction: column;
      align-items: center;
      justify-content: center;
      position: relative;
    }
    .upload-dropzone:hover {
      background-color: #e6fbf5;
      border-color: var(--primary-color);
    }
    .upload-icon-circle {
      width: 68px;
      height: 68px;
      border-radius: 50%;
      background-color: #ccfbf1;
      color: var(--primary-color);
      display: flex;
      align-items: center;
      justify-content: center;
      margin-bottom: 16px;
    }
    .upload-text-main {
      font-size: 1.15rem;
      font-weight: 700;
      color: var(--primary-color);
      margin-bottom: 6px;
    }
    .upload-text-sub {
      font-size: 0.95rem;
      color: #64748b;
      margin-bottom: 0;
    }
    .img-uploaded-preview {
      max-width: 100%;
      max-height: 250px;
      border-radius: 12px;
      object-fit: cover;
      box-shadow: 0 4px 12px rgba(0, 0, 0, 0.08);
    }
    .btn-remove-photo {
      margin-top: 14px;
      background: #fee2e2;
      color: #991b1b;
      font-size: 0.95rem;
      font-weight: 700;
      border: 1px solid #fecaca;
      border-radius: 8px;
      padding: 8px 18px;
      cursor: pointer;
    }

    /* Mint Tips Alert Box */
    .tips-box {
      background-color: #e6f9f4;
      border: 1px solid #99f6e4;
      border-radius: 14px;
      padding: 18px 22px;
      margin-top: 20px;
      display: flex;
      align-items: flex-start;
      gap: 14px;
      font-size: 1.02rem;
      color: #065f46;
      line-height: 1.6;
    }
    .tips-box svg {
      flex-shrink: 0;
      color: var(--primary-color);
      margin-top: 3px;
    }

    /* Agreement Checkbox */
    .agreement-wrap {
      display: flex;
      align-items: flex-start;
      gap: 14px;
      margin-top: 28px;
      margin-bottom: 38px;
      font-size: 1.05rem;
      color: #334155;
      line-height: 1.55;
    }
    .agreement-wrap input[type="checkbox"] {
      width: 22px;
      height: 22px;
      accent-color: var(--primary-color);
      margin-top: 3px;
      cursor: pointer;
      flex-shrink: 0;
    }

    /* Action Buttons Row */
    .action-buttons-row {
      display: flex;
      align-items: center;
      justify-content: flex-end;
      gap: 16px;
      padding-top: 20px;
    }
    .btn-form-cancel {
      border: 1.5px solid #cbd5e1;
      background: #ffffff;
      color: #334155;
      font-weight: 700;
      font-size: 1.08rem;
      border-radius: 12px;
      padding: 14px 32px;
      text-decoration: none;
      transition: all 0.15s ease;
      display: inline-flex;
      align-items: center;
      justify-content: center;
    }
    .btn-form-cancel:hover {
      background: #f1f5f9;
      color: #0f172a;
      border-color: #94a3b8;
    }
    .btn-form-submit {
      border: none;
      background: var(--primary-color);
      color: #ffffff;
      font-weight: 700;
      font-size: 1.08rem;
      border-radius: 12px;
      padding: 14px 40px;
      cursor: pointer;
      transition: background-color 0.15s ease;
      display: inline-flex;
      align-items: center;
      justify-content: center;
      box-shadow: 0 4px 14px rgba(15, 138, 119, 0.25);
    }
    .btn-form-submit:hover {
      background: var(--primary-hover);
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

    @media (max-width: 768px) {
      .main-form-card {
        padding: 24px 18px;
      }
      .page-main-title {
        font-size: 1.75rem;
      }
      .action-buttons-row {
        flex-direction: column-reverse;
      }
      .btn-form-cancel, .btn-form-submit {
        width: 100%;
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
        <a href="index.php" class="nav-link-custom">Katalog Barang</a>
        <a href="daftar_laporan.php" class="nav-link-custom">Tampilan Tabel</a>
        <a href="laporkan_barang.php" class="nav-link-custom active">Laporkan Barang</a>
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
      <span class="active">Formulir Pelaporan</span>
    </nav>

    <!-- Page Title & Subtitle-->
    <div class="d-flex flex-wrap justify-content-between align-items-end gap-3">
      <div>
        <h1 class="page-main-title">Formulir Pelaporan Barang</h1>
        <p class="page-sub-title">
          Isi detail barang yang hilang atau ditemukan tanpa perlu login. Laporan akan diperiksa terlebih dahulu oleh Admin Posko K3 sebelum tampil di katalog publik.
        </p>
      </div>
      <div class="mb-4">
        <a href="cek_laporan.php" class="btn btn-outline-success fw-bold px-3 py-2" style="border-radius: 10px; border-color: #0f8a77; color: #0f8a77;">
          Cek Status Laporan Saya &rarr;
        </a>
      </div>
    </div>

    <!-- Alert Box Notifikasi Form -->
    <div id="formAlertBox" class="alert d-none py-3 px-4 mb-4" style="border-radius: 12px;" role="alert"></div>

    <!-- Main Card Container-->
    <div class="main-form-card">
      
      <!-- Status Pelaporan Switcher: Ditemukan (Found) vs Hilang (Lost) -->
      <div class="status-toggle-wrap">
        <label class="status-toggle-label">
          Status Pelaporan <span class="text-danger">*</span>
        </label>
        <div class="status-toggle-group">
          <button type="button" id="btnToggleTemuan" class="btn-status-toggle active" onclick="setStatusPelaporan('temuan')">
            Ditemukan (Found)
          </button>
          <button type="button" id="btnToggleHilang" class="btn-status-toggle" onclick="setStatusPelaporan('hilang')">
            Hilang (Lost)
          </button>
        </div>
      </div>

      <hr class="my-4" style="border-color: #f1f5f9;">

      <!-- Form Inputs -->
      <form id="laporForm" onsubmit="handleFormSubmit(event)">
        <!-- Hidden input jenis laporan -->
        <input type="hidden" id="jenisLaporan" value="temuan" />

        <div class="row g-4 g-lg-5">
          
          <!-- Kolom Kiri: Foto Barang & Tips-->
          <div class="col-lg-5 col-md-12">
            <label class="form-field-label">
              Foto Barang <span class="required-star">*</span>
            </label>

            <!-- Mint Dashed Dropzone -->
            <div class="upload-dropzone" id="dropzoneArea" onclick="document.getElementById('fotoFileInput').click()">
              <input 
                type="file" 
                id="fotoFileInput" 
                accept="image/png, image/jpeg, image/jpg" 
                class="d-none" 
                onchange="handleImageSelection(event)" 
              />
              
              <div id="dropzoneEmpty">
                <div class="upload-icon-circle">
                  <svg width="28" height="28" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                    <rect x="3" y="3" width="18" height="18" rx="2" ry="2"></rect>
                    <circle cx="8.5" cy="8.5" r="1.5"></circle>
                    <polyline points="21 15 16 10 5 21"></polyline>
                  </svg>
                </div>
                <div class="upload-text-main">Klik untuk unggah atau seret foto</div>
                <div class="upload-text-sub">PNG, JPG, JPEG (Maks. 5MB)</div>
              </div>

              <!-- Preview State -->
              <div id="dropzonePreview" class="d-none w-100 text-center">
                <img id="previewImageTag" src="" alt="Pratinjau Foto" class="img-uploaded-preview mb-2" />
                <br>
                <button type="button" class="btn-remove-photo" onclick="event.stopPropagation(); removeSelectedImage();">
                  Hapus / Ganti Foto
                </button>
              </div>
            </div>

            <!-- Mint Tips Box-->
            <div class="tips-box">
              <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round">
                <circle cx="12" cy="12" r="10"></circle>
                <line x1="12" y1="16" x2="12" y2="12"></line>
                <line x1="12" y1="8" x2="12.01" y2="8"></line>
              </svg>
              <div>
                <strong>Tips:</strong> Pastikan foto jelas, memperlihatkan ciri khas barang secara mendetail, dan memiliki pencahayaan yang cukup.
              </div>
            </div>

          </div>

          <!-- Kolom Kanan: Detail Informasi Barang-->
          <div class="col-lg-7 col-md-12">
            
            <!-- Identitas Pelapor (Privat untuk verifikasi Admin K3) -->
            <div class="p-3 rounded-3 border bg-light mb-4">
              <div class="small fw-bold text-dark mb-2">Identitas Pelapor (Dilindungi — Tidak Ditampilkan ke Publik)</div>
              <div class="row g-3">
                <div class="col-md-6">
                  <label for="pelaporNamaInput" class="form-field-label">
                    Nama Lengkap Pelapor <span class="required-star">*</span>
                  </label>
                  <input type="text" id="pelaporNamaInput" class="form-control-custom bg-white" placeholder="Contoh: Muhammad Rafie Ilham" required />
                </div>
                <div class="col-md-6">
                  <label for="pelaporIdentitasInput" class="form-field-label">
                    NIM / Prodi (Opsional)
                  </label>
                  <input type="text" id="pelaporIdentitasInput" class="form-control-custom bg-white" placeholder="Contoh: 3312601087 / D3 IF" />
                </div>
              </div>
            </div>

            <!-- Nama Barang -->
            <div class="mb-4">
              <label for="namaBarangInput" class="form-field-label">
                Nama Barang <span class="required-star">*</span>
              </label>
              <input 
                type="text" 
                id="namaBarangInput" 
                class="form-control-custom" 
                placeholder="Contoh: Kunci Motor Honda Vario, Dompet Coklat Braun Buffel" 
                required 
              />
            </div>

            <!-- Kategori & Tanggal (2 Kolom) -->
            <div class="row g-3 mb-4">
              <div class="col-md-6">
                <label for="kategoriSelect" class="form-field-label">
                  Kategori Barang <span class="required-star">*</span>
                </label>
                <select id="kategoriSelect" class="form-select-custom" required>
                  <option value="" disabled selected>Pilih kategori</option>
                  <option value="Aksesoris & Dompet">Aksesoris & Dompet</option>
                  <option value="Elektronik & Gadget">Elektronik & Gadget</option>
                  <option value="Dokumen & Identitas">Dokumen & Identitas</option>
                  <option value="Pakaian & Jaket">Pakaian & Jaket</option>
                  <option value="Kunci & Kendaraan">Kunci & Kendaraan</option>
                  <option value="Perlengkapan Kuliah">Perlengkapan Kuliah</option>
                  <option value="Lain-lain">Lain-lain</option>
                </select>
              </div>
              <div class="col-md-6">
                <label for="tanggalInput" id="labelTanggal" class="form-field-label">
                  Tanggal Ditemukan <span class="required-star">*</span>
                </label>
                <input 
                  type="date" 
                  id="tanggalInput" 
                  class="form-control-custom" 
                  required 
                />
              </div>
            </div>

            <!-- Lokasi Kampus & Lokasi Spesifik (2 Kolom) -->
            <div class="row g-3 mb-4">
              <div class="col-md-6">
                <label for="lokasiKampusSelect" class="form-field-label">
                  Lokasi Kampus <span class="required-star">*</span>
                </label>
                <select id="lokasiKampusSelect" class="form-select-custom" required>
                  <option value="" disabled selected>Pilih lokasi kampus Polibatam</option>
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
                  <option value="Lainnya">Lainnya</option>
                </select>
              </div>
              <div class="col-md-6">
                <label for="lokasiSpesifikInput" class="form-field-label">
                  Lokasi Spesifik / Ruangan <span class="required-star">*</span>
                </label>
                <input 
                  type="text" 
                  id="lokasiSpesifikInput" 
                  class="form-control-custom" 
                  placeholder="Contoh: Ruang Teori 204 Lantai 2, Meja Kantin, atau Lab Pemrograman" 
                  required 
                />
              </div>
            </div>

            <!-- Deskripsi & Ciri Ciri Tambahan -->
            <div class="mb-4">
              <label for="deskripsiInput" class="form-field-label">
                Deskripsi & Ciri Ciri Tambahan
              </label>
              <textarea 
                id="deskripsiInput" 
                class="form-control-custom" 
                rows="4" 
                placeholder="Tulis rincian fisik seperti warna, gantungan kunci, goresan tertentu, isi dompet, atau keadaan spesifik saat ditemukan..."
              ></textarea>
            </div>

            <!-- Kontak WhatsApp Aktif -->
            <div class="mb-4">
              <label for="kontakInput" class="form-field-label">
                Nomor Kontak WhatsApp Aktif <span class="required-star">*</span>
              </label>
              <input 
                type="tel" 
                id="kontakInput" 
                class="form-control-custom" 
                placeholder="081234567890" 
                required 
              />
            </div>

            <!-- Checkbox Persetujuan-->
            <div class="agreement-wrap">
              <input type="checkbox" id="agreementCheck" required />
              <label for="agreementCheck" style="cursor: pointer;">
                Saya menyatakan bahwa informasi di atas adalah benar dan saya bertanggung jawab atas barang temuan ini.
              </label>
            </div>

            <!-- Tombol Aksi Bawah: Batal & Kembali / Kirim Laporan -->
            <div class="action-buttons-row">
              <a href="index.php" class="btn-form-cancel">
                Batal &amp; Kembali
              </a>
              <button type="submit" id="btnSubmitForm" class="btn-form-submit">
                Kirim Laporan
              </button>
            </div>

          </div>

        </div>
      </form>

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
    // Default tanggal hari ini
    const today = new Date().toISOString().split('T')[0];
    document.getElementById('tanggalInput').value = today;

    // Muat kategori aktif langsung dari database MySQL
    async function loadActiveCategories() {
      try {
        const res = await apiFetch('katalog.php', { method: 'GET' });
        const cats = res.categories || [];
        if (cats.length > 0) {
          document.getElementById('kategoriSelect').innerHTML =
            '<option value="" disabled selected>Pilih kategori</option>' +
            cats.map(c => `<option value="${escapeHtml(c.nama)}">${escapeHtml(c.nama)}</option>`).join('');
        }
      } catch (e) {
        console.warn('Gagal memuat kategori dari MySQL:', e);
      }
    }
    loadActiveCategories();

    // Switcher status pelaporan
    function setStatusPelaporan(jenis) {
      document.getElementById('jenisLaporan').value = jenis;
      const btnTemuan = document.getElementById('btnToggleTemuan');
      const btnHilang = document.getElementById('btnToggleHilang');
      const labelTanggal = document.getElementById('labelTanggal');
      const agreeLabel = document.querySelector('label[for="agreementCheck"]');

      if (jenis === 'temuan') {
        btnTemuan.classList.add('active');
        btnHilang.classList.remove('active');
        labelTanggal.innerHTML = 'Tanggal Ditemukan <span class="required-star">*</span>';
        if (agreeLabel) agreeLabel.textContent = 'Saya menyatakan bahwa informasi di atas adalah benar dan saya bersedia menyerahkan barang temuan ke Posko K3 Polibatam.';
      } else {
        btnHilang.classList.add('active');
        btnTemuan.classList.remove('active');
        labelTanggal.innerHTML = 'Tanggal Kejadian Hilang <span class="required-star">*</span>';
        if (agreeLabel) agreeLabel.textContent = 'Saya menyatakan bahwa laporan kehilangan barang di atas adalah benar dan dapat dipertanggungjawabkan.';
      }
    }

    // Manajemen Upload & Pratinjau Foto (dengan kompresi ringan untuk performa)
    let fotoBase64 = null;

    function handleImageSelection(e) {
      const file = e.target.files[0];
      if (!file) return;

      if (file.size > 5 * 1024 * 1024) {
        alert('Ukuran file foto maksimal adalah 5 MB.');
        return;
      }

      const reader = new FileReader();
      reader.onload = function(evt) {
        const img = new Image();
        img.onload = function() {
          const maxDim = 1200;
          let w = img.width, h = img.height;
          if (w > maxDim || h > maxDim) {
            if (w > h) { h = Math.round((h * maxDim) / w); w = maxDim; }
            else { w = Math.round((w * maxDim) / h); h = maxDim; }
          }
          const canvas = document.createElement('canvas');
          canvas.width = w; canvas.height = h;
          canvas.getContext('2d').drawImage(img, 0, 0, w, h);
          fotoBase64 = canvas.toDataURL('image/jpeg', 0.85);
          document.getElementById('previewImageTag').src = fotoBase64;
          document.getElementById('dropzoneEmpty').classList.add('d-none');
          document.getElementById('dropzonePreview').classList.remove('d-none');
        };
        img.src = evt.target.result;
      };
      reader.readAsDataURL(file);
    }

    function removeSelectedImage() {
      fotoBase64 = null;
      document.getElementById('fotoFileInput').value = '';
      document.getElementById('dropzonePreview').classList.add('d-none');
      document.getElementById('dropzoneEmpty').classList.remove('d-none');
    }

    const dropArea = document.getElementById('dropzoneArea');
    ['dragenter', 'dragover'].forEach(eventName => {
      dropArea.addEventListener(eventName, (e) => {
        e.preventDefault();
        dropArea.style.backgroundColor = '#dcfce7';
      }, false);
    });
    ['dragleave', 'drop'].forEach(eventName => {
      dropArea.addEventListener(eventName, (e) => {
        e.preventDefault();
        dropArea.style.backgroundColor = '#f0fdf9';
      }, false);
    });
    dropArea.addEventListener('drop', (e) => {
      const files = e.dataTransfer.files;
      if (files.length > 0) {
        document.getElementById('fotoFileInput').files = files;
        handleImageSelection({ target: { files: files } });
      }
    });

    // Form Submission ke Backend PHP (tanpa login mahasiswa)
    async function handleFormSubmit(e) {
      e.preventDefault();
      const alertBox = document.getElementById('formAlertBox');
      const submitBtn = document.getElementById('btnSubmitForm');

      const pelaporNama = document.getElementById('pelaporNamaInput').value.trim();
      const pelaporIdentitas = document.getElementById('pelaporIdentitasInput').value.trim();
      const jenis = document.getElementById('jenisLaporan').value;
      const nama = document.getElementById('namaBarangInput').value.trim();
      const kategori = document.getElementById('kategoriSelect').value;
      const tanggal = document.getElementById('tanggalInput').value;
      const lokasiKampus = document.getElementById('lokasiKampusSelect').value;
      const lokasiSpesifik = document.getElementById('lokasiSpesifikInput').value.trim();
      const deskripsi = document.getElementById('deskripsiInput').value.trim();
      const kontakClean = document.getElementById('kontakInput').value.replace(/[^0-9]/g, '');

      const gabunganLokasi = lokasiSpesifik ? `${lokasiKampus} - ${lokasiSpesifik}` : lokasiKampus;

      if (kontakClean.length < 10 || kontakClean.length > 15) {
        alertBox.textContent = 'Nomor kontak WhatsApp harus aktif dan terdiri dari 10–15 digit angka.';
        alertBox.className = 'alert alert-danger py-3 px-4 mb-4';
        alertBox.classList.remove('d-none');
        window.scrollTo({ top: 120, behavior: 'smooth' });
        return;
      }

      if (jenis === 'temuan' && !fotoBase64) {
        alertBox.textContent = 'Untuk laporan barang temuan, silakan unggah foto barang terlebih dahulu.';
        alertBox.className = 'alert alert-danger py-3 px-4 mb-4';
        alertBox.classList.remove('d-none');
        window.scrollTo({ top: 120, behavior: 'smooth' });
        return;
      }

      submitBtn.disabled = true;
      submitBtn.textContent = 'Mengirim Laporan...';

      try {
        const res = await apiFetch('laporan.php', {
          method: 'POST',
          body: JSON.stringify({
            pelapor_nama: pelaporNama,
            pelapor_identitas: pelaporIdentitas,
            pelapor_kontak: kontakClean,
            nama_barang: nama,
            kategori: kategori,
            tanggal: tanggal,
            lokasi: gabunganLokasi,
            deskripsi: deskripsi,
            jenis: jenis,
            foto_base64: fotoBase64
          })
        });

        // Simpan ke riwayat browser pelapor agar notifikasi & halaman Cek Laporan otomatis memantau ACC Admin
        const kodeLacak = res.data.kode_lacak || '';
        const kodeLaporan = res.data.kode_laporan || formatReportId(res.data.id);
        if (kodeLacak) {
          try {
            const history = JSON.parse(localStorage.getItem('foundit_my_reports') || '[]');
            const filtered = history.filter(h => h.kode_lacak !== kodeLacak);
            filtered.unshift({
              id: res.data.id,
              kode_laporan: kodeLaporan,
              kode_lacak: kodeLacak,
              nama_barang: nama,
              created_at: new Date().toISOString()
            });
            localStorage.setItem('foundit_my_reports', JSON.stringify(filtered.slice(0, 15)));
          } catch (storageErr) {}
        }

        const cekUrl = kodeLacak ? `cek_laporan.php?kode=${encodeURIComponent(kodeLacak)}` : 'cek_laporan.php';
        alertBox.innerHTML = `
          <div class="fw-bold mb-1">${escapeHtml(res.data.message)}</div>
          <div class="d-flex flex-wrap align-items-center gap-2 mt-2">
            ${kodeLacak ? `<span class="badge bg-dark text-white px-3 py-2 fs-6 font-monospace">Kode Lacak: ${escapeHtml(kodeLacak)}</span>` : ''}
            <a href="${escapeHtml(cekUrl)}" class="btn btn-sm btn-success fw-bold px-3 py-2">Pantau Status ACC Laporan &rarr;</a>
            <a href="index.php" class="btn btn-sm btn-outline-success fw-semibold px-3 py-2">Kembali ke Katalog</a>
          </div>
          <div class="small text-muted mt-2">Simpan Kode Lacak di atas untuk mengecek kapan laporan Anda di-ACC Admin atau diklaim pemiliknya.</div>
        `;
        alertBox.className = 'alert alert-success py-3 px-4 mb-4';
        alertBox.classList.remove('d-none');
        document.getElementById('laporForm').reset();
        removeSelectedImage();
        document.getElementById('tanggalInput').value = today;
        window.scrollTo({ top: 120, behavior: 'smooth' });
      } catch (err) {
        alertBox.textContent = 'Gagal menyimpan laporan: ' + err.message;
        alertBox.className = 'alert alert-danger py-3 px-4 mb-4';
        alertBox.classList.remove('d-none');
        window.scrollTo({ top: 120, behavior: 'smooth' });
      } finally {
        submitBtn.disabled = false;
        submitBtn.textContent = 'Kirim Laporan';
      }
    }
  </script>
</body>
</html>