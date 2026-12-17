-- MIGRASI ALUR DELIVERY DUA TAHAP + STATUS PESANAN DITERIMA
-- Jalankan SATU KALI setelah backup database.
-- Kolom pengiriman.jarak_km dan pengiriman.ongkir_status sudah tersedia pada skema project.
-- Migration ini menambahkan status DITERIMA sebelum DIPROSES.

ALTER TABLE transaksi_penjualan
  MODIFY status_pesanan ENUM(
    'MENUNGGU_PEMBAYARAN',
    'MENUNGGU_KONFIRMASI',
    'DITERIMA',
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
  ) NOT NULL DEFAULT 'MENUNGGU_PEMBAYARAN';
