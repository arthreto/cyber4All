/*M!999999\- enable the sandbox mode */ 
-- MariaDB dump 10.19-11.4.9-MariaDB, for Win64 (AMD64)
--
-- Host: 127.0.0.1    Database: 2026_cyber4all_owasp
-- ------------------------------------------------------
-- Server version	11.4.9-MariaDB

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
-- Table structure for table `bonne_reponse`
--

DROP TABLE IF EXISTS `bonne_reponse`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `bonne_reponse` (
  `question_id` int(11) NOT NULL,
  `proposition_id` int(11) NOT NULL,
  PRIMARY KEY (`question_id`,`proposition_id`),
  KEY `proposition_id` (`proposition_id`),
  CONSTRAINT `proposition_id` FOREIGN KEY (`proposition_id`) REFERENCES `proposition` (`id_prop`) ON DELETE CASCADE ON UPDATE CASCADE,
  CONSTRAINT `question_id` FOREIGN KEY (`question_id`) REFERENCES `question` (`id_ques`) ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_uca1400_ai_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `bonne_reponse`
--

LOCK TABLES `bonne_reponse` WRITE;
/*!40000 ALTER TABLE `bonne_reponse` DISABLE KEYS */;
INSERT INTO `bonne_reponse` VALUES
(1,1),
(2,5),
(3,9),
(5,13),
(6,16),
(7,18),
(9,20),
(8,22),
(4,25),
(4,26),
(10,27),
(11,28),
(12,29),
(13,30),
(14,31),
(15,32),
(16,33),
(17,34),
(18,35),
(19,36),
(20,37);
/*!40000 ALTER TABLE `bonne_reponse` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `contre_mesure`
--

DROP TABLE IF EXISTS `contre_mesure`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `contre_mesure` (
  `id_cm` int(11) NOT NULL AUTO_INCREMENT,
  `desc_cm` text DEFAULT NULL COMMENT 'Description de la contre menace.',
  `menace_id` int(11) NOT NULL COMMENT 'Clé étrangère pointant vers idMenace.',
  `prog_cm` text DEFAULT NULL,
  PRIMARY KEY (`id_cm`),
  KEY `menace_id` (`menace_id`),
  CONSTRAINT `menace_id` FOREIGN KEY (`menace_id`) REFERENCES `menace` (`id_menace`) ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=22 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_uca1400_ai_ci COMMENT='cm=ContreMesure';
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `contre_mesure`
--

LOCK TABLES `contre_mesure` WRITE;
/*!40000 ALTER TABLE `contre_mesure` DISABLE KEYS */;
INSERT INTO `contre_mesure` VALUES
(1,'Refuser par défaut et vérifier les droits côté serveur à chaque requête.',1,'<?php\n// La politique est évaluée côté serveur pour chaque action et chaque objet.\nif (!$politique->autorise($utilisateur, $action, $objet)) {\n    http_response_code(403);\n    exit;\n}\n// Effectuer ici uniquement l’action autorisée.'),
(2,'Durcir les configurations, supprimer l\'inutile, automatiser et auditer.',2,'<?php\n// Configuration de production : erreurs non affichées, mais journalisées.\nini_set(\'display_errors\', \'0\');\nini_set(\'log_errors\', \'1\');\n// Désactiver les services inutiles et auditer la configuration côté serveur.'),
(3,'Inventorier les dépendances, vérifier leur intégrité et les mettre à jour.',3,'<?php\n// À exécuter dans la CI, pas dans une page accessible aux visiteurs.\npassthru(\'composer audit --locked --no-interaction\', $statut);\nif ($statut !== 0) {\n    throw new RuntimeException(\'Audit des dépendances en échec\');\n}\n// Inventorier et mettre à jour les dépendances, puis vérifier le fichier lock.'),
(4,'Chiffrer en transit (TLS) et au repos, algorithmes modernes, hachage des mots de passe.',4,'<?php\n// La clé est fournie par un gestionnaire de secrets ; ne pas la coder en dur.\n$nonce = random_bytes(SODIUM_CRYPTO_SECRETBOX_NONCEBYTES);\n$chiffre = sodium_crypto_secretbox($donneesSensibles, $nonce, $cle);\n// Conserver le nonce avec le texte chiffré et imposer TLS côté serveur.\n$hash = password_hash($motDePasse, PASSWORD_DEFAULT);'),
(5,'Requêtes préparées, validation et échappement des entrées.',5,'<?php\n$stmt = $pdo->prepare(\'SELECT nom FROM utilisateur WHERE id = :id\');\n$stmt->execute([\'id\' => (int) $id]);\n$nom = $stmt->fetchColumn();\nif ($nom !== false) {\n    echo htmlspecialchars($nom, ENT_QUOTES | ENT_SUBSTITUTE, \'UTF-8\');\n}'),
(6,'Modélisation des menaces et conception sécurisée dès le départ.',6,'<?php\n// Exemple de règles établies lors de la modélisation des menaces.\n$regles = [\n    \'acces\' => \'Vérifier identité et autorisation sur chaque objet\',\n    \'donnees\' => \'Limiter et protéger les données sensibles\',\n    \'echec\' => \'Refuser par défaut et journaliser les événements\',\n];\n// Traduire ces règles en contrôles et tests dès la conception.'),
(7,'Authentification multifacteur, politique de mots de passe, sessions sécurisées.',7,'<?php\n// $utilisateur vient de la base ; $mfa vérifie le second facteur.\nif (!password_verify($motDePasse, $utilisateur[\'hash\']) || !$mfa->verifie($utilisateur, $code)) {\n    http_response_code(401);\n    exit;\n}\nsession_set_cookie_params([\'secure\' => true, \'httponly\' => true, \'samesite\' => \'Lax\']);\nsession_start();\nsession_regenerate_id(true);\n$_SESSION[\'utilisateur_id\'] = $utilisateur[\'id\'];'),
(8,'Signatures numériques et contrôle d\'intégrité.',8,'<?php\n// La clé publique de confiance est configurée hors des données reçues.\nif (!sodium_crypto_sign_verify_detached($signature, $contenu, $clePublique)) {\n    throw new RuntimeException(\'Signature invalide\');\n}\n// Utiliser le contenu seulement après vérification de sa signature.'),
(9,'Journaliser les événements de sécurité et superviser avec des alertes.',9,'<?php\n// Ne pas journaliser de mot de passe, de jeton ou de données sensibles.\nerror_log(\'Echec authentification, utilisateur_id=\' . (int) $utilisateurId);\n// Configurer une supervision qui alerte sur les échecs répétés.'),
(10,'Gérer toutes les exceptions, échouer de façon sûre, ne pas exposer de détails techniques.',10,'<?php\ntry {\n    $service->executer();\n} catch (Throwable $erreur) {\n    error_log(\'Echec du traitement\');\n    http_response_code(500);\n    echo \'Une erreur est survenue.\';\n    exit;\n}'),
(11,'Vérifier à chaque requête que l\'utilisateur est propriétaire de l\'objet.',11,'<?php\n// Vérifier l’identité avant cette requête et utiliser son ID côté serveur.\n$stmt = $pdo->prepare(\'SELECT id, total FROM commandes WHERE id = :id AND utilisateur_id = :utilisateur_id\');\n$stmt->execute([\'id\' => (int) $id, \'utilisateur_id\' => $_SESSION[\'utilisateur_id\']]);\n$commande = $stmt->fetch(PDO::FETCH_ASSOC);\nif ($commande === false) {\n    http_response_code(404);\n    exit;\n}\necho json_encode($commande);'),
(12,'Jetons sécurisés, limitation des tentatives, authentification multifacteur.',12,'<?php\n// Limiteur partagé et vérificateur de jeton fournis par des composants éprouvés.\nif (!$limiteur->accepte($identifiantClient)) {\n    http_response_code(429);\n    exit;\n}\n// Le vérificateur impose signature, algorithme autorisé, émetteur et expiration.\n$identite = $verificateurJeton->verifie($jeton);\nif ($identite === null) {\n    http_response_code(401);\n    exit;\n}'),
(13,'Renvoyer et accepter uniquement les champs autorisés (liste blanche).',13,'<?php\n// Identité vérifiée côté serveur ; seuls les champs autorisés sont modifiés.\n$prenom = trim($donnees[\'prenom\'] ?? \'\');\nif ($prenom === \'\' || mb_strlen($prenom) > 100) {\n    http_response_code(400);\n    exit;\n}\n$stmt = $pdo->prepare(\'UPDATE utilisateur SET prenom = :prenom WHERE id = :id\');\n$stmt->execute([\'prenom\' => $prenom, \'id\' => $_SESSION[\'utilisateur_id\']]);\n// Ne jamais fusionner tous les champs reçus dans l’objet utilisateur.'),
(14,'Limitation de débit (rate limiting) et quotas.',14,'<?php\n// Le limiteur partagé applique un quota atomique par client.\nif (!$limiteur->accepte($identifiantClient)) {\n    http_response_code(429);\n    exit;\n}\n// Limiter aussi taille des requêtes, pagination, durée et ressources serveur.'),
(15,'Contrôle des rôles sur chaque endpoint, refus par défaut.',15,'<?php\n// L’identité est vérifiée avant de vérifier le droit sur cette fonction.\nif (!$permissions->autorise($utilisateur, \'administrer_utilisateurs\')) {\n    http_response_code(403);\n    exit;\n}\n$serviceAdmin->executer();'),
(16,'Limiter et détecter les abus, ajouter des contrôles anti-bot.',16,'<?php\n// Appliquer des contrôles côté serveur sur le flux métier sensible.\nif (!$quotaMetier->accepte($utilisateurId, \'achat\') || !$antiBot->verifie($requete)) {\n    http_response_code(429);\n    exit;\n}\n// Le quota doit être atomique et adapté au métier ; surveiller les abus.'),
(17,'Valider les URL, liste blanche des destinations, isoler le réseau.',17,'<?php\n// Le client choisit une clé, jamais une URL libre.\n$destinations = [\'statut\' => \'https://api.example.org/status\'];\nif (!isset($destinations[$service])) {\n    http_response_code(400);\n    exit;\n}\n$curl = curl_init($destinations[$service]);\ncurl_setopt_array($curl, [CURLOPT_RETURNTRANSFER => true, CURLOPT_FOLLOWLOCATION => false, CURLOPT_TIMEOUT => 5]);\n$reponse = curl_exec($curl);\nif ($reponse === false) {\n    throw new RuntimeException(\'Service distant indisponible\');\n}\n// Restreindre aussi les destinations réseau au niveau infrastructure.'),
(18,'Configuration durcie (CORS restrictif, en-têtes de sécurité) et revue régulière.',18,'<?php\n$originesAutorisees = [\'https://application.example.org\'];\n$origine = $_SERVER[\'HTTP_ORIGIN\'] ?? \'\';\nheader(\'Vary: Origin\');\nif (in_array($origine, $originesAutorisees, true)) {\n    header(\'Access-Control-Allow-Origin: \' . $origine);\n}\nheader(\'X-Content-Type-Options: nosniff\');\nheader(\'Content-Security-Policy: default-src \' . chr(39) . \'self\' . chr(39));\nini_set(\'display_errors\', \'0\');'),
(19,'Documenter toutes les API et versions, retirer celles qui sont obsolètes.',19,'<?php\n// Maintenir cet inventaire avec les propriétaires et dates de retrait.\n$versions = [\n    \'v1\' => [\'statut\' => \'active\', \'proprietaire\' => \'equipe API\'],\n    \'v0\' => [\'statut\' => \'retiree\', \'proprietaire\' => \'equipe API\'],\n];\nif (!isset($versions[$version]) || $versions[$version][\'statut\'] !== \'active\') {\n    http_response_code(404);\n    exit;\n}\n// Retirer aussi les routes obsolètes du serveur et de la documentation active.'),
(20,'Valider les réponses reçues et exiger TLS.',20,'<?php\n// Client configuré pour vérifier TLS et appeler seulement un service approuvé.\n$reponse = $clientApi->get(\'https://api.example.org/statut\');\nif ($reponse->getStatusCode() !== 200) {\n    throw new RuntimeException(\'Réponse distante invalide\');\n}\n$donnees = json_decode($reponse->getBody(), true, 512, JSON_THROW_ON_ERROR);\nif (!$validateurSchema->valide($donnees)) {\n    throw new RuntimeException(\'Format de réponse invalide\');\n}\n// Traiter les données comme non fiables même après validation.'),
(21,'Vérifier que l’utilisateur est propriétaire de l’objet avant toute suppression.',11,'<?php\n// Vérifier aussi la propriété pour les opérations de suppression.\n$stmt = $pdo->prepare(\'DELETE FROM commandes WHERE id = :id AND utilisateur_id = :utilisateur_id\');\n$stmt->execute([\'id\' => (int) $id, \'utilisateur_id\' => $_SESSION[\'utilisateur_id\']]);\nif ($stmt->rowCount() === 0) {\n    http_response_code(404);\n    exit;\n}\nhttp_response_code(204);');
/*!40000 ALTER TABLE `contre_mesure` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `menace`
--

DROP TABLE IF EXISTS `menace`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `menace` (
  `id_menace` int(11) NOT NULL,
  `desc_menace` text DEFAULT NULL COMMENT 'Description de la menace.',
  `nom_menace` varchar(50) DEFAULT NULL,
  `prog_menace` text DEFAULT NULL COMMENT 'Exemple code illustratif.',
  `tops_id` varchar(4) DEFAULT NULL,
  PRIMARY KEY (`id_menace`),
  KEY `tops_id` (`tops_id`),
  CONSTRAINT `menace_ibfk_1` FOREIGN KEY (`tops_id`) REFERENCES `tops` (`id_top`) ON DELETE SET NULL ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_uca1400_ai_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `menace`
--

LOCK TABLES `menace` WRITE;
/*!40000 ALTER TABLE `menace` DISABLE KEYS */;
INSERT INTO `menace` VALUES
(1,'Un utilisateur accède à des données ou actions qui ne lui sont pas autorisées.','Contrôle d\'accès défaillant',NULL,'WEB'),
(2,'Paramètres par défaut, services inutiles, messages d\'erreur trop verbeux.','Mauvaise configuration de sécurité',NULL,'WEB'),
(3,'Dépendances, outils de build ou mises à jour vulnérables ou malveillantes.','Chaîne d\'approvisionnement logicielle compromise',NULL,'WEB'),
(4,'Données sensibles mal chiffrées ou algorithmes faibles.','Défaillances cryptographiques',NULL,'WEB'),
(5,'Des données non fiables sont interprétées comme du code (SQL, commandes, XSS).','Injection',NULL,'WEB'),
(6,'Failles dues à l\'architecture et non au code.','Conception non sécurisée',NULL,'WEB'),
(7,'Mots de passe faibles, sessions mal gérées, pas de limite d\'essais.','Défaillances d\'authentification',NULL,'WEB'),
(8,'Mises à jour ou données acceptées sans vérification.','Défaillances d\'intégrité des logiciels et données',NULL,'WEB'),
(9,'Attaques non détectées faute de logs ou d\'alertes.','Défaillances de journalisation et d\'alerte',NULL,'WEB'),
(10,'Erreurs et cas anormaux mal gérés, provoquant plantages ou fuites d\'informations.','Mauvaise gestion des conditions exceptionnelles',NULL,'WEB'),
(11,'En anglais : Broken Object Level Authorization (BOLA). Un utilisateur connecté accède aux données d\'un autre utilisateur simplement en changeant un numéro dans sa requête.\n \nImagine un hôtel. Ta carte d\'accès ouvre la chambre 204. Si tu essaies la porte 205 et qu\'elle s\'ouvre aussi, c\'est que la serrure vérifie seulement que ta carte est valide, pas que la chambre est la tienne. C\'est exactement ce problème : le site te reconnaît (tu es connecté), mais quand tu demandes une donnée précise (une commande, une facture, un profil), il ne vérifie pas qu\'elle t\'appartient.\n \nComment l\'attaque se déroule : Marie se connecte et consulte sa commande. Son navigateur envoie GET /api/commandes/1042. Elle remarque le numéro 1042, puis le modifie en 1043, à la main ou avec un petit script qui essaie tous les numéros. Le serveur répond avec la commande de quelqu\'un d\'autre, car il a vérifié que Marie est connectée, mais pas que la commande 1043 est la sienne.\n \nL\'identifiant (ID) peut se cacher à plusieurs endroits : dans l\'adresse (/commandes/1042), dans les paramètres (?id=1042), dans les en-têtes de la requête ou dans les données envoyées. Sa forme importe peu : un nombre, un UUID (identifiant de 128 bits, souvent écrit en 36 caractères) ou un texte se modifient aussi facilement.\n \nPourquoi c\'est si courant : un serveur d\'API ne retient pas tout sur le client. Il se base sur ce que le client lui envoie, dont l\'ID, pour décider quoi renvoyer. Si le développeur oublie la vérification, rien ne bloque la demande, et il suffit de lire la réponse pour savoir si l\'attaque a marché.\n \nConséquences : fuite de données (lecture d\'informations d\'autres utilisateurs), modification (changer l\'adresse de livraison de quelqu\'un d\'autre), suppression (effacer les documents d\'un autre utilisateur) et, dans certains cas, prise de contrôle complète d\'un compte.\n \nExemples réels : sur une plateforme de boutiques en ligne, un attaquant remplace le nom de la boutique dans l\'adresse /shops/{nomBoutique}/revenue_data.json et lit les ventes de milliers de commerçants. Pour une voiture connectée, l\'API ne vérifie pas que le numéro de série (VIN) appartient au conducteur : l\'attaquant pilote la voiture d\'un autre. Pour un stockage de documents, sans vérification, on peut supprimer le document de n\'importe quel utilisateur.  ','Accéder aux données des autres utilisateurs\n','<?php\nsession_start();   // l\'utilisateur est bien connecté...\n \n// Appel : /commande.php?id=1042\n$id = $_GET[\'id\'];\n \n$stmt = $pdo->prepare(\'SELECT * FROM commandes WHERE id = :id\');\n$stmt->execute([\'id\' => $id]);\n \n// ...mais on renvoie la commande SANS vérifier qu\'elle lui appartient\necho json_encode($stmt->fetch());\n','API'),
(12,'En anglais : Broken Authentication. L\'authentification est la porte d\'entrée d\'un site : c\'est le moment où l\'on prouve qui on est, en général avec un identifiant et un mot de passe. Quand cette porte est mal protégée, un attaquant peut se faire passer pour un autre utilisateur et prendre le contrôle de son compte.\n \nImagine le digicode d\'un immeuble. Si le code est 1234, si on peut l\'essayer 10 000 fois sans qu\'aucune alarme ne se déclenche, ou si le code est écrit sur la porte, n\'importe qui entre. Et une fois à l\'intérieur, l\'attaquant est pris pour un habitant : le système ne sait presque plus faire la différence entre lui et le vrai utilisateur.\n \nPourquoi cette porte est si ciblée : la page de connexion est ouverte à tout le monde, et les outils pour l\'attaquer sont faciles à trouver. De plus, beaucoup de développeurs sous-estiment la difficulté de bien faire une authentification, donc les erreurs sont fréquentes.\n \nUne API est vulnérable si elle :\n- accepte le « credential stuffing » : l\'attaquant essaie en masse des couples identifiant / mot de passe volés sur d\'autres sites ;\n- laisse essayer des mots de passe sans limite, sans captcha ni verrouillage du compte (attaque par force brute) ;\n- accepte des mots de passe faibles ;\n- envoie des informations sensibles (mot de passe, jeton de connexion) dans l\'adresse (URL) ;\n- permet de changer son adresse e-mail, son mot de passe ou une autre information sensible sans redemander le mot de passe ;\n- accepte des jetons de connexion falsifiés : après la connexion, le serveur remet à l\'utilisateur un « badge » numérique (le jeton) que celui-ci présente à chaque requête. Si le serveur ne vérifie pas que ce badge est authentique, un attaquant peut en fabriquer un faux, ou en modifier un vrai pour se faire passer pour quelqu\'un d\'autre (par exemple un administrateur) ;\n- accepte des jetons JWT sans signature : un JWT est un jeton protégé par une signature, un peu comme un cachet de cire qui prouve que le badge vient bien du serveur et n\'a pas été modifié. Certains jetons annoncent eux-mêmes « je n\'ai pas de signature » (alg : none). Si le serveur les accepte, n\'importe qui peut écrire son propre jeton, sans cachet, et être cru ;\n- accepte des jetons périmés : un jeton doit avoir une date d\'expiration, comme un ticket de métro valable quelques minutes. Si le serveur ne la vérifie pas, un jeton volé reste utilisable pour toujours, même des mois plus tard ;\n- stocke les mots de passe en clair, non chiffrés ou avec un hash trop faible ;\n- utilise des clés de chiffrement faibles.\nLa fonction « mot de passe oublié » fait partie de l\'authentification et doit être protégée de la même façon que la connexion.\n \nExemple 1, la force brute qui contourne la limite : un site limite la connexion à 3 essais par minute. Mais son API (GraphQL) permet d\'envoyer plusieurs demandes dans une seule requête. L\'attaquant envoie donc en une fois des centaines de mots de passe (password, 123456, qwerty...) pour le compte de sa victime. Le site ne compte qu\'une requête, et la limite ne sert à rien.\n \nExemple 2, le changement d\'e-mail sans mot de passe : pour changer l\'adresse e-mail d\'un compte, l\'API demande seulement le jeton de connexion, pas le mot de passe. Un attaquant qui réussit à voler ce jeton (par exemple sur un Wi-Fi public) change l\'e-mail de la victime, lance « mot de passe oublié », reçoit le lien de réinitialisation et prend définitivement le compte.\n \nConséquences : contrôle total des comptes des autres utilisateurs, lecture de leurs données personnelles, actions sensibles faites en leur nom.\n','Authentification défaillante','<?php\n// POST /api/login   corps JSON : {\"login\":\"marie\",\"mdp\":\"azerty\"}\n$donnees = json_decode(file_get_contents(\'php://input\'), true);\n\n// Faille 1 : mot de passe stocké en clair et comparé tel quel\n$stmt = $pdo->prepare(\'SELECT * FROM utilisateur WHERE login = :login AND mot_de_passe = :mdp\');\n$stmt->execute([\'login\' => $donnees[\'login\'], \'mdp\' => $donnees[\'mdp\']]);\n$user = $stmt->fetch();\n\nif (!$user) {\n    http_response_code(401);   // Faille 2 : aucune limite d\'essais, on peut réessayer à l\'infini\n    exit;\n}\n\n// Faille 3 : le jeton est simplement le login encodé, donc prévisible\necho json_encode([\'token\' => base64_encode($user[\'login\'])]);\n\n\n// GET /api/profil   en-tête : Authorization: Bearer <jeton>\n$jeton = str_replace(\'Bearer \', \'\', getallheaders()[\'Authorization\'] ?? \'\');\n\n// Faille 4 : on fait confiance au jeton sans le vérifier\n$login = base64_decode($jeton);\n// Un attaquant écrit base64(\'admin\') et se fait passer pour l\'administrateur\n','API'),
(13,'En anglais : Broken Object Property Level Authorization. Une API peut laisser un utilisateur voir ou modifier des informations qui ne devraient pas être à sa portée, à l\'intérieur d\'un objet auquel il a pourtant le droit d\'accéder.\n \nQuelques mots pour bien comprendre : un objet est une donnée que l\'API range sous un identifiant (un profil, une commande, une vidéo...). Une propriété est une information à l\'intérieur de cet objet, comme une case d\'une fiche. Pour un profil utilisateur, les propriétés sont par exemple le nom, le prénom, le mot de passe et le rôle. Dans une base de données, un objet correspond à une ligne d\'une table, et une propriété à une colonne.\n \nImagine un guichet d\'administration. Tu as le droit de consulter ta fiche, mais certaines cases sont confidentielles (par exemple les notes internes). Le guichetier, pressé, te donne la photocopie du dossier complet, cases confidentielles comprises : c\'est la première faille. Autre cas : tu as le droit de corriger la case « adresse ». Tu ajoutes au stylo une case « statut : directeur » sur ton formulaire, et le guichetier recopie tout, sans regarder : c\'est la deuxième faille.\n \nCette menace a donc deux visages :\n- en lecture, l\'API renvoie trop de propriétés (on parlait avant d\'« exposition excessive de données ») ;\n- en écriture, l\'API laisse modifier des propriétés qui devraient être réservées (on parlait avant d\'« affectation de masse », ou mass assignment).\n \nÀ ne pas confondre avec le risque API1 : dans API1, on accède à un objet qui n\'est pas à nous. Ici, on a bien le droit d\'accéder à l\'objet, mais pas à toutes ses propriétés.\n \nUne API est vulnérable si :\n- un point d\'accès renvoie des propriétés sensibles que l\'utilisateur ne devrait pas pouvoir lire (mot de passe, rôle, position, prix interne...) ;\n- un point d\'accès laisse l\'utilisateur modifier, ajouter ou supprimer la valeur d\'une propriété sensible qui ne devrait pas lui être accessible (rôle, prix, statut...).\n \nPourquoi c\'est si courant : beaucoup d\'API renvoient simplement « tout l\'objet », c\'est plus rapide à écrire. Pour l\'écriture, certaines bibliothèques copient automatiquement tout ce que le client envoie dans l\'objet. Il suffit alors de regarder les réponses de l\'API pour repérer les informations sensibles, et d\'ajouter un champ à une requête pour tester s\'il est accepté.\n \nExemple 1, l\'application de rencontre : un utilisateur clique sur « signaler » pour dénoncer un autre profil. L\'API répond en renvoyant le profil complet de la personne signalée, avec son nom complet et sa dernière position. N\'importe qui peut donc signaler quelqu\'un pour obtenir ces informations privées.\n \nExemple 2, la location d\'appartements : un hôte valide une réservation en envoyant {\"approved\": true, \"comment\": \"Check-in après 15h\"}. Il ajoute un champ de son invention : \"total_stay_price\": \"1 000 000 $\". L\'API ne vérifie pas que l\'hôte a le droit de toucher à ce champ, et le voyageur est facturé un prix absurde.\n \nExemple 3, le réseau social de vidéos : une vidéo a été bloquée par la modération, mais l\'utilisateur peut encore modifier sa description. Il envoie {\"description\": \"une vidéo drôle de chats\", \"blocked\": false}. L\'API accepte le champ « blocked », et la vidéo est débloquée par son propriétaire.\n \nConséquences : fuite de données, perte ou corruption de données, élévation de privilèges (devenir administrateur) et, dans certains cas, prise de contrôle partielle ou totale d\'un compte.\nréinitialisation et prend définitivement le compte.\n \nConséquences : contrôle total des comptes des autres utilisateurs, lecture de leurs données personnelles, actions sensibles faites en leur nom.\n','Autorisation défaillante au niveau des propriétés','<?php\n// GET /api/profil/marie\n$stmt = $pdo->prepare(\'SELECT * FROM utilisateur WHERE login = :login\');\n$stmt->execute([\'login\' => $login]);\n \n// Faille 1 : on renvoie TOUT l\'objet : mot_de_passe (hash), role, employe_id...\necho json_encode($stmt->fetch(PDO::FETCH_ASSOC));\n \n \n// PUT /api/profil   en-tête : Authorization: Bearer <jeton>\n// corps JSON légitime : {\"prenom\":\"Marie\"}\n// corps JSON malveillant : {\"prenom\":\"Marie\",\"role\":\"admin\"}\n$donnees = json_decode(file_get_contents(\'php://input\'), true);\n$login   = utilisateur_du_jeton();\n \n$stmt = $pdo->prepare(\'SELECT * FROM utilisateur WHERE login = :login\');\n$stmt->execute([\'login\' => $login]);\n$user = $stmt->fetch(PDO::FETCH_ASSOC);\n \n// Faille 2 : on fusionne TOUT ce que le client envoie dans l\'objet\n$user = array_merge($user, $donnees);\n \n$stmt = $pdo->prepare(\'UPDATE utilisateur SET nom = :nom, prenom = :prenom, role = :role WHERE login = :login\');\n$stmt->execute([\n    \'nom\'    => $user[\'nom\'],\n    \'prenom\' => $user[\'prenom\'],\n    \'role\'   => $user[\'role\'],     // l\'attaquant a changé son rôle en admin\n    \'login\'  => $login,\n]);\n','API'),
(14,'Pas de limite sur les requêtes, la taille ou la mémoire, ce qui permet le déni de service.','Consommation de ressources sans restriction','<?php\n// GET /api/profil/marie\n$stmt = $pdo->prepare(\'SELECT * FROM utilisateur WHERE login = :login\');\n$stmt->execute([\'login\' => $login]);\n\n// Faille 1 : on renvoie TOUT l\'objet : mot_de_passe (hash), role, employe_id...\necho json_encode($stmt->fetch(PDO::FETCH_ASSOC));\n\n// PUT /api/profil en-tête : Authorization: Bearer <jeton>\n// corps JSON légitime : {\"prenom\":\"Marie\"}\n// corps JSON malveillant : {\"prenom\":\"Marie\",\"role\":\"admin\"}\n$donnees = json_decode(file_get_contents(\'php://input\'), true);\n$login = utilisateur_du_jeton();\n\n$stmt = $pdo->prepare(\'SELECT * FROM utilisateur WHERE login = :login\');\n$stmt->execute([\'login\' => $login]);\n$user = $stmt->fetch(PDO::FETCH_ASSOC);\n\n// Faille 2 : on fusionne TOUT ce que le client envoie dans l\'objet\n$user = array_merge($user, $donnees);\n\n$stmt = $pdo->prepare(\'UPDATE utilisateur SET nom = :nom, prenom = :prenom, role = :role WHERE login = :login\');\n$stmt->execute([\n    \'nom\' => $user[\'nom\'],\n    \'prenom\' => $user[\'prenom\'],\n    \'role\' => $user[\'role\'], // l\'attaquant a changé son rôle en admin\n    \'login\' => $login,\n]);\n?>\n','API'),
(15,'Accès à des fonctions d\'administration par un simple utilisateur.','Autorisation défaillante au niveau des fonctions',NULL,'API'),
(16,'Abus automatisé d\'un processus légitime (achats en masse, inscriptions).','Accès sans restriction aux flux métiers sensibles',NULL,'API'),
(17,'Le serveur est poussé à appeler une URL choisie par l\'attaquant.','Falsification de requête côté serveur (SSRF)',NULL,'API'),
(18,'CORS permissif, en-têtes manquants, erreurs trop détaillées.','Mauvaise configuration de sécurité',NULL,'API'),
(19,'Anciennes versions ou endpoints oubliés toujours exposés.','Mauvaise gestion de l\'inventaire',NULL,'API'),
(20,'Faire confiance aveuglément aux données d\'API tierces.','Consommation non sécurisée d\'API',NULL,'API');
/*!40000 ALTER TABLE `menace` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `proposition`
--

DROP TABLE IF EXISTS `proposition`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `proposition` (
  `id_prop` int(11) NOT NULL AUTO_INCREMENT,
  `libelle_prop` varchar(200) NOT NULL,
  PRIMARY KEY (`id_prop`)
) ENGINE=InnoDB AUTO_INCREMENT=47 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_uca1400_ai_ci COMMENT='Prop=Proposition';
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `proposition`
--

LOCK TABLES `proposition` WRITE;
/*!40000 ALTER TABLE `proposition` DISABLE KEYS */;
INSERT INTO `proposition` VALUES
(1,'Vérifier l’autorisation côté serveur à chaque requête et refuser par défaut.'),
(2,'Masquer les actions privilégiées dans l’interface au lieu de vérifier l’autorisation côté serveur.'),
(3,'Remplacer les contrôles de propriété par des identifiants d’objet longs et imprévisibles.'),
(4,'Accorder des rôles étendus pour réduire les erreurs d’autorisation.'),
(5,'Sécuriser la configuration par défaut, désactiver les services inutilisés et vérifier régulièrement les paramètres.'),
(6,'Laisser le mode debug activé en production pour diagnostiquer plus facilement les pannes.'),
(7,'Autoriser toute origine CORS et l’envoi d’identifiants pour simplifier l’intégration web.'),
(8,'Conserver les comptes par défaut et les services inutilisés activés jusqu’à leur utilisation.'),
(9,'Inventorier les dépendances, vérifier l’intégrité des paquets et appliquer les mises à jour de sécurité.'),
(10,'Considérer un paquet sûr uniquement parce qu’il est largement utilisé.'),
(11,'Verrouiller les versions des dépendances sans vérifier leur intégrité.'),
(12,'Télécharger les paquets depuis un miroir non vérifié si le registre principal est lent.'),
(13,'Utiliser des requêtes paramétrées et valider les entrées côté serveur.'),
(14,'Échapper quelques caractères puis concaténer les entrées utilisateur dans des requêtes SQL.'),
(15,'Valider les entrées uniquement dans le navigateur et faire confiance aux valeurs côté serveur.'),
(16,'Modéliser les menaces et définir les exigences de sécurité avant le développement.'),
(17,'Ajouter les exigences de sécurité après la mise en production, une fois les abus signalés.'),
(18,'Utiliser la MFA, une politique d’identifiants robuste et une gestion sécurisée des sessions.'),
(19,'Stocker les mots de passe avec MD5 et un sel fixe.'),
(20,'Journaliser les événements de sécurité et déclencher des alertes sans enregistrer de secrets.'),
(21,'Désactiver la journalisation de sécurité pour réduire l’espace de stockage.'),
(22,'Vérifier les signatures ou les hachages des artefacts logiciels avant le déploiement.'),
(23,'Faire confiance à la somme de contrôle publiée par la même source que le paquet.'),
(24,'Ignorer la vérification des signatures pour les artefacts internes de compilation.'),
(25,'Chiffrer les données sensibles en transit avec TLS et au repos avec des algorithmes modernes.'),
(26,'Hacher les mots de passe avec Argon2id ; ne jamais les stocker en clair ni utiliser de chiffrement réversible.'),
(27,'Échouer de manière sûre, renvoyer des erreurs génériques au client et conserver les détails de diagnostic dans des journaux protégés.'),
(28,'Vérifier l’appartenance de chaque objet à l’utilisateur authentifié ou ses droits d’accès à chaque requête.'),
(29,'Utiliser des jetons à courte durée de vie et validés, appliquer la MFA si nécessaire et limiter le débit des tentatives de connexion.'),
(30,'Définir une liste des propriétés lisibles et modifiables, puis rejeter les champs non autorisés.'),
(31,'Appliquer des limites de débit et des quotas par client, ainsi que des limites de taille des requêtes et de durée.'),
(32,'Vérifier les rôles et les autorisations à chaque point d’accès ; refuser par défaut.'),
(33,'Appliquer des limites de transaction par utilisateur et détecter les activités automatisées ou anormales.'),
(34,'Autoriser uniquement les destinations approuvées, bloquer les plages réseau privées et restreindre le trafic sortant.'),
(35,'Restreindre CORS, configurer des en-têtes de sécurité et désactiver le mode debug et les paramètres par défaut.'),
(36,'Tenir un inventaire des API et de leurs versions, puis retirer les points d’accès obsolètes.'),
(37,'Valider les réponses des services tiers selon un schéma et exiger TLS.'),
(38,'Réutiliser des jetons Bearer à longue durée de vie, sans expiration, rotation ni révocation.'),
(39,'Considérer une authentification réussie comme une autorisation suffisante pour tous les points d’accès.'),
(40,'Limiter uniquement les requêtes de connexion et laisser sans restriction les opérations API coûteuses.'),
(41,'Accepter tous les champs du corps de requête et les affecter directement au modèle de données.'),
(42,'Faire confiance à une URL de destination interne parce qu’elle est accessible depuis le serveur de l’application.'),
(43,'Considérer une réponse amont sûre dès lors que son certificat HTTPS est valide.'),
(44,'Retirer les points d’accès obsolètes de la documentation sans les désactiver.');
/*!40000 ALTER TABLE `proposition` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `question`
--

DROP TABLE IF EXISTS `question`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `question` (
  `id_ques` int(11) NOT NULL AUTO_INCREMENT,
  `libelle_ques` varchar(50) NOT NULL,
  `menace_id` int(11) DEFAULT NULL,
  PRIMARY KEY (`id_ques`),
  KEY `id_menace` (`menace_id`),
  CONSTRAINT `id_menace` FOREIGN KEY (`menace_id`) REFERENCES `menace` (`id_menace`) ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=24 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_uca1400_ai_ci COMMENT='ques=question';
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `question`
--

LOCK TABLES `question` WRITE;
/*!40000 ALTER TABLE `question` DISABLE KEYS */;
INSERT INTO `question` VALUES
(1,'Comment appliquer le contrôle d’accès ?',1),
(2,'Comment durcir la configuration de sécurité ?',2),
(3,'Comment sécuriser les dépendances logicielles ?',3),
(4,'Quelles 2 mesures protègent les données ?',4),
(5,'Comment prévenir les attaques par injection ?',5),
(6,'Comment intégrer la sécurité dès la conception ?',6),
(7,'Comment sécuriser l’authentification ?',7),
(8,'Comment vérifier l’intégrité du logiciel ?',8),
(9,'Comment surveiller les événements de sécurité ?',9),
(10,'Comment gérer les erreurs inattendues ?',10),
(11,'Comment prévenir le BOLA ?',11),
(12,'Comment renforcer l’authentification d’une API ?',12),
(13,'Comment autoriser les propriétés d’une API ?',13),
(14,'Comment limiter les ressources d’une API ?',14),
(15,'Comment autoriser les fonctions d’une API ?',15),
(16,'Comment protéger les parcours métier sensibles ?',16),
(17,'Comment atténuer le SSRF ?',17),
(18,'Comment sécuriser la configuration d’une API ?',18),
(19,'Comment gérer les versions d’une API ?',19),
(20,'Comment valider les réponses d’une API tierce ?',20);
/*!40000 ALTER TABLE `question` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `tops`
--

DROP TABLE IF EXISTS `tops`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `tops` (
  `nom_top` varchar(12) DEFAULT NULL,
  `edition_top` varchar(12) DEFAULT NULL,
  `libelle_top` text DEFAULT NULL,
  `id_top` varchar(4) NOT NULL,
  PRIMARY KEY (`id_top`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_uca1400_ai_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `tops`
--

LOCK TABLES `tops` WRITE;
/*!40000 ALTER TABLE `tops` DISABLE KEYS */;
INSERT INTO `tops` VALUES
('API','2023','Les dix risques de sécurité les plus critiques pour les API','API'),
('WEB','2025','Les dix risques de sécurité les plus critiques pour les applications web.','WEB');
/*!40000 ALTER TABLE `tops` ENABLE KEYS */;
UNLOCK TABLES;
/*!40103 SET TIME_ZONE=@OLD_TIME_ZONE */;

/*!40101 SET SQL_MODE=@OLD_SQL_MODE */;
/*!40014 SET FOREIGN_KEY_CHECKS=@OLD_FOREIGN_KEY_CHECKS */;
/*!40014 SET UNIQUE_CHECKS=@OLD_UNIQUE_CHECKS */;
/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
/*M!100616 SET NOTE_VERBOSITY=@OLD_NOTE_VERBOSITY */;

-- Dump completed on 2026-12-07 16:29:59
