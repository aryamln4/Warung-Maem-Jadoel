-- phpMyAdmin SQL Dump
-- version 5.2.3
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Waktu pembuatan: 14 Des 2026 pada 16.22
-- Versi server: 10.4.32-MariaDB
-- Versi PHP: 8.3.36

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Basis data: `maem_jadoel`
--

-- --------------------------------------------------------

--
-- Struktur dari tabel `alamat_pelanggan`
--

CREATE TABLE `alamat_pelanggan` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `pelanggan_id` bigint(20) UNSIGNED NOT NULL,
  `label` varchar(50) NOT NULL DEFAULT 'Rumah',
  `nama_penerima` varchar(120) NOT NULL,
  `no_hp` varchar(30) NOT NULL,
  `alamat` varchar(255) NOT NULL,
  `jalan` varchar(180) DEFAULT NULL,
  `rt` varchar(3) DEFAULT NULL,
  `rw` varchar(3) DEFAULT NULL,
  `kelurahan` varchar(100) DEFAULT NULL,
  `kecamatan` varchar(100) DEFAULT NULL,
  `kota` varchar(100) DEFAULT NULL,
  `provinsi` varchar(100) DEFAULT NULL,
  `kode_pos` char(5) DEFAULT NULL,
  `patokan` varchar(255) DEFAULT NULL,
  `latitude` decimal(10,7) DEFAULT NULL,
  `longitude` decimal(10,7) DEFAULT NULL,
  `is_utama` tinyint(1) NOT NULL DEFAULT 0,
  `status_aktif` tinyint(1) NOT NULL DEFAULT 1,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data untuk tabel `alamat_pelanggan`
--

INSERT INTO `alamat_pelanggan` (`id`, `pelanggan_id`, `label`, `nama_penerima`, `no_hp`, `alamat`, `jalan`, `rt`, `rw`, `kelurahan`, `kecamatan`, `kota`, `provinsi`, `kode_pos`, `patokan`, `latitude`, `longitude`, `is_utama`, `status_aktif`, `created_at`, `updated_at`) VALUES
(1, 1, 'Rumah', 'Rehandra', '081275070345', 'https://maps.app.goo.gl/CVyUxG7HdrUi2xnF6?g_st=aw', 'Jl. Keramat, No.12', '002', '003', 'Cimato', 'Cijakung', 'Bekasi', 'Jawa Barat', '16214', NULL, NULL, NULL, 1, 1, '2026-12-13 12:48:54', '2026-12-14 03:37:13');

-- --------------------------------------------------------

--
-- Struktur dari tabel `bahan_baku`
--

CREATE TABLE `bahan_baku` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `kode_produk` varchar(40) NOT NULL,
  `nama_bahan` varchar(150) NOT NULL,
  `tanggal_kadaluarsa` date DEFAULT NULL,
  `stok` decimal(12,3) NOT NULL DEFAULT 0.000,
  `satuan` enum('gram','kg','ml','liter','butir','pcs') NOT NULL,
  `archived_at` datetime DEFAULT NULL,
  `harga` decimal(14,2) NOT NULL DEFAULT 0.00,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data untuk tabel `bahan_baku`
--

INSERT INTO `bahan_baku` (`id`, `kode_produk`, `nama_bahan`, `tanggal_kadaluarsa`, `stok`, `satuan`, `archived_at`, `harga`, `created_at`, `updated_at`) VALUES
(1, 'BB-D711ED23DEF1E041F13F4681', 'Telur', '2026-12-31', 20.000, 'butir', NULL, 3750.00, '2026-12-13 10:33:12', '2026-12-13 10:33:12'),
(2, 'BB-1BFEBCAE7D4DF929D035FA47', 'Mie', '2026-12-31', 13.000, 'pcs', NULL, 3750.00, '2026-12-14 04:30:33', '2026-12-14 11:53:53'),
(3, 'BB-96D1C56296C7371920333995', 'Kecap Asin', '2027-03-31', 465.000, 'ml', NULL, 50.00, '2026-12-14 04:32:07', '2026-12-14 11:53:53');

-- --------------------------------------------------------

--
-- Struktur dari tabel `blog_posts`
--

CREATE TABLE `blog_posts` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `judul` varchar(180) NOT NULL,
  `slug` varchar(180) NOT NULL,
  `isi` text NOT NULL,
  `tanggal_publikasi` date NOT NULL,
  `gambar` varchar(255) DEFAULT NULL,
  `created_by` bigint(20) UNSIGNED DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data untuk tabel `blog_posts`
--

INSERT INTO `blog_posts` (`id`, `judul`, `slug`, `isi`, `tanggal_publikasi`, `gambar`, `created_by`, `created_at`, `updated_at`) VALUES
(1, 'Mengenal Seblak dan Beragam Variasi Isiannya', 'mengenal-seblak-dan-beragam-variasi-isiannya-78d340', 'Warung Maem Jadoel menyediakan beberapa pilihan seblak dengan bahan dasar seperti telur, sawi, kerupuk, batagor kering, lidah kering, dan kwetiau. Variasinya terdiri dari Seblak Original, Baso, Sosis, Basis, Otak-otak, Mie, dan Kombinasi. Setiap varian memiliki tambahan isian yang berbeda, sehingga pelanggan dapat mengenal pilihan menu seblak yang tersedia sebelum memesan.\r\n\r\nSeblak merupakan salah satu menu yang memiliki perpaduan rasa gurih dan pedas. Di Warung Maem Jadoel, seblak disajikan dengan kuah berbumbu yang menggunakan bawang putih, kencur, cabai merah, serta bumbu pelengkap lainnya.\r\n\r\nKeunikan seblak terletak pada pilihan isiannya yang beragam. Beberapa bahan yang digunakan antara lain kerupuk, telur, sawi, kwetiau, bakso, sosis, batagor kering, lidah kering, hingga otak-otak. Perpaduan bahan tersebut membuat setiap sajian memiliki tekstur dan rasa yang berbeda.\r\n\r\nWarung Maem Jadoel juga menyediakan beberapa variasi seblak, seperti seblak original, seblak baso, seblak sosis, seblak otak-otak, seblak basis dan seblak kombinasi. Dengan pilihan tersebut, pelanggan dapat memilih menu sesuai selera.\r\n\r\nBagi pencinta makanan berkuah dengan rasa gurih dan pedas, seblak bisa menjadi salah satu menu yang patut dicoba di Warung Maem Jadoel.', '2026-12-14', 'assets/uploads/blog/blog-3193986c9ca141ef367810bb.jpg', 1, '2026-12-14 15:14:06', '2026-12-14 15:14:06'),
(2, 'Japlak, Camila dengan Perbaduan Rasa Manis dan Asem', 'japlak-camila-dengan-perbaduan-rasa-manis-dan-asem-2', 'Japlak Warung Maem Jadoel menggunakan kuah berbahan air, gula merah, dan asam jawa, dengan isian batagor kering, lidah kering, serta kwetiau. Tersedia beberapa variasi, yaitu Japlak Original, Bakso, Sosis, Basis, dan Otak-otak. Perbedaan tiap variasi terletak pada tambahan isiannya.\r\n\r\nJaplak menjadi salah satu menu yang memiliki ciri khas tersendiri di Warung Maem Jadoel. Berbeda dari seblak yang menggunakan kuah berbumbu pedas, japlak memiliki perpaduan rasa manis dan asam dari kuah yang dibuat menggunakan gula merah dan asam jawa.\r\n\r\nMenu ini menggunakan beberapa bahan utama, seperti batagor kering, lidah kering, dan kwetiau. Perpaduan bahan tersebut disajikan bersama kuah sehingga menghasilkan kombinasi tekstur yang menarik.\r\n\r\nUntuk memberikan pilihan kepada pelanggan, japlak tersedia dalam beberapa variasi, yaitu japlak original, japlak bakso, japlak sosis, japlak basis dengan tambahan bakso dan sosis, serta japlak otak-otak.\r\n\r\nSetiap variasi memiliki tambahan isian yang berbeda, sehingga pelanggan dapat memilih sesuai dengan keinginan. Japlak bisa menjadi pilihan bagi pelanggan yang ingin mencoba olahan makanan dengan perpaduan rasa manis dan asam yang berbeda dari menu lainnya.', '2026-12-14', 'assets/uploads/blog/blog-409e81b34086c0689e8432ce.jpg', 1, '2026-12-14 15:16:40', '2026-12-14 15:17:26');

-- --------------------------------------------------------

--
-- Struktur dari tabel `bonus_produk`
--

CREATE TABLE `bonus_produk` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `menu_id` bigint(20) UNSIGNED NOT NULL,
  `jenis_reward` enum('per_transaksi','kumulatif') NOT NULL,
  `status_aktif` tinyint(1) NOT NULL DEFAULT 0,
  `tanggal_mulai` date DEFAULT NULL,
  `tanggal_selesai` date DEFAULT NULL,
  `keterangan` varchar(255) DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Struktur dari tabel `chat_pesan`
--

CREATE TABLE `chat_pesan` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `thread_id` bigint(20) UNSIGNED NOT NULL,
  `pengirim` enum('PELANGGAN','ADMIN') NOT NULL,
  `isi` text NOT NULL,
  `dibaca_pelanggan_at` datetime DEFAULT NULL,
  `dibaca_admin_at` datetime DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data untuk tabel `chat_pesan`
--

INSERT INTO `chat_pesan` (`id`, `thread_id`, `pengirim`, `isi`, `dibaca_pelanggan_at`, `dibaca_admin_at`, `created_at`) VALUES
(1, 2, 'ADMIN', 'Pesanan MJ-20261214-001 sedang diproses oleh Warung Maem Jadoel.', '2026-12-14 06:25:50', '2026-12-14 06:25:21', '2026-12-13 23:25:21'),
(2, 2, 'ADMIN', 'Pesanan MJ-20261214-001 pesanan sudah siap diambil di Warung Maem Jadoel.', '2026-12-14 08:56:53', '2026-12-14 08:55:39', '2026-12-14 01:55:39'),
(3, 2, 'ADMIN', 'Pesanan MJ-20261214-001 sudah selesai. Terima kasih sudah memesan di Warung Maem Jadoel.', '2026-12-14 08:56:53', '2026-12-14 08:55:42', '2026-12-14 01:55:42'),
(4, 1, 'ADMIN', 'Pesanan MJ-20261213-001 telah dibatalkan. Silakan lihat informasi refund jika pembayaran QRIS sudah terverifikasi.', '2026-12-14 08:56:55', '2026-12-14 08:55:53', '2026-12-14 01:55:53'),
(5, 9, 'ADMIN', 'Pesanan MJ-20261214-004 telah dibatalkan. Silakan lihat informasi refund jika pembayaran QRIS sudah terverifikasi.', '2026-12-14 11:17:19', '2026-12-14 11:17:11', '2026-12-14 04:17:11'),
(6, 7, 'ADMIN', 'Pesanan MJ-20261214-002 telah dibatalkan. Silakan lihat informasi refund jika pembayaran QRIS sudah terverifikasi.', '2026-12-14 14:36:09', '2026-12-14 11:18:03', '2026-12-14 04:18:03'),
(7, 8, 'ADMIN', 'Pesanan MJ-20261214-003 telah dibatalkan. Silakan lihat informasi refund jika pembayaran QRIS sudah terverifikasi.', '2026-12-14 14:36:07', '2026-12-14 13:15:50', '2026-12-14 06:15:50'),
(8, 13, 'ADMIN', 'Pesanan MJ-20261214-005 telah dibatalkan. Silakan lihat informasi refund jika pembayaran QRIS sudah terverifikasi.', '2026-12-14 15:01:49', '2026-12-14 14:36:34', '2026-12-14 07:36:34'),
(9, 15, 'ADMIN', 'Pesanan MJ-20261214-006 telah dibatalkan. Silakan lihat informasi refund jika pembayaran QRIS sudah terverifikasi.', '2026-12-14 15:01:46', '2026-12-14 15:01:40', '2026-12-14 08:01:40'),
(10, 17, 'ADMIN', 'Pesanan MJ-20261214-007 telah dibatalkan. Silakan lihat informasi refund jika pembayaran QRIS sudah terverifikasi.', '2026-12-14 15:04:49', '2026-12-14 15:02:32', '2026-12-14 08:02:32'),
(11, 19, 'ADMIN', 'Pesanan MJ-20261214-008 pembayaran telah dikonfirmasi. Pesanan diterima dan menunggu untuk mulai diproses.', '2026-12-14 15:44:36', '2026-12-14 15:42:57', '2026-12-14 08:42:57'),
(12, 19, 'ADMIN', 'Pesanan MJ-20261214-008 pesanan mulai diproses oleh warung.', '2026-12-14 15:44:36', '2026-12-14 15:43:02', '2026-12-14 08:43:02'),
(13, 19, 'ADMIN', 'Pesanan MJ-20261214-008 pesanan sudah siap diantar.', '2026-12-14 15:44:36', '2026-12-14 15:44:03', '2026-12-14 08:44:03'),
(14, 19, 'ADMIN', 'Pesanan MJ-20261214-008 pesanan sudah dikirim.', '2026-12-14 15:44:36', '2026-12-14 15:44:10', '2026-12-14 08:44:10'),
(15, 19, 'ADMIN', 'Pesanan MJ-20261214-008 sudah selesai. Terima kasih sudah memesan di Warung Maem Jadoel.', '2026-12-14 19:10:44', '2026-12-14 16:56:42', '2026-12-14 09:56:42'),
(16, 25, 'ADMIN', 'Pesanan MJ-20261214-009 pembayaran telah dikonfirmasi. Pesanan diterima dan menunggu untuk mulai diproses.', NULL, '2026-12-14 19:11:23', '2026-12-14 12:11:23'),
(17, 25, 'ADMIN', 'Pesanan MJ-20261214-009 pesanan mulai diproses oleh warung.', NULL, '2026-12-14 19:11:28', '2026-12-14 12:11:28'),
(18, 25, 'ADMIN', 'Pesanan MJ-20261214-009 pesanan sudah siap disajikan.', NULL, '2026-12-14 19:11:35', '2026-12-14 12:11:35'),
(19, 25, 'ADMIN', 'Pesanan MJ-20261214-009 pesanan sudah disajikan ke meja.', NULL, '2026-12-14 19:11:40', '2026-12-14 12:11:40'),
(20, 25, 'ADMIN', 'Pesanan MJ-20261214-009 sudah selesai. Terima kasih sudah memesan di Warung Maem Jadoel.', NULL, '2026-12-14 19:11:46', '2026-12-14 12:11:46');

-- --------------------------------------------------------

--
-- Struktur dari tabel `chat_thread`
--

CREATE TABLE `chat_thread` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `transaksi_id` bigint(20) UNSIGNED NOT NULL,
  `pelanggan_id` bigint(20) UNSIGNED NOT NULL,
  `status` enum('AKTIF','DITUTUP') NOT NULL DEFAULT 'AKTIF',
  `last_message_at` datetime DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data untuk tabel `chat_thread`
--

INSERT INTO `chat_thread` (`id`, `transaksi_id`, `pelanggan_id`, `status`, `last_message_at`, `created_at`, `updated_at`) VALUES
(1, 1, 1, 'AKTIF', '2026-12-14 08:55:53', '2026-12-13 12:52:43', '2026-12-14 01:55:53'),
(2, 2, 1, 'AKTIF', '2026-12-14 08:55:42', '2026-12-13 23:24:36', '2026-12-14 01:55:42'),
(7, 3, 1, 'AKTIF', '2026-12-14 11:18:03', '2026-12-14 03:38:22', '2026-12-14 04:18:03'),
(8, 4, 1, 'AKTIF', '2026-12-14 13:15:50', '2026-12-14 03:41:45', '2026-12-14 06:15:50'),
(9, 5, 1, 'AKTIF', '2026-12-14 11:17:11', '2026-12-14 04:17:04', '2026-12-14 04:17:11'),
(13, 6, 1, 'AKTIF', '2026-12-14 14:36:34', '2026-12-14 07:36:29', '2026-12-14 07:36:34'),
(15, 7, 1, 'AKTIF', '2026-12-14 15:01:40', '2026-12-14 07:37:15', '2026-12-14 08:01:40'),
(17, 8, 1, 'AKTIF', '2026-12-14 15:02:32', '2026-12-14 08:02:10', '2026-12-14 08:02:32'),
(19, 9, 1, 'AKTIF', '2026-12-14 16:56:42', '2026-12-14 08:40:17', '2026-12-14 09:56:42'),
(25, 10, 1, 'AKTIF', '2026-12-14 19:11:46', '2026-12-14 11:53:53', '2026-12-14 12:11:46');

-- --------------------------------------------------------

--
-- Struktur dari tabel `detail_transaksi`
--

CREATE TABLE `detail_transaksi` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `transaksi_id` bigint(20) UNSIGNED NOT NULL,
  `menu_id` bigint(20) UNSIGNED NOT NULL,
  `qty` int(10) UNSIGNED NOT NULL,
  `harga_satuan` decimal(12,2) NOT NULL,
  `subtotal` decimal(12,2) NOT NULL,
  `topping_id` bigint(20) UNSIGNED DEFAULT NULL,
  `level_pedas` tinyint(3) UNSIGNED DEFAULT NULL,
  `is_gratis` tinyint(1) NOT NULL DEFAULT 0
) ;

--
-- Dumping data untuk tabel `detail_transaksi`
--

INSERT INTO `detail_transaksi` (`id`, `transaksi_id`, `menu_id`, `qty`, `harga_satuan`, `subtotal`, `topping_id`, `level_pedas`, `is_gratis`) VALUES
(1, 1, 1, 1, 11000.00, 11000.00, NULL, NULL, 0),
(2, 2, 1, 1, 11000.00, 11000.00, NULL, NULL, 0),
(3, 3, 1, 2, 11000.00, 22000.00, NULL, NULL, 0),
(4, 4, 1, 1, 11000.00, 11000.00, NULL, NULL, 0),
(5, 5, 1, 1, 11000.00, 11000.00, NULL, NULL, 0),
(6, 6, 1, 1, 11000.00, 11000.00, NULL, NULL, 0),
(7, 7, 1, 1, 11000.00, 11000.00, NULL, NULL, 0),
(8, 8, 1, 1, 11000.00, 11000.00, NULL, NULL, 0),
(9, 9, 1, 4, 13000.00, 52000.00, 1, NULL, 0),
(10, 9, 1, 2, 13000.00, 26000.00, 2, NULL, 0),
(11, 10, 1, 1, 11000.00, 11000.00, NULL, NULL, 0);

-- --------------------------------------------------------

--
-- Struktur dari tabel `jurnal_penjualan`
--

CREATE TABLE `jurnal_penjualan` (
  `transaksi_id` bigint(20) UNSIGNED NOT NULL,
  `tanggal` date NOT NULL,
  `jumlah` decimal(12,2) NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data untuk tabel `jurnal_penjualan`
--

INSERT INTO `jurnal_penjualan` (`transaksi_id`, `tanggal`, `jumlah`, `created_at`) VALUES
(2, '2026-12-14', 11000.00, '2026-12-14 01:55:42'),
(9, '2026-12-14', 88000.00, '2026-12-14 08:42:57'),
(10, '2026-12-14', 11000.00, '2026-12-14 12:11:23');

-- --------------------------------------------------------

--
-- Struktur dari tabel `kartu_stok`
--

CREATE TABLE `kartu_stok` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `stok_produk_id` bigint(20) UNSIGNED NOT NULL,
  `jenis` enum('MASUK','KELUAR','PENYESUAIAN') NOT NULL,
  `jumlah` int(11) NOT NULL,
  `tanggal` datetime NOT NULL DEFAULT current_timestamp(),
  `keterangan` varchar(255) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data untuk tabel `kartu_stok`
--

INSERT INTO `kartu_stok` (`id`, `stok_produk_id`, `jenis`, `jumlah`, `tanggal`, `keterangan`) VALUES
(1, 1, 'MASUK', 5, '2026-12-13 17:35:39', 'Stok awal produk'),
(2, 1, 'KELUAR', 1, '2026-12-13 19:52:43', 'Penjualan #1'),
(3, 1, 'KELUAR', 1, '2026-12-14 06:24:36', 'Penjualan #2'),
(4, 1, 'MASUK', 1, '2026-12-14 08:55:53', 'Pengembalian stok pembatalan #1'),
(5, 1, 'KELUAR', 2, '2026-12-14 10:38:22', 'Penjualan #3'),
(6, 1, 'KELUAR', 1, '2026-12-14 10:41:45', 'Penjualan #4'),
(7, 1, 'KELUAR', 1, '2026-12-14 11:17:04', 'Penjualan #5'),
(8, 1, 'MASUK', 1, '2026-12-14 11:17:11', 'Pengembalian stok pembatalan #5'),
(9, 1, 'MASUK', 2, '2026-12-14 11:18:03', 'Pengembalian stok pembatalan #3'),
(10, 1, 'MASUK', 17, '2026-12-14 11:28:57', 'Koreksi stok: '),
(11, 1, 'MASUK', 1, '2026-12-14 13:15:50', 'Pengembalian stok pembatalan #4'),
(12, 1, 'KELUAR', 1, '2026-12-14 14:36:29', 'Penjualan #6'),
(13, 1, 'MASUK', 1, '2026-12-14 14:36:34', 'Pengembalian stok pembatalan #6'),
(14, 1, 'KELUAR', 1, '2026-12-14 14:37:15', 'Penjualan #7'),
(15, 1, 'MASUK', 1, '2026-12-14 15:01:40', 'Pengembalian stok pembatalan #7'),
(16, 1, 'KELUAR', 1, '2026-12-14 15:02:10', 'Penjualan #8'),
(17, 1, 'MASUK', 1, '2026-12-14 15:02:32', 'Pengembalian stok pembatalan #8'),
(18, 1, 'KELUAR', 6, '2026-12-14 15:40:17', 'Penjualan #9'),
(19, 1, 'KELUAR', 1, '2026-12-14 18:53:53', 'Penjualan #10');

-- --------------------------------------------------------

--
-- Struktur dari tabel `kartu_stok_bahan`
--

CREATE TABLE `kartu_stok_bahan` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `bahan_baku_id` bigint(20) UNSIGNED NOT NULL,
  `jenis` enum('MASUK','KELUAR','PENYESUAIAN') NOT NULL,
  `jumlah` decimal(12,3) NOT NULL,
  `keterangan` varchar(255) DEFAULT NULL,
  `tanggal` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data untuk tabel `kartu_stok_bahan`
--

INSERT INTO `kartu_stok_bahan` (`id`, `bahan_baku_id`, `jenis`, `jumlah`, `keterangan`, `tanggal`) VALUES
(1, 1, 'MASUK', 20.000, 'Pembelian #1', '2026-12-13 10:33:12'),
(2, 2, 'MASUK', 20.000, 'Pembelian #2', '2026-12-14 04:30:33'),
(3, 3, 'MASUK', 500.000, 'Pembelian #3', '2026-12-14 04:32:07'),
(4, 2, 'KELUAR', 1.000, 'Penjualan pesanan #6 (1 porsi)', '2026-12-14 07:36:29'),
(5, 3, 'KELUAR', 5.000, 'Penjualan pesanan #6 (1 porsi)', '2026-12-14 07:36:29'),
(6, 2, 'MASUK', 1.000, 'Pembatalan pesanan #6 — pemulihan bahan', '2026-12-14 07:36:34'),
(7, 3, 'MASUK', 5.000, 'Pembatalan pesanan #6 — pemulihan bahan', '2026-12-14 07:36:34'),
(8, 2, 'KELUAR', 1.000, 'Penjualan pesanan #7 (1 porsi)', '2026-12-14 07:37:15'),
(9, 3, 'KELUAR', 5.000, 'Penjualan pesanan #7 (1 porsi)', '2026-12-14 07:37:15'),
(10, 2, 'MASUK', 1.000, 'Pembatalan pesanan #7 — pemulihan bahan', '2026-12-14 08:01:40'),
(11, 3, 'MASUK', 5.000, 'Pembatalan pesanan #7 — pemulihan bahan', '2026-12-14 08:01:40'),
(12, 2, 'KELUAR', 1.000, 'Penjualan pesanan #8 (1 porsi)', '2026-12-14 08:02:10'),
(13, 3, 'KELUAR', 5.000, 'Penjualan pesanan #8 (1 porsi)', '2026-12-14 08:02:10'),
(14, 2, 'MASUK', 1.000, 'Pembatalan pesanan #8 — pemulihan bahan', '2026-12-14 08:02:32'),
(15, 3, 'MASUK', 5.000, 'Pembatalan pesanan #8 — pemulihan bahan', '2026-12-14 08:02:32'),
(16, 2, 'KELUAR', 6.000, 'Penjualan pesanan #9 (6 porsi)', '2026-12-14 08:40:17'),
(17, 3, 'KELUAR', 30.000, 'Penjualan pesanan #9 (6 porsi)', '2026-12-14 08:40:17'),
(18, 2, 'KELUAR', 1.000, 'Penjualan pesanan #10 (1 porsi)', '2026-12-14 11:53:53'),
(19, 3, 'KELUAR', 5.000, 'Penjualan pesanan #10 (1 porsi)', '2026-12-14 11:53:53');

-- --------------------------------------------------------

--
-- Struktur dari tabel `kategori_menu`
--

CREATE TABLE `kategori_menu` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `nama` varchar(100) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data untuk tabel `kategori_menu`
--

INSERT INTO `kategori_menu` (`id`, `nama`) VALUES
(1, 'Mie'),
(5, 'Seblak');

-- --------------------------------------------------------

--
-- Struktur dari tabel `keranjang`
--

CREATE TABLE `keranjang` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `pelanggan_id` bigint(20) UNSIGNED NOT NULL,
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data untuk tabel `keranjang`
--

INSERT INTO `keranjang` (`id`, `pelanggan_id`, `updated_at`) VALUES
(1, 1, '2026-12-13 12:48:32');

-- --------------------------------------------------------

--
-- Struktur dari tabel `keranjang_item`
--

CREATE TABLE `keranjang_item` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `keranjang_id` bigint(20) UNSIGNED NOT NULL,
  `menu_id` bigint(20) UNSIGNED NOT NULL,
  `topping_id` bigint(20) UNSIGNED DEFAULT NULL,
  `level_pedas` tinyint(3) UNSIGNED DEFAULT NULL,
  `qty` int(10) UNSIGNED NOT NULL DEFAULT 1,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ;

-- --------------------------------------------------------

--
-- Struktur dari tabel `keuangan`
--

CREATE TABLE `keuangan` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `tanggal` date NOT NULL,
  `jenis` enum('PEMASUKAN','PENGELUARAN') NOT NULL,
  `sumber` enum('MANUAL','OPERASIONAL') NOT NULL DEFAULT 'MANUAL',
  `kategori` varchar(100) NOT NULL,
  `jumlah` decimal(12,2) NOT NULL,
  `keterangan` varchar(255) DEFAULT NULL,
  `bukti` varchar(255) DEFAULT NULL,
  `created_by` varchar(60) DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data untuk tabel `keuangan`
--

INSERT INTO `keuangan` (`id`, `tanggal`, `jenis`, `sumber`, `kategori`, `jumlah`, `keterangan`, `bukti`, `created_by`, `created_at`) VALUES
(1, '2026-12-13', 'PENGELUARAN', 'OPERASIONAL', 'Bahan Baku', 75000.00, 'Pembelian Telur 20 butir — Stok awal bahan baru', 'PEMBELIAN-BAHAN#1', 'admin', '2026-12-13 10:33:12'),
(2, '2026-12-14', 'PENGELUARAN', 'OPERASIONAL', 'Bahan Baku', 75000.00, 'Pembelian Mie 20 pcs — Stok awal bahan baru', 'PEMBELIAN-BAHAN#2', 'admin', '2026-12-14 04:30:33'),
(3, '2026-12-14', 'PENGELUARAN', 'OPERASIONAL', 'Bahan Baku', 25000.00, 'Pembelian Kecap Asin 500 ml — Stok awal bahan baru', 'PEMBELIAN-BAHAN#3', 'admin', '2026-12-14 04:32:07'),
(4, '2026-12-14', 'PENGELUARAN', 'OPERASIONAL', 'Gas', 24000.00, NULL, NULL, 'admin', '2026-12-14 09:58:57'),
(5, '2026-12-14', 'PENGELUARAN', 'OPERASIONAL', 'Listrik', 150000.00, NULL, NULL, 'admin', '2026-12-14 09:59:06');

-- --------------------------------------------------------

--
-- Struktur dari tabel `lot_bahan`
--

CREATE TABLE `lot_bahan` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `bahan_baku_id` bigint(20) UNSIGNED NOT NULL,
  `pembelian_id` bigint(20) UNSIGNED DEFAULT NULL,
  `sumber` enum('SALDO_AWAL','PEMBELIAN','KOREKSI') NOT NULL,
  `jumlah_awal` decimal(12,3) NOT NULL,
  `sisa` decimal(12,3) NOT NULL,
  `kedaluwarsa` date DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data untuk tabel `lot_bahan`
--

INSERT INTO `lot_bahan` (`id`, `bahan_baku_id`, `pembelian_id`, `sumber`, `jumlah_awal`, `sisa`, `kedaluwarsa`, `created_at`) VALUES
(1, 1, 1, 'PEMBELIAN', 20.000, 20.000, '2026-12-31', '2026-12-13 10:33:12'),
(2, 2, 2, 'PEMBELIAN', 20.000, 13.000, '2026-12-31', '2026-12-14 04:30:33'),
(3, 3, 3, 'PEMBELIAN', 500.000, 465.000, '2027-03-31', '2026-12-14 04:32:07');

-- --------------------------------------------------------

--
-- Struktur dari tabel `meja`
--

CREATE TABLE `meja` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `nomor_meja` varchar(30) NOT NULL,
  `status_aktif` tinyint(1) NOT NULL DEFAULT 1,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data untuk tabel `meja`
--

INSERT INTO `meja` (`id`, `nomor_meja`, `status_aktif`, `created_at`) VALUES
(1, '1', 1, '2026-12-13 09:13:05'),
(2, '2', 1, '2026-12-13 09:13:05');

-- --------------------------------------------------------

--
-- Struktur dari tabel `membership`
--

CREATE TABLE `membership` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `pelanggan_id` bigint(20) UNSIGNED NOT NULL,
  `level` varchar(50) NOT NULL DEFAULT 'REGULER',
  `tanggal_gabung` date NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data untuk tabel `membership`
--

INSERT INTO `membership` (`id`, `pelanggan_id`, `level`, `tanggal_gabung`) VALUES
(1, 1, 'REGULER', '2026-12-13'),
(2, 2, 'REGULER', '2026-12-14');

-- --------------------------------------------------------

--
-- Struktur dari tabel `menu`
--

CREATE TABLE `menu` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `kategori_id` bigint(20) UNSIGNED NOT NULL,
  `nama_produk` varchar(150) NOT NULL,
  `deskripsi` text DEFAULT NULL,
  `satuan` varchar(30) DEFAULT NULL,
  `harga` decimal(12,2) NOT NULL,
  `punya_topping` tinyint(1) NOT NULL DEFAULT 0,
  `punya_level_pedas` tinyint(1) NOT NULL DEFAULT 0,
  `foto` varchar(255) DEFAULT NULL,
  `status_aktif` tinyint(1) NOT NULL DEFAULT 1,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data untuk tabel `menu`
--

INSERT INTO `menu` (`id`, `kategori_id`, `nama_produk`, `deskripsi`, `satuan`, `harga`, `punya_topping`, `punya_level_pedas`, `foto`, `status_aktif`, `created_at`, `updated_at`) VALUES
(1, 1, 'Mie Yamin', 'Mie Kenyal enak dan gurih', NULL, 11000.00, 1, 0, 'assets/uploads/menu/menu-ac4da5aa9bca10a4.jpg', 1, '2026-12-13 10:35:39', '2026-12-13 10:35:58');

-- --------------------------------------------------------

--
-- Struktur dari tabel `menu_topping`
--

CREATE TABLE `menu_topping` (
  `menu_id` bigint(20) UNSIGNED NOT NULL,
  `topping_id` bigint(20) UNSIGNED NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data untuk tabel `menu_topping`
--

INSERT INTO `menu_topping` (`menu_id`, `topping_id`) VALUES
(1, 1),
(1, 2);

-- --------------------------------------------------------

--
-- Struktur dari tabel `nomor_pesanan_harian`
--

CREATE TABLE `nomor_pesanan_harian` (
  `tanggal` date NOT NULL,
  `nomor_terakhir` int(10) UNSIGNED NOT NULL DEFAULT 0
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data untuk tabel `nomor_pesanan_harian`
--

INSERT INTO `nomor_pesanan_harian` (`tanggal`, `nomor_terakhir`) VALUES
('2026-12-13', 1),
('2026-12-14', 9);

-- --------------------------------------------------------

--
-- Struktur dari tabel `password_resets`
--

CREATE TABLE `password_resets` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `pelanggan_id` bigint(20) UNSIGNED NOT NULL,
  `token` varchar(255) NOT NULL,
  `expired_at` datetime NOT NULL,
  `used_at` datetime DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data untuk tabel `password_resets`
--

INSERT INTO `password_resets` (`id`, `pelanggan_id`, `token`, `expired_at`, `used_at`, `created_at`) VALUES
(1, 1, 'c4c0bb106040c49bc67e249b8dfffd0b63f8e00f4d7802e2aeb36a9c40fc1a25', '2026-12-14 22:06:07', NULL, '2026-12-14 14:06:07'),
(2, 2, '401dd00300a7e33762a63b7234cbdc9439cb8ea2521965104897479df9534290', '2026-12-14 23:58:44', '2026-12-14 22:58:44', '2026-12-14 15:58:44'),
(3, 2, '7f5259774a564b2e51750e77ed5dd607c63ecaed2e48294fbca7097245141f9a', '2026-12-15 00:01:56', NULL, '2026-12-14 16:01:56');

-- --------------------------------------------------------

--
-- Struktur dari tabel `pelanggan`
--

CREATE TABLE `pelanggan` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `username` varchar(50) NOT NULL,
  `nama` varchar(120) NOT NULL,
  `email` varchar(150) NOT NULL,
  `no_hp` varchar(30) DEFAULT NULL,
  `password` varchar(255) NOT NULL,
  `total_produk_kumulatif` int(10) UNSIGNED NOT NULL DEFAULT 0,
  `poin_reward` int(10) UNSIGNED NOT NULL DEFAULT 0,
  `status` enum('AKTIF','DIBLOKIR') NOT NULL DEFAULT 'AKTIF',
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data untuk tabel `pelanggan`
--

INSERT INTO `pelanggan` (`id`, `username`, `nama`, `email`, `no_hp`, `password`, `total_produk_kumulatif`, `poin_reward`, `status`, `created_at`, `updated_at`) VALUES
(1, 'rehan', 'Rehandra', 'rehan@maemjadoel.com', NULL, '$2y$10$WbrDwJWOVHWn6MtwktpDNeFl8LeKU2H0gdbqHGa8vRnlx8fx90FZq', 1, 8, 'AKTIF', '2026-12-13 12:28:30', '2026-12-14 12:11:46'),
(2, 'alanaa', 'alana', 'aryam6338@gmail.com', NULL, '$2y$10$aBjLX3n/LU12Tt7yu3my3.dEPZ.uwj6LRCWx76p1UxjmatB./OVly', 0, 0, 'AKTIF', '2026-12-14 15:58:31', '2026-12-14 15:58:31');

-- --------------------------------------------------------

--
-- Struktur dari tabel `pemakaian_bahan_pesanan`
--

CREATE TABLE `pemakaian_bahan_pesanan` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `transaksi_id` bigint(20) UNSIGNED NOT NULL,
  `bahan_baku_id` bigint(20) UNSIGNED NOT NULL,
  `lot_bahan_id` bigint(20) UNSIGNED NOT NULL,
  `jumlah` decimal(12,3) NOT NULL,
  `satuan_stok` varchar(10) NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data untuk tabel `pemakaian_bahan_pesanan`
--

INSERT INTO `pemakaian_bahan_pesanan` (`id`, `transaksi_id`, `bahan_baku_id`, `lot_bahan_id`, `jumlah`, `satuan_stok`, `created_at`) VALUES
(1, 6, 2, 2, 1.000, 'pcs', '2026-12-14 07:36:29'),
(2, 6, 3, 3, 5.000, 'ml', '2026-12-14 07:36:29'),
(3, 7, 2, 2, 1.000, 'pcs', '2026-12-14 07:37:15'),
(4, 7, 3, 3, 5.000, 'ml', '2026-12-14 07:37:15'),
(5, 8, 2, 2, 1.000, 'pcs', '2026-12-14 08:02:10'),
(6, 8, 3, 3, 5.000, 'ml', '2026-12-14 08:02:10'),
(7, 9, 2, 2, 6.000, 'pcs', '2026-12-14 08:40:17'),
(8, 9, 3, 3, 30.000, 'ml', '2026-12-14 08:40:17'),
(9, 10, 2, 2, 1.000, 'pcs', '2026-12-14 11:53:53'),
(10, 10, 3, 3, 5.000, 'ml', '2026-12-14 11:53:53');

-- --------------------------------------------------------

--
-- Struktur dari tabel `pembelian_bahan`
--

CREATE TABLE `pembelian_bahan` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `bahan_baku_id` bigint(20) UNSIGNED NOT NULL,
  `keuangan_id` bigint(20) UNSIGNED DEFAULT NULL,
  `jumlah` decimal(12,3) NOT NULL,
  `harga_satuan` decimal(14,2) NOT NULL DEFAULT 0.00,
  `total` decimal(14,2) NOT NULL DEFAULT 0.00,
  `tanggal` date NOT NULL,
  `status` enum('AKTIF','DIBATALKAN') NOT NULL DEFAULT 'AKTIF',
  `keterangan` varchar(255) DEFAULT NULL,
  `created_by` varchar(60) DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data untuk tabel `pembelian_bahan`
--

INSERT INTO `pembelian_bahan` (`id`, `bahan_baku_id`, `keuangan_id`, `jumlah`, `harga_satuan`, `total`, `tanggal`, `status`, `keterangan`, `created_by`, `created_at`) VALUES
(1, 1, 1, 20.000, 3750.00, 75000.00, '2026-12-13', 'AKTIF', 'Stok awal bahan baru', 'admin', '2026-12-13 10:33:12'),
(2, 2, 2, 20.000, 3750.00, 75000.00, '2026-12-14', 'AKTIF', 'Stok awal bahan baru', 'admin', '2026-12-14 04:30:33'),
(3, 3, 3, 500.000, 50.00, 25000.00, '2026-12-14', 'AKTIF', 'Stok awal bahan baru', 'admin', '2026-12-14 04:32:07');

-- --------------------------------------------------------

--
-- Struktur dari tabel `pengaturan_toko`
--

CREATE TABLE `pengaturan_toko` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `nama_toko` varchar(120) NOT NULL DEFAULT 'Warung Maem Jadoel',
  `alamat` varchar(255) DEFAULT NULL,
  `latitude` decimal(10,7) NOT NULL DEFAULT -6.4024840,
  `longitude` decimal(10,7) NOT NULL DEFAULT 106.7942430,
  `ongkir_dasar` decimal(12,2) NOT NULL DEFAULT 10000.00,
  `jarak_dasar_km` decimal(5,2) NOT NULL DEFAULT 1.00,
  `tarif_per_500m` decimal(12,2) NOT NULL DEFAULT 2000.00,
  `batas_jarak_km` decimal(5,2) NOT NULL DEFAULT 10.00,
  `jam_buka` varchar(60) DEFAULT '10.00 - 22.00',
  `catatan` varchar(255) DEFAULT NULL,
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data untuk tabel `pengaturan_toko`
--

INSERT INTO `pengaturan_toko` (`id`, `nama_toko`, `alamat`, `latitude`, `longitude`, `ongkir_dasar`, `jarak_dasar_km`, `tarif_per_500m`, `batas_jarak_km`, `jam_buka`, `catatan`, `updated_at`) VALUES
(1, 'Warung Maem Jadoel', 'Bogor, Jawa Barat', -6.4024840, 106.7942430, 10000.00, 1.00, 2000.00, 10.00, '10.00 - 22.00', NULL, '2026-12-13 11:44:19');

-- --------------------------------------------------------

--
-- Struktur dari tabel `pengembalian_pesanan`
--

CREATE TABLE `pengembalian_pesanan` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `transaksi_id` bigint(20) UNSIGNED NOT NULL,
  `jenis` enum('PEMBATALAN','REFUND','PENUKARAN') NOT NULL,
  `alasan` varchar(500) NOT NULL,
  `status` enum('DIAJUKAN','DISETUJUI','DITOLAK','SELESAI') NOT NULL DEFAULT 'DIAJUKAN',
  `catatan_admin` varchar(500) DEFAULT NULL,
  `jumlah_refund` decimal(12,2) NOT NULL DEFAULT 0.00,
  `referensi_refund` varchar(150) DEFAULT NULL,
  `selesai_at` datetime DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data untuk tabel `pengembalian_pesanan`
--

INSERT INTO `pengembalian_pesanan` (`id`, `transaksi_id`, `jenis`, `alasan`, `status`, `catatan_admin`, `jumlah_refund`, `referensi_refund`, `selesai_at`, `created_at`) VALUES
(1, 1, 'PEMBATALAN', 'Dibatalkan oleh admin', 'SELESAI', NULL, 0.00, NULL, NULL, '2026-12-14 01:55:53'),
(2, 5, 'PEMBATALAN', 'Berubah pikiran', 'SELESAI', NULL, 0.00, NULL, NULL, '2026-12-14 04:17:11'),
(3, 3, 'PEMBATALAN', 'Dibatalkan oleh admin', 'SELESAI', NULL, 0.00, NULL, NULL, '2026-12-14 04:18:03'),
(4, 4, 'PEMBATALAN', 'Dibatalkan oleh admin', 'SELESAI', NULL, 0.00, NULL, NULL, '2026-12-14 06:15:50'),
(5, 6, 'PEMBATALAN', 'Berubah pikiran', 'SELESAI', NULL, 0.00, NULL, NULL, '2026-12-14 07:36:34'),
(6, 7, 'PEMBATALAN', 'Salah memilih produk', 'SELESAI', NULL, 0.00, NULL, NULL, '2026-12-14 08:01:40'),
(7, 8, 'PEMBATALAN', 'Berubah pikiran', 'SELESAI', NULL, 0.00, NULL, NULL, '2026-12-14 08:02:32');

-- --------------------------------------------------------

--
-- Struktur dari tabel `pengiriman`
--

CREATE TABLE `pengiriman` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `transaksi_id` bigint(20) UNSIGNED NOT NULL,
  `alamat_id` bigint(20) UNSIGNED DEFAULT NULL,
  `nama_penerima` varchar(120) NOT NULL,
  `no_hp_penerima` varchar(30) NOT NULL,
  `alamat_teks` varchar(500) NOT NULL,
  `maps_url` varchar(2048) DEFAULT NULL,
  `patokan` varchar(255) DEFAULT NULL,
  `latitude` decimal(10,7) DEFAULT NULL,
  `longitude` decimal(10,7) DEFAULT NULL,
  `jarak_km` decimal(5,2) NOT NULL DEFAULT 0.00,
  `biaya_ongkir` decimal(12,2) NOT NULL DEFAULT 0.00,
  `ongkir_status` enum('ESTIMASI','DIKONFIRMASI') NOT NULL DEFAULT 'ESTIMASI',
  `ekspedisi` varchar(60) DEFAULT NULL,
  `link_lacak` text DEFAULT NULL,
  `status` enum('DIPROSES','DIKEMAS','DIKIRIM','TIBA','DIBATALKAN') NOT NULL DEFAULT 'DIPROSES',
  `catatan` varchar(255) DEFAULT NULL,
  `dikirim_at` datetime DEFAULT NULL,
  `selesai_at` datetime DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data untuk tabel `pengiriman`
--

INSERT INTO `pengiriman` (`id`, `transaksi_id`, `alamat_id`, `nama_penerima`, `no_hp_penerima`, `alamat_teks`, `maps_url`, `patokan`, `latitude`, `longitude`, `jarak_km`, `biaya_ongkir`, `ongkir_status`, `ekspedisi`, `link_lacak`, `status`, `catatan`, `dikirim_at`, `selesai_at`, `created_at`, `updated_at`) VALUES
(1, 3, NULL, 'Rehandra', '081275070345', 'https://maps.app.goo.gl/CVyUxG7HdrUi2xnF6?g_st=aw', NULL, NULL, NULL, NULL, 0.00, 10000.00, 'ESTIMASI', NULL, NULL, 'DIBATALKAN', NULL, NULL, NULL, '2026-12-14 03:38:22', '2026-12-14 04:18:03'),
(2, 6, 1, 'Rehandra', '081275070345', 'Jl. Keramat, No.12, RT 002/RW 003, Cimato, Cijakung, Bekasi, Jawa Barat, 16214', 'https://maps.app.goo.gl/CVyUxG7HdrUi2xnF6?g_st=aw', NULL, NULL, NULL, 0.00, 10000.00, 'ESTIMASI', NULL, NULL, 'DIBATALKAN', NULL, NULL, NULL, '2026-12-14 07:36:29', '2026-12-14 07:36:34'),
(3, 8, 1, 'Rehandra', '081275070345', 'Jl. Keramat, No.12, RT 002/RW 003, Cimato, Cijakung, Bekasi, Jawa Barat, 16214', 'https://maps.app.goo.gl/CVyUxG7HdrUi2xnF6?g_st=aw', NULL, NULL, NULL, 0.00, 10000.00, 'ESTIMASI', NULL, NULL, 'DIBATALKAN', NULL, NULL, NULL, '2026-12-14 08:02:10', '2026-12-14 08:02:32'),
(4, 9, 1, 'Rehandra', '081275070345', 'Jl. Keramat, No.12, RT 002/RW 003, Cimato, Cijakung, Bekasi, Jawa Barat, 16214', 'https://maps.app.goo.gl/CVyUxG7HdrUi2xnF6?g_st=aw', NULL, NULL, NULL, 3.50, 20000.00, 'DIKONFIRMASI', NULL, NULL, 'TIBA', NULL, NULL, '2026-12-14 16:56:42', '2026-12-14 08:40:17', '2026-12-14 09:56:42');

-- --------------------------------------------------------

--
-- Struktur dari tabel `produk_foto`
--

CREATE TABLE `produk_foto` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `menu_id` bigint(20) UNSIGNED NOT NULL,
  `file` varchar(255) NOT NULL,
  `urutan` tinyint(3) UNSIGNED NOT NULL DEFAULT 0,
  `is_utama` tinyint(1) NOT NULL DEFAULT 0,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Struktur dari tabel `profil_toko_lokasi`
--

CREATE TABLE `profil_toko_lokasi` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `maps_url` varchar(2048) DEFAULT NULL,
  `foto_toko` varchar(255) DEFAULT NULL,
  `jadwal_json` text NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data untuk tabel `profil_toko_lokasi`
--

INSERT INTO `profil_toko_lokasi` (`id`, `maps_url`, `foto_toko`, `jadwal_json`) VALUES
(1, 'https://maps.app.goo.gl/CVyUxG7HdrUi2xnF6?g_st=aw', 'assets/images/store/b3966a68eb167652474111e50ce53e51.jpg', '{\"1\":{\"status\":\"open\",\"open\":\"10:00\",\"close\":\"17:00\"},\"2\":{\"status\":\"open\",\"open\":\"10:00\",\"close\":\"17:00\"},\"3\":{\"status\":\"open\",\"open\":\"10:00\",\"close\":\"17:00\"},\"4\":{\"status\":\"open\",\"open\":\"10:00\",\"close\":\"17:00\"},\"5\":{\"status\":\"open\",\"open\":\"10:00\",\"close\":\"17:00\"},\"6\":{\"status\":\"closed\",\"open\":\"\",\"close\":\"\"},\"7\":{\"status\":\"closed\",\"open\":\"\",\"close\":\"\"}}');

-- --------------------------------------------------------

--
-- Struktur dari tabel `resep_produk`
--

CREATE TABLE `resep_produk` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `menu_id` bigint(20) UNSIGNED NOT NULL,
  `bahan_baku_id` bigint(20) UNSIGNED NOT NULL,
  `jumlah` decimal(12,3) NOT NULL DEFAULT 0.000,
  `satuan_resep` varchar(10) NOT NULL DEFAULT 'gram',
  `keterangan` varchar(255) DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data untuk tabel `resep_produk`
--

INSERT INTO `resep_produk` (`id`, `menu_id`, `bahan_baku_id`, `jumlah`, `satuan_resep`, `keterangan`, `created_at`, `updated_at`) VALUES
(4, 1, 2, 1.000, 'pcs', NULL, '2026-12-14 05:40:32', '2026-12-14 05:40:32'),
(5, 1, 3, 5.000, 'ml', NULL, '2026-12-14 05:40:32', '2026-12-14 05:40:32');

-- --------------------------------------------------------

--
-- Struktur dari tabel `reservasi_stok`
--

CREATE TABLE `reservasi_stok` (
  `transaksi_id` bigint(20) UNSIGNED NOT NULL,
  `status` enum('AKTIF','TERPAKAI','DILEPAS') NOT NULL DEFAULT 'AKTIF',
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data untuk tabel `reservasi_stok`
--

INSERT INTO `reservasi_stok` (`transaksi_id`, `status`, `created_at`) VALUES
(1, 'DILEPAS', '2026-12-13 12:52:43'),
(2, 'TERPAKAI', '2026-12-13 23:24:36'),
(3, 'DILEPAS', '2026-12-14 03:38:22'),
(4, 'DILEPAS', '2026-12-14 03:41:45'),
(5, 'DILEPAS', '2026-12-14 04:17:04'),
(6, 'DILEPAS', '2026-12-14 07:36:29'),
(7, 'DILEPAS', '2026-12-14 07:37:15'),
(8, 'DILEPAS', '2026-12-14 08:02:10'),
(9, 'TERPAKAI', '2026-12-14 08:40:17'),
(10, 'TERPAKAI', '2026-12-14 11:53:53');

-- --------------------------------------------------------

--
-- Struktur dari tabel `reward_log`
--

CREATE TABLE `reward_log` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `pelanggan_id` bigint(20) UNSIGNED NOT NULL,
  `transaksi_id` bigint(20) UNSIGNED NOT NULL,
  `bonus_produk_id` bigint(20) UNSIGNED DEFAULT NULL,
  `jenis_reward` enum('per_transaksi','kumulatif') NOT NULL,
  `tanggal` datetime NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Struktur dari tabel `reward_point_log`
--

CREATE TABLE `reward_point_log` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `pelanggan_id` bigint(20) UNSIGNED NOT NULL,
  `transaksi_id` bigint(20) UNSIGNED NOT NULL,
  `poin` int(10) UNSIGNED NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data untuk tabel `reward_point_log`
--

INSERT INTO `reward_point_log` (`id`, `pelanggan_id`, `transaksi_id`, `poin`, `created_at`) VALUES
(1, 1, 9, 6, '2026-12-14 09:56:42'),
(2, 1, 10, 1, '2026-12-14 12:11:46');

-- --------------------------------------------------------

--
-- Struktur dari tabel `reward_settings`
--

CREATE TABLE `reward_settings` (
  `id` tinyint(3) UNSIGNED NOT NULL,
  `points_required` int(10) UNSIGNED NOT NULL DEFAULT 10,
  `menu_hadiah_id` bigint(20) UNSIGNED DEFAULT NULL,
  `status_aktif` tinyint(1) NOT NULL DEFAULT 0,
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data untuk tabel `reward_settings`
--

INSERT INTO `reward_settings` (`id`, `points_required`, `menu_hadiah_id`, `status_aktif`, `updated_at`) VALUES
(1, 15, 1, 1, '2026-12-14 01:56:15');

-- --------------------------------------------------------

--
-- Struktur dari tabel `reward_tickets`
--

CREATE TABLE `reward_tickets` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `pelanggan_id` bigint(20) UNSIGNED NOT NULL,
  `menu_hadiah_id` bigint(20) UNSIGNED NOT NULL,
  `sumber_transaksi_id` bigint(20) UNSIGNED NOT NULL,
  `status` enum('TERSEDIA','DIPESAN','DIPAKAI') NOT NULL DEFAULT 'TERSEDIA',
  `reserved_transaksi_id` bigint(20) UNSIGNED DEFAULT NULL,
  `used_transaksi_id` bigint(20) UNSIGNED DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `used_at` datetime DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Struktur dari tabel `stok_produk`
--

CREATE TABLE `stok_produk` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `menu_id` bigint(20) UNSIGNED NOT NULL,
  `jumlah_stok` int(11) NOT NULL DEFAULT 0,
  `stok_minimum` int(11) NOT NULL DEFAULT 5,
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data untuk tabel `stok_produk`
--

INSERT INTO `stok_produk` (`id`, `menu_id`, `jumlah_stok`, `stok_minimum`, `updated_at`) VALUES
(1, 1, 14, 5, '2026-12-14 11:53:53');

-- --------------------------------------------------------

--
-- Struktur dari tabel `system_notifications`
--

CREATE TABLE `system_notifications` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `jenis` varchar(50) NOT NULL,
  `pesan` varchar(255) NOT NULL,
  `status` enum('OPEN','READ') NOT NULL DEFAULT 'OPEN',
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Struktur dari tabel `topping`
--

CREATE TABLE `topping` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `nama` varchar(100) NOT NULL,
  `harga_tambahan` decimal(12,2) NOT NULL DEFAULT 0.00,
  `status_aktif` tinyint(1) NOT NULL DEFAULT 1
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data untuk tabel `topping`
--

INSERT INTO `topping` (`id`, `nama`, `harga_tambahan`, `status_aktif`) VALUES
(1, 'Pangsit', 2000.00, 1),
(2, 'Bakso', 2000.00, 1),
(4, 'Sosis', 2000.00, 1);

-- --------------------------------------------------------

--
-- Struktur dari tabel `transaksi_penjualan`
--

CREATE TABLE `transaksi_penjualan` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `nomor_pesanan` varchar(40) NOT NULL,
  `pelanggan_id` bigint(20) UNSIGNED NOT NULL,
  `meja_id` bigint(20) UNSIGNED DEFAULT NULL,
  `jenis_pesanan` enum('DINE_IN','TAKEAWAY','DELIVERY') NOT NULL DEFAULT 'DINE_IN',
  `sumber_pesanan` enum('WEBSITE','KASIR') NOT NULL DEFAULT 'WEBSITE',
  `alamat_id` bigint(20) UNSIGNED DEFAULT NULL,
  `voucher_id` bigint(20) UNSIGNED DEFAULT NULL,
  `reward_ticket_id` bigint(20) UNSIGNED DEFAULT NULL,
  `status_pesanan` enum('MENUNGGU_PEMBAYARAN','MENUNGGU_KONFIRMASI','DITERIMA','DIPROSES','SIAP_DIANTAR','DIKIRIM','SIAP_DIAMBIL','SIAP_DISAJIKAN','DISAJIKAN','DIKEMAS','SEDANG_DIANTAR','SELESAI','DIBATALKAN') NOT NULL DEFAULT 'MENUNGGU_PEMBAYARAN',
  `metode_bayar` enum('QRIS','TUNAI') NOT NULL,
  `status_pembayaran` enum('MENUNGGU','TERVERIFIKASI','DITOLAK') NOT NULL DEFAULT 'MENUNGGU',
  `total_bayar` decimal(12,2) NOT NULL DEFAULT 0.00,
  `ongkir` decimal(12,2) NOT NULL DEFAULT 0.00,
  `potongan_voucher` decimal(12,2) NOT NULL DEFAULT 0.00,
  `payment_reference` varchar(150) DEFAULT NULL,
  `qris_url` text DEFAULT NULL,
  `payment_transaction_id` varchar(150) DEFAULT NULL,
  `stock_processed_at` datetime DEFAULT NULL,
  `ingredients_processed_at` datetime DEFAULT NULL,
  `ingredients_reversed_at` datetime DEFAULT NULL,
  `reward_processed_at` datetime DEFAULT NULL,
  `stock_reversed_at` datetime DEFAULT NULL,
  `tanggal` datetime NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ;

--
-- Dumping data untuk tabel `transaksi_penjualan`
--

INSERT INTO `transaksi_penjualan` (`id`, `nomor_pesanan`, `pelanggan_id`, `meja_id`, `jenis_pesanan`, `sumber_pesanan`, `alamat_id`, `voucher_id`, `reward_ticket_id`, `status_pesanan`, `metode_bayar`, `status_pembayaran`, `total_bayar`, `ongkir`, `potongan_voucher`, `payment_reference`, `qris_url`, `payment_transaction_id`, `stock_processed_at`, `ingredients_processed_at`, `ingredients_reversed_at`, `reward_processed_at`, `stock_reversed_at`, `tanggal`, `updated_at`) VALUES
(1, 'MJ-20261213-001', 1, 1, 'DINE_IN', 'WEBSITE', NULL, NULL, NULL, 'DIBATALKAN', 'QRIS', 'DITOLAK', 11000.00, 0.00, 0.00, 'MJ-20261213-001', NULL, NULL, '2026-12-13 19:52:43', NULL, NULL, NULL, '2026-12-14 08:55:53', '2026-12-13 19:52:43', '2026-12-14 01:55:53'),
(2, 'MJ-20261214-001', 1, NULL, 'TAKEAWAY', 'WEBSITE', NULL, NULL, NULL, 'SELESAI', 'TUNAI', 'TERVERIFIKASI', 11000.00, 0.00, 0.00, 'CASH-20261214062521-2', NULL, NULL, '2026-12-14 06:24:36', NULL, NULL, '2026-12-14 06:25:21', NULL, '2026-12-14 06:24:36', '2026-12-14 01:55:42'),
(3, 'MJ-20261214-002', 1, NULL, 'DELIVERY', 'WEBSITE', NULL, NULL, NULL, 'DIBATALKAN', 'TUNAI', 'DITOLAK', 32000.00, 10000.00, 0.00, NULL, NULL, NULL, '2026-12-14 10:38:22', NULL, NULL, NULL, '2026-12-14 11:18:03', '2026-12-14 10:38:22', '2026-12-14 04:18:03'),
(4, 'MJ-20261214-003', 1, 1, 'DINE_IN', 'WEBSITE', NULL, NULL, NULL, 'DIBATALKAN', 'TUNAI', 'DITOLAK', 11000.00, 0.00, 0.00, NULL, NULL, NULL, '2026-12-14 10:41:45', NULL, NULL, NULL, '2026-12-14 13:15:50', '2026-12-14 10:41:45', '2026-12-14 06:15:50'),
(5, 'MJ-20261214-004', 1, NULL, 'TAKEAWAY', 'WEBSITE', NULL, NULL, NULL, 'DIBATALKAN', 'TUNAI', 'DITOLAK', 11000.00, 0.00, 0.00, NULL, NULL, NULL, '2026-12-14 11:17:04', NULL, NULL, NULL, '2026-12-14 11:17:11', '2026-12-14 11:17:04', '2026-12-14 04:17:11'),
(6, 'MJ-20261214-005', 1, NULL, 'DELIVERY', 'WEBSITE', 1, NULL, NULL, 'DIBATALKAN', 'QRIS', 'DITOLAK', 21000.00, 10000.00, 0.00, NULL, NULL, NULL, '2026-12-14 14:36:29', '2026-12-14 14:36:29', '2026-12-14 14:36:34', NULL, '2026-12-14 14:36:34', '2026-12-14 14:36:29', '2026-12-14 07:36:34'),
(7, 'MJ-20261214-006', 1, NULL, 'TAKEAWAY', 'WEBSITE', NULL, NULL, NULL, 'DIBATALKAN', 'QRIS', 'DITOLAK', 11000.00, 0.00, 0.00, NULL, NULL, NULL, '2026-12-14 14:37:15', '2026-12-14 14:37:15', '2026-12-14 15:01:40', NULL, '2026-12-14 15:01:40', '2026-12-14 14:37:15', '2026-12-14 08:01:40'),
(8, 'MJ-20261214-007', 1, NULL, 'DELIVERY', 'WEBSITE', 1, NULL, NULL, 'DIBATALKAN', 'QRIS', 'DITOLAK', 21000.00, 10000.00, 0.00, NULL, NULL, NULL, '2026-12-14 15:02:10', '2026-12-14 15:02:10', '2026-12-14 15:02:32', NULL, '2026-12-14 15:02:32', '2026-12-14 15:02:10', '2026-12-14 08:02:32'),
(9, 'MJ-20261214-008', 1, NULL, 'DELIVERY', 'WEBSITE', 1, 1, NULL, 'SELESAI', 'QRIS', 'TERVERIFIKASI', 88000.00, 20000.00, 10000.00, NULL, NULL, NULL, '2026-12-14 15:40:17', '2026-12-14 15:40:17', NULL, '2026-12-14 16:56:42', NULL, '2026-12-14 15:40:17', '2026-12-14 09:56:42'),
(10, 'MJ-20261214-009', 1, 2, 'DINE_IN', 'WEBSITE', NULL, NULL, NULL, 'SELESAI', 'TUNAI', 'TERVERIFIKASI', 11000.00, 0.00, 0.00, NULL, NULL, NULL, '2026-12-14 18:53:53', '2026-12-14 18:53:53', NULL, '2026-12-14 19:11:46', NULL, '2026-12-14 18:53:53', '2026-12-14 12:11:46');

-- --------------------------------------------------------

--
-- Struktur dari tabel `ulasan_pelanggan`
--

CREATE TABLE `ulasan_pelanggan` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `transaksi_id` bigint(20) UNSIGNED NOT NULL,
  `pelanggan_id` bigint(20) UNSIGNED NOT NULL,
  `rating` tinyint(3) UNSIGNED NOT NULL,
  `komentar` text DEFAULT NULL,
  `status_ulasan` enum('MENUNGGU','DITAMPILKAN','DISEMBUNYIKAN') NOT NULL DEFAULT 'MENUNGGU',
  `created_at` datetime NOT NULL DEFAULT current_timestamp(),
  `updated_at` datetime NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ;

--
-- Dumping data untuk tabel `ulasan_pelanggan`
--

INSERT INTO `ulasan_pelanggan` (`id`, `transaksi_id`, `pelanggan_id`, `rating`, `komentar`, `status_ulasan`, `created_at`, `updated_at`) VALUES
(1, 2, 1, 5, 'Mie yamin enak banget, Cepat juga prosesnya', 'DITAMPILKAN', '2026-12-14 08:57:51', '2026-12-14 08:57:51');

-- --------------------------------------------------------

--
-- Struktur dari tabel `ulasan_produk`
--

CREATE TABLE `ulasan_produk` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `transaksi_id` bigint(20) UNSIGNED NOT NULL,
  `detail_transaksi_id` bigint(20) UNSIGNED NOT NULL,
  `menu_id` bigint(20) UNSIGNED NOT NULL,
  `pelanggan_id` bigint(20) UNSIGNED NOT NULL,
  `rating` tinyint(3) UNSIGNED NOT NULL,
  `komentar` text DEFAULT NULL,
  `foto` varchar(255) DEFAULT NULL,
  `status_ulasan` enum('MENUNGGU','DITAMPILKAN','DISEMBUNYIKAN') NOT NULL DEFAULT 'DITAMPILKAN',
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ;

-- --------------------------------------------------------

--
-- Struktur dari tabel `users`
--

CREATE TABLE `users` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `username` varchar(50) NOT NULL,
  `email` varchar(150) NOT NULL,
  `password` varchar(255) NOT NULL,
  `role` enum('ADMIN') NOT NULL DEFAULT 'ADMIN',
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data untuk tabel `users`
--

INSERT INTO `users` (`id`, `username`, `email`, `password`, `role`, `created_at`) VALUES
(1, 'admin', 'admin@maemjadoel.test', '$2y$10$Zs711QCqfyc.Zhemwuc3CeJ7RpjdwoE8D5NeEBmyCfiPdylY4CY7i', 'ADMIN', '2026-12-13 09:13:05');

-- --------------------------------------------------------

--
-- Struktur dari tabel `voucher`
--

CREATE TABLE `voucher` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `kode` varchar(40) NOT NULL,
  `deskripsi` varchar(255) DEFAULT NULL,
  `tipe` enum('PERSEN','NOMINAL','ONGKIR') NOT NULL,
  `nilai` decimal(12,2) NOT NULL DEFAULT 0.00,
  `min_belanja` decimal(12,2) NOT NULL DEFAULT 0.00,
  `maks_potongan` decimal(12,2) DEFAULT NULL,
  `kuota_total` int(10) UNSIGNED NOT NULL DEFAULT 0,
  `kuota_per_pelanggan` int(10) UNSIGNED NOT NULL DEFAULT 1,
  `tanggal_mulai` date DEFAULT NULL,
  `tanggal_selesai` date DEFAULT NULL,
  `status_aktif` tinyint(1) NOT NULL DEFAULT 1,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data untuk tabel `voucher`
--

INSERT INTO `voucher` (`id`, `kode`, `deskripsi`, `tipe`, `nilai`, `min_belanja`, `maks_potongan`, `kuota_total`, `kuota_per_pelanggan`, `tanggal_mulai`, `tanggal_selesai`, `status_aktif`, `created_at`, `updated_at`) VALUES
(1, 'MAEM10', 'Potongan Rp 10.000 untuk pesanan pertamamu.', 'NOMINAL', 10000.00, 50000.00, NULL, 100, 1, '2026-12-13', '2027-12-13', 1, '2026-12-13 09:13:05', '2026-12-13 09:13:05');

-- --------------------------------------------------------

--
-- Struktur dari tabel `voucher_ongkir_snapshot`
--

CREATE TABLE `voucher_ongkir_snapshot` (
  `transaksi_id` bigint(20) UNSIGNED NOT NULL,
  `batas_potongan` decimal(12,2) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Struktur dari tabel `voucher_redemption`
--

CREATE TABLE `voucher_redemption` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `voucher_id` bigint(20) UNSIGNED NOT NULL,
  `pelanggan_id` bigint(20) UNSIGNED NOT NULL,
  `transaksi_id` bigint(20) UNSIGNED NOT NULL,
  `potongan` decimal(12,2) NOT NULL DEFAULT 0.00,
  `tanggal` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data untuk tabel `voucher_redemption`
--

INSERT INTO `voucher_redemption` (`id`, `voucher_id`, `pelanggan_id`, `transaksi_id`, `potongan`, `tanggal`) VALUES
(1, 1, 1, 9, 10000.00, '2026-12-14 08:40:17');

-- --------------------------------------------------------

--
-- Struktur dari tabel `wishlist`
--

CREATE TABLE `wishlist` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `pelanggan_id` bigint(20) UNSIGNED NOT NULL,
  `menu_id` bigint(20) UNSIGNED NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Indeks untuk tabel yang dibuang
--

--
-- Indeks untuk tabel `alamat_pelanggan`
--
ALTER TABLE `alamat_pelanggan`
  ADD PRIMARY KEY (`id`),
  ADD KEY `idx_alamat_pelanggan` (`pelanggan_id`,`status_aktif`,`is_utama`);

--
-- Indeks untuk tabel `bahan_baku`
--
ALTER TABLE `bahan_baku`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `kode_produk` (`kode_produk`),
  ADD KEY `idx_bahan_fefo` (`tanggal_kadaluarsa`,`id`);

--
-- Indeks untuk tabel `blog_posts`
--
ALTER TABLE `blog_posts`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `uq_blog_slug` (`slug`),
  ADD KEY `idx_blog_publish` (`tanggal_publikasi`,`id`),
  ADD KEY `fk_blog_admin` (`created_by`);

--
-- Indeks untuk tabel `bonus_produk`
--
ALTER TABLE `bonus_produk`
  ADD PRIMARY KEY (`id`),
  ADD KEY `menu_id` (`menu_id`),
  ADD KEY `idx_bonus_type_active` (`jenis_reward`,`status_aktif`);

--
-- Indeks untuk tabel `chat_pesan`
--
ALTER TABLE `chat_pesan`
  ADD PRIMARY KEY (`id`),
  ADD KEY `idx_chat_pesan_thread` (`thread_id`,`id`);

--
-- Indeks untuk tabel `chat_thread`
--
ALTER TABLE `chat_thread`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `uq_chat_transaksi` (`transaksi_id`),
  ADD KEY `idx_chat_pelanggan` (`pelanggan_id`,`last_message_at`);

--
-- Indeks untuk tabel `detail_transaksi`
--
ALTER TABLE `detail_transaksi`
  ADD PRIMARY KEY (`id`),
  ADD KEY `transaksi_id` (`transaksi_id`),
  ADD KEY `menu_id` (`menu_id`),
  ADD KEY `topping_id` (`topping_id`);

--
-- Indeks untuk tabel `jurnal_penjualan`
--
ALTER TABLE `jurnal_penjualan`
  ADD PRIMARY KEY (`transaksi_id`),
  ADD KEY `tanggal` (`tanggal`);

--
-- Indeks untuk tabel `kartu_stok`
--
ALTER TABLE `kartu_stok`
  ADD PRIMARY KEY (`id`),
  ADD KEY `stok_produk_id` (`stok_produk_id`),
  ADD KEY `idx_kartu_tanggal` (`tanggal`);

--
-- Indeks untuk tabel `kartu_stok_bahan`
--
ALTER TABLE `kartu_stok_bahan`
  ADD PRIMARY KEY (`id`),
  ADD KEY `idx_kartu_bahan_tanggal` (`bahan_baku_id`,`tanggal`);

--
-- Indeks untuk tabel `kategori_menu`
--
ALTER TABLE `kategori_menu`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `nama` (`nama`);

--
-- Indeks untuk tabel `keranjang`
--
ALTER TABLE `keranjang`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `uq_keranjang_pelanggan` (`pelanggan_id`);

--
-- Indeks untuk tabel `keranjang_item`
--
ALTER TABLE `keranjang_item`
  ADD PRIMARY KEY (`id`),
  ADD KEY `idx_keranjang_item` (`keranjang_id`,`menu_id`),
  ADD KEY `fk_keranjang_item_menu` (`menu_id`),
  ADD KEY `fk_keranjang_item_topping` (`topping_id`);

--
-- Indeks untuk tabel `keuangan`
--
ALTER TABLE `keuangan`
  ADD PRIMARY KEY (`id`),
  ADD KEY `idx_fin_date` (`tanggal`),
  ADD KEY `idx_fin_jenis_sumber` (`jenis`,`sumber`,`tanggal`);

--
-- Indeks untuk tabel `lot_bahan`
--
ALTER TABLE `lot_bahan`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `pembelian_id` (`pembelian_id`),
  ADD KEY `bahan_baku_id` (`bahan_baku_id`,`kedaluwarsa`,`id`);

--
-- Indeks untuk tabel `meja`
--
ALTER TABLE `meja`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `nomor_meja` (`nomor_meja`);

--
-- Indeks untuk tabel `membership`
--
ALTER TABLE `membership`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `pelanggan_id` (`pelanggan_id`);

--
-- Indeks untuk tabel `menu`
--
ALTER TABLE `menu`
  ADD PRIMARY KEY (`id`),
  ADD KEY `kategori_id` (`kategori_id`),
  ADD KEY `idx_menu_active` (`status_aktif`);

--
-- Indeks untuk tabel `menu_topping`
--
ALTER TABLE `menu_topping`
  ADD PRIMARY KEY (`menu_id`,`topping_id`),
  ADD KEY `topping_id` (`topping_id`);

--
-- Indeks untuk tabel `nomor_pesanan_harian`
--
ALTER TABLE `nomor_pesanan_harian`
  ADD PRIMARY KEY (`tanggal`);

--
-- Indeks untuk tabel `password_resets`
--
ALTER TABLE `password_resets`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `token` (`token`),
  ADD KEY `pelanggan_id` (`pelanggan_id`);

--
-- Indeks untuk tabel `pelanggan`
--
ALTER TABLE `pelanggan`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `username` (`username`),
  ADD UNIQUE KEY `email` (`email`);

--
-- Indeks untuk tabel `pemakaian_bahan_pesanan`
--
ALTER TABLE `pemakaian_bahan_pesanan`
  ADD PRIMARY KEY (`id`),
  ADD KEY `idx_pemakaian_transaksi` (`transaksi_id`),
  ADD KEY `idx_pemakaian_bahan` (`bahan_baku_id`),
  ADD KEY `fk_pemakaian_lot` (`lot_bahan_id`);

--
-- Indeks untuk tabel `pembelian_bahan`
--
ALTER TABLE `pembelian_bahan`
  ADD PRIMARY KEY (`id`),
  ADD KEY `idx_pembelian_bahan` (`bahan_baku_id`,`tanggal`),
  ADD KEY `idx_pembelian_keuangan` (`keuangan_id`);

--
-- Indeks untuk tabel `pengaturan_toko`
--
ALTER TABLE `pengaturan_toko`
  ADD PRIMARY KEY (`id`);

--
-- Indeks untuk tabel `pengembalian_pesanan`
--
ALTER TABLE `pengembalian_pesanan`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `transaksi_id` (`transaksi_id`),
  ADD KEY `idx_pengembalian_status` (`jenis`,`status`);

--
-- Indeks untuk tabel `pengiriman`
--
ALTER TABLE `pengiriman`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `uq_pengiriman_transaksi` (`transaksi_id`),
  ADD KEY `idx_pengiriman_status` (`status`),
  ADD KEY `fk_pengiriman_alamat` (`alamat_id`);

--
-- Indeks untuk tabel `produk_foto`
--
ALTER TABLE `produk_foto`
  ADD PRIMARY KEY (`id`),
  ADD KEY `idx_produk_foto` (`menu_id`,`urutan`);

--
-- Indeks untuk tabel `profil_toko_lokasi`
--
ALTER TABLE `profil_toko_lokasi`
  ADD PRIMARY KEY (`id`);

--
-- Indeks untuk tabel `resep_produk`
--
ALTER TABLE `resep_produk`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `uq_resep` (`menu_id`,`bahan_baku_id`),
  ADD KEY `idx_resep_menu` (`menu_id`),
  ADD KEY `fk_resep_bahan` (`bahan_baku_id`);

--
-- Indeks untuk tabel `reservasi_stok`
--
ALTER TABLE `reservasi_stok`
  ADD PRIMARY KEY (`transaksi_id`);

--
-- Indeks untuk tabel `reward_log`
--
ALTER TABLE `reward_log`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `uq_reward_tx_type` (`transaksi_id`,`jenis_reward`),
  ADD KEY `pelanggan_id` (`pelanggan_id`),
  ADD KEY `bonus_produk_id` (`bonus_produk_id`);

--
-- Indeks untuk tabel `reward_point_log`
--
ALTER TABLE `reward_point_log`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `uq_reward_point_transaction` (`transaksi_id`),
  ADD KEY `idx_reward_point_customer` (`pelanggan_id`,`created_at`);

--
-- Indeks untuk tabel `reward_settings`
--
ALTER TABLE `reward_settings`
  ADD PRIMARY KEY (`id`),
  ADD KEY `fk_reward_settings_menu` (`menu_hadiah_id`);

--
-- Indeks untuk tabel `reward_tickets`
--
ALTER TABLE `reward_tickets`
  ADD PRIMARY KEY (`id`),
  ADD KEY `idx_reward_ticket_customer` (`pelanggan_id`,`status`,`id`),
  ADD KEY `idx_reward_ticket_reserved` (`reserved_transaksi_id`,`status`),
  ADD KEY `fk_reward_ticket_menu` (`menu_hadiah_id`),
  ADD KEY `fk_reward_ticket_source` (`sumber_transaksi_id`),
  ADD KEY `fk_reward_ticket_used` (`used_transaksi_id`);

--
-- Indeks untuk tabel `stok_produk`
--
ALTER TABLE `stok_produk`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `menu_id` (`menu_id`);

--
-- Indeks untuk tabel `system_notifications`
--
ALTER TABLE `system_notifications`
  ADD PRIMARY KEY (`id`);

--
-- Indeks untuk tabel `topping`
--
ALTER TABLE `topping`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `nama` (`nama`);

--
-- Indeks untuk tabel `transaksi_penjualan`
--
ALTER TABLE `transaksi_penjualan`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `nomor_pesanan` (`nomor_pesanan`),
  ADD UNIQUE KEY `uq_transaction_reward_ticket` (`reward_ticket_id`),
  ADD KEY `meja_id` (`meja_id`),
  ADD KEY `fk_transaksi_alamat` (`alamat_id`),
  ADD KEY `fk_transaksi_voucher` (`voucher_id`),
  ADD KEY `idx_tx_customer` (`pelanggan_id`),
  ADD KEY `idx_tx_status` (`status_pesanan`),
  ADD KEY `idx_tx_date` (`tanggal`);

--
-- Indeks untuk tabel `ulasan_pelanggan`
--
ALTER TABLE `ulasan_pelanggan`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `uq_ulasan_transaksi` (`transaksi_id`),
  ADD KEY `idx_ulasan_status_created` (`status_ulasan`,`created_at`),
  ADD KEY `idx_ulasan_pelanggan` (`pelanggan_id`);

--
-- Indeks untuk tabel `ulasan_produk`
--
ALTER TABLE `ulasan_produk`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `uq_ulasan_produk_detail` (`detail_transaksi_id`),
  ADD KEY `idx_ulasan_produk_menu` (`menu_id`,`status_ulasan`),
  ADD KEY `idx_ulasan_produk_pelanggan` (`pelanggan_id`),
  ADD KEY `fk_ulasan_produk_transaksi` (`transaksi_id`);

--
-- Indeks untuk tabel `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `username` (`username`),
  ADD UNIQUE KEY `email` (`email`);

--
-- Indeks untuk tabel `voucher`
--
ALTER TABLE `voucher`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `uq_voucher_kode` (`kode`);

--
-- Indeks untuk tabel `voucher_ongkir_snapshot`
--
ALTER TABLE `voucher_ongkir_snapshot`
  ADD PRIMARY KEY (`transaksi_id`);

--
-- Indeks untuk tabel `voucher_redemption`
--
ALTER TABLE `voucher_redemption`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `uq_voucher_transaksi` (`transaksi_id`,`voucher_id`),
  ADD KEY `idx_voucher_pelanggan` (`voucher_id`,`pelanggan_id`),
  ADD KEY `fk_redemption_pelanggan` (`pelanggan_id`);

--
-- Indeks untuk tabel `wishlist`
--
ALTER TABLE `wishlist`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `uq_wishlist` (`pelanggan_id`,`menu_id`),
  ADD KEY `fk_wishlist_menu` (`menu_id`);

--
-- AUTO_INCREMENT untuk tabel yang dibuang
--

--
-- AUTO_INCREMENT untuk tabel `alamat_pelanggan`
--
ALTER TABLE `alamat_pelanggan`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT untuk tabel `bahan_baku`
--
ALTER TABLE `bahan_baku`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT untuk tabel `blog_posts`
--
ALTER TABLE `blog_posts`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT untuk tabel `bonus_produk`
--
ALTER TABLE `bonus_produk`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT untuk tabel `chat_pesan`
--
ALTER TABLE `chat_pesan`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=21;

--
-- AUTO_INCREMENT untuk tabel `chat_thread`
--
ALTER TABLE `chat_thread`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=31;

--
-- AUTO_INCREMENT untuk tabel `detail_transaksi`
--
ALTER TABLE `detail_transaksi`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT untuk tabel `kartu_stok`
--
ALTER TABLE `kartu_stok`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=20;

--
-- AUTO_INCREMENT untuk tabel `kartu_stok_bahan`
--
ALTER TABLE `kartu_stok_bahan`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=20;

--
-- AUTO_INCREMENT untuk tabel `kategori_menu`
--
ALTER TABLE `kategori_menu`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT untuk tabel `keranjang`
--
ALTER TABLE `keranjang`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT untuk tabel `keranjang_item`
--
ALTER TABLE `keranjang_item`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT untuk tabel `keuangan`
--
ALTER TABLE `keuangan`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT untuk tabel `lot_bahan`
--
ALTER TABLE `lot_bahan`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT untuk tabel `meja`
--
ALTER TABLE `meja`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT untuk tabel `membership`
--
ALTER TABLE `membership`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT untuk tabel `menu`
--
ALTER TABLE `menu`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT untuk tabel `password_resets`
--
ALTER TABLE `password_resets`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT untuk tabel `pelanggan`
--
ALTER TABLE `pelanggan`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT untuk tabel `pemakaian_bahan_pesanan`
--
ALTER TABLE `pemakaian_bahan_pesanan`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=11;

--
-- AUTO_INCREMENT untuk tabel `pembelian_bahan`
--
ALTER TABLE `pembelian_bahan`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT untuk tabel `pengembalian_pesanan`
--
ALTER TABLE `pengembalian_pesanan`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=8;

--
-- AUTO_INCREMENT untuk tabel `pengiriman`
--
ALTER TABLE `pengiriman`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT untuk tabel `produk_foto`
--
ALTER TABLE `produk_foto`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT untuk tabel `resep_produk`
--
ALTER TABLE `resep_produk`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT untuk tabel `reward_log`
--
ALTER TABLE `reward_log`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT untuk tabel `reward_point_log`
--
ALTER TABLE `reward_point_log`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT untuk tabel `reward_tickets`
--
ALTER TABLE `reward_tickets`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT untuk tabel `stok_produk`
--
ALTER TABLE `stok_produk`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT untuk tabel `system_notifications`
--
ALTER TABLE `system_notifications`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT untuk tabel `topping`
--
ALTER TABLE `topping`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT untuk tabel `transaksi_penjualan`
--
ALTER TABLE `transaksi_penjualan`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT untuk tabel `ulasan_pelanggan`
--
ALTER TABLE `ulasan_pelanggan`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT untuk tabel `ulasan_produk`
--
ALTER TABLE `ulasan_produk`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT untuk tabel `users`
--
ALTER TABLE `users`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT untuk tabel `voucher`
--
ALTER TABLE `voucher`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT untuk tabel `voucher_redemption`
--
ALTER TABLE `voucher_redemption`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT untuk tabel `wishlist`
--
ALTER TABLE `wishlist`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- Ketidakleluasaan untuk tabel pelimpahan (Dumped Tables)
--

--
-- Ketidakleluasaan untuk tabel `alamat_pelanggan`
--
ALTER TABLE `alamat_pelanggan`
  ADD CONSTRAINT `fk_alamat_pelanggan` FOREIGN KEY (`pelanggan_id`) REFERENCES `pelanggan` (`id`) ON DELETE CASCADE;

--
-- Ketidakleluasaan untuk tabel `blog_posts`
--
ALTER TABLE `blog_posts`
  ADD CONSTRAINT `fk_blog_admin` FOREIGN KEY (`created_by`) REFERENCES `users` (`id`) ON DELETE SET NULL;

--
-- Ketidakleluasaan untuk tabel `bonus_produk`
--
ALTER TABLE `bonus_produk`
  ADD CONSTRAINT `bonus_produk_ibfk_1` FOREIGN KEY (`menu_id`) REFERENCES `menu` (`id`);

--
-- Ketidakleluasaan untuk tabel `chat_pesan`
--
ALTER TABLE `chat_pesan`
  ADD CONSTRAINT `fk_chat_pesan_thread` FOREIGN KEY (`thread_id`) REFERENCES `chat_thread` (`id`) ON DELETE CASCADE;

--
-- Ketidakleluasaan untuk tabel `chat_thread`
--
ALTER TABLE `chat_thread`
  ADD CONSTRAINT `fk_chat_pelanggan` FOREIGN KEY (`pelanggan_id`) REFERENCES `pelanggan` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `fk_chat_transaksi` FOREIGN KEY (`transaksi_id`) REFERENCES `transaksi_penjualan` (`id`) ON DELETE CASCADE;

--
-- Ketidakleluasaan untuk tabel `detail_transaksi`
--
ALTER TABLE `detail_transaksi`
  ADD CONSTRAINT `detail_transaksi_ibfk_1` FOREIGN KEY (`transaksi_id`) REFERENCES `transaksi_penjualan` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `detail_transaksi_ibfk_2` FOREIGN KEY (`menu_id`) REFERENCES `menu` (`id`),
  ADD CONSTRAINT `detail_transaksi_ibfk_3` FOREIGN KEY (`topping_id`) REFERENCES `topping` (`id`);

--
-- Ketidakleluasaan untuk tabel `jurnal_penjualan`
--
ALTER TABLE `jurnal_penjualan`
  ADD CONSTRAINT `jurnal_penjualan_ibfk_1` FOREIGN KEY (`transaksi_id`) REFERENCES `transaksi_penjualan` (`id`);

--
-- Ketidakleluasaan untuk tabel `kartu_stok`
--
ALTER TABLE `kartu_stok`
  ADD CONSTRAINT `kartu_stok_ibfk_1` FOREIGN KEY (`stok_produk_id`) REFERENCES `stok_produk` (`id`) ON DELETE CASCADE;

--
-- Ketidakleluasaan untuk tabel `kartu_stok_bahan`
--
ALTER TABLE `kartu_stok_bahan`
  ADD CONSTRAINT `fk_kartu_bahan` FOREIGN KEY (`bahan_baku_id`) REFERENCES `bahan_baku` (`id`);

--
-- Ketidakleluasaan untuk tabel `keranjang`
--
ALTER TABLE `keranjang`
  ADD CONSTRAINT `fk_keranjang_pelanggan` FOREIGN KEY (`pelanggan_id`) REFERENCES `pelanggan` (`id`) ON DELETE CASCADE;

--
-- Ketidakleluasaan untuk tabel `keranjang_item`
--
ALTER TABLE `keranjang_item`
  ADD CONSTRAINT `fk_keranjang_item_cart` FOREIGN KEY (`keranjang_id`) REFERENCES `keranjang` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `fk_keranjang_item_menu` FOREIGN KEY (`menu_id`) REFERENCES `menu` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `fk_keranjang_item_topping` FOREIGN KEY (`topping_id`) REFERENCES `topping` (`id`) ON DELETE SET NULL;

--
-- Ketidakleluasaan untuk tabel `lot_bahan`
--
ALTER TABLE `lot_bahan`
  ADD CONSTRAINT `lot_bahan_ibfk_1` FOREIGN KEY (`bahan_baku_id`) REFERENCES `bahan_baku` (`id`),
  ADD CONSTRAINT `lot_bahan_ibfk_2` FOREIGN KEY (`pembelian_id`) REFERENCES `pembelian_bahan` (`id`);

--
-- Ketidakleluasaan untuk tabel `membership`
--
ALTER TABLE `membership`
  ADD CONSTRAINT `membership_ibfk_1` FOREIGN KEY (`pelanggan_id`) REFERENCES `pelanggan` (`id`) ON DELETE CASCADE;

--
-- Ketidakleluasaan untuk tabel `menu`
--
ALTER TABLE `menu`
  ADD CONSTRAINT `menu_ibfk_1` FOREIGN KEY (`kategori_id`) REFERENCES `kategori_menu` (`id`);

--
-- Ketidakleluasaan untuk tabel `menu_topping`
--
ALTER TABLE `menu_topping`
  ADD CONSTRAINT `menu_topping_ibfk_1` FOREIGN KEY (`menu_id`) REFERENCES `menu` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `menu_topping_ibfk_2` FOREIGN KEY (`topping_id`) REFERENCES `topping` (`id`) ON DELETE CASCADE;

--
-- Ketidakleluasaan untuk tabel `password_resets`
--
ALTER TABLE `password_resets`
  ADD CONSTRAINT `password_resets_ibfk_1` FOREIGN KEY (`pelanggan_id`) REFERENCES `pelanggan` (`id`) ON DELETE CASCADE;

--
-- Ketidakleluasaan untuk tabel `pemakaian_bahan_pesanan`
--
ALTER TABLE `pemakaian_bahan_pesanan`
  ADD CONSTRAINT `fk_pemakaian_bahan` FOREIGN KEY (`bahan_baku_id`) REFERENCES `bahan_baku` (`id`),
  ADD CONSTRAINT `fk_pemakaian_lot` FOREIGN KEY (`lot_bahan_id`) REFERENCES `lot_bahan` (`id`),
  ADD CONSTRAINT `fk_pemakaian_transaksi` FOREIGN KEY (`transaksi_id`) REFERENCES `transaksi_penjualan` (`id`);

--
-- Ketidakleluasaan untuk tabel `pembelian_bahan`
--
ALTER TABLE `pembelian_bahan`
  ADD CONSTRAINT `fk_pembelian_bahan` FOREIGN KEY (`bahan_baku_id`) REFERENCES `bahan_baku` (`id`);

--
-- Ketidakleluasaan untuk tabel `pengembalian_pesanan`
--
ALTER TABLE `pengembalian_pesanan`
  ADD CONSTRAINT `pengembalian_pesanan_ibfk_1` FOREIGN KEY (`transaksi_id`) REFERENCES `transaksi_penjualan` (`id`);

--
-- Ketidakleluasaan untuk tabel `pengiriman`
--
ALTER TABLE `pengiriman`
  ADD CONSTRAINT `fk_pengiriman_alamat` FOREIGN KEY (`alamat_id`) REFERENCES `alamat_pelanggan` (`id`) ON DELETE SET NULL,
  ADD CONSTRAINT `fk_pengiriman_transaksi` FOREIGN KEY (`transaksi_id`) REFERENCES `transaksi_penjualan` (`id`) ON DELETE CASCADE;

--
-- Ketidakleluasaan untuk tabel `produk_foto`
--
ALTER TABLE `produk_foto`
  ADD CONSTRAINT `fk_produk_foto_menu` FOREIGN KEY (`menu_id`) REFERENCES `menu` (`id`) ON DELETE CASCADE;

--
-- Ketidakleluasaan untuk tabel `profil_toko_lokasi`
--
ALTER TABLE `profil_toko_lokasi`
  ADD CONSTRAINT `fk_profil_toko_lokasi` FOREIGN KEY (`id`) REFERENCES `pengaturan_toko` (`id`) ON DELETE CASCADE;

--
-- Ketidakleluasaan untuk tabel `resep_produk`
--
ALTER TABLE `resep_produk`
  ADD CONSTRAINT `fk_resep_bahan` FOREIGN KEY (`bahan_baku_id`) REFERENCES `bahan_baku` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `fk_resep_menu` FOREIGN KEY (`menu_id`) REFERENCES `menu` (`id`) ON DELETE CASCADE;

--
-- Ketidakleluasaan untuk tabel `reservasi_stok`
--
ALTER TABLE `reservasi_stok`
  ADD CONSTRAINT `reservasi_stok_ibfk_1` FOREIGN KEY (`transaksi_id`) REFERENCES `transaksi_penjualan` (`id`);

--
-- Ketidakleluasaan untuk tabel `reward_log`
--
ALTER TABLE `reward_log`
  ADD CONSTRAINT `reward_log_ibfk_1` FOREIGN KEY (`pelanggan_id`) REFERENCES `pelanggan` (`id`),
  ADD CONSTRAINT `reward_log_ibfk_2` FOREIGN KEY (`transaksi_id`) REFERENCES `transaksi_penjualan` (`id`),
  ADD CONSTRAINT `reward_log_ibfk_3` FOREIGN KEY (`bonus_produk_id`) REFERENCES `bonus_produk` (`id`) ON DELETE SET NULL;

--
-- Ketidakleluasaan untuk tabel `reward_point_log`
--
ALTER TABLE `reward_point_log`
  ADD CONSTRAINT `fk_reward_point_customer` FOREIGN KEY (`pelanggan_id`) REFERENCES `pelanggan` (`id`),
  ADD CONSTRAINT `fk_reward_point_transaction` FOREIGN KEY (`transaksi_id`) REFERENCES `transaksi_penjualan` (`id`);

--
-- Ketidakleluasaan untuk tabel `reward_settings`
--
ALTER TABLE `reward_settings`
  ADD CONSTRAINT `fk_reward_settings_menu` FOREIGN KEY (`menu_hadiah_id`) REFERENCES `menu` (`id`) ON DELETE SET NULL;

--
-- Ketidakleluasaan untuk tabel `reward_tickets`
--
ALTER TABLE `reward_tickets`
  ADD CONSTRAINT `fk_reward_ticket_customer` FOREIGN KEY (`pelanggan_id`) REFERENCES `pelanggan` (`id`),
  ADD CONSTRAINT `fk_reward_ticket_menu` FOREIGN KEY (`menu_hadiah_id`) REFERENCES `menu` (`id`),
  ADD CONSTRAINT `fk_reward_ticket_reserved` FOREIGN KEY (`reserved_transaksi_id`) REFERENCES `transaksi_penjualan` (`id`) ON DELETE SET NULL,
  ADD CONSTRAINT `fk_reward_ticket_source` FOREIGN KEY (`sumber_transaksi_id`) REFERENCES `transaksi_penjualan` (`id`),
  ADD CONSTRAINT `fk_reward_ticket_used` FOREIGN KEY (`used_transaksi_id`) REFERENCES `transaksi_penjualan` (`id`) ON DELETE SET NULL;

--
-- Ketidakleluasaan untuk tabel `stok_produk`
--
ALTER TABLE `stok_produk`
  ADD CONSTRAINT `stok_produk_ibfk_1` FOREIGN KEY (`menu_id`) REFERENCES `menu` (`id`) ON DELETE CASCADE;

--
-- Ketidakleluasaan untuk tabel `transaksi_penjualan`
--
ALTER TABLE `transaksi_penjualan`
  ADD CONSTRAINT `fk_transaction_reward_ticket` FOREIGN KEY (`reward_ticket_id`) REFERENCES `reward_tickets` (`id`) ON DELETE SET NULL,
  ADD CONSTRAINT `fk_transaksi_alamat` FOREIGN KEY (`alamat_id`) REFERENCES `alamat_pelanggan` (`id`) ON DELETE SET NULL,
  ADD CONSTRAINT `fk_transaksi_voucher` FOREIGN KEY (`voucher_id`) REFERENCES `voucher` (`id`) ON DELETE SET NULL,
  ADD CONSTRAINT `transaksi_penjualan_ibfk_1` FOREIGN KEY (`pelanggan_id`) REFERENCES `pelanggan` (`id`),
  ADD CONSTRAINT `transaksi_penjualan_ibfk_2` FOREIGN KEY (`meja_id`) REFERENCES `meja` (`id`) ON DELETE SET NULL;

--
-- Ketidakleluasaan untuk tabel `ulasan_pelanggan`
--
ALTER TABLE `ulasan_pelanggan`
  ADD CONSTRAINT `fk_ulasan_pelanggan` FOREIGN KEY (`pelanggan_id`) REFERENCES `pelanggan` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `fk_ulasan_transaksi` FOREIGN KEY (`transaksi_id`) REFERENCES `transaksi_penjualan` (`id`) ON DELETE CASCADE;

--
-- Ketidakleluasaan untuk tabel `ulasan_produk`
--
ALTER TABLE `ulasan_produk`
  ADD CONSTRAINT `fk_ulasan_produk_detail` FOREIGN KEY (`detail_transaksi_id`) REFERENCES `detail_transaksi` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `fk_ulasan_produk_menu` FOREIGN KEY (`menu_id`) REFERENCES `menu` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `fk_ulasan_produk_pelanggan` FOREIGN KEY (`pelanggan_id`) REFERENCES `pelanggan` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `fk_ulasan_produk_transaksi` FOREIGN KEY (`transaksi_id`) REFERENCES `transaksi_penjualan` (`id`) ON DELETE CASCADE;

--
-- Ketidakleluasaan untuk tabel `voucher_ongkir_snapshot`
--
ALTER TABLE `voucher_ongkir_snapshot`
  ADD CONSTRAINT `fk_voucher_ongkir_snapshot` FOREIGN KEY (`transaksi_id`) REFERENCES `transaksi_penjualan` (`id`) ON DELETE CASCADE;

--
-- Ketidakleluasaan untuk tabel `voucher_redemption`
--
ALTER TABLE `voucher_redemption`
  ADD CONSTRAINT `fk_redemption_pelanggan` FOREIGN KEY (`pelanggan_id`) REFERENCES `pelanggan` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `fk_redemption_transaksi` FOREIGN KEY (`transaksi_id`) REFERENCES `transaksi_penjualan` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `fk_redemption_voucher` FOREIGN KEY (`voucher_id`) REFERENCES `voucher` (`id`) ON DELETE CASCADE;

--
-- Ketidakleluasaan untuk tabel `wishlist`
--
ALTER TABLE `wishlist`
  ADD CONSTRAINT `fk_wishlist_menu` FOREIGN KEY (`menu_id`) REFERENCES `menu` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `fk_wishlist_pelanggan` FOREIGN KEY (`pelanggan_id`) REFERENCES `pelanggan` (`id`) ON DELETE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
