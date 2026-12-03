<?php
// ============================================================
// PUBLIC API: CEK STATUS LAPORAN PELAPOR (TANPA LOGIN)
// Memakai kode_lacak unik ATAU (ID laporan + 4 digit akhir No. WA).
// ============================================================

require_once __DIR__ . '/helpers.php';
initApi(['GET', 'OPTIONS']);
require_once __DIR__ . '/db.php';

function formatReportStatusRow(array $row): array {
    $normStatus = normalizeStatus($row['status'] ?? 'aktif');
    return [
        'id'                   => (int)$row['id'],
        'kode_laporan'         => 'L' . str_pad((string)$row['id'], 3, '0', STR_PAD_LEFT),
        'kode_lacak'           => (string)($row['kode_lacak'] ?? ''),
        'nama_barang'          => (string)($row['nama_barang'] ?? ''),
        'kategori'             => (string)($row['kategori'] ?? 'Lain-lain'),
        'jenis'                => strtolower((string)($row['jenis'] ?? 'temuan')),
        'lokasi'               => (string)($row['lokasi'] ?? '-'),
        'tanggal'              => (string)($row['tanggal'] ?? '-'),
        'status'               => $normStatus,
        'verifikasi_status'    => strtolower((string)($row['verifikasi_status'] ?? 'menunggu')),
        'catatan_admin'        => (string)($row['catatan_admin'] ?? ''),
        'penyimpanan'          => (string)($row['penyimpanan'] ?? '-'),
        'foto_url'             => $row['foto_url'] ?: null,
        'pending_claims_count' => isset($row['pending_claims_count']) ? (int)$row['pending_claims_count'] : 0,
        'total_claims_count'   => isset($row['total_claims_count']) ? (int)$row['total_claims_count'] : 0,
        'created_at'           => (string)($row['created_at'] ?? ''),
    ];
}

try {
    // 1. Batch check dari riwayat perangkat (?codes=FI-...,FI-...)
    if (isset($_GET['codes']) && trim((string)$_GET['codes']) !== '') {
        $rawCodes = explode(',', (string)$_GET['codes']);
        $codes = [];
        foreach ($rawCodes as $c) {
            $clean = strtoupper(trim($c));
            if (preg_match('/^FI-[A-Z0-9]{4}-[A-Z0-9]{4}$/', $clean)) {
                $codes[] = $clean;
            }
        }
        $codes = array_values(array_unique(array_slice($codes, 0, 15)));
        if (empty($codes)) {
            jsonResponse([]);
        }

        $placeholders = implode(',', array_fill(0, count($codes), '?'));
        $stmt = $pdo->prepare("
            SELECT i.*,
                   (SELECT COUNT(*) FROM `claims` c WHERE c.item_id = i.id AND c.status_klaim = 'menunggu') AS pending_claims_count,
                   (SELECT COUNT(*) FROM `claims` c WHERE c.item_id = i.id) AS total_claims_count
            FROM `items` i
            WHERE i.kode_lacak IN ($placeholders)
            ORDER BY i.id DESC
        ");
        $stmt->execute($codes);
        $list = array_map('formatReportStatusRow', $stmt->fetchAll());
        jsonResponse($list);
    }

    // 2. Pencarian tunggal dengan Kode Lacak (?kode=FI-XXXX-XXXX)
    $kode = strtoupper(trim((string)($_GET['kode'] ?? '')));
    if ($kode !== '') {
        if (!preg_match('/^FI-[A-Z0-9]{4}-[A-Z0-9]{4}$/', $kode)) {
            jsonError('Format kode lacak tidak valid (contoh: FI-A1B2-C3D4).', 400);
        }
        $stmt = $pdo->prepare("
            SELECT i.*,
                   (SELECT COUNT(*) FROM `claims` c WHERE c.item_id = i.id AND c.status_klaim = 'menunggu') AS pending_claims_count,
                   (SELECT COUNT(*) FROM `claims` c WHERE c.item_id = i.id) AS total_claims_count
            FROM `items` i
            WHERE UPPER(i.kode_lacak) = :kode
            LIMIT 1
        ");
        $stmt->execute([':kode' => $kode]);
        $row = $stmt->fetch();
        if (!$row) {
            jsonError('Laporan dengan kode lacak tersebut tidak ditemukan.', 404);
        }
        jsonResponse(formatReportStatusRow($row));
    }

    // 3. Pencarian alternatif dengan Nomor Laporan (L060 / 60) + 4 digit akhir No. WhatsApp
    $rawId = strtoupper(trim((string)($_GET['id'] ?? '')));
    $last4 = normalizePhone((string)($_GET['last4'] ?? ''));
    $numericId = (int)preg_replace('/[^0-9]/', '', $rawId);

    if ($numericId > 0 || $last4 !== '') {
        if ($numericId <= 0) {
            jsonError('Nomor laporan tidak valid (contoh: L060 atau 60).', 400);
        }
        if (strlen($last4) !== 4) {
            jsonError('Masukkan tepat 4 digit terakhir nomor WhatsApp yang digunakan saat melapor.', 400);
        }

        $stmt = $pdo->prepare("
            SELECT i.*,
                   (SELECT COUNT(*) FROM `claims` c WHERE c.item_id = i.id AND c.status_klaim = 'menunggu') AS pending_claims_count,
                   (SELECT COUNT(*) FROM `claims` c WHERE c.item_id = i.id) AS total_claims_count
            FROM `items` i
            WHERE i.id = :id
            LIMIT 1
        ");
        $stmt->execute([':id' => $numericId]);
        $row = $stmt->fetch();

        $storedPhone = normalizePhone((string)($row['pelapor_kontak'] ?? ''));
        if (!$row || strlen($storedPhone) < 4 || substr($storedPhone, -4) !== $last4) {
            jsonError('Data laporan tidak ditemukan atau 4 digit terakhir nomor kontak tidak cocok.', 404);
        }

        jsonResponse(formatReportStatusRow($row));
    }

    jsonError('Masukkan Kode Lacak atau Nomor Laporan beserta 4 digit akhir nomor WhatsApp.', 400);
} catch (Exception $e) {
    error_log('[FoundIt Cek Laporan Error] ' . $e->getMessage());
    jsonError('Gagal memeriksa status laporan dari database.', 500);
}
