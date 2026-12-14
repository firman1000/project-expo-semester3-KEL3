<?php

require_once __DIR__ . '/../config/cors.php';
require_once __DIR__ . '/../middleware/AuthMiddleware.php';
require_once __DIR__ . '/../controllers/DashboardController.php';

$middleware = new AuthMiddleware();
$middleware->checkRole('admin');

$controller = new DashboardController();
$controller->statistik();
