
<?php

require_once __DIR__ . '/../config/database.php';

class LayananController
{
    // Mengambil seluruh data layanan
    public function semua()
    {
        global $pdo;

        try {
            $query = $pdo->query("
                SELECT *
                FROM layanan
                ORDER BY id_layanan DESC
            ");

            echo json_encode([
                'status' => 'success',
                'data' => $query->fetchAll(PDO::FETCH_ASSOC)
            ]);

        } catch (PDOException $error) {
            http_response_code(500);

            echo json_encode([
                'status' => 'error',
                'pesan' => 'Gagal mengambil data layanan.'
            ]);
        }
    }

    // Menambahkan layanan baru
    public function tambah($data)
    {
        global $pdo;

        $nama = trim($data['nama_layanan'] ?? '');
        $deskripsi = trim($data['deskripsi'] ?? '');
        $status = strtolower(trim($data['status'] ?? 'aktif'));

        if ($nama === '') {
            http_response_code(422);

            echo json_encode([
                'status' => 'error',
                'pesan' => 'Nama layanan wajib diisi.'
            ]);

            return;
        }

        if (!in_array($status, ['aktif', 'nonaktif'], true)) {
            http_response_code(422);

            echo json_encode([
                'status' => 'error',
                'pesan' => 'Status layanan tidak valid.'
            ]);

            return;
        }

        try {
            $query = $pdo->prepare("
                INSERT INTO layanan (
                    nama_layanan,
                    deskripsi,
                    status
                ) VALUES (?, ?, ?)
            ");

            $query->execute([
                $nama,
                $deskripsi,
                $status
            ]);

            echo json_encode([
                'status' => 'success',
                'pesan' => 'Layanan berhasil ditambahkan.'
            ]);

        } catch (PDOException $error) {
            http_response_code(500);

            echo json_encode([
                'status' => 'error',
                'pesan' => 'Gagal menambahkan layanan.'
            ]);
        }
    }

    // Mengubah nama, deskripsi, dan status layanan
    public function ubah($id, $data)
    {
        global $pdo;

        $nama = trim($data['nama_layanan'] ?? '');
        $deskripsi = trim($data['deskripsi'] ?? '');
        $status = strtolower(trim($data['status'] ?? ''));

        if ($nama === '') {
            http_response_code(422);

            echo json_encode([
                'status' => 'error',
                'pesan' => 'Nama layanan wajib diisi.'
            ]);

            return;
        }

        if (!in_array($status, ['aktif', 'nonaktif'], true)) {
            http_response_code(422);

            echo json_encode([
                'status' => 'error',
                'pesan' => 'Status layanan tidak valid.'
            ]);

            return;
        }

        try {
            $cek = $pdo->prepare("
                SELECT id_layanan
                FROM layanan
                WHERE id_layanan = ?
            ");

            $cek->execute([$id]);

            if (!$cek->fetch()) {
                http_response_code(404);

                echo json_encode([
                    'status' => 'error',
                    'pesan' => 'Layanan tidak ditemukan.'
                ]);

                return;
            }

            $query = $pdo->prepare("
                UPDATE layanan
                SET
                    nama_layanan = ?,
                    deskripsi = ?,
                    status = ?
                WHERE id_layanan = ?
            ");

            $query->execute([
                $nama,
                $deskripsi,
                $status,
                $id
            ]);

            echo json_encode([
                'status' => 'success',
                'pesan' => 'Data layanan berhasil diperbarui.'
            ]);

        } catch (PDOException $error) {
            http_response_code(500);

            echo json_encode([
                'status' => 'error',
                'pesan' => 'Gagal memperbarui layanan.'
            ]);
        }
    }

    // Menghapus layanan
    public function hapus($id)
    {
        global $pdo;

        try {
            $query = $pdo->prepare("
                DELETE FROM layanan
                WHERE id_layanan = ?
            ");

            $query->execute([$id]);

            if ($query->rowCount() === 0) {
                http_response_code(404);

                echo json_encode([
                    'status' => 'error',
                    'pesan' => 'Layanan tidak ditemukan.'
                ]);

                return;
            }

            echo json_encode([
                'status' => 'success',
                'pesan' => 'Layanan berhasil dihapus.'
            ]);

        } catch (PDOException $error) {
            http_response_code(500);

            echo json_encode([
                'status' => 'error',
                'pesan' => 'Gagal menghapus layanan. Layanan mungkin sudah digunakan pada data antrean.'
            ]);
        }
    }
}
