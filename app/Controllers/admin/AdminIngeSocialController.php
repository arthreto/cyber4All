<?php

namespace App\Controllers\admin;

use App\Controllers\BaseController;
use CodeIgniter\Exceptions\PageNotFoundException;


/**
 * Contrôleur qui gère l'espace admin de l'espace inge sociale
 */
class AdminIngeSocialController extends BaseController
{

    public function index()
    {
        $utilisateur = session()->get('utilisateur');

        if (!$utilisateur || $utilisateur->role !== 'admin') {
            throw PageNotFoundException::forPageNotFound('Accès refusé');
        }

        return view('header')
            . view('admin/adminIngeSocial')
            . view('footer');
    }



}