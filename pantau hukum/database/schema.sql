
USE pantau_hukum;

-- 1. Tabel akun Admin dan Pengguna
CREATE TABLE users (
    id_user INT AUTO_INCREMENT PRIMARY KEY,
    nama_lengkap VARCHAR(100) NOT NULL,
    email VARCHAR(100) NOT NULL UNIQUE,
    nomor_telepon VARCHAR(20),
    password VARCHAR(255) NOT NULL,
    role ENUM('admin', 'pengguna') NOT NULL DEFAULT 'pengguna',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;

-- 2. Tabel layanan hukum
CREATE TABLE layanan (
    id_layanan INT AUTO_INCREMENT PRIMARY KEY,
    nama_layanan VARCHAR(100) NOT NULL,
    deskripsi TEXT,
    status ENUM('aktif', 'nonaktif') NOT NULL DEFAULT 'aktif',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;

-- 3. Tabel antrean
CREATE TABLE antrean (
    id_antrean INT AUTO_INCREMENT PRIMARY KEY,
    id_user INT NOT NULL,
    id_layanan INT NOT NULL,
    tanggal_antrean DATE NOT NULL,
    nomor_antrean INT NOT NULL,
    status_antrean ENUM(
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
    ) NOT NULL DEFAULT 'menunggu_konfirmasi',
    tanggal_pelayanan DATE NULL,
    jam_pelayanan TIME NULL,
    ruangan VARCHAR(100) NULL,
    catatan_pelayanan TEXT NULL,
    waktu_selesai TIMESTAMP NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    UNIQUE (id_layanan, tanggal_antrean, nomor_antrean),
    FOREIGN KEY (id_user) REFERENCES users(id_user),
    FOREIGN KEY (id_layanan) REFERENCES layanan(id_layanan)
) ENGINE=InnoDB;

-- 4. Tabel perkara
CREATE TABLE perkara (
    id_perkara INT AUTO_INCREMENT PRIMARY KEY,
    id_user INT NOT NULL,
    nomor_perkara VARCHAR(100) NOT NULL UNIQUE,
    nama_perkara VARCHAR(150) NOT NULL,
    jenis_perkara VARCHAR(100),
    status_perkara VARCHAR(100) NOT NULL DEFAULT 'Pengajuan Perkara',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (id_user) REFERENCES users(id_user)
) ENGINE=InnoDB;

-- 5. Riwayat perubahan status perkara
CREATE TABLE riwayat_status_perkara (
    id_riwayat INT AUTO_INCREMENT PRIMARY KEY,
    id_perkara INT NOT NULL,
    id_admin INT NOT NULL,
    status_sebelumnya VARCHAR(100),
    status_baru VARCHAR(100) NOT NULL,
    keterangan TEXT,
    waktu_perubahan TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (id_perkara) REFERENCES perkara(id_perkara),
    FOREIGN KEY (id_admin) REFERENCES users(id_user)
) ENGINE=InnoDB;

-- 6. Jadwal sidang
CREATE TABLE jadwal_sidang (
    id_jadwal INT AUTO_INCREMENT PRIMARY KEY,
    id_perkara INT NOT NULL,
    tanggal_sidang DATE NOT NULL,
    waktu_sidang TIME NOT NULL,
    zona_waktu ENUM('WIB', 'WITA', 'WIT') NOT NULL DEFAULT 'WIB',
    lokasi VARCHAR(150),
    keterangan TEXT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (id_perkara) REFERENCES perkara(id_perkara)
) ENGINE=InnoDB;

-- 7. Permohonan jadwal sidang dari pengguna
CREATE TABLE permohonan_sidang (
    id_permohonan INT AUTO_INCREMENT PRIMARY KEY,
    id_perkara INT NOT NULL,
    id_user INT NOT NULL,
    id_jadwal INT NULL,
    keterangan TEXT,
    status ENUM('menunggu_jadwal', 'terkonfirmasi') NOT NULL DEFAULT 'menunggu_jadwal',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (id_perkara) REFERENCES perkara(id_perkara),
    FOREIGN KEY (id_user) REFERENCES users(id_user),
    FOREIGN KEY (id_jadwal) REFERENCES jadwal_sidang(id_jadwal)
) ENGINE=InnoDB;

-- 8. Notifikasi
CREATE TABLE notifikasi (
    id_notifikasi INT AUTO_INCREMENT PRIMARY KEY,
    id_user INT NOT NULL,
    judul VARCHAR(150) NOT NULL,
    pesan TEXT NOT NULL,
    kanal ENUM('push', 'email', 'sms') NOT NULL DEFAULT 'push',
    status ENUM('belum_dibaca', 'dibaca') NOT NULL DEFAULT 'belum_dibaca',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (id_user) REFERENCES users(id_user)
) ENGINE=InnoDB;
