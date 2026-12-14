
<?php

require_once __DIR__ . '/../config/database.php';

class UserController
{
    public function index()
    {
        global $pdo;

        $query = $pdo->query(
            "SELECT id_user, nama_lengkap, email, nomor_telepon, role
             FROM users
             ORDER BY id_user DESC"
        );

        $users = $query->fetchAll();

        header('Content-Type: application/json');

        echo json_encode([
            'status' => 'success',
            'data' => $users
        ]);
    }
}
