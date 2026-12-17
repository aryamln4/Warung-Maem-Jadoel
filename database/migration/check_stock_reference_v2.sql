-- Read only; run after the v2 migration.
SHOW COLUMNS FROM bahan_baku LIKE 'stok_minimum';
SHOW COLUMNS FROM stok_produk LIKE 'stok_acuan';
SHOW COLUMNS FROM transaksi_penjualan LIKE 'stock_reference_only';
-- Only unresolved balances need investigation. Do NOT automatically recreate lots.
SELECT b.id,b.nama_bahan,b.stok,COALESCE(l.total,0) AS total_lot
FROM bahan_baku b LEFT JOIN (SELECT bahan_baku_id,SUM(sisa) total FROM lot_bahan GROUP BY bahan_baku_id) l ON l.bahan_baku_id=b.id
WHERE ABS(b.stok-COALESCE(l.total,0))>0.0005;
-- Active products with no recipe are blocked until ingredients/takaran are set.
SELECT m.id,m.nama_produk FROM menu m WHERE m.status_aktif=1 AND NOT EXISTS(SELECT 1 FROM resep_produk r WHERE r.menu_id=m.id);
-- Existing order counts stay in mode 0; newly created v2 orders use mode 1.
SELECT stock_reference_only,COUNT(*) AS transaksi FROM transaksi_penjualan GROUP BY stock_reference_only;
