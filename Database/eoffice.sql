-- phpMyAdmin SQL Dump
-- version 5.0.2
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Waktu pembuatan: 22 Okt 2020 pada 08.35
-- Versi server: 10.4.6-MariaDB
-- Versi PHP: 7.3.9

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `eoffice`
--

-- --------------------------------------------------------

--
-- Struktur dari tabel `disposisi`
--

CREATE TABLE `disposisi` (
  `id_disposisi` int(11) NOT NULL,
  `no_surat` varchar(100) NOT NULL,
  `diteruskan` varchar(100) NOT NULL,
  `dari` varchar(100) NOT NULL,
  `dgn_hormat` varchar(100) NOT NULL,
  `tgl_surat` date NOT NULL,
  `tgl_diterima` date NOT NULL,
  `sifat` varchar(100) NOT NULL,
  `perihal` text NOT NULL,
  `catatan` text NOT NULL,
  `id_pegawai` int(11) NOT NULL,
  `id_smasuk` int(11) NOT NULL,
  `v_read` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

-- --------------------------------------------------------

--
-- Struktur dari tabel `keluar`
--

CREATE TABLE `keluar` (
  `id_skeluar` int(11) NOT NULL,
  `no_surat` varchar(50) NOT NULL,
  `kode_surat` varchar(50) NOT NULL,
  `tgl_keluar` date NOT NULL,
  `ditujukan` varchar(100) NOT NULL,
  `perihal` varchar(100) NOT NULL,
  `keterangan` varchar(200) NOT NULL,
  `kategori` varchar(100) NOT NULL,
  `foto` varchar(100) NOT NULL,
  `status` varchar(10) NOT NULL,
  `id_pegawai` int(11) NOT NULL,
  `lampiran` varchar(100) NOT NULL,
  `sifat` varchar(100) NOT NULL,
  `ttd` varchar(100) NOT NULL,
  `jabatan` varchar(100) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

-- --------------------------------------------------------

--
-- Struktur dari tabel `masuk`
--

CREATE TABLE `masuk` (
  `id_smasuk` int(11) NOT NULL,
  `no_surat` varchar(30) NOT NULL,
  `kode_surat` varchar(30) NOT NULL,
  `kategori` varchar(29) NOT NULL,
  `pengirim` varchar(50) NOT NULL,
  `perihal` text NOT NULL,
  `tgl_masuk` date NOT NULL,
  `tgl_surat` date NOT NULL,
  `ditujukan` varchar(50) NOT NULL,
  `keterangan` text NOT NULL,
  `foto` varchar(100) NOT NULL,
  `id_pegawai` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

-- --------------------------------------------------------

--
-- Struktur dari tabel `pegawai`
--

CREATE TABLE `pegawai` (
  `id_pegawai` int(11) NOT NULL,
  `nip` varchar(30) NOT NULL,
  `nama` varchar(100) NOT NULL,
  `pangkat` varchar(30) NOT NULL,
  `jabatan` varchar(128) NOT NULL,
  `akses` varchar(20) NOT NULL,
  `username` varchar(50) NOT NULL,
  `password` varchar(50) NOT NULL,
  `soft_delete` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

--
-- Dumping data untuk tabel `pegawai`
--

INSERT INTO `pegawai` (`id_pegawai`, `nip`, `nama`, `pangkat`, `jabatan`, `akses`, `username`, `password`, `soft_delete`) VALUES
(19, '1', 'EVRIDA WOREMBAI, SH', 'Plt. Ketua', 'Plt. Ketua', 'Pimpinan', 'evrida', 'evrida', 1),
(20, '2', 'YUSUF RUAMBA', 'Anggota', 'Div. Sosialisasi Pendidikan Pemilih, Partisipasi Masyarakat, dan SDM', 'Pimpinan', 'yusuf', 'yusuf', 0),
(21, '3', 'JOHN F WAIMURI', 'Anggota', 'Div. Teknis dan Penyelenggaraan', 'Pimpinan', 'john', 'john', 0),
(22, '5', 'ADMIN', 'ADMINISTRATOR', 'ADMINISTRATOR', 'Kasubag', 'admin', 'RADENadhi89+++', 0),
(23, '196908301997121001', 'FREDDY THE, SH', 'Sekretaris', 'Sekretaris', 'Sekretaris', '196908301997121001', '196908301997121001', 1),
(24, '198308302010121004', 'JHON L MARPAUNG, SH ', 'Penata / (III/c)', 'Kepala Sub Bagian Hukum', 'Kasubag', '198308302010121004', '198308302010121004', 0),
(25, '198206242009121002', 'JOHNIAS E YARONA, SH', 'Penata / (III/c)', 'Kepala Sub Bagian Teknis dan Hupmas', 'Kasubag', '198206242009121002', '198206242009121002', 0),
(26, '197306281997121001', 'YAKOB SEMBOARI, SE. MA', 'Penata Tingkat I / (III/d)', 'Kepala Sub Bagian Program & Data', 'Kasubag', '197306281997121001', '197306281997121001', 1),
(27, '197506052000122007', 'ENDAH R ABIDONDIFU, S.Sos', 'Penata Tingkat I / (III/d)', 'Kepala Sub Bagian Keuangan, Umum, dan Logistik', 'Kasubag', '197506052000122007', '197506052000122007', 0),
(28, '198601252019031009', 'H A R U N, SH', 'Penata Muda / (III/a)', 'Staf Sub Bagian Hukum', 'Staff', '198601252019031009', '198601252019031009', 1),
(29, '198809172019031004', 'NEHEMIA WONAR, S.IP', 'Penata Muda / (III/a)', 'Staf Sub Bagian Teknis dan Hupmas', 'Staff', '198809172019031004', '198809172019031004', 0),
(30, '199607142019031005', 'ARIEF RIZKI PRATAMA, A.Md', 'Pengatur / (II/c)', 'Staf Sub Bagian Teknis dan Hupmas', 'Staff', '199607142019031005', '199607142019031005', 0),
(31, '198905142019031006', 'RADEN ADHIYAKSA INDIHARTO, ST', 'Penata Muda / (III/a)', 'Staf Sub Bagian Program dan Data', 'Staff', '198905142019031006', '198905142019031006', 1),
(35, '199405152019032008', 'VANNI SUHASTI, A.Md', 'Pengatur / (II/c)', 'Staf Sub Bagian Program dan Data ', 'Staff', '199405152019032008', '199405152019032008', 0),
(36, '198211252007011001', 'DOMINGGUS WAYOI', 'Pengatur Muda Tk. I / (II/b)', 'Staf Sub Bagian Keuangan, Umum, dan Logistik', 'Staff', '198211252007011001', '198211252007011001', 0),
(37, '198701122019032011', 'AVIA BERNIKE AYER, SE', 'Penata Muda / (III/a)', 'Staf Sub Bagian Keuangan, Umum, dan Logistik', 'Staff', '198701122019032011', '198701122019032011', 0),
(38, '199506162019032010', 'RIA AYU VALERIA, A.Md', 'Pengatur / (II/c)', 'Staf Sub Bagian Keuangan, Umum, dan Logistik', 'Staff', '199506162019032010', '199506162019032010', 0),
(39, '4', 'FRANK W PEDAY, SH', 'Anggota', 'Div. Perencanaan, Data, dan Informasi', 'Pimpinan', 'frank', 'frank', 0);

--
-- Indexes for dumped tables
--

--
-- Indeks untuk tabel `disposisi`
--
ALTER TABLE `disposisi`
  ADD PRIMARY KEY (`id_disposisi`),
  ADD KEY `id_pegawai` (`id_pegawai`),
  ADD KEY `id_smasuk` (`id_smasuk`);

--
-- Indeks untuk tabel `keluar`
--
ALTER TABLE `keluar`
  ADD PRIMARY KEY (`id_skeluar`),
  ADD KEY `id_pegawai` (`id_pegawai`),
  ADD KEY `id_pegawai_2` (`id_pegawai`);

--
-- Indeks untuk tabel `masuk`
--
ALTER TABLE `masuk`
  ADD PRIMARY KEY (`id_smasuk`),
  ADD KEY `id_pegawai` (`id_pegawai`),
  ADD KEY `id_pegawai_2` (`id_pegawai`);

--
-- Indeks untuk tabel `pegawai`
--
ALTER TABLE `pegawai`
  ADD PRIMARY KEY (`id_pegawai`);

--
-- AUTO_INCREMENT untuk tabel yang dibuang
--

--
-- AUTO_INCREMENT untuk tabel `disposisi`
--
ALTER TABLE `disposisi`
  MODIFY `id_disposisi` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=12;

--
-- AUTO_INCREMENT untuk tabel `keluar`
--
ALTER TABLE `keluar`
  MODIFY `id_skeluar` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=692;

--
-- AUTO_INCREMENT untuk tabel `masuk`
--
ALTER TABLE `masuk`
  MODIFY `id_smasuk` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=28;

--
-- AUTO_INCREMENT untuk tabel `pegawai`
--
ALTER TABLE `pegawai`
  MODIFY `id_pegawai` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=40;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
