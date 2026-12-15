<?php

class SessionController
{
    public function start()
    {
        if (session_status() === PHP_SESSION_NONE) {
            session_start();
        }
    }

    public function setUser($user)
    {
        $this->start();

        session_regenerate_id(true);

        $_SESSION['user'] = [
            'id_user' => $user['id_user'],
            'nama_lengkap' => $user['nama_lengkap'],
            'email' => $user['email'],
            'nomor_telepon' => $user['nomor_telepon'] ?? null,
            'foto_profil' => $user['foto_profil'] ?? null,
            'role' => $user['role']
        ];
    }

    public function getUser()
    {
        $this->start();

        return $_SESSION['user'] ?? null;
    }

    public function destroy()
    {
        $this->start();

        $_SESSION = [];

        if (ini_get('session.use_cookies')) {
            $params = session_get_cookie_params();

            setcookie(
                session_name(),
                '',
                time() - 42000,
                $params['path'],
                $params['domain'],
                $params['secure'],
                $params['httponly']
            );
        }

        session_destroy();
    }
}
