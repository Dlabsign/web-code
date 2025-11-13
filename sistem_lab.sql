-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Waktu pembuatan: 13 Nov 2025 pada 04.37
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
-- Database: `sistem_lab`
--

-- --------------------------------------------------------

--
-- Struktur dari tabel `absensi`
--

CREATE TABLE `absensi` (
  `id` int(11) NOT NULL,
  `mahasiswa_id` int(11) NOT NULL,
  `tanggal` int(11) NOT NULL,
  `time` int(11) NOT NULL,
  `sesi_id` int(11) NOT NULL,
  `soal_id` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Struktur dari tabel `detail_soal`
--

CREATE TABLE `detail_soal` (
  `id` int(11) NOT NULL,
  `matakuliah_id` int(11) NOT NULL,
  `sesi_id` int(11) NOT NULL,
  `bobot_soal` int(11) DEFAULT NULL,
  `kode_soal` varchar(50) DEFAULT NULL,
  `teks_soal` text NOT NULL,
  `skor_maks` decimal(5,2) NOT NULL,
  `flag` int(11) DEFAULT NULL,
  `type` int(11) DEFAULT NULL,
  `bahasa` int(11) DEFAULT NULL,
  `data` mediumblob DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data untuk tabel `detail_soal`
--

INSERT INTO `detail_soal` (`id`, `matakuliah_id`, `sesi_id`, `bobot_soal`, `kode_soal`, `teks_soal`, `skor_maks`, `flag`, `type`, `bahasa`, `data`) VALUES
(79, 5, 33, NULL, '5', 'Ini soal testing', 0.00, 1, 2, 1, NULL),
(85, 5, 33, NULL, '777', '777', 0.00, 1, 1, 2, NULL),
(86, 5, 33, NULL, '222', 'Buatkan 3 contoh fungsi agregasi pada mysql;', 0.00, 1, 1, 1, NULL),
(87, 5, 33, NULL, '5', 'Buatkan Fungsi untuk create database', 0.00, 1, 1, 2, NULL),
(88, 5, 33, NULL, '777', 'Buatkan Looping Dalam Soal', 0.00, 1, 1, 2, NULL),
(89, 5, 33, NULL, '777', 'Looping Ketika Memanggil Fungsi Pada C++', 0.00, 1, 1, 2, NULL),
(93, 5, 33, NULL, '222', 'Buatkan fungsi untuk mengambil nilai terkecil dari sebuah kolom;', 0.00, 1, 1, 1, NULL),
(94, 5, 55, NULL, '142', 'Buatkan Fungsi Create Database', 0.00, 1, 1, 1, NULL),
(95, 5, 55, NULL, '142', 'Jelaskan ap itu fungsi', 0.00, 1, 2, 1, NULL);

-- --------------------------------------------------------

--
-- Struktur dari tabel `employee`
--

CREATE TABLE `employee` (
  `empId` int(11) NOT NULL,
  `dept` text NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Struktur dari tabel `jadwal`
--

CREATE TABLE `jadwal` (
  `id` int(11) NOT NULL,
  `matakuliah_id` int(11) NOT NULL,
  `laboratorium_id` int(11) NOT NULL,
  `tanggal_jadwal` date NOT NULL,
  `waktu_mulai` time NOT NULL,
  `waktu_selesai` time NOT NULL,
  `dibuat_oleh_staff_id` int(11) NOT NULL,
  `sesi` int(11) NOT NULL,
  `flag` int(11) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data untuk tabel `jadwal`
--

INSERT INTO `jadwal` (`id`, `matakuliah_id`, `laboratorium_id`, `tanggal_jadwal`, `waktu_mulai`, `waktu_selesai`, `dibuat_oleh_staff_id`, `sesi`, `flag`) VALUES
(33, 5, 7, '2025-10-24', '19:00:00', '21:00:00', 11, 2, 1),
(34, 5, 7, '2025-10-24', '15:00:00', '15:12:00', 11, 5, 0),
(35, 5, 7, '2025-10-24', '16:12:00', '16:37:00', 11, 2, 0),
(55, 5, 7, '2025-10-30', '13:00:00', '14:00:00', 11, 2, 1);

-- --------------------------------------------------------

--
-- Struktur dari tabel `laboratorium`
--

CREATE TABLE `laboratorium` (
  `id` int(11) NOT NULL,
  `nama` varchar(100) NOT NULL,
  `ruang` varchar(255) DEFAULT NULL,
  `flag` int(11) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data untuk tabel `laboratorium`
--

INSERT INTO `laboratorium` (`id`, `nama`, `ruang`, `flag`) VALUES
(7, 'SISTEM INFORMASI CERDAS', 'K.313', 1);

-- --------------------------------------------------------

--
-- Struktur dari tabel `log_login`
--

CREATE TABLE `log_login` (
  `id` int(11) NOT NULL,
  `login` int(11) NOT NULL,
  `user_id` int(11) NOT NULL,
  `time` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Struktur dari tabel `mahasiswa`
--

CREATE TABLE `mahasiswa` (
  `id` int(11) NOT NULL,
  `nim` int(15) NOT NULL,
  `semester` int(11) NOT NULL,
  `sesi_id` int(11) DEFAULT NULL,
  `kode_soal` int(11) NOT NULL,
  `nilai_sikap` int(11) NOT NULL,
  `nilai_kedisiplinan` int(11) NOT NULL,
  `nilai_akhir` float NOT NULL,
  `flag` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data untuk tabel `mahasiswa`
--

INSERT INTO `mahasiswa` (`id`, `nim`, `semester`, `sesi_id`, `kode_soal`, `nilai_sikap`, `nilai_kedisiplinan`, `nilai_akhir`, `flag`) VALUES
(481, 5, 5, NULL, 5, 0, 0, 0, 1);

-- --------------------------------------------------------

--
-- Struktur dari tabel `matakuliah`
--

CREATE TABLE `matakuliah` (
  `id` int(11) NOT NULL,
  `nama` varchar(255) NOT NULL,
  `semester` int(11) NOT NULL,
  `created_at` datetime DEFAULT NULL,
  `flag` int(11) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data untuk tabel `matakuliah`
--

INSERT INTO `matakuliah` (`id`, `nama`, `semester`, `created_at`, `flag`) VALUES
(5, 'SISTEM BASIS DATA', 5, NULL, 1),
(6, 'RPLRR', 6, NULL, 0),
(12, 'JARINGAN KOMPUTER', 2, '2025-09-03 13:35:00', 1),
(13, 'TESTING MATA KULIAH', 3, '2025-09-05 01:58:12', 1),
(14, 'ASDA', 5, '2025-09-30 17:45:08', 0),
(15, '123tT', 2, '2025-10-02 04:51:40', 0),
(16, 'INI MBD', 5, '2025-10-15 01:12:21', 0),
(17, '123aD', 123, '2025-10-15 01:14:26', 0),
(18, '123aDS', 123, '2025-10-15 01:14:34', 0);

-- --------------------------------------------------------

--
-- Struktur dari tabel `pengerjaan`
--

CREATE TABLE `pengerjaan` (
  `id` int(11) NOT NULL,
  `soal_id` int(11) NOT NULL,
  `kode_soal` varchar(50) NOT NULL,
  `mahasiswa_id` int(11) NOT NULL,
  `waktu_pengumpulan` timestamp NOT NULL DEFAULT current_timestamp(),
  `jawaban_teks` text DEFAULT NULL,
  `skor` decimal(5,2) DEFAULT NULL,
  `umpan_balik` text DEFAULT NULL,
  `staff_check` int(11) DEFAULT NULL,
  `flag` int(11) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data untuk tabel `pengerjaan`
--

INSERT INTO `pengerjaan` (`id`, `soal_id`, `kode_soal`, `mahasiswa_id`, `waktu_pengumpulan`, `jawaban_teks`, `skor`, `umpan_balik`, `staff_check`, `flag`) VALUES
(42, 79, '5', 447, '2025-10-17 18:01:09', '0000012312312', 100.00, '**Umpan Balik:**\n\nJawaban tersebut **tidak dapat dinilai benar atau salah**.\n\n**Penjelasan:** Soal yang diberikan (\"Ini soal testing\") tidak berisi pertanyaan yang spesifik, sehingga tidak ada acuan untuk mengevaluasi kebenaran jawaban siswa.', NULL, 0),
(44, 79, '5', 449, '2025-10-22 16:34:37', '123123asdasdasd', 25.00, 'Tentu, ini umpan baliknya:\n\n**Jawaban tidak dapat dinilai benar atau salah.**\n\n**Penjelasan:** Soal yang diberikan (\"Ini soal testing\") adalah sebuah pernyataan, bukan pertanyaan yang memiliki jawaban spesifik. Oleh karena itu, jawaban siswa tidak bisa dievaluasi.', NULL, 0),
(47, 89, '777', 448, '2025-10-27 07:31:08', '#include <iostream>\r\nusing namespace std;\r\n\r\nint main() {    \r\n    int number1=2;\r\n    int number2=2;\r\n    int number3=2;\r\n    int hasil = number1+number2+number3;\r\n    cout << \"Hasil Jawaban: \" << hasil;    \r\n    return 0;\r\n}', NULL, NULL, NULL, NULL),
(48, 85, '777', 448, '2025-10-27 07:31:08', '#include <iostream>\r\nusing namespace std;\r\n\r\nint main() {    \r\n    int number1=2;\r\n    int number2=2;\r\n    int number3=2;\r\n    int hasil = number1+number2+number3;\r\n    cout << \"Hasil Jawaban: \" << hasil;    \r\n    return 0;\r\n}', NULL, NULL, NULL, NULL),
(49, 88, '777', 448, '2025-10-27 07:31:08', '123fdsfjsiofjo', 71.00, 'Tentu, ini umpan baliknya:\n\n**Salah.**\n\nJawaban tersebut adalah serangkaian karakter acak, bukan sebuah struktur kode untuk *looping* (perulangan). *Looping* adalah perintah dalam pemrograman untuk mengulang suatu tugas, contohnya menggunakan sintaks seperti `for` atau `while`.', NULL, NULL),
(50, 79, '5', 453, '2025-10-27 07:35:45', '123123', 71.00, 'Jawaban salah. Soal \"Ini soal testing\" bukanlah pertanyaan yang memerlukan jawaban numerik spesifik. Soal tersebut hanya sebuah pernyataan atau judul.', NULL, NULL),
(51, 87, '5', 453, '2025-10-27 07:35:45', 'ASASadasasudiausiodasuoduiooqwe', 40.00, 'Jawaban tersebut salah.\n\nJawaban siswa tidak sesuai dengan permintaan soal. Soal meminta fungsi (dalam bentuk kode atau pseudo-code) untuk membuat database, namun jawaban yang diberikan adalah deretan karakter acak yang tidak membentuk fungsi maupun penjelasan terkait pembuatan database.', NULL, NULL),
(52, 86, '222', 477, '2025-10-29 07:05:17', '-- SELECT COUNT(*) AS total_mahasiswa FROM mahasiswa;\r\n\r\n-- SELECT SUM(gaji) AS total_gaji FROM karyawan;\r\n-- SELECT AVG(nilai) AS rata_nilai FROM nilai_ujian;', 50.00, 'Jawaban sudah benar. Anda telah memberikan tiga contoh fungsi agregasi yang umum digunakan di MySQL (COUNT, SUM, AVG) dengan sintaks yang tepat.', NULL, NULL),
(53, 93, '222', 477, '2025-10-29 07:05:18', '-- SELECT MIN(harga) AS harga_terendah FROM produk;', NULL, NULL, NULL, NULL),
(54, 94, '142', 479, '2025-10-30 07:07:30', 'Create Database demo;', 70.00, 'Jawaban kurang tepat.\n\nSoal meminta sebuah fungsi, sedangkan yang Anda berikan adalah contoh perintah langsung atau query untuk membuat satu database spesifik bernama \'demo\'.\n\nJawaban yang lebih tepat seharusnya menunjukkan sintaks umum atau format dasarnya, seperti: CREATE DATABASE nama_database;', NULL, 1),
(55, 95, '142', 479, '2025-10-30 07:07:31', 'FUngsi adalah testing', NULL, NULL, NULL, NULL),
(56, 94, '142', 480, '2025-10-30 07:10:43', 'Create Database demo;', NULL, NULL, NULL, 1),
(57, 95, '142', 480, '2025-10-30 07:10:43', 'FUngsi adalah testing', NULL, NULL, NULL, NULL),
(58, 79, '5', 481, '2025-11-13 03:09:16', 'aniell', NULL, NULL, NULL, NULL);

-- --------------------------------------------------------

--
-- Struktur dari tabel `pengguna`
--

CREATE TABLE `pengguna` (
  `id` int(11) NOT NULL,
  `password` varchar(255) NOT NULL,
  `type` int(11) NOT NULL,
  `username` varchar(255) NOT NULL,
  `semester` int(11) DEFAULT NULL,
  `lab_id` varchar(50) DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `update_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `flag` int(11) DEFAULT NULL,
  `nim` int(11) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data untuk tabel `pengguna`
--

INSERT INTO `pengguna` (`id`, `password`, `type`, `username`, `semester`, `lab_id`, `created_at`, `update_at`, `flag`, `nim`) VALUES
(11, '123', 1, 'superadmin', 2, '2', '2025-08-22 13:35:24', '2025-08-22 13:35:24', 1, 123),
(22, '123', 3, 'daniel', 1, NULL, '2025-09-19 07:26:08', '2025-09-19 07:26:08', 0, 1),
(23, '123', 3, 'DanielKurnia', 2, NULL, '2025-10-16 13:36:03', '2025-10-16 13:36:03', 0, 2),
(24, 'Ini Testing', 2, 'Ini Testing', 0, NULL, '2025-10-17 17:38:08', '2025-10-17 17:38:08', 0, 0),
(25, '123', 3, 'daniel', 1, NULL, '2025-10-21 20:13:52', '2025-10-21 20:13:52', 1, 1);

--
-- Indexes for dumped tables
--

--
-- Indeks untuk tabel `absensi`
--
ALTER TABLE `absensi`
  ADD PRIMARY KEY (`id`);

--
-- Indeks untuk tabel `detail_soal`
--
ALTER TABLE `detail_soal`
  ADD PRIMARY KEY (`id`);

--
-- Indeks untuk tabel `employee`
--
ALTER TABLE `employee`
  ADD PRIMARY KEY (`empId`);

--
-- Indeks untuk tabel `jadwal`
--
ALTER TABLE `jadwal`
  ADD PRIMARY KEY (`id`);

--
-- Indeks untuk tabel `laboratorium`
--
ALTER TABLE `laboratorium`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `nama` (`nama`);

--
-- Indeks untuk tabel `log_login`
--
ALTER TABLE `log_login`
  ADD PRIMARY KEY (`id`);

--
-- Indeks untuk tabel `mahasiswa`
--
ALTER TABLE `mahasiswa`
  ADD PRIMARY KEY (`id`);

--
-- Indeks untuk tabel `matakuliah`
--
ALTER TABLE `matakuliah`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `nama` (`nama`);

--
-- Indeks untuk tabel `pengerjaan`
--
ALTER TABLE `pengerjaan`
  ADD PRIMARY KEY (`id`);

--
-- Indeks untuk tabel `pengguna`
--
ALTER TABLE `pengguna`
  ADD PRIMARY KEY (`id`);

--
-- AUTO_INCREMENT untuk tabel yang dibuang
--

--
-- AUTO_INCREMENT untuk tabel `detail_soal`
--
ALTER TABLE `detail_soal`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=96;

--
-- AUTO_INCREMENT untuk tabel `jadwal`
--
ALTER TABLE `jadwal`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=56;

--
-- AUTO_INCREMENT untuk tabel `laboratorium`
--
ALTER TABLE `laboratorium`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=24;

--
-- AUTO_INCREMENT untuk tabel `log_login`
--
ALTER TABLE `log_login`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT untuk tabel `mahasiswa`
--
ALTER TABLE `mahasiswa`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=482;

--
-- AUTO_INCREMENT untuk tabel `matakuliah`
--
ALTER TABLE `matakuliah`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=23;

--
-- AUTO_INCREMENT untuk tabel `pengerjaan`
--
ALTER TABLE `pengerjaan`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=59;

--
-- AUTO_INCREMENT untuk tabel `pengguna`
--
ALTER TABLE `pengguna`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=26;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
