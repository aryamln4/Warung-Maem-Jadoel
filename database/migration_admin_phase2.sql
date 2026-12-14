-- Tahap 2: jalankan setelah skema tahap 1. Tidak menghapus tabel atau data lama.
CREATE TABLE IF NOT EXISTS reservasi_stok (
 transaksi_id BIGINT UNSIGNED PRIMARY KEY,
 status ENUM('AKTIF','TERPAKAI','DILEPAS') NOT NULL DEFAULT 'AKTIF',
 created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
 FOREIGN KEY(transaksi_id) REFERENCES transaksi_penjualan(id) ON DELETE RESTRICT
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;
CREATE TABLE IF NOT EXISTS jurnal_penjualan (
 transaksi_id BIGINT UNSIGNED PRIMARY KEY,
 tanggal DATE NOT NULL,
 jumlah DECIMAL(12,2) NOT NULL,
 created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
 INDEX(tanggal), FOREIGN KEY(transaksi_id) REFERENCES transaksi_penjualan(id) ON DELETE RESTRICT
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;
CREATE TABLE IF NOT EXISTS lot_bahan (
 id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
 bahan_baku_id BIGINT UNSIGNED NOT NULL,
 pembelian_id BIGINT UNSIGNED NULL UNIQUE,
 sumber ENUM('SALDO_AWAL','PEMBELIAN','KOREKSI') NOT NULL,
 jumlah_awal DECIMAL(12,3) NOT NULL,
 sisa DECIMAL(12,3) NOT NULL,
 kedaluwarsa DATE NULL,
 created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
 INDEX(bahan_baku_id,kedaluwarsa,id),
 FOREIGN KEY(bahan_baku_id) REFERENCES bahan_baku(id) ON DELETE RESTRICT,
 FOREIGN KEY(pembelian_id) REFERENCES pembelian_bahan(id) ON DELETE RESTRICT
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;
CREATE TABLE IF NOT EXISTS pengembalian_pesanan (
 id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
 transaksi_id BIGINT UNSIGNED NOT NULL UNIQUE,
 jenis ENUM('REFUND','PENUKARAN') NOT NULL,
 alasan VARCHAR(500) NOT NULL,
 status ENUM('DIAJUKAN','DISETUJUI','DITOLAK','SELESAI') NOT NULL DEFAULT 'DIAJUKAN',
 catatan_admin VARCHAR(500) NULL,
 jumlah_refund DECIMAL(12,2) NOT NULL DEFAULT 0,
 referensi_refund VARCHAR(150) NULL,
 selesai_at DATETIME NULL,
 created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
 FOREIGN KEY(transaksi_id) REFERENCES transaksi_penjualan(id) ON DELETE RESTRICT
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;
-- Saldo lama dipertahankan sebagai satu lot pembukaan; riwayat lot asli tidak diketahui.
INSERT INTO lot_bahan(bahan_baku_id,sumber,jumlah_awal,sisa,kedaluwarsa)
SELECT b.id,'SALDO_AWAL',b.stok,b.stok,b.tanggal_kadaluarsa FROM bahan_baku b
WHERE b.stok>0 AND NOT EXISTS(SELECT 1 FROM lot_bahan l WHERE l.bahan_baku_id=b.id);
-- Pencatatan pendapatan historis, aman diulang (tidak menimpa entri yang sudah tercatat).
INSERT INTO jurnal_penjualan(transaksi_id,tanggal,jumlah)
SELECT id,DATE(tanggal),total_bayar FROM transaksi_penjualan WHERE status_pembayaran='TERVERIFIKASI' AND status_pesanan='SELESAI'
ON DUPLICATE KEY UPDATE transaksi_id=VALUES(transaksi_id);
