<?php

require_once __DIR__ . '/../config/database.php';

class PerkaraController
{
    // Daftar status perkara yang diperbolehkan
    private $daftarStatus = [
        'Pengajuan Perkara',
        'Terdaftar',
        'Menunggu Verifikasi',
        'Dalam Verifikasi',
        'Perlu Perbaikan Dokumen',
        'Dokumen Dilengkapi',
        'Terverifikasi',
        'Dalam Proses',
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
        'Selesai',
        'Menunggu Jadwal Sidang'
    ];

    // Mengambil seluruh data perkara
    public function semua()
    {
        global $pdo;

        try {
            $query = $pdo->query(
                "SELECT
                    p.id_perkara,
                    p.id_user,
                    u.nama_lengkap,
                    u.email,
                    p.nomor_perkara,
                    p.nama_perkara,
                    p.jenis_perkara,
                    p.status_perkara,
                    p.created_at
                FROM perkara p
                LEFT JOIN users u ON p.id_user = u.id_user
                ORDER BY p.id_perkara DESC"
            );

            $perkara = $query->fetchAll(PDO::FETCH_ASSOC);

            http_response_code(200);

            echo json_encode([
                'status' => 'success',
                'pesan' => 'Data perkara berhasil dimuat.',
                'data' => $perkara
            ]);

        } catch (PDOException $e) {
            http_response_code(500);

            echo json_encode([
                'status' => 'error',
                'pesan' => 'Gagal memuat data perkara.',
                'detail' => $e->getMessage()
            ]);
        }
    }

    // Menambahkan perkara baru
    public function tambah($data, $idAdmin)
    {
        global $pdo;

        try {
            $idUser = filter_var(
                $data['id_user'] ?? null,
                FILTER_VALIDATE_INT
            );

            $nomorPerkara = trim($data['nomor_perkara'] ?? '');
            $namaPerkara = trim($data['nama_perkara'] ?? '');
            $jenisPerkara = trim($data['jenis_perkara'] ?? '');
            $statusPerkara = trim(
                $data['status_perkara'] ?? 'Pengajuan Perkara'
            );

            if (!$idUser || $idUser < 1) {
                http_response_code(422);

                echo json_encode([
                    'status' => 'error',
                    'pesan' => 'Pengguna harus dipilih.'
                ]);
                return;
            }

            if ($nomorPerkara === '' || $namaPerkara === '') {
                http_response_code(422);

                echo json_encode([
                    'status' => 'error',
                    'pesan' => 'Nomor perkara dan nama perkara wajib diisi.'
                ]);
                return;
            }

            if (!in_array($statusPerkara, $this->daftarStatus, true)) {
                http_response_code(422);

                echo json_encode([
                    'status' => 'error',
                    'pesan' => 'Status perkara tidak valid.'
                ]);
                return;
            }

            // Memastikan pengguna tersedia
            $cekUser = $pdo->prepare(
                "SELECT id_user FROM users WHERE id_user = ?"
            );

            $cekUser->execute([$idUser]);

            if (!$cekUser->fetch()) {
                http_response_code(404);

                echo json_encode([
                    'status' => 'error',
                    'pesan' => 'Pengguna tidak ditemukan.'
                ]);
                return;
            }

            $pdo->beginTransaction();

            $query = $pdo->prepare(
                "INSERT INTO perkara
                (
                    id_user,
                    nomor_perkara,
                    nama_perkara,
                    jenis_perkara,
                    status_perkara
                )
                VALUES (?, ?, ?, ?, ?)"
            );

            $query->execute([
                $idUser,
                $nomorPerkara,
                $namaPerkara,
                $jenisPerkara !== '' ? $jenisPerkara : null,
                $statusPerkara
            ]);

            $idPerkara = (int) $pdo->lastInsertId();
            $this->catatRiwayatStatus(
                $idPerkara,
                $idAdmin,
                null,
                $statusPerkara,
                null
            );
            $pdo->commit();

            http_response_code(201);

            echo json_encode([
                'status' => 'success',
                'pesan' => 'Data perkara berhasil ditambahkan.',
                'id_perkara' => $idPerkara
            ]);

        } catch (PDOException $e) {
            if ($pdo->inTransaction()) {
                $pdo->rollBack();
            }

            if ($e->getCode() === '23000') {
                http_response_code(409);

                echo json_encode([
                    'status' => 'error',
                    'pesan' => 'Nomor perkara sudah terdaftar.'
                ]);
                return;
            }

            http_response_code(500);

            echo json_encode([
                'status' => 'error',
                'pesan' => 'Terjadi kesalahan saat menambahkan perkara.',
                'detail' => $e->getMessage()
            ]);
        }
    }

    // Mengubah status perkara
    public function ubahStatus($data, $idAdmin)
    {
        global $pdo;

        try {
            $idPerkara = filter_var(
                $data['id_perkara'] ?? null,
                FILTER_VALIDATE_INT
            );

            $statusPerkara = trim(
                $data['status_perkara'] ?? ''
            );
            $keterangan = $data['keterangan'] ?? '';

            if (!is_string($keterangan)) {
                http_response_code(422);

                echo json_encode([
                    'status' => 'error',
                    'pesan' => 'Deskripsi status tidak valid.'
                ]);
                return;
            }

            $keterangan = trim($keterangan);

            if (!$idPerkara || $idPerkara < 1) {
                http_response_code(422);

                echo json_encode([
                    'status' => 'error',
                    'pesan' => 'ID perkara tidak valid.'
                ]);
                return;
            }

            if (!in_array($statusPerkara, $this->daftarStatus, true)) {
                http_response_code(422);

                echo json_encode([
                    'status' => 'error',
                    'pesan' => 'Status perkara tidak valid.'
                ]);
                return;
            }

            $pdo->beginTransaction();

            $cekPerkara = $pdo->prepare(
                "SELECT status_perkara
                 FROM perkara
                 WHERE id_perkara = ?
                 FOR UPDATE"
            );

            $cekPerkara->execute([$idPerkara]);

            $perkara = $cekPerkara->fetch(PDO::FETCH_ASSOC);

            if (!$perkara) {
                $pdo->rollBack();
                http_response_code(404);

                echo json_encode([
                    'status' => 'error',
                    'pesan' => 'Data perkara tidak ditemukan.'
                ]);
                return;
            }

            // Memperbarui status
            $query = $pdo->prepare(
                "UPDATE perkara
                 SET status_perkara = ?
                 WHERE id_perkara = ?"
            );

            $query->execute([
                $statusPerkara,
                $idPerkara
            ]);

            if (
                $perkara['status_perkara'] !== $statusPerkara ||
                $keterangan !== ''
            ) {
                $this->catatRiwayatStatus(
                    $idPerkara,
                    $idAdmin,
                    $perkara['status_perkara'],
                    $statusPerkara,
                    $keterangan !== '' ? $keterangan : null
                );
            }

            $pdo->commit();

            http_response_code(200);

            echo json_encode([
                'status' => 'success',
                'pesan' => 'Status perkara berhasil diperbarui.',
                'data' => [
                    'id_perkara' => $idPerkara,
                    'status_perkara' => $statusPerkara
                ]
            ]);

        } catch (PDOException $e) {
            if ($pdo->inTransaction()) {
                $pdo->rollBack();
            }

            http_response_code(500);

            echo json_encode([
                'status' => 'error',
                'pesan' => 'Gagal memperbarui status perkara.',
                'detail' => $e->getMessage()
            ]);
        }
    }

    private function catatRiwayatStatus(
        $idPerkara,
        $idAdmin,
        $statusSebelumnya,
        $statusBaru,
        $keterangan
    ) {
        global $pdo;

        $query = $pdo->prepare(
            "INSERT INTO riwayat_status_perkara
            (
                id_perkara,
                id_admin,
                status_sebelumnya,
                status_baru,
                keterangan
            )
            VALUES (?, ?, ?, ?, ?)"
        );

        $query->execute([
            $idPerkara,
            $idAdmin,
            $statusSebelumnya,
            $statusBaru,
            $keterangan
        ]);
    }

        // Mengambil perkara milik pengguna yang sedang login
    public function perkaraSaya($idUser)
    {
        global $pdo;

        try {
            $query = $pdo->prepare(
                "SELECT
                    id_perkara,
                    nomor_perkara,
                    nama_perkara,
                    jenis_perkara,
                    status_perkara,
                    created_at
                FROM perkara
                WHERE id_user = ?
                ORDER BY id_perkara DESC"
            );

            $query->execute([$idUser]);

            $perkara = $query->fetchAll(PDO::FETCH_ASSOC);
            $riwayatPerkara = [];
            $jadwalPerkara = [];

            if ($perkara) {
                $queryRiwayat = $pdo->prepare(
                    "SELECT
                        r.id_riwayat,
                        r.id_perkara,
                        r.status_sebelumnya,
                        r.status_baru,
                        r.keterangan,
                        r.waktu_perubahan
                    FROM riwayat_status_perkara r
                    INNER JOIN perkara p ON r.id_perkara = p.id_perkara
                    WHERE p.id_user = ?
                    ORDER BY r.waktu_perubahan DESC, r.id_riwayat DESC"
                );

                $queryRiwayat->execute([$idUser]);

                foreach ($queryRiwayat->fetchAll(PDO::FETCH_ASSOC) as $item) {
                    $riwayatPerkara[$item['id_perkara']][] = $item;
                }

                $queryJadwal = $pdo->prepare("
                    SELECT
                        j.id_jadwal,
                        j.id_perkara,
                        j.tanggal_sidang,
                        j.waktu_sidang,
                        j.lokasi,
                        j.keterangan
                    FROM jadwal_sidang j
                    INNER JOIN perkara p ON p.id_perkara = j.id_perkara
                    WHERE p.id_user = ?
                    ORDER BY j.tanggal_sidang ASC, j.waktu_sidang ASC
                ");
                $queryJadwal->execute([$idUser]);

                foreach ($queryJadwal->fetchAll(PDO::FETCH_ASSOC) as $item) {
                    $jadwalPerkara[$item['id_perkara']][] = $item;
                }

                foreach ($perkara as $index => $item) {
                    $perkara[$index]['riwayat_status'] =
                        $riwayatPerkara[$item['id_perkara']] ?? [];
                    $perkara[$index]['jadwal_sidang'] =
                        $jadwalPerkara[$item['id_perkara']] ?? [];
                }
            }

            http_response_code(200);

            echo json_encode([
                'status' => 'success',
                'pesan' => 'Data perkara Anda berhasil dimuat.',
                'data' => $perkara
            ]);

        } catch (PDOException $e) {
            http_response_code(500);

            echo json_encode([
                'status' => 'error',
                'pesan' => 'Gagal memuat data perkara Anda.'
            ]);
        }
    }
}
