-- MariaDB dump 10.19  Distrib 10.10.2-MariaDB, for Win64 (AMD64)
--
-- Host: 127.0.0.1    Database: 2026_flashcard
-- ------------------------------------------------------
-- Server version	13.0.2-MariaDB

/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;
/*!40103 SET @OLD_TIME_ZONE=@@TIME_ZONE */;
/*!40103 SET TIME_ZONE='+00:00' */;
/*!40014 SET @OLD_UNIQUE_CHECKS=@@UNIQUE_CHECKS, UNIQUE_CHECKS=0 */;
/*!40014 SET @OLD_FOREIGN_KEY_CHECKS=@@FOREIGN_KEY_CHECKS, FOREIGN_KEY_CHECKS=0 */;
/*!40101 SET @OLD_SQL_MODE=@@SQL_MODE, SQL_MODE='NO_AUTO_VALUE_ON_ZERO' */;
/*!40111 SET @OLD_SQL_NOTES=@@SQL_NOTES, SQL_NOTES=0 */;

--
-- Table structure for table `classification_card`
--

DROP TABLE IF EXISTS `classification_card`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `classification_card` (
  `id_theme` int(11) NOT NULL,
  `id_card` int(11) NOT NULL,
  PRIMARY KEY (`id_theme`,`id_card`),
  KEY `classification_card_flash_card_id_fk` (`id_card`),
  CONSTRAINT `classification_card_flash_card_id_fk` FOREIGN KEY (`id_card`) REFERENCES `flash_card` (`id`),
  CONSTRAINT `classification_card_theme_id_fk` FOREIGN KEY (`id_theme`) REFERENCES `theme` (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_uca1400_ai_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `classification_card`
--

LOCK TABLES `classification_card` WRITE;
/*!40000 ALTER TABLE `classification_card` DISABLE KEYS */;
INSERT INTO `classification_card` (`id_theme`, `id_card`) VALUES (1,1),
(1,2),
(1,3),
(1,4),
(1,5),
(2,6),
(2,7),
(2,8),
(2,9),
(3,10),
(3,11),
(3,12),
(3,13),
(3,14),
(4,15),
(4,16),
(4,17),
(4,18);
/*!40000 ALTER TABLE `classification_card` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `flash_card`
--

DROP TABLE IF EXISTS `flash_card`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `flash_card` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `question` text DEFAULT NULL,
  `expication` text DEFAULT NULL,
  `nb_mots_mini` int(11) NOT NULL,
  `ex_temps` int(11) DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=19 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_uca1400_ai_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `flash_card`
--

LOCK TABLES `flash_card` WRITE;
/*!40000 ALTER TABLE `flash_card` DISABLE KEYS */;
INSERT INTO `flash_card` (`id`, `question`, `expication`, `nb_mots_mini`, `ex_temps`) VALUES (1,'Qu’est-ce qu’un mot de passe fort ?','Un mot de passe long (12 caractères minimum), unique pour chaque compte, difficile à deviner et sans information personnelle.',4,30),
(2,'Pourquoi la longueur compte-t-elle plus que la complexité ?','Chaque caractère ajouté multiplie le nombre de combinaisons possibles. Un mot de passe long est beaucoup plus coûteux à casser qu’un mot court rempli de symboles.',3,30),
(3,'Qu’est-ce qu’une phrase de passe ?','Une suite de plusieurs mots choisis au hasard (ex. : « cheval-nuage-lampe-tortue »). Elle est longue, solide et plus facile à retenir.',4,30),
(4,'Citez 3 mots de passe ou choix à éviter.','« 123456 », « password », un prénom, une date de naissance, le nom de son animal ou une suite du clavier comme « azerty ».',3,30),
(5,'Qu’est-ce que l’entropie d’un mot de passe ?','Une mesure du caractère imprévisible d’un mot de passe, en bits. Plus elle est élevée, plus il est difficile à deviner.',3,30),
(6,'Qu’est-ce qu’une attaque par force brute ?','L’attaquant teste automatiquement toutes les combinaisons possibles jusqu’à trouver la bonne. Un mot de passe long la rend impraticable.',3,30),
(7,'Qu’est-ce qu’une attaque par dictionnaire ?','L’attaquant teste une liste de mots de passe courants et de variantes (« Marie2024! »). Les mots simples tombent en quelques secondes.',3,30),
(8,'Qu’est-ce que le bourrage d’identifiants (credential stuffing) ?','L’attaquant réutilise sur d’autres sites les identifiants issus d’une fuite. Il marche si vous utilisez le même mot de passe partout.',4,30),
(9,'Qu’est-ce que l’hameçonnage (phishing) ?','Un faux message ou un faux site qui imite un service connu pour vous faire saisir votre mot de passe. Vérifiez toujours l’adresse du site.',4,30),
(10,'Pourquoi ne faut-il jamais réutiliser un mot de passe ?','Si un seul site est piraté, tous vos comptes partageant ce mot de passe deviennent vulnérables.',3,30),
(11,'À quoi sert un gestionnaire de mots de passe ?','Il génère et stocke des mots de passe uniques et solides dans un coffre protégé par un seul mot de passe maître. Vous n’avez plus à les retenir.',5,30),
(12,'Qu’est-ce que la double authentification (MFA) ?','Une seconde preuve d’identité en plus du mot de passe (code SMS, application, clé de sécurité). Un mot de passe volé ne suffit alors plus.',4,30),
(13,'Faut-il changer ses mots de passe régulièrement ?','Non, pas systématiquement. Il faut le changer dès qu’une compromission est suspectée ou confirmée, ou s’il est faible.',3,30),
(14,'Que faire si un de vos mots de passe a fuité ?','Le changer immédiatement, le changer aussi partout où il a été réutilisé, activer la double authentification et surveiller vos comptes.',4,30),
(15,'Comment un site doit-il stocker les mots de passe ?','Jamais en clair. Il stocke uniquement une empreinte (hash) obtenue avec un algorithme dédié comme Argon2 ou bcrypt.',4,30),
(16,'Qu’est-ce que le hachage ?','Une transformation à sens unique : on obtient une empreinte à partir du mot de passe, mais on ne peut pas retrouver le mot de passe à partir de l’empreinte.',3,30),
(17,'À quoi sert le sel (salt) ?','Une valeur aléatoire ajoutée au mot de passe avant le hachage. Deux utilisateurs avec le même mot de passe ont ainsi des empreintes différentes.',4,30),
(18,'Pourquoi MD5 ou SHA-1 sont-ils déconseillés pour les mots de passe ?','Ils sont trop rapides à calculer : un attaquant peut tester des milliards d’empreintes par seconde. Il faut des algorithmes volontairement lents.',4,30);
/*!40000 ALTER TABLE `flash_card` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `mots_cle`
--

DROP TABLE IF EXISTS `mots_cle`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `mots_cle` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `mot` varchar(50) DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=68 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_uca1400_ai_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `mots_cle`
--

LOCK TABLES `mots_cle` WRITE;
/*!40000 ALTER TABLE `mots_cle` DISABLE KEYS */;
INSERT INTO `mots_cle` (`id`, `mot`) VALUES (1,'long'),
(2,'unique'),
(3,'difficile'),
(4,'personnelle'),
(5,'longueur'),
(6,'combinaisons'),
(7,'casser'),
(8,'mots'),
(9,'hasard'),
(10,'longue'),
(11,'retenir'),
(12,'123456'),
(13,'password'),
(14,'prénom'),
(15,'naissance'),
(16,'azerty'),
(17,'mesure'),
(18,'imprévisible'),
(19,'bits'),
(20,'automatiquement'),
(21,'combinaisons'),
(22,'long'),
(23,'liste'),
(24,'courants'),
(25,'variantes'),
(26,'réutilise'),
(27,'identifiants'),
(28,'fuite'),
(29,'partout'),
(30,'faux'),
(31,'imite'),
(32,'saisir'),
(33,'adresse'),
(34,'piraté'),
(35,'comptes'),
(36,'vulnérables'),
(37,'génère'),
(38,'stocke'),
(39,'uniques'),
(40,'coffre'),
(41,'maître'),
(42,'seconde'),
(43,'preuve'),
(44,'code'),
(45,'clé'),
(46,'non'),
(47,'compromission'),
(48,'faible'),
(49,'changer'),
(50,'réutilisé'),
(51,'authentification'),
(52,'surveiller'),
(53,'clair'),
(54,'empreinte'),
(55,'Argon2'),
(56,'bcrypt'),
(57,'transformation'),
(58,'empreinte'),
(59,'retrouver'),
(60,'aléatoire'),
(61,'ajoutée'),
(62,'hachage'),
(63,'différentes'),
(64,'rapides'),
(65,'milliards'),
(66,'seconde'),
(67,'lents');
/*!40000 ALTER TABLE `mots_cle` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `theme`
--

DROP TABLE IF EXISTS `theme`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `theme` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `titre` text DEFAULT NULL,
  `libelle` text DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=5 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_uca1400_ai_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `theme`
--

LOCK TABLES `theme` WRITE;
/*!40000 ALTER TABLE `theme` DISABLE KEYS */;
INSERT INTO `theme` (`id`, `titre`, `libelle`) VALUES (1,'les bases des mots de passes','Flashcard permet d\'apprendre les base d\'un mot de passe.'),
(2,'Toutes les attaques ciblant les mots de passe','Flashcard permet d\'apprendre les attaques visant les mots de passe.'),
(3,'Apprendre les bonne pratique pour protégé ses mots de passe','Flashcard permet d\'apprendre les bon réflex a avoir pour se protéger des attaques.'),
(4,'savoir comment sont stocker les mots de passe','Flashcard permet d\'apprendre comment sont stocker les mots de passe.');
/*!40000 ALTER TABLE `theme` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `verifie_mots`
--

DROP TABLE IF EXISTS `verifie_mots`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `verifie_mots` (
  `id_mots_cle` int(11) NOT NULL,
  `id_card` int(11) NOT NULL,
  PRIMARY KEY (`id_mots_cle`,`id_card`),
  KEY `verifie_mots_flash_card_id_fk` (`id_card`),
  CONSTRAINT `verifie_mots_flash_card_id_fk` FOREIGN KEY (`id_card`) REFERENCES `flash_card` (`id`),
  CONSTRAINT `verifie_mots_mots_cle_id_fk` FOREIGN KEY (`id_card`) REFERENCES `mots_cle` (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_uca1400_ai_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `verifie_mots`
--

LOCK TABLES `verifie_mots` WRITE;
/*!40000 ALTER TABLE `verifie_mots` DISABLE KEYS */;
INSERT INTO `verifie_mots` (`id_mots_cle`, `id_card`) VALUES (1,1),
(2,1),
(3,1),
(4,1),
(5,2),
(6,2),
(7,2),
(8,3),
(9,3),
(10,3),
(11,3),
(12,4),
(13,4),
(14,4),
(15,4),
(16,4),
(17,5),
(18,5),
(19,5),
(20,6),
(21,6),
(22,6),
(23,7),
(24,7),
(25,7),
(26,8),
(27,8),
(28,8),
(29,8),
(30,9),
(31,9),
(32,9),
(33,9),
(34,10),
(35,10),
(36,10),
(37,11),
(38,11),
(39,11),
(40,11),
(41,11),
(42,12),
(43,12),
(44,12),
(45,12),
(46,13),
(47,13),
(48,13),
(49,14),
(50,14),
(51,14),
(52,14),
(53,15),
(54,15),
(55,15),
(56,15),
(57,16),
(58,16),
(59,16),
(60,17),
(61,17),
(62,17),
(63,17),
(64,18),
(65,18),
(66,18),
(67,18);
/*!40000 ALTER TABLE `verifie_mots` ENABLE KEYS */;
UNLOCK TABLES;
/*!40103 SET TIME_ZONE=@OLD_TIME_ZONE */;

/*!40101 SET SQL_MODE=@OLD_SQL_MODE */;
/*!40014 SET FOREIGN_KEY_CHECKS=@OLD_FOREIGN_KEY_CHECKS */;
/*!40014 SET UNIQUE_CHECKS=@OLD_UNIQUE_CHECKS */;
/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
/*!40111 SET SQL_NOTES=@OLD_SQL_NOTES */;

-- Dump completed on 2026-12-07 16:25:52
