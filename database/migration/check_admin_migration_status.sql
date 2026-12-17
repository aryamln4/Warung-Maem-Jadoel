-- BACA SAJA. Pilih database aktif terlebih dahulu di phpMyAdmin.
SELECT DATABASE() AS database_aktif;
SELECT expected.nama_tabel,
       CASE WHEN t.TABLE_NAME IS NULL THEN 'BELUM ADA' ELSE 'ADA' END AS status_tabel
FROM (
    SELECT 'reservasi_stok' AS nama_tabel UNION ALL
    SELECT 'jurnal_penjualan' UNION ALL
    SELECT 'lot_bahan' UNION ALL
    SELECT 'pengembalian_pesanan'
) expected
LEFT JOIN information_schema.TABLES t
ON t.TABLE_SCHEMA=DATABASE() AND t.TABLE_NAME=expected.nama_tabel;
-- Tahap 1: satuan semestinya ENUM gram, kg, ml, liter, butir, pcs; kedaluwarsa NULL.
-- Tahap 2 / skema dasar: periksa keberadaan dan definisi kolom terkait.
SELECT TABLE_NAME,COLUMN_NAME,COLUMN_TYPE,IS_NULLABLE
FROM information_schema.COLUMNS
WHERE TABLE_SCHEMA=DATABASE()
AND ((TABLE_NAME='bahan_baku' AND COLUMN_NAME IN ('kode_produk','satuan','stok','harga','tanggal_kadaluarsa'))
 OR (TABLE_NAME='menu' AND COLUMN_NAME IN ('satuan','harga'))
 OR (TABLE_NAME='lot_bahan' AND COLUMN_NAME IN ('bahan_baku_id','pembelian_id','sisa','kedaluwarsa'))
 OR (TABLE_NAME='pembelian_bahan' AND COLUMN_NAME IN ('jumlah','harga_satuan','total','keuangan_id')))
ORDER BY TABLE_NAME,ORDINAL_POSITION;
-- Status tabel dan kolom saja tidak membuktikan migrasi data selesai.
-- Jika skema sesuai, lanjutkan check_admin_form_integrity.sql.
