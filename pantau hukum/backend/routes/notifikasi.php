<?php

require_once __DIR__ . '/../config/cors.php';
require_once __DIR__ . '/../middleware/AuthMiddleware.php';
require_once __DIR__ . '/../controllers/NotifikasiController.php';

header('Content-Type: application/json; charset=UTF-8');

$middleware = new AuthMiddleware();
$user = $middleware->checkLogin();
$controller = new NotifikasiController();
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
} elseif ($method === 'POST' && $user['role'] === 'admin') {
    $data = json_decode(file_get_contents('php://input'), true) ?? [];
    $controller->buat($data);
} elseif ($method === 'PUT' && $user['role'] === 'pengguna') {
    $data = json_decode(file_get_contents('php://input'), true) ?? [];
    $controller->tandaiDibaca(
        $data['id_notifikasi'] ?? null,
        $user['id_user']
    );
} elseif ($method === 'DELETE' && $user['role'] === 'pengguna') {
    $id = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);
    $semua = filter_input(INPUT_GET, 'semua', FILTER_VALIDATE_BOOL);
    if ($semua) {
        $controller->hapusSemua($user['id_user']);
    } else {
        $controller->hapus($id, $user['id_user']);
    }
} elseif ($method === 'DELETE' && $user['role'] === 'admin') {
    $controller->hapus(filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT));
} elseif (in_array($method, ['POST', 'PUT', 'DELETE'], true)) {
    http_response_code(403);
    echo json_encode([
        'status' => 'error',
        'pesan' => 'Anda tidak memiliki akses untuk tindakan ini.'
    ]);
} else {
    http_response_code(405);
    echo json_encode([
        'status' => 'error',
        'pesan' => 'Metode tidak diizinkan.'
    ]);
}
