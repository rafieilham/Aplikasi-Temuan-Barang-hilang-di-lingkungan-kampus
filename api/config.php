<?php
// ============================================================
// KONFIGURASI APLIKASI & DATABASE MYSQL (FOUNDIT! POLIBATAM)
// Membaca file .env di root proyek agar kredensial tidak hardcoded.
// ============================================================

if (!function_exists('founditLoadEnv')) {
    function founditLoadEnv(string $envPath): array {
        $vars = [];
        if (!is_file($envPath) || !is_readable($envPath)) {
            return $vars;
        }
        $lines = file($envPath, FILE_IGNORE_NEW_LINES | FILE_SKIP_EMPTY_LINES);
        if (!$lines) {
            return $vars;
        }
        foreach ($lines as $line) {
            $trimmed = trim($line);
            if ($trimmed === '' || strpos($trimmed, '#') === 0) {
                continue;
            }
            $eqPos = strpos($trimmed, '=');
            if ($eqPos === false) {
                continue;
            }
            $key = trim(substr($trimmed, 0, $eqPos));
            $val = trim(substr($trimmed, $eqPos + 1));
            $val = trim($val, "\"'");
            if ($key !== '') {
                $vars[$key] = $val;
            }
        }
        return $vars;
    }
}

$envVars = founditLoadEnv(dirname(__DIR__) . '/.env');

return [
    'db_host' => $envVars['DB_HOST'] ?? (getenv('DB_HOST') ?: '127.0.0.1'),
    'db_port' => $envVars['DB_PORT'] ?? (getenv('DB_PORT') ?: '3306'),
    'db_name' => $envVars['DB_NAME'] ?? (getenv('DB_NAME') ?: 'foundit_pbl'),
    'db_user' => $envVars['DB_USER'] ?? (getenv('DB_USER') ?: 'root'),
    'db_pass' => $envVars['DB_PASS'] ?? (getenv('DB_PASS') !== false ? getenv('DB_PASS') : ''),
    'posko_wa' => $envVars['POSKO_WA'] ?? '6281374414869',
];
