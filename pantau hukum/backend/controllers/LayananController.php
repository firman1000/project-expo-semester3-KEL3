<?php

require_once __DIR__ . '/../config/database.php';

class LayananController
{
    public function semua()
    {
        global $pdo;

        $query = $pdo->query(
            "SELECT * FROM layanan ORDER BY id_layanan DESC"
        );

        $layanan = $query->fetchAll();

        header('Content-Type: application/json');

        echo json_encode([
            'status' => 'success',
            'data' => $layanan
        ]);
    }

    public function tambah($data)
    {
        global $pdo;

        $nama = trim($data['nama_layanan'] ?? '');
        $deskripsi = trim($data['deskripsi'] ?? '');

        if ($nama === '') {
            http_response_code(422);

            echo json_encode([
                'status' => 'error',
                'pesan' => 'Nama layanan wajib diisi.'
            ]);

            return;
        }

        $query = $pdo->prepare(
            "INSERT INTO layanan (nama_layanan, deskripsi)
             VALUES (?, ?)"
        );

        $query->execute([$nama, $deskripsi]);

        echo json_encode([
            'status' => 'success',
            'pesan' => 'Layanan berhasil ditambahkan.'
        ]);
    }

    public function hapus($id)
{
    global $pdo;

    $query = $pdo->prepare(
        "DELETE FROM layanan WHERE id_layanan = ?"
    );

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
    }
}
