<?php

require_once __DIR__ . '/../config/cors.php';
require_once __DIR__ . '/../middleware/AuthMiddleware.php';

$auth = new AuthMiddleware();

$user = $auth->checkLogin();

header('Content-Type: application/json');

echo json_encode([
    'status' => 'success',
    'pesan' => 'Pengguna sudah login.',
    'data' => $user
]);
