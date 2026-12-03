// ============================================================
// KONFIGURASI FRONTEND & HELPER BERSAMA (FOUNDIT! POLIBATAM)
// Terhubung langsung ke Backend PHP & Database MySQL
// ============================================================

const FOUNDIT_API_BASE = (function () {
  const loc = window.location;
  const path = loc.pathname;
  const pblIndex = path.indexOf('/PBL/');
  if (pblIndex !== -1) {
    return loc.origin + path.substring(0, pblIndex) + '/PBL/api';
  }
  if (path.includes('/admin/')) {
    return '../api';
  }
  return 'api';
})();

/**
 * Wrapper fetch standar untuk berkomunikasi dengan Backend PHP + MySQL.
 */
async function apiFetch(endpoint, options = {}) {
  const url = `${FOUNDIT_API_BASE}/${endpoint.replace(/^\//, '')}`;
  const isFormData = options.body instanceof FormData;

  const headers = Object.assign(
    {},
    isFormData ? {} : { 'Content-Type': 'application/json' },
    options.headers || {}
  );

  const response = await fetch(url, {
    credentials: 'same-origin',
    ...options,
    headers,
  });

  const json = await response.json().catch(() => null);

  if (!response.ok || (json && json.success === false)) {
    const errMsg = (json && json.error)
      ? json.error
      : `HTTP Error ${response.status}: Gagal menghubungi server PHP.`;
    const err = new Error(errMsg);
    err.status = response.status;
    err.payload = json;
    throw err;
  }

  return json || { success: true, data: null };
}

/**
 * Validasi sesi Admin langsung ke server PHP ($_SESSION).
 * Mencegah bypass autentikasi via manipulasi localStorage.
 */
async function checkAdminSession(roleDisplayId = 'adminRoleDisplay') {
  try {
    const res = await apiFetch('admin/auth.php?action=check', { method: 'GET' });
    const admin = res.data;
    if (roleDisplayId) {
      const el = document.getElementById(roleDisplayId);
      if (el) el.textContent = `${admin.name || 'Administrator'} · Petugas`;
    }
    injectAdminLayoutEnhancements(admin);
    return admin;
  } catch (err) {
    window.location.href = 'login_admin.php';
    return null;
  }
}

function injectAdminLayoutEnhancements(admin) {
  if (!document.getElementById('foundit-admin-responsive-style')) {
    const st = document.createElement('style');
    st.id = 'foundit-admin-responsive-style';
    st.textContent = `
      .admin-pending-pill {
        margin-left: auto; background: #ef4444; color: #fff; font-size: 0.72rem;
        font-weight: 800; min-width: 22px; height: 22px; border-radius: 999px;
        display: inline-flex; align-items: center; justify-content: center; padding: 0 6px;
      }
      .admin-nav-link.active .admin-pending-pill { background: #ffffff; color: #0f8a77; }
      @media (max-width: 991px) {
        .admin-wrapper { flex-direction: column !important; }
        .admin-sidebar {
          width: 100% !important; height: auto !important; position: static !important;
          padding: 14px 16px !important; border-right: none !important;
          border-bottom: 1.5px solid #d7e7e1 !important;
        }
        .admin-brand { padding: 0 0 12px !important; margin-bottom: 12px !important; }
        .admin-nav { display: flex !important; flex-wrap: nowrap !important; overflow-x: auto !important; gap: 6px; padding-bottom: 4px; }
        .admin-nav-item { margin-bottom: 0 !important; flex-shrink: 0; }
        .admin-nav-link { padding: 8px 12px !important; font-size: 0.9rem !important; white-space: nowrap; }
        .admin-sidebar-footer { display: flex !important; align-items: center; justify-content: space-between; gap: 12px; padding-top: 10px !important; margin-top: 8px; }
        .admin-user-role { margin-bottom: 0 !important; }
        .admin-content { padding: 20px 16px !important; }
      }
    `;
    document.head.appendChild(st);
  }

  const totalPending = Number(admin?.pending_verif || 0) + Number(admin?.pending_claims || 0);
  const kelolaLink = document.querySelector('.admin-nav a[href="kelola_barang.php"]');
  if (kelolaLink) {
    let pill = kelolaLink.querySelector('.admin-pending-pill');
    if (totalPending > 0) {
      if (!pill) {
        pill = document.createElement('span');
        pill.className = 'admin-pending-pill';
        kelolaLink.appendChild(pill);
      }
      pill.textContent = totalPending > 99 ? '99+' : String(totalPending);
      pill.title = `${admin.pending_verif || 0} laporan menunggu ACC, ${admin.pending_claims || 0} klaim menunggu verifikasi`;
    } else if (pill) {
      pill.remove();
    }
  }
}

async function logoutAdmin() {
  try {
    await apiFetch('admin/auth.php?action=logout', { method: 'POST' });
  } catch (e) {
    // Abaikan error saat logout
  }
  localStorage.removeItem('foundit_session');
  window.location.href = 'login_admin.php';
}

function escapeHtml(str) {
  if (str === null || str === undefined) return '';
  return String(str)
    .replace(/&/g, '&amp;')
    .replace(/</g, '&lt;')
    .replace(/>/g, '&gt;')
    .replace(/"/g, '&quot;')
    .replace(/'/g, '&#039;');
}

function getItemImageSrc(item, assetPrefix = '') {
  const defaultImg = `${assetPrefix}assets/images/default_item.svg`;
  if (item && item.foto_url && String(item.foto_url).trim() !== '') {
    const raw = String(item.foto_url).trim();
    if (raw.startsWith('http://') || raw.startsWith('https://') || raw.startsWith('data:')) {
      return raw;
    }
    return assetPrefix + raw.replace(/^\.?\//, '');
  }

  const lower = ((item && item.nama_barang) || '').toLowerCase();
  if (lower.includes('dompet')) return `${assetPrefix}assets/images/dompet_kulit.jpg`;
  if (lower.includes('motor') || lower.includes('kunci')) return `${assetPrefix}assets/images/kunci_motor.jpg`;
  if (lower.includes('laptop') || lower.includes('charger')) return `${assetPrefix}assets/images/laptop_asus.jpg`;
  if (lower.includes('ktm') || lower.includes('kartu') || lower.includes('e-money')) return `${assetPrefix}assets/images/ktm_mahasiswa.jpg`;
  if (lower.includes('kalkulator')) return `${assetPrefix}assets/images/kalkulator_casio.jpg`;
  if (lower.includes('tumbler') || lower.includes('botol') || lower.includes('minum')) return `${assetPrefix}assets/images/tumbler_hitam.jpg`;
  if (lower.includes('helm')) return `${assetPrefix}assets/images/helm_motor.jpg`;
  if (lower.includes('flashdisk') || lower.includes('usb')) return `${assetPrefix}assets/images/flashdisk.jpg`;
  if (lower.includes('hoodie') || lower.includes('jaket')) return `${assetPrefix}assets/images/jaket_hoodie.jpg`;
  if (lower.includes('mouse')) return `${assetPrefix}assets/images/mouse_komputer.jpg`;
  if (lower.includes('kacamata')) return `${assetPrefix}assets/images/kacamata.jpg`;
  if (lower.includes('pensil')) return `${assetPrefix}assets/images/kotak_pensil.jpg`;
  if (lower.includes('tws') || lower.includes('earphone')) return `${assetPrefix}assets/images/tws_earphone.jpg`;
  if (lower.includes('payung')) return `${assetPrefix}assets/images/payung_lipat.jpg`;
  if (lower.includes('binder') || lower.includes('buku')) return `${assetPrefix}assets/images/buku_binder.jpg`;
  if (lower.includes('powerbank')) return `${assetPrefix}assets/images/powerbank.jpg`;
  return defaultImg;
}

function normalizeStatus(raw) {
  if (!raw) return 'aktif';
  const s = String(raw).toLowerCase().trim();
  if (s === 'cocok/ditemukan' || s === 'cocok' || s === 'ditemukan' || s === 'proses' || s === 'dalam klaim') {
    return 'cocok/ditemukan';
  }
  if (s === 'dikembalikan' || s === 'selesai') {
    return 'dikembalikan';
  }
  if (s === 'ditutup') {
    return 'ditutup';
  }
  return 'aktif';
}

function getStatusBadge(raw) {
  const norm = normalizeStatus(raw);
  switch (norm) {
    case 'cocok/ditemukan':
      return '<span class="badge-status badge-cocok">Dalam Klaim</span>';
    case 'dikembalikan':
      return '<span class="badge-status badge-dikembalikan">Dikembalikan</span>';
    case 'ditutup':
      return '<span class="badge-status badge-ditutup">Ditutup</span>';
    case 'aktif':
    default:
      return '<span class="badge-status badge-aktif">Aktif</span>';
  }
}

function getVerifikasiBadge(raw) {
  const v = String(raw || 'disetujui').toLowerCase().trim();
  if (v === 'menunggu') {
    return '<span class="badge bg-warning-subtle text-warning-emphasis border border-warning-subtle px-2.5 py-1 fw-bold">Menunggu Verifikasi</span>';
  }
  if (v === 'ditolak') {
    return '<span class="badge bg-danger-subtle text-danger border border-danger-subtle px-2.5 py-1 fw-bold">Ditolak</span>';
  }
  return '<span class="badge bg-success-subtle text-success border border-success-subtle px-2.5 py-1 fw-bold">Dipublikasikan</span>';
}

function formatReportId(id) {
  return `L${String(id).padStart(3, '0')}`;
}
