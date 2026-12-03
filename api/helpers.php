<?php
// ============================================================
// HELPER BERSAMA BACKEND PHP (AUTH, VALIDASI, REDACT, UPLOAD)
// ============================================================

function initApi(array $allowedMethods = ['GET', 'POST', 'OPTIONS']): void {
    header('Content-Type: application/json; charset=utf-8');
    header('X-Content-Type-Options: nosniff');
    header('Access-Control-Allow-Methods: ' . implode(', ', $allowedMethods));
    header('Access-Control-Allow-Headers: Content-Type, X-Requested-With');

    if ($_SERVER['REQUEST_METHOD'] === 'OPTIONS') {
        http_response_code(200);
        exit;
    }

    if (!in_array($_SERVER['REQUEST_METHOD'], $allowedMethods, true)) {
        jsonError('Metode HTTP tidak diizinkan.', 405);
    }
}

function startAdminSession(): void {
    if (session_status() === PHP_SESSION_NONE) {
        $isHttps = !empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off';
        session_set_cookie_params([
            'lifetime' => 0,
            'path'     => '/',
            'secure'   => $isHttps,
            'httponly' => true,
            'samesite' => 'Lax',
        ]);
        session_name('FOUNDIT_ADMIN_SID');
        session_start();
    }
}

function getAuthenticatedAdmin(): ?array {
    startAdminSession();
    if (
        !empty($_SESSION['admin_id']) &&
        isset($_SESSION['admin_role']) &&
        strtolower((string)$_SESSION['admin_role']) === 'admin'
    ) {
        return [
            'id'       => (int)$_SESSION['admin_id'],
            'nim'      => (string)($_SESSION['admin_nim'] ?? 'admin'),
            'name'     => (string)($_SESSION['admin_name'] ?? 'Administrator'),
            'email'    => (string)($_SESSION['admin_email'] ?? ''),
            'role'     => 'admin',
        ];
    }
    return null;
}

function requireAdmin(): array {
    $admin = getAuthenticatedAdmin();
    if (!$admin) {
        jsonError('Akses ditolak. Silakan login sebagai Admin/Petugas Kampus terlebih dahulu.', 401);
    }
    return $admin;
}

/**
 * Guard server-side khusus halaman HTML/PHP Admin.
 * Menghentikan render sebelum satu byte pun dikirim jika belum login.
 */
function requireAdminPage(string $loginUrl = 'login_admin.php'): array {
    $admin = getAuthenticatedAdmin();
    if (!$admin) {
        header('Location: ' . $loginUrl);
        exit;
    }
    return $admin;
}

/**
 * Jika Admin sudah memiliki sesi valid, langsung alihkan ke dashboard.
 */
function redirectIfAdminLoggedIn(string $dashboardUrl = 'dashboard_admin.php'): void {
    if (getAuthenticatedAdmin()) {
        header('Location: ' . $dashboardUrl);
        exit;
    }
}

function getRequestBody(): array {
    $contentType = $_SERVER['CONTENT_TYPE'] ?? '';
    if (stripos($contentType, 'application/json') !== false) {
        $raw = file_get_contents('php://input');
        $decoded = json_decode($raw, true);
        return is_array($decoded) ? $decoded : [];
    }
    if (!empty($_POST)) {
        return $_POST;
    }
    $raw = file_get_contents('php://input');
    $decoded = json_decode($raw, true);
    return is_array($decoded) ? $decoded : [];
}

function jsonResponse($data, int $statusCode = 200, array $extra = []): void {
    http_response_code($statusCode);
    echo json_encode(array_merge([
        'success' => true,
        'data'    => $data,
        'error'   => null,
    ], $extra));
    exit;
}

function jsonError(string $message, int $statusCode = 400): void {
    http_response_code($statusCode);
    echo json_encode([
        'success' => false,
        'data'    => null,
        'error'   => $message,
    ]);
    exit;
}

function normalizeStatus(?string $raw): string {
    $s = strtolower(trim((string)$raw));
    if (in_array($s, ['cocok/ditemukan', 'cocok', 'ditemukan', 'proses', 'dalam klaim'], true)) {
        return 'cocok/ditemukan';
    }
    if (in_array($s, ['dikembalikan', 'selesai'], true)) {
        return 'dikembalikan';
    }
    if ($s === 'ditutup') {
        return 'ditutup';
    }
    return 'aktif';
}

function normalizePhone(string $phone): string {
    return preg_replace('/[^0-9]/', '', $phone);
}

function stripPrivateDescription(?string $rawDesc): string {
    $desc = trim((string)$rawDesc);
    if ($desc === '') {
        return '-';
    }
    $desc = preg_replace('/\|\s*Pelapor\s*:[^|]*/i', '', $desc);
    $desc = preg_replace('/\|\s*Kontak\s*:[^|]*/i', '', $desc);
    $desc = preg_replace('/^Kontak\s*:.*$/i', '', $desc);
    $desc = trim(preg_replace('/\s*\|\s*$/', '', $desc));
    return $desc !== '' ? $desc : '-';
}

/**
 * Filter ketat kolom barang untuk akses publik (tanpa login mahasiswa).
 * Data pribadi pelapor & pengklaim serta bukti kepemilikan TIDAK PERNAH dikirim ke publik.
 */
function formatPublicItem(array $row): array {
    $normStatus = normalizeStatus($row['status'] ?? 'aktif');
    $cleanDesc  = stripPrivateDescription($row['deskripsi'] ?? '');
    $pendingClaims = isset($row['pending_claims_count']) ? (int)$row['pending_claims_count'] : 0;

    return [
        'id'                => (int)$row['id'],
        'nama_barang'       => (string)($row['nama_barang'] ?? ''),
        'kategori'          => (string)($row['kategori'] ?? 'Lain-lain'),
        'deskripsi'         => $cleanDesc,
        'lokasi'            => (string)($row['lokasi'] ?? ''),
        'tanggal'           => (string)($row['tanggal'] ?? ''),
        'jenis'             => strtolower((string)($row['jenis'] ?? 'temuan')) === 'hilang' ? 'hilang' : 'temuan',
        'status'            => $normStatus,
        'penyimpanan'       => (string)($row['penyimpanan'] ?? '-'),
        'foto_url'          => !empty($row['foto_url']) ? (string)$row['foto_url'] : null,
        'verifikasi_status' => (string)($row['verifikasi_status'] ?? 'disetujui'),
        'sedang_diklaim'    => ($normStatus === 'cocok/ditemukan' || $pendingClaims > 0),
        'created_at'        => $row['created_at'] ?? null,
    ];
}

function generateTrackingCode(): string {
    return 'FI-' . strtoupper(bin2hex(random_bytes(2))) . '-' . strtoupper(bin2hex(random_bytes(2)));
}

function deleteUploadedFile(?string $relativePath): void {
    $rel = trim((string)$relativePath);
    if ($rel === '' || strpos($rel, 'assets/uploads/') !== 0 || strpos($rel, '..') !== false) {
        return;
    }
    $uploadsRoot = realpath(dirname(__DIR__) . '/assets/uploads');
    $fullPath = realpath(dirname(__DIR__) . '/' . $rel);
    if ($uploadsRoot && $fullPath && strpos($fullPath, $uploadsRoot . DIRECTORY_SEPARATOR) === 0 && is_file($fullPath)) {
        @unlink($fullPath);
    }
}

/**
 * Menyimpan file gambar yang diunggah (baik via $_FILES atau base64 data URI)
 * secara aman ke folder assets/uploads/<subdir>/ dengan validasi MIME & ukuran <= 5MB.
 */
function saveImageUpload(?string $fileInputName, ?string $base64Input, string $subdir = 'items'): ?string {
    $allowedMimes = [
        'image/jpeg' => 'jpg',
        'image/jpg'  => 'jpg',
        'image/png'  => 'png',
        'image/webp' => 'webp',
    ];
    $maxBytes = 5 * 1024 * 1024;
    $uploadDir = dirname(__DIR__) . '/assets/uploads/' . $subdir;
    if (!is_dir($uploadDir)) {
        mkdir($uploadDir, 0755, true);
    }

    // 1. Cek upload multipart ($_FILES)
    if ($fileInputName && !empty($_FILES[$fileInputName]['tmp_name']) && $_FILES[$fileInputName]['error'] === UPLOAD_ERR_OK) {
        $tmpPath = $_FILES[$fileInputName]['tmp_name'];
        $size    = (int)$_FILES[$fileInputName]['size'];
        if ($size > $maxBytes) {
            throw new InvalidArgumentException('Ukuran file gambar maksimal 5 MB.');
        }
        $finfo = new finfo(FILEINFO_MIME_TYPE);
        $mime  = $finfo->file($tmpPath);
        if (!isset($allowedMimes[$mime])) {
            throw new InvalidArgumentException('Format gambar tidak valid. Gunakan JPG, PNG, atau WEBP.');
        }
        $ext = $allowedMimes[$mime];
        $filename = $subdir . '_' . date('Ymd_His') . '_' . bin2hex(random_bytes(5)) . '.' . $ext;
        $targetPath = $uploadDir . '/' . $filename;
        if (!move_uploaded_file($tmpPath, $targetPath)) {
            throw new RuntimeException('Gagal menyimpan file foto ke server.');
        }
        return 'assets/uploads/' . $subdir . '/' . $filename;
    }

    // 2. Cek payload Data URI Base64
    $base64Input = trim((string)$base64Input);
    if ($base64Input === '') {
        return null;
    }

    // Jika input sudah berupa path lokal aman (assets/images/... atau assets/uploads/...) tanpa path traversal
    if (strpos($base64Input, '..') === false && preg_match('/^assets\/(images|uploads)\/[a-zA-Z0-9_\-\/\.]+$/', $base64Input)) {
        return $base64Input;
    }

    if (preg_match('/^data:(image\/(?:jpeg|jpg|png|webp));base64,(.+)$/i', $base64Input, $matches)) {
        $mime = strtolower($matches[1]);
        $binary = base64_decode($matches[2], true);
        if ($binary === false) {
            throw new InvalidArgumentException('Data gambar tidak valid.');
        }
        if (strlen($binary) > $maxBytes) {
            throw new InvalidArgumentException('Ukuran foto maksimal 5 MB.');
        }
        $imgInfo = @getimagesizefromstring($binary);
        if ($imgInfo === false || !isset($allowedMimes[$imgInfo['mime'] ?? ''])) {
            throw new InvalidArgumentException('File bukan gambar valid (JPG/PNG/WEBP).');
        }
        $ext = $allowedMimes[$imgInfo['mime']];
        $filename = $subdir . '_' . date('Ymd_His') . '_' . bin2hex(random_bytes(5)) . '.' . $ext;
        $targetPath = $uploadDir . '/' . $filename;
        if (file_put_contents($targetPath, $binary) === false) {
            throw new RuntimeException('Gagal menyimpan file gambar di server.');
        }
        return 'assets/uploads/' . $subdir . '/' . $filename;
    }

    throw new InvalidArgumentException('Format foto tidak dikenali.');
}
