# 02 – Documentation technique du module Quiz DICT (groupe C)

## 1. Environnement

| Élément | Choix |
|---|---|
| Langage | PHP 8.1 minimum |
| Framework | CodeIgniter 4 (architecture MVC) |
| Base de données | MariaDB (relationnelle), base `2026_cyber4all`, port 3307 |
| Compte SQL de l'application | `User@tests1scb!`@`localhost`, droits `SELECT, INSERT, UPDATE, DELETE` sur `2026_cyber4all` uniquement |
| Serveur | Apache (WampServer en local) |
| Front | Vues PHP, CSS dédié, un peu de JavaScript (activation du bouton Valider, confirmation de suppression) |



### Fichiers du groupe C

```
app/
├── Controllers/Controllers_groupe_C/
│   ├── QuizController.php              Accueil du quiz + démarrage
│   ├── QuestionController.php          Question, réponse, correction, résultats
│   ├── DictAdminBaseController.php     Parent des pages admin : contrôle du rôle admin
│   ├── DictConceptAdminController.php  Admin : classement D/I/C/T des termes
│   └── DictQuestionAdminController.php Admin : gestion des questions
├── Models/Model_groupe_C/
│   ├── ModelQuiz.php                   Lecture des questions pour le quiz (dict_quiz)
│   ├── ConceptCyberModel.php           Piliers D/I/C/T d'un terme (conceptcyber)
│   ├── MotCleModel.php                 Termes du glossaire (mot_cle), classés ou non
│   ├── QuestionQuizModel.php           Questions côté admin (dict_quiz)
│   └── QuestionReponseModel.php        Bonnes réponses d'une question (dict_reponse)
└── Views/groupe_c/
    ├── dict/   quiz.php, questionQuiz.php, correctionQuiz.php, resultatQuiz.php
    └── admin/  layoutAdmin.php (gabarit commun), termes.php, questions.php
public/
├── css/groupe_c_css/  quiz.css, admin.css
└── images/quiz/       dict.png, dict_retour.png
documentation/DICT/    Documentation et script SQL
```

## 2. Routes

### Quiz (utilisateurs)

| Méthode | URL | Contrôleur::méthode | Rôle |
|---|---|---|---|
| GET | `/quiz` | `QuizController::AfficherQuiz` | Accueil : les 4 piliers, le nombre de termes par pilier, le choix du nombre de questions |
| POST | `/quiz/start` | `QuizController::Demarrer` | Tire les questions au hasard et démarre le quiz |
| GET | `/quiz/question` | `QuestionController::AfficherQuestion` | Affiche la question en cours, ou les résultats si le quiz est fini |
| POST | `/quiz/question` | `QuestionController::Repondre` | Corrige la réponse et met à jour le score |
| GET | `/quiz/correction` | `QuestionController::AfficherCorrection` | Affiche la correction de la dernière réponse |

### Administration (rôle `admin` obligatoire)

| Méthode | URL | Contrôleur::méthode | Rôle |
|---|---|---|---|
| GET | `/floribondant/DICT` | `DictConceptAdminController::GroupeC_Admin` | Liste des termes classés, recherche, filtre, formulaire |
| POST | `/floribondant/groupe_c/admin/modifier` | `…::GroupeC_Modifier` | Enregistre les cases D/I/C/T d'un terme |
| POST | `/floribondant/groupe_c/admin/ajouter` | `…::GroupeC_Ajouter` | Classe un terme (4 cases à 0) |
| POST | `/floribondant/groupe_c/admin/supprimer` | `…::GroupeC_Supprimer` | Retire un terme du classement |
| GET | `/floribondant/Questions` | `DictQuestionAdminController::GroupeC_Questions` | Liste des questions et formulaire |
| POST | `/floribondant/groupe_c/admin/questions/ajouter` | `…::GroupeC_AjouterQuestion` | Crée une question (sans terme) |
| POST | `/floribondant/groupe_c/admin/questions/modifier` | `…::GroupeC_ModifierQuestion` | Modifie une question et son terme associé |
| POST | `/floribondant/groupe_c/admin/questions/supprimer` | `…::GroupeC_SupprimerQuestion` | Supprime une question et ses bonnes réponses |

Paramètres GET utilisés par les pages admin :
- `?modifier=<id>` ouvre le formulaire de modification ;
- `?creer=1` ouvre le formulaire d'ajout ;
- `?recherche=` et `?concept=` filtrent la liste des termes.

## 3. Base de données

Le module s'appuie sur la table `mot_cle` du glossaire (commune à tous les groupes) et ajoute 3 tables.

```
utilisateurs 1──n mot_cle 1──0..1 conceptcyber
                     │                 │
                     └──────1──n dict_quiz 1──n dict_reponse
```

### `conceptcyber` : piliers D/I/C/T d'un terme

| Colonne | Type | Rôle |
|---|---|---|
| `id` | INT, PK, auto | Identifiant |
| `id_mot_cle` | INT, **UNIQUE**, FK → `mot_cle.id` | Le terme classé (un terme n'est classé qu'une fois) |
| `disponibilite`, `integrite`, `confidentialite`, `tracabilite` | INT(1) | 1 si le terme appartient au pilier, 0 sinon |

### `dict_quiz` : questions du quiz

| Colonne | Type | Rôle |
|---|---|---|
| `id` | INT, PK, auto | Identifiant |
| `id_mot_cle` | INT, NULL possible | Terme concerné. FK vers `mot_cle.id` et vers `conceptcyber.id_mot_cle`, toutes deux `ON DELETE CASCADE` |
| `question` | TEXT | Énoncé (mise en situation) |
| `explication` | TEXT, NULL possible | Explication affichée après la réponse |

### `dict_reponse` : bonnes réponses d'une question

| Colonne | Type | Rôle |
|---|---|---|
| `id_question` | INT, FK → `dict_quiz.id` `ON DELETE CASCADE` | La question |
| `id_concept` | INT | 1 = Disponibilité, 2 = Intégrité, 3 = Confidentialité, 4 = Traçabilité |

La clé primaire est le couple (`id_question`, `id_concept`) : la même bonne réponse ne peut pas être enregistrée deux fois.

### Tables existantes utilisées

- **`mot_cle`** (`id`, `mot`, `definition`, `statut`…) : seuls les termes **publiés** (`statut = 1`) sont proposés dans le quiz et comptés sur l'accueil.
- **`utilisateurs`** (`pseudo`, `role` = `contributeur` ou `admin`) : sert au contrôle d'accès.

### Trigger `before_update_concept_cyber`

C'est un trigger `AFTER UPDATE` sur `conceptcyber` (le nom est hérité d'une première version).

**Ce qu'il fait :** quand les cases d'un terme changent, il supprime les lignes de `dict_reponse` de la question liée, puis recrée une ligne par case à 1. Les bonnes réponses restent donc à jour, même après une modification faite directement en SQL.

**Limite :** il ne traite que la première question du terme (`LIMIT 1`). C'est pour cela que l'application synchronise aussi les réponses côté PHP (voir 5.3).

## 4. Fonctionnement détaillé

### 4.1 Déroulement d'un quiz

1. **`/quiz`** : `AfficherQuiz` compte les termes publiés de chaque pilier (`ConceptCyberModel::compterParPilier`). Un visiteur non connecté voit le choix grisé et un lien vers la connexion.
2. **`POST /quiz/start`** : `Demarrer` fait trois contrôles :
   - l'utilisateur doit être connecté, sinon redirection vers `/connexion` ;
   - la requête doit être un POST ;
   - la durée doit être 5, 10 ou 15 (liste blanche).

   Il tire ensuite les questions au hasard (`ModelQuiz::tirerIds`, uniquement des questions dont le terme est publié), sans dépasser le nombre disponible. L'état du quiz est gardé **en session, côté serveur** :
   `quiz = ['ids' => [...], 'current' => 0, 'score' => 0]`
3. **`GET /quiz/question`** : affiche la question `ids[current]`, le terme, le numéro, la barre de progression et le score.
4. **`POST /quiz/question`** (`Repondre`) : les cases cochées (`reponses[]`, valeurs 1 à 4) sont comparées aux colonnes de `conceptcyber`.
   - La réponse est juste **seulement si les 4 cases correspondent exactement** : une réponse partielle ne rapporte pas de point.
   - Le score et le numéro de question sont mis à jour en session, et la correction est mémorisée dans `session('correction')`.
5. **`GET /quiz/correction`** : indique « juste », « partielle » ou « fausse », colore les cartes et affiche l'explication.
6. Après la dernière question, `AfficherQuestion` affiche **les résultats** : score, pourcentage et message selon le score. Il vide ensuite la session du quiz. Le panneau « Rejouer ↻ » permet de relancer un quiz en rechoisissant le nombre de questions.

> Le client n'envoie jamais le score ni la liste des questions : on ne peut pas les modifier depuis le navigateur.

### 4.2 Administration des termes (`/floribondant/DICT`)

- **Liste :** seuls les termes présents dans `conceptcyber`, triés de A à Z, avec des puces D/I/C/T. Recherche sur le mot (`LIKE`) et filtre par pilier. Le pilier est vérifié contre une liste blanche, car il sert de nom de colonne dans la requête.
- **Modifier :** `ConceptCyberModel::modifierCases()` enregistre les 4 cases puis recalcule les bonnes réponses de **toutes** les questions du terme, dans **une transaction** (tout ou rien). Avant l'enregistrement, le contrôleur vérifie que le terme existe et qu'il est bien classé.
- **Ajouter :** classe un terme du glossaire qui n'est pas encore classé, avec les 4 cases à 0. Le doublon est refusé.
- **Supprimer :** retire le terme du classement. Le terme reste dans le glossaire.

  > ⚠️ À cause de la clé étrangère `ON DELETE CASCADE`, les questions liées à ce terme sont supprimées aussi.

### 4.3 Administration des questions (`/floribondant/Questions`)

- **Créer :** la question est créée **sans terme**, puis ouverte directement en modification. Une question vide ou déjà existante est refusée avec un message.
- **Modifier :** `QuestionQuizModel::modifierQuestion()` enregistre l'énoncé, l'explication et le terme associé, puis appelle `QuestionReponseModel::synchroniser()`. Cette méthode recalcule les bonnes réponses d'après les cases du terme, le tout dans une transaction.
  - Choisir « Aucun terme » enregistre `id_mot_cle = NULL` et supprime les bonnes réponses : la question ne sort plus dans le quiz.
- **Supprimer :** supprime les bonnes réponses puis la question, dans une transaction.

## 5. Sécurité

| Risque | Protection en place |
|---|---|
| Accès aux pages admin | `DictAdminBaseController::initController()` vérifie que l'utilisateur en session a le rôle `admin`. Sinon il renvoie une **404**, ce qui cache même l'existence de la page. Les 8 routes admin héritent de ce contrôle. |
| Quiz sans être connecté | Contrôle côté serveur dans `Demarrer()`. Le grisage du bouton dans la page n'est qu'un affichage. |
| Falsification de requêtes (CSRF) | Filtre `csrf` de CodeIgniter actif sur tous les POST. Le jeton est stocké en session et change après chaque envoi. Un POST sans jeton reçoit une erreur 403. |
| Compte SQL trop puissant | L'application ne se connecte pas avec `root` mais avec `User@tests1scb!`, limité à `SELECT, INSERT, UPDATE, DELETE` sur la seule base `2026_cyber4all`. Il ne peut ni créer, ni modifier, ni supprimer de table, ni accéder aux autres bases. |
| Injection SQL | Requêtes faites avec le Query Builder (requêtes préparées). Le pilier choisi dans le filtre est contrôlé par liste blanche. |
| XSS | Toutes les données affichées passent par `esc()`, y compris dans le JavaScript inline (`esc(..., 'js')`). |
| Données invalides | `$this->validate()` sur chaque formulaire (`required`, `is_natural_no_zero`…), liste blanche sur la durée du quiz, valeurs de cases hors 1 à 4 ignorées. |
| Triche sur le score | Le score et les questions sont stockés uniquement en session côté serveur. |
| Cohérence des données | Transactions dans les modèles, clé UNIQUE sur `conceptcyber.id_mot_cle`, clés étrangères et trigger de synchronisation. |
| Journalisation | Les modifications et les tentatives invalides sont écrites dans `../../../writable/logs` (`log_message`). |


## 6. Comptes de test

| Rôle | Identifiant | Mot de passe |
|---|---|---|
| Administrateur | `DICT_admin` | `Sio@2025MC1.12` |
| Contributeur | `DICT_contributeur` | `Sio@2025MC1.12` |

