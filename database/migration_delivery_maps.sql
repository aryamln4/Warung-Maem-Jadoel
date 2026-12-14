-- Simpan alamat lengkap dan link Google Maps secara terpisah pada snapshot pengiriman.
-- Jalankan satu kali setelah backup database. Aman dijalankan ulang.
SET @wmj_has_maps_url := (
  SELECT COUNT(*)
  FROM information_schema.COLUMNS
  WHERE TABLE_SCHEMA = DATABASE()
    AND TABLE_NAME = 'pengiriman'
    AND COLUMN_NAME = 'maps_url'
);
SET @wmj_add_maps_url_sql := IF(
  @wmj_has_maps_url = 0,
  'ALTER TABLE pengiriman ADD COLUMN maps_url VARCHAR(2048) NULL AFTER alamat_teks',
  'SELECT 1'
);
PREPARE wmj_add_maps_url_stmt FROM @wmj_add_maps_url_sql;
EXECUTE wmj_add_maps_url_stmt;
DEALLOCATE PREPARE wmj_add_maps_url_stmt;
