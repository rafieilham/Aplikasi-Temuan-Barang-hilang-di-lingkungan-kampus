<?php
// ============================================================
// PUBLIC API: KATALOG BARANG & DETAIL (TANPA LOGIN MAHASISWA)
// Hanya menampilkan barang yang telah disetujui admin & menyembunyikan data pribadi.
// ============================================================

require_once __DIR__ . '/helpers.php';
initApi(['GET', 'OPTIONS']);
require_once __DIR__ . '/db.php';

$appConfig = require __DIR__ . '/config.php';

try {
    // 1. Jika meminta detail 1 barang spesifik (?id=X)
    if (isset($_GET['id']) && $_GET['id'] !== '') {
        $id = (int)$_GET['id'];
        if ($id <= 0) {
            jsonError('ID barang tidak valid.', 400);
        }

        $stmt = $pdo->prepare("
            SELECT i.*,
                   (SELECT COUNT(*) FROM `claims` c WHERE c.item_id = i.id AND c.status_klaim = 'menunggu') AS pending_claims_count
            FROM `items` i
            WHERE i.id = :id AND i.verifikasi_status = 'disetujui'
            LIMIT 1
        ");
        $stmt->execute([':id' => $id]);
        $row = $stmt->fetch();

        if (!$row) {
            jsonError('Barang tidak ditemukan atau belum disetujui untuk publikasi.', 404);
        }

        $item = formatPublicItem($row);

        // Ambil maks 3 barang serupa yang juga sudah disetujui
        $relStmt = $pdo->prepare("
            SELECT i.*,
                   (SELECT COUNT(*) FROM `claims` c WHERE c.item_id = i.id AND c.status_klaim = 'menunggu') AS pending_claims_count
            FROM `items` i
            WHERE i.verifikasi_status = 'disetujui'
              AND i.id != :id
              AND i.kategori = :kat
            ORDER BY i.id DESC
            LIMIT 3
        ");
        $relStmt->execute([':id' => $id, ':kat' => $item['kategori']]);
        $related = array_map('formatPublicItem', $relStmt->fetchAll());

        // Jika kurang dari 3 pada kategori sama, lengkapi dengan item terbaru lain yang disetujui
        if (count($related) < 3) {
            $excludeIds = array_merge([$id], array_column($related, 'id'));
            $placeholders = implode(',', array_fill(0, count($excludeIds), '?'));
            $need = 3 - count($related);
            $fillStmt = $pdo->prepare("
                SELECT i.*,
                       (SELECT COUNT(*) FROM `claims` c WHERE c.item_id = i.id AND c.status_klaim = 'menunggu') AS pending_claims_count
                FROM `items` i
                WHERE i.verifikasi_status = 'disetujui'
                  AND i.id NOT IN ($placeholders)
                ORDER BY i.id DESC
                LIMIT $need
            ");
            $fillStmt->execute($excludeIds);
            foreach ($fillStmt->fetchAll() as $fr) {
                $related[] = formatPublicItem($fr);
            }
        }

        jsonResponse($item, 200, [
            'related'  => $related,
            'posko_wa' => $appConfig['posko_wa'] ?? '6281374414869',
        ]);
    }

    // 2. Daftar Katalog Publik (HANYA barang berstatus verifikasi_status = 'disetujui')
    $q        = trim((string)($_GET['q'] ?? ''));
    $kategori = trim((string)($_GET['kategori'] ?? ''));
    $jenis    = strtolower(trim((string)($_GET['jenis'] ?? '')));
    $status   = strtolower(trim((string)($_GET['status'] ?? '')));
    $lokasi   = trim((string)($_GET['lokasi'] ?? ''));

    $where = ["i.verifikasi_status = 'disetujui'"];
    $params = [];

    if ($q !== '') {
        $where[] = "(i.nama_barang LIKE :q1 OR i.deskripsi LIKE :q2 OR i.lokasi LIKE :q3 OR i.kategori LIKE :q4)";
        $like = '%' . $q . '%';
        $params[':q1'] = $like;
        $params[':q2'] = $like;
        $params[':q3'] = $like;
        $params[':q4'] = $like;
    }

    if ($kategori !== '' && strtolower($kategori) !== 'semua') {
        $where[] = "LOWER(i.kategori) = LOWER(:kategori)";
        $params[':kategori'] = $kategori;
    }

    if (in_array($jenis, ['temuan', 'hilang'], true)) {
        $where[] = "LOWER(i.jenis) = :jenis";
        $params[':jenis'] = $jenis;
    }

    if ($status !== '' && $status !== 'semua') {
        $normTarget = normalizeStatus($status);
        if ($normTarget === 'cocok/ditemukan') {
            $where[] = "LOWER(i.status) IN ('cocok/ditemukan', 'cocok', 'ditemukan', 'proses', 'dalam klaim')";
        } elseif ($normTarget === 'dikembalikan') {
            $where[] = "LOWER(i.status) IN ('dikembalikan', 'selesai')";
        } else {
            $where[] = "LOWER(i.status) = :status";
            $params[':status'] = $normTarget;
        }
    }

    if ($lokasi !== '' && strtolower($lokasi) !== 'semua') {
        $where[] = "LOWER(i.lokasi) LIKE LOWER(:lokasi)";
        $params[':lokasi'] = '%' . $lokasi . '%';
    }

    $sql = "
        SELECT i.*,
               (SELECT COUNT(*) FROM `claims` c WHERE c.item_id = i.id AND c.status_klaim = 'menunggu') AS pending_claims_count
        FROM `items` i
        WHERE " . implode(' AND ', $where) . "
        ORDER BY i.id DESC
    ";

    $stmt = $pdo->prepare($sql);
    $stmt->execute($params);
    $items = array_map('formatPublicItem', $stmt->fetchAll());

    // Statistik Ringkas dari DB Nyata
    $allApproved = $pdo->query("SELECT jenis, status, lokasi FROM `items` WHERE verifikasi_status = 'disetujui'")->fetchAll();
    $pendingCount = (int)$pdo->query("SELECT COUNT(*) FROM `items` WHERE verifikasi_status = 'menunggu'")->fetchColumn();

    $totalApproved = count($allApproved);
    $temuanCount = 0;
    $hilangCount = 0;
    $dikembalikanCount = 0;
    $dalamKlaimCount = 0;
    $hotspots = [
        'Gedung PES / Gedung Utama (GU)' => 0,
        'Tower A & Tower B'              => 0,
        'Perpustakaan'                   => 0,
        'Area Parkir & Kantin'           => 0,
    ];

    foreach ($allApproved as $row) {
        if (strtolower((string)$row['jenis']) === 'hilang') {
            $hilangCount++;
        } else {
            $temuanCount++;
        }
        $st = normalizeStatus($row['status']);
        if ($st === 'dikembalikan' || $st === 'ditutup') {
            $dikembalikanCount++;
        } elseif ($st === 'cocok/ditemukan') {
            $dalamKlaimCount++;
        }

        $lokLow = strtolower((string)$row['lokasi']);
        if (strpos($lokLow, 'pes') !== false || strpos($lokLow, 'gedung utama') !== false || strpos($lokLow, '(gu)') !== false) {
            $hotspots['Gedung PES / Gedung Utama (GU)']++;
        } elseif (strpos($lokLow, 'tower a') !== false || strpos($lokLow, 'tower b') !== false || strpos($lokLow, 'mohammad nasir') !== false) {
            $hotspots['Tower A & Tower B']++;
        } elseif (strpos($lokLow, 'perpustakaan') !== false) {
            $hotspots['Perpustakaan']++;
        } else {
            $hotspots['Area Parkir & Kantin']++;
        }
    }

    // Kategori Aktif dari Tabel MySQL categories
    $categories = $pdo->query("SELECT id, nama, deskripsi FROM `categories` WHERE status = 'Aktif' ORDER BY id ASC")->fetchAll();

    jsonResponse($items, 200, [
        'stats' => [
            'total_publikasi'     => $totalApproved,
            'ditemukan'           => $temuanCount,
            'hilang'              => $hilangCount,
            'dikembalikan'        => $dikembalikanCount,
            'dalam_klaim'         => $dalamKlaimCount,
            'menunggu_verifikasi' => $pendingCount,
        ],
        'hotspots'   => $hotspots,
        'categories' => $categories,
        'posko_wa'   => $appConfig['posko_wa'] ?? '6281374414869',
    ]);
} catch (Exception $e) {
    error_log('[FoundIt Katalog Error] ' . $e->getMessage());
    jsonError('Gagal memuat data katalog dari database.', 500);
}
