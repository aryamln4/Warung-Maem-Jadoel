-- phpMyAdmin SQL Dump
-- version 5.2.3
-- https://www.phpmyadmin.net/
--
-- Host: sql102.infinityfree.com
-- Waktu pembuatan: 17 Des 2026 pada 02.57
-- Versi server: 11.8.10-MariaDB
-- Versi PHP: 8.4.28

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Basis data: `if0_42421873_maem_jadoel`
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
(1, 1, 'Rumah', 'Rehandra', '081275070345', 'https://maps.app.goo.gl/CVyUxG7HdrUi2xnF6?g_st=aw', 'Jl. Keramat, No.12', '002', '003', 'Cimato', 'Cijakung', 'Bekasi', 'Jawa Barat', '16214', NULL, NULL, NULL, 1, 1, '2026-12-13 12:48:54', '2026-12-14 03:37:13'),
(2, 6, 'Rumah', 'nazwa', '0897654321', 'https://maps.app.goo.gl/W91GsgtYaSQa49Z49', 'jl mawar', '001', '001', 'jatiwaringin', 'pondok gede', 'bekasi', 'Jawa Barat', '17411', NULL, NULL, NULL, 1, 1, '2026-12-16 04:34:30', '2026-12-16 04:34:30'),
(3, 5, 'Rumah', 'Nazwa dwi rahmawati', '085150575370', 'https://maps.app.goo.gl/MgfLJenBYEdd7kYh6?g_st=ac', 'Jl veteran', '5', '8', 'Ciderum', 'Caringin', 'Bogor', 'Jawa Barat', '16720', NULL, NULL, NULL, 1, 1, '2026-12-16 04:47:25', '2026-12-16 04:47:25'),
(4, 17, 'Rumah', 'Luna Shyfa', '081234567898', 'https://maps.app.goo.gl/NqVR49Us7gZqEXjE7?g_st=ic', 'bogor', '1', '2', 'klapa', 'klapa', 'Bogor', 'Jawa Barat', '12345', NULL, NULL, NULL, 1, 1, '2026-12-17 03:33:34', '2026-12-17 03:33:34'),
(5, 19, 'Rumah', 'Abelio alphonso dhewa loza', '085218964823', 'https://maps.app.goo.gl/nQuxkbYjBBC33TwJA?g_st=ac', 'Jl. Tengah No70', '016', '002', 'Pasar Rebo', 'Gedong', 'Pasar Rebo', 'Papua', '52484', NULL, NULL, NULL, 1, 1, '2026-12-17 03:45:32', '2026-12-17 03:45:32'),
(6, 25, 'Kantor', 'Agnie Damaiati', '81818860240', 'https://maps.app.goo.gl/aRAWpiMp5g5nfKGk9', 'Depok permai', '002', '008', 'Cilodong', 'Sukamaju', 'Depok', 'Jawa Barat', '66555', NULL, NULL, NULL, 1, 1, '2026-12-17 03:51:45', '2026-12-17 03:51:45'),
(7, 28, 'Rumah', 'raka', '081295984250', 'https://www.google.com/maps/place/6%C2%B026\'44.1%22S+106%C2%B052\'23.2%22E/@-6.4455836,106.8705414,17z/data=!3m1!4b1!4m4!3m3!8m2!3d-6.4455836!4d106.8731163?hl=en&entry=ttu&g_ep=EgoyMDI2MTIxNC4wIKXMDSoASAFQAw%3D%3D', 'Rawa Kebo', '3', '4', 'cimpaeun', 'tapos', 'Depok', 'jawa barat', '16459', NULL, NULL, NULL, 1, 1, '2026-12-17 04:24:15', '2026-12-17 04:24:15'),
(8, 29, 'Rumah', 'zaskia nazwa', '08123456789', 'https://maps.app.goo.gl/W91GsgtYaSQa49Z49', 'jl. melotot', '001', '002', 'jatiwar', 'pono', 'bekasi', 'Jawa barat', '14711', NULL, NULL, NULL, 1, 1, '2026-12-17 04:25:49', '2026-12-17 04:25:49');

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
  `stok_minimum` decimal(12,3) DEFAULT NULL,
  `satuan` enum('gram','kg','ml','liter','butir','pcs') NOT NULL,
  `archived_at` datetime DEFAULT NULL,
  `harga` decimal(14,2) NOT NULL DEFAULT 0.00,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data untuk tabel `bahan_baku`
--

INSERT INTO `bahan_baku` (`id`, `kode_produk`, `nama_bahan`, `tanggal_kadaluarsa`, `stok`, `stok_minimum`, `satuan`, `archived_at`, `harga`, `created_at`, `updated_at`) VALUES
(1, 'BB-D711ED23DEF1E041F13F4681', 'Telur', '2026-12-31', 106.000, NULL, 'butir', NULL, 1333.33, '2026-12-13 10:33:12', '2026-12-17 04:40:57'),
(2, 'BB-1BFEBCAE7D4DF929D035FA47', 'Mie', '2026-12-31', 29.000, NULL, 'pcs', NULL, 1600.00, '2026-12-14 04:30:33', '2026-12-17 05:15:46'),
(3, 'BB-96D1C56296C7371920333995', 'Kecap Asin', '2027-03-31', 435.000, NULL, 'ml', NULL, 50.00, '2026-12-14 04:32:07', '2026-12-17 04:55:58'),
(4, 'BB-C309176F50E49B2A8DBBB9E9', 'Bakso', '2027-02-22', 4.000, NULL, 'pcs', NULL, 1000.00, '2026-12-15 05:45:17', '2026-12-17 04:44:12'),
(5, 'BB-FA2A4911E28BA89FBBCA9032', 'Kwetiau', '2027-01-26', 579.000, NULL, 'gram', NULL, 16.00, '2026-12-15 05:48:42', '2026-12-17 05:43:39'),
(6, 'BB-F662C17FEC6FA826057258B8', 'Kerupuk', '2027-03-31', 3705.000, NULL, 'gram', NULL, 26.67, '2026-12-15 05:54:26', '2026-12-17 03:54:09'),
(7, 'BB-6CB02316D4C8B0B93B3C5550', 'Otak-otak', '2027-01-25', 33.000, NULL, 'pcs', NULL, 600.00, '2026-12-15 08:22:39', '2026-12-17 03:46:57'),
(8, 'BB-A3E4302555263B92C25D4E70', 'Sosis', '2027-01-31', 14.000, NULL, 'pcs', NULL, 1000.00, '2026-12-15 08:23:43', '2026-12-17 04:44:12'),
(9, 'BB-FF46BA2DCBC82D423E6F7A91', 'Batagor Kering', '2027-01-31', 2.000, NULL, 'pcs', NULL, 220.00, '2026-12-15 08:24:12', '2026-12-17 05:43:39'),
(10, 'BB-1F32FF38436A234602EA40B7', 'Lidah kering', '2027-01-31', 112.000, NULL, 'pcs', NULL, 320.00, '2026-12-15 08:29:44', '2026-12-17 05:43:39'),
(11, 'BB-C1C1AAFF346A437A98635A89', 'Sawi', '2026-12-17', 210.000, NULL, 'gram', NULL, 24.00, '2026-12-15 08:30:15', '2026-12-17 04:55:58'),
(12, 'BB-0CD377FF3CFD28261F47CBAD', 'Masako', '2027-01-31', 76.000, NULL, 'gram', NULL, 100.00, '2026-12-15 08:32:08', '2026-12-17 05:15:46'),
(13, 'BB-C46AF816D8BA93E5BB2DEDBA', 'Micin', '2027-02-28', 211.000, NULL, 'gram', NULL, 45.45, '2026-12-15 08:32:53', '2026-12-17 03:46:57'),
(14, 'BB-CBB1F9A725E93F44607DA6F2', 'Kecap manis', NULL, 310.000, NULL, 'ml', NULL, 44.44, '2026-12-15 08:33:19', '2026-12-17 05:15:46'),
(15, 'BB-49453FA207092C8104911BA2', 'Garam', '2027-01-31', 350.000, NULL, 'gram', NULL, 12.00, '2026-12-15 08:34:27', '2026-12-17 03:47:53'),
(16, 'BB-DE385E54368BD406D09BC612', 'Minyak bawang', '2027-02-28', 576.000, NULL, 'ml', NULL, 23.00, '2026-12-15 08:35:09', '2026-12-17 05:15:46'),
(17, 'BB-568B116C6D5FE07D157C961B', 'Minyak', '2027-02-28', 780.000, NULL, 'ml', NULL, 19.00, '2026-12-15 08:35:45', '2026-12-17 03:46:57'),
(18, 'BB-28DA595515483A39EF449152', 'Dada ayam', '2026-12-18', 370.000, NULL, 'gram', NULL, 44.00, '2026-12-15 08:36:09', '2026-12-17 05:15:46'),
(19, 'BB-8258EAEFB0D267782F602A9F', 'Kerupuk pangsit', '2027-02-28', 1010.000, NULL, 'gram', NULL, 30.00, '2026-12-15 08:36:46', '2026-12-17 05:15:46'),
(20, 'BB-1DC1C12039963D1B9047B552', 'Cabai merah kering', '2026-12-31', 395.000, NULL, 'gram', NULL, 80.00, '2026-12-15 08:37:17', '2026-12-17 04:40:57'),
(21, 'BB-5D28447014ADABE0050C2D0A', 'Cabai jablay', NULL, 546.000, NULL, 'gram', NULL, 40.00, '2026-12-15 08:37:45', '2026-12-17 04:55:58'),
(22, 'BB-23FEC6DB1D501297975C5CF9', 'Bumbu seblak', '2026-12-31', 970.000, NULL, 'gram', NULL, 41.00, '2026-12-15 08:38:42', '2026-12-16 15:27:41'),
(23, 'BB-F2056A007FA7C8977489D5D7', 'Kuah japlak', '2026-12-20', 1250.000, NULL, 'ml', NULL, 12.00, '2026-12-15 08:39:34', '2026-12-17 05:43:39'),
(24, 'BB-E5C17AA0A7BC539B1CEB25DC', 'Ayam kecap', '2026-12-20', 925.000, NULL, 'gram', NULL, 80.00, '2026-12-15 08:40:16', '2026-12-17 03:46:57'),
(25, 'BB-9C4583C2E5FA938E50BB92A8', 'Pangsit', '2026-12-24', 24.000, NULL, 'pcs', NULL, 566.67, '2026-12-15 08:40:49', '2026-12-17 04:55:58'),
(26, 'BB-25979E782DA1A316B353D185', 'Saos', '2026-12-31', 440.000, NULL, 'gram', NULL, 15.00, '2026-12-15 08:41:51', '2026-12-17 05:15:46'),
(27, 'BB-6ED70FEDC551F7F6A1C98018', 'Gula', '2027-02-28', 915.000, NULL, 'gram', NULL, 22.00, '2026-12-15 08:52:17', '2026-12-17 04:40:57'),
(28, 'BB-1EB8BA0462CA07ADF96DE087', 'Chili Oil', '2027-01-31', 980.000, NULL, 'gram', NULL, 32.00, '2026-12-15 14:47:14', '2026-12-17 05:15:46');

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
(1, 'Mengenal Seblak dan Beragam Variasi Isiannya', 'mengenal-seblak-dan-beragam-variasi-isiannya-1', 'Warung Maem Jadoel menyediakan beberapa pilihan seblak dengan bahan dasar seperti telur, sawi, kerupuk, batagor kering, lidah kering, dan kwetiau. Variasinya terdiri dari Seblak Original, Baso, Sosis, Basis, Otak-otak, Mie, dan Kombinasi. Setiap varian memiliki tambahan isian yang berbeda, sehingga pelanggan dapat mengenal pilihan menu seblak yang tersedia sebelum memesan.\r\n\r\nSeblak merupakan salah satu menu yang memiliki perpaduan rasa gurih dan pedas. Di Warung Maem Jadoel, seblak disajikan dengan kuah berbumbu yang menggunakan bawang putih, kencur, cabai merah, serta bumbu pelengkap lainnya.\r\n\r\nKeunikan seblak terletak pada pilihan isiannya yang beragam. Beberapa bahan yang digunakan antara lain kerupuk, telur, sawi, kwetiau, bakso, sosis, batagor kering, lidah kering, hingga otak-otak. Perpaduan bahan tersebut membuat setiap sajian memiliki tekstur dan rasa yang berbeda.\r\n\r\nWarung Maem Jadoel juga menyediakan beberapa variasi seblak, seperti seblak original, seblak baso, seblak sosis, seblak otak-otak, seblak basis dan seblak kombinasi. Dengan pilihan tersebut, pelanggan dapat memilih menu sesuai selera.\r\n\r\nBagi pencinta makanan berkuah dengan rasa gurih dan pedas, seblak bisa menjadi salah satu menu yang patut dicoba di Warung Maem Jadoel.', '2026-12-14', 'assets/uploads/blog/blog-905e0a3d97b38f4a7fd9ae9e.jpg', 1, '2026-12-14 15:14:06', '2026-12-16 09:04:25'),
(2, 'Japlak, Camila dengan Perbaduan Rasa Manis dan Asem', 'japlak-camila-dengan-perbaduan-rasa-manis-dan-asem-2', 'Japlak Warung Maem Jadoel menggunakan kuah berbahan air, gula merah, dan asam jawa, dengan isian batagor kering, lidah kering, serta kwetiau. Tersedia beberapa variasi, yaitu Japlak Original, Bakso, Sosis, Basis, dan Otak-otak. Perbedaan tiap variasi terletak pada tambahan isiannya.\r\n\r\nJaplak menjadi salah satu menu yang memiliki ciri khas tersendiri di Warung Maem Jadoel. Berbeda dari seblak yang menggunakan kuah berbumbu pedas, japlak memiliki perpaduan rasa manis dan asam dari kuah yang dibuat menggunakan gula merah dan asam jawa.\r\n\r\nMenu ini menggunakan beberapa bahan utama, seperti batagor kering, lidah kering, dan kwetiau. Perpaduan bahan tersebut disajikan bersama kuah sehingga menghasilkan kombinasi tekstur yang menarik.\r\n\r\nUntuk memberikan pilihan kepada pelanggan, japlak tersedia dalam beberapa variasi, yaitu japlak original, japlak bakso, japlak sosis, japlak basis dengan tambahan bakso dan sosis, serta japlak otak-otak.\r\n\r\nSetiap variasi memiliki tambahan isian yang berbeda, sehingga pelanggan dapat memilih sesuai dengan keinginan. Japlak bisa menjadi pilihan bagi pelanggan yang ingin mencoba olahan makanan dengan perpaduan rasa manis dan asam yang berbeda dari menu lainnya.', '2026-12-14', 'assets/uploads/blog/blog-51c7fe842e0af29785f687c5.jpg', 1, '2026-12-14 15:16:40', '2026-12-16 09:03:54'),
(3, 'Mie Jebew, Pilihan Menu bagi Pencinta Makanan Pedas', 'mie-jebew-pilihan-menu-bagi-pencinta-makanan-pedas-3', 'Katerogi	: Informasi Menu\r\nRingkasan 	: Olahan mie dengan bumbu pedas, ayam oseng, sayuran, dan kerupuk pangsit.\r\nDeskripsi 	: Mie Jebew disajikan dengan mie, sayur, kerupuk pangsit, dan ayam oseng. Bumbunya menggunakan saus hot, chili oil, Masako, kecap, serta minyak bawang. Perpaduan bahan tersebut menjadi ciri menu Mie Jebew yang dapat dikenali oleh pelanggan Warung Maem Jadoel.\r\n\r\nMie jebew menjadi salah satu pilihan menu mie di Warung Maem Jadoel. Menu ini cocok untuk pelanggan yang menyukai makanan dengan cita rasa pedas dan bumbu yang kuat.\r\nDalam penyajiannya, mie jebew menggunakan mie yang dipadukan dengan sayuran, ayam oseng, dan kerupuk pangsit. Bumbunya terdiri dari saus hot, chili oil, kecap, minyak bawang, serta bumbu pelengkap lainnya.\r\n\r\nPerpaduan bumbu tersebut memberikan karakter rasa pedas dan gurih pada sajian mie jebew. Tambahan ayam oseng dan kerupuk pangsit juga membuat menu ini memiliki kombinasi tekstur yang lebih beragam.\r\n\r\nBagi pelanggan yang menyukai olahan mie pedas, mie jebew dapat menjadi pilihan untuk menemani waktu makan. Menu ini menjadi salah satu sajian yang bisa dicoba ketika berkunjung atau memesan melalui Warung Maem Jadoel.', '2026-12-15', 'assets/uploads/blog/blog-2deb6627c593e9e9aad1fecd.jpg', 1, '2026-12-15 06:03:30', '2026-12-16 07:57:50');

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
(16, 25, 'ADMIN', 'Pesanan MJ-20261214-009 pembayaran telah dikonfirmasi. Pesanan diterima dan menunggu untuk mulai diproses.', '2026-12-15 20:34:39', '2026-12-14 19:11:23', '2026-12-14 12:11:23'),
(17, 25, 'ADMIN', 'Pesanan MJ-20261214-009 pesanan mulai diproses oleh warung.', '2026-12-15 20:34:39', '2026-12-14 19:11:28', '2026-12-14 12:11:28'),
(18, 25, 'ADMIN', 'Pesanan MJ-20261214-009 pesanan sudah siap disajikan.', '2026-12-15 20:34:39', '2026-12-14 19:11:35', '2026-12-14 12:11:35'),
(19, 25, 'ADMIN', 'Pesanan MJ-20261214-009 pesanan sudah disajikan ke meja.', '2026-12-15 20:34:39', '2026-12-14 19:11:40', '2026-12-14 12:11:40'),
(20, 25, 'ADMIN', 'Pesanan MJ-20261214-009 sudah selesai. Terima kasih sudah memesan di Warung Maem Jadoel.', '2026-12-15 20:34:39', '2026-12-14 19:11:46', '2026-12-14 12:11:46'),
(21, 31, 'PELANGGAN', 'HALLO', '2026-12-15 20:35:50', '2026-12-15 20:39:01', '2026-12-16 04:35:50'),
(22, 31, 'PELANGGAN', 'apakah pesanan saya masum', '2026-12-15 20:36:02', '2026-12-15 20:39:01', '2026-12-16 04:36:02'),
(23, 31, 'PELANGGAN', '?????', '2026-12-15 20:36:05', '2026-12-15 20:39:01', '2026-12-16 04:36:05'),
(24, 31, 'PELANGGAN', 'yang cepwt yaa', '2026-12-15 20:36:09', '2026-12-15 20:39:01', '2026-12-16 04:36:09'),
(25, 31, 'PELANGGAN', 'SAYA LAPAR', '2026-12-15 20:36:14', '2026-12-15 20:39:01', '2026-12-16 04:36:14'),
(26, 31, 'ADMIN', 'Pesanan MJ-20261215-001 pembayaran telah dikonfirmasi. Pesanan diterima dan menunggu untuk mulai diproses.', NULL, '2026-12-15 20:38:46', '2026-12-16 04:38:46'),
(27, 31, 'ADMIN', 'Pesanan sedang kami siapkan, ya.', NULL, '2026-12-15 20:39:10', '2026-12-16 04:39:10'),
(28, 32, 'ADMIN', 'Pesanan MJ-20261215-002 pembayaran telah dikonfirmasi. Pesanan diterima dan menunggu untuk mulai diproses.', '2026-12-15 20:41:20', '2026-12-15 20:39:33', '2026-12-16 04:39:33'),
(29, 31, 'ADMIN', 'Pesanan MJ-20261215-001 pesanan mulai diproses oleh warung.', NULL, '2026-12-15 20:40:11', '2026-12-16 04:40:11'),
(30, 32, 'ADMIN', 'Pesanan MJ-20261215-002 pesanan mulai diproses oleh warung.', '2026-12-15 20:41:20', '2026-12-15 20:40:28', '2026-12-16 04:40:28'),
(31, 32, 'ADMIN', 'Pesanan MJ-20261215-002 pesanan sudah siap diambil di Warung Maem Jadoel.', '2026-12-15 20:41:20', '2026-12-15 20:40:35', '2026-12-16 04:40:35'),
(32, 31, 'ADMIN', 'Pesanan MJ-20261215-001 pesanan sudah siap diantar.', NULL, '2026-12-15 20:40:45', '2026-12-16 04:40:45'),
(33, 32, 'ADMIN', 'Pesanan MJ-20261215-002 sudah selesai. Terima kasih sudah memesan di Warung Maem Jadoel.', '2026-12-15 20:41:20', '2026-12-15 20:40:55', '2026-12-16 04:40:55'),
(34, 31, 'ADMIN', 'Pesanan MJ-20261215-001 pesanan sudah dikirim.', NULL, '2026-12-15 20:41:09', '2026-12-16 04:41:09'),
(35, 31, 'ADMIN', 'Pesanan MJ-20261215-001 sudah selesai. Terima kasih sudah memesan di Warung Maem Jadoel.', NULL, '2026-12-15 20:41:20', '2026-12-16 04:41:20'),
(36, 42, 'ADMIN', 'Pesanan MJ-20261215-003 pembayaran telah dikonfirmasi. Pesanan diterima dan menunggu untuk mulai diproses.', NULL, '2026-12-15 20:46:30', '2026-12-16 04:46:30'),
(37, 42, 'ADMIN', 'Pesanan MJ-20261215-003 pesanan mulai diproses oleh warung.', NULL, '2026-12-15 20:46:40', '2026-12-16 04:46:40'),
(38, 42, 'ADMIN', 'Pesanan MJ-20261215-003 sudah selesai. Terima kasih sudah memesan di Warung Maem Jadoel.', NULL, '2026-12-15 20:46:49', '2026-12-16 04:46:49'),
(39, 46, 'ADMIN', 'Pesanan MJ-20261215-004 pembayaran telah dikonfirmasi. Pesanan diterima dan menunggu untuk mulai diproses.', '2026-12-15 20:48:54', '2026-12-15 20:48:47', '2026-12-16 04:48:47'),
(40, 46, 'PELANGGAN', 'Tolong pisahkan sambal.', '2026-12-15 20:49:01', '2026-12-15 20:51:03', '2026-12-16 04:49:01'),
(41, 46, 'ADMIN', 'Pesanan MJ-20261215-004 pesanan mulai diproses oleh warung.', '2026-12-15 20:51:25', '2026-12-15 20:49:26', '2026-12-16 04:49:26'),
(42, 46, 'ADMIN', 'Pesanan MJ-20261215-004 pesanan sudah siap diantar.', '2026-12-15 20:51:25', '2026-12-15 20:49:38', '2026-12-16 04:49:38'),
(43, 46, 'ADMIN', 'Pesanan MJ-20261215-004 pesanan sudah dikirim.', '2026-12-15 20:51:25', '2026-12-15 20:49:58', '2026-12-16 04:49:58'),
(44, 46, 'ADMIN', 'Pesanan MJ-20261215-004 sudah selesai. Terima kasih sudah memesan di Warung Maem Jadoel.', '2026-12-15 20:51:25', '2026-12-15 20:50:17', '2026-12-16 04:50:17'),
(45, 52, 'ADMIN', 'Pesanan MJ-20261215-005 pembayaran telah dikonfirmasi. Pesanan diterima dan menunggu untuk mulai diproses.', '2026-12-15 23:25:32', '2026-12-15 22:00:51', '2026-12-16 06:00:51'),
(46, 52, 'ADMIN', 'Pesanan MJ-20261215-005 pesanan mulai diproses oleh warung.', '2026-12-15 23:25:32', '2026-12-15 22:00:54', '2026-12-16 06:00:54'),
(47, 52, 'ADMIN', 'Pesanan MJ-20261215-005 pesanan sudah siap diambil di Warung Maem Jadoel.', '2026-12-15 23:25:32', '2026-12-15 22:00:56', '2026-12-16 06:00:56'),
(48, 52, 'ADMIN', 'Pesanan MJ-20261215-005 sudah selesai. Terima kasih sudah memesan di Warung Maem Jadoel.', '2026-12-15 23:25:32', '2026-12-15 22:00:59', '2026-12-16 06:00:59'),
(49, 57, 'ADMIN', 'Pesanan MJ-20261215-006 pembayaran telah dikonfirmasi. Pesanan diterima dan menunggu untuk mulai diproses.', NULL, '2026-12-15 22:22:02', '2026-12-16 06:22:02'),
(50, 57, 'ADMIN', 'Pesanan MJ-20261215-006 pesanan mulai diproses oleh warung.', NULL, '2026-12-15 22:22:04', '2026-12-16 06:22:04'),
(51, 57, 'ADMIN', 'Pesanan MJ-20261215-006 pesanan sudah siap diambil di Warung Maem Jadoel.', NULL, '2026-12-15 22:22:07', '2026-12-16 06:22:07'),
(52, 57, 'ADMIN', 'Pesanan MJ-20261215-006 sudah selesai. Terima kasih sudah memesan di Warung Maem Jadoel.', NULL, '2026-12-15 22:22:09', '2026-12-16 06:22:09'),
(53, 62, 'ADMIN', 'Pesanan MJ-20261215-007 telah dibatalkan. Silakan lihat informasi refund jika pembayaran QRIS sudah terverifikasi.', NULL, '2026-12-16 00:28:17', '2026-12-16 08:28:17'),
(54, 65, 'ADMIN', 'Pesanan MJ-20261216-001 pembayaran telah dikonfirmasi. Pesanan diterima dan menunggu untuk mulai diproses.', NULL, '2026-12-16 07:26:05', '2026-12-16 15:26:05'),
(55, 65, 'ADMIN', 'Pesanan MJ-20261216-001 pesanan mulai diproses oleh warung.', NULL, '2026-12-16 07:26:15', '2026-12-16 15:26:15'),
(56, 65, 'ADMIN', 'Pesanan MJ-20261216-001 pesanan sudah siap diambil di Warung Maem Jadoel.', NULL, '2026-12-16 07:26:21', '2026-12-16 15:26:21'),
(57, 65, 'ADMIN', 'Pesanan MJ-20261216-001 sudah selesai. Terima kasih sudah memesan di Warung Maem Jadoel.', NULL, '2026-12-16 07:26:31', '2026-12-16 15:26:31'),
(58, 70, 'ADMIN', 'Pesanan MJ-20261216-002 pembayaran telah dikonfirmasi. Pesanan diterima dan menunggu untuk mulai diproses.', NULL, '2026-12-16 07:28:14', '2026-12-16 15:28:14'),
(59, 70, 'ADMIN', 'Pesanan MJ-20261216-002 pesanan mulai diproses oleh warung.', NULL, '2026-12-16 07:28:23', '2026-12-16 15:28:23'),
(60, 70, 'ADMIN', 'Pesanan MJ-20261216-002 pesanan sudah siap diantar.', NULL, '2026-12-16 07:28:28', '2026-12-16 15:28:28'),
(61, 70, 'ADMIN', 'Pesanan MJ-20261216-002 pesanan sudah dikirim.', NULL, '2026-12-16 07:28:35', '2026-12-16 15:28:35'),
(62, 70, 'ADMIN', 'Pesanan MJ-20261216-002 sudah selesai. Terima kasih sudah memesan di Warung Maem Jadoel.', NULL, '2026-12-16 07:28:42', '2026-12-16 15:28:42'),
(63, 76, 'ADMIN', 'Pesanan MJ-20261216-003 pembayaran telah dikonfirmasi. Pesanan diterima dan menunggu untuk mulai diproses.', NULL, '2026-12-16 18:57:10', '2026-12-17 02:57:10'),
(64, 76, 'ADMIN', 'Pesanan MJ-20261216-003 pesanan mulai diproses oleh warung.', NULL, '2026-12-16 18:57:14', '2026-12-17 02:57:14'),
(65, 76, 'ADMIN', 'Pesanan MJ-20261216-003 pesanan sudah siap disajikan.', NULL, '2026-12-16 18:57:17', '2026-12-17 02:57:17'),
(66, 76, 'ADMIN', 'Pesanan MJ-20261216-003 sudah selesai. Terima kasih sudah memesan di Warung Maem Jadoel.', NULL, '2026-12-16 18:57:24', '2026-12-17 02:57:24'),
(67, 81, 'ADMIN', 'Pesanan MJ-20261216-004 pembayaran telah dikonfirmasi. Pesanan diterima dan menunggu untuk mulai diproses.', '2026-12-16 19:22:10', '2026-12-16 19:20:15', '2026-12-17 03:20:15'),
(68, 81, 'ADMIN', 'Jor ambil sendiri pesanannya', '2026-12-16 19:22:10', '2026-12-16 19:21:07', '2026-12-17 03:21:07'),
(69, 81, 'ADMIN', 'Pesanan MJ-20261216-004 pesanan mulai diproses oleh warung.', '2026-12-16 19:22:10', '2026-12-16 19:21:23', '2026-12-17 03:21:23'),
(70, 81, 'ADMIN', 'Pesanan MJ-20261216-004 pesanan sudah siap diambil di Warung Maem Jadoel.', '2026-12-16 19:22:10', '2026-12-16 19:21:25', '2026-12-17 03:21:25'),
(71, 81, 'ADMIN', 'Pesanan MJ-20261216-004 sudah selesai. Terima kasih sudah memesan di Warung Maem Jadoel.', '2026-12-16 19:23:23', '2026-12-16 19:22:28', '2026-12-17 03:22:28'),
(72, 81, 'PELANGGAN', 'Anterin besok', '2026-12-16 19:23:36', '2026-12-16 19:25:03', '2026-12-17 03:23:36'),
(73, 81, 'ADMIN', 'Ogah keburu basi', '2026-12-16 19:29:26', '2026-12-16 19:25:13', '2026-12-17 03:25:13'),
(74, 86, 'ADMIN', 'Pesanan MJ-20261216-005 pembayaran telah dikonfirmasi. Pesanan diterima dan menunggu untuk mulai diproses.', NULL, '2026-12-16 19:29:45', '2026-12-17 03:29:45'),
(75, 86, 'ADMIN', 'Pesanan MJ-20261216-005 pesanan mulai diproses oleh warung.', NULL, '2026-12-16 19:29:49', '2026-12-17 03:29:49'),
(76, 86, 'ADMIN', 'Pesanan MJ-20261216-005 pesanan sudah siap disajikan.', NULL, '2026-12-16 19:30:14', '2026-12-17 03:30:14'),
(77, 86, 'ADMIN', 'Udah siap tinggal di anter ke mejanya kiaa', NULL, '2026-12-16 19:30:42', '2026-12-17 03:30:42'),
(78, 90, 'ADMIN', 'Pesanan MJ-20261216-006 pembayaran telah dikonfirmasi. Pesanan diterima dan menunggu untuk mulai diproses.', NULL, '2026-12-16 19:31:02', '2026-12-17 03:31:02'),
(79, 86, 'ADMIN', 'Pesanan MJ-20261216-005 sudah selesai. Terima kasih sudah memesan di Warung Maem Jadoel.', NULL, '2026-12-16 19:31:06', '2026-12-17 03:31:06'),
(80, 90, 'ADMIN', 'Pesanan MJ-20261216-006 pesanan mulai diproses oleh warung.', NULL, '2026-12-16 19:31:11', '2026-12-17 03:31:11'),
(81, 90, 'ADMIN', 'Pesanan MJ-20261216-006 pesanan sudah siap diambil di Warung Maem Jadoel.', NULL, '2026-12-16 19:31:14', '2026-12-17 03:31:14'),
(82, 90, 'ADMIN', 'Ambil pesanannya yann, Udah jadi', NULL, '2026-12-16 19:31:56', '2026-12-17 03:31:56'),
(83, 90, 'ADMIN', 'Pesanan MJ-20261216-006 sudah selesai. Terima kasih sudah memesan di Warung Maem Jadoel.', NULL, '2026-12-16 19:32:06', '2026-12-17 03:32:06'),
(84, 96, 'ADMIN', 'Pesanan MJ-20261216-007 pembayaran telah dikonfirmasi. Pesanan diterima dan menunggu untuk mulai diproses.', NULL, '2026-12-16 19:39:41', '2026-12-17 03:39:41'),
(85, 96, 'ADMIN', 'Pesanan MJ-20261216-007 pesanan mulai diproses oleh warung.', NULL, '2026-12-16 19:39:44', '2026-12-17 03:39:44'),
(86, 96, 'ADMIN', 'Pesanan MJ-20261216-007 pesanan sudah siap disajikan.', NULL, '2026-12-16 19:39:47', '2026-12-17 03:39:47'),
(87, 96, 'ADMIN', 'Pesanan MJ-20261216-007 sudah selesai. Terima kasih sudah memesan di Warung Maem Jadoel.', NULL, '2026-12-16 19:39:49', '2026-12-17 03:39:49'),
(88, 101, 'ADMIN', 'Pesanan MJ-20261216-008 pembayaran telah dikonfirmasi. Pesanan diterima dan menunggu untuk mulai diproses.', NULL, '2026-12-16 19:46:31', '2026-12-17 03:46:31'),
(89, 102, 'ADMIN', 'Pesanan MJ-20261216-009 pembayaran telah dikonfirmasi. Pesanan diterima dan menunggu untuk mulai diproses.', NULL, '2026-12-16 19:46:35', '2026-12-17 03:46:35'),
(90, 101, 'ADMIN', 'Pesanan MJ-20261216-008 pesanan mulai diproses oleh warung.', NULL, '2026-12-16 19:46:38', '2026-12-17 03:46:38'),
(91, 102, 'ADMIN', 'Pesanan MJ-20261216-009 pesanan mulai diproses oleh warung.', NULL, '2026-12-16 19:46:40', '2026-12-17 03:46:40'),
(92, 102, 'ADMIN', 'Pesanan MJ-20261216-009 pesanan sudah siap disajikan.', NULL, '2026-12-16 19:46:44', '2026-12-17 03:46:44'),
(93, 101, 'ADMIN', 'Pesanan MJ-20261216-008 pesanan sudah siap diambil di Warung Maem Jadoel.', NULL, '2026-12-16 19:46:46', '2026-12-17 03:46:46'),
(94, 101, 'ADMIN', 'Pesanan MJ-20261216-008 sudah selesai. Terima kasih sudah memesan di Warung Maem Jadoel.', NULL, '2026-12-16 19:46:51', '2026-12-17 03:46:51'),
(95, 102, 'ADMIN', 'Pesanan MJ-20261216-009 sudah selesai. Terima kasih sudah memesan di Warung Maem Jadoel.', NULL, '2026-12-16 19:46:54', '2026-12-17 03:46:54'),
(96, 111, 'PELANGGAN', 'Pesanan saya sudah sampai mana?', '2026-12-16 19:47:24', '2026-12-16 19:47:58', '2026-12-17 03:47:24'),
(97, 111, 'ADMIN', 'Belum di proses bel', NULL, '2026-12-16 19:48:14', '2026-12-17 03:48:14'),
(98, 111, 'ADMIN', 'Pesanan MJ-20261216-010 pembayaran telah dikonfirmasi. Pesanan diterima dan menunggu untuk mulai diproses.', NULL, '2026-12-16 19:48:37', '2026-12-17 03:48:37'),
(99, 112, 'ADMIN', 'Pesanan MJ-20261216-011 pembayaran telah dikonfirmasi. Pesanan diterima dan menunggu untuk mulai diproses.', NULL, '2026-12-16 19:48:40', '2026-12-17 03:48:40'),
(100, 111, 'ADMIN', 'Pesanan MJ-20261216-010 pesanan mulai diproses oleh warung.', NULL, '2026-12-16 19:48:43', '2026-12-17 03:48:43'),
(101, 112, 'ADMIN', 'Pesanan MJ-20261216-011 pesanan mulai diproses oleh warung.', NULL, '2026-12-16 19:48:46', '2026-12-17 03:48:46'),
(102, 111, 'ADMIN', 'Pesanan MJ-20261216-010 pesanan sudah siap diantar.', NULL, '2026-12-16 19:48:49', '2026-12-17 03:48:49'),
(103, 112, 'ADMIN', 'Pesanan MJ-20261216-011 pesanan sudah siap diambil di Warung Maem Jadoel.', NULL, '2026-12-16 19:48:52', '2026-12-17 03:48:52'),
(104, 112, 'ADMIN', 'Pesanan MJ-20261216-011 sudah selesai. Terima kasih sudah memesan di Warung Maem Jadoel.', NULL, '2026-12-16 19:48:55', '2026-12-17 03:48:55'),
(105, 120, 'ADMIN', 'Pesanan MJ-20261216-012 pembayaran telah dikonfirmasi. Pesanan diterima dan menunggu untuk mulai diproses.', NULL, '2026-12-16 19:49:32', '2026-12-17 03:49:32'),
(106, 120, 'ADMIN', 'Pesanan MJ-20261216-012 pesanan mulai diproses oleh warung.', NULL, '2026-12-16 19:49:35', '2026-12-17 03:49:35'),
(107, 120, 'ADMIN', 'Pesanan MJ-20261216-012 pesanan sudah siap diambil di Warung Maem Jadoel.', NULL, '2026-12-16 19:49:38', '2026-12-17 03:49:38'),
(108, 120, 'ADMIN', 'Pesanan MJ-20261216-012 sudah selesai. Terima kasih sudah memesan di Warung Maem Jadoel.', NULL, '2026-12-16 19:49:41', '2026-12-17 03:49:41'),
(109, 111, 'ADMIN', 'Pesanan MJ-20261216-010 pesanan sudah dikirim. Penyedia pengiriman: gojek.', NULL, '2026-12-16 19:50:23', '2026-12-17 03:50:23'),
(110, 111, 'ADMIN', 'Pesanan MJ-20261216-010 sudah selesai. Terima kasih sudah memesan di Warung Maem Jadoel.', NULL, '2026-12-16 19:50:30', '2026-12-17 03:50:30'),
(111, 127, 'PELANGGAN', 'pokoknya yang enak', '2026-12-16 19:57:10', '2026-12-16 19:58:04', '2026-12-17 03:57:10'),
(112, 127, 'ADMIN', 'Pesanan MJ-20261216-013 pembayaran telah dikonfirmasi. Pesanan diterima dan menunggu untuk mulai diproses.', NULL, '2026-12-16 19:57:25', '2026-12-17 03:57:25'),
(113, 127, 'PELANGGAN', 'gratisin sambel ya kakk', '2026-12-16 19:57:27', '2026-12-16 19:58:04', '2026-12-17 03:57:27'),
(114, 127, 'ADMIN', 'Pesanan MJ-20261216-013 pesanan mulai diproses oleh warung.', NULL, '2026-12-16 19:57:54', '2026-12-17 03:57:54'),
(115, 127, 'ADMIN', 'Pesanan MJ-20261216-013 pesanan sudah siap diambil di Warung Maem Jadoel.', NULL, '2026-12-16 19:57:57', '2026-12-17 03:57:57'),
(116, 127, 'ADMIN', 'Pesanan MJ-20261216-013 sudah selesai. Terima kasih sudah memesan di Warung Maem Jadoel.', NULL, '2026-12-16 19:58:00', '2026-12-17 03:58:00'),
(117, 127, 'ADMIN', 'Tidak bisa gratis sambel, karena sudah disesuaikan takaran', NULL, '2026-12-16 19:58:28', '2026-12-17 03:58:28'),
(118, 132, 'ADMIN', 'Pesanan MJ-20261216-014 pembayaran telah dikonfirmasi. Pesanan diterima dan menunggu untuk mulai diproses.', NULL, '2026-12-16 20:05:14', '2026-12-17 04:05:14'),
(119, 132, 'ADMIN', 'Pesanan MJ-20261216-014 pesanan mulai diproses oleh warung.', NULL, '2026-12-16 20:05:22', '2026-12-17 04:05:22'),
(120, 132, 'ADMIN', 'Pesanan MJ-20261216-014 pesanan sudah siap disajikan.', NULL, '2026-12-16 20:05:25', '2026-12-17 04:05:25'),
(121, 132, 'ADMIN', 'Pesanan MJ-20261216-014 sudah selesai. Terima kasih sudah memesan di Warung Maem Jadoel.', NULL, '2026-12-16 20:05:28', '2026-12-17 04:05:28'),
(122, 137, 'PELANGGAN', 'Pesanan saya sudah sampai mana?', '2026-12-16 20:24:53', '2026-12-16 20:30:19', '2026-12-17 04:24:53'),
(123, 137, 'ADMIN', 'Pesanan MJ-20261216-015 pembayaran telah dikonfirmasi. Pesanan diterima dan menunggu untuk mulai diproses.', NULL, '2026-12-16 20:27:04', '2026-12-17 04:27:04'),
(124, 138, 'ADMIN', 'Pesanan MJ-20261216-016 pembayaran telah dikonfirmasi. Pesanan diterima dan menunggu untuk mulai diproses.', NULL, '2026-12-16 20:27:32', '2026-12-17 04:27:32'),
(125, 139, 'ADMIN', 'Pesanan MJ-20261216-017 pembayaran telah dikonfirmasi. Pesanan diterima dan menunggu untuk mulai diproses.', NULL, '2026-12-16 20:27:48', '2026-12-17 04:27:48'),
(126, 137, 'ADMIN', 'Pesanan MJ-20261216-015 pesanan mulai diproses oleh warung.', NULL, '2026-12-16 20:27:55', '2026-12-17 04:27:55'),
(127, 138, 'ADMIN', 'Pesanan MJ-20261216-016 pesanan mulai diproses oleh warung.', NULL, '2026-12-16 20:27:58', '2026-12-17 04:27:58'),
(128, 139, 'ADMIN', 'Pesanan MJ-20261216-017 pesanan mulai diproses oleh warung.', NULL, '2026-12-16 20:28:01', '2026-12-17 04:28:01'),
(129, 137, 'ADMIN', 'Pesanan MJ-20261216-015 pesanan sudah siap diambil di Warung Maem Jadoel.', NULL, '2026-12-16 20:28:08', '2026-12-17 04:28:08'),
(130, 138, 'ADMIN', 'Pesanan MJ-20261216-016 pesanan sudah siap diantar.', NULL, '2026-12-16 20:28:45', '2026-12-17 04:28:45');
INSERT INTO `chat_pesan` (`id`, `thread_id`, `pengirim`, `isi`, `dibaca_pelanggan_at`, `dibaca_admin_at`, `created_at`) VALUES
(131, 139, 'ADMIN', 'Pesanan MJ-20261216-017 pesanan sudah siap diantar.', NULL, '2026-12-16 20:28:48', '2026-12-17 04:28:48'),
(132, 137, 'ADMIN', 'Pesanan MJ-20261216-015 sudah selesai. Terima kasih sudah memesan di Warung Maem Jadoel.', NULL, '2026-12-16 20:28:52', '2026-12-17 04:28:52'),
(133, 138, 'ADMIN', 'Pesanan MJ-20261216-016 pesanan sudah dikirim. Penyedia pengiriman: lagi diantar. Lacak pesanan: https://maps.app.goo.gl/W91GsgtYaSQa49Z49', NULL, '2026-12-16 20:29:35', '2026-12-17 04:29:35'),
(134, 138, 'ADMIN', 'Pesanan MJ-20261216-016 sudah selesai. Terima kasih sudah memesan di Warung Maem Jadoel.', NULL, '2026-12-16 20:29:39', '2026-12-17 04:29:39'),
(135, 139, 'ADMIN', 'Pesanan MJ-20261216-017 pesanan sudah dikirim. Penyedia pengiriman: otw. Lacak pesanan: https://maps.app.goo.gl/W91GsgtYaSQa49Z49', NULL, '2026-12-16 20:29:48', '2026-12-17 04:29:48'),
(136, 152, 'ADMIN', 'Pesanan MJ-20261216-018 pembayaran telah dikonfirmasi. Pesanan diterima dan menunggu untuk mulai diproses.', NULL, '2026-12-16 20:29:59', '2026-12-17 04:29:59'),
(137, 152, 'ADMIN', 'Pesanan MJ-20261216-018 pesanan mulai diproses oleh warung.', NULL, '2026-12-16 20:30:02', '2026-12-17 04:30:02'),
(138, 152, 'ADMIN', 'Pesanan MJ-20261216-018 pesanan sudah siap disajikan.', NULL, '2026-12-16 20:30:05', '2026-12-17 04:30:05'),
(139, 139, 'ADMIN', 'Pesanan MJ-20261216-017 sudah selesai. Terima kasih sudah memesan di Warung Maem Jadoel.', NULL, '2026-12-16 20:30:09', '2026-12-17 04:30:09'),
(140, 152, 'ADMIN', 'Pesanan MJ-20261216-018 sudah selesai. Terima kasih sudah memesan di Warung Maem Jadoel.', NULL, '2026-12-16 20:30:11', '2026-12-17 04:30:11'),
(141, 159, 'ADMIN', 'Pesanan MJ-20261216-019 pembayaran telah dikonfirmasi. Pesanan diterima dan menunggu untuk mulai diproses.', NULL, '2026-12-16 21:00:29', '2026-12-17 05:00:29'),
(142, 160, 'ADMIN', 'Pesanan MJ-20261216-020 pembayaran telah dikonfirmasi. Pesanan diterima dan menunggu untuk mulai diproses.', NULL, '2026-12-16 21:00:33', '2026-12-17 05:00:33'),
(143, 161, 'ADMIN', 'Pesanan MJ-20261216-021 pembayaran telah dikonfirmasi. Pesanan diterima dan menunggu untuk mulai diproses.', NULL, '2026-12-16 21:00:36', '2026-12-17 05:00:36'),
(144, 159, 'ADMIN', 'Pesanan MJ-20261216-019 pesanan mulai diproses oleh warung.', NULL, '2026-12-16 21:00:38', '2026-12-17 05:00:38'),
(145, 160, 'ADMIN', 'Pesanan MJ-20261216-020 pesanan mulai diproses oleh warung.', NULL, '2026-12-16 21:00:41', '2026-12-17 05:00:41'),
(146, 161, 'ADMIN', 'Pesanan MJ-20261216-021 pesanan mulai diproses oleh warung.', NULL, '2026-12-16 21:00:43', '2026-12-17 05:00:43'),
(147, 159, 'ADMIN', 'Pesanan MJ-20261216-019 pesanan sudah siap disajikan.', NULL, '2026-12-16 21:00:48', '2026-12-17 05:00:48'),
(148, 160, 'ADMIN', 'Pesanan MJ-20261216-020 pesanan sudah siap disajikan.', NULL, '2026-12-16 21:00:50', '2026-12-17 05:00:50'),
(149, 161, 'ADMIN', 'Pesanan MJ-20261216-021 pesanan sudah siap diambil di Warung Maem Jadoel.', NULL, '2026-12-16 21:00:53', '2026-12-17 05:00:53'),
(150, 159, 'ADMIN', 'Pesanan MJ-20261216-019 sudah selesai. Terima kasih sudah memesan di Warung Maem Jadoel.', NULL, '2026-12-16 21:00:56', '2026-12-17 05:00:56'),
(151, 160, 'ADMIN', 'Pesanan MJ-20261216-020 sudah selesai. Terima kasih sudah memesan di Warung Maem Jadoel.', NULL, '2026-12-16 21:00:58', '2026-12-17 05:00:58'),
(152, 161, 'ADMIN', 'Pesanan MJ-20261216-021 sudah selesai. Terima kasih sudah memesan di Warung Maem Jadoel.', NULL, '2026-12-16 21:01:02', '2026-12-17 05:01:02'),
(153, 175, 'ADMIN', 'Pesanan MJ-20261216-023 pembayaran telah dikonfirmasi. Pesanan diterima dan menunggu untuk mulai diproses.', NULL, '2026-12-16 21:45:32', '2026-12-17 05:45:32'),
(154, 174, 'ADMIN', 'Pesanan MJ-20261216-022 pembayaran telah dikonfirmasi. Pesanan diterima dan menunggu untuk mulai diproses.', NULL, '2026-12-16 21:45:36', '2026-12-17 05:45:36'),
(155, 175, 'ADMIN', 'Pesanan MJ-20261216-023 pesanan mulai diproses oleh warung.', NULL, '2026-12-16 21:45:43', '2026-12-17 05:45:43'),
(156, 174, 'ADMIN', 'Pesanan MJ-20261216-022 pesanan mulai diproses oleh warung.', NULL, '2026-12-16 21:45:48', '2026-12-17 05:45:48'),
(157, 174, 'ADMIN', 'Pesanan MJ-20261216-022 pesanan sudah siap diambil di Warung Maem Jadoel.', NULL, '2026-12-16 21:45:55', '2026-12-17 05:45:55'),
(158, 175, 'ADMIN', 'Pesanan MJ-20261216-023 pesanan sudah siap disajikan.', NULL, '2026-12-16 21:46:09', '2026-12-17 05:46:09'),
(159, 174, 'ADMIN', 'Pesanan MJ-20261216-022 sudah selesai. Terima kasih sudah memesan di Warung Maem Jadoel.', NULL, '2026-12-16 21:46:14', '2026-12-17 05:46:14'),
(160, 175, 'ADMIN', 'Pesanan MJ-20261216-023 sudah selesai. Terima kasih sudah memesan di Warung Maem Jadoel.', NULL, '2026-12-16 21:46:19', '2026-12-17 05:46:19');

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
(25, 10, 1, 'AKTIF', '2026-12-14 19:11:46', '2026-12-14 11:53:53', '2026-12-14 12:11:46'),
(31, 11, 6, 'AKTIF', '2026-12-15 20:41:20', '2026-12-16 04:35:31', '2026-12-16 04:41:20'),
(32, 12, 7, 'AKTIF', '2026-12-15 20:40:55', '2026-12-16 04:38:42', '2026-12-16 04:40:55'),
(42, 13, 6, 'AKTIF', '2026-12-15 20:46:49', '2026-12-16 04:45:54', '2026-12-16 04:46:49'),
(46, 14, 5, 'AKTIF', '2026-12-15 20:50:17', '2026-12-16 04:47:53', '2026-12-16 04:50:17'),
(52, 15, 5, 'AKTIF', '2026-12-15 22:00:59', '2026-12-16 04:52:20', '2026-12-16 06:00:59'),
(57, 16, 1, 'AKTIF', '2026-12-15 22:22:09', '2026-12-16 06:21:44', '2026-12-16 06:22:09'),
(62, 17, 5, 'AKTIF', '2026-12-16 00:28:17', '2026-12-16 07:35:48', '2026-12-16 08:28:17'),
(65, 18, 5, 'AKTIF', '2026-12-16 07:26:31', '2026-12-16 15:25:33', '2026-12-16 15:26:31'),
(70, 19, 5, 'AKTIF', '2026-12-16 07:28:42', '2026-12-16 15:27:41', '2026-12-16 15:28:42'),
(76, 20, 10, 'AKTIF', '2026-12-16 18:57:24', '2026-12-17 02:52:11', '2026-12-17 02:57:24'),
(81, 21, 11, 'AKTIF', '2026-12-16 19:25:13', '2026-12-17 03:19:17', '2026-12-17 03:25:13'),
(86, 22, 12, 'AKTIF', '2026-12-16 19:31:06', '2026-12-17 03:27:27', '2026-12-17 03:31:06'),
(90, 27, 16, 'AKTIF', '2026-12-16 19:32:06', '2026-12-17 03:30:45', '2026-12-17 03:32:06'),
(96, 31, 15, 'AKTIF', '2026-12-16 19:39:49', '2026-12-17 03:37:31', '2026-12-17 03:39:49'),
(101, 36, 20, 'AKTIF', '2026-12-16 19:46:51', '2026-12-17 03:45:45', '2026-12-17 03:46:51'),
(102, 39, 18, 'AKTIF', '2026-12-16 19:46:54', '2026-12-17 03:46:30', '2026-12-17 03:46:54'),
(111, 40, 19, 'AKTIF', '2026-12-16 19:50:30', '2026-12-17 03:46:57', '2026-12-17 03:50:30'),
(112, 42, 21, 'AKTIF', '2026-12-16 19:48:55', '2026-12-17 03:47:31', '2026-12-17 03:48:55'),
(120, 44, 24, 'AKTIF', '2026-12-16 19:49:41', '2026-12-17 03:49:20', '2026-12-17 03:49:41'),
(127, 51, 26, 'AKTIF', '2026-12-16 19:58:28', '2026-12-17 03:56:45', '2026-12-17 03:58:28'),
(132, 52, 27, 'AKTIF', '2026-12-16 20:05:28', '2026-12-17 04:05:06', '2026-12-17 04:05:28'),
(137, 53, 29, 'AKTIF', '2026-12-16 20:28:52', '2026-12-17 04:24:39', '2026-12-17 04:28:52'),
(138, 54, 28, 'AKTIF', '2026-12-16 20:29:39', '2026-12-17 04:24:42', '2026-12-17 04:29:39'),
(139, 55, 29, 'AKTIF', '2026-12-16 20:30:09', '2026-12-17 04:26:16', '2026-12-17 04:30:09'),
(152, 56, 23, 'AKTIF', '2026-12-16 20:30:11', '2026-12-17 04:29:44', '2026-12-17 04:30:11'),
(159, 57, 31, 'AKTIF', '2026-12-16 21:00:56', '2026-12-17 04:40:57', '2026-12-17 05:00:56'),
(160, 62, 32, 'AKTIF', '2026-12-16 21:00:58', '2026-12-17 04:44:12', '2026-12-17 05:00:58'),
(161, 63, 33, 'AKTIF', '2026-12-16 21:01:02', '2026-12-17 04:55:58', '2026-12-17 05:01:02'),
(174, 71, 7, 'AKTIF', '2026-12-16 21:46:14', '2026-12-17 05:15:46', '2026-12-17 05:46:14'),
(175, 72, 34, 'AKTIF', '2026-12-16 21:46:19', '2026-12-17 05:43:39', '2026-12-17 05:46:19');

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
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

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
(11, 10, 1, 1, 11000.00, 11000.00, NULL, NULL, 0),
(12, 11, 11, 1, 10000.00, 10000.00, NULL, 0, 0),
(13, 12, 11, 1, 10000.00, 10000.00, NULL, 0, 0),
(14, 12, 9, 1, 7000.00, 7000.00, NULL, 0, 0),
(15, 13, 2, 10, 10000.00, 100000.00, NULL, 0, 0),
(16, 14, 1, 1, 11000.00, 11000.00, NULL, NULL, 0),
(17, 14, 14, 1, 10000.00, 10000.00, NULL, 0, 0),
(18, 15, 14, 1, 10000.00, 10000.00, NULL, 2, 0),
(19, 16, 8, 1, 14000.00, 14000.00, NULL, 0, 0),
(20, 17, 11, 1, 10000.00, 10000.00, NULL, 0, 0),
(21, 18, 12, 1, 12000.00, 12000.00, NULL, 0, 0),
(22, 19, 7, 1, 10000.00, 10000.00, NULL, 5, 0),
(23, 20, 11, 1, 10000.00, 10000.00, NULL, 1, 0),
(24, 21, 1, 1, 11000.00, 11000.00, NULL, NULL, 0),
(25, 22, 11, 1, 10000.00, 10000.00, NULL, 0, 0),
(30, 27, 11, 2, 10000.00, 20000.00, NULL, 0, 0),
(41, 31, 12, 1, 12000.00, 12000.00, NULL, 0, 0),
(50, 36, 9, 3, 7000.00, 21000.00, NULL, 0, 0),
(53, 39, 2, 2, 10000.00, 20000.00, NULL, 1, 0),
(54, 39, 12, 1, 12000.00, 12000.00, NULL, 0, 0),
(55, 40, 13, 1, 10000.00, 10000.00, NULL, 0, 0),
(56, 40, 2, 1, 10000.00, 10000.00, NULL, 0, 0),
(57, 40, 1, 1, 11000.00, 11000.00, NULL, NULL, 0),
(58, 40, 15, 1, 10000.00, 10000.00, NULL, 0, 0),
(60, 42, 2, 3, 10000.00, 30000.00, NULL, 2, 0),
(62, 44, 11, 1, 10000.00, 10000.00, NULL, 0, 0),
(74, 51, 11, 3, 10000.00, 30000.00, NULL, 0, 0),
(75, 52, 2, 1, 10000.00, 10000.00, NULL, 0, 0),
(76, 52, 14, 1, 10000.00, 10000.00, NULL, 5, 0),
(77, 53, 11, 5, 10000.00, 50000.00, NULL, 5, 0),
(78, 54, 12, 1, 12000.00, 12000.00, NULL, 0, 0),
(79, 55, 11, 1, 10000.00, 10000.00, NULL, 0, 0),
(80, 56, 2, 1, 10000.00, 10000.00, NULL, 1, 0),
(81, 57, 11, 1, 10000.00, 10000.00, NULL, 0, 0),
(86, 62, 12, 1, 12000.00, 12000.00, NULL, 0, 0),
(87, 63, 2, 2, 10000.00, 20000.00, NULL, 2, 0),
(88, 63, 16, 3, 13000.00, 39000.00, NULL, 0, 0),
(114, 71, 2, 1, 10000.00, 10000.00, NULL, 1, 0),
(115, 72, 9, 2, 7000.00, 14000.00, NULL, 1, 0);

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
(10, '2026-12-14', 11000.00, '2026-12-14 12:11:23'),
(11, '2026-12-16', 56000.00, '2026-12-16 04:38:46'),
(12, '2026-12-16', 17000.00, '2026-12-16 04:39:33'),
(13, '2026-12-16', 100000.00, '2026-12-16 04:46:30'),
(14, '2026-12-16', 31000.00, '2026-12-16 04:48:47'),
(15, '2026-12-16', 10000.00, '2026-12-16 06:00:51'),
(16, '2026-12-16', 14000.00, '2026-12-16 06:22:02'),
(18, '2026-12-16', 12000.00, '2026-12-16 15:26:05'),
(19, '2026-12-16', 20000.00, '2026-12-16 15:28:14'),
(20, '2026-12-17', 10000.00, '2026-12-17 02:57:10'),
(21, '2026-12-17', 11000.00, '2026-12-17 03:20:15'),
(22, '2026-12-17', 10000.00, '2026-12-17 03:29:45'),
(27, '2026-12-17', 20000.00, '2026-12-17 03:31:02'),
(31, '2026-12-17', 12000.00, '2026-12-17 03:39:41'),
(36, '2026-12-17', 21000.00, '2026-12-17 03:46:31'),
(39, '2026-12-17', 32000.00, '2026-12-17 03:46:35'),
(40, '2026-12-17', 87000.00, '2026-12-17 03:48:37'),
(42, '2026-12-17', 30000.00, '2026-12-17 03:48:40'),
(44, '2026-12-17', 10000.00, '2026-12-17 03:49:32'),
(51, '2026-12-17', 30000.00, '2026-12-17 03:57:25'),
(52, '2026-12-17', 20000.00, '2026-12-17 04:05:14'),
(53, '2026-12-17', 40000.00, '2026-12-17 04:27:04'),
(54, '2026-12-17', 22000.00, '2026-12-17 04:27:32'),
(55, '2026-12-17', 30000.00, '2026-12-17 04:27:48'),
(56, '2026-12-17', 10000.00, '2026-12-17 04:29:59'),
(57, '2026-12-17', 10000.00, '2026-12-17 05:00:29'),
(62, '2026-12-17', 12000.00, '2026-12-17 05:00:33'),
(63, '2026-12-17', 49000.00, '2026-12-17 05:00:36'),
(71, '2026-12-17', 10000.00, '2026-12-17 05:45:36'),
(72, '2026-12-17', 14000.00, '2026-12-17 05:45:32');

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
(19, 1, 'KELUAR', 1, '2026-12-14 18:53:53', 'Penjualan #10'),
(20, 2, 'MASUK', 10, '2026-12-14 18:32:44', 'Stok awal produk'),
(21, 3, 'MASUK', 10, '2026-12-14 18:44:47', 'Stok awal produk'),
(22, 4, 'MASUK', 10, '2026-12-14 18:51:17', 'Stok awal produk'),
(23, 5, 'MASUK', 10, '2026-12-14 18:52:12', 'Stok awal produk'),
(24, 6, 'MASUK', 10, '2026-12-14 18:53:26', 'Stok awal produk'),
(25, 7, 'MASUK', 10, '2026-12-14 18:54:04', 'Stok awal produk'),
(26, 8, 'MASUK', 10, '2026-12-14 18:55:24', 'Stok awal produk'),
(27, 9, 'MASUK', 10, '2026-12-14 18:58:28', 'Stok awal produk'),
(28, 10, 'MASUK', 10, '2026-12-14 18:59:14', 'Stok awal produk'),
(29, 11, 'MASUK', 10, '2026-12-14 19:00:07', 'Stok awal produk'),
(30, 12, 'MASUK', 10, '2026-12-14 19:01:04', 'Stok awal produk'),
(31, 13, 'MASUK', 10, '2026-12-14 19:02:31', 'Stok awal produk'),
(32, 14, 'MASUK', 10, '2026-12-14 19:03:37', 'Stok awal produk'),
(33, 15, 'MASUK', 10, '2026-12-14 19:04:20', 'Stok awal produk'),
(34, 16, 'MASUK', 10, '2026-12-14 19:05:16', 'Stok awal produk'),
(35, 11, 'KELUAR', 1, '2026-12-15 20:35:31', 'Penjualan #11'),
(36, 9, 'KELUAR', 1, '2026-12-15 20:38:42', 'Penjualan #12'),
(37, 11, 'KELUAR', 1, '2026-12-15 20:38:42', 'Penjualan #12'),
(38, 2, 'KELUAR', 10, '2026-12-15 20:45:54', 'Penjualan #13'),
(39, 1, 'KELUAR', 1, '2026-12-15 20:47:53', 'Penjualan #14'),
(40, 14, 'KELUAR', 1, '2026-12-15 20:47:53', 'Penjualan #14'),
(41, 14, 'KELUAR', 1, '2026-12-15 20:52:20', 'Penjualan #15'),
(42, 8, 'KELUAR', 1, '2026-12-15 22:21:44', 'Penjualan #16'),
(43, 11, 'KELUAR', 1, '2026-12-15 23:35:48', 'Penjualan #17'),
(44, 11, 'MASUK', 1, '2026-12-16 00:28:17', 'Pengembalian stok pembatalan #17'),
(45, 12, 'KELUAR', 1, '2026-12-16 07:25:33', 'Penjualan #18'),
(46, 7, 'KELUAR', 1, '2026-12-16 07:27:41', 'Penjualan #19'),
(47, 2, 'MASUK', 10, '2026-12-16 16:59:29', 'Penambahan stok produk: '),
(48, 14, 'MASUK', 10, '2026-12-16 18:11:05', 'Penambahan stok produk: '),
(49, 11, 'KELUAR', 1, '2026-12-16 18:52:10', 'Penjualan #20'),
(50, 1, 'KELUAR', 1, '2026-12-16 19:19:17', 'Penjualan #21'),
(51, 11, 'KELUAR', 1, '2026-12-16 19:27:27', 'Penjualan #22'),
(56, 11, 'KELUAR', 2, '2026-12-16 19:30:45', 'Penjualan #27'),
(57, 11, 'MASUK', 5, '2026-12-16 19:30:45', 'Penambahan stok produk: '),
(58, 12, 'MASUK', 11, '2026-12-16 19:30:55', 'Penambahan stok produk: '),
(63, 9, 'MASUK', 12, '2026-12-16 19:31:08', 'Penambahan stok produk: '),
(64, 11, 'MASUK', 11, '2026-12-16 19:31:31', 'Penambahan stok produk: '),
(69, 8, 'MASUK', 6, '2026-12-16 19:31:51', 'Penambahan stok produk: '),
(70, 13, 'MASUK', 15, '2026-12-16 19:32:14', 'Penambahan stok produk: '),
(71, 10, 'MASUK', 10, '2026-12-16 19:33:31', 'Penambahan stok produk: '),
(72, 2, 'MASUK', 6, '2026-12-16 19:33:44', 'Penambahan stok produk: '),
(75, 12, 'KELUAR', 1, '2026-12-16 19:37:31', 'Penjualan #31'),
(84, 9, 'KELUAR', 3, '2026-12-16 19:45:45', 'Penjualan #36'),
(87, 2, 'KELUAR', 2, '2026-12-16 19:46:30', 'Penjualan #39'),
(88, 12, 'KELUAR', 1, '2026-12-16 19:46:30', 'Penjualan #39'),
(89, 1, 'KELUAR', 1, '2026-12-16 19:46:57', 'Penjualan #40'),
(90, 2, 'KELUAR', 1, '2026-12-16 19:46:57', 'Penjualan #40'),
(91, 13, 'KELUAR', 1, '2026-12-16 19:46:57', 'Penjualan #40'),
(92, 15, 'KELUAR', 1, '2026-12-16 19:46:57', 'Penjualan #40'),
(94, 2, 'KELUAR', 3, '2026-12-16 19:47:31', 'Penjualan #42'),
(96, 11, 'KELUAR', 1, '2026-12-16 19:49:20', 'Penjualan #44'),
(107, 11, 'KELUAR', 3, '2026-12-16 19:56:45', 'Penjualan #51'),
(108, 2, 'KELUAR', 1, '2026-12-16 20:05:06', 'Penjualan #52'),
(109, 14, 'KELUAR', 1, '2026-12-16 20:05:06', 'Penjualan #52'),
(110, 11, 'KELUAR', 5, '2026-12-16 20:24:39', 'Penjualan #53'),
(111, 12, 'KELUAR', 1, '2026-12-16 20:24:42', 'Penjualan #54'),
(112, 11, 'KELUAR', 1, '2026-12-16 20:26:15', 'Penjualan #55'),
(113, 2, 'KELUAR', 1, '2026-12-16 20:29:44', 'Penjualan #56'),
(114, 11, 'KELUAR', 1, '2026-12-16 20:40:57', 'Penjualan #57'),
(119, 12, 'KELUAR', 1, '2026-12-16 20:44:12', 'Penjualan #62'),
(120, 2, 'KELUAR', 2, '2026-12-16 20:55:58', 'Penjualan #63'),
(121, 16, 'KELUAR', 3, '2026-12-16 20:55:58', 'Penjualan #63'),
(147, 2, 'KELUAR', 1, '2026-12-16 21:15:46', 'Penjualan #71'),
(148, 9, 'KELUAR', 2, '2026-12-16 21:43:39', 'Penjualan #72');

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
(19, 3, 'KELUAR', 5.000, 'Penjualan pesanan #10 (1 porsi)', '2026-12-14 11:53:53'),
(20, 4, 'MASUK', 25.000, 'Pembelian #4', '2026-12-15 05:45:17'),
(21, 5, 'MASUK', 750.000, 'Pembelian #5', '2026-12-15 05:48:42'),
(22, 6, 'MASUK', 750.000, 'Pembelian #6', '2026-12-15 05:54:26'),
(23, 7, 'MASUK', 20.000, 'Pembelian #7', '2026-12-15 08:22:39'),
(24, 8, 'MASUK', 20.000, 'Pembelian #8', '2026-12-15 08:23:43'),
(25, 9, 'MASUK', 100.000, 'Pembelian #9', '2026-12-15 08:24:12'),
(26, 10, 'MASUK', 75.000, 'Pembelian #10', '2026-12-15 08:29:44'),
(27, 11, 'MASUK', 250.000, 'Pembelian #11', '2026-12-15 08:30:15'),
(28, 12, 'MASUK', 100.000, 'Pembelian #12', '2026-12-15 08:32:08'),
(29, 13, 'MASUK', 220.000, 'Pembelian #13', '2026-12-15 08:32:53'),
(30, 14, 'MASUK', 225.000, 'Pembelian #14', '2026-12-15 08:33:19'),
(31, 15, 'MASUK', 100.000, 'Pembelian #15', '2026-12-15 08:34:27'),
(32, 16, 'MASUK', 1000.000, 'Pembelian #16', '2026-12-15 08:35:09'),
(33, 17, 'MASUK', 1000.000, 'Pembelian #17', '2026-12-15 08:35:45'),
(34, 18, 'MASUK', 500.000, 'Pembelian #18', '2026-12-15 08:36:09'),
(35, 19, 'MASUK', 250.000, 'Pembelian #19', '2026-12-15 08:36:46'),
(36, 20, 'MASUK', 250.000, 'Pembelian #20', '2026-12-15 08:37:17'),
(37, 21, 'MASUK', 100.000, 'Pembelian #21', '2026-12-15 08:37:45'),
(38, 22, 'MASUK', 1000.000, 'Pembelian #22', '2026-12-15 08:38:42'),
(39, 23, 'MASUK', 1000.000, 'Pembelian #23', '2026-12-15 08:39:34'),
(40, 24, 'MASUK', 500.000, 'Pembelian #24', '2026-12-15 08:40:16'),
(41, 25, 'MASUK', 60.000, 'Pembelian #25', '2026-12-15 08:40:49'),
(42, 26, 'MASUK', 1000.000, 'Pembelian #26', '2026-12-15 08:41:51'),
(43, 27, 'MASUK', 1000.000, 'Pembelian #27', '2026-12-15 08:52:17'),
(44, 28, 'MASUK', 1250.000, 'Pembelian #28', '2026-12-15 14:47:14'),
(45, 1, 'KELUAR', 1.000, 'Penjualan pesanan #11 (1 porsi)', '2026-12-16 04:35:31'),
(46, 4, 'KELUAR', 2.000, 'Penjualan pesanan #11 (1 porsi)', '2026-12-16 04:35:31'),
(47, 5, 'KELUAR', 8.000, 'Penjualan pesanan #11 (1 porsi)', '2026-12-16 04:35:31'),
(48, 9, 'KELUAR', 5.000, 'Penjualan pesanan #11 (1 porsi)', '2026-12-16 04:35:31'),
(49, 10, 'KELUAR', 1.000, 'Penjualan pesanan #11 (1 porsi)', '2026-12-16 04:35:31'),
(50, 12, 'KELUAR', 5.000, 'Penjualan pesanan #11 (1 porsi)', '2026-12-16 04:35:31'),
(51, 20, 'KELUAR', 5.000, 'Penjualan pesanan #11 (1 porsi)', '2026-12-16 04:35:31'),
(52, 23, 'KELUAR', 50.000, 'Penjualan pesanan #11 (1 porsi)', '2026-12-16 04:35:31'),
(53, 27, 'KELUAR', 5.000, 'Penjualan pesanan #11 (1 porsi)', '2026-12-16 04:35:31'),
(54, 5, 'KELUAR', 60.000, 'Penjualan pesanan #12 (1 porsi)', '2026-12-16 04:38:42'),
(55, 9, 'KELUAR', 10.000, 'Penjualan pesanan #12 (1 porsi)', '2026-12-16 04:38:42'),
(56, 10, 'KELUAR', 2.000, 'Penjualan pesanan #12 (1 porsi)', '2026-12-16 04:38:42'),
(57, 23, 'KELUAR', 75.000, 'Penjualan pesanan #12 (1 porsi)', '2026-12-16 04:38:42'),
(58, 1, 'KELUAR', 1.000, 'Penjualan pesanan #12 (1 porsi)', '2026-12-16 04:38:42'),
(59, 4, 'KELUAR', 2.000, 'Penjualan pesanan #12 (1 porsi)', '2026-12-16 04:38:42'),
(60, 5, 'KELUAR', 8.000, 'Penjualan pesanan #12 (1 porsi)', '2026-12-16 04:38:42'),
(61, 9, 'KELUAR', 5.000, 'Penjualan pesanan #12 (1 porsi)', '2026-12-16 04:38:42'),
(62, 10, 'KELUAR', 1.000, 'Penjualan pesanan #12 (1 porsi)', '2026-12-16 04:38:42'),
(63, 12, 'KELUAR', 5.000, 'Penjualan pesanan #12 (1 porsi)', '2026-12-16 04:38:42'),
(64, 20, 'KELUAR', 5.000, 'Penjualan pesanan #12 (1 porsi)', '2026-12-16 04:38:42'),
(65, 23, 'KELUAR', 50.000, 'Penjualan pesanan #12 (1 porsi)', '2026-12-16 04:38:42'),
(66, 27, 'KELUAR', 5.000, 'Penjualan pesanan #12 (1 porsi)', '2026-12-16 04:38:42'),
(67, 2, 'KELUAR', 10.000, 'Penjualan pesanan #13 (10 porsi)', '2026-12-16 04:45:54'),
(68, 12, 'KELUAR', 50.000, 'Penjualan pesanan #13 (10 porsi)', '2026-12-16 04:45:54'),
(69, 14, 'KELUAR', 50.000, 'Penjualan pesanan #13 (10 porsi)', '2026-12-16 04:45:54'),
(70, 16, 'KELUAR', 150.000, 'Penjualan pesanan #13 (10 porsi)', '2026-12-16 04:45:54'),
(71, 18, 'KELUAR', 300.000, 'Penjualan pesanan #13 (10 porsi)', '2026-12-16 04:45:54'),
(72, 19, 'KELUAR', 100.000, 'Penjualan pesanan #13 (10 porsi)', '2026-12-16 04:45:54'),
(73, 26, 'KELUAR', 200.000, 'Penjualan pesanan #13 (10 porsi)', '2026-12-16 04:45:54'),
(74, 28, 'KELUAR', 100.000, 'Penjualan pesanan #13 (10 porsi)', '2026-12-16 04:45:54'),
(75, 2, 'KELUAR', 1.000, 'Penjualan pesanan #14 (1 porsi)', '2026-12-16 04:47:53'),
(76, 3, 'KELUAR', 5.000, 'Penjualan pesanan #14 (1 porsi)', '2026-12-16 04:47:53'),
(77, 11, 'KELUAR', 5.000, 'Penjualan pesanan #14 (1 porsi)', '2026-12-16 04:47:53'),
(78, 13, 'KELUAR', 3.000, 'Penjualan pesanan #14 (1 porsi)', '2026-12-16 04:47:53'),
(79, 14, 'KELUAR', 5.000, 'Penjualan pesanan #14 (1 porsi)', '2026-12-16 04:47:53'),
(80, 16, 'KELUAR', 15.000, 'Penjualan pesanan #14 (1 porsi)', '2026-12-16 04:47:53'),
(81, 19, 'KELUAR', 10.000, 'Penjualan pesanan #14 (1 porsi)', '2026-12-16 04:47:53'),
(82, 21, 'KELUAR', 8.000, 'Penjualan pesanan #14 (1 porsi)', '2026-12-16 04:47:53'),
(83, 24, 'KELUAR', 25.000, 'Penjualan pesanan #14 (1 porsi)', '2026-12-16 04:47:53'),
(84, 26, 'KELUAR', 20.000, 'Penjualan pesanan #14 (1 porsi)', '2026-12-16 04:47:53'),
(85, 12, 'KELUAR', 3.000, 'Penjualan pesanan #14 (1 porsi)', '2026-12-16 04:47:53'),
(86, 14, 'KELUAR', 5.000, 'Penjualan pesanan #14 (1 porsi)', '2026-12-16 04:47:53'),
(87, 16, 'KELUAR', 10.000, 'Penjualan pesanan #14 (1 porsi)', '2026-12-16 04:47:53'),
(88, 25, 'KELUAR', 5.000, 'Penjualan pesanan #14 (1 porsi)', '2026-12-16 04:47:53'),
(89, 26, 'KELUAR', 20.000, 'Penjualan pesanan #14 (1 porsi)', '2026-12-16 04:47:53'),
(90, 28, 'KELUAR', 15.000, 'Penjualan pesanan #14 (1 porsi)', '2026-12-16 04:47:53'),
(91, 12, 'KELUAR', 3.000, 'Penjualan pesanan #15 (1 porsi)', '2026-12-16 04:52:20'),
(92, 14, 'KELUAR', 5.000, 'Penjualan pesanan #15 (1 porsi)', '2026-12-16 04:52:20'),
(93, 16, 'KELUAR', 10.000, 'Penjualan pesanan #15 (1 porsi)', '2026-12-16 04:52:20'),
(94, 25, 'KELUAR', 5.000, 'Penjualan pesanan #15 (1 porsi)', '2026-12-16 04:52:20'),
(95, 26, 'KELUAR', 20.000, 'Penjualan pesanan #15 (1 porsi)', '2026-12-16 04:52:20'),
(96, 28, 'KELUAR', 15.000, 'Penjualan pesanan #15 (1 porsi)', '2026-12-16 04:52:20'),
(97, 1, 'KELUAR', 1.000, 'Penjualan pesanan #16 (1 porsi)', '2026-12-16 06:21:44'),
(98, 4, 'KELUAR', 2.000, 'Penjualan pesanan #16 (1 porsi)', '2026-12-16 06:21:44'),
(99, 5, 'KELUAR', 10.000, 'Penjualan pesanan #16 (1 porsi)', '2026-12-16 06:21:44'),
(100, 6, 'KELUAR', 15.000, 'Penjualan pesanan #16 (1 porsi)', '2026-12-16 06:21:44'),
(101, 7, 'KELUAR', 1.000, 'Penjualan pesanan #16 (1 porsi)', '2026-12-16 06:21:44'),
(102, 8, 'KELUAR', 1.000, 'Penjualan pesanan #16 (1 porsi)', '2026-12-16 06:21:44'),
(103, 9, 'KELUAR', 5.000, 'Penjualan pesanan #16 (1 porsi)', '2026-12-16 06:21:44'),
(104, 10, 'KELUAR', 1.000, 'Penjualan pesanan #16 (1 porsi)', '2026-12-16 06:21:44'),
(105, 11, 'KELUAR', 5.000, 'Penjualan pesanan #16 (1 porsi)', '2026-12-16 06:21:44'),
(106, 12, 'KELUAR', 5.000, 'Penjualan pesanan #16 (1 porsi)', '2026-12-16 06:21:44'),
(107, 17, 'KELUAR', 10.000, 'Penjualan pesanan #16 (1 porsi)', '2026-12-16 06:21:44'),
(108, 20, 'KELUAR', 5.000, 'Penjualan pesanan #16 (1 porsi)', '2026-12-16 06:21:44'),
(109, 22, 'KELUAR', 15.000, 'Penjualan pesanan #16 (1 porsi)', '2026-12-16 06:21:44'),
(110, 25, 'KELUAR', 1.000, 'Penjualan pesanan #16 (1 porsi)', '2026-12-16 06:21:44'),
(111, 1, 'KELUAR', 1.000, 'Penjualan pesanan #17 (1 porsi)', '2026-12-16 07:35:48'),
(112, 4, 'KELUAR', 2.000, 'Penjualan pesanan #17 (1 porsi)', '2026-12-16 07:35:48'),
(113, 5, 'KELUAR', 8.000, 'Penjualan pesanan #17 (1 porsi)', '2026-12-16 07:35:48'),
(114, 9, 'KELUAR', 5.000, 'Penjualan pesanan #17 (1 porsi)', '2026-12-16 07:35:48'),
(115, 10, 'KELUAR', 1.000, 'Penjualan pesanan #17 (1 porsi)', '2026-12-16 07:35:48'),
(116, 12, 'KELUAR', 5.000, 'Penjualan pesanan #17 (1 porsi)', '2026-12-16 07:35:48'),
(117, 20, 'KELUAR', 5.000, 'Penjualan pesanan #17 (1 porsi)', '2026-12-16 07:35:48'),
(118, 23, 'KELUAR', 50.000, 'Penjualan pesanan #17 (1 porsi)', '2026-12-16 07:35:48'),
(119, 27, 'KELUAR', 5.000, 'Penjualan pesanan #17 (1 porsi)', '2026-12-16 07:35:48'),
(120, 1, 'MASUK', 1.000, 'Pembatalan pesanan #17 — pemulihan bahan', '2026-12-16 08:28:17'),
(121, 4, 'MASUK', 2.000, 'Pembatalan pesanan #17 — pemulihan bahan', '2026-12-16 08:28:17'),
(122, 5, 'MASUK', 8.000, 'Pembatalan pesanan #17 — pemulihan bahan', '2026-12-16 08:28:17'),
(123, 9, 'MASUK', 5.000, 'Pembatalan pesanan #17 — pemulihan bahan', '2026-12-16 08:28:17'),
(124, 10, 'MASUK', 1.000, 'Pembatalan pesanan #17 — pemulihan bahan', '2026-12-16 08:28:17'),
(125, 12, 'MASUK', 5.000, 'Pembatalan pesanan #17 — pemulihan bahan', '2026-12-16 08:28:17'),
(126, 20, 'MASUK', 5.000, 'Pembatalan pesanan #17 — pemulihan bahan', '2026-12-16 08:28:17'),
(127, 23, 'MASUK', 50.000, 'Pembatalan pesanan #17 — pemulihan bahan', '2026-12-16 08:28:17'),
(128, 27, 'MASUK', 5.000, 'Pembatalan pesanan #17 — pemulihan bahan', '2026-12-16 08:28:17'),
(129, 4, 'KELUAR', 2.000, 'Penjualan pesanan #18 (1 porsi)', '2026-12-16 15:25:33'),
(130, 5, 'KELUAR', 60.000, 'Penjualan pesanan #18 (1 porsi)', '2026-12-16 15:25:33'),
(131, 8, 'KELUAR', 1.000, 'Penjualan pesanan #18 (1 porsi)', '2026-12-16 15:25:33'),
(132, 9, 'KELUAR', 8.000, 'Penjualan pesanan #18 (1 porsi)', '2026-12-16 15:25:33'),
(133, 10, 'KELUAR', 1.000, 'Penjualan pesanan #18 (1 porsi)', '2026-12-16 15:25:33'),
(134, 23, 'KELUAR', 75.000, 'Penjualan pesanan #18 (1 porsi)', '2026-12-16 15:25:33'),
(135, 1, 'KELUAR', 1.000, 'Penjualan pesanan #19 (1 porsi)', '2026-12-16 15:27:41'),
(136, 5, 'KELUAR', 10.000, 'Penjualan pesanan #19 (1 porsi)', '2026-12-16 15:27:41'),
(137, 6, 'KELUAR', 30.000, 'Penjualan pesanan #19 (1 porsi)', '2026-12-16 15:27:41'),
(138, 7, 'KELUAR', 3.000, 'Penjualan pesanan #19 (1 porsi)', '2026-12-16 15:27:41'),
(139, 10, 'KELUAR', 1.000, 'Penjualan pesanan #19 (1 porsi)', '2026-12-16 15:27:41'),
(140, 11, 'KELUAR', 5.000, 'Penjualan pesanan #19 (1 porsi)', '2026-12-16 15:27:41'),
(141, 12, 'KELUAR', 5.000, 'Penjualan pesanan #19 (1 porsi)', '2026-12-16 15:27:41'),
(142, 17, 'KELUAR', 10.000, 'Penjualan pesanan #19 (1 porsi)', '2026-12-16 15:27:41'),
(143, 20, 'KELUAR', 10.000, 'Penjualan pesanan #19 (1 porsi)', '2026-12-16 15:27:41'),
(144, 22, 'KELUAR', 15.000, 'Penjualan pesanan #19 (1 porsi)', '2026-12-16 15:27:41'),
(145, 7, 'MASUK', 20.000, 'Pembelian #29', '2026-12-17 01:14:51'),
(146, 2, 'MASUK', 10.000, 'Pembelian #30', '2026-12-17 01:53:00'),
(147, 1, 'MASUK', 88.000, 'Pembelian #31', '2026-12-17 02:07:08'),
(148, 1, 'KELUAR', 1.000, 'Penjualan pesanan #20 (1 porsi)', '2026-12-17 02:52:10'),
(149, 4, 'KELUAR', 2.000, 'Penjualan pesanan #20 (1 porsi)', '2026-12-17 02:52:10'),
(150, 5, 'KELUAR', 8.000, 'Penjualan pesanan #20 (1 porsi)', '2026-12-17 02:52:10'),
(151, 9, 'KELUAR', 5.000, 'Penjualan pesanan #20 (1 porsi)', '2026-12-17 02:52:10'),
(152, 10, 'KELUAR', 1.000, 'Penjualan pesanan #20 (1 porsi)', '2026-12-17 02:52:10'),
(153, 12, 'KELUAR', 5.000, 'Penjualan pesanan #20 (1 porsi)', '2026-12-17 02:52:10'),
(154, 20, 'KELUAR', 5.000, 'Penjualan pesanan #20 (1 porsi)', '2026-12-17 02:52:11'),
(155, 23, 'KELUAR', 50.000, 'Penjualan pesanan #20 (1 porsi)', '2026-12-17 02:52:11'),
(156, 27, 'KELUAR', 5.000, 'Penjualan pesanan #20 (1 porsi)', '2026-12-17 02:52:11'),
(157, 2, 'KELUAR', 1.000, 'Penjualan pesanan #21 (1 porsi)', '2026-12-17 03:19:17'),
(158, 3, 'KELUAR', 5.000, 'Penjualan pesanan #21 (1 porsi)', '2026-12-17 03:19:17'),
(159, 11, 'KELUAR', 5.000, 'Penjualan pesanan #21 (1 porsi)', '2026-12-17 03:19:17'),
(160, 13, 'KELUAR', 3.000, 'Penjualan pesanan #21 (1 porsi)', '2026-12-17 03:19:17'),
(161, 14, 'KELUAR', 5.000, 'Penjualan pesanan #21 (1 porsi)', '2026-12-17 03:19:17'),
(162, 16, 'KELUAR', 15.000, 'Penjualan pesanan #21 (1 porsi)', '2026-12-17 03:19:17'),
(163, 19, 'KELUAR', 10.000, 'Penjualan pesanan #21 (1 porsi)', '2026-12-17 03:19:17'),
(164, 21, 'KELUAR', 8.000, 'Penjualan pesanan #21 (1 porsi)', '2026-12-17 03:19:17'),
(165, 24, 'KELUAR', 25.000, 'Penjualan pesanan #21 (1 porsi)', '2026-12-17 03:19:17'),
(166, 26, 'KELUAR', 20.000, 'Penjualan pesanan #21 (1 porsi)', '2026-12-17 03:19:17'),
(167, 1, 'KELUAR', 1.000, 'Penjualan pesanan #22 (1 porsi)', '2026-12-17 03:27:27'),
(168, 4, 'KELUAR', 2.000, 'Penjualan pesanan #22 (1 porsi)', '2026-12-17 03:27:27'),
(169, 5, 'KELUAR', 8.000, 'Penjualan pesanan #22 (1 porsi)', '2026-12-17 03:27:27'),
(170, 9, 'KELUAR', 5.000, 'Penjualan pesanan #22 (1 porsi)', '2026-12-17 03:27:27'),
(171, 10, 'KELUAR', 1.000, 'Penjualan pesanan #22 (1 porsi)', '2026-12-17 03:27:27'),
(172, 12, 'KELUAR', 5.000, 'Penjualan pesanan #22 (1 porsi)', '2026-12-17 03:27:27'),
(173, 20, 'KELUAR', 5.000, 'Penjualan pesanan #22 (1 porsi)', '2026-12-17 03:27:27'),
(174, 23, 'KELUAR', 50.000, 'Penjualan pesanan #22 (1 porsi)', '2026-12-17 03:27:27'),
(175, 27, 'KELUAR', 5.000, 'Penjualan pesanan #22 (1 porsi)', '2026-12-17 03:27:27'),
(196, 1, 'KELUAR', 2.000, 'Penjualan pesanan #27 (2 porsi)', '2026-12-17 03:30:45'),
(197, 4, 'KELUAR', 4.000, 'Penjualan pesanan #27 (2 porsi)', '2026-12-17 03:30:45'),
(198, 5, 'KELUAR', 16.000, 'Penjualan pesanan #27 (2 porsi)', '2026-12-17 03:30:45'),
(199, 9, 'KELUAR', 10.000, 'Penjualan pesanan #27 (2 porsi)', '2026-12-17 03:30:45'),
(200, 10, 'KELUAR', 2.000, 'Penjualan pesanan #27 (2 porsi)', '2026-12-17 03:30:45'),
(201, 12, 'KELUAR', 10.000, 'Penjualan pesanan #27 (2 porsi)', '2026-12-17 03:30:45'),
(202, 20, 'KELUAR', 10.000, 'Penjualan pesanan #27 (2 porsi)', '2026-12-17 03:30:45'),
(203, 23, 'KELUAR', 100.000, 'Penjualan pesanan #27 (2 porsi)', '2026-12-17 03:30:45'),
(204, 27, 'KELUAR', 10.000, 'Penjualan pesanan #27 (2 porsi)', '2026-12-17 03:30:45'),
(228, 4, 'KELUAR', 2.000, 'Penjualan pesanan #31 (1 porsi)', '2026-12-17 03:37:31'),
(229, 5, 'KELUAR', 60.000, 'Penjualan pesanan #31 (1 porsi)', '2026-12-17 03:37:31'),
(230, 8, 'KELUAR', 1.000, 'Penjualan pesanan #31 (1 porsi)', '2026-12-17 03:37:31'),
(231, 9, 'KELUAR', 8.000, 'Penjualan pesanan #31 (1 porsi)', '2026-12-17 03:37:31'),
(232, 10, 'KELUAR', 1.000, 'Penjualan pesanan #31 (1 porsi)', '2026-12-17 03:37:31'),
(233, 23, 'KELUAR', 75.000, 'Penjualan pesanan #31 (1 porsi)', '2026-12-17 03:37:31'),
(234, 24, 'MASUK', 500.000, 'Pembelian #32', '2026-12-17 03:38:41'),
(235, 4, 'MASUK', 25.000, 'Pembelian #33', '2026-12-17 03:40:28'),
(236, 9, 'MASUK', 100.000, 'Pembelian #34', '2026-12-17 03:42:24'),
(240, 21, 'MASUK', 500.000, 'Pembelian #35', '2026-12-17 03:45:07'),
(242, 5, 'KELUAR', 180.000, 'Penjualan pesanan #36 (3 porsi)', '2026-12-17 03:45:45'),
(243, 9, 'KELUAR', 30.000, 'Penjualan pesanan #36 (3 porsi)', '2026-12-17 03:45:45'),
(244, 10, 'KELUAR', 6.000, 'Penjualan pesanan #36 (3 porsi)', '2026-12-17 03:45:45'),
(245, 23, 'KELUAR', 225.000, 'Penjualan pesanan #36 (3 porsi)', '2026-12-17 03:45:45'),
(256, 12, 'MASUK', 100.000, 'Pembelian #36', '2026-12-17 03:46:21'),
(257, 2, 'KELUAR', 2.000, 'Penjualan pesanan #39 (2 porsi)', '2026-12-17 03:46:30'),
(258, 12, 'KELUAR', 10.000, 'Penjualan pesanan #39 (2 porsi)', '2026-12-17 03:46:30'),
(259, 14, 'KELUAR', 10.000, 'Penjualan pesanan #39 (2 porsi)', '2026-12-17 03:46:30'),
(260, 16, 'KELUAR', 30.000, 'Penjualan pesanan #39 (2 porsi)', '2026-12-17 03:46:30'),
(261, 18, 'KELUAR', 60.000, 'Penjualan pesanan #39 (2 porsi)', '2026-12-17 03:46:30'),
(262, 19, 'KELUAR', 20.000, 'Penjualan pesanan #39 (2 porsi)', '2026-12-17 03:46:30'),
(263, 26, 'KELUAR', 40.000, 'Penjualan pesanan #39 (2 porsi)', '2026-12-17 03:46:30'),
(264, 28, 'KELUAR', 20.000, 'Penjualan pesanan #39 (2 porsi)', '2026-12-17 03:46:30'),
(265, 4, 'KELUAR', 2.000, 'Penjualan pesanan #39 (1 porsi)', '2026-12-17 03:46:30'),
(266, 5, 'KELUAR', 60.000, 'Penjualan pesanan #39 (1 porsi)', '2026-12-17 03:46:30'),
(267, 8, 'KELUAR', 1.000, 'Penjualan pesanan #39 (1 porsi)', '2026-12-17 03:46:30'),
(268, 9, 'KELUAR', 8.000, 'Penjualan pesanan #39 (1 porsi)', '2026-12-17 03:46:30'),
(269, 10, 'KELUAR', 1.000, 'Penjualan pesanan #39 (1 porsi)', '2026-12-17 03:46:30'),
(270, 23, 'KELUAR', 75.000, 'Penjualan pesanan #39 (1 porsi)', '2026-12-17 03:46:30'),
(271, 2, 'KELUAR', 1.000, 'Penjualan pesanan #40 (1 porsi)', '2026-12-17 03:46:57'),
(272, 3, 'KELUAR', 5.000, 'Penjualan pesanan #40 (1 porsi)', '2026-12-17 03:46:57'),
(273, 11, 'KELUAR', 5.000, 'Penjualan pesanan #40 (1 porsi)', '2026-12-17 03:46:57'),
(274, 13, 'KELUAR', 3.000, 'Penjualan pesanan #40 (1 porsi)', '2026-12-17 03:46:57'),
(275, 14, 'KELUAR', 5.000, 'Penjualan pesanan #40 (1 porsi)', '2026-12-17 03:46:57'),
(276, 16, 'KELUAR', 15.000, 'Penjualan pesanan #40 (1 porsi)', '2026-12-17 03:46:57'),
(277, 19, 'KELUAR', 10.000, 'Penjualan pesanan #40 (1 porsi)', '2026-12-17 03:46:57'),
(278, 21, 'KELUAR', 8.000, 'Penjualan pesanan #40 (1 porsi)', '2026-12-17 03:46:57'),
(279, 24, 'KELUAR', 25.000, 'Penjualan pesanan #40 (1 porsi)', '2026-12-17 03:46:57'),
(280, 26, 'KELUAR', 20.000, 'Penjualan pesanan #40 (1 porsi)', '2026-12-17 03:46:57'),
(281, 2, 'KELUAR', 1.000, 'Penjualan pesanan #40 (1 porsi)', '2026-12-17 03:46:57'),
(282, 12, 'KELUAR', 5.000, 'Penjualan pesanan #40 (1 porsi)', '2026-12-17 03:46:57'),
(283, 14, 'KELUAR', 5.000, 'Penjualan pesanan #40 (1 porsi)', '2026-12-17 03:46:57'),
(284, 16, 'KELUAR', 15.000, 'Penjualan pesanan #40 (1 porsi)', '2026-12-17 03:46:57'),
(285, 18, 'KELUAR', 30.000, 'Penjualan pesanan #40 (1 porsi)', '2026-12-17 03:46:57'),
(286, 19, 'KELUAR', 10.000, 'Penjualan pesanan #40 (1 porsi)', '2026-12-17 03:46:57'),
(287, 26, 'KELUAR', 20.000, 'Penjualan pesanan #40 (1 porsi)', '2026-12-17 03:46:57'),
(288, 28, 'KELUAR', 10.000, 'Penjualan pesanan #40 (1 porsi)', '2026-12-17 03:46:57'),
(289, 1, 'KELUAR', 1.000, 'Penjualan pesanan #40 (1 porsi)', '2026-12-17 03:46:57'),
(290, 5, 'KELUAR', 60.000, 'Penjualan pesanan #40 (1 porsi)', '2026-12-17 03:46:57'),
(291, 7, 'KELUAR', 3.000, 'Penjualan pesanan #40 (1 porsi)', '2026-12-17 03:46:57'),
(292, 9, 'KELUAR', 8.000, 'Penjualan pesanan #40 (1 porsi)', '2026-12-17 03:46:57'),
(293, 10, 'KELUAR', 2.000, 'Penjualan pesanan #40 (1 porsi)', '2026-12-17 03:46:57'),
(294, 12, 'KELUAR', 3.000, 'Penjualan pesanan #40 (1 porsi)', '2026-12-17 03:46:57'),
(295, 20, 'KELUAR', 5.000, 'Penjualan pesanan #40 (1 porsi)', '2026-12-17 03:46:57'),
(296, 23, 'KELUAR', 75.000, 'Penjualan pesanan #40 (1 porsi)', '2026-12-17 03:46:57'),
(297, 12, 'KELUAR', 3.000, 'Penjualan pesanan #40 (1 porsi)', '2026-12-17 03:46:57'),
(298, 14, 'KELUAR', 5.000, 'Penjualan pesanan #40 (1 porsi)', '2026-12-17 03:46:57'),
(299, 16, 'KELUAR', 10.000, 'Penjualan pesanan #40 (1 porsi)', '2026-12-17 03:46:57'),
(300, 17, 'KELUAR', 200.000, 'Penjualan pesanan #40 (1 porsi)', '2026-12-17 03:46:57'),
(301, 25, 'KELUAR', 5.000, 'Penjualan pesanan #40 (1 porsi)', '2026-12-17 03:46:57');
INSERT INTO `kartu_stok_bahan` (`id`, `bahan_baku_id`, `jenis`, `jumlah`, `keterangan`, `tanggal`) VALUES
(302, 26, 'KELUAR', 20.000, 'Penjualan pesanan #40 (1 porsi)', '2026-12-17 03:46:57'),
(303, 28, 'KELUAR', 15.000, 'Penjualan pesanan #40 (1 porsi)', '2026-12-17 03:46:57'),
(308, 2, 'KELUAR', 3.000, 'Penjualan pesanan #42 (3 porsi)', '2026-12-17 03:47:31'),
(309, 12, 'KELUAR', 15.000, 'Penjualan pesanan #42 (3 porsi)', '2026-12-17 03:47:31'),
(310, 14, 'KELUAR', 15.000, 'Penjualan pesanan #42 (3 porsi)', '2026-12-17 03:47:31'),
(311, 16, 'KELUAR', 45.000, 'Penjualan pesanan #42 (3 porsi)', '2026-12-17 03:47:31'),
(312, 18, 'KELUAR', 90.000, 'Penjualan pesanan #42 (3 porsi)', '2026-12-17 03:47:31'),
(313, 19, 'KELUAR', 30.000, 'Penjualan pesanan #42 (3 porsi)', '2026-12-17 03:47:31'),
(314, 26, 'KELUAR', 60.000, 'Penjualan pesanan #42 (3 porsi)', '2026-12-17 03:47:31'),
(315, 28, 'KELUAR', 30.000, 'Penjualan pesanan #42 (3 porsi)', '2026-12-17 03:47:31'),
(316, 15, 'MASUK', 250.000, 'Pembelian #37', '2026-12-17 03:47:53'),
(321, 1, 'KELUAR', 1.000, 'Penjualan pesanan #44 (1 porsi)', '2026-12-17 03:49:20'),
(322, 4, 'KELUAR', 2.000, 'Penjualan pesanan #44 (1 porsi)', '2026-12-17 03:49:20'),
(323, 5, 'KELUAR', 8.000, 'Penjualan pesanan #44 (1 porsi)', '2026-12-17 03:49:20'),
(324, 9, 'KELUAR', 5.000, 'Penjualan pesanan #44 (1 porsi)', '2026-12-17 03:49:20'),
(325, 10, 'KELUAR', 1.000, 'Penjualan pesanan #44 (1 porsi)', '2026-12-17 03:49:20'),
(326, 12, 'KELUAR', 5.000, 'Penjualan pesanan #44 (1 porsi)', '2026-12-17 03:49:20'),
(327, 20, 'KELUAR', 5.000, 'Penjualan pesanan #44 (1 porsi)', '2026-12-17 03:49:20'),
(328, 23, 'KELUAR', 50.000, 'Penjualan pesanan #44 (1 porsi)', '2026-12-17 03:49:20'),
(329, 27, 'KELUAR', 5.000, 'Penjualan pesanan #44 (1 porsi)', '2026-12-17 03:49:20'),
(338, 20, 'MASUK', 250.000, 'Pembelian #38', '2026-12-17 03:51:03'),
(339, 18, 'MASUK', 500.000, 'Pembelian #39', '2026-12-17 03:51:47'),
(368, 14, 'MASUK', 225.000, 'Pembelian #40', '2026-12-17 03:52:40'),
(383, 6, 'MASUK', 3000.000, 'Pembelian #41', '2026-12-17 03:54:09'),
(384, 19, 'MASUK', 1000.000, 'Pembelian #42', '2026-12-17 03:54:50'),
(385, 23, 'MASUK', 2000.000, 'Pembelian #43', '2026-12-17 03:55:36'),
(386, 5, 'MASUK', 750.000, 'Pembelian #44', '2026-12-17 03:56:27'),
(387, 1, 'KELUAR', 3.000, 'Penjualan pesanan #51 (3 porsi)', '2026-12-17 03:56:45'),
(388, 4, 'KELUAR', 6.000, 'Penjualan pesanan #51 (3 porsi)', '2026-12-17 03:56:45'),
(389, 5, 'KELUAR', 24.000, 'Penjualan pesanan #51 (3 porsi)', '2026-12-17 03:56:45'),
(390, 9, 'KELUAR', 15.000, 'Penjualan pesanan #51 (3 porsi)', '2026-12-17 03:56:45'),
(391, 10, 'KELUAR', 3.000, 'Penjualan pesanan #51 (3 porsi)', '2026-12-17 03:56:45'),
(392, 12, 'KELUAR', 15.000, 'Penjualan pesanan #51 (3 porsi)', '2026-12-17 03:56:45'),
(393, 20, 'KELUAR', 15.000, 'Penjualan pesanan #51 (3 porsi)', '2026-12-17 03:56:45'),
(394, 23, 'KELUAR', 150.000, 'Penjualan pesanan #51 (3 porsi)', '2026-12-17 03:56:45'),
(395, 27, 'KELUAR', 15.000, 'Penjualan pesanan #51 (3 porsi)', '2026-12-17 03:56:45'),
(396, 10, 'MASUK', 75.000, 'Pembelian #45', '2026-12-17 03:56:51'),
(397, 12, 'MASUK', 100.000, 'Pembelian #46', '2026-12-17 03:57:18'),
(398, 2, 'MASUK', 30.000, 'Pembelian #47', '2026-12-17 03:57:52'),
(399, 1, 'MASUK', 18.000, 'Pembelian #48', '2026-12-17 03:58:37'),
(400, 2, 'KELUAR', 1.000, 'Penjualan pesanan #52 (1 porsi)', '2026-12-17 04:05:06'),
(401, 12, 'KELUAR', 5.000, 'Penjualan pesanan #52 (1 porsi)', '2026-12-17 04:05:06'),
(402, 14, 'KELUAR', 5.000, 'Penjualan pesanan #52 (1 porsi)', '2026-12-17 04:05:06'),
(403, 16, 'KELUAR', 15.000, 'Penjualan pesanan #52 (1 porsi)', '2026-12-17 04:05:06'),
(404, 18, 'KELUAR', 30.000, 'Penjualan pesanan #52 (1 porsi)', '2026-12-17 04:05:06'),
(405, 19, 'KELUAR', 10.000, 'Penjualan pesanan #52 (1 porsi)', '2026-12-17 04:05:06'),
(406, 26, 'KELUAR', 20.000, 'Penjualan pesanan #52 (1 porsi)', '2026-12-17 04:05:06'),
(407, 28, 'KELUAR', 10.000, 'Penjualan pesanan #52 (1 porsi)', '2026-12-17 04:05:06'),
(408, 12, 'KELUAR', 3.000, 'Penjualan pesanan #52 (1 porsi)', '2026-12-17 04:05:06'),
(409, 14, 'KELUAR', 5.000, 'Penjualan pesanan #52 (1 porsi)', '2026-12-17 04:05:06'),
(410, 16, 'KELUAR', 10.000, 'Penjualan pesanan #52 (1 porsi)', '2026-12-17 04:05:06'),
(411, 25, 'KELUAR', 5.000, 'Penjualan pesanan #52 (1 porsi)', '2026-12-17 04:05:06'),
(412, 26, 'KELUAR', 20.000, 'Penjualan pesanan #52 (1 porsi)', '2026-12-17 04:05:06'),
(413, 28, 'KELUAR', 15.000, 'Penjualan pesanan #52 (1 porsi)', '2026-12-17 04:05:06'),
(414, 1, 'KELUAR', 5.000, 'Penjualan pesanan #53 (5 porsi)', '2026-12-17 04:24:39'),
(415, 4, 'KELUAR', 10.000, 'Penjualan pesanan #53 (5 porsi)', '2026-12-17 04:24:39'),
(416, 5, 'KELUAR', 40.000, 'Penjualan pesanan #53 (5 porsi)', '2026-12-17 04:24:39'),
(417, 9, 'KELUAR', 25.000, 'Penjualan pesanan #53 (5 porsi)', '2026-12-17 04:24:39'),
(418, 10, 'KELUAR', 5.000, 'Penjualan pesanan #53 (5 porsi)', '2026-12-17 04:24:39'),
(419, 12, 'KELUAR', 25.000, 'Penjualan pesanan #53 (5 porsi)', '2026-12-17 04:24:39'),
(420, 20, 'KELUAR', 25.000, 'Penjualan pesanan #53 (5 porsi)', '2026-12-17 04:24:39'),
(421, 23, 'KELUAR', 250.000, 'Penjualan pesanan #53 (5 porsi)', '2026-12-17 04:24:39'),
(422, 27, 'KELUAR', 25.000, 'Penjualan pesanan #53 (5 porsi)', '2026-12-17 04:24:39'),
(423, 4, 'KELUAR', 2.000, 'Penjualan pesanan #54 (1 porsi)', '2026-12-17 04:24:42'),
(424, 5, 'KELUAR', 60.000, 'Penjualan pesanan #54 (1 porsi)', '2026-12-17 04:24:42'),
(425, 8, 'KELUAR', 1.000, 'Penjualan pesanan #54 (1 porsi)', '2026-12-17 04:24:42'),
(426, 9, 'KELUAR', 8.000, 'Penjualan pesanan #54 (1 porsi)', '2026-12-17 04:24:42'),
(427, 10, 'KELUAR', 1.000, 'Penjualan pesanan #54 (1 porsi)', '2026-12-17 04:24:42'),
(428, 23, 'KELUAR', 75.000, 'Penjualan pesanan #54 (1 porsi)', '2026-12-17 04:24:42'),
(429, 1, 'KELUAR', 1.000, 'Penjualan pesanan #55 (1 porsi)', '2026-12-17 04:26:15'),
(430, 4, 'KELUAR', 2.000, 'Penjualan pesanan #55 (1 porsi)', '2026-12-17 04:26:15'),
(431, 5, 'KELUAR', 8.000, 'Penjualan pesanan #55 (1 porsi)', '2026-12-17 04:26:15'),
(432, 9, 'KELUAR', 5.000, 'Penjualan pesanan #55 (1 porsi)', '2026-12-17 04:26:15'),
(433, 10, 'KELUAR', 1.000, 'Penjualan pesanan #55 (1 porsi)', '2026-12-17 04:26:16'),
(434, 12, 'KELUAR', 5.000, 'Penjualan pesanan #55 (1 porsi)', '2026-12-17 04:26:16'),
(435, 20, 'KELUAR', 5.000, 'Penjualan pesanan #55 (1 porsi)', '2026-12-17 04:26:16'),
(436, 23, 'KELUAR', 50.000, 'Penjualan pesanan #55 (1 porsi)', '2026-12-17 04:26:16'),
(437, 27, 'KELUAR', 5.000, 'Penjualan pesanan #55 (1 porsi)', '2026-12-17 04:26:16'),
(438, 2, 'KELUAR', 1.000, 'Penjualan pesanan #56 (1 porsi)', '2026-12-17 04:29:44'),
(439, 12, 'KELUAR', 5.000, 'Penjualan pesanan #56 (1 porsi)', '2026-12-17 04:29:44'),
(440, 14, 'KELUAR', 5.000, 'Penjualan pesanan #56 (1 porsi)', '2026-12-17 04:29:44'),
(441, 16, 'KELUAR', 15.000, 'Penjualan pesanan #56 (1 porsi)', '2026-12-17 04:29:44'),
(442, 18, 'KELUAR', 30.000, 'Penjualan pesanan #56 (1 porsi)', '2026-12-17 04:29:44'),
(443, 19, 'KELUAR', 10.000, 'Penjualan pesanan #56 (1 porsi)', '2026-12-17 04:29:44'),
(444, 26, 'KELUAR', 20.000, 'Penjualan pesanan #56 (1 porsi)', '2026-12-17 04:29:44'),
(445, 28, 'KELUAR', 10.000, 'Penjualan pesanan #56 (1 porsi)', '2026-12-17 04:29:44'),
(446, 1, 'KELUAR', 1.000, 'Penjualan pesanan #57 (1 porsi)', '2026-12-17 04:40:57'),
(447, 4, 'KELUAR', 2.000, 'Penjualan pesanan #57 (1 porsi)', '2026-12-17 04:40:57'),
(448, 5, 'KELUAR', 8.000, 'Penjualan pesanan #57 (1 porsi)', '2026-12-17 04:40:57'),
(449, 9, 'KELUAR', 5.000, 'Penjualan pesanan #57 (1 porsi)', '2026-12-17 04:40:57'),
(450, 10, 'KELUAR', 1.000, 'Penjualan pesanan #57 (1 porsi)', '2026-12-17 04:40:57'),
(451, 12, 'KELUAR', 5.000, 'Penjualan pesanan #57 (1 porsi)', '2026-12-17 04:40:57'),
(452, 20, 'KELUAR', 5.000, 'Penjualan pesanan #57 (1 porsi)', '2026-12-17 04:40:57'),
(453, 23, 'KELUAR', 50.000, 'Penjualan pesanan #57 (1 porsi)', '2026-12-17 04:40:57'),
(454, 27, 'KELUAR', 5.000, 'Penjualan pesanan #57 (1 porsi)', '2026-12-17 04:40:57'),
(455, 4, 'KELUAR', 2.000, 'Penjualan pesanan #62 (1 porsi)', '2026-12-17 04:44:12'),
(456, 5, 'KELUAR', 60.000, 'Penjualan pesanan #62 (1 porsi)', '2026-12-17 04:44:12'),
(457, 8, 'KELUAR', 1.000, 'Penjualan pesanan #62 (1 porsi)', '2026-12-17 04:44:12'),
(458, 9, 'KELUAR', 8.000, 'Penjualan pesanan #62 (1 porsi)', '2026-12-17 04:44:12'),
(459, 10, 'KELUAR', 1.000, 'Penjualan pesanan #62 (1 porsi)', '2026-12-17 04:44:12'),
(460, 23, 'KELUAR', 75.000, 'Penjualan pesanan #62 (1 porsi)', '2026-12-17 04:44:12'),
(461, 2, 'KELUAR', 2.000, 'Penjualan pesanan #63 (2 porsi)', '2026-12-17 04:55:58'),
(462, 12, 'KELUAR', 10.000, 'Penjualan pesanan #63 (2 porsi)', '2026-12-17 04:55:58'),
(463, 14, 'KELUAR', 10.000, 'Penjualan pesanan #63 (2 porsi)', '2026-12-17 04:55:58'),
(464, 16, 'KELUAR', 30.000, 'Penjualan pesanan #63 (2 porsi)', '2026-12-17 04:55:58'),
(465, 18, 'KELUAR', 60.000, 'Penjualan pesanan #63 (2 porsi)', '2026-12-17 04:55:58'),
(466, 19, 'KELUAR', 20.000, 'Penjualan pesanan #63 (2 porsi)', '2026-12-17 04:55:58'),
(467, 26, 'KELUAR', 40.000, 'Penjualan pesanan #63 (2 porsi)', '2026-12-17 04:55:58'),
(468, 28, 'KELUAR', 20.000, 'Penjualan pesanan #63 (2 porsi)', '2026-12-17 04:55:58'),
(469, 3, 'KELUAR', 15.000, 'Penjualan pesanan #63 (3 porsi)', '2026-12-17 04:55:58'),
(470, 5, 'KELUAR', 45.000, 'Penjualan pesanan #63 (3 porsi)', '2026-12-17 04:55:58'),
(471, 11, 'KELUAR', 15.000, 'Penjualan pesanan #63 (3 porsi)', '2026-12-17 04:55:58'),
(472, 12, 'KELUAR', 9.000, 'Penjualan pesanan #63 (3 porsi)', '2026-12-17 04:55:58'),
(473, 16, 'KELUAR', 24.000, 'Penjualan pesanan #63 (3 porsi)', '2026-12-17 04:55:58'),
(474, 21, 'KELUAR', 30.000, 'Penjualan pesanan #63 (3 porsi)', '2026-12-17 04:55:58'),
(475, 25, 'KELUAR', 15.000, 'Penjualan pesanan #63 (3 porsi)', '2026-12-17 04:55:58'),
(482, 2, 'KELUAR', 1.000, 'Penjualan pesanan #71 (1 porsi)', '2026-12-17 05:15:46'),
(483, 12, 'KELUAR', 5.000, 'Penjualan pesanan #71 (1 porsi)', '2026-12-17 05:15:46'),
(484, 14, 'KELUAR', 5.000, 'Penjualan pesanan #71 (1 porsi)', '2026-12-17 05:15:46'),
(485, 16, 'KELUAR', 15.000, 'Penjualan pesanan #71 (1 porsi)', '2026-12-17 05:15:46'),
(486, 18, 'KELUAR', 30.000, 'Penjualan pesanan #71 (1 porsi)', '2026-12-17 05:15:46'),
(487, 19, 'KELUAR', 10.000, 'Penjualan pesanan #71 (1 porsi)', '2026-12-17 05:15:46'),
(488, 26, 'KELUAR', 20.000, 'Penjualan pesanan #71 (1 porsi)', '2026-12-17 05:15:46'),
(489, 28, 'KELUAR', 10.000, 'Penjualan pesanan #71 (1 porsi)', '2026-12-17 05:15:46'),
(490, 5, 'KELUAR', 120.000, 'Penjualan pesanan #72 (2 porsi)', '2026-12-17 05:43:39'),
(491, 9, 'KELUAR', 20.000, 'Penjualan pesanan #72 (2 porsi)', '2026-12-17 05:43:39'),
(492, 10, 'KELUAR', 4.000, 'Penjualan pesanan #72 (2 porsi)', '2026-12-17 05:43:39'),
(493, 23, 'KELUAR', 150.000, 'Penjualan pesanan #72 (2 porsi)', '2026-12-17 05:43:39');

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
(6, 'Japlak'),
(1, 'Mie'),
(7, 'Pangsit'),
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
(1, 1, '2026-12-13 12:48:32'),
(2, 6, '2026-12-16 04:33:09'),
(3, 7, '2026-12-16 04:37:24'),
(4, 5, '2026-12-16 04:44:56'),
(5, 8, '2026-12-16 13:38:22'),
(6, 10, '2026-12-17 02:51:45'),
(7, 11, '2026-12-17 03:17:53'),
(8, 12, '2026-12-17 03:27:03'),
(9, 13, '2026-12-17 03:27:13'),
(10, 14, '2026-12-17 03:28:31'),
(11, 16, '2026-12-17 03:29:22'),
(12, 17, '2026-12-17 03:30:05'),
(13, 18, '2026-12-17 03:33:27'),
(14, 15, '2026-12-17 03:34:22'),
(15, 19, '2026-12-17 03:43:24'),
(16, 20, '2026-12-17 03:45:08'),
(17, 21, '2026-12-17 03:46:27'),
(18, 22, '2026-12-17 03:48:14'),
(19, 23, '2026-12-17 03:48:31'),
(20, 25, '2026-12-17 03:49:08'),
(21, 24, '2026-12-17 03:49:08'),
(22, 26, '2026-12-17 03:56:30'),
(23, 27, '2026-12-17 04:04:28'),
(24, 28, '2026-12-17 04:16:50'),
(25, 29, '2026-12-17 04:23:48'),
(26, 30, '2026-12-17 04:37:06'),
(27, 31, '2026-12-17 04:40:35'),
(28, 32, '2026-12-17 04:42:39'),
(29, 33, '2026-12-17 04:55:07'),
(30, 34, '2026-12-17 05:43:21'),
(31, 35, '2026-12-17 06:24:12');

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
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

--
-- Dumping data untuk tabel `keranjang_item`
--

INSERT INTO `keranjang_item` (`id`, `keranjang_id`, `menu_id`, `topping_id`, `level_pedas`, `qty`, `created_at`, `updated_at`) VALUES
(10, 5, 1, 2, NULL, 4, '2026-12-16 13:38:22', '2026-12-16 13:38:22'),
(16, 9, 11, NULL, 0, 7, '2026-12-17 03:27:13', '2026-12-17 03:27:13'),
(17, 10, 11, NULL, 5, 5, '2026-12-17 03:28:31', '2026-12-17 03:28:31'),
(19, 12, 15, NULL, 0, 2, '2026-12-17 03:30:05', '2026-12-17 03:30:21'),
(20, 12, 11, NULL, 0, 1, '2026-12-17 03:30:13', '2026-12-17 03:30:13'),
(21, 12, 12, NULL, 0, 1, '2026-12-17 03:30:17', '2026-12-17 03:30:17'),
(22, 12, 8, NULL, 0, 1, '2026-12-17 03:30:28', '2026-12-17 03:30:28'),
(37, 18, 9, NULL, 5, 3, '2026-12-17 03:48:26', '2026-12-17 03:48:26'),
(39, 18, 2, NULL, 5, 5, '2026-12-17 03:48:44', '2026-12-17 03:48:44'),
(40, 20, 11, NULL, 0, 1, '2026-12-17 03:49:08', '2026-12-17 03:49:08'),
(42, 20, 12, NULL, 0, 1, '2026-12-17 03:49:11', '2026-12-17 03:49:11'),
(49, 26, 8, NULL, 5, 1, '2026-12-17 04:37:06', '2026-12-17 04:37:06'),
(50, 26, 4, 2, 1, 1, '2026-12-17 04:37:34', '2026-12-17 04:37:34'),
(62, 31, 12, NULL, 0, 16, '2026-12-17 06:24:12', '2026-12-17 06:24:12');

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
(5, '2026-12-14', 'PENGELUARAN', 'OPERASIONAL', 'Listrik', 150000.00, NULL, NULL, 'admin', '2026-12-14 09:59:06'),
(6, '2026-12-15', 'PENGELUARAN', 'OPERASIONAL', 'Bahan Baku', 25000.00, 'Pembelian Bakso 25 pcs — Stok awal bahan baru', 'PEMBELIAN-BAHAN#4', 'admin', '2026-12-15 05:45:17'),
(7, '2026-12-15', 'PENGELUARAN', 'OPERASIONAL', 'Bahan Baku', 12000.00, 'Pembelian Kwetiau 750 gram — Stok awal bahan baru', 'PEMBELIAN-BAHAN#5', 'admin', '2026-12-15 05:48:42'),
(8, '2026-12-15', 'PENGELUARAN', 'OPERASIONAL', 'Bahan Baku', 21000.00, 'Pembelian Kerupuk 750 gram — Stok awal bahan baru', 'PEMBELIAN-BAHAN#6', 'admin', '2026-12-15 05:54:26'),
(9, '2026-12-15', 'PENGELUARAN', 'OPERASIONAL', 'Bahan Baku', 14000.00, 'Pembelian Otak-otak 20 pcs — Stok awal bahan baru', 'PEMBELIAN-BAHAN#7', 'admin', '2026-12-15 08:22:39'),
(10, '2026-12-15', 'PENGELUARAN', 'OPERASIONAL', 'Bahan Baku', 20000.00, 'Pembelian Sosis 20 pcs — Stok awal bahan baru', 'PEMBELIAN-BAHAN#8', 'admin', '2026-12-15 08:23:43'),
(11, '2026-12-15', 'PENGELUARAN', 'OPERASIONAL', 'Bahan Baku', 20000.00, 'Pembelian Batagor Kering 100 pcs — Stok awal bahan baru', 'PEMBELIAN-BAHAN#9', 'admin', '2026-12-15 08:24:12'),
(12, '2026-12-15', 'PENGELUARAN', 'OPERASIONAL', 'Bahan Baku', 24000.00, 'Pembelian Lidah kering 75 pcs — Stok awal bahan baru', 'PEMBELIAN-BAHAN#10', 'admin', '2026-12-15 08:29:44'),
(13, '2026-12-15', 'PENGELUARAN', 'OPERASIONAL', 'Bahan Baku', 6000.00, 'Pembelian Sawi 250 gram — Stok awal bahan baru', 'PEMBELIAN-BAHAN#11', 'admin', '2026-12-15 08:30:15'),
(14, '2026-12-15', 'PENGELUARAN', 'OPERASIONAL', 'Bahan Baku', 10000.00, 'Pembelian Masako 100 gram — Stok awal bahan baru', 'PEMBELIAN-BAHAN#12', 'admin', '2026-12-15 08:32:08'),
(15, '2026-12-15', 'PENGELUARAN', 'OPERASIONAL', 'Bahan Baku', 10000.00, 'Pembelian Micin 220 gram — Stok awal bahan baru', 'PEMBELIAN-BAHAN#13', 'admin', '2026-12-15 08:32:53'),
(16, '2026-12-15', 'PENGELUARAN', 'OPERASIONAL', 'Bahan Baku', 10000.00, 'Pembelian Kecap manis 225 ml — Stok awal bahan baru', 'PEMBELIAN-BAHAN#14', 'admin', '2026-12-15 08:33:19'),
(17, '2026-12-15', 'PENGELUARAN', 'OPERASIONAL', 'Bahan Baku', 3000.00, 'Pembelian Garam 100 gram — Stok awal bahan baru', 'PEMBELIAN-BAHAN#15', 'admin', '2026-12-15 08:34:27'),
(18, '2026-12-15', 'PENGELUARAN', 'OPERASIONAL', 'Bahan Baku', 23000.00, 'Pembelian Minyak bawang 1000 ml — Stok awal bahan baru', 'PEMBELIAN-BAHAN#16', 'admin', '2026-12-15 08:35:09'),
(19, '2026-12-15', 'PENGELUARAN', 'OPERASIONAL', 'Bahan Baku', 19000.00, 'Pembelian Minyak 1000 ml — Stok awal bahan baru', 'PEMBELIAN-BAHAN#17', 'admin', '2026-12-15 08:35:45'),
(20, '2026-12-15', 'PENGELUARAN', 'OPERASIONAL', 'Bahan Baku', 21000.00, 'Pembelian Dada ayam 500 gram — Stok awal bahan baru', 'PEMBELIAN-BAHAN#18', 'admin', '2026-12-15 08:36:09'),
(21, '2026-12-15', 'PENGELUARAN', 'OPERASIONAL', 'Bahan Baku', 15000.00, 'Pembelian Kerupuk pangsit 250 gram — Stok awal bahan baru', 'PEMBELIAN-BAHAN#19', 'admin', '2026-12-15 08:36:46'),
(22, '2026-12-15', 'PENGELUARAN', 'OPERASIONAL', 'Bahan Baku', 20000.00, 'Pembelian Cabai merah kering 250 gram — Stok awal bahan baru', 'PEMBELIAN-BAHAN#20', 'admin', '2026-12-15 08:37:17'),
(23, '2026-12-15', 'PENGELUARAN', 'OPERASIONAL', 'Bahan Baku', 12000.00, 'Pembelian Cabai jablay 100 gram — Stok awal bahan baru', 'PEMBELIAN-BAHAN#21', 'admin', '2026-12-15 08:37:45'),
(24, '2026-12-15', 'PENGELUARAN', 'OPERASIONAL', 'Bahan Baku', 41000.00, 'Pembelian Bumbu seblak 1000 gram — Stok awal bahan baru', 'PEMBELIAN-BAHAN#22', 'admin', '2026-12-15 08:38:42'),
(25, '2026-12-15', 'PENGELUARAN', 'OPERASIONAL', 'Bahan Baku', 10000.00, 'Pembelian Kuah japlak 1000 ml — Stok awal bahan baru', 'PEMBELIAN-BAHAN#23', 'admin', '2026-12-15 08:39:34'),
(26, '2026-12-15', 'PENGELUARAN', 'OPERASIONAL', 'Bahan Baku', 35000.00, 'Pembelian Ayam kecap 500 gram — Stok awal bahan baru', 'PEMBELIAN-BAHAN#24', 'admin', '2026-12-15 08:40:16'),
(27, '2026-12-15', 'PENGELUARAN', 'OPERASIONAL', 'Bahan Baku', 34000.00, 'Pembelian Pangsit 60 pcs — Stok awal bahan baru', 'PEMBELIAN-BAHAN#25', 'admin', '2026-12-15 08:40:49'),
(28, '2026-12-15', 'PENGELUARAN', 'OPERASIONAL', 'Bahan Baku', 15000.00, 'Pembelian Saos 1000 gram — Stok awal bahan baru', 'PEMBELIAN-BAHAN#26', 'admin', '2026-12-15 08:41:51'),
(29, '2026-12-15', 'PENGELUARAN', 'OPERASIONAL', 'Bahan Baku', 22000.00, 'Pembelian Gula 1000 gram — Stok awal bahan baru', 'PEMBELIAN-BAHAN#27', 'admin', '2026-12-15 08:52:17'),
(30, '2026-12-15', 'PENGELUARAN', 'OPERASIONAL', 'Bahan Baku', 40000.00, 'Pembelian Chili Oil 1250 gram — Stok awal bahan baru', 'PEMBELIAN-BAHAN#28', 'admin', '2026-12-15 14:47:14'),
(31, '2026-12-16', 'PENGELUARAN', 'OPERASIONAL', 'Kemasan', 20000.00, 'styrofoam bubur', NULL, 'admin', '2026-12-16 07:54:03'),
(32, '2026-12-16', 'PENGELUARAN', 'OPERASIONAL', 'Kemasan', 20000.00, 'styrofoam mangkok', NULL, 'admin', '2026-12-16 15:21:57'),
(33, '2026-12-16', 'PENGELUARAN', 'OPERASIONAL', 'Kemasan', 20000.00, 'styrofoam mie', NULL, 'admin', '2026-12-16 15:22:14'),
(34, '2026-12-16', 'PENGELUARAN', 'OPERASIONAL', 'Kemasan', 13000.00, 'Sumpit', NULL, 'admin', '2026-12-16 15:22:35'),
(35, '2026-12-16', 'PENGELUARAN', 'OPERASIONAL', 'Kemasan', 4000.00, 'sendok bebek', NULL, 'admin', '2026-12-16 15:23:03'),
(36, '2026-12-16', 'PENGELUARAN', 'OPERASIONAL', 'Kemasan', 6000.00, 'Plastik kecil', NULL, 'admin', '2026-12-16 15:23:24'),
(37, '2026-12-16', 'PENGELUARAN', 'OPERASIONAL', 'Kemasan', 9000.00, 'Plastik Besar', NULL, 'admin', '2026-12-16 15:23:45'),
(38, '2026-12-17', 'PENGELUARAN', 'OPERASIONAL', 'Bahan Baku', 12000.00, 'Pembelian Otak-otak 20 pcs — pemasok', 'PEMBELIAN-BAHAN#29', 'admin', '2026-12-17 01:14:51'),
(39, '2026-12-17', 'PENGELUARAN', 'OPERASIONAL', 'Bahan Baku', 16000.00, 'Pembelian Mie 10 pcs', 'PEMBELIAN-BAHAN#30', 'admin', '2026-12-17 01:53:00'),
(40, '2026-12-17', 'PENGELUARAN', 'OPERASIONAL', 'Bahan Baku', 240000.00, 'Pembelian Telur 88 butir — pemasok', 'PEMBELIAN-BAHAN#31', 'admin', '2026-12-17 02:07:08'),
(41, '2026-12-17', 'PENGELUARAN', 'OPERASIONAL', 'Bahan Baku', 40000.00, 'Pembelian Ayam kecap 500 gram', 'PEMBELIAN-BAHAN#32', 'admin', '2026-12-17 03:38:41'),
(42, '2026-12-17', 'PENGELUARAN', 'OPERASIONAL', 'Bahan Baku', 25000.00, 'Pembelian Bakso 25 pcs', 'PEMBELIAN-BAHAN#33', 'admin', '2026-12-17 03:40:28'),
(43, '2026-12-17', 'PENGELUARAN', 'OPERASIONAL', 'Bahan Baku', 22000.00, 'Pembelian Batagor Kering 100 pcs', 'PEMBELIAN-BAHAN#34', 'admin', '2026-12-17 03:42:24'),
(44, '2026-12-17', 'PENGELUARAN', 'OPERASIONAL', 'Bahan Baku', 20000.00, 'Pembelian Cabai jablay 500 gram', 'PEMBELIAN-BAHAN#35', 'admin', '2026-12-17 03:45:07'),
(45, '2026-12-17', 'PENGELUARAN', 'OPERASIONAL', 'Bahan Baku', 10000.00, 'Pembelian Masako 100 gram', 'PEMBELIAN-BAHAN#36', 'admin', '2026-12-17 03:46:21'),
(46, '2026-12-17', 'PENGELUARAN', 'OPERASIONAL', 'Bahan Baku', 3000.00, 'Pembelian Garam 250 gram', 'PEMBELIAN-BAHAN#37', 'admin', '2026-12-17 03:47:53'),
(47, '2026-12-17', 'PENGELUARAN', 'OPERASIONAL', 'Bahan Baku', 20000.00, 'Pembelian Cabai merah kering 250 gram', 'PEMBELIAN-BAHAN#38', 'admin', '2026-12-17 03:51:03'),
(48, '2026-12-17', 'PENGELUARAN', 'OPERASIONAL', 'Bahan Baku', 22000.00, 'Pembelian Dada ayam 500 gram', 'PEMBELIAN-BAHAN#39', 'admin', '2026-12-17 03:51:47'),
(49, '2026-12-17', 'PENGELUARAN', 'OPERASIONAL', 'Bahan Baku', 10000.00, 'Pembelian Kecap manis 225 ml', 'PEMBELIAN-BAHAN#40', 'admin', '2026-12-17 03:52:40'),
(50, '2026-12-17', 'PENGELUARAN', 'OPERASIONAL', 'Bahan Baku', 80000.00, 'Pembelian Kerupuk 3000 gram', 'PEMBELIAN-BAHAN#41', 'admin', '2026-12-17 03:54:09'),
(51, '2026-12-17', 'PENGELUARAN', 'OPERASIONAL', 'Bahan Baku', 30000.00, 'Pembelian Kerupuk pangsit 1000 gram', 'PEMBELIAN-BAHAN#42', 'admin', '2026-12-17 03:54:50'),
(52, '2026-12-17', 'PENGELUARAN', 'OPERASIONAL', 'Bahan Baku', 24000.00, 'Pembelian Kuah japlak 2000 ml', 'PEMBELIAN-BAHAN#43', 'admin', '2026-12-17 03:55:36'),
(53, '2026-12-17', 'PENGELUARAN', 'OPERASIONAL', 'Bahan Baku', 12000.00, 'Pembelian Kwetiau 750 gram', 'PEMBELIAN-BAHAN#44', 'admin', '2026-12-17 03:56:27'),
(54, '2026-12-17', 'PENGELUARAN', 'OPERASIONAL', 'Bahan Baku', 24000.00, 'Pembelian Lidah kering 75 pcs', 'PEMBELIAN-BAHAN#45', 'admin', '2026-12-17 03:56:51'),
(55, '2026-12-17', 'PENGELUARAN', 'OPERASIONAL', 'Bahan Baku', 10000.00, 'Pembelian Masako 100 gram', 'PEMBELIAN-BAHAN#46', 'admin', '2026-12-17 03:57:18'),
(56, '2026-12-17', 'PENGELUARAN', 'OPERASIONAL', 'Bahan Baku', 48000.00, 'Pembelian Mie 30 pcs', 'PEMBELIAN-BAHAN#47', 'admin', '2026-12-17 03:57:52'),
(57, '2026-12-17', 'PENGELUARAN', 'OPERASIONAL', 'Bahan Baku', 24000.00, 'Pembelian Telur 18 butir', 'PEMBELIAN-BAHAN#48', 'admin', '2026-12-17 03:58:37');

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
(1, 1, 1, 'PEMBELIAN', 20.000, 0.000, '2026-12-31', '2026-12-13 10:33:12'),
(2, 2, 2, 'PEMBELIAN', 20.000, 0.000, '2026-12-31', '2026-12-14 04:30:33'),
(3, 3, 3, 'PEMBELIAN', 500.000, 435.000, '2027-03-31', '2026-12-14 04:32:07'),
(4, 4, 4, 'PEMBELIAN', 25.000, 0.000, '2027-02-22', '2026-12-15 05:45:17'),
(5, 5, 5, 'PEMBELIAN', 750.000, 194.000, '2027-01-26', '2026-12-15 05:48:42'),
(6, 6, 6, 'PEMBELIAN', 750.000, 705.000, '2027-03-31', '2026-12-15 05:54:26'),
(7, 7, 7, 'PEMBELIAN', 20.000, 13.000, '2027-01-25', '2026-12-15 08:22:39'),
(8, 8, 8, 'PEMBELIAN', 20.000, 14.000, '2027-01-31', '2026-12-15 08:23:43'),
(9, 9, 9, 'PEMBELIAN', 100.000, 0.000, '2027-01-31', '2026-12-15 08:24:12'),
(10, 10, 10, 'PEMBELIAN', 75.000, 37.000, '2027-01-31', '2026-12-15 08:29:44'),
(11, 11, 11, 'PEMBELIAN', 250.000, 210.000, '2026-12-17', '2026-12-15 08:30:15'),
(12, 12, 12, 'PEMBELIAN', 100.000, 0.000, '2027-01-31', '2026-12-15 08:32:08'),
(13, 13, 13, 'PEMBELIAN', 220.000, 211.000, '2027-02-28', '2026-12-15 08:32:53'),
(14, 14, 14, 'PEMBELIAN', 225.000, 115.000, NULL, '2026-12-15 08:33:19'),
(15, 15, 15, 'PEMBELIAN', 100.000, 100.000, '2027-01-31', '2026-12-15 08:34:27'),
(16, 16, 16, 'PEMBELIAN', 1000.000, 576.000, '2027-02-28', '2026-12-15 08:35:09'),
(17, 17, 17, 'PEMBELIAN', 1000.000, 780.000, '2027-02-28', '2026-12-15 08:35:45'),
(18, 18, 18, 'PEMBELIAN', 500.000, 0.000, '2026-12-18', '2026-12-15 08:36:09'),
(19, 19, 19, 'PEMBELIAN', 250.000, 10.000, '2027-02-28', '2026-12-15 08:36:46'),
(20, 20, 20, 'PEMBELIAN', 250.000, 145.000, '2026-12-31', '2026-12-15 08:37:17'),
(21, 21, 21, 'PEMBELIAN', 100.000, 46.000, NULL, '2026-12-15 08:37:45'),
(22, 22, 22, 'PEMBELIAN', 1000.000, 970.000, '2026-12-31', '2026-12-15 08:38:42'),
(23, 23, 23, 'PEMBELIAN', 1000.000, 0.000, '2026-12-20', '2026-12-15 08:39:34'),
(24, 24, 24, 'PEMBELIAN', 500.000, 425.000, '2026-12-20', '2026-12-15 08:40:16'),
(25, 25, 25, 'PEMBELIAN', 60.000, 24.000, '2026-12-24', '2026-12-15 08:40:49'),
(26, 26, 26, 'PEMBELIAN', 1000.000, 440.000, '2026-12-31', '2026-12-15 08:41:51'),
(27, 27, 27, 'PEMBELIAN', 1000.000, 915.000, '2027-02-28', '2026-12-15 08:52:17'),
(28, 28, 28, 'PEMBELIAN', 1250.000, 980.000, '2027-01-31', '2026-12-15 14:47:14'),
(29, 7, 29, 'PEMBELIAN', 20.000, 20.000, NULL, '2026-12-17 01:14:51'),
(30, 2, 30, 'PEMBELIAN', 10.000, 0.000, NULL, '2026-12-17 01:53:00'),
(31, 1, 31, 'PEMBELIAN', 88.000, 88.000, '2027-01-17', '2026-12-17 02:07:08'),
(32, 24, 32, 'PEMBELIAN', 500.000, 500.000, NULL, '2026-12-17 03:38:41'),
(33, 4, 33, 'PEMBELIAN', 25.000, 4.000, NULL, '2026-12-17 03:40:28'),
(34, 9, 34, 'PEMBELIAN', 100.000, 2.000, NULL, '2026-12-17 03:42:24'),
(35, 21, 35, 'PEMBELIAN', 500.000, 500.000, NULL, '2026-12-17 03:45:07'),
(36, 12, 36, 'PEMBELIAN', 100.000, 48.000, NULL, '2026-12-17 03:46:21'),
(37, 15, 37, 'PEMBELIAN', 250.000, 250.000, NULL, '2026-12-17 03:47:53'),
(38, 20, 38, 'PEMBELIAN', 250.000, 250.000, NULL, '2026-12-17 03:51:03'),
(39, 18, 39, 'PEMBELIAN', 500.000, 370.000, '2026-12-30', '2026-12-17 03:51:47'),
(40, 14, 40, 'PEMBELIAN', 225.000, 195.000, '2026-12-31', '2026-12-17 03:52:40'),
(41, 6, 41, 'PEMBELIAN', 3000.000, 3000.000, NULL, '2026-12-17 03:54:09'),
(42, 19, 42, 'PEMBELIAN', 1000.000, 1000.000, NULL, '2026-12-17 03:54:50'),
(43, 23, 43, 'PEMBELIAN', 2000.000, 1250.000, '2026-12-31', '2026-12-17 03:55:36'),
(44, 5, 44, 'PEMBELIAN', 750.000, 385.000, '2026-12-31', '2026-12-17 03:56:27'),
(45, 10, 45, 'PEMBELIAN', 75.000, 75.000, NULL, '2026-12-17 03:56:51'),
(46, 12, 46, 'PEMBELIAN', 100.000, 28.000, '2027-01-31', '2026-12-17 03:57:18'),
(47, 2, 47, 'PEMBELIAN', 30.000, 29.000, NULL, '2026-12-17 03:57:52'),
(48, 1, 48, 'PEMBELIAN', 18.000, 18.000, '2027-01-07', '2026-12-17 03:58:37');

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
(2, 2, 'REGULER', '2026-12-14'),
(3, 3, 'REGULER', '2026-12-14'),
(4, 4, 'REGULER', '2026-12-15'),
(5, 5, 'REGULER', '2026-12-15'),
(6, 6, 'REGULER', '2026-12-15'),
(7, 7, 'REGULER', '2026-12-15'),
(8, 8, 'REGULER', '2026-12-16'),
(9, 9, 'REGULER', '2026-12-16'),
(10, 10, 'REGULER', '2026-12-16'),
(11, 11, 'REGULER', '2026-12-16'),
(12, 12, 'REGULER', '2026-12-16'),
(13, 13, 'REGULER', '2026-12-16'),
(14, 14, 'REGULER', '2026-12-16'),
(15, 15, 'REGULER', '2026-12-16'),
(16, 16, 'REGULER', '2026-12-16'),
(17, 17, 'REGULER', '2026-12-16'),
(18, 18, 'REGULER', '2026-12-16'),
(19, 19, 'REGULER', '2026-12-16'),
(20, 20, 'REGULER', '2026-12-16'),
(21, 21, 'REGULER', '2026-12-16'),
(22, 22, 'REGULER', '2026-12-16'),
(23, 23, 'REGULER', '2026-12-16'),
(24, 24, 'REGULER', '2026-12-16'),
(25, 25, 'REGULER', '2026-12-16'),
(26, 26, 'REGULER', '2026-12-16'),
(27, 27, 'REGULER', '2026-12-16'),
(28, 28, 'REGULER', '2026-12-16'),
(29, 29, 'REGULER', '2026-12-16'),
(30, 30, 'REGULER', '2026-12-16'),
(31, 31, 'REGULER', '2026-12-16'),
(32, 32, 'REGULER', '2026-12-16'),
(33, 33, 'REGULER', '2026-12-16'),
(34, 34, 'REGULER', '2026-12-16'),
(35, 35, 'REGULER', '2026-12-16');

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
(1, 1, 'Mie Yamin', 'Mie Kenyal enak dan gurih', NULL, 11000.00, 1, 0, 'assets/uploads/menu/menu-ac4da5aa9bca10a4.jpg', 1, '2026-12-13 10:35:39', '2026-12-13 10:35:58'),
(2, 1, 'Mie Jebew', 'Mie Jebew disajikan dengan mie, sayur, kerupuk pangsit, dan ayam oseng. Bumbunya menggunakan saus hot, chili oil, Masako, kecap, serta minyak bawang. Perpaduan bahan tersebut menjadi ciri menu Mie Jebew yang dapat dikenali oleh pelanggan Warung Maem Jadoel.', NULL, 10000.00, 0, 1, 'assets/uploads/menu/menu-01bef6753907d04c.jpg', 1, '2026-12-15 02:32:44', '2026-12-16 15:18:42'),
(3, 5, 'Seblak Original', 'Makanan berbahan dasar kerupuk yang dimasak dengan bumbu kencur dan bawang sehingga menghasilkan cita rasa gurih dan pedas.', NULL, 8000.00, 1, 1, 'assets/uploads/menu/menu-5f963151e4965f78.jpg', 1, '2026-12-15 02:44:47', '2026-12-16 15:20:04'),
(4, 5, 'Seblak Bakso', 'Makanan berbahan dasar kerupuk yang dimasak dengan bumbu kencur dan bawang serta toping bakso sehingga menghasilkan cita rasa gurih dan pedas.', NULL, 10000.00, 1, 1, 'assets/uploads/menu/menu-1f4d0984dae4a485.jpg', 1, '2026-12-15 02:51:17', '2026-12-16 15:19:04'),
(5, 5, 'Seblak Sosis', 'Makanan berbahan dasar kerupuk yang dimasak dengan bumbu kencur dan bawang serta toping sosis sehingga menghasilkan cita rasa gurih dan pedas.', NULL, 10000.00, 0, 1, 'assets/uploads/menu/menu-d677f6120224a5d7.jpg', 1, '2026-12-15 02:52:12', '2026-12-16 15:20:37'),
(6, 5, 'Seblak Basis', 'Makanan berbahan dasar kerupuk yang dimasak dengan bumbu kencur dan bawang serta toping bakso dan sosis sehingga menghasilkan cita rasa gurih dan pedas.', NULL, 10000.00, 0, 1, 'assets/uploads/menu/menu-35d5b1b7f4063949.jpg', 1, '2026-12-15 02:53:26', '2026-12-16 15:19:19'),
(7, 5, 'Seblak Otak-otak', 'Makanan berbahan dasar kerupuk yang dimasak dengan bumbu kencur dan bawang serta toping otak-otak sehingga menghasilkan cita rasa gurih dan pedas.', NULL, 10000.00, 0, 1, 'assets/uploads/menu/menu-b136da32d90cef43.jpg', 1, '2026-12-15 02:54:04', '2026-12-16 15:20:21'),
(8, 5, 'Seblak Kombinasi', 'Makanan berbahan dasar kerupuk yang dimasak dengan bumbu kencur dan bawang serta toping kombinasi sehingga menghasilkan cita rasa gurih dan pedas.', NULL, 14000.00, 0, 1, 'assets/uploads/menu/menu-602a4c6abf691e84.jpg', 1, '2026-12-15 02:55:24', '2026-12-16 15:19:34'),
(9, 6, 'Japlak Original', 'Olahan makanan berbahan dasar batagor kering, lidah, kewtiau dengan bumbu khas yang memiliki cita rasa manis, gurih dan pedas. Dengan bumbu asem jawa dan gula jawa.', NULL, 7000.00, 0, 1, 'assets/uploads/menu/menu-ec608c7dcf4882f1.jpg', 1, '2026-12-15 02:58:28', '2026-12-16 15:16:06'),
(10, 6, 'Japlak Sosis', 'Olahan makanan berbahan dasar batagor kering, lidah, kewtiau yang dimasak dengan bumbu serta kuah asem jawa dan gula jawa, dilengkapi toping sosis sehingga menghasilkan perpaduan cita rasa manis, gurih, dan pedas.', NULL, 10000.00, 0, 1, 'assets/uploads/menu/menu-5f95ab83a3750726.jpg', 1, '2026-12-15 02:59:14', '2026-12-16 15:18:21'),
(11, 6, 'Japlak Bakso', 'Olahan makanan berbahan dasar batagor kering, lidah, kewtiau yang dimasak dengan bumbu serta kuah asem jawa dan gula jawa, dilengkapi toping bakso sehingga menghasilkan perpaduan cita rasa manis, gurih, dan pedas.', NULL, 10000.00, 0, 1, 'assets/uploads/menu/menu-59fac8b953c3e917.jpg', 1, '2026-12-15 03:00:07', '2026-12-16 15:15:15'),
(12, 6, 'Japlak Basis', 'Olahan makanan berbahan dasar batagor kering, lidah, kewtiau yang dimasak dengan bumbu serta kuah asem jawa dan gula jawa, dilengkapi toping bakso dan sosis sehingga menghasilkan perpaduan cita rasa manis, gurih, dan pedas.', NULL, 12000.00, 0, 1, 'assets/uploads/menu/menu-71ebdb1bbc9b3e25.jpg', 1, '2026-12-15 03:01:04', '2026-12-16 15:15:49'),
(13, 6, 'Japlak Otak-otak', 'Olahan makanan berbahan dasar batagor kering, lidah, kewtiau yang dimasak dengan bumbu serta kuah asem jawa dan gula jawa, dilengkapi toping otak-otak sehingga menghasilkan perpaduan cita rasa manis, gurih, dan pedas.', NULL, 10000.00, 0, 1, 'assets/uploads/menu/menu-2eea3d8e9b54de55.jpg', 1, '2026-12-15 03:02:31', '2026-12-16 15:16:37'),
(14, 7, 'Pangsit Chili Oil', 'Pangsit yang disajikan dengan saus chili oil bercita rasa gurih dan pedas.', NULL, 10000.00, 0, 1, 'assets/uploads/menu/menu-fe62c7d765d1e29d.jpg', 1, '2026-12-15 03:03:37', '2026-12-16 05:54:52'),
(15, 7, 'Pangsit Goreng Chili Oil', 'Pangsit yang digoreng hingga renyah dan disajikan dengan chili oil.', NULL, 10000.00, 0, 1, 'assets/uploads/menu/menu-1af6bd7695da56b3.jpg', 1, '2026-12-15 03:04:20', '2026-12-16 05:56:44'),
(16, 7, 'Pangsit Kuah', 'Pangsit yang disajikan dengan kuah hangat berbumbu gurih.', NULL, 13000.00, 0, 1, 'assets/uploads/menu/menu-48b2432de4800b15.jpg', 1, '2026-12-15 03:05:16', '2026-12-16 06:53:24');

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
(3, 1),
(4, 1),
(1, 2),
(3, 2),
(4, 2),
(3, 4),
(4, 4);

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
('2026-12-14', 9),
('2026-12-15', 7),
('2026-12-16', 23);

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
(3, 2, '7f5259774a564b2e51750e77ed5dd607c63ecaed2e48294fbca7097245141f9a', '2026-12-15 00:01:56', '2026-12-14 09:35:08', '2026-12-14 16:01:56'),
(4, 2, '42e659c57c70d7309d1ad7bc59eb1dde35678e9325c20059507d2a7358e13c4a', '2026-12-14 10:35:08', '2026-12-14 10:16:11', '2026-12-14 17:35:08'),
(5, 2, 'a56bd40cd1986acce438fbd944024b34ea448e41edf72a10184f4eb53b9da5e2', '2026-12-14 11:16:11', NULL, '2026-12-14 18:16:11');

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
(1, 'rehan', 'Rehandra', 'rehan@maemjadoel.com', NULL, '$2y$10$WbrDwJWOVHWn6MtwktpDNeFl8LeKU2H0gdbqHGa8vRnlx8fx90FZq', 1, 9, 'AKTIF', '2026-12-13 12:28:30', '2026-12-16 06:22:09'),
(2, 'alanaa', 'alana', 'aryam6338@gmail.com', NULL, '$2y$10$aBjLX3n/LU12Tt7yu3my3.dEPZ.uwj6LRCWx76p1UxjmatB./OVly', 0, 0, 'AKTIF', '2026-12-14 15:58:31', '2026-12-14 15:58:31'),
(3, 'Hiube', 'Hiu Be-Suzy', 'hiusuzy@gmail.com', '0858990123445', '$2y$12$5pU6LIh1cKdCBuSpjOQseuYuQ8PKQX7kpdL761MUByAsNouVjj0o.', 0, 0, 'AKTIF', '2026-12-15 02:28:16', '2026-12-15 02:28:16'),
(4, 'Muhammad', 'Herdi R', 'muhherdi@gmail.com', '0858549224', '$2y$12$fXwMZCdvuBJkBBJXrzYB2uIE.qhRCgmo.gFi3arBwaPXzGzIpcXSW', 0, 0, 'AKTIF', '2026-12-16 01:57:43', '2026-12-16 01:57:43'),
(5, 'Nazwaa', 'Nazwa dwi rahmawati', 'nazwadwitwo@gmail.com', '085150575370', '$2y$12$1AwR0H8jG4ksMzM7tC2jiuBQfGI3LN0R/y/oIzsga/arvt2qg7alK', 0, 5, 'AKTIF', '2026-12-16 04:30:19', '2026-12-16 15:28:42'),
(6, 'jua', 'nazwa', 'nazwa@gmail.com', '0897654321', '$2y$12$GIw.ChAPtSjVM2J0YIG4IuwGCyhPJ2.cPnI0kvqssm7aXzilnWzTS', 0, 11, 'AKTIF', '2026-12-16 04:32:57', '2026-12-16 04:46:49'),
(7, 'rangga', 'herdii', 'ranherdi@gmail.com', '0875375926', '$2y$12$xmN2w89F1g1pHKp4o4B9d.rDdjPEpWNTTi7by7PKeSuLSwrOL0Woy', 0, 3, 'AKTIF', '2026-12-16 04:36:51', '2026-12-17 05:46:14'),
(8, 'bahlil', 'bahlil lahdalia', 'bahlil@gmail.com', '12345678', '$2y$12$i55yA8/umxVBaJxyx2XgNeQnJVam2bVW/EKvBQ1TZAiXoadwR8doa', 0, 0, 'AKTIF', '2026-12-16 13:35:21', '2026-12-16 13:35:21'),
(9, 'syama', 'Ahmad Fauzi', 'ahmad.fauzi@email.com', NULL, '$2y$12$53j79V2qz7YFD08lQFVoy.CUfGiXRid/X8dCQsnM8GFBYGsY/ffii', 0, 0, 'AKTIF', '2026-12-16 13:36:09', '2026-12-16 13:36:09'),
(10, 'seraa', 'shera putya', 'sheraputya25@gmail.com', NULL, '$2y$12$9RGVzCRQDyBXusLMwQN6LO1b/vPtm93WWUL4j1vVi7TU6SfH1DU/a', 0, 1, 'AKTIF', '2026-12-17 02:51:28', '2026-12-17 02:57:24'),
(11, 'jordi', 'Jordi admin', '1smkwb2@gmail.com', '+62 812-9598-4250', '$2y$12$nLEgCAmk7sU4nfbXinrsMuU8m.RxJWbbAOCtooYZAJmRsb0Y7q26.', 0, 1, 'AKTIF', '2026-12-17 03:16:38', '2026-12-17 03:22:28'),
(12, 'madebykiaaa', 'zaskia ananda fahra', 'zaskiaanandafahra2121@gmail.com', '082210103585', '$2y$12$EFL6D7kL13GNdI.TGloEz.A8eq7PAL87S8ad4MMK/3I2MHWyTUa3.', 0, 1, 'AKTIF', '2026-12-17 03:26:39', '2026-12-17 03:31:06'),
(13, 'udin', 'Sulthan Sholahuddin', 'sulthansholahuddin@gmail.com', NULL, '$2y$12$zXyFgjrNdFlUCzl.3NVrHu3odhjLlno9EknC5ycLKyH.8YAbTpvfe', 0, 0, 'AKTIF', '2026-12-17 03:27:03', '2026-12-17 03:27:03'),
(14, 'naufaldwi387@gmail.com', 'Mohammad Naufal Dwi Aryo', 'naufaldwi387@gmail.com', '+6287741453514', '$2y$12$c1ZP8bosoEM.50TMKJXznenTpFhxtawaRg43M42MBzh8UiaNy0ksC', 0, 0, 'AKTIF', '2026-12-17 03:28:19', '2026-12-17 03:28:19'),
(15, 'pira', 'shafira', 'shafiraktvn@gmail.com', '083892448989', '$2y$12$lsGA6RYM4WH/Kz4nTFkEi.OQWZcgQq/XtJAKL.n3stbcvdRmCNAqm', 0, 1, 'AKTIF', '2026-12-17 03:28:34', '2026-12-17 03:39:49'),
(16, 'adriansyah', 'adriansyah', 'mriansyah1106@gmail.com', '087882533971', '$2y$12$m.abRAsHMcgnDIpkbnBw7edl2qTMuDlx8QVtjRpT2Fmk7klWNWD12', 0, 2, 'AKTIF', '2026-12-17 03:28:52', '2026-12-17 03:32:06'),
(17, 'Lunaa', 'Luna Shyfa', 'planetcipa@gmail.com', '081234567898', '$2y$12$i5g92LI6hF21Q1PK9QD2heBgjmqst7wrHkryxCfTdwmavuvWEiYXO', 0, 0, 'AKTIF', '2026-12-17 03:29:36', '2026-12-17 03:29:36'),
(18, 'Rania', 'Dissa Rania Putri', 'acaa2112@gmail.com', '087865009182', '$2y$12$SYvCUt.1pcb6NAZjqsFhZuyT7Dpgna./NrvOZBO9LN3RkKLdr0JMq', 0, 3, 'AKTIF', '2026-12-17 03:32:59', '2026-12-17 03:46:54'),
(19, 'elon4606@gmail.com', 'Abelio alphonso dhewa loza', 'elon4606@gmail.com', '085218964823', '$2y$12$uRtnNPklxOHIXX.phA4Ezevx/2.oTPVVmFSy4vlHtJi4ZFJJ2ginG', 0, 4, 'AKTIF', '2026-12-17 03:43:17', '2026-12-17 03:50:30'),
(20, 'ikhwal', 'abdillah', 'ikhwal@gmail.com', NULL, '$2y$12$lkC/xrz1HH20g6nKdvoPVObUPzWq.S4WrrsD8MQ0TwTPhMMWC230O', 0, 3, 'AKTIF', '2026-12-17 03:44:57', '2026-12-17 03:46:51'),
(21, 'adindarzp16@gmail.com', 'adinda rizkia', 'adindarzp16@gmail.com', '081387289504', '$2y$12$R1uqqqvpVcnGBOCCSOpDwuUIDyISgfakQ5C4g0JiLAcV4ME15UVD2', 0, 3, 'AKTIF', '2026-12-17 03:46:09', '2026-12-17 03:48:55'),
(22, 'zahra', 'sitizahra', 'zahra@gmail.com', '085890168532', '$2y$12$PLn3oC1m0p344utH/cqcpuYYaXI1pTgXib3uy1RKFOWWqzJnlaora', 0, 0, 'AKTIF', '2026-12-17 03:48:12', '2026-12-17 03:48:12'),
(23, 'vna', 'Fina Herlinda', 'finaherlinda8@gmail.com', '+6285719761474', '$2y$12$Bt7QTOWJgNeXyvhEApVOtuT.Nm0dh1mCgGceAdyXsZheg.1do637W', 0, 1, 'AKTIF', '2026-12-17 03:48:16', '2026-12-17 04:30:11'),
(24, 'fadli', 'fadli', 'fadli@gmail.com', '0881025423839', '$2y$12$.0zaTCJ2HYPDaA0ZZnBEk.eNQuQ6opnWNdPR7d5si0akeyDLHyGVS', 0, 1, 'AKTIF', '2026-12-17 03:48:46', '2026-12-17 03:49:41'),
(25, 'agnie', 'Agnie Damaiati', 'agniedamaiatii@gmail.com', '81818860240', '$2y$12$NKSa1BwItaYPHau2Lio11uUfk2xMji89YvCMZ3HNhrvYHaeqgKi7W', 0, 0, 'AKTIF', '2026-12-17 03:49:03', '2026-12-17 03:49:03'),
(26, 'rifal', 'Muhamad Rifal Firdaus', 'mrifalfirdaus17@gmail.com', '089531433748', '$2y$12$XAvDxUdMyL3nN0Y8/DaPF.EKif1j22ZrUzCbOdBaAizYGHW92wBM6', 0, 3, 'AKTIF', '2026-12-17 03:56:18', '2026-12-17 03:58:00'),
(27, 'cassa', 'Chairunnisa Putri Zein.', 'chairunnisaputrizein@gmail.com', '087654321', '$2y$12$UEo.0bjr.hDy3EyTcBR3ReF5kPUQGRh263swcgR3R4hdSc7OAheO.', 0, 2, 'AKTIF', '2026-12-17 04:01:58', '2026-12-17 04:05:28'),
(28, 'Raka', 'raka', 'rakaarrasyid05@gmail.com', '081295984250', '$2y$12$rnUhm0HE8NdOiH8I9LwuG.2DlPUP6Ekf86e4LjHMuViLuhiomJU.W', 0, 1, 'AKTIF', '2026-12-17 04:16:39', '2026-12-17 04:29:39'),
(29, 'zasimoet', 'zaskia nazwa', 'zaskiia@gmail.com', '08123456789', '$2y$12$MACAGuotyuHJJto/AYf2Me1CvTOMZxR2IOnJZzBrH.smBqdD5Id2S', 0, 6, 'AKTIF', '2026-12-17 04:23:34', '2026-12-17 04:30:09'),
(30, 'keyla', 'keyla', 'keylacantik@gmail.com', '+6287762410371', '$2y$12$9azXPk3DHXmFFkDE1K0I1.e54CbGYjR1fjwp4HcLIHGI03Wl0YQnO', 0, 0, 'AKTIF', '2026-12-17 04:36:36', '2026-12-17 04:36:36'),
(31, 'Sasya', 'Syahrul Firmansyah', 'syahrul@gmail.com', '085711063352', '$2y$12$riCxx1Uwpucok.gDYa0xWe0XOfrQ/siigXvQ4S8bxue6LC37mJ1H.', 0, 1, 'AKTIF', '2026-12-17 04:40:25', '2026-12-17 05:00:56'),
(32, 'op', 'muhamad zikri', 'zikrimuhamad993@gmail.com', '085545148783', '$2y$12$FOSe89pNblQ/sAcgtWc2te.po3YKiF0AC4ldwX0AFFVf.xXJvycIG', 0, 1, 'AKTIF', '2026-12-17 04:42:27', '2026-12-17 05:00:58'),
(33, 'j', 'Veronica Jessica Sabrina', 'j@gmail.com', '085171000063', '$2y$12$xg4pHEFjxn8inEjwDl6Zw.szbomXIQhkAuo2AknLlOLFDhino9N2G', 0, 5, 'AKTIF', '2026-12-17 04:54:46', '2026-12-17 05:01:02'),
(34, 'Rifqi Alamsyah', 'Rifqi Alamsyah', 'rifqialamsyah3010@gmail.com', '089638117081', '$2y$12$B/gEdWZloeJRxFVhS7Gikuq7ZEUNqqdNHwyI9jud9qd/onvRfN2ja', 0, 2, 'AKTIF', '2026-12-17 05:43:01', '2026-12-17 05:46:19'),
(35, 'ahmad zakki', 'Ahmad Zakki', 'Zachive.105@gmail.com', '+6285198167923', '$2y$12$oW/1H7qzjtm72B/oVsI2FOq0DnHzPIbpT18PxLEdcawfwgYX98ot6', 0, 0, 'AKTIF', '2026-12-17 06:14:39', '2026-12-17 06:14:39');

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
(10, 10, 3, 3, 5.000, 'ml', '2026-12-14 11:53:53'),
(11, 11, 1, 1, 1.000, 'butir', '2026-12-16 04:35:31'),
(12, 11, 4, 4, 2.000, 'pcs', '2026-12-16 04:35:31'),
(13, 11, 5, 5, 8.000, 'gram', '2026-12-16 04:35:31'),
(14, 11, 9, 9, 5.000, 'pcs', '2026-12-16 04:35:31'),
(15, 11, 10, 10, 1.000, 'pcs', '2026-12-16 04:35:31'),
(16, 11, 12, 12, 5.000, 'gram', '2026-12-16 04:35:31'),
(17, 11, 20, 20, 5.000, 'gram', '2026-12-16 04:35:31'),
(18, 11, 23, 23, 50.000, 'ml', '2026-12-16 04:35:31'),
(19, 11, 27, 27, 5.000, 'gram', '2026-12-16 04:35:31'),
(20, 12, 5, 5, 60.000, 'gram', '2026-12-16 04:38:42'),
(21, 12, 9, 9, 10.000, 'pcs', '2026-12-16 04:38:42'),
(22, 12, 10, 10, 2.000, 'pcs', '2026-12-16 04:38:42'),
(23, 12, 23, 23, 75.000, 'ml', '2026-12-16 04:38:42'),
(24, 12, 1, 1, 1.000, 'butir', '2026-12-16 04:38:42'),
(25, 12, 4, 4, 2.000, 'pcs', '2026-12-16 04:38:42'),
(26, 12, 5, 5, 8.000, 'gram', '2026-12-16 04:38:42'),
(27, 12, 9, 9, 5.000, 'pcs', '2026-12-16 04:38:42'),
(28, 12, 10, 10, 1.000, 'pcs', '2026-12-16 04:38:42'),
(29, 12, 12, 12, 5.000, 'gram', '2026-12-16 04:38:42'),
(30, 12, 20, 20, 5.000, 'gram', '2026-12-16 04:38:42'),
(31, 12, 23, 23, 50.000, 'ml', '2026-12-16 04:38:42'),
(32, 12, 27, 27, 5.000, 'gram', '2026-12-16 04:38:42'),
(33, 13, 2, 2, 10.000, 'pcs', '2026-12-16 04:45:54'),
(34, 13, 12, 12, 50.000, 'gram', '2026-12-16 04:45:54'),
(35, 13, 14, 14, 50.000, 'ml', '2026-12-16 04:45:54'),
(36, 13, 16, 16, 150.000, 'ml', '2026-12-16 04:45:54'),
(37, 13, 18, 18, 300.000, 'gram', '2026-12-16 04:45:54'),
(38, 13, 19, 19, 100.000, 'gram', '2026-12-16 04:45:54'),
(39, 13, 26, 26, 200.000, 'gram', '2026-12-16 04:45:54'),
(40, 13, 28, 28, 100.000, 'gram', '2026-12-16 04:45:54'),
(41, 14, 2, 2, 1.000, 'pcs', '2026-12-16 04:47:53'),
(42, 14, 3, 3, 5.000, 'ml', '2026-12-16 04:47:53'),
(43, 14, 11, 11, 5.000, 'gram', '2026-12-16 04:47:53'),
(44, 14, 13, 13, 3.000, 'gram', '2026-12-16 04:47:53'),
(45, 14, 14, 14, 5.000, 'ml', '2026-12-16 04:47:53'),
(46, 14, 16, 16, 15.000, 'ml', '2026-12-16 04:47:53'),
(47, 14, 19, 19, 10.000, 'gram', '2026-12-16 04:47:53'),
(48, 14, 21, 21, 8.000, 'gram', '2026-12-16 04:47:53'),
(49, 14, 24, 24, 25.000, 'gram', '2026-12-16 04:47:53'),
(50, 14, 26, 26, 20.000, 'gram', '2026-12-16 04:47:53'),
(51, 14, 12, 12, 3.000, 'gram', '2026-12-16 04:47:53'),
(52, 14, 14, 14, 5.000, 'ml', '2026-12-16 04:47:53'),
(53, 14, 16, 16, 10.000, 'ml', '2026-12-16 04:47:53'),
(54, 14, 25, 25, 5.000, 'pcs', '2026-12-16 04:47:53'),
(55, 14, 26, 26, 20.000, 'gram', '2026-12-16 04:47:53'),
(56, 14, 28, 28, 15.000, 'gram', '2026-12-16 04:47:53'),
(57, 15, 12, 12, 3.000, 'gram', '2026-12-16 04:52:20'),
(58, 15, 14, 14, 5.000, 'ml', '2026-12-16 04:52:20'),
(59, 15, 16, 16, 10.000, 'ml', '2026-12-16 04:52:20'),
(60, 15, 25, 25, 5.000, 'pcs', '2026-12-16 04:52:20'),
(61, 15, 26, 26, 20.000, 'gram', '2026-12-16 04:52:20'),
(62, 15, 28, 28, 15.000, 'gram', '2026-12-16 04:52:20'),
(63, 16, 1, 1, 1.000, 'butir', '2026-12-16 06:21:44'),
(64, 16, 4, 4, 2.000, 'pcs', '2026-12-16 06:21:44'),
(65, 16, 5, 5, 10.000, 'gram', '2026-12-16 06:21:44'),
(66, 16, 6, 6, 15.000, 'gram', '2026-12-16 06:21:44'),
(67, 16, 7, 7, 1.000, 'pcs', '2026-12-16 06:21:44'),
(68, 16, 8, 8, 1.000, 'pcs', '2026-12-16 06:21:44'),
(69, 16, 9, 9, 5.000, 'pcs', '2026-12-16 06:21:44'),
(70, 16, 10, 10, 1.000, 'pcs', '2026-12-16 06:21:44'),
(71, 16, 11, 11, 5.000, 'gram', '2026-12-16 06:21:44'),
(72, 16, 12, 12, 5.000, 'gram', '2026-12-16 06:21:44'),
(73, 16, 17, 17, 10.000, 'ml', '2026-12-16 06:21:44'),
(74, 16, 20, 20, 5.000, 'gram', '2026-12-16 06:21:44'),
(75, 16, 22, 22, 15.000, 'gram', '2026-12-16 06:21:44'),
(76, 16, 25, 25, 1.000, 'pcs', '2026-12-16 06:21:44'),
(77, 17, 1, 1, 1.000, 'butir', '2026-12-16 07:35:48'),
(78, 17, 4, 4, 2.000, 'pcs', '2026-12-16 07:35:48'),
(79, 17, 5, 5, 8.000, 'gram', '2026-12-16 07:35:48'),
(80, 17, 9, 9, 5.000, 'pcs', '2026-12-16 07:35:48'),
(81, 17, 10, 10, 1.000, 'pcs', '2026-12-16 07:35:48'),
(82, 17, 12, 12, 5.000, 'gram', '2026-12-16 07:35:48'),
(83, 17, 20, 20, 5.000, 'gram', '2026-12-16 07:35:48'),
(84, 17, 23, 23, 50.000, 'ml', '2026-12-16 07:35:48'),
(85, 17, 27, 27, 5.000, 'gram', '2026-12-16 07:35:48'),
(86, 18, 4, 4, 2.000, 'pcs', '2026-12-16 15:25:33'),
(87, 18, 5, 5, 60.000, 'gram', '2026-12-16 15:25:33'),
(88, 18, 8, 8, 1.000, 'pcs', '2026-12-16 15:25:33'),
(89, 18, 9, 9, 8.000, 'pcs', '2026-12-16 15:25:33'),
(90, 18, 10, 10, 1.000, 'pcs', '2026-12-16 15:25:33'),
(91, 18, 23, 23, 75.000, 'ml', '2026-12-16 15:25:33'),
(92, 19, 1, 1, 1.000, 'butir', '2026-12-16 15:27:41'),
(93, 19, 5, 5, 10.000, 'gram', '2026-12-16 15:27:41'),
(94, 19, 6, 6, 30.000, 'gram', '2026-12-16 15:27:41'),
(95, 19, 7, 7, 3.000, 'pcs', '2026-12-16 15:27:41'),
(96, 19, 10, 10, 1.000, 'pcs', '2026-12-16 15:27:41'),
(97, 19, 11, 11, 5.000, 'gram', '2026-12-16 15:27:41'),
(98, 19, 12, 12, 5.000, 'gram', '2026-12-16 15:27:41'),
(99, 19, 17, 17, 10.000, 'ml', '2026-12-16 15:27:41'),
(100, 19, 20, 20, 10.000, 'gram', '2026-12-16 15:27:41'),
(101, 19, 22, 22, 15.000, 'gram', '2026-12-16 15:27:41'),
(102, 20, 1, 1, 1.000, 'butir', '2026-12-17 02:52:10'),
(103, 20, 4, 4, 2.000, 'pcs', '2026-12-17 02:52:10'),
(104, 20, 5, 5, 8.000, 'gram', '2026-12-17 02:52:10'),
(105, 20, 9, 9, 5.000, 'pcs', '2026-12-17 02:52:10'),
(106, 20, 10, 10, 1.000, 'pcs', '2026-12-17 02:52:10'),
(107, 20, 12, 12, 5.000, 'gram', '2026-12-17 02:52:10'),
(108, 20, 20, 20, 5.000, 'gram', '2026-12-17 02:52:11'),
(109, 20, 23, 23, 50.000, 'ml', '2026-12-17 02:52:11'),
(110, 20, 27, 27, 5.000, 'gram', '2026-12-17 02:52:11'),
(111, 21, 2, 2, 1.000, 'pcs', '2026-12-17 03:19:17'),
(112, 21, 3, 3, 5.000, 'ml', '2026-12-17 03:19:17'),
(113, 21, 11, 11, 5.000, 'gram', '2026-12-17 03:19:17'),
(114, 21, 13, 13, 3.000, 'gram', '2026-12-17 03:19:17'),
(115, 21, 14, 14, 5.000, 'ml', '2026-12-17 03:19:17'),
(116, 21, 16, 16, 15.000, 'ml', '2026-12-17 03:19:17'),
(117, 21, 19, 19, 10.000, 'gram', '2026-12-17 03:19:17'),
(118, 21, 21, 21, 8.000, 'gram', '2026-12-17 03:19:17'),
(119, 21, 24, 24, 25.000, 'gram', '2026-12-17 03:19:17'),
(120, 21, 26, 26, 20.000, 'gram', '2026-12-17 03:19:17'),
(121, 22, 1, 1, 1.000, 'butir', '2026-12-17 03:27:27'),
(122, 22, 4, 4, 2.000, 'pcs', '2026-12-17 03:27:27'),
(123, 22, 5, 5, 8.000, 'gram', '2026-12-17 03:27:27'),
(124, 22, 9, 9, 5.000, 'pcs', '2026-12-17 03:27:27'),
(125, 22, 10, 10, 1.000, 'pcs', '2026-12-17 03:27:27'),
(126, 22, 12, 12, 5.000, 'gram', '2026-12-17 03:27:27'),
(127, 22, 20, 20, 5.000, 'gram', '2026-12-17 03:27:27'),
(128, 22, 23, 23, 50.000, 'ml', '2026-12-17 03:27:27'),
(129, 22, 27, 27, 5.000, 'gram', '2026-12-17 03:27:27'),
(150, 27, 1, 1, 2.000, 'butir', '2026-12-17 03:30:45'),
(151, 27, 4, 4, 4.000, 'pcs', '2026-12-17 03:30:45'),
(152, 27, 5, 5, 16.000, 'gram', '2026-12-17 03:30:45'),
(153, 27, 9, 9, 10.000, 'pcs', '2026-12-17 03:30:45'),
(154, 27, 10, 10, 2.000, 'pcs', '2026-12-17 03:30:45'),
(155, 27, 12, 12, 10.000, 'gram', '2026-12-17 03:30:45'),
(156, 27, 20, 20, 10.000, 'gram', '2026-12-17 03:30:45'),
(157, 27, 23, 23, 100.000, 'ml', '2026-12-17 03:30:45'),
(158, 27, 27, 27, 10.000, 'gram', '2026-12-17 03:30:45'),
(182, 31, 4, 4, 2.000, 'pcs', '2026-12-17 03:37:31'),
(183, 31, 5, 5, 60.000, 'gram', '2026-12-17 03:37:31'),
(184, 31, 8, 8, 1.000, 'pcs', '2026-12-17 03:37:31'),
(185, 31, 9, 9, 8.000, 'pcs', '2026-12-17 03:37:31'),
(186, 31, 10, 10, 1.000, 'pcs', '2026-12-17 03:37:31'),
(187, 31, 23, 23, 75.000, 'ml', '2026-12-17 03:37:31'),
(192, 36, 5, 5, 180.000, 'gram', '2026-12-17 03:45:45'),
(193, 36, 9, 9, 30.000, 'pcs', '2026-12-17 03:45:45'),
(194, 36, 10, 10, 6.000, 'pcs', '2026-12-17 03:45:45'),
(195, 36, 23, 23, 225.000, 'ml', '2026-12-17 03:45:45'),
(208, 39, 2, 2, 1.000, 'pcs', '2026-12-17 03:46:30'),
(209, 39, 2, 30, 1.000, 'pcs', '2026-12-17 03:46:30'),
(210, 39, 12, 12, 4.000, 'gram', '2026-12-17 03:46:30'),
(211, 39, 12, 36, 6.000, 'gram', '2026-12-17 03:46:30'),
(212, 39, 14, 14, 10.000, 'ml', '2026-12-17 03:46:30'),
(213, 39, 16, 16, 30.000, 'ml', '2026-12-17 03:46:30'),
(214, 39, 18, 18, 60.000, 'gram', '2026-12-17 03:46:30'),
(215, 39, 19, 19, 20.000, 'gram', '2026-12-17 03:46:30'),
(216, 39, 26, 26, 40.000, 'gram', '2026-12-17 03:46:30'),
(217, 39, 28, 28, 20.000, 'gram', '2026-12-17 03:46:30'),
(218, 39, 4, 4, 2.000, 'pcs', '2026-12-17 03:46:30'),
(219, 39, 5, 5, 60.000, 'gram', '2026-12-17 03:46:30'),
(220, 39, 8, 8, 1.000, 'pcs', '2026-12-17 03:46:30'),
(221, 39, 9, 9, 8.000, 'pcs', '2026-12-17 03:46:30'),
(222, 39, 10, 10, 1.000, 'pcs', '2026-12-17 03:46:30'),
(223, 39, 23, 23, 75.000, 'ml', '2026-12-17 03:46:30'),
(224, 40, 2, 30, 1.000, 'pcs', '2026-12-17 03:46:57'),
(225, 40, 3, 3, 5.000, 'ml', '2026-12-17 03:46:57'),
(226, 40, 11, 11, 5.000, 'gram', '2026-12-17 03:46:57'),
(227, 40, 13, 13, 3.000, 'gram', '2026-12-17 03:46:57'),
(228, 40, 14, 14, 5.000, 'ml', '2026-12-17 03:46:57'),
(229, 40, 16, 16, 15.000, 'ml', '2026-12-17 03:46:57'),
(230, 40, 19, 19, 10.000, 'gram', '2026-12-17 03:46:57'),
(231, 40, 21, 21, 8.000, 'gram', '2026-12-17 03:46:57'),
(232, 40, 24, 24, 25.000, 'gram', '2026-12-17 03:46:57'),
(233, 40, 26, 26, 20.000, 'gram', '2026-12-17 03:46:57'),
(234, 40, 2, 30, 1.000, 'pcs', '2026-12-17 03:46:57'),
(235, 40, 12, 36, 5.000, 'gram', '2026-12-17 03:46:57'),
(236, 40, 14, 14, 5.000, 'ml', '2026-12-17 03:46:57'),
(237, 40, 16, 16, 15.000, 'ml', '2026-12-17 03:46:57'),
(238, 40, 18, 18, 30.000, 'gram', '2026-12-17 03:46:57'),
(239, 40, 19, 19, 10.000, 'gram', '2026-12-17 03:46:57'),
(240, 40, 26, 26, 20.000, 'gram', '2026-12-17 03:46:57'),
(241, 40, 28, 28, 10.000, 'gram', '2026-12-17 03:46:57'),
(242, 40, 1, 1, 1.000, 'butir', '2026-12-17 03:46:57'),
(243, 40, 5, 5, 60.000, 'gram', '2026-12-17 03:46:57'),
(244, 40, 7, 7, 3.000, 'pcs', '2026-12-17 03:46:57'),
(245, 40, 9, 9, 1.000, 'pcs', '2026-12-17 03:46:57'),
(246, 40, 9, 34, 7.000, 'pcs', '2026-12-17 03:46:57'),
(247, 40, 10, 10, 2.000, 'pcs', '2026-12-17 03:46:57'),
(248, 40, 12, 36, 3.000, 'gram', '2026-12-17 03:46:57'),
(249, 40, 20, 20, 5.000, 'gram', '2026-12-17 03:46:57'),
(250, 40, 23, 23, 75.000, 'ml', '2026-12-17 03:46:57'),
(251, 40, 12, 36, 3.000, 'gram', '2026-12-17 03:46:57'),
(252, 40, 14, 14, 5.000, 'ml', '2026-12-17 03:46:57'),
(253, 40, 16, 16, 10.000, 'ml', '2026-12-17 03:46:57'),
(254, 40, 17, 17, 200.000, 'ml', '2026-12-17 03:46:57'),
(255, 40, 25, 25, 5.000, 'pcs', '2026-12-17 03:46:57'),
(256, 40, 26, 26, 20.000, 'gram', '2026-12-17 03:46:57'),
(257, 40, 28, 28, 15.000, 'gram', '2026-12-17 03:46:57'),
(262, 42, 2, 30, 3.000, 'pcs', '2026-12-17 03:47:31'),
(263, 42, 12, 36, 15.000, 'gram', '2026-12-17 03:47:31'),
(264, 42, 14, 14, 15.000, 'ml', '2026-12-17 03:47:31'),
(265, 42, 16, 16, 45.000, 'ml', '2026-12-17 03:47:31'),
(266, 42, 18, 18, 90.000, 'gram', '2026-12-17 03:47:31'),
(267, 42, 19, 19, 30.000, 'gram', '2026-12-17 03:47:31'),
(268, 42, 26, 26, 60.000, 'gram', '2026-12-17 03:47:31'),
(269, 42, 28, 28, 30.000, 'gram', '2026-12-17 03:47:31'),
(274, 44, 1, 1, 1.000, 'butir', '2026-12-17 03:49:20'),
(275, 44, 4, 4, 2.000, 'pcs', '2026-12-17 03:49:20'),
(276, 44, 5, 5, 8.000, 'gram', '2026-12-17 03:49:20'),
(277, 44, 9, 34, 5.000, 'pcs', '2026-12-17 03:49:20'),
(278, 44, 10, 10, 1.000, 'pcs', '2026-12-17 03:49:20'),
(279, 44, 12, 36, 5.000, 'gram', '2026-12-17 03:49:20'),
(280, 44, 20, 20, 5.000, 'gram', '2026-12-17 03:49:20'),
(281, 44, 23, 23, 50.000, 'ml', '2026-12-17 03:49:20'),
(282, 44, 27, 27, 5.000, 'gram', '2026-12-17 03:49:20'),
(336, 51, 1, 1, 3.000, 'butir', '2026-12-17 03:56:45'),
(337, 51, 4, 4, 3.000, 'pcs', '2026-12-17 03:56:45'),
(338, 51, 4, 33, 3.000, 'pcs', '2026-12-17 03:56:45'),
(339, 51, 5, 44, 24.000, 'gram', '2026-12-17 03:56:45'),
(340, 51, 9, 34, 15.000, 'pcs', '2026-12-17 03:56:45'),
(341, 51, 10, 10, 3.000, 'pcs', '2026-12-17 03:56:45'),
(342, 51, 12, 36, 15.000, 'gram', '2026-12-17 03:56:45'),
(343, 51, 20, 20, 15.000, 'gram', '2026-12-17 03:56:45'),
(344, 51, 23, 23, 50.000, 'ml', '2026-12-17 03:56:45'),
(345, 51, 23, 43, 100.000, 'ml', '2026-12-17 03:56:45'),
(346, 51, 27, 27, 15.000, 'gram', '2026-12-17 03:56:45'),
(347, 52, 2, 30, 1.000, 'pcs', '2026-12-17 04:05:06'),
(348, 52, 12, 46, 5.000, 'gram', '2026-12-17 04:05:06'),
(349, 52, 14, 40, 5.000, 'ml', '2026-12-17 04:05:06'),
(350, 52, 16, 16, 15.000, 'ml', '2026-12-17 04:05:06'),
(351, 52, 18, 18, 20.000, 'gram', '2026-12-17 04:05:06'),
(352, 52, 18, 39, 10.000, 'gram', '2026-12-17 04:05:06'),
(353, 52, 19, 19, 10.000, 'gram', '2026-12-17 04:05:06'),
(354, 52, 26, 26, 20.000, 'gram', '2026-12-17 04:05:06'),
(355, 52, 28, 28, 10.000, 'gram', '2026-12-17 04:05:06'),
(356, 52, 12, 46, 3.000, 'gram', '2026-12-17 04:05:06'),
(357, 52, 14, 40, 5.000, 'ml', '2026-12-17 04:05:06'),
(358, 52, 16, 16, 10.000, 'ml', '2026-12-17 04:05:06'),
(359, 52, 25, 25, 5.000, 'pcs', '2026-12-17 04:05:06'),
(360, 52, 26, 26, 20.000, 'gram', '2026-12-17 04:05:06'),
(361, 52, 28, 28, 15.000, 'gram', '2026-12-17 04:05:06'),
(362, 53, 1, 1, 5.000, 'butir', '2026-12-17 04:24:39'),
(363, 53, 4, 33, 10.000, 'pcs', '2026-12-17 04:24:39'),
(364, 53, 5, 44, 40.000, 'gram', '2026-12-17 04:24:39'),
(365, 53, 9, 34, 25.000, 'pcs', '2026-12-17 04:24:39'),
(366, 53, 10, 10, 5.000, 'pcs', '2026-12-17 04:24:39'),
(367, 53, 12, 46, 25.000, 'gram', '2026-12-17 04:24:39'),
(368, 53, 20, 20, 25.000, 'gram', '2026-12-17 04:24:39'),
(369, 53, 23, 43, 250.000, 'ml', '2026-12-17 04:24:39'),
(370, 53, 27, 27, 25.000, 'gram', '2026-12-17 04:24:39'),
(371, 54, 4, 33, 2.000, 'pcs', '2026-12-17 04:24:42'),
(372, 54, 5, 44, 60.000, 'gram', '2026-12-17 04:24:42'),
(373, 54, 8, 8, 1.000, 'pcs', '2026-12-17 04:24:42'),
(374, 54, 9, 34, 8.000, 'pcs', '2026-12-17 04:24:42'),
(375, 54, 10, 10, 1.000, 'pcs', '2026-12-17 04:24:42'),
(376, 54, 23, 43, 75.000, 'ml', '2026-12-17 04:24:42'),
(377, 55, 1, 1, 1.000, 'butir', '2026-12-17 04:26:15'),
(378, 55, 4, 33, 2.000, 'pcs', '2026-12-17 04:26:15'),
(379, 55, 5, 44, 8.000, 'gram', '2026-12-17 04:26:15'),
(380, 55, 9, 34, 5.000, 'pcs', '2026-12-17 04:26:15'),
(381, 55, 10, 10, 1.000, 'pcs', '2026-12-17 04:26:16'),
(382, 55, 12, 46, 5.000, 'gram', '2026-12-17 04:26:16'),
(383, 55, 20, 20, 5.000, 'gram', '2026-12-17 04:26:16'),
(384, 55, 23, 43, 50.000, 'ml', '2026-12-17 04:26:16'),
(385, 55, 27, 27, 5.000, 'gram', '2026-12-17 04:26:16'),
(386, 56, 2, 30, 1.000, 'pcs', '2026-12-17 04:29:44'),
(387, 56, 12, 46, 5.000, 'gram', '2026-12-17 04:29:44'),
(388, 56, 14, 40, 5.000, 'ml', '2026-12-17 04:29:44'),
(389, 56, 16, 16, 15.000, 'ml', '2026-12-17 04:29:44'),
(390, 56, 18, 39, 30.000, 'gram', '2026-12-17 04:29:44'),
(391, 56, 19, 19, 10.000, 'gram', '2026-12-17 04:29:44'),
(392, 56, 26, 26, 20.000, 'gram', '2026-12-17 04:29:44'),
(393, 56, 28, 28, 10.000, 'gram', '2026-12-17 04:29:44'),
(394, 57, 1, 1, 1.000, 'butir', '2026-12-17 04:40:57'),
(395, 57, 4, 33, 2.000, 'pcs', '2026-12-17 04:40:57'),
(396, 57, 5, 44, 8.000, 'gram', '2026-12-17 04:40:57'),
(397, 57, 9, 34, 5.000, 'pcs', '2026-12-17 04:40:57'),
(398, 57, 10, 10, 1.000, 'pcs', '2026-12-17 04:40:57'),
(399, 57, 12, 46, 5.000, 'gram', '2026-12-17 04:40:57'),
(400, 57, 20, 20, 5.000, 'gram', '2026-12-17 04:40:57'),
(401, 57, 23, 43, 50.000, 'ml', '2026-12-17 04:40:57'),
(402, 57, 27, 27, 5.000, 'gram', '2026-12-17 04:40:57'),
(403, 62, 4, 33, 2.000, 'pcs', '2026-12-17 04:44:12'),
(404, 62, 5, 44, 60.000, 'gram', '2026-12-17 04:44:12'),
(405, 62, 8, 8, 1.000, 'pcs', '2026-12-17 04:44:12'),
(406, 62, 9, 34, 8.000, 'pcs', '2026-12-17 04:44:12'),
(407, 62, 10, 10, 1.000, 'pcs', '2026-12-17 04:44:12'),
(408, 62, 23, 43, 75.000, 'ml', '2026-12-17 04:44:12'),
(409, 63, 2, 30, 2.000, 'pcs', '2026-12-17 04:55:58'),
(410, 63, 12, 46, 10.000, 'gram', '2026-12-17 04:55:58'),
(411, 63, 14, 40, 10.000, 'ml', '2026-12-17 04:55:58'),
(412, 63, 16, 16, 30.000, 'ml', '2026-12-17 04:55:58'),
(413, 63, 18, 39, 60.000, 'gram', '2026-12-17 04:55:58'),
(414, 63, 19, 19, 20.000, 'gram', '2026-12-17 04:55:58'),
(415, 63, 26, 26, 40.000, 'gram', '2026-12-17 04:55:58'),
(416, 63, 28, 28, 20.000, 'gram', '2026-12-17 04:55:58'),
(417, 63, 3, 3, 15.000, 'ml', '2026-12-17 04:55:58'),
(418, 63, 5, 44, 45.000, 'gram', '2026-12-17 04:55:58'),
(419, 63, 11, 11, 15.000, 'gram', '2026-12-17 04:55:58'),
(420, 63, 12, 46, 9.000, 'gram', '2026-12-17 04:55:58'),
(421, 63, 16, 16, 24.000, 'ml', '2026-12-17 04:55:58'),
(422, 63, 21, 21, 30.000, 'gram', '2026-12-17 04:55:58'),
(423, 63, 25, 25, 15.000, 'pcs', '2026-12-17 04:55:58'),
(430, 71, 2, 47, 1.000, 'pcs', '2026-12-17 05:15:46'),
(431, 71, 12, 46, 5.000, 'gram', '2026-12-17 05:15:46'),
(432, 71, 14, 40, 5.000, 'ml', '2026-12-17 05:15:46'),
(433, 71, 16, 16, 15.000, 'ml', '2026-12-17 05:15:46'),
(434, 71, 18, 39, 30.000, 'gram', '2026-12-17 05:15:46'),
(435, 71, 19, 19, 10.000, 'gram', '2026-12-17 05:15:46'),
(436, 71, 26, 26, 20.000, 'gram', '2026-12-17 05:15:46'),
(437, 71, 28, 28, 10.000, 'gram', '2026-12-17 05:15:46'),
(438, 72, 5, 44, 120.000, 'gram', '2026-12-17 05:43:39'),
(439, 72, 9, 34, 20.000, 'pcs', '2026-12-17 05:43:39'),
(440, 72, 10, 10, 4.000, 'pcs', '2026-12-17 05:43:39'),
(441, 72, 23, 43, 150.000, 'ml', '2026-12-17 05:43:39');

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
(3, 3, 3, 500.000, 50.00, 25000.00, '2026-12-14', 'AKTIF', 'Stok awal bahan baru', 'admin', '2026-12-14 04:32:07'),
(4, 4, 6, 25.000, 1000.00, 25000.00, '2026-12-15', 'AKTIF', 'Stok awal bahan baru', 'admin', '2026-12-15 05:45:17'),
(5, 5, 7, 750.000, 16.00, 12000.00, '2026-12-15', 'AKTIF', 'Stok awal bahan baru', 'admin', '2026-12-15 05:48:42'),
(6, 6, 8, 750.000, 28.00, 21000.00, '2026-12-15', 'AKTIF', 'Stok awal bahan baru', 'admin', '2026-12-15 05:54:26'),
(7, 7, 9, 20.000, 700.00, 14000.00, '2026-12-15', 'AKTIF', 'Stok awal bahan baru', 'admin', '2026-12-15 08:22:39'),
(8, 8, 10, 20.000, 1000.00, 20000.00, '2026-12-15', 'AKTIF', 'Stok awal bahan baru', 'admin', '2026-12-15 08:23:43'),
(9, 9, 11, 100.000, 200.00, 20000.00, '2026-12-15', 'AKTIF', 'Stok awal bahan baru', 'admin', '2026-12-15 08:24:12'),
(10, 10, 12, 75.000, 320.00, 24000.00, '2026-12-15', 'AKTIF', 'Stok awal bahan baru', 'admin', '2026-12-15 08:29:44'),
(11, 11, 13, 250.000, 24.00, 6000.00, '2026-12-15', 'AKTIF', 'Stok awal bahan baru', 'admin', '2026-12-15 08:30:15'),
(12, 12, 14, 100.000, 100.00, 10000.00, '2026-12-15', 'AKTIF', 'Stok awal bahan baru', 'admin', '2026-12-15 08:32:08'),
(13, 13, 15, 220.000, 45.45, 10000.00, '2026-12-15', 'AKTIF', 'Stok awal bahan baru', 'admin', '2026-12-15 08:32:53'),
(14, 14, 16, 225.000, 44.44, 10000.00, '2026-12-15', 'AKTIF', 'Stok awal bahan baru', 'admin', '2026-12-15 08:33:19'),
(15, 15, 17, 100.000, 30.00, 3000.00, '2026-12-15', 'AKTIF', 'Stok awal bahan baru', 'admin', '2026-12-15 08:34:27'),
(16, 16, 18, 1000.000, 23.00, 23000.00, '2026-12-15', 'AKTIF', 'Stok awal bahan baru', 'admin', '2026-12-15 08:35:09'),
(17, 17, 19, 1000.000, 19.00, 19000.00, '2026-12-15', 'AKTIF', 'Stok awal bahan baru', 'admin', '2026-12-15 08:35:45'),
(18, 18, 20, 500.000, 42.00, 21000.00, '2026-12-15', 'AKTIF', 'Stok awal bahan baru', 'admin', '2026-12-15 08:36:09'),
(19, 19, 21, 250.000, 60.00, 15000.00, '2026-12-15', 'AKTIF', 'Stok awal bahan baru', 'admin', '2026-12-15 08:36:46'),
(20, 20, 22, 250.000, 80.00, 20000.00, '2026-12-15', 'AKTIF', 'Stok awal bahan baru', 'admin', '2026-12-15 08:37:17'),
(21, 21, 23, 100.000, 120.00, 12000.00, '2026-12-15', 'AKTIF', 'Stok awal bahan baru', 'admin', '2026-12-15 08:37:45'),
(22, 22, 24, 1000.000, 41.00, 41000.00, '2026-12-15', 'AKTIF', 'Stok awal bahan baru', 'admin', '2026-12-15 08:38:42'),
(23, 23, 25, 1000.000, 10.00, 10000.00, '2026-12-15', 'AKTIF', 'Stok awal bahan baru', 'admin', '2026-12-15 08:39:34'),
(24, 24, 26, 500.000, 70.00, 35000.00, '2026-12-15', 'AKTIF', 'Stok awal bahan baru', 'admin', '2026-12-15 08:40:16'),
(25, 25, 27, 60.000, 566.67, 34000.00, '2026-12-15', 'AKTIF', 'Stok awal bahan baru', 'admin', '2026-12-15 08:40:49'),
(26, 26, 28, 1000.000, 15.00, 15000.00, '2026-12-15', 'AKTIF', 'Stok awal bahan baru', 'admin', '2026-12-15 08:41:51'),
(27, 27, 29, 1000.000, 22.00, 22000.00, '2026-12-15', 'AKTIF', 'Stok awal bahan baru', 'admin', '2026-12-15 08:52:17'),
(28, 28, 30, 1250.000, 32.00, 40000.00, '2026-12-15', 'AKTIF', 'Stok awal bahan baru', 'admin', '2026-12-15 14:47:14'),
(29, 7, 38, 20.000, 600.00, 12000.00, '2026-12-17', 'AKTIF', 'pemasok', 'admin', '2026-12-17 01:14:51'),
(30, 2, 39, 10.000, 1600.00, 16000.00, '2026-12-17', 'AKTIF', NULL, 'admin', '2026-12-17 01:53:00'),
(31, 1, 40, 88.000, 2727.27, 240000.00, '2026-12-17', 'AKTIF', 'pemasok', 'admin', '2026-12-17 02:07:08'),
(32, 24, 41, 500.000, 80.00, 40000.00, '2026-12-17', 'AKTIF', NULL, 'admin', '2026-12-17 03:38:41'),
(33, 4, 42, 25.000, 1000.00, 25000.00, '2026-12-17', 'AKTIF', NULL, 'admin', '2026-12-17 03:40:28'),
(34, 9, 43, 100.000, 220.00, 22000.00, '2026-12-17', 'AKTIF', NULL, 'admin', '2026-12-17 03:42:24'),
(35, 21, 44, 500.000, 40.00, 20000.00, '2026-12-17', 'AKTIF', NULL, 'admin', '2026-12-17 03:45:07'),
(36, 12, 45, 100.000, 100.00, 10000.00, '2026-12-17', 'AKTIF', NULL, 'admin', '2026-12-17 03:46:21'),
(37, 15, 46, 250.000, 12.00, 3000.00, '2026-12-17', 'AKTIF', NULL, 'admin', '2026-12-17 03:47:53'),
(38, 20, 47, 250.000, 80.00, 20000.00, '2026-12-17', 'AKTIF', NULL, 'admin', '2026-12-17 03:51:03'),
(39, 18, 48, 500.000, 44.00, 22000.00, '2026-12-17', 'AKTIF', NULL, 'admin', '2026-12-17 03:51:47'),
(40, 14, 49, 225.000, 44.44, 10000.00, '2026-12-17', 'AKTIF', NULL, 'admin', '2026-12-17 03:52:40'),
(41, 6, 50, 3000.000, 26.67, 80000.00, '2026-12-17', 'AKTIF', NULL, 'admin', '2026-12-17 03:54:09'),
(42, 19, 51, 1000.000, 30.00, 30000.00, '2026-12-17', 'AKTIF', NULL, 'admin', '2026-12-17 03:54:50'),
(43, 23, 52, 2000.000, 12.00, 24000.00, '2026-12-17', 'AKTIF', NULL, 'admin', '2026-12-17 03:55:36'),
(44, 5, 53, 750.000, 16.00, 12000.00, '2026-12-17', 'AKTIF', NULL, 'admin', '2026-12-17 03:56:27'),
(45, 10, 54, 75.000, 320.00, 24000.00, '2026-12-17', 'AKTIF', NULL, 'admin', '2026-12-17 03:56:51'),
(46, 12, 55, 100.000, 100.00, 10000.00, '2026-12-17', 'AKTIF', NULL, 'admin', '2026-12-17 03:57:18'),
(47, 2, 56, 30.000, 1600.00, 48000.00, '2026-12-17', 'AKTIF', NULL, 'admin', '2026-12-17 03:57:52'),
(48, 1, 57, 18.000, 1333.33, 24000.00, '2026-12-17', 'AKTIF', NULL, 'admin', '2026-12-17 03:58:37');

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
(7, 8, 'PEMBATALAN', 'Berubah pikiran', 'SELESAI', NULL, 0.00, NULL, NULL, '2026-12-14 08:02:32'),
(8, 17, 'PEMBATALAN', 'Berubah pikiran', 'SELESAI', NULL, 0.00, NULL, NULL, '2026-12-16 08:28:17');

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
(4, 9, 1, 'Rehandra', '081275070345', 'Jl. Keramat, No.12, RT 002/RW 003, Cimato, Cijakung, Bekasi, Jawa Barat, 16214', 'https://maps.app.goo.gl/CVyUxG7HdrUi2xnF6?g_st=aw', NULL, NULL, NULL, 3.50, 20000.00, 'DIKONFIRMASI', NULL, NULL, 'TIBA', NULL, NULL, '2026-12-14 16:56:42', '2026-12-14 08:40:17', '2026-12-14 09:56:42'),
(5, 11, 2, 'nazwa', '0897654321', 'jl mawar, RT 001/RW 001, jatiwaringin, pondok gede, bekasi, Jawa Barat, 17411', 'https://maps.app.goo.gl/W91GsgtYaSQa49Z49', NULL, NULL, NULL, 10.00, 46000.00, 'DIKONFIRMASI', NULL, NULL, 'TIBA', NULL, NULL, '2026-12-15 20:41:20', '2026-12-16 04:35:31', '2026-12-16 04:41:20'),
(6, 14, 3, 'Nazwa dwi rahmawati', '085150575370', 'Jl veteran, RT 5/RW 8, Ciderum, Caringin, Bogor, Jawa Barat, 16720', 'https://maps.app.goo.gl/MgfLJenBYEdd7kYh6?g_st=ac', NULL, NULL, NULL, 1.00, 10000.00, 'DIKONFIRMASI', NULL, NULL, 'TIBA', NULL, NULL, '2026-12-15 20:50:16', '2026-12-16 04:47:53', '2026-12-16 04:50:16'),
(7, 19, 3, 'Nazwa dwi rahmawati', '085150575370', 'Jl veteran, RT 5/RW 8, Ciderum, Caringin, Bogor, Jawa Barat, 16720', 'https://maps.app.goo.gl/MgfLJenBYEdd7kYh6?g_st=ac', NULL, NULL, NULL, 1.00, 10000.00, 'DIKONFIRMASI', NULL, NULL, 'TIBA', NULL, NULL, '2026-12-16 07:28:42', '2026-12-16 15:27:41', '2026-12-16 15:28:42'),
(8, 40, 5, 'Abelio alphonso dhewa loza', '085218964823', 'Jl. Tengah No70, RT 016/RW 002, Pasar Rebo, Gedong, Pasar Rebo, Papua, 52484', 'https://maps.app.goo.gl/nQuxkbYjBBC33TwJA?g_st=ac', NULL, NULL, NULL, 10.00, 46000.00, 'DIKONFIRMASI', 'gojek', NULL, 'TIBA', NULL, NULL, '2026-12-16 19:50:30', '2026-12-17 03:46:57', '2026-12-17 03:50:30'),
(9, 54, 7, 'raka', '081295984250', 'Rawa Kebo, RT 3/RW 4, cimpaeun, tapos, Depok, jawa barat, 16459', 'https://www.google.com/maps/place/6%C2%B026\'44.1%22S+106%C2%B052\'23.2%22E/@-6.4455836,106.8705414,17z/data=!3m1!4b1!4m4!3m3!8m2!3d-6.4455836!4d106.8731163?hl=en&entry=ttu&g_ep=EgoyMDI2MTIxNC4wIKXMDSoASAFQAw%3D%3D', NULL, NULL, NULL, 1.00, 10000.00, 'DIKONFIRMASI', 'lagi diantar', 'https://maps.app.goo.gl/W91GsgtYaSQa49Z49', 'TIBA', NULL, NULL, '2026-12-16 20:29:39', '2026-12-17 04:24:42', '2026-12-17 04:29:39'),
(10, 55, 8, 'zaskia nazwa', '08123456789', 'jl. melotot, RT 001/RW 002, jatiwar, pono, bekasi, Jawa barat, 14711', 'https://maps.app.goo.gl/W91GsgtYaSQa49Z49', NULL, NULL, NULL, 3.50, 20000.00, 'DIKONFIRMASI', 'otw', 'https://maps.app.goo.gl/W91GsgtYaSQa49Z49', 'TIBA', NULL, NULL, '2026-12-16 20:30:08', '2026-12-17 04:26:16', '2026-12-17 04:30:08');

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
(1, 'https://maps.app.goo.gl/CVyUxG7HdrUi2xnF6?g_st=aw', 'assets/images/store/f91bf4dd983f861f6bedfb3e0353864a.jpg', '{\"1\":{\"status\":\"open\",\"open\":\"10:00\",\"close\":\"17:00\"},\"2\":{\"status\":\"open\",\"open\":\"10:00\",\"close\":\"17:00\"},\"3\":{\"status\":\"open\",\"open\":\"10:00\",\"close\":\"17:00\"},\"4\":{\"status\":\"open\",\"open\":\"10:00\",\"close\":\"17:00\"},\"5\":{\"status\":\"open\",\"open\":\"10:00\",\"close\":\"17:00\"},\"6\":{\"status\":\"closed\",\"open\":\"\",\"close\":\"\"},\"7\":{\"status\":\"closed\",\"open\":\"\",\"close\":\"\"}}');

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
(21, 11, 4, 2.000, 'pcs', NULL, '2026-12-15 08:52:36', '2026-12-15 08:52:36'),
(22, 11, 9, 5.000, 'pcs', NULL, '2026-12-15 08:52:36', '2026-12-15 08:52:36'),
(23, 11, 20, 5.000, 'gram', NULL, '2026-12-15 08:52:36', '2026-12-15 08:52:36'),
(24, 11, 23, 50.000, 'ml', NULL, '2026-12-15 08:52:36', '2026-12-15 08:52:36'),
(25, 11, 5, 8.000, 'gram', NULL, '2026-12-15 08:52:36', '2026-12-15 08:52:36'),
(26, 11, 10, 1.000, 'pcs', NULL, '2026-12-15 08:52:36', '2026-12-15 08:52:36'),
(27, 11, 12, 5.000, 'gram', NULL, '2026-12-15 08:52:36', '2026-12-15 08:52:36'),
(28, 11, 1, 1.000, 'butir', NULL, '2026-12-15 08:52:36', '2026-12-15 08:52:36'),
(29, 11, 27, 5.000, 'gram', NULL, '2026-12-15 08:52:36', '2026-12-15 08:52:36'),
(30, 12, 23, 75.000, 'ml', NULL, '2026-12-15 11:59:10', '2026-12-15 11:59:10'),
(31, 12, 9, 8.000, 'pcs', NULL, '2026-12-15 11:59:10', '2026-12-15 11:59:10'),
(32, 12, 10, 1.000, 'pcs', NULL, '2026-12-15 11:59:10', '2026-12-15 11:59:10'),
(33, 12, 5, 60.000, 'gram', NULL, '2026-12-15 11:59:10', '2026-12-15 11:59:10'),
(34, 12, 4, 2.000, 'pcs', NULL, '2026-12-15 11:59:10', '2026-12-15 11:59:10'),
(35, 12, 8, 1.000, 'pcs', NULL, '2026-12-15 11:59:10', '2026-12-15 11:59:10'),
(36, 9, 23, 75.000, 'ml', NULL, '2026-12-15 12:01:13', '2026-12-15 12:01:13'),
(37, 9, 9, 10.000, 'pcs', NULL, '2026-12-15 12:01:13', '2026-12-15 12:01:13'),
(38, 9, 10, 2.000, 'pcs', NULL, '2026-12-15 12:01:13', '2026-12-15 12:01:13'),
(39, 9, 5, 60.000, 'gram', NULL, '2026-12-15 12:01:13', '2026-12-15 12:01:13'),
(40, 10, 1, 1.000, 'butir', NULL, '2026-12-15 14:14:10', '2026-12-15 14:14:10'),
(41, 10, 23, 75.000, 'ml', NULL, '2026-12-15 14:14:10', '2026-12-15 14:14:10'),
(42, 10, 5, 60.000, 'gram', NULL, '2026-12-15 14:14:10', '2026-12-15 14:14:10'),
(43, 10, 9, 8.000, 'pcs', NULL, '2026-12-15 14:14:10', '2026-12-15 14:14:10'),
(44, 10, 10, 1.000, 'pcs', NULL, '2026-12-15 14:14:10', '2026-12-15 14:14:10'),
(45, 10, 8, 2.000, 'pcs', NULL, '2026-12-15 14:14:10', '2026-12-15 14:14:10'),
(46, 10, 20, 5.000, 'gram', NULL, '2026-12-15 14:14:10', '2026-12-15 14:14:10'),
(47, 10, 27, 3.000, 'gram', NULL, '2026-12-15 14:14:10', '2026-12-15 14:14:10'),
(48, 2, 28, 10.000, 'gram', NULL, '2026-12-15 14:50:50', '2026-12-15 14:50:50'),
(49, 2, 18, 30.000, 'gram', NULL, '2026-12-15 14:50:50', '2026-12-15 14:50:50'),
(50, 2, 14, 5.000, 'ml', NULL, '2026-12-15 14:50:50', '2026-12-15 14:50:50'),
(51, 2, 19, 10.000, 'gram', NULL, '2026-12-15 14:50:50', '2026-12-15 14:50:50'),
(52, 2, 12, 5.000, 'gram', NULL, '2026-12-15 14:50:50', '2026-12-15 14:50:50'),
(53, 2, 2, 1.000, 'pcs', NULL, '2026-12-15 14:50:50', '2026-12-15 14:50:50'),
(54, 2, 16, 15.000, 'ml', NULL, '2026-12-15 14:50:50', '2026-12-15 14:50:50'),
(55, 2, 26, 20.000, 'gram', NULL, '2026-12-15 14:50:50', '2026-12-15 14:50:50'),
(56, 1, 3, 5.000, 'ml', NULL, '2026-12-15 14:53:44', '2026-12-15 14:53:44'),
(57, 1, 2, 1.000, 'pcs', NULL, '2026-12-15 14:53:44', '2026-12-15 14:53:44'),
(58, 1, 24, 25.000, 'gram', NULL, '2026-12-15 14:53:44', '2026-12-15 14:53:44'),
(59, 1, 21, 8.000, 'gram', NULL, '2026-12-15 14:53:44', '2026-12-15 14:53:44'),
(60, 1, 14, 5.000, 'ml', NULL, '2026-12-15 14:53:44', '2026-12-15 14:53:44'),
(61, 1, 19, 10.000, 'gram', NULL, '2026-12-15 14:53:44', '2026-12-15 14:53:44'),
(62, 1, 13, 3.000, 'gram', NULL, '2026-12-15 14:53:44', '2026-12-15 14:53:44'),
(63, 1, 16, 15.000, 'ml', NULL, '2026-12-15 14:53:44', '2026-12-15 14:53:44'),
(64, 1, 26, 20.000, 'gram', NULL, '2026-12-15 14:53:44', '2026-12-15 14:53:44'),
(65, 1, 11, 5.000, 'gram', NULL, '2026-12-15 14:53:44', '2026-12-15 14:53:44'),
(66, 14, 25, 5.000, 'pcs', NULL, '2026-12-15 14:55:41', '2026-12-15 14:55:41'),
(67, 14, 26, 20.000, 'gram', NULL, '2026-12-15 14:55:41', '2026-12-15 14:55:41'),
(68, 14, 28, 15.000, 'gram', NULL, '2026-12-15 14:55:41', '2026-12-15 14:55:41'),
(69, 14, 14, 5.000, 'ml', NULL, '2026-12-15 14:55:41', '2026-12-15 14:55:41'),
(70, 14, 12, 3.000, 'gram', NULL, '2026-12-15 14:55:41', '2026-12-15 14:55:41'),
(71, 14, 16, 10.000, 'ml', NULL, '2026-12-15 14:55:41', '2026-12-15 14:55:41'),
(78, 15, 28, 15.000, 'gram', NULL, '2026-12-15 14:57:33', '2026-12-15 14:57:33'),
(79, 15, 14, 5.000, 'ml', NULL, '2026-12-15 14:57:33', '2026-12-15 14:57:33'),
(80, 15, 12, 3.000, 'gram', NULL, '2026-12-15 14:57:33', '2026-12-15 14:57:33'),
(81, 15, 17, 200.000, 'ml', NULL, '2026-12-15 14:57:33', '2026-12-15 14:57:33'),
(82, 15, 25, 5.000, 'pcs', NULL, '2026-12-15 14:57:33', '2026-12-15 14:57:33'),
(83, 15, 26, 20.000, 'gram', NULL, '2026-12-15 14:57:33', '2026-12-15 14:57:33'),
(84, 15, 16, 10.000, 'ml', NULL, '2026-12-15 14:57:33', '2026-12-15 14:57:33'),
(85, 16, 25, 5.000, 'pcs', NULL, '2026-12-15 15:00:52', '2026-12-15 15:00:52'),
(86, 16, 16, 8.000, 'ml', NULL, '2026-12-15 15:00:52', '2026-12-15 15:00:52'),
(87, 16, 12, 3.000, 'gram', NULL, '2026-12-15 15:00:52', '2026-12-15 15:00:52'),
(88, 16, 5, 15.000, 'gram', NULL, '2026-12-15 15:00:52', '2026-12-15 15:00:52'),
(89, 16, 3, 5.000, 'ml', NULL, '2026-12-15 15:00:52', '2026-12-15 15:00:52'),
(90, 16, 21, 10.000, 'gram', NULL, '2026-12-15 15:00:52', '2026-12-15 15:00:52'),
(91, 16, 11, 5.000, 'gram', NULL, '2026-12-15 15:00:52', '2026-12-15 15:00:52'),
(92, 4, 11, 50.000, 'gram', NULL, '2026-12-15 15:03:22', '2026-12-15 15:03:22'),
(93, 4, 1, 1.000, 'butir', NULL, '2026-12-15 15:03:22', '2026-12-15 15:03:22'),
(94, 4, 4, 2.000, 'pcs', NULL, '2026-12-15 15:03:22', '2026-12-15 15:03:22'),
(95, 4, 22, 15.000, 'gram', NULL, '2026-12-15 15:03:22', '2026-12-15 15:03:22'),
(96, 4, 20, 10.000, 'gram', NULL, '2026-12-15 15:03:22', '2026-12-15 15:03:22'),
(97, 4, 6, 30.000, 'gram', NULL, '2026-12-15 15:03:22', '2026-12-15 15:03:22'),
(98, 4, 5, 10.000, 'gram', NULL, '2026-12-15 15:03:22', '2026-12-15 15:03:22'),
(99, 4, 10, 1.000, 'pcs', NULL, '2026-12-15 15:03:22', '2026-12-15 15:03:22'),
(100, 4, 9, 5.000, 'pcs', NULL, '2026-12-15 15:03:22', '2026-12-15 15:03:22'),
(101, 4, 12, 5.000, 'gram', NULL, '2026-12-15 15:03:22', '2026-12-15 15:03:22'),
(102, 4, 17, 8.000, 'ml', NULL, '2026-12-15 15:03:22', '2026-12-15 15:03:22'),
(103, 6, 22, 15.000, 'gram', NULL, '2026-12-15 15:08:11', '2026-12-15 15:08:11'),
(104, 6, 6, 30.000, 'gram', NULL, '2026-12-15 15:08:11', '2026-12-15 15:08:11'),
(105, 6, 5, 10.000, 'gram', NULL, '2026-12-15 15:08:11', '2026-12-15 15:08:11'),
(106, 6, 9, 5.000, 'pcs', NULL, '2026-12-15 15:08:11', '2026-12-15 15:08:11'),
(107, 6, 10, 1.000, 'pcs', NULL, '2026-12-15 15:08:11', '2026-12-15 15:08:11'),
(108, 6, 17, 10.000, 'ml', NULL, '2026-12-15 15:08:11', '2026-12-15 15:08:11'),
(109, 6, 20, 10.000, 'gram', NULL, '2026-12-15 15:08:11', '2026-12-15 15:08:11'),
(110, 6, 1, 1.000, 'butir', NULL, '2026-12-15 15:08:11', '2026-12-15 15:08:11'),
(111, 6, 11, 5.000, 'gram', NULL, '2026-12-15 15:08:11', '2026-12-15 15:08:11'),
(112, 6, 4, 2.000, 'pcs', NULL, '2026-12-15 15:08:11', '2026-12-15 15:08:11'),
(113, 6, 8, 1.000, 'pcs', NULL, '2026-12-15 15:08:11', '2026-12-15 15:08:11'),
(114, 8, 22, 15.000, 'gram', NULL, '2026-12-15 15:10:34', '2026-12-15 15:10:34'),
(115, 8, 20, 5.000, 'gram', NULL, '2026-12-15 15:10:34', '2026-12-15 15:10:34'),
(116, 8, 6, 15.000, 'gram', NULL, '2026-12-15 15:10:34', '2026-12-15 15:10:34'),
(117, 8, 5, 10.000, 'gram', NULL, '2026-12-15 15:10:34', '2026-12-15 15:10:34'),
(118, 8, 10, 1.000, 'pcs', NULL, '2026-12-15 15:10:34', '2026-12-15 15:10:34'),
(119, 8, 12, 5.000, 'gram', NULL, '2026-12-15 15:10:34', '2026-12-15 15:10:34'),
(120, 8, 17, 10.000, 'ml', NULL, '2026-12-15 15:10:34', '2026-12-15 15:10:34'),
(121, 8, 7, 1.000, 'pcs', NULL, '2026-12-15 15:10:34', '2026-12-15 15:10:34'),
(122, 8, 25, 1.000, 'pcs', NULL, '2026-12-15 15:10:34', '2026-12-15 15:10:34'),
(123, 8, 11, 5.000, 'gram', NULL, '2026-12-15 15:10:34', '2026-12-15 15:10:34'),
(124, 8, 8, 1.000, 'pcs', NULL, '2026-12-15 15:10:34', '2026-12-15 15:10:34'),
(125, 8, 1, 1.000, 'butir', NULL, '2026-12-15 15:10:34', '2026-12-15 15:10:34'),
(126, 8, 4, 2.000, 'pcs', NULL, '2026-12-15 15:10:34', '2026-12-15 15:10:34'),
(127, 8, 9, 5.000, 'pcs', NULL, '2026-12-15 15:10:34', '2026-12-15 15:10:34'),
(128, 3, 22, 15.000, 'gram', NULL, '2026-12-15 15:12:02', '2026-12-15 15:12:02'),
(129, 3, 20, 10.000, 'gram', NULL, '2026-12-15 15:12:02', '2026-12-15 15:12:02'),
(130, 3, 6, 30.000, 'gram', NULL, '2026-12-15 15:12:02', '2026-12-15 15:12:02'),
(131, 3, 5, 10.000, 'gram', NULL, '2026-12-15 15:12:02', '2026-12-15 15:12:02'),
(132, 3, 10, 2.000, 'pcs', NULL, '2026-12-15 15:12:02', '2026-12-15 15:12:02'),
(133, 3, 12, 5.000, 'gram', NULL, '2026-12-15 15:12:02', '2026-12-15 15:12:02'),
(134, 3, 17, 10.000, 'ml', NULL, '2026-12-15 15:12:02', '2026-12-15 15:12:02'),
(135, 3, 11, 5.000, 'gram', NULL, '2026-12-15 15:12:02', '2026-12-15 15:12:02'),
(136, 3, 1, 1.000, 'butir', NULL, '2026-12-15 15:12:02', '2026-12-15 15:12:02'),
(137, 7, 22, 15.000, 'gram', NULL, '2026-12-15 15:13:48', '2026-12-15 15:13:48'),
(138, 7, 20, 10.000, 'gram', NULL, '2026-12-15 15:13:48', '2026-12-15 15:13:48'),
(139, 7, 6, 30.000, 'gram', NULL, '2026-12-15 15:13:48', '2026-12-15 15:13:48'),
(140, 7, 5, 10.000, 'gram', NULL, '2026-12-15 15:13:48', '2026-12-15 15:13:48'),
(141, 7, 10, 1.000, 'pcs', NULL, '2026-12-15 15:13:48', '2026-12-15 15:13:48'),
(142, 7, 12, 5.000, 'gram', NULL, '2026-12-15 15:13:48', '2026-12-15 15:13:48'),
(143, 7, 17, 10.000, 'ml', NULL, '2026-12-15 15:13:48', '2026-12-15 15:13:48'),
(144, 7, 7, 3.000, 'pcs', NULL, '2026-12-15 15:13:48', '2026-12-15 15:13:48'),
(145, 7, 11, 5.000, 'gram', NULL, '2026-12-15 15:13:48', '2026-12-15 15:13:48'),
(146, 7, 1, 1.000, 'butir', NULL, '2026-12-15 15:13:48', '2026-12-15 15:13:48'),
(147, 5, 22, 15.000, 'gram', NULL, '2026-12-15 15:15:49', '2026-12-15 15:15:49'),
(148, 5, 9, 5.000, 'pcs', NULL, '2026-12-15 15:15:49', '2026-12-15 15:15:49'),
(149, 5, 20, 10.000, 'gram', NULL, '2026-12-15 15:15:49', '2026-12-15 15:15:49'),
(150, 5, 6, 30.000, 'gram', NULL, '2026-12-15 15:15:49', '2026-12-15 15:15:49'),
(151, 5, 5, 10.000, 'gram', NULL, '2026-12-15 15:15:49', '2026-12-15 15:15:49'),
(152, 5, 10, 1.000, 'pcs', NULL, '2026-12-15 15:15:49', '2026-12-15 15:15:49'),
(153, 5, 12, 5.000, 'gram', NULL, '2026-12-15 15:15:49', '2026-12-15 15:15:49'),
(154, 5, 17, 10.000, 'ml', NULL, '2026-12-15 15:15:49', '2026-12-15 15:15:49'),
(155, 5, 11, 5.000, 'gram', NULL, '2026-12-15 15:15:49', '2026-12-15 15:15:49'),
(156, 5, 8, 2.000, 'pcs', NULL, '2026-12-15 15:15:49', '2026-12-15 15:15:49'),
(157, 5, 1, 1.000, 'butir', NULL, '2026-12-15 15:15:49', '2026-12-15 15:15:49'),
(158, 13, 1, 1.000, 'butir', NULL, '2026-12-17 01:09:10', '2026-12-17 01:09:10'),
(159, 13, 23, 75.000, 'ml', NULL, '2026-12-17 01:09:10', '2026-12-17 01:09:10'),
(160, 13, 20, 5.000, 'gram', NULL, '2026-12-17 01:09:10', '2026-12-17 01:09:10'),
(161, 13, 9, 8.000, 'pcs', NULL, '2026-12-17 01:09:10', '2026-12-17 01:09:10'),
(162, 13, 10, 2.000, 'pcs', NULL, '2026-12-17 01:09:10', '2026-12-17 01:09:10'),
(163, 13, 7, 3.000, 'pcs', NULL, '2026-12-17 01:09:10', '2026-12-17 01:09:10'),
(164, 13, 5, 60.000, 'gram', NULL, '2026-12-17 01:09:10', '2026-12-17 01:09:10'),
(165, 13, 12, 3.000, 'gram', NULL, '2026-12-17 01:09:10', '2026-12-17 01:09:10');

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
(10, 'TERPAKAI', '2026-12-14 11:53:53'),
(11, 'TERPAKAI', '2026-12-16 04:35:31'),
(12, 'TERPAKAI', '2026-12-16 04:38:42'),
(13, 'TERPAKAI', '2026-12-16 04:45:54'),
(14, 'TERPAKAI', '2026-12-16 04:47:53'),
(15, 'TERPAKAI', '2026-12-16 04:52:20'),
(16, 'TERPAKAI', '2026-12-16 06:21:44'),
(17, 'DILEPAS', '2026-12-16 07:35:48'),
(18, 'TERPAKAI', '2026-12-16 15:25:33'),
(19, 'TERPAKAI', '2026-12-16 15:27:41'),
(20, 'TERPAKAI', '2026-12-17 02:52:11'),
(21, 'TERPAKAI', '2026-12-17 03:19:17'),
(22, 'TERPAKAI', '2026-12-17 03:27:27'),
(27, 'TERPAKAI', '2026-12-17 03:30:45'),
(31, 'TERPAKAI', '2026-12-17 03:37:31'),
(36, 'TERPAKAI', '2026-12-17 03:45:45'),
(39, 'TERPAKAI', '2026-12-17 03:46:30'),
(40, 'TERPAKAI', '2026-12-17 03:46:57'),
(42, 'TERPAKAI', '2026-12-17 03:47:31'),
(44, 'TERPAKAI', '2026-12-17 03:49:20'),
(51, 'TERPAKAI', '2026-12-17 03:56:45'),
(52, 'TERPAKAI', '2026-12-17 04:05:06'),
(53, 'TERPAKAI', '2026-12-17 04:24:39'),
(54, 'TERPAKAI', '2026-12-17 04:24:42'),
(55, 'TERPAKAI', '2026-12-17 04:26:16'),
(56, 'TERPAKAI', '2026-12-17 04:29:44'),
(57, 'TERPAKAI', '2026-12-17 04:40:57'),
(62, 'TERPAKAI', '2026-12-17 04:44:12'),
(63, 'TERPAKAI', '2026-12-17 04:55:58'),
(71, 'TERPAKAI', '2026-12-17 05:15:46'),
(72, 'TERPAKAI', '2026-12-17 05:43:39');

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
(2, 1, 10, 1, '2026-12-14 12:11:46'),
(3, 7, 12, 2, '2026-12-16 04:40:55'),
(4, 6, 11, 1, '2026-12-16 04:41:20'),
(5, 6, 13, 10, '2026-12-16 04:46:49'),
(6, 5, 14, 2, '2026-12-16 04:50:16'),
(7, 5, 15, 1, '2026-12-16 06:00:59'),
(8, 1, 16, 1, '2026-12-16 06:22:09'),
(9, 5, 18, 1, '2026-12-16 15:26:31'),
(10, 5, 19, 1, '2026-12-16 15:28:42'),
(11, 10, 20, 1, '2026-12-17 02:57:24'),
(12, 11, 21, 1, '2026-12-17 03:22:28'),
(13, 12, 22, 1, '2026-12-17 03:31:06'),
(14, 16, 27, 2, '2026-12-17 03:32:06'),
(15, 15, 31, 1, '2026-12-17 03:39:49'),
(16, 20, 36, 3, '2026-12-17 03:46:51'),
(17, 18, 39, 3, '2026-12-17 03:46:54'),
(18, 21, 42, 3, '2026-12-17 03:48:55'),
(19, 24, 44, 1, '2026-12-17 03:49:41'),
(20, 19, 40, 4, '2026-12-17 03:50:30'),
(21, 26, 51, 3, '2026-12-17 03:58:00'),
(22, 27, 52, 2, '2026-12-17 04:05:28'),
(23, 29, 53, 5, '2026-12-17 04:28:52'),
(24, 28, 54, 1, '2026-12-17 04:29:39'),
(25, 29, 55, 1, '2026-12-17 04:30:09'),
(26, 23, 56, 1, '2026-12-17 04:30:11'),
(27, 31, 57, 1, '2026-12-17 05:00:56'),
(28, 32, 62, 1, '2026-12-17 05:00:58'),
(29, 33, 63, 5, '2026-12-17 05:01:02'),
(30, 7, 71, 1, '2026-12-17 05:46:14'),
(31, 34, 72, 2, '2026-12-17 05:46:19');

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
  `stok_acuan` int(11) DEFAULT NULL,
  `stok_minimum` int(11) NOT NULL DEFAULT 5,
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data untuk tabel `stok_produk`
--

INSERT INTO `stok_produk` (`id`, `menu_id`, `jumlah_stok`, `stok_acuan`, `stok_minimum`, `updated_at`) VALUES
(1, 1, 11, 11, 5, '2026-12-17 07:42:46'),
(2, 2, 5, 5, 5, '2026-12-17 07:42:46'),
(3, 3, 10, 10, 5, '2026-12-17 07:42:46'),
(4, 4, 10, 10, 5, '2026-12-17 07:42:46'),
(5, 5, 10, 10, 5, '2026-12-17 07:42:46'),
(6, 6, 10, 10, 5, '2026-12-17 07:42:46'),
(7, 7, 9, 9, 5, '2026-12-17 07:42:46'),
(8, 8, 15, 15, 5, '2026-12-17 07:42:46'),
(9, 9, 16, 16, 5, '2026-12-17 07:42:46'),
(10, 10, 20, 20, 5, '2026-12-17 07:42:46'),
(11, 11, 9, 9, 5, '2026-12-17 07:42:46'),
(12, 12, 16, 16, 5, '2026-12-17 07:42:46'),
(13, 13, 24, 24, 5, '2026-12-17 07:42:46'),
(14, 14, 17, 17, 5, '2026-12-17 07:42:46'),
(15, 15, 9, 9, 5, '2026-12-17 07:42:46'),
(16, 16, 7, 7, 5, '2026-12-17 07:42:46');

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
  `stock_reference_only` tinyint(1) NOT NULL DEFAULT 0,
  `ingredients_processed_at` datetime DEFAULT NULL,
  `ingredients_reversed_at` datetime DEFAULT NULL,
  `reward_processed_at` datetime DEFAULT NULL,
  `stock_reversed_at` datetime DEFAULT NULL,
  `tanggal` datetime NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

--
-- Dumping data untuk tabel `transaksi_penjualan`
--

INSERT INTO `transaksi_penjualan` (`id`, `nomor_pesanan`, `pelanggan_id`, `meja_id`, `jenis_pesanan`, `sumber_pesanan`, `alamat_id`, `voucher_id`, `reward_ticket_id`, `status_pesanan`, `metode_bayar`, `status_pembayaran`, `total_bayar`, `ongkir`, `potongan_voucher`, `payment_reference`, `qris_url`, `payment_transaction_id`, `stock_processed_at`, `stock_reference_only`, `ingredients_processed_at`, `ingredients_reversed_at`, `reward_processed_at`, `stock_reversed_at`, `tanggal`, `updated_at`) VALUES
(1, 'MJ-20261213-001', 1, 1, 'DINE_IN', 'WEBSITE', NULL, NULL, NULL, 'DIBATALKAN', 'QRIS', 'DITOLAK', 11000.00, 0.00, 0.00, 'MJ-20261213-001', NULL, NULL, '2026-12-13 19:52:43', 0, NULL, NULL, NULL, '2026-12-14 08:55:53', '2026-12-13 19:52:43', '2026-12-14 01:55:53'),
(2, 'MJ-20261214-001', 1, NULL, 'TAKEAWAY', 'WEBSITE', NULL, NULL, NULL, 'SELESAI', 'TUNAI', 'TERVERIFIKASI', 11000.00, 0.00, 0.00, 'CASH-20261214062521-2', NULL, NULL, '2026-12-14 06:24:36', 0, NULL, NULL, '2026-12-14 06:25:21', NULL, '2026-12-14 06:24:36', '2026-12-14 01:55:42'),
(3, 'MJ-20261214-002', 1, NULL, 'DELIVERY', 'WEBSITE', NULL, NULL, NULL, 'DIBATALKAN', 'TUNAI', 'DITOLAK', 32000.00, 10000.00, 0.00, NULL, NULL, NULL, '2026-12-14 10:38:22', 0, NULL, NULL, NULL, '2026-12-14 11:18:03', '2026-12-14 10:38:22', '2026-12-14 04:18:03'),
(4, 'MJ-20261214-003', 1, 1, 'DINE_IN', 'WEBSITE', NULL, NULL, NULL, 'DIBATALKAN', 'TUNAI', 'DITOLAK', 11000.00, 0.00, 0.00, NULL, NULL, NULL, '2026-12-14 10:41:45', 0, NULL, NULL, NULL, '2026-12-14 13:15:50', '2026-12-14 10:41:45', '2026-12-14 06:15:50'),
(5, 'MJ-20261214-004', 1, NULL, 'TAKEAWAY', 'WEBSITE', NULL, NULL, NULL, 'DIBATALKAN', 'TUNAI', 'DITOLAK', 11000.00, 0.00, 0.00, NULL, NULL, NULL, '2026-12-14 11:17:04', 0, NULL, NULL, NULL, '2026-12-14 11:17:11', '2026-12-14 11:17:04', '2026-12-14 04:17:11'),
(6, 'MJ-20261214-005', 1, NULL, 'DELIVERY', 'WEBSITE', 1, NULL, NULL, 'DIBATALKAN', 'QRIS', 'DITOLAK', 21000.00, 10000.00, 0.00, NULL, NULL, NULL, '2026-12-14 14:36:29', 0, '2026-12-14 14:36:29', '2026-12-14 14:36:34', NULL, '2026-12-14 14:36:34', '2026-12-14 14:36:29', '2026-12-14 07:36:34'),
(7, 'MJ-20261214-006', 1, NULL, 'TAKEAWAY', 'WEBSITE', NULL, NULL, NULL, 'DIBATALKAN', 'QRIS', 'DITOLAK', 11000.00, 0.00, 0.00, NULL, NULL, NULL, '2026-12-14 14:37:15', 0, '2026-12-14 14:37:15', '2026-12-14 15:01:40', NULL, '2026-12-14 15:01:40', '2026-12-14 14:37:15', '2026-12-14 08:01:40'),
(8, 'MJ-20261214-007', 1, NULL, 'DELIVERY', 'WEBSITE', 1, NULL, NULL, 'DIBATALKAN', 'QRIS', 'DITOLAK', 21000.00, 10000.00, 0.00, NULL, NULL, NULL, '2026-12-14 15:02:10', 0, '2026-12-14 15:02:10', '2026-12-14 15:02:32', NULL, '2026-12-14 15:02:32', '2026-12-14 15:02:10', '2026-12-14 08:02:32'),
(9, 'MJ-20261214-008', 1, NULL, 'DELIVERY', 'WEBSITE', 1, 1, NULL, 'SELESAI', 'QRIS', 'TERVERIFIKASI', 88000.00, 20000.00, 10000.00, NULL, NULL, NULL, '2026-12-14 15:40:17', 0, '2026-12-14 15:40:17', NULL, '2026-12-14 16:56:42', NULL, '2026-12-14 15:40:17', '2026-12-14 09:56:42'),
(10, 'MJ-20261214-009', 1, 2, 'DINE_IN', 'WEBSITE', NULL, NULL, NULL, 'SELESAI', 'TUNAI', 'TERVERIFIKASI', 11000.00, 0.00, 0.00, NULL, NULL, NULL, '2026-12-14 18:53:53', 0, '2026-12-14 18:53:53', NULL, '2026-12-14 19:11:46', NULL, '2026-12-14 18:53:53', '2026-12-14 12:11:46'),
(11, 'MJ-20261215-001', 6, NULL, 'DELIVERY', 'WEBSITE', 2, NULL, NULL, 'SELESAI', 'QRIS', 'TERVERIFIKASI', 56000.00, 46000.00, 0.00, NULL, NULL, NULL, '2026-12-15 20:35:31', 0, '2026-12-15 20:35:31', NULL, '2026-12-15 20:41:20', NULL, '2026-12-15 20:35:30', '2026-12-16 04:41:20'),
(12, 'MJ-20261215-002', 7, NULL, 'TAKEAWAY', 'WEBSITE', NULL, NULL, NULL, 'SELESAI', 'QRIS', 'TERVERIFIKASI', 17000.00, 0.00, 0.00, NULL, NULL, NULL, '2026-12-15 20:38:42', 0, '2026-12-15 20:38:42', NULL, '2026-12-15 20:40:55', NULL, '2026-12-15 20:38:42', '2026-12-16 04:40:55'),
(13, 'MJ-20261215-003', 6, 1, 'DINE_IN', 'WEBSITE', NULL, NULL, NULL, 'SELESAI', 'TUNAI', 'TERVERIFIKASI', 100000.00, 0.00, 0.00, NULL, NULL, NULL, '2026-12-15 20:45:54', 0, '2026-12-15 20:45:54', NULL, '2026-12-15 20:46:49', NULL, '2026-12-15 20:45:54', '2026-12-16 04:46:49'),
(14, 'MJ-20261215-004', 5, NULL, 'DELIVERY', 'WEBSITE', 3, NULL, NULL, 'SELESAI', 'QRIS', 'TERVERIFIKASI', 31000.00, 10000.00, 0.00, NULL, NULL, NULL, '2026-12-15 20:47:53', 0, '2026-12-15 20:47:53', NULL, '2026-12-15 20:50:17', NULL, '2026-12-15 20:47:53', '2026-12-16 04:50:17'),
(15, 'MJ-20261215-005', 5, NULL, 'TAKEAWAY', 'WEBSITE', NULL, NULL, NULL, 'SELESAI', 'QRIS', 'TERVERIFIKASI', 10000.00, 0.00, 0.00, NULL, NULL, NULL, '2026-12-15 20:52:20', 0, '2026-12-15 20:52:20', NULL, '2026-12-15 22:00:59', NULL, '2026-12-15 20:52:20', '2026-12-16 06:00:59'),
(16, 'MJ-20261215-006', 1, NULL, 'TAKEAWAY', 'WEBSITE', NULL, NULL, NULL, 'SELESAI', 'TUNAI', 'TERVERIFIKASI', 14000.00, 0.00, 0.00, NULL, NULL, NULL, '2026-12-15 22:21:44', 0, '2026-12-15 22:21:44', NULL, '2026-12-15 22:22:09', NULL, '2026-12-15 22:21:44', '2026-12-16 06:22:09'),
(17, 'MJ-20261215-007', 5, NULL, 'TAKEAWAY', 'WEBSITE', NULL, NULL, NULL, 'DIBATALKAN', 'QRIS', 'DITOLAK', 10000.00, 0.00, 0.00, NULL, NULL, NULL, '2026-12-15 23:35:48', 0, '2026-12-15 23:35:48', '2026-12-16 00:28:17', NULL, '2026-12-16 00:28:17', '2026-12-15 23:35:48', '2026-12-16 08:28:17'),
(18, 'MJ-20261216-001', 5, NULL, 'TAKEAWAY', 'WEBSITE', NULL, NULL, NULL, 'SELESAI', 'QRIS', 'TERVERIFIKASI', 12000.00, 0.00, 0.00, NULL, NULL, NULL, '2026-12-16 07:25:33', 0, '2026-12-16 07:25:33', NULL, '2026-12-16 07:26:31', NULL, '2026-12-16 07:25:33', '2026-12-16 15:26:31'),
(19, 'MJ-20261216-002', 5, NULL, 'DELIVERY', 'WEBSITE', 3, NULL, NULL, 'SELESAI', 'QRIS', 'TERVERIFIKASI', 20000.00, 10000.00, 0.00, NULL, NULL, NULL, '2026-12-16 07:27:41', 0, '2026-12-16 07:27:41', NULL, '2026-12-16 07:28:42', NULL, '2026-12-16 07:27:41', '2026-12-16 15:28:42'),
(20, 'MJ-20261216-003', 10, 1, 'DINE_IN', 'WEBSITE', NULL, NULL, NULL, 'SELESAI', 'TUNAI', 'TERVERIFIKASI', 10000.00, 0.00, 0.00, NULL, NULL, NULL, '2026-12-16 18:52:10', 0, '2026-12-16 18:52:11', NULL, '2026-12-16 18:57:24', NULL, '2026-12-16 18:52:08', '2026-12-17 02:57:24'),
(21, 'MJ-20261216-004', 11, NULL, 'TAKEAWAY', 'WEBSITE', NULL, NULL, NULL, 'SELESAI', 'TUNAI', 'TERVERIFIKASI', 11000.00, 0.00, 0.00, NULL, NULL, NULL, '2026-12-16 19:19:17', 0, '2026-12-16 19:19:17', NULL, '2026-12-16 19:22:28', NULL, '2026-12-16 19:19:17', '2026-12-17 03:22:28'),
(22, 'MJ-20261216-005', 12, 2, 'DINE_IN', 'WEBSITE', NULL, NULL, NULL, 'SELESAI', 'TUNAI', 'TERVERIFIKASI', 10000.00, 0.00, 0.00, NULL, NULL, NULL, '2026-12-16 19:27:27', 0, '2026-12-16 19:27:27', NULL, '2026-12-16 19:31:06', NULL, '2026-12-16 19:27:27', '2026-12-17 03:31:06'),
(27, 'MJ-20261216-006', 16, NULL, 'TAKEAWAY', 'WEBSITE', NULL, NULL, NULL, 'SELESAI', 'TUNAI', 'TERVERIFIKASI', 20000.00, 0.00, 0.00, NULL, NULL, NULL, '2026-12-16 19:30:45', 0, '2026-12-16 19:30:45', NULL, '2026-12-16 19:32:06', NULL, '2026-12-16 19:30:45', '2026-12-17 03:32:06'),
(31, 'MJ-20261216-007', 15, 2, 'DINE_IN', 'WEBSITE', NULL, NULL, NULL, 'SELESAI', 'TUNAI', 'TERVERIFIKASI', 12000.00, 0.00, 0.00, NULL, NULL, NULL, '2026-12-16 19:37:31', 0, '2026-12-16 19:37:31', NULL, '2026-12-16 19:39:49', NULL, '2026-12-16 19:37:31', '2026-12-17 03:39:49'),
(36, 'MJ-20261216-008', 20, NULL, 'TAKEAWAY', 'WEBSITE', NULL, NULL, NULL, 'SELESAI', 'TUNAI', 'TERVERIFIKASI', 21000.00, 0.00, 0.00, NULL, NULL, NULL, '2026-12-16 19:45:45', 0, '2026-12-16 19:45:45', NULL, '2026-12-16 19:46:51', NULL, '2026-12-16 19:45:45', '2026-12-17 03:46:51'),
(39, 'MJ-20261216-009', 18, 2, 'DINE_IN', 'WEBSITE', NULL, NULL, NULL, 'SELESAI', 'QRIS', 'TERVERIFIKASI', 32000.00, 0.00, 0.00, NULL, NULL, NULL, '2026-12-16 19:46:30', 0, '2026-12-16 19:46:30', NULL, '2026-12-16 19:46:54', NULL, '2026-12-16 19:46:30', '2026-12-17 03:46:54'),
(40, 'MJ-20261216-010', 19, NULL, 'DELIVERY', 'WEBSITE', 5, NULL, NULL, 'SELESAI', 'QRIS', 'TERVERIFIKASI', 87000.00, 46000.00, 0.00, NULL, NULL, NULL, '2026-12-16 19:46:57', 0, '2026-12-16 19:46:57', NULL, '2026-12-16 19:50:30', NULL, '2026-12-16 19:46:57', '2026-12-17 03:50:30'),
(42, 'MJ-20261216-011', 21, NULL, 'TAKEAWAY', 'WEBSITE', NULL, NULL, NULL, 'SELESAI', 'TUNAI', 'TERVERIFIKASI', 30000.00, 0.00, 0.00, NULL, NULL, NULL, '2026-12-16 19:47:31', 0, '2026-12-16 19:47:31', NULL, '2026-12-16 19:48:55', NULL, '2026-12-16 19:47:31', '2026-12-17 03:48:55'),
(44, 'MJ-20261216-012', 24, NULL, 'TAKEAWAY', 'WEBSITE', NULL, NULL, NULL, 'SELESAI', 'QRIS', 'TERVERIFIKASI', 10000.00, 0.00, 0.00, NULL, NULL, NULL, '2026-12-16 19:49:20', 0, '2026-12-16 19:49:20', NULL, '2026-12-16 19:49:41', NULL, '2026-12-16 19:49:20', '2026-12-17 03:49:41'),
(51, 'MJ-20261216-013', 26, NULL, 'TAKEAWAY', 'WEBSITE', NULL, NULL, NULL, 'SELESAI', 'TUNAI', 'TERVERIFIKASI', 30000.00, 0.00, 0.00, NULL, NULL, NULL, '2026-12-16 19:56:45', 0, '2026-12-16 19:56:45', NULL, '2026-12-16 19:58:00', NULL, '2026-12-16 19:56:45', '2026-12-17 03:58:00'),
(52, 'MJ-20261216-014', 27, 1, 'DINE_IN', 'WEBSITE', NULL, NULL, NULL, 'SELESAI', 'QRIS', 'TERVERIFIKASI', 20000.00, 0.00, 0.00, NULL, NULL, NULL, '2026-12-16 20:05:06', 0, '2026-12-16 20:05:06', NULL, '2026-12-16 20:05:28', NULL, '2026-12-16 20:05:06', '2026-12-17 04:05:28'),
(53, 'MJ-20261216-015', 29, NULL, 'TAKEAWAY', 'WEBSITE', NULL, 1, NULL, 'SELESAI', 'QRIS', 'TERVERIFIKASI', 40000.00, 0.00, 10000.00, NULL, NULL, NULL, '2026-12-16 20:24:39', 0, '2026-12-16 20:24:39', NULL, '2026-12-16 20:28:52', NULL, '2026-12-16 20:24:39', '2026-12-17 04:28:52'),
(54, 'MJ-20261216-016', 28, NULL, 'DELIVERY', 'WEBSITE', 7, NULL, NULL, 'SELESAI', 'QRIS', 'TERVERIFIKASI', 22000.00, 10000.00, 0.00, NULL, NULL, NULL, '2026-12-16 20:24:42', 0, '2026-12-16 20:24:42', NULL, '2026-12-16 20:29:39', NULL, '2026-12-16 20:24:42', '2026-12-17 04:29:39'),
(55, 'MJ-20261216-017', 29, NULL, 'DELIVERY', 'WEBSITE', 8, NULL, NULL, 'SELESAI', 'QRIS', 'TERVERIFIKASI', 30000.00, 20000.00, 0.00, NULL, NULL, NULL, '2026-12-16 20:26:15', 0, '2026-12-16 20:26:16', NULL, '2026-12-16 20:30:09', NULL, '2026-12-16 20:26:15', '2026-12-17 04:30:09'),
(56, 'MJ-20261216-018', 23, 2, 'DINE_IN', 'WEBSITE', NULL, NULL, NULL, 'SELESAI', 'TUNAI', 'TERVERIFIKASI', 10000.00, 0.00, 0.00, NULL, NULL, NULL, '2026-12-16 20:29:44', 0, '2026-12-16 20:29:44', NULL, '2026-12-16 20:30:11', NULL, '2026-12-16 20:29:44', '2026-12-17 04:30:11'),
(57, 'MJ-20261216-019', 31, 1, 'DINE_IN', 'WEBSITE', NULL, NULL, NULL, 'SELESAI', 'TUNAI', 'TERVERIFIKASI', 10000.00, 0.00, 0.00, NULL, NULL, NULL, '2026-12-16 20:40:57', 0, '2026-12-16 20:40:57', NULL, '2026-12-16 21:00:56', NULL, '2026-12-16 20:40:57', '2026-12-17 05:00:56'),
(62, 'MJ-20261216-020', 32, 2, 'DINE_IN', 'WEBSITE', NULL, NULL, NULL, 'SELESAI', 'QRIS', 'TERVERIFIKASI', 12000.00, 0.00, 0.00, NULL, NULL, NULL, '2026-12-16 20:44:12', 0, '2026-12-16 20:44:12', NULL, '2026-12-16 21:00:58', NULL, '2026-12-16 20:44:12', '2026-12-17 05:00:58'),
(63, 'MJ-20261216-021', 33, NULL, 'TAKEAWAY', 'WEBSITE', NULL, 1, NULL, 'SELESAI', 'TUNAI', 'TERVERIFIKASI', 49000.00, 0.00, 10000.00, NULL, NULL, NULL, '2026-12-16 20:55:58', 0, '2026-12-16 20:55:58', NULL, '2026-12-16 21:01:02', NULL, '2026-12-16 20:55:58', '2026-12-17 05:01:02'),
(71, 'MJ-20261216-022', 7, NULL, 'TAKEAWAY', 'WEBSITE', NULL, NULL, NULL, 'SELESAI', 'TUNAI', 'TERVERIFIKASI', 10000.00, 0.00, 0.00, NULL, NULL, NULL, '2026-12-16 21:15:46', 0, '2026-12-16 21:15:46', NULL, '2026-12-16 21:46:14', NULL, '2026-12-16 21:15:46', '2026-12-17 05:46:14'),
(72, 'MJ-20261216-023', 34, 2, 'DINE_IN', 'WEBSITE', NULL, NULL, NULL, 'SELESAI', 'TUNAI', 'TERVERIFIKASI', 14000.00, 0.00, 0.00, NULL, NULL, NULL, '2026-12-16 21:43:39', 0, '2026-12-16 21:43:39', NULL, '2026-12-16 21:46:19', NULL, '2026-12-16 21:43:39', '2026-12-17 05:46:19');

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
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

--
-- Dumping data untuk tabel `ulasan_pelanggan`
--

INSERT INTO `ulasan_pelanggan` (`id`, `transaksi_id`, `pelanggan_id`, `rating`, `komentar`, `status_ulasan`, `created_at`, `updated_at`) VALUES
(1, 2, 1, 5, 'Mie yamin enak banget, Cepat juga prosesnya', 'DITAMPILKAN', '2026-12-14 08:57:51', '2026-12-14 08:57:51'),
(2, 10, 1, 5, 'Wueenak makanannya', 'DITAMPILKAN', '2026-12-15 20:35:00', '2026-12-15 20:35:00'),
(3, 12, 7, 5, NULL, 'DITAMPILKAN', '2026-12-15 20:43:35', '2026-12-15 20:43:35'),
(4, 14, 5, 5, 'Enakk', 'DITAMPILKAN', '2026-12-15 20:50:28', '2026-12-15 20:50:28'),
(5, 18, 5, 5, 'Enak, cepat, cocok banget dengan udara dinvin', 'DITAMPILKAN', '2026-12-16 07:27:01', '2026-12-16 07:27:01');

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
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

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
(1, 1, 1, 9, 10000.00, '2026-12-14 08:40:17'),
(2, 1, 29, 53, 10000.00, '2026-12-17 04:24:39'),
(3, 1, 33, 63, 10000.00, '2026-12-17 04:55:58');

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
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=9;

--
-- AUTO_INCREMENT untuk tabel `bahan_baku`
--
ALTER TABLE `bahan_baku`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=29;

--
-- AUTO_INCREMENT untuk tabel `blog_posts`
--
ALTER TABLE `blog_posts`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT untuk tabel `bonus_produk`
--
ALTER TABLE `bonus_produk`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT untuk tabel `chat_pesan`
--
ALTER TABLE `chat_pesan`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=161;

--
-- AUTO_INCREMENT untuk tabel `chat_thread`
--
ALTER TABLE `chat_thread`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=184;

--
-- AUTO_INCREMENT untuk tabel `detail_transaksi`
--
ALTER TABLE `detail_transaksi`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=116;

--
-- AUTO_INCREMENT untuk tabel `kartu_stok`
--
ALTER TABLE `kartu_stok`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=149;

--
-- AUTO_INCREMENT untuk tabel `kartu_stok_bahan`
--
ALTER TABLE `kartu_stok_bahan`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=494;

--
-- AUTO_INCREMENT untuk tabel `kategori_menu`
--
ALTER TABLE `kategori_menu`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=8;

--
-- AUTO_INCREMENT untuk tabel `keranjang`
--
ALTER TABLE `keranjang`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=32;

--
-- AUTO_INCREMENT untuk tabel `keranjang_item`
--
ALTER TABLE `keranjang_item`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=63;

--
-- AUTO_INCREMENT untuk tabel `keuangan`
--
ALTER TABLE `keuangan`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=58;

--
-- AUTO_INCREMENT untuk tabel `lot_bahan`
--
ALTER TABLE `lot_bahan`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=49;

--
-- AUTO_INCREMENT untuk tabel `meja`
--
ALTER TABLE `meja`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT untuk tabel `membership`
--
ALTER TABLE `membership`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=36;

--
-- AUTO_INCREMENT untuk tabel `menu`
--
ALTER TABLE `menu`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=17;

--
-- AUTO_INCREMENT untuk tabel `password_resets`
--
ALTER TABLE `password_resets`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT untuk tabel `pelanggan`
--
ALTER TABLE `pelanggan`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=36;

--
-- AUTO_INCREMENT untuk tabel `pemakaian_bahan_pesanan`
--
ALTER TABLE `pemakaian_bahan_pesanan`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=442;

--
-- AUTO_INCREMENT untuk tabel `pembelian_bahan`
--
ALTER TABLE `pembelian_bahan`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=49;

--
-- AUTO_INCREMENT untuk tabel `pengembalian_pesanan`
--
ALTER TABLE `pengembalian_pesanan`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=9;

--
-- AUTO_INCREMENT untuk tabel `pengiriman`
--
ALTER TABLE `pengiriman`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=11;

--
-- AUTO_INCREMENT untuk tabel `produk_foto`
--
ALTER TABLE `produk_foto`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT untuk tabel `resep_produk`
--
ALTER TABLE `resep_produk`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=166;

--
-- AUTO_INCREMENT untuk tabel `reward_log`
--
ALTER TABLE `reward_log`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT untuk tabel `reward_point_log`
--
ALTER TABLE `reward_point_log`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=32;

--
-- AUTO_INCREMENT untuk tabel `reward_tickets`
--
ALTER TABLE `reward_tickets`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT untuk tabel `stok_produk`
--
ALTER TABLE `stok_produk`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=17;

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
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=73;

--
-- AUTO_INCREMENT untuk tabel `ulasan_pelanggan`
--
ALTER TABLE `ulasan_pelanggan`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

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
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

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
