<?php

namespace App\Libraries;

use App\Models\UtilisateurModel;

/** Vérifie les droits contributeur à partir du compte actuellement enregistré. */
class QuizAccess
{
    /** Confirme que l'utilisateur connecté existe toujours et possède le rôle contributeur. */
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