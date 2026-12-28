<?php

require_once __DIR__ . '/../config/database.php';

class DaftarSidangController
{
    public function semua()
    {
        global $pdo;

        try {
            $query = $pdo->query("
                SELECT
                    ps.id_permohonan,
                    ps.id_perkara,
                    ps.id_user,
                    ps.id_jadwal,
                    ps.keterangan AS keterangan_permohonan,
                    ps.status,
                    ps.created_at,
                    p.nomor_perkara,
                    p.nama_perkara,
                    u.nama_lengkap,
                    j.tanggal_sidang,
                    j.waktu_sidang,
                    j.lokasi,
                    j.keterangan AS keterangan_jadwal
                FROM permohonan_sidang ps
                INNER JOIN perkara p ON p.id_perkara = ps.id_perkara
                INNER JOIN users u ON u.id_user = ps.id_user
                LEFT JOIN jadwal_sidang j ON j.id_jadwal = ps.id_jadwal
                ORDER BY
                    CASE WHEN ps.status = 'menunggu_jadwal' THEN 0 ELSE 1 END,
                    ps.created_at DESC
            ");

            echo json_encode([
                'status' => 'success',
                'pesan' => 'Daftar permohonan sidang berhasil dimuat.',
                'data' => $query->fetchAll(PDO::FETCH_ASSOC)
            ]);
        } catch (PDOException $error) {
            error_log($error->getMessage());
            http_response_code(500);

            echo json_encode([
                'status' => 'error',
                'pesan' => 'Gagal memuat daftar permohonan sidang.'
            ]);
        }
    }

    public function milikPengguna($idUser)
    {
        global $pdo;

        try {
            $query = $pdo->prepare("
                SELECT
                    ps.id_permohonan,
                    ps.id_perkara,
                    ps.id_jadwal,
                    ps.keterangan AS keterangan_permohonan,
                    ps.status,
                    ps.created_at,
                    p.nomor_perkara,
                    p.nama_perkara,
                    j.tanggal_sidang,
                    j.waktu_sidang,
                    j.lokasi,
                    j.keterangan AS keterangan_jadwal
                FROM permohonan_sidang ps
                INNER JOIN perkara p ON p.id_perkara = ps.id_perkara
                LEFT JOIN jadwal_sidang j ON j.id_jadwal = ps.id_jadwal
                WHERE ps.id_user = ?
                ORDER BY ps.created_at DESC
            ");
            $query->execute([$idUser]);

            echo json_encode([
                'status' => 'success',
                'pesan' => 'Permohonan sidang Anda berhasil dimuat.',
                'data' => $query->fetchAll(PDO::FETCH_ASSOC)
            ]);
        } catch (PDOException $error) {
            error_log($error->getMessage());
            http_response_code(500);

            echo json_encode([
                'status' => 'error',
                'pesan' => 'Gagal memuat permohonan sidang Anda.'
            ]);
        }
    }

    public function buatPermohonan($idUser, $data)
    {
        global $pdo;

        $idPerkara = filter_var(
            $data['id_perkara'] ?? null,
            FILTER_VALIDATE_INT
        );
        $keterangan = $data['keterangan'] ?? '';
        if (!is_string($keterangan)) {
            http_response_code(422);
            echo json_encode([
                'status' => 'error',
                'pesan' => 'Catatan permohonan tidak valid.'
            ]);
            return;
        }
        $keterangan = trim($keterangan);

        if (!$idPerkara || $idPerkara < 1 || strlen($keterangan) > 2000) {
            http_response_code(422);
            echo json_encode([
                'status' => 'error',
                'pesan' => 'Perkara tidak valid atau catatan terlalu panjang.'
            ]);
            return;
        }

        try {
            $pdo->beginTransaction();

            $perkara = $pdo->prepare("
                SELECT id_perkara
                FROM perkara
                WHERE id_perkara = ? AND id_user = ?
                FOR UPDATE
            ");
            $perkara->execute([$idPerkara, $idUser]);

            if (!$perkara->fetch()) {
                $pdo->rollBack();
                http_response_code(404);
                echo json_encode([
                    'status' => 'error',
                    'pesan' => 'Perkara tidak ditemukan pada akun Anda.'
                ]);
                return;
            }

            $permohonanAktif = $pdo->prepare("
                SELECT id_permohonan
                FROM permohonan_sidang
                WHERE id_perkara = ? AND status = 'menunggu_jadwal'
                LIMIT 1
                FOR UPDATE
            ");
            $permohonanAktif->execute([$idPerkara]);

            if ($permohonanAktif->fetch()) {
                $pdo->rollBack();
                http_response_code(409);
                echo json_encode([
                    'status' => 'error',
                    'pesan' => 'Permohonan untuk perkara ini masih menunggu jadwal.'
                ]);
                return;
            }

            $insert = $pdo->prepare("
                INSERT INTO permohonan_sidang (id_perkara, id_user, keterangan)
                VALUES (?, ?, ?)
            ");
            $insert->execute([
                $idPerkara,
                $idUser,
                $keterangan !== '' ? $keterangan : null
            ]);
            $idPermohonan = (int) $pdo->lastInsertId();

            $pdo->commit();

            http_response_code(201);
            echo json_encode([
                'status' => 'success',
                'pesan' => 'Permohonan jadwal sidang berhasil dikirim.',
                'data' => ['id_permohonan' => $idPermohonan]
            ]);
        } catch (PDOException $error) {
            if ($pdo->inTransaction()) {
                $pdo->rollBack();
            }

            error_log($error->getMessage());
            http_response_code(500);
            echo json_encode([
                'status' => 'error',
                'pesan' => 'Gagal mengirim permohonan jadwal sidang.'
            ]);
        }
    }

    public function tetapkanJadwal($id, $data)
    {
        global $pdo;

        $idPermohonan = filter_var($id, FILTER_VALIDATE_INT);
        $tanggal = $data['tanggal_sidang'] ?? '';
        $waktu = $data['waktu_sidang'] ?? '';
        $lokasi = $data['lokasi'] ?? '';
        $keteranganJadwal = $data['keterangan_jadwal'] ?? '';
        if (
            !is_string($tanggal) ||
            !is_string($waktu) ||
            !is_string($lokasi) ||
            !is_string($keteranganJadwal)
        ) {
            http_response_code(422);
            echo json_encode([
                'status' => 'error',
                'pesan' => 'Data jadwal sidang tidak valid.'
            ]);
            return;
        }

        $tanggal = trim($tanggal);
        $waktu = trim($waktu);
        $lokasi = trim($lokasi);
        $keteranganJadwal = trim($keteranganJadwal);
        $tanggalValid = DateTime::createFromFormat('!Y-m-d', $tanggal);
        $waktuValid = DateTime::createFromFormat('!H:i', $waktu);

        if (
            !$idPermohonan ||
            $idPermohonan < 1 ||
            !$tanggalValid ||
            $tanggalValid->format('Y-m-d') !== $tanggal ||
            !$waktuValid ||
            $waktuValid->format('H:i') !== $waktu ||
            strlen($lokasi) > 150 ||
            strlen($keteranganJadwal) > 2000
        ) {
            http_response_code(422);
            echo json_encode([
                'status' => 'error',
                'pesan' => 'Data jadwal sidang tidak valid.'
            ]);
            return;
        }

        try {
            $pdo->beginTransaction();

            $query = $pdo->prepare("
                SELECT
                    ps.id_perkara,
                    ps.id_user,
                    ps.id_jadwal,
                    p.nomor_perkara
                FROM permohonan_sidang ps
                INNER JOIN perkara p ON p.id_perkara = ps.id_perkara
                WHERE ps.id_permohonan = ?
                FOR UPDATE
            ");
            $query->execute([$idPermohonan]);
            $permohonan = $query->fetch(PDO::FETCH_ASSOC);

            if (!$permohonan) {
                $pdo->rollBack();
                http_response_code(404);
                echo json_encode([
                    'status' => 'error',
                    'pesan' => 'Permohonan sidang tidak ditemukan.'
                ]);
                return;
            }

            if ($permohonan['id_jadwal']) {
                $simpanJadwal = $pdo->prepare("
                    UPDATE jadwal_sidang
                    SET tanggal_sidang = ?, waktu_sidang = ?, lokasi = ?, keterangan = ?
                    WHERE id_jadwal = ? AND id_perkara = ?
                ");
                $simpanJadwal->execute([
                    $tanggal,
                    $waktu,
                    $lokasi !== '' ? $lokasi : null,
                    $keteranganJadwal !== '' ? $keteranganJadwal : null,
                    $permohonan['id_jadwal'],
                    $permohonan['id_perkara']
                ]);
                $idJadwal = (int) $permohonan['id_jadwal'];
            } else {
                $simpanJadwal = $pdo->prepare("
                    INSERT INTO jadwal_sidang
                        (id_perkara, tanggal_sidang, waktu_sidang, lokasi, keterangan)
                    VALUES (?, ?, ?, ?, ?)
                ");
                $simpanJadwal->execute([
                    $permohonan['id_perkara'],
                    $tanggal,
                    $waktu,
                    $lokasi !== '' ? $lokasi : null,
                    $keteranganJadwal !== '' ? $keteranganJadwal : null
                ]);
                $idJadwal = (int) $pdo->lastInsertId();
            }

            $ubahPermohonan = $pdo->prepare("
                UPDATE permohonan_sidang
                SET id_jadwal = ?, status = 'terkonfirmasi'
                WHERE id_permohonan = ?
            ");
            $ubahPermohonan->execute([$idJadwal, $idPermohonan]);

            $pesan = sprintf(
                'Jadwal sidang perkara %s telah ditetapkan pada %s pukul %s%s.',
                $permohonan['nomor_perkara'],
                date('d-m-Y', strtotime($tanggal)),
                $waktu,
                $lokasi !== '' ? ' di ' . $lokasi : ''
            );
            $notifikasi = $pdo->prepare("
                INSERT INTO notifikasi (id_user, judul, pesan, kanal)
                VALUES (?, 'Jadwal Sidang Terkonfirmasi', ?, 'push')
            ");
            $notifikasi->execute([$permohonan['id_user'], $pesan]);

            $pdo->commit();

            echo json_encode([
                'status' => 'success',
                'pesan' => 'Jadwal sidang berhasil ditetapkan dan pengguna telah diberi notifikasi.'
            ]);
        } catch (PDOException $error) {
            if ($pdo->inTransaction()) {
                $pdo->rollBack();
            }

            error_log($error->getMessage());
            http_response_code(500);
            echo json_encode([
                'status' => 'error',
                'pesan' => 'Gagal menetapkan jadwal sidang.'
            ]);
        }
    }
}
