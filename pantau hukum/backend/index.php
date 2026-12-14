
<?php

header('Content-Type: application/json');

require_once __DIR__ . '/config/database.php';

echo json_encode([
    'status' => 'success',
    'pesan' => 'API PANTAU-HUKUM berhasil dijalankan!'
]);
