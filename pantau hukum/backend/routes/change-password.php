<?php

require_once __DIR__ . '/../config/cors.php';
require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../middleware/AuthMiddleware.php';

header('Content-Type: application/json');

try {
    if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
        http_response_code(405);
        echo json_encode([
            'status' => 'error',
            'pesan' => 'Metode tidak diizinkan.'
        ]);
        exit;
    }

    $userSession = (new AuthMiddleware())->checkLogin();
    $idUser = (int)($userSession['id_user'] ?? 0);

    if ($idUser <= 0) {
        http_response_code(401);
        echo json_encode([
            'status' => 'error',
            'pesan' => 'Sesi pengguna tidak valid.'
        ]);
        exit;
    }

    $input = json_decode(file_get_contents('php://input'), true);

    $passwordLama = $input['password_lama'] ?? '';
    $passwordBaru = $input['password_baru'] ?? '';
    $konfirmasiPassword = $input['konfirmasi_password'] ?? '';

    if (!$passwordLama || !$passwordBaru || !$konfirmasiPassword) {
        http_response_code(400);
        echo json_encode([
            'status' => 'error',
            'pesan' => 'Semua kolom password wajib diisi.'
        ]);
        exit;
    }

    if (strlen($passwordBaru) < 8) {
        http_response_code(400);
        echo json_encode([
            'status' => 'error',
            'pesan' => 'Password baru minimal 8 karakter.'
        ]);
        exit;
    }

    if ($passwordBaru !== $konfirmasiPassword) {
        http_response_code(400);
        echo json_encode([
            'status' => 'error',
            'pesan' => 'Konfirmasi password baru tidak cocok.'
        ]);
        exit;
    }

    $stmt = $pdo->prepare(
        'SELECT password FROM users WHERE id_user = :id_user LIMIT 1'
    );
    $stmt->execute(['id_user' => $idUser]);
    $user = $stmt->fetch(PDO::FETCH_ASSOC);

    if (!$user || !password_verify($passwordLama, $user['password'])) {
        http_response_code(400);
        echo json_encode([
            'status' => 'error',
            'pesan' => 'Password lama yang Anda masukkan salah.'
        ]);
        exit;
    }

    $passwordHash = password_hash($passwordBaru, PASSWORD_DEFAULT);

    $update = $pdo->prepare(
        'UPDATE users SET password = :password WHERE id_user = :id_user'
    );

    $update->execute([
        'password' => $passwordHash,
        'id_user' => $idUser
    ]);

    echo json_encode([
        'status' => 'success',
        'pesan' => 'Password berhasil diperbarui.'
    ]);

} catch (Throwable $e) {
    http_response_code(500);
    echo json_encode([
        'status' => 'error',
        'pesan' => 'Terjadi kesalahan saat memperbarui password.'
    ]);
}
