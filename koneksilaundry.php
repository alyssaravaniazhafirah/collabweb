<?php
mysqli_report(MYSQLI_REPORT_ERROR | MYSQLI_REPORT_STRICT);

$host = getenv('DB_HOST') ?: '127.0.0.1';
$username = getenv('DB_USER') ?: 'root';
$password = getenv('DB_PASSWORD') ?: '';
$database = getenv('DB_NAME') ?: 'db_laundry';
$port = (int) (getenv('DB_PORT') ?: 3306);

try {
    $koneksi = new mysqli($host, $username, $password, $database, $port);
    $koneksi->set_charset('utf8mb4');
} catch (mysqli_sql_exception $error) {
    http_response_code(500);
    $safeMessage = htmlspecialchars($error->getMessage(), ENT_QUOTES, 'UTF-8');
    exit(
        '<!doctype html><html lang="id"><meta charset="utf-8"><title>Koneksi database gagal</title>' .
        '<body style="font:16px Arial,sans-serif;max-width:680px;margin:12vh auto;padding:24px;color:#24324a">' .
        '<h1>Koneksi ke database gagal</h1><p>Pastikan MySQL aktif, database <strong>' .
        htmlspecialchars($database, ENT_QUOTES, 'UTF-8') .
        '</strong> tersedia, dan konfigurasi DB_HOST, DB_PORT, DB_USER, serta DB_PASSWORD sudah benar.</p>' .
        '<pre style="white-space:pre-wrap;color:#9b2c2c">' . $safeMessage . '</pre></body></html>'
    );
}