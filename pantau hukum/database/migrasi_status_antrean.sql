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
