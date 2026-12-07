<?php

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
});



