<?php

require_once __DIR__ . '/../config/database.php';

class JadwalSidangController
{
    public function semua()
    {
        global $pdo;

        try {
            $query = $pdo->query("
                SELECT
                    j.id_jadwal,
                    j.id_perkara,
                    p.nomor_perkara,
                    p.nama_perkara,
                    p.id_user,
                    u.nama_lengkap,
                    j.tanggal_sidang,
                    j.waktu_sidang,
                    j.lokasi,
                    j.keterangan,
                    j.created_at
                FROM jadwal_sidang j
                INNER JOIN perkara p ON p.id_perkara = j.id_perkara
                INNER JOIN users u ON u.id_user = p.id_user
                ORDER BY j.tanggal_sidang ASC, j.waktu_sidang ASC
            ");

            echo json_encode([
                'status' => 'success',
                'pesan' => 'Jadwal sidang berhasil dimuat.',
                'data' => $query->fetchAll(PDO::FETCH_ASSOC)
            ]);
        } catch (PDOException $error) {
            error_log($error->getMessage());
            http_response_code(500);

            echo json_encode([
                'status' => 'error',
                'pesan' => 'Gagal memuat jadwal sidang.'
            ]);
        }
    }

    public function milikPengguna($idUser)
    {
        global $pdo;

        try {
            $query = $pdo->prepare("
                SELECT
                    j.id_jadwal,
                    j.id_perkara,
                    p.nomor_perkara,
                    p.nama_perkara,
                    j.tanggal_sidang,
                    j.waktu_sidang,
                    j.lokasi,
                    j.keterangan
                FROM jadwal_sidang j
                INNER JOIN perkara p ON p.id_perkara = j.id_perkara
                WHERE p.id_user = ?
                ORDER BY j.tanggal_sidang ASC, j.waktu_sidang ASC
            ");

            $query->execute([$idUser]);

            echo json_encode([
                'status' => 'success',
                'pesan' => 'Jadwal sidang Anda berhasil dimuat.',
                'data' => $query->fetchAll(PDO::FETCH_ASSOC)
            ]);
        } catch (PDOException $error) {
            error_log($error->getMessage());
            http_response_code(500);

            echo json_encode([
                'status' => 'error',
                'pesan' => 'Gagal memuat jadwal sidang Anda.'
            ]);
        }
    }

    public function ubah($id, $data)
    {
        global $pdo;

        $idJadwal = filter_var($id, FILTER_VALIDATE_INT);
        $jadwal = $this->validasiData($data);

        if (!$idJadwal || $idJadwal < 1) {
            http_response_code(422);
            echo json_encode([
                'status' => 'error',
                'pesan' => 'ID jadwal tidak valid.'
            ]);
            return;
        }

        if ($jadwal === null) {
            return;
        }

        try {
            $pdo->beginTransaction();

            $cekJadwal = $pdo->prepare(
                'SELECT id_jadwal, id_perkara FROM jadwal_sidang WHERE id_jadwal = ? FOR UPDATE'
            );
            $cekJadwal->execute([$idJadwal]);
            $jadwalSaatIni = $cekJadwal->fetch(PDO::FETCH_ASSOC);

            if (!$jadwalSaatIni) {
                $pdo->rollBack();
                http_response_code(404);
                echo json_encode([
                    'status' => 'error',
                    'pesan' => 'Jadwal sidang tidak ditemukan.'
                ]);
                return;
            }

            $cekPermohonan = $pdo->prepare("
                SELECT id_perkara
                FROM permohonan_sidang
                WHERE id_jadwal = ?
                LIMIT 1
            ");
            $cekPermohonan->execute([$idJadwal]);
            $permohonan = $cekPermohonan->fetch(PDO::FETCH_ASSOC);

            if (
                $permohonan &&
                (int) $permohonan['id_perkara'] !== $jadwal['id_perkara']
            ) {
                $pdo->rollBack();
                http_response_code(422);
                echo json_encode([
                    'status' => 'error',
                    'pesan' => 'Jadwal yang terhubung ke permohonan tidak dapat dipindahkan ke perkara lain.'
                ]);
                return;
            }

            $cekPerkara = $pdo->prepare(
                'SELECT id_perkara, id_user, nomor_perkara FROM perkara WHERE id_perkara = ? FOR UPDATE'
            );
            $cekPerkara->execute([$jadwal['id_perkara']]);
            $dataPerkara = $cekPerkara->fetch(PDO::FETCH_ASSOC);

            if (!$dataPerkara) {
                $pdo->rollBack();
                http_response_code(404);
                echo json_encode([
                    'status' => 'error',
                    'pesan' => 'Perkara tidak ditemukan.'
                ]);
                return;
            }

            $query = $pdo->prepare("
                UPDATE jadwal_sidang
                SET
                    id_perkara = ?,
                    tanggal_sidang = ?,
                    waktu_sidang = ?,
                    lokasi = ?,
                    keterangan = ?
                WHERE id_jadwal = ?
            ");
            $query->execute([
                $jadwal['id_perkara'],
                $jadwal['tanggal_sidang'],
                $jadwal['waktu_sidang'],
                $jadwal['lokasi'],
                $jadwal['keterangan'],
                $idJadwal
            ]);
            $this->konfirmasiPermohonanMenunggu(
                $jadwal['id_perkara'],
                $idJadwal
            );
            $this->kirimNotifikasiJadwal(
                $dataPerkara['id_user'],
                $dataPerkara['nomor_perkara'],
                $jadwal['tanggal_sidang'],
                $jadwal['waktu_sidang'],
                $jadwal['lokasi'],
                'Pembaruan Jadwal Sidang'
            );
            $pdo->commit();

            echo json_encode([
                'status' => 'success',
                'pesan' => 'Jadwal sidang berhasil diperbarui.'
            ]);
        } catch (PDOException $error) {
            if ($pdo->inTransaction()) {
                $pdo->rollBack();
            }

            error_log($error->getMessage());
            http_response_code(500);

            echo json_encode([
                'status' => 'error',
                'pesan' => 'Gagal memperbarui jadwal sidang.'
            ]);
        }
    }

    public function hapus($id)
    {
        global $pdo;

        $idJadwal = filter_var($id, FILTER_VALIDATE_INT);

        if (!$idJadwal || $idJadwal < 1) {
            http_response_code(422);
            echo json_encode([
                'status' => 'error',
                'pesan' => 'ID jadwal tidak valid.'
            ]);
            return;
        }

        try {
            $cekPermohonan = $pdo->prepare("
                SELECT id_permohonan
                FROM permohonan_sidang
                WHERE id_jadwal = ?
                LIMIT 1
            ");
            $cekPermohonan->execute([$idJadwal]);

            if ($cekPermohonan->fetch()) {
                http_response_code(409);
                echo json_encode([
                    'status' => 'error',
                    'pesan' => 'Jadwal ini terhubung ke permohonan pengguna. Ubah jadwal melalui menu Daftar Sidang.'
                ]);
                return;
            }

            $query = $pdo->prepare(
                'DELETE FROM jadwal_sidang WHERE id_jadwal = ?'
            );
            $query->execute([$idJadwal]);

            if ($query->rowCount() === 0) {
                http_response_code(404);
                echo json_encode([
                    'status' => 'error',
                    'pesan' => 'Jadwal sidang tidak ditemukan.'
                ]);
                return;
            }

            echo json_encode([
                'status' => 'success',
                'pesan' => 'Jadwal sidang berhasil dihapus.'
            ]);
        } catch (PDOException $error) {
            error_log($error->getMessage());
            http_response_code(500);

            echo json_encode([
                'status' => 'error',
                'pesan' => 'Gagal menghapus jadwal sidang.'
            ]);
        }
    }

    private function konfirmasiPermohonanMenunggu($idPerkara, $idJadwal)
    {
        global $pdo;

        $query = $pdo->prepare("
            SELECT id_permohonan
            FROM permohonan_sidang
            WHERE id_perkara = ? AND status = 'menunggu_jadwal'
            ORDER BY created_at DESC
            LIMIT 1
            FOR UPDATE
        ");
        $query->execute([$idPerkara]);
        $idPermohonan = $query->fetchColumn();

        if ($idPermohonan) {
            $ubah = $pdo->prepare("
                UPDATE permohonan_sidang
                SET id_jadwal = ?, status = 'terkonfirmasi'
                WHERE id_permohonan = ?
            ");
            $ubah->execute([$idJadwal, $idPermohonan]);
        }
    }

    private function kirimNotifikasiJadwal(
        $idUser,
        $nomorPerkara,
        $tanggal,
        $waktu,
        $lokasi,
        $judul
    ) {
        global $pdo;

        $pesan = sprintf(
            'Jadwal sidang perkara %s telah ditetapkan pada %s pukul %s%s.',
            $nomorPerkara,
            date('d-m-Y', strtotime($tanggal)),
            $waktu,
            $lokasi ? ' di ' . $lokasi : ''
        );
        $query = $pdo->prepare("
            INSERT INTO notifikasi (id_user, judul, pesan, kanal)
            VALUES (?, ?, ?, 'push')
        ");
        $query->execute([$idUser, $judul, $pesan]);
    }

    private function validasiData($data)
    {
        $idPerkara = filter_var(
            $data['id_perkara'] ?? null,
            FILTER_VALIDATE_INT
        );
        $tanggal = trim($data['tanggal_sidang'] ?? '');
        $waktu = trim($data['waktu_sidang'] ?? '');
        $lokasi = trim($data['lokasi'] ?? '');
        $keterangan = trim($data['keterangan'] ?? '');
        $tanggalValid = DateTime::createFromFormat('!Y-m-d', $tanggal);
        $waktuValid = DateTime::createFromFormat('!H:i', $waktu);

        if (
            !$idPerkara ||
            $idPerkara < 1 ||
            !$tanggalValid ||
            $tanggalValid->format('Y-m-d') !== $tanggal ||
            !$waktuValid ||
            $waktuValid->format('H:i') !== $waktu
        ) {
            http_response_code(422);
            echo json_encode([
                'status' => 'error',
                'pesan' => 'Perkara, tanggal, atau waktu sidang tidak valid.'
            ]);
            return null;
        }

        return [
            'id_perkara' => $idPerkara,
            'tanggal_sidang' => $tanggal,
            'waktu_sidang' => $waktu,
            'lokasi' => $lokasi !== '' ? $lokasi : null,
            'keterangan' => $keterangan !== '' ? $keterangan : null
        ];
    }
}
