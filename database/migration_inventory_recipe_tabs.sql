-- Tahap inventori resep: jalankan satu kali setelah migrasi lot_bahan tersedia.
-- Aman dijalankan ulang: kolom hanya ditambahkan bila belum ada.
SET @wmj_db = DATABASE();

SET @wmj_sql = IF(
  (SELECT COUNT(*) FROM INFORMATION_SCHEMA.COLUMNS WHERE TABLE_SCHEMA=@wmj_db AND TABLE_NAME='bahan_baku' AND COLUMN_NAME='archived_at')=0,
  'ALTER TABLE bahan_baku ADD COLUMN archived_at DATETIME NULL AFTER satuan',
  'SELECT 1'
);
PREPARE wmj_stmt FROM @wmj_sql; EXECUTE wmj_stmt; DEALLOCATE PREPARE wmj_stmt;

SET @wmj_recipe_unit_missing = (SELECT COUNT(*) FROM INFORMATION_SCHEMA.COLUMNS WHERE TABLE_SCHEMA=@wmj_db AND TABLE_NAME='resep_produk' AND COLUMN_NAME='satuan_resep')=0;
SET @wmj_sql = IF(
  @wmj_recipe_unit_missing=1,
  'ALTER TABLE resep_produk ADD COLUMN satuan_resep VARCHAR(10) NOT NULL DEFAULT ''gram'' AFTER jumlah',
  'SELECT 1'
);
PREPARE wmj_stmt FROM @wmj_sql; EXECUTE wmj_stmt; DEALLOCATE PREPARE wmj_stmt;

SET @wmj_sql = IF(
  (SELECT COUNT(*) FROM INFORMATION_SCHEMA.COLUMNS WHERE TABLE_SCHEMA=@wmj_db AND TABLE_NAME='transaksi_penjualan' AND COLUMN_NAME='ingredients_processed_at')=0,
  'ALTER TABLE transaksi_penjualan ADD COLUMN ingredients_processed_at DATETIME NULL AFTER stock_processed_at',
  'SELECT 1'
);
PREPARE wmj_stmt FROM @wmj_sql; EXECUTE wmj_stmt; DEALLOCATE PREPARE wmj_stmt;

SET @wmj_sql = IF(
  (SELECT COUNT(*) FROM INFORMATION_SCHEMA.COLUMNS WHERE TABLE_SCHEMA=@wmj_db AND TABLE_NAME='transaksi_penjualan' AND COLUMN_NAME='ingredients_reversed_at')=0,
  'ALTER TABLE transaksi_penjualan ADD COLUMN ingredients_reversed_at DATETIME NULL AFTER ingredients_processed_at',
  'SELECT 1'
);
PREPARE wmj_stmt FROM @wmj_sql; EXECUTE wmj_stmt; DEALLOCATE PREPARE wmj_stmt;

-- Resep lama tetap memakai satuan stok bahan sebelum fitur konversi diperkenalkan.
SET @wmj_sql = IF(
  @wmj_recipe_unit_missing=1,
  'UPDATE resep_produk r JOIN bahan_baku b ON b.id=r.bahan_baku_id SET r.satuan_resep=b.satuan',
  'SELECT 1'
);
PREPARE wmj_stmt FROM @wmj_sql; EXECUTE wmj_stmt; DEALLOCATE PREPARE wmj_stmt;

CREATE TABLE IF NOT EXISTS pemakaian_bahan_pesanan (
  id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  transaksi_id BIGINT UNSIGNED NOT NULL,
  bahan_baku_id BIGINT UNSIGNED NOT NULL,
  lot_bahan_id BIGINT UNSIGNED NOT NULL,
  jumlah DECIMAL(12,3) NOT NULL,
  satuan_stok VARCHAR(10) NOT NULL,
  created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
  INDEX idx_pemakaian_transaksi (transaksi_id),
  INDEX idx_pemakaian_bahan (bahan_baku_id),
  CONSTRAINT fk_pemakaian_transaksi FOREIGN KEY (transaksi_id) REFERENCES transaksi_penjualan(id) ON DELETE RESTRICT,
  CONSTRAINT fk_pemakaian_bahan FOREIGN KEY (bahan_baku_id) REFERENCES bahan_baku(id) ON DELETE RESTRICT,
  CONSTRAINT fk_pemakaian_lot FOREIGN KEY (lot_bahan_id) REFERENCES lot_bahan(id) ON DELETE RESTRICT
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
