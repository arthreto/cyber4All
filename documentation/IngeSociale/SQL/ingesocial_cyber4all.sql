/*M!999999\- enable the sandbox mode */ 
-- MariaDB dump 10.19-11.4.9-MariaDB, for Win64 (AMD64)
--
-- Host: 127.0.0.1    Database: ingesocial_cyber4all
-- ------------------------------------------------------
-- Server version	12.3.3-MariaDB

/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;
/*!40103 SET @OLD_TIME_ZONE=@@TIME_ZONE */;
/*!40103 SET TIME_ZONE='+00:00' */;
/*!40014 SET @OLD_UNIQUE_CHECKS=@@UNIQUE_CHECKS, UNIQUE_CHECKS=0 */;
/*!40014 SET @OLD_FOREIGN_KEY_CHECKS=@@FOREIGN_KEY_CHECKS, FOREIGN_KEY_CHECKS=0 */;
/*!40101 SET @OLD_SQL_MODE=@@SQL_MODE, SQL_MODE='NO_AUTO_VALUE_ON_ZERO' */;
/*M!100616 SET @OLD_NOTE_VERBOSITY=@@NOTE_VERBOSITY, NOTE_VERBOSITY=0 */;

--
-- Table structure for table `bonnereponse`
--

DROP TABLE IF EXISTS `bonnereponse`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `bonnereponse` (
  `reponse` tinyint(1) DEFAULT 1,
  `rep_id` int(11) NOT NULL,
  `ind_id` int(11) NOT NULL,
  PRIMARY KEY (`rep_id`,`ind_id`),
  KEY `ind_id` (`ind_id`),
  CONSTRAINT `ind_id` FOREIGN KEY (`ind_id`) REFERENCES `indice` (`id_indice`) ON DELETE CASCADE ON UPDATE CASCADE,
  CONSTRAINT `rep_id` FOREIGN KEY (`rep_id`) REFERENCES `reponse` (`id_rep`) ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_uca1400_ai_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `bonnereponse`
--

LOCK TABLES `bonnereponse` WRITE;
/*!40000 ALTER TABLE `bonnereponse` DISABLE KEYS */;
INSERT INTO `bonnereponse` VALUES
(1,2,11),
(1,3,11),
(1,3,12),
(1,8,1),
(1,8,2),
(1,8,8),
(1,10,22);
/*!40000 ALTER TABLE `bonnereponse` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `cours`
--

DROP TABLE IF EXISTS `cours`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `cours` (
  `id_cours` int(11) NOT NULL AUTO_INCREMENT,
  `titre` varchar(30) DEFAULT NULL,
  `explication` text DEFAULT NULL,
  PRIMARY KEY (`id_cours`)
) ENGINE=InnoDB AUTO_INCREMENT=16 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_uca1400_ai_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `cours`
--

LOCK TABLES `cours` WRITE;
/*!40000 ALTER TABLE `cours` DISABLE KEYS */;
INSERT INTO `cours` VALUES
(1,'Phishing','Envoi de faux mails imitant des entreprises de confiance (banques, services publics…) comprenant de faux liens pour voler des mots de passe ou des données bancaires.'),
(2,'Spear phishing','Version du phishing qui cible une personne précise et qui utilise des infos personnelles pour paraître légitime.'),
(3,'Whaling','Version du phishing qui cible des personnes importantes (PDG, directeurs financiers…).'),
(4,'Smishing','Version du phishing faite par SMS qui crée une fausse urgence (colis bloqué…).'),
(5,'Vishing','Version du phishing par téléphone où l\'arnaqueur utilise des appels et le clonage de voix par IA pour créer de la confiance et récupérer des secrets.'),
(6,'Quishing','Version du phishing où la victime scanne un QR code malveillant, placé dans un lieu public ou envoyé par e-mail, qui la redirige vers un site malveillant.'),
(7,'Pretexting','Le criminel crée un faux scénario ou une fausse identité pour établir un lien de confiance avec la victime et obtenir des accès.'),
(8,'Baiting','Utilisation d\'un appât (clé USB infectée ayant l\'air importante, laissée sans surveillance).'),
(9,'Quid pro quo','Promesse de quelque chose (service, avantage) contre des infos sensibles.'),
(10,'Tailgating','Fait de suivre physiquement un employé autorisé pour entrer dans un bâtiment sans badge ni authentification.'),
(11,'BEC','Usurpation de l\'identité d\'un dirigeant pour ordonner un ou plusieurs virements bancaires.'),
(12,'Dumpster diving','Récupération de documents physiques jetés dans les poubelles de l\'entreprise.'),
(13,'Watering hole','Compromission d\'un site web légitime souvent visité par les employés d\'une entreprise pour infecter leurs machines.'),
(14,'Scareware','Fausses alertes affichées à l\'écran pour forcer le téléchargement de faux logiciels ou de virus.'),
(15,'Honeytrap','Manipulation (généralement sur les réseaux sociaux) pour soutirer de l\'argent à la victime sur le long terme.');
/*!40000 ALTER TABLE `cours` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `indice`
--

DROP TABLE IF EXISTS `indice`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `indice` (
  `id_indice` int(11) NOT NULL AUTO_INCREMENT,
  `libelle` text DEFAULT NULL,
  `numero_ordre` tinyint(4) DEFAULT NULL,
  PRIMARY KEY (`id_indice`)
) ENGINE=InnoDB AUTO_INCREMENT=25 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_uca1400_ai_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `indice`
--

LOCK TABLES `indice` WRITE;
/*!40000 ALTER TABLE `indice` DISABLE KEYS */;
INSERT INTO `indice` VALUES
(1,'Une clé USB étiquetée “Confidentiel” abandonnée sur un parking.',1),
(2,'C’est une action physique.',1),
(3,'C’est une dérive d’un autre type d’ingénierie plus ciblée.',1),
(4,'Il ne requiert pas d’interaction humaine entre la victime et le criminel.',1),
(5,'Il influence directement l’appareil infecter de l’utilisateur.',1),
(6,'Il ne nécessite pas d’action directe de la victime.',1),
(7,'Il est extrêmement ciblé.',1),
(8,'On peut le retrouver à l’extérieur.',1),
(9,'Il  ressemble à un message de votre banque, mais ne viens pas d’elle.',1),
(10,'Il vous pousse à cliquer sur un lien vers une fausse page de connexion.',1),
(11,'Il est taillé sur mesure pour une seule cible.',1),
(12,'Il vise les PDG et directeurs financiers.',1),
(13,'Il demande un virement urgent et confidentiel.',1),
(14,'Il vous demande de lire à voix haute le code reçu par SMS.',1),
(15,'Il repose sur une histoire crédible, pas sur un lien piégé.',1),
(16,'Il se fais passer pour un auditeur, un prestataire ou un nouveau collègue.',1),
(17,'Une fenêtre pop-up clignotante affirme que votre PC est infecté',1),
(18,'Un site professionnel légitime a été compromis.',1),
(19,'La voix ou le visage sont générés artificiellement. ',1),
(20,'Il prends la forme d’une convocation judiciaire ou d’un problème fiscal urgent.',1),
(21,'Un faux technicien offre de “résoudre votre problème” si vous lui donnez votre mot de passe.',1),
(22,'Quelqu’un se faufile derrière vous dans le bâtiment.',1),
(23,'Quelqu’un à les mains pleines de cartons et vous demande de tenir la porte.',1),
(24,'Quand vous le scannez, c’est un faux site de paiement qui s’ouvre.',1);
/*!40000 ALTER TABLE `indice` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `reponse`
--

DROP TABLE IF EXISTS `reponse`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `reponse` (
  `id_rep` int(11) NOT NULL AUTO_INCREMENT,
  `libelle` varchar(30) NOT NULL,
  `cours_id` int(11) DEFAULT NULL,
  PRIMARY KEY (`id_rep`),
  KEY `fk_reponse_cours` (`cours_id`),
  CONSTRAINT `fk_reponse_cours` FOREIGN KEY (`cours_id`) REFERENCES `cours` (`id_cours`)
) ENGINE=InnoDB AUTO_INCREMENT=16 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_uca1400_ai_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `reponse`
--

LOCK TABLES `reponse` WRITE;
/*!40000 ALTER TABLE `reponse` DISABLE KEYS */;
INSERT INTO `reponse` VALUES
(1,'Phishing',1),
(2,'Spear phishing',2),
(3,'Whaling',3),
(4,'Smishing',4),
(5,'Vishing',5),
(6,'Quishing',6),
(7,'Pretexting',7),
(8,'Baiting',8),
(9,'Quid pro quo',9),
(10,'Tailgating',10),
(11,'BEC',11),
(12,'Dumpster diving',12),
(13,'Watering hole',13),
(14,'Scareware',14),
(15,'Honeytrap',15);
/*!40000 ALTER TABLE `reponse` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Dumping routines for database 'ingesocial_cyber4all'
--
/*!40103 SET TIME_ZONE=@OLD_TIME_ZONE */;

/*!40101 SET SQL_MODE=@OLD_SQL_MODE */;
/*!40014 SET FOREIGN_KEY_CHECKS=@OLD_FOREIGN_KEY_CHECKS */;
/*!40014 SET UNIQUE_CHECKS=@OLD_UNIQUE_CHECKS */;
/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
/*M!100616 SET NOTE_VERBOSITY=@OLD_NOTE_VERBOSITY */;

-- Dump completed on 2026-12-07 13:27:07
