-- ------------------------------------------------------------------
-- Cyber4All : création du compte MariaDB utilisé par le site
-- ------------------------------------------------------------------
-- À exécuter avec un compte administrateur MariaDB (root par défaut),
-- par exemple dans phpMyAdmin, onglet SQL, sans sélectionner de base.
--
-- Le site n'a besoin que de lire et d'écrire des données :
-- SELECT, INSERT, UPDATE, DELETE sur chacune de ses bases.
-- Il ne crée ni ne modifie aucune table, aucun trigger, aucune fonction.
-- ------------------------------------------------------------------

CREATE USER IF NOT EXISTS 'User@tests1scb!'@'localhost' IDENTIFIED BY '98&7!S10_1scb';

-- Socle : utilisateurs, glossaire, espace communautaire, DICT
GRANT SELECT, INSERT, UPDATE, DELETE ON `2026_cyber4all`.*        TO 'User@tests1scb!'@'localhost';

-- Traçabilité des accès
GRANT SELECT, INSERT, UPDATE, DELETE ON `2026_accestracabilite`.* TO 'User@tests1scb!'@'localhost';

-- Ingénierie sociale
GRANT SELECT, INSERT, UPDATE, DELETE ON `ingesocial_cyber4all`.*  TO 'User@tests1scb!'@'localhost';

-- Flashcards
GRANT SELECT, INSERT, UPDATE, DELETE ON `2026_flashcard`.*        TO 'User@tests1scb!'@'localhost';

-- OWASP Top 10
GRANT SELECT, INSERT, UPDATE, DELETE ON `2026_cyber4all_owasp`.*  TO 'User@tests1scb!'@'localhost';

FLUSH PRIVILEGES;
