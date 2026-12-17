-- Warung Maem Jadoel
-- Koreksi tanggal jurnal penjualan agar mengikuti tanggal pembayaran diterima
-- dalam zona waktu toko (Asia/Jakarta, UTC+7), bukan tanggal pesanan dibuat.
--
-- Dasar pemeriksaan dump hosting:
-- jurnal_penjualan.created_at tersimpan dalam UTC, sedangkan aplikasi memakai
-- APP_TIMEZONE=Asia/Jakarta. Karena itu, tanggal lokal dihitung dengan +07:00.
-- Tidak ada tabel/kolom baru yang dibuat oleh skrip ini.
--
-- WAJIB: ekspor/backup database terlebih dahulu sebelum menjalankan skrip.

SET @wmj_previous_time_zone = @@SESSION.time_zone;
SET SESSION time_zone = '+00:00';

-- Pratinjau: baris yang tanggal jurnalnya akan dikoreksi.
SELECT
    transaksi_id,
    tanggal AS tanggal_jurnal_lama,
    DATE(DATE_ADD(created_at, INTERVAL 7 HOUR)) AS tanggal_penerimaan_baru,
    jumlah,
    created_at AS waktu_pencatatan_utc
FROM jurnal_penjualan
WHERE tanggal <> DATE(DATE_ADD(created_at, INTERVAL 7 HOUR))
ORDER BY transaksi_id;

START TRANSACTION;

UPDATE jurnal_penjualan
SET tanggal = DATE(DATE_ADD(created_at, INTERVAL 7 HOUR))
WHERE tanggal <> DATE(DATE_ADD(created_at, INTERVAL 7 HOUR));

COMMIT;

SET SESSION time_zone = @wmj_previous_time_zone;

-- Pemeriksaan setelah koreksi: seharusnya tidak ada baris yang tertinggal.
SELECT COUNT(*) AS jumlah_jurnal_dengan_tanggal_tidak_sesuai
FROM jurnal_penjualan
WHERE tanggal <> DATE(DATE_ADD(created_at, INTERVAL 7 HOUR));
