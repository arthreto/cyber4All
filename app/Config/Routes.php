<?php

use App\Controllers\admin\AdminLeconController;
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
$routes->match(['GET', 'POST'], '/ajoutLien', 'LienUtileController::insert');

// Gestion de l'espace administrateur'
$routes->group('floribondant', static function ($routes) {
    $routes->match(['GET', 'POST'], 'mots', 'admin\AdminMotController::index');
    $routes->match(['GET', 'POST'], 'mots/ajouter', 'admin\AdminMotController::addMotCle');
    $routes->match(['GET', 'POST'], 'mots/update/(:num)', 'admin\AdminMotController::updateMotCle/$1');
    $routes->match(['GET', 'POST'], 'mots/suppMot', 'admin\AdminMotController::suppMotCle');
    $routes->post('mots/switchStatutMotCle', 'admin\AdminMotController::switchStatutMotCle');
    $routes->match(['GET', 'POST'], 'mots/validations', 'admin\AdminMotController::afficherValidations');
    $routes->match(['GET', 'POST'], 'mots/validation/decision/(:num)', 'admin\AdminMotController::decisionMotCle/$1');

    // Espace Traçabilité : un contrôleur par section (le parent commun est AdminController)
    $routes->match(['GET', 'POST'], 'theme', 'admin\AdminQuestionController::index');
    $routes->match(['GET', 'POST'], 'theme/questions/ajouter', 'admin\AdminQuestionController::questionAjouter');
    $routes->match(['GET', 'POST'], 'theme/questions/modifier/(:num)', 'admin\AdminQuestionController::questionAjouter/$1');
    $routes->match(['GET', 'POST'], 'theme/questions/supprimer/(:num)', 'admin\AdminQuestionController::questionSupprimer/$1');
    $routes->post('theme/questions/reactiver/(:num)', 'admin\AdminQuestionController::questionReactiver/$1');

    $routes->match(['GET', 'POST'], 'theme/quiz', 'admin\AdminQuizController::index', ['as' => 'quizList']);
    $routes->match(['GET', 'POST'], 'theme/quiz/ajouter', 'admin\AdminQuizController::quizAjouter');
    $routes->match(['GET', 'POST'], 'theme/quiz/modifier/(:num)', 'admin\AdminQuizController::quizAjouter/$1');
    $routes->match(['GET', 'POST'], 'theme/quiz/supprimer/(:num)', 'admin\AdminQuizController::quizSupprimer/$1');
    $routes->post('theme/quiz/reactiver/(:num)', 'admin\AdminQuizController::quizReactiver/$1');

    $routes->match(['GET', 'POST'], 'theme/lecons', 'admin\AdminLeconController::index');
    $routes->match(['GET', 'POST'], 'theme/lecons/ajouter', 'admin\AdminLeconController::leconAjouter');
    $routes->match(['GET', 'POST'], 'theme/lecons/modifier/(:num)', 'admin\AdminLeconController::leconAjouter/$1');
    $routes->match(['GET', 'POST'], 'theme/lecons/supprimer/(:num)', 'admin\AdminLeconController::leconSupprimer/$1');
    $routes->post('theme/lecons/reactiver/(:num)', 'admin\AdminLeconController::leconReactiver/$1');

    $routes->match(['GET', 'POST'], 'theme/extrait', 'admin\AdminExtraitController::index');
    $routes->match(['GET', 'POST'], 'theme/extrait/ajouter', 'admin\AdminExtraitController::extraitAjouter');
    $routes->match(['GET', 'POST'], 'theme/extrait/modifier/(:num)', 'admin\AdminExtraitController::extraitAjouter/$1');
    $routes->match(['GET', 'POST'], 'theme/extrait/supprimer/(:num)', 'admin\AdminExtraitController::extraitSupprimer/$1');
    $routes->post('theme/extrait/reactiver/(:num)', 'admin\AdminExtraitController::extraitReactiver/$1');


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
    $routes->group('owasp', static function ($routes) {
        $routes->match(['GET','POST'], '/', 'admin\owasp\AdminOwaspController::index');
        $routes->match(['GET','POST'], 'contenu', 'admin\owasp\AdminContenuOwaspController::index');
        $routes->get('contenu/(:segment)', 'admin\owasp\AdminContenuOwaspController::choixTop/$1');
        $routes->get('contenu/(:segment)/modifier/(:num)', 'admin\owasp\AdminContenuOwaspController::modifElement/$1/$2');
        $routes->match(['GET','POST'], 'ajouter', 'admin\AdminContenuOwaspController::addElement');
        $routes->match(['GET','POST'], 'quiz', 'admin\owasp\AdminQuizOwaspController::index');
        $routes->match(['GET','POST'], 'quiz/ajouter', 'admin\owasp\AdminQuizOwaspController::ajouter');
        $routes->get('quiz/question/(:num)', 'admin\owasp\AdminQuizOwaspController::question/$1');
        $routes->get('quiz/reponse/(:num)', 'admin\owasp\AdminQuizOwaspController::reponse/$1');
    });
    $routes->match(['GET','POST'], 'owasp', 'admin\owasp\AdminOwaspController::index');
    $routes->match(['GET','POST'], 'contenu', 'admin\owasp\AdminContenuOwaspController::index');
    $routes->get('contenu/(:segment)', 'admin\owasp\AdminContenuOwaspController::choixTop/$1');
    $routes->get('contenu/(:segment)/modifier/(:num)', 'admin\owasp\AdminContenuOwaspController::modifElement/$1/$2');
    $routes->post('contenu/(:segment)/modifier/(:num)', 'admin\owasp\AdminContenuOwaspController::enregistrerMenace/$1/$2');
    $routes->post('contenu/(:segment)/modifier/(:num)/contre-mesure/ajouter', 'admin\owasp\AdminContenuOwaspController::ajouterContreMesure/$1/$2');
    $routes->post('contenu/(:segment)/modifier/(:num)/contre-mesure/(:num)', 'admin\owasp\AdminContenuOwaspController::enregistrerContreMesure/$1/$2/$3');
    $routes->post('contenu/(:segment)/modifier/(:num)/contre-mesure/(:num)/supprimer', 'admin\owasp\AdminContenuOwaspController::supprimerContreMesure/$1/$2/$3');
    $routes->match(['GET','POST'], 'ajouter', 'admin\AdminContenuOwaspController::addElement');
});

$routes->group('top10', static function ($routes) {
    $routes->match(['GET', 'POST'], '(:segment)', 'Owasp\OwaspController::getMenaces/$1');
    $routes->match(['GET', 'POST'], 'api/detail/(:segment)/(:num)', 'Owasp\OwaspController::getMenace/$1/$2');
    $routes->match(['GET', 'POST'], 'quiz/(:segment)', 'Owasp\OwaspQuizController::getQuiz/$1');
});

//Gestion de l'espace des Flashcard
$routes->get('/selectionMode', 'FlashCard\FlashcardController::selection');
$routes->get('choisirMode/(:segment)', 'FlashCard\FlashcardController::choisirMode/$1');
$routes->get('selectionTheme', 'FlashCard\FlashcardController::theme');

// Mode entraînement
$routes->match(['get', 'post'], 'apprend/(:num)', 'FlashCard\FlashcardController::apprendre/$1');

// Mode exercice
$routes->match(['get', 'post'], 'exerce/(:num)', 'FlashCard\FlashcardController::sexercer/$1');
$routes->get('retourExercice/(:num)', 'FlashCard\FlashcardController::retourExercice/$1');



