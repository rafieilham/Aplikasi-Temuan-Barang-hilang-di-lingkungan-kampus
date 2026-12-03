<?php
// ============================================================
// KONEKSI DATABASE MYSQL (PDO) FOUNDIT! POLIBATAM
// ============================================================

$appConfig = require __DIR__ . '/config.php';

$host = $appConfig['db_host'];
$port = $appConfig['db_port'];
$db   = $appConfig['db_name'];
$user = $appConfig['db_user'];
$pass = $appConfig['db_pass'];

try {
    $dsn = "mysql:host={$host};port={$port};dbname={$db};charset=utf8mb4";
    $options = [
        PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
        PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
        PDO::ATTR_EMULATE_PREPARES   => false,
    ];
    $pdo = new PDO($dsn, $user, $pass, $options);
} catch (PDOException $e) {
    error_log('[FoundIt DB Error] ' . $e->getMessage());
    if (!headers_sent()) {
        header('Content-Type: application/json; charset=utf-8');
    }
    http_response_code(500);
    echo json_encode([
        'success' => false,
        'error'   => 'Koneksi ke database MySQL gagal. Pastikan MySQL aktif di Laragon dan konfigurasi .env sesuai.',
        'data'    => null
    ]);
    exit;
}
