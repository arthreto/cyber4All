# Recette fonctionnelle – Branche Groupe-B (Espace compréhension SIO)

CYBER4ALL – BTS SIO SLAM – 23/11/2026, mise à jour le 30/11/2026

Ce document complète la recette fonctionnelle principale (tests 1 à 193 de ce document-là ; les tests ci-dessous ont leur propre numérotation, de 1 à 209). Il couvre ce que la branche **Groupe-B** ajoute par rapport à `main` :
- connexion, inscription et page « Mon compte » ;
- sécurité de la session ;
- leçons par thème ;
- quiz Vrai / Faux, quiz aléatoire et « Mes erreurs » (réservés aux utilisateurs connectés) ;
- Espace Traçabilité côté admin : questions, quiz, leçons, extraits, images, modal « Nouvelle question » et page des utilisateurs.

**Comment les tests ont été faits.** Tous les tests ont été exécutés sur l'environnement local (WAMP, `http://localhost/cyber4All/public`), de trois façons :
- dans le navigateur, pour l'affichage et le JavaScript ;
- par requêtes HTTP (curl / fetch), pour la validation côté serveur, les valeurs falsifiées et les cookies ;
- avec trois profils : visiteur, contributeur et administrateur.

**Précondition commune** (sauf mention contraire) : application accessible et données disponibles.

**Mise à jour du 30/11/2026.** Les quiz ont changé d'adresse : `/quiz/…` est devenu `/quiz-tracabilite/…` (l'ancienne adresse renvoie une 404) et ils sont maintenant réservés aux utilisateurs connectés. Les tests 15 à 34 ont été exécutés sur les anciennes adresses ; le code de la partie et de la correction n'a pas changé, les adresses ont été mises à jour ci-dessous. Les nouveaux tests couvrent le quiz aléatoire, « Mes erreurs », la mise en forme des leçons et les dernières corrections de l'administration.

**Exécution du 30/11/2026.** Tests faits avec un compte administrateur et un compte contributeur créé pour l'occasion, par requêtes HTTP (curl) et rendu des pages dans Chrome sans interface. Les éléments créés pour les tests (préfixe « QA ») ont été supprimés ensuite, et les erreurs d'origine du compte administrateur remises.

**Contre-recette du 30/11/2026 (après corrections).** Les 7 tests non conformes ont été rejoués après les corrections, avec un compte administrateur et un compte contributeur créé pour l'occasion, par requêtes HTTP (curl). Trois tests ont été ajoutés (79 à 81). Le blocage de connexion a été testé avec des identifiants inexistants, pour ne bloquer aucun vrai compte.

**Corrections des remarques du 30/11/2026.** Cinq remarques ont été corrigées (accès refusé, journal d'erreurs, extraits, images remplacées, suppression d'un utilisateur) et les tests concernés rejoués ; neuf tests ont été ajoutés (209, 153, 199, 124 et 131 à 135). Les éléments créés pour ces tests (comptes, question, extrait, images, signalement « QA ») ont été supprimés ensuite.

**Correction du test 47 (30/11/2026).** Les réponses des quiz sont maintenant liées à l'identifiant de leur question. Les tests 47, 24, 31 et 50 ont été rejoués ; un test a été ajouté (38).

## Bilan

| | Nombre |
|---|---|
| Tests exécutés | 207 |
| Conformes | 207 |
| Non conformes | 0 |
| Non exécutés | 2 (44 : pas de données adaptées ; 59 : affichage JavaScript à vérifier à la main) |

### Non-conformités à corriger

Aucune.

### Corrigé depuis le 23/11/2026

| Test / remarque | Correction |
|---|---|
| 47 – Réponses lues par position | Chaque réponse est envoyée sous l'identifiant de sa question (`reponses[idQuestion]` dans `app/Views/quiz/quiz.php`) et `QuizController::corriger()` la lit avec cet identifiant. Une question retirée entre l'affichage et l'envoi (supprimée par l'admin, identifiant falsifié) ne décale plus les autres ; la correction reste rangée par position pour l'affichage. Une réponse falsifiée sous forme de tableau est comptée comme absente. |
| 31, 50 – Rafraîchir le résultat d'un quiz | Post/Redirect/Get : le résultat est gardé en session, puis redirection (303) vers l'adresse du quiz avec `?resultat=1`. Rafraîchir réaffiche le résultat ; « Recommencer » et « Nouveau tirage » (adresse sans `?resultat=1`) lancent une nouvelle partie. |
| 78 – Rafraîchir après la connexion d'un contributeur | Redirection (303) vers `/compte` après la connexion. Même correction pour l'inscription (test 81). |
| 77 – Limite de tentatives de connexion | Blocage de 15 minutes après 3 échecs pour un même identifiant ou 9 échecs depuis une même adresse IP, sans modification de la base : les compteurs sont dans le cache de CodeIgniter (`writable/cache/`). Le message d'erreur indique le nombre d'essais restants. Les noms des compteurs sont des empreintes HMAC-SHA256 avec une clé secrète (`writable/connexion.key`, créée automatiquement, non versionnée) : on ne peut pas retrouver l'identifiant ou l'IP à partir du cache. |
| 129 – Pseudo dans la liste des utilisateurs | Le pseudo est affiché sans lien, tant que la page de modification d'un utilisateur n'existe pas. |
| 130 – Recherche dans les utilisateurs | Formulaire de recherche propre à la page, envoyé à `/floribondant/utilisateurs`, puis redirection vers `?recherche=…` (rafraîchir ne renvoie pas le formulaire). Les boutons « Ajouter un mot » et « Demandes de validations » ont été retirés de la page. |
| Accès refusé (tests 73, 123, 76) | `/compte` sans être connecté redirige vers `/connexion` (302) au lieu d'une 404, comme les quiz. |
| Journal d'erreurs (test 209) | Les traces de débogage de niveau « error » sont retirées : `ThemeModel::getAllThemes()` (`contact` et le nombre de thèmes, plus une requête inutile) et `AccueilController` (liste des thèmes en JSON). Plus aucune ligne « error » au chargement des pages. |
| Extraits (test 153) | La colonne « Questions » ne compte plus que les questions actives (`question.actif = 1` dans la jointure de `ExtraitModel::getExtraitsAdmin()`). |
| Images remplacées (tests 198, 199) | Quand l'image d'une question est remplacée ou retirée, l'ancien fichier est supprimé de `public/images/questions/` après l'enregistrement, s'il n'est utilisé par aucune autre question. |
| Suppression d'un utilisateur (tests 131 à 135) | Nouvelle route `POST floribondant/utilisateurs/supprimer`. Le clic sur la corbeille ouvre la fenêtre de confirmation du navigateur (« Supprimer l'utilisateur « … » ? Cette action est irréversible. »). Refusée pour son propre compte, pour un compte administrateur (corbeille masquée) et pour un compte lié à des contenus (mots écrits ou archivés, signalements, demandes traitées, leçons), avec la liste de ces contenus. Les votes, demandes de mots et erreurs de quiz de l'utilisateur sont supprimés avec lui. |
| 207 – Cohérence des quiz | Les deux quiz signalés ont été corrigés : tous les quiz actifs ont exactement leur nombre de questions, toutes actives. Le seul quiz incomplet (« Le JWT : sa structure », 11 / 12) est bien désactivé. |
| Valeur codée en dur `id_quiz = 3` | Champ retiré de `app/Views/quiz/quiz.php`. |
| Fichiers `writable/debugbar/*.json` versionnés | Plus aucun fichier versionné (`writable/*` est dans le `.gitignore`). |
| Suppression par lien GET (tests 147, 157, 172, 185) | Toujours refusée, mais les routes `…/supprimer/{id}` sont maintenant déclarées en POST uniquement : un GET renvoie une 404 au lieu d'une redirection. |
| Page de connexion | Un « ?> » parasite s'affichait sous le formulaire ; il a été retiré. |

## Tableau de recette

### Leçons (visiteur)

| ID | Fonctionnalité / Cas de test | Résultat attendu | Résultat obtenu | Observations |
|---|---|---|---|---|
| 1 | `/theme/1` sans numéro de leçon | Redirection vers la 1ʳᵉ leçon | Conforme | 302 vers `/theme/1/1` (rejoué le 30/11) |
| 2 | Affichage d'une leçon | Thème, titre, auteur, date de mise à jour, contenu | Conforme | |
| 3 | Numéro de leçon hors bornes (`/theme/1/99`, `/theme/1/0`) | Page introuvable | Conforme | 404 (rejoué le 30/11) |
| 4 | Thème inexistant ou non numérique (`/theme/999`, `/theme/abc`) | Page introuvable | Conforme | 404 (rejoué le 30/11) |
| 5 | Lien « Leçon suivante » | Ouvre la leçon n+1 du même thème | Conforme | |
| 6 | Rendu Markdown (titres, gras, tableau) | Mise en forme HTML | Conforme | Rendu dans le navigateur (marked) |
| 7 | Contenu malveillant (`<script>`, `<img onerror>`, lien `javascript:`) | Neutralisé, aucun script exécuté | Conforme | DOMPurify retire les trois |
| 8 | Leçon désactivée | N'apparaît plus côté public | Conforme | |
| 9 | Encadrés `> **Info** :`, `**Astuce**`, `**Attention**`, `**Danger**` | Chaque encadré a sa couleur et son icône | Conforme | Leçon « QA » créée pour le test : bleu, vert, orange, rouge, chacun avec son icône |
| 10 | Bloc de code ` ```bash ` et ` ```php ` | Coloration syntaxique, étiquette du langage ; aspect « terminal » pour `bash` | Conforme | Étiquettes BASH et PHP ; trois pastilles sur le bloc `bash` |
| 11 | Bloc de code sans langage | Affiché sans erreur, sans étiquette | Conforme | |
| 12 | Leçon de deux thèmes différents | Chaque thème a sa couleur (titres, puces, tableaux) | Conforme | Tokens en vert, Logs en bleu-violet |
| 13 | Contenu malveillant dans un encadré ou un bloc de code (`> **Info** : <img src=x onerror=alert(1)>`) | Neutralisé, aucun script exécuté | Conforme | `onerror` retiré de l'image, `<script>` affiché en texte dans le bloc de code, lien `javascript:` sans adresse ; titre de la page inchangé |

### Quiz Vrai / Faux (utilisateur connecté)

| ID | Fonctionnalité / Cas de test | Résultat attendu | Résultat obtenu | Observations |
|---|---|---|---|---|
| 14 | Visiteur sur `/quiz-tracabilite`, `/quiz-tracabilite/1/1` | Redirection vers la connexion | Conforme | 302 vers `/connexion` (30/11) |
| 15 | `/quiz-tracabilite` sans thème | Quiz du premier thème | Conforme | |
| 16 | Thème inexistant (`/quiz-tracabilite/999`) | Page introuvable | Conforme | 404 |
| 17 | Quiz inexistant (`/quiz-tracabilite/1/99`, `/quiz-tracabilite/1/0`, thème sans quiz) | Page introuvable | Conforme | 404 |
| 18 | Une question par page | Une seule question visible, boutons Précédent / Suivant | Conforme | |
| 19 | Grille des numéros à droite | Clic sur un numéro = aller à la question ; question courante entourée | Conforme | Sur mobile, la grille passe au-dessus de la question |
| 20 | Barre de progression | Se remplit à chaque réponse | Conforme | 1/2 réponses = barre à 50 % |
| 21 | Terminer avec des questions sans réponse | Envoi bloqué, « Il reste X question(s) sans réponse », retour à la 1ʳᵉ question vide | Conforme | |
| 22 | Envoi sans aucune réponse (sans JavaScript) | Score 0, sans erreur | Conforme | |
| 23 | Correction | Cases vertes (juste) et rouges (faux) ; bonne réponse en vert, réponse fausse cochée en rouge | Conforme | |
| 24 | Réponses falsifiées (`reponses[1]=7`, `reponses=xyz`) | Comptées fausses, aucune erreur PHP | Conforme | Rejoué le 30/11 avec le nouveau format : `reponses[39]=7` et `reponses[10][]=1` (tableau) donnent « 0 / 2 », sans erreur PHP ; des réponses envoyées par position (ancien format) sont ignorées |
| 25 | Envoi sans jeton CSRF | Refusé | Conforme | 403 |
| 26 | Quiz désactivé par l'admin | Disparaît de la liste publique | Conforme | |
| 27 | Question avec extrait et image | Extrait et image affichés dans la question | Conforme | |
| 28 | Question supprimée par l'admin | Retirée du quiz public | Conforme | |
| 29 | Titre de quiz contenant `<script>` | Affiché en texte, rien n'est exécuté | Conforme | |
| 30 | Énoncé (`<img onerror>`) et explication (`<script>`) d'une question | Affichés en texte dans la question et dans la correction | Conforme | |
| 31 | Rafraîchir la page de résultat | Le résultat reste affiché | Conforme | Contre-recette du 30/11 : 303 vers `/quiz-tracabilite/3/1?resultat=1` ; deux rafraîchissements réaffichent « Résultat : 3 / 6 » (200). « Recommencer » ouvre une nouvelle partie. Avant correction : CSRF 403 |
| 32 | Adresse d'un quiz après la suppression d'un autre quiz | Chaque quiz garde son adresse ; l'adresse d'un quiz supprimé renvoie une 404 | Conforme | Les quiz désactivés renvoient une 404, les autres ne bougent pas |
| 33 | Réactivation d'un quiz supprimé | Il revient à la même adresse | Conforme | |
| 34 | Quiz dont une question est supprimée | Quiz signalé incomplet côté admin | Conforme | « 4 / 5 questions – Incomplet » dans la liste ; le message de suppression cite le quiz concerné |
| 35 | Ancienne adresse `/quiz`, `/quiz/1` | Page introuvable (ou redirection) | Conforme | 404 |
| 36 | Réponses fausses à la fin d'un quiz | Questions ajoutées à « Mes erreurs » ; bouton « Retravailler mes erreurs » sur le résultat | Conforme | Quiz 1 du thème Tokens, 3 / 6 : les 3 questions ratées sont enregistrées ; bouton « Retravailler mes erreurs (3) » |
| 37 | Rejouer le quiz et répondre juste à une question ratée | La question sort de « Mes erreurs » | Conforme | Tout juste au 2ᵉ essai : les 3 erreurs sont retirées |
| 38 | Question désactivée pendant qu'un utilisateur joue un quiz à thème | Question ignorée, chaque autre réponse corrigée avec sa propre question | Conforme | Quiz 1 du thème Tokens : partie toute juste « 6 / 6 » ; même partie avec la 1ʳᵉ question désactivée entre l'affichage et l'envoi : « 5 / 5 » (avant correction, les réponses auraient été décalées). Question réactivée ensuite. Rafraîchir le résultat le réaffiche, avec les 5 réponses cochées |

### Quiz aléatoire (utilisateur connecté)

| ID | Fonctionnalité / Cas de test | Résultat attendu | Résultat obtenu | Observations |
|---|---|---|---|---|
| 39 | Visiteur sur `/quiz-tracabilite/aleatoire` | Redirection vers la connexion | Conforme | 302 vers `/connexion` |
| 40 | Thème « Tokens », 10 questions | 10 questions, toutes du thème | Conforme | 10 questions, toutes du thème 3 |
| 41 | « Aléatoire » (tous les thèmes), 20 questions | Questions de plusieurs thèmes, thème indiqué sur chaque question | Conforme | 20 questions des 3 thèmes ; « Question 1 sur 5 · Logs »… |
| 42 | Nombre de questions falsifié (`7`, `0`, `999`, `abc`) | Remplacé par la valeur par défaut, aucune erreur PHP | Conforme | 10 questions dans les quatre cas |
| 43 | Thème falsifié (inexistant, non numérique, `1 OR 1=1`) | Refusé, retour au choix | Conforme | 302 vers `/quiz-tracabilite/aleatoire` |
| 44 | Plus de questions demandées que le thème n'en contient | Toutes les questions du thème posées, sans erreur | Non exécuté | Aucun thème n'a moins de 20 questions actives (29 au minimum) |
| 45 | Deux tirages de suite avec les mêmes choix (« Nouveau tirage ») | Questions différentes ou dans un autre ordre | Conforme | Deux tirages différents ; lien « Nouveau tirage » sur le résultat |
| 46 | Correction | Même affichage que les quiz à thème ; score juste | Conforme | 5 réponses fausses : « 0 / 5 », boutons « Nouveau tirage » et « Retravailler mes erreurs (5) » |
| 47 | Identifiants de questions falsifiés à l'envoi (`questions[1]` inexistante, désactivée, `abc`) | Questions invalides ignorées, chaque réponse corrigée avec sa propre question | Conforme | Corrigé le 30/11 (réponses liées à l'identifiant de la question). `questions[1]` inexistante, désactivée ou `abc` (réponse Faux) et `questions[2]=39` (bonne réponse Vrai, réponse Vrai) : « 1 / 1 » dans les trois cas. Question inexistante + 39 fausse + 10 juste : « 1 / 2 », seule l'erreur sur la question 39 est enregistrée. Avant correction : « 0 / 1 » (réponses lues par position) |
| 48 | Erreur en mode « tous les thèmes » | Rangée dans « Mes erreurs » sous le vrai thème de la question | Conforme | 5 erreurs rangées sous Tokens, Sessions et Logs |
| 49 | Envoi sans jeton CSRF | Refusé | Conforme | 403 |
| 50 | Rafraîchir la page de résultat | Le résultat reste affiché | Conforme | Contre-recette du 30/11 : 303 vers `…/aleatoire/jouer?theme=aleatoire&nb=5&resultat=1` ; deux rafraîchissements réaffichent les mêmes 5 questions et « 0 / 5 » (les 5 avaient « Vrai » pour bonne réponse, réponses « Faux »). « Nouveau tirage » lance une nouvelle partie. Avant correction : CSRF 403 |

### Mes erreurs (utilisateur connecté)

| ID | Fonctionnalité / Cas de test | Résultat attendu | Résultat obtenu | Observations |
|---|---|---|---|---|
| 51 | Visiteur sur `/quiz-tracabilite/erreurs` | Redirection vers la connexion | Conforme | 302 vers `/connexion` |
| 52 | Utilisateur sans erreur | Message « aucune erreur », pas de bouton de révision | Conforme | « Aucune erreur à revoir » ; `/erreurs/jouer` redirige vers la liste |
| 53 | Liste après un quiz raté | Questions regroupées par thème ; pastille du nombre d'erreurs dans l'onglet | Conforme | Un bloc par thème ; pastille « 13 » dans l'onglet |
| 54 | « Retravailler ce thème » | Les erreurs du thème, les plus récentes d'abord | Conforme | L'erreur la plus ancienne arrive en dernier |
| 55 | « Tout retravailler » avec plus de 20 erreurs | 20 erreurs au maximum, tirées au hasard | Conforme | 32 erreurs : 20 proposées, différentes d'un chargement à l'autre |
| 56 | Bonne réponse en révision | Correction immédiate sans recharger la page ; la question sort de la liste | Conforme | Réponse JSON `juste: true` avec l'explication ; question retirée en base. Affichage JavaScript non revérifié |
| 57 | Mauvaise réponse en révision | Correction immédiate ; la question reste dans la liste | Conforme | `juste: false` ; question gardée en base |
| 58 | Révision sans JavaScript | Chaque réponse est envoyée normalement, même résultat | Conforme | Redirection vers la révision avec le message « Bonne réponse… retirée de votre liste » |
| 59 | Bilan de fin de révision | Score, bouton « Retravailler les erreurs restantes » | Non exécuté | Affiché par JavaScript (`quiz-revision.js`) : à vérifier dans le navigateur |
| 60 | `POST /quiz-tracabilite/erreurs/repondre` sans être connecté | Refusé (401 en JSON) | Conforme | 401 « Connexion requise » |
| 61 | `POST …/erreurs/repondre` sans jeton CSRF | Refusé | Conforme | 403 |
| 62 | `POST …/erreurs/repondre` avec une question inexistante, hors de ses erreurs, ou une réponse falsifiée (`2`, `abc`) | Refusé, aucune erreur PHP | Conforme | 422 « Question ou réponse invalide » dans les quatre cas |
| 63 | `/quiz-tracabilite/erreurs/jouer/999` (thème inexistant ou sans erreur) | Retour à la liste « Mes erreurs » | Conforme | 302 vers la liste ; `/jouer/abc` : 404 |
| 64 | Les erreurs d'un utilisateur ne sont pas visibles par un autre | Chaque compte ne voit que ses erreurs | Conforme | Compte contributeur de test : liste vide ; répondre à une erreur de l'admin renvoie une 422 |

### Connexion et session

| ID | Fonctionnalité / Cas de test | Résultat attendu | Résultat obtenu | Observations |
|---|---|---|---|---|
| 65 | Ouverture de la page | Aucun message d'erreur, aucun texte parasite | Conforme | Le « ?> » affiché sous le formulaire a été retiré (30/11) |
| 66 | Champs vides | Un message sous chaque champ | Conforme | |
| 67 | Identifiant inexistant | « Identifiant ou mot de passe incorrect » | Conforme | |
| 68 | Injection SQL (`' OR '1'='1`) | Connexion refusée | Conforme | |
| 69 | XSS dans l'identifiant | Texte échappé | Conforme | |
| 70 | `/connexion` une fois connecté | « Heureux de te voir : pseudo » | Conforme | |
| 71 | `/inscription` une fois connecté | Redirection | Conforme | Vers « Mon compte » |
| 72 | Contributeur connecté | Accès à « Mon compte » | Conforme | |
| 73 | Déconnexion puis `/compte` | Accès refusé | Conforme | 302 vers `/connexion` depuis le 30/11 (avant : 404) |
| 74 | Identifiant de session à la connexion | Un nouvel identifiant est attribué (protection contre la fixation de session) | Conforme | Nouveau cookie `ci_session` à la connexion ; l'ancien ne donne plus accès au compte. Rejoué le 30/11 : avec l'ancien cookie, `/compte` redirige vers `/connexion` (302, avant : 404) ; avec le nouveau, la page s'affiche (200) |
| 75 | Attributs du cookie de session | `HttpOnly`, `SameSite` | Conforme | `HttpOnly; SameSite=Lax` (pas de `Secure` : site en HTTP, pas de mise en production prévue) |
| 76 | Réutiliser l'ancien cookie après la déconnexion | Plus d'accès au compte | Conforme | `/compte` redirige vers `/connexion` (302) depuis le 30/11 (avant : 404) |
| 77 | 12 mauvais mots de passe de suite, puis le bon | Blocage temporaire après plusieurs échecs | Conforme | Contre-recette du 30/11 : blocage dès le 4ᵉ essai (« Trop de tentatives de connexion. Réessayez dans 15 minutes. ») ; la 13ᵉ tentative, avec le bon mot de passe, est refusée. Avant correction : aucune limite |
| 78 | Rafraîchir après la connexion (contributeur) | Pas d'erreur | Conforme | Contre-recette du 30/11 : 303 vers `/compte` ; deux rafraîchissements en 200. Avant correction : CSRF 403 |
| 79 | Mauvais mot de passe, essais restants | Le message indique le nombre d'essais avant blocage | Conforme | « … Il vous reste 2 essais avant un blocage de 15 minutes. », puis « 1 essai », puis « Trop de tentatives : réessayez dans 15 minutes. » au 3ᵉ échec |
| 80 | Échecs sur plusieurs identifiants depuis la même adresse IP | Blocage après 9 échecs au total ; un compte valide reste utilisable avant | Conforme | 3 + 3 + 2 échecs sur trois identifiants, puis un 4ᵉ identifiant bloqué dès son 1ᵉʳ essai (9ᵉ échec). Avec moins d'échecs, un compte valide se connecte normalement depuis la même IP |
| 81 | Rafraîchir après l'inscription | Pas de renvoi du formulaire | Conforme | 303 vers `/compte` après l'inscription |
| 82 | Connexion d'un administrateur | Redirection vers `floribondant/theme` ; rafraîchir ne renvoie pas le formulaire | Conforme | 303 vers `floribondant/theme` (Post/Redirect/Get) |

### Inscription (validation côté serveur, JavaScript désactivé)

| ID | Fonctionnalité / Cas de test | Résultat attendu | Résultat obtenu | Observations |
|---|---|---|---|---|
| 83 | Identifiant de 2 caractères | « au moins 3 caractères » | Conforme | Le message « Le mot de passe ne doit pas contenir l'identifiant » s'ajoute presque toujours à celui de l'identifiant |
| 84 | Identifiant de 14 caractères | « au plus 13 caractères » | Conforme | |
| 85 | Mot de passe de 5 caractères | « au moins 13 caractères (5 actuellement) » | Conforme | |
| 86 | Sans minuscule | « au moins une minuscule » | Conforme | |
| 87 | Sans majuscule | « au moins une majuscule » | Conforme | |
| 88 | Sans chiffre | « au moins un chiffre » | Conforme | |
| 89 | 13 caractères sans symbole | « au moins un symbole parmi … » | Conforme | |
| 90 | Symbole non autorisé (€) | « au moins un symbole parmi … » | Conforme | |
| 91 | Mot de passe contenant l'identifiant | « ne doit pas contenir l'identifiant » | Conforme | |
| 92 | Confirmation différente | « Les mots de passe ne correspondent pas » | Conforme | |
| 93 | Confirmation vide | « Confirmez le mot de passe » | Conforme | |
| 94 | Identifiant déjà pris | « Cet identifiant est déjà utilisé » | Conforme | |
| 95 | Email mal formé | « Adresse email invalide » | Conforme | |
| 96 | Formulaire entièrement vide | Trois messages, un par champ obligatoire | Conforme | |
| 97 | Deux inscriptions de suite sans email | Les deux comptes sont créés (email NULL) | Conforme | |
| 98 | Messages en direct (avec JavaScript) | Message précis sous le champ, sans « tremblement » | Conforme | |

### Mon compte (contributeur)

| ID | Fonctionnalité / Cas de test | Résultat attendu | Résultat obtenu | Observations |
|---|---|---|---|---|
| 99 | Changer de pseudo | Pseudo modifié, connexion possible avec le nouveau pseudo | Conforme | |
| 100 | Email invalide (`pasunemail`) | Refusé avec un message | Conforme | « L'adresse email « pasunemail » n'est pas valide. » ; rien n'est enregistré |
| 101 | Email contenant du HTML (`<b>gras</b>`) | Refusé, et affiché en texte | Conforme | Refusé ; dans le message, la balise est échappée (`&lt;b&gt;`). Pseudo et email sont aussi échappés sur la page du compte et dans la liste admin des utilisateurs |
| 102 | Enregistrer plusieurs fois sans rien changer, avec un email contenant `&` (`a&b@example.test`) | Email inchangé | Conforme | Valeur identique après 3 enregistrements ; « Aucune modification » |
| 103 | Pseudo vide | Refusé avec un message | Conforme | « Le pseudo doit contenir entre 3 et 13 caractères. » |
| 104 | Pseudo d'un seul caractère | Refusé avec un message | Conforme | Même message |
| 105 | Pseudo de 40 caractères | Refusé avec un message | Conforme | Même message |
| 106 | Ajouter un email valide | Email enregistré | Conforme | |
| 107 | Prendre l'email d'un autre compte | Refusé : « est déjà utilisée » | Conforme | |
| 108 | Prendre le pseudo d'un autre compte | Refusé : « déjà existant » | Conforme | |
| 109 | Case « Supprimer mon email » | Email retiré | Conforme | |
| 110 | Envoi sans jeton CSRF | Refusé | Conforme | 403 |
| 111 | Rafraîchir après une modification du compte | Pas de renvoi du formulaire | Conforme | Redirection vers `/compte` après l'envoi (Post/Redirect/Get) ; le message s'affiche sur la page rechargée |

### Navigation

| ID | Fonctionnalité / Cas de test | Résultat attendu | Résultat obtenu | Observations |
|---|---|---|---|---|
| 112 | Liens du menu « Comprendre les accès » | Chaque thème proposé ouvre sa première leçon | Conforme | Seuls les thèmes qui ont une leçon active apparaissent |
| 113 | Page des quiz d'un thème sans quiz | Message « aucun quiz » | Conforme | « Aucun quiz pour ce thème pour l'instant. » ; le lien « Revoir les leçons » est masqué quand le thème n'a pas de leçon |
| 114 | Adresse d'une leçon après la suppression d'une leçon précédente | La leçon garde son adresse ; l'adresse de la leçon supprimée renvoie une 404 | Conforme | |
| 115 | `/theme/{id}` quand les premières leçons du thème sont supprimées | Redirection vers la première leçon active | Conforme | |
| 116 | Lien « Leçon suivante » quand des leçons sont supprimées | Mène à la prochaine leçon active, à sa vraie adresse | Conforme | |
| 117 | Sommaire du thème sur la page Leçon | Seulement les leçons actives, chacune avec son adresse | Conforme | |
| 118 | Thème qui retrouve une leçon active | Réapparaît dans le menu | Conforme | |
| 119 | Onglets de l'espace quiz | Un onglet par thème, puis « Aléatoire » et « Mes erreurs » ; onglet courant mis en évidence | Conforme | Tokens, Sessions, Logs, Aléatoire, Mes erreurs ; `aria-current="page"` sur l'onglet courant |
| 120 | Lien vers les quiz dans le menu « Comprendre les accès » | Masqué pour un visiteur, affiché une fois connecté | Conforme | |

### Droits d'accès

| ID | Fonctionnalité / Cas de test | Résultat attendu | Résultat obtenu | Observations |
|---|---|---|---|---|
| 121 | Visiteur sur les adresses `/floribondant/…` | Refusé | Conforme | 404 (rejoué le 30/11 sur `theme`, `theme/quiz`, `utilisateurs`) |
| 122 | Contributeur sur 14 adresses `/floribondant/…` en GET (listes, ajouter, supprimer, utilisateurs, mots) | Refusé | Conforme | 404, aucune suppression |
| 123 | Visiteur sur `/compte` | Refusé | Conforme | 302 vers `/connexion` depuis le 30/11 (avant : 404) ; connecté, la page s'affiche toujours (200) |
| 124 | Visiteur sur la route d'ajout d'un lien utile (`/ajoutLien`) | Refusé | Conforme | 404 (ajout réservé aux administrateurs) |
| 125 | Contributeur en POST, avec un jeton CSRF valide, sur 4 actions admin (supprimer un quiz, une question, un extrait ; ajouter une leçon) | Refusé | Conforme | 404, rien n'est modifié |
| 126 | `GET /floribondant/theme/quiz/supprimer/1` (et questions, leçons, extraits) | Refusé, rien n'est supprimé | Conforme | 404 : routes déclarées en POST uniquement (30/11) |
| 127 | Contributeur en POST sur `…/reactiver/{id}` (quiz, question, leçon, extrait) | Refusé | Conforme | 404 dans les quatre cas, rien n'est modifié |

### Admin – Utilisateurs

| ID | Fonctionnalité / Cas de test | Résultat attendu | Résultat obtenu | Observations |
|---|---|---|---|---|
| 128 | Liste des utilisateurs (`/floribondant/utilisateurs`) | Tableau des utilisateurs, paginé et triable | Conforme | 10 utilisateurs par page, 2 pages ; tri par pseudo (`?ordre=psd`) correct |
| 129 | Clic sur le pseudo d'un utilisateur | Pas de lien vers une page inexistante | Conforme | Contre-recette du 30/11 : pseudo affiché sans lien, aucun lien vers `utilisateurs/update`. Avant correction : lien vers `/floribondant/utilisateurs/update/1` (404) |
| 130 | Recherche dans les utilisateurs | Liste filtrée | Conforme | Contre-recette du 30/11 : formulaire envoyé à `/floribondant/utilisateurs`, 303 vers `?recherche=…` ; seul le compte recherché affiché, champ pré-rempli, rafraîchissement en 200. Boutons de la page Mots retirés. Avant correction : envoi au glossaire |
| 131 | Clic sur la corbeille d'un utilisateur | Fenêtre de confirmation du navigateur avant l'envoi | Conforme | `onsubmit="return confirm('Supprimer l\'utilisateur « ' + this.dataset.pseudo + ' » ? Cette action est irréversible.')"` sur chaque formulaire ; « Annuler » n'envoie rien. Affichage de la fenêtre non revérifié à l'écran |
| 132 | Suppression de son propre compte, d'un autre administrateur, d'un utilisateur inexistant | Refusée avec un message | Conforme | « Vous ne pouvez pas supprimer votre propre compte. », « Un compte administrateur ne peut pas être supprimé depuis cette page. », « Cet utilisateur n'existe pas. » ; pas de corbeille sur les lignes des administrateurs |
| 133 | Suppression d'un utilisateur lié à un contenu (signalement « QA » ajouté pour le test) | Refusée, avec la liste des contenus | Conforme | « … ne peut pas être supprimé : il est lié à 1 signalement(s). » ; compte toujours en base |
| 134 | Suppression confirmée | Utilisateur supprimé, avec ses erreurs de quiz | Conforme | « L'utilisateur « … » a été supprimé. » ; compte et erreurs de quiz supprimés de la base |
| 135 | `GET …/utilisateurs/supprimer` ; contributeur en POST avec un jeton CSRF valide | Refusé | Conforme | 404 dans les deux cas, rien n'est supprimé |

### Admin – Fonctionnement commun des listes et formulaires

| ID | Fonctionnalité / Cas de test | Résultat attendu | Résultat obtenu | Observations |
|---|---|---|---|---|
| 136 | Clic répété sur un en-tête de colonne | Croissant → décroissant → ordre par défaut ; `aria-sort` à jour | Conforme | `none` → `ascending` → `descending` → retour sans tri |
| 137 | Titre déjà pris, avec d'autres majuscules ou accents (« QA Unicité Énergie » / « qa unicite energie ») | Refusé, y compris si l'élément existant est supprimé | Conforme | « Un extrait possède déjà le même titre. » dans les deux cas |
| 138 | Réactiver un élément qui ne respecte plus les règles (quiz incomplet) | Bouton grisé, raison affichée ; réactivation refusée même par POST direct | Conforme | Infobulle « Réactivation impossible : il n'a que 11 question(s) active(s) sur 12 » ; POST forcé : le quiz reste inactif |
| 139 | Élément ajouté ou modifié | Surligné en haut de la liste ; éléments inactifs grisés en fin de liste | Conforme | |
| 140 | Légende « Les champs marqués d'un * sont obligatoires » | Affichée avant les champs de chaque formulaire qui a des champs « * » | Conforme | Présente sur les 8 formulaires accessibles (4 Traçabilité, glossaire admin et communautaire, connexion, inscription). Le formulaire d'ajout d'un lien utile (`app/Views/admin/formLienUtile.php`) n'est inclus par aucune page |
| 141 | Paramètres d'URL combinés (`?id_theme=1&tri=libelle&ordre=desc&page=2`) | Filtre, tri et page conservés en changeant de page ; valeurs invalides sans erreur | Conforme | Lien de la page 3 garde les trois paramètres ; `page=99`, `page=-1`, `id_theme=abc` : 200 |

### Admin – Extraits

| ID | Fonctionnalité / Cas de test | Résultat attendu | Résultat obtenu | Observations |
|---|---|---|---|---|
| 142 | Titre et contenu vides | Refusé, deux messages | Conforme | |
| 143 | Type falsifié (hors token / log / session) | Refusé | Conforme | |
| 144 | Titre de 101 caractères | Refusé (100 au maximum) | Conforme | |
| 145 | Création valide | Retour à la liste, extrait en tête de liste | Conforme | |
| 146 | HTML dans le titre (`<b>`) | Texte échappé dans la liste | Conforme | |
| 147 | Suppression par simple lien GET | Refusée | Conforme | 404 depuis le 30/11 (route POST uniquement) ; avant : redirection sans suppression |
| 148 | Suppression d'un extrait utilisé | Supprimé, avec un message qui donne le nombre de questions concernées | Conforme | « 1 question(s) n'ont plus d'extrait » |
| 149 | Suppression d'un extrait non utilisé | Supprimé, avec un message | Conforme | |
| 150 | Suppression d'un extrait inexistant | « Cet extrait n'existe pas… » | Conforme | |
| 151 | Réactiver un extrait supprimé | Extrait réactivé ; ses questions restent désactivées | Conforme | |
| 152 | Contenu de 5001 caractères | Refusé (5000 au maximum) | Conforme | 5000 caractères acceptés |
| 153 | Colonne « Questions » d'un extrait qui a des questions désactivées | Seules les questions actives sont comptées | Conforme | Extrait « QA » avec 1 question active et 1 désactivée : « 1 question » ; les deux désactivées : « Aucune » |

### Admin – Leçons

| ID | Fonctionnalité / Cas de test | Résultat attendu | Résultat obtenu | Observations |
|---|---|---|---|---|
| 154 | Titre de moins de 3 caractères, contenu vide | Refusé | Conforme | |
| 155 | Thème inexistant (valeur falsifiée) | « Le thème choisi n'existe pas » | Conforme | |
| 156 | Création valide | Retour à la liste ; leçon visible côté public | Conforme | |
| 157 | Suppression par simple lien GET (sans CSRF) | Refusée | Conforme | 404 depuis le 30/11 (route POST uniquement) |
| 158 | Modification | Visible côté public | Conforme | |
| 159 | Suppression d'un identifiant inexistant | Page introuvable | Conforme | 404 |
| 160 | Titre de 151 caractères | Refusé (150 au maximum) | Conforme | |
| 161 | Erreur de validation avec un long contenu | Contenu saisi conservé et réaffiché dans l'éditeur | Conforme | |
| 162 | Auteur et dernier modificateur | Auteur fixé à la création ; dernier modificateur mis à jour | Conforme | Testé avec un seul compte admin (auteur et modificateur identiques) |
| 163 | Éditeur EasyMDE | Barre d'outils, aperçu ; sans JavaScript, simple zone de texte utilisable | Conforme | Zone de texte présente dans le HTML, éditeur chargé par `sio-admin-editeur.js`. Barre d'outils non revérifiée à l'écran |

### Admin – Quiz

| ID | Fonctionnalité / Cas de test | Résultat attendu | Résultat obtenu | Observations |
|---|---|---|---|---|
| 164 | 4 questions annoncées | Refusé (5 au minimum) | Conforme | |
| 165 | 21 questions annoncées | Refusé (20 au maximum) | Conforme | |
| 166 | Titre de moins de 14 caractères | Refusé | Conforme | |
| 167 | 5 questions cochées pour 6 annoncées | Quiz enregistré mais forcé inactif, avec un message | Conforme | Règle modifiée depuis le 23/11 (avant : enregistrement refusé). « Il contient 5 question(s) active(s) sur 6 : il reste inactif tant qu'il n'est pas complet. » |
| 168 | Question d'un autre thème | « ne sont pas du thème du quiz » | Conforme | |
| 169 | Même question envoyée 5 fois (falsifié) | Refusé | Conforme | Les doublons sont retirés, donc le nombre de questions est faux |
| 170 | Identifiant de question inexistant ou question supprimée | Refusé, rien n'est enregistré | Conforme | « 1 question(s) cochée(s) n'existent pas ou ont été supprimées » ; aucun quiz créé |
| 171 | Création valide | Retour à la liste ; quiz visible côté public | Conforme | |
| 172 | Suppression par simple lien GET (sans CSRF) | Refusée | Conforme | 404 depuis le 30/11 (route POST uniquement) |
| 173 | Modification avec une question en moins | Refusée | Conforme | |
| 174 | Rafraîchir après enregistrement | Pas de renvoi du formulaire | Conforme | Post/Redirect/Get appliqué côté admin |
| 175 | Thème inexistant (valeur falsifiée) | Refusé | Conforme | |
| 176 | Question supprimée encore liée au quiz | Marquée « Supprimée » dans le formulaire ; enregistrement refusé tant qu'elle n'est pas remplacée | Conforme | |
| 177 | Titre de 151 caractères et description de 1001 caractères | Refusés | Conforme | Deux messages |
| 178 | Cocher le statut « actif » sur un quiz incomplet | Quiz enregistré mais forcé inactif, avec un message | Conforme | Voir test 167 ; quiz absent côté public (404) |

### Admin – Questions

| ID | Fonctionnalité / Cas de test | Résultat attendu | Résultat obtenu | Observations |
|---|---|---|---|---|
| 179 | Énoncé de moins de 3 caractères, explication vide | Refusé | Conforme | |
| 180 | Bonne réponse falsifiée (`2`) | « La réponse doit être Vrai ou Faux » | Conforme | |
| 181 | Thème inexistant (valeur falsifiée) | Refusé | Conforme | « Le thème choisi n'existe pas. » |
| 182 | Extrait existant d'un autre thème ou inexistant | Refusé | Conforme | |
| 183 | Nouvel extrait sans titre ni contenu | Refusé | Conforme | |
| 184 | Rattachement à un quiz d'un autre thème | Refusé | Conforme | |
| 185 | Suppression par simple lien GET (sans CSRF) | Refusée | Conforme | 404 depuis le 30/11 (route POST uniquement) |
| 186 | Faux fichier image (texte renommé en `.png`) | « n'est pas une image » | Conforme | |
| 187 | Image de 6 Mo | Refusée (2 Mo au maximum) | Conforme | |
| 188 | Modifier une question inexistante | Page introuvable | Conforme | 404 |
| 189 | Création avec nouvel extrait et image | Question, extrait et image enregistrés | Conforme | |
| 190 | Filtre par thème, tri par énoncé (croissant et décroissant) | Liste filtrée et triée ; questions supprimées en fin de liste | Conforme | |
| 191 | Page hors limite (`?page=99`), tri invalide (`?tri=pirate`) | Pas d'erreur | Conforme | |
| 192 | Énoncé de 1001 caractères | Refusé (1000 au maximum) | Conforme | |
| 193 | Énoncé contenant `<img onerror>` | Affiché en texte dans la liste admin | Conforme | |
| 194 | Réactiver une question supprimée (case « active ») | Elle retrouve ses quiz ; le quiz redevient complet | Conforme | « 4 / 5 – Incomplet » redevient « 5 questions » |
| 195 | Modifier une question sans toucher à ses quiz | Ses liens avec les quiz, même désactivés, sont gardés | Conforme | |
| 196 | Boutons « Bonne réponse » Vrai / Faux | Rien de coché pour une nouvelle question ; une fois coché, Vrai en vert, Faux en rouge, pastille identique pour les deux | Conforme | Vérifié sur la vraie page du formulaire |
| 197 | Image GIF ou SVG (avec `<script>`) | Refusée (PNG, JPG, WEBP seulement) | Conforme | « L'image doit être au format PNG, JPG ou WEBP. » |
| 198 | Remplacer l'image d'une question | Nouvelle image affichée ; ancien fichier supprimé | Conforme | Rejoué le 30/11 avec une question « QA » : nouvelle image enregistrée, ancien fichier supprimé du disque (avant : il restait) |
| 199 | Retirer l'image d'une question (« Retirer l'image ») | Image retirée ; fichier supprimé | Conforme | Champ `image` vidé en base, fichier supprimé de `public/images/questions/` |

### Admin – Modal « Nouvelle question » (formulaire d'un quiz)

| ID | Fonctionnalité / Cas de test | Résultat attendu | Résultat obtenu | Observations |
|---|---|---|---|---|
| 200 | Quiz complet (9/9), clic sur « Créer une nouvelle question » | Pas de modal ; message « décochez-en une » | Conforme | |
| 201 | Décocher une question | Le message disparaît | Conforme | |
| 202 | Ouverture du modal | Formulaire sans en-tête du site ; thème du quiz coché ; bouton Annuler | Conforme | `?modal=1&id_theme=3&quiz=3` |
| 203 | Touche Échap dans le modal | Fermeture, iframe vidée | Conforme | |
| 204 | Enregistrer une question dans le modal | Modal fermé ; question ajoutée cochée dans « Dans ce quiz », avec le badge Vrai/Faux | Conforme | |
| 205 | Jeton CSRF après enregistrement dans le modal | Le jeton du formulaire du quiz est mis à jour | Conforme | |
| 206 | Erreur de validation dans le modal | Erreurs affichées dans le modal, sans en-tête du site | Conforme | Trois messages, le formulaire reste en mode modal (`?modal=1`). Conservation de la saisie du quiz (JavaScript) non revérifiée |

### Données

| ID | Fonctionnalité / Cas de test | Résultat attendu | Résultat obtenu | Observations |
|---|---|---|---|---|
| 207 | Cohérence des quiz existants | Chaque quiz actif a exactement son nombre de questions (5 à 20), toutes actives | Conforme | Vérifié en base le 30/11 : 12 quiz actifs complets ; « Le JWT : sa structure » (11 / 12) est désactivé |
| 208 | Thème de chaque question (`question.id_theme`) | Aucune question sans thème | Conforme | 0 question sans thème (30/11) |
| 209 | Journal d'erreurs (`writable/logs/`) au chargement des pages | Aucune ligne « error » sans erreur réelle | Conforme | Accueil, glossaire, connexion et une leçon chargés : aucune nouvelle ligne « error » (avant : `contact`, nombre de thèmes et liste des thèmes en JSON à chaque page) |
