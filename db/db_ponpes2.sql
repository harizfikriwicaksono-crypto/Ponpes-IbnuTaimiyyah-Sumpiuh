-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Waktu pembuatan: 09 Jun 2026 pada 11.06
-- Versi server: 10.4.32-MariaDB
-- Versi PHP: 8.2.12

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `db_ponpes2`
--

-- --------------------------------------------------------

--
-- Struktur dari tabel `data_biaya`
--

CREATE TABLE `data_biaya` (
  `id` int(11) NOT NULL,
  `program` varchar(50) NOT NULL,
  `kategori` varchar(50) NOT NULL,
  `nama_biaya` varchar(255) NOT NULL,
  `nominal` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data untuk tabel `data_biaya`
--

INSERT INTO `data_biaya` (`id`, `program`, `kategori`, `nama_biaya`, `nominal`) VALUES
(1, 'TA', 'putra', 'Pendaftaran', 150000),
(2, 'TA', 'putra', 'Seragam Putra', 200000),
(3, 'TA', 'putra', 'Uang Gedung', 200000),
(4, 'TA', 'putra', 'Sarpras', 200000),
(5, 'TA', 'putra', 'Kitab & Buku', 200000),
(6, 'TA', 'putra', 'KUKP Tahunan', 200000),
(7, 'TA', 'putra', 'SPP Bulanan', 100000),
(8, 'TA', 'putri', 'Pendaftaran', 150000),
(9, 'TA', 'putri', 'Seragam Putri', 300000),
(10, 'TA', 'putri', 'Uang Gedung', 200000),
(11, 'TA', 'putri', 'Sarpras', 200000),
(12, 'TA', 'putri', 'Kitab & Buku', 200000),
(13, 'TA', 'putri', 'KUKP Tahunan', 200000),
(14, 'TA', 'putri', 'SPP Bulanan', 100000),
(15, 'Ibtidaiyyah', 'putra', 'Pendaftaran', 150000),
(16, 'Ibtidaiyyah', 'putra', 'Seragam Putra', 300000),
(17, 'Ibtidaiyyah', 'putra', 'Uang Gedung', 200000),
(18, 'Ibtidaiyyah', 'putra', 'Sarpras', 200000),
(19, 'Ibtidaiyyah', 'putra', 'Kitab & Buku', 200000),
(20, 'Ibtidaiyyah', 'putra', 'KUKP Tahunan', 200000),
(21, 'Ibtidaiyyah', 'putra', 'SPP Bulanan', 100000),
(22, 'Ibtidaiyyah', 'putri', 'Pendaftaran', 150000),
(23, 'Ibtidaiyyah', 'putri', 'Seragam Putri', 300000),
(24, 'Ibtidaiyyah', 'putri', 'Uang Gedung', 200000),
(25, 'Ibtidaiyyah', 'putri', 'Sarpras', 200000),
(26, 'Ibtidaiyyah', 'putri', 'Kitab & Buku', 200000),
(27, 'Ibtidaiyyah', 'putri', 'KUKP Tahunan', 200000),
(28, 'Ibtidaiyyah', 'putri', 'SPP Bulanan', 100000),
(29, 'Mutawasithoh', 'laju', 'Pendaftaran', 150000),
(30, 'Mutawasithoh', 'laju', 'Seragam', 300000),
(31, 'Mutawasithoh', 'laju', 'Uang Gedung', 200000),
(32, 'Mutawasithoh', 'laju', 'Sarpras', 200000),
(33, 'Mutawasithoh', 'laju', 'Kitab & Buku', 200000),
(34, 'Mutawasithoh', 'laju', 'KUKP Tahunan', 200000),
(35, 'Mutawasithoh', 'laju', 'SPP Bulanan', 100000),
(36, 'Mutawasithoh', 'asrama', 'Pendaftaran', 150000),
(37, 'Mutawasithoh', 'asrama', 'Seragam', 300000),
(38, 'Mutawasithoh', 'asrama', 'Uang Gedung', 200000),
(39, 'Mutawasithoh', 'asrama', 'Sarpras', 200000),
(40, 'Mutawasithoh', 'asrama', 'Kitab & Buku', 200000),
(41, 'Mutawasithoh', 'asrama', 'KUKP Tahunan', 200000),
(42, 'Mutawasithoh', 'asrama', 'SPP Bulanan', 100000),
(43, 'Tsanawiyyah', 'laju', 'Pendaftaran', 150000),
(44, 'Tsanawiyyah', 'laju', 'Seragam', 300000),
(45, 'Tsanawiyyah', 'laju', 'Uang Gedung', 200000),
(46, 'Tsanawiyyah', 'laju', 'Sarpras', 200000),
(47, 'Tsanawiyyah', 'laju', 'Kitab & Buku', 200000),
(48, 'Tsanawiyyah', 'laju', 'KUKP Tahunan', 200000),
(49, 'Tsanawiyyah', 'laju', 'SPP Bulanan', 100000),
(50, 'Tsanawiyyah', 'asrama', 'Pendaftaran', 150000),
(51, 'Tsanawiyyah', 'asrama', 'Seragam', 300000),
(52, 'Tsanawiyyah', 'asrama', 'Uang Gedung', 200000),
(53, 'Tsanawiyyah', 'asrama', 'Sarpras', 200000),
(54, 'Tsanawiyyah', 'asrama', 'Kitab & Buku', 200000),
(55, 'Tsanawiyyah', 'asrama', 'KUKP Tahunan', 200000),
(56, 'Tsanawiyyah', 'asrama', 'SPP Bulanan', 100000),
(57, 'LPBA', 'umum', 'Pendaftaran', 150000),
(58, 'LPBA', 'umum', 'Seragam', 300000),
(59, 'LPBA', 'umum', 'Uang Gedung', 200000),
(60, 'LPBA', 'umum', 'Sarpras', 200000),
(61, 'LPBA', 'umum', 'Kitab & Buku', 200000),
(62, 'LPBA', 'umum', 'KUKP Tahunan', 200000),
(63, 'LPBA', 'umum', 'SPP Bulanan', 100000),
(64, 'Tarbiyyatunnisa', 'umum', 'Pendaftaran', 150000),
(65, 'Tarbiyyatunnisa', 'umum', 'Seragam', 300000),
(66, 'Tarbiyyatunnisa', 'umum', 'Uang Gedung', 200000),
(67, 'Tarbiyyatunnisa', 'umum', 'Sarpras', 200000),
(68, 'Tarbiyyatunnisa', 'umum', 'Kitab & Buku', 200000),
(69, 'Tarbiyyatunnisa', 'umum', 'KUKP Tahunan', 200000),
(70, 'Tarbiyyatunnisa', 'umum', 'SPP Bulanan', 100000);

-- --------------------------------------------------------

--
-- Struktur dari tabel `data_donatur`
--

CREATE TABLE `data_donatur` (
  `id` int(11) NOT NULL,
  `nama_lengkap` varchar(255) NOT NULL,
  `no_whatsapp` varchar(20) NOT NULL,
  `program_pilihan` varchar(255) NOT NULL,
  `nominal` decimal(15,2) NOT NULL,
  `status_pembayaran` enum('pending','berhasil') DEFAULT 'pending',
  `tanggal_donasi` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data untuk tabel `data_donatur`
--

INSERT INTO `data_donatur` (`id`, `nama_lengkap`, `no_whatsapp`, `program_pilihan`, `nominal`, `status_pembayaran`, `tanggal_donasi`) VALUES
(1, 'Hariz Fikri', '085975099818', 'Pembangunan Kamar Mandi', 10000000000.00, 'pending', '2026-06-07 15:15:17');

-- --------------------------------------------------------

--
-- Struktur dari tabel `data_santri`
--

CREATE TABLE `data_santri` (
  `id` int(11) NOT NULL,
  `program` varchar(100) NOT NULL,
  `kelas` varchar(50) NOT NULL,
  `jumlah` int(11) NOT NULL DEFAULT 0
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data untuk tabel `data_santri`
--

INSERT INTO `data_santri` (`id`, `program`, `kelas`, `jumlah`) VALUES
(1, 'TA', 'A (Banin)', 16),
(2, 'TA', 'B (Banat)', 15),
(3, 'Ibtidaiyyah Putra', '1', 22),
(4, 'Ibtidaiyyah Putra', '2', 18),
(5, 'Ibtidaiyyah Putra', '3', 18),
(6, 'Ibtidaiyyah Putra', '4', 18),
(7, 'Ibtidaiyyah Putra', '5', 18),
(8, 'Ibtidaiyyah Putra', '6', 21),
(9, 'Ibtidaiyyah Putri', '1', 20),
(10, 'Ibtidaiyyah Putri', '2', 19),
(11, 'Ibtidaiyyah Putri', '3', 18),
(12, 'Ibtidaiyyah Putri', '4', 18),
(13, 'Ibtidaiyyah Putri', '5', 18),
(14, 'Ibtidaiyyah Putri', '6', 23),
(15, 'Mutawasithoh', 'Idad A', 18),
(16, 'Mutawasithoh', 'Idad B', 18),
(17, 'Mutawasithoh', '1A', 25),
(18, 'Mutawasithoh', '1B', 25),
(19, 'Mutawasithoh', '2A', 18),
(20, 'Mutawasithoh', '2B', 25),
(21, 'Mutawasithoh', '3A', 22),
(22, 'Mutawasithoh', '3B', 25),
(23, 'LPBA', 'Idad A', 18),
(24, 'LPBA', 'Idad B', 18),
(25, 'LPBA', '1A', 25),
(26, 'LPBA', '1B', 25),
(27, 'LPBA', '2A', 18),
(28, 'LPBA', '2B', 25),
(29, 'LPBA', '3A', 22),
(30, 'LPBA', '3B', 25),
(31, 'Tsanawiyyah', 'Idad', 18),
(32, 'Tsanawiyyah', '1', 25),
(33, 'Tsanawiyyah', '2', 18),
(34, 'Tsanawiyyah', '3', 22),
(35, 'Tarbiyyatunnisa\'', '1A', 25),
(36, 'Tarbiyyatunnisa\'', '1B', 25),
(37, 'Tarbiyyatunnisa\'', '2A', 18),
(38, 'Tarbiyyatunnisa\'', '2B', 25),
(39, 'Tarbiyyatunnisa\'', '3A', 22),
(40, 'Tarbiyyatunnisa\'', '3B', 25),
(41, 'Khidmah Tholabah', 'Ikhwan', 21),
(42, 'Khidmah Tholabah', 'Akhwat', 15);

-- --------------------------------------------------------

--
-- Struktur dari tabel `fasilitas`
--

CREATE TABLE `fasilitas` (
  `id` int(11) NOT NULL,
  `kategori` varchar(50) NOT NULL,
  `nama` varchar(100) NOT NULL,
  `gambar` varchar(255) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data untuk tabel `fasilitas`
--

INSERT INTO `fasilitas` (`id`, `kategori`, `nama`, `gambar`) VALUES
(16, 'asrama', 'Asrama Putra', 'uploads/fasilitas/1780833651_asrama-putra.webp');

-- --------------------------------------------------------

--
-- Struktur dari tabel `kalender_akademik`
--

CREATE TABLE `kalender_akademik` (
  `id` int(11) NOT NULL,
  `tahun` varchar(20) NOT NULL,
  `gambar` varchar(255) NOT NULL,
  `deskripsi` text NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data untuk tabel `kalender_akademik`
--

INSERT INTO `kalender_akademik` (`id`, `tahun`, `gambar`, `deskripsi`) VALUES
(1, '2025/2026', 'assets/kaldik.jpeg', 'Kalender Akademik Semester Ganjil & Genap Tahun Ajaran 2025/2026.'),
(2, '2026/2027', 'assets/kaldik.jpeg', 'Kalender Akademik Semester Ganjil & Genap Tahun Ajaran 2026/2027.');

-- --------------------------------------------------------

--
-- Struktur dari tabel `pengajar`
--

CREATE TABLE `pengajar` (
  `id` int(11) NOT NULL,
  `nama` varchar(100) NOT NULL,
  `jabatan` varchar(100) NOT NULL,
  `lulusan` text NOT NULL,
  `deskripsi` text NOT NULL,
  `gambar` varchar(255) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data untuk tabel `pengajar`
--

INSERT INTO `pengajar` (`id`, `nama`, `jabatan`, `lulusan`, `deskripsi`, `gambar`) VALUES
(3, 'Ustadz Fulan L.C., M.A.', 'Kepala Yayasan', 'Universitas Islam Madinah', 'xxxxxxxxxxxxxxxxxxx', 'uploads/pengajar/1780833768_profil.aset.webp'),
(4, 'Ustadz Fulan L.C., M.A.', 'Kepala Yayasan', 'Universitas Islam Madinah', 'xxxxxxxxxxxxxxxxxxxxxxxx', 'uploads/pengajar/1780833785_profil.aset.webp');

-- --------------------------------------------------------

--
-- Struktur dari tabel `program_donasi`
--

CREATE TABLE `program_donasi` (
  `id` int(11) NOT NULL,
  `judul` varchar(255) NOT NULL,
  `deskripsi` text NOT NULL,
  `gambar` varchar(255) NOT NULL,
  `tag` varchar(50) NOT NULL,
  `status` enum('aktif','selesai') DEFAULT 'aktif',
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data untuk tabel `program_donasi`
--

INSERT INTO `program_donasi` (`id`, `judul`, `deskripsi`, `gambar`, `tag`, `status`, `created_at`) VALUES
(1, 'Pembangunan Gedung Asrama', 'Membantu pembangunan asrama santri agar lebih layak dan nyaman guna mendukung proses tahfidz yang fokus.', 'assets/profil.aset.webp', 'Prioritas', 'aktif', '2026-06-07 12:21:04'),
(2, 'Beasiswa Santri Berprestasi', 'Memberikan bantuan biaya pendidikan bagi santri yatim dan dhuafa yang memiliki semangat tinggi dalam belajar.', 'assets/profil.aset.webp', 'Populer', 'aktif', '2026-06-07 12:21:04'),
(3, 'Pengadaan Kitab Maktabah', 'Mendukung penyediaan kitab kuning dan bahan ajar untuk santri sebagai sarana utama menimba ilmu syar\'i.', 'assets/profil.aset.webp', 'Baru', 'aktif', '2026-06-07 12:21:04'),
(4, 'Wakaf Sumur Bor', 'Penyediaan sumber air bersih untuk kebutuhan harian santri, tempat wudhu, dan operasional pondok.', 'assets/profil.aset.webp', 'Urgent', 'aktif', '2026-06-07 12:21:04'),
(5, 'Program Orang Tua Asuh', 'Penyediaan sumber air bersih untuk kebutuhan harian santri, tempat wudhu, dan operasional pondok.', 'assets/profil.aset.webp', 'Baru', 'aktif', '2026-06-07 12:21:04'),
(6, 'Perluasan Lahan', 'Penyediaan sumber air bersih untuk kebutuhan harian santri, tempat wudhu, dan operasional pondok.', 'assets/profil.aset.webp', 'Baru', 'aktif', '2026-06-07 12:21:04'),
(7, 'Donasi Buka Bersama', 'Penyediaan sumber air bersih untuk kebutuhan harian santri, tempat wudhu, dan operasional pondok.', 'assets/profil.aset.webp', 'Baru', 'aktif', '2026-06-07 12:21:04'),
(8, 'Pembangunan Kamar Mandi', 'Penyediaan sumber air bersih untuk kebutuhan harian santri, tempat wudhu, dan operasional pondok.', 'assets/profil.aset.webp', 'Baru', 'aktif', '2026-06-07 12:21:04'),
(9, 'Renovasi Masjid', 'Penyediaan sumber air bersih untuk kebutuhan harian santri, tempat wudhu, dan operasional pondok.', 'assets/profil.aset.webp', 'Baru', 'aktif', '2026-06-07 12:21:04');

-- --------------------------------------------------------

--
-- Struktur dari tabel `tb_pendaftaran_santri`
--

CREATE TABLE `tb_pendaftaran_santri` (
  `id_daftar` int(11) NOT NULL,
  `nama` varchar(150) NOT NULL,
  `nik` varchar(16) NOT NULL,
  `tempat_lahir` varchar(100) NOT NULL,
  `tgl_lahir` date NOT NULL,
  `alamat` text NOT NULL,
  `gender` enum('Ikhwan','Akhwat') NOT NULL,
  `hp` varchar(15) NOT NULL,
  `email` varchar(100) NOT NULL,
  `nama_ayah` varchar(150) NOT NULL,
  `nama_ibu` varchar(150) NOT NULL,
  `pekerjaan` varchar(100) NOT NULL,
  `hp_wali` varchar(15) NOT NULL,
  `asal_sekolah` varchar(150) NOT NULL,
  `tahun_lulus` int(4) NOT NULL,
  `nilai` decimal(5,2) NOT NULL,
  `program` varchar(100) NOT NULL,
  `gelombang` varchar(50) NOT NULL,
  `penyakit` text DEFAULT NULL,
  `file_ijazah` text NOT NULL,
  `tanggal_daftar` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data untuk tabel `tb_pendaftaran_santri`
--

INSERT INTO `tb_pendaftaran_santri` (`id_daftar`, `nama`, `nik`, `tempat_lahir`, `tgl_lahir`, `alamat`, `gender`, `hp`, `email`, `nama_ayah`, `nama_ibu`, `pekerjaan`, `hp_wali`, `asal_sekolah`, `tahun_lulus`, `nilai`, `program`, `gelombang`, `penyakit`, `file_ijazah`, `tanggal_daftar`) VALUES
(1, 'Hariz Fikri', '2503015041000000', 'Tangerang', '2026-05-13', 'DESA TEGAL GONDO RT 01 RW 02', 'Ikhwan', '085975099818', 'harizfikriwicaksono@gmail.com', 'xxxxxxx', 'xxxxxxxx', 'xxxxxxxxxxx', '085975099818', 'xxxxxxxx', 2021, 88.98, 'Mutawasithoh', '', '-', '[\"berkas_6a13330c65582_0.png\"]', '2026-05-24 17:19:08'),
(2, 'Hariz Fikri', '3603047000100000', 'Tangerang', '2026-05-22', 'DESA TEGAL GONDO RT 01 RW 02', 'Ikhwan', '085975099818', 'harizfikriwicaksono@gmail.com', 'xxxxxxx', 'xxxxxxxx', 'xxxxxxxxxxx', '085975099818', 'xxxxxxxx', 2015, 0.00, 'Mutawasithoh', '', '-', '[\"berkas_6a13383f8bb33_0.png\"]', '2026-05-24 17:41:19'),
(3, 'Hariz Fikri', '2503015041000001', 'Tangerang', '2026-05-21', 'DESA TEGAL GONDO RT 01 RW 02', 'Ikhwan', '112233445566', 'harizfikriwicaksono@gmail.com', 'xxxxxxx', 'xxxxxxxx', 'xxxxxxxxxxx', '112233445566', 'xxxxxxxx', 2014, 90.00, 'Tsanawiyyah', 'Jalur Khusus/Tidak Diketahui', '-', '[\"berkas_6a13dd1fa8799_0.jpeg\"]', '2026-05-25 05:24:47'),
(4, 'sasa', '2503015041000000', 'Tangerang', '2026-04-27', 'DESA TEGAL GONDO RT 01 RW 02', 'Akhwat', '085975099818', 'harizfikriwicaksono@gmail.com', 'faaa', 'fadad', 'fafafaf', '112233445566', 'xxxxxxxx', 2013, 66.00, 'LPBA (Bahasa Arab)', 'Gelombang 1', '-', '[\"berkas_6a13e0445de8d_0.jpeg\"]', '2026-05-25 05:38:12');

-- --------------------------------------------------------

--
-- Struktur dari tabel `tb_rekrutmen`
--

CREATE TABLE `tb_rekrutmen` (
  `id_rekrut` int(11) NOT NULL,
  `nama_lengkap` varchar(150) NOT NULL,
  `posisi_dilamar` varchar(100) NOT NULL,
  `pendidikan_terakhir` varchar(50) NOT NULL,
  `alamat` text NOT NULL,
  `no_hp` varchar(15) NOT NULL,
  `email` varchar(100) NOT NULL,
  `berkas_lamaran` varchar(255) NOT NULL COMMENT 'Disimpan di folder uploads/lamaran/',
  `tanggal_apply` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data untuk tabel `tb_rekrutmen`
--

INSERT INTO `tb_rekrutmen` (`id_rekrut`, `nama_lengkap`, `posisi_dilamar`, `pendidikan_terakhir`, `alamat`, `no_hp`, `email`, `berkas_lamaran`, `tanggal_apply`) VALUES
(3, 'Hariz Fikri', 'Juru Masak', 'S1 Manajemen', 'DESA TEGAL GONDO RT 01 RW 02', '085975099818', 'harizfikriwicaksono@gmail.com', 'lamaran_6a132e37a78b1.pdf', '2026-05-24 16:58:31');

-- --------------------------------------------------------

--
-- Struktur dari tabel `testimoni`
--

CREATE TABLE `testimoni` (
  `id` int(11) NOT NULL,
  `nama` varchar(100) NOT NULL,
  `info_angkatan` varchar(100) NOT NULL,
  `pesan` text NOT NULL,
  `gambar` varchar(255) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data untuk tabel `testimoni`
--

INSERT INTO `testimoni` (`id`, `nama`, `info_angkatan`, `pesan`, `gambar`) VALUES
(3, 'Hariz Fikri', 'Alumni 2024', 'xxxxxxxxxx', 'uploads/alumni/1780833858_profil.aset.webp');

--
-- Indexes for dumped tables
--

--
-- Indeks untuk tabel `data_biaya`
--
ALTER TABLE `data_biaya`
  ADD PRIMARY KEY (`id`);

--
-- Indeks untuk tabel `data_donatur`
--
ALTER TABLE `data_donatur`
  ADD PRIMARY KEY (`id`);

--
-- Indeks untuk tabel `data_santri`
--
ALTER TABLE `data_santri`
  ADD PRIMARY KEY (`id`);

--
-- Indeks untuk tabel `fasilitas`
--
ALTER TABLE `fasilitas`
  ADD PRIMARY KEY (`id`);

--
-- Indeks untuk tabel `kalender_akademik`
--
ALTER TABLE `kalender_akademik`
  ADD PRIMARY KEY (`id`);

--
-- Indeks untuk tabel `pengajar`
--
ALTER TABLE `pengajar`
  ADD PRIMARY KEY (`id`);

--
-- Indeks untuk tabel `program_donasi`
--
ALTER TABLE `program_donasi`
  ADD PRIMARY KEY (`id`);

--
-- Indeks untuk tabel `tb_pendaftaran_santri`
--
ALTER TABLE `tb_pendaftaran_santri`
  ADD PRIMARY KEY (`id_daftar`);

--
-- Indeks untuk tabel `tb_rekrutmen`
--
ALTER TABLE `tb_rekrutmen`
  ADD PRIMARY KEY (`id_rekrut`);

--
-- Indeks untuk tabel `testimoni`
--
ALTER TABLE `testimoni`
  ADD PRIMARY KEY (`id`);

--
-- AUTO_INCREMENT untuk tabel yang dibuang
--

--
-- AUTO_INCREMENT untuk tabel `data_biaya`
--
ALTER TABLE `data_biaya`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=71;

--
-- AUTO_INCREMENT untuk tabel `data_donatur`
--
ALTER TABLE `data_donatur`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT untuk tabel `data_santri`
--
ALTER TABLE `data_santri`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=43;

--
-- AUTO_INCREMENT untuk tabel `fasilitas`
--
ALTER TABLE `fasilitas`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=17;

--
-- AUTO_INCREMENT untuk tabel `kalender_akademik`
--
ALTER TABLE `kalender_akademik`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT untuk tabel `pengajar`
--
ALTER TABLE `pengajar`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT untuk tabel `program_donasi`
--
ALTER TABLE `program_donasi`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=10;

--
-- AUTO_INCREMENT untuk tabel `tb_pendaftaran_santri`
--
ALTER TABLE `tb_pendaftaran_santri`
  MODIFY `id_daftar` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT untuk tabel `tb_rekrutmen`
--
ALTER TABLE `tb_rekrutmen`
  MODIFY `id_rekrut` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT untuk tabel `testimoni`
--
ALTER TABLE `testimoni`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
