-- MariaDB dump 10.20-13.0.2-MariaDB, for Win64 (AMD64)
--
-- Host: 127.0.0.1    Database: 2026_cyber4all
-- ------------------------------------------------------
-- Server version	13.0.2-MariaDB

-- ------------------------------------------------------
-- Création de la base et du compte SQL du site
-- A importer avec le compte root (phpMyAdmin > onglet Importer, sans sélectionner de base)
-- ------------------------------------------------------

-- 1) La base de données du site
CREATE DATABASE IF NOT EXISTS `2026_cyber4all` CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci;
USE `2026_cyber4all`;

-- 2) Le compte utilisé par le site (le même que dans app/Config/Database.php)
--    Il peut seulement lire, ajouter, modifier et supprimer des données de cette base.
CREATE USER IF NOT EXISTS 'User@tests1scb!'@'localhost' IDENTIFIED BY '98&7!S10_1scb';
GRANT SELECT, INSERT, UPDATE, DELETE ON `2026_cyber4all`.* TO 'User@tests1scb!'@'localhost';
FLUSH PRIVILEGES;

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
-- Table structure for table `categories`
--

DROP TABLE IF EXISTS `categories`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `categories` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `nom` varchar(100) NOT NULL,
  `theme` varchar(50) NOT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `nom` (`nom`)
) ENGINE=InnoDB AUTO_INCREMENT=20 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_bin;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `categories`
--

SET @OLD_AUTOCOMMIT=@@AUTOCOMMIT, @@AUTOCOMMIT=0;
/*!40000 ALTER TABLE `categories` DISABLE KEYS */;
INSERT INTO `categories` (`id`, `nom`, `theme`) VALUES (1,'Attaques','Menaces & Attaques'),
(2,'Réseau','Sécurité infrastructures & réseaux'),
(3,'Cryptographie','Défense & Protection'),
(4,'Sécurité Web','Sécurité Applicative'),
(5,'Authentification','Défense & Protection'),
(6,'Vulnérabilités','Menaces & Attaques'),
(7,'Ingénierie sociale','Menaces & Attaques'),
(8,'Bonnes pratiques','Sécurité Applicative'),
(9,'Sécurité des données','Défense & Protection'),
(10,'Sécurité mobile','Sécurité Applicative'),
(11,'Développement sécurisé','Sécurité Applicative'),
(12,'API & Web Services','Sécurité Applicative'),
(13,'Sécurité côté client','Sécurité infrastructures & réseaux'),
(14,'Sécurité côté serveur','Sécurité infrastructures & réseaux'),
(15,'Outils & Analyse','Défense & Protection'),
(16,'DevSecOps','Sécurité infrastructures & réseaux'),
(18,'Réseaux sociaux','Réseaux sociaux & Cyber Harcèlement'),
(19,'Cyber Harcèlement','Réseaux sociaux & Cyber Harcèlement');
/*!40000 ALTER TABLE `categories` ENABLE KEYS */;
COMMIT;
SET AUTOCOMMIT=@OLD_AUTOCOMMIT;

--
-- Table structure for table `conceptcyber`
--

DROP TABLE IF EXISTS `conceptcyber`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `conceptcyber` (
  `disponibilite` int(1) DEFAULT NULL COMMENT '1 si appartient au concept, 0 si non',
  `integrite` int(1) DEFAULT NULL COMMENT '1 si appartient au concept, 0 si non',
  `confidentialite` int(1) DEFAULT NULL COMMENT '1 si appartient au concept, 0 si non',
  `tracabilite` int(1) DEFAULT NULL COMMENT '1 si appartient au concept, 0 si non',
  `id_mot_cle` int(11) NOT NULL COMMENT 'id faisant reference au mot present dans la table mot_cle',
  `id` int(11) NOT NULL AUTO_INCREMENT,
  PRIMARY KEY (`id`),
  UNIQUE KEY `uq_conceptcyber_mot` (`id_mot_cle`),
  KEY `conceptcyber_mot_cle_id_fk` (`id_mot_cle`),
  CONSTRAINT `conceptcyber_mot_cle_id_fk` FOREIGN KEY (`id_mot_cle`) REFERENCES `mot_cle` (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=79 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_bin;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `conceptcyber`
--

SET @OLD_AUTOCOMMIT=@@AUTOCOMMIT, @@AUTOCOMMIT=0;
/*!40000 ALTER TABLE `conceptcyber` DISABLE KEYS */;
INSERT INTO `conceptcyber` (`disponibilite`, `integrite`, `confidentialite`, `tracabilite`, `id_mot_cle`, `id`) VALUES (1,1,1,1,3,1),
(1,1,0,0,4,2),
(0,1,1,0,5,3),
(0,1,1,0,7,4),
(0,1,1,0,8,5),
(0,0,1,1,10,6),
(0,1,1,0,11,7),
(0,0,1,1,12,8),
(0,1,0,1,18,9),
(0,1,1,1,20,10),
(0,1,0,0,22,11),
(0,1,1,0,23,12),
(0,1,1,0,24,13),
(0,1,1,1,25,14),
(0,1,0,1,26,15),
(0,1,1,1,27,16),
(0,0,0,1,28,17),
(1,1,0,1,29,18),
(1,1,1,1,30,19),
(0,1,0,1,32,20),
(1,1,0,1,34,21),
(1,0,0,0,38,22),
(0,1,1,0,44,23),
(1,1,0,0,46,24),
(0,1,1,1,51,25),
(0,0,1,0,55,26),
(0,0,1,0,60,27),
(1,1,0,1,61,28),
(0,0,0,1,35,60),
(1,1,1,1,31,67),
(0,0,0,0,33,77),
(1,1,1,1,21,78);
/*!40000 ALTER TABLE `conceptcyber` ENABLE KEYS */;
COMMIT;
SET AUTOCOMMIT=@OLD_AUTOCOMMIT;
/*!50003 SET @saved_cs_client      = @@character_set_client */ ;
/*!50003 SET @saved_cs_results     = @@character_set_results */ ;
/*!50003 SET @saved_col_connection = @@collation_connection */ ;
/*!50003 SET character_set_client  = utf8mb4 */ ;
/*!50003 SET character_set_results = utf8mb4 */ ;
/*!50003 SET collation_connection  = utf8mb4_uca1400_ai_ci */ ;
/*!50003 SET @saved_sql_mode       = @@sql_mode */ ;
/*!50003 SET sql_mode              = 'IGNORE_SPACE,STRICT_TRANS_TABLES,ERROR_FOR_DIVISION_BY_ZERO,NO_AUTO_CREATE_USER,NO_ENGINE_SUBSTITUTION' */ ;
/*!50032 DROP TRIGGER IF EXISTS `before_update_concept_cyber` */;
DELIMITER ;;
/*!50003 CREATE*/ /*!50003 trigger before_update_concept_cyber
    after update
    on conceptcyber
    for each row
begin
    DECLARE v_question INT DEFAULT NULL;
    SET v_question = (SELECT id FROM dict_quiz WHERE id_mot_cle = NEW.id_mot_cle LIMIT 1);

    IF v_question IS NOT NULL THEN
        DELETE FROM dict_reponse WHERE id_question = v_question;
        IF NEW.disponibilite   = 1 THEN INSERT INTO dict_reponse (id_question, id_concept) VALUES (v_question, 1); END IF;
        IF NEW.integrite       = 1 THEN INSERT INTO dict_reponse (id_question, id_concept) VALUES (v_question, 2); END IF;
        IF NEW.confidentialite = 1 THEN INSERT INTO dict_reponse (id_question, id_concept) VALUES (v_question, 3); END IF;
        IF NEW.tracabilite     = 1 THEN INSERT INTO dict_reponse (id_question, id_concept) VALUES (v_question, 4); END IF;
    END IF;end 
*/;;
DELIMITER ;
/*!50003 SET sql_mode              = @saved_sql_mode */ ;
/*!50003 SET character_set_client  = @saved_cs_client */ ;
/*!50003 SET character_set_results = @saved_cs_results */ ;
/*!50003 SET collation_connection  = @saved_col_connection */ ;

--
-- Table structure for table `definition`
--

DROP TABLE IF EXISTS `definition`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `definition` (
  `concept_nom` char(25) NOT NULL,
  `definition_concept` text DEFAULT NULL,
  `definition_concept_court` varchar(250) DEFAULT NULL,
  PRIMARY KEY (`concept_nom`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_uca1400_ai_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `definition`
--

SET @OLD_AUTOCOMMIT=@@AUTOCOMMIT, @@AUTOCOMMIT=0;
/*!40000 ALTER TABLE `definition` DISABLE KEYS */;
INSERT INTO `definition` (`concept_nom`, `definition_concept`, `definition_concept_court`) VALUES ('Confidentialité','La confidentialité garantit que l\'information n\'est accessible qu\'aux personnes ou aux systèmes autorisés.','Seules les personnes autorisées peuvent accéder à l\'information.'),
('disponibilité','La disponibilité garantit que les systèmes, les services et les données sont accessibles et utilisables au moment voulu par les personnes autorisées.','Les ressources sont accessibles quand on en a besoin.'),
('intégrité','L\'intégrité garantit que les données et les systèmes sont exacts, complets et n\'ont pas été modifiés de façon non autorisée, que ce soit volontairement ou par accident.','Les données restent exactes et ne sont pas altérées sans autorisation.'),
('Traçabilité','La traçabilité garantit que chaque action effectuée sur un système peut être retrouvée et attribuée à son auteur : qui a fait quoi, quand et comment. Elle permet d\'enquêter après un incident et d\'apporter des preuves.','Chaque action peut être retrouvée et rattachée à son auteur.');
/*!40000 ALTER TABLE `definition` ENABLE KEYS */;
COMMIT;
SET AUTOCOMMIT=@OLD_AUTOCOMMIT;

--
-- Table structure for table `dict_quiz`
--

DROP TABLE IF EXISTS `dict_quiz`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `dict_quiz` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `id_mot_cle` int(11) DEFAULT NULL,
  `question` text NOT NULL COMMENT 'text associé a la question correspondant au mot clé ',
  `explication` text DEFAULT NULL COMMENT 'explication suite a une bonne ou mauvaise reponse ',
  PRIMARY KEY (`id`),
  KEY `fk_quiz_conceptcyber` (`id_mot_cle`),
  CONSTRAINT `1` FOREIGN KEY (`id_mot_cle`) REFERENCES `mot_cle` (`id`) ON DELETE CASCADE,
  CONSTRAINT `fk_quiz_conceptcyber` FOREIGN KEY (`id_mot_cle`) REFERENCES `conceptcyber` (`id_mot_cle`) ON DELETE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=241 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_uca1400_ai_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `dict_quiz`
--

SET @OLD_AUTOCOMMIT=@@AUTOCOMMIT, @@AUTOCOMMIT=0;
/*!40000 ALTER TABLE `dict_quiz` DISABLE KEYS */;
INSERT INTO `dict_quiz` (`id`, `id_mot_cle`, `question`, `explication`) VALUES (1,3,'Un équipement filtre le trafic réseau entrant et sortant selon des règles. Quels critères de sécurité protège-t-il ?','Un pare-feu filtre le trafic réseau selon des règles : il bloque les accès non autorisés (confidentialité), empêche les modifications malveillantes (intégrité), garde le service accessible (disponibilité) et permet de journaliser les connexions (traçabilité).'),
(2,4,'Un employé ouvre une pièce jointe, tous ses fichiers sont chiffrés et une rançon est exigée. Quels critères sont atteints ?','Un ransomware chiffre les fichiers et bloque l\'accès aux données : il attaque la disponibilité, et l\'intégrité puisque les fichiers sont modifiés.'),
(3,5,'Un utilisateur se connecte à un site dont l\'adresse commence par https et affiche un cadenas. Quels critères sont assurés ?','HTTPS chiffre les échanges avec TLS : personne ne peut les lire en route (confidentialité) ni les modifier (intégrité).'),
(4,7,'Un attaquant saisit du code dans un champ de formulaire et obtient le contenu de la base de données. Quels critères sont compromis ?','L\'injection SQL permet de lire ou de modifier le contenu d\'une base de données : elle menace la confidentialité et l\'intégrité.'),
(5,8,'Un script malveillant posté dans un commentaire s\'exécute chez chaque visiteur de la page. Quels critères sont menacés ?','Le XSS exécute un script malveillant chez les visiteurs : il permet de voler des informations (confidentialité) et de modifier ce que la page affiche (intégrité).'),
(6,10,'Un mot de passe long, mêlant majuscules, chiffres et symboles, est difficile à deviner. Quels critères aide-t-il à garantir ?','Un mot de passe fort empêche qu\'on devine l\'accès d\'un compte (confidentialité) et permet de savoir qui a fait quoi avec ce compte (traçabilité).'),
(7,11,'Un télétravailleur se connecte au réseau de l\'entreprise via un tunnel chiffré depuis un Wi-Fi public. Quels critères sont protégés ?','Le VPN chiffre le trafic dans un tunnel : il protège contre l\'espionnage (confidentialité) et contre la modification des données en transit (intégrité).'),
(8,12,'Après son mot de passe, l\'utilisateur doit saisir un code reçu sur son téléphone. Quels critères renforce-t-on ?','Le second facteur prouve l\'identité de la personne : il protège l\'accès aux données (confidentialité) et garantit que les actions sont attribuées à leur vrai auteur (traçabilité).'),
(9,18,'Un site stocke une empreinte irréversible des mots de passe plutôt que les mots de passe eux-mêmes. Quels critères cela sert-il ?','Le hash produit une empreinte : si la donnée change, l\'empreinte change, ce qui garantit l\'intégrité et permet de vérifier ce qui a été modifié (traçabilité).'),
(10,20,'Un message est chiffré avec la clé publique du destinataire, seule sa clé privée peut l\'ouvrir. Quels critères sont assurés ?','Avec une paire de clés, seul le destinataire peut lire le message (confidentialité) ; la signature prouve qu\'il n\'a pas été modifié (intégrité) et qu\'il vient bien de son auteur (traçabilité).'),
(11,22,'Avant d\'être traitées, les données saisies par les utilisateurs sont nettoyées et filtrées. Quels critères protège-t-on ?','Nettoyer les données saisies avant de les traiter empêche d\'y glisser du code malveillant : cela protège l\'intégrité.'),
(12,23,'Le serveur indique au navigateur quelles sources de scripts sont autorisées sur la page. Quels critères sont protégés ?','La CSP limite les sources de scripts autorisées dans la page : elle empêche l\'injection de code (intégrité) et le vol de données (confidentialité).'),
(13,24,'Une API n\'accepte les appels navigateur que depuis certaines origines déclarées. Quels critères sont protégés ?','CORS décide quelles origines peuvent appeler une API : il évite que des sites non autorisés lisent des données (confidentialité) ou en modifient (intégrité).'),
(14,25,'Un jeton signé contenant l\'identité de l\'utilisateur est transmis à chaque requête. Quels critères garantit-il ?','Un JWT signé identifie l\'utilisateur : la signature empêche la falsification (intégrité), il protège l\'accès (confidentialité) et relie chaque requête à un utilisateur (traçabilité).'),
(15,26,'Un jeton unique dans un formulaire empêche un site tiers de déclencher une action au nom de l\'utilisateur connecté. Quels critères protège-t-il ?','Le jeton CSRF empêche un site tiers de déclencher une action à la place de l\'utilisateur : il protège l\'intégrité des actions et leur attribution à leur vrai auteur (traçabilité).'),
(16,27,'L\'identifiant de session est régénéré, expire après inactivité et le cookie est protégé. Quels critères sont assurés ?','Protéger la session évite qu\'un attaquant prenne la place de l\'utilisateur : cela préserve la confidentialité, l\'intégrité des actions et leur traçabilité.'),
(17,28,'Les connexions et actions sensibles sont enregistrées dans des journaux protégés contre la modification. Quels critères sert-on ?','Les journaux enregistrent qui a fait quoi et quand : c\'est la définition même de la traçabilité.'),
(18,29,'Un outil automatisé recherche les failles connues sur les serveurs et applications. Quels critères aide-t-on à protéger ?','Le scan repère les failles avant les attaquants : il aide à garder le service disponible, les données intègres et laisse une trace des faiblesses détectées.'),
(19,30,'Le déploiement automatisé intègre des tests de sécurité, une analyse des dépendances et la gestion des secrets. Quels critères sont protégés ?','Un pipeline sécurisé contrôle le code à chaque déploiement : il évite de livrer des failles qui menaceraient la disponibilité, l\'intégrité ou la confidentialité, et chaque livraison reste tracée.'),
(20,32,'Une équipe évalue les risques et les menaces pesant sur le système d\'information. Quels critères examine-t-elle ?','Analyser la sécurité, c\'est auditer et documenter les risques : on garde une trace de l\'état du système, ce qui relève de la traçabilité.'),
(21,34,'Les données devenues inactives sont conservées à long terme, de façon sécurisée et récupérable. Quels critères sont concernés ?','Archiver conserve les données sur le long terme : elles restent accessibles (disponibilité), inchangées (intégrité) et retrouvables avec leur historique (traçabilité).'),
(22,38,'Un site est saturé par des milliers de requêtes simultanées et devient inaccessible. Quels critères sont atteints ?','Un DDoS sature un service de requêtes pour le rendre inaccessible : il attaque uniquement la disponibilité.'),
(23,44,'Des données sont rendues illisibles sans la clé de déchiffrement. Quels critères protège-t-on ?','Chiffrer rend les données illisibles sans la clé : cela protège la confidentialité et l\'intégrité, car on ne peut pas les modifier de façon cohérente sans la clé.'),
(24,46,'Un malware chiffre les documents d\'un poste et réclame un paiement en bitcoins pour la clé. Quels critères sont compromis ?','CryptoLocker est un ransomware : il chiffre les fichiers (intégrité) et les rend inutilisables tant que la rançon n\'est pas payée (disponibilité).'),
(25,51,'Un utilisateur standard obtient des droits administrateur qu\'il n\'aurait pas dû avoir. Quels critères sont menacés ?','Obtenir des droits non prévus permet de lire des données (confidentialité), de les modifier (intégrité) et d\'agir sans que les actions soient attribuées au bon compte (traçabilité).'),
(26,55,'Un programme espion enregistre discrètement tout ce qui est tapé au clavier. Quels critères sont compromis ?','Un keylogger enregistre ce qui est tapé au clavier, notamment les mots de passe : il attaque la confidentialité.'),
(27,60,'Un e-mail imitant une banque pousse la victime à saisir ses identifiants sur un faux site. Quels critères sont atteints ?','Le phishing pousse la victime à donner elle-même ses identifiants : c\'est une atteinte à la confidentialité.'),
(28,61,'Un document fixe la durée de conservation de chaque type de données avant suppression. Quels critères sont concernés ?','Cette politique fixe quelles données garder, combien de temps et comment : elles restent disponibles, intègres et leur historique est traçable pendant la durée prévue.');
/*!40000 ALTER TABLE `dict_quiz` ENABLE KEYS */;
COMMIT;
SET AUTOCOMMIT=@OLD_AUTOCOMMIT;

--
-- Table structure for table `dict_reponse`
--

DROP TABLE IF EXISTS `dict_reponse`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `dict_reponse` (
  `id_question` int(11) NOT NULL,
  `id_concept` int(11) NOT NULL COMMENT 'id faisant reference au concept ( 1 = DISPONIBILITE , 2 = INTEGRITE, 3 = CONFIDENTIALITE, 4 = TRACABILITE )',
  PRIMARY KEY (`id_question`,`id_concept`),
  KEY `id_concept` (`id_concept`),
  CONSTRAINT `fk_reponse_question` FOREIGN KEY (`id_question`) REFERENCES `dict_quiz` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_uca1400_ai_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `dict_reponse`
--

SET @OLD_AUTOCOMMIT=@@AUTOCOMMIT, @@AUTOCOMMIT=0;
/*!40000 ALTER TABLE `dict_reponse` DISABLE KEYS */;
INSERT INTO `dict_reponse` (`id_question`, `id_concept`) VALUES (1,1),
(2,1),
(18,1),
(19,1),
(21,1),
(22,1),
(24,1),
(28,1),
(1,2),
(2,2),
(3,2),
(4,2),
(5,2),
(7,2),
(9,2),
(10,2),
(11,2),
(12,2),
(13,2),
(14,2),
(15,2),
(16,2),
(18,2),
(19,2),
(20,2),
(21,2),
(23,2),
(24,2),
(25,2),
(28,2),
(1,3),
(3,3),
(4,3),
(5,3),
(6,3),
(7,3),
(8,3),
(10,3),
(12,3),
(13,3),
(14,3),
(16,3),
(19,3),
(23,3),
(25,3),
(26,3),
(27,3),
(1,4),
(6,4),
(8,4),
(9,4),
(10,4),
(14,4),
(15,4),
(16,4),
(17,4),
(18,4),
(19,4),
(20,4),
(21,4),
(25,4),
(28,4);
/*!40000 ALTER TABLE `dict_reponse` ENABLE KEYS */;
COMMIT;
SET AUTOCOMMIT=@OLD_AUTOCOMMIT;

--
-- Table structure for table `lien_utile`
--

DROP TABLE IF EXISTS `lien_utile`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `lien_utile` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `titre` varchar(125) NOT NULL,
  `description` varchar(100) NOT NULL,
  `lien` text NOT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=7 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_bin;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `lien_utile`
--

SET @OLD_AUTOCOMMIT=@@AUTOCOMMIT, @@AUTOCOMMIT=0;
/*!40000 ALTER TABLE `lien_utile` DISABLE KEYS */;
INSERT INTO `lien_utile` (`id`, `titre`, `description`, `lien`) VALUES (2,'Have I Been Pwned','Vérifier si son adresse email ou mot de passe à déjà fuité','https://haveibeenpwned.com/'),
(4,'PasswordMonster','Outil pour vérifier la force de vos mots de passes','https://www.passwordmonster.com/'),
(5,'Cybermalveillance.gouv.fr','Assistance de prévention en cybersécurité','https://www.cybermalveillance.gouv.fr/'),
(6,'CNIL','Formez vous au RGPD avec le mooc de la CNIL et obtenez une certification reconnu par l\'Etat','https://www.cnil.fr/fr/comprendre-le-rgpd/le-mooc-de-la-cnil');
/*!40000 ALTER TABLE `lien_utile` ENABLE KEYS */;
COMMIT;
SET AUTOCOMMIT=@OLD_AUTOCOMMIT;

--
-- Table structure for table `mot_cle`
--

DROP TABLE IF EXISTS `mot_cle`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `mot_cle` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `mot` varchar(100) NOT NULL,
  `definition` text NOT NULL,
  `definition_complete` text DEFAULT NULL,
  `id_auteur` int(11) DEFAULT NULL,
  `date_ajout` datetime DEFAULT current_timestamp(),
  `date_modif` datetime DEFAULT NULL,
  `statut` tinyint(1) NOT NULL DEFAULT 3 COMMENT '1 si publié et accepter 2 sir refuser 3 si en attente de validation sinon 0',
  PRIMARY KEY (`id`),
  KEY `id_auteur` (`id_auteur`),
  CONSTRAINT `id_auteur` FOREIGN KEY (`id_auteur`) REFERENCES `utilisateurs` (`id`) ON UPDATE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=73 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_bin;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `mot_cle`
--

SET @OLD_AUTOCOMMIT=@@AUTOCOMMIT, @@AUTOCOMMIT=0;
/*!40000 ALTER TABLE `mot_cle` DISABLE KEYS */;
INSERT INTO `mot_cle` (`id`, `mot`, `definition`, `definition_complete`, `id_auteur`, `date_ajout`, `date_modif`, `statut`) VALUES (3,'Firewall ( Pare-feu)','Programme ou un dispositif matériel qui analyse le trafic réseau entrant et sortant et, sur la base de règles prédéterminées, crée une barrière pour bloquer les virus et les attaquants.','',NULL,'2025-07-04 00:16:07','2025-12-20 16:06:15',1),
(4,'Ransomware','Logiciel malveillant qui chiffre les données d’un utilisateur et demande une rançon pour les déchiffrer.','',NULL,'2025-07-04 00:16:07','2025-12-20 16:07:25',1),
(5,'HTTPS','Protocole sécurisé de communication sur Internet, utilisant TLS.','',NULL,'2025-07-04 00:16:07','2025-12-20 16:08:15',1),
(7,'Injection SQL','Attaque qui consiste à injecter du code SQL malicieux dans un formulaire pour accéder à une base de données.','',NULL,'2025-07-04 00:16:07','2025-12-20 16:08:46',1),
(8,'XSS','Cross-Site Scripting : attaque visant à injecter du code JavaScript malveillant dans une page web.','',NULL,'2025-07-04 00:16:07','2025-12-20 16:09:13',1),
(9,'Hameçonnage vocal','Variante du phishing par téléphone ou message vocal.',NULL,NULL,'2025-07-04 00:16:07',NULL,1),
(10,'Mot de passe fort','Mot de passe difficile à deviner, contenant lettres, chiffres et caractères spéciaux.','Un mot de passe fort est un secret d’authentification conçu pour protéger l’accès à un compte ou à un système informatique contre les accès non autorisés. Selon les recommandations de la CNIL, un mot de passe doit présenter un niveau de robustesse suffisant afin de résister aux attaques par force brute, par dictionnaire ou par compromission de données.\r\n\r\nUn mot de passe est considéré comme fort lorsqu’il respecte notamment les critères suivants :\r\n\r\nIl contient au minimum 12 caractères (ou 8 caractères s’il est combiné à un second facteur d’authentification).\r\n\r\nIl est composé d’une combinaison variée de caractères :\r\n\r\nlettres majuscules,\r\n\r\nlettres minuscules,\r\n\r\nchiffres,\r\n\r\ncaractères spéciaux.\r\n\r\nIl n’a aucun lien direct avec l’utilisateur (nom, prénom, date de naissance, identifiant, etc.).\r\n\r\nIl n’est pas réutilisé sur plusieurs services.\r\n\r\nIl est renouvelé périodiquement lorsqu’il existe un risque de compromission.\r\n\r\nIl est stocké de manière sécurisée par le service (hachage avec un algorithme robuste et salé).\r\n\r\nLa CNIL recommande également l’usage de phrases de passe longues et faciles à mémoriser (ex. : “MonChat!Boit3CafésParJour”), ainsi que l’activation d’une authentification multifacteur (MFA) lorsque cela est possible, afin de renforcer la sécurité globale.',NULL,'2025-07-04 00:16:07','2025-12-20 16:11:22',1),
(11,'VPN','Réseau privé virtuel qui chiffre les connexions Internet pour protéger la confidentialité.','Un VPN (Virtual Private Network ou réseau privé virtuel) est une technologie permettant de créer une connexion sécurisée et chiffrée entre un appareil (ordinateur, smartphone, tablette) et un réseau distant, généralement via Internet.\r\n\r\nLe VPN fonctionne en établissant un tunnel de communication chiffré entre l’utilisateur et un serveur VPN. Toutes les données qui transitent dans ce tunnel sont protégées contre l’interception, l’espionnage ou la modification par des tiers, notamment sur des réseaux non sécurisés comme le Wi-Fi public.\r\n\r\nLes principaux objectifs d’un VPN sont :\r\n\r\nLa confidentialité des communications grâce au chiffrement des données.\r\n\r\nL’intégrité des informations échangées.\r\n\r\nL’authentification de l’utilisateur et du serveur distant.\r\n\r\nLa dissimulation de l’adresse IP réelle de l’utilisateur, remplacée par celle du serveur VPN.\r\n\r\nUn VPN est couramment utilisé pour :\r\n\r\nsécuriser l’accès à un réseau d’entreprise à distance (télétravail),\r\n\r\nprotéger la navigation sur des réseaux publics,\r\n\r\ncontourner certaines restrictions géographiques ou censures,\r\n\r\nrenforcer la protection de la vie privée en ligne.\r\n\r\nIl existe différents types de VPN, tels que :\r\n\r\nVPN d’accès distant (utilisateurs nomades),\r\n\r\nVPN site à site (connexion entre réseaux),\r\n\r\nVPN commerciaux (services grand public).\r\n\r\n⚠️ Bien qu’un VPN améliore la confidentialité, il ne garantit pas l’anonymat total et n’exempte pas l’utilisateur de respecter les lois en vigueur. Le niveau de sécurité dépend du protocole utilisé (OpenVPN, WireGuard, IPsec, etc.) et de la politique du fournisseur VPN.',NULL,'2025-07-04 00:16:07','2025-12-20 16:14:02',1),
(12,'Double authentification','Méthode de sécurité demandant deux preuves d’identité avant d’autoriser l’accès.',NULL,NULL,'2025-07-04 00:16:07',NULL,1),
(14,'Social engineering (Ingénierie sociale)','Manipulation psychologique visant à obtenir des informations sensibles.',NULL,NULL,'2025-07-04 00:16:07',NULL,1),
(15,'Zero-Day','Vulnérabilité inconnue de l’éditeur d’un logiciel et exploitée par des attaquants.',NULL,NULL,'2025-07-04 00:16:07',NULL,1),
(16,'Backdoor','Porte dérobée permettant un accès secret non autorisé à un système.','',NULL,'2025-07-04 00:16:07','2025-12-16 15:57:16',1),
(17,'Sécurité par obscurité','Méthode consistant à cacher le fonctionnement d’un système au lieu de le sécuriser.',NULL,NULL,'2025-07-04 00:16:07',NULL,1),
(18,'Hash','Fonction mathématique transformant une donnée en une empreinte unique.',NULL,NULL,'2025-07-04 00:16:07',NULL,1),
(19,'Man-in-the-Middle','Attaque où un tiers intercepte la communication entre deux parties sans qu’elles le sachent.',NULL,NULL,'2025-07-04 00:16:07',NULL,1),
(20,'Cryptographie asymétrique','Système de chiffrement utilisant une paire de clés publique/privée.',NULL,NULL,'2025-07-04 00:16:07',NULL,1),
(21,'OWASP Top 10','Liste des 10 principales vulnérabilités de sécurité des applications web publiée par l’OWASP.',NULL,NULL,'2025-07-04 00:16:07',NULL,1),
(22,'Sanitisation','Nettoyage des données entrées par l’utilisateur pour prévenir les injections et attaques XSS.',NULL,NULL,'2025-07-04 00:16:07',NULL,1),
(23,'CSP (Content Security Policy)','En-tête HTTP pour prévenir les attaques XSS en définissant les sources autorisées de contenu.',NULL,NULL,'2025-07-04 00:16:07',NULL,1),
(24,'CORS','Mécanisme de sécurité qui contrôle les accès inter-domaines aux ressources web.',NULL,NULL,'2025-07-04 00:16:07',NULL,1),
(25,'JWT','JSON Web Token : standard d’authentification et d’échange sécurisé d’informations entre client et serveur.',NULL,NULL,'2025-07-04 00:16:07',NULL,1),
(26,'Token CSRF','Jeton unique pour chaque formulaire afin de prévenir les attaques CSRF.',NULL,NULL,'2025-07-04 00:16:07',NULL,1),
(27,'Sécurité des sessions','Ensemble de pratiques pour protéger les identifiants de session (expiration, régénération, sécurisation des cookies).',NULL,NULL,'2025-07-04 00:16:07',NULL,1),
(28,'Logging sécurisé','Technique de journalisation sans exposer d’informations sensibles (pas de mot de passe ou token).',NULL,NULL,'2025-07-04 00:16:07',NULL,1),
(29,'Scan de vulnérabilités','Analyse automatique du code ou de l’application pour détecter les failles connues.',NULL,NULL,'2025-07-04 00:16:07',NULL,1),
(30,'Pipeline CI/CD sécurisé','Intégration de la sécurité dans les pipelines de build et de déploiement.',NULL,NULL,'2025-07-04 00:16:07',NULL,1),
(31,'Adresse IP','Une adresse IP (Internet Protocol) est une étiquette numérique unique attribuée à chaque appareil connecté à un réseau informatique qui utilise le protocole Internet pour communiquer.','vLorem ipsum dolor sit amet, consectetur adipisicing elit. Eum molestias nostrum voluptate voluptatem! Aut deserunt dolore dolorem dolores eligendi, id maxime mollitia nobis officiis placeat repellendus repudiandae sapiente velit Lorem ipsum dolor sit amet, consectetur adipisicing elit. Accusamus, aliquam amet atque earum expedita facilis minus odit sint! Architecto doloribus ex hic molestias mollitia quasi quibusdam repellat sapiente tenetur ut?\r\nLorem ipsum dolor sit amet, consectetur adipisicing elit. Eum molestias nostrum voluptate voluptatem! Aut deserunt dolore dolorem dolores eligendi, id maxime mollitia nobis officiis placeat repellendus repudiandae sapiente velit Lorem ipsum dolor sit amet, consectetur adipisicing elit. Accusamus, aliquam amet atque earum expedita facilis minus odit sint! Architecto doloribus ex hic molestias mollitia quasi quibusdam repellat sapiente tenetur ut?\r\n\r\n\r\nLorem ipsum dolor sit amet, consectetur adipisicing elit. Eum molestias nostrum voluptate voluptatem! Aut deserunt dolore dolorem dolores eligendi, id maxime mollitia nobis officiis placeat repellendus repudiandae sapiente velit Lorem ipsum dolor sit amet, consectetur adipisicing elit. Accusamus, aliquam amet atque earum expedita facilis minus odit sint! Architecto doloribus ex hic molestias mollitia quasi quibusdam repellat sapiente tenetur ut?\r\n\r\n\r\n\r\nLorem ipsum dolor sit amet, consectetur adipisicing elit. Eum molestias nostrum voluptate voluptatem! Aut deserunt dolore dolorem dolores eligendi, id maxime mollitia nobis officiis placeat repellendus repudiandae sapiente velit Lorem ipsum dolor sit amet, consectetur adipisicing elit. Accusamus, aliquam amet atque earum expedita facilis minus odit sint! Architecto doloribus ex hic molestias mollitia quasi quibusdam repellat sapiente tenetur ut?\r\n',NULL,'2025-07-04 00:16:07','2025-12-18 09:05:36',1),
(32,'Analyse de la cybersécurité','Une entreprise a besoin de l’analyse de la cybersécurité ou des cybersecurity data analytics pour déterminer la cause d\'un incident et collecter des données pour des enquêtes futures.','',NULL,'2025-07-04 00:16:07','2025-12-17 20:07:49',1),
(33,'Analyse prédictive','L\'analyse prédictive produit des statistiques et des modèles de données utilisés par les entreprises pour faire des prédictions.','L’analyse prédictive est une discipline de l’analyse de données qui consiste à utiliser des données historiques, des méthodes statistiques, des algorithmes de machine learning et parfois de l’intelligence artificielle afin de prévoir des événements futurs ou des comportements probables.\r\n\r\nElle repose sur l’identification de tendances, de corrélations et de modèles au sein de grands volumes de données (big data). Ces modèles sont ensuite appliqués à de nouvelles données pour estimer la probabilité qu’un événement se produise.\r\n\r\nLes principales étapes de l’analyse prédictive sont :\r\n\r\n- Collecte des données (historiques, comportementales, contextuelles),\r\n- Nettoyage et préparation des données,\r\n- Choix et entraînement des modèles prédictifs,\r\n- Évaluation des performances du modèle,\r\n- Exploitation des résultats pour la prise de décision.\r\n\r\nLes techniques couramment utilisées incluent :\r\n- la régression statistique,\r\n- les arbres de décision,\r\n- les réseaux de neurones,\r\n- les forêts aléatoires (random forest), \r\n- les modèles de classification et de clustering.\r\n\r\nL’analyse prédictive est utilisée dans de nombreux domaines, notamment :\r\n- marketing (prévision du comportement client),\r\n- finance (détection de fraude, gestion des risques),\r\n- santé (prévision de maladies ou de rechutes),\r\n- industrie (maintenance prédictive),\r\n- cybersécurité (anticipation des attaques et détection d’anomalies).\r\n\r\n⚠️ Les résultats de l’analyse prédictive sont probabilistes et non certains. Leur fiabilité dépend fortement de la qualité des données, du choix des modèles et de l’absence de biais. De plus, son usage doit respecter les réglementations en vigueur, notamment le RGPD, lorsque des données personnelles sont traitées.',NULL,'2025-07-04 00:16:07','2025-12-20 16:21:48',1),
(34,'Archivage des données','L\'archivage des données est le processus qui consiste à collecter des données anciennes et à les déplacer vers un emplacement sécurisé afin de pouvoir les récupérer si nécessaire dans le cadre d\'une expertise informatique judiciaire.','PROUTTTTTTTTTTTTTTTTTTTTTTTTTTTTTTTTTTTTTTTTTTTTTTT',NULL,'2025-07-04 00:16:07','2025-12-17 20:05:43',1),
(35,'Arnaques par email','L’email est l\'un des moyens les plus efficaces pour communiquer avec quiconque. Mais c\'est aussi l\'un des principaux outils utilisés par les attaquants pour voler de l\'argent, des identifiants de compte et des informations sensibles.',NULL,NULL,'2025-07-04 00:16:07',NULL,1),
(36,'Attaque de type “Adversary-in-the-Middle”','Une attaque de type “adversary-in-the-middle” (AiTM), par définition, est une forme d\'écoute et de vol de données où un attaquant intercepte les données d\'un expéditeur à un destinataire, puis du destinataire à l\'expéditeur.','Une attaque MITM (Man-In-The-Middle, ou attaque de l’homme du milieu) est une attaque informatique dans laquelle un attaquant s’interpose à l’insu des parties légitimes entre deux entités qui communiquent (par exemple un utilisateur et un serveur).\r\n\r\nL’attaquant intercepte, surveille, modifie ou redirige les communications échangées, tout en se faisant passer alternativement pour chaque partie. Les victimes croient communiquer directement entre elles alors que les données transitent par l’attaquant.\r\n\r\nLes objectifs d’une attaque MITM peuvent inclure :\r\n\r\nle vol d’identifiants (mots de passe, cookies de session),\r\n\r\nl’espionnage des données (messages, informations personnelles),\r\n\r\nla modification du contenu des communications,\r\n\r\nl’injection de code malveillant.\r\n\r\nLes techniques courantes de MITM incluent :\r\n\r\nl’ARP spoofing/poisoning sur un réseau local,\r\n\r\nle DNS spoofing,\r\n\r\nles faux points d’accès Wi-Fi (evil twin),\r\n\r\nl’interception de connexions non chiffrées (HTTP),\r\n\r\nl’utilisation de certificats TLS frauduleux ou compromis.\r\n\r\nLes conséquences d’une attaque MITM peuvent être graves, notamment en termes de confidentialité, d’intégrité et d’authenticité des données.\r\n\r\nLes principales mesures de protection contre les attaques MITM sont :\r\n\r\nl’utilisation systématique du chiffrement TLS/HTTPS,\r\n\r\nla vérification des certificats,\r\n\r\nl’usage de VPN sur les réseaux publics,\r\n\r\nl’activation de l’authentification forte (MFA),\r\n\r\nla sécurisation des réseaux locaux.',NULL,'2025-07-04 00:16:07','2025-12-20 16:18:50',1),
(37,'Attaque par brute force','Une attaque par bruteforce, ou force brute en français, est une méthode de craquage de mots de passe que les cybercriminels utilisent pour déterminer les informations d’identification des comptes, en particulier les mots de passe.',NULL,NULL,'2025-07-04 00:16:07',NULL,1),
(38,'Attaque par déni de service distribué (DDoS)','Une attaque par déni de service (DDoS) est une tentative malveillante de perturber le trafic normal sur un serveur, un service ou un réseau ciblé en submergeant la cible ou son infrastructure environnante par un flot de trafic Internet.',NULL,NULL,'2025-07-04 00:16:07',NULL,1),
(39,'Attaque watering hole, ou attaque par point d\'eau','Une attaque watering hole est une attaque ciblée, visant à compromettre les utilisateurs d\'un certain secteur d\'activité en infectant les sites Web qu\'ils consultent fréquemment et en les attirant par la ruse vers un site malveillant.',NULL,NULL,'2025-07-04 00:16:07',NULL,1),
(40,'BYOD','Une politique de BYOD ou “bring-your-own-device” (en français, littéralement&nbsp;: “amenez votre propre appareil”) permet aux employés et aux autres membres du personnel d\'apporter leurs ordinateurs portables et leurs smartphones personnels au travail et de les connecter au réseau de l\'entreprise.',NULL,NULL,'2025-07-04 00:16:07',NULL,1),
(41,'Catfishing','En cybersécurité, le catfishing désigne la fabrication d\'une fausse identité en ligne par un cybercriminel à des fins de tromperie, de fraude ou d\'exploitation.',NULL,NULL,'2025-07-04 00:16:07',NULL,1),
(42,'Cheval de troie d\'accès à distance (RAT)','Pour les développeurs de malwares, prendre le contrôle à distance de l\'appareil d\'un utilisateur est souvent le but ultime, surtout si l’attaquant veut voler des données ou contrôler un ordinateur à distance.',NULL,NULL,'2025-07-04 00:16:07',NULL,1),
(43,'Cheval de Troie Zeus (Zbot)','Le cheval de Troie Zeus est l\'un des plus anciens malware utilisés pour voler les données bancaires',NULL,NULL,'2025-07-04 00:16:07',NULL,1),
(44,'Chiffrement','En cryptographie, le chiffrement est le processus qui consiste à coder un message ou une information de manière à ce que seules les parties autorisées puissent y accéder et que les personnes non autorisées ne puissent pas le faire.',NULL,NULL,'2025-07-04 00:16:07',NULL,1),
(45,'Cross-Site Scripting (XSS)','Le cross-site scripting, souvent connu sous le nom de XSS ou attaque par XSS, est une vulnérabilité de sécurité courante qui affecte divers types d’applications web.',NULL,NULL,'2025-07-04 00:16:07',NULL,1),
(46,'CryptoLocker','CryptoLocker est une forme de ransomware qui restreint l\'accès aux ordinateurs infectés en chiffrant leur leur contenu. Une fois infectées, les victimes doivent payer une “rançon” pour déchiffrer et récupérer leurs fichiers.',NULL,NULL,'2025-07-04 00:16:07',NULL,1),
(47,'Cyber espionnage','Le cyber espionnage, une forme très sophistiquée d’espionnage moderne, implique l’utilisation de techniques numériques par des individus, des organisations ou des gouvernements pour accéder à des informations confidentielles sans autorisation.',NULL,NULL,'2025-07-04 00:16:07',NULL,1),
(48,'Cyberattaque','Une cyberattaque est un terme général donné à toute menace permanente sur un système.',NULL,NULL,'2025-07-04 00:16:07',NULL,1),
(49,'Cybercriminalité','La cybercriminalité est devenue alarmante dans un monde où la plupart des transactions sont effectuées en ligne sur des plateformes numériques.',NULL,NULL,'2025-07-04 00:16:07',NULL,1),
(50,'Dark Web','Le dark web désigne la partie cachée et chiffrée d’internet qui est inaccessible via les navigateurs web traditionnels.',NULL,NULL,'2025-07-04 00:16:07',NULL,1),
(51,'Élévation des privilèges','L’élévation des privilèges est un vecteur de menace fréquemment exploité que les cyberattaquants utilisent pour obtenir un accès non autorisé aux systèmes et ressources d’une entreprise.',NULL,NULL,'2025-07-04 00:16:07',NULL,1),
(52,'Hacktivisme','Le terme “hacktivisme” est une combinaison des mots “hack” et “activisme”. C\'est un mot qui décrit l\'intention d\'attaquants spécifiques.',NULL,NULL,'2025-07-04 00:16:07',NULL,1),
(53,'Hygiène informatique ou cyber-hygiène','L’hygiène informatique, cyber hygiène, ou hygiène de la cybersécurité, désigne les pratiques et procédures que les individus et les organisations utilisent pour maintenir la santé et la résilience de la sécurité de leurs systèmes, appareils, réseaux et données.',NULL,NULL,'2025-07-04 00:16:07',NULL,1),
(55,'Keyloggers','Enregistreurs de frappe en français, sont des programmes qui s’exécutent en arrière-plan d’un ordinateur ou d’un autre appareil et recueillent les frappes de l’utilisateur sur son clavier.',NULL,NULL,'2025-07-04 00:16:07',NULL,1),
(56,'Machine learning (apprentissage automatique)','Le machine learning, ou apprentissage automatique, est un sous-ensemble de l’intelligence artificielle qui permet aux systèmes informatiques d’apprendre à partir de données et de s’améliorer de manière autonome sans être explicitement programmés.',NULL,NULL,'2025-07-04 00:16:07',NULL,1),
(57,'Malwares (logiciels malveillants)','Cyberattaques courantes et un terme générique désignant divers programmes malveillants conçu pour endommager, perturber ou voler des données.',NULL,NULL,'2025-07-04 00:16:07',NULL,1),
(59,'Pharming','Le pharming ressemble au phishing, car il s\'agit d\'une menace qui incite les utilisateurs à divulguer des informations privées.',NULL,NULL,'2025-07-04 00:16:07',NULL,1),
(60,'Phishing (hameçonnage)','Le phishing, ou hameçonnage en français, consiste à envoyer des emails malveillants conçus pour tromper et escroquer les utilisateurs pour qu’il révèle des informations sensibles ou personnelles.',NULL,NULL,'2025-07-04 00:16:07',NULL,1),
(61,'Politique de conservation des données','Tout plan de sauvegarde solide comporte une politique de conservation des données, qui spécifie la durée pendant laquelle votre organisation conserve les données de sauvegarde avant de les archiver, de les écraser ou de les détruire (effacer).',NULL,NULL,'2025-07-04 00:16:07',NULL,1),
(62,'Phishing','Technique d&amp;amp;#039;ingénierie sociale consistant à usurper l&amp;amp;#039;identité d&amp;amp;#039;une entité de confiance pour voler des informations sensibles comme des mots de passe ou données bancaires.',NULL,NULL,'2025-07-04 00:16:07',NULL,1),
(63,'Ransomware','Type de malware qui chiffre les fichiers d&amp;amp;#039;une victime et exige une rançon pour fournir la clé de déchiffrement.','',NULL,'2025-07-04 00:16:07','2026-01-08 10:50:16',1),
(64,'Malware','Un malware (logiciel malveillant) est un programme conçu pour nuire à un système informatique, voler des données, espionner un utilisateur ou perturber le fonctionnement normal d’un appareil (virus, ransomware, spyware, etc.).','Un malware (logiciel malveillant) est un programme conçu pour nuire à un système informatique, voler des données, espionner un utilisateur ou perturber le fonctionnement normal d’un appareil (virus, ransomware, spyware, etc.). \r\n\r\n-Un malware (logiciel malveillant) est un programme conçu pour nuire à un système informatique, voler des données, espionner un utilisateur ou Un malware (logiciel malveillant) est un programme conçu pour nuire à un système informatique, voler des données, espionner un utilisateur ou perturber le fonctionnement normal d’un appareil (virus, ransomware, spyware, etc.).Un malware (logiciel malveillant) est un programme conçu pour nuire à un système informatique, voler des données, espionner un utilisateur ou perturber le fonctionnement normal d’un appareil (virus, ransomware, spyware, etc.).',31,'2025-12-22 08:14:28',NULL,3);
/*!40000 ALTER TABLE `mot_cle` ENABLE KEYS */;
COMMIT;
SET AUTOCOMMIT=@OLD_AUTOCOMMIT;
/*!50003 SET @saved_cs_client      = @@character_set_client */ ;
/*!50003 SET @saved_cs_results     = @@character_set_results */ ;
/*!50003 SET @saved_col_connection = @@collation_connection */ ;
/*!50003 SET character_set_client  = utf8mb4 */ ;
/*!50003 SET character_set_results = utf8mb4 */ ;
/*!50003 SET collation_connection  = utf8mb4_uca1400_ai_ci */ ;
/*!50003 SET @saved_sql_mode       = @@sql_mode */ ;
/*!50003 SET sql_mode              = 'NO_AUTO_VALUE_ON_ZERO' */ ;
/*!50032 DROP TRIGGER IF EXISTS `trig_before_insert_mot_cle` */;
DELIMITER ;;
/*!50003 CREATE*/ /*!50003 TRIGGER `trig_before_insert_mot_cle` BEFORE INSERT ON `mot_cle` FOR EACH ROW BEGIN
	DECLARE role VARCHAR(12);

    -- Récupère le role de l'utilisateur
    SELECT utilisateurs.role
    INTO role
    FROM utilisateurs
    WHERE utilisateurs.id = new.id_auteur;

    -- Si il est contibuteur
    IF role = "contributeur" THEN
    	-- statut en attente de validation
    	SET new.statut = 3;
    END IF;
END 
*/;;
DELIMITER ;
/*!50003 SET sql_mode              = @saved_sql_mode */ ;
/*!50003 SET character_set_client  = @saved_cs_client */ ;
/*!50003 SET character_set_results = @saved_cs_results */ ;
/*!50003 SET collation_connection  = @saved_col_connection */ ;
/*!50003 SET @saved_cs_client      = @@character_set_client */ ;
/*!50003 SET @saved_cs_results     = @@character_set_results */ ;
/*!50003 SET @saved_col_connection = @@collation_connection */ ;
/*!50003 SET character_set_client  = utf8mb4 */ ;
/*!50003 SET character_set_results = utf8mb4 */ ;
/*!50003 SET collation_connection  = utf8mb4_uca1400_ai_ci */ ;
/*!50003 SET @saved_sql_mode       = @@sql_mode */ ;
/*!50003 SET sql_mode              = 'NO_AUTO_VALUE_ON_ZERO' */ ;
/*!50032 DROP TRIGGER IF EXISTS `trig_after_insert_mot_cle` */;
DELIMITER ;;
/*!50003 CREATE*/ /*!50003 TRIGGER `trig_after_insert_mot_cle` AFTER INSERT ON `mot_cle` FOR EACH ROW BEGIN
    DECLARE role VARCHAR(12);

    SELECT utilisateurs.role
    INTO role
    FROM utilisateurs
    WHERE id = NEW.id_auteur;

    IF role != 'admin' THEN
        INSERT INTO `mot_cle_validation` (`id_validation`, `id_mot`, `id_utilisateur`, `decision`, `date_decision`, `id_admin`)
        VALUES (NULL, NEW.id, NEW.id_auteur, NULL, NULL, NULL);
    END IF;
END 
*/;;
DELIMITER ;
/*!50003 SET sql_mode              = @saved_sql_mode */ ;
/*!50003 SET character_set_client  = @saved_cs_client */ ;
/*!50003 SET character_set_results = @saved_cs_results */ ;
/*!50003 SET collation_connection  = @saved_col_connection */ ;
/*!50003 SET @saved_cs_client      = @@character_set_client */ ;
/*!50003 SET @saved_cs_results     = @@character_set_results */ ;
/*!50003 SET @saved_col_connection = @@collation_connection */ ;
/*!50003 SET character_set_client  = utf8mb4 */ ;
/*!50003 SET character_set_results = utf8mb4 */ ;
/*!50003 SET collation_connection  = utf8mb4_uca1400_ai_ci */ ;
/*!50003 SET @saved_sql_mode       = @@sql_mode */ ;
/*!50003 SET sql_mode              = 'NO_AUTO_VALUE_ON_ZERO' */ ;
/*!50032 DROP TRIGGER IF EXISTS `trig_after_update_mot_cle` */;
DELIMITER ;;
/*!50003 CREATE*/ /*!50003 TRIGGER `trig_after_update_mot_cle` BEFORE UPDATE ON `mot_cle` FOR EACH ROW BEGIN
	 SET NEW.date_modif = NOW();
END 
*/;;
DELIMITER ;
/*!50003 SET sql_mode              = @saved_sql_mode */ ;
/*!50003 SET character_set_client  = @saved_cs_client */ ;
/*!50003 SET character_set_results = @saved_cs_results */ ;
/*!50003 SET collation_connection  = @saved_col_connection */ ;
/*!50003 SET @saved_cs_client      = @@character_set_client */ ;
/*!50003 SET @saved_cs_results     = @@character_set_results */ ;
/*!50003 SET @saved_col_connection = @@collation_connection */ ;
/*!50003 SET character_set_client  = utf8mb4 */ ;
/*!50003 SET character_set_results = utf8mb4 */ ;
/*!50003 SET collation_connection  = utf8mb4_uca1400_ai_ci */ ;
/*!50003 SET @saved_sql_mode       = @@sql_mode */ ;
/*!50003 SET sql_mode              = 'NO_AUTO_VALUE_ON_ZERO' */ ;
/*!50032 DROP TRIGGER IF EXISTS `trig_before_delete_motcle` */;
DELIMITER ;;
/*!50003 CREATE*/ /*!50003 TRIGGER `trig_before_delete_motcle` BEFORE DELETE ON `mot_cle` FOR EACH ROW BEGIN
	DECLARE current DATETIME;
    SET current = NOW();
	INSERT INTO mot_cle_archive VALUES (old.id,old.mot,old.definition, old.definition_complete,old.id_auteur,old.date_ajout,current,1);
END 
*/;;
DELIMITER ;
/*!50003 SET sql_mode              = @saved_sql_mode */ ;
/*!50003 SET character_set_client  = @saved_cs_client */ ;
/*!50003 SET character_set_results = @saved_cs_results */ ;
/*!50003 SET collation_connection  = @saved_col_connection */ ;

--
-- Table structure for table `mot_cle_archive`
--

DROP TABLE IF EXISTS `mot_cle_archive`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `mot_cle_archive` (
  `id_motcle` int(11) NOT NULL,
  `mot` varchar(100) NOT NULL,
  `deifnition` text NOT NULL,
  `definition_complete` text DEFAULT NULL,
  `id_auteur` int(11) DEFAULT NULL,
  `date_ceation` datetime NOT NULL,
  `date_archivation` datetime NOT NULL DEFAULT current_timestamp(),
  `id_admin` int(11) NOT NULL,
  PRIMARY KEY (`id_motcle`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_bin;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `mot_cle_archive`
--

SET @OLD_AUTOCOMMIT=@@AUTOCOMMIT, @@AUTOCOMMIT=0;
/*!40000 ALTER TABLE `mot_cle_archive` DISABLE KEYS */;
INSERT INTO `mot_cle_archive` (`id_motcle`, `mot`, `deifnition`, `definition_complete`, `id_auteur`, `date_ceation`, `date_archivation`, `id_admin`) VALUES (65,'','Une attaque watering hole est une attaque ciblée, visant à compromettre les utilisateurs d\'un certain secteur d\'activité en infectant les sites Web qu\'ils consultent fréquemment et en les attirant par la ruse vers un site malveillant.','Une attaque watering hole est une attaque ciblée, visant à compromettre les utilisateurs d\'un certain secteur d\'activité en infectant les sites Web qu\'ils consultent fréquemment et en les attirant par la ruse vers un site malveillant.Une attaque watering hole est une attaque ciblée, visant à compromettre les utilisateurs d\'un certain secteur d\'activité en infectant les sites Web qu\'ils consultent fréquemment et en les attirant par la ruse vers un site malveillant.\r\nUne attaque watering hole est une attaque ciblée, visant à compromettre les utilisateurs d\'un certain secteur d\'activité en infectant les sites Web qu\'ils consultent fréquemment et en les attirant par la ruse vers un site malveillant.\r\nUne attaque watering hole est une attaque ciblée, visant à compromettre les utilisateurs d\'un certain secteur d\'activité en infectant les sites Web qu\'ils consultent fréquemment et en les attirant par la ruse vers un site malveillant.',32,'2025-07-04 00:16:07','2026-11-30 16:53:33',1),
(66,'Attaque watering hole, ou attaque par point d\'eau','Une attaque watering hole est une attaque ciblée, visant à compromettre les utilisateurs d\'un','Une attaque watering hole est une attaque ciblée, visant à compromettre les utilisateurs d\'un certain secteur d\'activité en infectant les sites Web qu\'ils consultent fréquemment et en les attirant par la ruse vers un site \r\nUne attaque watering hole est une attaque ciblée, visant à compromettre les utilisateurs d\'un certain secteur d\'activité en infectant les sites Web qu\'ils consultent fréquemment et en les attirant par la ruse vers un site malveillant.\r\nUne attaque watering hole est une attaque ciblée, visant à compromettre les utilisateurs d\'un certain secteur d\'activité en infectant les sites Web qu\'ils consultent fréquemment et en les attirant par la ruse vers un site malveillant.',33,'2025-07-04 00:16:07','2026-11-30 16:53:33',1),
(67,'Test orderby98165','blablaaaaaaaaaaaaaaaaaaaaaaaaaaaaaa','test de pgér aeifbkezrj beri louycyhvhj fuyfo tvojh fouou ',36,'2026-02-03 18:03:55','2026-02-03 21:33:51',1),
(68,'Adresse IP','Définition du test d\'unicité','',36,'2026-02-04 11:40:35','2026-02-11 15:17:32',1),
(72,'ytrrtrthrth','zezer',NULL,NULL,'2026-11-30 16:48:59','2026-11-30 16:49:21',1);
/*!40000 ALTER TABLE `mot_cle_archive` ENABLE KEYS */;
COMMIT;
SET AUTOCOMMIT=@OLD_AUTOCOMMIT;

--
-- Table structure for table `mot_cle_categorie`
--

DROP TABLE IF EXISTS `mot_cle_categorie`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `mot_cle_categorie` (
  `id_mot_cle` int(11) NOT NULL,
  `id_categorie` int(11) NOT NULL,
  PRIMARY KEY (`id_mot_cle`,`id_categorie`),
  KEY `mot_cle_categorie_mot_cle_id_fk` (`id_mot_cle`),
  KEY `mot_cle_categorie_categories_id_fk` (`id_categorie`),
  CONSTRAINT `mot_cle_categorie_categories_id_fk` FOREIGN KEY (`id_categorie`) REFERENCES `categories` (`id`),
  CONSTRAINT `mot_cle_categorie_mot_cle_id_fk` FOREIGN KEY (`id_mot_cle`) REFERENCES `mot_cle` (`id`) ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_bin;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `mot_cle_categorie`
--

SET @OLD_AUTOCOMMIT=@@AUTOCOMMIT, @@AUTOCOMMIT=0;
/*!40000 ALTER TABLE `mot_cle_categorie` DISABLE KEYS */;
INSERT INTO `mot_cle_categorie` (`id_mot_cle`, `id_categorie`) VALUES (3,2),
(3,8),
(4,1),
(4,6),
(4,9),
(5,3),
(5,4),
(5,5),
(7,6),
(7,11),
(7,14),
(8,4),
(8,6),
(8,13),
(10,5),
(10,8),
(11,2),
(11,8),
(12,5),
(12,8),
(15,1),
(15,6),
(15,15),
(16,1),
(16,5),
(16,6),
(16,12),
(18,3),
(18,5),
(18,9),
(19,1),
(19,2),
(19,4),
(20,3),
(20,5),
(21,4),
(21,6),
(21,11),
(22,6),
(22,11),
(22,14),
(23,4),
(23,13),
(24,4),
(24,12),
(25,4),
(25,5),
(25,12),
(26,4),
(26,11),
(27,4),
(27,5),
(27,11),
(28,8),
(28,9),
(28,11),
(29,6),
(29,15),
(29,16),
(30,11),
(30,16),
(31,2),
(31,15),
(32,1),
(32,8),
(32,12),
(32,15),
(33,15),
(33,16),
(34,12),
(34,16),
(37,1),
(37,5),
(49,1),
(49,7),
(49,9),
(52,1),
(52,7),
(53,8),
(53,11),
(55,1),
(55,9),
(57,1),
(57,6),
(57,9),
(59,1),
(59,4),
(59,7),
(60,1),
(60,7),
(60,9);
/*!40000 ALTER TABLE `mot_cle_categorie` ENABLE KEYS */;
COMMIT;
SET AUTOCOMMIT=@OLD_AUTOCOMMIT;

--
-- Table structure for table `mot_cle_signalement`
--

DROP TABLE IF EXISTS `mot_cle_signalement`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `mot_cle_signalement` (
  `id_signalement` int(11) NOT NULL AUTO_INCREMENT,
  `id_mot_cle` int(11) NOT NULL,
  `motif` varchar(100) NOT NULL,
  `date_signalement` datetime DEFAULT current_timestamp(),
  `id_utilisateur` int(11) NOT NULL,
  PRIMARY KEY (`id_signalement`),
  UNIQUE KEY `id_mot_cle` (`id_mot_cle`,`id_utilisateur`),
  KEY `id_utilisateur` (`id_utilisateur`),
  CONSTRAINT `mot_cle_signalement_ibfk_1` FOREIGN KEY (`id_mot_cle`) REFERENCES `mot_cle` (`id`),
  CONSTRAINT `mot_cle_signalement_ibfk_2` FOREIGN KEY (`id_utilisateur`) REFERENCES `utilisateurs` (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=14 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_bin;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `mot_cle_signalement`
--

SET @OLD_AUTOCOMMIT=@@AUTOCOMMIT, @@AUTOCOMMIT=0;
/*!40000 ALTER TABLE `mot_cle_signalement` DISABLE KEYS */;
INSERT INTO `mot_cle_signalement` (`id_signalement`, `id_mot_cle`, `motif`, `date_signalement`, `id_utilisateur`) VALUES (7,24,'Une erreur est présente dans la définition au niveau de l\'adressage ip','2025-12-22 08:17:38',31),
(9,32,'tets de signalement','2026-01-09 09:47:46',36),
(10,31,'test de signalement','2026-01-09 12:35:13',37),
(11,32,'test de signalement','2026-01-09 12:36:05',37),
(12,33,'blablaaaaaaaaaaaaaa','2026-01-09 12:36:46',37),
(13,31,'test de signalement fred','2026-01-09 12:37:49',38);
/*!40000 ALTER TABLE `mot_cle_signalement` ENABLE KEYS */;
COMMIT;
SET AUTOCOMMIT=@OLD_AUTOCOMMIT;
/*!50003 SET @saved_cs_client      = @@character_set_client */ ;
/*!50003 SET @saved_cs_results     = @@character_set_results */ ;
/*!50003 SET @saved_col_connection = @@collation_connection */ ;
/*!50003 SET character_set_client  = utf8mb4 */ ;
/*!50003 SET character_set_results = utf8mb4 */ ;
/*!50003 SET collation_connection  = utf8mb4_uca1400_ai_ci */ ;
/*!50003 SET @saved_sql_mode       = @@sql_mode */ ;
/*!50003 SET sql_mode              = 'NO_AUTO_VALUE_ON_ZERO' */ ;
/*!50032 DROP TRIGGER IF EXISTS `trig_after_insert_signalement` */;
DELIMITER ;;
/*!50003 CREATE*/ /*!50003 TRIGGER `trig_after_insert_signalement` AFTER INSERT ON `mot_cle_signalement` FOR EACH ROW BEGIN
 -- Si le nombe de signalement sur le mot est > 3 alors on change son statut
	DECLARE nbSignalement INT;

    SELECT COUNT(id_signalement)
    INTO nbSignalement
    FROM mot_cle_signalement
    WHERE id_mot_cle = new.id_mot_cle;

    IF nbSignalement >= 3 THEN
    	UPDATE mot_cle
        SET mot_cle.statut = 0
        WHERE mot_cle.id = new.id_mot_cle;
    END IF;
END 
*/;;
DELIMITER ;
/*!50003 SET sql_mode              = @saved_sql_mode */ ;
/*!50003 SET character_set_client  = @saved_cs_client */ ;
/*!50003 SET character_set_results = @saved_cs_results */ ;
/*!50003 SET collation_connection  = @saved_col_connection */ ;

--
-- Table structure for table `mot_cle_validation`
--

DROP TABLE IF EXISTS `mot_cle_validation`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `mot_cle_validation` (
  `id_validation` int(11) NOT NULL AUTO_INCREMENT,
  `id_mot` int(11) NOT NULL,
  `id_utilisateur` int(11) NOT NULL,
  `date_demande` datetime NOT NULL DEFAULT current_timestamp(),
  `decision` set('valider','refuser') DEFAULT NULL,
  `date_decision` datetime DEFAULT NULL,
  `id_admin` int(11) DEFAULT NULL,
  PRIMARY KEY (`id_validation`),
  KEY `id_contributeur` (`id_utilisateur`),
  KEY `id_admin` (`id_admin`),
  KEY `id_mot` (`id_mot`),
  CONSTRAINT `mot_cle_validation_mot_cle_id_fk` FOREIGN KEY (`id_mot`) REFERENCES `mot_cle` (`id`) ON DELETE CASCADE ON UPDATE CASCADE,
  CONSTRAINT `mot_cle_validation_utilisateurs_id_fk` FOREIGN KEY (`id_admin`) REFERENCES `utilisateurs` (`id`),
  CONSTRAINT `mot_cle_validation_utilisateurs_id_fk_2` FOREIGN KEY (`id_utilisateur`) REFERENCES `utilisateurs` (`id`) ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=16 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_bin;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `mot_cle_validation`
--

SET @OLD_AUTOCOMMIT=@@AUTOCOMMIT, @@AUTOCOMMIT=0;
/*!40000 ALTER TABLE `mot_cle_validation` DISABLE KEYS */;
INSERT INTO `mot_cle_validation` (`id_validation`, `id_mot`, `id_utilisateur`, `date_demande`, `decision`, `date_decision`, `id_admin`) VALUES (9,64,31,'2025-12-22 08:14:28',NULL,NULL,NULL);
/*!40000 ALTER TABLE `mot_cle_validation` ENABLE KEYS */;
COMMIT;
SET AUTOCOMMIT=@OLD_AUTOCOMMIT;
/*!50003 SET @saved_cs_client      = @@character_set_client */ ;
/*!50003 SET @saved_cs_results     = @@character_set_results */ ;
/*!50003 SET @saved_col_connection = @@collation_connection */ ;
/*!50003 SET character_set_client  = utf8mb4 */ ;
/*!50003 SET character_set_results = utf8mb4 */ ;
/*!50003 SET collation_connection  = utf8mb4_uca1400_ai_ci */ ;
/*!50003 SET @saved_sql_mode       = @@sql_mode */ ;
/*!50003 SET sql_mode              = 'NO_AUTO_VALUE_ON_ZERO' */ ;
/*!50032 DROP TRIGGER IF EXISTS `trig_before_update_mot_cle_validation` */;
DELIMITER ;;
/*!50003 CREATE*/ /*!50003 TRIGGER `trig_before_update_mot_cle_validation` BEFORE UPDATE ON `mot_cle_validation` FOR EACH ROW BEGIN
	SET new.date_decision = NOW();
END 
*/;;
DELIMITER ;
/*!50003 SET sql_mode              = @saved_sql_mode */ ;
/*!50003 SET character_set_client  = @saved_cs_client */ ;
/*!50003 SET character_set_results = @saved_cs_results */ ;
/*!50003 SET collation_connection  = @saved_col_connection */ ;

--
-- Table structure for table `mot_image`
--

DROP TABLE IF EXISTS `mot_image`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `mot_image` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `mot_id` int(11) NOT NULL,
  `image` varchar(255) NOT NULL COMMENT 'nom.extension',
  `alt` text DEFAULT NULL,
  `legend` varchar(255) NOT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `mot_id` (`mot_id`,`image`),
  CONSTRAINT `mot_image_ibfk_1` FOREIGN KEY (`mot_id`) REFERENCES `mot_cle` (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=15 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_bin;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `mot_image`
--

SET @OLD_AUTOCOMMIT=@@AUTOCOMMIT, @@AUTOCOMMIT=0;
/*!40000 ALTER TABLE `mot_image` DISABLE KEYS */;
INSERT INTO `mot_image` (`id`, `mot_id`, `image`, `alt`, `legend`) VALUES (1,3,'firewall.png','','Syloe'),
(2,4,'hack_2017_4-scaled-3.webp','','Paubox'),
(3,5,'https.jpeg','','Orange Pro'),
(4,7,'sql-injection-infographic.png','','Cloudflare'),
(5,8,'xss-attack.png','','Cloudflare'),
(6,11,'vpn.png','','IT-CONNECT'),
(7,33,'Predictive-4.png','','Formations Analytics'),
(8,36,'man-in-the-middle-attack-FR_02-Phases-of-man-in-middle-attack.png','','Panda Security'),
(14,64,'images.jpeg','','Akamai');
/*!40000 ALTER TABLE `mot_image` ENABLE KEYS */;
COMMIT;
SET AUTOCOMMIT=@OLD_AUTOCOMMIT;

--
-- Table structure for table `utilisateurs`
--

DROP TABLE IF EXISTS `utilisateurs`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `utilisateurs` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `pseudo` varchar(20) NOT NULL,
  `email` varchar(150) DEFAULT NULL,
  `mot_de_passe` varchar(256) NOT NULL,
  `role` enum('contributeur','admin') DEFAULT 'contributeur',
  `date_creation` datetime NOT NULL DEFAULT current_timestamp(),
  PRIMARY KEY (`id`),
  UNIQUE KEY `pseudo` (`pseudo`),
  UNIQUE KEY `email` (`email`)
) ENGINE=InnoDB AUTO_INCREMENT=47 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_bin;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `utilisateurs`
--

SET @OLD_AUTOCOMMIT=@@AUTOCOMMIT, @@AUTOCOMMIT=0;
/*!40000 ALTER TABLE `utilisateurs` DISABLE KEYS */;
INSERT INTO `utilisateurs` (`id`, `pseudo`, `email`, `mot_de_passe`, `role`, `date_creation`) VALUES (1,'benjamin','test@test.gmail','$2y$12$od3m3BkaFEri3q6yK481NOvf7sUiK1mgkIvhqWWpc3aegN4z6pOna','admin','2025-11-11 22:16:03'),
(31,'cyber_user01',NULL,'$2y$10$tKi7rz1SRVAe5OcnjktOyukfIVqzDOig4YPmw.fkTT/CHNIQFAOg.','contributeur','2025-12-22 08:09:07'),
(32,'cyber_user02','user02@cyber4all.test','$2y$10$JGoBNZbOO9/alxXMoj8jhu95BLUFQsAMK2NXfa2CwI/rMH1V6arnS','contributeur','2025-12-22 08:09:46'),
(33,'cyber_guest','demo@cyber4all.test','$2y$10$e28eRXDHHi3oIzFrG.amcuR4BFyxkNJ50XTxDQBxIi9EDw6rlHBrW','contributeur','2025-12-22 08:10:25'),
(35,'cyber_admin',NULL,'$2y$10$mtLy9LBKVixqLcZnzeLyPOIx3c/ulzU/b3IZZ8SvXwt1dlAovWt3q','admin','2025-12-22 08:24:28'),
(36,'cyber_etudiant','sand.hovha.prof@gmail.com','$2y$10$bP21ZpeX8xlq2GJqNaAbqO0KOFBFWJU0EnqT.YXUqjfmzpTbrjM4K','contributeur','2026-01-04 10:43:01'),
(37,'GastonL','gastonL@gmail.com','$2y$10$WoB8/p7JIhZ28XtxHa8/ye5Vwps0gGj07iJjBJFsjE.MT/jj/5ZMu','contributeur','2026-01-08 10:21:40'),
(38,'LGaston','Lgaston@gmail.com','$2y$10$RweYg7Jce7PsAX5z9ZMtqujVC2noGE/fm32Aat.xp5wL4CEswCLiy','contributeur','2026-01-08 10:48:42'),
(45,'DICT_admin','admin@gmail.com','$2y$10$7t.dptXQha5mXM5Jpr5AROnSqO4rjga7Q/ri5ki3iKAv62RMp.l26','admin','2026-11-30 10:07:24'),
(46,'DICT_contributeur','contributeur@gmail.com','$2y$10$CUU22pnMv0TkiKeKVJIs0uHkSmttwZRWIx9RkvpJQRfVb9LjbkvNq','contributeur','2026-11-30 10:07:55');
/*!40000 ALTER TABLE `utilisateurs` ENABLE KEYS */;
COMMIT;
SET AUTOCOMMIT=@OLD_AUTOCOMMIT;

--
-- Table structure for table `vote`
--

DROP TABLE IF EXISTS `vote`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `vote` (
  `id_vote` int(11) NOT NULL AUTO_INCREMENT,
  `id_mot_cle` int(11) NOT NULL,
  `id_utilisateur` int(11) NOT NULL,
  `date_vote` datetime NOT NULL DEFAULT current_timestamp(),
  PRIMARY KEY (`id_vote`),
  KEY `id_motcle` (`id_mot_cle`),
  KEY `id_utilisateur` (`id_utilisateur`),
  CONSTRAINT `vote_mot_cle_id_fk` FOREIGN KEY (`id_mot_cle`) REFERENCES `mot_cle` (`id`),
  CONSTRAINT `vote_utilisateurs_id_fk` FOREIGN KEY (`id_utilisateur`) REFERENCES `utilisateurs` (`id`) ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=235 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_bin;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `vote`
--

SET @OLD_AUTOCOMMIT=@@AUTOCOMMIT, @@AUTOCOMMIT=0;
/*!40000 ALTER TABLE `vote` DISABLE KEYS */;
INSERT INTO `vote` (`id_vote`, `id_mot_cle`, `id_utilisateur`, `date_vote`) VALUES (55,23,1,'2025-06-29 21:34:29'),
(57,48,1,'2025-06-30 14:20:36'),
(59,34,1,'2025-06-30 14:20:50'),
(63,33,1,'2025-06-30 14:28:14'),
(80,52,1,'2025-07-04 09:35:51'),
(116,34,1,'2025-11-14 15:44:48'),
(118,38,1,'2025-11-14 15:45:35'),
(119,24,1,'2025-11-14 15:45:41'),
(120,48,1,'2025-11-14 15:45:46'),
(121,41,1,'2025-11-14 15:47:48'),
(216,31,33,'2025-12-22 08:10:59'),
(217,20,33,'2025-12-22 08:11:03'),
(218,29,33,'2025-12-22 08:11:10'),
(219,40,31,'2025-12-22 08:11:40'),
(220,39,31,'2025-12-22 08:11:43'),
(221,23,31,'2025-12-22 08:11:47'),
(222,27,31,'2025-12-22 08:11:52'),
(223,31,36,'2026-01-09 09:14:30'),
(224,33,36,'2026-01-09 09:14:32'),
(225,34,36,'2026-01-09 09:14:35'),
(226,34,36,'2026-01-09 09:14:35'),
(227,31,36,'2026-01-25 19:04:34'),
(228,34,36,'2026-01-25 19:04:37'),
(229,23,36,'2026-01-25 19:04:40'),
(230,52,36,'2026-01-25 19:04:48'),
(231,15,36,'2026-01-25 19:04:53');
/*!40000 ALTER TABLE `vote` ENABLE KEYS */;
COMMIT;
SET AUTOCOMMIT=@OLD_AUTOCOMMIT;

--
-- Dumping routines for database '2026_cyber4all'
--
/*!40103 SET TIME_ZONE=@OLD_TIME_ZONE */;

/*!40101 SET SQL_MODE=@OLD_SQL_MODE */;
/*!40014 SET FOREIGN_KEY_CHECKS=@OLD_FOREIGN_KEY_CHECKS */;
/*!40014 SET UNIQUE_CHECKS=@OLD_UNIQUE_CHECKS */;
/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
/*M!100616 SET NOTE_VERBOSITY=@OLD_NOTE_VERBOSITY */;

-- Dump completed on 2026-12-07 14:56:07
