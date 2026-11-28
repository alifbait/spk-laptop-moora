-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Waktu pembuatan: 28 Nov 2026 pada 14.17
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
-- Database: `spk_laptop_moora`
--

-- --------------------------------------------------------

--
-- Struktur dari tabel `detail_perhitungan`
--

CREATE TABLE `detail_perhitungan` (
  `id_detail` int(11) NOT NULL,
  `id_hasil` int(11) NOT NULL,
  `id_kriteria` int(11) NOT NULL,
  `nilai_awal` decimal(18,6) NOT NULL,
  `nilai_normalisasi` decimal(18,10) NOT NULL,
  `nilai_terbobot` decimal(18,10) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Struktur dari tabel `hasil_prediksi`
--

CREATE TABLE `hasil_prediksi` (
  `id_hasil` int(11) NOT NULL,
  `id_prediksi` int(11) NOT NULL,
  `id_laptop` int(11) NOT NULL,
  `nilai_benefit` decimal(18,10) NOT NULL,
  `nilai_cost` decimal(18,10) NOT NULL,
  `nilai_moora` decimal(18,10) NOT NULL,
  `peringkat` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Struktur dari tabel `kriteria`
--

CREATE TABLE `kriteria` (
  `id_kriteria` int(11) NOT NULL,
  `kode_kriteria` varchar(10) NOT NULL,
  `nama_kriteria` varchar(100) NOT NULL,
  `bobot` decimal(5,2) NOT NULL,
  `jenis` enum('Benefit','Cost') NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data untuk tabel `kriteria`
--

INSERT INTO `kriteria` (`id_kriteria`, `kode_kriteria`, `nama_kriteria`, `bobot`, `jenis`) VALUES
(1, 'C01', 'Processor', 0.30, 'Benefit'),
(2, 'C02', 'GPU', 0.25, 'Benefit'),
(3, 'C03', 'RAM', 0.10, 'Benefit'),
(4, 'C04', 'Layar', 0.10, 'Benefit'),
(5, 'C05', 'Harga', 0.25, 'Cost');

-- --------------------------------------------------------

--
-- Struktur dari tabel `laptop`
--

CREATE TABLE `laptop` (
  `id_laptop` int(11) NOT NULL,
  `id_dataset` int(11) DEFAULT NULL,
  `merek` varchar(100) NOT NULL,
  `model` varchar(150) NOT NULL,
  `release_year` year(4) DEFAULT NULL,
  `cpu_tier` tinyint(4) DEFAULT NULL,
  `gpu_tier` tinyint(4) DEFAULT NULL,
  `ram_gb` decimal(8,2) DEFAULT NULL,
  `refresh_hz` int(11) DEFAULT NULL,
  `price` decimal(12,2) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Struktur dari tabel `prediksi`
--

CREATE TABLE `prediksi` (
  `id_prediksi` int(11) NOT NULL,
  `batas_harga` decimal(12,2) NOT NULL,
  `tanggal_prediksi` datetime DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Indexes for dumped tables
--

--
-- Indeks untuk tabel `detail_perhitungan`
--
ALTER TABLE `detail_perhitungan`
  ADD PRIMARY KEY (`id_detail`),
  ADD UNIQUE KEY `uq_hasil_kriteria` (`id_hasil`,`id_kriteria`),
  ADD KEY `fk_detail_kriteria` (`id_kriteria`);

--
-- Indeks untuk tabel `hasil_prediksi`
--
ALTER TABLE `hasil_prediksi`
  ADD PRIMARY KEY (`id_hasil`),
  ADD UNIQUE KEY `uq_prediksi_laptop` (`id_prediksi`,`id_laptop`),
  ADD KEY `fk_hasil_laptop` (`id_laptop`);

--
-- Indeks untuk tabel `kriteria`
--
ALTER TABLE `kriteria`
  ADD PRIMARY KEY (`id_kriteria`),
  ADD UNIQUE KEY `kode_kriteria` (`kode_kriteria`);

--
-- Indeks untuk tabel `laptop`
--
ALTER TABLE `laptop`
  ADD PRIMARY KEY (`id_laptop`),
  ADD UNIQUE KEY `id_dataset` (`id_dataset`);

--
-- Indeks untuk tabel `prediksi`
--
ALTER TABLE `prediksi`
  ADD PRIMARY KEY (`id_prediksi`);

--
-- AUTO_INCREMENT untuk tabel yang dibuang
--

--
-- AUTO_INCREMENT untuk tabel `detail_perhitungan`
--
ALTER TABLE `detail_perhitungan`
  MODIFY `id_detail` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT untuk tabel `hasil_prediksi`
--
ALTER TABLE `hasil_prediksi`
  MODIFY `id_hasil` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT untuk tabel `kriteria`
--
ALTER TABLE `kriteria`
  MODIFY `id_kriteria` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT untuk tabel `laptop`
--
ALTER TABLE `laptop`
  MODIFY `id_laptop` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT untuk tabel `prediksi`
--
ALTER TABLE `prediksi`
  MODIFY `id_prediksi` int(11) NOT NULL AUTO_INCREMENT;

--
-- Ketidakleluasaan untuk tabel pelimpahan (Dumped Tables)
--

--
-- Ketidakleluasaan untuk tabel `detail_perhitungan`
--
ALTER TABLE `detail_perhitungan`
  ADD CONSTRAINT `fk_detail_hasil` FOREIGN KEY (`id_hasil`) REFERENCES `hasil_prediksi` (`id_hasil`) ON DELETE CASCADE,
  ADD CONSTRAINT `fk_detail_kriteria` FOREIGN KEY (`id_kriteria`) REFERENCES `kriteria` (`id_kriteria`);

--
-- Ketidakleluasaan untuk tabel `hasil_prediksi`
--
ALTER TABLE `hasil_prediksi`
  ADD CONSTRAINT `fk_hasil_laptop` FOREIGN KEY (`id_laptop`) REFERENCES `laptop` (`id_laptop`),
  ADD CONSTRAINT `fk_hasil_prediksi` FOREIGN KEY (`id_prediksi`) REFERENCES `prediksi` (`id_prediksi`) ON DELETE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
