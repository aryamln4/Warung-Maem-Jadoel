-- READ ONLY. Jalankan untuk melihat saldo lot dan bahan yang menghambat penjualan.
-- Sesuaikan tanggal bisnis WIB otomatis.
SET @hari = DATE(UTC_TIMESTAMP() + INTERVAL 7 HOUR);
SELECT b.id,b.nama_bahan,b.satuan,b.stok AS saldo_master,
       COALESCE(SUM(l.sisa),0) AS saldo_lot,
       COALESCE(SUM(CASE WHEN l.kedaluwarsa IS NULL OR l.kedaluwarsa>=@hari THEN l.sisa ELSE 0 END),0) AS layak,
       COALESCE(SUM(CASE WHEN l.kedaluwarsa<@hari THEN l.sisa ELSE 0 END),0) AS exp,
       b.stok_minimum
FROM bahan_baku b LEFT JOIN lot_bahan l ON l.bahan_baku_id=b.id
WHERE b.archived_at IS NULL
GROUP BY b.id,b.nama_bahan,b.satuan,b.stok,b.stok_minimum
ORDER BY ABS(b.stok-COALESCE(SUM(l.sisa),0)) DESC,b.nama_bahan;

-- Per bahan per menu: estimasi jumlah porsi sesuai konversi resep.
SELECT m.nama_produk,b.nama_bahan,b.satuan AS satuan_stok,r.jumlah AS takaran_resep,r.satuan_resep,
       COALESCE(sp.jumlah_stok,0) AS stok_produk,COALESCE(l.layak,0) AS stok_layak,
       CASE WHEN (r.satuan_resep=b.satuan OR (r.satuan_resep IN ('gram','kg') AND b.satuan IN ('gram','kg')) OR (r.satuan_resep IN ('ml','liter') AND b.satuan IN ('ml','liter'))) AND b.archived_at IS NULL
       THEN FLOOR(COALESCE(l.layak,0)/NULLIF(ROUND(r.jumlah*(CASE WHEN r.satuan_resep IN('kg','liter') THEN 1000 ELSE 1 END)/(CASE WHEN b.satuan IN('kg','liter') THEN 1000 ELSE 1 END),3),0)) ELSE 0 END AS porsi_bahan
FROM menu m JOIN resep_produk r ON r.menu_id=m.id JOIN bahan_baku b ON b.id=r.bahan_baku_id
LEFT JOIN stok_produk sp ON sp.menu_id=m.id
LEFT JOIN (SELECT bahan_baku_id,SUM(CASE WHEN kedaluwarsa IS NULL OR kedaluwarsa>=@hari THEN sisa ELSE 0 END) layak FROM lot_bahan GROUP BY bahan_baku_id) l ON l.bahan_baku_id=b.id
WHERE m.status_aktif=1 ORDER BY m.nama_produk,porsi_bahan,b.nama_bahan;
SELECT m.id,m.nama_produk FROM menu m WHERE m.status_aktif=1 AND NOT EXISTS(SELECT 1 FROM resep_produk r WHERE r.menu_id=m.id);
