<?php

require_once __DIR__ . '/../config/database.php';

class PerkaraController
{
    // Daftar status perkara yang diperbolehkan
    private $daftarStatus = [
        'Terdaftar',
        'Dalam Proses',
        'Menunggu Jadwal Sidang',
        'Panggilan Sidang',
        'Dalam Persidangan',
        'Selesai'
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
    public function tambah($data)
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
                $data['status_perkara'] ?? 'Terdaftar'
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

            // Menyimpan perkara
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

            http_response_code(201);

            echo json_encode([
                'status' => 'success',
                'pesan' => 'Data perkara berhasil ditambahkan.',
                'id_perkara' => $pdo->lastInsertId()
            ]);

        } catch (PDOException $e) {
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
    public function ubahStatus($data)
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

            // Memastikan perkara tersedia
            $cekPerkara = $pdo->prepare(
                "SELECT id_perkara
                 FROM perkara
                 WHERE id_perkara = ?"
            );

            $cekPerkara->execute([$idPerkara]);

            if (!$cekPerkara->fetch()) {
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
            http_response_code(500);

            echo json_encode([
                'status' => 'error',
                'pesan' => 'Gagal memperbarui status perkara.',
                'detail' => $e->getMessage()
            ]);
        }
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
