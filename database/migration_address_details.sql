-- Tambahkan detail alamat pelanggan untuk form alamat ringkas.
-- Jalankan SATU KALI setelah backup database project utama.
-- Kolom lama `alamat` tetap menyimpan link Google Maps agar checkout lama tetap kompatibel.

ALTER TABLE alamat_pelanggan
  ADD COLUMN jalan VARCHAR(180) NULL AFTER alamat,
  ADD COLUMN rt VARCHAR(3) NULL AFTER jalan,
  ADD COLUMN rw VARCHAR(3) NULL AFTER rt,
  ADD COLUMN kelurahan VARCHAR(100) NULL AFTER rw,
  ADD COLUMN kecamatan VARCHAR(100) NULL AFTER kelurahan,
  ADD COLUMN kota VARCHAR(100) NULL AFTER kecamatan,
  ADD COLUMN provinsi VARCHAR(100) NULL AFTER kota,
  ADD COLUMN kode_pos CHAR(5) NULL AFTER provinsi;
