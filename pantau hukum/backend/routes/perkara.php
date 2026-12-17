
<?php

require_once __DIR__ . '/../config/cors.php';
require_once __DIR__ . '/../middleware/AuthMiddleware.php';
require_once __DIR__ . '/../controllers/PerkaraController.php';

header('Content-Type: application/json; charset=UTF-8');

// Memastikan pengguna yang mengakses adalah Admin
$middleware = new AuthMiddleware();
$user = $middleware->checkRole('admin');

// Membuat controller perkara
$controller = new PerkaraController();

// Menentukan proses berdasarkan HTTP method
if ($_SERVER['REQUEST_METHOD'] === 'GET') {

    $controller->semua();

} elseif ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $data = json_decode(
        file_get_contents('php://input'),
        true
    ) ?? [];

    $controller->tambah($data);

} elseif ($_SERVER['REQUEST_METHOD'] === 'PUT') {

    $data = json_decode(
        file_get_contents('php://input'),
        true
    ) ?? [];

    $controller->ubahStatus($data);

} else {

    http_response_code(405);

    echo json_encode([
        'status' => 'error',
        'pesan' => 'Metode tidak diizinkan.'
    ]);
}
