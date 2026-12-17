<?php

require_once __DIR__ . '/../config/cors.php';
require_once __DIR__ . '/../middleware/AuthMiddleware.php';
require_once __DIR__ . '/../controllers/UserController.php';

$middleware = new AuthMiddleware();

// Hanya Admin yang boleh melihat data pengguna
$middleware->checkRole('admin');

$controller = new UserController();

$controller->index();
