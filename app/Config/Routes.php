<?php

use App\Controllers\admin\AdminLeconController;
use App\Controllers\admin\AdminIngeSocialController;
use App\Controllers\IngeSocialeController;
use CodeIgniter\Router\RouteCollection;

/**
 * @var RouteCollection $routes
 */
//$routes->get('/', 'Home::index');
$routes->get('/', 'AccueilController::index');

//Gestion du glossaire => accès aux mots, catégories
$routes->group('glossaire', static function ($routes) {
    $routes->get('/', 'GlossaireController::afficherGlossaire');
    $routes->post('recherche', 'GlossaireController::rechercherGlossaire');
    $routes->match(['GET', 'POST'], 'mot/(:num)', 'GlossaireController::afficherMot/$1');
    $routes->match(['GET', 'POST'], 'categorie/(:num)', 'GlossaireController::afficherCategorie/$1');
    $routes->match(['GET', 'POST'], 'categorie/(:num)', 'GlossaireController::afficherCategorie/$1');
    $routes->get('concept/(:segment)', 'GlossaireController::afficherConcept/$1');
});

//Quiz
$routes->group('quiz', static function ($routes) {
    /*$routes->get('/', 'Controllers_groupe_C\QuizController::AfficherQuiz');
    /*$routes->post('start', 'Controllers_groupe_C\QuizController::Demarrer');*/
   /* $routes->get('question', 'Controllers_groupe_C\QuestionController::AfficherQuestion');
    /*$routes->post('answer', 'Controllers_groupe_C\QuestionController::Repondre');
   /* $routes->get('result', 'Controllers_groupe_C\QuestionController::AfficherResultat');*/


        $routes->get('/', 'Controllers_groupe_C\QuizController::AfficherQuiz');
        $routes->post('start', 'Controllers_groupe_C\QuizController::Demarrer');
        $routes->get('question', 'Controllers_groupe_C\QuestionController::AfficherQuestion');
        $routes->post('question', 'Controllers_groupe_C\QuestionController::Repondre');
    $routes->get('correction', 'Controllers_groupe_C\QuestionController::AfficherCorrection');


});

// Gestion des leçons et thèmes
$routes->get('theme/(:num)', 'ThemeController::afficherPageLecon/$1');
$routes->get('theme/(:num)/(:num)', 'ThemeController::afficherPageLecon/$1/$2', ['as' => 'lecon']);

// Quiz Vrai / Faux
$routes->get('quiz-tracabilite', 'QuizController::index');
// Mes erreurs : liste des questions ratées et révision
$routes->get('quiz-tracabilite/erreurs', 'QuizController::erreurs');
$routes->get('quiz-tracabilite/erreurs/jouer', 'QuizController::rejouerErreurs');
$routes->get('quiz-tracabilite/erreurs/jouer/(:num)', 'QuizController::rejouerErreurs/$1');
$routes->post('quiz-tracabilite/erreurs/repondre', 'QuizController::repondreErreur');
// Quiz aléatoire : choix du thème et du nombre de questions, puis partie et correction
$routes->get('quiz-tracabilite/aleatoire', 'QuizController::aleatoire');
$routes->match(['GET', 'POST'], 'quiz-tracabilite/aleatoire/jouer', 'QuizController::jouerAleatoire');
$routes->get('quiz-tracabilite/(:num)', 'QuizController::index/$1');
$routes->match(['GET', 'POST'], 'quiz-tracabilite/(:num)/(:num)', 'QuizController::jouerQuiz/$1/$2');

//Gestion de l'espace de connexion
$routes->match(['GET', 'POST'], '/connexion', 'ConnexionController::connexion');
$routes->get('/deconnexion', 'ConnexionController::deconnexion');
$routes->match(['GET', 'POST'], '/inscription', 'ConnexionController::inscription');
$routes->match(['GET', 'POST'], '/compte', 'CompteController::index');

// Gestion de l'espace communautaire
$routes->group('communautaire', static function ($routes) {
    $routes->match(['GET', 'POST'], '/', 'communautaire\CommunautaireController::index');
    $routes->match(['GET', 'POST'], 'mots/ajouter', 'communautaire\CommunautaireController::ajouterDemandeMot');
    $routes->match(['GET', 'POST'], 'mots/update/(:num)', 'communautaire\CommunautaireController::updateMot/$1');
});


$routes->match(['GET', 'POST'], '/vote', 'VoteController::index');
$routes->match(['GET', 'POST'], '/signaler', 'SignalementController::ajouterSignalement');
$routes->match(['GET', 'POST'], '/ajoutLien', 'LienUtileController::ajouterLienUtile');

// Faux espace administrateur (piège)
$routes->match(['GET', 'POST'], 'admin', 'PiegeAdminController::index');
$routes->get('admin/deconnexion', 'PiegeAdminController::deconnexion');
$routes->match(['GET', 'POST'], 'admin/(:any)', 'PiegeAdminController::index');

// Gestion de l'espace administrateur'
$routes->group('floribondant', static function ($routes) {
    $routes->match(['GET', 'POST'], 'mots', 'admin\AdminMotController::index');
    $routes->match(['GET', 'POST'], 'mots/ajouter', 'admin\AdminMotController::ajouterMotCle');
    $routes->match(['GET', 'POST'], 'mots/update/(:num)', 'admin\AdminMotController::modifierMotCle/$1');
    $routes->match(['GET', 'POST'], 'mots/suppMot', 'admin\AdminMotController::supprimerMotCle');
    $routes->post('mots/switchStatutMotCle', 'admin\AdminMotController::changerStatutMotCle');
    $routes->match(['GET', 'POST'], 'mots/validations', 'admin\AdminMotController::afficherValidations');
    $routes->match(['GET', 'POST'], 'mots/validation/decision/(:num)', 'admin\AdminMotController::deciderMotCle/$1');

    // Espace Traçabilité : un contrôleur par section (le parent commun est AdminController)
    $routes->match(['GET', 'POST'], 'theme', 'admin\AdminQuestionController::index');
    $routes->match(['GET', 'POST'], 'theme/questions/ajouter', 'admin\AdminQuestionController::ajouterQuestion');
    $routes->match(['GET', 'POST'], 'theme/questions/modifier/(:num)', 'admin\AdminQuestionController::ajouterQuestion/$1');
    $routes->post('theme/questions/desactiver/(:num)', 'admin\AdminQuestionController::desactiverQuestion/$1');
    $routes->post('theme/questions/supprimer/(:num)', 'admin\AdminQuestionController::supprimerQuestion/$1');
    $routes->post('theme/questions/reactiver/(:num)', 'admin\AdminQuestionController::reactiverQuestion/$1');

    $routes->match(['GET', 'POST'], 'theme/quiz', 'admin\AdminQuizController::index', ['as' => 'quizList']);
    $routes->match(['GET', 'POST'], 'theme/quiz/ajouter', 'admin\AdminQuizController::ajouterQuiz');
    $routes->match(['GET', 'POST'], 'theme/quiz/modifier/(:num)', 'admin\AdminQuizController::ajouterQuiz/$1');
    $routes->post('theme/quiz/desactiver/(:num)', 'admin\AdminQuizController::desactiverQuiz/$1');
    $routes->post('theme/quiz/supprimer/(:num)', 'admin\AdminQuizController::supprimerQuiz/$1');
    $routes->post('theme/quiz/reactiver/(:num)', 'admin\AdminQuizController::reactiverQuiz/$1');

    $routes->match(['GET', 'POST'], 'theme/lecons', 'admin\AdminLeconController::index');
    $routes->match(['GET', 'POST'], 'theme/lecons/ajouter', 'admin\AdminLeconController::ajouterLecon');
    $routes->match(['GET', 'POST'], 'theme/lecons/modifier/(:num)', 'admin\AdminLeconController::ajouterLecon/$1');
    $routes->post('theme/lecons/desactiver/(:num)', 'admin\AdminLeconController::desactiverLecon/$1');
    $routes->post('theme/lecons/supprimer/(:num)', 'admin\AdminLeconController::supprimerLecon/$1');
    $routes->post('theme/lecons/reactiver/(:num)', 'admin\AdminLeconController::reactiverLecon/$1');

    $routes->match(['GET', 'POST'], 'theme/extrait', 'admin\AdminExtraitController::index');
    $routes->match(['GET', 'POST'], 'theme/extrait/ajouter', 'admin\AdminExtraitController::ajouterExtrait');
    $routes->match(['GET', 'POST'], 'theme/extrait/modifier/(:num)', 'admin\AdminExtraitController::ajouterExtrait/$1');
    $routes->post('theme/extrait/desactiver/(:num)', 'admin\AdminExtraitController::desactiverExtrait/$1');
    $routes->post('theme/extrait/supprimer/(:num)', 'admin\AdminExtraitController::supprimerExtrait/$1');
    $routes->post('theme/extrait/reactiver/(:num)', 'admin\AdminExtraitController::reactiverExtrait/$1');


    $routes->post('signalement/supprimer', 'SignalementController::supprimerSignalement');
    $routes->match(['GET','POST'], 'utilisateurs', 'admin\AdminUtilisateurController::index');
    //ROUTE POUR L'ADMIN DU DICT
    $routes->match(['GET', 'POST'], 'DICT', 'Controllers_groupe_C\DictConceptAdminController::GroupeC_Admin');
    $routes->post('groupe_c/admin/modifier', 'Controllers_groupe_C\DictConceptAdminController::GroupeC_Modifier');
    $routes->post('groupe_c/admin/ajouter', 'Controllers_groupe_C\DictConceptAdminController::GroupeC_Ajouter');
    $routes->post('groupe_c/admin/supprimer', 'Controllers_groupe_C\DictConceptAdminController::GroupeC_Supprimer');

    // Page 2 : gestion des questions
    $routes->match(['GET', 'POST'], 'Questions', 'Controllers_groupe_C\DictQuestionAdminController::GroupeC_Questions');
    $routes->post('groupe_c/admin/questions/ajouter',   'Controllers_groupe_C\DictQuestionAdminController::GroupeC_AjouterQuestion');
    $routes->post('groupe_c/admin/questions/modifier',  'Controllers_groupe_C\DictQuestionAdminController::GroupeC_ModifierQuestion');
    $routes->post('groupe_c/admin/questions/supprimer', 'Controllers_groupe_C\DictQuestionAdminController::GroupeC_SupprimerQuestion');
    // Points d'entrée de l'administration OWASP : tops, contenu des menaces et quiz.
    $routes->group('owasp', static function ($routes) {
        $routes->match(['GET','POST'], '/', 'admin\owasp\AdminOwaspController::index');
        $routes->match(['GET','POST'], 'contenu', 'admin\owasp\AdminContenuOwaspController::index');
        $routes->post('tops/ajouter', 'admin\owasp\AdminContenuOwaspController::ajouterTop');
        $routes->post('tops/(:segment)/modifier', 'admin\owasp\AdminContenuOwaspController::modifierTop/$1');
        $routes->post('tops/(:segment)/supprimer', 'admin\owasp\AdminContenuOwaspController::supprimerTop/$1');
        $routes->get('contenu/(:segment)', 'admin\owasp\AdminContenuOwaspController::choixTop/$1');
        $routes->get('contenu/(:segment)/modifier/(:num)', 'admin\owasp\AdminContenuOwaspController::modifElement/$1/$2');
        $routes->match(['GET','POST'], 'quiz', 'admin\owasp\AdminQuizOwaspController::index');
        $routes->match(['GET','POST'], 'quiz/ajouter', 'admin\owasp\AdminQuizOwaspController::ajouter');
        $routes->match(['GET','POST'], 'quiz/ajouter-reponse', 'admin\owasp\AdminQuizOwaspController::ajouterReponse');
        $routes->get('quiz/question/(:num)', 'admin\owasp\AdminQuizOwaspController::question/$1');
        $routes->post('quiz/question/(:num)/modifier', 'admin\owasp\AdminQuizOwaspController::modifierQuestion/$1');
        $routes->post('quiz/question/(:num)/associer', 'admin\owasp\AdminQuizOwaspController::associerReponse/$1');
        $routes->post('quiz/question/(:num)/reponse/(:num)/retirer', 'admin\owasp\AdminQuizOwaspController::retirerReponse/$1/$2');
        $routes->get('quiz/reponse/(:num)', 'admin\owasp\AdminQuizOwaspController::reponse/$1');
        $routes->post('quiz/reponse/(:num)/modifier', 'admin\owasp\AdminQuizOwaspController::modifierReponse/$1');
        $routes->post('quiz/question/(:num)/supprimer', 'admin\owasp\AdminQuizOwaspController::supprimerQuestion/$1');
        $routes->post('quiz/reponse/(:num)/supprimer', 'admin\owasp\AdminQuizOwaspController::supprimerReponse/$1');
    });
    $routes->match(['GET','POST'], 'owasp', 'admin\owasp\AdminOwaspController::index');
    $routes->match(['GET','POST'], 'contenu', 'admin\owasp\AdminContenuOwaspController::index');
    $routes->get('contenu/(:segment)', 'admin\owasp\AdminContenuOwaspController::choixTop/$1');
    $routes->get('contenu/(:segment)/modifier/(:num)', 'admin\owasp\AdminContenuOwaspController::modifElement/$1/$2');
    $routes->post('contenu/(:segment)/modifier/(:num)', 'admin\owasp\AdminContenuOwaspController::enregistrerMenace/$1/$2');
    $routes->post('contenu/(:segment)/modifier/(:num)/contre-mesure/ajouter', 'admin\owasp\AdminContenuOwaspController::ajouterContreMesure/$1/$2');
    $routes->post('contenu/(:segment)/modifier/(:num)/contre-mesure/(:num)', 'admin\owasp\AdminContenuOwaspController::enregistrerContreMesure/$1/$2/$3');
    $routes->post('contenu/(:segment)/modifier/(:num)/contre-mesure/(:num)/supprimer', 'admin\owasp\AdminContenuOwaspController::supprimerContreMesure/$1/$2/$3');
    $routes->post('utilisateurs/supprimer', 'admin\AdminUtilisateurController::supprimerUtilisateur');
    $routes->get('menace/create/(:segment)',  'admin\owasp\AdminContenuOwaspController::ajouterMenace/$1');
    $routes->post('menace/create/(:segment)', 'admin\owasp\AdminContenuOwaspController::enregistrerNouvelleMenace/$1');
    $routes->get('owasp/menace/delete/(:num)', 'admin\owasp\AdminContenuOwaspController::supprimerElement/$1');

    // Flashcard : thèmes
    $routes->get('flashcard', 'admin\AdminFlashcard\AdminFlashcardController::index');
    $routes->get('flashcard/(:num)', 'admin\AdminFlashcard\AdminFlashcardController::index/$1');
    $routes->get('flashcard/ajoutTheme', 'admin\AdminFlashcard\AdminFlashcardController::ajoutTheme');
    $routes->post('flashcard/creer', 'admin\AdminFlashcard\AdminFlashcardController::creer');
    $routes->post('flashcard/supprimer/(:num)', 'admin\AdminFlashcard\AdminFlashcardController::supprimer/$1');

    // Flashcard : cartes (questions)
    $routes->get('flashcard/modifieQuestion/(:num)', 'admin\AdminFlashcard\AdminFlashcardController::modifiQuestion/$1');
    $routes->get('flashcard/ajoutQuestion/(:num)', 'admin\AdminFlashcard\AdminFlashcardController::ajoutQuestion/$1');
    $routes->post('flashcard/carte/enregistrer', 'admin\AdminFlashcard\AdminFlashcardController::enregistrerCarte');
    $routes->post('flashcard/carte/supprimer/(:num)', 'admin\AdminFlashcard\AdminFlashcardController::supprimerCarte/$1');
});

$routes->group('top10', static function ($routes) {
    $routes->get('api/menace/(:segment)/(:num)', 'Owasp\OwaspController::getMenaceParId/$1/$2');
    $routes->match(['GET', 'POST'], '(:segment)', 'Owasp\OwaspController::getMenaces/$1');
    $routes->match(['GET', 'POST'], 'api/detail/(:segment)/(:num)', 'Owasp\OwaspController::getMenace/$1/$2');
    $routes->match(['GET', 'POST'], 'quiz/(:segment)', 'Owasp\OwaspQuizController::getQuiz/$1');
});

//Gestion de l'espace des Flashcard
$routes->get('/selectionMode', 'FlashCard\FlashcardController::selection');
$routes->get('choisirMode/(:segment)', 'FlashCard\FlashcardController::choisirMode/$1');
$routes->get('selectionTheme', 'FlashCard\FlashcardController::themes');

// Mode entraînement
$routes->match(['get', 'post'], 'apprend/(:num)', 'FlashCard\FlashcardController::apprendre/$1');

// Mode exercice
$routes->match(['get', 'post'], 'exerce/(:num)', 'FlashCard\FlashcardController::sexercer/$1');
$routes->get('retourExercice/(:num)', 'FlashCard\FlashcardController::retourExercice/$1');

// Gestion de l'espace de l'inge social
$routes->get('choix', 'IngeSocialeController::choix');
$routes->get('coursIngeSociale', 'IngeSocialeController::ChoixCoursInge');
$routes->get('quizIngeSociale', 'IngeSocialeController::quizInge');
$routes->get('ingeSociale/cours/(:num)', 'IngeSocialeController::afficherCours/$1');
$routes->post('ingeSocial/repondre', 'IngeSocialeController::repondre');
$routes->get('ingeSocial/detailQuizIngeSociale', 'IngeSocialeController::detailQuizIngeSociale');
$routes->get('adminIngeSocial', 'admin\AdminIngeSocialController::index');
