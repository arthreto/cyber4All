<?php

namespace App\Libraries;

use CodeIgniter\Debug\ExceptionHandlerInterface;
use CodeIgniter\HTTP\RequestInterface;
use CodeIgniter\HTTP\ResponseInterface;
use Throwable;

/**
 * ===============================================================================
 *  QUI FAIT QUOI : page affichée quand la base de données ne répond pas
 * ===============================================================================
 * Fichier : app/Libraries/ErreurBaseDeDonnees.php
 *
 * Quand CodeIgniter n'arrive pas à se connecter à la base (MariaDB arrêté, mauvais
 * identifiants dans app/Config/Database.php, base pas encore importée...), il lance
 * une DatabaseException. Sans ce fichier, le visiteur verrait la page « Whoops! ».
 *
 * app/Config/Exceptions.php (méthode handler()) envoie ces erreurs ici, et on affiche
 * à la place notre page : app/Views/errors/html/error_bdd.php
 *
 * Le détail technique de l'erreur n'est jamais montré au visiteur :
 * CodeIgniter l'a déjà écrit dans writable/logs avant d'arriver ici.
 */
class ErreurBaseDeDonnees implements ExceptionHandlerInterface
{
    public function handle(
        Throwable $exception,
        RequestInterface $request,
        ResponseInterface $response,
        int $statusCode,
        int $exitCode,
    ): void {
        // ÉTAPE 1 : on charge le helper url pour pouvoir utiliser base_url() dans la vue
        helper('url');

        // ÉTAPE 2 : code HTTP 503 = « service momentanément indisponible »
        $response->setStatusCode(503);

        // ÉTAPE 3 : le contenu de la page = notre vue personnalisée
        $response->setBody(view('errors/html/error_bdd'));

        // ÉTAPE 4 : on envoie la page au navigateur puis on arrête le script
        $response->send();
        exit($exitCode);
    }
}
