<?php

require_once __DIR__ . '/../config/cors.php';
require_once __DIR__ . '/../middleware/AuthMiddleware.php';
require_once __DIR__ . '/../controllers/LayananController.php';

$middleware = new AuthMiddleware();
$user = $middleware->checkLogin();

$controller = new LayananController();

header('Content-Type: application/json');

if ($_SERVER['REQUEST_METHOD'] === 'GET') {

    $controller->semua();

} elseif ($_SERVER['REQUEST_METHOD'] === 'POST') {

    if ($user['role'] !== 'admin') {
        http_response_code(403);

        echo json_encode([
            'status' => 'error',
            'pesan' => 'Hanya admin yang dapat menambahkan layanan.'
        ]);

        exit;
    }

    $data = json_decode(file_get_contents('php://input'), true) ?? [];
    $controller->tambah($data);

} elseif ($_SERVER['REQUEST_METHOD'] === 'DELETE') {

    if ($user['role'] !== 'admin') {
        http_response_code(403);

        echo json_encode([
            'status' => 'error',
            'pesan' => 'Hanya admin yang dapat menghapus layanan.'
        ]);

        exit;
    }

    $id = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);

    if (!$id || $id < 1) {
        http_response_code(422);

        echo json_encode([
            'status' => 'error',
            'pesan' => 'ID layanan tidak valid.'
        ]);

        exit;
    }

    $controller->hapus($id);

} else {

    http_response_code(405);

    echo json_encode([
        'status' => 'error',
        'pesan' => 'Metode tidak diizinkan.'
    ]);
}
