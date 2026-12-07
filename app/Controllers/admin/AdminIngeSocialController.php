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
        return view('header')
            . view('admin/adminIngeSocial')
            . view('footer');
    }



}