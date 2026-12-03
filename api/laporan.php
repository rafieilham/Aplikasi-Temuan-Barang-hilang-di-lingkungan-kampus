<?php
// ============================================================
// PUBLIC API: PENGAJUAN LAPORAN BARANG HILANG / TEMUAN
// Tanpa login mahasiswa. Masuk antrean verifikasi admin (menunggu).
// ============================================================

require_once __DIR__ . '/helpers.php';
initApi(['POST', 'OPTIONS']);
require_once __DIR__ . '/db.php';

try {
    $body = getRequestBody();

    $pelaporNama      = trim((string)($body['pelapor_nama'] ?? ''));
    $pelaporIdentitas = trim((string)($body['pelapor_identitas'] ?? ''));
    $pelaporKontak    = normalizePhone((string)($body['pelapor_kontak'] ?? ''));
    $namaBarang       = trim((string)($body['nama_barang'] ?? ''));
    $kategori         = trim((string)($body['kategori'] ?? ''));
    $jenis            = strtolower(trim((string)($body['jenis'] ?? 'temuan')));
    $lokasi           = trim((string)($body['lokasi'] ?? ''));
    $tanggal          = trim((string)($body['tanggal'] ?? date('Y-m-d')));
    $deskripsi        = trim((string)($body['deskripsi'] ?? ''));

    // Validasi server-side ketat
    if (mb_strlen($pelaporNama) < 2 || mb_strlen($pelaporNama) > 150) {
        jsonError('Nama pelapor wajib diisi (minimal 2 karakter).', 400);
    }
    if (strlen($pelaporKontak) < 10 || strlen($pelaporKontak) > 15) {
        jsonError('Nomor kontak / WhatsApp aktif harus terdiri dari 10 hingga 15 digit angka.', 400);
    }
    if (mb_strlen($namaBarang) < 2 || mb_strlen($namaBarang) > 255) {
        jsonError('Nama barang wajib diisi (minimal 2 karakter).', 400);
    }
    if ($kategori === '') {
        jsonError('Kategori barang wajib dipilih.', 400);
    }
    if (!in_array($jenis, ['temuan', 'hilang'], true)) {
        jsonError('Jenis laporan tidak valid. Pilih temuan atau hilang.', 400);
    }
    if (mb_strlen($lokasi) < 3 || mb_strlen($lokasi) > 255) {
        jsonError('Lokasi kejadian wajib diisi secara jelas.', 400);
    }
    if (!preg_match('/^\d{4}-\d{2}-\d{2}$/', $tanggal)) {
        jsonError('Format tanggal laporan tidak valid (YYYY-MM-DD).', 400);
    }

    // Validasi kategori ada di tabel categories
    $catCheck = $pdo->prepare("SELECT nama FROM `categories` WHERE nama = :nama AND status = 'Aktif' LIMIT 1");
    $catCheck->execute([':nama' => $kategori]);
    if (!$catCheck->fetch()) {
        // Izinkan fallback jika nama valid tapi admin nonaktifkan baru-baru ini, atau tetap cek tabel
        $anyCat = $pdo->prepare("SELECT nama FROM `categories` WHERE nama = :nama LIMIT 1");
        $anyCat->execute([':nama' => $kategori]);
        if (!$anyCat->fetch()) {
            jsonError('Kategori barang yang dipilih tidak terdaftar di sistem.', 400);
        }
    }

    // Simpan foto secara aman jika diunggah
    $fotoPath = null;
    try {
        $fotoPath = saveImageUpload('foto', $body['foto_url'] ?? $body['foto_base64'] ?? null, 'items');
    } catch (InvalidArgumentException $imgErr) {
        jsonError($imgErr->getMessage(), 400);
    }

    if ($jenis === 'temuan' && empty($fotoPath)) {
        jsonError('Untuk laporan barang temuan, foto barang wajib dilampirkan agar memudahkan identifikasi.', 400);
    }

    // Generate kode lacak unik untuk pelapor memantau hasil verifikasi tanpa login
    $kodeLacak = generateTrackingCode();

    // Simpan ke MySQL dengan status verifikasi 'menunggu' (TIDAK langsung muncul di katalog publik)
    $stmt = $pdo->prepare("
        INSERT INTO `items`
        (`nama_barang`, `kategori`, `deskripsi`, `lokasi`, `tanggal`, `jenis`, `status`, `verifikasi_status`, `kode_lacak`, `penyimpanan`, `foto_url`, `pelapor_id`, `pelapor_nama`, `pelapor_identitas`, `pelapor_kontak`)
        VALUES
        (:nama, :kategori, :deskripsi, :lokasi, :tanggal, :jenis, 'aktif', 'menunggu', :kode_lacak, '-', :foto, NULL, :pnama, :pident, :pkontak)
    ");

    $stmt->execute([
        ':nama'       => $namaBarang,
        ':kategori'   => $kategori,
        ':deskripsi'  => $deskripsi !== '' ? $deskripsi : 'Tidak ada keterangan tambahan.',
        ':lokasi'     => $lokasi,
        ':tanggal'    => $tanggal,
        ':jenis'      => $jenis,
        ':kode_lacak' => $kodeLacak,
        ':foto'       => $fotoPath,
        ':pnama'      => $pelaporNama,
        ':pident'     => $pelaporIdentitas !== '' ? $pelaporIdentitas : null,
        ':pkontak'    => $pelaporKontak,
    ]);

    $newId = (int)$pdo->lastInsertId();
    $kodeLaporan = 'L' . str_pad((string)$newId, 3, '0', STR_PAD_LEFT);

    jsonResponse([
        'id'                => $newId,
        'kode_laporan'      => $kodeLaporan,
        'kode_lacak'        => $kodeLacak,
        'verifikasi_status' => 'menunggu',
        'message'           => "Laporan {$kodeLaporan} (Kode Lacak: {$kodeLacak}) berhasil dikirim! Menunggu ACC Admin/Petugas K3 sebelum tampil di katalog.",
    ], 201);
} catch (Exception $e) {
    error_log('[FoundIt Laporan Error] ' . $e->getMessage());
    jsonError('Terjadi kesalahan saat menyimpan laporan ke database.', 500);
}
