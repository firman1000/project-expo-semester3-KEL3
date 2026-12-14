<?php

require_once __DIR__ . '/../config/cors.php';
require_once __DIR__ . '/../middleware/AuthMiddleware.php';
require_once __DIR__ . '/../controllers/PenggunaController.php';

$middleware = new AuthMiddleware();
$user = $middleware->checkRole('pengguna');

$controller = new PenggunaController();
$controller->statistik($user);
