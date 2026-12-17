-- Warung Maem Jadoel: patch lanjutan. Jalankan setelah backup DB aktif.
-- MariaDB, sesuai dump hosting. Tidak menghapus tabel, lot, saldo atau histori.
ALTER TABLE bahan_baku ADD COLUMN IF NOT EXISTS stok_minimum DECIMAL(12,3) NULL DEFAULT NULL AFTER stok;
ALTER TABLE stok_produk ADD COLUMN IF NOT EXISTS stok_acuan INT NULL DEFAULT NULL AFTER jumlah_stok;
UPDATE stok_produk SET stok_acuan=jumlah_stok WHERE stok_acuan IS NULL;
ALTER TABLE transaksi_penjualan ADD COLUMN IF NOT EXISTS stock_reference_only TINYINT(1) NOT NULL DEFAULT 0 AFTER stock_processed_at;
