-- ============================================================
-- SCRIPT DATABASE MYSQL FOUNDIT! POLIBATAM (PBL PRO-13)
-- Aplikasi Sistem Informasi Barang Hilang & Temuan Kampus
-- Kompatibel 100% dengan MySQL / phpMyAdmin di Laragon
-- ============================================================

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+07:00";

CREATE DATABASE IF NOT EXISTS `foundit_pbl` CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE `foundit_pbl`;

SET FOREIGN_KEY_CHECKS = 0;
DROP TABLE IF EXISTS `claims`;
DROP TABLE IF EXISTS `items`;
DROP TABLE IF EXISTS `categories`;
DROP TABLE IF EXISTS `users`;
SET FOREIGN_KEY_CHECKS = 1;

-- ------------------------------------------------------------
-- Struktur tabel `users`
-- ------------------------------------------------------------
CREATE TABLE `users` (
  `id` int NOT NULL AUTO_INCREMENT,
  `nim` varchar(50) COLLATE utf8mb4_unicode_ci NOT NULL,
  `name` varchar(150) COLLATE utf8mb4_unicode_ci NOT NULL,
  `email` varchar(150) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `phone` varchar(50) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `password` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `role` enum('admin','mahasiswa') COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'mahasiswa',
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  UNIQUE KEY `nim` (`nim`)
) ENGINE=InnoDB AUTO_INCREMENT=4 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

INSERT INTO `users` (`id`, `nim`, `name`, `email`, `phone`, `password`, `role`, `created_at`) VALUES
(1, 'admin', 'Administrator Kampus (K3 Polibatam)', 'admin@kampus.ac.id', '-', '$2y$10$BDTWgcy/Nen6fnXoYCYKgODSoPk40Go.goSwIWk7fQbG08Fr254L.', 'admin', '2026-11-26 13:59:41');

-- ------------------------------------------------------------
-- Struktur tabel `categories`
-- ------------------------------------------------------------
CREATE TABLE `categories` (
  `id` int NOT NULL AUTO_INCREMENT,
  `nama` varchar(100) COLLATE utf8mb4_unicode_ci NOT NULL,
  `deskripsi` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `status` enum('Aktif','Nonaktif') COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'Aktif',
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  UNIQUE KEY `nama` (`nama`)
) ENGINE=InnoDB AUTO_INCREMENT=8 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

INSERT INTO `categories` (`id`, `nama`, `deskripsi`, `status`, `created_at`) VALUES
(1, 'Aksesoris & Dompet', 'Dompet, jam tangan, kacamata, tas kecil, perhiasan', 'Aktif', '2026-12-03 21:13:38'),
(2, 'Elektronik & Gadget', 'Laptop, smartphone, tablet, charger, powerbank, headset', 'Aktif', '2026-12-03 21:13:38'),
(3, 'Dokumen & Identitas', 'KTM, KTP, SIM, STNK, buku tabungan, berkas ujian', 'Aktif', '2026-12-03 21:13:38'),
(4, 'Pakaian & Jaket', 'Jaket kampus, almamater, hoodie, topi, payung', 'Aktif', '2026-12-03 21:13:38'),
(5, 'Kunci & Kendaraan', 'Kunci motor, kunci mobil, gantungan kunci, helm', 'Aktif', '2026-12-03 21:13:38'),
(6, 'Perlengkapan Kuliah', 'Buku catatan, modul kuliah, tempat pensil, kalkulator', 'Aktif', '2026-12-03 21:13:38'),
(7, 'Lain-lain', 'Barang temuan umum lainnya di area kampus', 'Aktif', '2026-12-03 21:13:38');

-- ------------------------------------------------------------
-- Struktur tabel `items`
-- ------------------------------------------------------------
CREATE TABLE `items` (
  `id` int NOT NULL AUTO_INCREMENT,
  `nama_barang` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `kategori` varchar(100) COLLATE utf8mb4_unicode_ci NOT NULL,
  `deskripsi` text COLLATE utf8mb4_unicode_ci,
  `lokasi` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `tanggal` varchar(50) COLLATE utf8mb4_unicode_ci NOT NULL,
  `jenis` enum('temuan','hilang') COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'temuan',
  `status` varchar(50) COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'aktif',
  `verifikasi_status` enum('menunggu','disetujui','ditolak') COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'menunggu',
  `kode_lacak` varchar(24) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `catatan_admin` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `penyimpanan` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT '-',
  `foto_url` longtext COLLATE utf8mb4_unicode_ci,
  `pelapor_id` int DEFAULT NULL,
  `pelapor_nama` varchar(150) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `pelapor_identitas` varchar(100) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `pelapor_kontak` varchar(50) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `klaim_nama` varchar(150) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `klaim_nim` varchar(50) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `klaim_kontak` varchar(50) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `klaim_bukti` text COLLATE utf8mb4_unicode_ci,
  `klaim_foto` longtext COLLATE utf8mb4_unicode_ci,
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  UNIQUE KEY `idx_kode_lacak` (`kode_lacak`),
  KEY `fk_items_pelapor` (`pelapor_id`),
  CONSTRAINT `fk_items_pelapor` FOREIGN KEY (`pelapor_id`) REFERENCES `users` (`id`) ON DELETE SET NULL
) ENGINE=InnoDB AUTO_INCREMENT=58 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

INSERT INTO `items` (`id`, `nama_barang`, `kategori`, `deskripsi`, `lokasi`, `tanggal`, `jenis`, `status`, `verifikasi_status`, `kode_lacak`, `catatan_admin`, `penyimpanan`, `foto_url`, `pelapor_id`, `pelapor_nama`, `pelapor_identitas`, `pelapor_kontak`, `klaim_nama`, `klaim_nim`, `klaim_kontak`, `klaim_bukti`, `klaim_foto`, `created_at`) VALUES
(1, 'Kunci Motor Honda Vario (Tali Lanyard Kampus)', 'Kunci & Kendaraan', 'Ditemukan satu set kunci kontak motor Honda gantungan tali lanyard biru di koridor lantai 2 Gedung Kuliah Terpadu. Barang telah diamankan dan dititipkan pada petugas pos keamanan.', 'Tower A (Gedung Mohammad Nasir) - Koridor Lantai 2', '2026-10-21', 'temuan', 'dikembalikan', 'disetujui', 'FI-0001-B404', NULL, 'Pos Pengamanan Gedung Utama Polibatam', 'assets/images/kunci_motor.jpg', NULL, 'Muhammad Rafie Ilham', '3312601087', '081374414869', 'Muhammad Rafie Ilham', '3312601087', '081374414869', 'Kunci kontak motor Honda Vario 125 dengan gantungan kain biru bertuliskan nama kampus dan ada remote alarm dengan sedikit lecet di tombol buka.', 'assets/images/bukti_klaim_1.jpg', '2026-11-26 13:59:41'),
(2, 'Dompet Kulit Coklat Pria (Merk Baellerry)', 'Aksesoris & Dompet', 'Ditemukan dompet lipat kulit warna coklat tua di atas meja belajar dekat jendela perpustakaan lantai 2. Berisi beberapa struk dan kartu. Pemilik yang merasa kehilangan dapat mengajukan verifikasi atau menghubungi petugas perpustakaan.', 'Perpustakaan - Meja Belajar Lantai 2', '2026-10-22', 'temuan', 'aktif', 'disetujui', 'FI-0002-13E3', NULL, 'Meja Layanan Sirkulasi Perpustakaan Polibatam', 'assets/images/dompet_kulit.jpg', 1, 'Administrator Kampus (K3 Polibatam)', 'admin', '081234567890', NULL, NULL, NULL, NULL, NULL, '2026-11-26 13:59:41'),
(3, 'Kalkulator Ilmiah Casio fx-991EX ClassWiz', 'Elektronik & Gadget', 'Ditemukan kalkulator saintifik Casio warna hitam tergeletak di meja baris ketiga ruang kelas GKT 304 setelah perkuliahan Kalkulus selesai.', 'Gedung PES / Gedung Utama (GU) - Ruang Teori 201', '2026-10-22', 'temuan', 'aktif', 'disetujui', 'FI-0003-8B25', NULL, 'Pos Satpam Gedung Kuliah Terpadu (GKT)', 'assets/images/kalkulator_casio.jpg', NULL, 'Muhammad Rafie Ilham', '3312601087', '081374414869', NULL, NULL, NULL, NULL, NULL, '2026-11-26 13:59:41'),
(26, 'KTM Polibatam Jurusan Teknik Informatika', 'Dokumen & Identitas', 'Ditemukan KTM Polibatam tertinggal di meja baca komputer perpus lantai 2 sehabis presensi.', 'Perpustakaan - Meja Baca Lantai 2', '2026-11-06', 'temuan', 'aktif', 'disetujui', 'FI-0026-66F4', NULL, 'Posko Satpam Gedung Utama', 'assets/images/ktm_mahasiswa.jpg', 1, 'Administrator Kampus (K3 Polibatam)', 'admin', '081374414869', NULL, NULL, NULL, NULL, NULL, '2026-11-26 13:59:41'),
(27, 'Kunci Motor Honda Beat (Lanyard Polibatam Hijau)', 'Kunci & Kendaraan', 'Kunci kontak motor Beat masih tergantung di kontak motor di parkiran motor GKT. Sudah diamankan di pos.', 'Area Parkir - Parkiran Motor Samping Pos Satpam', '2026-11-06', 'temuan', 'aktif', 'disetujui', 'FI-0027-AF1D', NULL, 'Pos Satpam Parkiran Motor GKT', 'assets/images/kunci_motor.jpg', 1, 'Administrator Kampus (K3 Polibatam)', 'admin', '081374414869', NULL, NULL, NULL, NULL, NULL, '2026-11-26 13:59:41'),
(28, 'Charger Laptop Asus Type-C 65W Hitam', 'Elektronik & Gadget', 'Charger laptop original Asus Type-C warna hitam ketinggalan di colokan bawah meja lab sehabis praktikum sore.', 'Tower A (Gedung Mohammad Nasir) - Lab Pemrograman 302', '2026-11-05', 'temuan', 'aktif', 'disetujui', 'FI-0028-4A15', NULL, 'Posko Satpam Gedung Utama', 'assets/images/laptop_asus.jpg', 1, 'Administrator Kampus (K3 Polibatam)', 'admin', '081374414869', NULL, NULL, NULL, NULL, NULL, '2026-11-26 13:59:41'),
(29, 'Tumbler Minum Hitam Polos 500ml', 'Perlengkapan Kuliah', 'Botol minum stainless warna hitam polos tertinggal di meja makan kantin pas jam istirahat siang.', 'Kantin - Meja Tengah', '2026-11-06', 'temuan', 'aktif', 'disetujui', 'FI-0029-1398', NULL, 'Posko Satpam', 'assets/images/tumbler_hitam.jpg', 1, 'Administrator Kampus (K3 Polibatam)', 'admin', '081374414869', NULL, NULL, NULL, NULL, NULL, '2026-11-26 13:59:41'),
(30, 'Helm Bogo Hitam Doff Kaca Cembung', 'Kunci & Kendaraan', 'Helm bogo warna hitam doff ditinggal di spion motor Beat putih, pas mau pulang jam 17.00 sudah tidak ada di spion.', 'Area Parkir - Parkiran Motor Depan Tower A', '2026-11-06', 'hilang', 'aktif', 'disetujui', 'FI-0030-9C9F', NULL, '-', 'assets/images/helm_motor.jpg', 1, 'Administrator Kampus (K3 Polibatam)', 'admin', '081374414869', NULL, NULL, NULL, NULL, NULL, '2026-11-26 13:59:41'),
(31, 'Flashdisk SanDisk Cruzer Blade 32GB Hitam Merah', 'Elektronik & Gadget', 'Tertancap di CPU PC nomor 8 Lab Jaringan. Ada tali gantungan warna merah. Berisi tugas kuliah.', 'Tower B - Lab Jaringan Komputer Lt. 2 (PC 08)', '2026-11-05', 'temuan', 'aktif', 'disetujui', 'FI-0031-7171', NULL, 'Posko Satpam Gedung Utama', 'assets/images/flashdisk.jpg', 1, 'Administrator Kampus (K3 Polibatam)', 'admin', '081374414869', NULL, NULL, NULL, NULL, NULL, '2026-11-26 13:59:41'),
(32, 'Jaket Hoodie Hitam Polos Ukuran L', 'Pakaian & Jaket', 'Jaket hoodie warna hitam tertinggal di sandaran kursi baris ke-3 ruang kelas 305 karena ruangan AC dingin.', 'Gedung PES / Gedung Utama (GU) - Ruang Seminar Lantai 3', '2026-11-04', 'temuan', 'cocok/ditemukan', 'disetujui', 'FI-0032-F1CB', NULL, 'Posko Satpam Gedung Utama', 'assets/images/jaket_hoodie.jpg', 1, 'Administrator Kampus (K3 Polibatam)', 'admin', '081374414869', 'Fajar Rizky Pratama', '3312401055', '081298765432', 'Menyebutkan merk hoodie Erigo dan ada sobekan kecil di kantong depan sebelah kanan', NULL, '2026-11-26 13:59:41'),
(33, 'Mouse Wireless Logitech M170 Hitam', 'Elektronik & Gadget', 'Mouse wireless Logitech warna hitam beserta USB dongle kecilnya tertinggal di atas mousepad meja lab.', 'Tower B - Lab Multimedia Lantai 3', '2026-11-06', 'temuan', 'aktif', 'disetujui', 'FI-0033-B91E', NULL, 'Posko Satpam', 'assets/images/mouse_komputer.jpg', 1, 'Administrator Kampus (K3 Polibatam)', 'admin', '081374414869', NULL, NULL, NULL, NULL, NULL, '2026-11-26 13:59:41'),
(34, 'Kacamata Minus Frame Kotak Hitam', 'Aksesoris & Dompet', 'Kacamata minus bingkai hitam tertinggal di atas wastafel saat cuci muka sehabis sholat dzuhur.', 'Gedung PES / Gedung Utama (GU) - Lobi & Toilet Lantai 1', '2026-11-05', 'temuan', 'aktif', 'disetujui', 'FI-0034-9B52', NULL, 'Posko Satpam', 'assets/images/kacamata.jpg', 1, 'Administrator Kampus (K3 Polibatam)', 'admin', '081374414869', NULL, NULL, NULL, NULL, NULL, '2026-11-26 13:59:41'),
(35, 'Kotak Pensil Kain Abu-abu (Isi Pulpen & Tipe-x)', 'Perlengkapan Kuliah', 'Tempat pensil kain warna abu-abu resleting biru, isi pulpen Faster, pensil 2B, dan correction tape.', 'Gedung PES / Gedung Utama (GU) - Ruang Teori 204 Lantai 2', '2026-11-05', 'temuan', 'aktif', 'disetujui', 'FI-0035-1D27', NULL, 'Posko Satpam Gedung Utama', 'assets/images/kotak_pensil.jpg', 1, 'Administrator Kampus (K3 Polibatam)', 'admin', '081374414869', NULL, NULL, NULL, NULL, NULL, '2026-11-26 13:59:41'),
(36, 'TWS Earphone Hitam Case Bulat', 'Elektronik & Gadget', 'Casing TWS warna hitam beserta headset di dalamnya tertinggal di sela-sela bantal sofa perpus.', 'Perpustakaan - Area Sofa Diskusi Lantai 3', '2026-11-06', 'temuan', 'aktif', 'disetujui', 'FI-0036-0260', NULL, 'Posko Satpam Gedung Utama', 'assets/images/tws_earphone.jpg', 1, 'Administrator Kampus (K3 Polibatam)', 'admin', '081374414869', NULL, NULL, NULL, NULL, NULL, '2026-11-26 13:59:41'),
(37, 'Payung Lipat Biru Dongker Polos', 'Lain-lain', 'Payung lipat warna biru navy tertinggal di wadah payung lobi gedung utama saat hujan reda. Sudah diambil pemilik.', 'Gedung PES / Gedung Utama (GU) - Lobi Utama Pintu Masuk', '2026-11-03', 'temuan', 'dikembalikan', 'disetujui', 'FI-0037-1551', NULL, 'Telah Diserahkan', 'assets/images/payung_lipat.jpg', 1, 'Administrator Kampus (K3 Polibatam)', 'admin', '081374414869', 'Siti Rahmawati', '3312301042', '081378901234', 'Ada gantungan pita kuning di pegangan payung', NULL, '2026-11-26 13:59:41'),
(38, 'Binder Kuliah B5 Warna Pastel Biru', 'Perlengkapan Kuliah', 'Binder loose leaf ukuran B5 berisi catatan lengkap mata kuliah Basis Data dan Algoritma. Sangat dibutuhkan untuk belajar UTS.', 'Gedung PES / Gedung Utama (GU) - Koridor Lantai 2 Sayap Barat', '2026-11-04', 'hilang', 'aktif', 'disetujui', 'FI-0038-001C', NULL, '-', 'assets/images/buku_binder.jpg', 1, 'Administrator Kampus (K3 Polibatam)', 'admin', '081374414869', NULL, NULL, NULL, NULL, NULL, '2026-11-26 13:59:41'),
(39, 'Powerbank Robot 10.000 mAh Putih', 'Elektronik & Gadget', 'Powerbank warna putih merk Robot dengan kabel pendek tertinggal di colokan dinding dekat tangga darurat.', 'Gedung PES / Gedung Utama (GU) - Ruang Pelayanan K3 & Akademik', '2026-11-06', 'temuan', 'cocok/ditemukan', 'disetujui', 'FI-0039-52FA', NULL, 'Posko Satpam Gedung Utama', 'assets/images/powerbank.jpg', 1, 'Administrator Kampus (K3 Polibatam)', 'admin', '081374414869', 'Andi Saputra', '3312401088', '085265432109', 'Menunjukkan nomor seri dan ada bekas goresan stiker di bagian belakang powerbank', NULL, '2026-11-26 13:59:41'),
(40, 'Kunci Motor Honda Scoopy (Gantungan Boneka)', 'Kunci & Kendaraan', 'Kunci motor remote Honda Scoopy dengan gantungan boneka karet warna cokelat jatuh di anak tangga GKT.', 'Gedung PES / Gedung Utama (GU) - Tangga Utama Menuju Lantai 2', '2026-11-06', 'temuan', 'aktif', 'disetujui', 'FI-0040-DA87', NULL, 'Pos Satpam Gedung Utama', 'assets/images/kunci_motor.jpg', 1, 'Administrator Kampus (K3 Polibatam)', 'admin', '081374414869', NULL, NULL, NULL, NULL, NULL, '2026-11-26 13:59:41'),
(41, 'Kartu E-Money Mandiri Bertema Kampus', 'Dokumen & Identitas', 'Kartu uang elektronik Mandiri jatuh di dekat mesin tap parkir motor saat antrean jam 07.45 pagi.', 'Area Parkir - Gerbang Masuk Sepeda Motor', '2026-11-06', 'temuan', 'dikembalikan', 'disetujui', 'FI-0041-99CC', NULL, 'Pos Satpam Gerbang Masuk', 'assets/images/ktm_mahasiswa.jpg', 1, 'Administrator Kampus (K3 Polibatam)', 'admin', '081374414869', 'root', '3312601087', '081374414869', 'holgkgnkln  ,nknj', 'assets/images/bukti_klaim_41.jpg', '2026-11-26 13:59:41');

-- ------------------------------------------------------------
-- Struktur tabel `claims`
-- ------------------------------------------------------------
CREATE TABLE `claims` (
  `id` int NOT NULL AUTO_INCREMENT,
  `item_id` int NOT NULL,
  `klaim_nama` varchar(150) COLLATE utf8mb4_unicode_ci NOT NULL,
  `klaim_identitas` varchar(100) COLLATE utf8mb4_unicode_ci NOT NULL,
  `klaim_kontak` varchar(50) COLLATE utf8mb4_unicode_ci NOT NULL,
  `klaim_bukti` text COLLATE utf8mb4_unicode_ci NOT NULL,
  `klaim_foto` longtext COLLATE utf8mb4_unicode_ci,
  `status_klaim` enum('menunggu','disetujui','ditolak') COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'menunggu',
  `catatan_admin` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  KEY `fk_claims_item` (`item_id`),
  CONSTRAINT `fk_claims_item` FOREIGN KEY (`item_id`) REFERENCES `items` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=6 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

INSERT INTO `claims` (`id`, `item_id`, `klaim_nama`, `klaim_identitas`, `klaim_kontak`, `klaim_bukti`, `klaim_foto`, `status_klaim`, `catatan_admin`, `created_at`) VALUES
(1, 1, 'Muhammad Rafie Ilham', '3312601087', '081374414869', 'Kunci kontak motor Honda Vario 125 dengan gantungan kain biru bertuliskan nama kampus dan ada remote alarm dengan sedikit lecet di tombol buka.', 'assets/images/bukti_klaim_1.jpg', 'disetujui', NULL, '2026-12-03 21:13:38'),
(2, 32, 'Fajar Rizky Pratama', '3312401055', '081298765432', 'Menyebutkan merk hoodie Erigo dan ada sobekan kecil di kantong depan sebelah kanan', NULL, 'menunggu', NULL, '2026-12-03 21:13:38'),
(3, 37, 'Siti Rahmawati', '3312301042', '081378901234', 'Ada gantungan pita kuning di pegangan payung', NULL, 'disetujui', NULL, '2026-12-03 21:13:38'),
(4, 39, 'Andi Saputra', '3312401088', '085265432109', 'Menunjukkan nomor seri dan ada bekas goresan stiker di bagian belakang powerbank', NULL, 'menunggu', NULL, '2026-12-03 21:13:38'),
(5, 41, 'root', '3312601087', '081374414869', 'holgkgnkln  ,nknj', 'assets/images/bukti_klaim_41.jpg', 'disetujui', NULL, '2026-12-03 21:13:38');

COMMIT;
