
<?php

require_once __DIR__ . '/../config/cors.php';
require_once __DIR__ . '/../middleware/AuthMiddleware.php';
require_once __DIR__ . '/../controllers/AntreanController.php';

header('Content-Type: application/json');

$middleware = new AuthMiddleware();
$user = $middleware->checkLogin();

$controller = new AntreanController();

$method = $_SERVER['REQUEST_METHOD'];

switch ($method) {

    // ADMIN melihat semua antrean
    // PENGGUNA hanya melihat antrean miliknya
    case 'GET':

        if ($user['role'] === 'admin') {
            $controller->semua();

        } elseif ($user['role'] === 'pengguna') {
            $controller->milikSaya($user['id_user']);

        } else {
            http_response_code(403);

            echo json_encode([
                'status' => 'error',
                'pesan' => 'Anda tidak memiliki akses.'
            ]);
        }

        break;

    // PENGGUNA mendaftarkan antrean
    case 'POST':

        if ($user['role'] !== 'pengguna') {
            http_response_code(403);

            echo json_encode([
                'status' => 'error',
                'pesan' => 'Hanya pengguna yang dapat mendaftar antrean.'
            ]);

            break;
        }

        $controller->daftar($user['id_user']);

        break;

    // ADMIN mengubah status antrean
    case 'PUT':

        if ($user['role'] !== 'admin') {
            http_response_code(403);

            echo json_encode([
                'status' => 'error',
                'pesan' => 'Hanya admin yang dapat mengubah status antrean.'
            ]);

            break;
        }

        $controller->ubahStatus();

        break;

    default:

        http_response_code(405);

        echo json_encode([
            'status' => 'error',
            'pesan' => 'Metode tidak diizinkan.'
        ]);

        break;
}
