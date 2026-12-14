-- Pemeriksaan baca-saja. Pilih database yang dipakai .env.local.
-- Tidak ada INSERT, UPDATE, DELETE, ALTER, maupun DROP.
-- Jalankan setelah migrasi tahap 1 dan 2.
SELECT b.id,b.kode_produk,b.nama_bahan,b.satuan,b.stok AS saldo_master,
       COALESCE(l.saldo_lot,0) AS saldo_lot,
       b.stok-COALESCE(l.saldo_lot,0) AS selisih
FROM bahan_baku b
LEFT JOIN (SELECT bahan_baku_id,SUM(sisa) AS saldo_lot FROM lot_bahan GROUP BY bahan_baku_id) l
ON l.bahan_baku_id=b.id
WHERE ABS(b.stok-COALESCE(l.saldo_lot,0))>0.0005;
-- Hasil kosong berarti tidak ada selisih pada pemeriksaan ini.
SELECT id,kode_produk,nama_bahan,satuan,stok FROM bahan_baku
WHERE satuan NOT IN ('gram','kg','ml','liter','butir','pcs') OR stok<0;
SELECT id,bahan_baku_id,pembelian_id,jumlah_awal,sisa FROM lot_bahan WHERE sisa<0 OR sisa>jumlah_awal;
SELECT p.id,p.bahan_baku_id,p.total,p.keuangan_id,k.jumlah AS pengeluaran
FROM pembelian_bahan p LEFT JOIN keuangan k ON k.id=p.keuangan_id
WHERE p.status='AKTIF' AND (k.id IS NULL OR k.jenis<>'PENGELUARAN' OR ABS(k.jumlah-p.total)>0.005);
SELECT m.id,m.nama_produk FROM menu m LEFT JOIN stok_produk s ON s.menu_id=m.id WHERE s.id IS NULL;
SELECT id,menu_id,jumlah_stok,stok_minimum FROM stok_produk WHERE jumlah_stok<0 OR stok_minimum<0;
SELECT id,menu_id,bahan_baku_id,jumlah FROM resep_produk WHERE jumlah<=0;
SELECT id,kode,tipe,nilai,tanggal_mulai,tanggal_selesai FROM voucher
WHERE (tipe='PERSEN' AND (nilai<=0 OR nilai>100)) OR (tipe='NOMINAL' AND nilai<=0)
OR nilai<0 OR (tanggal_mulai IS NOT NULL AND tanggal_selesai IS NOT NULL AND tanggal_selesai<tanggal_mulai);
