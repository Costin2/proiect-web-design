-- phpMyAdmin SQL Dump
-- version 5.2.3
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Dec 08, 2026 at 10:02 AM
-- Server version: 10.11.16-MariaDB
-- PHP Version: 8.5.12

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `avioane_db`
--

-- --------------------------------------------------------

--
-- Table structure for table `categorie`
--

CREATE TABLE `categorie` (
  `id` int(11) NOT NULL,
  `nume` varchar(100) NOT NULL,
  `descriere` text DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `categorie`
--

INSERT INTO `categorie` (`id`, `nume`, `descriere`) VALUES
(1, 'Instrumente de Navigație', 'Instrumente clasice');

-- --------------------------------------------------------

--
-- Table structure for table `exponat`
--

CREATE TABLE `exponat` (
  `id` int(11) NOT NULL,
  `nume` varchar(100) NOT NULL,
  `an` int(11) DEFAULT NULL,
  `descriere` text DEFAULT NULL,
  `origine` varchar(100) DEFAULT NULL,
  `imagine` varchar(255) DEFAULT NULL,
  `id_categorie` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `exponat`
--

INSERT INTO `exponat` (`id`, `nume`, `an`, `descriere`, `origine`, `imagine`, `id_categorie`) VALUES
(1, 'Compas magnetic', 1920, 'Compas magnetic vintage cu carcasă neagră și ramă din alamă, montat pe un suport din lemn, cu afișaj pe bază de lichid pentru a menține stabilitatea indicației.', 'Global', 'imagini/compas.jpg', 1),
(2, 'Altimetru barometric', 1928, 'Altimetru vintage tip ceas de buzunar marca Short & Mason, produs în Anglia, păstrat într-o carcasă originală de piele capitonată.', 'SUA', 'imagini/altimetru.jpg', 1),
(3, 'Indicator de viteză', 1930, 'Indicator de viteză a aerului (Air Speed) produs de Kollsman Instrument Company (Brooklyn, New York). Are un cadran negru cu marcaje galbene și o scară gradată în mile pe oră (până la 250 mph).', 'Europa', 'imagini/viteza.jpg', 1),
(4, 'Orizont artificial', 1929, 'Orizont artificial clasic produs de The Sperry Gyroscope Co. (Brooklyn, N.Y.), afișând silueta unui avion peste un fundal bicolor (albastru pentru cer, negru pentru sol).', 'SUA', 'imagini/orizont.jpg', 1),
(5, 'Girocompas (indicator direcție)', 1918, 'Model secționat de girocompas Anschütz, montat pe o bază circulară din lemn. Carcasa deschisă dezvăluie mecanismul giroscopic sferic din interior.', 'Europa', 'imagini/girocompas.jpg', 1),
(6, 'Sextant aerian', 1920, 'Sextant aerian R.A.E. Mark V (nr. 1), un instrument optic masiv, dotat cu un inel de prindere din lemn masiv și mecanisme precise de calibrare pentru navigația astronomică.', 'Global', 'imagini/sextant.jpg', 1),
(7, 'Radiocompas ADF', 1930, 'Indicator de bord pentru Radio Compass cu cadran negru și un singur ac indicator galben. Scara gradată de la 0 la 33 indică orientarea precisă a aeronavei.', 'SUA', 'imagini/adf.jpg', 1),
(8, 'Receptor VOR', 1950, 'Panoul frontal al unui receptor de navigație VOR (VHF Omnidirectional Range) produs de Narco, model VOA-3A. Imaginea alb-negru prezintă interfața cu indicatorul de abatere de la curs și scala gradată.', 'SUA', 'imagini/vor.jpg', 1),
(9, 'Sistem inerțial INS', 1960, 'Componentele interne ale unui sistem de navigație inerțială (INS) expuse fără carcasă. Se pot observa giroscoapele grele și conectorii electrici complecși.', 'SUA', 'imagini/ins.jpg', 1),
(10, 'Receptor GPS', 1990, 'Receptor GPS timpuriu Trimble Navigation. Dispune de un ecran LCD cu caractere verzi care afișează poziția, timpul estimat și setări de navigație rutieră (NAV, WPT).', 'SUA', 'imagini/gps.jpg', 1),
(11, 'Transponder', 1960, 'Panou frontal al unui transponder ATC setat pe codul squawk 4007. Include butoane mecanice robuste pentru modurile Standby (SBY), On, Altitudine și funcția de Identificare.', 'Europa', 'imagini/transponder.jpg', 1),
(12, 'Înregistrator de zbor (FDR)', 1958, 'Sistem timpuriu A.R.L. Flight Memory (cutia neagră). Carcasa transparentă din panoul frontal expune plăcile electronice cu tranzistori și mecanismul de înregistrare.', 'Australia', 'imagini/fdr.jpg', 1);

-- --------------------------------------------------------

--
-- Table structure for table `mesaj`
--

CREATE TABLE `mesaj` (
  `id` int(11) NOT NULL,
  `nume` varchar(100) NOT NULL,
  `email` varchar(255) NOT NULL,
  `mesaj` text NOT NULL,
  `creat_la` timestamp NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `utilizator`
--

CREATE TABLE `utilizator` (
  `id` int(11) NOT NULL,
  `username` varchar(50) NOT NULL,
  `parola_hash` varchar(255) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `utilizator`
--

INSERT INTO `utilizator` (`id`, `username`, `parola_hash`) VALUES
(1, 'admin', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `categorie`
--
ALTER TABLE `categorie`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `exponat`
--
ALTER TABLE `exponat`
  ADD PRIMARY KEY (`id`),
  ADD KEY `id_categorie` (`id_categorie`);

--
-- Indexes for table `mesaj`
--
ALTER TABLE `mesaj`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `utilizator`
--
ALTER TABLE `utilizator`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `username` (`username`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `categorie`
--
ALTER TABLE `categorie`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `exponat`
--
ALTER TABLE `exponat`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=13;

--
-- AUTO_INCREMENT for table `mesaj`
--
ALTER TABLE `mesaj`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `utilizator`
--
ALTER TABLE `utilizator`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `exponat`
--
ALTER TABLE `exponat`
  ADD CONSTRAINT `exponat_ibfk_1` FOREIGN KEY (`id_categorie`) REFERENCES `categorie` (`id`);
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
