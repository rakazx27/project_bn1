-- phpMyAdmin SQL Dump
-- version 4.8.2
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Mar 15, 2024 at 08:57 AM
-- Server version: 10.1.34-MariaDB
-- PHP Version: 7.2.7

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
SET AUTOCOMMIT = 0;
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `db_budiniah`
--

-- --------------------------------------------------------

--
-- Table structure for table `tb_admin`
--

CREATE TABLE `tb_admin` (
  `id_admin` int(50) NOT NULL,
  `judul_admin` varchar(100) NOT NULL,
  `isi_admin` varchar(1000) NOT NULL,
  `gambar` varchar(100) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

--
-- Dumping data for table `tb_admin`
--

INSERT INTO `tb_admin` (`id_admin`, `judul_admin`, `isi_admin`, `gambar`) VALUES
(21, 'SERAH TERIMA JABATAN OSIS', 'Suatu kegiatan penting dalam OSIS atau Organisasi Siswa intra Sekolah', 'osis1.jpg'),
(22, 'PKL', 'Kegiatan praktek kerja lapangan', 'pkl.jpg');

-- --------------------------------------------------------

--
-- Table structure for table `tb_foto`
--

CREATE TABLE `tb_foto` (
  `id_foto` int(11) NOT NULL,
  `judul_foto` varchar(100) NOT NULL,
  `isi_foto` varchar(1000) NOT NULL,
  `gambar` varchar(1000) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

--
-- Dumping data for table `tb_foto`
--

INSERT INTO `tb_foto` (`id_foto`, `judul_foto`, `isi_foto`, `gambar`) VALUES
(4, 'KUMPUL OSIS', 'kegiatan kumpul dalam osis bisa dalam rapat atau apapun', 'osis.jpg'),
(5, 'KUMPUL OSIS', 'Kegiatan serah terima jabatan', 'osis1.jpg');

-- --------------------------------------------------------

--
-- Table structure for table `tb_layanan`
--

CREATE TABLE `tb_layanan` (
  `id_pesan` int(11) NOT NULL,
  `nama_pesan` varchar(50) NOT NULL,
  `email_pesan` varchar(50) NOT NULL,
  `pesan_pengirim` varchar(1000) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

--
-- Dumping data for table `tb_layanan`
--

INSERT INTO `tb_layanan` (`id_pesan`, `nama_pesan`, `email_pesan`, `pesan_pengirim`) VALUES
(23, 'jamal', 'jamal@gmail.com', 'bug trosss'),
(25, 'asdas', 'asdfa', 'asdas');

-- --------------------------------------------------------

--
-- Table structure for table `tb_osis`
--

CREATE TABLE `tb_osis` (
  `id_osis` int(11) NOT NULL,
  `judul_osis` varchar(100) NOT NULL,
  `isi_osis` varchar(1000) NOT NULL,
  `gambar` varchar(255) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

--
-- Dumping data for table `tb_osis`
--

INSERT INTO `tb_osis` (`id_osis`, `judul_osis`, `isi_osis`, `gambar`) VALUES
(1, 'Kegiatan Kumpul Osis', 'Suatu kegiatan yang dilakukan osis atau organisasi intra siswa sekolah ', 'osis.jpg');

-- --------------------------------------------------------

--
-- Table structure for table `tb_profil`
--

CREATE TABLE `tb_profil` (
  `id_profil` int(11) NOT NULL,
  `judul_profil` varchar(255) NOT NULL,
  `isi_profil` varchar(10000) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

--
-- Dumping data for table `tb_profil`
--

INSERT INTO `tb_profil` (`id_profil`, `judul_profil`, `isi_profil`) VALUES
(6, 'PROFIL SMK BUDINIAH 2', 'Sekolah Menengah Kejuruan Budiniah 2 (di singkat SMK Budiniah 2); adalah jenjang pendidikan formal menengah kejuruan yang berlokasi di Jl. Golf Jagorawi No. 2 Rt. 001/ Rw. 004 Karanggan Desa Puspasari Kec. Citeureup 16810 Kabupaten Bogor. SMK Budiniah 2 saat ini di kelola oleh sebuah yayasan pendidikan yaitu \"Yayasan Budiniah\" sekarang \"YAYASAN BUDINIAH\" . Kepala Sekolah SMK Budiniah 2 adalah Dr. H. Muhtarom, MM.,M.Si. SMK Budiniah 2 merupakan salah satu sekolah di Kabupaten Bogor, di mana ketika pemerintah Pusat memberikan kebijakan baru soal pendidikan.');

-- --------------------------------------------------------

--
-- Table structure for table `tb_user`
--

CREATE TABLE `tb_user` (
  `id_user` int(11) NOT NULL,
  `nama_pengguna` varchar(50) NOT NULL,
  `username` varchar(50) NOT NULL,
  `password` varchar(50) NOT NULL,
  `alamat` varchar(100) NOT NULL,
  `no_telepon` varchar(50) NOT NULL,
  `level` varchar(15) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

--
-- Dumping data for table `tb_user`
--

INSERT INTO `tb_user` (`id_user`, `nama_pengguna`, `username`, `password`, `alamat`, `no_telepon`, `level`) VALUES
(1, 'raka', 'admin', 'admin', 'ds', '123', 'admin'),
(2, 'andika', 'user', 'user', 'qwer', '123', 'user');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `tb_admin`
--
ALTER TABLE `tb_admin`
  ADD PRIMARY KEY (`id_admin`);

--
-- Indexes for table `tb_foto`
--
ALTER TABLE `tb_foto`
  ADD PRIMARY KEY (`id_foto`);

--
-- Indexes for table `tb_layanan`
--
ALTER TABLE `tb_layanan`
  ADD PRIMARY KEY (`id_pesan`);

--
-- Indexes for table `tb_osis`
--
ALTER TABLE `tb_osis`
  ADD PRIMARY KEY (`id_osis`);

--
-- Indexes for table `tb_profil`
--
ALTER TABLE `tb_profil`
  ADD PRIMARY KEY (`id_profil`);

--
-- Indexes for table `tb_user`
--
ALTER TABLE `tb_user`
  ADD PRIMARY KEY (`id_user`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `tb_admin`
--
ALTER TABLE `tb_admin`
  MODIFY `id_admin` int(50) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=23;

--
-- AUTO_INCREMENT for table `tb_foto`
--
ALTER TABLE `tb_foto`
  MODIFY `id_foto` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT for table `tb_layanan`
--
ALTER TABLE `tb_layanan`
  MODIFY `id_pesan` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=26;

--
-- AUTO_INCREMENT for table `tb_osis`
--
ALTER TABLE `tb_osis`
  MODIFY `id_osis` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT for table `tb_profil`
--
ALTER TABLE `tb_profil`
  MODIFY `id_profil` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=15;

--
-- AUTO_INCREMENT for table `tb_user`
--
ALTER TABLE `tb_user`
  MODIFY `id_user` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
