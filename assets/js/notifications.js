/**
 * FoundIt! Polibatam - Notifikasi Live ACC Laporan & Info Katalog Kampus
 * Menampilkan update persetujuan (ACC) laporan pelapor di perangkat ini + temuan terverifikasi terbaru.
 */
(function () {
  const notifStyle = document.createElement('style');
  notifStyle.id = 'foundit-notif-styles';
  notifStyle.textContent = `
    .notif-wrapper { position: relative; display: inline-block; }
    /* Sembunyikan titik merah statis lama agar tidak bertumpuk dengan badge angka */
    .btn-notification .notif-dot { display: none !important; }
    .btn-notification { position: relative; transition: background-color 0.15s ease, border-color 0.15s ease; }
    .btn-notification:hover { background-color: #eaf6f1 !important; border-color: #0f8a77 !important; color: #0f8a77 !important; }
    .notif-badge-count {
      position: absolute; top: -5px; right: -5px; background-color: #ef4444; color: #fff;
      font-size: 0.68rem; font-weight: 800; min-width: 19px; height: 19px; border-radius: 999px;
      display: flex; align-items: center; justify-content: center; padding: 0 5px;
      border: 2px solid #fff; box-shadow: 0 2px 6px rgba(239, 68, 68, 0.35);
      line-height: 1; pointer-events: none;
    }
    .notif-popup {
      position: absolute; top: calc(100% + 12px); right: 0; width: 380px; max-width: 92vw;
      background: #fff; border-radius: 18px; border: 1px solid #d4e5de;
      box-shadow: 0 18px 42px rgba(3, 43, 36, 0.16); z-index: 1060; overflow: hidden; display: none;
    }
    .notif-popup.show { display: block; }
    .notif-popup-header {
      padding: 14px 18px; border-bottom: 1px solid #e6f0ec;
      display: flex; align-items: center; justify-content: space-between; background: #fbfdfc;
    }
    .notif-popup-title { font-size: 0.98rem; font-weight: 800; color: #0f172a; display: flex; align-items: center; gap: 8px; margin: 0; }
    .btn-mark-read { font-size: 0.8rem; font-weight: 700; color: #0f8a77; background: none; border: none; cursor: pointer; padding: 4px 6px; border-radius: 6px; }
    .btn-mark-read:hover { background: #eaf6f1; }
    .notif-popup-body { max-height: 380px; overflow-y: auto; padding: 6px 0; }
    .notif-item {
      padding: 12px 18px; display: flex; align-items: flex-start; gap: 12px;
      text-decoration: none; color: inherit; border-bottom: 1px solid #f1f5f9; transition: background-color 0.14s ease;
    }
    .notif-item:hover { background-color: #f4f8f6; }
    .notif-item.unread { background-color: #effaf5; }
    .notif-icon-box { width: 38px; height: 38px; border-radius: 11px; display: flex; align-items: center; justify-content: center; flex-shrink: 0; }
    .notif-icon-warning { background: #fef3c7; color: #b45309; }
    .notif-icon-danger { background: #fee2e2; color: #b91c1c; }
    .notif-icon-info { background: #e0f2fe; color: #0284c7; }
    .notif-icon-success { background: #dcfce7; color: #15803d; }
    .notif-item-title { font-size: 0.88rem; font-weight: 700; color: #0f172a; margin: 0 0 3px; line-height: 1.3; }
    .notif-item-desc { font-size: 0.8rem; color: #475569; line-height: 1.4; margin: 0; }
    .notif-popup-footer {
      padding: 11px 16px; border-top: 1px solid #e6f0ec; background: #f8fbf9;
      display: flex; align-items: center; justify-content: space-between; gap: 8px; flex-wrap: wrap;
    }
    .notif-footer-link { font-size: 0.82rem; font-weight: 700; color: #0f8a77; text-decoration: none; }
    .notif-footer-link:hover { text-decoration: underline; color: #0b6e5e; }
  `;
  document.head.appendChild(notifStyle);

  window.addEventListener('DOMContentLoaded', initNotificationBell);

  function getReadIds() {
    try {
      return JSON.parse(localStorage.getItem('foundit_read_notifs') || '[]');
    } catch (e) {
      return [];
    }
  }

  function updateBellBadges(notifs, wrapper) {
    const bellBtn = wrapper.querySelector('.btn-notification');
    const headerCount = wrapper.querySelector('#notifHeaderCount');
    const readIds = getReadIds();
    const unreadCount = notifs.filter(n => !readIds.includes(n.id)).length;

    let badge = bellBtn.querySelector('.notif-badge-count');
    if (unreadCount > 0) {
      if (!badge) {
        badge = document.createElement('span');
        badge.className = 'notif-badge-count';
        bellBtn.appendChild(badge);
      }
      badge.textContent = unreadCount > 9 ? '9+' : String(unreadCount);
      badge.style.display = 'flex';
      if (headerCount) {
        headerCount.textContent = `${unreadCount} Baru`;
        headerCount.style.display = 'inline-block';
      }
    } else {
      if (badge) badge.style.display = 'none';
      if (headerCount) headerCount.style.display = 'none';
    }
  }

  async function initNotificationBell() {
    const bellBtn = document.querySelector('.btn-notification');
    if (!bellBtn) return;

    let wrapper = bellBtn.parentElement;
    if (!wrapper.classList.contains('notif-wrapper')) {
      const newWrapper = document.createElement('div');
      newWrapper.className = 'notif-wrapper';
      bellBtn.parentNode.insertBefore(newWrapper, bellBtn);
      newWrapper.appendChild(bellBtn);
      wrapper = newWrapper;
    }

    let popup = wrapper.querySelector('.notif-popup');
    if (!popup) {
      popup = document.createElement('div');
      popup.className = 'notif-popup';
      popup.innerHTML = `
        <div class="notif-popup-header">
          <div class="notif-popup-title">
            <span>Notifikasi &amp; ACC</span>
            <span class="badge bg-danger rounded-pill px-2 py-0.5" id="notifHeaderCount" style="font-size: 0.72rem; display: none;">0 Baru</span>
          </div>
          <button type="button" class="btn-mark-read" onclick="markAllNotificationsAsRead()">Tandai Dibaca</button>
        </div>
        <div class="notif-popup-body" id="notifListContainer">
          <div class="px-3 py-4 text-center small text-muted">Memuat notifikasi terbaru...</div>
        </div>
        <div class="notif-popup-footer">
          <a href="cek_laporan.php" class="notif-footer-link">Cek Status Laporan Saya</a>
          <a href="index.php" class="notif-footer-link">Katalog Publik &rarr;</a>
        </div>
      `;
      wrapper.appendChild(popup);
    }

    bellBtn.addEventListener('click', (e) => {
      e.stopPropagation();
      popup.classList.toggle('show');
    });

    document.addEventListener('click', (e) => {
      if (!wrapper.contains(e.target)) popup.classList.remove('show');
    });

    await loadPublicNotifications(wrapper);
  }

  function iconSvg(type) {
    if (type === 'success') {
      return '<svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round"><polyline points="20 6 9 17 4 12"/></svg>';
    }
    if (type === 'danger') {
      return '<svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round"><circle cx="12" cy="12" r="10"/><line x1="15" y1="9" x2="9" y2="15"/><line x1="9" y1="9" x2="15" y2="15"/></svg>';
    }
    if (type === 'warning') {
      return '<svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round"><circle cx="12" cy="12" r="10"/><polyline points="12 6 12 12 16 14"/></svg>';
    }
    return '<svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round"><circle cx="12" cy="12" r="10"/><line x1="12" y1="8" x2="12" y2="12"/><line x1="12" y1="16" x2="12.01" y2="16"/></svg>';
  }

  async function loadPublicNotifications(wrapper) {
    const listContainer = wrapper.querySelector('#notifListContainer');
    const notifs = [];

    if (typeof apiFetch === 'function') {
      // 1. Cek update ACC / Verifikasi untuk laporan yang pernah dikirim dari perangkat ini
      try {
        const myReports = JSON.parse(localStorage.getItem('foundit_my_reports') || '[]');
        const codes = myReports.map(r => r.kode_lacak).filter(Boolean).slice(0, 10);
        if (codes.length > 0) {
          const trackRes = await apiFetch(`cek_laporan.php?codes=${encodeURIComponent(codes.join(','))}`, { method: 'GET' });
          const tracked = trackRes.data || [];
          tracked.forEach(item => {
            const vs = (item.verifikasi_status || 'menunggu').toLowerCase();
            const st = (item.status || 'aktif').toLowerCase();
            const targetUrl = `cek_laporan.php?kode=${encodeURIComponent(item.kode_lacak)}`;

            if (vs === 'disetujui') {
              let msgDesc = `${escapeHtml(item.kode_laporan)} sudah DI-ACC Admin & tayang di Katalog.`;
              if (st === 'dikembalikan') {
                msgDesc = `${escapeHtml(item.kode_laporan)} telah selesai dikembalikan ke pemiliknya.`;
              } else if (item.pending_claims_count > 0) {
                msgDesc = `${escapeHtml(item.kode_laporan)} memiliki ${item.pending_claims_count} pengajuan klaim menunggu Posko K3.`;
              }
              notifs.push({
                id: `my-${item.id}-acc-${st}`,
                iconType: 'success',
                iconClass: 'notif-icon-success',
                title: `ACC Disetujui: ${escapeHtml(item.nama_barang)}`,
                desc: msgDesc,
                url: targetUrl
              });
            } else if (vs === 'ditolak') {
              notifs.push({
                id: `my-${item.id}-rej`,
                iconType: 'danger',
                iconClass: 'notif-icon-danger',
                title: `Laporan Ditolak Admin: ${escapeHtml(item.nama_barang)}`,
                desc: item.catatan_admin ? `Catatan: ${escapeHtml(item.catatan_admin)}` : 'Klik untuk melihat detail catatan petugas K3.',
                url: targetUrl
              });
            } else {
              notifs.push({
                id: `my-${item.id}-wait`,
                iconType: 'warning',
                iconClass: 'notif-icon-warning',
                title: `Menunggu ACC Admin (${escapeHtml(item.kode_laporan)})`,
                desc: `${escapeHtml(item.nama_barang)} sedang ditinjau Posko K3 sebelum tampil di katalog.`,
                url: targetUrl
              });
            }
          });
        }
      } catch (e) {
        // Abaikan jika gagal memeriksa riwayat perangkat
      }

      // 2. Info 3 barang terverifikasi (sudah di-ACC Admin) terbaru di katalog
      try {
        const res = await apiFetch('katalog.php', { method: 'GET' });
        const recent = (res.data || []).slice(0, 3);
        recent.forEach(it => {
          notifs.push({
            id: `pub-${it.id}-${it.status}`,
            iconType: it.jenis === 'temuan' ? 'success' : 'info',
            iconClass: it.jenis === 'temuan' ? 'notif-icon-success' : 'notif-icon-info',
            title: `${it.jenis === 'temuan' ? 'Di-ACC (Temuan)' : 'Di-ACC (Hilang)'}: ${escapeHtml(it.nama_barang)}`,
            desc: `${escapeHtml(it.lokasi)} · ${escapeHtml(it.tanggal)}`,
            url: `detail_barang.php?id=${it.id}`
          });
        });
      } catch (e) {
        // Abaikan error jaringan
      }
    }

    if (notifs.length === 0) {
      notifs.push({
        id: 'k3-info-default',
        iconType: 'info',
        iconClass: 'notif-icon-info',
        title: 'Pantauan Keamanan K3 Polibatam',
        desc: 'Simpan Kode Lacak setelah melapor untuk memantau status ACC Admin secara langsung.',
        url: 'cek_laporan.php'
      });
    }

    const readIds = getReadIds();
    updateBellBadges(notifs, wrapper);

    listContainer.innerHTML = notifs.map(n => {
      const isUnread = !readIds.includes(n.id);
      return `
        <a href="${n.url}" class="notif-item ${isUnread ? 'unread' : ''}" data-notif-id="${escapeHtml(n.id)}" onclick="markSingleNotifAsRead('${escapeHtml(n.id)}', this)">
          <div class="notif-icon-box ${n.iconClass}">
            ${iconSvg(n.iconType)}
          </div>
          <div>
            <h6 class="notif-item-title">${n.title}</h6>
            <p class="notif-item-desc">${n.desc}</p>
          </div>
        </a>
      `;
    }).join('');
  }

  window.markAllNotificationsAsRead = function () {
    const items = Array.from(document.querySelectorAll('.notif-item'));
    const ids = items.map(el => {
      el.classList.remove('unread');
      return el.getAttribute('data-notif-id');
    }).filter(Boolean);

    const existing = getReadIds();
    const merged = Array.from(new Set(existing.concat(ids)));
    localStorage.setItem('foundit_read_notifs', JSON.stringify(merged));

    document.querySelectorAll('.notif-badge-count').forEach(el => { el.style.display = 'none'; });
    const hc = document.getElementById('notifHeaderCount');
    if (hc) hc.style.display = 'none';
  };

  window.markSingleNotifAsRead = function (id, el) {
    const readIds = getReadIds();
    if (!readIds.includes(id)) {
      readIds.push(id);
      localStorage.setItem('foundit_read_notifs', JSON.stringify(readIds));
    }
    if (el) el.classList.remove('unread');
  };
})();
