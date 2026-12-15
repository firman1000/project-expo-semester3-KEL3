<?php

require_once __DIR__ . '/../config/cors.php';
require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../middleware/AuthMiddleware.php';

header('Content-Type: application/json');

function kirimRespons($status, $pesan, $data = null, $kode = 200)
{
    http_response_code($kode);

    echo json_encode([
        'status' => $status,
        'pesan' => $pesan,
        'data' => $data
    ]);

    exit;
}

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    kirimRespons('error', 'Metode tidak diizinkan.', null, 405);
}

try {
    $auth = new AuthMiddleware();
    $user = $auth->checkLogin();

    $idUser = (int) ($user['id_user'] ?? 0);

    if ($idUser <= 0) {
        kirimRespons('error', 'Sesi pengguna tidak valid.', null, 401);
    }

    $nama = trim($_POST['nama_lengkap'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $telepon = trim($_POST['nomor_telepon'] ?? '');

    if ($nama === '' || $email === '') {
        kirimRespons('error', 'Nama dan email wajib diisi.', null, 422);
    }

    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        kirimRespons('error', 'Format email tidak valid.', null, 422);
    }

    // Periksa apakah email sudah digunakan pengguna lain.
    $cekEmail = $pdo->prepare(
        "SELECT id_user FROM users
         WHERE email = :email AND id_user != :id_user
         LIMIT 1"
    );

    $cekEmail->execute([
        ':email' => $email,
        ':id_user' => $idUser
    ]);

    if ($cekEmail->fetch(PDO::FETCH_ASSOC)) {
        kirimRespons('error', 'Email sudah digunakan akun lain.', null, 409);
    }

    // Ambil foto profil lama.
    $queryLama = $pdo->prepare(
        "SELECT foto_profil FROM users WHERE id_user = :id_user"
    );

    $queryLama->execute([':id_user' => $idUser]);
    $profilLama = $queryLama->fetch(PDO::FETCH_ASSOC);

    if (!$profilLama) {
        kirimRespons('error', 'Data pengguna tidak ditemukan.', null, 404);
    }

    $fotoLama = $profilLama['foto_profil'] ?? null;
    $fotoBaru = $fotoLama;
    $fileFotoBaru = null;

    // Proses unggahan foto jika ada.
    if (
        isset($_FILES['foto_profil']) &&
        $_FILES['foto_profil']['error'] !== UPLOAD_ERR_NO_FILE
    ) {
        $file = $_FILES['foto_profil'];

        if ($file['error'] !== UPLOAD_ERR_OK) {
            kirimRespons('error', 'Gagal mengunggah foto.', null, 400);
        }

        if ($file['size'] > 2 * 1024 * 1024) {
            kirimRespons('error', 'Ukuran foto maksimal 2 MB.', null, 422);
        }

        $finfo = new finfo(FILEINFO_MIME_TYPE);
        $mime = $finfo->file($file['tmp_name']);

        $jenisFoto = [
            'image/jpeg' => 'jpg',
            'image/png' => 'png',
            'image/webp' => 'webp'
        ];

        if (!isset($jenisFoto[$mime])) {
            kirimRespons(
                'error',
                'Format foto harus JPG, PNG, atau WEBP.',
                null,
                422
            );
        }

        $folderUpload = __DIR__ . '/../uploads/profile/';

        if (!is_dir($folderUpload)) {
            mkdir($folderUpload, 0755, true);
        }

        $namaFile = bin2hex(random_bytes(16)) . '.' . $jenisFoto[$mime];
        $tujuan = $folderUpload . $namaFile;

        if (!move_uploaded_file($file['tmp_name'], $tujuan)) {
            kirimRespons('error', 'Foto gagal disimpan.', null, 500);
        }

        $fotoBaru = 'uploads/profile/' . $namaFile;
        $fileFotoBaru = $tujuan;
    }

    // Simpan perubahan profil.
    $update = $pdo->prepare(
        "UPDATE users
         SET nama_lengkap = :nama,
             email = :email,
             nomor_telepon = :telepon,
             foto_profil = :foto
         WHERE id_user = :id_user"
    );

    $update->execute([
        ':nama' => $nama,
        ':email' => $email,
        ':telepon' => $telepon,
        ':foto' => $fotoBaru,
        ':id_user' => $idUser
    ]);

    // Hapus foto lama setelah foto baru berhasil disimpan.
    if ($fileFotoBaru && $fotoLama) {
        $pathLama = realpath(__DIR__ . '/../' . $fotoLama);
        $folderAman = realpath(__DIR__ . '/../uploads/profile/');

        if (
            $pathLama &&
            $folderAman &&
            strpos($pathLama, $folderAman . DIRECTORY_SEPARATOR) === 0 &&
            is_file($pathLama)
        ) {
            unlink($pathLama);
        }
    }

    kirimRespons('success', 'Profil berhasil diperbarui.', [
        'id_user' => $idUser,
        'nama_lengkap' => $nama,
        'email' => $email,
        'nomor_telepon' => $telepon,
        'foto_profil' => $fotoBaru
    ]);

} catch (PDOException $e) {
    if (isset($fileFotoBaru) && $fileFotoBaru && is_file($fileFotoBaru)) {
        unlink($fileFotoBaru);
    }

    error_log($e->getMessage());

    kirimRespons('error', 'Terjadi kesalahan saat menyimpan profil.', null, 500);
}