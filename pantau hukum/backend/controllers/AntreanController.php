<?php

require_once __DIR__ . '/../config/database.php';

class AntreanController
{
    private $daftarStatus = [
        'menunggu',
        'dipanggil',
        'selesai',
        'batal',
        'menunggu_konfirmasi',
        'jadwal_ditetapkan',
        'menunggu_pelayanan',
        'sedang_dilayani',
        'selesai_dilayani',
        'dibatalkan'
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
                    a.tanggal_pelayanan,
                    a.jam_pelayanan,
                    a.ruangan,
                    a.catatan_pelayanan,
                    a.waktu_selesai,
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
                    a.tanggal_pelayanan,
                    a.jam_pelayanan,
                    a.ruangan,
                    a.catatan_pelayanan,
                    a.waktu_selesai,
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
                SELECT id_layanan, nama_layanan
                FROM layanan
                WHERE id_layanan = ?
                  AND LOWER(status) = 'aktif'
            ");

            $cekLayanan->execute([$idLayanan]);

            $layanan = $cekLayanan->fetch(PDO::FETCH_ASSOC);
            if (!$layanan) {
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
                  AND status_antrean NOT IN ('batal', 'dibatalkan')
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

            // Simpan antrean dan notifikasi dalam satu transaksi
            $pdo->beginTransaction();

            try {
                $simpan = $pdo->prepare("
                    INSERT INTO antrean (
                        id_user,
                        id_layanan,
                        tanggal_antrean,
                        nomor_antrean,
                        status_antrean
                    )
                    VALUES (?, ?, ?, ?, 'menunggu_konfirmasi')
                ");

                $simpan->execute([
                    $idUser,
                    $idLayanan,
                    $tanggal,
                    $nomorAntrean
                ]);

                $idAntrean = (int) $pdo->lastInsertId();
                $namaLayanan = $layanan['nama_layanan'];

                $notifikasi = $pdo->prepare("
                    INSERT INTO notifikasi (id_user, judul, pesan, kanal, status)
                    VALUES (?, ?, ?, 'push', 'belum_dibaca')
                ");
                $notifikasi->execute([
                    $idUser,
                    'Pendaftaran Layanan Berhasil',
                    'Pendaftaran layanan ' . $namaLayanan .
                    ' berhasil dibuat. Nomor antrean Anda A-' .
                    str_pad((string) $nomorAntrean, 3, '0', STR_PAD_LEFT) .
                    ' untuk tanggal ' . $tanggal .
                    '. Status: Menunggu Konfirmasi.'
                ]);

                $pdo->commit();
            } catch (PDOException $error) {
                if ($pdo->inTransaction()) {
                    $pdo->rollBack();
                }
                throw $error;
            }

            echo json_encode([
                'status' => 'success',
                'pesan' => 'Pendaftaran antrean berhasil.',
                'data' => [
                    'id_antrean' => $idAntrean,
                    'id_layanan' => $idLayanan,
                    'tanggal_antrean' => $tanggal,
                    'nomor_antrean' => $nomorAntrean,
                    'status_antrean' => 'menunggu_konfirmasi'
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
        $tanggalPelayanan = trim($input['tanggal_pelayanan'] ?? '');
        $jamPelayanan = trim($input['jam_pelayanan'] ?? '');
        $ruangan = trim($input['ruangan'] ?? '');
        $catatanPelayanan = trim($input['catatan_pelayanan'] ?? '');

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

        if ($status === 'jadwal_ditetapkan') {
            if (!$tanggalPelayanan || !$jamPelayanan || !$ruangan) {
                http_response_code(422);
                echo json_encode([
                    'status' => 'error',
                    'pesan' => 'Tanggal, jam, dan ruangan wajib diisi.'
                ]);
                return;
            }
        }

        try {
            $cek = $pdo->prepare('
                SELECT id_antrean, id_user
                FROM antrean
                WHERE id_antrean = ?
            ');
            $cek->execute([$idAntrean]);

            $antrean = $cek->fetch(PDO::FETCH_ASSOC);
            if (!$antrean) {
                http_response_code(404);
                echo json_encode([
                    'status' => 'error',
                    'pesan' => 'Data antrean tidak ditemukan.'
                ]);
                return;
            }

            if ($status === 'jadwal_ditetapkan') {
                $query = $pdo->prepare('
                    UPDATE antrean
                    SET status_antrean = ?,
                        tanggal_pelayanan = ?,
                        jam_pelayanan = ?,
                        ruangan = ?,
                        catatan_pelayanan = ?
                    WHERE id_antrean = ?
                ');
                $query->execute([
                    $status,
                    $tanggalPelayanan,
                    $jamPelayanan,
                    $ruangan,
                    $catatanPelayanan !== '' ? $catatanPelayanan : null,
                    $idAntrean
                ]);
            } else {
                $query = $pdo->prepare("
                    UPDATE antrean
                    SET status_antrean = ?,
                        waktu_selesai = CASE
                            WHEN ? IN ('selesai', 'selesai_dilayani')
                            THEN COALESCE(waktu_selesai, CURRENT_TIMESTAMP)
                            ELSE waktu_selesai
                        END
                    WHERE id_antrean = ?
                ");
                $query->execute([$status, $status, $idAntrean]);
            }

            $labelStatus = [
                'menunggu_konfirmasi' => 'Menunggu Konfirmasi',
                'jadwal_ditetapkan' => 'Jadwal Ditetapkan',
                'menunggu_pelayanan' => 'Menunggu Pelayanan',
                'sedang_dilayani' => 'Sedang Dilayani',
                'selesai_dilayani' => 'Selesai Dilayani',
                'dibatalkan' => 'Dibatalkan'
            ];

            $pesanNotifikasi = 'Status layanan Anda berubah menjadi: ' . ($labelStatus[$status] ?? $status) . '.';
            if ($status === 'jadwal_ditetapkan' && $tanggalPelayanan && $jamPelayanan) {
                $pesanNotifikasi .= ' Jadwal: ' . $tanggalPelayanan . ' pukul ' . substr($jamPelayanan, 0, 5) . '.';
                if ($ruangan) $pesanNotifikasi .= ' Ruangan: ' . $ruangan . '.';
            }

            $notifikasi = $pdo->prepare('
                INSERT INTO notifikasi (id_user, judul, pesan, kanal, status)
                VALUES (?, ?, ?, ?, ?)
            ');
            $notifikasi->execute([
                (int) $antrean['id_user'],
                'Status Layanan Diperbarui',
                $pesanNotifikasi,
                'push',
                'belum_dibaca'
            ]);

            echo json_encode([
                'status' => 'success',
                'pesan' => 'Status antrean berhasil diperbarui.',
                'data' => [
                    'id_antrean' => (int) $idAntrean,
                    'status_antrean' => $status,
                    'tanggal_pelayanan' => $tanggalPelayanan !== '' ? $tanggalPelayanan : null,
                    'jam_pelayanan' => $jamPelayanan !== '' ? $jamPelayanan : null,
                    'ruangan' => $ruangan !== '' ? $ruangan : null,
                    'catatan_pelayanan' => $catatanPelayanan !== '' ? $catatanPelayanan : null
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