<?php

namespace App\Controllers\admin;

use App\Controllers\BaseController;


/**
 * Contrôleur qui gère l'espace admin de l'espace inge sociale
 */
class AdminIngeSocialController extends BaseController
{

    public function index()
    {
        $utilisateur = $this->session->get('utilisateur');

        if ($utilisateur && $utilisateur->role === 'admin') {
            $this->utilisateur = $utilisateur;

        } else {
            throw PageNotFoundException::forPageNotFound('Accès refusé');
        }

        return view('header')
            . view('admin/adminIngeSocial')
            . view('footer');
    }



}