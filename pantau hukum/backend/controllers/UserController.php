<?php

require_once __DIR__ . '/../config/database.php';

class UserController
{
    public function index()
    {
        global $pdo;

        header('Content-Type: application/json; charset=UTF-8');

        try {
            $query = $pdo->prepare(
                "SELECT
                    id_user,
                    nama_lengkap,
                    email,
                    nomor_telepon,
                    role,
                    created_at
                 FROM users
                 WHERE role = :role
                 ORDER BY id_user DESC"
            );

            $query->execute([
                ':role' => 'pengguna'
            ]);

            $users = $query->fetchAll();

            echo json_encode([
                'status' => 'success',
                'pesan' => 'Data pengguna berhasil dimuat.',
                'data' => $users
            ]);

        } catch (PDOException $e) {
            http_response_code(500);

            echo json_encode([
                'status' => 'error',
                'pesan' => 'Gagal mengambil data pengguna.'
            ]);
        }
    }
}
