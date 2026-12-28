<?php

require_once __DIR__ . '/../config/cors.php';
require_once __DIR__ . '/../middleware/AuthMiddleware.php';
require_once __DIR__ . '/../controllers/JadwalSidangController.php';

header('Content-Type: application/json; charset=UTF-8');

$middleware = new AuthMiddleware();
$user = $middleware->checkLogin();
$controller = new JadwalSidangController();
$method = $_SERVER['REQUEST_METHOD'];

if ($method === 'GET') {
    if ($user['role'] === 'admin') {
        $controller->semua();
    } elseif ($user['role'] === 'pengguna') {
        $controller->milikPengguna($user['id_user']);
    } else {
        http_response_code(403);
        echo json_encode([
            'status' => 'error',
            'pesan' => 'Anda tidak memiliki akses.'
        ]);
    }
} elseif ($method === 'PUT' && $user['role'] === 'admin') {
    $id = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);
    $data = json_decode(file_get_contents('php://input'), true) ?? [];
    $controller->ubah($id, $data);
} elseif ($method === 'DELETE' && $user['role'] === 'admin') {
    $controller->hapus(filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT));
} elseif ($method === 'POST' && $user['role'] === 'admin') {
    http_response_code(405);
    echo json_encode([
        'status' => 'error',
        'pesan' => 'Jadwal baru hanya dapat ditetapkan melalui menu Daftar Sidang.'
    ]);
} elseif (in_array($method, ['POST', 'PUT', 'DELETE'], true)) {
    http_response_code(403);
    echo json_encode([
        'status' => 'error',
        'pesan' => 'Hanya admin yang dapat mengelola jadwal sidang.'
    ]);
} else {
    http_response_code(405);
    echo json_encode([
        'status' => 'error',
        'pesan' => 'Metode tidak diizinkan.'
    ]);
}
