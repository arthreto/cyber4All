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
    $routes->get('flashcard', 'admin\AdminFlashcard\AdminFlashcardController::index');
    $routes->get('flashcard/(:num)', 'admin\AdminFlashcard\AdminFlashcardController::index/$1');

// Thèmes
    $routes->get('flashcard/ajoutTheme', 'admin\AdminFlashcard\AdminFlashcardController::ajoutTheme');
    $routes->post('flashcard/creer', 'admin\AdminFlashcard\AdminFlashcardController::creer');
    $routes->post('flashcard/supprimer/(:num)', 'admin\AdminFlashcard\AdminFlashcardController::supprimer/$1');

// Cartes (questions)
    $routes->get('flashcard/modifieQuestion/(:num)', 'admin\AdminFlashcard\AdminFlashcardController::modifiQuestion/$1');
    $routes->get('flashcard/ajoutQuestion/(:num)', 'admin\AdminFlashcard\AdminFlashcardController::ajoutQuestion/$1');
    $routes->post('flashcard/carte/enregistrer', 'admin\AdminFlashcard\AdminFlashcardController::enregistrerCarte');
    $routes->post('flashcard/carte/supprimer/(:num)', 'admin\AdminFlashcard\AdminFlashcardController::supprimerCarte/$1');


});
//Gestion de l'espace des FlashCard
$routes->get('/selectionMode', 'FlashCard\FlashcardController::selection');
$routes->get('choisirMode/(:segment)', 'FlashCard\FlashcardController::choisirMode/$1');
$routes->get('selectionTheme', 'FlashCard\FlashcardController::themes');

// Mode entraînement
$routes->match(['get', 'post'], 'apprend/(:num)', 'FlashCard\FlashcardController::apprendre/$1');

// Mode exercice
$routes->match(['get', 'post'], 'exerce/(:num)', 'FlashCard\FlashcardController::sexercer/$1');
$routes->get('retourExercice/(:num)', 'FlashCard\FlashcardController::retourExercice/$1');



