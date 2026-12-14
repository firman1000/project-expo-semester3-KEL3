<?php

require_once __DIR__ . '/../config/database.php';

class PenggunaController
{
    public function statistik($user)
    {
        global $pdo;

        $queryAntrean = $pdo->prepare(
            "SELECT COUNT(*) FROM antrean
             WHERE id_user = ?"
        );

        $queryAntrean->execute([$user['id_user']]);
        $totalAntrean = $queryAntrean->fetchColumn();

        $queryPerkara = $pdo->prepare(
            "SELECT COUNT(*) FROM perkara
             WHERE id_user = ?"
        );

        $queryPerkara->execute([$user['id_user']]);
        $totalPerkara = $queryPerkara->fetchColumn();

        header('Content-Type: application/json');

        echo json_encode([
            'status' => 'success',
            'data' => [
                'total_antrean' => (int) $totalAntrean,
                'total_perkara' => (int) $totalPerkara
            ]
        ]);
    }
}
