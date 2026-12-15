
<?php

require_once __DIR__ . '/../config/cors.php';
require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../middleware/AuthMiddleware.php';

header('Content-Type: application/json; charset=UTF-8');

try {
    $auth = new AuthMiddleware();
    $userSession = $auth->checkLogin();

    $idUser = (int) ($userSession['id_user'] ?? 0);

    if ($idUser <= 0) {
        http_response_code(401);
        echo json_encode([
            'status' => 'error',
            'pesan' => 'Sesi pengguna tidak valid.'
        ]);
        exit;
    }

    $query = $pdo->prepare(
        "SELECT
            id_user,
            nama_lengkap,
            email,
            nomor_telepon,
            foto_profil,
            role
        FROM users
        WHERE id_user = :id_user
        LIMIT 1"
    );

    $query->execute([
        'id_user' => $idUser
    ]);

    $user = $query->fetch(PDO::FETCH_ASSOC);

    if (!$user) {
        http_response_code(404);
        echo json_encode([
            'status' => 'error',
            'pesan' => 'Data pengguna tidak ditemukan.'
        ]);
        exit;
    }

    echo json_encode([
        'status' => 'success',
        'pesan' => 'Data profil berhasil diambil.',
        'data' => $user
    ]);

} catch (Throwable $e) {
    http_response_code(500);
    echo json_encode([
        'status' => 'error',
        'pesan' => 'Gagal mengambil data profil.'
    ]);
}
