-- Backup database dahulu. Jalankan pada database lama, bukan instalasi baru.
-- Perlu hak ALTER. Urutan mempertahankan nilai ENUM lama sebelum konversi.
ALTER TABLE bahan_baku MODIFY satuan ENUM('gram','kilo','pcs','kg','ml','liter','butir') NOT NULL, MODIFY tanggal_kadaluarsa DATE NULL;
UPDATE bahan_baku SET satuan='kg' WHERE satuan='kilo';
ALTER TABLE bahan_baku MODIFY satuan ENUM('gram','kg','ml','liter','butir','pcs') NOT NULL;
