
<?php

require_once __DIR__ . '/../config/cors.php';
require_once __DIR__ . '/../middleware/AuthMiddleware.php';
require_once __DIR__ . '/../controllers/LayananController.php';

header('Content-Type: application/json');

$middleware = new AuthMiddleware();
$user = $middleware->checkLogin();

$controller = new LayananController();

$method = $_SERVER['REQUEST_METHOD'];

switch ($method) {

    // Mengambil data layanan
    case 'GET':
        $controller->semua();
        break;

    // Menambahkan layanan
    case 'POST':

        if ($user['role'] !== 'admin') {
            http_response_code(403);

            echo json_encode([
                'status' => 'error',
                'pesan' => 'Hanya admin yang dapat menambahkan layanan.'
            ]);

            break;
        }

        $data = json_decode(
            file_get_contents('php://input'),
            true
        ) ?? [];

        $controller->tambah($data);
        break;

    // Mengubah layanan
    case 'PUT':

        if ($user['role'] !== 'admin') {
            http_response_code(403);

            echo json_encode([
                'status' => 'error',
                'pesan' => 'Hanya admin yang dapat mengubah layanan.'
            ]);

            break;
        }

        $id = filter_input(
            INPUT_GET,
            'id',
            FILTER_VALIDATE_INT
        );

        if (!$id || $id < 1) {
            http_response_code(422);

            echo json_encode([
                'status' => 'error',
                'pesan' => 'ID layanan tidak valid.'
            ]);

            break;
        }

        $data = json_decode(
            file_get_contents('php://input'),
            true
        ) ?? [];

        $controller->ubah($id, $data);
        break;

    // Menghapus layanan
    case 'DELETE':

        if ($user['role'] !== 'admin') {
            http_response_code(403);

            echo json_encode([
                'status' => 'error',
                'pesan' => 'Hanya admin yang dapat menghapus layanan.'
            ]);

            break;
        }

        $id = filter_input(
            INPUT_GET,
            'id',
            FILTER_VALIDATE_INT
        );

        if (!$id || $id < 1) {
            http_response_code(422);

            echo json_encode([
                'status' => 'error',
                'pesan' => 'ID layanan tidak valid.'
            ]);

            break;
        }

        $controller->hapus($id);
        break;

    default:
        http_response_code(405);

        echo json_encode([
            'status' => 'error',
            'pesan' => 'Metode tidak diizinkan.'
        ]);
        break;
}
