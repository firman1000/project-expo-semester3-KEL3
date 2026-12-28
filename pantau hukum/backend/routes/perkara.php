<?php

require_once __DIR__ . '/../config/cors.php';
require_once __DIR__ . '/../middleware/AuthMiddleware.php';
require_once __DIR__ . '/../controllers/PerkaraController.php';

header('Content-Type: application/json; charset=UTF-8');

$middleware = new AuthMiddleware();
$controller = new PerkaraController();

// GET: Admin melihat semua perkara, Pengguna melihat perkaranya sendiri
if ($_SERVER['REQUEST_METHOD'] === 'GET') {

    $user = $middleware->checkLogin();

    if ($user['role'] === 'admin') {

        $controller->semua();

    } elseif ($user['role'] === 'pengguna') {

        $controller->perkaraSaya($user['id_user']);

    } else {

        http_response_code(403);

        echo json_encode([
            'status' => 'error',
            'pesan' => 'Anda tidak memiliki akses.'
        ]);
    }

// POST: Hanya Admin yang dapat menambahkan perkara
} elseif ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $admin = $middleware->checkRole('admin');

    $data = json_decode(
        file_get_contents('php://input'),
        true
    ) ?? [];

    $controller->tambah($data, $admin['id_user']);

// PUT: Hanya Admin yang dapat mengubah status perkara
} elseif ($_SERVER['REQUEST_METHOD'] === 'PUT') {

    $admin = $middleware->checkRole('admin');

    $data = json_decode(
        file_get_contents('php://input'),
        true
    ) ?? [];

    $controller->ubahStatus($data, $admin['id_user']);

} else {

    http_response_code(405);

    echo json_encode([
        'status' => 'error',
        'pesan' => 'Metode tidak diizinkan.'
    ]);
}