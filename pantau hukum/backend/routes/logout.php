<?php

require_once __DIR__ . '/../config/cors.php';
require_once __DIR__ . '/../controllers/SessionController.php';

$session = new SessionController();
$session->destroy();

header('Content-Type: application/json');

echo json_encode([
    'status' => 'success',
    'pesan' => 'Logout berhasil.'
]);
