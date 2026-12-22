-- phpMyAdmin SQL Dump
-- version 4.5.1
-- http://www.phpmyadmin.net
--
-- Host: 127.0.0.1
-- Generation Time: 24 Feb 2023 pada 09.31
-- Versi Server: 10.1.13-MariaDB
-- PHP Version: 5.6.20

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `ses_pupuk`
--

-- --------------------------------------------------------

--
-- Struktur dari tabel `tb_jenis`
--

CREATE TABLE `tb_jenis` (
  `kode_jenis` varchar(16) NOT NULL,
  `nama_jenis` varchar(255) DEFAULT NULL,
  `hasil` double DEFAULT NULL
) ENGINE=MyISAM DEFAULT CHARSET=latin1;

--
-- Dumping data untuk tabel `tb_jenis`
--

INSERT INTO `tb_jenis` (`kode_jenis`, `nama_jenis`, `hasil`) VALUES
('P01', 'Urea', NULL),
('P02', 'TSP', NULL),
('P03', 'ZA', NULL),
('P04', 'KCL', NULL);

-- --------------------------------------------------------

--
-- Struktur dari tabel `tb_periode`
--

CREATE TABLE `tb_periode` (
  `kode_periode` varchar(16) NOT NULL,
  `tanggal` date DEFAULT NULL
) ENGINE=MyISAM DEFAULT CHARSET=latin1;

--
-- Dumping data untuk tabel `tb_periode`
--

INSERT INTO `tb_periode` (`kode_periode`, `tanggal`) VALUES
('P01', '2022-02-20'),
('P02', '2022-03-20'),
('P03', '2022-04-20'),
('P04', '2022-05-20'),
('P05', '2022-06-20'),
('P06', '2022-07-20'),
('P07', '2022-08-20'),
('P08', '2022-09-20'),
('P09', '2022-10-20'),
('P10', '2022-11-20'),
('P11', '2022-12-20'),
('P12', '2023-01-20');

-- --------------------------------------------------------

--
-- Struktur dari tabel `tb_relasi`
--

CREATE TABLE `tb_relasi` (
  `ID` int(11) NOT NULL,
  `kode_periode` varchar(16) DEFAULT NULL,
  `kode_jenis` varchar(16) DEFAULT NULL,
  `nilai` double DEFAULT NULL
) ENGINE=MyISAM DEFAULT CHARSET=latin1;

--
-- Dumping data untuk tabel `tb_relasi`
--

INSERT INTO `tb_relasi` (`ID`, `kode_periode`, `kode_jenis`, `nilai`) VALUES
(242, 'P01', 'P03', 160),
(303, 'P12', 'P04', 150),
(244, 'P02', 'P01', 172),
(245, 'P02', 'P02', 226),
(246, 'P02', 'P03', 221),
(302, 'P11', 'P04', 120),
(248, 'P03', 'P01', 175),
(249, 'P03', 'P02', 172),
(250, 'P03', 'P03', 167),
(241, 'P01', 'P02', 184),
(252, 'P04', 'P01', 190),
(301, 'P10', 'P04', 169),
(240, 'P01', 'P01', 199),
(269, 'P07', 'P02', 168),
(268, 'P07', 'P01', 122),
(253, 'P04', 'P02', 164),
(254, 'P04', 'P03', 180),
(300, 'P09', 'P04', 155),
(256, 'P05', 'P01', 165),
(257, 'P05', 'P02', 189),
(258, 'P05', 'P03', 223),
(299, 'P08', 'P04', 176),
(298, 'P07', 'P04', 180),
(266, 'P06', 'P03', 215),
(265, 'P06', 'P02', 156),
(264, 'P06', 'P01', 202),
(270, 'P07', 'P03', 195),
(297, 'P06', 'P04', 205),
(272, 'P08', 'P01', 242),
(273, 'P08', 'P02', 199),
(274, 'P08', 'P03', 154),
(296, 'P05', 'P04', 232),
(276, 'P09', 'P01', 168),
(277, 'P09', 'P02', 257),
(278, 'P09', 'P03', 176),
(295, 'P04', 'P04', 181),
(280, 'P10', 'P01', 145),
(281, 'P10', 'P02', 221),
(282, 'P10', 'P03', 189),
(294, 'P03', 'P04', 186),
(284, 'P11', 'P01', 141),
(285, 'P11', 'P02', 211),
(286, 'P11', 'P03', 212),
(293, 'P02', 'P04', 252),
(288, 'P12', 'P01', 112),
(289, 'P12', 'P02', 199),
(290, 'P12', 'P03', 185),
(292, 'P01', 'P04', 210);

-- --------------------------------------------------------

--
-- Struktur dari tabel `tb_user`
--

CREATE TABLE `tb_user` (
  `user` varchar(16) DEFAULT NULL,
  `pass` varchar(16) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

--
-- Dumping data untuk tabel `tb_user`
--

INSERT INTO `tb_user` (`user`, `pass`) VALUES
('admin', 'admin');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `tb_jenis`
--
ALTER TABLE `tb_jenis`
  ADD PRIMARY KEY (`kode_jenis`);

--
-- Indexes for table `tb_periode`
--
ALTER TABLE `tb_periode`
  ADD PRIMARY KEY (`kode_periode`);

--
-- Indexes for table `tb_relasi`
--
ALTER TABLE `tb_relasi`
  ADD PRIMARY KEY (`ID`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `tb_relasi`
--
ALTER TABLE `tb_relasi`
  MODIFY `ID` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=308;
/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
