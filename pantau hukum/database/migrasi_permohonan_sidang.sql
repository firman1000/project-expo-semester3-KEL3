CREATE TABLE IF NOT EXISTS permohonan_sidang (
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

ALTER TABLE jadwal_sidang
    ADD COLUMN IF NOT EXISTS zona_waktu ENUM('WIB', 'WITA', 'WIT')
    NOT NULL DEFAULT 'WIB';
