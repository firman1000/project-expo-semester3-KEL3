<?php

require_once __DIR__ . '/../config/database.php';

class DashboardController
{
    public function statistik()
    {
        global $pdo;

        $totalPengguna = $pdo->query(
            "SELECT COUNT(*) FROM users WHERE role = 'pengguna'"
        )->fetchColumn();

        $antreanHariIni = $pdo->query(
            "SELECT COUNT(*) FROM antrean
             WHERE tanggal_antrean = CURDATE()"
        )->fetchColumn();

        $perkaraAktif = $pdo->query(
            "SELECT COUNT(*) FROM perkara
             WHERE status_perkara NOT IN ('Selesai', 'Ditutup')"
        )->fetchColumn();

        $jadwalSidang = $pdo->query(
            "SELECT COUNT(*) FROM jadwal_sidang
             WHERE tanggal_sidang = CURDATE()"
        )->fetchColumn();

        header('Content-Type: application/json');

        echo json_encode([
            'status' => 'success',
            'data' => [
                'total_pengguna' => (int) $totalPengguna,
                'antrean_hari_ini' => (int) $antreanHariIni,
                'perkara_aktif' => (int) $perkaraAktif,
                'jadwal_sidang' => (int) $jadwalSidang
            ]
        ]);
    }
}
