-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Nov 29, 2025 at 04:49 AM
-- Server version: 10.4.32-MariaDB
-- PHP Version: 8.2.12

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `simbs`
--

-- --------------------------------------------------------

--
-- Table structure for table `buku`
--

CREATE TABLE `buku` (
  `id_buku` int(11) NOT NULL,
  `judul` varchar(255) NOT NULL,
  `penulis` varchar(100) NOT NULL,
  `penerbit` varchar(255) NOT NULL,
  `harga` int(11) NOT NULL,
  `id_kategori` int(11) NOT NULL,
  `tanggal_input` timestamp NOT NULL DEFAULT current_timestamp(),
  `cover` varchar(255) NOT NULL,
  `keterangan` text NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `buku`
--

INSERT INTO `buku` (`id_buku`, `judul`, `penulis`, `penerbit`, `harga`, `id_kategori`, `tanggal_input`, `cover`, `keterangan`) VALUES
(6, 'Bumi Manusia', 'Pramoedya Ananta Toer', 'Hasta Mitra', 80000, 1, '2025-11-29 02:35:46', 'cover_692a6bd99d285.jpg', 'Menceritakan kehidupan Minke, seorang pribumi Jawa terpelajar, yang harus berhadapan dengan diskriminasi rasial dan sistem kolonial Belanda yang kejam di akhir abad ke-19.'),
(8, 'Ayat-Ayat Cinta', 'Habiburrahman El Shirazy', 'Republika Penerbit', 89000, 1, '2025-11-29 03:20:30', 'cover_692a6c9942cf0.jpg', 'Novel religi romantis yang berlatar di Kairo. Mengisahkan Fahri, seorang mahasiswa Indonesia yang saleh dan cerdas, yang harus menghadapi berbagai ujian, fitnah, dan dilema cinta di tengah kehidupan sosial dan akademisnya.'),
(9, 'Tenggelamnya Kapal Van der Wijck', 'Hamka', 'Bulan Bintang', 78000, 1, '2025-11-29 03:21:36', 'cover_692a6c85a0d57.jpg', 'Novel klasik Indonesia yang mengisahkan cinta sepasang kekasih, Zainuddin dan Hayati, yang terhalang oleh adat dan perbedaan status sosial, berakhir dengan tragedi tenggelamnya kapal.'),
(10, 'Naruto Vol. 1', 'Masashi Kishimoto', 'Elex Media Komputindo', 32000, 2, '2025-11-29 03:22:20', 'cover_692a6c7201c6d.jpg', 'Volume awal dari serial manga (komik Jepang). Memperkenalkan karakter utama Naruto Uzumaki, seorang ninja yatim piatu yang nakal dan berambisi menjadi Hokage (pemimpin desa), sambil menghadapi penolakan karena fakta ia menyembunyikan iblis rubah di tubuhnya.'),
(11, 'Adit & Sopo Jarwo', 'MD Animation', 'Kepustakaan Populer Gramedia', 60000, 2, '2025-11-29 03:23:02', 'cover_692a6c627547b.jpg', 'Komik berdasarkan serial animasi populer Indonesia. Menceritakan kehidupan sehari-hari Adit, Caca, dan teman-teman mereka yang selalu diwarnai oleh tingkah kocak dan usaha Sopo dan Jarwo untuk mendapatkan uang.'),
(12, 'Malin Kundang', 'Anonim (Kisah Rakyat)', 'Penerbit Bintang', 40000, 2, '2025-11-29 03:23:52', 'cover_692a6c51c7146.jpg', 'Cerita rakyat dari Sumatera Barat tentang seorang anak miskin yang merantau hingga kaya, namun durhaka dan menolak mengakui ibu kandungnya sendiri, sehingga dikutuk menjadi batu.'),
(13, 'Si Kancil dan Buaya', 'Anonim (Kisah Rakyat)', 'Penerbit Pelangi', 38000, 3, '2025-11-29 03:24:32', 'cover_692a6c3f97a96.jpg', 'Kisah fabel atau dongeng rakyat yang populer. Menceritakan kecerdikan Kancil yang berhasil mengakali Buaya-buaya di sungai untuk membantunya menyeberang (dengan cara menghitungnya) tanpa dimangsa.'),
(14, 'Cinderella', 'Charles Perrault', 'Tiga Serangkai', 50000, 3, '2025-11-29 03:25:06', 'cover_692a6c2a51f14.jpg', 'Kisah putri cantik yang melarikan diri dari Ratu Jahat dan tinggal bersama tujuh kurcaci di hutan, sebelum akhirnya bertemu pangeran dan mendapatkan akhir yang bahagia.'),
(15, 'Rich Dad Poor Dad', 'Robert Kiyosaki', 'Gramedia Pustaka Utama', 105000, 5, '2025-11-29 03:25:51', 'cover_692a6c1042b54.jpg', 'Panduan finansial yang membandingkan dua sudut pandang tentang uang, investasi, dan pekerjaan: \"Ayah Kaya\" (ayah dari teman, pengusaha) dan \"Ayah Miskin\" (ayah kandung, pegawai berpendidikan tinggi). Buku ini mendorong pentingnya kecerdasan finansial.'),
(16, 'Seni Merawat Kebun Sayur', 'Tim Penulis', 'Agromedia Pustaka', 70000, 5, '2025-11-29 03:26:28', 'cover_692a6bf8b9d7a.jpg', 'Buku panduan praktis yang memberikan instruksi langkah demi langkah mengenai cara memulai, merawat, dan memanen sayuran di kebun sendiri. Meliputi teknik menanam, pengendalian hama, hingga pemilihan bibit.'),
(17, 'Chairul Tanjung Si Anak Singkong', 'Tjahja Gunawan Diredja', 'Kompas', 120000, 6, '2025-11-29 03:27:09', 'cover_692a69347332c.jpg', 'iografi tentang Chairul Tanjung yang lahir dari keluarga sederhana, berjuang mulai dari bisnis fotokopi saat kuliah, hingga berhasil membangun kerajaan bisnisnya (CT Corp) dan menjadi salah satu orang terkaya di Indonesia.'),
(19, 'B.J. Habibie: Kisah Perjuangan dan Pengabdian', 'A. Makmur Makka', 'Pustaka Cidesindo', 98000, 6, '2025-11-29 03:28:42', 'cover_692a6be7a2589.jpg', 'Biografi mendalam mengenai perjalanan hidup B.J. Habibie, mulai dari masa kecil, perjalanan pendidikan di Jerman, karir cemerlang di dunia dirgantara, pengabdian sebagai menteri, hingga jabatannya sebagai Presiden Republik Indonesia.'),
(20, 'Kamus Indonesia-Inggris', 'Penulis Indonesia', 'Gramedia', 300000, 4, '2025-11-29 03:48:21', 'cover_692a6d057c297.jpg', 'Kamus dwi-bahasa yang berfungsi sebagai panduan translasi, pemahaman arti, dan contoh penggunaan kata-kata dari Bahasa Indonesia ke Bahasa Inggris. Ini sangat berguna bagi pelajar atau penerjemah yang ingin menyusun kalimat dalam Bahasa Inggris.');

-- --------------------------------------------------------

--
-- Table structure for table `kategori`
--

CREATE TABLE `kategori` (
  `id_kategori` int(11) NOT NULL,
  `nama_kategori` varchar(100) NOT NULL,
  `tanggal_input` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `kategori`
--

INSERT INTO `kategori` (`id_kategori`, `nama_kategori`, `tanggal_input`) VALUES
(1, 'Novel', '2025-11-29 01:03:43'),
(2, 'Komik', '2025-11-29 01:03:56'),
(3, 'Dongeng', '2025-11-29 01:04:15'),
(4, 'Kamus', '2025-11-29 01:04:19'),
(5, 'Panduan', '2025-11-29 01:04:30'),
(6, 'Biografi', '2025-11-29 01:04:43');

-- --------------------------------------------------------

--
-- Table structure for table `user`
--

CREATE TABLE `user` (
  `id_user` int(11) NOT NULL,
  `username` varchar(50) NOT NULL,
  `email` varchar(100) NOT NULL,
  `password` varchar(255) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `user`
--

INSERT INTO `user` (`id_user`, `username`, `email`, `password`) VALUES
(1, 'syifa', 'syifaawalia1408@gmail.com', '$2y$10$yHr7vGGTArfwVozkCN5fduCP0HTCzytGm0W7K2LNxZL9rKq6yCze.');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `buku`
--
ALTER TABLE `buku`
  ADD PRIMARY KEY (`id_buku`);

--
-- Indexes for table `kategori`
--
ALTER TABLE `kategori`
  ADD PRIMARY KEY (`id_kategori`);

--
-- Indexes for table `user`
--
ALTER TABLE `user`
  ADD PRIMARY KEY (`id_user`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `buku`
--
ALTER TABLE `buku`
  MODIFY `id_buku` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=21;

--
-- AUTO_INCREMENT for table `kategori`
--
ALTER TABLE `kategori`
  MODIFY `id_kategori` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- AUTO_INCREMENT for table `user`
--
ALTER TABLE `user`
  MODIFY `id_user` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
