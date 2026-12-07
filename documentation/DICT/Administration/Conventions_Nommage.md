# 03 – Conventions de nommage

Ce document décrit les règles suivies par le groupe C. Elles complètent les conventions communes du projet, données dans le `../../../README.md` du dépôt.

---

## 1. Base de données

| Élément | Règle | Exemples |
|---|---|---|
| Tables | minuscules, `snake_case`, au singulier. Préfixe **`dict_`** pour les tables propres au quiz | `dict_quiz`, `dict_reponse`, `conceptcyber`, `mot_cle` |
| Colonnes | minuscules, `snake_case`, mots entiers et sans accents | `id_mot_cle`, `explication`, `confidentialite` |
| Clé primaire | `id`, entier auto-incrémenté. Pour une table d'association, clé composée | `dict_quiz.id`, (`id_question`, `id_concept`) |
| Clé étrangère (colonne) | `id_` + nom de la table visée | `id_mot_cle` → `mot_cle.id`, `id_question` → `dict_quiz.id` |
| Contrainte de clé étrangère | `fk_<table>_<cible>` ou `<table>_<cible>_id_fk` | `fk_quiz_conceptcyber`, `fk_reponse_question`, `conceptcyber_mot_cle_id_fk` |
| Contrainte d'unicité | `uq_<table>_<colonne>` | `uq_conceptcyber_mot` |
| Trigger | `<moment>_<action>_<table>` | `before_update_concept_cyber` |
| Booléens | `INT(1)` ou `TINYINT(1)` : `1` = oui, `0` = non | `disponibilite`, `integrite`… |
| Commentaires | chaque colonne non évidente a un `COMMENT` qui explique ses valeurs | `id_concept` : « 1 = DISPONIBILITE, 2 = INTEGRITE… » |
| Encodage | `utf8mb4`, moteur `InnoDB` (nécessaire pour les clés étrangères et les transactions) | – |

**Correspondance des piliers**, la même partout (base, modèles, vues) :

| id_concept | Colonne de `conceptcyber` | Lettre |
|---|---|---|
| 1 | `disponibilite` | D |
| 2 | `integrite` | I |
| 3 | `confidentialite` | C |
| 4 | `tracabilite` | T |

## 2. Code PHP (CodeIgniter 4)

| Élément | Règle | Exemples |
|---|---|---|
| Dossiers du groupe | suffixe `_groupe_C` pour les classes, `groupe_c` pour les vues | `Controllers/Controllers_groupe_C`, `Views/groupe_c` |
| Namespace | suit le dossier (PSR-4) | `App\Controllers\Controllers_groupe_C` |
| Contrôleurs | `PascalCase` + suffixe `Controller`. Préfixe `Dict` pour l'admin | `QuizController`, `DictConceptAdminController` |
| Contrôleur parent abstrait | suffixe `BaseController` | `DictAdminBaseController` |
| Modèles | `PascalCase` + suffixe `Model`, nommés d'après la table | `ConceptCyberModel`, `QuestionReponseModel` |
| Méthodes du quiz | verbe d'action en `PascalCase` | `AfficherQuiz()`, `Demarrer()`, `Repondre()` |
| Méthodes admin (actions des routes) | préfixe `GroupeC_` + verbe, pour les distinguer de celles des autres groupes | `GroupeC_Modifier()`, `GroupeC_AjouterQuestion()` |
| Méthodes des modèles | `camelCase`, verbe en tête | `compterParPilier()`, `modifierCases()`, `synchroniser()` |
| Variables | `camelCase`, en français, explicites | `$idMot`, `$questionExistante`, `$valeurs` |
| Constantes de classe | `MAJUSCULES_SNAKE` | `CATEGORIES`, `REGLES_ID_MOT`, `ID_CONCEPTS` |
| Typage | types des paramètres et des retours déclarés | `public function estClasse(int $idMot): bool` |
| Commentaires | en français. En-tête « QUI FAIT QUOI » dans chaque contrôleur, PHPDoc sur les méthodes | – |

> **Écart assumé :** les actions du quiz et de l'admin sont en `PascalCase` (`AfficherQuiz`, `GroupeC_Modifier`) alors que le README demande du `camelCase` pour les méthodes. Ce choix date du début du projet et a été gardé partout pour rester cohérent dans le module.

## 3. Routes et URL

| Élément | Règle | Exemples |
|---|---|---|
| Quiz | groupe `quiz`, mots simples en minuscules | `/quiz`, `/quiz/start`, `/quiz/question`, `/quiz/correction` |
| Admin (pages) | sous l'espace admin commun `floribondant/` | `/floribondant/DICT`, `/floribondant/Questions` |
| Admin (actions POST) | `floribondant/groupe_c/admin/<action>` | `.../groupe_c/admin/modifier`, `.../questions/supprimer` |
| Paramètres GET | mots français en minuscules | `?modifier=12`, `?creer=1`, `?recherche=`, `?concept=` |

> ⚠️ Les URL sont sensibles à la casse sur un serveur Linux. Une redirection doit reprendre exactement la casse de la route (`Questions` avec un Q majuscule).

## 4. Vues, CSS et JavaScript

| Élément | Règle | Exemples |
|---|---|---|
| Fichiers de vue | `camelCase`, nom de l'écran | `questionQuiz.php`, `correctionQuiz.php`, `layoutAdmin.php` |
| Formulaires | helpers CodeIgniter (`form_open`, `form_radio`…) : le jeton CSRF est ajouté automatiquement | – |
| Fichiers CSS | un fichier par espace, dans `../../../public/css/groupe_c_css` | `quiz.css`, `admin.css` |
| Classes CSS | `kebab-case`, modificateurs façon BEM (`--`) | `.carte-question`, `.msg-ok`, `.duree--verrouillee` |
| Champs de formulaire | noms des colonnes de la base | `id_mot_cle`, `question`, `explication`, `reponses[]` |


