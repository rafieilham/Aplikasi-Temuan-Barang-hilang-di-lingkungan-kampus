<?php
require_once __DIR__ . '/api/helpers.php';
$appConfig = require __DIR__ . '/api/config.php';
?>
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>Cek Status Laporan - FoundIt! Polibatam</title>

  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet" />
  <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet" />

  <style>
    :root {
      --primary-color: #0f8a77;
      --primary-hover: #0c7262;
      --primary-soft: #eaf6f1;
      --bg-page: #f4f8f6;
      --border-color: #d7e7e1;
      --text-main: #0f172a;
      --text-muted: #64748b;
      --footer-navy: #0b1329;
    }
    * { box-sizing: border-box; }
    html { font-size: 16.5px; }
    body {
      font-family: 'Plus Jakarta Sans', 'Inter', sans-serif;
      background-color: var(--bg-page);
      color: var(--text-main);
      min-height: 100vh;
      display: flex;
      flex-direction: column;
      margin: 0;
    }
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
      max-width: 1320px;
      margin: 0 auto;
      padding: 0 20px;
      display: flex;
      align-items: center;
      justify-content: space-between;
      gap: 16px;
    }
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
      background-color: #e6f4ea; color: #0f8a77; font-size: 0.72rem; font-weight: 800;
      padding: 3px 10px; border-radius: 9999px; text-transform: uppercase; letter-spacing: 0.04em;
    }
    .nav-link-custom {
      color: #475569; font-weight: 600; font-size: 0.96rem; text-decoration: none;
      padding: 8px 10px; position: relative; transition: color 0.15s ease;
    }
    .nav-link-custom:hover, .nav-link-custom.active { color: var(--primary-color); }
    .btn-notification {
      width: 40px; height: 40px; border-radius: 50%; background-color: #f8fafc;
      border: 1px solid #e2e8f0; color: #475569; display: inline-flex; align-items: center; justify-content: center; cursor: pointer;
    }
    .panel-card {
      background: #ffffff;
      border: 1px solid var(--border-color);
      border-radius: 20px;
      padding: 26px;
      box-shadow: 0 8px 26px rgba(15, 138, 119, 0.05);
    }
    .form-control:focus {
      border-color: var(--primary-color);
      box-shadow: 0 0 0 0.2rem rgba(15, 138, 119, 0.16);
    }
    .btn-emerald {
      background: var(--primary-color);
      color: #ffffff;
      font-weight: 700;
      border: none;
      border-radius: 12px;
      min-height: 46px;
      padding: 10px 22px;
    }
    .btn-emerald:hover { background: var(--primary-hover); color: #ffffff; }
    .track-photo-box {
      width: 100%;
      aspect-ratio: 4 / 3;
      background: linear-gradient(180deg, #f3f8f6 0%, #eaf2ef 100%);
      border: 1px solid #d7e7e1;
      border-radius: 16px;
      padding: 12px;
      display: flex;
      align-items: center;
      justify-content: center;
    }
    .track-photo-box img {
      width: 100%;
      height: 100%;
      object-fit: contain;
      border-radius: 10px;
    }
    .timeline-step {
      display: flex;
      gap: 14px;
      padding: 14px 16px;
      border-radius: 14px;
      border: 1px solid #e2eee9;
      background: #fbfdfc;
    }
    .timeline-step.step-done { background: #effaf5; border-color: #bfe4d5; }
    .timeline-step.step-wait { background: #fffbeb; border-color: #fde68a; }
    .timeline-step.step-reject { background: #fef2f2; border-color: #fecaca; }
    .step-badge-num {
      width: 30px; height: 30px; border-radius: 50%; display: inline-flex; align-items: center; justify-content: center;
      font-weight: 800; font-size: 0.85rem; flex-shrink: 0;
    }
    .footer-custom { background-color: var(--footer-navy); color: #94a3b8; padding: 36px 0 24px; margin-top: auto; }
  </style>

  <script src="assets/js/config.js?v=3.2"></script>
  <script src="assets/js/notifications.js?v=3.2"></script>
</head>
<body>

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
        <a href="index.php" class="nav-link-custom">Katalog Barang</a>
        <a href="daftar_laporan.php" class="nav-link-custom">Tampilan Tabel</a>
        <a href="laporkan_barang.php" class="nav-link-custom">Laporkan Barang</a>
        <a href="tentang.php" class="nav-link-custom">Tentang</a>
      </nav>

      <div class="d-flex align-items-center gap-2">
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

  <main class="container py-4 py-lg-5" style="max-width: 1040px;">
    <nav class="small text-muted mb-3">
      <a href="index.php" class="text-decoration-none text-muted">Katalog Barang</a> &rsaquo;
      <strong class="text-dark">Cek Status &amp; Hasil Laporan</strong>
    </nav>

    <div class="mb-4">
      <h1 class="h3 fw-bold text-dark mb-1">Cek Status &amp; Hasil Laporan Saya</h1>
      <p class="text-muted mb-0">Pantau apakah laporan Anda sudah di-ACC Admin/Posko K3, lihat catatan petugas, atau cek progres klaim tanpa perlu login.</p>
    </div>

    <div class="row g-4">
      <!-- Kolom Kiri: Form Pencarian & Riwayat Perangkat -->
      <div class="col-lg-5">
        <div class="panel-card mb-4">
          <ul class="nav nav-pills nav-fill gap-2 mb-3 bg-light p-1 rounded-3">
            <li class="nav-item">
              <button type="button" class="nav-link active fw-bold py-2" id="tabByCode" onclick="switchMode('code')" style="border-radius: 8px;">Pakai Kode Lacak</button>
            </li>
            <li class="nav-item">
              <button type="button" class="nav-link fw-bold py-2 text-dark" id="tabById" onclick="switchMode('id')" style="border-radius: 8px;">ID + 4 Digit WA</button>
            </li>
          </ul>

          <form id="formByCode" onsubmit="lookupByCode(event)">
            <label for="inputKodeLacak" class="form-label small fw-bold text-secondary">Kode Lacak Laporan</label>
            <input type="text" id="inputKodeLacak" class="form-control mb-3 font-monospace text-uppercase" placeholder="Contoh: FI-A1B2-C3D4" required />
            <button type="submit" class="btn btn-emerald w-100">Periksa Hasil Laporan</button>
          </form>

          <form id="formById" class="d-none" onsubmit="lookupByIdPhone(event)">
            <label for="inputIdLaporan" class="form-label small fw-bold text-secondary">Nomor Laporan (ID)</label>
            <input type="text" id="inputIdLaporan" class="form-control mb-2 text-uppercase" placeholder="Contoh: L060 atau 60" required />
            <label for="inputLast4" class="form-label small fw-bold text-secondary">4 Digit Terakhir No. WhatsApp Pelapor</label>
            <input type="text" id="inputLast4" maxlength="4" class="form-control mb-3" placeholder="Contoh: 8888" required />
            <button type="submit" class="btn btn-emerald w-100">Verifikasi &amp; Lihat Hasil</button>
          </form>
        </div>

        <div class="panel-card">
          <div class="d-flex justify-content-between align-items-center mb-3">
            <h2 class="h6 fw-bold text-dark mb-0">Laporan dari Perangkat Ini</h2>
            <span class="badge bg-light text-secondary border" id="deviceHistoryCount">0</span>
          </div>
          <div id="deviceHistoryList" class="vstack gap-2 small text-muted">
            Memeriksa riwayat perangkat...
          </div>
        </div>
      </div>

      <!-- Kolom Kanan: Hasil Detail Laporan -->
      <div class="col-lg-7">
        <div id="trackAlert" class="alert d-none mb-3" style="border-radius: 14px;"></div>

        <div id="trackEmptyState" class="panel-card text-center py-5">
          <div class="mx-auto mb-3 d-inline-flex align-items-center justify-content-center rounded-circle" style="width: 64px; height: 64px; background: var(--primary-soft); color: var(--primary-color);">
            <svg width="28" height="28" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.1" stroke-linecap="round"><circle cx="11" cy="11" r="8"/><line x1="21" y1="21" x2="16.65" y2="16.65"/></svg>
          </div>
          <h3 class="h5 fw-bold text-dark mb-2">Masukkan Kode Lacak Laporan Anda</h3>
          <p class="text-muted small mx-auto mb-0" style="max-width: 420px;">
            Gunakan Kode Lacak yang muncul setelah mengirim formulir laporan, atau pilih langsung laporan dari daftar riwayat di samping.
          </p>
        </div>

        <div id="trackResultCard" class="panel-card d-none"></div>
      </div>
    </div>
  </main>

  <footer class="footer-custom">
    <div class="container text-center small">
      FoundIt! 2026 &mdash; Politeknik Negeri Batam &middot; Unit Layanan Terpadu K3
    </div>
  </footer>

  <script>
    function switchMode(mode) {
      const fCode = document.getElementById('formByCode');
      const fId = document.getElementById('formById');
      const tCode = document.getElementById('tabByCode');
      const tId = document.getElementById('tabById');

      if (mode === 'code') {
        fCode.classList.remove('d-none');
        fId.classList.add('d-none');
        tCode.className = 'nav-link active fw-bold py-2';
        tCode.style.background = '#0f8a77';
        tId.className = 'nav-link fw-bold py-2 text-dark';
        tId.style.background = 'transparent';
      } else {
        fId.classList.remove('d-none');
        fCode.classList.add('d-none');
        tId.className = 'nav-link active fw-bold py-2';
        tId.style.background = '#0f8a77';
        tCode.className = 'nav-link fw-bold py-2 text-dark';
        tCode.style.background = 'transparent';
      }
    }

    async function lookupByCode(e) {
      e.preventDefault();
      const kode = document.getElementById('inputKodeLacak').value.trim().toUpperCase();
      await fetchTrackResult(`cek_laporan.php?kode=${encodeURIComponent(kode)}`);
    }

    async function lookupByIdPhone(e) {
      e.preventDefault();
      const idVal = document.getElementById('inputIdLaporan').value.trim();
      const last4 = document.getElementById('inputLast4').value.replace(/[^0-9]/g, '');
      await fetchTrackResult(`cek_laporan.php?id=${encodeURIComponent(idVal)}&last4=${encodeURIComponent(last4)}`);
    }

    async function fetchTrackResult(endpoint) {
      const alertBox = document.getElementById('trackAlert');
      const emptyBox = document.getElementById('trackEmptyState');
      const card = document.getElementById('trackResultCard');
      alertBox.classList.add('d-none');

      try {
        const res = await apiFetch(endpoint, { method: 'GET' });
        const item = res.data;
        if (!item) throw new Error('Data tidak ditemukan.');
        emptyBox.classList.add('d-none');
        card.classList.remove('d-none');
        renderTrackCard(item);
      } catch (err) {
        card.classList.add('d-none');
        emptyBox.classList.remove('d-none');
        alertBox.textContent = err.message || 'Gagal memeriksa status laporan.';
        alertBox.className = 'alert alert-danger mb-3';
        alertBox.classList.remove('d-none');
      }
    }

    function renderTrackCard(item) {
      const card = document.getElementById('trackResultCard');
      const vs = (item.verifikasi_status || 'menunggu').toLowerCase();
      const normStatus = normalizeStatus(item.status);
      const imgSrc = getItemImageSrc(item);

      let step2Class = 'step-wait';
      let step2Badge = '<span class="step-badge-num bg-warning text-dark">2</span>';
      let step2Title = 'Menunggu ACC Admin Posko K3';
      let step2Desc = 'Laporan sudah tersimpan di database, sedang menunggu pemeriksaan petugas sebelum ditayangkan ke katalog.';

      if (vs === 'disetujui') {
        step2Class = 'step-done';
        step2Badge = '<span class="step-badge-num bg-success text-white">&#10003;</span>';
        step2Title = 'Laporan Sudah Di-ACC Admin!';
        step2Desc = 'Laporan disetujui dan telah dipublikasikan di Katalog Publik agar sivitas kampus dapat melihatnya.';
      } else if (vs === 'ditolak') {
        step2Class = 'step-reject';
        step2Badge = '<span class="step-badge-num bg-danger text-white">&times;</span>';
        step2Title = 'Laporan Ditolak Admin';
        step2Desc = item.catatan_admin ? `Alasan petugas: ${item.catatan_admin}` : 'Laporan belum memenuhi kelengkapan verifikasi petugas K3.';
      }

      let step3Class = '';
      let step3Badge = '<span class="step-badge-num bg-secondary bg-opacity-25 text-dark">3</span>';
      let step3Title = 'Penanganan & Klaim Barang';
      let step3Desc = 'Belum ada klaim aktif. Barang tetap dipantau di sistem.';

      if (normStatus === 'dikembalikan') {
        step3Class = 'step-done';
        step3Badge = '<span class="step-badge-num bg-success text-white">&#10003;</span>';
        step3Title = 'Selesai · Barang Telah Dikembalikan';
        step3Desc = 'Klaim kepemilikan telah diverifikasi dan serah terima barang selesai (status terkunci).';
      } else if (normStatus === 'ditutup') {
        step3Class = 'step-done';
        step3Badge = '<span class="step-badge-num bg-secondary text-white">3</span>';
        step3Title = 'Kasus Ditutup';
        step3Desc = 'Laporan dinyatakan selesai/ditutup oleh Admin Posko K3.';
      } else if (normStatus === 'cocok/ditemukan' || item.pending_claims_count > 0) {
        step3Class = 'step-wait';
        step3Badge = '<span class="step-badge-num bg-warning text-dark">3</span>';
        step3Title = 'Dalam Proses Verifikasi Klaim';
        step3Desc = `Terdapat ${item.pending_claims_count || 1} pengajuan klaim yang sedang diperiksa kecocokannya oleh Posko K3.`;
      }

      card.innerHTML = `
        <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 pb-3 mb-3 border-bottom">
          <div>
            <span class="badge bg-dark text-white font-monospace me-1">${escapeHtml(item.kode_laporan)}</span>
            <span class="badge bg-light text-dark border font-monospace">${escapeHtml(item.kode_lacak || '-')}</span>
          </div>
          <span class="badge ${item.jenis === 'temuan' ? 'bg-success-subtle text-success border border-success-subtle' : 'bg-danger-subtle text-danger border border-danger-subtle'} px-3 py-2">
            ${item.jenis === 'temuan' ? 'BARANG DITEMUKAN' : 'BARANG HILANG'}
          </span>
        </div>

        <div class="row g-3 mb-4 align-items-center">
          <div class="col-sm-4">
            <div class="track-photo-box">
              <img src="${escapeHtml(imgSrc)}" alt="${escapeHtml(item.nama_barang)}" onerror="this.src='assets/images/default_item.svg'" />
            </div>
          </div>
          <div class="col-sm-8">
            <span class="badge bg-success-subtle text-success border border-success-subtle mb-2">${escapeHtml(item.kategori)}</span>
            <h2 class="h4 fw-bold text-dark mb-2">${escapeHtml(item.nama_barang)}</h2>
            <div class="small text-secondary mb-1"><strong>Lokasi:</strong> ${escapeHtml(item.lokasi)}</div>
            <div class="small text-secondary mb-1"><strong>Tanggal Laporan:</strong> ${escapeHtml(item.tanggal)}</div>
            ${item.penyimpanan && item.penyimpanan !== '-' ? `<div class="small text-secondary"><strong>Penyimpanan K3:</strong> ${escapeHtml(item.penyimpanan)}</div>` : ''}
          </div>
        </div>

        <h3 class="h6 fw-bold text-dark mb-3">Progres Verifikasi &amp; Penanganan</h3>
        <div class="vstack gap-2 mb-4">
          <div class="timeline-step step-done">
            <span class="step-badge-num bg-success text-white">&#10003;</span>
            <div>
              <div class="fw-bold text-dark small">1. Laporan Diterima Sistem</div>
              <div class="text-muted small">Tercatat dengan ID ${escapeHtml(item.kode_laporan)}.</div>
            </div>
          </div>
          <div class="timeline-step ${step2Class}">
            ${step2Badge}
            <div>
              <div class="fw-bold text-dark small">${escapeHtml(step2Title)}</div>
              <div class="text-muted small">${escapeHtml(step2Desc)}</div>
              ${item.catatan_admin && vs !== 'ditolak' ? `<div class="small text-dark mt-1"><strong>Catatan Admin:</strong> ${escapeHtml(item.catatan_admin)}</div>` : ''}
            </div>
          </div>
          <div class="timeline-step ${step3Class}">
            ${step3Badge}
            <div>
              <div class="fw-bold text-dark small">${escapeHtml(step3Title)}</div>
              <div class="text-muted small">${escapeHtml(step3Desc)}</div>
            </div>
          </div>
        </div>

        <div class="d-flex flex-wrap gap-2">
          ${vs === 'disetujui' ? `<a href="detail_barang.php?id=${item.id}" class="btn btn-emerald">Lihat Barang di Katalog Publik &rarr;</a>` : ''}
          <a href="index.php" class="btn btn-outline-secondary fw-semibold px-3 py-2" style="border-radius: 12px;">Kembali ke Beranda</a>
        </div>
      `;
    }

    async function loadDeviceHistory() {
      const container = document.getElementById('deviceHistoryList');
      const countEl = document.getElementById('deviceHistoryCount');
      let list = [];
      try {
        list = JSON.parse(localStorage.getItem('foundit_my_reports') || '[]');
      } catch (e) {}

      const codes = list.map(x => x.kode_lacak).filter(Boolean);
      if (codes.length === 0) {
        countEl.textContent = '0';
        container.innerHTML = '<div class="text-muted">Belum ada laporan tersimpan di perangkat ini. Setelah mengirim laporan, riwayat akan muncul otomatis di sini.</div>';
        return;
      }

      try {
        const res = await apiFetch(`cek_laporan.php?codes=${encodeURIComponent(codes.join(','))}`, { method: 'GET' });
        const items = res.data || [];
        countEl.textContent = String(items.length);

        if (items.length === 0) {
          container.innerHTML = '<div class="text-muted">Data riwayat belum ditemukan di server.</div>';
          return;
        }

        container.innerHTML = items.map(it => {
          const vs = (it.verifikasi_status || 'menunggu').toLowerCase();
          let badgeCls = 'bg-warning text-dark';
          let badgeLbl = 'Menunggu ACC';
          if (vs === 'disetujui') { badgeCls = 'bg-success text-white'; badgeLbl = 'Di-ACC'; }
          else if (vs === 'ditolak') { badgeCls = 'bg-danger text-white'; badgeLbl = 'Ditolak'; }

          return `
            <button type="button" class="btn btn-light border text-start p-2.5 rounded-3" onclick="fetchTrackResult('cek_laporan.php?kode=${encodeURIComponent(it.kode_lacak)}')">
              <div class="d-flex justify-content-between align-items-center gap-2 mb-1">
                <span class="fw-bold text-dark text-truncate">${escapeHtml(it.nama_barang)}</span>
                <span class="badge ${badgeCls}" style="font-size: 0.7rem;">${badgeLbl}</span>
              </div>
              <div class="text-muted" style="font-size: 0.78rem;">${escapeHtml(it.kode_laporan)} &middot; ${escapeHtml(it.kode_lacak)}</div>
            </button>
          `;
        }).join('');
      } catch (err) {
        container.innerHTML = '<div class="text-danger">Gagal menyinkronkan riwayat perangkat.</div>';
      }
    }

    (function initTrackPage() {
      switchMode('code');
      loadDeviceHistory();
      const params = new URLSearchParams(window.location.search);
      const qKode = params.get('kode');
      if (qKode) {
        document.getElementById('inputKodeLacak').value = qKode.toUpperCase();
        fetchTrackResult(`cek_laporan.php?kode=${encodeURIComponent(qKode.toUpperCase())}`);
      }
    })();
  </script>
</body>
</html>
