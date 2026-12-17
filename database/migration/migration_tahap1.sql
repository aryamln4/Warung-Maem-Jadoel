-- MIGRASI TAHAP 1 - WARUNG MAEM JADOEL
-- Jalankan SATU KALI pada database project utama setelah membuat backup.
-- Jalankan pada database yang sudah dibuat dari database/database.sql versi project asli.
-- Jangan jalankan ulang setelah berhasil, karena ALTER TABLE menambahkan kolom baru.

-- 1. Status pesanan, pembatalan/refund, dan penanda pembalikan stok.
ALTER TABLE transaksi_penjualan
  MODIFY status_pesanan ENUM(
    'MENUNGGU_PEMBAYARAN',
    'MENUNGGU_KONFIRMASI',
    'DIPROSES',
    'SIAP_DIANTAR',
    'DIKIRIM',
    'SIAP_DIAMBIL',
    'SIAP_DISAJIKAN',
    'DISAJIKAN',
    'DIKEMAS',
    'SEDANG_DIANTAR',
    'SELESAI',
    'DIBATALKAN'
  ) NOT NULL DEFAULT 'MENUNGGU_PEMBAYARAN',
  ADD COLUMN stock_reversed_at DATETIME NULL AFTER reward_processed_at,
  ADD COLUMN reward_ticket_id BIGINT UNSIGNED NULL AFTER voucher_id;

ALTER TABLE pengembalian_pesanan
  MODIFY jenis ENUM('PEMBATALAN','REFUND','PENUKARAN') NOT NULL;

CREATE INDEX idx_pengembalian_status ON pengembalian_pesanan (jenis,status);

UPDATE transaksi_penjualan
SET status_pesanan='SIAP_DIANTAR'
WHERE jenis_pesanan='DELIVERY' AND status_pesanan='DIKEMAS';

UPDATE transaksi_penjualan
SET status_pesanan='DIKIRIM'
WHERE jenis_pesanan='DELIVERY' AND status_pesanan='SEDANG_DIANTAR';

UPDATE transaksi_penjualan
SET status_pesanan='DISAJIKAN'
WHERE jenis_pesanan='DINE_IN' AND status_pesanan='SEDANG_DIANTAR';

UPDATE transaksi_penjualan
SET status_pesanan='SIAP_DISAJIKAN'
WHERE jenis_pesanan='DINE_IN' AND status_pesanan='DIKEMAS';

UPDATE transaksi_penjualan
SET status_pesanan='SIAP_DIAMBIL'
WHERE jenis_pesanan='TAKEAWAY' AND status_pesanan IN('DIKEMAS','SEDANG_DIANTAR');

-- 2. Poin pelanggan. Saldo pool lama dipertahankan sebagai saldo awal poin.
ALTER TABLE pelanggan
  ADD COLUMN poin_reward INT UNSIGNED NOT NULL DEFAULT 0 AFTER total_produk_kumulatif;

UPDATE pelanggan SET poin_reward=total_produk_kumulatif;

-- 3. Pengaturan program poin dan produk hadiah.
CREATE TABLE reward_settings (
  id TINYINT UNSIGNED NOT NULL PRIMARY KEY,
  points_required INT UNSIGNED NOT NULL DEFAULT 10,
  menu_hadiah_id BIGINT UNSIGNED NULL,
  status_aktif TINYINT(1) NOT NULL DEFAULT 0,
  updated_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  CONSTRAINT fk_reward_settings_menu FOREIGN KEY (menu_hadiah_id) REFERENCES menu(id) ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

INSERT INTO reward_settings(id,points_required,menu_hadiah_id,status_aktif)
VALUES(1,10,NULL,0);

-- 4. Ledger poin mencegah poin dari satu transaksi tercatat dua kali.
CREATE TABLE reward_point_log (
  id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  pelanggan_id BIGINT UNSIGNED NOT NULL,
  transaksi_id BIGINT UNSIGNED NOT NULL,
  poin INT UNSIGNED NOT NULL,
  created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
  UNIQUE KEY uq_reward_point_transaction (transaksi_id),
  INDEX idx_reward_point_customer (pelanggan_id,created_at),
  CONSTRAINT fk_reward_point_customer FOREIGN KEY (pelanggan_id) REFERENCES pelanggan(id) ON DELETE RESTRICT,
  CONSTRAINT fk_reward_point_transaction FOREIGN KEY (transaksi_id) REFERENCES transaksi_penjualan(id) ON DELETE RESTRICT
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- 5. Tiket bonus. Status DIPESAN adalah reservasi saat checkout; DIPAKAI setelah pesanan selesai.
CREATE TABLE reward_tickets (
  id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  pelanggan_id BIGINT UNSIGNED NOT NULL,
  menu_hadiah_id BIGINT UNSIGNED NOT NULL,
  sumber_transaksi_id BIGINT UNSIGNED NOT NULL,
  status ENUM('TERSEDIA','DIPESAN','DIPAKAI') NOT NULL DEFAULT 'TERSEDIA',
  reserved_transaksi_id BIGINT UNSIGNED NULL,
  used_transaksi_id BIGINT UNSIGNED NULL,
  created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
  used_at DATETIME NULL,
  INDEX idx_reward_ticket_customer (pelanggan_id,status,id),
  INDEX idx_reward_ticket_reserved (reserved_transaksi_id,status),
  CONSTRAINT fk_reward_ticket_customer FOREIGN KEY (pelanggan_id) REFERENCES pelanggan(id) ON DELETE RESTRICT,
  CONSTRAINT fk_reward_ticket_menu FOREIGN KEY (menu_hadiah_id) REFERENCES menu(id) ON DELETE RESTRICT,
  CONSTRAINT fk_reward_ticket_source FOREIGN KEY (sumber_transaksi_id) REFERENCES transaksi_penjualan(id) ON DELETE RESTRICT,
  CONSTRAINT fk_reward_ticket_reserved FOREIGN KEY (reserved_transaksi_id) REFERENCES transaksi_penjualan(id) ON DELETE SET NULL,
  CONSTRAINT fk_reward_ticket_used FOREIGN KEY (used_transaksi_id) REFERENCES transaksi_penjualan(id) ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

ALTER TABLE transaksi_penjualan
  ADD UNIQUE KEY uq_transaction_reward_ticket (reward_ticket_id),
  ADD CONSTRAINT fk_transaction_reward_ticket FOREIGN KEY (reward_ticket_id) REFERENCES reward_tickets(id) ON DELETE SET NULL;

-- 6. Artikel blog/berita yang dikelola admin dan ditampilkan di halaman publik.
CREATE TABLE blog_posts (
  id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  judul VARCHAR(180) NOT NULL,
  slug VARCHAR(180) NOT NULL,
  isi TEXT NOT NULL,
  tanggal_publikasi DATE NOT NULL,
  gambar VARCHAR(255) NULL,
  created_by BIGINT UNSIGNED NULL,
  created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
  updated_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  UNIQUE KEY uq_blog_slug (slug),
  INDEX idx_blog_publish (tanggal_publikasi,id),
  CONSTRAINT fk_blog_admin FOREIGN KEY (created_by) REFERENCES users(id) ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- 7. Voucher hanya dapat digunakan satu kali per pelanggan.
UPDATE voucher SET kuota_per_pelanggan=1;

-- 8. Penjualan lama tetap tercatat pada jurnal untuk laporan keuangan.
INSERT INTO jurnal_penjualan(transaksi_id,tanggal,jumlah)
SELECT id,DATE(tanggal),total_bayar
FROM transaksi_penjualan
WHERE status_pembayaran='TERVERIFIKASI' AND status_pesanan='SELESAI'
ON DUPLICATE KEY UPDATE transaksi_id=VALUES(transaksi_id);
