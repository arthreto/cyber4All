# CYBER4ALL
![Logo CYBER4ALL](/public/images/logos/cyber4all_nobg_notxt.png)

## 📖 Description
CYBER4ALL est une plateforme éducative dédiée à la cybersécurité, conçue pour démocratiser l'accès aux connaissances en sécurité informatique. Autour d'un glossaire collaboratif, le site réunit plusieurs modules d'apprentissage : traçabilité des accès, DICT, OWASP Top 10, ingénierie sociale et flashcards.

## 🎯 Objectifs

- **Éducation accessible** : rendre la cybersécurité compréhensible pour tous
- **Apprentissage actif** : leçons, quiz et flashcards pour s'entraîner
- **Sensibilisation** : améliorer la culture de la sécurité informatique
- **Ressource de référence** : outil pratique pour professionnels et étudiants

## 🧩 Modules

### 📚 Glossaire et espace communautaire (socle commun)
- Glossaire des termes de la cybersécurité, classés par catégories, avec recherche
- Page d'accueil : carrousel des mots, top des mots les plus votés, liens utiles
- Compte utilisateur : inscription, connexion, gestion du profil
- Espace communautaire : proposer de nouveaux mots-clés (soumis à validation), voter pour les termes les plus utiles, classement des contributeurs
- Signalement de contenu et proposition de liens utiles

### 🔐 Comprendre les accès : traçabilité (Groupe B)
- Leçons sur trois thèmes : **Log**, **Session** et **Token** (mise en forme Markdown, encadrés, blocs de code)
- **Quiz Vrai / Faux** par thème, appuyés sur des extraits réels (JWT, cookies, lignes de log…)
- **Quiz aléatoire** : choix du thème et du nombre de questions, puis correction détaillée
- **Mes erreurs** : liste des questions ratées et mode révision pour les rejouer
- Faux espace d'administration `/admin` servant de piège pour détecter les tentatives d'intrusion

### 🛡️ OWASP Top 10 (Groupe A)
- Présentation des tops OWASP et de leurs menaces, avec les contre-mesures associées
- Navigation entre les différents tops
- Quiz par top OWASP

### 🧠 DICT : Disponibilité, Intégrité, Confidentialité, Traçabilité (Groupe C)
- Explication des concepts de la cybersécurité liés au DICT
- Quiz DICT avec questions, résultats et correction

### 🎭 Ingénierie sociale (Solo D)
- Cours sur les techniques d'ingénierie sociale
- Quiz à indices : retrouver le concept caché parmi plusieurs propositions, puis correction

### 🃏 Flashcards (Solo E)
- Choix d'un thème puis d'un mode
- **Mode entraînement** : apprendre en retournant les cartes
- **Mode exercice** : répondre puis consulter son résultat

### ⚙️ Administration
Espace réservé aux comptes administrateurs :
- **Mots** : gestion du glossaire et validation des propositions de la communauté
- **Utilisateurs** : gestion et suppression des comptes
- **Traçabilité** : leçons, quiz, questions et extraits (ajout, modification, désactivation, suppression)
- **OWASP** : tops, menaces, contre-mesures et quiz
- **DICT** : termes et questions du quiz
- **Flashcards** : thèmes et cartes
- **Ingénierie sociale** : contenus du module
- Modération des signalements

## 🛠️ Technologies
- **PHP 8.1+** avec **CodeIgniter 4.6.3** (architecture MVC, framework fourni dans `system/`)
- **MariaDB**, deux bases :
  - `2026_cyber4all` : utilisateurs, glossaire, espace communautaire et modules des groupes
  - `2026_accestracabilite` : leçons, quiz, questions et extraits du module traçabilité
- HTML / CSS / JavaScript, Font Awesome, EasyMDE (éditeur Markdown de l'administration)

## 🚀 Installation
1. Copier le projet sur un serveur web PHP 8.1+ (par exemple WampServer) avec les extensions `intl` et `mbstring` activées
2. Créer les bases de données et importer les scripts SQL fournis dans la documentation de chaque module
3. Renseigner les connexions aux bases dans `app/Config/Database.php`
4. Adapter `$baseURL` dans `app/Config/App.php` (doit se terminer par `/public/`)

Le détail propre à chaque module se trouve dans son dossier de documentation.

## 📂 Documentation
Le dossier `documentation/` regroupe l'ensemble de la documentation du projet, avec un dossier par module.

## 👥 Public cible

- Professionnels de la cybersécurité
- Étudiants en informatique
- Employés d'entreprises
- Particuliers soucieux de leur sécurité numérique
- Formateurs et enseignants

## 🌐 Accès
Le site est accessible à l'adresse : https://cyber4all.benjaminlorieul.fr/

## 🛡️ Philosophie
CYBER4ALL s'appuie sur la conviction que la cybersécurité ne doit pas être réservée aux experts. En rendant les concepts accessibles et en utilisant un langage clair, le site contribue à élever le niveau général de sécurité informatique.

### 📞 Contact
- Auteur : Benjamin Lorieul
- Site web : benjaminlorieul.fr

"La cybersécurité est l'affaire de tous - CYBER4ALL rend cette expertise accessible à chacun."
