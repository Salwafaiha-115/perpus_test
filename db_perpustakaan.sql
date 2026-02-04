-- phpMyAdmin SQL Dump
-- version 5.1.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Waktu pembuatan: 04 Feb 2026 pada 03.09
-- Versi server: 10.4.22-MariaDB
-- Versi PHP: 7.4.27

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `db_perpustakaan`
--

-- --------------------------------------------------------

--
-- Struktur dari tabel `buku`
--

CREATE TABLE `buku` (
  `id` int(11) NOT NULL,
  `judul` varchar(255) NOT NULL,
  `penulis` varchar(100) NOT NULL,
  `penerbit` varchar(100) NOT NULL,
  `ISBN` varchar(20) NOT NULL,
  `stok` int(11) NOT NULL,
  `kategori` varchar(50) NOT NULL,
  `status` enum('tersedia','dipinjam') NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Dumping data untuk tabel `buku`
--

INSERT INTO `buku` (`id`, `judul`, `penulis`, `penerbit`, `ISBN`, `stok`, `kategori`, `status`) VALUES
(1, '10 Pemusik Paling Berpengaruh di Dunia', 'Syaelendra', 'Intimedia', '978-979-056-011-6', 0, 'Kesenian dan olahraga', 'dipinjam'),
(2, '10 Program Menuju Kesejahteraan', 'Nur Siwi Ismawati, S.S', 'Cempaka Putih', '979-662-245-7', 1, 'IPS', 'tersedia'),
(3, '100 Hadits Qudsi', 'M. Fahmi Hadi', 'Megah Jaya', '978-602-8382-15-1', 1, 'Ilmu agama', 'tersedia'),
(4, '100 Tokoh Islam Terhebat dalam Sejarah', 'Muhammad Iqbal', 'Intimedia', '979--3358-40-8', 1, 'Geografi, biografi dan sejarah', 'tersedia'),
(5, '100 Tokoh Paling Berpengaruh di Dunia', 'Michael H. Hart', 'Mizan Publika', '978-602-9498-86-8', 1, 'Geografi, biografi dan sejarah', 'tersedia'),
(6, '100 Tokon Islam Paling Berpengaruh di Indonesia', 'Drs. Shalahuddin Hamid, MA & Drs. Iskandar Ahza, MA', 'Intimedia', '979-3432-67-5', 1, 'Geografi, biografi dan sejarah', 'tersedia'),
(7, '125 Ilmuwan Muslim Pengukir Sejarah', 'Saiful Hadi', 'Insan Cemerlang', '979-3374-07-1', 1, 'Geografi, biografi dan sejarah', 'tersedia'),
(8, '20 Sifat Allah', 'Nur Khoiro Umatin', 'Cempaka Putih', '978-979-662-310-5', 1, 'Ilmu agama', 'tersedia'),
(9, '202 Pantun Gaul untuk ABG Indonesia', 'Yant Mujiyanto', 'Mediatama', '979-739-161-2', 1, 'Kesusasteraan', 'tersedia'),
(10, '33 Kiat Menuju Kekhusyuan Sholat', 'Drs. H. Shalahuddin', 'Inti Media', '', 1, 'Ilmu agama', 'tersedia'),
(11, '43 Nasehat Untuk Pemuda Muslim', 'Syekh Musthofa Ghulayaini', 'Pustaka Insan Madani', '978-979-1409-33-9', 1, 'Ilmu agama', 'tersedia'),
(12, '50 Chinese Wisdoms', 'Leman', 'Gramedia Indonesia', '978-979-22-2499-3', 1, 'Psikologi dan filsafat', 'tersedia'),
(13, 'A Guide To Write Narative Text', 'Marta Yuliani', 'Pakar Raya', '979-534-481-0', 1, 'Bahasa', 'tersedia'),
(14, 'A Guide to Write \'Narative Text\'', 'Marta Yuliani', 'Pakar Raya', '979-534-481-0', 1, 'Bahasa', 'tersedia'),
(15, 'A Guide To Write Procedure Text', 'Andri Setyawan', 'Pakar Raya', '979-534-482-7', 1, 'Bahasa', 'tersedia'),
(16, 'A Guide to Write \'Procedure Text\'', 'Andri Setyawan', 'Pakar Raya', '979-534-482-7', 1, 'Bahasa', 'tersedia'),
(17, 'A Muslim Guide to Food Ingredients', 'Ahmad H. Sakr, Ph.D', 'Foundation for Islamic Knowledge', '0-911119-58-5', 1, 'Ilmu agama', 'tersedia'),
(18, 'A Series Of Grammar (Conjunctions))', 'Sugeng Aryanto', 'Pakar Raya', '979-534-477-3', 1, 'Bahasa', 'tersedia'),
(19, 'A Series Of Grammar (Modals)', 'Yuniarti D. Arini', 'Pakar Raya', '979-534-479-7', 1, 'Bahasa', 'tersedia'),
(20, 'A Series Of Grammar (Passive and Active)', 'Marta Yuliani', 'Pakar Raya', '979-534-506-0', 1, 'Bahasa', 'tersedia'),
(21, 'A Series Of Grammar (Punctuations)', 'Yuniarti D. Arini', 'Pakar Raya', '979-534-478-0', 1, 'Bahasa', 'tersedia'),
(22, 'Abu Nawas Melihat Surga', 'Yusuf Abdussalam', 'Media Insani', '', 1, 'Kesusasteraan', 'tersedia'),
(23, 'Adab Bergaul', 'Ahmad Jaeni', 'Pustaka Insan Madani', '978-979-026-035-1', 1, 'Ilmu agama', 'tersedia'),
(24, 'Admiration', 'Linda Daniati Melinda dan Teti Sumarni', 'Regina Eka Utama', '978-602-8852-52-4', 1, 'Bahasa', 'tersedia'),
(25, 'Agama Darwinisme', 'Harun Yahya', 'Tiga Serangkai', '979-668-945-6', 1, 'Ilmu agama', 'tersedia'),
(26, 'Agribisnis Yang Membumi (sukses Bob sadino)', 'Sjamsoe\'oed Sadjad', 'Gramedia Indonesia', '979-695-322-x', 1, 'Ilmu terapan', 'tersedia'),
(27, 'Aib Politik Muhammadiyah', 'Fajlurrahman Jurdi', 'Juxtapose', '978-979-16818-3-4', 1, 'IPS', 'tersedia'),
(28, 'Air Beri\'tikaf', 'Manshur Hasbu An-Nabi', 'Tiga Serangkai', '979-668-596-5', 1, 'Ilmu agama', 'tersedia'),
(29, 'Ajaran Tauhid Ahlussunnah \'Terjemahan Kitab Kifayatul Awam\'', 'Syaikh Muhammad Al Fudholi', 'Gunung Djati', '978-979-197-995-5', 1, 'Ilmu agama', 'tersedia'),
(30, 'Akhlak Mulia Berteman', 'Prof. Dr. Achmad Mubarok, M.A', 'Wahana Aksara Prima', '978-602-6147-02-6', 1, 'Ilmu agama', 'tersedia'),
(31, 'Akhlak Mulia Menciptakan Kedamaian', 'Prof. Dr. Achmad Mubarok, M.A', 'Wahana Aksara Prima', '978-602-8147-06-4', 1, 'Ilmu agama', 'tersedia'),
(32, 'Akhlak Terpuji Kepada Manusia', 'Ihwan Rizky', 'Regina Eka Utama', '978-602-96799-45-5', 1, 'Ilmu agama', 'tersedia'),
(33, 'Aktualisasi Iman Kepada Hari Akhir', 'Faozan Sodik', 'Regina Eka Utama', '978-602-8852-33-3', 1, 'Ilmu agama', 'tersedia'),
(34, 'Aktualisme Iman Kepada Malaikat dan Makhluk Gaib', 'Wildan Khawarismi', 'Regina Eka Utama', '978-602-8852-32-6', 1, 'Ilmu agama', 'tersedia'),
(35, 'Aku dan Tubuhku', 'Sally Hewitt, dkk', 'Pakar Raya', '979-534-241-x', 1, 'Ilmu pengetahuan umum', 'tersedia'),
(36, 'Aku Ini Binatang Jalang (kumpulan sajak)', 'Chairil Anwar', 'Gramedia Indonesia', '979-405-052-X', 1, 'Kesusasteraan', 'tersedia'),
(37, 'Aku Pandai Menulis Cerpen', 'A. Kristiawan Muryanto', 'Citra Aji Parama', '979-1464-57-4', 1, 'Kesusasteraan', 'tersedia'),
(38, 'Aku Pintar Matematika 1', 'Anna Yuni Astuti, S.Pd', 'Intan Pariwara', '979-28-0069-2', 1, 'Ilmu murni', 'tersedia'),
(39, 'Aku Pintar Matematika 2', 'Anna Yuni Astuti, S.Pd', 'Intan Pariwara', '979-28-0119-4', 1, 'Ilmu murni', 'tersedia'),
(40, 'Al Qur\'an dan Embriologo', 'Muhammad Izzuddin Taufiq', 'Tiga Serangkai', '979-33-0140-6', 1, 'Ilmu agama', 'tersedia'),
(41, 'Alam Semesta \'seri sains untuk pemula\'', 'Iwan Kurniawan', 'Gunung Djati', '979-979-2456-13-9', 1, 'Ilmu pengetahuan umum', 'tersedia'),
(42, 'Alat Komunikasi dalam Genggaman', 'Eko Sujatmiko, S.Si', 'Pakar Raya', '979-534-417-9', 1, 'Ilmu terapan dan teknologi', 'tersedia'),
(43, 'Al-Fatih VS vlad Dracula#1 kegelapan', 'Handri Satria, Sayf Muhammad Isa', 'Salsabila Pustaka Al Kautsar', '978-602-1695-42-5', 1, 'Kesusasteraan', 'tersedia'),
(44, 'Aljabar for Dummies', 'Mary Jane Sterling', 'Pakar Raya', '0-7645-8325-9', 1, 'Ilmu murni', 'tersedia'),
(45, 'Al-Lugah Al-\'Arabiyyah 1', 'B. Nurani', 'Sandiarta Sukses', '978-602-8147-75-0', 1, 'Bahasa', 'tersedia'),
(46, 'Al-Lugah Al-\'Arabiyyah 2', 'B. Nurani', 'Sandiarta Sukses', '978-602-8147-76-7', 1, 'Bahasa', 'tersedia'),
(47, 'Amalan dan Do\'a Mustajab', 'Moh. Mathroni, S', 'Aneka Ilmu', '979-736-384-8', 1, 'Ilmu agama', 'tersedia'),
(48, 'Amalan yang Dicintai Allah', 'Fathur Rahman, S.Th.I', 'Pustaka Insan Madani', '978-979-1409-27-8', 1, 'Ilmu agama', 'tersedia'),
(49, 'Amalan yang Dicintai Allah', 'Fathur Rahman, S.Th.I', 'Pustaka Insan Madani', '978-979-1409-27-8', 1, 'Ilmu agama', 'tersedia'),
(50, 'Ana wa Usrotie', 'Uwais Qurny dan Hadi F. Rahadin', 'Ananda Baika', '978-979-049-110-6', 1, 'Kesusasteraan', 'tersedia'),
(51, 'Anak Teladan', 'A.Rahman Rahim', 'Cempaka Putih', '978-979-682-272-6', 1, 'Ilmu agama', 'tersedia'),
(52, 'Aneka Bingkai Foto', 'Tim ABA', 'Ananda Baika', '978-979-1948-42-5', 1, 'Kesenian dan olahraga', 'tersedia'),
(53, 'Aneka Gantungan Kunci', 'Tim ABA', 'Ananda Baika', '978-979-1948-37-1', 1, 'Kesenian dan olahraga', 'tersedia'),
(54, 'Aneka Macam Tuntunan Berpidato & Pembawa Acara', 'Ust. Amirul Adil', 'Putra Jaya Surabaya', '', 1, 'Ilmu pengetahuan umum', 'tersedia'),
(55, 'Aneka Suvenir Menarik', 'Nur Khoiro Umatin', 'Suka Mitra Kompetensi', '978-979-1136-32-7', 1, 'Kesenian dan olahraga', 'tersedia'),
(56, 'Aneka Tari Klasik Daerah', 'Nenden Rilla Artistiana', 'Regina Eka Utama', '978-602-8852-78-4', 1, 'Kesenian dan olahraga', 'tersedia'),
(57, 'Angin Laut Tawar (kumpulan puisi)', 'L.K. Ara', 'Balai Pustaka', '', 1, 'Kesusasteraan', 'tersedia'),
(58, 'Antara Kerangka dan Otot', 'Sopandi', 'Purnama Elok', '979-9133-31-9', 1, 'Ilmu pengetahuan umum', 'tersedia'),
(59, 'Antara Soputan dan Bunaken', 'Pilemon Gunena', 'Balai Pustaka', '979-407-846-8', 1, 'Geografi, biografi dan sejarah', 'tersedia'),
(60, 'Apa Itu Narkoba Kita Cari Tau yuk!', 'Nia Kurniasih', 'Ananda Baika', '978-979-049-293-6', 1, 'Ilmu pengetahuan umum', 'tersedia'),
(61, 'Apresiasi Novel Angkatan 20 - 30an', 'Uti Darmawati', 'Intan Pariwara', '979-28-0238-2', 1, 'Kesusasteraan', 'tersedia'),
(62, 'Apresiasi Sastra Indonesia', 'E. Kosasih', 'Nobel Edumedia', '978-602-8219-57-0', 1, 'Kesusasteraan', 'tersedia'),
(63, 'Ash-Shidqu Wal Amanah', 'Hasan Abdullah Al-Syarqowy', 'Regina Eka Utama', '978-602-8852-86-9', 1, 'Ilmu agama', 'tersedia'),
(64, 'Atlas Budaya Nusantara', 'Farida Nur \'Aini, S.Sos', 'Era Pustaka Utama', '978-602-8024-79-2', 1, 'Geografi, biografi dan sejarah', 'tersedia'),
(65, 'Atom, Ion, dan Molekul Beserta Aplikasinya', 'Suntari', 'Intan Pariwara', '979-28-0401-0', 1, 'Ilmu murni', 'tersedia'),
(66, 'Awas Makanan dan Minuman Haram!', 'Abdul Basir, S.Th.I', 'Pustaka Insan Madani', '978-979-1409-35-3', 1, 'Ilmu agama', 'tersedia'),
(67, 'Awas Narkoba!', 'Yoeni Eriyana', 'Al Maktabah', '978-079-049-298-1', 1, 'Ilmu pengetahuan umum', 'tersedia'),
(68, 'Awas Penipuan!', 'Kompol Djoko Tjahyono, S.H, S.I.K', 'Maraga Borneo Tarigas', '979-16397-4-2', 1, 'Ilmu pengetahuan umum', 'tersedia'),
(69, 'Ayo Belajar Berorganisasi', 'Tim Gunung Djati', 'Gunung Djati', '978-979-1979-61-0', 1, 'IPS', 'tersedia'),
(70, 'Ayo Belajar Menghitung Waris', 'Hidayat', 'Imperial Bhakti Utama', '978-602-8318-25-9', 1, 'Ilmu agama', 'tersedia'),
(71, 'Ayo Belajar Shalat Sunnah', 'Hidayat', 'Imperial Bhakti Utama', '978-602-8318-26-6', 1, 'Ilmu agama', 'tersedia'),
(72, 'Ayo Berkenalan dengan Pythagoras', 'Nita Ariani', 'Regina Eka Utama', '978-602-8852-05-0', 1, 'Ilmu murni', 'tersedia'),
(73, 'Ayo Mengenal bangun Datar!', 'Dewi Noviyanti Sari', 'Regina Eka Utama', '978-602-8852-06-7', 1, 'Ilmu murni', 'tersedia'),
(74, 'Ayo Mengenal Himpunan', 'R.B. Aryan Soekisno', 'Regina Eka Utama', '978-602-96799-7-9', 1, 'Ilmu murni', 'tersedia'),
(75, 'Ayo Mengenal Imbuhan!', 'Dea Adhitya', 'Regina Eka Utama', '978-602-8852-54-8', 1, 'Bahasa', 'tersedia'),
(76, 'Ayo Mengenal Pecahan', 'Dewi Noviyanti Sari', 'Regina Eka Utama', '978-602-8852-01-2', 1, 'Ilmu murni', 'tersedia'),
(77, 'Ayo Mengenal Segiempat!', 'Dewi Noviyanti Sari', 'Regina Eka Utama', '978-602-8852-07-4', 1, 'Ilmu murni', 'tersedia'),
(78, 'Ayo Mengenal Segitiga', 'Dewi Noviyanti Sari', 'Regina Eka Utama', '978-602-8852-03-6', 1, 'Ilmu murni', 'tersedia'),
(79, 'Ayo Mengenal Sejarah Peninggalan Islam', 'Lutfi Avianto', 'Intan Sejati', '978-602-8489-00-3', 1, 'Geografi, biografi dan sejarah', 'tersedia'),
(80, 'Ayo, Bangun untuk Shalat Subuh', 'Dewi Astuti', 'Imperial Bhakti Utama', '978-602-8318-24-2', 1, 'Ilmu agama', 'tersedia'),
(81, 'Ayo, Hidup Berdisiplin', 'Amin Suprihatini', 'Cempaka Putih', '979-662-491-1', 1, 'Psikologi dan filsafat', 'tersedia'),
(82, 'Ayo, Laksanakan Shalat Fardhu', 'Imas Mulyani', 'Mitra Aksara Panaitan', '978-602-8262-55-2', 1, 'Ilmu agama', 'tersedia'),
(83, 'Bacaan Jemaah Haji', 'Irfan Anshory', 'Kiblat Buku Utama', '978-979-1979-49-8', 1, 'Ilmu agama', 'tersedia'),
(84, 'Bad Girl in Pesantren', 'Intan ZS', 'Bintang Media', '978-602-5508-15-8', 1, 'Kesusasteraan', 'tersedia'),
(85, 'Bahasa dan Sastra \"seri ensiklomini pengetahuan islam populer\'', 'Nia Kurnianingsih', 'Regina Eka Utama', '978-979-049-246-2', 1, 'Ilmu agama', 'tersedia'),
(86, 'Bahasa Indonesia 2', 'Engkos Sosasih dan Restuti', 'Erlangga', '978-602-434-139-8', 1, 'bahasa', 'tersedia'),
(87, 'Bahaya Akhlak Tercela', 'Saiful Amin Ghofur, S.Th.I, M.S.I', 'Pustaka Insan Madani', '978-979-1409-28-5', 1, 'Ilmu agama', 'tersedia'),
(88, 'Bahaya Makanan Haram Bagi Kesehatan Jasmani dan Kesucian Rohani', 'Thobieb Al Asyhar', 'Al Mawardi Prima', '979-9402-56-5', 1, 'Ilmu agama', 'tersedia'),
(89, 'Bangkit dan Runtuhnya Khilafah Bani Umayyah', 'Prof. DR. Abdussyafi Muhammad Abdul Latif', 'Pustaka Al Kautsar', '978-979-582-668-9', 1, 'Geografi, biografi dan sejarah', 'tersedia'),
(90, 'Bangun-Bangun Ruang yang Mengagumkan', 'Dewi Noviyanti Sari', 'Regina Eka Utama', '978-602-96799-10-3', 1, 'Ilmu murni', 'tersedia'),
(91, 'Batuan, Mineral, dan Manfaatnya', 'Tri Ariwibowo', 'Nobel Edumedia', '978-602-8123-51-8', 1, 'Ilmu murni', 'tersedia'),
(92, 'Bayam Bertanam dan Pengolahan Pascapanen', 'Ir. Rahmat Rukmana', 'Kanisius', '979-497-129-4', 1, 'Ilmu terapan dan teknologi', 'tersedia'),
(93, 'Begini Cara Mengawetkan Makanan', 'Kurniasih', 'Karya Kita', '979-9282-80-2', 1, 'Ilmu terapan dan teknologi', 'tersedia'),
(94, 'Belajar Memahami Berita', 'Ade Husnul', 'Regina Eka Utama', '978-602-96799-1-5', 1, 'IPS', 'tersedia'),
(95, 'Belajar Menjadi Seorang Pendongeng', 'Aminudin', 'Pribumi Mekar', '979-9146-61-8', 1, 'Kesusasteraan', 'tersedia'),
(96, 'Belajar Menulis Cerpen', 'Ade Husnul', 'Regina Eka Utama', '978-602-8852-56-2', 1, 'Kesusasteraan', 'tersedia'),
(97, 'Belajar Menulis Drama', 'Ade Husnul', 'Regina Eka Utama', '978-602-96799-3-9', 1, 'Kesusasteraan', 'tersedia'),
(98, 'Benteng Remaja Menolak Narkoba', 'R.W. Dodo, S.Pd.I', 'Nobel Edumedia', '978-8123-30-3', 1, 'Ilmu pengetahuan umum', 'tersedia'),
(99, 'Bentrokan Dalam Asrama', 'Achdiat K. Mihardja', 'Balai Pustaka', '979-407-172-2', 1, 'Kesusasteraan', 'tersedia'),
(100, 'Berakhlak Dengan Asmaul Husna', 'Khabib Basori', 'Cempaka Putih', '979-662-397-6', 1, 'Ilmu agama', 'tersedia'),
(101, 'Berani Bicara', 'Diah Erna Triningsih, S.Pd', 'Kompetensi Terapan Sinergi Pustaka', '979-1456-06-7', 1, 'Psikologi dan filsafat', 'tersedia'),
(102, 'Berita Kemenangan Islam', 'Yusuf Qaradhawi', 'Iqra Insan Press', '979-97532-9-5', 1, 'Ilmu agama', 'tersedia'),
(103, 'Berjumpa Dengan Allah (Rahasia Keagungan Isra\' Mi\'raj)', 'Ustadz Nauval Bin Muhammad Al \'Aidarus', 'Taman Ilmu', '', 1, 'Ilmu agama', 'tersedia'),
(104, 'Berkenalan dengan Pengolah Angka Calc', 'Benedicta Rini Widiarti', 'Citra Aji Parama', '979-1464-35-2', 1, 'Ilmu terapan dan teknologi', 'tersedia'),
(105, 'Bermain dengan Bilangan', 'Nita Ariani', 'Regina Eka Utama', '978-602-8852-00-5', 1, 'ilmu murni', 'tersedia'),
(106, 'Bermain dengan Matematika', 'Drs. Badrul Komar Ruslani, BA', 'Angkasa Bandung', '979-547-269-0', 1, 'Ilmu murni', 'tersedia'),
(107, 'Bermain Gitar hobiku', 'Supriyantiningtyas', 'Intan Pariwara', '979-28-0065-4', 1, 'Kesenian dan olahraga', 'tersedia'),
(108, 'Bermain Tenis Meja', 'Muhammad Ihsan Nugraha dan Ade Husnul Mawadah', 'Regina Eka Utama', '978-602-8852-73-9', 1, 'Kesenian dan olahraga', 'tersedia'),
(110, 'Bermakmum Di Belakang Nabi', 'Syekh Nashiruddin Albani', 'Pustaka Insan Madani', '978-979-1409-21-6', 1, 'ilmu agama', 'tersedia'),
(111, 'Berpetualang Bersama Mendel', 'Yanti Herlanti', 'Regina Eka Utama', '978-602-8852-69-2', 1, 'Ilmu murni', 'tersedia'),
(112, 'Berprasangka Baik Kepada Allah', 'Uken Junaedi', 'Ananda Baika', '979-979-3114-13-1', 1, 'Ilmu agama', 'tersedia'),
(113, 'Bersahabat Dengan Alam', 'Ediar Buana', 'Balai Pustaka', '979-407-725-9', 1, 'Ilmu pengetahuan umum', 'tersedia'),
(114, 'Bersahabat Dengan Listrik', 'Setiyo Budi Wiyono', 'Intan Pariwara', '979-28-0414-0', 1, 'Ilmu murni', 'tersedia'),
(115, 'Bertambah Kaya lewat Shalat Dhuha', 'Imam Ghazali', 'Mitrapress', '978-979-17230-1-5', 1, 'Ilmu agama', 'tersedia'),
(116, 'Bertanam Lombok', 'Ir. Pracaya', 'Kanisius', '979-497-134-0', 1, 'Ilmu terapan dan teknologi', 'tersedia'),
(117, 'Bertanam Sayur dalam Pot', 'Redaksi Trubus', 'Penebar Swadaya', '979-489-300-5', 1, 'Ilmu terapan dan teknologi', 'tersedia'),
(118, 'Bertanam Tomat dalam Pot dan Polibag', 'Yati Supriyati dan Firmansyah D. Siregar', 'Penebar Swadaya', '979-002-396-0', 1, 'Ilmu terapan dan teknologi', 'tersedia'),
(119, 'Berteater', 'Anton Suparyanta, S.S', 'Intan Pariwara', '979-28-0066-1', 1, 'Kesenian dan olahraga', 'tersedia'),
(120, 'Bias-Bias Bendera (Antologi Cerpen)', 'Lutfi AC', 'Farishma Indonesia', '978-623-6781-39-6', 1, 'Kesusasteraan', 'tersedia'),
(121, 'Big Bang Spirit', 'Sutan Surya dan M. Hariwijaya', 'Pustaka Insan Madani', '978-979-026-039-9', 1, 'Psikologi dan filsafat', 'tersedia'),
(122, 'Bilangan Berpangkat dan Bentuk Akar', 'R.B. Aryan Soekisno', 'Regina Eka Utama', '978-602-96799-6-0', 1, 'Ilmu murni', 'tersedia'),
(123, 'Bimbingan Belajar Geometri', 'Drs. Sunarroso', 'Era Pustaka Utama', '978-602-8024-01-3', 1, 'Ilmu murni', 'tersedia'),
(124, 'Bimbingan dan Konseling', 'Tim Dosen PPB FIP Universitas Negeri Yogyakarta', 'UPP - UNY - Yogyakarta', '979-8418-01-8', 1, 'Psikologi dan filsafat', 'tersedia'),
(125, 'Bimbingan Sholat Lengkap', 'Drs. Najahy Majid', 'Aneka Ilmu', '978-979-070-150-2', 1, 'Ilmu agama', 'tersedia'),
(126, 'Bintang Berdzikir', 'Manshur Hasbu An-Nabi', 'Tiga Serangkai', '979-668-628-7', 1, 'Ilmu agama', 'tersedia'),
(127, 'Bio Teknologi dalam Peningkatan Pangan', 'Sihabul Milla, dkk', 'Artha Rivera', '978-602-8180-33-7', 1, 'Ilmu terapan dan teknologi', 'tersedia'),
(128, 'Bio Teknologi Pangan', 'Yanti Herlanti', 'Regina Eka Utama', '978-602-8852-42-5', 1, 'Ilmu terapan dan teknologi', 'tersedia'),
(129, 'Biografi Para Ilmuwan Muslim', 'Wahyu Murtiningsih', 'Pustaka Insan Madani', '978-979-026-081-8', 1, 'Geografi, biografi dan sejarah', 'tersedia'),
(130, 'Bioteknologi dalam Peningkatan Pangan', 'Sihabul Milla, dkk', 'Artha Rivera', '978-602-8180-33-7', 1, 'Ilmu terapan dan teknologi', 'tersedia'),
(131, 'Bright An English 1', 'Nur Zaida', 'Erlangga', '978-602-298-761-1', 1, 'bahasa', 'tersedia'),
(132, 'Bright An English 2', 'Nur Zaida', 'Erlangga', '978-602-241-873-3', 1, 'bahasa', 'tersedia'),
(133, 'Bromo Sang Primadona', 'Barmin', 'Balai Pustaka', '979-407-788-7', 1, 'Geografi, biografi dan sejarah', 'tersedia'),
(134, 'Budi Daya Jangkrik', 'H. Sukarno', 'Kanisius', '979-672-445-6', 1, 'Ilmu terapan dan teknologi', 'tersedia'),
(135, 'Budi Daya Tanaman Buah-Buahan', 'Ir. Hadi Ariyantoro', 'Citra Aji Parama', '978-979-3483-83', 1, 'Ilmu terapan dan teknologi', 'tersedia'),
(136, 'Budi Daya Tanaman Hias', 'Ir. Hadi Ariyantoro', 'Citra Aji Parama', '978-979-3483-80', 1, 'Ilmu terapan dan teknologi', 'tersedia'),
(137, 'Budi Daya Tanaman Obat', 'Ir. Siswadi, M.P', 'Citra Aji Parama', '978-979-3483-82', 1, 'Ilmu terapan dan teknologi', 'tersedia'),
(138, 'Budi Pekerti', 'Drs. Loso', 'Sinar Cemerlang Abadi', '979-736-746-0', 1, 'Ilmu agama', 'tersedia'),
(139, 'Bugenvil', 'Ir. Rahmat Rukmana', 'Kanisius', '979-497-434-x', 1, 'Ilmu terapan dan teknologi', 'tersedia'),
(140, 'Buku Pintar Aljabar', 'Andhin Dyas Fitriani', 'Nobel Edumedia', '978-602-8123-52-5', 1, 'Ilmu murni', 'tersedia'),
(141, 'Buku Pintar Bagaimana Tubuh Kita Bekerja', 'Christopher Maynard', 'Platinum', '979-24-0572-0', 1, 'Ilmu pengetahuan umum', 'tersedia'),
(142, 'Buku Pintar Geometri', 'Andhin Dyas Fitriani', 'Nobel Edumedia', '978-602-8123-53-2', 1, 'Ilmu murni', 'tersedia'),
(143, 'Bunga Rampai Khutbah Jumat Pilihan', 'Saiful Amin Ghofur, S.Th.I, M.S.I', 'Pustaka Insan Madani', '978-979-1409-32-2', 1, 'Ilmu agama', 'tersedia'),
(144, 'Bunga Rampai Kultum Ramadan', 'Drs. H. Mustaghfiri Asror', 'Aneka Ilmu', '979-736-362-7', 1, 'Ilmu agama', 'tersedia'),
(145, 'Bunga Rampai Pemikiran Islam', 'Muhammad Ismail', 'Gema Insani Press', '979-560-320-5', 1, 'Ilmu agama', 'tersedia'),
(146, 'Cahaya & Petunjuk Iman', 'Al Afiz Jalaludin Abdurrahman Bin Abu Bakar As-Suyuthi', 'Al Maktabah', '978-979-049-331-5', 1, 'Ilmu agama', 'tersedia'),
(147, 'Cakrawala Sains \'serba - serbi energi\'', 'Dian Malini Oktavina', 'Nobel Edumedia', '978-602-8123-37-2', 1, 'Ilmu murni', 'tersedia'),
(148, 'Cara Cepat Menyelesaikan Perkalian', 'Heru Dwi Riyanto', 'Pustaka Tiga Kelana', '979-9386-00-4', 1, 'Ilmu murni', 'tersedia'),
(149, 'Cara Jitu Mengelola Uang Saku', 'Chris Harijanto, S.E, M.M', 'Kompetensi Terapan Sinergi Pustaka', '979-1456-07-4', 1, 'IPS', 'tersedia'),
(150, 'Cara Mudah Belajar Organisasi', 'M. Ihsan fauzi, S.si', 'Era Intermedia', '978-602-8237-28-4', 1, 'IPS', 'tersedia'),
(151, 'Cerita Rakyat Jawa Timur (Ande-Ande Lumut)', 'Yuliadi Soekardi dan U. Syahbudin', 'Pustaka Setia', '979-730-683-6', 1, 'Kesusasteraan', 'tersedia'),
(152, 'Cermin Kehidupan Rasul', 'Mahmud Sya\'roni, S.Ag', 'Aneka Ilmu', '979-736-147-0', 1, 'Ilmu agama', 'tersedia'),
(153, 'Copy Paste Rosulullah Menjiplak Sosok Manusia Teladan', 'KH. Abdullah Gymnastiar', 'Ananda Baika', '979-979-9968-07-3', 1, 'Ilmu agama', 'tersedia'),
(154, 'Creating Attranctive', 'Mirma Respati', 'Citra Aji Parama', '979-1464-62-8', 1, 'Bahasa', 'tersedia'),
(155, 'Cukup Sekali Saja', 'Sandri Justiana', 'Duta Grafika', '978-979-049-295-0', 1, 'Kesusasteraan', 'tersedia'),
(156, 'Cupit & sapu Jagad', 'Ali Sobirin El Muannatsy dan Shopal jamil El Muama', 'Itiqlal Indonesia', '978-979-17416-0-6', 1, 'Kesusasteraan', 'tersedia'),
(157, 'Daftar Logaritma 4 Desimal', 'Moh. Syamsul Hidayat, S.Pd', 'Apollo Surabaya', '', 1, 'Ilmu murni', 'tersedia'),
(158, 'Dahsyatnya Ledakan Energi Puasa', 'Nawfal El-Andalasy', 'Aprilia Mitra Pustaka', '978-602-95203-0-9', 1, 'Ilmu agama', 'tersedia'),
(159, 'Dasar-Dasar Bahasa Arab', 'Mukhlish', 'Pustaka Insan Madani', '978-979-026-018-4', 1, 'Bahasa', 'tersedia'),
(160, 'Dasar-Dasar Fisika Teori', 'P. Silaban, Ph.D', 'Angkasa Bandung', '979-547-043-4', 1, 'Ilmu murni', 'tersedia'),
(161, 'Dasar-Dasar Keimanan Dalam Islam', 'Asy Syaikh Muhammad Nawawi Al-Jawi', 'Gunung Djati', '978-979-19799-24', 1, 'Ilmu agama', 'tersedia'),
(162, 'Dekat Allah Sampai Ajal', 'KH. Abdullah Gymnastiar', 'Ananda Baika', '979-979-9968-05-9', 1, 'Ilmu agama', 'tersedia'),
(163, 'Descriptive and Recount', 'Amalia Pradini', 'Regina Eka Utama', '978-602-8852-48-7', 1, 'bahasa', 'tersedia'),
(164, 'Dialog - Dialog Menuju Surga', 'Drs. Ghufron A. Mas\'adi, M.A', 'Aneka Ilmu', '979-736-373-2', 1, 'Ilmu agama', 'tersedia'),
(165, 'Dialog Muslimdan Kristen', 'H.M. Baagil MD & Muhammad A. Nobel', 'Ladang Pustaka Intimedia', '', 1, 'Ilmu agama', 'tersedia'),
(166, 'Dieng Plateau Tempat Wisata yang Memukau', 'Drs. Widi Purwanto', 'Intan Pariwara', '979-460-905-6', 1, 'Geografi, biografi dan sejarah', 'tersedia'),
(167, 'Dinamika Kebudayaan', 'Sundjaya', 'Nobel Edumedia', '978-602-8219-52-5', 1, 'IPS', 'tersedia'),
(168, 'Doa Para Nabi dan Orang Saleh Dalam Al Quran', 'M. Insan Kamil', 'Kiblat Buku Utama', '978-3631-15-5', 1, 'Ilmu agama', 'tersedia'),
(169, 'Do\'a Para Nabi dan Orang Saleh Dalam Al Qur\'an', 'Muhammad Insan Kamil', 'Kiblat Buku Utama', '978-979-1979-46-7', 1, 'Ilmu agama', 'tersedia'),
(170, 'Doa Sepanjang Masa', 'Zaenal Arifin, S.Pd.I', 'Pustaka Insan Madani', '978-979-1409-25-4', 1, 'Ilmu agama', 'tersedia'),
(171, 'Dosamu Pasti Diampuni', 'Imam Al-Qabuni dan Ibnu Rajab Al-Hanbali', 'Ziyad Visi Media', '979-9846-70-6', 1, 'Ilmu agama', 'tersedia'),
(172, 'Dr. Math Mempersiapkanmu Belajar Aljabar', 'The Math Forum', 'Pakar Raya', '0-471-22556-8', 1, 'Ilmu murni', 'tersedia'),
(173, 'Dunia di Balik Kata', 'Fajar Rachmawati', 'Citra Aji Parama', '979-1464-54-3', 1, 'Kesusasteraan', 'tersedia'),
(174, 'Dunia Sains \'Pesawat Sederhana\'', 'Dian Malini Oktavina', 'Nobel Edumedia', '978-602-8123-36-5', 1, 'Ilmu murni', 'tersedia'),
(175, 'Eidetik (antologo puisi)', 'Barlingmascakeb', 'SIP Publishing', '978-623-7436-89-8', 1, 'Kesusasteraan', 'tersedia'),
(176, 'Ekosistem', 'Santi Kurniawati', 'Intan Pariwara', '979-28-0241-2', 1, 'Ilmu murni', 'tersedia'),
(177, 'English for Shopping', 'Dhanny R. Cyssco', 'Pustaka Tiga Kelana', '979-9386-92-6', 1, 'Bahasa', 'tersedia'),
(178, 'English is Easy part 1', 'Indah Sulistyawati', 'Al Maktabah', '978-979-0409-71-2', 1, 'Bahasa', 'tersedia'),
(179, 'English is Easy part 2', 'Indah Sulistyawati', 'Al Maktabah', '978-979-0409-72-4', 1, 'Bahasa', 'tersedia'),
(180, 'English is Easy part 3', 'Indah Sulistyawati', 'Al Maktabah', '978-979-0409-73-6', 1, 'Bahasa', 'tersedia'),
(181, 'English is Easy part 4', 'Indah Sulistyawati', 'Al Maktabah', '978-979-0409-74-3', 1, 'Bahasa', 'tersedia'),
(182, 'English is Easy part 5', 'Indah Sulistyawati', 'Al Maktabah', '978-979-0409-75-0', 1, 'Bahasa', 'tersedia'),
(183, 'English is Easy part 6', 'Indah Sulistyawati', 'Al Maktabah', '978-979-0409-76-7', 1, 'Bahasa', 'tersedia'),
(184, 'Enjoy Learning English 1', 'Alinda Pinontoan', 'Nobel Edumedia', '978-602-8123-22-8', 1, 'Bahasa', 'tersedia'),
(185, 'Enjoy Learning English 2', 'Alinda Pinontoan', 'Nobel Edumedia', '978-602-8123-23-5', 1, 'Bahasa', 'tersedia'),
(186, 'Enjoy Learning English 3', 'Alinda Pinontoan', 'Nobel Edumedia', '978-602-8123-24-2', 1, 'Bahasa', 'tersedia'),
(187, 'Ensiklopedia Anak Nasional 1', 'Tim Delta Pamungkas', 'Delta Pamungkas', '', 1, 'Ilmu pengetahuan umum', 'tersedia'),
(188, 'Ensiklopedia Anak Nasional 2', 'Tim Delta Pamungkas', 'Delta Pamungkas', '', 1, 'Ilmu pengetahuan umum', 'tersedia'),
(189, 'Ensiklopedia Anak Nasional 3', 'Tim Delta Pamungkas', 'Delta Pamungkas', '', 1, 'Ilmu pengetahuan umum', 'tersedia'),
(190, 'Ensiklopedia Anak Nasional 4', 'Tim Delta Pamungkas', 'Delta Pamungkas', '', 1, 'Ilmu pengetahuan umum', 'tersedia'),
(191, 'Ensiklopedia Anak Nasional 5', 'Tim Delta Pamungkas', 'Delta Pamungkas', '', 1, 'Ilmu pengetahuan umum', 'tersedia'),
(192, 'Ensiklopedia Anak Nasional 6', 'Tim Delta Pamungkas', 'Delta Pamungkas', '', 1, 'Ilmu pengetahuan umum', 'tersedia'),
(193, 'Ensiklopedia Anak Nasional 7', 'Tim Delta Pamungkas', 'Delta Pamungkas', '', 1, 'Ilmu pengetahuan umum', 'tersedia'),
(194, 'Ensiklopedia Anak Nasional 8', 'Tim Delta Pamungkas', 'Delta Pamungkas', '', 1, 'Ilmu pengetahuan umum', 'tersedia'),
(195, 'Ensiklopedia Anak Nasional 9', 'Tim Delta Pamungkas', 'Delta Pamungkas', '', 1, 'Ilmu pengetahuan umum', 'tersedia'),
(196, 'Ensiklopedia Anak Nasional 10', 'Tim Delta Pamungkas', 'Delta Pamungkas', '', 1, 'Ilmu pengetahuan umum', 'tersedia'),
(197, 'Ensiklopedia Bahasa Indonesia 1', 'Meilani, Weni Rahayu', 'Nusantara Lestari Ceria Pra', '978-602-889-37-9', 1, 'Bahasa', 'tersedia'),
(198, 'Ensiklopedia Bahasa Indonesia 2', 'Meilani, Weni Rahayu', 'Nusantara Lestari Ceria Pra', '978-602-8489-38-6', 1, 'Bahasa', 'tersedia'),
(199, 'Ensiklopedia Bergambar Suku-Suku Bangsa Di Dunia', 'Inne Elianti Noer', 'Gunung Djati', '978-979-049-334-6', 1, 'Geografi, biografi dan sejarah', 'tersedia'),
(200, 'Ensiklopedia Fikih Untuk Remaja (jilid 1)', 'Indi Aunullah', 'Pustaka Insan Madani', '979-979-026-089-4', 1, 'Ilmu agama', 'tersedia'),
(201, 'Ensiklopedia Fikih Untuk Remaja (jilid 2)', 'Indi Aunullah', 'Pustaka Insan Madani', '979-979-026-090-0', 1, 'Ilmu agama', 'tersedia'),
(202, 'Ensiklopedia Fiqih \'Seri Haji dan Umrah\'', 'Ana Marifaulina, dkk', 'Gunung Djati', '978-979-1795-71-5', 1, 'Ilmu agama', 'tersedia'),
(203, 'Ensiklopedia Fisika 2', 'Dr. Siti Zulaikha', 'Sarana Panca Karya Nusa', '978-979-678-140-9', 1, 'Ilmu murni', 'tersedia'),
(204, 'Ensiklopedia IPA Biologi', 'Tim Redixta', 'Aneka Ilmu', '979-736-372-4', 1, 'Ilmu murni', 'tersedia'),
(205, 'Ensiklopedia Matematika', 'Janu Ismadi', 'Nobel Edumedia', '978-602-8219-38-9', 1, 'Ilmu murni', 'tersedia'),
(206, 'Ensiklopedia Matematika (A - J)', 'Yani Puji Lestari', 'Indah Jaya Adipratama', '978-979-24-1635-0', 1, 'Ilmu murni', 'tersedia'),
(207, 'Ensiklopedia Matematika (K - Q)', 'Andini Septiasari', 'Indah Jaya Adipratama', '978-979-24-1636-7', 1, 'Ilmu murni', 'tersedia'),
(208, 'Ensiklopedia Matematika (R - Z)', 'Hadi Lesmana', 'Indah Jaya Adipratama', '978-979-24-1637-4', 1, 'Ilmu murni', 'tersedia'),
(209, 'Ensiklopedia Matematika dan Peradaban Manusia', 'DR. Wahyudin dan Drs. Sudrajat, M.Pd', 'Tarity Samudra belian', '979-8855-06-x', 1, 'Ilmu murni', 'tersedia'),
(210, 'Ensiklopedia Pengetahuan Umum \'Bahasa dan Sastra\'', 'Timas Community', 'Tinta Emas Publishing', '978-979-049-000-0', 1, 'Bahasa', 'tersedia'),
(211, 'Ensiklopedia Pengetahuan Umum \'Kesenian\'', 'Timas Community', 'Tinta Emas Publishing', '978-979-049-008-6', 1, 'Kesenian dan olahraga', 'tersedia'),
(212, 'Ensiklopedia Pengetahuan Umum \'Olahraga\'', 'Timas Community', 'Tinta Emas Publishing', '978-979-049-010-9', 1, 'Kesenian dan olahraga', 'tersedia'),
(213, 'Ensiklopedia Sains', 'Frida Firdiani', 'Sahabat', '979-829-892-k', 1, 'Ilmu murni', 'tersedia'),
(214, 'Ensiklopedia Sejarah Tokoh-tokoh Penemu Dunia', 'Ayu Rini', 'Pinus Book Publisher', '979-99014-0-5', 1, 'Geografi, biografi dan sejarah', 'tersedia'),
(215, 'Era Bangsa - Bangsa di Dunia', 'Sally Hewitt, dkk', 'Pakar Raya', '979-534-270-3', 1, 'IPS', 'tersedia'),
(216, 'Etika Budi Pekerti Pergaulan Sehari-hari', 'Vijay Kumar', 'Gunung Djati', '978-602-8023-35-1', 1, 'Psikologi dan filsafat', 'tersedia'),
(217, 'Expressing Comments', 'Eko', 'Regina Eka Utama', '978-602-8852-75-3', 1, 'Bahasa', 'tersedia'),
(218, 'Fact and Info', 'Rita Hayati', 'Regina Eka Utama', '978-602-8852-64-7', 1, 'Bahasa', 'tersedia'),
(219, 'Fadilah Salat - Salat Sunah', 'Abdullah Afif Thaifuri', 'Duta Media Surabaya', '', 1, 'Ilmu agama', 'tersedia'),
(220, 'Fatwa \'Antara Ketelitian dan Kecerobohan\'', 'DR. Yusuf Qardhawi', 'Gema Insani Press', '979-561-434-7', 1, 'Ilmu agama', 'tersedia'),
(221, 'Filosofi Kopi (kumpulan Cerita)', 'Dee / Dewi Lestari', 'Bentang Pustaka', '978-602-8811-61-3', 1, 'Kesusasteraan', 'tersedia'),
(222, 'Filsafat Pendidikan', 'George R. Knight', 'Gama Media', '979-3092-64-5', 1, 'Psikologi dan filsafat', 'tersedia'),
(223, 'Fiqh Ibadah yang Utama (Terjemahan Kitab Fathul Qorib)', 'Al-Qahdi Ahmad Bin Al-Husein Al-Ashfahani', 'Gunung Djati', '978-979-049-361-2', 1, 'Ilmu agama', 'tersedia'),
(224, 'Fiqh Tradisionalis', 'KH. Muhyiddin Abdusshomad', 'Pustaka Bayan', '979-3766-00-1', 1, 'Ilmu agama', 'tersedia'),
(225, 'Fiqih Dasar Islam Terjemahan Mabadiul Fiqih', 'Umar Abdul Jabbar', 'Al Maktabah', '978-979-04049-35-4', 1, 'Ilmu agama', 'tersedia'),
(226, 'Fisika Ceria Seri Getaran dan Gelombang', 'Tim Artha Rivera', 'Artha Rivera', '978-602-8180-19-1', 1, 'Ilmu murni', 'tersedia'),
(227, 'Fisika Ceria Seri Kalor', 'Team Artha Rivera', 'Artha Rivera', '978-602-8180-20-7', 1, 'Ilmu murni', 'tersedia'),
(228, 'Fisika Ceria Seri Kemagnetan', 'Team Artha Rivera', 'Artha Rivera', '978-602-8180-21-4', 1, 'Ilmu murni', 'tersedia'),
(229, 'Fisika Ceria Seri Mekanika', 'Tim Artha Rivera', 'Artha Rivera', '978-602-8180-17-7', 1, 'Ilmu murni', 'tersedia'),
(230, 'Fisika Ceria Seri Usaha dan Daya', 'Tim Artha Rivera', 'Artha Rivera', '978-602-8180-29-0', 1, 'Ilmu murni', 'tersedia'),
(231, 'Function Text in Use', 'Dian Kusuma Suci, S.Pd', 'Era Intermedia', '978-602-8237-36-9', 1, 'Bahasa', 'tersedia'),
(232, 'Fungsi', 'Thoyibah Handayani', 'Intan Pariwara', '979-28-0358-7', 1, 'Ilmu murni', 'tersedia'),
(233, 'Garis dan Kedudukannya', 'Dewi Marsiyah', 'Intan Pariwara', '979-28-0368-6', 1, 'Ilmu murni', 'tersedia'),
(234, 'Garis Singgung Lingkaran', 'Sigit Widagdo', 'Intan Pariwara', '979-28-0359-4', 1, 'Ilmu murni', 'tersedia'),
(235, 'Gemar Membaca dan Menulis', 'Y. Budi Artati', 'Kompetensi Terapan Sinergi Pustaka', '979-1456-08-3', 1, 'Bahasa', 'tersedia'),
(236, 'Gemar Membaca dan Menulis Huruf Hijaiyyah', 'Lan Kusrin dan Ali Safrudin', 'Bintang Books', '978-979-9123-95-3', 1, 'Bahasa', 'tersedia'),
(237, 'Gemilang Islam di Tanah Aceh', 'Tim Gunung Djati', 'Gunung Djati', '978-979-1979-84-9', 1, 'Geografi, biografi dan sejarah', 'tersedia'),
(238, 'Gemilang Islam Periode Bani Abasiyah', 'Tim Gunung Djati', 'Gunung Djati', '978-979-1979-85-6', 1, 'Geografi, biografi dan sejarah', 'tersedia'),
(239, 'Gemillang Islam di Tanah Jawa \'Kerajaan Demak\'', 'Tim Al Maktabah', 'Al Maktabah', '978-979-0409-52-1', 1, 'Geografi, biografi dan sejarah', 'tersedia'),
(240, 'Geometri dan Pengukuran', 'Nita Ariani', 'Regina Eka Utama', '978-602-8852-04-3', 1, 'Ilmu murni', 'tersedia'),
(241, 'Geometri di Sekitar Kita', 'Eni Muzazanah, S.Pd', 'Era Intermedia', '978-602-8237-22-2', 1, 'Ilmu murni', 'tersedia'),
(242, 'Gizi Keluarga', 'Luki Mufti Fikri', 'Gunung Djati', '978-979-1979-68-9', 1, 'Ilmu terapan dan teknologi', 'tersedia'),
(243, 'Globalisasi dan Dampak-Dampaknya Bagi Indonesia', 'Pipih Sopiah', 'Regina Eka Utama', '978-602-8852-2', 1, 'IPS', 'tersedia'),
(244, 'Gurindam Dua Belas', 'Tim Kiblat', 'Kiblat Buku Utama', '978-979-1979-45-0', 1, 'Kesusasteraan', 'tersedia'),
(245, 'Guru Sebagai Profesi', 'Drs. Suparlan, M.Ed', 'Hikayat Publishing', '979-25-5980-9', 1, 'IPS', 'tersedia'),
(246, 'Gus Dur Sunan Tebuireng \"Aku Hanya Pulang. Bukan Pergi\"', '#Emha SY', 'P@kdhee Press', '', 1, 'Geografi, biografi dan sejarah', 'tersedia'),
(247, 'Hama Penyakit Tumbuhan', 'Sihabul Milla, dkk', 'Artha Rivera', '978-602-8180-35-1', 1, 'Ilmu terapan dan teknologi', 'tersedia'),
(248, 'Handtrymatika dan Formula Matematika', 'Tri Budiyono', 'Asta Aji Pustaka', '978-979-185-2', 1, 'Ilmu murni', 'tersedia'),
(249, 'Hantu-Hantu Politik dan Matinya Sosial', 'Yasraf Amir Piliang', 'Tiga Serangkai', '979-668-522-1', 1, 'IPS', 'tersedia'),
(250, 'Happy With English', 'Yuyun Yuningsih, S.Pd - Susilo Wardani, S.Pd', 'Era Pustaka Utama', '978-602-8024-13-6', 1, 'Bahasa', 'tersedia'),
(251, 'Hari Akhir Zaman', 'M. Rosid Kusnan', 'Cempaka Putih', '979-662-314-3', 1, 'Ilmu agama', 'tersedia'),
(252, 'Hebatnya Doa', 'Bambang Trimansyah', 'MQS Publishing', '979-979-9968-02-1', 1, 'Ilmu agama', 'tersedia'),
(253, 'Hewan Perayap', 'Jim Bruce', 'Elex Media Komputindo', '979-20-5683-1', 1, 'Ilmu murni', 'tersedia'),
(254, 'Hiasan Dindingku yang Cantik', 'Tim ABA', 'Ananda Baika', '978-979-1948-40-1', 1, 'Kesenian dan olahraga', 'tersedia'),
(255, 'Hidup Beradab Setiap Saat', 'Salman R. Anwar', 'Pustaka Insan Madani', '978-979-1409-26-1', 1, 'Ilmu agama', 'tersedia'),
(256, 'Hidup Hemat dan Cermat', 'Toni Purwono, S.E, M.M', 'Kompetensi Terapan Sinergi Pustaka', '99-1456-04-3', 1, 'IPS', 'tersedia'),
(257, 'Hikayat 1001 Malam 1', 'Fuad Syaifudin Nur', 'Qisthi Press', '', 1, 'Kesusasteraan', 'tersedia'),
(258, 'Hikayat 1001 Malam 2', 'Fuad Syaifudin Nur', 'Qisthi Press', '978-979-1303-15-6', 1, 'Kesusasteraan', 'tersedia'),
(259, 'Hikayat 1001 Malam 3', 'Fuad Syaifudin Nur', 'Qisthi Press', '', 1, 'Kesusasteraan', 'tersedia'),
(260, 'Hikayat 1001 Malam 4', 'Fuad Syaifudin Nur', 'Qisthi Press', '978-979-1303-23-1', 1, 'Kesusasteraan', 'tersedia'),
(261, 'Hikayat Para Kekasih Allah', 'A. Yusri Elga', 'Pustaka Insan Madani', '978-979-1409-22-3', 1, 'Ilmu agama', 'tersedia'),
(262, 'Hikmah Menjelang Ramadhan', 'M. Anwar', 'Tropodo Jaya Lestari', '', 1, 'Ilmu agama', 'tersedia'),
(263, 'Hilangnya Tiga Permata Mahkota Beryl Coronet', 'Sir Arthur Conan Doyle', 'Narasi', '978-979-168-243-5', 1, 'Kesusasteraan', 'tersedia'),
(264, 'Himpunan Pengetahuan Dunia', 'Ernes', 'Restu Agung Jakarta', '979-8492-53-6', 1, 'Ilmu pengetahuan umum', 'tersedia'),
(265, 'How to Write', 'Ida Maharani', 'Citra Aji Parama', '979-1464-32-1', 1, 'Bahasa', 'tersedia'),
(266, 'Hukum Islam Tentang Makanan dan Minuman', 'Ahmad Irfan Mufid dan Deden Saeful Ridwan', 'Regina Eka Utama', '978-602-8852-81-4', 1, 'Ilmu agama', 'tersedia'),
(267, 'Identifyang Kind Of Genre', 'Marta Yuliani', 'Pakar Raya', '979-534-480-3', 1, 'Bahasa', 'tersedia'),
(268, 'Identifying \'Kind of Genre\'', 'Marta Yuliani', 'Pakar Raya', '979-534-480-3', 1, 'Bahasa', 'tersedia'),
(269, 'Ideologi - Ideologi di Dunia', 'Raharjo, Pipih Sopiah, Ramadhoni', 'Regina Eka Utama', '978-602-8852-17-3', 1, 'IPS', 'tersedia'),
(270, 'Ilmu Pengetahuan Sosial untuk SMP/MTs Kelas VIII', 'N. Suparno dan T.D Haryo Tamtomo', 'Erlangga', '978-602-254-220-9', 1, 'IPS', 'tersedia'),
(271, 'Ilmu Shorof Kontemporer 1', 'Drs. H.A. Idhoh Anas, M.A.', 'Al-Asri Pekalongan', '978-979-3968-25-4', 1, 'Bahasa', 'tersedia'),
(272, 'Ilmu Shorof Kontemporer 2', 'Drs. H.A. Idhoh Anas, M.A.', 'STAIN Pekalongan Press', '978-979-3968-25-4', 1, 'Bahasa', 'tersedia'),
(273, 'Ilmuwan-Ilmuwan Muslim Pengubah Zaman', 'Khabib Basori', 'Cempaka Putih', '979-662-400-3', 1, 'Geografi, biografi dan sejarah', 'tersedia'),
(274, 'Indahnya Cahaya Al-Qur\'an \"Ali Imran\"', 'Syekh Muhammad Ali Ash Shabuni', 'Ananda Baika', '979-979-2506-49-4', 1, 'Ilmu agama', 'tersedia'),
(275, 'Indahnya Kerlip Cahaya Al-Qur\'an', 'Syekh Muhammad Ali Ash Shabuni', 'Ananda Baika', '978-979-2506-42-5', 1, 'Ilmu agama', 'tersedia'),
(276, 'Indonesian Folklore Seri 1', 'Kusrini', 'Bengawan Ilmi', '978-979-021-207-7', 1, 'Kesusasteraan', 'tersedia'),
(277, 'Indonesian Folklore Seri 2', 'Kusrini', 'Bengawan Ilmi', '978-979-021-208-4', 1, 'Kesusasteraan', 'tersedia'),
(278, 'Indonesian Folklore Seri 3', '', 'Bengawan Ilmi', '978-979-021-209-5', 1, 'Kesusasteraan', 'tersedia'),
(279, 'Indonesian Folklore Seri 4', 'Kusrini', 'Bengawan Ilmi', '978-979-021-210-7', 1, 'Kesusasteraan', 'tersedia'),
(280, 'Indonesian Folklore Seri 5', 'Aries Setiani, S.S', 'Bengawan Ilmi', '978-979-021-211-4', 1, 'Kesusasteraan', 'tersedia'),
(281, 'Indonesian Folklore Seri 6', 'Aries Setiani, S.S', 'Bengawan Ilmi', '978-979-021-212-1', 1, 'Kesusasteraan', 'tersedia'),
(282, 'Indonesian Folklore Seri 7', 'Aries Setiani, S.S', 'Bengawan Ilmi', '978-979-021-213-8', 1, 'Kesusasteraan', 'tersedia'),
(283, 'Indonesian Folklore Seri 8', 'Aries Setiani, S.S', 'Bengawan Ilmi', '978-979-021-214-5', 1, 'Kesusasteraan', 'tersedia'),
(284, 'Inilah Presiden Radikal!', 'Eko Prasetyo', 'Resist Books', '979-1097-21-6', 1, 'IPS', 'tersedia'),
(285, 'Interesting News', 'A.M. Rabbani', 'Regina Eka Utama', '978-602-8852-46-3', 1, 'Bahasa', 'tersedia'),
(286, 'Internasionalisasi Pendidikan', 'Drs. Abd. Rachman Assegaf, M.Ag', 'Gama Media', '979-9552-53-2', 1, 'IPS', 'tersedia'),
(287, 'Intisari Fisika', 'M.K. Abdulhal, S.Pd', 'Pustaka Sandro Jaya', '979-396-733-1', 1, 'Ilmu murni', 'tersedia'),
(288, 'Invitation', 'Eko', 'Regina Eka Utama', '978-602-8852-77-7', 1, 'Bahasa', 'tersedia'),
(289, 'IPA dan Kehidupan', 'Sandri Justiana', 'Al Maktabah', '978-979-0409-56-9', 1, 'Ilmu murni', 'tersedia'),
(290, 'IPA dan Teknologi \'seri tanya jawab\'', 'Sandri Justiana', 'Al Maktabah', '978-979-0409-58-3', 1, 'Ilmu murni', 'tersedia'),
(291, 'Islamic Rose Books (Kisah Orang-Orang Teladan)', 'Linda D. Delgado', 'Tiga Serangkai', '979-668-653-8', 1, 'Ilmu agama', 'tersedia'),
(292, 'Jadi MC dan Pembawa Acara Semudah Prang Berbicara', 'M. Taufiq', 'Citra Aji Parama', '979-1464-30-7', 1, 'Bahasa', 'tersedia'),
(293, 'Jalan Menuju Keselamat \'Terjemahan Kita Sulam Taufik\'', 'Allamah Asy Syaikh Abdullah Bin Al Husain', 'Al Maktabah', '978-979-0409-32-3', 1, 'Ilmu agama', 'tersedia'),
(294, 'Jejak Islam Di Nusantara', 'Endar Wismulyani', 'Cempaka Putih', '979-662-349-5', 1, 'Geografi, biografi dan sejarah', 'tersedia'),
(295, 'Jenderal Anumerta Ahmad Yani', 'Agus Salim', 'Ananda Baika', '978-979-049-333-9', 1, 'Geografi, biografi dan sejarah', 'tersedia'),
(296, 'Jual Beli Dalam Islam', 'M. Alaika Salamulloh', 'Pustaka Insan Madani', '979-0262-13-2', 1, 'Ilmu agama', 'tersedia'),
(297, 'Jurnalistik Untuk Remaja', 'Bambang Trimansyah', 'Karya Kita', '979-9282-83-7', 1, 'Bahasa', 'tersedia'),
(298, 'Jurus Sakti Menghindari Narkoba', 'Nia Kurniasih', 'Duta Grafika', '978-979-049-292-9', 1, 'Ilmu pengetahuan umum', 'tersedia'),
(299, 'Kaji Blangkon', 'M. Mufti Mubarok', 'Java Pustaka Media Utama', '978-979-1121-70-5', 1, 'Kesenian dan olahraga', 'tersedia'),
(300, 'Kajian Tentang Fiqih (Terjemahan Fiqhul Haidh)', 'Muhammad Bin Abdil Qohar', 'Megah Jaya', '978-602-838-237-3', 1, 'Ilmu agama', 'tersedia'),
(301, 'Kajian Tentang Ilmu Bahasa Arab', 'Hifni Bika Nashif', 'Megah Jaya', '978-602-838-234-2', 1, 'Bahasa', 'tersedia'),
(302, 'Kajian Transformasi Budaya', 'Prof. DR. Mursal Esten', 'Angkasa Bandung', '979-665-304-4', 1, 'IPS', 'tersedia'),
(303, 'Kamus Biologi', 'Mien A. Rifai', 'Pabelan', '979-459-016-9', 1, 'Ilmu murni', 'tersedia'),
(304, 'Karena Anak Kandung', 'M. Enri', 'Balai Pustaka', '979-407-098-x', 1, 'Kesusasteraan', 'tersedia'),
(305, 'Kasus Misteri Harta Warisan', 'Sir Arthur Conan Doyle', 'Narasi', '978-979-168-388-3', 1, 'Kesusasteraan', 'tersedia'),
(306, 'Kata Bersinonim dan Berantonim', 'Ade Husnul', 'Regina Eka Utama', '978-602-8852-55-5', 1, 'Bahasa', 'tersedia'),
(307, 'Keajaiban Surat Yasin', 'Agus Gustiwang Saputra', 'Sabda Media', '979-1570-10-8', 1, 'Ilmu agama', 'tersedia'),
(308, 'Kejayaan Bangsa di Zaman Kerajaan', 'Endar Wismulyani', 'Cempaka Putih', '979-662-233-7', 1, 'Geografi, biografi dan sejarah', 'tersedia'),
(309, 'Kekuasaan Sering Disalahgunakan', 'Tasirun Sulaiman', 'Erlangga', '979-781-057-7', 1, 'IPS', 'tersedia'),
(310, 'Keliling Dunia \'Jelajah Sains Populer\'', 'Deny Riana', 'Al Maktabah', '978-979-0409-79-8', 1, 'Ilmu pengetahuan umum', 'tersedia'),
(311, 'Kenali Narkoba dan Musuhi Penyalahgunaannya', 'dr. Subagyo Partodiharjo', 'Erlangga', '979-781-600-1', 1, 'Ilmu pengetahuan umum', 'tersedia'),
(312, 'Keniscayaan Pluralitas Budaya Daerah', 'Rusli Lutan', 'Angkasa Bandung', '', 1, 'IPS', 'tersedia'),
(313, 'Kerajaan Nusantara', 'Nur Asiah', 'Mega Indah', '978-602-8489-35-5', 1, 'Geografi, biografi dan sejarah', 'tersedia'),
(314, 'Kerajaan-Kerajaan Islam Di Nusantara', 'M. Hariwijaya, S.S, M.Si', 'Pustaka Insan Madani', '978-979-1409-34-6', 1, 'Geografi, biografi dan sejarah', 'tersedia'),
(315, 'Kerelaan Tuhan Bersama Kerelaan Orangtua', 'Maulana Hafiz \'Abdul Wahid', 'Gunung Djati', '978-979-1362-13-9', 1, 'Ilmu agama', 'tersedia'),
(316, 'Kesehatan Gigi dan Mulut', 'drg. Agus Susanto', 'Sunda kelapa Pustaka', '979-3632-60-5', 1, 'Ilmu terapan dan teknologi', 'tersedia'),
(317, 'Kesenian di Suku-Suku Jawa', 'Rinurbad', 'Gunung Djati', '978-979-1979-69-6', 1, 'Kesenian dan olahraga', 'tersedia'),
(318, 'Keterampilan Proses Sains', 'Shinta Dewi', 'Regina Eka Utama', '978-979-049-301-8', 1, 'Ilmu murni', 'tersedia'),
(319, 'Keterampilan Sepak Bola', 'Clive Gifford', 'Citra Aji Parama', '979-534-401-8', 1, 'Kesenian dan olahraga', 'tersedia'),
(320, 'Ketika Burung Beo Berdakwah', 'Muhammad Saidi', 'Pustaka Insan Madani', '978-979-1409-75-9', 1, 'Kesusasteraan', 'tersedia'),
(321, 'Ketika Cinta Berbuah Surga', 'Habiburrahman El Shirazy', 'Ananda Baika', '979-979-3503-83-6', 1, 'Kesusasteraan', 'tersedia'),
(322, 'Keunikan Masyarakat Indonesia', 'Tim Regina', 'Regina Eka Utama', '978-602-8500-15-9', 1, 'IPS', 'tersedia'),
(323, 'Khalifah Utsman', 'Arief Rizal', 'Jaya Abadi', '978-979-15319-4-8', 1, 'Geografi, biografi dan sejarah', 'tersedia'),
(324, 'Khusyuk Cahaya Kehidupan', 'Salim Bin Idul Hilal', 'Ziyad Visi Media', '979-98406-66-8', 1, 'Ilmu agama', 'tersedia'),
(325, 'Khutbah - Khutbah Pilihan', 'M.K. Chizbulloh', 'Pustaka Amani', '', 1, 'Ilmu agama', 'tersedia'),
(326, 'Kiat Jitu Belajar Bermutu', 'Muniasari, SE', 'Nobel Edumedia', '978-602-8219-55-6', 1, 'Psikologi dan filsafat', 'tersedia'),
(327, 'Kiat Sukses Membuat Proposal', 'Ambang Priyonggo, MA dan Achmad Fanani, SS', 'Diglossia Media', '979-9742-10-41', 1, 'IPS', 'tersedia'),
(328, 'Kiat Sukses Mencari Kerja', 'Antok Tri Prabowo, S.Psi.', 'Macanan Jaya Cemerlang', '979-16361-1-7', 1, 'IPS', 'tersedia'),
(329, 'Kisah - Kisah Anak Teladan', 'M. Rosid Kusnan', 'Cempaka Putih', '978-979-662-398-3', 1, 'Ilmu agama', 'tersedia'),
(330, 'Kisah - Kisah Islami', 'Drs. Shalahuddin Hamid, MA', 'Indimedia', '979-3432-59-6', 1, 'Ilmu agama', 'tersedia'),
(331, 'Kisah - Kisah Keajaiban Mukjizat Rasulallah SAW dan Para Auliya\'', 'Wachied Al Jufry', 'Dua Media', '', 1, 'Ilmu agama', 'tersedia'),
(332, 'Kisah Guru Kami', 'A. Damhoeri', 'Widjaya Jakarta', '', 1, 'Kesusasteraan', 'tersedia'),
(333, 'Kisah Legenda Timun Mas', 'Maulana Ar Rasyid', 'Dua Media', '', 1, 'Kesusasteraan', 'tersedia'),
(334, 'Kisah Para Muslimah Teladan', 'Zayyin Alfi Jihad, S.Fill', 'Pustaka Insan Madani', '978-979-1409-23-0', 1, 'Ilmu agama', 'tersedia'),
(335, 'Kisah Sahabat Nabi', 'Dr. Abdurrahman Ra\'fat Basya', 'Mizan', '', 1, 'Ilmu agama', 'tersedia'),
(336, 'Kisah Salman Al Farisi', 'Tim Gunung Djati', 'Gunung Djati', '978-979-1979-87-0', 1, 'Ilmu agama', 'tersedia'),
(337, 'Kisah-Kisah Akhlak Teladan', 'M. Rosid Kusnan', 'Cempaka Putih', '979-662-398-3', 1, 'Ilmu agama', 'tersedia'),
(338, 'Kisah-Kisah dalam Al-Qur\'an 1', 'Miftah', 'Megah Jaya', '978-602-8382-18-2', 1, 'Ilmu agama', 'tersedia'),
(339, 'Kisah-Kisah dalam Al-Qur\'an 2', 'Miftah', 'Megah Jaya', '978-602-8382-19-', 1, 'Ilmu agama', 'tersedia'),
(340, 'Kisah-Kisah dalam Al-Qur\'an 3', 'Miftah', 'Megah Jaya', '978-602-8382-20-', 1, 'Ilmu agama', 'tersedia'),
(341, 'Kisah-Kisah dalam Al-Qur\'an 4', 'Miftah', 'Megah Jaya', '978-602-8382-21-', 1, 'Ilmu agama', 'tersedia'),
(342, 'Kisah-Kisah dalam Al-Qur\'an 5', 'Miftah', 'Megah Jaya', '978-602-8382-22-', 1, 'Ilmu agama', 'tersedia'),
(343, 'Kitab Undang - Undang Hukum Perdata', 'Soedaryo Soimin, S.H', 'Sinar Grafika', '979-87-67-19-5', 1, 'IPS', 'tersedia'),
(344, 'Kompendium Himpunan Ayat-Ayat Al Qur\'an tentang Botani dan Zoologi', 'Mochtar Naim', 'Hasanah Jakarta', '979-96517-1-9', 1, 'Ilmu agama', 'tersedia'),
(345, 'Koperasi Sebagai Penggerak Perekonomian', 'Karmila, SE', 'Cempaka Putih', '979-662-237-5', 1, 'IPS', 'tersedia'),
(346, 'Kreasi dari Kayu dan Bambu', 'M. Rosyid Kusnan', 'Suka Mitra Kompetensi', '979-1136-53-2', 1, 'Kesenian dan olahraga', 'tersedia'),
(347, 'Kreasi Daur Ulang Membuat Kertas', 'Hanna Paluzi', 'Tiga Serangkai', '978-979-018-126-7', 1, 'Ilmu terapan dan teknologi', 'tersedia'),
(348, 'Kumpulan Cerita Rakyat Nusantara', 'Yudistira Ikranegara', 'Dua Media', '', 1, 'Kesusasteraan', 'tersedia'),
(349, 'Kumpulan Cerita Rakyat Nusantara (legenda, mitos, fabel, epos, dongeng)', 'MB. Rahimsyah', 'Pustaka Agung Harapan', '', 1, 'Kesusasteraan', 'tersedia'),
(350, 'Kumpulan Cerita tentang Bangun Datar', 'Masykur Ali Djafar', 'Regina Eka Utama', '978-602-96799-4-6', 1, 'Ilmu murni', 'tersedia'),
(351, 'Kumpulan Doa untuk Anak', 'Abi Hakim M.', 'Aneka Ilmu', '979-9029-94-5', 1, 'Ilmu agama', 'tersedia'),
(352, 'Kumpulan Doa-Doa dalam Al-Qur\'an', 'Rahmayati', 'Megah Jaya', '978-602-8382-28-1', 1, 'Ilmu agama', 'tersedia'),
(353, 'Kumpulan Hadits tentang Akhlak Tercela', 'Soleh Hidayat', 'Megah Jaya', '978-602-8382-25-0', 1, 'Ilmu agama', 'tersedia'),
(354, 'Kumpulan Zikir dan Doa dalam Hadits', 'Rahmayati', 'Megah Jaya', '978-602-8382-27-4', 1, 'Ilmu agama', 'tersedia'),
(355, 'Kupas Tuntas Matematika ', 'Arif Akhyanto, S.Si', 'Pustaka Widyatama', '978-979-610-186-3', 1, 'Ilmu murni', 'tersedia'),
(356, 'Kupilih Jalan Takwa', 'Ikhwan Fauzi', 'Ananda Baika', '979-979-3114-12-4', 1, 'Ilmu agama', 'tersedia'),
(357, 'Kurban dan Akikah', 'Ahmad Taswin, S.Pd.I', 'Pustaka Insan Madani', '978-979-1409-12-4', 1, 'Ilmu agama', 'tersedia'),
(358, 'Landasan Filsafat dan Teori Pembelajaran Matematika', 'Drs. Turmudi, M.Ed, M.Sc, Ph.D', 'Leuser Cita Pustaka', '978-979-16898-5-4', 1, 'Psikologi dan filsafat', 'tersedia'),
(359, 'Langkah Awal Menuju Ke Olimpiade Matematika 1', 'Wono Setya Budhi', 'Ricardo', '979-98175-0-1', 1, 'Ilmu murni', 'tersedia'),
(360, 'Langkah Awal Menuju Ke Olimpiade Matematika 2', 'Wono Setya Budhi', 'Ricardo', '979-3644-25-7', 1, 'Ilmu murni', 'tersedia'),
(361, 'Langkah Pertama Membuat Siswa Berkonsentrasi', 'Roy Anderson', 'Indeks', '979-683-851-6', 1, 'Psikologi dan filsafat', 'tersedia'),
(362, 'Laut Sebagai Pemersatu Bangsa', 'Adhyaksa Dault', 'Citra Aji Parama', '978-602-8227-45-2', 1, 'Geografi, biografi dan sejarah', 'tersedia'),
(363, 'Layar Terkembang', 'Sutan Takdir Alisjahbana', 'Balai Pustaka', '979-407-065-3', 1, 'Kesusasteraan', 'tersedia'),
(364, 'Leonardo Da Vinci', 'Lin Jui Hwa', 'Gramedia Indonesia', '979-637-134-0', 1, 'Geografi, biografi dan sejarah', 'tersedia'),
(365, 'Lestarri Alamku Sejahtera Hidupku', 'Dadang Juhana', 'Balai Pustaka', '', 1, 'IPS', 'tersedia'),
(366, 'Let\'s Speak English', 'Habib Adnan, S.Pd', 'Era Intermedia', '978-602-8237-35-2', 1, 'Bahasa', 'tersedia'),
(367, 'Like and Dislike', 'Dwi Hastuti', 'Regina Eka Utama', '978-602-8852-74-6', 1, 'Bahasa', 'tersedia'),
(368, 'Lima Masalah Terbesar Sains Yang Belum Terpecahkan', 'Arthuur W. Wiggins - Charles M. Wynn', 'Pakar Raya', '0-471-26808-9', 1, 'Ilmu murni', 'tersedia'),
(369, 'Lingkungan Hidup \'Kerusakan dan Upaya Pelestariannya\'', 'Dian Oky Saktyowati', 'Regina Eka Utama', '978-602-8852-68-5', 1, 'IPS', 'tersedia'),
(370, 'Lingkungan yang Aman dan Tentram', 'Tri Harynto, S.Si', 'Cempaka Putih', '979-662-238-2', 1, 'IPS', 'tersedia'),
(371, 'Mafia Kejahatan', 'Harun Yahya', 'Iqra Insan Press', '979-3545-05-4', 1, 'IPS', 'tersedia'),
(372, 'Mahir Berbahasa Arab 1', 'Drs. H.A. Idhoh Anas, M.A. & Kherul Khakim, S.Pd.I', 'Al-Asri Pekalongan', '978-979-18463-4-9', 1, 'Bahasa', 'tersedia'),
(373, 'Mahir Berbahasa Arab 2', 'Drs. H.A. Idhoh Anas, M.A. & Kherul Khakim, S.Pd.I', 'Al-Asri Pekalongan', '978-979-18463-4-9', 1, 'Bahasa', 'tersedia'),
(374, 'Mahir Berbahasa Arab 3', 'Drs. H.A. Idhoh Anas, M.A. & Kherul Khakim, S.Pd.I', 'Al-Asri Pekalongan', '978-979-18463-4-9', 1, 'Bahasa', 'tersedia'),
(375, 'Mahir Berbahasa Indonesia 1', 'Tim Edukatif', 'Erlangga', '978-602-241-811-5', 1, 'Bahasa', 'tersedia'),
(376, 'Mahir Matematika Melalui Permainan', 'Firmanawaty S', 'Pustaka Tiga Kelana', '979-3235-74-8', 1, 'Ilmu murni', 'tersedia'),
(377, 'Makin Seru Bermain Trigonometri', 'Sri Lestari, S/Pd', 'Era Intermedia', '978-602-8237-23-9', 1, 'Ilmu murni', 'tersedia'),
(378, 'Manajemen Keuangan', 'Drs. E.A.Abd\'rachim', 'Nobel Edumedia', '978-602-8219-56-3', 1, 'IPS', 'tersedia'),
(379, 'Manajemen Pendidikan', 'Tim Pakar Pendidikan UN Malang', 'Universitas Negeri Malang', '979-4955-53-X', 1, 'IPS', 'tersedia'),
(380, 'Manajemen Penelitian Tindakan Kelas', 'Sukidin, Basrowi, dan Suranto', 'Insan Cendekia', '979-9408-33-4', 1, 'IPS', 'tersedia'),
(381, 'Manajemen Produksi', 'Drs. E.A.Abd\'rachim', 'Nobel Edumedia', '978-602-8123-64-8', 1, 'IPS', 'tersedia'),
(382, 'Manajemen Uang Saku', 'R.W. Dodo, S.Pd.I', 'Nobel Edumedia', '978-602-8123-09-9', 1, 'IPS', 'tersedia'),
(383, 'Mari Belajar Kimia 1', 'dra. Indrawati, dkk', 'Artha Rivera', '978-602-8180-06-1', 1, 'Ilmu murni', 'tersedia'),
(384, 'Mari Berenang', 'Nenden', 'Ananda Baika', '978-979-1948-32-6', 1, 'Kesenian dan olahraga', 'tersedia'),
(385, 'Mari Mengenal Museum di Indonesia', 'Rinurbad, dkk', 'Gunung Djati', '978-979-1979-66-5', 1, 'Geografi, biografi dan sejarah', 'tersedia'),
(386, 'Mastering English Grammar', 'Ridwansyah', 'Pustaka Tiga Kelana', '979-24-4846-2', 1, 'Bahasa', 'tersedia'),
(387, 'Mata Yang Enak Dipandang', 'Ahmad Tohari', 'Gramedia Indonesia', '978-602-03-0045-0', 1, 'Kesusasteraan', 'tersedia'),
(388, 'Matematika 3 Pemahaman dan Penerapan Konsep Matematika', 'Rudiwiyono dan Joko Widodo', 'Putra Nugraha Solo', '979-3886-07-3', 1, 'Ilmu murni', 'tersedia'),
(389, 'Matematika dan Kehidupan', 'Sandri Justiana', 'Al Maktabah', '978-979-0409-85-9', 1, 'Ilmu murni', 'tersedia'),
(390, 'Matematika untuk Anak', 'Janice Vancleave\'s', 'Pakar Raya', '0-471-54265-2', 1, 'Ilmu murni', 'tersedia'),
(391, 'Media Pendidikan Biologi Avertebrata', 'Drs. Suhardi, M.Pd', 'Widya Duta Grafika', '979-517-345-6', 1, 'Ilmu murni', 'tersedia'),
(392, 'Melejitkan Daya Ingat', 'Dr. Muhammad as-Saqa\'ied', 'As\'ad Publishing', '979-9846-87-0', 1, 'Psikologi dan filsafat', 'tersedia');
INSERT INTO `buku` (`id`, `judul`, `penulis`, `penerbit`, `ISBN`, `stok`, `kategori`, `status`) VALUES
(393, 'Melejitkan Potensi Otak', 'Muhammad Masrofi', 'Pustaka Insan Madani', '978-979-026-143-3', 1, 'Psikologi dan filsafat', 'tersedia'),
(394, 'Melirij Potensi Desa Menuju Masyarakat Sejatera', 'Dindin Naasrudin', 'Karya Mandiri Pratama', '979-004-047-4', 1, 'IPS', 'tersedia'),
(395, 'Memahami Aqidah \'menuju puncak keimanan\'', 'Dr.Syakir Abdul Jabbar', 'Tiga Dua Surabaya', '', 1, 'Ilmu agama', 'tersedia'),
(396, 'Memahami Asmaul Husna', 'Dawimah', 'Regina Eka Utama', '978-602-8852-35-7', 1, 'Ilmu agama', 'tersedia'),
(397, 'Memahami Hadits tentang Menjaga dan Melestarikan Lingkungan Alam', 'Resti Febriyanti', 'Regina Eka Utama', '978-602-8852-40-1', 1, 'Ilmu agama', 'tersedia'),
(398, 'Memahami Hadts tentang Ciri Iman dan Ibadah yang Diterima Allah', 'Dida Purnama', 'Regina Eka Utama', '978-602-8852-37-1', 1, 'Ilmu agama', 'tersedia'),
(399, 'Memahami Kandungan Al-Lahab dan An-Nashr', 'Fatimah El Zahra', 'Regina Eka Utama', '978-602-8852-38-8', 1, 'Ilmu agama', 'tersedia'),
(400, 'Memahami Musik dan Suara', 'Tim Gunung Djati', 'Gunung Djati', '979-979-2456-67-6', 1, 'Kesenian dan olahraga', 'tersedia'),
(401, 'Memasuki Masa Remaja dengan Akhlak Mulia', 'Yudho Purwoko', 'Gunung Djati', '978-979-1362-05-4', 1, 'Ilmu agama', 'tersedia'),
(402, 'Membagi Waris Menurut Hukum Islam', 'Syamsul Arifin, A.S', 'Musi Perkasa Utama', '979-651-372-2', 1, 'Ilmu agama', 'tersedia'),
(403, 'Membangun Jiwa dan Moral Umat', 'Syaikh Nawawi Al Bantani', 'Al Maktabah', '978-979-049-330-8', 1, 'Ilmu agama', 'tersedia'),
(404, 'Membangun Kembali Jati Diri Bangsa', 'H. Soemarno Soedarsono', 'Gramedia Indonesia', '978-979-27-3602-1', 1, 'IPS', 'tersedia'),
(405, 'Membuahkan Lengkeng dalam Pot', 'Evy Syariefa', 'Penebar Swadaya', '979-489-818-x', 1, 'Ilmu terapan dan teknologi', 'tersedia'),
(406, 'Membuat Cairan Pemutih Pakaian', 'Ajar Permono', 'Pustaka Tiga Kelana', '979-3235-47-0', 1, 'Ilmu terapan dan teknologi', 'tersedia'),
(407, 'Membuat dan Membuahkan Tabulampot 3 in 1', 'Yana Suryana dan Trias Qurnia Dewi', 'Penebar Swadaya', '979-002-015-5', 1, 'Ilmu terapan dan teknologi', 'tersedia'),
(408, 'Membuat Tanaman Buah dalam Pot', 'Redaksi Agromedia', 'AgroMedia Pustaka', '979-006-048-3', 1, 'Ilmu terapan dan teknologi', 'tersedia'),
(409, 'Membuat Tanaman Hias Tampil Unik', 'Heru Prihmantoro - Yovita Hety Indriani', 'Penebar Swadaya', '979-489-487-7', 1, 'Ilmu terapan dan teknologi', 'tersedia'),
(410, 'Membuka Langit', 'M. Yudhie Haryono', 'Intimedia', '979-3256-00-5', 1, 'Kesusasteraan', 'tersedia'),
(411, 'Membumikan Rahmat Allah', 'Ust. Yusuf Mansur', 'Zikrul Hakim', '978-979-26-2273-7', 1, 'Ilmu agama', 'tersedia'),
(412, 'Mempelajari Himpunan', 'Dawig Roosbiyantana', 'Citra Aji Parama', '979-1464-51-2', 1, 'Ilmu murni', 'tersedia'),
(413, 'Menanggulangi Kenakalan Remaja', 'Mujiyono', 'Musi Perkasa Utama', '979-651-403-6', 1, 'Psikologi dan filsafat', 'tersedia'),
(414, 'Menanggulangi Kenakalan Remaja', 'Mujiyono', 'Musi Perkasa Utama', '979-651-403-6', 1, 'Psikologi dan filsafat', 'tersedia'),
(415, 'Menangkal Narkoba dan Kekerasan', 'dr. Lydia Harlina Martono, S.K.M & dr. Satya Joewana, Sp. K.J', 'Balai Pustaka', '979-690-087-4', 1, 'Ilmu pengetahuan umum', 'tersedia'),
(416, 'Mencintaimu Dalam Diam (antologi puisi, flash fiction, cerpen)', 'Zain Annas Muthmainah', 'Dandelion Publisher', '978-623-7803-14-0', 1, 'Kesusasteraan', 'tersedia'),
(417, 'Mendidik Kecerdasan Ukhrawi', 'Drs. Sugeng Ristiyanto, M.Ag', 'Rasail Media', '978-979-1332-45-3', 1, 'Ilmu agama', 'tersedia'),
(418, 'Meneladani 99 Sifat Allah', 'Tim Al Firdaus', 'Tiga Serangkai', '978-979-018-084-0', 1, 'Ilmu agama', 'tersedia'),
(419, 'Menembus Dimensi Ruang dan Waktu', 'Syaiful M. Maghsri', 'Bio Publisher', '979-95081-4-2', 1, 'Ilmu murni', 'tersedia'),
(420, 'Menembus Tirai Kesendirian-Nya', 'Media Zainul Bahri, MA', 'Prenada', '979-3464-26-7', 1, 'Ilmu agama', 'tersedia'),
(421, 'Mengajarkan Al-Qur\'an pada Anak', 'DR. Sa\'ad Riyadh', 'Ziyad Visi Media', '979-98406-63-3', 1, 'Ilmu agama', 'tersedia'),
(422, 'Mengantar Bagaimana Memimpin Sekolah Yang Baik', 'Drs. Soekarto Indrafachrudi', 'Ghalia Indonesia ', '979-450-263-4', 1, 'IPS', 'tersedia'),
(423, 'Mengatasi Kegagalan Berbicara dalam Bahasa Inggris', 'Thursan Hakim', 'Pustaka Tiga Kelana', '979-3235-00-4', 1, 'Bahasa', 'tersedia'),
(424, 'Mengelola Perpustakaan Sekolah', 'Drs. Dian Sinaga, M.Si', 'Kiblat Buku Utama', '979-98606-3-6', 1, 'IPS', 'tersedia'),
(425, 'Mengembangkan RPP, Paikem, EEK, dan Berkarakter', 'Saminanto', 'Rasail Media', '978-979-1332-51-4', 1, 'IPS', 'tersedia'),
(426, 'Mengenal Aneka Museum Nusantara', 'Aep Saefulloh, S.Pd.I', 'Nobel Edumedia', '978-602-8123-05-1', 1, 'Geografi, biografi dan sejarah', 'tersedia'),
(427, 'Mengenal Aqiqah dan Qurban', 'Sopandi', 'Imperial Bhakti Utama', '978-602-8318-27-3', 1, 'Ilmu agama', 'tersedia'),
(428, 'Mengenal Bangun Ruang Sisi Datar', 'Dawig Roosbiyantana', 'Citra Aji Parama', '979-1464-29-1', 1, 'Ilmu murni', 'tersedia'),
(429, 'Mengenal dan Menghayati Hari Besar Islam', 'Gugun El-Guyanie', 'Pustaka Insan Madani', '978-979-1409-29-2', 1, 'Ilmu agama', 'tersedia'),
(430, 'Mengenal Drama Teknik Menulis Naskah Drama', 'Farida Puji P', 'Citra Aji Parama', '979-1464-53-6', 1, 'Kesenian dan olahraga', 'tersedia'),
(431, 'Mengenal Garis dan Sudut', 'Lia Kurniawati', 'Regina Eka Utama', '978-602-8852-12-8', 1, 'Ilmu murni', 'tersedia'),
(432, 'Mengenal Hama dan Penyakit Tumbuhan', 'Nurulita Candra Dewi', 'Intan Pariwara', '979-28-0417-1', 1, 'Ilmu terapan dan teknologi', 'tersedia'),
(433, 'Mengenal Ikan Air Tawar', 'Dadan Ahmad S dan Siti Mulyati', 'Nuansa Citra Grafika', '979-3711-35-3', 1, 'Ilmu murni', 'tersedia'),
(434, 'Mengenal Kecanduan Narkoba & Minuman Keras', 'Drs. Edy Karsono', 'Yrama Widya', '979-543-116-1', 1, 'Ilmu pengetahuan umum', 'tersedia'),
(435, 'Mengenal Listrik', 'Erina Hertanti', 'Regina Eka Utama', '978-602-8852-72-2', 1, 'Ilmu murni', 'tersedia'),
(436, 'Mengenal Malaikat', 'M. Rosid Kusnan', 'Cempaka Putih', '978-979-662-403-4', 1, 'Ilmu agama', 'tersedia'),
(437, 'Mengenal Masyarakat Nelayan', 'Tim Gunung Djati', 'Gunung Djati', '978-979-1979-62-7', 1, 'IPS', 'tersedia'),
(438, 'Mengenal Organisasi Internasional', 'Aep Saefulloh, S.Pd.I', 'Perca', '978-979-1491-97-6', 1, 'IPS', 'tersedia'),
(439, 'Mengenal Organisasi Pelestarian Lingkungan', 'Eni Anjayani', 'Cempaka Putih', '979-662-301-3', 1, 'IPS', 'tersedia'),
(440, 'Mengenal Pengurusan Jenazah', 'Sopandi', 'Imperial Bhakti Utama', '97602-8318-29-7', 1, 'Ilmu agama', 'tersedia'),
(441, 'Mengenal Seni Permainan Sulap', 'Hary Mintareja', 'Al Maktabah', '978-979-0409-88-0', 1, 'Kesenian dan olahraga', 'tersedia'),
(442, 'Mengenal Sistem Ekonomi Islam', 'Aat Hidayat', 'Pustaka Insan Madani', '978-979-026-250-8', 1, 'Ilmu agama', 'tersedia'),
(443, 'Mengenal Tokoh-Tokoh Penemu', 'Vanny Syam', 'Gunung Djati', '978-979-1979-89-4', 1, 'Geografi, biografi dan sejarah', 'tersedia'),
(444, 'Mengenal Zakat Mal', 'Dewi Astuti', 'Imperial Bhakti Utama', '978-602-8318-30-3', 1, 'Ilmu agama', 'tersedia'),
(445, 'Menggali Kemaslahatan', 'Fitri Nisa', 'Prapen Wiyata', '', 1, 'Ilmu agama', 'tersedia'),
(446, 'Menggali Spirit Sumpah Pemuda', 'Muhammad Rifai', 'Cempaka Putih', '979-662-471-3', 1, 'IPS', 'tersedia'),
(447, 'Menggapai Cita-Cita', 'Tuwuh Trisnayadi', 'Pustaka Insan Madani', '978-979-24-9898-1', 1, 'Psikologi dan filsafat', 'tersedia'),
(448, 'Menghormati Orang Tua', 'Redi Nugraha dan Rosani Oktaviani', 'Karya Kita', '979-9282-79-9', 1, 'Ilmu agama', 'tersedia'),
(449, 'Mengikuti Jejak Rosulullah', 'Zaenuri Siroj, Muh. Asnawi', 'Aliansi Belajar Mandiri', '978-602-3168-90-3', 1, 'Ilmu agama', 'tersedia'),
(450, 'Mengolah Air Bersih', 'Tim ABA', 'Ananda Baika', '978-979-1948-39-5', 1, 'Ilmu terapan dan teknologi', 'tersedia'),
(451, 'Menguak Misteri Tubuh Tumbuhan', 'Siti Nurkhayati', 'Intan Pariwara', '979-28-0394-5', 1, 'Ilmu murni', 'tersedia'),
(452, 'Mengungkap Masa Lalu dengan Matematika', 'Janu Ismadi', 'Nobel Edumedia', '978-602-8123-41-9', 1, 'Ilmu murni', 'tersedia'),
(453, 'Menjadi Ghost Writer', 'Edi Warsidi', 'Karsa Mandiri', '979-005-031-3', 1, 'Bahasa', 'tersedia'),
(454, 'Menjadi Guru Efektif', 'Drs. Suparlan, M.Ed', 'Hikayat Publishing', '979-98520-8-5', 1, 'IPS', 'tersedia'),
(455, 'Menjadi Mujahid Sejati', 'DR. Muhammad Sa\'id Ramadhan Al-Buthy', 'Intimedia', '979-3374-09-8', 1, 'Ilmu agama', 'tersedia'),
(456, 'Menjadi Orator Profesiaonal', 'M. Taufiq', 'Citra Aji Parama', '979-1464-56-7', 1, 'Bahasa', 'tersedia'),
(457, 'Menulis Rangkuman dan Sinopsis Buku', 'Y. Budi Artati', 'Intan Pariwara', '979-28-0374-7', 1, 'Bahasa', 'tersedia'),
(458, 'Menyelamatkan Harta Karun Prabu Baka', 'Daniel Agus Maryanto', 'Citra Aji Parama', '979-979-1464-19-2', 1, 'Kesusasteraan', 'tersedia'),
(459, 'Menyingkap Rahasia Penyakit Flu Burung', 'Nurheti Yuliarti', 'Andi Offset', '979-763-55-x', 1, 'Ilmu terapan dan teknologi', 'tersedia'),
(460, 'Merangkak untuk Mencapai Puncak', 'Drs. Widi Purwanto', 'Sinergi Pustaka Indonesia', '979-745-259-x', 1, 'Psikologi dan filsafat', 'tersedia'),
(461, 'Merawat Anggrek yang Cantik', 'Tim ABA', 'Ananda Baika', '978-979-1948-38-8', 1, 'Ilmu terapan dan teknologi', 'tersedia'),
(462, 'Merawat Tanaman Air', 'Lukito Adi Marianto, SP', 'AgroMedia Pustaka', '979-3084-13-8', 1, 'Ilmu terapan dan teknologi', 'tersedia'),
(463, 'Metode Penelitian Tindakan Kelas', 'Prof. Dr. Rochiati Wiriaatmadja', 'Remaja Rosda Karya', '979-962-517-6', 1, 'IPS', 'tersedia'),
(464, 'Misteri Barisan dan Deret Bilangan', 'Nita Ariani', 'Regina Eka Utama', '978-602-8852-02-9', 1, 'Ilmu murni', 'tersedia'),
(465, 'Misteri Ibadah Haji', 'DR. Asy Syaikh Abdur Razaaq Bin Abd Muhsin AlBadr', 'Hikmah Ahlus Sunnah', '979-15367-4-0', 1, 'Ilmu agama', 'tersedia'),
(466, 'Mitos dan Fakta Olahraga & Yoga', 'Erika Lebang', 'Kompas ', '978-979-709-097-7', 1, 'Kesenian dan olahraga', 'tersedia'),
(467, 'Model Masyarakat Madani', 'Dr. Masykur Hakim dan Drs. Tanu Widjaya, M.A', 'Intimedia', '979-3372-96-6', 1, 'IPS', 'tersedia'),
(468, 'Modul Pelatihan Auditor Internal Halal', 'Tim Dirjen Bimas Islam Kemenag RI', 'Dirjen Bimas Islam Kemenag RI', '', 1, 'Ilmu agama', 'tersedia'),
(469, 'More Practise in English \'English Conversation\'', 'Tim Al Maktabah', 'Al Maktabah', '978-979-0409-89-7', 1, 'Bahasa', 'tersedia'),
(470, 'More Practise in English \'How to Write a Letter\'', 'Tim Al Maktabah', 'Al Maktabah', '978-979-0409-90-3', 1, 'Bahasa', 'tersedia'),
(471, 'More Practise in English \'Reading Technique\'', 'Tim Al Maktabah', 'Al Maktabah', '978-979-0409-92-7', 1, 'Bahasa', 'tersedia'),
(472, 'More Practise in English \'Speaking a Debate\'', 'Tim Al Maktabah', 'Al Maktabah', '978-979-0409-8-73', 1, 'Bahasa', 'tersedia'),
(473, 'More Practise in English \'Writing is Easy\'', 'Tim Al Maktabah', 'Al Maktabah', '978-979-0409-91-0', 1, 'Bahasa', 'tersedia'),
(474, 'Muamalam Dalam Islam', 'Dian Awaludin', 'Regina Eka Utama', '978-602-8852-34-0', 1, 'Ilmu agama', 'tersedia'),
(475, 'Mukjizat Ilahi \'Cahaya dan Makna Al Qur\'an\'', 'Syekh Muhammad Ali Ash Shabuni', 'Ananda Baika', '979-9792506-50-0', 1, 'Ilmu agama', 'tersedia'),
(476, 'Muthola\'ah Lil Tholab', 'Ahmad Mahmudi dan Kalimatussa\'diyah', 'Al Maktabah', '978-979-0409-95-8', 1, 'Bahasa', 'tersedia'),
(477, 'Nabi Muhammad SAW Idolaku', 'Khabib Basori', 'Cempaka Putih', '978-979-662-311-2', 1, 'Ilmu agama', 'tersedia'),
(478, 'Nahwu untuk Pemula 1', 'Fathur Rahman', 'Pustaka Insan Madani', '978-979-026-218-8', 1, 'Bahasa', 'tersedia'),
(479, 'Nahwu untuk Pemula 2', 'Fathur Rahman', 'Pustaka Insan Madani', '978-979-026-219-5', 1, 'Bahasa', 'tersedia'),
(480, 'Nahwu untuk Pemula 3', 'Fathur Rahman', 'Pustaka Insan Madani', '978-979-026-220-1', 1, 'Bahasa', 'tersedia'),
(481, 'Nalar Al Quran Cara Terbaik memahami Pesan dasar dalam Kitab Suci', 'M. Yudhie Haryono', 'Intimedia', '979-2478-32-9', 1, 'Ilmu agama', 'tersedia'),
(482, 'Narative versus Recount', 'Amalia Pradini', 'Regina Eka Utama', '978-602-8852-45-6', 1, 'Bahasa', 'tersedia'),
(483, 'Narkoba = Mati', 'Wawan Setiawan', 'Duta Grafika', '978-979-049-296-7', 1, 'Ilmu pengetahuan umum', 'tersedia'),
(484, 'Nasehat Ayah Pada Anak-Anaknya', 'Hamdani', 'Ananda Baika', '978-979-1948-22-7', 1, 'Psikologi dan filsafat', 'tersedia'),
(485, 'Nasihat Ayah Pada Anak-Anaknya', 'Hamdani', 'Ananda Baika', '9780-979-1948-227', 1, 'Psikologi dan filsafat', 'tersedia'),
(486, 'Ngenest (Ngetawain Hidup Ala Ernest)', 'Ernest Prakasa', 'rakbuku.net', '978-602-175-597-6', 1, 'Kesusasteraan', 'tersedia'),
(487, 'Oase Jiwa', 'Kanthongumur', 'Jagad Press', '978-602-60485-0-9', 1, 'Psikologi dan filsafat', 'tersedia'),
(488, 'Olahraga Kegemeranku Atletik', 'Muklis', 'Intan Pariwara', '979-28-0062-3', 1, 'Kesenian dan olahraga', 'tersedia'),
(489, 'Pandai Berhitung dengan Sempoa', 'D.E. Widyastuti', 'Pustaka Tiga Kelana', '979-0386-98-5', 1, 'Ilmu murni', 'tersedia'),
(490, 'Pandai Memahami dan Menulis Cerita Pendek', 'Aminudin', 'Pribumi Mekar', '979-9148-63-4', 1, 'Kesusasteraan', 'tersedia'),
(491, 'Pandangan Hidup Manusia Berdasarkan Ilmu, Iman, Amal, dan Takwa', 'S. Kusomo Pradoto', 'Aneka Ilmu', '978-979-736-884-5', 1, 'Ilmu agama', 'tersedia'),
(492, 'Panduan Belanja dan Konsumsi Halal', 'Anton Apriyantono dan Nurbowo', 'Khairulo Bayaan', '979-9048-46-7', 1, 'Ilmu agama', 'tersedia'),
(493, 'Panduan Cepat Menguasai Microsoft Exel 2003', 'Islandscript', 'Nobel Edumedia', '978-602-8123-47-1', 1, 'Ilmu terapan dan teknologi', 'tersedia'),
(494, 'Panduan Menulis Surat', 'A.Kristiawan Muryanto', 'Citra Aji Parama', '979-1464-58-1', 1, 'Bahasa', 'tersedia'),
(495, 'Panduan Praktis Cetak Sablon', 'Guntur Nusantara, A.Md, Graf', 'Kawan Pustaka', '979-3034-41-6', 1, 'Ilmu terapan dan teknologi', 'tersedia'),
(496, 'Panduan Praktis Shalat-Shalat Sunnah dan Istighosah', 'Ahmad Nawawi', 'Ananda Baika', '978-979-1948-22-7', 1, 'Ilmu agama', 'tersedia'),
(497, 'Paradigma Sukses', 'Brian Tracy', 'Mitra Media', '979-95663-8-x', 1, 'Psikologi dan filsafat', 'tersedia'),
(498, 'Patas Matematika SMP', 'Drs. Sobirin', 'Pustaka Tiga Kelana', '979-1133-59-X', 1, 'Ilmu murni', 'tersedia'),
(499, 'Pedoman Bermain Catur', 'Bey Magethi', 'Pionir Jaya', '979-542-137-9', 1, 'Kesenian dan olahraga', 'tersedia'),
(500, 'Pedoman Lengkap Menulis Surat', 'Adlan Ali dan Tanzili', 'Kawan Pustaka', '979-757-130-0', 1, 'Bahasa', 'tersedia'),
(501, 'Pedoman Pelaksanaan Perpustakaan', 'Soejono Trimo, M.L.S', 'Remaja Rosda Karya', '979-514-068-x', 1, 'IPS', 'tersedia'),
(502, 'Pejuang-Pejuang Ulet di Lereng Sumbing', 'Suprapto HP', 'Balai Pustaka', '979-690-502-7', 1, 'Geografi, biografi dan sejarah', 'tersedia'),
(503, 'Peluang', 'Rahmani Dwi Fajarsih', 'Intan Pariwara', '979-28/-0366-2', 1, 'Ilmu murni', 'tersedia'),
(504, 'Peluang Bisnis Untuk Pelajar', 'Tim Cahaya', 'Nobel Edumedia', '978-602-8219-50-1', 1, 'IPS', 'tersedia'),
(505, 'Pembelajaran Aktif', 'Pat Hollingsworth dan Gina Lewis', 'Indeks', '978-979-683-855-9', 1, 'IPS', 'tersedia'),
(506, 'Pemberian Selain zakat', 'Siti Jubaidah', 'Regina Eka Utama', '978-602-8852-82-1', 1, 'Ilmu agama', 'tersedia'),
(507, 'Pembibitan dan Pembesaran Bullfrog', 'Usni Arie', 'Penebar Swadaya', '979-489-502-4', 1, 'Ilmu terapan dan teknologi', 'tersedia'),
(508, 'Pemimpin yang Andal', 'Chris Harijanto, S.E, M.M', 'Kompetensi Terapan Sinergi Pustaka', '979-1456-01-2', 1, 'Psikologi dan filsafat', 'tersedia'),
(509, 'Pemuda Harapan Bangsa', 'Wahjudi Djaja', 'Cempaka Putih', '979-662-241-2', 1, 'IPS', 'tersedia'),
(510, 'Pencegahan dan Penaggulangan Penyalagunaan Narkoba Berbasis Sekolah', 'dr. Lydia Harlina Martono, S.K.M & dr. Satya Joewana, Sp. K.J', 'Balai Pustaka', '979-690-325-3', 1, 'Ilmu pengetahuan umum', 'tersedia'),
(511, 'Pencucian Alat-alat Gelas di Laboratorium', 'dra. Indrawati, dkk', 'Artha Rivera', '978-602-8180-12-2', 1, 'Ilmu terapan dan teknologi', 'tersedia'),
(512, 'Pendidikan Keteranpilan ', 'Drs. Margono, M.Sn', 'Yudhistira', '979-746-214-5', 1, 'IPS', 'tersedia'),
(513, 'Penelitian Ilmiah untuk Biologi', 'Hendro Kusumo, E.P.M, S.Si', 'Intan Pariwara', '979-28-0381-5', 1, 'Ilmu murni', 'tersedia'),
(514, 'Penerapan Pembelajaran Pada Anak', 'Prof. Dr. Conny R. Semiawan', 'Indeks', '979-683-857-5', 1, 'IPS', 'tersedia'),
(515, 'Pengajaran Gaya Bahasa', 'Prof. Dr. Henry Guntur Tarigan', 'Angkasa Bandung', '978-979-665-599-8', 1, 'Bahasa', 'tersedia'),
(516, 'Pengajaran Morfologi ', 'Prof. Dr. Henry Guntur Tarigan', 'Angkasa Bandung', '978-979-665-605-2', 1, 'Bahasa', 'tersedia'),
(517, 'Pengajaran Remedi Bahasa', 'Prof. Dr. Henry Guntur Tarigan', 'Angkasa Bandung', '978-979-665-608-6', 1, 'Bahasa', 'tersedia'),
(518, 'Pengajaran Remedial \'Teori dan Penerapannya dalam Pembelajaran\'', 'Prof. Dr. Mukhtar, M.Pd dan Dra. Rusmini', 'Nimas Multima', '979-9005-88-4', 1, 'IPS', 'tersedia'),
(519, 'Pengajaran Wacana', 'Prof. Dr. Henry Guntur Tarigan', 'Angkasa Bandung', '978-979-665-613-3', 1, 'Bahasa', 'tersedia'),
(520, 'Pengaruh Mazhab Syafi\'i Di Asia Tenggara', 'Dr. Abdul Hadi Muthohar, M.a', 'Aneka Ilmu', '979-736-371-6', 1, 'Ilmu agama', 'tersedia'),
(521, 'Pengenalan Alat Kimia', 'dra. Indrawati, dkk', 'Artha Rivera', '978-602-8180-12-2', 1, 'Ilmu murni', 'tersedia'),
(522, 'Pengendalian Sosial', 'Juliyanto', 'Regina Eka Utama', '978-602-8852-67-8', 1, 'IPS', 'tersedia'),
(523, 'Pengetahuan Dasar Keislaman \'Terjemahan Kitab Safinatun Najah\'', 'Syaikh Al Alim Al Fadhil Salim bin Sfumair Al Hadromi', 'Al Maktabah', '978-979-0409-31-6', 1, 'Ilmu agama', 'tersedia'),
(524, 'Pengobatan Alternatif', 'Puslitbang Herbal Indonesia', 'Puslitbang Herbal Indonesia', '', 1, 'Ilmu terapan dan teknologi', 'tersedia'),
(525, 'Penuntun Belajar Statistik', 'Drs. Sunarroso dan Ir. Sunarmasto, M.T', 'Era Pustaka Utama', '978-602-8024-03-7', 1, 'Ilmu murni', 'tersedia'),
(526, 'Penyakit yang Ditularkan Melalui Hewan Sekitar', 'drg. Agus Susanto', 'Sunda kelapa Pustaka', '979-3632-69-8', 1, 'Ilmu terapan dan teknologi', 'tersedia'),
(527, 'Peranan Media Pada Masyarakat Desa', 'Maman Suryadi dan Akhmad M', 'Pribumi Mekar', '979-079-9148-70-7', 1, 'IPS', 'tersedia'),
(528, 'Perang Menaklukkan Matematika', 'Drs. Fahrurrozi', 'Nusa Pressindo', '979-25-4983-8', 1, 'Ilmu murni', 'tersedia'),
(529, 'Percakapan Bahasa Arab Tematik untuk Pemula', 'D. Astuti', 'Sandiarta Sukses', '978-602-8147-73-4', 1, 'Bahasa', 'tersedia'),
(530, 'Percobaan Dengan Gaya Gravitasi', 'S. Lela dan wahyu Untara, ST', 'Bengawan Ilmi', '979-979-9108-88-3', 1, 'Ilmu murni', 'tersedia'),
(531, 'Perempuan dan Jilbab', 'Farid L. Ibrahim', 'Mitra Aksara Panaitan', '978-602-8262-62-0', 1, 'Ilmu agama', 'tersedia'),
(532, 'Perencanaan Pembelajaran', 'Abdul Majid', 'Remaja Rosda Karya', '979-692-493-5', 1, 'IPS', 'tersedia'),
(533, 'Peribahasa Indonesia 2', 'Ade Husnul', 'Ananda Baika', '978-979-1948-26-5', 1, 'Bahasa', 'tersedia'),
(534, 'Peristiwa Sastra Melayu Lama', 'Drs. H. Soetarno', 'Widya Duta Grafika', '979-517-047-3', 1, 'Kesusasteraan', 'tersedia'),
(535, 'Perkembangan Islam Pada Masa Abbasiyah', 'H. Khairan M. Arif', 'Regina Eka Utama', '978-602-8852-59-3', 1, 'Geografi, biografi dan sejarah', 'tersedia'),
(536, 'Permainan Bola Basket', 'Keven A. Prusak', 'Citra Aji Parama', '979-1464-78-5', 1, 'Kesenian dan olahraga', 'tersedia'),
(537, 'Pernak-Pernik Batik Cantik', 'Nenden, dkk', 'Ananda Baika', '978-979-1948-20-3', 1, 'Kesenian dan olahraga', 'tersedia'),
(538, 'Persamaan dan Pertidaksamaan Linier', 'R.B. Aryan Soekisno', 'Regina Eka Utama', '978-602-96799-5-3', 1, 'Ilmu murni', 'tersedia'),
(539, 'Personality Questionnaires', 'Mark Parkinson', 'Tiga Serangkai', '979-668-486-1', 1, 'Psikologi dan filsafat', 'tersedia'),
(540, 'Pertempuran Ambarawa', 'A.Soeroto', 'Balai Pustaka', '979-407-113-7', 1, 'Geografi, biografi dan sejarah', 'tersedia'),
(541, 'Pesan-Pesan Untuk Kaum Muda', 'M. Arief Hakim', 'Regina Eka Utama', '978-602-8500-51-7', 1, 'Psikologi dan filsafat', 'tersedia'),
(542, 'Peta \'Jenis Bentuk dan Pemanfaatannya\'', 'Yopi S. Chaniago', 'Regina Eka Utama', '978-602-8852-22-7', 1, 'Geografi, biografi dan sejarah', 'tersedia'),
(543, 'Pidato Berbahasa Arab-Inggris-Indonesia', 'Umar Faruq-Zainu Ridha-Fanani-Thayyibah', 'Pustaka Media', '', 1, 'Bahasa', 'tersedia'),
(544, 'Pinjam Meminjam Dalam Islam', 'Reza Azhana', 'Pustaka Insan Madani', '979-0262-15-9', 1, 'Ilmu agama', 'tersedia'),
(545, 'Pintar Berbahasa Indonesia untuk kelas IX', 'Siti Muryati, dkk', 'Bengawan Ilmi', '979-9108-18-7', 1, 'Bahasa', 'tersedia'),
(546, 'Pintar Kosa Kata Arab 1', 'Arief Banufattah dan Khuwaidim Ashi', 'Pustaka Insan Madani', '978-979-0126-224-9', 1, 'Bahasa', 'tersedia'),
(547, 'Pintar Kosa Kata Arab 2', 'Arief Banufattah dan Khuwaidim Ashi', 'Pustaka Insan Madani', '978-979-0126-226-3', 1, 'Bahasa', 'tersedia'),
(548, 'Pintar Kosa Kata Arab 3', 'Arief Banufattah dan Khuwaidim Ashi', 'Pustaka Insan Madani', '978-979-0126-227-0', 1, 'Bahasa', 'tersedia'),
(549, 'Pintar Mengenal Seni dan Budaya 34 Propinsi Indonesia', 'Trifia Ikra Negara', 'Dua Media', '', 1, 'Kesenian dan olahraga', 'tersedia'),
(550, 'Pintar Meracik Sendiri Ramuan Herbal untuk Penyakit', 'Deni Damayanti', 'Araska', '978-602-7934-11-5', 1, 'Ilmu terapan dan teknologi', 'tersedia'),
(551, 'Polite Talk', 'Linda Daniati Melinda dan Teti Sumarni', 'Regina Eka Utama', '978-602-8852-49-4', 1, 'Bahasa', 'tersedia'),
(552, 'Politik NU dan Era Demokrasi Gus Dur', 'dr. H. Saleh Aldjufri', 'LPLI Surabaya', '', 1, 'IPS', 'tersedia'),
(553, 'Procedure and Report', 'Eko', 'Regina Eka Utama', '978-602-8852-76-0', 1, 'Bahasa', 'tersedia'),
(554, 'Produksi dalam Islam', 'Rustam Effendi', 'Magistra Insania Press', '979-97447-0-9', 1, 'Ilmu agama', 'tersedia'),
(555, 'Proyek-Proyek Astronomi', 'Janice Vancleave\'s', 'Pakar Raya', '0-41-32816-2', 1, 'Ilmu murni', 'tersedia'),
(556, 'Puasa', 'Cipto Sembodo, S.Ag, M.A', 'Pustaka Insan Madani', '978-979-1409-08-7', 1, 'Ilmu agama', 'tersedia'),
(557, 'Public Speaking', 'Helena Olii', 'Indeks', '979-683-826-5', 1, 'Bahasa', 'tersedia'),
(558, 'Ragam Kalimat Nonsastra', 'Fajar Rachmawati', 'Citra Aji Parama', '979-1464-55-0', 1, 'Bahasa', 'tersedia'),
(559, 'Rahasia Al-Fatihah', 'Shalih Bin Abdul Aziz Bn Muhammad Bn Alu Syeikh', 'Ziyad Visi Media', '979-98406-01-7', 1, 'Ilmu agama', 'tersedia'),
(560, 'Rahasia Amalan Para Kyai', 'Moch. Hasyim Toha, Shibti Hasbulah', 'Amelia Surabaya', '', 1, 'Ilmu agama', 'tersedia'),
(561, 'Rahasia dan Hikmah Dibalik Ibadah Sholat', 'Syeikh Ibnul Qayyim Al-Jauziyyah', 'Ziyad Visi Media', '979-98406-82-x', 1, 'Ilmu agama', 'tersedia'),
(562, 'Relasi dan Fungsi', 'R.B. Aryan Soekisno', 'Regina Eka Utama', '978-602-8852-11-1', 1, 'Ilmu murni', 'tersedia'),
(563, 'Remaja Membangun Kepribadian', 'Anna Widyartini', 'Nobel Edumedia', '978-602-8123-35-8', 1, 'Psikologi dan filsafat', 'tersedia'),
(564, 'Remaja Modern \'unggul dalam ilmu - anggun dalam akhlak\'', 'Dewi Mulyani & Roni Tabroni', 'Sidqah Semesta', '978-979-16656-2-9', 1, 'Ilmu agama', 'tersedia'),
(565, 'Renungan Perjalanan', 'Bambang Joko Susilo', 'Cempaka Putih', '978-979-662-273-3', 1, 'Ilmu agama', 'tersedia'),
(566, 'Riba Dalam Islam', 'M. Alaika Salamulloh', 'Pustaka Insan Madani', '979-0262-16-7', 1, 'Ilmu agama', 'tersedia'),
(567, 'Risalah Dzikir & Do\'a', 'Prof. Dr. H. Ismail Nawawi, M.Si', 'Karya Agung Surabaya', '978-979-1387-09-5', 1, 'Ilmu agama', 'tersedia'),
(568, 'Risalah Ramadhan', 'Ahmad Nawawi', 'Ananda Baika', '978-979-1948-24-1', 1, 'Ilmu agama', 'tersedia'),
(569, 'Riwayat Hidup Perawi Hadits', 'Miftah', 'Megah Jaya', '978-602-8382-16-8', 1, 'Ilmu agama', 'tersedia'),
(570, 'Robert Anak Surapati', 'Abdoel Muis', 'Balai Pustaka', '979-407-110-2', 1, 'kesusasteraan', 'tersedia'),
(571, 'Sahabat Penghafal Al-Qur\'an', 'Miftah', 'Megah Jaya', '978-602-8382-17-5', 1, 'Ilmu agama', 'tersedia'),
(572, 'Sahabat Pintarku Belajar Trigonometri', 'Muslikhah, S.Pd', 'Era Pustaka Utama', '978-602-8024-02-0', 1, 'Ilmu murni', 'tersedia'),
(573, 'Salah Asuhan', 'Abdoel Muis', 'Balai Pustaka', '979-407-064-5', 1, 'Kesusasteraan', 'tersedia'),
(574, 'Salah Pilih', 'Nur St. Iskandar', 'Balai Pustaka', '979-407-178-1', 1, 'Kesusasteraan', 'tersedia'),
(575, 'Sanggar Negeriku', 'Drs. Suhari', 'Balai Pustaka', '979-407-714-3', 1, 'Kesusasteraan', 'tersedia'),
(576, 'Sangkuriang Sakti (cerita rakyat nusantara)', 'Yudhistira Ikranegara', 'Serba Jaya Surabaya', '', 1, 'Kesusasteraan', 'tersedia'),
(577, 'Sastra Sufistik', 'Bani Sudardi', 'Tiga Serangkai', '979-668-170-2', 1, 'Kesusasteraan', 'tersedia'),
(578, 'Sastrawan Angkatan 20-30an dan Karya-Karyanya', 'Ade Husnul dan Muhammad Ihsan Nugraha', 'Regina Eka Utama', '978-602-96799-2-2', 1, 'Kesusasteraan', 'tersedia'),
(579, 'Sastrawan Bicara Siswa Bertanya 2013', 'Ade Suryono', 'Horizon', '978-602-8168-18-2', 1, 'Kesusasteraan', 'tersedia'),
(580, 'Sastrawan Bicara Siswa Bertanya 2013', 'Ade Suryono', 'Horizon', '978-602-8168-18-2', 1, 'Kesusasteraan', 'tersedia'),
(581, 'Satuan dan Pengukuran', 'Sihabul Milla, dkk', 'Artha Rivera', '978-602-8180-24-5', 1, 'Ilmu murni', 'tersedia'),
(582, 'Sebuah Pengabdian', 'Nana Rustandie', 'Pustaka Agung Jakarta', '', 1, 'kesusasteraan', 'tersedia'),
(583, 'Secercah Tinta', 'KH. Al Habib Muhammad Luthfi Bin Yahya', 'Menara Publisher', '978-602-18230-0-2', 1, 'kesusasteraan', 'tersedia'),
(584, 'Sejarah Cabang-Cabang Olahraga', 'Komunitas Dian Aksara', 'Kiara Alifiani', '978-602-8169-20-2', 1, 'Kesenian dan olahraga', 'tersedia'),
(585, 'Sejarah Dunia Untuk Anak Pintar', 'John Farndon', 'Platinum', '979-24-0583', 1, 'Geografi, biografi dan sejarah', 'tersedia'),
(586, 'Sejarah Hukum Dan Konstitusi di Indonesia', 'Fidelara', 'Almadelta Selaras', '978-602-8257-56-5', 1, 'Geografi, biografi dan sejarah', 'tersedia'),
(587, 'Sejarah Lengkap Pahlawan Indonesia', 'Ikranegara', 'Lingkar Media', '', 1, 'Geografi, biografi dan sejarah', 'tersedia'),
(588, 'Sejarah Tradisi Islam di Nusantara', 'Edi Sulistio', 'Regina Eka Utama', '978-602-8852-39-5', 1, 'Geografi, biografi dan sejarah', 'tersedia'),
(589, 'Selayang Pandang Jawa Tengah', 'Giyarto', 'Intan Pariwara', '979-28-0075-3', 1, 'Geografi, biografi dan sejarah', 'tersedia'),
(590, 'Sengsara Membawa Nikmat', 'Tulis St.Sati', 'Balai Pustaka', '979-407-360-1', 1, 'kesusasteraan', 'tersedia'),
(591, 'Seni Budaya untuk SMP/MTs Kelas VII', 'Tim Abdi Guru', 'Erlangga', '978-602-434-282-1', 1, 'Kesenian dan olahraga', 'tersedia'),
(592, 'Seni di Tatar Sunda', 'Tim Gunung Djati', 'Gunung Djati', '978-979-1979-65-8', 1, 'Kesenian dan olahraga', 'tersedia'),
(593, 'Seni Mengajar Matematika', 'Andri Saleh', 'Regina Eka Utama', '978-979-049-299-8', 1, 'Ilmu murni', 'tersedia'),
(594, 'Seni Menjahit', 'Mustamirah, S.Pd', 'Era Pustaka Utama', '978-602-8024-78-5', 1, 'Kesenian dan olahraga', 'tersedia'),
(595, 'Seni Pahat Nusantara', 'Yenni Patriani Yakub', 'Regina Eka Utama', '978-602-8852-62-3', 1, 'Kesenian dan olahraga', 'tersedia'),
(596, 'Senyum Karyamin', 'Ahmad Tohari', 'Gramedia Indonesia', '979-403-603-x', 1, 'kesusasteraan', 'tersedia'),
(597, 'Sepanjang Hari Bersama Rasulullah SAW', 'Prof. Dr. H. Abu Su\'ud', 'Aneka Ilmu', '979-9029-98-8', 1, 'Ilmu agama', 'tersedia'),
(598, 'Seputar Alat Kesehatan', 'A. Imantoro', 'Sinar Cemerlang Abadi', '978-979-1496-65-4', 1, 'Ilmu terapan dan teknologi', 'tersedia'),
(599, 'Seri Bereksperimen Gaya', 'Yopi Sartika', 'Ananda Baika', '978-979-1948-27-2', 1, 'IImu murni', 'tersedia'),
(600, 'Seri Keajaiaban Hewan \"Allah Menciptakan Unta\"', 'Nuniek Avianti Agus', 'Regina Eka Utama', '978-979-049-310-0', 1, 'Ilmu agama', 'tersedia'),
(601, 'Seri Mari Bereksperimen \'Jeruk, Lemon, dan Telur\'', 'Yopi Sartika', 'Ananda Baika', '978-979-1948-28-9', 1, 'Ilmu murni', 'tersedia'),
(602, 'Seri Para Sabahat nabi (Abdullah bin Umar)', 'Nur Hayati Setiawan', 'Titian Ilmu', '978-979-1304-12-2', 1, 'Geografi, biografi dan sejarah', 'tersedia'),
(603, 'Seri Para Sahabat Nabi (Abdullah Ibnu Rawahah)', 'A. Setiawan', 'Titian Ilmu', '978-979-9012-94-4', 1, 'Geografi, biografi dan sejarah', 'tersedia'),
(604, 'Seri Para Sahabat Nabi (Jafar Bin Abi Thalib)', 'Astry Islam', 'Titian Ilmu', '979-979-1304-04-7', 1, 'Geografi, biografi dan sejarah', 'tersedia'),
(605, 'Seri Para Sahabat Nabi (Zaid Bin Haritsah)', 'Dinar Islam', 'Titian Ilmu', '978-979-1304-09-2', 1, 'Geografi, biografi dan sejarah', 'tersedia'),
(606, 'Shaum Best of The Best', 'KH. Abdullah Gymnastiar', 'MQS Publishing', '979-979-9968-02-8', 1, 'Ilmu agama', 'tersedia'),
(607, 'Si Jahat Narkoba', 'Erni Martini', 'Gunung Djati', '978-979-049-291-2', 1, 'Ilmu pengetahuan umum', 'tersedia'),
(608, 'Siaga Mula', 'Drs. Idik Sulaiman', 'Ananda Baika', '978-979-1948-41-8', 1, 'Ilmu pengetahuan umum', 'tersedia'),
(609, 'Siapakah Wolfgang Amadeus Mozart?', 'Yuna Zeldis McDonogh', 'Gramedia Indonesia', '979-732-418-6', 1, 'Geografi, biografi dan sejarah', 'tersedia'),
(610, 'Sifat Sholat Nabi SAW dan Dzikir-Dzikir Pilihan', 'Syaikh Muhammad Bin Shalih Utsaimin', 'Pustaka Al Kautsar', '', 1, 'Ilmu agama', 'tersedia'),
(611, 'Sistem Ekskresi Manusia', 'Zulfiani', 'Regina Eka Utama', '978-602-8852-44-9', 1, 'Ilmu agama', 'tersedia'),
(612, 'Sistem Pendidikan Nasional \'Peraturan Pelaksaannya 1990\'', 'Kemendikbud RI', 'Media Wiyata', '', 1, 'IPS', 'tersedia'),
(613, 'Sistem Pernapasan Manusia', 'Zulfiani', 'Regina Eka Utama', '978-602-8852-71-5', 1, 'Ilmu murni', 'tersedia'),
(614, 'Soal Matematika Sulit. Siapa Takut?', 'Drs. Trinugroho', 'Adigama Sentosa', '979-760-491-8', 1, 'Ilmu murni', 'tersedia'),
(615, 'Spiritual Teaching', 'Abdullah Munir', 'Pustaka Insan Madani', '979-24-9866-4', 1, 'Ilmu agama', 'tersedia'),
(616, 'Standar Penilaian di Kelas', 'Tim Direktorat Pendidikan Madrasah Kemenag RI', 'Direktorat Penmad Kemenag RI', '', 1, 'IPS', 'tersedia'),
(617, 'Statistika itu Asyik!', 'Dewi Noviyanti Sari', 'Regina Eka Utama', '978-602-8852-08-1', 1, 'Ilmu murni', 'tersedia'),
(618, 'Strategi Pendidikan Anak', 'Drs. Slamet Suyanto, M.Ed', 'Hikayat Publishing', '978-979-26-0127-5', 1, 'IPS', 'tersedia'),
(619, 'Suara Mimbar (Khutbah Jum\'at)', 'Drs. KH. Mustaghfiri Asror', 'Aneka Ilmu', '979-736-376-7', 1, 'Ilmu agama', 'tersedia'),
(620, 'Sudah Benarkah Tulisanku?', 'Fajar Rachmawati', 'Citra Aji Parama', '979-1464-42-0', 1, 'Bahasa', 'tersedia'),
(621, 'Sudut dan Besarnya', 'Dewi Marsiyah', 'Intan Pariwara', '979-28-0369-3', 1, 'Ilmu murni', 'tersedia'),
(622, 'Sukses Berwawancara', 'Farida Puji P', 'Citra Aji Parama', '979-1464-40-6', 1, 'Psikologi dan filsafat', 'tersedia'),
(623, 'Sukses Membuat Kompos dari Sampah', 'Sofian', 'AgroMedia Pustaka', '979-006-016-5', 1, 'Ilmu terapan dan teknologi', 'tersedia'),
(624, 'Sukses Menanam Durian dalam Pot', 'Tim Best Book', 'Lily Publisher', '978-979-29-0602-8', 1, 'Ilmu terapan dan teknologi', 'tersedia'),
(625, 'Sukses Menguasai Bahasa Inggris Tanpa Guru', 'Nasim Halim', 'Pustaka Tiga Kelana', '', 1, 'Bahasa', 'tersedia'),
(626, 'Suku Dayak', 'Djumri Obeng', 'Balai Pustaka', '979-407-356-3', 1, 'Geografi, biografi dan sejarah', 'tersedia'),
(627, 'Suku-Suku Bangsa di Dunia', 'Inne Elianti Noer', 'Gunung Djati', '978-979-049-334-6', 1, 'Geografi, biografi dan sejarah', 'tersedia'),
(628, 'Sulawesi Berdarah', 'Saadi AS.', 'Balai Pustaka', '979-690-495-0', 1, 'Geografi, biografi dan sejarah', 'tersedia'),
(629, 'Sunnah - Sunnah Pilihan', 'Majelis Tertinggi Urusan Keislaman Mesir', 'Angkasa Bandung', '979-404-190-4', 1, 'Ilmu agama', 'tersedia'),
(630, 'Super Teacher', 'Abdul Rahmat, S.Sos, S,Pd, M.Pd', 'MQS Publishing', '978-979-3373-22-5', 1, 'IPS', 'tersedia'),
(631, 'Surat - Menyurat', 'Uti Darmawati', 'Kompetensi Terapan Sinergi Pustaka', '979-1456-05-0', 1, 'Bahasa', 'tersedia'),
(632, 'Syair Lautan Jilbab', 'Emha Ainun Najib', 'Yayasan Al Muhammady', '', 1, 'kesusasteraan', 'tersedia'),
(633, 'Tabel Lengkap Matematika', 'Osdirwan Osman', 'Pustaka Tiga Kelana', '979-1133-24-7', 1, 'Ilmu murni', 'tersedia'),
(634, 'Taharah', 'Ahmad Sidik, Lc', 'Pustaka Insan Madani', '978-979-1409-11-7', 1, 'Ilmu agama', 'tersedia'),
(635, 'Taktik dan Strategi Pembelajaran Matematika', 'Drs. Turmudi, M.Ed, M.Sc, Ph.D', 'Leuser Cita Pustaka', '978-979-16898-8-5', 1, 'Ilmu murni', 'tersedia'),
(636, 'Tanaman Buah dalam Pot Berbuah Lebat', 'Redaksi Agromedia', 'AgroMedia Pustaka', '979-006-048-3', 1, 'Ilmu terapan dan teknologi', 'tersedia'),
(637, 'Tanya Jawab Hukum Islam', 'Muhammad Lukman, S.H.I', 'Pustaka Insan Madani', '978-979-1409-31-5', 1, 'Ilmu agama', 'tersedia'),
(638, 'Tanya Jawab Lengkap \'Mutiara Ibadah\'', 'Mastur Fadli AS dan Muhammad Iqbal', 'Ladang Pustaka Intimedia', '979-3358-17-3', 1, 'Ilmu agama', 'tersedia'),
(639, 'Tas Cantik dari Kain', 'Eka Yunita', 'Puspa Swara', '979-3567-26-2', 1, 'Kesenian dan olahraga', 'tersedia'),
(640, 'Tata Bahasa Arab Ilmu Tentang Asal Kata \"Nadhan Al-Maqsud\"', 'Syekh Muhammad \'Alisy', 'Al Maktabah', '978-979-049-317-9', 1, 'Bahasa', 'tersedia'),
(641, 'Tata Cara Khotbah Jum\'at', 'Muhammad Zaki', 'Mitra Aksara Panaitan', '978-602-8262-63-7', 1, 'Ilmu agama', 'tersedia'),
(642, 'Tata Cara Merawat Jenazah', 'Muhammad AS', 'Pustaka Insan Madani', '978-979-1409-18-6', 1, 'Ilmu agama', 'tersedia'),
(643, 'Tata Krama \'MembangunKeselamatan Bersama\'', 'Drs. Asudharto, M.A - M.A. Sudi Yatmana, B.A', 'Media Wiyata', '', 1, 'Psikologi dan filsafat', 'tersedia'),
(644, 'Teater Tradisional Nusantara', 'Rinurbad', 'Gunung Djati', '978-979-1979-70-2', 1, 'Kesenian dan olahraga', 'tersedia'),
(645, 'Tegarnya Sentuhan Kemanusiaan', 'Ginda RH', 'Mitra Aksara Panaitan', '', 1, 'Psikologi dan filsafat', 'tersedia'),
(646, 'Teknik Mendirikan Organisasi', 'H. Engkum Damini', 'Musi Perkasa Utama', '979-651-268-8', 1, 'IPS', 'tersedia'),
(647, 'Tempat-Tempat Bersejarah di Tanah Haram', 'Barmin', 'Tiga Serangkai', '978-979-045-543-6', 1, 'Geografi, biografi dan sejarah', 'tersedia'),
(648, 'Tenses  ', 'Walidi, S.Pd', 'Intan Sejati', '978-979-1464-15-4', 1, 'Bahasa', 'tersedia'),
(649, 'Tenses in Use', 'Drs. Nanan Suryana, S.Pd. M.Eng', 'Nobel Edumedia', '978-602-8219-49-5', 1, 'Bahasa', 'tersedia'),
(650, 'Terampil Berbahasa Arab', 'Zuhri M. Toha, S.Th.I', 'Pustaka Insan Madani', '978-979-1409-20-9', 1, 'Bahasa', 'tersedia'),
(651, 'Terampil Berbahasa Inggris', 'Ule Sulistyo, S.IP dan Diah Sumastuti', 'Citra Aji Parama', '978-979-1464-13-0', 1, 'Bahasa', 'tersedia'),
(652, 'Terampil Berbicara Di Depan Umum', 'E. Kosasih', 'Nobel Edumedia', '978-602-8219-54-9', 1, 'Bahasa', 'tersedia'),
(653, 'Terampil Bicara di Depan Umum', 'E. Kosasih', 'Nobel Edumedia', '978-602-8219-54-9', 1, 'Bahasa', 'tersedia'),
(654, 'Terampil Membaca', 'Y. Budi Artati', 'Intan Pariwara', '979-28-0233-7', 1, 'Bahasa', 'tersedia'),
(655, 'Terjemahan Matan Al-Jurumiyyah', 'Abu Abdillah Muhammad B Muhammad Ash-Shanhaji', 'Aliansi Belajar Mandiri \'ALBAMA\'', '978-602-316-893-4', 1, 'Bahasa', 'tersedia'),
(656, 'Terjemahan Ta\'lim Al Muta\'alim \'Kajian tentang Akhlak\'', 'Imam Burhan Al Islami', 'Megah Jaya', '978-602-838-232-8', 1, 'Ilmu agama', 'tersedia'),
(657, 'Teroris Hanya Takluk Oleh Cinta', 'Harun Yahya', 'Iqra Insan Press', '979-3545-08-9', 1, 'Ilmu agama', 'tersedia'),
(658, 'Test IQ Anda melalui Matematika', 'El Widra', 'Titik Terang Jakarta', '979-15570-1-2', 1, 'Psikologi dan filsafat', 'tersedia'),
(659, 'Thaharah dan Sholat bagi Musafir', 'Hidayat', 'Imperial Bhakti Utama', '978-602-831-832-7', 1, 'Ilmu agama', 'tersedia'),
(660, 'Thaharah dan Sholat bagi Orang sakit', 'Hidayat', 'Imperial Bhakti Utama', '978-602-831-833-4', 1, 'Geografi, biografi dan sejarah', 'tersedia'),
(661, 'The Scientist Seri Para Ilmuwan Besar Periode 1412 M - 1662 M', 'Andri Saleh', 'Regina Eka Utama', '978-979-1948-77-7', 1, 'Geografi, biografi dan sejarah', 'tersedia'),
(662, 'The Scientist Seri Para Ilmuwan Besar Periode 1629 M - 1872 M', 'Andri Saleh', 'Regina Eka Utama', '978-979-1948-78-4', 1, 'Geografi, biografi dan sejarah', 'tersedia'),
(663, 'The Scientist Seri Para Ilmuwan Besar Periode 1737 M - sekarang', 'Andri Saleh', 'Regina Eka Utama', '978-979-1948-79-1', 1, 'Geografi, biografi dan sejarah', 'tersedia'),
(664, 'The Scientist Seri Para Ilmuwan Besar Periode 620 M - 901 M', 'Andri Saleh', 'Regina Eka Utama', '978-979-1948-75-3', 1, 'Geografi, biografi dan sejarah', 'tersedia'),
(665, 'The Scientist Seri Para Ilmuwan Besar Periode 858 M - 1321 M', 'Andri Saleh', 'Regina Eka Utama', '978-979-1948-76-0', 1, 'Geografi, biografi dan sejarah', 'tersedia'),
(666, 'The Trick of Mastering English', 'Benny Ciptarja', 'Set Aji Surakarta', '979-760-450-0', 1, 'Bahasa', 'tersedia'),
(667, 'Tini dan Asih Berwiraswasta', 'Suwardono', 'Purnama Elok', '979-9133-77-7', 1, 'IPS', 'tersedia'),
(668, 'Tokoh-Tokoh Wanita Dunia', 'Haryoso', 'Gunung Djati', '978-979-1979-91-7', 1, 'Geografi, biografi dan sejarah', 'tersedia'),
(669, 'Tombo Ati \'mengasah dan menjernihkan qolbu\'', 'Abdurrahman Idrus Lasyarie', 'Lumbung Insani', '', 1, 'Ilmu agama', 'tersedia'),
(670, 'Trigonometri Ceria', 'Drs. Jumbadi, M.Pd', 'Era Intermedia', '978-602-8237-24-6', 1, 'Ilmu murni', 'tersedia'),
(671, 'Trik Corel Photo Paint', 'Ian Chandra K.', 'Elex Media Komputindo', '979-20-1391-1', 1, 'Ilmu terapan dan teknologi', 'tersedia'),
(672, 'Trik dan Tip Berhitung Yang Lebih Cepat', 'Edward H. Julius', 'Pakar Raya', '0-471-12258-6', 1, 'Ilmu murni', 'tersedia'),
(673, 'Tuntunan Shalat Seperti Nabi SAW', 'Dr. KH. M. Sholeh Qosim dan A. Afif Amrullah, M.EI', 'Muara Progresif Surabaya', '978-602-14738-3-2', 1, 'Ilmu agama', 'tersedia'),
(674, 'Understanding English Text Genres', 'Drs. Suparman, S.S, M.Hum - Sri Hartatik, S.Pd', 'Era Intermedia', '978-602-8237-34-5', 1, 'Bahasa', 'tersedia'),
(675, 'Undersyanding Halal Food and Fallacies Fact', 'Ahmad H. Sakr, Ph.D', 'Foundation for Islamic Knowledge', '0-911119-76-0', 1, 'Ilmu agama', 'tersedia'),
(676, 'Urgensi Tazkiyatun Nafs', 'DR. Ahmad Satori Ismail, MA', 'Iqra Insan Press', '979-3435-11-9', 1, 'Ilmu agama', 'tersedia'),
(677, 'Usaha Kesehatan Sekolah', 'Drs. Purnomo Ananto, MM', 'Yaama Widya', '979-543-486-1', 1, 'Ilmu terapan dan teknologi', 'tersedia'),
(678, 'Ushul Fiqh', 'Drs. Safiudain Shidik, M.Ag', 'Intimedia', '979-3372-92-3', 1, 'Ilmu agama', 'tersedia'),
(679, 'Ushul Fiqh', 'Drs. Safiudin Shidik, M.Ag', 'Inti Media', '979-3372-92-3', 1, 'Ilmu agama', 'tersedia'),
(680, 'Utang Piuatang Dalam Islam', 'M. Alaika Salamulloh', 'Pustaka Insan Madani', '979-0262-14-0', 1, 'Ilmu agama', 'tersedia'),
(681, 'Wahai Generasi Muda, Apakah Tugasmu?', 'Dra. Hurijah Ruba\'i', 'Balai Pustaka', '979-407-823-9', 1, 'IPS', 'tersedia'),
(682, 'Waktu Nayla', 'Kenedi Nurhan', 'Kompas', '979-709-079-5', 1, 'kesusasteraan', 'tersedia'),
(683, 'Walet', 'H. Djana', 'Gramedia Indonesia', '979-732-750-7', 1, 'Ilmu terapan dan teknologi', 'tersedia'),
(684, 'Wali Songo dan Siar Islam di Tanah Jawa', 'Tim Gunung Djati', 'Gunung Djati', '978-979-1979-81-8', 1, 'Geografi, biografi dan sejarah', 'tersedia'),
(685, 'Wawasan Kurikulum Anti Korupsi', 'Tim Direktorat Pendidikan Madrasah Kemenag RI', 'Direktorat Penmad Kemenag RI', '', 1, 'IPS', 'tersedia'),
(686, 'Wawasan Nusantara', 'Yudi Suparyanto', 'Cempaka Putih', '978-979-662-390-7', 1, 'Geografi, biografi dan sejarah', 'tersedia'),
(687, 'Wawasan Pendidikan Karakter dalam Islam', 'Tim Direktorat Pendidikan Madrasah Kemenag RI', 'Direktorat Penmad Kemenag RI', '', 1, 'Ilmu agama', 'tersedia'),
(688, 'Word Vocabulary ', 'Collier Macmillan ', 'Collier Macmillan Int, Inc New York', '', 1, 'Bahasa', 'tersedia'),
(689, 'Writing Genres in English', 'Ahmad Thommy H, S.S', 'Era Pustaka Utama', '978-602-8024-11-2', 1, 'Bahasa', 'tersedia'),
(690, 'Yuk Berkreasi dengan Coreldraw', 'Jasmadi, dkk', 'Elex Media Komputindo', '979-20-8165-8', 1, 'Ilmu terapan dan teknologi', 'tersedia'),
(691, 'Yuk Berkreasi dengan Micosoft Word', 'Jasmadi, dkk', 'Elex Media Komputindo', '979-20-9483-0', 1, 'Ilmu terapan dan teknologi', 'tersedia'),
(692, 'Zakat', 'Mamluatul Maghfiroh, SS', 'Pustaka Insan Madani', '978-979-1409-09-4', 1, 'Ilmu agama', 'tersedia'),
(693, 'Zat dan Wujudnya', 'Intan Maharani', 'Citra Aji Parama', '979-1464-59-8', 1, 'Ilmu murni', 'tersedia'),
(694, 'Aswaja Lahir Batin', 'Ibnu Athoillah dan Musta\'in', 'Lirboyo Press', '978-602-1207-33-8', 1, 'Ilmu agama', 'tersedia'),
(695, 'Mengenal Sistem Komputer Masa Kini', 'Herwindo, ST dan Ali Akbar, ST', 'Yrama Widya', '979-543-384-2', 1, 'Ilmu terapan dan teknologi', 'tersedia'),
(696, 'Microsoft Office Enterprise 2007', 'A. Taufiq Hidayatullah', 'Indah Surabaya', '', 1, 'Ilmu terapan dan teknologi', 'tersedia'),
(697, 'Kupas Tuntas Virus Komputer', 'Musonif dan Setria', 'Nobel Edumedia', '978-602-8219-51-8', 1, 'Ilmu terapan dan teknologi', 'tersedia'),
(698, '120 menit Membuat Website Sekolah', 'Alan Ridwan Maulana, S.Si, dkk', 'BPTIKP Dinas Pendidikan Prov Jateng', '', 1, 'Ilmu terapan dan teknologi', 'tersedia'),
(699, 'Bermain Matematika', 'Rianov Fauzi A.', 'Elex Media Komputindo', '979-20-7294-2', 1, 'Ilmu murni', 'tersedia'),
(700, 'Ensiklopedia Alam Semasta', 'S. Rositawaty', 'Grafindo Media Pramata', '979-758-268-x', 1, 'Ilmu murni', 'tersedia'),
(701, 'Pemuda dan Kelautan \"Bangsa Bahari\"', 'Adhyaksa Dault', 'Citra Aji Parama', '978-602-8227-44-5', 1, 'IPS', 'tersedia');

-- --------------------------------------------------------

--
-- Struktur dari tabel `peminjaman`
--

CREATE TABLE `peminjaman` (
  `id` int(11) NOT NULL,
  `user_id` int(11) NOT NULL,
  `buku_id` int(11) NOT NULL,
  `tanggal_pinjam` date NOT NULL,
  `tanggal_kembali` date DEFAULT NULL,
  `status_peminjaman` enum('dipinjam','dikembalikan','terlambat') DEFAULT 'dipinjam'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Dumping data untuk tabel `peminjaman`
--

INSERT INTO `peminjaman` (`id`, `user_id`, `buku_id`, `tanggal_pinjam`, `tanggal_kembali`, `status_peminjaman`) VALUES
(1, 1, 81, '2026-02-02', '2026-02-10', 'dipinjam'),
(2, 1, 35, '2026-02-02', '2026-02-12', 'dipinjam'),
(3, 2, 18, '2026-02-02', NULL, 'dipinjam'),
(4, 2, 19, '2026-02-02', NULL, 'dipinjam'),
(5, 3, 1, '2026-02-03', NULL, 'dipinjam');

-- --------------------------------------------------------

--
-- Struktur dari tabel `users`
--

CREATE TABLE `users` (
  `id` int(11) NOT NULL,
  `username` varchar(50) NOT NULL,
  `password_hash` varchar(255) NOT NULL,
  `nama_lengkap` varchar(100) DEFAULT NULL,
  `kelas` varchar(20) DEFAULT NULL,
  `tanggal_daftar` datetime DEFAULT current_timestamp(),
  `terakhir_login` datetime DEFAULT NULL,
  `status` enum('aktif','nonaktif') DEFAULT 'aktif'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Dumping data untuk tabel `users`
--

INSERT INTO `users` (`id`, `username`, `password_hash`, `nama_lengkap`, `kelas`, `tanggal_daftar`, `terakhir_login`, `status`) VALUES
(1, 'ragil', '$2y$10$ZqcuNsAn4ISoZjoN63oGzei2BcAEZXGCFaLti/iMtZiViCLX5p9xa', 'ahmad ragil', 'IX F', '2026-02-02 08:19:53', '2026-02-02 08:23:54', 'aktif'),
(2, 'andi kustono', '$2y$10$nOaFIFYiC619uikIIsjktOfG8guxECkR4fNoZmWomFwfLDKKWNKMa', 'andi kustono', 'IX A', '2026-02-02 14:40:54', '2026-02-02 14:45:23', 'aktif'),
(3, 'wolooo', '$2y$10$a.jS5BBpf1ZizgxFBZgyJOnxEdrUQhQx6AUjDwwi3esJebi.t7Nim', 'wolooo arsyad', 'VIII A', '2026-02-03 14:25:42', '2026-02-03 14:25:54', 'aktif');

-- --------------------------------------------------------

--
-- Struktur dari tabel `user_activity`
--

CREATE TABLE `user_activity` (
  `id` int(11) NOT NULL,
  `user_id` int(11) NOT NULL,
  `aktivitas` varchar(255) DEFAULT NULL,
  `waktu` datetime DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Dumping data untuk tabel `user_activity`
--

INSERT INTO `user_activity` (`id`, `user_id`, `aktivitas`, `waktu`) VALUES
(1, 1, 'Pendaftaran akun baru', '2026-02-02 08:19:53'),
(2, 1, 'Login ke sistem', '2026-02-02 08:23:54'),
(3, 1, 'Meminjam buku: 20 Sifat Allah', '2026-02-02 08:24:36'),
(4, 1, 'Meminjam buku: Ayo, Hidup Berdisiplin', '2026-02-02 08:57:45'),
(5, 1, 'Meminjam buku: Aku dan Tubuhku', '2026-02-02 10:09:23'),
(6, 2, 'Pendaftaran akun baru', '2026-02-02 14:40:54'),
(7, 2, 'Login ke sistem', '2026-02-02 14:41:18'),
(8, 2, 'Meminjam buku: A Series Of Grammar (Conjunctions))', '2026-02-02 14:41:41'),
(9, 2, 'Meminjam buku: A Series Of Grammar (Modals)', '2026-02-02 14:41:51'),
(10, 2, 'Login ke sistem', '2026-02-02 14:45:24'),
(11, 3, 'Pendaftaran akun baru', '2026-02-03 14:25:42'),
(12, 3, 'Login ke sistem', '2026-02-03 14:25:54'),
(13, 3, 'Meminjam buku: 10 Pemusik Paling Berpengaruh di Dunia', '2026-02-03 14:26:12');

-- --------------------------------------------------------

--
-- Stand-in struktur untuk tampilan `v_peminjaman_admin`
-- (Lihat di bawah untuk tampilan aktual)
--
CREATE TABLE `v_peminjaman_admin` (
`id_primary` int(11)
,`user_id` int(11)
,`buku_id` int(11)
,`judul_buku` varchar(255)
,`tanggal_pinjam` date
,`tanggal_kembali` date
,`status_peminjaman` enum('dipinjam','dikembalikan','terlambat')
,`status_waktu` varchar(18)
);

-- --------------------------------------------------------

--
-- Struktur untuk view `v_peminjaman_admin`
--
DROP TABLE IF EXISTS `v_peminjaman_admin`;

CREATE ALGORITHM=UNDEFINED DEFINER=`root`@`localhost` SQL SECURITY DEFINER VIEW `v_peminjaman_admin`  AS SELECT `p`.`id` AS `id_primary`, `p`.`user_id` AS `user_id`, `p`.`buku_id` AS `buku_id`, `b`.`judul` AS `judul_buku`, `p`.`tanggal_pinjam` AS `tanggal_pinjam`, `p`.`tanggal_kembali` AS `tanggal_kembali`, `p`.`status_peminjaman` AS `status_peminjaman`, CASE WHEN to_days(`p`.`tanggal_kembali`) - to_days(curdate()) > 0 THEN concat('Sisa: ',to_days(`p`.`tanggal_kembali`) - to_days(curdate()),' hari') ELSE 'Hari ini' END AS `status_waktu` FROM (`peminjaman` `p` join `buku` `b` on(`p`.`buku_id` = `b`.`id`)) WHERE `p`.`status_peminjaman` = 'dipinjam' ORDER BY `p`.`id` ASC ;

--
-- Indexes for dumped tables
--

--
-- Indeks untuk tabel `buku`
--
ALTER TABLE `buku`
  ADD PRIMARY KEY (`id`);

--
-- Indeks untuk tabel `peminjaman`
--
ALTER TABLE `peminjaman`
  ADD PRIMARY KEY (`id`),
  ADD KEY `user_id` (`user_id`),
  ADD KEY `buku_id` (`buku_id`);

--
-- Indeks untuk tabel `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `username` (`username`);

--
-- Indeks untuk tabel `user_activity`
--
ALTER TABLE `user_activity`
  ADD PRIMARY KEY (`id`),
  ADD KEY `user_id` (`user_id`);

--
-- AUTO_INCREMENT untuk tabel yang dibuang
--

--
-- AUTO_INCREMENT untuk tabel `buku`
--
ALTER TABLE `buku`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=702;

--
-- AUTO_INCREMENT untuk tabel `peminjaman`
--
ALTER TABLE `peminjaman`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT untuk tabel `users`
--
ALTER TABLE `users`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT untuk tabel `user_activity`
--
ALTER TABLE `user_activity`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=14;

--
-- Ketidakleluasaan untuk tabel pelimpahan (Dumped Tables)
--

--
-- Ketidakleluasaan untuk tabel `peminjaman`
--
ALTER TABLE `peminjaman`
  ADD CONSTRAINT `peminjaman_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`),
  ADD CONSTRAINT `peminjaman_ibfk_2` FOREIGN KEY (`buku_id`) REFERENCES `buku` (`id`);

--
-- Ketidakleluasaan untuk tabel `user_activity`
--
ALTER TABLE `user_activity`
  ADD CONSTRAINT `user_activity_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`);
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
