-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: localhost
-- Waktu pembuatan: 12 Des 2026 pada 17.36
-- Versi server: 10.4.28-MariaDB
-- Versi PHP: 8.2.4

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `db_peminjaman_kampus`
--

-- --------------------------------------------------------

--
-- Struktur dari tabel `barang`
--

CREATE TABLE `barang` (
  `id` int(11) NOT NULL,
  `kode_barang` varchar(30) NOT NULL,
  `nama_barang` varchar(100) NOT NULL,
  `kategori` varchar(50) DEFAULT NULL,
  `stok` int(11) NOT NULL DEFAULT 0,
  `kondisi` varchar(50) DEFAULT 'Baik',
  `deskripsi` text DEFAULT NULL,
  `foto` varchar(255) DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data untuk tabel `barang`
--

INSERT INTO `barang` (`id`, `kode_barang`, `nama_barang`, `kategori`, `stok`, `kondisi`, `deskripsi`, `foto`, `created_at`) VALUES
(1, 'BRG001', 'Proyektor Epson', 'Elektronik', 9, 'Baik', 'Proyektor untuk kegiatan kampus', '1797092402-Epson_Projector.jpg', '2026-12-09 15:15:34'),
(7, 'BRG002', 'Kabel HDMI', 'Elektronik', 100, 'Baik', 'Untuk Keperluan di Kampus', '1796899500-HDMI.png', '2026-12-10 10:45:00'),
(8, 'BRG005', 'Mic Bluetooth', 'Elektronik', 3, 'Baik', 'Bisa digunakan untuk keperluan kampus dan harus menggunakan baterai', '1797092715-Sony_ULT_TOWER_9_Bluetooth_Party_Speaker_Bundle_with_ULT_Mic_Wireless_Microphones.jpg', '2026-12-11 06:01:04'),
(9, 'BRG006', 'Speaker', 'Elektronik', 2, 'Baik', 'Bisa digunakan dan diambil di gedung dakwah', '1797092812-Your_resources_for_high_grade_music______experience_.jpg', '2026-12-11 09:23:17'),
(11, 'BRG003', 'Printer Epson', 'Elektronik', 4, 'Baik', 'Bisa dipakai hanya di ruang kasubbag tetapi tidak boleh dibawa ke ruangan lain', '1797092997-_-13.jpg', '2026-12-12 16:29:57'),
(12, 'BRG004', 'Canon EOS M50 Mark II (Black)', 'Elektronik', 2, 'Baik', 'Bisa digunakan tapi memori cardnya tidak disediakan dari kampus', '1797093158-Canon_EOS_M50_Mark_II_Mirrorless_Digital_Camera_with_15-45mm_and_55-200mm_Lenses__Black_.jpg', '2026-12-12 16:31:55');

-- --------------------------------------------------------

--
-- Struktur dari tabel `detail_peminjaman`
--

CREATE TABLE `detail_peminjaman` (
  `id` int(11) NOT NULL,
  `peminjaman_id` int(11) NOT NULL,
  `barang_id` int(11) NOT NULL,
  `jumlah` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data untuk tabel `detail_peminjaman`
--

INSERT INTO `detail_peminjaman` (`id`, `peminjaman_id`, `barang_id`, `jumlah`) VALUES
(1, 1, 7, 1),
(2, 1, 1, 1),
(3, 2, 7, 1),
(4, 2, 1, 1),
(5, 3, 7, 1),
(6, 3, 8, 2),
(7, 3, 1, 1),
(8, 3, 9, 1),
(9, 4, 7, 1),
(10, 4, 1, 1),
(11, 5, 7, 1),
(12, 5, 1, 1),
(13, 6, 7, 1),
(14, 6, 8, 1),
(15, 6, 1, 1),
(16, 6, 9, 1),
(17, 7, 7, 1),
(18, 7, 1, 1),
(19, 7, 9, 1),
(20, 8, 7, 1),
(21, 8, 8, 1),
(22, 8, 1, 1),
(23, 8, 9, 1);

-- --------------------------------------------------------

--
-- Struktur dari tabel `peminjaman`
--

CREATE TABLE `peminjaman` (
  `id` int(11) NOT NULL,
  `kode_peminjaman` varchar(30) NOT NULL,
  `user_id` int(11) NOT NULL,
  `tanggal_pinjam` date NOT NULL,
  `tanggal_kembali` date NOT NULL,
  `keperluan` text NOT NULL,
  `status` enum('menunggu_persetujuan','ditolak','siap_diambil','sedang_dipinjam','sudah_dikembalikan') DEFAULT 'menunggu_persetujuan',
  `alasan_penolakan` text DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data untuk tabel `peminjaman`
--

INSERT INTO `peminjaman` (`id`, `kode_peminjaman`, `user_id`, `tanggal_pinjam`, `tanggal_kembali`, `keperluan`, `status`, `alasan_penolakan`, `created_at`) VALUES
(1, 'PJM-261210193458763', 8, '2026-12-11', '2026-12-12', 'Seminar', 'ditolak', 'Sertakan keperluan dengan detail', '2026-12-10 12:34:58'),
(2, 'PJM-261210195009297', 8, '2026-12-11', '2026-12-12', 'Rapat', 'sudah_dikembalikan', NULL, '2026-12-10 12:50:09'),
(3, 'PJM-261211170613257', 8, '2026-12-12', '2026-12-13', 'Digunakan untuk gladi bersih kegiatan seminar hmps informatika', 'sudah_dikembalikan', NULL, '2026-12-11 10:06:13'),
(4, 'PJM-261212042534783', 8, '2026-12-13', '2026-12-14', 'Untuk keperluan ujian kompetensi tugas akhir', 'sudah_dikembalikan', NULL, '2026-12-11 21:25:34'),
(5, 'PJM-261212202942466', 8, '2026-12-12', '2026-12-13', 'Pengganti matkul', 'sudah_dikembalikan', NULL, '2026-12-12 13:29:42'),
(6, 'PJM-261212203611978', 8, '2026-12-15', '2026-12-16', 'Webinar', 'sedang_dipinjam', NULL, '2026-12-12 13:36:11'),
(7, 'PJM-261212211646939', 8, '2026-12-12', '2026-12-13', 'Seminar', 'menunggu_persetujuan', NULL, '2026-12-12 14:16:46'),
(8, 'PJM-261212231036124', 8, '2026-12-12', '2026-12-13', 'Untuk acara anjangsana', 'menunggu_persetujuan', NULL, '2026-12-12 16:10:36');

-- --------------------------------------------------------

--
-- Struktur dari tabel `pengembalian`
--

CREATE TABLE `pengembalian` (
  `id` int(11) NOT NULL,
  `peminjaman_id` int(11) NOT NULL,
  `tanggal_pengembalian` date DEFAULT NULL,
  `kondisi_barang` text DEFAULT NULL,
  `catatan` text DEFAULT NULL,
  `admin_id` int(11) DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Struktur dari tabel `rules`
--

CREATE TABLE `rules` (
  `id` int(11) NOT NULL,
  `judul` varchar(150) NOT NULL,
  `isi` text NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data untuk tabel `rules`
--

INSERT INTO `rules` (`id`, `judul`, `isi`, `created_at`) VALUES
(1, 'Sesuai Jadwal dan Penggunaan', 'Digunakan hanya untuk kegiatan yang disetujui pada jam dan waktu yang telah ditentukan', '2026-12-11 17:45:10'),
(2, 'Menjaga Keamanan', 'Peminjam wajib menjaga barang agar tidak hilang, rusak, atau disalahgunakan', '2026-12-11 17:45:14'),
(3, 'Dilarang Memindahtangankan', 'Barang tidak boleh dipinjamkan lagi ke pihak lain tanpa izin pengelola', '2026-12-11 17:46:43'),
(5, 'Tepat Waktu dan Kondisi Baik', 'Barang harus dikembalikan sesuai jadwal dan diperiksa kembali kondisinya oleh petugas sebelum jaminan dikembalikan', '2026-12-11 19:34:42'),
(7, 'Ganti Rugi atau Sanksi', 'Jika barang rusak, hilang, atau terlambat dikembalikan. Maka peminjam dikenai kewajiban perbaikan, penggantian atau sanksi administrasi sesuai ketentuan', '2026-12-11 21:34:13');

-- --------------------------------------------------------

--
-- Struktur dari tabel `users`
--

CREATE TABLE `users` (
  `id` int(11) NOT NULL,
  `nama` varchar(100) NOT NULL,
  `nim` varchar(30) DEFAULT NULL,
  `username` varchar(50) NOT NULL,
  `password` varchar(255) NOT NULL,
  `role` enum('admin','mahasiswa') NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data untuk tabel `users`
--

INSERT INTO `users` (`id`, `nama`, `nim`, `username`, `password`, `role`, `created_at`) VALUES
(1, 'Administrator SIMBA', NULL, 'admin', '$2y$10$w9WaKUO/QvWMYIGfHWctGektTD01JSAdSPP/PSAX1DA1ZHr1X4LDW', 'admin', '2026-11-24 16:21:24'),
(8, 'Aida', '254110601001', 'aida', '$2y$10$mxAtwn20BN3EeJXOYGBNkufa2U3qkRLqdwBvYhKi1mTg3dcM6oBYa', 'mahasiswa', '2026-12-07 16:19:03');

--
-- Indexes for dumped tables
--

--
-- Indeks untuk tabel `barang`
--
ALTER TABLE `barang`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `kode_barang` (`kode_barang`);

--
-- Indeks untuk tabel `detail_peminjaman`
--
ALTER TABLE `detail_peminjaman`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `peminjaman_id` (`peminjaman_id`,`barang_id`),
  ADD KEY `barang_id` (`barang_id`);

--
-- Indeks untuk tabel `peminjaman`
--
ALTER TABLE `peminjaman`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `kode_peminjaman` (`kode_peminjaman`),
  ADD KEY `user_id` (`user_id`);

--
-- Indeks untuk tabel `pengembalian`
--
ALTER TABLE `pengembalian`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `peminjaman_id` (`peminjaman_id`),
  ADD KEY `admin_id` (`admin_id`);

--
-- Indeks untuk tabel `rules`
--
ALTER TABLE `rules`
  ADD PRIMARY KEY (`id`);

--
-- Indeks untuk tabel `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `username` (`username`),
  ADD UNIQUE KEY `nim` (`nim`);

--
-- AUTO_INCREMENT untuk tabel yang dibuang
--

--
-- AUTO_INCREMENT untuk tabel `barang`
--
ALTER TABLE `barang`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=13;

--
-- AUTO_INCREMENT untuk tabel `detail_peminjaman`
--
ALTER TABLE `detail_peminjaman`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=24;

--
-- AUTO_INCREMENT untuk tabel `peminjaman`
--
ALTER TABLE `peminjaman`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=9;

--
-- AUTO_INCREMENT untuk tabel `pengembalian`
--
ALTER TABLE `pengembalian`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT untuk tabel `rules`
--
ALTER TABLE `rules`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=9;

--
-- AUTO_INCREMENT untuk tabel `users`
--
ALTER TABLE `users`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=9;

--
-- Ketidakleluasaan untuk tabel pelimpahan (Dumped Tables)
--

--
-- Ketidakleluasaan untuk tabel `detail_peminjaman`
--
ALTER TABLE `detail_peminjaman`
  ADD CONSTRAINT `detail_peminjaman_ibfk_1` FOREIGN KEY (`peminjaman_id`) REFERENCES `peminjaman` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `detail_peminjaman_ibfk_2` FOREIGN KEY (`barang_id`) REFERENCES `barang` (`id`);

--
-- Ketidakleluasaan untuk tabel `peminjaman`
--
ALTER TABLE `peminjaman`
  ADD CONSTRAINT `peminjaman_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`);

--
-- Ketidakleluasaan untuk tabel `pengembalian`
--
ALTER TABLE `pengembalian`
  ADD CONSTRAINT `pengembalian_ibfk_1` FOREIGN KEY (`peminjaman_id`) REFERENCES `peminjaman` (`id`),
  ADD CONSTRAINT `pengembalian_ibfk_2` FOREIGN KEY (`admin_id`) REFERENCES `users` (`id`);
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
