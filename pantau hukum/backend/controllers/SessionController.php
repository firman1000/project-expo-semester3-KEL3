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

        session_destroy();
    }
}
