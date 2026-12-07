<?php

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
    $routes->match(['GET', 'POST'], 'utilisateurs', 'admin\AdminUtilisateurController::index');
});

// Gestion de l'espace de l'inge social
$routes->get('choix', 'ingeSocialeController::choix');
$routes->get('coursIngeSociale', 'ingeSocialeController::ChoixCoursInge');
$routes->get('quizIngeSociale', 'ingeSocialeController::quizInge');
$routes->get('ingeSociale/cours/(:num)', 'IngeSocialeController::afficherCours/$1');
$routes->post('ingeSocial/repondre', 'IngeSocialeController::repondre');
$routes->get('ingeSocial/detailQuizIngeSociale', 'IngeSocialeController::detailQuizIngeSociale');
$routes->get('adminIngeSocial', 'admin\AdminIngeSocialController::index');
