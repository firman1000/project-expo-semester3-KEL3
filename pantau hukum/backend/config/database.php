<?php

date_default_timezone_set('Asia/Jakarta');

$host = getenv('DB_HOST') ?: '127.0.0.1';
$port = getenv('DB_PORT') ?: '3307';
$dbname = getenv('DB_NAME') ?: 'pantau_hukum';
$username = getenv('DB_USER') ?: 'pantau_user';

// Isi fallback dengan password lokal yang saat ini sudah digunakan.
$password = getenv('DB_PASSWORD') ?: 'ISI_PASSWORD_DATABASE_LOKAL';

try {
    $pdo = new PDO(
        "mysql:host=$host;port=$port;dbname=$dbname;charset=utf8mb4",
        $username,
        $password,
        [
            PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
            PDO::ATTR_EMULATE_PREPARES => false
        ]
    );
    $pdo->exec("SET time_zone = '+07:00'");

} catch (PDOException $e) {
    error_log('Koneksi database gagal: ' . $e->getMessage());
    http_response_code(500);
    die(json_encode([
        'status' => 'error',
        'pesan' => 'Koneksi database gagal.'
    ]));
}
