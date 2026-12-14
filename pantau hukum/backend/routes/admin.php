<?php

require_once __DIR__ . '/../config/cors.php';
require_once __DIR__ . '/../middleware/AuthMiddleware.php';

$middleware = new AuthMiddleware();
$user = $middleware->checkRole('admin');

header('Content-Type: application/json');

echo json_encode([
    'status' => 'success',
    'pesan' => 'Selamat datang di dashboard Admin.',
    'data' => $user
]);
