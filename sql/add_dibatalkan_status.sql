-- Menambahkan status 'dibatalkan' ke kolom status_verifikasi pada tabel returns
ALTER TABLE `returns` 
MODIFY COLUMN `status_verifikasi` ENUM('pending', 'disetujui', 'ditolak', 'dibatalkan') NOT NULL DEFAULT 'pending';
