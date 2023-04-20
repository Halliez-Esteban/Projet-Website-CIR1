-- phpMyAdmin SQL Dump
-- version 5.1.2
-- https://www.phpmyadmin.net/
--
-- Host: localhost:3306
-- Generation Time: Apr 19, 2023 at 02:44 PM
-- Server version: 5.7.24
-- PHP Version: 8.0.1

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `recette_de_base`
--

-- --------------------------------------------------------

--
-- Table structure for table `recette_de_base`
--

CREATE TABLE `recette_de_base` (
  `Id` int(11) NOT NULL,
  `Categorie` varchar(100) NOT NULL,
  `Nom` varchar(100) NOT NULL,
  `prise_de_masse` tinyint(1) NOT NULL DEFAULT '0',
  `temps_de_prepration` int(11) NOT NULL,
  `difficulte` varchar(100) NOT NULL,
  `Portion` int(11) NOT NULL,
  `KCAL` int(11) NOT NULL,
  `Protéines` int(11) NOT NULL,
  `Matiere_Grasse` int(11) NOT NULL,
  `Ingredient` text NOT NULL,
  `Preparation` text NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8;

--
-- Dumping data for table `recette_de_base`
--

INSERT INTO `recette_de_base` (`Id`, `Categorie`, `Nom`, `prise_de_masse`, `temps_de_prepration`, `difficulte`, `Portion`, `KCAL`, `Protéines`, `Matiere_Grasse`, `Ingredient`, `Preparation`) VALUES
(1, 'Entrée', 'Pancakes myrtilles cuits au four', 1, 30, 'Facile', 4, 416, 21, 16, '120g de\r\n90g de farine\r\n35g de\r\n2,5 c.à.c. de levure chimique\r\n0,25 c.à.c. de bicarbonate de soude\r\n0,25 c.à.c. de sel fin\r\n120g de yaourt à la grecque 0%\r\n2 c.à.s de\r\n2 oeufs\r\n150 de myrtilles surgelées\r\n30g d\'amandes effilées', 'Mélanger la purée de citrouille, la glace, l’eau, la whey, le café instantané, les épices et le sel\r\nMixer jusqu\'à obtenir une consistence lisse et crémeuse\r\nVerser dans un verre, vous pouvez le garnir de chantilly\r\nDégustez');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `recette_de_base`
--
ALTER TABLE `recette_de_base`
  ADD PRIMARY KEY (`Id`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `recette_de_base`
--
ALTER TABLE `recette_de_base`
  MODIFY `Id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
