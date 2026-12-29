<?php

require_once __DIR__ . '/../config/database.php';

class NotifikasiController
{
    private $kanalDiizinkan = ['push', 'email', 'sms'];

    public function semua()
    {
        global $pdo;

        try {
            $query = $pdo->query("
                SELECT
                    n.id_notifikasi,
                    n.id_user,
                    u.nama_lengkap,
                    u.email,
                    n.judul,
                    n.pesan,
                    n.kanal,
                    n.status,
                    n.created_at
                FROM notifikasi n
                INNER JOIN users u ON u.id_user = n.id_user
                ORDER BY n.created_at DESC
            ");

            echo json_encode([
                'status' => 'success',
                'pesan' => 'Notifikasi berhasil dimuat.',
                'data' => $query->fetchAll(PDO::FETCH_ASSOC)
            ]);
        } catch (PDOException $error) {
            error_log($error->getMessage());
            http_response_code(500);

            echo json_encode([
                'status' => 'error',
                'pesan' => 'Gagal memuat notifikasi.'
            ]);
        }
    }

    public function milikPengguna($idUser)
    {
        global $pdo;

        try {
            $query = $pdo->prepare("
                SELECT
                    id_notifikasi,
                    judul,
                    pesan,
                    kanal,
                    status,
                    created_at
                FROM notifikasi
                WHERE id_user = ?
                ORDER BY created_at DESC
            ");
            $query->execute([$idUser]);

            echo json_encode([
                'status' => 'success',
                'pesan' => 'Notifikasi Anda berhasil dimuat.',
                'data' => $query->fetchAll(PDO::FETCH_ASSOC)
            ]);
        } catch (PDOException $error) {
            error_log($error->getMessage());
            http_response_code(500);

            echo json_encode([
                'status' => 'error',
                'pesan' => 'Gagal memuat notifikasi Anda.'
            ]);
        }
    }

    public function buat($data)
    {
        global $pdo;

        $idUser = filter_var(
            $data['id_user'] ?? null,
            FILTER_VALIDATE_INT
        );
        $judul = trim($data['judul'] ?? '');
        $pesan = trim($data['pesan'] ?? '');
        $kanal = strtolower(trim($data['kanal'] ?? 'push'));

        if (!$idUser || $idUser < 1 || $judul === '' || $pesan === '') {
            http_response_code(422);
            echo json_encode([
                'status' => 'error',
                'pesan' => 'Penerima, judul, dan pesan wajib diisi.'
            ]);
            return;
        }

        if (!in_array($kanal, $this->kanalDiizinkan, true)) {
            http_response_code(422);
            echo json_encode([
                'status' => 'error',
                'pesan' => 'Kanal notifikasi tidak valid.'
            ]);
            return;
        }

        try {
            $user = $pdo->prepare(
                "SELECT id_user FROM users WHERE id_user = ? AND role = 'pengguna'"
            );
            $user->execute([$idUser]);

            if (!$user->fetch()) {
                http_response_code(404);
                echo json_encode([
                    'status' => 'error',
                    'pesan' => 'Pengguna tidak ditemukan.'
                ]);
                return;
            }

            $query = $pdo->prepare("
                INSERT INTO notifikasi (id_user, judul, pesan, kanal)
                VALUES (?, ?, ?, ?)
            ");
            $query->execute([$idUser, $judul, $pesan, $kanal]);

            http_response_code(201);
            echo json_encode([
                'status' => 'success',
                'pesan' => 'Notifikasi berhasil disimpan.',
                'data' => ['id_notifikasi' => (int) $pdo->lastInsertId()]
            ]);
        } catch (PDOException $error) {
            error_log($error->getMessage());
            http_response_code(500);

            echo json_encode([
                'status' => 'error',
                'pesan' => 'Gagal menyimpan notifikasi.'
            ]);
        }
    }

    public function tandaiDibaca($id, $idUser)
    {
        global $pdo;

        $idNotifikasi = filter_var($id, FILTER_VALIDATE_INT);

        if (!$idNotifikasi || $idNotifikasi < 1) {
            http_response_code(422);
            echo json_encode([
                'status' => 'error',
                'pesan' => 'ID notifikasi tidak valid.'
            ]);
            return;
        }

        try {
            $cek = $pdo->prepare("
                SELECT id_notifikasi
                FROM notifikasi
                WHERE id_notifikasi = ? AND id_user = ?
            ");
            $cek->execute([$idNotifikasi, $idUser]);

            if (!$cek->fetch()) {
                http_response_code(404);
                echo json_encode([
                    'status' => 'error',
                    'pesan' => 'Notifikasi tidak ditemukan.'
                ]);
                return;
            }

            $query = $pdo->prepare("
                UPDATE notifikasi
                SET status = 'dibaca'
                WHERE id_notifikasi = ? AND id_user = ?
            ");
            $query->execute([$idNotifikasi, $idUser]);

            echo json_encode([
                'status' => 'success',
                'pesan' => 'Notifikasi ditandai sudah dibaca.'
            ]);
        } catch (PDOException $error) {
            error_log($error->getMessage());
            http_response_code(500);

            echo json_encode([
                'status' => 'error',
                'pesan' => 'Gagal memperbarui status notifikasi.'
            ]);
        }
    }

    public function hapus($id, $idUser = null)
    {
        global $pdo;

        $idNotifikasi = filter_var($id, FILTER_VALIDATE_INT);

        if (!$idNotifikasi || $idNotifikasi < 1) {
            http_response_code(422);
            echo json_encode([
                'status' => 'error',
                'pesan' => 'ID notifikasi tidak valid.'
            ]);
            return;
        }

        try {
            if ($idUser) {
                $query = $pdo->prepare(
                    'DELETE FROM notifikasi WHERE id_notifikasi = ? AND id_user = ?'
                );
                $query->execute([$idNotifikasi, $idUser]);
            } else {
                $query = $pdo->prepare(
                    'DELETE FROM notifikasi WHERE id_notifikasi = ?'
                );
                $query->execute([$idNotifikasi]);
            }

            if ($query->rowCount() === 0) {
                http_response_code(404);
                echo json_encode([
                    'status' => 'error',
                    'pesan' => 'Notifikasi tidak ditemukan.'
                ]);
                return;
            }

            echo json_encode([
                'status' => 'success',
                'pesan' => 'Notifikasi berhasil dihapus.'
            ]);
        } catch (PDOException $error) {
            error_log($error->getMessage());
            http_response_code(500);

            echo json_encode([
                'status' => 'error',
                'pesan' => 'Gagal menghapus notifikasi.'
            ]);
        }
    }

    public function hapusSemua($idUser)
    {
        global $pdo;

        try {
            $query = $pdo->prepare(
                'DELETE FROM notifikasi WHERE id_user = ?'
            );
            $query->execute([$idUser]);

            echo json_encode([
                'status' => 'success',
                'pesan' => 'Semua notifikasi berhasil dihapus.'
            ]);
        } catch (PDOException $error) {
            error_log($error->getMessage());
            http_response_code(500);

            echo json_encode([
                'status' => 'error',
                'pesan' => 'Gagal menghapus semua notifikasi.'
            ]);
        }
    }
}
