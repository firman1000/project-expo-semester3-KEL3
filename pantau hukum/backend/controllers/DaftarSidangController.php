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
                    ps.updated_at,
                    p.nomor_perkara,
                    p.nama_perkara,
                    u.nama_lengkap,
                    j.tanggal_sidang,
                    j.waktu_sidang,
                    j.lokasi,
                    j.keterangan AS keterangan_jadwal,
                    j.zona_waktu,
                    CASE
                        WHEN j.id_jadwal IS NULL THEN NULL
                        ELSE (
                            SELECT COUNT(*)
                            FROM jadwal_sidang j2
                            WHERE j2.id_perkara = ps.id_perkara
                              AND j2.id_jadwal <= j.id_jadwal
                        )
                    END AS nomor_sidang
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
                    ps.updated_at,
                    p.nomor_perkara,
                    p.nama_perkara,
                    p.status_perkara,
                    (
                        SELECT r.waktu_perubahan
                        FROM riwayat_status_perkara r
                        WHERE r.id_perkara = ps.id_perkara
                          AND r.status_baru = 'Selesai'
                        ORDER BY r.waktu_perubahan DESC, r.id_riwayat DESC
                        LIMIT 1
                    ) AS waktu_selesai,
                    j.tanggal_sidang,
                    j.waktu_sidang,
                    j.lokasi,
                    j.keterangan AS keterangan_jadwal,
                    CASE
                        WHEN j.id_jadwal IS NULL THEN NULL
                        ELSE (
                            SELECT COUNT(*)
                            FROM jadwal_sidang j2
                            WHERE j2.id_perkara = ps.id_perkara
                              AND j2.id_jadwal <= j.id_jadwal
                        )
                    END AS nomor_sidang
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
                WHERE id_perkara = ?
                LIMIT 1
                FOR UPDATE
            ");
            $permohonanAktif->execute([$idPerkara]);

            if ($permohonanAktif->fetch()) {
                $pdo->rollBack();
                http_response_code(409);
                echo json_encode([
                    'status' => 'error',
                    'pesan' => 'Perkara ini sudah terdaftar pada daftar sidang dan tidak dapat didaftarkan kembali.'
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

    public function tetapkanJadwal($id, $data, $idAdmin)
    {
        global $pdo;

        $idPermohonan = filter_var($id, FILTER_VALIDATE_INT);
        $tanggal = $data['tanggal_sidang'] ?? '';
        $waktu = $data['waktu_sidang'] ?? '';
        $lokasi = $data['lokasi'] ?? '';
        $keteranganJadwal = $data['keterangan_jadwal'] ?? '';
        $zonaWaktu = strtoupper(trim($data['zona_waktu'] ?? 'WIB'));
        if (
            !is_string($tanggal) ||
            !is_string($waktu) ||
            !is_string($lokasi) ||
            !is_string($keteranganJadwal) ||
            !in_array($zonaWaktu, ['WIB', 'WITA', 'WIT'], true)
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
                    p.nomor_perkara,
                    p.status_perkara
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
                    SET tanggal_sidang = ?, waktu_sidang = ?, zona_waktu = ?, lokasi = ?, keterangan = ?
                    WHERE id_jadwal = ? AND id_perkara = ?
                ");
                $simpanJadwal->execute([
                    $tanggal,
                    $waktu,
                    $zonaWaktu,
                    $lokasi !== '' ? $lokasi : null,
                    $keteranganJadwal !== '' ? $keteranganJadwal : null,
                    $permohonan['id_jadwal'],
                    $permohonan['id_perkara']
                ]);
                $idJadwal = (int) $permohonan['id_jadwal'];
            } else {
                $simpanJadwal = $pdo->prepare("
                    INSERT INTO jadwal_sidang
                        (id_perkara, tanggal_sidang, waktu_sidang, zona_waktu, lokasi, keterangan)
                    VALUES (?, ?, ?, ?, ?, ?)
                ");
                $simpanJadwal->execute([
                    $permohonan['id_perkara'],
                    $tanggal,
                    $waktu,
                    $zonaWaktu,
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

            $hitunganSidang = $pdo->prepare(
                'SELECT COUNT(*) FROM jadwal_sidang WHERE id_perkara = ?'
            );
            $hitunganSidang->execute([$permohonan['id_perkara']]);
            $nomorSidang = (int) $hitunganSidang->fetchColumn();

            $this->sinkronStatusJadwal(
                (int) $permohonan['id_perkara'],
                (int) $idAdmin,
                $permohonan['status_perkara'],
                $tanggal,
                $waktu,
                $lokasi,
                $keteranganJadwal,
                $nomorSidang
            );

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

    private function sinkronStatusJadwal(
        $idPerkara,
        $idAdmin,
        $statusSaatIni,
        $tanggal,
        $waktu,
        $lokasi,
        $keteranganJadwal,
        $nomorSidang = 1
    ) {
        global $pdo;

        $urutan = [
            'Pengajuan Perkara',
            'Terdaftar',
            'Menunggu Verifikasi',
            'Dalam Verifikasi',
            'Perlu Perbaikan Dokumen',
            'Dokumen Dilengkapi',
            'Terverifikasi',
            'Dalam Proses',
            'Menunggu Pendaftaran Jadwal Sidang',
            'Menunggu Penetapan Jadwal Sidang',
            'Jadwal Sidang Ditetapkan',
            'Panggilan Sidang',
            'Menunggu Hari Sidang',
            'Dalam Persidangan',
            'Sidang Ditunda',
            'Sidang Dilanjutkan',
            'Menunggu Putusan',
            'Putusan Ditetapkan',
            'Menunggu Penyelesaian Administrasi',
            'Selesai'
        ];

        $statusSaatIni = $statusSaatIni === 'Menunggu Jadwal Sidang'
            ? 'Menunggu Pendaftaran Jadwal Sidang'
            : $statusSaatIni;

        if ($statusSaatIni === 'Sidang Ditunda') {
            $statusBaru = 'Sidang Dilanjutkan';
        } else {
            $statusBaru = 'Jadwal Sidang Ditetapkan';
        }

        $indeksSaatIni = array_search($statusSaatIni, $urutan, true);
        $indeksDitetapkan = array_search('Jadwal Sidang Ditetapkan', $urutan, true);

        if (
            $statusSaatIni !== 'Sidang Ditunda' &&
            $indeksSaatIni !== false &&
            $indeksDitetapkan !== false &&
            $indeksSaatIni >= $indeksDitetapkan
        ) {
            return;
        }

        $keterangan = sprintf(
            'Sidang Ke-%d — %s pada %s pukul %s%s.',
            $nomorSidang,
            $statusBaru === 'Sidang Dilanjutkan'
                ? 'Jadwal lanjutan sidang ditetapkan'
                : 'Jadwal sidang ditetapkan',
            date('d-m-Y', strtotime($tanggal)),
            $waktu,
            $lokasi !== '' ? ' di ' . $lokasi : ''
        );
        if ($keteranganJadwal !== '') {
            $keterangan .= ' ' . $keteranganJadwal;
        }

        $ubahStatus = $pdo->prepare(
            'UPDATE perkara SET status_perkara = ? WHERE id_perkara = ?'
        );
        $ubahStatus->execute([$statusBaru, $idPerkara]);

        $riwayat = $pdo->prepare("
            INSERT INTO riwayat_status_perkara
                (id_perkara, id_admin, status_sebelumnya, status_baru, keterangan)
            VALUES (?, ?, ?, ?, ?)
        ");
        $riwayat->execute([
            $idPerkara,
            $idAdmin,
            $statusSaatIni,
            $statusBaru,
            $keterangan
        ]);

        $dataPengguna = $pdo->prepare(
            'SELECT id_user, nomor_perkara FROM perkara WHERE id_perkara = ?'
        );
        $dataPengguna->execute([$idPerkara]);
        $pengguna = $dataPengguna->fetch(PDO::FETCH_ASSOC);
        if ($pengguna) {
            $notifikasi = $pdo->prepare("
                INSERT INTO notifikasi (id_user, judul, pesan, kanal)
                VALUES (?, 'Perubahan Status Perkara', ?, 'push')
            ");
            $notifikasi->execute([
                (int) $pengguna['id_user'],
                sprintf(
                    'Status perkara %s berubah menjadi "%s". %s',
                    $pengguna['nomor_perkara'],
                    $statusBaru,
                    $keterangan
                )
            ]);
        }
    }
}
