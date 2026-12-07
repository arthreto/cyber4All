-- MariaDB dump 10.19  Distrib 10.10.2-MariaDB, for Win64 (AMD64)
--
-- Host: 127.0.0.1    Database: 2026_accestracabilite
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
-- Table structure for table `extrait`
--

DROP TABLE IF EXISTS `extrait`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `extrait` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `titre` varchar(50) NOT NULL,
  `type` varchar(100) NOT NULL COMMENT 'Thème',
  `contenu` text NOT NULL,
  `actif` tinyint(1) NOT NULL DEFAULT 1 COMMENT 'Actif = 1 / Pas actif = 0',
  PRIMARY KEY (`id`),
  UNIQUE KEY `uq_extrait_titre` (`titre`),
  CONSTRAINT `check_extrait_actif` CHECK (`actif` in (0,1)),
  CONSTRAINT `check_extrait_type` CHECK (`type` in ('token','log','session')),
  CONSTRAINT `check_extrait_titre` CHECK (char_length(trim(`titre`)) between 1 and 50),
  CONSTRAINT `check_extrait_contenu` CHECK (trim(`contenu`) <> '' and char_length(`contenu`) <= 5000)
) ENGINE=InnoDB AUTO_INCREMENT=19 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_uca1400_ai_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `extrait`
--

LOCK TABLES `extrait` WRITE;
/*!40000 ALTER TABLE `extrait` DISABLE KEYS */;
INSERT INTO `extrait` VALUES
(1,'JWT d\'Alice','token','eyJhbGciOiJIUzI1NiIsInR5cCI6IkpXVCJ9.eyJzdWIiOiI0MiIsIm5vbSI6IkFsaWNlIiwicm9sZSI6InV0aWxpc2F0ZXVyIiwiaWF0IjoxNzk1NDMxNjAwLCJleHAiOjE3OTU0MzUyMDB9.hP0XGqBNgpJnlVBgVK_c-UVU-jjCMSvv3uSuKIvWRcc',1),
(2,'JWT avec l\'algorithme none','token','En-tête décodé : {\"alg\":\"none\",\"typ\":\"JWT\"}\r\nContenu décodé : {\"sub\":\"42\",\"role\":\"admin\"}\r\n\r\neyJhbGciOiJub25lIiwidHlwIjoiSldUIn0.eyJzdWIiOiI0MiIsInJvbGUiOiJhZG1pbiJ9.',1),
(3,'Lien de réinitialisation de mot de passe','token','Bonjour Alice,\r\nPour choisir un nouveau mot de passe, cliquez sur ce lien (valable 30 minutes) :\r\nhttps://cyber4all.fr/reset?token=9f3c1a7e5b2d48e0a6c4f1b39d7e2a50c8b61f4e2d9a3c7b5e1f08a4d6c2b937',1),
(4,'Formulaire de virement','token','<form action=\"/virement\" method=\"POST\">\r\n    <input type=\"hidden\" name=\"csrf_token\" value=\"8c1e4b9f2a7d06e3b5f1c9a4d8e2b7f0\">\r\n    <input type=\"text\" name=\"destinataire\">\r\n    <input type=\"number\" name=\"montant\">\r\n    <button type=\"submit\">Valider</button>\r\n</form>',1),
(5,'Cookie de session protégé','session','Set-Cookie: PHPSESSID=k3j9f8a2b7c1d4e6g0h5m2n8p1; Path=/; HttpOnly; Secure; SameSite=Lax',1),
(6,'Cookie de session sans protection','session','Set-Cookie: PHPSESSID=k3j9f8a2b7c1d4e6g0h5m2n8p1; Path=/',1),
(7,'Lien contenant un identifiant de session','session','https://cyber4all.fr/connexion?PHPSESSID=abc123',1),
(8,'Ligne de log d\'application','log','2026-11-23T10:15:32+01:00 WARNING action=connexion resultat=echec login=\"alice\" ip=203.0.113.42 raison=mot_de_passe_incorrect',1),
(9,'Ligne de log Apache','log','203.0.113.42 - - [23/Nov/2026:10:15:32 +0100] \"GET /lecon/3 HTTP/1.1\" 200 5320 \"https://cyber4all.fr/theme/1\" \"Mozilla/5.0 (Windows NT 10.0; Win64; x64) Firefox/133.0\"',1),
(10,'Requêtes répétées sur la page de connexion','log','203.0.113.66 - - [23/Nov/2026:03:12:01 +0100] \"POST /connexion HTTP/1.1\" 200 2290 \"-\" \"python-requests/2.32\"\r\n203.0.113.66 - - [23/Nov/2026:03:12:01 +0100] \"POST /connexion HTTP/1.1\" 200 2290 \"-\" \"python-requests/2.32\"\r\n203.0.113.66 - - [23/Nov/2026:03:12:02 +0100] \"POST /connexion HTTP/1.1\" 200 2290 \"-\" \"python-requests/2.32\"\r\n... (1 450 lignes identiques) ...\r\n203.0.113.66 - - [23/Nov/2026:03:24:47 +0100] \"POST /connexion HTTP/1.1\" 302 0 \"-\" \"python-requests/2.32\"',1),
(11,'Paramètres suspects dans un log Apache','log','203.0.113.77 - - [23/Nov/2026:14:02:11 +0100] \"GET /produit.php?id=1%27 HTTP/1.1\" 500 1024 \"-\" \"Mozilla/5.0\"\r\n203.0.113.77 - - [23/Nov/2026:14:02:19 +0100] \"GET /produit.php?id=1%27%20OR%20%271%27%3D%271 HTTP/1.1\" 200 48211 \"-\" \"Mozilla/5.0\"',1);
/*!40000 ALTER TABLE `extrait` ENABLE KEYS */;
UNLOCK TABLES;
/*!50003 SET @saved_cs_client      = @@character_set_client */ ;
/*!50003 SET @saved_cs_results     = @@character_set_results */ ;
/*!50003 SET @saved_col_connection = @@collation_connection */ ;
/*!50003 SET character_set_client  = utf8mb4 */ ;
/*!50003 SET character_set_results = utf8mb4 */ ;
/*!50003 SET collation_connection  = utf8mb4_uca1400_ai_ci */ ;
/*!50003 SET @saved_sql_mode       = @@sql_mode */ ;
/*!50003 SET sql_mode              = 'IGNORE_SPACE,STRICT_TRANS_TABLES,ERROR_FOR_DIVISION_BY_ZERO,NO_AUTO_CREATE_USER,NO_ENGINE_SUBSTITUTION' */ ;
/*!50032 DROP TRIGGER IF EXISTS trig_after_update_extrait */;
DELIMITER ;;
/*!50003 CREATE*/ /*!50017 DEFINER=`root`@`localhost`*/ /*!50003 TRIGGER `trig_after_update_extrait`
AFTER UPDATE ON `extrait`
FOR EACH ROW
BEGIN
    IF OLD.`actif` = 1 AND NEW.`actif` = 0 THEN
        UPDATE `question`
        SET `actif` = 0
        WHERE `id_extrait` = NEW.`id`
          AND `actif` = 1;
    END IF;
END */;;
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
/*!50003 SET sql_mode              = 'IGNORE_SPACE,STRICT_TRANS_TABLES,ERROR_FOR_DIVISION_BY_ZERO,NO_AUTO_CREATE_USER,NO_ENGINE_SUBSTITUTION' */ ;
/*!50032 DROP TRIGGER IF EXISTS trig_before_delete_extrait */;
DELIMITER ;;
/*!50003 CREATE*/ /*!50017 DEFINER=`root`@`localhost`*/ /*!50003 TRIGGER `trig_before_delete_extrait`
BEFORE DELETE ON `extrait`
FOR EACH ROW
BEGIN
    IF OLD.`actif` = 1 THEN
        SIGNAL SQLSTATE '45000'
            SET MESSAGE_TEXT = 'Désactivez l''extrait avant de le supprimer.';
    END IF;
END */;;
DELIMITER ;
/*!50003 SET sql_mode              = @saved_sql_mode */ ;
/*!50003 SET character_set_client  = @saved_cs_client */ ;
/*!50003 SET character_set_results = @saved_cs_results */ ;
/*!50003 SET collation_connection  = @saved_col_connection */ ;

--
-- Table structure for table `lecon`
--

DROP TABLE IF EXISTS `lecon`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `lecon` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `id_theme` int(11) NOT NULL,
  `titre` varchar(50) NOT NULL,
  `contenu` text NOT NULL,
  `id_auteur` int(11) NOT NULL,
  `id_auteur_modif` int(11) DEFAULT NULL COMMENT 'Dernier auteur d''une modif',
  `date_ajout` datetime NOT NULL DEFAULT current_timestamp(),
  `date_modif` datetime DEFAULT NULL ON UPDATE current_timestamp(),
  `actif` tinyint(1) NOT NULL DEFAULT 1 COMMENT 'Actif = 1 / Pas actif = 0',
  PRIMARY KEY (`id`),
  UNIQUE KEY `uq_lecon_titre` (`titre`),
  KEY `lecon_theme_id_fk` (`id_theme`),
  KEY `lecon_auteur_id_fk` (`id_auteur`),
  KEY `lecon_auteur_modif_id_fk` (`id_auteur_modif`),
  CONSTRAINT `lecon_auteur_id_fk` FOREIGN KEY (`id_auteur`) REFERENCES `2026_cyber4all`.`utilisateurs` (`id`) ON UPDATE CASCADE,
  CONSTRAINT `lecon_auteur_modif_id_fk` FOREIGN KEY (`id_auteur_modif`) REFERENCES `2026_cyber4all`.`utilisateurs` (`id`) ON UPDATE CASCADE,
  CONSTRAINT `lecon_theme_id_fk` FOREIGN KEY (`id_theme`) REFERENCES `theme` (`id`),
  CONSTRAINT `check_lecon_actif` CHECK (`actif` in (0,1)),
  CONSTRAINT `check_lecon_titre` CHECK (char_length(trim(`titre`)) between 3 and 50),
  CONSTRAINT `check_lecon_contenu` CHECK (trim(`contenu`) <> '')
) ENGINE=InnoDB AUTO_INCREMENT=18 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_uca1400_ai_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `lecon`
--

LOCK TABLES `lecon` WRITE;
/*!40000 ALTER TABLE `lecon` DISABLE KEYS */;
INSERT INTO `lecon` VALUES
(1,3,'Qu\'est-ce qu\'un token ?','## Définition\r\n\r\nUn **token** (en français « jeton ») est une **chaîne de caractères** qu\'un serveur remet à un utilisateur pour lui accorder un droit. Tant que l\'utilisateur présente ce token, le serveur sait ce qu\'il a le droit de faire.\r\n\r\nExemple de token :\r\n\r\n```\r\n9f3c1a7e5b2d48e0a6c4f1b39d7e2a50c8b61f4e2d9a3c7b5e1f08a4d6c2b937\r\n```\r\n\r\nCe token ne contient aucune information lisible : c\'est une suite de caractères tirée au hasard. C\'est le serveur qui garde en mémoire à qui il appartient et ce qu\'il autorise.\r\n\r\n## Pourquoi a-t-on besoin de tokens ?\r\n\r\nLe protocole **HTTP** (HyperText Transfer Protocol, le protocole utilisé par le navigateur pour communiquer avec un site web) est **sans état** : chaque requête est traitée seule, et le serveur ne se souvient pas de la précédente. Sans mécanisme supplémentaire, il faudrait renvoyer son identifiant et son mot de passe à chaque page.\r\n\r\nLe token règle ce problème : l\'utilisateur prouve son identité une seule fois, puis il présente le token à chaque requête.\r\n\r\nLes usages les plus courants :\r\n\r\n| Usage | Exemple |\r\n| --- | --- |\r\n| Rester connecté | Après la connexion, le site donne un token que le navigateur renvoie à chaque page. |\r\n| Réinitialiser un mot de passe | Le lien reçu par e-mail contient un token : `https://exemple.fr/reset?token=9f3c1a7e...` |\r\n| Confirmer une adresse e-mail | Même principe : un lien avec un token à usage unique. |\r\n| Accéder à une API | Une **API** (Application Programming Interface, un service qu\'un programme interroge pour obtenir des données) demande un token dans chaque requête. |\r\n| Protéger un formulaire | Le token **CSRF** (Cross-Site Request Forgery, falsification de requête intersite), vu dans la dernière leçon de ce thème. |\r\n\r\n## Les propriétés d\'un bon token\r\n\r\nUn token donne un droit. Celui qui le possède obtient ce droit, que ce soit le vrai utilisateur ou un pirate. Un bon token doit donc être :\r\n\r\n- **imprévisible** : impossible à deviner, même en connaissant les tokens précédents ;\r\n- **assez long** : au moins 128 bits (32 caractères hexadécimaux), pour qu\'il soit impossible de tous les essayer ;\r\n- **limité dans le temps** : il **expire** après une durée fixée (15 minutes, 1 heure, 1 jour…) ;\r\n- **limité dans son usage** : un token de réinitialisation ne doit servir qu\'une seule fois, et seulement pour réinitialiser un mot de passe ;\r\n- **transmis de façon sûre** : uniquement en **HTTPS** (HTTP Secure, la version chiffrée de HTTP), sinon il peut être lu sur le réseau.\r\n\r\n## Les deux familles de tokens\r\n\r\n1. **Le token opaque** : une chaîne aléatoire qui ne contient aucune information, comme l\'exemple du début. Le serveur doit consulter sa base de données pour savoir à qui il appartient.\r\n2. **Le token autoporteur** : il contient lui-même des informations (identifiant de l\'utilisateur, date d\'expiration…), protégées contre la modification. Le plus connu est le **JWT** (JSON Web Token), étudié dans les leçons suivantes.\r\n\r\n## Token et mot de passe : deux rôles différents\r\n\r\nLe mot de passe et le token servent tous les deux à accéder à un compte, mais ils n\'interviennent pas au même moment.\r\n\r\n1. **Le mot de passe sert à se connecter.** L\'utilisateur le tape une seule fois, sur la page de connexion. Il prouve son identité : « je suis bien Alice ».\r\n2. **Le token sert à rester connecté.** Une fois le mot de passe vérifié, le serveur crée un token et le donne au navigateur. Pour toutes les requêtes suivantes, c\'est le token qui est envoyé, et non plus le mot de passe.\r\n\r\nIls se distinguent sur quatre points :\r\n\r\n- **Qui le crée** : le mot de passe est choisi par l\'utilisateur ; le token est créé par le serveur, au hasard.\r\n- **Combien de temps il sert** : le mot de passe reste le même pendant des mois ; le token expire après quelques minutes ou quelques heures.\r\n- **Ce qu\'il permet** : le mot de passe ouvre tout le compte ; un token peut être limité à une seule action, par exemple réinitialiser un mot de passe.\r\n- **Ce qui se passe s\'il est volé** : un mot de passe volé reste utilisable tant que l\'utilisateur ne le change pas, et sert souvent aussi sur d\'autres sites ; un token volé cesse de fonctionner dès qu\'il expire, et le serveur peut l\'annuler immédiatement.\r\n\r\nC\'est pour cette raison qu\'on n\'envoie pas le mot de passe à chaque requête : plus il circule, plus il risque d\'être intercepté. Le token, lui, est conçu pour circuler.\r\n\r\n## À retenir\r\n\r\n- Un token est une chaîne de caractères qui prouve un droit auprès d\'un serveur.\r\n- HTTP ne garde pas de mémoire entre deux requêtes : le token évite de renvoyer son mot de passe à chaque fois.\r\n- Le mot de passe sert à se connecter, une seule fois ; le token sert ensuite à rester connecté.\r\n- Un bon token est imprévisible, long, limité dans le temps et dans son usage, et circule uniquement en HTTPS.',1,NULL,'2026-11-23 15:50:53','2026-11-23 15:50:53',1),
(2,3,'Créer et stocker un token','## Générer un token\r\n\r\nUn token doit être tiré au hasard, pour que personne ne puisse le deviner. On utilise pour cela un **générateur aléatoire cryptographiquement sûr** : un générateur dont on ne peut pas prédire le prochain résultat, même en connaissant tous les précédents.\r\n\r\nEn **PHP** (PHP: Hypertext Preprocessor, le langage qui s\'exécute sur le serveur), une seule ligne suffit :\r\n\r\n```php\r\n$token = bin2hex(random_bytes(32));\r\n```\r\n\r\n- `random_bytes(32)` tire 32 octets au hasard, soit 256 bits ;\r\n- `bin2hex()` écrit ces octets en **hexadécimal** (chiffres de 0 à 9 et lettres de a à f), ce qui donne un texte de 64 caractères.\r\n\r\n## Lui donner une date d\'expiration\r\n\r\nAu moment où il crée le token, le serveur enregistre aussi sa **date d\'expiration** : la date et l\'heure à partir desquelles il ne sera plus accepté.\r\n\r\nQuand le token est présenté, le serveur compare cette date avec l\'heure actuelle. Si elle est dépassée, il refuse le token, même s\'il est correct.\r\n\r\nEn PHP, la fonction `time()` donne l\'heure actuelle sous forme d\'un nombre de secondes. On calcule la date d\'expiration en ajoutant une durée, puis on compare :\r\n\r\n```php\r\n$expiration = time() + 3600;   // maintenant + 3600 secondes, soit 1 heure\r\n\r\nif (time() > $expiration) {    // l\'heure actuelle a dépassé la date d\'expiration\r\n    // le token est refusé\r\n}\r\n```\r\n\r\nDurées courantes : 15 à 60 minutes pour une réinitialisation de mot de passe, 24 heures pour une confirmation d\'adresse e-mail.\r\n\r\n## Stocker son empreinte, pas le token\r\n\r\nSi un pirate accède à la base de données, par exemple grâce à une **injection SQL** (SQL : Structured Query Language, le langage des bases de données) ou à une sauvegarde volée, il ne doit pas pouvoir réutiliser les tokens qui s\'y trouvent. On n\'enregistre donc pas le token lui-même, mais son **empreinte**.\r\n\r\nL\'empreinte est le résultat d\'une **fonction de hachage**, qui transforme un texte en une suite de caractères de taille fixe :\r\n\r\n- le même texte donne toujours la même empreinte ;\r\n- il est impossible de retrouver le texte de départ à partir de l\'empreinte.\r\n\r\nLa fonction la plus utilisée est **SHA-256** (Secure Hash Algorithm, version qui produit 256 bits). En PHP :\r\n\r\n```php\r\n$empreinte = hash(\'sha256\', $token);\r\n```\r\n\r\nLe token est envoyé à l\'utilisateur ; seule l\'empreinte est enregistrée en base. Un pirate qui lit la base n\'obtient que des empreintes, inutilisables.\r\n\r\nExemple de table pour les tokens de réinitialisation de mot de passe :\r\n\r\n`token_reinitialisation (id, empreinte, expiration, utilise, #id_utilisateur)`\r\n\r\n| Colonne | Type | Rôle |\r\n| --- | --- | --- |\r\n| `id` | Entier, clé primaire | Identifiant de la ligne |\r\n| `empreinte` | Texte de 64 caractères, unique | L\'empreinte SHA-256 du token |\r\n| `expiration` | Date et heure | Moment à partir duquel le token n\'est plus valable |\r\n| `utilise` | Booléen (0 ou 1) | Vaut 1 si le token a déjà servi |\r\n| `id_utilisateur` | Entier, clé étrangère vers `utilisateur` | L\'utilisateur à qui appartient le token |\r\n\r\n## Vérifier un token reçu\r\n\r\nQuand l\'utilisateur présente son token, par exemple en cliquant sur le lien reçu par e-mail, le serveur :\r\n\r\n1. calcule l\'empreinte du token reçu, avec la même fonction de hachage ;\r\n2. cherche une ligne avec cette empreinte dans la table ;\r\n3. vérifie que la date d\'expiration n\'est pas dépassée et que `utilise` vaut 0 ;\r\n4. si tout est correct, effectue l\'action, puis passe `utilise` à 1 ; sinon, il refuse.\r\n\r\nLe serveur n\'a jamais besoin de connaître le token d\'origine : comme un même texte donne toujours la même empreinte, comparer les empreintes suffit.\r\n\r\n## Transmettre le token\r\n\r\nUn token fait des allers-retours entre le serveur et l\'utilisateur : le serveur le crée et l\'envoie une fois, puis l\'utilisateur le renvoie à chaque fois qu\'il veut utiliser son droit. Pendant ces trajets, toute personne qui l\'intercepte peut s\'en servir. Il doit donc voyager de façon protégée.\r\n\r\n**1. Toujours en HTTPS.** Sinon, le token circule en clair et toute personne connectée au même réseau peut le lire.\r\n\r\n**2. Dans un en-tête de la requête.** Chaque requête HTTP contient, en plus de l\'adresse demandée, des **en-têtes** : des lignes d\'informations envoyées au serveur sans apparaître dans l\'adresse. Le token est placé dans l\'en-tête `Authorization` :\r\n\r\n```\r\nAuthorization: Bearer 9f3c1a7e5b2d48e0a6c4f1b39d7e2a50...\r\n```\r\n\r\n*Bearer* signifie « porteur » : le serveur accorde le droit à celui qui présente le token, sans autre vérification. C\'est pour cette raison qu\'il ne doit jamais être volé.\r\n\r\nPourquoi un en-tête plutôt que l\'adresse de la page ? Parce qu\'une adresse est enregistrée dans l\'historique du navigateur, dans les favoris et dans les logs du serveur. Un token placé dans l\'adresse resterait donc lisible à tous ces endroits.\r\n\r\n**3. Dans un lien, seulement pour un usage unique.** Pour une réinitialisation de mot de passe ou une confirmation d\'e-mail, le token doit parvenir à l\'utilisateur par e-mail : il est donc placé dans le lien. C\'est acceptable parce que ce token ne sert qu\'une fois et expire vite.\r\n\r\n## À retenir\r\n\r\n- On génère un token avec un générateur aléatoire sûr : en PHP, `bin2hex(random_bytes(32))`.\r\n- Un token a toujours une date d\'expiration, vérifiée par le serveur.\r\n- En base, on stocke l\'empreinte SHA-256 du token, jamais le token lui-même.\r\n- Le token circule en HTTPS, dans l\'en-tête `Authorization`, et dans une adresse seulement s\'il est à usage unique.',1,NULL,'2026-11-23 15:50:53','2026-11-23 15:50:53',1),
(3,3,'Le JWT : sa structure','## Qu\'est-ce qu\'un JWT ?\r\n\r\nLe **JWT** (JSON Web Token, prononcé « jot ») est un token **autoporteur** : il contient lui-même des informations sur l\'utilisateur, par exemple son identifiant et son rôle. Le serveur n\'a donc pas besoin de consulter sa base de données pour savoir à qui il appartient.\r\n\r\nUne question se pose alors : si les informations sont dans le token, qu\'est-ce qui empêche l\'utilisateur de les modifier, par exemple pour se donner le rôle d\'administrateur ? La réponse est la **signature**.\r\n\r\n## Le principe de la signature\r\n\r\nUne **signature** est un code calculé à partir du contenu du token et d\'une **clé secrète** que seul le serveur connaît.\r\n\r\n1. Quand il crée le token, le serveur calcule la signature et l\'ajoute à la fin du token.\r\n2. Quand il reçoit le token, il recalcule la signature à partir du contenu reçu et la compare avec celle qui se trouve dans le token.\r\n3. Si le contenu a été modifié, même d\'un seul caractère, les deux signatures sont différentes : le token est refusé.\r\n\r\nUn pirate qui modifie le contenu ne peut pas calculer la bonne signature, car il ne connaît pas la clé secrète.\r\n\r\nLa signature garantit donc l\'**intégrité** du token, c\'est-à-dire que son contenu n\'a pas été modifié. Elle ne garantit pas sa **confidentialité** : le contenu reste lisible par tous.\r\n\r\n## Les trois parties d\'un JWT\r\n\r\nVoici un JWT complet :\r\n\r\n```\r\neyJhbGciOiJIUzI1NiIsInR5cCI6IkpXVCJ9.eyJzdWIiOiI0MiIsIm5vbSI6IkFsaWNlIiwicm9sZSI6InV0aWxpc2F0ZXVyIiwiaWF0IjoxNzk1NDMxNjAwLCJleHAiOjE3OTU0MzUyMDB9.hP0XGqBNgpJnlVBgVK_c-UVU-jjCMSvv3uSuKIvWRcc\r\n```\r\n\r\nIl contient **deux caractères point** (`.`), qui le découpent en **trois parties**. Le même JWT, coupé à chaque point (la deuxième partie est raccourcie) :\r\n\r\n```\r\neyJhbGciOiJIUzI1NiIsInR5cCI6IkpXVCJ9            ← partie 1 : l\'en-tête\r\n.                                               ← premier point\r\neyJzdWIiOiI0MiIsIm5vbSI6IkFsaWNl...MjAwfQ       ← partie 2 : le contenu\r\n.                                               ← second point\r\nhP0XGqBNgpJnlVBgVK_c-UVU-jjCMSvv3uSuKIvWRcc     ← partie 3 : la signature\r\n```\r\n\r\n```\r\nEN-TÊTE  .  CONTENU  .  SIGNATURE\r\n```\r\n\r\n## Partie 1 : l\'en-tête (header)\r\n\r\nUne fois décodé, l\'en-tête donne :\r\n\r\n```json\r\n{\r\n  \"alg\": \"HS256\",\r\n  \"typ\": \"JWT\"\r\n}\r\n```\r\n\r\nCe format d\'écriture s\'appelle **JSON** (JavaScript Object Notation). Les informations sont placées entre deux accolades `{ }`. Chaque information est écrite sur le modèle **nom : valeur** : d\'abord son nom entre guillemets, puis deux-points, puis sa valeur. Ici, l\'information nommée `alg` a pour valeur `HS256`, et l\'information nommée `typ` a pour valeur `JWT`. Les informations sont séparées par des virgules.\r\n\r\nSignification :\r\n\r\n- `alg` : l\'algorithme utilisé pour calculer la signature, ici **HS256**.\r\n- `typ` : le type du token, ici JWT.\r\n\r\n## Partie 2 : le contenu (payload)\r\n\r\nIl contient les informations transmises, appelées **claims** (« revendications »). Une fois décodé :\r\n\r\n```json\r\n{\r\n  \"sub\": \"42\",\r\n  \"nom\": \"Alice\",\r\n  \"role\": \"utilisateur\",\r\n  \"iat\": 1795431600,\r\n  \"exp\": 1795435200\r\n}\r\n```\r\n\r\n| Claim | Type de claim | Signification | Valeur dans l\'exemple |\r\n| --- | --- | --- | --- |\r\n| `sub` | Standard | *subject* : l\'utilisateur concerné | `\"42\"` (son identifiant) |\r\n| `nom` | Personnalisé | Le nom de l\'utilisateur | `\"Alice\"` |\r\n| `role` | Personnalisé | Le rôle de l\'utilisateur sur le site | `\"utilisateur\"` |\r\n| `iat` | Standard | *issued at* : date de création du token | `1795431600` |\r\n| `exp` | Standard | *expiration* : date à partir de laquelle le token n\'est plus valable | `1795435200` |\r\n\r\nLes claims **standards** ont un nom fixé par la norme ; les claims **personnalisés** sont choisis par le développeur.\r\n\r\nLes dates sont des **timestamps Unix** : le nombre de secondes écoulées depuis le 1er janvier 1970 à 0 h **UTC** (Temps universel coordonné, l\'heure de référence mondiale). Dans l\'exemple, `iat` correspond au 23 novembre 2026 à 11 h UTC, et `exp - iat = 3600` : le token est valable 1 heure.\r\n\r\n## Partie 3 : la signature\r\n\r\nC\'est la signature décrite plus haut. Elle est calculée à partir des deux premières parties, avec l\'algorithme indiqué dans l\'en-tête et la clé secrète du serveur :\r\n\r\n```\r\nsignature = calcul( en-tête + contenu + clé secrète )\r\n```\r\n\r\n## Encodé ne veut pas dire chiffré\r\n\r\nLes deux premières parties sont **encodées** : elles sont réécrites avec seulement des lettres, des chiffres, `-` et `_`, pour pouvoir passer dans une adresse web. Cet encodage s\'appelle Base64URL.\r\n\r\nL\'encodage **n\'est pas un chiffrement** : n\'importe qui peut décoder ces deux parties et lire leur contenu, sans connaître aucune clé. Des sites comme jwt.io le font en un clic.\r\n\r\n**Conséquence :** on ne met **jamais** d\'information secrète dans un JWT : pas de mot de passe, pas de numéro de carte bancaire, pas de donnée personnelle sensible.\r\n\r\n## Comment le JWT est-il utilisé ?\r\n\r\n1. L\'utilisateur se connecte avec son identifiant et son mot de passe.\r\n2. Le serveur les vérifie, crée un JWT signé et le renvoie.\r\n3. À chaque requête, l\'utilisateur envoie le JWT dans l\'en-tête `Authorization`, comme tout token.\r\n4. Le serveur vérifie la signature et la date d\'expiration, puis lit le contenu : il sait qui fait la requête, sans consulter sa base de données.\r\n\r\n## À retenir\r\n\r\n- Un JWT a trois parties séparées par deux points : en-tête, contenu, signature.\r\n- La signature, calculée avec une clé secrète, prouve que le contenu n\'a pas été modifié.\r\n- L\'en-tête indique l\'algorithme ; le contenu contient les claims (`sub`, `iat`, `exp`…), écrits en JSON.\r\n- Le contenu est encodé, pas chiffré : tout le monde peut le lire, donc il ne contient jamais de secret.',1,NULL,'2026-11-23 15:50:53','2026-11-23 15:50:53',1),
(4,3,'Le JWT : les pièges et comment s\'en protéger','## Pourquoi des pièges ?\r\n\r\nToute la sécurité d\'un JWT repose sur sa signature. Si un pirate parvient à fabriquer un token que le serveur accepte, il peut se faire passer pour n\'importe quel utilisateur, y compris un administrateur. Les pièges de cette leçon sont des erreurs de configuration qui lui permettent d\'y arriver.\r\n\r\n## Les deux familles d\'algorithmes de signature\r\n\r\n| Algorithme | Principe | Usage |\r\n| --- | --- | --- |\r\n| **HS256** | Une seule clé : la même clé secrète sert à signer et à vérifier. | Un seul serveur crée et vérifie les tokens. |\r\n| **RS256** | Deux clés différentes : une clé privée signe, une clé publique vérifie. | Un serveur signe ; plusieurs autres serveurs vérifient sans pouvoir signer. |\r\n\r\n## Piège 1 : l\'algorithme `none`\r\n\r\nLa norme prévoit la valeur `\"alg\": \"none\"`, qui signifie « token non signé ». Un pirate prend un vrai token, remplace l\'algorithme par `none`, modifie le contenu (par exemple `\"role\": \"admin\"`) et supprime la signature. Seul le dernier point reste :\r\n\r\n```\r\neyJhbGciOiJub25lIiwidHlwIjoiSldUIn0.eyJzdWIiOiI0MiIsInJvbGUiOiJhZG1pbiJ9.\r\n```\r\n\r\nUn serveur qui fait confiance à l\'algorithme annoncé dans l\'en-tête accepte ce token sans rien vérifier.\r\n\r\n**Comment s\'en protéger :** le serveur décide lui-même de l\'algorithme attendu (par exemple HS256) et refuse tout token qui en annonce un autre, `none` compris.\r\n\r\n## Piège 2 : une clé secrète faible\r\n\r\nAvec HS256, si la clé est courte ou banale (`secret`, `123456`, le nom du site), un pirate qui possède un seul JWT peut essayer des millions de clés par seconde sur son ordinateur, jusqu\'à trouver celle qui redonne la même signature. Il peut ensuite signer tous les tokens qu\'il veut.\r\n\r\n**Comment s\'en protéger :** utiliser une clé longue (au moins 256 bits) et tirée au hasard, comme un token (voir la leçon « Créer et stocker un token »). La ranger dans un fichier de configuration qui n\'est jamais partagé, par exemple jamais envoyé sur GitHub.\r\n\r\n## Piège 3 : un token sans expiration\r\n\r\nUn JWT sans claim `exp` reste valable pour toujours. Comme le serveur ne garde pas de liste des JWT qu\'il a créés, il ne peut pas en annuler un : un token volé reste utilisable indéfiniment, même si l\'utilisateur se déconnecte ou change son mot de passe.\r\n\r\n**Comment s\'en protéger :** donner au JWT une durée de vie courte (5 à 15 minutes). Pour ne pas obliger l\'utilisateur à se reconnecter toutes les 15 minutes, on lui donne aussi un **refresh token** (token de rafraîchissement) : un token opaque, enregistré en base et annulable, qui sert uniquement à obtenir un nouveau JWT.\r\n\r\n## Piège 4 : un stockage accessible en JavaScript\r\n\r\nDans le navigateur, un JWT est parfois rangé dans le `localStorage`, un espace de stockage que le JavaScript de la page peut lire. Si le site a une faille **XSS** (Cross-Site Scripting : injection de code JavaScript malveillant dans une page), le script du pirate lit le JWT et l\'envoie chez lui.\r\n\r\n**Comment s\'en protéger :** ranger le JWT dans un cookie protégé par l\'attribut `HttpOnly`, que JavaScript ne peut pas lire (voir le thème Sessions), et corriger les failles XSS du site.\r\n\r\n## Récapitulatif\r\n\r\n| Piège | Ce que gagne le pirate | Protection |\r\n| --- | --- | --- |\r\n| Algorithme `none` accepté | Un token sans signature est accepté | Le serveur impose l\'algorithme attendu |\r\n| Clé secrète faible | Il retrouve la clé et signe ses propres tokens | Clé longue, aléatoire, jamais partagée |\r\n| Pas d\'expiration | Un token volé sert pour toujours | Durée de vie courte + refresh token |\r\n| Stockage lisible en JavaScript | Il vole le token grâce à une faille XSS | Cookie `HttpOnly` |\r\n\r\n## À retenir\r\n\r\n- Un pirate qui fait accepter un faux JWT peut se faire passer pour n\'importe qui.\r\n- Le serveur impose lui-même l\'algorithme de signature et refuse `none`.\r\n- La clé secrète est longue, aléatoire et jamais partagée.\r\n- Un JWT a une durée de vie courte et n\'est pas stocké dans un endroit lisible par JavaScript.',1,NULL,'2026-11-23 15:50:53','2026-11-23 15:50:53',1),
(5,3,'Le token CSRF','## L\'attaque CSRF\r\n\r\nUne attaque **CSRF** fait envoyer une requête à un site, **au nom d\'un utilisateur connecté**, sans qu\'il s\'en rende compte. La requête part d\'un autre site, préparé par le pirate.\r\n\r\nElle repose sur le fonctionnement des **cookies**. Un cookie est une petite donnée qu\'un site enregistre dans le navigateur ; le navigateur la renvoie ensuite **automatiquement** à ce site, à chaque requête. C\'est souvent un cookie qui garde l\'utilisateur connecté. Le point important : le navigateur joint ce cookie même quand la requête est déclenchée depuis la page d\'un autre site.\r\n\r\n## Déroulement d\'une attaque\r\n\r\n1. Alice est connectée sur `banque.fr`. Son navigateur garde le cookie qui la maintient connectée.\r\n2. Elle visite `site-piege.fr`. Cette page contient un formulaire invisible qui vise l\'adresse de virement de `banque.fr`, déjà rempli avec le compte du pirate et un montant de 1 000 €. Un script l\'envoie automatiquement dès l\'ouverture de la page.\r\n3. Le navigateur d\'Alice envoie ce formulaire à `banque.fr` et y joint, comme toujours, le cookie de connexion de la banque.\r\n4. La banque reçoit une requête normale, accompagnée d\'un cookie valide : elle effectue le virement.\r\n\r\nLe pirate n\'a jamais vu le cookie d\'Alice : il a seulement fait envoyer la requête par le navigateur d\'Alice.\r\n\r\n**Cibles habituelles :** toute action qui modifie quelque chose. Par exemple un virement, un changement d\'adresse e-mail ou de mot de passe, une suppression de compte, un message publié.\r\n\r\n## La protection principale : le token CSRF\r\n\r\nLe serveur ajoute dans chacun de ses formulaires un champ caché qui contient un **token aléatoire**, différent pour chaque utilisateur. Le serveur garde ce token de son côté :\r\n\r\n```html\r\n<form action=\"/virement\" method=\"POST\">\r\n    <input type=\"hidden\" name=\"csrf_token\" value=\"8c1e4b9f2a7d...\">\r\n    <input type=\"text\" name=\"destinataire\">\r\n    <input type=\"number\" name=\"montant\">\r\n    <button type=\"submit\">Valider</button>\r\n</form>\r\n```\r\n\r\nÀ la réception du formulaire, le serveur compare le token reçu avec celui qu\'il a gardé. S\'ils sont différents, ou si le token est absent, la requête est **refusée**.\r\n\r\nL\'attaque échoue, car le site du pirate ne peut pas connaître ce token : il est tiré au hasard pour chaque utilisateur, et un site ne peut pas lire le contenu des pages d\'un autre site. Son formulaire piégé arrive donc sans le bon token.\r\n\r\nLa plupart des frameworks, dont CodeIgniter 4, intègrent cette protection : il suffit de l\'activer.\r\n\r\n## Les protections complémentaires\r\n\r\n- **Ne jamais modifier de données avec une requête GET** (un simple lien ou une image) : une suppression ou une modification doit passer par un formulaire en POST, protégé par un token.\r\n- **L\'attribut `SameSite` du cookie** : il indique au navigateur de ne pas joindre le cookie aux formulaires envoyés depuis un autre site (voir le thème Sessions).\r\n- **Redemander le mot de passe** avant les actions les plus sensibles : le site du pirate ne le connaît pas.\r\n\r\n## À retenir\r\n\r\n- Une attaque CSRF fait exécuter une action à un utilisateur connecté, à son insu, depuis un autre site.\r\n- Elle fonctionne parce que le navigateur envoie automatiquement les cookies du site visé.\r\n- La protection : un token aléatoire, propre à chaque utilisateur, présent dans chaque formulaire et vérifié par le serveur.\r\n- On ne modifie jamais de données avec une requête GET.',1,NULL,'2026-11-23 15:50:53','2026-11-23 15:50:53',1),
(6,2,'Qu\'est-ce qu\'une session ?','## Le problème à résoudre\r\n\r\nHTTP est sans état (voir le thème Tokens) : le serveur ne se souvient pas d\'une requête à l\'autre. Quand vous chargez la page « Mon compte », il ne sait pas que vous venez de vous connecter sur la page précédente.\r\n\r\nOr un site a besoin de reconnaître le visiteur d\'une page à l\'autre : pour savoir qu\'il est connecté, quel est son rôle, ce que contient son panier…\r\n\r\n## La solution : la session\r\n\r\nUne **session** est un ensemble de données que le **serveur** garde pour un visiteur pendant sa visite.\r\n\r\nSon fonctionnement :\r\n\r\n1. À la première visite, le serveur crée une session et lui donne un **identifiant de session** : une chaîne aléatoire, par exemple `k3j9f8a2b7c1d4e6g0h5m2n8p1`.\r\n2. Il envoie cet identifiant au navigateur dans un cookie.\r\n3. À chaque requête suivante, le navigateur renvoie automatiquement ce cookie. Le serveur lit l\'identifiant et retrouve les données de la session.\r\n\r\n```\r\nNavigateur                                   Serveur\r\n    | --- GET /connexion ---------------------> |  crée la session k3j9f8...\r\n    | <-- Set-Cookie: PHPSESSID=k3j9f8... ----- |\r\n    | --- POST /connexion (identifiants) -----> |  enregistre : utilisateur = 42\r\n    |     Cookie: PHPSESSID=k3j9f8...           |\r\n    | --- GET /mon-compte --------------------> |  retrouve : utilisateur = 42\r\n    |     Cookie: PHPSESSID=k3j9f8...           |\r\n```\r\n\r\nLe cookie qui contient l\'identifiant s\'appelle `PHPSESSID` en PHP (PHP SESSion IDentifier) et `ci_session` dans CodeIgniter 4.\r\n\r\n## Où sont les données ?\r\n\r\nC\'est le point essentiel :\r\n\r\n- le **navigateur** ne garde que l\'**identifiant** de session ;\r\n- les **données** (identifiant de l\'utilisateur, rôle…) restent sur le **serveur**, dans un fichier ou une base de données.\r\n\r\nLe visiteur ne peut donc pas modifier lui-même ses données de session, par exemple pour se donner le rôle d\'administrateur : il n\'y a pas accès.\r\n\r\nAvec PHP, chaque session est par défaut un fichier sur le serveur, nommé `sess_` suivi de l\'identifiant. Sous WampServer, ces fichiers se trouvent en général dans `C:\\wamp64\\tmp`.\r\n\r\nEn PHP, trois lignes suffisent pour utiliser une session :\r\n\r\n```php\r\nsession_start();                     // crée la session, ou reprend celle du visiteur s\'il a déjà un cookie\r\n$_SESSION[\'id_utilisateur\'] = 42;    // enregistre une donnée dans la session (sur le serveur)\r\necho $_SESSION[\'id_utilisateur\'];    // la relit, sur n\'importe quelle page du site\r\n```\r\n\r\n- `session_start()` doit être appelée au début de chaque page qui utilise la session.\r\n- `$_SESSION` est un tableau : chaque case porte un nom (`\'id_utilisateur\'`) et contient une valeur (`42`).\r\n\r\nDans CodeIgniter 4, le même travail se fait avec `session()->set(\'id_utilisateur\', 42)` pour enregistrer et `session()->get(\'id_utilisateur\')` pour relire.\r\n\r\n## Session et token : le lien\r\n\r\nL\'identifiant de session est un **token opaque** : une chaîne aléatoire, sans information lisible, qui donne un droit à celui qui la présente.\r\n\r\nConséquence directe : **celui qui possède l\'identifiant de session d\'un utilisateur connecté est connecté à sa place**, sans connaître son mot de passe. Les leçons suivantes de ce thème expliquent comment protéger cet identifiant.\r\n\r\n|  | Session | JWT |\r\n| --- | --- | --- |\r\n| Où sont les données ? | Sur le serveur | Dans le token, chez l\'utilisateur |\r\n| Que garde le navigateur ? | Un identifiant aléatoire | Le token complet |\r\n| Annulation | Immédiate : le serveur supprime la session | Difficile avant la date d\'expiration |\r\n| Usage courant | Site web consulté avec un navigateur | API, applications mobiles |\r\n\r\n## À retenir\r\n\r\n- Une session permet au serveur de reconnaître un visiteur d\'une requête à l\'autre.\r\n- Le navigateur garde seulement l\'identifiant de session, dans un cookie ; les données restent sur le serveur.\r\n- L\'identifiant de session est un token opaque.\r\n- Celui qui possède l\'identifiant d\'une session connectée est connecté à la place de l\'utilisateur.',1,NULL,'2026-11-23 15:50:53','2026-11-23 15:50:53',1),
(7,2,'Le cookie de session','## Comment un cookie est créé\r\n\r\nLe serveur crée un cookie en ajoutant l\'en-tête `Set-Cookie` à sa réponse :\r\n\r\n```\r\nSet-Cookie: PHPSESSID=k3j9f8a2b7c1d4e6g0h5m2n8p1; Path=/; HttpOnly; Secure; SameSite=Lax\r\n```\r\n\r\nLa première partie est le nom et la valeur du cookie. Les éléments suivants, séparés par des points-virgules, sont des **attributs** : ils indiquent au navigateur comment utiliser et protéger ce cookie.\r\n\r\nOn peut voir les cookies d\'un site dans le navigateur : touche F12, puis onglet « Application » (Chrome, Edge) ou « Stockage » (Firefox), rubrique « Cookies ».\r\n\r\n## Les attributs de sécurité\r\n\r\n### HttpOnly\r\n\r\nLe cookie **n\'est pas accessible en JavaScript**. Sans cet attribut, un script injecté dans la page grâce à une faille XSS peut lire tous les cookies de la page et les envoyer au pirate, qui récupère ainsi l\'identifiant de session. Avec `HttpOnly`, le navigateur continue d\'envoyer le cookie au serveur, mais aucun script ne peut le lire.\r\n\r\n### Secure\r\n\r\nLe cookie n\'est envoyé **qu\'en HTTPS**. Sans cet attribut, il peut circuler en clair sur le réseau et être lu par toute personne connectée au même réseau, par exemple sur un Wi-Fi public.\r\n\r\n### SameSite\r\n\r\nIl indique si le cookie doit être envoyé quand la requête vient **d\'un autre site**. C\'est une protection contre l\'attaque CSRF.\r\n\r\n| Valeur | Comportement |\r\n| --- | --- |\r\n| `Strict` | Jamais envoyé depuis un autre site, même en cliquant sur un lien. L\'utilisateur arrive déconnecté. |\r\n| `Lax` | Envoyé quand on clique sur un lien depuis un autre site, mais pas dans un formulaire POST, une image ou une iframe venant d\'un autre site. C\'est le bon compromis pour un cookie de session. |\r\n| `None` | Toujours envoyé. Exige l\'attribut `Secure`. À éviter pour un cookie de session. |\r\n\r\n### Expires et Max-Age\r\n\r\nIls fixent la durée de vie du cookie :\r\n\r\n- `Max-Age=3600` : le cookie est supprimé après 3600 secondes (1 heure) ;\r\n- `Expires=Mon, 23 Nov 2026 12:00:00 GMT` : le cookie est supprimé à cette date (**GMT** : Greenwich Mean Time, l\'heure de référence de Greenwich) ;\r\n- **sans ces attributs**, le cookie est supprimé à la fermeture du navigateur.\r\n\r\n### Path et Domain\r\n\r\n- `Path=/` : le cookie est envoyé pour toutes les pages du site.\r\n- `Domain` : s\'il est absent, le cookie est envoyé uniquement au domaine qui l\'a créé (par exemple `site.fr`), pas à ses sous-domaines (par exemple `blog.site.fr`). C\'est le réglage le plus sûr.\r\n\r\n## Où se règlent ces attributs ?\r\n\r\nDans la configuration du serveur : le fichier `php.ini` en PHP, le fichier `app/Config/Cookie.php` dans CodeIgniter 4. Le développeur n\'a pas à les écrire lui-même dans chaque page.\r\n\r\nPar exemple, dans `php.ini` :\r\n\r\n```ini\r\nsession.cookie_httponly = 1       ; active l\'attribut HttpOnly\r\nsession.cookie_secure   = 1       ; active l\'attribut Secure\r\nsession.cookie_samesite = \"Lax\"   ; définit SameSite=Lax\r\n```\r\n\r\nLe `1` signifie « activé ». Le texte après le point-virgule est un commentaire, ignoré par PHP.\r\n\r\nAttention : avec `Secure` activé, le cookie n\'est plus envoyé sur un site local en `http://`. En développement sans HTTPS, la connexion semble alors ne jamais fonctionner.\r\n\r\n## À retenir\r\n\r\n- Le serveur crée un cookie avec l\'en-tête `Set-Cookie`, suivi d\'attributs.\r\n- `HttpOnly` empêche JavaScript de lire le cookie, ce qui protège contre le vol par XSS.\r\n- `Secure` réserve le cookie à HTTPS ; `SameSite=Lax` limite l\'envoi depuis un autre site et protège contre le CSRF.\r\n- Un cookie de session doit avoir les trois : `HttpOnly`, `Secure` et `SameSite`.',1,NULL,'2026-11-23 15:50:53','2026-11-23 15:50:53',1),
(8,2,'Vol et fixation de session','## Pourquoi attaquer une session ?\r\n\r\nL\'identifiant de session suffit pour être reconnu comme l\'utilisateur connecté. Un pirate qui l\'obtient n\'a besoin ni de l\'identifiant ni du mot de passe de la victime : il place le cookie dans son propre navigateur et il est connecté à sa place.\r\n\r\nIl existe deux grandes attaques : le **vol** de session et la **fixation** de session.\r\n\r\n## 1. Le vol de session (session hijacking)\r\n\r\nLe pirate **récupère** l\'identifiant de session d\'un utilisateur déjà connecté.\r\n\r\n| Moyen | Comment | Protection |\r\n| --- | --- | --- |\r\n| Faille XSS | Un script injecté dans la page lit le cookie et l\'envoie au pirate. | Attribut `HttpOnly` sur le cookie ; le site doit aussi neutraliser le code HTML dans tout ce qu\'il affiche. |\r\n| Écoute du réseau | Sur un site en HTTP, le cookie circule en clair, par exemple sur un Wi-Fi public. | HTTPS sur tout le site et attribut `Secure`. |\r\n| Identifiant dans l\'adresse | `page.php?PHPSESSID=k3j9f8...` : l\'adresse est copiée, partagée, enregistrée dans l\'historique et dans les logs. | Le serveur n\'accepte l\'identifiant que dans un cookie, jamais dans l\'adresse. |\r\n| Identifiant prévisible | Un identifiant fabriqué à partir de l\'heure ou d\'un compteur se devine. | Laisser PHP ou le framework générer l\'identifiant aléatoirement. |\r\n| Accès à l\'ordinateur | Une personne utilise le poste de la victime, resté connecté. | Expiration après inactivité et bouton de déconnexion (voir la leçon suivante). |\r\n\r\n## 2. La fixation de session (session fixation)\r\n\r\nIci, le pirate ne vole pas l\'identifiant : il **impose** à la victime un identifiant qu\'il connaît déjà.\r\n\r\nDéroulement :\r\n\r\n1. Le pirate ouvre le site. Le serveur lui attribue l\'identifiant `abc123`.\r\n2. Il fait utiliser cet identifiant à la victime, par exemple avec un lien `https://site.fr/connexion?PHPSESSID=abc123` envoyé à un serveur qui accepte l\'identifiant dans l\'adresse.\r\n3. La victime se connecte. Le serveur enregistre « utilisateur connecté » dans la session `abc123`, **sans changer l\'identifiant**.\r\n4. Le pirate, qui utilise toujours `abc123`, est maintenant connecté sur le compte de la victime.\r\n\r\n## La protection principale : changer d\'identifiant à la connexion\r\n\r\nDès que l\'utilisateur se connecte, le serveur lui attribue un **nouvel identifiant de session** et supprime l\'ancien. L\'identifiant connu du pirate ne vaut alors plus rien.\r\n\r\nEn PHP, cela se fait au moment où le mot de passe est vérifié :\r\n\r\n```php\r\nif (password_verify($motDePasse, $hash)) {   // le mot de passe saisi correspond à celui enregistré\r\n    session_regenerate_id(true);             // nouvel identifiant de session ; true = l\'ancienne session est supprimée\r\n    $_SESSION[\'id_utilisateur\'] = 42;        // l\'utilisateur est maintenant connecté\r\n}\r\n```\r\n\r\n`password_verify()` compare le mot de passe saisi avec son empreinte enregistrée en base. Dans CodeIgniter 4, l\'équivalent de la deuxième ligne est `session()->regenerate(true)`.\r\n\r\nOn change aussi d\'identifiant à chaque **changement de droits** : passage en mode administrateur, changement de mot de passe.\r\n\r\nDeux règles du serveur complètent la protection :\r\n\r\n- il n\'accepte l\'identifiant que dans un cookie : un identifiant placé dans l\'adresse est ignoré ;\r\n- il refuse un identifiant qu\'il n\'a pas créé lui-même (mode strict).\r\n\r\n## Récapitulatif\r\n\r\n|  | Vol de session | Fixation de session |\r\n| --- | --- | --- |\r\n| Ce que fait le pirate | Il récupère l\'identifiant de la victime | Il impose un identifiant qu\'il connaît |\r\n| Moment de l\'attaque | Après la connexion | Avant la connexion |\r\n| Protections principales | `HttpOnly`, `Secure`, HTTPS, protection contre le XSS | Nouvel identifiant à la connexion, identifiant accepté seulement dans un cookie, mode strict |\r\n\r\n## À retenir\r\n\r\n- Le vol de session consiste à récupérer l\'identifiant d\'un utilisateur déjà connecté (par XSS, écoute du réseau, adresse partagée…).\r\n- La fixation de session consiste à imposer à la victime un identifiant connu du pirate, avant qu\'elle se connecte.\r\n- À chaque connexion et à chaque changement de droits, le serveur attribue un nouvel identifiant.\r\n- `HttpOnly`, `Secure`, HTTPS et un identifiant accepté uniquement dans un cookie complètent la protection.',1,NULL,'2026-11-23 15:50:53','2026-11-23 15:50:53',1),
(9,2,'Bien terminer une session','## Pourquoi terminer une session ?\r\n\r\nTant qu\'une session existe sur le serveur, son identifiant permet d\'accéder au compte. Une session qui ne se termine jamais laisse plus de temps à un pirate pour voler et utiliser cet identifiant, ou à une autre personne pour utiliser un ordinateur resté connecté.\r\n\r\nUne session doit donc se terminer de trois façons : quand l\'utilisateur se **déconnecte**, après une période d\'**inactivité**, et après une **durée maximale**.\r\n\r\n## 1. La déconnexion\r\n\r\nUne bonne déconnexion supprime la session **sur le serveur**, pas seulement le cookie dans le navigateur. Si seul le cookie est effacé, la session existe toujours : quelqu\'un qui aurait copié l\'identifiant peut encore l\'utiliser.\r\n\r\nLa déconnexion se fait donc en trois étapes :\r\n\r\n1. vider les données de la session ;\r\n2. supprimer le cookie dans le navigateur ;\r\n3. détruire la session sur le serveur (en PHP, le fichier `sess_...` est supprimé).\r\n\r\nEn PHP :\r\n\r\n```php\r\nsession_start();                              // reprend la session en cours\r\n$_SESSION = [];                               // 1. vide les données de la session\r\nsetcookie(session_name(), \'\', time() - 3600); // 2. supprime le cookie : sa date d\'expiration est mise dans le passé\r\nsession_destroy();                            // 3. détruit la session sur le serveur\r\n```\r\n\r\n`session_name()` renvoie le nom du cookie de session (`PHPSESSID`). Dans CodeIgniter 4, `session()->destroy()` fait tout en une seule ligne.\r\n\r\n**Bonnes pratiques :**\r\n\r\n- le bouton de déconnexion est visible sur toutes les pages ;\r\n- la déconnexion passe par un formulaire en POST protégé par un token CSRF, pour qu\'un autre site ne puisse pas déconnecter l\'utilisateur à son insu ;\r\n- après la déconnexion, le bouton « Précédent » du navigateur ne doit pas réafficher de page privée : chaque page privée vérifie la session côté serveur.\r\n\r\n## 2. L\'expiration après inactivité\r\n\r\nSi l\'utilisateur ne fait aucune requête pendant un certain temps, la session est fermée. Pour cela, le serveur enregistre dans la session l\'heure de la dernière requête. À chaque nouvelle requête, il calcule le temps écoulé depuis : s\'il dépasse la limite, il détruit la session et renvoie vers la page de connexion ; sinon, il met l\'heure à jour.\r\n\r\nEn PHP, pour une limite de 15 minutes (900 secondes) :\r\n\r\n```php\r\nif (time() - $_SESSION[\'derniere_activite\'] > 900) {  // plus de 900 secondes depuis la dernière requête\r\n    session_destroy();                                // la session est détruite\r\n    header(\'Location: /connexion\');                   // le visiteur est renvoyé vers la page de connexion\r\n    exit;                                             // la suite de la page n\'est pas exécutée\r\n}\r\n$_SESSION[\'derniere_activite\'] = time();              // sinon, on enregistre l\'heure de cette requête\r\n```\r\n\r\nDurées courantes : de 2 à 5 minutes pour une banque, de 15 à 30 minutes pour un site de gestion, plusieurs heures pour un site sans données sensibles.\r\n\r\n## 3. La durée maximale\r\n\r\nMême si l\'utilisateur reste actif, la session doit se terminer au bout d\'une durée maximale, par exemple 8 heures. Le serveur enregistre l\'heure de la connexion et ferme la session quand cette durée est atteinte. Cela limite le temps pendant lequel un identifiant volé peut servir.\r\n\r\n## 4. Les actions sensibles\r\n\r\nPour une action à risque, on redemande le mot de passe même si la session est active :\r\n\r\n- changement de mot de passe ou d\'adresse e-mail ;\r\n- suppression du compte ;\r\n- paiement, ou ajout d\'un moyen de paiement.\r\n\r\nUn pirate qui a volé l\'identifiant de session ne peut pas réaliser ces actions, car il ne connaît pas le mot de passe.\r\n\r\n## L\'option « Rester connecté »\r\n\r\nElle conserve la connexion pendant plusieurs jours. Elle ne doit pas simplement allonger la session : on utilise un token dédié, long, aléatoire, stocké en base sous forme d\'empreinte (voir la leçon « Créer et stocker un token »), que le serveur peut annuler. Cette case ne doit jamais être cochée par défaut.\r\n\r\n## À retenir\r\n\r\n- La déconnexion détruit la session sur le serveur, en plus de supprimer le cookie.\r\n- Une session expire après une période d\'inactivité et après une durée maximale, vérifiées par le serveur.\r\n- Les actions sensibles demandent à nouveau le mot de passe.\r\n- Une session qui se termine tôt limite ce que peut faire un pirate qui aurait volé l\'identifiant.',1,NULL,'2026-11-23 15:50:53','2026-11-23 15:50:53',1),
(10,1,'Qu\'est-ce qu\'un log ?','## Définition\r\n\r\nUn **log** (en français « journal ») est un **enregistrement daté d\'un événement** qui s\'est produit dans un système informatique. Chaque événement occupe en général une ligne dans un fichier, appelé **fichier de log** ou **journal**.\r\n\r\nExemple de ligne de log d\'une application :\r\n\r\n```\r\n2026-11-23 10:15:32 WARNING Échec de connexion pour l\'utilisateur \"alice\" depuis 203.0.113.42\r\n```\r\n\r\nCette ligne indique **quand** (la date et l\'heure), **quelle gravité** (WARNING : avertissement), **quoi** (un échec de connexion), **qui** (l\'utilisateur alice) et **d\'où** (l\'adresse **IP** 203.0.113.42 ; IP signifie Internet Protocol, et une adresse IP identifie une machine sur un réseau).\r\n\r\nL\'action d\'enregistrer des logs s\'appelle la **journalisation**.\r\n\r\n## Les principaux types de logs\r\n\r\n| Type | Ce qu\'il enregistre | Exemple |\r\n| --- | --- | --- |\r\n| Log d\'accès du serveur web | Chaque requête reçue : adresse IP, page demandée, réponse | `access.log` d\'Apache |\r\n| Log d\'erreurs du serveur web | Les erreurs du serveur et de PHP | `error.log` d\'Apache, `php_error.log` |\r\n| Log d\'application | Les événements propres au site : connexion, ajout, suppression… | `writable/logs/log-2026-11-23.log` dans CodeIgniter 4 |\r\n| Log système | Le démarrage, les services, les connexions au système | Observateur d\'événements sous Windows, `/var/log/syslog` sous Linux |\r\n| Log de base de données | Les requêtes lentes, les erreurs, les connexions | `slow-query.log` de MariaDB |\r\n| Log de sécurité | Les connexions, les changements de droits, les accès refusés | Journal « Sécurité » de Windows, `/var/log/auth.log` sous Linux |\r\n\r\nSous WampServer, les logs d\'Apache, de PHP et de MariaDB se trouvent dans le dossier `C:\\wamp64\\logs`.\r\n\r\n## Les niveaux de gravité\r\n\r\nChaque événement reçoit un **niveau**, qui indique son importance. Les niveaux standards viennent de **Syslog**, le système de journalisation historique de Linux :\r\n\r\n| Niveau | Signification | Exemple |\r\n| --- | --- | --- |\r\n| `emergency` | Le système est inutilisable | Le serveur ne démarre plus |\r\n| `alert` | Action immédiate nécessaire | La base de données est corrompue |\r\n| `critical` | Erreur critique | Un composant indispensable ne répond plus |\r\n| `error` | Erreur | Une requête SQL a échoué |\r\n| `warning` | Avertissement | Échec de connexion, disque presque plein |\r\n| `notice` | Événement normal mais important | Un administrateur s\'est connecté |\r\n| `info` | Information | Un utilisateur a modifié son profil |\r\n| `debug` | Détail pour les développeurs | Valeur d\'une variable |\r\n\r\nCodeIgniter 4 utilise exactement ces niveaux. On écrit un log avec la fonction `log_message()`, qui prend le niveau, puis le message :\r\n\r\n```php\r\nlog_message(\'warning\', \'Échec de connexion pour l\\\'utilisateur alice\');\r\n```\r\n\r\nUne ligne s\'ajoute alors au fichier de log du jour, dans `writable/logs/` :\r\n\r\n```\r\nWARNING - 2026-11-23 10:15:32 --> Échec de connexion pour l\'utilisateur alice\r\n```\r\n\r\nEn production, on n\'enregistre pas le niveau `debug` : il est trop détaillé et noie les événements importants.\r\n\r\n## À quoi servent les logs ?\r\n\r\n1. **Détecter une attaque** : de nombreux échecs de connexion depuis la même adresse IP signalent une tentative de deviner un mot de passe.\r\n2. **Comprendre un incident après coup** : retrouver ce qui s\'est passé, dans quel ordre, et quel compte a été utilisé.\r\n3. **Corriger les erreurs** : le log d\'erreurs indique le fichier et la ligne qui posent problème.\r\n4. **Prouver** : en cas de litige ou d\'enquête, les logs montrent qui a fait quoi et quand. C\'est la **traçabilité**.\r\n5. **Respecter la loi** : le **RGPD** (Règlement général sur la protection des données, la loi européenne sur les données personnelles) impose de sécuriser les données personnelles, ce qui passe notamment par la journalisation des accès.\r\n\r\nL\'**OWASP** (Open Worldwide Application Security Project, une organisation qui publie des références sur la sécurité des applications web) classe le manque de journalisation et d\'alerte parmi les 10 risques les plus importants des applications web : c\'est la catégorie A09 de son Top 10 2025, « Security Logging & Alerting Failures ». Sans logs, une attaque peut durer des mois sans être remarquée.\r\n\r\n## À retenir\r\n\r\n- Un log est l\'enregistrement daté d\'un événement : quand, quelle gravité, quoi, qui, d\'où.\r\n- Il existe des logs d\'accès, d\'erreurs, d\'application, système, de base de données et de sécurité.\r\n- Chaque événement a un niveau de gravité, de `emergency` à `debug`.\r\n- Les logs servent à détecter les attaques, comprendre les incidents, corriger les erreurs et prouver qui a fait quoi.',1,44,'2026-11-23 15:50:53','2026-12-07 10:26:35',1),
(11,1,'Bien écrire un log','## Ce qu\'il faut journaliser\r\n\r\nOn n\'enregistre pas tout : trop de logs rendent les événements importants difficiles à trouver. Les événements de sécurité à enregistrer en priorité :\r\n\r\n- les **connexions** réussies et échouées, et les déconnexions ;\r\n- les **accès refusés** (page réservée aux administrateurs, par exemple) ;\r\n- les **changements de droits** : nouveau rôle, nouvel administrateur ;\r\n- les **modifications sensibles** : mot de passe, adresse e-mail, suppression de compte ;\r\n- les **actions d\'administration** : suppression de données, modification de la configuration ;\r\n- les **erreurs suspectes** : token CSRF invalide, valeurs impossibles dans un formulaire.\r\n\r\n## Le contenu minimum d\'une ligne\r\n\r\nUne ligne de log doit permettre de répondre à cinq questions :\r\n\r\n| Question | Information | Exemple |\r\n| --- | --- | --- |\r\n| Quand ? | Date et heure précises, avec le fuseau horaire | `2026-11-23T10:15:32+01:00` |\r\n| Qui ? | Identifiant de l\'utilisateur, ou « anonyme » | `id_utilisateur=42` |\r\n| D\'où ? | Adresse IP de la machine | `ip=203.0.113.42` |\r\n| Quoi ? | L\'action, avec un nom clair et toujours le même | `action=connexion` |\r\n| Résultat ? | Succès ou échec, et la raison | `resultat=echec raison=mot_de_passe_incorrect` |\r\n\r\nLe format de date `2026-11-23T10:15:32+01:00` suit la norme **ISO 8601** (ISO : International Organization for Standardization, l\'organisation internationale de normalisation). Les dates écrites ainsi se trient dans l\'ordre chronologique, et le `+01:00` indique le décalage avec l\'heure UTC. Cela évite les confusions entre serveurs situés dans des pays différents, ou au moment du changement d\'heure.\r\n\r\nExemple de ligne complète :\r\n\r\n```\r\n2026-11-23T10:15:32+01:00 WARNING action=connexion resultat=echec login=\"alice\" ip=203.0.113.42 raison=mot_de_passe_incorrect\r\n```\r\n\r\nLe format `nom=valeur` permet de rechercher facilement, par exemple toutes les lignes `resultat=echec`.\r\n\r\n## Ce qu\'il ne faut JAMAIS écrire dans un log\r\n\r\nLes logs sont lus par plusieurs personnes (développeurs, administrateurs) et sont parfois copiés vers d\'autres outils. Ils ne doivent contenir aucun secret :\r\n\r\n- les **mots de passe**, même faux : un utilisateur qui se trompe tape souvent un mot de passe proche du vrai, ou celui d\'un autre site ;\r\n- les **identifiants de session** et les **tokens** : ils permettent de se connecter à la place de l\'utilisateur ;\r\n- les **clés secrètes** et les mots de passe de base de données ;\r\n- les **numéros de carte bancaire** ;\r\n- les **données personnelles sensibles** (santé, opinions…), sauf nécessité justifiée.\r\n\r\nMauvaise ligne : le mot de passe tapé et le token apparaissent.\r\n\r\n```\r\n2026-11-23T10:15:32+01:00 WARNING Échec de connexion : alice / Soleil2025! / token 9f3c1a7e5b2d48e0\r\n```\r\n\r\nBonne ligne : seulement ce qui sert à comprendre l\'événement.\r\n\r\n```\r\n2026-11-23T10:15:32+01:00 WARNING action=connexion resultat=echec login=\"alice\" ip=203.0.113.42\r\n```\r\n\r\n## L\'injection de log\r\n\r\nSi le site écrit dans un log une valeur saisie par l\'utilisateur sans la contrôler, un pirate peut **fabriquer de fausses lignes**. Par exemple, il saisit comme identifiant :\r\n\r\n```\r\nalice\\n2026-11-23T10:16:00+01:00 INFO action=connexion resultat=succes login=\"admin\"\r\n```\r\n\r\n`\\n` représente un **retour à la ligne**. Le log contient alors une fausse ligne qui fait croire que l\'administrateur s\'est connecté.\r\n\r\n**Comment s\'en protéger :** avant d\'écrire une valeur saisie dans un log, le site supprime ou remplace les retours à la ligne qu\'elle contient, et entoure la valeur de guillemets.\r\n\r\nEn PHP, une seule ligne suffit :\r\n\r\n```php\r\n$login = str_replace([\"\\r\", \"\\n\"], \' \', $login);   // remplace chaque retour à la ligne par un espace\r\n```\r\n\r\n`str_replace()` prend trois informations : ce qu\'on cherche (`\"\\r\"` et `\"\\n\"`, les deux caractères qui forment un retour à la ligne), ce qu\'on met à la place (un espace), et le texte à modifier (`$login`). La fausse ligne reste alors collée à la vraie, et personne ne peut la confondre avec un événement réel.\r\n\r\n## Protéger les logs\r\n\r\nUn pirate qui entre dans un système cherche souvent à **effacer ou modifier les logs** pour cacher ses traces. Il faut donc :\r\n\r\n- **limiter les droits** : seuls les administrateurs peuvent lire les logs, personne ne peut les modifier ;\r\n- **placer les logs hors du dossier public** du site : un fichier dans `public/` peut être téléchargé par n\'importe qui avec son adresse (dans CodeIgniter, les logs sont dans `writable/`, hors de `public/`) ;\r\n- **copier les logs sur un autre serveur**, au fur et à mesure : le pirate ne peut pas effacer cette copie ;\r\n- **synchroniser l\'heure** des serveurs, pour pouvoir comparer leurs logs entre eux ;\r\n- **mettre en place des alertes** : un administrateur est prévenu automatiquement en cas d\'événement grave (par exemple 20 échecs de connexion en une minute).\r\n\r\n## Combien de temps les garder ?\r\n\r\nLa **CNIL** (Commission nationale de l\'informatique et des libertés, l\'autorité française qui contrôle l\'usage des données personnelles) recommande de conserver les logs d\'accès **entre six mois et un an**, puis de les supprimer. Une durée plus longue doit être justifiée, par exemple par une obligation légale. Les logs contiennent des données personnelles (adresses IP, identifiants) : les garder sans limite est interdit.\r\n\r\n## À retenir\r\n\r\n- On journalise en priorité les connexions, les accès refusés, les changements de droits et les actions sensibles.\r\n- Une ligne de log répond à : quand, qui, d\'où, quoi, avec quel résultat.\r\n- Un log ne contient jamais de mot de passe, de token, d\'identifiant de session ni de clé secrète.\r\n- Les logs sont protégés (droits, copie sur un autre serveur, alertes) et conservés de six mois à un an, selon la recommandation de la CNIL.',1,NULL,'2026-11-23 15:50:53','2026-11-23 15:50:53',1),
(12,1,'Lire un log Apache','## Le log d\'accès d\'Apache\r\n\r\n**Apache** est un logiciel serveur web : il reçoit les requêtes des navigateurs et renvoie les pages. Il enregistre chaque requête reçue dans son **log d\'accès**, le fichier `access.log`. Sous WampServer, il se trouve dans `C:\\wamp64\\logs\\access.log`.\r\n\r\nLe format le plus courant s\'appelle **combined** (« combiné »). Voici une ligne :\r\n\r\n```\r\n203.0.113.42 - alice [23/Nov/2026:10:15:32 +0100] \"GET /lecon/3 HTTP/1.1\" 200 5320 \"https://cyber4all.fr/theme/1\" \"Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/131.0.0.0 Safari/537.36\"\r\n```\r\n\r\n## Chaque élément de la ligne\r\n\r\n| Élément | Valeur dans l\'exemple | Signification |\r\n| --- | --- | --- |\r\n| Adresse IP du client | `203.0.113.42` | La machine qui a envoyé la requête. |\r\n| Identité | `-` | Champ presque jamais rempli : `-` signifie « vide ». |\r\n| Utilisateur | `alice` | Rempli seulement avec l\'authentification intégrée à Apache. Une connexion par un formulaire du site n\'apparaît pas ici : on y trouve `-`. |\r\n| Date et heure | `[23/Nov/2026:10:15:32 +0100]` | Moment de la requête. `+0100` : une heure de plus que l\'heure UTC, donc l\'heure d\'hiver française. |\r\n| Requête | `\"GET /lecon/3 HTTP/1.1\"` | La méthode, la ressource demandée et la version du protocole. |\r\n| Code de statut | `200` | Résultat de la requête (voir le tableau plus bas). |\r\n| Taille | `5320` | Taille de la réponse envoyée, en octets. `-` si rien n\'a été envoyé. |\r\n| Referer | `\"https://cyber4all.fr/theme/1\"` | La page d\'où vient le visiteur (le lien sur lequel il a cliqué). `\"-\"` s\'il a tapé l\'adresse directement. |\r\n| User-Agent | `\"Mozilla/5.0 (Windows NT 10.0…) Chrome/131…\"` | Le logiciel qui a fait la requête, tel qu\'il se présente lui-même. |\r\n\r\n## La requête\r\n\r\n`\"GET /lecon/3 HTTP/1.1\"` contient trois informations :\r\n\r\n- la **méthode** : `GET` demande une page, `POST` envoie des données (un formulaire), `PUT` et `DELETE` sont surtout utilisées par les API ;\r\n- la **ressource** : `/lecon/3`, avec les éventuels paramètres après le `?`, par exemple `/recherche?q=jwt` ;\r\n- la **version** du protocole : `HTTP/1.1` ou `HTTP/2.0`.\r\n\r\nLes données envoyées en POST (le contenu d\'un formulaire) **n\'apparaissent pas** dans le log d\'accès. Seuls les paramètres placés dans l\'adresse y figurent.\r\n\r\n## Les codes de statut HTTP\r\n\r\nLe premier chiffre donne la famille du code :\r\n\r\n| Code | Signification | Situation |\r\n| --- | --- | --- |\r\n| `200` | OK | La page a été envoyée normalement. |\r\n| `301`, `302` | Redirection | Le visiteur est envoyé vers une autre adresse (par exemple après une connexion). |\r\n| `304` | Non modifié | Le navigateur avait déjà la ressource, il réutilise sa copie. |\r\n| `400` | Requête incorrecte | La requête est mal formée. |\r\n| `401` | Non authentifié | Il faut se connecter. |\r\n| `403` | Interdit | L\'utilisateur est identifié mais n\'a pas le droit d\'accéder à la ressource. |\r\n| `404` | Introuvable | La ressource n\'existe pas. |\r\n| `500` | Erreur interne du serveur | Le code du site a planté (erreur dans le code, erreur dans une requête à la base de données…). |\r\n| `503` | Service indisponible | Le serveur est surchargé ou en maintenance. |\r\n\r\nÀ retenir : **2xx** = succès, **3xx** = redirection, **4xx** = erreur du client, **5xx** = erreur du serveur.\r\n\r\n## Le User-Agent\r\n\r\n```\r\nMozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/131.0.0.0 Safari/537.36\r\n```\r\n\r\n- `Mozilla/5.0` : mention historique, présente dans presque tous les navigateurs ;\r\n- `Windows NT 10.0; Win64; x64` : le système d\'exploitation, ici Windows 10 ou 11 en 64 bits (NT : New Technology, nom technique de la famille Windows actuelle) ;\r\n- `Chrome/131.0.0.0` : le navigateur et sa version.\r\n\r\nLes robots se présentent aussi : `Googlebot` pour le moteur de recherche de Google, `curl` pour l\'outil en ligne de commande du même nom, `sqlmap` pour un outil qui teste les injections SQL.\r\n\r\n**Attention :** le User-Agent est envoyé par le client, qui peut écrire ce qu\'il veut. On ne peut pas lui faire confiance pour prouver quoi que ce soit, mais un User-Agent d\'outil d\'attaque est un signal clair.\r\n\r\n## Lire plusieurs lignes ensemble\r\n\r\n```\r\n203.0.113.42 - - [23/Nov/2026:10:15:30 +0100] \"GET /connexion HTTP/1.1\" 200 2104 \"-\" \"Mozilla/5.0 (Windows NT 10.0; Win64; x64) Firefox/133.0\"\r\n203.0.113.42 - - [23/Nov/2026:10:15:41 +0100] \"POST /connexion HTTP/1.1\" 302 0 \"https://cyber4all.fr/connexion\" \"Mozilla/5.0 (Windows NT 10.0; Win64; x64) Firefox/133.0\"\r\n203.0.113.42 - - [23/Nov/2026:10:15:41 +0100] \"GET /mon-compte HTTP/1.1\" 200 3870 \"https://cyber4all.fr/connexion\" \"Mozilla/5.0 (Windows NT 10.0; Win64; x64) Firefox/133.0\"\r\n```\r\n\r\nLecture : un visiteur sous Firefox affiche la page de connexion, envoie le formulaire 11 secondes plus tard, est redirigé (`302`), puis affiche « Mon compte » avec succès. La connexion a donc probablement réussi. Pour en être sûr, il faut le log de l\'application, qui enregistre le résultat de la connexion.\r\n\r\n## À retenir\r\n\r\n- Le log d\'accès d\'Apache enregistre une ligne par requête reçue.\r\n- Une ligne au format combined contient : IP, identité, utilisateur, date, requête, code de statut, taille, Referer et User-Agent.\r\n- Codes de statut : 2xx succès, 3xx redirection, 4xx erreur du client, 5xx erreur du serveur.\r\n- Les données envoyées en POST n\'apparaissent pas dans ce log, et le User-Agent peut être falsifié.',1,NULL,'2026-11-23 15:50:53','2026-11-23 15:50:53',1),
(13,1,'Repérer une attaque dans un log','## Comprendre l\'encodage des adresses\r\n\r\nCertains caractères ne peuvent pas apparaître tels quels dans une adresse web (une **URL** : Uniform Resource Locator). Ils sont remplacés par `%` suivi de leur code en hexadécimal : c\'est l\'**encodage URL**. Les attaques apparaissent donc souvent sous cette forme dans les logs.\r\n\r\n| Encodé | Caractère |\r\n| --- | --- |\r\n| `%20` ou `+` | espace |\r\n| `%27` | `\'` (apostrophe) |\r\n| `%3D` | `=` |\r\n| `%3C` | `<` |\r\n| `%3E` | `>` |\r\n| `%2F` | `/` |\r\n\r\nPar exemple, `id=1%27%20OR%20%271%27%3D%271` se lit `id=1\' OR \'1\'=\'1`. Des outils de décodage d\'URL, disponibles en ligne, font cette conversion automatiquement.\r\n\r\n## 1. L\'attaque par force brute\r\n\r\nLe pirate essaie un très grand nombre de mots de passe sur la page de connexion, avec un programme.\r\n\r\n```\r\n203.0.113.66 - - [23/Nov/2026:03:12:01 +0100] \"POST /connexion HTTP/1.1\" 200 2290 \"-\" \"python-requests/2.32\"\r\n203.0.113.66 - - [23/Nov/2026:03:12:01 +0100] \"POST /connexion HTTP/1.1\" 200 2290 \"-\" \"python-requests/2.32\"\r\n203.0.113.66 - - [23/Nov/2026:03:12:02 +0100] \"POST /connexion HTTP/1.1\" 200 2290 \"-\" \"python-requests/2.32\"\r\n... (1 450 lignes identiques) ...\r\n203.0.113.66 - - [23/Nov/2026:03:24:47 +0100] \"POST /connexion HTTP/1.1\" 302 0 \"-\" \"python-requests/2.32\"\r\n```\r\n\r\n**Indices :**\r\n\r\n- des centaines de requêtes `POST /connexion` depuis la **même adresse IP** ;\r\n- plusieurs requêtes par seconde : un humain ne tape pas aussi vite ;\r\n- une heure inhabituelle (3 h du matin) ;\r\n- un User-Agent de programme (`python-requests`) ;\r\n- toujours la même taille de réponse (`2290`, la page avec le message d\'erreur), puis un **changement** : le `302` final indique probablement une connexion réussie.\r\n\r\n**Comment s\'en protéger :** bloquer temporairement après quelques échecs (par exemple 5), ajouter un délai entre deux essais, imposer des mots de passe robustes, proposer l\'authentification à deux facteurs.\r\n\r\n## 2. L\'injection SQL\r\n\r\nLe pirate place du code SQL dans un paramètre de l\'adresse, pour modifier la requête que le site envoie à sa base de données.\r\n\r\n```\r\n203.0.113.77 - - [23/Nov/2026:14:02:11 +0100] \"GET /produit.php?id=1%27 HTTP/1.1\" 500 1024 \"-\" \"Mozilla/5.0\"\r\n203.0.113.77 - - [23/Nov/2026:14:02:19 +0100] \"GET /produit.php?id=1%27%20OR%20%271%27%3D%271 HTTP/1.1\" 200 48211 \"-\" \"Mozilla/5.0\"\r\n```\r\n\r\nUne fois décodées :\r\n\r\n1. `id=1\'` : une apostrophe seule, pour tester. Le code `500` montre que la requête SQL a planté : le site est probablement vulnérable.\r\n2. `id=1\' OR \'1\'=\'1` : la condition est toujours vraie. La réponse est beaucoup plus grande (`48211` octets contre quelques milliers d\'habitude) : la page affiche probablement tous les produits.\r\n\r\n**Mots à rechercher :** `\'`, `%27`, `OR 1=1`, `SELECT`.\r\n\r\n**Comment s\'en protéger :** utiliser des **requêtes préparées**, dans lesquelles les données saisies sont envoyées séparément de la requête et ne peuvent jamais être exécutées comme du code SQL.\r\n\r\n## 3. Le XSS\r\n\r\nLe pirate essaie d\'injecter du code JavaScript dans une page.\r\n\r\n```\r\n203.0.113.88 - - [23/Nov/2026:16:40:02 +0100] \"GET /recherche?q=%3Cscript%3Ealert(document.cookie)%3C%2Fscript%3E HTTP/1.1\" 200 3412 \"-\" \"Mozilla/5.0\"\r\n```\r\n\r\nDécodé : `q=<script>alert(document.cookie)</script>`. Le pirate teste si le site réaffiche sa recherche sans la neutraliser. Si c\'est le cas, il pourra faire exécuter son propre script chez les visiteurs, par exemple pour voler leurs cookies de session.\r\n\r\n**Mots à rechercher :** `<script`, `%3Cscript`, `javascript:`, `onerror=`, `onload=`, `alert(`, `document.cookie`.\r\n\r\n**Comment s\'en protéger :** le site neutralise le code HTML dans tout ce qu\'il affiche (les caractères `<` et `>` sont affichés comme du texte au lieu d\'être interprétés), et les cookies de session ont l\'attribut `HttpOnly`.\r\n\r\n## 4. La recherche de fichiers sensibles\r\n\r\nLe pirate, ou un outil automatique, teste une liste d\'adresses connues pour trouver des fichiers ou des pages qui ne devraient pas être accessibles.\r\n\r\n```\r\n203.0.113.99 - - [23/Nov/2026:22:05:01 +0100] \"GET /.env HTTP/1.1\" 404 196 \"-\" \"Mozilla/5.0 zgrab/0.x\"\r\n203.0.113.99 - - [23/Nov/2026:22:05:01 +0100] \"GET /phpmyadmin/ HTTP/1.1\" 404 196 \"-\" \"Mozilla/5.0 zgrab/0.x\"\r\n203.0.113.99 - - [23/Nov/2026:22:05:02 +0100] \"GET /wp-admin/ HTTP/1.1\" 404 196 \"-\" \"Mozilla/5.0 zgrab/0.x\"\r\n203.0.113.99 - - [23/Nov/2026:22:05:02 +0100] \"GET /backup.sql HTTP/1.1\" 404 196 \"-\" \"Mozilla/5.0 zgrab/0.x\"\r\n203.0.113.99 - - [23/Nov/2026:22:05:03 +0100] \"GET /image.php?fichier=..%2F..%2F..%2Fwindows%2Fwin.ini HTTP/1.1\" 200 92 \"-\" \"Mozilla/5.0 zgrab/0.x\"\r\n```\r\n\r\n**Indices :**\r\n\r\n- une série rapide de **404** sur des adresses qui n\'ont rien à voir avec le site ;\r\n- des fichiers sensibles : `.env` (configuration avec les mots de passe), `backup.sql` (sauvegarde de la base), `/phpmyadmin/` (outil d\'administration de la base) ;\r\n- `..%2F` = `../` : remonter dans les dossiers pour lire un fichier hors du site. C\'est l\'attaque par **traversée de répertoire**. Le code `200` sur cette ligne est inquiétant : le fichier a peut-être été lu.\r\n\r\nUn `200` au milieu d\'une série de `404` mérite toujours d\'être vérifié.\r\n\r\n**Comment s\'en protéger :** ne laisser dans le dossier public du site que ce qui doit être visible, et ne jamais utiliser directement un nom de fichier saisi par l\'utilisateur.\r\n\r\n## Méthode d\'analyse\r\n\r\n1. **Repérer les adresses IP les plus actives** : une adresse qui envoie beaucoup plus de requêtes que les autres est suspecte.\r\n2. **Rechercher les mots suspects** listés dans cette leçon, sous leur forme normale et encodée.\r\n3. **Regarder les codes de statut** : beaucoup de `401`, `403` ou `404`, puis des `500` (le site plante) et surtout un `200` sur une requête d\'attaque (elle a peut-être réussi).\r\n4. **Reconstituer la chronologie** d\'une adresse IP suspecte : toutes ses lignes, dans l\'ordre.\r\n5. **Croiser avec les autres logs** : log de l\'application (connexions), log d\'erreurs, log de la base de données.\r\n\r\n## À retenir\r\n\r\n- Les attaques apparaissent souvent encodées dans les URL : `%27` = `\'`, `%3C` = `<`, `%2F` = `/`.\r\n- Force brute : beaucoup de `POST /connexion` depuis la même IP, très rapidement.\r\n- Injection SQL : `\'` ou `OR 1=1` dans les paramètres ; XSS : `<script>`, `onerror=`, `javascript:`.\r\n- Une série de `404` sur des fichiers sensibles signale un outil de recherche automatique ; un `200` ou un `500` sur une requête d\'attaque doit toujours être vérifié.',1,NULL,'2026-11-23 15:50:53','2026-11-23 15:50:53',1);
/*!40000 ALTER TABLE `lecon` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `question`
--

DROP TABLE IF EXISTS `question`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `question` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `id_extrait` int(11) DEFAULT NULL,
  `id_theme` int(11) DEFAULT NULL,
  `libelle` text NOT NULL,
  `image` varchar(255) DEFAULT NULL COMMENT 'nom.extension',
  `bonne_reponse` tinyint(1) NOT NULL COMMENT 'Vrai = 1 / Faux = 0',
  `explication` text NOT NULL,
  `actif` tinyint(1) NOT NULL DEFAULT 1 COMMENT 'Actif = 1 / Pas actif = 0',
  `date_ajout` datetime NOT NULL DEFAULT current_timestamp(),
  `date_modif` datetime DEFAULT NULL ON UPDATE current_timestamp(),
  PRIMARY KEY (`id`),
  UNIQUE KEY `uq_question_libelle` (`libelle`) USING HASH,
  KEY `question_extrait_id_fk` (`id_extrait`),
  KEY `question_theme_id_fk` (`id_theme`),
  CONSTRAINT `question_extrait_id_fk` FOREIGN KEY (`id_extrait`) REFERENCES `extrait` (`id`) ON DELETE SET NULL ON UPDATE CASCADE,
  CONSTRAINT `question_theme_id_fk` FOREIGN KEY (`id_theme`) REFERENCES `theme` (`id`),
  CONSTRAINT `check_question_actif` CHECK (`actif` in (0,1)),
  CONSTRAINT `check_question_bonne_reponse` CHECK (`bonne_reponse` in (0,1)),
  CONSTRAINT `check_question_libelle` CHECK (char_length(`libelle`) between 3 and 1000),
  CONSTRAINT `check_question_explication` CHECK (char_length(`explication`) between 3 and 5000)
) ENGINE=InnoDB AUTO_INCREMENT=129 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_uca1400_ai_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `question`
--

LOCK TABLES `question` WRITE;
/*!40000 ALTER TABLE `question` DISABLE KEYS */;
INSERT INTO `question` VALUES
(1,NULL,3,'Un token est une chaîne de caractères que le serveur remet à un utilisateur pour lui accorder un droit.','',1,'C\'est la définition d\'un token : tant que l\'utilisateur le présente, le serveur sait ce qu\'il a le droit de faire.',1,'2026-11-23 15:50:53','2026-11-30 16:13:47'),
(2,NULL,3,'HTTP garde en mémoire les requêtes précédentes d\'un même visiteur.','',0,'HTTP est sans état : chaque requête est traitée seule. C\'est pour cela qu\'on a besoin de tokens pour reconnaître un utilisateur d\'une requête à l\'autre.',1,'2026-11-23 15:50:53','2026-11-23 15:50:53'),
(3,NULL,3,'Un token opaque contient des informations lisibles, comme l\'identifiant de l\'utilisateur.','',0,'Un token opaque est une chaîne aléatoire qui ne contient aucune information. C\'est le token autoporteur, comme le JWT, qui contient des informations.',1,'2026-11-23 15:50:53','2026-11-23 15:50:53'),
(4,NULL,3,'Après la connexion, c\'est le token qui est envoyé à chaque requête, et non plus le mot de passe.','',1,'Le mot de passe sert une seule fois, pour se connecter. Le token sert ensuite à rester connecté, ce qui évite de faire circuler le mot de passe.',1,'2026-11-23 15:50:53','2026-11-23 15:50:53'),
(5,NULL,3,'Un token peut rester valable indéfiniment sans que cela pose de problème de sécurité.','',0,'Un bon token expire après une durée fixée. Sans expiration, un token volé resterait utilisable pour toujours.',1,'2026-11-23 15:50:53','2026-11-23 15:50:53'),
(6,NULL,3,'Un bon token doit être assez long pour qu\'il soit impossible d\'essayer toutes les valeurs possibles.','',1,'Il faut au moins 128 bits, soit 32 caractères hexadécimaux : le nombre de valeurs possibles est alors trop grand pour toutes les essayer.',1,'2026-11-23 15:50:53','2026-11-23 15:50:53'),
(7,NULL,3,'En PHP, random_bytes() tire des octets au hasard : c\'est un bon moyen de créer un token.','',1,'random_bytes() utilise un générateur sûr, impossible à prévoir. Avec bin2hex(), on obtient un token écrit avec des chiffres et des lettres.',1,'2026-11-23 15:50:53','2026-11-23 15:50:53'),
(8,NULL,3,'Il faut enregistrer le token tel quel dans la base de données pour pouvoir le comparer ensuite.','',0,'On enregistre son empreinte SHA-256. Comme un même texte donne toujours la même empreinte, comparer les empreintes suffit, et un pirate qui lit la base ne peut pas réutiliser les tokens.',1,'2026-11-23 15:50:53','2026-11-23 15:50:53'),
(9,NULL,3,'À partir de l\'empreinte SHA-256 d\'un token, il est impossible de retrouver le token.','',1,'Une fonction de hachage fonctionne dans un seul sens : on ne peut pas retrouver le texte de départ à partir de son empreinte.',1,'2026-11-23 15:50:53','2026-11-23 15:50:53'),
(10,3,3,'Le token contenu dans ce lien doit être refusé s\'il a déjà servi une fois.','',1,'Un token de réinitialisation est à usage unique : le serveur le marque comme utilisé dès qu\'il a servi, puis refuse de l\'accepter à nouveau.',1,'2026-11-23 15:50:53','2026-11-23 15:50:53'),
(11,NULL,3,'Un token placé dans l\'adresse d\'une page est mieux protégé que dans l\'en-tête Authorization.','',0,'Une adresse est enregistrée dans l\'historique du navigateur, les favoris et les logs du serveur. L\'en-tête Authorization n\'apparaît dans aucun de ces endroits.',1,'2026-11-23 15:50:53','2026-11-23 15:50:53'),
(12,NULL,3,'La fonction PHP time() donne l\'heure actuelle sous forme d\'un nombre de secondes.','',1,'C\'est ce qui permet de calculer une date d\'expiration : time() + 3600 correspond à l\'heure actuelle plus une heure.',1,'2026-11-23 15:50:53','2026-11-23 15:50:53'),
(13,NULL,3,'Un token de réinitialisation de mot de passe peut rester valable plusieurs mois.','',0,'Ce token doit expirer vite, en général entre 15 et 60 minutes, pour limiter le temps pendant lequel il peut être volé et utilisé.',1,'2026-11-23 15:50:53','2026-11-23 15:50:53'),
(14,NULL,3,'Dans l\'en-tête Authorization: Bearer, le mot Bearer signifie que le serveur accorde le droit à celui qui présente le token.','',1,'Bearer veut dire « porteur » : le serveur ne vérifie rien d\'autre que le token. C\'est pour cela qu\'il ne doit jamais être volé.',1,'2026-11-23 15:50:53','2026-11-23 15:50:53'),
(15,1,3,'Ce JWT est découpé en trois parties par deux caractères « . » (point).','',1,'Un JWT contient deux caractères « . » qui le découpent en trois parties : l\'en-tête, le contenu et la signature.',1,'2026-11-23 15:50:54','2026-11-23 15:50:54'),
(16,1,3,'N\'importe qui peut lire le contenu de ce JWT, même sans connaître la clé secrète.','',1,'Le contenu est seulement encodé, pas chiffré : n\'importe qui peut le décoder et le lire, sans aucune clé.',1,'2026-11-23 15:50:54','2026-11-23 15:50:54'),
(17,NULL,3,'La signature d\'un JWT garantit que son contenu n\'a pas été modifié.','',1,'La signature garantit l\'intégrité : si le contenu change, la signature recalculée par le serveur ne correspond plus et le token est refusé.',1,'2026-11-23 15:50:54','2026-11-23 15:50:54'),
(18,NULL,3,'Le claim exp indique la date de création du token.','',0,'exp est la date d\'expiration du token. La date de création est indiquée par le claim iat (issued at).',1,'2026-11-23 15:50:54','2026-11-23 15:50:54'),
(19,NULL,3,'On peut placer le mot de passe de l\'utilisateur dans le contenu d\'un JWT.','',0,'Le contenu d\'un JWT est lisible par tous, même s\'il est signé. On n\'y met jamais de secret.',1,'2026-11-23 15:50:54','2026-11-23 15:50:54'),
(20,NULL,3,'Dans un JWT, le premier caractère « . » sépare l\'en-tête du contenu.','',1,'Le premier « . » sépare l\'en-tête du contenu, et le second sépare le contenu de la signature.',1,'2026-11-23 15:50:54','2026-11-30 12:11:29'),
(21,1,3,'La troisième partie de ce JWT est sa signature.','',1,'Après le second point vient la signature, calculée à partir de l\'en-tête, du contenu et de la clé secrète du serveur.',1,'2026-11-23 15:50:54','2026-11-23 15:50:54'),
(22,NULL,3,'Le format JSON écrit chaque information sous la forme nom : valeur, entre accolades.','',1,'Le nom est entre guillemets, suivi de deux-points puis de la valeur. Les informations sont séparées par des virgules.',1,'2026-11-23 15:50:54','2026-11-23 15:50:54'),
(23,NULL,3,'Dans l\'en-tête d\'un JWT, le champ typ indique l\'algorithme utilisé pour la signature.','',0,'typ indique le type du token (JWT). C\'est le champ alg qui indique l\'algorithme, par exemple HS256.',1,'2026-11-23 15:50:54','2026-11-23 15:50:54'),
(24,NULL,3,'Le claim sub désigne l\'utilisateur concerné par le token.','',1,'sub signifie subject. Il contient en général l\'identifiant de l\'utilisateur, par exemple \"42\".',1,'2026-11-23 15:50:54','2026-11-23 15:50:54'),
(25,NULL,3,'Un timestamp Unix est un nombre de jours écoulés depuis le 1er janvier 2000.','',0,'C\'est un nombre de secondes écoulées depuis le 1er janvier 1970 à 0 h UTC.',1,'2026-11-23 15:50:54','2026-11-23 15:50:54'),
(26,NULL,3,'Pour savoir à qui appartient un JWT, le serveur doit consulter sa base de données.','',0,'Le JWT est autoporteur : il contient lui-même les informations sur l\'utilisateur. Le serveur vérifie la signature puis lit le contenu.',1,'2026-11-23 15:50:54','2026-11-23 15:50:54'),
(27,2,3,'Un serveur bien configuré doit refuser ce token.','',1,'Ce token annonce l\'algorithme none et n\'a pas de signature. Le serveur doit imposer lui-même l\'algorithme attendu et refuser none.',1,'2026-11-23 15:50:54','2026-11-23 15:50:54'),
(28,NULL,3,'Avec HS256, une clé secrète courte comme « secret » est suffisante.','',0,'Un pirate qui possède un seul JWT peut essayer des millions de clés par seconde jusqu\'à trouver la bonne. La clé doit être longue et aléatoire.',1,'2026-11-23 15:50:54','2026-11-23 15:50:54'),
(29,NULL,3,'Un JWT sans claim exp reste valable pour toujours.','',1,'Sans date d\'expiration, le token n\'expire jamais. Comme le serveur ne garde pas de liste des JWT, il ne peut pas non plus l\'annuler.',1,'2026-11-23 15:50:54','2026-11-23 15:50:54'),
(30,NULL,3,'Stocker un JWT dans le localStorage le protège contre les failles XSS.','',0,'Le localStorage est lisible par JavaScript : un script injecté grâce à une faille XSS peut y lire le JWT. Il vaut mieux un cookie avec l\'attribut HttpOnly.',1,'2026-11-23 15:50:54','2026-11-23 15:50:54'),
(31,NULL,3,'Le refresh token permet d\'obtenir un nouveau JWT sans que l\'utilisateur ait à se reconnecter.','',1,'Le refresh token est stocké en base et peut être annulé. Il permet de donner aux JWT une durée de vie courte sans gêner l\'utilisateur.',1,'2026-11-23 15:50:54','2026-11-23 15:50:54'),
(32,NULL,3,'Avec RS256, une clé privée signe le token et une clé publique le vérifie.','',1,'Les deux clés sont différentes : plusieurs serveurs peuvent vérifier les tokens avec la clé publique, sans pouvoir en signer.',1,'2026-11-23 15:50:54','2026-11-23 15:50:54'),
(33,NULL,3,'Avec HS256, la même clé secrète sert à signer et à vérifier le token.','',1,'Il n\'y a qu\'une seule clé : cet algorithme convient quand un seul serveur crée et vérifie les tokens.',1,'2026-11-23 15:50:54','2026-11-23 15:50:54'),
(34,NULL,3,'La clé secrète d\'un JWT peut être écrite directement dans le code envoyé sur GitHub.','',0,'Toute personne qui lit le code connaîtrait la clé et pourrait signer ses propres tokens. Elle doit rester dans un fichier de configuration jamais partagé.',1,'2026-11-23 15:50:54','2026-11-23 15:50:54'),
(35,NULL,3,'Une durée de vie de 5 à 15 minutes est recommandée pour un JWT.','',1,'Un JWT étant difficile à annuler, une durée courte limite le temps pendant lequel un token volé peut servir.',1,'2026-11-23 15:50:54','2026-11-23 15:50:54'),
(36,NULL,3,'Le serveur garde une liste de tous les JWT qu\'il a créés, ce qui lui permet d\'en annuler un à tout moment.','',0,'Le serveur ne garde pas de liste des JWT : c\'est justement pour cela qu\'il est difficile d\'en annuler un avant son expiration.',1,'2026-11-23 15:50:54','2026-11-23 15:50:54'),
(37,NULL,3,'Une attaque CSRF fait exécuter une action à un utilisateur connecté, à son insu, depuis un autre site.','',1,'Le site du pirate fait envoyer une requête au site visé par le navigateur de la victime, qui y joint son cookie de connexion.',1,'2026-11-23 15:50:54','2026-11-23 15:50:54'),
(38,NULL,3,'Pour réussir une attaque CSRF, le pirate doit d\'abord voler le cookie de la victime.','',0,'Le pirate n\'a jamais besoin du cookie : le navigateur de la victime le joint automatiquement à la requête envoyée vers le site visé.',1,'2026-11-23 15:50:54','2026-11-23 15:50:54'),
(39,4,3,'Le champ caché csrf_token de ce formulaire empêche un autre site d\'envoyer ce formulaire à la place de l\'utilisateur.','',1,'Le token est aléatoire et propre à chaque utilisateur. Le site du pirate ne peut pas le connaître, donc son formulaire piégé est refusé.',1,'2026-11-23 15:50:54','2026-11-23 15:50:54'),
(40,NULL,3,'Supprimer un compte avec un simple lien, c\'est-à-dire une requête GET, est une bonne pratique.','',0,'On ne modifie jamais de données avec une requête GET : un lien ou une image sur un autre site suffit à déclencher cette requête.',1,'2026-11-23 15:50:54','2026-11-23 15:50:54'),
(41,NULL,3,'L\'attribut SameSite du cookie aide aussi à se protéger contre le CSRF.','',1,'Avec SameSite=Lax ou Strict, le navigateur ne joint pas le cookie aux formulaires envoyés depuis un autre site.',1,'2026-11-23 15:50:54','2026-11-23 15:50:54'),
(42,NULL,3,'Le token CSRF est le même pour tous les utilisateurs du site.','',0,'Il est tiré au hasard pour chaque utilisateur. S\'il était le même pour tous, le pirate pourrait le connaître et l\'ajouter à son formulaire piégé.',1,'2026-11-23 15:50:54','2026-11-23 15:50:54'),
(43,NULL,3,'Redemander le mot de passe avant une action sensible empêche une attaque CSRF de réaliser cette action.','',1,'Le site du pirate ne connaît pas le mot de passe de la victime : sa requête piégée ne peut donc pas le fournir.',1,'2026-11-23 15:50:54','2026-11-23 15:50:54'),
(44,NULL,2,'Les données d\'une session (identifiant de l\'utilisateur, rôle…) sont stockées dans le navigateur.','',0,'Le navigateur ne garde que l\'identifiant de session, dans un cookie. Les données restent sur le serveur.',1,'2026-11-23 15:50:54','2026-11-23 15:50:54'),
(45,NULL,2,'L\'identifiant de session est un token opaque.','',1,'C\'est une chaîne aléatoire, sans information lisible, qui donne un droit à celui qui la présente.',1,'2026-11-23 15:50:54','2026-11-23 15:50:54'),
(46,NULL,2,'Un visiteur peut modifier lui-même le rôle enregistré dans sa session.','',0,'Les données de session sont sur le serveur : le visiteur n\'y a pas accès et ne peut donc pas les modifier.',1,'2026-11-23 15:50:54','2026-11-23 15:50:54'),
(47,NULL,2,'Celui qui possède l\'identifiant de session d\'un utilisateur connecté peut utiliser son compte sans connaître son mot de passe.','',1,'Le serveur reconnaît l\'utilisateur uniquement grâce à cet identifiant. C\'est pour cela qu\'il doit être protégé.',1,'2026-11-23 15:50:54','2026-11-23 15:50:54'),
(48,NULL,2,'En PHP, session_start() doit être appelée au début de chaque page qui utilise la session.','',1,'session_start() crée la session, ou reprend celle du visiteur. Sans elle, le tableau $_SESSION est vide sur la page.',1,'2026-11-23 15:50:54','2026-11-23 15:50:54'),
(49,5,2,'Avec ce cookie, un script JavaScript de la page ne peut pas lire l\'identifiant de session.','',1,'L\'attribut HttpOnly empêche JavaScript de lire le cookie, ce qui protège contre le vol par une faille XSS.',1,'2026-11-23 15:50:54','2026-11-23 15:50:54'),
(50,6,2,'Ce cookie peut circuler en clair sur un Wi-Fi public si le site est en HTTP.','',1,'Il n\'a pas l\'attribut Secure : il peut donc être envoyé en HTTP, sans chiffrement, et être lu par une personne connectée au même réseau.',1,'2026-11-23 15:50:54','2026-11-23 15:50:54'),
(51,NULL,2,'Avec SameSite=Strict, le cookie est envoyé quand on arrive sur le site en cliquant sur un lien d\'un autre site.','',0,'Avec Strict, le cookie n\'est jamais envoyé depuis un autre site, même pour un lien. C\'est avec Lax qu\'il est envoyé dans ce cas.',1,'2026-11-23 15:50:54','2026-11-23 15:50:54'),
(52,NULL,2,'Un cookie sans attribut Expires ni Max-Age est supprimé à la fermeture du navigateur.','',1,'Sans durée de vie indiquée, le navigateur garde le cookie seulement jusqu\'à sa fermeture.',1,'2026-11-23 15:50:54','2026-11-23 15:50:54'),
(53,NULL,2,'L\'attribut SameSite=None peut être utilisé sans l\'attribut Secure.','',0,'SameSite=None exige l\'attribut Secure. Cette valeur est d\'ailleurs à éviter pour un cookie de session.',1,'2026-11-23 15:50:54','2026-11-23 15:50:54'),
(54,NULL,2,'Le serveur crée un cookie en ajoutant l\'en-tête Set-Cookie à sa réponse.','',1,'L\'en-tête Set-Cookie contient le nom et la valeur du cookie, suivis de ses attributs séparés par des points-virgules.',1,'2026-11-23 15:50:54','2026-11-23 15:50:54'),
(55,5,2,'Dans cet en-tête, PHPSESSID est le nom du cookie.','',1,'PHPSESSID est le nom du cookie de session en PHP ; la valeur qui suit le signe = est l\'identifiant de session.',1,'2026-11-23 15:50:54','2026-11-23 15:50:54'),
(56,NULL,2,'L\'attribut Max-Age=3600 supprime le cookie après 3600 minutes.','',0,'Max-Age s\'exprime en secondes : 3600 secondes correspondent à 1 heure.',1,'2026-11-23 15:50:54','2026-11-23 15:50:54'),
(57,NULL,2,'Sans l\'attribut Domain, le cookie de site.fr est aussi envoyé à blog.site.fr.','',0,'Sans Domain, le cookie est envoyé uniquement au domaine qui l\'a créé, pas à ses sous-domaines comme blog.site.fr. C\'est le réglage le plus sûr.',1,'2026-11-23 15:50:55','2026-11-23 15:50:55'),
(58,NULL,2,'En PHP, les attributs du cookie de session peuvent se régler dans le fichier php.ini.','',1,'Par exemple session.cookie_httponly = 1 active HttpOnly. Dans CodeIgniter 4, ils se règlent dans app/Config/Cookie.php.',1,'2026-11-23 15:50:55','2026-11-23 15:50:55'),
(59,NULL,2,'Dans une fixation de session, le pirate impose à la victime un identifiant de session qu\'il connaît déjà.','',1,'Le pirate fait utiliser son propre identifiant à la victime. Quand elle se connecte, il partage sa session.',1,'2026-11-23 15:50:55','2026-11-23 15:50:55'),
(60,NULL,2,'Le vol de session a lieu avant que la victime se connecte.','',0,'Le vol de session vise un utilisateur déjà connecté. C\'est la fixation de session qui a lieu avant la connexion.',1,'2026-11-23 15:50:55','2026-11-23 15:50:55'),
(61,NULL,2,'Attribuer un nouvel identifiant de session au moment de la connexion protège contre la fixation de session.','',1,'L\'identifiant imposé par le pirate est remplacé dès la connexion : il ne vaut plus rien. En PHP : session_regenerate_id(true).',1,'2026-11-23 15:50:55','2026-11-23 15:50:55'),
(62,7,2,'Un serveur qui accepte un identifiant de session placé dans l\'adresse, comme dans ce lien, permet une fixation de session.','',1,'Le pirate peut alors imposer son identifiant avec un simple lien. Le serveur ne doit accepter l\'identifiant que dans un cookie.',1,'2026-11-23 15:50:55','2026-11-23 15:50:55'),
(63,NULL,2,'Un identifiant de session fabriqué à partir de l\'heure de connexion est sûr.','',0,'L\'heure se devine facilement, donc l\'identifiant aussi. Il doit être généré au hasard par PHP ou par le framework.',1,'2026-11-23 15:50:55','2026-11-23 15:50:55'),
(64,NULL,2,'Une faille XSS peut permettre de voler un cookie de session qui n\'a pas l\'attribut HttpOnly.','',1,'Sans HttpOnly, un script injecté dans la page peut lire le cookie et l\'envoyer au pirate.',1,'2026-11-23 15:50:55','2026-11-23 15:50:55'),
(65,NULL,2,'Il faut aussi attribuer un nouvel identifiant de session quand un utilisateur passe en mode administrateur.','',1,'On change d\'identifiant à chaque changement de droits, pas seulement à la connexion.',1,'2026-11-23 15:50:55','2026-11-23 15:50:55'),
(66,NULL,2,'Le serveur doit refuser un identifiant de session qu\'il n\'a pas créé lui-même.','',1,'C\'est le mode strict : un identifiant inventé ou imposé par un pirate est refusé, ce qui protège contre la fixation de session.',1,'2026-11-23 15:50:55','2026-11-23 15:50:55'),
(67,NULL,2,'Supprimer le cookie dans le navigateur suffit pour bien déconnecter un utilisateur.','',0,'La session doit aussi être détruite sur le serveur. Sinon, quelqu\'un qui aurait copié l\'identifiant peut encore l\'utiliser.',1,'2026-11-23 15:50:55','2026-11-23 15:50:55'),
(68,NULL,2,'Une session doit expirer après une période d\'inactivité.','',1,'Si l\'utilisateur ne fait plus de requête pendant un certain temps, le serveur ferme la session. Cela protège un poste resté connecté.',1,'2026-11-23 15:50:55','2026-11-23 15:50:55'),
(69,NULL,2,'Une session doit se terminer au bout d\'une durée maximale, même si l\'utilisateur reste actif.','',1,'Cela limite le temps pendant lequel un identifiant volé peut servir.',1,'2026-11-23 15:50:55','2026-11-23 15:50:55'),
(70,NULL,2,'Avant de changer l\'adresse e-mail d\'un compte, il est conseillé de redemander le mot de passe, même si la session est active.','',1,'Un pirate qui a volé l\'identifiant de session ne connaît pas le mot de passe : il ne peut donc pas réaliser cette action sensible.',1,'2026-11-23 15:50:55','2026-11-23 15:50:55'),
(71,NULL,2,'La case « Rester connecté » doit être cochée par défaut.','',0,'Cette option garde la connexion pendant plusieurs jours : l\'utilisateur doit la choisir lui-même, elle n\'est jamais cochée par défaut.',1,'2026-11-23 15:50:55','2026-11-23 15:50:55'),
(72,NULL,2,'En PHP, session_destroy() supprime la session sur le serveur.','',1,'Elle supprime le fichier de session sur le serveur. Avec la suppression du cookie et des données, c\'est l\'une des trois étapes de la déconnexion.',1,'2026-11-23 15:50:55','2026-11-23 15:50:55'),
(73,8,1,'Cette ligne de log indique quand, quelle gravité, quoi, qui et d\'où.','',1,'On y trouve la date et l\'heure, le niveau WARNING, l\'action (un échec de connexion), l\'utilisateur alice et l\'adresse IP.',1,'2026-11-23 15:50:55','2026-11-23 15:50:55'),
(74,NULL,1,'Le niveau debug doit être enregistré en production.','',0,'Le niveau debug est trop détaillé : en production, il noie les événements importants. On ne l\'enregistre pas.',1,'2026-11-23 15:50:55','2026-11-23 15:50:55'),
(75,NULL,1,'Le niveau error est plus grave que le niveau warning.','',1,'Dans l\'ordre de gravité : emergency, alert, critical, error, warning, notice, info, debug.',1,'2026-11-23 15:50:55','2026-11-23 15:50:55'),
(76,NULL,1,'Les logs servent uniquement à corriger les erreurs de programmation.','',0,'Ils servent aussi à détecter les attaques, à comprendre un incident après coup et à prouver qui a fait quoi.',1,'2026-11-23 15:50:55','2026-11-23 15:50:55'),
(77,NULL,1,'Le log d\'accès d\'Apache enregistre chaque requête reçue par le serveur.','',1,'Le fichier access.log contient une ligne par requête : adresse IP, date, page demandée, code de statut…',1,'2026-11-23 15:50:55','2026-11-23 15:50:55'),
(78,NULL,1,'La journalisation est l\'action d\'enregistrer des logs.','',1,'Un log est l\'enregistrement daté d\'un événement ; la journalisation est le fait de les enregistrer.',1,'2026-11-23 15:50:55','2026-11-23 15:50:55'),
(79,NULL,1,'Le niveau emergency est le moins grave des niveaux de log.','',0,'emergency est le plus grave : le système est inutilisable. Le moins grave est debug.',1,'2026-11-23 15:50:55','2026-11-23 15:50:55'),
(80,NULL,1,'Dans CodeIgniter 4, on écrit un log avec la fonction log_message().','',1,'Elle prend le niveau puis le message, par exemple log_message(\'warning\', \'...\'). La ligne est ajoutée dans writable/logs/.',1,'2026-11-23 15:50:55','2026-11-23 15:50:55'),
(81,NULL,1,'Quand une connexion échoue, on peut écrire dans le log le mot de passe qui a été tapé.','',0,'Un mot de passe faux est souvent proche du vrai, ou c\'est celui d\'un autre site. Un log ne contient jamais de mot de passe.',1,'2026-11-23 15:50:55','2026-11-23 15:50:55'),
(82,NULL,1,'Une date écrite au format ISO 8601, comme 2026-11-23T10:15:32+01:00, indique le décalage avec l\'heure UTC.','',1,'Le +01:00 indique une heure de plus que l\'heure UTC. Cela évite les confusions entre serveurs ou au changement d\'heure.',1,'2026-11-23 15:50:55','2026-11-23 15:50:55'),
(83,NULL,1,'Un pirate peut fabriquer une fausse ligne de log en insérant un retour à la ligne dans une valeur qu\'il saisit.','',1,'C\'est l\'injection de log. Le site doit supprimer les retours à la ligne des valeurs saisies avant de les écrire.',1,'2026-11-23 15:50:55','2026-11-23 15:50:55'),
(84,NULL,1,'La CNIL recommande de conserver les logs d\'accès sans limite de durée.','',0,'La CNIL recommande de les conserver entre six mois et un an, car ils contiennent des données personnelles.',1,'2026-11-23 15:50:55','2026-11-23 15:50:55'),
(85,NULL,1,'Copier les logs sur un autre serveur, au fur et à mesure, empêche un pirate d\'effacer toutes ses traces.','',1,'Même s\'il efface les logs du serveur attaqué, la copie conservée sur l\'autre serveur reste intacte.',1,'2026-11-23 15:50:55','2026-11-23 15:50:55'),
(86,NULL,1,'Un identifiant de session peut être écrit dans un log.','',0,'L\'identifiant de session permet de se connecter à la place de l\'utilisateur : il ne doit jamais apparaître dans un log.',1,'2026-11-23 15:50:55','2026-11-23 15:50:55'),
(87,NULL,1,'Il est inutile de journaliser les connexions réussies : seuls les échecs sont utiles.','',0,'Les connexions réussies aussi : elles permettent par exemple de repérer qu\'un compte a été utilisé depuis une adresse inhabituelle.',1,'2026-11-23 15:50:55','2026-11-23 15:50:55'),
(88,NULL,1,'Les fichiers de log doivent être placés hors du dossier public du site.','',1,'Un fichier placé dans le dossier public peut être téléchargé par n\'importe qui. Dans CodeIgniter, les logs sont dans writable/, hors de public/.',1,'2026-11-23 15:50:55','2026-11-23 15:50:55'),
(89,NULL,1,'Une alerte doit prévenir un administrateur en cas d\'événement grave, comme de nombreux échecs de connexion en une minute.','',1,'Des logs que personne ne lit ne servent à rien : l\'alerte permet de réagir pendant l\'attaque.',1,'2026-11-23 15:50:55','2026-11-23 15:50:55'),
(90,8,1,'Cette ligne de log respecte les bonnes pratiques : elle ne contient aucun secret.','',1,'Elle contient la date, l\'action, le résultat, l\'identifiant et l\'adresse IP, mais ni mot de passe, ni token, ni identifiant de session.',1,'2026-11-23 15:50:55','2026-11-23 15:50:55'),
(91,9,1,'Dans cette ligne, 200 est le code de statut : la page a été envoyée normalement.','',1,'Le code de statut suit la requête. Les codes 2xx indiquent un succès.',1,'2026-11-23 15:50:55','2026-11-23 15:50:55'),
(92,NULL,1,'Les données envoyées dans un formulaire en POST apparaissent dans le log d\'accès d\'Apache.','',0,'Le log d\'accès n\'enregistre que l\'adresse demandée et ses paramètres. Le contenu d\'un formulaire envoyé en POST n\'y apparaît pas.',1,'2026-11-23 15:50:55','2026-11-23 15:50:55'),
(93,NULL,1,'Le code de statut 404 signifie que la ressource demandée n\'existe pas.','',1,'Les codes 4xx indiquent une erreur du client ; 404 signifie « introuvable ».',1,'2026-11-23 15:50:55','2026-11-23 15:50:55'),
(94,NULL,1,'Un code de la famille 5xx indique une erreur du client.','',0,'Les codes 5xx indiquent une erreur du serveur, par exemple 500 quand le code du site plante. Les erreurs du client sont les codes 4xx.',1,'2026-11-23 15:50:55','2026-11-23 15:50:55'),
(95,NULL,1,'Le User-Agent prouve avec certitude quel navigateur a envoyé la requête.','',0,'Le User-Agent est écrit par le client lui-même, qui peut y mettre ce qu\'il veut. Il ne prouve rien.',1,'2026-11-23 15:50:55','2026-11-23 15:50:55'),
(96,NULL,1,'Le code de statut 302 indique une redirection.','',1,'Les codes 3xx indiquent une redirection : le visiteur est envoyé vers une autre adresse, par exemple après une connexion.',1,'2026-11-23 15:50:55','2026-11-23 15:50:55'),
(97,NULL,1,'Le code de statut 403 signifie que l\'utilisateur est identifié mais n\'a pas le droit d\'accéder à la ressource.','',1,'403 signifie « interdit ». À ne pas confondre avec 401, qui signifie qu\'il faut se connecter.',1,'2026-11-23 15:50:56','2026-11-23 15:50:56'),
(98,9,1,'Dans cette ligne, 5320 est l\'identifiant de l\'utilisateur.','',0,'5320 est la taille de la réponse envoyée, en octets. Il suit le code de statut.',1,'2026-11-23 15:50:56','2026-11-23 15:50:56'),
(99,9,1,'Le visiteur de cette ligne utilise Firefox sous Windows.','',1,'Le User-Agent indique Windows NT 10.0 (Windows 10 ou 11) et Firefox/133.0.',1,'2026-11-23 15:50:56','2026-11-23 15:50:56'),
(100,NULL,1,'Dans la date d\'une ligne Apache, +0100 signifie une heure de plus que l\'heure UTC.','',1,'C\'est le décalage horaire : +0100 correspond à l\'heure d\'hiver française.',1,'2026-11-23 15:50:56','2026-11-23 15:50:56'),
(101,NULL,1,'Dans une ligne Apache, le champ utilisateur indique qui s\'est connecté avec le formulaire du site.','',0,'Il n\'est rempli qu\'avec l\'authentification intégrée à Apache. Une connexion par un formulaire du site n\'y apparaît pas : on y trouve -.',1,'2026-11-23 15:50:56','2026-11-23 15:50:56'),
(102,NULL,1,'Un User-Agent contenant sqlmap signale un outil de test d\'injection SQL.','',1,'sqlmap est un outil qui teste automatiquement les injections SQL : sa présence dans un log est un signal clair d\'attaque.',1,'2026-11-23 15:50:56','2026-11-23 15:50:56'),
(103,10,1,'Ces lignes montrent une attaque par force brute sur la page de connexion.','',1,'Des centaines de requêtes POST /connexion depuis la même adresse IP, plusieurs par seconde, en pleine nuit et avec un User-Agent de programme.',1,'2026-11-23 15:50:56','2026-11-23 15:50:56'),
(104,10,1,'Le code 302 de la dernière ligne est différent des précédents : la connexion a peut-être réussi.','',1,'Toutes les réponses précédentes étaient des 200 de même taille (la page d\'erreur). Le 302, une redirection, indique probablement une connexion réussie.',1,'2026-11-23 15:50:56','2026-11-23 15:50:56'),
(105,11,1,'Dans ces lignes, %27 correspond à une apostrophe : le pirate teste une injection SQL.','',1,'Une fois décodé, le paramètre devient id=1\' puis id=1\' OR \'1\'=\'1. Le code 500 de la première ligne montre que la requête SQL a planté.',1,'2026-11-23 15:50:56','2026-11-23 15:50:56'),
(106,NULL,1,'Une série rapide de codes 404 sur /.env, /phpmyadmin/ ou /backup.sql correspond au comportement normal d\'un visiteur.','',0,'C\'est le signe d\'un outil qui cherche automatiquement des fichiers sensibles. Un 200 au milieu de ces 404 doit être vérifié.',1,'2026-11-23 15:50:56','2026-11-23 15:50:56'),
(107,NULL,1,'Les requêtes préparées protègent contre l\'injection SQL.','',1,'Dans une requête préparée, les données saisies sont envoyées séparément et ne peuvent jamais être exécutées comme du code SQL.',1,'2026-11-23 15:50:56','2026-11-23 15:50:56'),
(108,NULL,1,'Dans une adresse encodée, %3C correspond au caractère <.','',1,'%3C est le code hexadécimal du caractère <, et %3E celui du caractère >.',1,'2026-11-23 15:50:56','2026-11-23 15:50:56'),
(109,NULL,1,'Dans une adresse encodée, %2F correspond à un espace.','',0,'%2F correspond au caractère /. Un espace s\'écrit %20 ou +.',1,'2026-11-23 15:50:56','2026-11-23 15:50:56'),
(110,NULL,1,'Dans une requête, q=%3Cscript%3E se lit q=<script>.','',1,'Une fois décodé, le paramètre contient une balise script : c\'est une tentative de XSS.',1,'2026-11-23 15:50:56','2026-11-23 15:50:56'),
(111,NULL,1,'Une tentative de XSS se reconnaît uniquement au mot <script>.','',0,'Il faut aussi chercher onerror=, onload=, javascript:, alert( ou document.cookie, sous leur forme normale et encodée.',1,'2026-11-23 15:50:56','2026-11-23 15:50:56'),
(112,11,1,'Le code 500 de la première ligne montre que la requête SQL du site a planté.','',1,'L\'apostrophe ajoutée par le pirate a cassé la requête SQL : c\'est le signe que le site est probablement vulnérable.',1,'2026-11-23 15:50:56','2026-11-23 15:50:56'),
(113,11,1,'Dans la deuxième ligne, la réponse est beaucoup plus grande (48211 octets) : c\'est un signe que l\'injection a peut-être fonctionné.','',1,'La condition toujours vraie fait probablement afficher tous les produits : la page est bien plus grande que d\'habitude.',1,'2026-11-23 15:50:56','2026-11-23 15:50:56'),
(115,NULL,1,'Dans une adresse, ..%2F correspond à ../ et peut servir à lire un fichier hors du dossier du site.','',1,'C\'est l\'attaque par traversée de répertoire : chaque ../ remonte d\'un dossier.',1,'2026-11-23 15:50:56','2026-11-23 15:50:56'),
(116,NULL,1,'Un code 200 sur une requête d\'attaque prouve que l\'attaque a échoué.','',0,'C\'est l\'inverse : un 200 signifie que le serveur a répondu normalement. L\'attaque a peut-être réussi et doit être vérifiée.',1,'2026-11-23 15:50:56','2026-11-23 15:50:56'),
(117,NULL,1,'Bloquer temporairement une adresse après quelques échecs de connexion protège contre la force brute.','',1,'Le pirate ne peut plus essayer des milliers de mots de passe : il est bloqué après quelques tentatives.',1,'2026-11-23 15:50:56','2026-11-23 15:50:56'),
(118,10,1,'Le User-Agent python-requests indique que ces requêtes sont envoyées par un programme.','',1,'python-requests est une bibliothèque Python : ce ne sont pas les requêtes d\'un humain dans un navigateur.',1,'2026-11-23 15:50:56','2026-11-23 15:50:56'),
(119,NULL,1,'Une adresse IP qui envoie beaucoup plus de requêtes que les autres est suspecte.','',1,'C\'est souvent le premier indice d\'une attaque automatisée : force brute ou recherche de fichiers sensibles.',1,'2026-11-23 15:50:56','2026-11-23 15:50:56'),
(120,NULL,1,'Pour analyser une attaque, il suffit de lire le log d\'accès d\'Apache, sans consulter les autres logs.','',0,'Il faut croiser avec le log de l\'application, le log d\'erreurs et le log de la base de données pour comprendre ce qui s\'est réellement passé.',1,'2026-11-23 15:50:56','2026-11-23 15:50:56'),
(121,NULL,1,'Neutraliser le code HTML dans tout ce que le site affiche protège contre le XSS.','',1,'Les caractères < et > sont alors affichés comme du texte au lieu d\'être interprétés : le script du pirate ne s\'exécute pas.',1,'2026-11-23 15:50:56','2026-11-23 15:50:56'),
(122,NULL,1,'Dans un log, une attaque peut apparaître encodée : il faut chercher %3Cscript en plus de <script.','',1,'Les attaques apparaissent très souvent encodées dans les adresses : on cherche donc les mots suspects sous leurs deux formes.',1,'2026-11-23 15:50:56','2026-11-23 15:50:56'),
(128,NULL,1,'Dans une adresse encodée, %20 correspond à un espace.','',1,'%20 est le code de l\'espace. On peut aussi le trouver écrit avec le signe +.',1,'2026-12-07 12:00:00','2026-12-07 12:00:00');
/*!40000 ALTER TABLE `question` ENABLE KEYS */;
UNLOCK TABLES;
/*!50003 SET @saved_cs_client      = @@character_set_client */ ;
/*!50003 SET @saved_cs_results     = @@character_set_results */ ;
/*!50003 SET @saved_col_connection = @@collation_connection */ ;
/*!50003 SET character_set_client  = utf8mb4 */ ;
/*!50003 SET character_set_results = utf8mb4 */ ;
/*!50003 SET collation_connection  = utf8mb4_uca1400_ai_ci */ ;
/*!50003 SET @saved_sql_mode       = @@sql_mode */ ;
/*!50003 SET sql_mode              = 'IGNORE_SPACE,STRICT_TRANS_TABLES,ERROR_FOR_DIVISION_BY_ZERO,NO_AUTO_CREATE_USER,NO_ENGINE_SUBSTITUTION' */ ;
/*!50032 DROP TRIGGER IF EXISTS trig_before_insert_question */;
DELIMITER ;;
/*!50003 CREATE*/ /*!50017 DEFINER=`root`@`localhost`*/ /*!50003 TRIGGER `trig_before_insert_question`
BEFORE INSERT ON `question`
FOR EACH ROW
BEGIN
    DECLARE v_titre_extrait VARCHAR(50);
    DECLARE v_message VARCHAR(128);

    -- Titre de l'extrait s'il est désactivé, NULL sinon
    SET v_titre_extrait = (SELECT `titre` FROM `extrait` WHERE `id` = NEW.`id_extrait` AND `actif` = 0);

    IF NEW.`actif` = 1 AND v_titre_extrait IS NOT NULL THEN
        SET v_message = LEFT(CONCAT('L''extrait « ', v_titre_extrait,
                                   ' » est désactivé : réactivez-le, ou choisissez un autre extrait.'), 128);
        SIGNAL SQLSTATE '45000'
            SET MESSAGE_TEXT = v_message;
    END IF;
END */;;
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
/*!50003 SET sql_mode              = 'IGNORE_SPACE,STRICT_TRANS_TABLES,ERROR_FOR_DIVISION_BY_ZERO,NO_AUTO_CREATE_USER,NO_ENGINE_SUBSTITUTION' */ ;
/*!50032 DROP TRIGGER IF EXISTS trig_before_update_question */;
DELIMITER ;;
/*!50003 CREATE*/ /*!50017 DEFINER=`root`@`localhost`*/ /*!50003 TRIGGER `trig_before_update_question`
BEFORE UPDATE ON `question`
FOR EACH ROW
BEGIN
    DECLARE v_titre_extrait VARCHAR(50);
    DECLARE v_message VARCHAR(128);

    IF NOT (NEW.`id_theme` <=> OLD.`id_theme`)
       AND EXISTS (SELECT 1
                   FROM `quiz_question` qq
                   JOIN `quiz` z ON z.`id` = qq.`id_quiz`
                   WHERE qq.`id_question` = NEW.`id`
                     AND NOT (z.`id_theme` <=> NEW.`id_theme`)) THEN
        SIGNAL SQLSTATE '45000'
            SET MESSAGE_TEXT = 'La question est dans des quiz d''un autre thème : retirez-la de ces quiz avant de changer son thème.';
    END IF;

    -- Titre de l'extrait s'il est désactivé, NULL sinon
    SET v_titre_extrait = (SELECT `titre` FROM `extrait` WHERE `id` = NEW.`id_extrait` AND `actif` = 0);

    IF NEW.`actif` = 1 AND v_titre_extrait IS NOT NULL THEN
        SET v_message = LEFT(CONCAT('L''extrait « ', v_titre_extrait,
                                   ' » est désactivé : réactivez-le, ou choisissez un autre extrait.'), 128);
        SIGNAL SQLSTATE '45000'
            SET MESSAGE_TEXT = v_message;
    END IF;
END */;;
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
/*!50003 SET sql_mode              = 'IGNORE_SPACE,STRICT_TRANS_TABLES,ERROR_FOR_DIVISION_BY_ZERO,NO_AUTO_CREATE_USER,NO_ENGINE_SUBSTITUTION' */ ;
/*!50032 DROP TRIGGER IF EXISTS trig_after_update_question */;
DELIMITER ;;
/*!50003 CREATE*/ /*!50017 DEFINER=`root`@`localhost`*/ /*!50003 TRIGGER `trig_after_update_question`
AFTER UPDATE ON `question`
FOR EACH ROW
BEGIN
    IF OLD.`actif` = 1 AND NEW.`actif` = 0 THEN
        UPDATE `quiz`
        SET `actif` = 0
        WHERE `actif` = 1
          AND `id` IN (SELECT `id_quiz` FROM `quiz_question` WHERE `id_question` = NEW.`id`)
          AND fn_nb_questions_actives(`id`, NULL) < `nb_questions`;
    END IF;
END */;;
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
/*!50003 SET sql_mode              = 'IGNORE_SPACE,STRICT_TRANS_TABLES,ERROR_FOR_DIVISION_BY_ZERO,NO_AUTO_CREATE_USER,NO_ENGINE_SUBSTITUTION' */ ;
/*!50032 DROP TRIGGER IF EXISTS trig_before_delete_question */;
DELIMITER ;;
/*!50003 CREATE*/ /*!50017 DEFINER=`root`@`localhost`*/ /*!50003 TRIGGER `trig_before_delete_question`
BEFORE DELETE ON `question`
FOR EACH ROW
BEGIN
    UPDATE `quiz`
    SET `actif` = 0
    WHERE `actif` = 1
      AND `id` IN (SELECT `id_quiz` FROM `quiz_question` WHERE `id_question` = OLD.`id`)
      AND fn_nb_questions_actives(`id`, OLD.`id`) < `nb_questions`;
END */;;
DELIMITER ;
/*!50003 SET sql_mode              = @saved_sql_mode */ ;
/*!50003 SET character_set_client  = @saved_cs_client */ ;
/*!50003 SET character_set_results = @saved_cs_results */ ;
/*!50003 SET collation_connection  = @saved_col_connection */ ;

--
-- Table structure for table `quiz`
--

DROP TABLE IF EXISTS `quiz`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `quiz` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `id_theme` int(11) NOT NULL,
  `titre` varchar(50) NOT NULL,
  `actif` tinyint(1) NOT NULL DEFAULT 1 COMMENT 'Actif = 1 / Pas actif = 0',
  `nb_questions` int(11) NOT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `uq_quiz_titre` (`titre`),
  KEY `quiz_theme_id_fk` (`id_theme`),
  CONSTRAINT `quiz_theme_id_fk` FOREIGN KEY (`id_theme`) REFERENCES `theme` (`id`),
  CONSTRAINT `check_quiz_actif` CHECK (`actif` in (0,1)),
  CONSTRAINT `check_quiz_nb_questions` CHECK (`nb_questions` between 5 and 20),
  CONSTRAINT `check_quiz_titre` CHECK (char_length(trim(`titre`)) between 14 and 50)
) ENGINE=InnoDB AUTO_INCREMENT=15 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_uca1400_ai_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `quiz`
--

LOCK TABLES `quiz` WRITE;
/*!40000 ALTER TABLE `quiz` DISABLE KEYS */;
INSERT INTO `quiz` VALUES
(1,3,'Qu\'est-ce qu\'un token ?',1,6),
(2,3,'Créer et stocker un token',1,8),
(3,3,'Le JWT : sa structure',1,12),
(4,3,'Le JWT : les pièges et comment s\'en protéger',1,10),
(5,3,'Qu\'est-ce qu\'un token CSRF',1,7),
(6,2,'Qu\'est-ce qu\'une session ?',1,5),
(7,2,'Le cookie de session',1,10),
(8,2,'Vol et fixation de session',1,8),
(9,2,'Bien terminer une session',1,6),
(10,1,'Qu\'est-ce qu\'un log ?',1,8),
(11,1,'Bien écrire un log',1,10),
(12,1,'Lire un log Apache',1,12),
(13,1,'Repérer une attaque dans un log',1,20);
/*!40000 ALTER TABLE `quiz` ENABLE KEYS */;
UNLOCK TABLES;
/*!50003 SET @saved_cs_client      = @@character_set_client */ ;
/*!50003 SET @saved_cs_results     = @@character_set_results */ ;
/*!50003 SET @saved_col_connection = @@collation_connection */ ;
/*!50003 SET character_set_client  = utf8mb4 */ ;
/*!50003 SET character_set_results = utf8mb4 */ ;
/*!50003 SET collation_connection  = utf8mb4_uca1400_ai_ci */ ;
/*!50003 SET @saved_sql_mode       = @@sql_mode */ ;
/*!50003 SET sql_mode              = 'IGNORE_SPACE,STRICT_TRANS_TABLES,ERROR_FOR_DIVISION_BY_ZERO,NO_AUTO_CREATE_USER,NO_ENGINE_SUBSTITUTION' */ ;
/*!50032 DROP TRIGGER IF EXISTS trig_before_insert_quiz */;
DELIMITER ;;
/*!50003 CREATE*/ /*!50017 DEFINER=`root`@`localhost`*/ /*!50003 TRIGGER `trig_before_insert_quiz`
BEFORE INSERT ON `quiz`
FOR EACH ROW
BEGIN
    SET NEW.`actif` = 0;
END */;;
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
/*!50003 SET sql_mode              = 'IGNORE_SPACE,STRICT_TRANS_TABLES,ERROR_FOR_DIVISION_BY_ZERO,NO_AUTO_CREATE_USER,NO_ENGINE_SUBSTITUTION' */ ;
/*!50032 DROP TRIGGER IF EXISTS trig_before_update_quiz */;
DELIMITER ;;
/*!50003 CREATE*/ /*!50017 DEFINER=`root`@`localhost`*/ /*!50003 TRIGGER `trig_before_update_quiz`
BEFORE UPDATE ON `quiz`
FOR EACH ROW
BEGIN
    DECLARE v_nb_liees INT;
    DECLARE v_nb_actives INT;
    DECLARE v_message VARCHAR(128);

    IF NEW.`id_theme` <> OLD.`id_theme`
       AND EXISTS (SELECT 1
                   FROM `quiz_question` qq
                   JOIN `question` q ON q.`id` = qq.`id_question`
                   WHERE qq.`id_quiz` = NEW.`id`
                     AND NOT (q.`id_theme` <=> NEW.`id_theme`)) THEN
        SIGNAL SQLSTATE '45000'
            SET MESSAGE_TEXT = 'Le quiz contient des questions d''un autre thème : retirez-les avant de changer son thème.';
    END IF;

    SELECT COUNT(*) INTO v_nb_liees FROM `quiz_question` WHERE `id_quiz` = NEW.`id`;
    IF v_nb_liees > NEW.`nb_questions` THEN
        SIGNAL SQLSTATE '45000'
            SET MESSAGE_TEXT = 'Le quiz contient plus de questions que le nombre prévu : retirez-en ou augmentez ce nombre.';
    END IF;

    IF NEW.`actif` = 1 THEN
        SET v_nb_actives = fn_nb_questions_actives(NEW.`id`, NULL);
        IF v_nb_actives < NEW.`nb_questions` THEN
            -- Message affiché à la création ou à la réactivation d'un quiz incomplet
            SET v_message = CONCAT('Le quiz n''a que ', v_nb_actives, ' question(s) active(s) sur ', NEW.`nb_questions`,
                                   ' : il reste inactif tant qu''il n''est pas complet.');
            SIGNAL SQLSTATE '45000'
                SET MESSAGE_TEXT = v_message;
        END IF;
    END IF;
END */;;
DELIMITER ;
/*!50003 SET sql_mode              = @saved_sql_mode */ ;
/*!50003 SET character_set_client  = @saved_cs_client */ ;
/*!50003 SET character_set_results = @saved_cs_results */ ;
/*!50003 SET collation_connection  = @saved_col_connection */ ;

--
-- Table structure for table `quiz_question`
--

DROP TABLE IF EXISTS `quiz_question`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `quiz_question` (
  `id_quiz` int(11) NOT NULL,
  `id_question` int(11) NOT NULL,
  PRIMARY KEY (`id_quiz`,`id_question`),
  KEY `quiz_question_question_id_fk` (`id_question`),
  CONSTRAINT `quiz_question_question_id_fk` FOREIGN KEY (`id_question`) REFERENCES `question` (`id`) ON DELETE CASCADE,
  CONSTRAINT `quiz_question_quiz_id_fk` FOREIGN KEY (`id_quiz`) REFERENCES `quiz` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_uca1400_ai_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `quiz_question`
--

LOCK TABLES `quiz_question` WRITE;
/*!40000 ALTER TABLE `quiz_question` DISABLE KEYS */;
INSERT INTO `quiz_question` VALUES
(1,1),
(1,2),
(1,3),
(1,4),
(1,5),
(1,6),
(2,7),
(2,8),
(2,9),
(2,10),
(2,11),
(2,12),
(2,13),
(2,14),
(3,15),
(3,16),
(3,17),
(3,18),
(3,19),
(3,20),
(3,21),
(3,22),
(3,23),
(3,24),
(3,25),
(3,26),
(4,27),
(4,28),
(4,29),
(4,30),
(4,31),
(4,32),
(4,33),
(4,34),
(4,35),
(4,36),
(5,37),
(5,38),
(5,39),
(5,40),
(5,41),
(5,42),
(5,43),
(6,44),
(6,45),
(6,46),
(6,47),
(6,48),
(7,49),
(7,50),
(7,51),
(7,52),
(7,53),
(7,54),
(7,55),
(7,56),
(7,57),
(7,58),
(8,59),
(8,60),
(8,61),
(8,62),
(8,63),
(8,64),
(8,65),
(8,66),
(9,67),
(9,68),
(9,69),
(9,70),
(9,71),
(9,72),
(10,73),
(10,74),
(10,75),
(10,76),
(10,77),
(10,78),
(10,79),
(10,80),
(11,81),
(11,82),
(11,83),
(11,84),
(11,85),
(11,86),
(11,87),
(11,88),
(11,89),
(11,90),
(12,91),
(12,92),
(12,93),
(12,94),
(12,95),
(12,96),
(12,97),
(12,98),
(12,99),
(12,100),
(12,101),
(12,102),
(13,103),
(13,104),
(13,105),
(13,106),
(13,107),
(13,108),
(13,109),
(13,110),
(13,111),
(13,112),
(13,113),
(13,115),
(13,116),
(13,117),
(13,118),
(13,119),
(13,120),
(13,121),
(13,122),
(13,128);
/*!40000 ALTER TABLE `quiz_question` ENABLE KEYS */;
UNLOCK TABLES;
/*!50003 SET @saved_cs_client      = @@character_set_client */ ;
/*!50003 SET @saved_cs_results     = @@character_set_results */ ;
/*!50003 SET @saved_col_connection = @@collation_connection */ ;
/*!50003 SET character_set_client  = utf8mb4 */ ;
/*!50003 SET character_set_results = utf8mb4 */ ;
/*!50003 SET collation_connection  = utf8mb4_uca1400_ai_ci */ ;
/*!50003 SET @saved_sql_mode       = @@sql_mode */ ;
/*!50003 SET sql_mode              = 'IGNORE_SPACE,STRICT_TRANS_TABLES,ERROR_FOR_DIVISION_BY_ZERO,NO_AUTO_CREATE_USER,NO_ENGINE_SUBSTITUTION' */ ;
/*!50032 DROP TRIGGER IF EXISTS trig_before_insert_quiz_question */;
DELIMITER ;;
/*!50003 CREATE*/ /*!50017 DEFINER=`root`@`localhost`*/ /*!50003 TRIGGER `trig_before_insert_quiz_question`
BEFORE INSERT ON `quiz_question`
FOR EACH ROW
BEGIN
    DECLARE v_theme_quiz INT;
    DECLARE v_nb_prevu INT;
    DECLARE v_titre_quiz VARCHAR(50);
    DECLARE v_theme_question INT;
    DECLARE v_message VARCHAR(128);

    SELECT `id_theme`, `nb_questions`, `titre` INTO v_theme_quiz, v_nb_prevu, v_titre_quiz
    FROM `quiz` WHERE `id` = NEW.`id_quiz`;

    SET v_theme_question = (SELECT `id_theme` FROM `question` WHERE `id` = NEW.`id_question`);

    -- <=> compare aussi les NULL : une question sans thème est refusée
    -- (question inexistante : contrôle laissé à la clé étrangère, qui a son propre message)
    IF EXISTS (SELECT 1 FROM `question` WHERE `id` = NEW.`id_question`)
       AND NOT (v_theme_question <=> v_theme_quiz) THEN
        SET v_message = LEFT(CONCAT('Le quiz « ', v_titre_quiz, ' » n''est pas du thème de la question.'), 128);
        SIGNAL SQLSTATE '45000'
            SET MESSAGE_TEXT = v_message;
    END IF;

    IF (SELECT COUNT(*) FROM `quiz_question` WHERE `id_quiz` = NEW.`id_quiz`) >= v_nb_prevu THEN
        SET v_message = LEFT(CONCAT('Le quiz « ', v_titre_quiz, ' » a déjà ses ', v_nb_prevu,
                                   ' questions : retirez-en une avant d''en ajouter.'), 128);
        SIGNAL SQLSTATE '45000'
            SET MESSAGE_TEXT = v_message;
    END IF;
END */;;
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
/*!50003 SET sql_mode              = 'IGNORE_SPACE,STRICT_TRANS_TABLES,ERROR_FOR_DIVISION_BY_ZERO,NO_AUTO_CREATE_USER,NO_ENGINE_SUBSTITUTION' */ ;
/*!50032 DROP TRIGGER IF EXISTS trig_after_delete_quiz_question */;
DELIMITER ;;
/*!50003 CREATE*/ /*!50017 DEFINER=`root`@`localhost`*/ /*!50003 TRIGGER `trig_after_delete_quiz_question`
AFTER DELETE ON `quiz_question`
FOR EACH ROW
BEGIN
    UPDATE `quiz`
    SET `actif` = 0
    WHERE `id` = OLD.`id_quiz`
      AND `actif` = 1
      AND fn_nb_questions_actives(`id`, NULL) < `nb_questions`;
END */;;
DELIMITER ;
/*!50003 SET sql_mode              = @saved_sql_mode */ ;
/*!50003 SET character_set_client  = @saved_cs_client */ ;
/*!50003 SET character_set_results = @saved_cs_results */ ;
/*!50003 SET collation_connection  = @saved_col_connection */ ;

--
-- Table structure for table `reponse`
--

DROP TABLE IF EXISTS `reponse`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `reponse` (
  `id_utilisateur` int(11) NOT NULL,
  `id_question` int(11) NOT NULL,
  `date_reponse` datetime NOT NULL DEFAULT current_timestamp(),
  PRIMARY KEY (`id_utilisateur`,`id_question`),
  KEY `reponse_question_id_fk` (`id_question`),
  CONSTRAINT `reponse_question_id_fk` FOREIGN KEY (`id_question`) REFERENCES `question` (`id`) ON DELETE CASCADE,
  CONSTRAINT `reponse_utilisateurs_id_fk` FOREIGN KEY (`id_utilisateur`) REFERENCES `2026_cyber4all`.`utilisateurs` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_uca1400_ai_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `reponse`
--

LOCK TABLES `reponse` WRITE;
/*!40000 ALTER TABLE `reponse` DISABLE KEYS */;
/*!40000 ALTER TABLE `reponse` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `theme`
--

DROP TABLE IF EXISTS `theme`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `theme` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `nom` varchar(100) NOT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=8 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_uca1400_ai_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `theme`
--

LOCK TABLES `theme` WRITE;
/*!40000 ALTER TABLE `theme` DISABLE KEYS */;
INSERT INTO `theme` VALUES
(1,'Log'),
(2,'Session'),
(3,'Token');
/*!40000 ALTER TABLE `theme` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Dumping routines for database '2026_accestracabilite'
--
/*!50003 SET @saved_sql_mode       = @@sql_mode */ ;
/*!50003 SET sql_mode              = 'IGNORE_SPACE,STRICT_TRANS_TABLES,ERROR_FOR_DIVISION_BY_ZERO,NO_AUTO_CREATE_USER,NO_ENGINE_SUBSTITUTION' */ ;
/*!50003 DROP FUNCTION IF EXISTS `fn_nb_questions_actives` */;
/*!50003 SET @saved_cs_client      = @@character_set_client */ ;
/*!50003 SET @saved_cs_results     = @@character_set_results */ ;
/*!50003 SET @saved_col_connection = @@collation_connection */ ;
/*!50003 SET character_set_client  = utf8mb4 */ ;
/*!50003 SET character_set_results = utf8mb4 */ ;
/*!50003 SET collation_connection  = utf8mb4_uca1400_ai_ci */ ;
DELIMITER ;;
CREATE DEFINER=`root`@`localhost` FUNCTION `fn_nb_questions_actives`(p_id_quiz INT, p_id_question_exclue INT) RETURNS int(11)
    READS SQL DATA
    COMMENT 'Nombre de questions actives d''un quiz, sans la question exclue'
BEGIN
    RETURN (
        SELECT COUNT(*)
        FROM `quiz_question` qq
        JOIN `question` q ON q.`id` = qq.`id_question`
        WHERE qq.`id_quiz` = p_id_quiz
          AND q.`actif` = 1
          AND q.`id` <> IFNULL(p_id_question_exclue, 0)
    );
END ;;
DELIMITER ;
/*!50003 SET sql_mode              = @saved_sql_mode */ ;
/*!50003 SET character_set_client  = @saved_cs_client */ ;
/*!50003 SET character_set_results = @saved_cs_results */ ;
/*!50003 SET collation_connection  = @saved_col_connection */ ;
/*!40103 SET TIME_ZONE=@OLD_TIME_ZONE */;

/*!40101 SET SQL_MODE=@OLD_SQL_MODE */;
/*!40014 SET FOREIGN_KEY_CHECKS=@OLD_FOREIGN_KEY_CHECKS */;
/*!40014 SET UNIQUE_CHECKS=@OLD_UNIQUE_CHECKS */;
/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
/*!40111 SET SQL_NOTES=@OLD_SQL_NOTES */;

-- Dump completed on 2026-12-07 11:41:23
