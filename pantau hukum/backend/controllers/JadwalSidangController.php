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
                    j.zona_waktu,
                    j.created_at,
                    (
                        SELECT COUNT(*)
                        FROM jadwal_sidang j2
                        WHERE j2.id_perkara = j.id_perkara
                          AND j2.id_jadwal <= j.id_jadwal
                    ) AS nomor_sidang
                FROM jadwal_sidang j
                INNER JOIN perkara p ON p.id_perkara = j.id_perkara
                INNER JOIN users u ON u.id_user = p.id_user
                ORDER BY j.tanggal_sidang DESC, j.waktu_sidang DESC, j.id_jadwal DESC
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
                    p.status_perkara,
                    (
                        SELECT r.waktu_perubahan
                        FROM riwayat_status_perkara r
                        WHERE r.id_perkara = p.id_perkara
                          AND r.status_baru = 'Selesai'
                        ORDER BY r.waktu_perubahan DESC, r.id_riwayat DESC
                        LIMIT 1
                    ) AS waktu_selesai,
                    j.tanggal_sidang,
                    j.waktu_sidang,
                    j.lokasi,
                    j.keterangan,
                    (
                        SELECT COUNT(*)
                        FROM jadwal_sidang j2
                        WHERE j2.id_perkara = j.id_perkara
                          AND j2.id_jadwal <= j.id_jadwal
                    ) AS nomor_sidang
                FROM jadwal_sidang j
                INNER JOIN perkara p ON p.id_perkara = j.id_perkara
                WHERE p.id_user = ?
                ORDER BY j.tanggal_sidang DESC, j.waktu_sidang DESC, j.id_jadwal DESC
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

    public function tambahLanjutan($data, $idAdmin)
    {
        global $pdo;

        $jadwal = $this->validasiData($data);
        if ($jadwal === null) {
            return;
        }

        try {
            $pdo->beginTransaction();

            $cekPerkara = $pdo->prepare(
                'SELECT id_perkara, id_user, nomor_perkara, status_perkara
                 FROM perkara
                 WHERE id_perkara = ?
                 FOR UPDATE'
            );
            $cekPerkara->execute([$jadwal['id_perkara']]);
            $perkara = $cekPerkara->fetch(PDO::FETCH_ASSOC);

            if (!$perkara) {
                $pdo->rollBack();
                http_response_code(404);
                echo json_encode([
                    'status' => 'error',
                    'pesan' => 'Perkara tidak ditemukan.'
                ]);
                return;
            }

            $statusSaatIni = $perkara['status_perkara'];
            $statusDiizinkan = [
                'Jadwal Sidang Ditetapkan',
                'Panggilan Sidang',
                'Menunggu Hari Sidang',
                'Dalam Persidangan',
                'Sidang Ditunda',
                'Sidang Dilanjutkan'
            ];
            if (!in_array($statusSaatIni, $statusDiizinkan, true)) {
                $pdo->rollBack();
                http_response_code(422);
                echo json_encode([
                    'status' => 'error',
                    'pesan' => 'Jadwal lanjutan hanya dapat ditambahkan pada Tahap 4 atau Tahap 5.'
                ]);
                return;
            }

            $insert = $pdo->prepare("
                INSERT INTO jadwal_sidang
                    (id_perkara, tanggal_sidang, waktu_sidang, zona_waktu, lokasi, keterangan)
                VALUES (?, ?, ?, ?, ?, ?)
            ");
            $insert->execute([
                $jadwal['id_perkara'],
                $jadwal['tanggal_sidang'],
                $jadwal['waktu_sidang'],
                $jadwal['zona_waktu'],
                $jadwal['lokasi'],
                $jadwal['keterangan']
            ]);

            $hitunganSidang = $pdo->prepare(
                'SELECT COUNT(*) FROM jadwal_sidang WHERE id_perkara = ?'
            );
            $hitunganSidang->execute([$jadwal['id_perkara']]);
            $nomorSidang = (int) $hitunganSidang->fetchColumn();

            $statusBaru = 'Sidang Dilanjutkan';
            $keterangan = sprintf(
                'Sidang Ke-%d — Jadwal lanjutan sidang ditetapkan pada %s pukul %s%s.',
                $nomorSidang,
                date('d-m-Y', strtotime($jadwal['tanggal_sidang'])),
                $jadwal['waktu_sidang'],
                $jadwal['lokasi'] ? ' di ' . $jadwal['lokasi'] : ''
            );
            if ($jadwal['keterangan']) {
                $keterangan .= ' ' . $jadwal['keterangan'];
            }

            $update = $pdo->prepare(
                'UPDATE perkara SET status_perkara = ? WHERE id_perkara = ?'
            );
            $update->execute([$statusBaru, $jadwal['id_perkara']]);

            $riwayat = $pdo->prepare("
                INSERT INTO riwayat_status_perkara
                    (id_perkara, id_admin, status_sebelumnya, status_baru, keterangan)
                VALUES (?, ?, ?, ?, ?)
            ");
            $riwayat->execute([
                $jadwal['id_perkara'],
                $idAdmin,
                $statusSaatIni,
                $statusBaru,
                $keterangan
            ]);

            $notifikasi = $pdo->prepare("
                INSERT INTO notifikasi (id_user, judul, pesan, kanal)
                VALUES (?, 'Perubahan Status Perkara', ?, 'push')
            ");
            $notifikasi->execute([
                (int) $perkara['id_user'],
                sprintf(
                    'Status perkara %s berubah menjadi "%s". %s',
                    $perkara['nomor_perkara'],
                    $statusBaru,
                    $keterangan
                )
            ]);

            $pdo->commit();
            echo json_encode([
                'status' => 'success',
                'pesan' => 'Jadwal lanjutan berhasil ditambahkan dan perkara dilanjutkan.'
            ]);
        } catch (PDOException $error) {
            if ($pdo->inTransaction()) {
                $pdo->rollBack();
            }
            error_log($error->getMessage());
            http_response_code(500);
            echo json_encode([
                'status' => 'error',
                'pesan' => 'Gagal menambahkan jadwal lanjutan.'
            ]);
        }
    }

    public function ubah($id, $data, $idAdmin)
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
                'SELECT id_perkara, id_user, nomor_perkara, status_perkara FROM perkara WHERE id_perkara = ? FOR UPDATE'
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
                    zona_waktu = ?,
                    lokasi = ?,
                    keterangan = ?
                WHERE id_jadwal = ?
            ");
            $query->execute([
                $jadwal['id_perkara'],
                $jadwal['tanggal_sidang'],
                $jadwal['waktu_sidang'],
                $jadwal['zona_waktu'],
                $jadwal['lokasi'],
                $jadwal['keterangan'],
                $idJadwal
            ]);
            $this->sinkronStatusJadwal(
                $dataPerkara['id_perkara'],
                $idAdmin,
                $dataPerkara['status_perkara'],
                $jadwal['tanggal_sidang'],
                $jadwal['waktu_sidang'],
                $jadwal['lokasi'],
                $jadwal['keterangan']
            );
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

    private function sinkronStatusJadwal(
        $idPerkara,
        $idAdmin,
        $statusSaatIni,
        $tanggal,
        $waktu,
        $lokasi,
        $keteranganJadwal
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
            '%s pada %s pukul %s%s.',
            $statusBaru === 'Sidang Dilanjutkan'
                ? 'Jadwal lanjutan sidang ditetapkan'
                : 'Jadwal sidang ditetapkan',
            date('d-m-Y', strtotime($tanggal)),
            $waktu,
            $lokasi ? ' di ' . $lokasi : ''
        );
        if ($keteranganJadwal) {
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
        $zonaWaktu = strtoupper(trim($data['zona_waktu'] ?? 'WIB'));
        $tanggalValid = DateTime::createFromFormat('!Y-m-d', $tanggal);
        $waktuValid = DateTime::createFromFormat('!H:i', $waktu);

        if (
            !$idPerkara ||
            $idPerkara < 1 ||
            !$tanggalValid ||
            $tanggalValid->format('Y-m-d') !== $tanggal ||
            !$waktuValid ||
            $waktuValid->format('H:i') !== $waktu ||
            !in_array($zonaWaktu, ['WIB', 'WITA', 'WIT'], true)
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
            'zona_waktu' => $zonaWaktu,
            'lokasi' => $lokasi !== '' ? $lokasi : null,
            'keterangan' => $keterangan !== '' ? $keterangan : null
        ];
    }
}
