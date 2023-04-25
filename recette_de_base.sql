-- phpMyAdmin SQL Dump
-- version 5.1.2
-- https://www.phpmyadmin.net/
--
-- Host: localhost:3306
-- Generation Time: Apr 25, 2023 at 03:48 PM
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
-- Database: `projet_sem2`
--

-- --------------------------------------------------------

--
-- Table structure for table `recette_de_base`
--

CREATE TABLE `recette_de_base` (
  `Id` int(11) NOT NULL,
  `Categorie` int(11) NOT NULL COMMENT '1 pour une Entrée\r\n2 pour un Plat\r\n3 pour un Dessert\r\n4 pour une collation',
  `Nom` varchar(100) NOT NULL,
  `prise_de_masse` tinyint(1) NOT NULL DEFAULT '0',
  `Image` varchar(100) NOT NULL COMMENT 'chemin vers l''image',
  `temps_de_preparation` int(11) NOT NULL,
  `difficulte` int(11) NOT NULL COMMENT '1 pour Facile\r\n2 pour Moyen\r\n3 pour Difficile',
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

INSERT INTO `recette_de_base` (`Id`, `Categorie`, `Nom`, `prise_de_masse`, `Image`, `temps_de_preparation`, `difficulte`, `Portion`, `KCAL`, `Protéines`, `Matiere_Grasse`, `Ingredient`, `Preparation`) VALUES
(2, 1, 'Porridge Chocolat-Cacahuète-Banane', 1, 'image_acc/nutri_porridge_chocolat_banane.png', 15, 1, 1, 174, 3, 3, 'Pour le Porridge\r\n-40g de flocons\r\n-20g d\'Avoine instantané\r\n-100ml de Boisson à base d\'avoine\r\n-150ml d\'eau\r\n-1 c.à.s. de protéine Whey\r\n-1 c.à.c. de beurre de cacahuète\r\n-50g de chocolat en poudre\r\n-0,5 c.à.c. de vanille\r\n-une pincée de sel\r\nPour les bananes\r\n-0.5 c.à.c. d\'Huile de coco\r\n-0.5 c.à.c. de sirop d\'agave', '-Mettre les flocons d\'Avoine, l\'Avoine instantanée, La protéine, le chocolat, le beurre de cacahuète, la boisson à l\'avoine, l\'eau et la vanille dans une casserole\r\n-Porter le tout à ébullition en remuant régulièrement\r\n-Laisser mijoter le porridge jusqu\'à obtenir la consistance souhaitée (environ 5-6 minutes)\r\n-Pendant ce temps, faire chauffer l\'huile de coco dans une poêle\r\n-Peler la banane, la couper en deux et l\'ajouter à l\'huile de coco dans la poêle avec le sirop d\'agave\r\n-Faire caraméliser les moitiés de banane pendant 3-4 minutes dans la poêle à feu moyen\r\n-Dresser le porridge chocolat-cacahuète dans un joli bol\r\n-Disposer les morceaux de banane caramélisés sur le porridge et garnir à volonté avec la pâte à tartiner au chocolat et aux cacahuètes'),
(3, 2, 'Pâtes au poulet avec pesto d\'avocat', 0, 'image_acc\\nutri_pates_pesto_poulet.png', 30, 1, 2, 501, 49, 30, 'Pour le pesto\r\n-un demi avocat moyen\r\n-30g de feuilles de basilic\r\n-15g de parmesan\r\n-le jus d\'un demi citron\r\n-1 c.à.s de coeurs de chanvre -décortiqués\r\n-1 gousse d\'ail hachée\r\n-une pincée de sel\r\n-12g de protéines Whey\r\nPour les Pates\r\n-150g de penne de pois chiche (ou pâtes -riches en protéines)\r\n-200g de brocoli coupé en petits fleurons\r\n-1 blanc de poulet, coupé en morceaux\r\n-1 courgette moyenne râpée\r\n-1 c.à.s. d\'huile d\'olie', '-Mélangez tous les ingrédients de la sauce jusqu\'à avoir une consistence lisse\r\n-Porter une casserole d\'eau salée à ébullition\r\n-Ajouter les pates et les faire cuire selon les instructions sur le paquet\r\n6 minutes avant le la fin de la cuissant, ajouter le brocoli\r\n-Une fois les deux cuits égoutter les et remettez les dans la casserole\r\n-Pendant ce temps, chauffer l\'huile d\'olive dans une grande poêle et ajoutez y les morceaux de poulet\r\n-Retournez le poulet de temps en temps jusqu\'à ce qu\'ils soient dorés partout et cuits\r\n-Ajouter ensuite la courgette râpée et remuer jusqu\'à ce qu\'elle soit ramollie, environ 2min\r\nIncorporer le pesto dans les pâtes avec le poulet et la courgette\r\nRépartir entre deux assiettes et servir'),
(4, 2, 'Dumplings carotte gingembre maison', 1, 'image_acc\\nutri_dumpling_carotte.png', 90, 2, 3, 474, 25, 13, 'Pour la pâte\r\n-200g de farine d\'épeautre\r\n-100ml d\'eau bouillante\r\n-Un pincée de sel\r\n-Une pincée de curcuma\r\nPour la farce\r\n-Un demi oignon\r\n-3cm de gingembre\r\n-100g de chou chinois\r\n-250g de tofu nature\r\n-450g de carotte\r\n-3 échalotes\r\n-1 gousses d\'ail\r\n-1 c.à.s. de protéine végétale\r\n-1 c.à.c. d\'huile de coco\r\n-1 c.à.c. d\'huile de sésame\r\n-2 c.à.s. de vinaigre de riz\r\n-2 c.à.s. de sauce soja\r\n-1 c.à.c. de sirop d\'agave\r\n-Une pincée de poivre\r\n-Une pincée de sel', '-Préparer d\'abord la farce : couper les oignons, les échalotes et les carottes en petits dés, râper finement le gingembre, hacher finement le chou chinois et l\'ail, et émietter le tofu nature\r\n-Chauffer l\'huile de coco dans une poêle\r\n-Ajouter ensuite les carottes et les miettes de tofu et faire revenir pendant 3 à 4 minutes supplémentaires\r\n-Ajouter enfin le chou chinois et laisser mijoter encore 2-3 minutes\r\n-Ajouter la Protéine végétale, le vinaigre de riz, le sirop d\'agave, la sauce soja et l\'huile de sésame\r\n-Assaisonner la farce avec du sel et du poivre\r\n-Verser la farce dans un saladier et laisser reposer au réfrigérateur\r\n-Préparer la pâte à dumplings : mettre la farine d\'épeautre avec le sel dans le bol d\'un robot ménager\r\n-Allumer le robot ménager et ajouter lentement (en remuant constamment) l\'eau bouillante à la farine\r\n-Pétrir la pâte pendant 4 à 5 minutes\r\n-Pour obtenir une pâte orange, on peut ajouter une pincée de curcuma à la pâte\r\n-Rouler la pâte en rouleaux de 1 à 2 cm d\'épaisseur, les placer sur une planche en bois et recouvrir d\'un torchon humide\r\n-Laisser reposer les rouleaux de pâte pendant environ 30 minutes\r\n-Ensuite, étaler la pâte sur une épaisseur d\'environ 1-2 mm et découper des cercles (environ 10) à l\'aide d\'un verre\r\n-Sortir la farce du réfrigérateur, la prendre dans les mains et la presser pour que l\'excédent de liquide puisse s\'échapper\r\n-Prendre ensuite un cercle de pâte, le placer dans la main ouverte et déposer une cuillère à café bombée de farce au centre. Le côté inférieur peut maintenant être rabattu sur la moitié supérieure\r\n-Pour obtenir le motif typique des dumplings, la pâte doit être fermée sur un côté. Pour cela, former de petits plis et les presser légèrement\r\n-Répéter cette opération jusqu\'à ce que toute la pâte soit fermée\r\n-Répéter l\'opération jusqu\'à ce qu\'il ne reste plus de pâte\r\n-Chauffer l\'eau et l\'huile de coco dans une poêle, puis y déposer les dumplings et couvrir\r\n-Laisser mijoter les dumplings pendant 1 à 2 minutes\r\n-Retirer ensuite le couvercle et poursuivre la cuisson jusqu\'à ce que toute l\'eau de cuisson se soit évaporée\r\n-Faire revenir les dumplings dans l\'huile de coco restante jusqu\'à ce qu\'ils soient croustillants'),
(5, 2, 'Nouilles au sésame et crevettes', 0, 'image_acc\\nutri_nouilles_sesame_crevettes.png', 15, 1, 2, 663, 47, 22, 'pour La vinaigrette\r\n-60g de Beurre de cacahuète\r\n-le jus d\'un citron vert\r\n-1 c.à.s. de sauce soja\r\n-1 gousse d\'ail émincé\r\n-1 c.à.c. de gingembre râpé\r\n-1 c.à.c. d\'huile de sésame\r\n-2 c.à.s. d\'eau\r\n-2 c.à.c.de sauce piquante\r\nPour la salade\r\n-150g de nouilles soba\r\n-200g de crevettes surgelées et décortiquées\r\n-2 carottes, râpées ou en épluchures\r\nun quart de chou rouge, émincée très finement\r\n-un demi concombre en julienne\r\n-2 oignons de printemps, tranchés -finement\r\n-1 c.à.s. graines de sésame', '-Pour la vinaigrette, mélangez le beurre de cacahuète, le jus de citron vert, la sauce soja, l\'ail, le gingembre et l\'huile d\'olive. Jusqu\'à obtenir une consistance lisse et épaisse\r\n-Délayez avec de l\'eau puis ajoutez la sauce piquante selon les préférences\r\nFaites cuire les nouilles dans une grande casserole d\'eau bouillante pendant 3min, égouttez et rincez sous l\'eau froide\r\n-Ajoutez dans un bol et mélangez avec la vinaigrette\r\n-Faites cuire les crevettes dans une poêle avec un peu d\'eau en les retournant jusqu\'à ce qu\'elles soient bien cuites\r\n-Egouttez et ajoutez aux nouilles\r\n-Ajoutez les légumes émincés et les graines de sésame aux nouilles\r\n-Mélangez le tout et servez'),
(6, 3, 'Crêpes aux pêches et à la crème', 0, 'image_acc\\nutri_crepes_peches.png', 30, 2, 4, 202, 16, 9, 'Pour les crêpes\r\n-30g de Protéines Whey\r\n-25g d\'Avoine instantanée\r\n-60g de yaourt à la grecque 0%\r\n-60ml d\'eau\r\n-1 oeuf\r\n-1 blanc d\'oeuf\r\n-1 c.à.s. d\'huile végétale\r\nPour la garniture\r\n-1 pêche dénoyautée et coupée en quartiers\r\n-1 c.à.s. de sirop d\'érable\r\n-150g de yaourt à la grecque 0%\r\n-30g de pâte à tartiner à la noix de coco\r\n-1 c.à.s. de protéine whey', '-Mélanger la whey et l’avoine dans un saladier et remuer pour combiner\r\n-Ajouter le yaourt, l’eau, l’œuf et le blanc d’œuf\r\n-Fouetter ensemble jusqu’à obtenir une pâte lisse et fine\r\n-Badigeonner une poêle antiadhésive moyenne avec une fine couche d’huile\r\n-Verser environ 3 c.à.s. (45 ml) de pâte, en inclinant et en faisant tourner la poêle pour l’étaler en une crêpe fine et uniforme. Laisser cuire à feu moyen jusqu’à ce que le dessous soit doré, puis retourner et cuire jusqu’à ce que l’autre côté soit doré également\r\n-Retirer la crêpe de la poêle et réserver\r\n-Répéter le processus de cuisson avec la pâte restante (vous devez faire 4 crêpes)\r\n-Garder la même poêle à frire sur le feu et rajouter une fine couche d’huile\r\n-Ajouter les tranches de pêche et cuire jusqu’à ce qu’elles soient dorées partout\r\n-Ajouter le sirop d’érable et remuer doucement pour enrober puis retirer du feu\r\n-Mélanger le yaourt et la pâte à tartiner dans un bol\r\n-Servir les crêpes avec le mélange de yaourt et les pêches sautées chaudes'),
(7, 3, 'Pâte à cookies cru vegan', 1, 'image_acc\\nutri_pates_cookies_crue.png', 10, 1, 5, 200, 15, 9, '200g de pois chiches\r\n40g de farine d\'arachide\r\n-40g Beurre de cacahuète\r\n-40g de sucre roux\r\n-30g de protéines végétales\r\n-1 c.à.c. de poudre de cacao\r\n-100g de pépites de chocolat sans sucre', '-Mixer en purée les pois chiches\r\n-Ajouter le beurre de cacahuète, la farine d\'arachide et le sucre, mélangez bien\r\n-Séparer la pâte dans deux saladiers\r\n-Ajouter la poudre de cacao et les protéines végétales\r\n-Ajouter les pépites de chocolat'),
(8, 4, 'Latté Frappé à la Tarte à la Citrouille', 1, 'image_acc\\nutri_latte_citrouilles.png', 5, 1, 1, 169, 25, 3, '-100g de purée de Citrouille\r\n-150g de glaçons\r\n-75ml d\'eau\r\n-25g de protéines Whey\r\n-2 càs d\'épice pour le pain d\'épice\r\n-2 doses de café instantané\r\n-une pincée de sel', '-Mélanger la purée de citrouille, la glace, l’eau, la whey, le café instantané, les épices et le sel\r\n-Mixer jusqu\'à obtenir une consistence lisse et crémeuse\r\n-Verser dans un verre, vous pouvez le garnir de chantilly\r\n-Dégustez'),
(9, 4, 'Shake glacé vanille matcha', 0, 'image_acc\\nutri_vanille_matcha.png', 5, 1, 1, 206, 25, 4, '-1 c.à.c. de poudre de matcha\r\n-60ml d\'eau chaude\r\n-60g de protéine whey\r\n-1 c.à.c. de vanille\r\n-100g de glaçons\r\n-200ml d\'eau', '-Mélanger la poudre de matcha et l\'eau chaude\r\n-Remuer jusqu\'à ce qu\'il n\'y ai plus de grumeaux\r\n-Dans un mixeur, ajouter le liquide matcha les protéines, la vanille, les glaçons et l\'eau\r\n-Mixer jusqu\'à ce que le mélange soit crémeux et homogène\r\n-Verser dans un verre et savourer immédiatement'),
(10, 1, 'Pancakes myrtilles cuits au four', 0, 'image_acc\\nutri_pancakes_myrtilles.png', 30, 1, 4, 416, 21, 16, '-120g de\r\n-90g de farine\r\n-35g de\r\n-2,5 c.à.c. de levure chimique\r\n-0,25 c.à.c. de bicarbonate de soude\r\n-0,25 c.à.c. de sel fin\r\n-120g de yaourt à la grecque 0%\r\n-2 c.à.s de\r\n-2 oeufs\r\n-150 de myrtilles surgelées\r\n-30g d\'amandes effilées', '-Mélanger la purée de citrouille, la glace, l’eau, la whey, le café instantané, les épices et le sel\r\n-Mixer jusqu\'à obtenir une consistence lisse et crémeuse\r\n-Verser dans un verre, vous pouvez le garnir de chantilly\r\n-Dégustez');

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
  MODIFY `Id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=11;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
