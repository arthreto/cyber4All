# Recette fonctionnelle – Branche Groupe-B (Espace compréhension SIO)

CYBER4ALL – BTS SIO SLAM – 23/11/2026, mise à jour le 30/11/2026

Ce document complète la recette fonctionnelle (tests 1 à 193). Il couvre ce que la branche **Groupe-B** ajoute par rapport à `main` :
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

**Mise à jour du 30/11/2026.** Les quiz ont changé d'adresse : `/quiz/…` est devenu `/quiz-tracabilite/…` (l'ancienne adresse renvoie une 404) et ils sont maintenant réservés aux utilisateurs connectés. Les tests 210 à 233 ont été exécutés sur les anciennes adresses ; le code de la partie et de la correction n'a pas changé, les adresses ont été mises à jour ci-dessous. Les nouveaux tests (380 et suivants) couvrent le quiz aléatoire, « Mes erreurs », la mise en forme des leçons et les dernières corrections de l'administration.

**Exécution du 30/11/2026.** Tests faits avec le compte administrateur `testons2` et un compte contributeur créé pour l'occasion (`qatest03b`), par requêtes HTTP (curl) et rendu des pages dans Chrome sans interface. Les éléments créés pour les tests (préfixe « QA ») ont été supprimés ensuite, et les erreurs d'origine du compte `testons2` remises (voir la dernière section).

**Contre-recette du 30/11/2026 (après corrections).** Les 7 tests non conformes ont été rejoués après les corrections, avec le compte administrateur `testons2` et un compte contributeur créé pour l'occasion (`qatest04c`), par requêtes HTTP (curl). Trois tests ont été ajoutés (430 à 432). Le blocage de connexion a été testé avec des identifiants inexistants, pour ne bloquer aucun vrai compte.

## Bilan

| | Nombre |
|---|---|
| Tests exécutés | 197 |
| Conformes | 196 |
| Non conformes | 1 |
| Non exécutés | 2 (385 : pas de données adaptées ; 405 : affichage JavaScript à vérifier à la main) |

### Non-conformités à corriger (par priorité)

| Priorité | Tests | Problème | Correction proposée |
|---|---|---|---|
| Moyenne | 388 | Quiz aléatoire et quiz à thème : les réponses sont lues par position. Si une question du formulaire n'est plus valide à l'envoi (supprimée par l'admin pendant la partie, ou identifiant falsifié), elle est retirée de la liste et toutes les questions suivantes sont corrigées avec la réponse d'une autre question : score faux et mauvaises erreurs enregistrées. Toujours présent après la contre-recette du 30/11. | Lier chaque réponse à l'identifiant de sa question (`reponses[idQuestion]`), ou garder la position d'origine de chaque question dans `corriger()`. |

### Corrigé depuis le 23/11/2026

| Test / remarque | Correction |
|---|---|
| 228, 392 – Rafraîchir le résultat d'un quiz | Post/Redirect/Get : le résultat est gardé en session, puis redirection (303) vers l'adresse du quiz avec `?resultat=1`. Rafraîchir réaffiche le résultat ; « Recommencer » et « Nouveau tirage » (adresse sans `?resultat=1`) lancent une nouvelle partie. |
| 345 – Rafraîchir après la connexion d'un contributeur | Redirection (303) vers `/compte` après la connexion. Même correction pour l'inscription (test 432). |
| 343 – Limite de tentatives de connexion | Blocage de 15 minutes après 3 échecs pour un même identifiant ou 9 échecs depuis une même adresse IP, sans modification de la base : les compteurs sont dans le cache de CodeIgniter (`writable/cache/`). Le message d'erreur indique le nombre d'essais restants. Les noms des compteurs sont des empreintes HMAC-SHA256 avec une clé secrète (`writable/connexion.key`, créée automatiquement, non versionnée) : on ne peut pas retrouver l'identifiant ou l'IP à partir du cache. |
| 374 – Pseudo dans la liste des utilisateurs | Le pseudo est affiché sans lien, tant que la page de modification d'un utilisateur n'existe pas. |
| 375 – Recherche dans les utilisateurs | Formulaire de recherche propre à la page, envoyé à `/floribondant/utilisateurs`, puis redirection vers `?recherche=…` (rafraîchir ne renvoie pas le formulaire). Les boutons « Ajouter un mot » et « Demandes de validations » ont été retirés de la page. |
| 331 – Cohérence des quiz | Les deux quiz signalés ont été corrigés : tous les quiz actifs ont exactement leur nombre de questions, toutes actives. Le seul quiz incomplet (« Le JWT : sa structure », 11 / 12) est bien désactivé. |
| Valeur codée en dur `id_quiz = 3` | Champ retiré de `app/Views/quiz/quiz.php`. |
| Fichiers `writable/debugbar/*.json` versionnés | Plus aucun fichier versionné (`writable/*` est dans le `.gitignore`). |
| Suppression par lien GET (tests 280, 287, 298, 316) | Toujours refusée, mais les routes `…/supprimer/{id}` sont maintenant déclarées en POST uniquement : un GET renvoie une 404 au lieu d'une redirection. |
| Page de connexion | Un « ?> » parasite s'affichait sous le formulaire ; il a été retiré. |

### Remarques (pas bloquantes)
- **Cookie de session** : `HttpOnly` et `SameSite=Lax` sont bien présents (test 341). `Secure` est absent, ce qui est normal en HTTP local, mais il faudra l'activer en production (HTTPS).
- **Accès refusé** : `/compte` sans être connecté renvoie toujours une 404. Une redirection vers la connexion serait plus claire et cohérente avec les quiz, qui redirigent déjà (tests 249, 342).
- **Anciennes adresses** : `/quiz` et `/quiz/{thème}/{n}` renvoient maintenant une 404. Les liens ou favoris vers les anciennes adresses ne fonctionnent plus ; une redirection 301 vers `/quiz-tracabilite` pourrait être ajoutée.
- **Bibliothèques** : `marked@18` et `dompurify@3` sont toujours chargées depuis le CDN sans version exacte. Une mise à jour peut donc changer le rendu sans prévenir. Il vaut mieux figer la version complète (par exemple `marked@18.0.0`).
- **Fichiers versionnés en trop** : le dossier `node_modules/` (45 fichiers : marked, markdown-to-txt…) est toujours versionné, alors que la page Leçon utilise le CDN. Il faudrait l'ajouter au `.gitignore` et le retirer du dépôt (`git rm -r --cached node_modules`).
- **Inscription** : avec un identifiant très court (« ab »), le message « Le mot de passe ne doit pas contenir l'identifiant » s'ajoute presque toujours à celui de l'identifiant (test 250).
- **Journal d'erreurs** : `ThemeModel::getAllThemes()` écrit toujours deux lignes de niveau « error » (`contact` et le nombre de thèmes) à chaque page affichée. Ce sont des traces de débogage, à retirer.
- **Extraits** : la colonne « Questions » de la liste compte toujours aussi les questions supprimées (désactivées) : la jointure de `ExtraitModel::getExtraitsAdmin()` ne filtre pas sur `question.actif`. Revérifié le 30/11 : un extrait dont la seule question est désactivée affiche « 1 question ».
- **Images remplacées** : quand on remplace l'image d'une question, l'ancien fichier reste dans `public/images/questions/` (test 427). Les fichiers inutilisés s'accumulent.
- **Formulaire inaccessible** : `app/Views/admin/formLienUtile.php` (ajout d'un lien utile) n'est inclus par aucune page ; seule la route `ajoutLien` existe (test 417).
- **Suppression d'un utilisateur** : le bouton 🗑️ de la page admin « Utilisateurs » envoie vers `floribondant/utilisateurs/suppUtilisateur`, une route qui n'existe pas.
- **Blocage de connexion** : quelqu'un qui connaît un pseudo peut bloquer ce compte 15 minutes avec 3 mauvais mots de passe ; derrière une même adresse IP publique (réseau d'un lycée), 9 échecs au total bloquent tout le monde. Les compteurs sont stockés en fichiers : avec plusieurs serveurs, il faudrait un cache partagé (Redis) ou une table. Pour débloquer à la main : `php spark cache:clear`.
- **Secrets versionnés** : `.env` et `app/Config/Database.php` sont suivis par git ; `Database.php` contient le mot de passe de la base en clair.

## Tableau de recette

### Leçons (visiteur)

| ID | Fonctionnalité / Cas de test | Résultat attendu | Résultat obtenu | Observations |
|---|---|---|---|---|
| 200 | `/theme/1` sans numéro de leçon | Redirection vers la 1ʳᵉ leçon | Conforme | 302 vers `/theme/1/1` (rejoué le 30/11) |
| 201 | Affichage d'une leçon | Thème, titre, auteur, date de mise à jour, contenu | Conforme | |
| 202 | Numéro de leçon hors bornes (`/theme/1/99`, `/theme/1/0`) | Page introuvable | Conforme | 404 (rejoué le 30/11) |
| 203 | Thème inexistant ou non numérique (`/theme/999`, `/theme/abc`) | Page introuvable | Conforme | 404 (rejoué le 30/11) |
| 204 | Lien « Leçon suivante » | Ouvre la leçon n+1 du même thème | Conforme | |
| 205 | Rendu Markdown (titres, gras, tableau) | Mise en forme HTML | Conforme | Rendu dans le navigateur (marked) |
| 206 | Contenu malveillant (`<script>`, `<img onerror>`, lien `javascript:`) | Neutralisé, aucun script exécuté | Conforme | DOMPurify retire les trois |
| 207 | Leçon désactivée | N'apparaît plus côté public | Conforme | |
| 400 | Encadrés `> **Info** :`, `**Astuce**`, `**Attention**`, `**Danger**` | Chaque encadré a sa couleur et son icône | Conforme | Leçon « QA » créée pour le test : bleu, vert, orange, rouge, chacun avec son icône |
| 401 | Bloc de code ` ```bash ` et ` ```php ` | Coloration syntaxique, étiquette du langage ; aspect « terminal » pour `bash` | Conforme | Étiquettes BASH et PHP ; trois pastilles sur le bloc `bash` |
| 402 | Bloc de code sans langage | Affiché sans erreur, sans étiquette | Conforme | |
| 403 | Leçon de deux thèmes différents | Chaque thème a sa couleur (titres, puces, tableaux) | Conforme | Tokens en vert, Logs en bleu-violet |
| 404 | Contenu malveillant dans un encadré ou un bloc de code (`> **Info** : <img src=x onerror=alert(1)>`) | Neutralisé, aucun script exécuté | Conforme | `onerror` retiré de l'image, `<script>` affiché en texte dans le bloc de code, lien `javascript:` sans adresse ; titre de la page inchangé |

### Quiz Vrai / Faux (utilisateur connecté)

| ID | Fonctionnalité / Cas de test | Résultat attendu | Résultat obtenu | Observations |
|---|---|---|---|---|
| 209 | Visiteur sur `/quiz-tracabilite`, `/quiz-tracabilite/1/1` | Redirection vers la connexion | Conforme | 302 vers `/connexion` (30/11) |
| 210 | `/quiz-tracabilite` sans thème | Quiz du premier thème | Conforme | |
| 211 | Thème inexistant (`/quiz-tracabilite/999`) | Page introuvable | Conforme | 404 |
| 212 | Quiz inexistant (`/quiz-tracabilite/1/99`, `/quiz-tracabilite/1/0`, thème sans quiz) | Page introuvable | Conforme | 404 |
| 213 | Une question par page | Une seule question visible, boutons Précédent / Suivant | Conforme | |
| 214 | Grille des numéros à droite | Clic sur un numéro = aller à la question ; question courante entourée | Conforme | Sur mobile, la grille passe au-dessus de la question |
| 215 | Barre de progression | Se remplit à chaque réponse | Conforme | 1/2 réponses = barre à 50 % |
| 216 | Terminer avec des questions sans réponse | Envoi bloqué, « Il reste X question(s) sans réponse », retour à la 1ʳᵉ question vide | Conforme | |
| 217 | Envoi sans aucune réponse (sans JavaScript) | Score 0, sans erreur | Conforme | |
| 218 | Correction | Cases vertes (juste) et rouges (faux) ; bonne réponse en vert, réponse fausse cochée en rouge | Conforme | |
| 219 | Réponses falsifiées (`reponses[1]=7`, `reponses=xyz`) | Comptées fausses, aucune erreur PHP | Conforme | |
| 220 | Envoi sans jeton CSRF | Refusé | Conforme | 403 |
| 221 | Quiz désactivé par l'admin | Disparaît de la liste publique | Conforme | |
| 222 | Question avec extrait et image | Extrait et image affichés dans la question | Conforme | |
| 223 | Question supprimée par l'admin | Retirée du quiz public | Conforme | |
| 224 | Titre de quiz contenant `<script>` | Affiché en texte, rien n'est exécuté | Conforme | |
| 225 | Énoncé (`<img onerror>`) et explication (`<script>`) d'une question | Affichés en texte dans la question et dans la correction | Conforme | |
| 228 | Rafraîchir la page de résultat | Le résultat reste affiché | Conforme | Contre-recette du 30/11 : 303 vers `/quiz-tracabilite/3/1?resultat=1` ; deux rafraîchissements réaffichent « Résultat : 3 / 6 » (200). « Recommencer » ouvre une nouvelle partie. Avant correction : CSRF 403 |
| 230 | Adresse d'un quiz après la suppression d'un autre quiz | Chaque quiz garde son adresse ; l'adresse d'un quiz supprimé renvoie une 404 | Conforme | Les quiz désactivés renvoient une 404, les autres ne bougent pas |
| 231 | Réactivation d'un quiz supprimé | Il revient à la même adresse | Conforme | |
| 233 | Quiz dont une question est supprimée | Quiz signalé incomplet côté admin | Conforme | « 4 / 5 questions – Incomplet » dans la liste ; le message de suppression cite le quiz concerné |
| 234 | Ancienne adresse `/quiz`, `/quiz/1` | Page introuvable (ou redirection) | Conforme | 404 (voir remarque « Anciennes adresses ») |
| 235 | Réponses fausses à la fin d'un quiz | Questions ajoutées à « Mes erreurs » ; bouton « Retravailler mes erreurs » sur le résultat | Conforme | Quiz 1 du thème Tokens, 3 / 6 : les 3 questions ratées sont enregistrées ; bouton « Retravailler mes erreurs (3) » |
| 236 | Rejouer le quiz et répondre juste à une question ratée | La question sort de « Mes erreurs » | Conforme | Tout juste au 2ᵉ essai : les 3 erreurs sont retirées |

### Quiz aléatoire (utilisateur connecté)

| ID | Fonctionnalité / Cas de test | Résultat attendu | Résultat obtenu | Observations |
|---|---|---|---|---|
| 380 | Visiteur sur `/quiz-tracabilite/aleatoire` | Redirection vers la connexion | Conforme | 302 vers `/connexion` |
| 381 | Thème « Tokens », 10 questions | 10 questions, toutes du thème | Conforme | 10 questions, toutes du thème 3 |
| 382 | « Aléatoire » (tous les thèmes), 20 questions | Questions de plusieurs thèmes, thème indiqué sur chaque question | Conforme | 20 questions des 3 thèmes ; « Question 1 sur 5 · Logs »… |
| 383 | Nombre de questions falsifié (`7`, `0`, `999`, `abc`) | Remplacé par la valeur par défaut, aucune erreur PHP | Conforme | 10 questions dans les quatre cas |
| 384 | Thème falsifié (inexistant, non numérique, `1 OR 1=1`) | Refusé, retour au choix | Conforme | 302 vers `/quiz-tracabilite/aleatoire` |
| 385 | Plus de questions demandées que le thème n'en contient | Toutes les questions du thème posées, sans erreur | Non exécuté | Aucun thème n'a moins de 20 questions actives (29 au minimum) |
| 386 | Deux tirages de suite avec les mêmes choix (« Nouveau tirage ») | Questions différentes ou dans un autre ordre | Conforme | Deux tirages différents ; lien « Nouveau tirage » sur le résultat |
| 387 | Correction | Même affichage que les quiz à thème ; score juste | Conforme | 5 réponses fausses : « 0 / 5 », boutons « Nouveau tirage » et « Retravailler mes erreurs (5) » |
| 388 | Identifiants de questions falsifiés à l'envoi (`questions[1]` inexistante, désactivée, `abc`) | Questions invalides ignorées, chaque réponse corrigée avec sa propre question | **Non conforme** | Les questions invalides sont bien ignorées et rien n'est enregistré pour elles, mais les réponses restent lues par position : la question restante (n° 4) est corrigée avec la réponse n° 1. Même décalage si une question est supprimée pendant qu'un utilisateur joue (quiz aléatoire et quiz à thème). Rejoué le 30/11 après corrections : `questions[1]` inexistante (réponse Faux) et `questions[2]=39` (bonne réponse Vrai, réponse Vrai) donnent « 0 / 1 » au lieu de « 1 / 1 » |
| 389 | Erreur en mode « tous les thèmes » | Rangée dans « Mes erreurs » sous le vrai thème de la question | Conforme | 5 erreurs rangées sous Tokens, Sessions et Logs |
| 391 | Envoi sans jeton CSRF | Refusé | Conforme | 403 |
| 392 | Rafraîchir la page de résultat | Le résultat reste affiché | Conforme | Contre-recette du 30/11 : 303 vers `…/aleatoire/jouer?theme=aleatoire&nb=5&resultat=1` ; deux rafraîchissements réaffichent les mêmes 5 questions et « 0 / 5 » (les 5 avaient « Vrai » pour bonne réponse, réponses « Faux »). « Nouveau tirage » lance une nouvelle partie. Avant correction : CSRF 403 |

### Mes erreurs (utilisateur connecté)

| ID | Fonctionnalité / Cas de test | Résultat attendu | Résultat obtenu | Observations |
|---|---|---|---|---|
| 390 | Visiteur sur `/quiz-tracabilite/erreurs` | Redirection vers la connexion | Conforme | 302 vers `/connexion` |
| 393 | Utilisateur sans erreur | Message « aucune erreur », pas de bouton de révision | Conforme | « Aucune erreur à revoir » ; `/erreurs/jouer` redirige vers la liste |
| 394 | Liste après un quiz raté | Questions regroupées par thème ; pastille du nombre d'erreurs dans l'onglet | Conforme | Un bloc par thème ; pastille « 13 » dans l'onglet |
| 395 | « Retravailler ce thème » | Les erreurs du thème, les plus récentes d'abord | Conforme | L'erreur la plus ancienne arrive en dernier |
| 396 | « Tout retravailler » avec plus de 20 erreurs | 20 erreurs au maximum, tirées au hasard | Conforme | 32 erreurs : 20 proposées, différentes d'un chargement à l'autre |
| 397 | Bonne réponse en révision | Correction immédiate sans recharger la page ; la question sort de la liste | Conforme | Réponse JSON `juste: true` avec l'explication ; question retirée en base. Affichage JavaScript non revérifié |
| 398 | Mauvaise réponse en révision | Correction immédiate ; la question reste dans la liste | Conforme | `juste: false` ; question gardée en base |
| 399 | Révision sans JavaScript | Chaque réponse est envoyée normalement, même résultat | Conforme | Redirection vers la révision avec le message « Bonne réponse… retirée de votre liste » |
| 405 | Bilan de fin de révision | Score, bouton « Retravailler les erreurs restantes » | Non exécuté | Affiché par JavaScript (`quiz-revision.js`) : à vérifier dans le navigateur |
| 406 | `POST /quiz-tracabilite/erreurs/repondre` sans être connecté | Refusé (401 en JSON) | Conforme | 401 « Connexion requise » |
| 407 | `POST …/erreurs/repondre` sans jeton CSRF | Refusé | Conforme | 403 |
| 408 | `POST …/erreurs/repondre` avec une question inexistante, hors de ses erreurs, ou une réponse falsifiée (`2`, `abc`) | Refusé, aucune erreur PHP | Conforme | 422 « Question ou réponse invalide » dans les quatre cas |
| 409 | `/quiz-tracabilite/erreurs/jouer/999` (thème inexistant ou sans erreur) | Retour à la liste « Mes erreurs » | Conforme | 302 vers la liste ; `/jouer/abc` : 404 |
| 410 | Les erreurs d'un utilisateur ne sont pas visibles par un autre | Chaque compte ne voit que ses erreurs | Conforme | Compte contributeur de test : liste vide ; répondre à une erreur de l'admin renvoie une 422 |

### Connexion et session

| ID | Fonctionnalité / Cas de test | Résultat attendu | Résultat obtenu | Observations |
|---|---|---|---|---|
| 240 | Ouverture de la page | Aucun message d'erreur, aucun texte parasite | Conforme | Le « ?> » affiché sous le formulaire a été retiré (30/11) |
| 241 | Champs vides | Un message sous chaque champ | Conforme | |
| 242 | Identifiant inexistant | « Identifiant ou mot de passe incorrect » | Conforme | |
| 243 | Injection SQL (`' OR '1'='1`) | Connexion refusée | Conforme | |
| 244 | XSS dans l'identifiant | Texte échappé | Conforme | |
| 246 | `/connexion` une fois connecté | « Heureux de te voir : pseudo » | Conforme | |
| 247 | `/inscription` une fois connecté | Redirection | Conforme | Vers « Mon compte » |
| 248 | Contributeur connecté | Accès à « Mon compte » | Conforme | |
| 249 | Déconnexion puis `/compte` | Accès refusé | Conforme | 404 (voir remarques) |
| 340 | Identifiant de session à la connexion | Un nouvel identifiant est attribué (protection contre la fixation de session) | Conforme | Nouveau cookie `ci_session` à la connexion ; l'ancien ne donne plus accès au compte (404) |
| 341 | Attributs du cookie de session | `HttpOnly`, `SameSite` | Conforme | `HttpOnly; SameSite=Lax` (pas de `Secure` en HTTP local) |
| 342 | Réutiliser l'ancien cookie après la déconnexion | Plus d'accès au compte | Conforme | `/compte` en 404 |
| 343 | 12 mauvais mots de passe de suite, puis le bon | Blocage temporaire après plusieurs échecs | Conforme | Contre-recette du 30/11 : blocage dès le 4ᵉ essai (« Trop de tentatives de connexion. Réessayez dans 15 minutes. ») ; la 13ᵉ tentative, avec le bon mot de passe, est refusée. Avant correction : aucune limite |
| 345 | Rafraîchir après la connexion (contributeur) | Pas d'erreur | Conforme | Contre-recette du 30/11 : 303 vers `/compte` ; deux rafraîchissements en 200. Avant correction : CSRF 403 |
| 430 | Mauvais mot de passe, essais restants | Le message indique le nombre d'essais avant blocage | Conforme | « … Il vous reste 2 essais avant un blocage de 15 minutes. », puis « 1 essai », puis « Trop de tentatives : réessayez dans 15 minutes. » au 3ᵉ échec |
| 431 | Échecs sur plusieurs identifiants depuis la même adresse IP | Blocage après 9 échecs au total ; un compte valide reste utilisable avant | Conforme | 3 + 3 + 2 échecs sur trois identifiants, puis un 4ᵉ identifiant bloqué dès son 1ᵉʳ essai (9ᵉ échec). Avec moins d'échecs, `testons2` se connecte normalement depuis la même IP |
| 432 | Rafraîchir après l'inscription | Pas de renvoi du formulaire | Conforme | 303 vers `/compte` après l'inscription |
| 344 | Connexion d'un administrateur | Redirection vers `floribondant/theme` ; rafraîchir ne renvoie pas le formulaire | Conforme | 303 vers `floribondant/theme` (Post/Redirect/Get) |

### Inscription (validation côté serveur, JavaScript désactivé)

| ID | Fonctionnalité / Cas de test | Résultat attendu | Résultat obtenu | Observations |
|---|---|---|---|---|
| 250 | Identifiant de 2 caractères | « au moins 3 caractères » | Conforme | Voir la remarque sur « ab » |
| 251 | Identifiant de 14 caractères | « au plus 13 caractères » | Conforme | |
| 252 | Mot de passe de 5 caractères | « au moins 13 caractères (5 actuellement) » | Conforme | |
| 253 | Sans minuscule | « au moins une minuscule » | Conforme | |
| 254 | Sans majuscule | « au moins une majuscule » | Conforme | |
| 255 | Sans chiffre | « au moins un chiffre » | Conforme | |
| 256 | 13 caractères sans symbole | « au moins un symbole parmi … » | Conforme | |
| 257 | Symbole non autorisé (€) | « au moins un symbole parmi … » | Conforme | |
| 258 | Mot de passe contenant l'identifiant | « ne doit pas contenir l'identifiant » | Conforme | |
| 259 | Confirmation différente | « Les mots de passe ne correspondent pas » | Conforme | |
| 260 | Confirmation vide | « Confirmez le mot de passe » | Conforme | |
| 261 | Identifiant déjà pris | « Cet identifiant est déjà utilisé » | Conforme | |
| 262 | Email mal formé | « Adresse email invalide » | Conforme | |
| 263 | Formulaire entièrement vide | Trois messages, un par champ obligatoire | Conforme | |
| 264 | Deux inscriptions de suite sans email | Les deux comptes sont créés (email NULL) | Conforme | |
| 265 | Messages en direct (avec JavaScript) | Message précis sous le champ, sans « tremblement » | Conforme | |

### Mon compte (contributeur)

| ID | Fonctionnalité / Cas de test | Résultat attendu | Résultat obtenu | Observations |
|---|---|---|---|---|
| 350 | Changer de pseudo | Pseudo modifié, connexion possible avec le nouveau pseudo | Conforme | |
| 351 | Email invalide (`pasunemail`) | Refusé avec un message | Conforme | « L'adresse email « pasunemail » n'est pas valide. » ; rien n'est enregistré |
| 352 | Email contenant du HTML (`<b>gras</b>`) | Refusé, et affiché en texte | Conforme | Refusé ; dans le message, la balise est échappée (`&lt;b&gt;`). Pseudo et email sont aussi échappés sur la page du compte et dans la liste admin des utilisateurs |
| 353 | Enregistrer plusieurs fois sans rien changer, avec un email contenant `&` (`a&b@example.test`) | Email inchangé | Conforme | Valeur identique après 3 enregistrements ; « Aucune modification » |
| 354 | Pseudo vide | Refusé avec un message | Conforme | « Le pseudo doit contenir entre 3 et 13 caractères. » |
| 355 | Pseudo d'un seul caractère | Refusé avec un message | Conforme | Même message |
| 356 | Pseudo de 40 caractères | Refusé avec un message | Conforme | Même message |
| 357 | Ajouter un email valide | Email enregistré | Conforme | |
| 358 | Prendre l'email d'un autre compte | Refusé : « est déjà utilisée » | Conforme | |
| 359 | Prendre le pseudo d'un autre compte | Refusé : « déjà existant » | Conforme | |
| 346 | Case « Supprimer mon email » | Email retiré | Conforme | |
| 347 | Envoi sans jeton CSRF | Refusé | Conforme | 403 |
| 348 | Rafraîchir après une modification du compte | Pas de renvoi du formulaire | Conforme | Redirection vers `/compte` après l'envoi (Post/Redirect/Get) ; le message s'affiche sur la page rechargée |

### Navigation

| ID | Fonctionnalité / Cas de test | Résultat attendu | Résultat obtenu | Observations |
|---|---|---|---|---|
| 360 | Liens du menu « Comprendre les accès » | Chaque thème proposé ouvre sa première leçon | Conforme | Seuls les thèmes qui ont une leçon active apparaissent |
| 361 | Page des quiz d'un thème sans quiz | Message « aucun quiz » | Conforme | « Aucun quiz pour ce thème pour l'instant. » ; le lien « Revoir les leçons » est masqué quand le thème n'a pas de leçon |
| 362 | Adresse d'une leçon après la suppression d'une leçon précédente | La leçon garde son adresse ; l'adresse de la leçon supprimée renvoie une 404 | Conforme | |
| 363 | `/theme/{id}` quand les premières leçons du thème sont supprimées | Redirection vers la première leçon active | Conforme | |
| 364 | Lien « Leçon suivante » quand des leçons sont supprimées | Mène à la prochaine leçon active, à sa vraie adresse | Conforme | |
| 371 | Sommaire du thème sur la page Leçon | Seulement les leçons actives, chacune avec son adresse | Conforme | |
| 372 | Thème qui retrouve une leçon active | Réapparaît dans le menu | Conforme | |
| 411 | Onglets de l'espace quiz | Un onglet par thème, puis « Aléatoire » et « Mes erreurs » ; onglet courant mis en évidence | Conforme | Tokens, Sessions, Logs, Aléatoire, Mes erreurs ; `aria-current="page"` sur l'onglet courant |
| 412 | Lien vers les quiz dans le menu « Comprendre les accès » | Masqué pour un visiteur, affiché une fois connecté | Conforme | |

### Droits d'accès

| ID | Fonctionnalité / Cas de test | Résultat attendu | Résultat obtenu | Observations |
|---|---|---|---|---|
| 270 | Visiteur sur les adresses `/floribondant/…` | Refusé | Conforme | 404 (rejoué le 30/11 sur `theme`, `theme/quiz`, `utilisateurs`) |
| 271 | Contributeur sur 14 adresses `/floribondant/…` en GET (listes, ajouter, supprimer, utilisateurs, mots) | Refusé | Conforme | 404, aucune suppression |
| 272 | Visiteur sur `/compte` | Refusé | Conforme | 404 (rejoué le 30/11) |
| 274 | Contributeur en POST, avec un jeton CSRF valide, sur 4 actions admin (supprimer un quiz, une question, un extrait ; ajouter une leçon) | Refusé | Conforme | 404, rien n'est modifié |
| 273 | `GET /floribondant/theme/quiz/supprimer/1` (et questions, leçons, extraits) | Refusé, rien n'est supprimé | Conforme | 404 : routes déclarées en POST uniquement (30/11) |
| 429 | Contributeur en POST sur `…/reactiver/{id}` (quiz, question, leçon, extrait) | Refusé | Conforme | 404 dans les quatre cas, rien n'est modifié |

### Admin – Utilisateurs

| ID | Fonctionnalité / Cas de test | Résultat attendu | Résultat obtenu | Observations |
|---|---|---|---|---|
| 373 | Liste des utilisateurs (`/floribondant/utilisateurs`) | Tableau des utilisateurs, paginé et triable | Conforme | 10 utilisateurs par page, 2 pages ; tri par pseudo (`?ordre=psd`) correct |
| 374 | Clic sur le pseudo d'un utilisateur | Pas de lien vers une page inexistante | Conforme | Contre-recette du 30/11 : pseudo affiché sans lien, aucun lien vers `utilisateurs/update`. Avant correction : lien vers `/floribondant/utilisateurs/update/1` (404) |
| 375 | Recherche dans les utilisateurs | Liste filtrée | Conforme | Contre-recette du 30/11 : formulaire envoyé à `/floribondant/utilisateurs`, 303 vers `?recherche=qatest04` ; seul `qatest04c` affiché, champ pré-rempli, rafraîchissement en 200. Boutons de la page Mots retirés. Avant correction : envoi au glossaire |

### Admin – Fonctionnement commun des listes et formulaires

| ID | Fonctionnalité / Cas de test | Résultat attendu | Résultat obtenu | Observations |
|---|---|---|---|---|
| 413 | Clic répété sur un en-tête de colonne | Croissant → décroissant → ordre par défaut ; `aria-sort` à jour | Conforme | `none` → `ascending` → `descending` → retour sans tri |
| 414 | Titre déjà pris, avec d'autres majuscules ou accents (« QA Unicité Énergie » / « qa unicite energie ») | Refusé, y compris si l'élément existant est supprimé | Conforme | « Un extrait possède déjà le même titre. » dans les deux cas |
| 415 | Réactiver un élément qui ne respecte plus les règles (quiz incomplet) | Bouton grisé, raison affichée ; réactivation refusée même par POST direct | Conforme | Infobulle « Réactivation impossible : il n'a que 11 question(s) active(s) sur 12 » ; POST forcé : le quiz reste inactif |
| 416 | Élément ajouté ou modifié | Surligné en haut de la liste ; éléments inactifs grisés en fin de liste | Conforme | |
| 417 | Légende « Les champs marqués d'un * sont obligatoires » | Affichée avant les champs de chaque formulaire qui a des champs « * » | Conforme | Présente sur les 8 formulaires accessibles (4 Traçabilité, glossaire admin et communautaire, connexion, inscription). `formLienUtile.php` n'est inclus par aucune page |
| 418 | Paramètres d'URL combinés (`?id_theme=1&tri=libelle&ordre=desc&page=2`) | Filtre, tri et page conservés en changeant de page ; valeurs invalides sans erreur | Conforme | Lien de la page 3 garde les trois paramètres ; `page=99`, `page=-1`, `id_theme=abc` : 200 |

### Admin – Extraits

| ID | Fonctionnalité / Cas de test | Résultat attendu | Résultat obtenu | Observations |
|---|---|---|---|---|
| 275 | Titre et contenu vides | Refusé, deux messages | Conforme | |
| 276 | Type falsifié (hors token / log / session) | Refusé | Conforme | |
| 277 | Titre de 101 caractères | Refusé (100 au maximum) | Conforme | |
| 278 | Création valide | Retour à la liste, extrait en tête de liste | Conforme | |
| 279 | HTML dans le titre (`<b>`) | Texte échappé dans la liste | Conforme | |
| 280 | Suppression par simple lien GET | Refusée | Conforme | 404 depuis le 30/11 (route POST uniquement) ; avant : redirection sans suppression |
| 281 | Suppression d'un extrait utilisé | Supprimé, avec un message qui donne le nombre de questions concernées | Conforme | « 1 question(s) n'ont plus d'extrait » |
| 282 | Suppression d'un extrait non utilisé | Supprimé, avec un message | Conforme | |
| 283 | Suppression d'un extrait inexistant | « Cet extrait n'existe pas… » | Conforme | |
| 419 | Réactiver un extrait supprimé | Extrait réactivé ; ses questions restent désactivées | Conforme | |
| 420 | Contenu de 5001 caractères | Refusé (5000 au maximum) | Conforme | 5000 caractères acceptés |

### Admin – Leçons

| ID | Fonctionnalité / Cas de test | Résultat attendu | Résultat obtenu | Observations |
|---|---|---|---|---|
| 284 | Titre de moins de 3 caractères, contenu vide | Refusé | Conforme | |
| 285 | Thème inexistant (valeur falsifiée) | « Le thème choisi n'existe pas » | Conforme | |
| 286 | Création valide | Retour à la liste ; leçon visible côté public | Conforme | |
| 287 | Suppression par simple lien GET (sans CSRF) | Refusée | Conforme | 404 depuis le 30/11 (route POST uniquement) |
| 288 | Modification | Visible côté public | Conforme | |
| 289 | Suppression d'un identifiant inexistant | Page introuvable | Conforme | 404 |
| 365 | Titre de 151 caractères | Refusé (150 au maximum) | Conforme | |
| 421 | Erreur de validation avec un long contenu | Contenu saisi conservé et réaffiché dans l'éditeur | Conforme | |
| 422 | Auteur et dernier modificateur | Auteur fixé à la création ; dernier modificateur mis à jour | Conforme | Testé avec un seul compte admin (auteur et modificateur identiques) |
| 423 | Éditeur EasyMDE | Barre d'outils, aperçu ; sans JavaScript, simple zone de texte utilisable | Conforme | Zone de texte présente dans le HTML, éditeur chargé par `sio-admin-editeur.js`. Barre d'outils non revérifiée à l'écran |

### Admin – Quiz

| ID | Fonctionnalité / Cas de test | Résultat attendu | Résultat obtenu | Observations |
|---|---|---|---|---|
| 290 | 4 questions annoncées | Refusé (5 au minimum) | Conforme | |
| 291 | 21 questions annoncées | Refusé (20 au maximum) | Conforme | |
| 292 | Titre de moins de 14 caractères | Refusé | Conforme | |
| 293 | 5 questions cochées pour 6 annoncées | Quiz enregistré mais forcé inactif, avec un message | Conforme | Règle modifiée depuis le 23/11 (avant : enregistrement refusé). « Il contient 5 question(s) active(s) sur 6 : il reste inactif tant qu'il n'est pas complet. » |
| 294 | Question d'un autre thème | « ne sont pas du thème du quiz » | Conforme | |
| 295 | Même question envoyée 5 fois (falsifié) | Refusé | Conforme | Les doublons sont retirés, donc le nombre de questions est faux |
| 296 | Identifiant de question inexistant ou question supprimée | Refusé, rien n'est enregistré | Conforme | « 1 question(s) cochée(s) n'existent pas ou ont été supprimées » ; aucun quiz créé |
| 297 | Création valide | Retour à la liste ; quiz visible côté public | Conforme | |
| 298 | Suppression par simple lien GET (sans CSRF) | Refusée | Conforme | 404 depuis le 30/11 (route POST uniquement) |
| 299 | Modification avec une question en moins | Refusée | Conforme | |
| 300 | Rafraîchir après enregistrement | Pas de renvoi du formulaire | Conforme | Post/Redirect/Get appliqué côté admin |
| 301 | Thème inexistant (valeur falsifiée) | Refusé | Conforme | |
| 302 | Question supprimée encore liée au quiz | Marquée « Supprimée » dans le formulaire ; enregistrement refusé tant qu'elle n'est pas remplacée | Conforme | |
| 366 | Titre de 151 caractères et description de 1001 caractères | Refusés | Conforme | Deux messages |
| 424 | Cocher le statut « actif » sur un quiz incomplet | Quiz enregistré mais forcé inactif, avec un message | Conforme | Voir test 293 ; quiz absent côté public (404) |

### Admin – Questions

| ID | Fonctionnalité / Cas de test | Résultat attendu | Résultat obtenu | Observations |
|---|---|---|---|---|
| 310 | Énoncé de moins de 3 caractères, explication vide | Refusé | Conforme | |
| 311 | Bonne réponse falsifiée (`2`) | « La réponse doit être Vrai ou Faux » | Conforme | |
| 312 | Thème inexistant (valeur falsifiée) | Refusé | Conforme | « Le thème choisi n'existe pas. » |
| 313 | Extrait existant d'un autre thème ou inexistant | Refusé | Conforme | |
| 314 | Nouvel extrait sans titre ni contenu | Refusé | Conforme | |
| 315 | Rattachement à un quiz d'un autre thème | Refusé | Conforme | |
| 316 | Suppression par simple lien GET (sans CSRF) | Refusée | Conforme | 404 depuis le 30/11 (route POST uniquement) |
| 317 | Faux fichier image (texte renommé en `.png`) | « n'est pas une image » | Conforme | |
| 318 | Image de 6 Mo | Refusée (2 Mo au maximum) | Conforme | |
| 319 | Modifier une question inexistante | Page introuvable | Conforme | 404 |
| 320 | Création avec nouvel extrait et image | Question, extrait et image enregistrés | Conforme | |
| 321 | Filtre par thème, tri par énoncé (croissant et décroissant) | Liste filtrée et triée ; questions supprimées en fin de liste | Conforme | |
| 322 | Page hors limite (`?page=99`), tri invalide (`?tri=pirate`) | Pas d'erreur | Conforme | |
| 367 | Énoncé de 1001 caractères | Refusé (1000 au maximum) | Conforme | |
| 368 | Énoncé contenant `<img onerror>` | Affiché en texte dans la liste admin | Conforme | |
| 369 | Réactiver une question supprimée (case « active ») | Elle retrouve ses quiz ; le quiz redevient complet | Conforme | « 4 / 5 – Incomplet » redevient « 5 questions » |
| 370 | Modifier une question sans toucher à ses quiz | Ses liens avec les quiz, même désactivés, sont gardés | Conforme | |
| 425 | Boutons « Bonne réponse » Vrai / Faux | Rien de coché pour une nouvelle question ; une fois coché, Vrai en vert, Faux en rouge, pastille identique pour les deux | Conforme | Vérifié sur la vraie page du formulaire |
| 426 | Image GIF ou SVG (avec `<script>`) | Refusée (PNG, JPG, WEBP seulement) | Conforme | « L'image doit être au format PNG, JPG ou WEBP. » |
| 427 | Remplacer l'image d'une question | Nouvelle image affichée ; pas d'erreur | Conforme | L'ancien fichier reste sur le disque (voir remarques) |

### Admin – Modal « Nouvelle question » (formulaire d'un quiz)

| ID | Fonctionnalité / Cas de test | Résultat attendu | Résultat obtenu | Observations |
|---|---|---|---|---|
| 325 | Quiz complet (9/9), clic sur « Créer une nouvelle question » | Pas de modal ; message « décochez-en une » | Conforme | |
| 326 | Décocher une question | Le message disparaît | Conforme | |
| 327 | Ouverture du modal | Formulaire sans en-tête du site ; thème du quiz coché ; bouton Annuler | Conforme | `?modal=1&id_theme=3&quiz=3` |
| 328 | Touche Échap dans le modal | Fermeture, iframe vidée | Conforme | |
| 329 | Enregistrer une question dans le modal | Modal fermé ; question ajoutée cochée dans « Dans ce quiz », avec le badge Vrai/Faux | Conforme | |
| 330 | Jeton CSRF après enregistrement dans le modal | Le jeton du formulaire du quiz est mis à jour | Conforme | |
| 428 | Erreur de validation dans le modal | Erreurs affichées dans le modal, sans en-tête du site | Conforme | Trois messages, le formulaire reste en mode modal (`?modal=1`). Conservation de la saisie du quiz (JavaScript) non revérifiée |

### Données

| ID | Fonctionnalité / Cas de test | Résultat attendu | Résultat obtenu | Observations |
|---|---|---|---|---|
| 331 | Cohérence des quiz existants | Chaque quiz actif a exactement son nombre de questions (5 à 20), toutes actives | Conforme | Vérifié en base le 30/11 : 12 quiz actifs complets ; « Le JWT : sa structure » (11 / 12) est désactivé |
| 332 | Thème de chaque question (`question.id_theme`) | Aucune question sans thème | Conforme | 0 question sans thème (30/11) |

## Données de test laissées en base locale

Vérifié le 30/11/2026 : les éléments « QA » (quiz, questions, leçons) et les deux comptes de test (`qatest01b`, `qatest02b`) de la première recette ont été effacés de la base. Il reste seulement l'image envoyée pendant ces tests :
`public/images/questions/1795425396_2542284cc919bac43844.png`.

Tests du 30/11/2026 : les éléments créés (quiz, questions, leçon et extraits « QA », compte `qatest03b`, deux images) ont été supprimés de la base et du disque. Les erreurs du compte `testons2` ont été remises à leur état d'avant les tests (questions 1, 4 et 6). Les compteurs d'identifiants (AUTO_INCREMENT) n'ont pas pu être remis à zéro, faute de droits : les prochains éléments créés auront des identifiants plus grands, sans conséquence.

Contre-recette du 30/11/2026 : les comptes `qatest04c` et `qatest04a` (ce dernier, admin temporaire, n'a pas servi) ont été supprimés, ainsi que les 8 erreurs de quiz enregistrées pour `qatest04c`. Les compteurs de blocage créés pendant les tests ont été effacés de `writable/cache/`.
