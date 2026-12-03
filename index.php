<?php
require_once __DIR__ . '/api/helpers.php';
$appConfig = require __DIR__ . '/api/config.php';
?>
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>FoundIt! Polibatam - Katalog Barang Hilang &amp; Ditemukan</title>

  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet" />
  <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet" />

  <style>
    :root {
      --primary-color: #0f8a77;
      --primary-hover: #0c7262;
      --primary-mint: #2dd4bf;
      --primary-soft: #eaf6f1;
      --primary-soft-border: #c5e3d8;
      --hero-dark-1: #06453b;
      --hero-dark-2: #032b24;
      --hero-dark-3: #021a16;
      --bg-page: #f4f8f6;
      --bg-surface: #ffffff;
      --border-color: #d7e7e1;
      --text-main: #0f172a;
      --text-muted: #64748b;
      --footer-navy: #0b1329;
    }
    * { box-sizing: border-box; }
    html { font-size: 17px; scroll-behavior: smooth; }
    @media (min-width: 1400px) { html { font-size: 18px; } }
    body {
      font-family: 'Plus Jakarta Sans', 'Inter', sans-serif;
      background-color: var(--bg-page);
      color: var(--text-main);
      min-height: 100vh;
      display: flex;
      flex-direction: column;
      margin: 0;
      line-height: 1.6;
    }
    .custom-container {
      width: 100%;
      max-width: 1480px;
      padding-left: 20px;
      padding-right: 20px;
      margin: 0 auto;
    }
    @media (min-width: 768px) { .custom-container { padding-left: 40px; padding-right: 40px; } }

    /* Top Navbar */
    .navbar-custom {
      background-color: #ffffff;
      border-bottom: 1.5px solid #e2e8f0;
      padding: 12px 0;
      position: sticky;
      top: 0;
      z-index: 1000;
      box-shadow: 0 2px 10px rgba(15, 23, 42, 0.03);
    }
    .navbar-container {
      width: 100%;
      max-width: 1480px;
      margin: 0 auto;
      padding: 0 20px;
      display: flex;
      align-items: center;
      justify-content: space-between;
      gap: 16px;
    }
    @media (min-width: 768px) { .navbar-container { padding: 0 40px; } }
    .brand-logo-badge {
      width: 42px;
      height: 42px;
      background-color: var(--primary-color);
      color: #ffffff;
      border-radius: 10px;
      display: inline-flex;
      align-items: center;
      justify-content: center;
      flex-shrink: 0;
      box-shadow: 0 4px 12px rgba(15, 138, 119, 0.25);
    }
    .brand-title { font-size: 1.35rem; font-weight: 800; color: #0f172a; letter-spacing: -0.02em; }
    .brand-campus-badge {
      background-color: #e6f4ea;
      color: #0f8a77;
      font-size: 0.72rem;
      font-weight: 800;
      padding: 3px 10px;
      border-radius: 9999px;
      text-transform: uppercase;
      letter-spacing: 0.04em;
    }
    .nav-link-custom {
      color: #475569;
      font-weight: 600;
      font-size: 0.96rem;
      text-decoration: none;
      padding: 8px 10px;
      position: relative;
      transition: color 0.15s ease;
    }
    .nav-link-custom:hover { color: var(--primary-color); }
    .nav-link-custom.active { color: var(--primary-color); font-weight: 700; }
    .nav-link-custom.active::after {
      content: '';
      position: absolute;
      bottom: 0;
      left: 10px;
      right: 10px;
      height: 2.5px;
      background-color: var(--primary-color);
      border-radius: 2px;
    }
    .btn-notification {
      width: 40px;
      height: 40px;
      border-radius: 50%;
      background-color: #f8fafc;
      border: 1px solid #e2e8f0;
      color: #475569;
      display: inline-flex;
      align-items: center;
      justify-content: center;
      position: relative;
      cursor: pointer;
    }
    .notif-dot {
      position: absolute;
      top: 9px;
      right: 10px;
      width: 8px;
      height: 8px;
      background-color: #ef4444;
      border-radius: 50%;
      border: 1.5px solid #ffffff;
    }
    .btn-admin-portal {
      border: 1px solid #cfe2da;
      background: #f5f9f7;
      color: #0f172a;
      font-size: 0.87rem;
      font-weight: 700;
      padding: 8px 14px;
      border-radius: 10px;
      text-decoration: none;
      display: inline-flex;
      align-items: center;
      gap: 7px;
      transition: all 0.16s ease;
      white-space: nowrap;
    }
    .btn-admin-portal svg { color: var(--primary-color); flex-shrink: 0; }
    .btn-admin-portal:hover { background: #e8f5ef; border-color: var(--primary-color); color: #06453b; }

    /* Hero Banner (Menyatu Halus dengan Katalog di Bawahnya) */
    .hero-banner {
      background-color: #032b24;
      background-image:
        radial-gradient(ellipse 68% 60% at 50% 24%, rgba(45, 212, 191, 0.20) 0%, transparent 65%),
        radial-gradient(rgba(153, 246, 228, 0.08) 1px, transparent 1px),
        radial-gradient(circle at 75% 40%, #0b5d4f 0%, #053b31 52%, #03261f 100%);
      background-size: 100% 100%, 24px 24px, 100% 100%;
      padding: 36px 20px 72px 20px;
      text-align: center;
      color: #ffffff;
      position: relative;
      overflow: hidden;
    }
    .hero-banner::after {
      content: '';
      position: absolute;
      left: 0;
      right: 0;
      bottom: 0;
      height: 54px;
      background: linear-gradient(180deg, rgba(3, 38, 31, 0) 0%, rgba(15, 138, 119, 0.14) 45%, #e5f3ed 100%);
      pointer-events: none;
      z-index: 3;
    }
    .catalog-canvas {
      background: linear-gradient(180deg, #e5f3ed 0%, #eff7f4 160px, var(--bg-page) 360px);
      flex: 1;
    }
    .catalog-bridge-wrap {
      margin-top: -42px;
      position: relative;
      z-index: 6;
    }
    .hero-rings {
      position: absolute;
      inset: 0;
      pointer-events: none;
      overflow: hidden;
    }
    .hero-ring-circle {
      position: absolute;
      border-radius: 50%;
      border: 1px solid rgba(45, 212, 191, 0.08);
      top: 50%;
      left: 50%;
      transform: translate(-50%, -50%);
    }
    .hr-1 { width: 420px; height: 420px; }
    .hr-2 { width: 720px; height: 720px; }
    .hr-3 { width: 1050px; height: 1050px; }
    .hero-pill-badge {
      display: inline-flex;
      align-items: center;
      gap: 8px;
      background: rgba(15, 138, 119, 0.25);
      border: 1px solid rgba(45, 212, 191, 0.35);
      color: #99f6e4;
      font-size: 0.82rem;
      font-weight: 700;
      padding: 5px 14px;
      border-radius: 999px;
      margin-bottom: 12px;
    }
    .hero-pill-badge .dot { width: 8px; height: 8px; border-radius: 50%; background: #2dd4bf; }
    .hero-title {
      font-size: 2.15rem;
      font-weight: 800;
      letter-spacing: -0.025em;
      max-width: 820px;
      margin: 0 auto 8px;
      line-height: 1.2;
    }
    .hero-desc {
      font-size: 0.98rem;
      color: #cbd5e1;
      max-width: 660px;
      margin: 0 auto 20px;
    }
    .hero-search-wrap { max-width: 720px; margin: 0 auto; }
    .hero-search-bar {
      background: #ffffff;
      border-radius: 9999px;
      padding: 8px 8px 8px 20px;
      display: flex;
      align-items: center;
      gap: 12px;
      box-shadow: 0 20px 45px rgba(0, 0, 0, 0.25);
    }
    .hero-search-input {
      border: none;
      outline: none;
      flex: 1;
      font-size: 1rem;
      color: #0f172a;
      background: transparent;
      min-width: 0;
    }
    .btn-hero-search {
      background: var(--primary-color);
      color: #ffffff;
      border: none;
      border-radius: 9999px;
      padding: 12px 26px;
      font-weight: 700;
      font-size: 0.96rem;
      transition: background 0.15s ease;
      white-space: nowrap;
    }
    .btn-hero-search:hover { background: var(--primary-hover); }

    /* Stats (ditempatkan di bagian bawah setelah katalog) */
    .stat-section { margin-top: 8px; margin-bottom: 24px; }
    .stat-card {
      background: #ffffff;
      border: 1px solid var(--border-color);
      border-radius: 18px;
      padding: 20px 22px;
      display: flex;
      align-items: center;
      gap: 16px;
      box-shadow: 0 6px 20px rgba(15, 138, 119, 0.05);
      height: 100%;
    }
    .stat-icon-wrap {
      width: 52px;
      height: 52px;
      border-radius: 14px;
      display: flex;
      align-items: center;
      justify-content: center;
      flex-shrink: 0;
    }
    .stat-icon-blue { background: #e0f2fe; color: #0284c7; }
    .stat-icon-green { background: #dcfce7; color: #16a34a; }
    .stat-icon-teal { background: #ccfbf1; color: #0f8a77; }
    .stat-icon-amber { background: #fef3c7; color: #d97706; }
    .stat-label { font-size: 0.88rem; font-weight: 600; color: #64748b; }
    .stat-number { font-size: 1.9rem; font-weight: 800; color: #0f172a; line-height: 1.1; }

    /* Filter Panel & Form Controls (Menjembatani Hero Hijau & Grid Kartu) */
    .filter-panel {
      background: rgba(255, 255, 255, 0.96);
      backdrop-filter: blur(12px);
      border: 1px solid #cce3da;
      border-radius: 24px;
      padding: 22px 24px;
      margin-bottom: 28px;
      box-shadow: 0 18px 42px rgba(3, 43, 36, 0.10);
    }
    .filter-panel .form-select,
    .filter-panel .form-control {
      border-color: #d4e4dd;
      border-radius: 12px;
      min-height: 44px;
      background-color: #fbfdfc;
      color: var(--text-main);
      font-size: 0.94rem;
      transition: border-color 0.15s ease, box-shadow 0.15s ease;
    }
    .filter-panel .form-select:focus,
    .filter-panel .form-control:focus {
      border-color: var(--primary-color);
      background-color: #ffffff;
      box-shadow: 0 0 0 0.2rem rgba(15, 138, 119, 0.16);
    }
    .btn-filter-pill {
      border: 1.5px solid #d4e4dd;
      background: #f6faf8;
      color: #334155;
      font-weight: 700;
      font-size: 0.9rem;
      padding: 8px 18px;
      min-height: 40px;
      border-radius: 9999px;
      transition: all 0.18s ease;
    }
    .btn-filter-pill:hover { background: #e6f4ee; border-color: #a9d5c5; color: #0b5d4e; }
    .btn-filter-pill.active {
      background: var(--primary-color);
      border-color: var(--primary-color);
      color: #ffffff;
      box-shadow: 0 4px 12px rgba(15, 138, 119, 0.22);
    }
    .btn-create-report {
      background: var(--primary-color);
      color: #ffffff;
      font-weight: 700;
      font-size: 0.94rem;
      border-radius: 9999px;
      padding: 11px 22px;
      min-height: 44px;
      text-decoration: none;
      display: inline-flex;
      align-items: center;
      gap: 8px;
      box-shadow: 0 6px 16px rgba(15, 138, 119, 0.24);
      transition: background 0.18s ease, transform 0.18s ease, box-shadow 0.18s ease;
      white-space: nowrap;
    }
    .btn-create-report:hover {
      background: var(--primary-hover);
      color: #ffffff;
      transform: translateY(-1px);
      box-shadow: 0 8px 20px rgba(15, 138, 119, 0.28);
    }

    /* Catalog Item Cards (Soft Green Aesthetic & Non-Cropping Photo Stage) */
    .item-card {
      background: #ffffff;
      border: 1px solid #d8e8e2;
      border-radius: 20px;
      overflow: hidden;
      display: flex;
      flex-direction: column;
      height: 100%;
      box-shadow: 0 4px 18px rgba(15, 138, 119, 0.045);
      transition: transform 0.22s ease, box-shadow 0.22s ease, border-color 0.22s ease;
    }
    .item-card:hover {
      transform: translateY(-4px);
      border-color: #9dd4c2;
      box-shadow: 0 14px 30px rgba(15, 138, 119, 0.11);
    }
    .item-card-img-wrap {
      width: 100%;
      aspect-ratio: 4 / 3;
      position: relative;
      background: linear-gradient(180deg, #f3f8f6 0%, #eaf2ef 100%);
      padding: 12px;
      display: flex;
      align-items: center;
      justify-content: center;
      border-bottom: 1px solid #e3efe9;
      overflow: hidden;
    }
    .item-card-img {
      width: 100%;
      height: 100%;
      object-fit: contain;
      border-radius: 10px;
      transition: transform 0.28s cubic-bezier(0.22, 1, 0.36, 1);
    }
    .item-card:hover .item-card-img { transform: scale(1.025); }

    /* Badge Jenis Barang di Sudut Foto (1 Badge Rapi + Ikon/Dot) */
    .badge-jenis-pill {
      position: absolute;
      top: 10px;
      left: 10px;
      font-size: 0.72rem;
      font-weight: 800;
      letter-spacing: 0.03em;
      padding: 5px 11px;
      border-radius: 9999px;
      text-transform: uppercase;
      z-index: 2;
      display: inline-flex;
      align-items: center;
      gap: 6px;
      backdrop-filter: blur(8px);
      box-shadow: 0 2px 8px rgba(15, 23, 42, 0.08);
    }
    .badge-jenis-pill .status-dot { width: 7px; height: 7px; border-radius: 50%; flex-shrink: 0; }
    .badge-corner-temuan { background: rgba(236, 253, 245, 0.94); color: #065f46; border: 1px solid #a7f3d0; }
    .badge-corner-temuan .status-dot { background: #10b981; }
    .badge-corner-hilang { background: rgba(254, 242, 242, 0.94); color: #991b1b; border: 1px solid #fecaca; }
    .badge-corner-hilang .status-dot { background: #ef4444; }

    .item-card-body { padding: 16px 18px 18px; display: flex; flex-direction: column; flex-grow: 1; }
    .item-card-tags {
      display: flex;
      align-items: center;
      justify-content: space-between;
      gap: 8px;
      flex-wrap: wrap;
      margin-bottom: 10px;
    }
    .item-cat-pill {
      display: inline-block;
      font-size: 0.74rem;
      font-weight: 700;
      color: #0b6e5e;
      background: #edf7f3;
      border: 1px solid #cce6dc;
      padding: 3px 10px;
      border-radius: 999px;
      max-width: 145px;
      white-space: nowrap;
      overflow: hidden;
      text-overflow: ellipsis;
    }

    /* Status Barang Aksesibel (Warna Lembut + Dot + Teks Jelas) */
    .item-status-badge {
      display: inline-flex;
      align-items: center;
      gap: 5px;
      font-size: 0.73rem;
      font-weight: 700;
      padding: 3px 10px;
      border-radius: 999px;
      white-space: nowrap;
    }
    .item-status-badge .dot { width: 6px; height: 6px; border-radius: 50%; flex-shrink: 0; }
    .status-aktif { background: #e9f6f3; color: #0f766e; border: 1px solid #bfe3da; }
    .status-aktif .dot { background: #14b8a6; }
    .status-cocok { background: #fffbeb; color: #b45309; border: 1px solid #fde68a; }
    .status-cocok .dot { background: #f59e0b; }
    .status-dikembalikan { background: #dcfce7; color: #15803d; border: 1px solid #9be7b5; }
    .status-dikembalikan .dot { background: #16a34a; }
    .status-menunggu { background: #fefce8; color: #854d0e; border: 1px solid #fef08a; }
    .status-menunggu .dot { background: #eab308; }
    .status-ditutup { background: #f1f5f9; color: #475569; border: 1px solid #cbd5e1; }
    .status-ditutup .dot { background: #64748b; }

    .item-title {
      font-size: 1.06rem;
      font-weight: 700;
      color: #0f172a;
      margin-bottom: 6px;
      line-height: 1.35;
      display: -webkit-box;
      -webkit-line-clamp: 1;
      -webkit-box-orient: vertical;
      overflow: hidden;
    }
    .item-desc-short {
      font-size: 0.87rem;
      color: #64748b;
      margin-bottom: 12px;
      line-height: 1.48;
      display: -webkit-box;
      -webkit-line-clamp: 2;
      -webkit-box-orient: vertical;
      overflow: hidden;
      min-height: 2.58rem;
    }
    .item-meta-group {
      background: #f8fbf9;
      border: 1px solid #e7f1ed;
      border-radius: 12px;
      padding: 8px 11px;
      margin-bottom: 14px;
    }
    .item-meta-row {
      display: flex;
      align-items: center;
      gap: 7px;
      font-size: 0.83rem;
      color: #475569;
      line-height: 1.4;
    }
    .item-meta-row + .item-meta-row { margin-top: 4px; }
    .item-meta-row svg { flex-shrink: 0; color: #0f8a77; }

    .btn-item-detail {
      background: var(--primary-soft);
      color: #0a6859;
      font-weight: 700;
      font-size: 0.9rem;
      border-radius: 12px;
      min-height: 44px;
      padding: 10px 16px;
      text-align: center;
      text-decoration: none;
      display: flex;
      align-items: center;
      justify-content: center;
      gap: 8px;
      border: 1px solid var(--primary-soft-border);
      transition: background 0.18s ease, color 0.18s ease, border-color 0.18s ease, transform 0.18s ease;
    }
    .btn-item-detail .arrow-icon { transition: transform 0.18s ease; }
    .btn-item-detail:hover {
      background: var(--primary-color);
      color: #ffffff;
      border-color: var(--primary-color);
    }
    .btn-item-detail:hover .arrow-icon { transform: translateX(3px); }

    .live-status-pill {
      display: inline-flex; align-items: center; gap: 8px; padding: 6px 14px; border-radius: 999px;
      background: #ecfdf5; color: #065f46; font-weight: 700; font-size: 0.85rem; border: 1px solid #a7f3d0;
    }
    .pulsing-dot { width: 9px; height: 9px; border-radius: 50%; background: #10b981; animation: pulseDot 2s infinite; }
    @keyframes pulseDot {
      0% { transform: scale(0.95); box-shadow: 0 0 0 0 rgba(16, 185, 129, 0.7); }
      70% { transform: scale(1); box-shadow: 0 0 0 7px rgba(16, 185, 129, 0); }
      100% { transform: scale(0.95); box-shadow: 0 0 0 0 rgba(16, 185, 129, 0); }
    }
    .page-btn {
      min-width: 40px; height: 40px; border-radius: 10px; border: 1px solid #d4e4dd;
      background: #ffffff; color: #0f172a; font-weight: 700; cursor: pointer; transition: all 0.15s ease;
    }
    .page-btn:hover { background: #edf7f3; border-color: #9dd4c2; }
    .page-btn.active { background: var(--primary-color); color: #ffffff; border-color: var(--primary-color); }

    @media (prefers-reduced-motion: reduce) {
      .item-card, .item-card-img, .btn-item-detail, .btn-create-report, .pulsing-dot {
        transition: none !important;
        animation: none !important;
        transform: none !important;
      }
    }

    /* Footer */
    .footer-custom { background-color: var(--footer-navy); color: #94a3b8; padding: 56px 0 32px; margin-top: auto; }
    .footer-brand-title { font-size: 1.45rem; font-weight: 800; color: #ffffff; }
    .footer-col-title { font-size: 1.05rem; font-weight: 700; color: #ffffff; margin-bottom: 14px; }
    .footer-links { list-style: none; padding: 0; margin: 0; }
    .footer-links li { margin-bottom: 10px; }
    .footer-links a { color: #94a3b8; text-decoration: none; font-size: 0.94rem; }
    .footer-links a:hover { color: #ffffff; }
    .footer-divider { border-top: 1px solid rgba(255, 255, 255, 0.1); margin: 36px 0 24px; }

    @media (max-width: 768px) {
      .hero-title { font-size: 1.65rem; }
      .hero-banner { padding: 28px 16px 58px; }
      .catalog-bridge-wrap { margin-top: -32px; }
      .hero-search-bar { flex-direction: column; border-radius: 18px; padding: 12px; }
      .btn-hero-search { width: 100%; }
    }
  </style>

  <script src="assets/js/config.js?v=3.2"></script>
  <script src="assets/js/notifications.js?v=3.2"></script>
</head>
<body>

  <!-- Top Navbar Publik -->
  <header class="navbar-custom">
    <div class="navbar-container">
      <a href="index.php" class="d-flex align-items-center gap-3 text-decoration-none">
        <div class="brand-logo-badge">
          <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.3" stroke-linecap="round" stroke-linejoin="round">
            <path d="M21 16V8a2 2 0 0 0-1-1.73l-7-4a2 2 0 0 0-2 0l-7 4A2 2 0 0 0 3 8v8a2 2 0 0 0 1 1.73l7 4a2 2 0 0 0 2 0l7-4A2 2 0 0 0 21 16z"></path>
            <polyline points="3.27 6.96 12 12.01 20.73 6.96"></polyline>
            <line x1="12" y1="22.08" x2="12" y2="12"></line>
          </svg>
        </div>
        <div class="d-flex align-items-center gap-2">
          <span class="brand-title">FoundIt!</span>
          <span class="brand-campus-badge">Polibatam</span>
        </div>
      </a>

      <nav class="d-none d-lg-flex align-items-center gap-3">
        <a href="index.php" class="nav-link-custom active">Katalog Barang</a>
        <a href="daftar_laporan.php" class="nav-link-custom">Tampilan Tabel</a>
        <a href="tentang.php" class="nav-link-custom">Tentang</a>
      </nav>

      <div class="d-flex align-items-center gap-2">
        <div class="btn-notification" title="Notifikasi &amp; Status Laporan">
          <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
            <path d="M18 8A6 6 0 0 0 6 8c0 7-3 9-3 9h18s-3-2-3-9"></path>
            <path d="M13.73 21a2 2 0 0 1-3.46 0"></path>
          </svg>
        </div>
        <a href="admin/login_admin.php" class="btn-admin-portal">
          <svg width="17" height="17" viewBox="0 0 24 24" fill="none" aria-hidden="true">
            <rect x="3" y="5" width="18" height="14" rx="3.5" stroke="currentColor" stroke-width="2.1"/>
            <circle cx="8.5" cy="12" r="2.1" fill="currentColor"/>
            <path d="M13 10.5h4.5M13 13.8h3" stroke="currentColor" stroke-width="2" stroke-linecap="round"/>
          </svg>
          <span>Portal Admin</span>
        </a>
      </div>
    </div>
  </header>

  <!-- Navigasi Mobile Responsif -->
  <nav class="d-flex d-lg-none bg-white border-bottom px-3 py-2 gap-3 overflow-auto" aria-label="Navigasi mobile">
    <a href="index.php" class="nav-link-custom active flex-shrink-0" style="font-size: 0.9rem;">Katalog Barang</a>
    <a href="daftar_laporan.php" class="nav-link-custom flex-shrink-0" style="font-size: 0.9rem;">Tampilan Tabel</a>
    <a href="tentang.php" class="nav-link-custom flex-shrink-0" style="font-size: 0.9rem;">Tentang</a>
  </nav>

  <!-- Bagian Atas: Hero Search Hijau Khas FoundIt! -->
  <section class="hero-banner">
    <div class="hero-rings">
      <div class="hero-ring-circle hr-1"></div>
      <div class="hero-ring-circle hr-2"></div>
      <div class="hero-ring-circle hr-3"></div>
    </div>
    <div class="container position-relative" style="z-index: 5;">
      <div class="hero-pill-badge">
        <span class="dot"></span>
        <span>Katalog Publik Resmi Politeknik Negeri Batam &middot; Tanpa Login</span>
      </div>
      <h1 class="hero-title">Temukan Barang Hilang &amp; Temuan Kampus</h1>
      <p class="hero-desc">
        Telusuri katalog barang terverifikasi Posko K3 Polibatam dan ajukan klaim secara langsung tanpa login.
      </p>
      <div class="hero-search-wrap">
        <form class="hero-search-bar" onsubmit="event.preventDefault(); applyHeroSearch();">
          <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="#64748b" stroke-width="2.3" stroke-linecap="round" stroke-linejoin="round" class="flex-shrink-0">
            <circle cx="11" cy="11" r="8"></circle>
            <line x1="21" y1="21" x2="16.65" y2="16.65"></line>
          </svg>
          <input type="text" id="heroSearchInput" class="hero-search-input" placeholder="Cari nama barang, kategori, ciri, atau lokasi kampus..." oninput="applyCatalogFilters()" autocomplete="off" />
          <button type="submit" class="btn-hero-search">Cari di Katalog</button>
        </form>
      </div>
    </div>
  </section>

  <!-- BAGIAN UTAMA: Latar Menyatu dari Hero Hijau ke Grid Kartu Katalog -->
  <div class="catalog-canvas">
  <main id="katalogSection" class="custom-container pb-5">
    <div class="catalog-bridge-wrap">
      <!-- Panel Kontrol Katalog Terpadu -->
      <div class="filter-panel">
        <div class="d-flex flex-wrap justify-content-between align-items-center gap-3 pb-3 mb-3 border-bottom" style="border-color: #e4f0eb !important;">
          <div>
            <h2 class="h4 fw-bold text-dark mb-1">Katalog Barang Kampus</h2>
            <p class="text-muted small mb-0">Menampilkan laporan barang hilang dan temuan yang telah diverifikasi Posko K3 Polibatam.</p>
          </div>
          <div class="flex-shrink-0">
            <!-- Satu-satunya Tombol Utama Laporkan Barang pada Beranda -->
            <a href="laporkan_barang.php" class="btn-create-report">
              <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><line x1="12" y1="5" x2="12" y2="19"></line><line x1="5" y1="12" x2="19" y2="12"></line></svg>
              <span>Laporkan Barang</span>
            </a>
          </div>
        </div>

        <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-3">
          <div class="d-flex flex-wrap gap-2">
            <button type="button" class="btn-filter-pill active" onclick="setJenisFilter('semua', this)">Semua Barang</button>
            <button type="button" class="btn-filter-pill" onclick="setJenisFilter('temuan', this)">Ditemukan</button>
            <button type="button" class="btn-filter-pill" onclick="setJenisFilter('hilang', this)">Hilang</button>
          </div>
          <div class="small text-muted fw-semibold" id="catalogResultCount">Memuat katalog...</div>
        </div>

        <div class="row g-2 align-items-end">
          <div class="col-lg-5 col-md-5">
            <label for="filterKategori" class="form-label small fw-bold text-secondary mb-1">Kategori Barang</label>
            <select id="filterKategori" class="form-select" onchange="applyCatalogFilters()">
              <option value="semua">Semua Kategori</option>
            </select>
          </div>
          <div class="col-lg-5 col-md-5">
            <label for="filterStatus" class="form-label small fw-bold text-secondary mb-1">Status Barang</label>
            <select id="filterStatus" class="form-select" onchange="applyCatalogFilters()">
              <option value="semua">Semua Status</option>
              <option value="aktif">Aktif</option>
              <option value="cocok/ditemukan">Dalam Klaim</option>
              <option value="dikembalikan">Dikembalikan</option>
              <option value="ditutup">Ditutup</option>
            </select>
          </div>
          <div class="col-lg-2 col-md-2">
            <button type="button" class="btn btn-outline-secondary w-100 fw-semibold" style="min-height: 44px; border-radius: 12px;" onclick="resetCatalogFilters()">Reset Filter</button>
          </div>
        </div>
      </div>
    </div>

    <!-- Grid Kartu Barang -->
    <div class="row row-cols-1 row-cols-sm-2 row-cols-lg-4 g-4" id="gridKatalogBarang">
      <div class="col-12 text-center py-5 text-muted">Memuat katalog barang dari MySQL...</div>
    </div>

    <!-- Pagination -->
    <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mt-4" id="catalogPaginationWrap">
      <div class="small text-muted fw-semibold" id="paginationInfo"></div>
      <div class="d-flex gap-1" id="paginationControls"></div>
    </div>

    <!-- BAGIAN BAWAH: Statistik, Pantauan Kampus, dan Info Posko K3 -->
    <section class="mt-5 pt-4 border-top">
      <div class="mb-3">
        <h2 class="h5 fw-bold text-dark mb-1">Ringkasan Aktivitas &amp; Pantauan Kampus</h2>
        <p class="text-muted small mb-0">Data statistik terkini barang temuan, pengembalian, dan area kampus yang sering kehilangan barang.</p>
      </div>

      <!-- 4 Stat Cards -->
      <div class="stat-section">
        <div class="row g-3 g-lg-4">
          <div class="col-xl-3 col-md-6 col-sm-6">
            <div class="stat-card">
              <div class="stat-icon-wrap stat-icon-blue">
                <svg width="26" height="26" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"></path><polyline points="14 2 14 8 20 8"></polyline></svg>
              </div>
              <div>
                <div class="stat-label">Katalog Dipublikasikan</div>
                <div class="stat-number" id="statTotalPublik">0</div>
              </div>
            </div>
          </div>
          <div class="col-xl-3 col-md-6 col-sm-6">
            <div class="stat-card">
              <div class="stat-icon-wrap stat-icon-green">
                <svg width="26" height="26" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"><path d="M22 11.08V12a10 10 0 1 1-5.93-9.14"></path><polyline points="22 4 12 14.01 9 11.01"></polyline></svg>
              </div>
              <div>
                <div class="stat-label">Barang Ditemukan</div>
                <div class="stat-number" id="statBarangDitemukan">0</div>
              </div>
            </div>
          </div>
          <div class="col-xl-3 col-md-6 col-sm-6">
            <div class="stat-card">
              <div class="stat-icon-wrap stat-icon-teal">
                <svg width="26" height="26" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="8" r="6"></circle><path d="M15.477 12.89 17 22l-5-3-5 3 1.523-9.11"></path></svg>
              </div>
              <div>
                <div class="stat-label">Sudah Dikembalikan</div>
                <div class="stat-number" id="statBarangDikembalikan">0</div>
              </div>
            </div>
          </div>
          <div class="col-xl-3 col-md-6 col-sm-6">
            <div class="stat-card">
              <div class="stat-icon-wrap stat-icon-amber">
                <svg width="26" height="26" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="10"></circle><polyline points="12 6 12 12 16 14"></polyline></svg>
              </div>
              <div>
                <div class="stat-label">Dalam Proses Klaim</div>
                <div class="stat-number" id="statDalamKlaim">0</div>
              </div>
            </div>
          </div>
        </div>
      </div>

      <!-- Pantauan Kampus yang Sering Hilang -->
      <div class="mb-4">
        <div class="p-3 p-md-4 rounded-4 border shadow-sm" style="background: linear-gradient(135deg, #f0fdf9 0%, #ffffff 65%, #fff7ed 100%); border-color: #cbd5e1 !important;">
          <div class="row align-items-center g-3">
            <div class="col-lg-8">
              <div class="d-flex align-items-start gap-3">
                <div class="p-2 rounded-3 bg-danger bg-opacity-10 text-danger flex-shrink-0 mt-1">
                  <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.3" stroke-linecap="round" stroke-linejoin="round"><path d="M20 10c0 6-8 12-8 12s-8-6-8-12a8 8 0 0 1 16 0Z"></path><circle cx="12" cy="10" r="3"></circle></svg>
                </div>
                <div>
                  <h3 class="h6 fw-bold text-dark mb-1">Pantauan Kampus yang Sering Hilang</h3>
                  <p class="text-secondary small mb-0" id="hotspotSummaryText">Memuat ringkasan hotspot area Polibatam dari database...</p>
                </div>
              </div>
            </div>
            <div class="col-lg-4">
              <div class="p-3 bg-white rounded-3 border" id="hotspotBarsWrap">
                <div class="small text-muted">Menghitung statistik lokasi...</div>
              </div>
            </div>
          </div>
        </div>
      </div>

      <!-- Banner Posko Fisik K3 -->
      <div class="p-4 p-lg-5 rounded-4 border shadow-sm bg-white">
        <div class="row g-4 align-items-center">
          <div class="col-lg-8">
            <div class="d-flex align-items-center gap-2 mb-3">
              <span class="live-status-pill">
                <span class="pulsing-dot"></span>
                <span>Posko K3 Polibatam (08.00 – 16.00 WIB)</span>
              </span>
            </div>
            <h3 class="h4 fw-bold text-dark mb-2">Pusat Verifikasi &amp; Serah Terima Barang Kampus</h3>
            <p class="text-muted mb-0">
              Seluruh laporan mahasiswa diverifikasi oleh petugas sebelum dipublikasikan. Pengambilan barang temuan dilakukan langsung di Ruang K3 &amp; Satpam Gedung Utama Lantai 1 dengan membawa identitas resmi.
            </p>
          </div>
          <div class="col-lg-4 text-lg-end">
            <a href="tentang.php" class="btn fw-bold py-3 px-4 text-white shadow-sm w-100" style="background: #0f8a77; border-radius: 12px;">
              Pelajari Alur &amp; SOP Posko K3 &rarr;
            </a>
          </div>
        </div>
      </div>
    </section>
  </main>
  </div>

  <!-- Footer -->
  <footer class="footer-custom">
    <div class="custom-container">
      <div class="row g-4 justify-content-between">
        <div class="col-lg-4 col-md-6">
          <div class="d-flex align-items-center gap-2 mb-3">
            <div class="brand-logo-badge" style="background-color: var(--primary-mint); color: #032b24;">
              <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><path d="M21 16V8a2 2 0 0 0-1-1.73l-7-4a2 2 0 0 0-2 0l-7 4A2 2 0 0 0 3 8v8a2 2 0 0 0 1 1.73l7 4a2 2 0 0 0 2 0l7-4A2 2 0 0 0 21 16z"></path><polyline points="3.27 6.96 12 12.01 20.73 6.96"></polyline><line x1="12" y1="22.08" x2="12" y2="12"></line></svg>
            </div>
            <span class="footer-brand-title">FoundIt! Polibatam</span>
          </div>
          <p class="small mb-0">Platform resmi pelaporan barang hilang &amp; temuan sivitas Politeknik Negeri Batam.</p>
        </div>
        <div class="col-lg-2 col-md-6 col-6">
          <div class="footer-col-title">Navigasi</div>
          <ul class="footer-links">
            <li><a href="index.php">Katalog Barang</a></li>
            <li><a href="daftar_laporan.php">Tampilan Tabel</a></li>
            <li><a href="tentang.php">Tentang</a></li>
          </ul>
        </div>
        <div class="col-lg-3 col-md-6 col-6">
          <div class="footer-col-title">Bantuan &amp; Layanan</div>
          <ul class="footer-links">
            <li><a href="cek_laporan.php">Cek Status Laporan Saya</a></li>
            <li><a href="tentang.php">Panduan Klaim Barang</a></li>
            <li><a href="tentang.php">Posko K3 Gedung Utama</a></li>
            <li><a href="admin/login_admin.php">Login Petugas / Admin</a></li>
          </ul>
        </div>
      </div>
      <div class="footer-divider"></div>
      <div class="d-flex flex-wrap justify-content-between small">
        <span>FoundIt! 2026 - Politeknik Negeri Batam.</span>
        <span>Jl. Ahmad Yani, Batam Kota, Batam</span>
      </div>
    </div>
  </footer>

  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
  <script>
    let allCatalogItems = [];
    let filteredItems = [];
    let activeJenis = 'semua';
    let currentPage = 1;
    const perPage = 8;

    async function loadCatalog() {
      try {
        const res = await apiFetch('katalog.php', { method: 'GET' });
        allCatalogItems = res.data || [];
        const stats = res.stats || {};

        document.getElementById('statTotalPublik').textContent = stats.total_publikasi ?? allCatalogItems.length;
        document.getElementById('statBarangDitemukan').textContent = stats.ditemukan ?? 0;
        document.getElementById('statBarangDikembalikan').textContent = stats.dikembalikan ?? 0;
        document.getElementById('statDalamKlaim').textContent = stats.dalam_klaim ?? 0;

        populateCategories(res.categories || []);
        renderHotspots(res.hotspots || {}, stats.total_publikasi || allCatalogItems.length);
        applyCatalogFilters();
      } catch (err) {
        console.error(err);
        document.getElementById('gridKatalogBarang').innerHTML = `
          <div class="col-12">
            <div class="alert alert-danger rounded-4 p-4">
              <strong>Gagal memuat katalog dari MySQL:</strong> ${escapeHtml(err.message)}
            </div>
          </div>
        `;
      }
    }

    function populateCategories(categories) {
      const select = document.getElementById('filterKategori');
      const currentVal = select.value;
      select.innerHTML = '<option value="semua">Semua Kategori</option>' +
        categories.map(c => `<option value="${escapeHtml(c.nama)}">${escapeHtml(c.nama)}</option>`).join('');
      if (currentVal) select.value = currentVal;
    }

    function renderHotspots(hotspots, total) {
      const denom = total > 0 ? total : 1;
      const entries = Object.entries(hotspots).sort((a, b) => b[1] - a[1]);
      if (entries.length === 0) return;

      const top = entries[0];
      const topPct = Math.round((top[1] / denom) * 100);
      document.getElementById('hotspotSummaryText').innerHTML =
        `Berdasarkan data katalog terpublikasi saat ini, titik kejadian terbanyak berada di <strong class="text-danger">${escapeHtml(top[0])} (${topPct}%)</strong>. Harap selalu periksa kembali barang bawaan Anda sebelum meninggalkan area kampus.`;

      const bars = entries.slice(0, 2).map(([name, cnt], idx) => {
        const pct = Math.round((cnt / denom) * 100);
        const barColor = idx === 0 ? 'bg-danger' : 'bg-success';
        return `
          <div class="d-flex justify-content-between text-secondary small mb-1">
            <span>${escapeHtml(name)}</span>
            <strong>${cnt} (${pct}%)</strong>
          </div>
          <div class="progress ${idx === 0 ? 'mb-2' : ''}" style="height: 8px;">
            <div class="progress-bar ${barColor}" style="width: ${pct}%;"></div>
          </div>
        `;
      }).join('');
      document.getElementById('hotspotBarsWrap').innerHTML = bars;
    }

    function applyHeroSearch() {
      applyCatalogFilters();
      document.getElementById('katalogSection').scrollIntoView({ behavior: 'smooth' });
    }

    function setJenisFilter(jenis, btn) {
      activeJenis = jenis;
      document.querySelectorAll('.btn-filter-pill').forEach(b => b.classList.remove('active'));
      if (btn) btn.classList.add('active');
      applyCatalogFilters();
    }

    function applyCatalogFilters() {
      const q = document.getElementById('heroSearchInput').value.toLowerCase().trim();
      const kat = document.getElementById('filterKategori').value;
      const sta = document.getElementById('filterStatus').value;

      filteredItems = allCatalogItems.filter(it => {
        const matchJenis = activeJenis === 'semua' || (it.jenis || '').toLowerCase() === activeJenis;
        const matchQ = !q ||
          (it.nama_barang || '').toLowerCase().includes(q) ||
          (it.deskripsi || '').toLowerCase().includes(q) ||
          (it.lokasi || '').toLowerCase().includes(q) ||
          (it.kategori || '').toLowerCase().includes(q);
        const matchKat = kat === 'semua' || (it.kategori || '').toLowerCase() === kat.toLowerCase();
        const matchSta = sta === 'semua' || normalizeStatus(it.status) === sta.toLowerCase();
        return matchJenis && matchQ && matchKat && matchSta;
      });

      currentPage = 1;
      renderCatalogGrid();
    }

    function resetCatalogFilters() {
      document.getElementById('heroSearchInput').value = '';
      document.getElementById('filterKategori').value = 'semua';
      document.getElementById('filterStatus').value = 'semua';
      activeJenis = 'semua';
      document.querySelectorAll('.btn-filter-pill').forEach((b, i) => b.classList.toggle('active', i === 0));
      applyCatalogFilters();
    }

    function renderCatalogGrid() {
      const container = document.getElementById('gridKatalogBarang');
      const countEl = document.getElementById('catalogResultCount');
      countEl.textContent = `${filteredItems.length} barang ditemukan`;

      if (filteredItems.length === 0) {
        container.innerHTML = `
          <div class="col-12">
            <div class="bg-white border rounded-4 p-5 text-center">
              <h5 class="fw-bold text-dark mb-2">Belum Ada Barang yang Sesuai</h5>
              <p class="text-muted mb-3">Tidak ditemukan barang pada katalog dengan kriteria pencarian saat ini.</p>
              <div class="d-flex justify-content-center">
                <button type="button" class="btn btn-outline-secondary rounded-pill px-4" onclick="resetCatalogFilters()">Reset Filter</button>
              </div>
            </div>
          </div>
        `;
        document.getElementById('paginationInfo').textContent = 'Menampilkan 0 barang';
        document.getElementById('paginationControls').innerHTML = '';
        return;
      }

      const totalPages = Math.ceil(filteredItems.length / perPage);
      const start = (currentPage - 1) * perPage;
      const end = Math.min(start + perPage, filteredItems.length);
      const pageItems = filteredItems.slice(start, end);

      container.innerHTML = pageItems.map(item => {
        const isTemuan = (item.jenis || '').toLowerCase() === 'temuan';
        const jenisText = isTemuan ? 'Ditemukan' : 'Hilang';
        const jenisClass = isTemuan ? 'badge-corner-temuan' : 'badge-corner-hilang';
        const normStatus = normalizeStatus(item.status);

        let statusBadge = '<span class="item-status-badge status-aktif"><span class="dot"></span><span>Aktif</span></span>';
        if ((item.verifikasi_status || '').toLowerCase() === 'menunggu') {
          statusBadge = '<span class="item-status-badge status-menunggu"><span class="dot"></span><span>Menunggu Verifikasi</span></span>';
        } else if (normStatus === 'cocok/ditemukan') {
          statusBadge = '<span class="item-status-badge status-cocok"><span class="dot"></span><span>Dalam Klaim</span></span>';
        } else if (normStatus === 'dikembalikan') {
          statusBadge = '<span class="item-status-badge status-dikembalikan"><span class="dot"></span><span>Dikembalikan</span></span>';
        } else if (normStatus === 'ditutup') {
          statusBadge = '<span class="item-status-badge status-ditutup"><span class="dot"></span><span>Ditutup</span></span>';
        }

        const imgSrc = getItemImageSrc(item);
        return `
          <div class="col">
            <article class="item-card">
              <div class="item-card-img-wrap">
                <span class="badge-jenis-pill ${jenisClass}">
                  <span class="status-dot"></span>
                  <span>${jenisText}</span>
                </span>
                <img src="${escapeHtml(imgSrc)}" alt="${escapeHtml(item.nama_barang)}" class="item-card-img" loading="lazy" onerror="this.src='assets/images/default_item.svg'" />
              </div>
              <div class="item-card-body">
                <div class="item-card-tags">
                  <span class="item-cat-pill" title="${escapeHtml(item.kategori || 'Lain-lain')}">${escapeHtml(item.kategori || 'Lain-lain')}</span>
                  ${statusBadge}
                </div>
                <h3 class="item-title" title="${escapeHtml(item.nama_barang)}">${escapeHtml(item.nama_barang)}</h3>
                <p class="item-desc-short">${escapeHtml(item.deskripsi || '-')}</p>
                <div class="item-meta-group">
                  <div class="item-meta-row" title="${escapeHtml(item.lokasi)}">
                    <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.1" aria-hidden="true"><path d="M21 10c0 7-9 13-9 13s-9-6-9-13a9 9 0 0 1 18 0z"></path><circle cx="12" cy="10" r="3"></circle></svg>
                    <span class="text-truncate">${escapeHtml(item.lokasi || '-')}</span>
                  </div>
                  <div class="item-meta-row">
                    <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.1" aria-hidden="true"><rect x="3" y="4" width="18" height="18" rx="2" ry="2"></rect><line x1="16" y1="2" x2="16" y2="6"></line><line x1="8" y1="2" x2="8" y2="6"></line><line x1="3" y1="10" x2="21" y2="10"></line></svg>
                    <span>${escapeHtml(item.tanggal || '-')}</span>
                  </div>
                </div>
                <div class="mt-auto">
                  <a href="detail_barang.php?id=${item.id}" class="btn-item-detail">
                    <span>Lihat Detail Barang</span>
                    <span class="arrow-icon" aria-hidden="true">&rarr;</span>
                  </a>
                </div>
              </div>
            </article>
          </div>
        `;
      }).join('');

      document.getElementById('paginationInfo').textContent = `Menampilkan ${start + 1} - ${end} dari ${filteredItems.length} barang`;
      renderPagination(totalPages);
    }

    function renderPagination(totalPages) {
      const controls = document.getElementById('paginationControls');
      if (totalPages <= 1) { controls.innerHTML = ''; return; }
      let html = `<button class="btn btn-sm btn-outline-secondary" ${currentPage === 1 ? 'disabled' : ''} onclick="goToPage(${currentPage - 1})">Sebelumnya</button>`;
      for (let i = 1; i <= totalPages; i++) {
        html += `<button class="page-btn ${i === currentPage ? 'active' : ''}" onclick="goToPage(${i})">${i}</button>`;
      }
      html += `<button class="btn btn-sm btn-outline-secondary" ${currentPage === totalPages ? 'disabled' : ''} onclick="goToPage(${currentPage + 1})">Berikutnya</button>`;
      controls.innerHTML = html;
    }

    function goToPage(page) {
      currentPage = page;
      renderCatalogGrid();
      document.getElementById('katalogSection').scrollIntoView({ behavior: 'smooth' });
    }

    loadCatalog();
  </script>
</body>
</html>
