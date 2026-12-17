
<?php

require_once __DIR__ . '/../config/database.php';

class AntreanController
{
    private $daftarStatus = [
        'menunggu',
        'dipanggil',
        'selesai',
        'batal'
    ];

    // ADMIN: Mengambil seluruh antrean
    public function semua()
    {
        global $pdo;

        try {
            $query = $pdo->prepare("
                SELECT
                    a.id_antrean,
                    a.id_user,
                    u.nama_lengkap,
                    a.id_layanan,
                    l.nama_layanan,
                    a.tanggal_antrean,
                    a.nomor_antrean,
                    a.status_antrean,
                    a.created_at
                FROM antrean a
                INNER JOIN users u ON a.id_user = u.id_user
                INNER JOIN layanan l ON a.id_layanan = l.id_layanan
                ORDER BY a.created_at DESC
            ");

            $query->execute();

            echo json_encode([
                'status' => 'success',
                'pesan' => 'Data antrean berhasil dimuat.',
                'data' => $query->fetchAll(PDO::FETCH_ASSOC)
            ]);

        } catch (PDOException $error) {
            http_response_code(500);
            error_log($error->getMessage());

            echo json_encode([
                'status' => 'error',
                'pesan' => 'Gagal mengambil data antrean.'
            ]);
        }
    }

    // PENGGUNA: Mengambil antrean miliknya
    public function milikSaya($idUser)
    {
        global $pdo;

        try {
            $query = $pdo->prepare("
                SELECT
                    a.id_antrean,
                    a.id_layanan,
                    l.nama_layanan,
                    a.tanggal_antrean,
                    a.nomor_antrean,
                    a.status_antrean,
                    a.created_at
                FROM antrean a
                INNER JOIN layanan l ON a.id_layanan = l.id_layanan
                WHERE a.id_user = ?
                ORDER BY a.created_at DESC
            ");

            $query->execute([$idUser]);

            echo json_encode([
                'status' => 'success',
                'pesan' => 'Antrean Anda berhasil dimuat.',
                'data' => $query->fetchAll(PDO::FETCH_ASSOC)
            ]);

        } catch (PDOException $error) {
            http_response_code(500);
            error_log($error->getMessage());

            echo json_encode([
                'status' => 'error',
                'pesan' => 'Gagal mengambil antrean Anda.'
            ]);
        }
    }

    // PENGGUNA: Mendaftarkan antrean
    public function daftar($idUser)
    {
        global $pdo;

        $input = json_decode(file_get_contents('php://input'), true);

        if (!is_array($input)) {
            http_response_code(400);

            echo json_encode([
                'status' => 'error',
                'pesan' => 'Data pendaftaran tidak valid.'
            ]);
            return;
        }

        $idLayanan = filter_var(
            $input['id_layanan'] ?? null,
            FILTER_VALIDATE_INT
        );

        $tanggal = trim($input['tanggal_antrean'] ?? '');

        if (!$idLayanan || $idLayanan < 1) {
            http_response_code(422);

            echo json_encode([
                'status' => 'error',
                'pesan' => 'Layanan tidak valid.'
            ]);
            return;
        }

        $tanggalObj = DateTime::createFromFormat('!Y-m-d', $tanggal);

        if (
            !$tanggalObj ||
            $tanggalObj->format('Y-m-d') !== $tanggal ||
            $tanggal < date('Y-m-d')
        ) {
            http_response_code(422);

            echo json_encode([
                'status' => 'error',
                'pesan' => 'Tanggal antrean tidak valid.'
            ]);
            return;
        }

        $namaLock = 'antrean_' . $tanggal . '_' . $idLayanan;
        $lockDidapat = false;

        try {
            // Pastikan layanan tersedia dan aktif
            $cekLayanan = $pdo->prepare("
                SELECT id_layanan
                FROM layanan
                WHERE id_layanan = ?
                  AND LOWER(status) = 'aktif'
            ");

            $cekLayanan->execute([$idLayanan]);

            if (!$cekLayanan->fetch()) {
                http_response_code(404);

                echo json_encode([
                    'status' => 'error',
                    'pesan' => 'Layanan tidak ditemukan atau tidak aktif.'
                ]);
                return;
            }

            // Mengunci penomoran antrean
            $lock = $pdo->prepare("SELECT GET_LOCK(?, 10)");
            $lock->execute([$namaLock]);

            if ((int) $lock->fetchColumn() !== 1) {
                http_response_code(409);

                echo json_encode([
                    'status' => 'error',
                    'pesan' => 'Antrean sedang diproses. Coba lagi.'
                ]);
                return;
            }

            $lockDidapat = true;

            // Cegah pendaftaran ganda
            $cekAntrean = $pdo->prepare("
                SELECT id_antrean
                FROM antrean
                WHERE id_user = ?
                  AND id_layanan = ?
                  AND tanggal_antrean = ?
                  AND status_antrean != 'batal'
                LIMIT 1
            ");

            $cekAntrean->execute([
                $idUser,
                $idLayanan,
                $tanggal
            ]);

            if ($cekAntrean->fetch()) {
                http_response_code(409);

                echo json_encode([
                    'status' => 'error',
                    'pesan' => 'Anda sudah terdaftar pada layanan dan tanggal tersebut.'
                ]);
                return;
            }

            // Nomor antrean berikutnya
            $nomorQuery = $pdo->prepare("
                SELECT COALESCE(MAX(nomor_antrean), 0) + 1
                FROM antrean
                WHERE id_layanan = ?
                  AND tanggal_antrean = ?
            ");

            $nomorQuery->execute([$idLayanan, $tanggal]);

            $nomorAntrean = (int) $nomorQuery->fetchColumn();

            // Simpan antrean
            $simpan = $pdo->prepare("
                INSERT INTO antrean (
                    id_user,
                    id_layanan,
                    tanggal_antrean,
                    nomor_antrean,
                    status_antrean
                )
                VALUES (?, ?, ?, ?, 'menunggu')
            ");

            $simpan->execute([
                $idUser,
                $idLayanan,
                $tanggal,
                $nomorAntrean
            ]);

            echo json_encode([
                'status' => 'success',
                'pesan' => 'Pendaftaran antrean berhasil.',
                'data' => [
                    'id_antrean' => (int) $pdo->lastInsertId(),
                    'id_layanan' => $idLayanan,
                    'tanggal_antrean' => $tanggal,
                    'nomor_antrean' => $nomorAntrean,
                    'status_antrean' => 'menunggu'
                ]
            ]);

        } catch (PDOException $error) {
            http_response_code(500);
            error_log($error->getMessage());

            echo json_encode([
                'status' => 'error',
                'pesan' => 'Pendaftaran antrean gagal diproses.'
            ]);

        } finally {
            if ($lockDidapat) {
                $release = $pdo->prepare("SELECT RELEASE_LOCK(?)");
                $release->execute([$namaLock]);
            }
        }
    }

    // ADMIN: Mengubah status antrean
    public function ubahStatus()
    {
        global $pdo;

        $input = json_decode(file_get_contents('php://input'), true);

        if (!is_array($input)) {
            http_response_code(400);

            echo json_encode([
                'status' => 'error',
                'pesan' => 'Data perubahan tidak valid.'
            ]);
            return;
        }

        $idAntrean = filter_var(
            $input['id_antrean'] ?? null,
            FILTER_VALIDATE_INT
        );

        $status = strtolower(trim($input['status_antrean'] ?? ''));

        if (!$idAntrean || $idAntrean < 1) {
            http_response_code(422);

            echo json_encode([
                'status' => 'error',
                'pesan' => 'ID antrean tidak valid.'
            ]);
            return;
        }

        if (!in_array($status, $this->daftarStatus, true)) {
            http_response_code(422);

            echo json_encode([
                'status' => 'error',
                'pesan' => 'Status antrean tidak diperbolehkan.'
            ]);
            return;
        }

        try {
            $cek = $pdo->prepare("
                SELECT id_antrean
                FROM antrean
                WHERE id_antrean = ?
            ");

            $cek->execute([$idAntrean]);

            if (!$cek->fetch()) {
                http_response_code(404);

                echo json_encode([
                    'status' => 'error',
                    'pesan' => 'Data antrean tidak ditemukan.'
                ]);
                return;
            }

            $query = $pdo->prepare("
                UPDATE antrean
                SET status_antrean = ?
                WHERE id_antrean = ?
            ");

            $query->execute([$status, $idAntrean]);

            echo json_encode([
                'status' => 'success',
                'pesan' => 'Status antrean berhasil diperbarui.',
                'data' => [
                    'id_antrean' => (int) $idAntrean,
                    'status_antrean' => $status
                ]
            ]);

        } catch (PDOException $error) {
            http_response_code(500);
            error_log($error->getMessage());

            echo json_encode([
                'status' => 'error',
                'pesan' => 'Gagal memperbarui status antrean.'
            ]);
        }
    }
}
