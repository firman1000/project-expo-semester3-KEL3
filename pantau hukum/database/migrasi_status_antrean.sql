ALTER TABLE antrean
MODIFY COLUMN status_antrean ENUM(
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
) NOT NULL DEFAULT 'menunggu_konfirmasi';

UPDATE antrean SET status_antrean = 'menunggu_konfirmasi'
WHERE status_antrean = 'menunggu';

UPDATE antrean SET status_antrean = 'menunggu_pelayanan'
WHERE status_antrean = 'dipanggil';

UPDATE antrean SET status_antrean = 'selesai_dilayani'
WHERE status_antrean = 'selesai';

UPDATE antrean SET status_antrean = 'dibatalkan'
WHERE status_antrean = 'batal';

ALTER TABLE antrean
ADD COLUMN IF NOT EXISTS tanggal_pelayanan DATE NULL,
ADD COLUMN IF NOT EXISTS jam_pelayanan TIME NULL,
ADD COLUMN IF NOT EXISTS ruangan VARCHAR(100) NULL,
ADD COLUMN IF NOT EXISTS catatan_pelayanan TEXT NULL;

ALTER TABLE antrean
ADD COLUMN IF NOT EXISTS waktu_selesai TIMESTAMP NULL;

UPDATE antrean
SET waktu_selesai = COALESCE(waktu_selesai, created_at)
WHERE status_antrean IN ('selesai', 'selesai_dilayani');

INSERT INTO notifikasi (id_user, judul, pesan, kanal, status, created_at)
SELECT
    a.id_user,
    'Status Layanan Diperbarui',
    CONCAT(
        'Status layanan Anda berubah menjadi: ',
        CASE a.status_antrean
            WHEN 'menunggu' THEN 'Menunggu Konfirmasi'
            WHEN 'menunggu_konfirmasi' THEN 'Menunggu Konfirmasi'
            WHEN 'dipanggil' THEN 'Menunggu Pelayanan'
            WHEN 'jadwal_ditetapkan' THEN 'Jadwal Ditetapkan'
            WHEN 'menunggu_pelayanan' THEN 'Menunggu Pelayanan'
            WHEN 'sedang_dilayani' THEN 'Sedang Dilayani'
            WHEN 'selesai' THEN 'Selesai Dilayani'
            WHEN 'selesai_dilayani' THEN 'Selesai Dilayani'
            WHEN 'batal' THEN 'Dibatalkan'
            WHEN 'dibatalkan' THEN 'Dibatalkan'
            ELSE a.status_antrean
        END,
        '.'
    ),
    'push',
    'belum_dibaca',
    COALESCE(a.waktu_selesai, a.created_at)
FROM antrean a
WHERE a.status_antrean IS NOT NULL
AND NOT EXISTS (
    SELECT 1
    FROM notifikasi n
    WHERE n.id_user = a.id_user
      AND n.judul = 'Status Layanan Diperbarui'
      AND n.pesan LIKE CONCAT(
          'Status layanan Anda berubah menjadi: ',
          CASE a.status_antrean
              WHEN 'menunggu' THEN 'Menunggu Konfirmasi'
              WHEN 'menunggu_konfirmasi' THEN 'Menunggu Konfirmasi'
              WHEN 'dipanggil' THEN 'Menunggu Pelayanan'
              WHEN 'jadwal_ditetapkan' THEN 'Jadwal Ditetapkan'
              WHEN 'menunggu_pelayanan' THEN 'Menunggu Pelayanan'
              WHEN 'sedang_dilayani' THEN 'Sedang Dilayani'
              WHEN 'selesai' THEN 'Selesai Dilayani'
              WHEN 'selesai_dilayani' THEN 'Selesai Dilayani'
              WHEN 'batal' THEN 'Dibatalkan'
              WHEN 'dibatalkan' THEN 'Dibatalkan'
              ELSE a.status_antrean
          END,
          '.'
      )
);
