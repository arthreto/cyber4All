# Recette fonctionnelle OWASP

Document autonome consacré aux fonctionnalités OWASP de Cyber4All. Il rassemble des vérifications du code et des parcours à réaliser dans le navigateur selon le rôle de l’utilisateur.

## Périmètre et méthode

- Les résultats déjà inscrits correspondent aux vérifications de code et aux tests isolés exécutés le 7 décembre 2026 ; les champs marqués « À compléter après l’essai » sont à remplir après un test dans le navigateur.
- Effectuer les essais de création, modification ou suppression uniquement avec des comptes et des éléments de test prévus à cet effet.
- `Conforme` signifie que le résultat attendu a été observé ; `Non conforme` signale un écart observé ; `Non exécuté` indique que le parcours n’a pas été validé.

## 1. Visiteur déconnecté

| ID | Vérification du code | Précondition | Etape(s) | Résultat attendu | Résultat observé / Conforme |
|---|---|---|---|---|---|
| OWASP-PUB-01 | Consultation de la fiche du glossaire OWASP en visiteur déconnecté. | Être déconnecté du site. | Ouvrir le glossaire, sélectionner « OWASP Top 10 », puis vérifier la fiche et faire défiler la page. | La fiche s’affiche sans connexion avec le titre, la date de publication, les catégories, la définition et l’explication. Le contenu reste lisible en faisant défiler la page. | **Conforme** |
| OWASP-PUB-02 | Vérifier le refus d’accès au quiz sans session authentifiée. | Être déconnecté du site et connaître l’URL d’un quiz OWASP, par exemple `/top10/quiz/api`. | Dans une fenêtre, ouvrir directement l’URL du quiz sans se connecter. Vérifier que le quiz ne s’affiche pas et qu’aucune question ni réponse n’est visible. | L’accès au quiz est refusé (HTTP `404` selon le contrôle actuel) et son contenu n’est pas exposé. | **Conforme** (renvoi la page d'erreur prévu) |
| OWASP-PUB-03 | Vérifier les vues publiques des tops, des détails et la navigation entre tops. | être déconnecté du site ; les tops WEB et API doivent être accessibles | 1. Ouvrir le site dans une fenêtre privée. 2. Accéder au top WEB et vérifier que la liste des menaces s’affiche. 3. Ouvrir une menace et vérifier sa fiche détail. 4. Utiliser le lien de navigation vers le top API. 5. Vérifier que le top API s’affiche, puis revenir au top WEB. 6. Ouvrir une menace et vérifier sa fiche détail aussi. 7. Utiliser le lien de navigation vers le top WEB| La liste du top WEB s’affiche. J’ai ouvert une menace et consulté sa fiche, puis je suis passé au top API, j'ai consulté une menace de ce top aussi et je suis revenu au top WEB. Les pages et les liens fonctionnent correctement, sans erreur. | **Conforme** |
| OWASP-PUB-04 | Vérifier qu’un visiteur déconnecté ne peut pas accéder à la page admin OWASP. | Être déconnecté du site et connaître l’URL de l’administration OWASP. |
Dans une fenêtre, saisir directement l’URL de l’administration. | L’accès est refusé ; aucune page ni donnée réservée à l’administration n’est affichée. | L’accès est refusé ; aucune page ni donnée réservée à l’administration n’est affichée. |

## 2. Utilisateur connecté : accès supplémentaire du contributeur

Ces essais se font dans le navigateur, sans consulter directement la base de données. Utilise des comptes de test dont le rôle est connu. Complète la dernière colonne après chaque essai ; si une erreur s’affiche, note son texte et l’URL, puis indique « Non conforme ».

| ID | Test à réaliser | Précondition | Étape(s) | Résultat attendu | Résultat observé / Conforme |
|---|---|---|---|---|---|
| OWASP-CON-02 | Ouvrir le quiz WEB en tant que contributeur. | Être connecté avec un compte dont le rôle est `contributeur`. | Ouvrir le top WEB, puis choisir le lien ou bouton qui mène à son quiz. Vérifier que la page charge et que les questions et choix de réponses sont visibles. | Le quiz WEB est accessible au contributeur et affiche les questions avec leurs choix, sans révéler les bonnes réponses avant l’envoi. | À compléter après l’essai. |
| OWASP-CON-03 | Ouvrir le quiz API en tant que contributeur. | Être connecté avec un compte dont le rôle est `contributeur`. | Ouvrir le top API, puis choisir le lien ou bouton qui mène à son quiz. Vérifier que la page charge et que les questions et choix de réponses sont visibles. | Le quiz API est accessible au contributeur et affiche les questions avec leurs choix, sans révéler les bonnes réponses avant l’envoi. | À compléter après l’essai. |
| OWASP-CON-04 | Répondre et soumettre une tentative de quiz. | Être connecté en tant que contributeur et avoir pu ouvrir un quiz WEB ou API. | Sélectionner une réponse pour chaque question, puis envoyer le formulaire une seule fois. Relever le résultat affiché. | La soumission aboutit sans erreur et présente un résultat correspondant aux réponses envoyées. | À compléter après l’essai. |
| OWASP-CON-05 | Vérifier le traitement d’une soumission incomplète. | Être connecté en tant que contributeur et avoir pu ouvrir un quiz. | Ouvrir un nouveau quiz, laisser au moins une question sans réponse, puis soumettre une seule fois. | Le formulaire est traité sans erreur inattendue ; le résultat indique correctement les réponses manquantes ou le site demande de compléter le quiz. | À compléter après l’essai. |

## 3. Administrateur et permissions

| ID | Vérification du code | Résultat attendu | Résultat observé / Conforme |
|---|---|---|---|
| OWASP-ADM-01 | Demander anonymement les espaces d’administration OWASP testés. | Les contrôleurs ou filtres refusent l’accès sans rôle administrateur. | **Conforme pour le refus** — les requêtes anonymes testées renvoient HTTP `404`. |
| OWASP-ADM-02 | Charger les routes OWASP d’administration avec `php spark routes`. | Les routes d’administration sont enregistrées avec leurs filtres déclarés. | **Conforme** — chargement réussi ; les routes listées affichent le filtre CSRF configuré. |
| OWASP-ADM-03 | Exécuter `php tests\quiz_admin_models.php`. | Les filtres et tris sont déterministes ; le retrait d’une association vise uniquement l’élément demandé. | **Conforme** — `Quiz admin models OK`, code de sortie `0` ; le retrait ciblé est vérifié avec un double de test. |
| OWASP-ADM-04 | Tester avec une session administrateur les écrans et formulaires d’administration. | Les contrôles d’accès, validations, retours d’erreur et parcours des formulaires fonctionnent de bout en bout. | **Non exécuté** — aucun parcours authentifié n’a été lancé dans cette campagne code-only. |

## Vérifications automatisées exécutées

Les quatre scripts de test OWASP ont tous réussi avec le code de sortie `0` :

- `php tests\quiz_access.php` — contrôle des rôles et de l’accès au quiz.
- `php tests\quiz_answers.php` — validation et correction des réponses.
- `php tests\quiz_attempts.php` — gestion des tentatives et des jetons.
- `php tests\quiz_admin_models.php` — recherche, tri et retrait ciblé d’une association avec un double de test.
- `php spark routes` — chargement de l’application et de ses routes.

Ces tests isolés vérifient des composants du code ; ils ne remplacent pas les parcours complets avec session authentifiée.

## Anomalie de code à corriger

L’inspection de `OwaspQuizController::getQuiz()` révèle un défaut susceptible de bloquer le quiz : `$postees` et `$questions` sont utilisés avant initialisation dans la branche POST, et le chemin GET ne retourne pas la vue du quiz. Le parcours HTTP authentifié n’a pas été exécuté ; les scénarios concernés ne sont donc pas validés.

## Bilan

Les quatre scripts isolés OWASP et le chargement des routes ont réussi. Les contrôles d’accès anonymes testés ont refusé l’accès comme attendu. Le parcours complet du quiz contributeur et les écrans/formulaires authentifiés d’administration restent à valider ; le défaut relevé dans `OwaspQuizController::getQuiz()` doit être corrigé avant de qualifier le parcours quiz de conforme.