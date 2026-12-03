<?php
// ============================================================
// PUBLIC API: PENGAJUAN KLAIM KEPEMILIKAN BARANG
// Tanpa login mahasiswa. Masuk antrean pemeriksaan Admin/Petugas K3.
// ============================================================

require_once __DIR__ . '/helpers.php';
initApi(['POST', 'OPTIONS']);
require_once __DIR__ . '/db.php';

try {
    $body = getRequestBody();

    $itemId         = isset($body['item_id']) ? (int)$body['item_id'] : 0;
    $klaimNama      = trim((string)($body['klaim_nama'] ?? ''));
    $klaimIdentitas = trim((string)($body['klaim_identitas'] ?? ($body['klaim_nim'] ?? '')));
    $klaimKontak    = normalizePhone((string)($body['klaim_kontak'] ?? ''));
    $klaimBukti     = trim((string)($body['klaim_bukti'] ?? ''));

    if ($itemId <= 0) {
        jsonError('ID barang tidak valid.', 400);
    }
    if (mb_strlen($klaimNama) < 2 || mb_strlen($klaimNama) > 150) {
        jsonError('Nama lengkap pengklaim wajib diisi (minimal 2 karakter).', 400);
    }
    if (mb_strlen($klaimIdentitas) < 3 || mb_strlen($klaimIdentitas) > 100) {
        jsonError('NIM / Nomor Identitas pendukung wajib diisi.', 400);
    }
    if (strlen($klaimKontak) < 10 || strlen($klaimKontak) > 15) {
        jsonError('Nomor kontak / WhatsApp aktif harus 10 hingga 15 digit angka.', 400);
    }
    if (mb_strlen($klaimBukti) < 5) {
        jsonError('Mohon tuliskan ciri khusus atau rincian bukti kepemilikan (minimal 5 karakter).', 400);
    }

    // Pastikan barang ada, sudah disetujui untuk publik, dan belum berstatus final
    $checkStmt = $pdo->prepare("
        SELECT id, nama_barang, status, verifikasi_status, klaim_nama
        FROM `items`
        WHERE id = :id
        LIMIT 1
    ");
    $checkStmt->execute([':id' => $itemId]);
    $item = $checkStmt->fetch();

    if (!$item || $item['verifikasi_status'] !== 'disetujui') {
        jsonError('Barang tidak ditemukan atau belum dipublikasikan di katalog.', 404);
    }

    $normStatus = normalizeStatus($item['status']);
    if (in_array($normStatus, ['dikembalikan', 'ditutup'], true)) {
        jsonError('Barang ini telah berstatus final (selesai) dan tidak dapat diklaim lagi.', 400);
    }

    // Simpan foto bukti kepemilikan
    $fotoBuktiPath = null;
    try {
        $fotoBuktiPath = saveImageUpload('foto_bukti', $body['klaim_foto'] ?? null, 'claims');
    } catch (InvalidArgumentException $imgErr) {
        jsonError($imgErr->getMessage(), 400);
    }

    if (empty($fotoBuktiPath)) {
        jsonError('Foto bukti kepemilikan wajib diunggah untuk proses verifikasi petugas.', 400);
    }

    $pdo->beginTransaction();

    // 1. Masukkan ke tabel claims agar klaim tidak saling menimpa
    $insClaim = $pdo->prepare("
        INSERT INTO `claims`
        (`item_id`, `klaim_nama`, `klaim_identitas`, `klaim_kontak`, `klaim_bukti`, `klaim_foto`, `status_klaim`)
        VALUES
        (:item_id, :nama, :identitas, :kontak, :bukti, :foto, 'menunggu')
    ");
    $insClaim->execute([
        ':item_id'   => $itemId,
        ':nama'      => $klaimNama,
        ':identitas' => $klaimIdentitas,
        ':kontak'    => $klaimKontak,
        ':bukti'     => $klaimBukti,
        ':foto'      => $fotoBuktiPath,
    ]);
    $claimId = (int)$pdo->lastInsertId();

    // 2. Perbarui status item menjadi 'cocok/ditemukan' (dalam proses klaim)
    // Jika belum ada summary klaim aktif pada items, isi dengan klaim pertama untuk panel ringkasan
    if (empty($item['klaim_nama'])) {
        $updItem = $pdo->prepare("
            UPDATE `items`
            SET status = 'cocok/ditemukan',
                klaim_nama = :nama,
                klaim_nim = :identitas,
                klaim_kontak = :kontak,
                klaim_bukti = :bukti,
                klaim_foto = :foto
            WHERE id = :id
        ");
        $updItem->execute([
            ':nama'      => $klaimNama,
            ':identitas' => $klaimIdentitas,
            ':kontak'    => $klaimKontak,
            ':bukti'     => $klaimBukti,
            ':foto'      => $fotoBuktiPath,
            ':id'        => $itemId,
        ]);
    } else {
        $pdo->prepare("UPDATE `items` SET status = 'cocok/ditemukan' WHERE id = :id")->execute([':id' => $itemId]);
    }

    $pdo->commit();

    jsonResponse([
        'claim_id' => $claimId,
        'item_id'  => $itemId,
        'status'   => 'cocok/ditemukan',
        'message'  => 'Pengajuan klaim berhasil dikirim. Petugas Posko K3 akan memverifikasi bukti Anda dan menghubungi melalui WhatsApp.',
    ], 201);
} catch (Exception $e) {
    if ($pdo->inTransaction()) {
        $pdo->rollBack();
    }
    error_log('[FoundIt Klaim Error] ' . $e->getMessage());
    jsonError('Terjadi kesalahan saat menyimpan pengajuan klaim.', 500);
}
