<?php

require_once __DIR__ . '/SessionController.php';
require_once __DIR__ . '/../config/database.php';

class AuthController
{
    public function register()
    {
        header('Content-Type: application/json');

        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            http_response_code(405);
            echo json_encode([
                'status' => 'error',
                'pesan' => 'Metode tidak diizinkan.'
            ]);
            return;
        }

        $data = json_decode(file_get_contents('php://input'), true);

        $nama = trim($data['nama_lengkap'] ?? '');
        $email = trim($data['email'] ?? '');
        $telepon = trim($data['nomor_telepon'] ?? '');
        $password = $data['password'] ?? '';

        if ($nama === '' || $email === '' || $telepon === '' || $password === '') {
            http_response_code(400);
            echo json_encode([
                'status' => 'error',
                'pesan' => 'Semua kolom wajib diisi.'
            ]);
            return;
        }

        if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
            http_response_code(400);
            echo json_encode([
                'status' => 'error',
                'pesan' => 'Format email tidak valid.'
            ]);
            return;
        }

        if (strlen($password) < 8) {
            http_response_code(400);
            echo json_encode([
                'status' => 'error',
                'pesan' => 'Password minimal 8 karakter.'
            ]);
            return;
        }

        global $pdo;

        try {
            $cek = $pdo->prepare(
                "SELECT id_user FROM users WHERE email = ?"
            );

            $cek->execute([$email]);

            if ($cek->fetch()) {
                http_response_code(409);
                echo json_encode([
                    'status' => 'error',
                    'pesan' => 'Email sudah terdaftar.'
                ]);
                return;
            }

            $hashPassword = password_hash($password, PASSWORD_DEFAULT);

            $query = $pdo->prepare(
                "INSERT INTO users
                (nama_lengkap, email, nomor_telepon, password, role)
                VALUES (?, ?, ?, ?, 'pengguna')"
            );

            $query->execute([
                $nama,
                $email,
                $telepon,
                $hashPassword
            ]);

            http_response_code(201);

            echo json_encode([
                'status' => 'success',
                'pesan' => 'Registrasi berhasil.'
            ]);

        } catch (PDOException $e) {
            http_response_code(500);
            echo json_encode([
                'status' => 'error',
                'pesan' => 'Terjadi kesalahan pada database.'
            ]);
        }
    }

    public function login()
    {
        header('Content-Type: application/json');

        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            http_response_code(405);
            echo json_encode([
                'status' => 'error',
                'pesan' => 'Metode tidak diizinkan.'
            ]);
            return;
        }

        $data = json_decode(file_get_contents('php://input'), true);

        $email = trim($data['email'] ?? '');
        $password = $data['password'] ?? '';

        if ($email === '' || $password === '') {
            http_response_code(400);
            echo json_encode([
                'status' => 'error',
                'pesan' => 'Email dan password wajib diisi.'
            ]);
            return;
        }

        global $pdo;

        try {
            $query = $pdo->prepare(
                "SELECT
                    id_user,
                    nama_lengkap,
                    email,
                    nomor_telepon,
                    foto_profil,
                    password,
                    role
                 FROM users
                 WHERE email = ?
                 LIMIT 1"
            );

            $query->execute([$email]);

            $user = $query->fetch(PDO::FETCH_ASSOC);

            if (!$user || !password_verify($password, $user['password'])) {
                http_response_code(401);
                echo json_encode([
                    'status' => 'error',
                    'pesan' => 'Email atau password salah.'
                ]);
                return;
            }

            unset($user['password']);

            $session = new SessionController();
            $session->setUser($user);

            echo json_encode([
                'status' => 'success',
                'pesan' => 'Login berhasil.',
                'data' => $user
            ]);

        } catch (PDOException $e) {
            http_response_code(500);
            echo json_encode([
                'status' => 'error',
                'pesan' => 'Terjadi kesalahan saat login.'
            ]);
        }
    }
}
