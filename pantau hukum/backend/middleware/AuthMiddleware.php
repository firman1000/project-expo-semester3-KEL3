<?php

require_once __DIR__ . '/../controllers/SessionController.php';

class AuthMiddleware
{
    public function checkLogin()
    {
        $session = new SessionController();
        $user = $session->getUser();

        if (!$user) {
            http_response_code(401);

            header('Content-Type: application/json');

            echo json_encode([
                'status' => 'error',
                'pesan' => 'Silakan login terlebih dahulu.'
            ]);

            exit;
        }

        return $user;
    }

    public function checkRole($role)
    {
        $user = $this->checkLogin();

        if ($user['role'] !== $role) {
            http_response_code(403);

            header('Content-Type: application/json');

            echo json_encode([
                'status' => 'error',
                'pesan' => 'Anda tidak memiliki akses.'
            ]);

            exit;
        }

        return $user;
    }
}
