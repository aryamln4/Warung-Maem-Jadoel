-- Jalankan pada database tahap 2 yang aktif. Aman dijalankan kembali.
CREATE TABLE IF NOT EXISTS profil_toko_lokasi (
 id BIGINT UNSIGNED NOT NULL PRIMARY KEY,
 maps_url VARCHAR(2048) NULL,
 foto_toko VARCHAR(255) NULL,
 jadwal_json TEXT NOT NULL,
 CONSTRAINT fk_profil_toko_lokasi FOREIGN KEY(id) REFERENCES pengaturan_toko(id) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
CREATE TABLE IF NOT EXISTS voucher_ongkir_snapshot (
 transaksi_id BIGINT UNSIGNED NOT NULL PRIMARY KEY,
 batas_potongan DECIMAL(12,2) NOT NULL,
 CONSTRAINT fk_voucher_ongkir_snapshot FOREIGN KEY(transaksi_id) REFERENCES transaksi_penjualan(id) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
