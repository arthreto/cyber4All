<?php

namespace App\Libraries;

use App\Models\UtilisateurModel;

class QuizAccess
{
    public static function contributeur(): bool
    {
        $utilisateur = session()->get('utilisateur');
        if (! is_object($utilisateur) || empty($utilisateur->id)) {
            return false;
        }
        $actuel = model(UtilisateurModel::class)->getUtilisateurById((int) $utilisateur->id);
        return $actuel !== null && $actuel->role === 'contributeur';
    }
}