-- Jalankan sekali pada database hosting AKTIF setelah backup. Aman diulang.
-- MariaDB 11.8 (sesuai dump hosting). Tidak mengubah saldo, riwayat atau transaksi.
ALTER TABLE bahan_baku
  ADD COLUMN IF NOT EXISTS stok_minimum DECIMAL(12,3) NULL DEFAULT NULL AFTER stok;
