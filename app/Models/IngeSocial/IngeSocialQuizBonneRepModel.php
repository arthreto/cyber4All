<?php

namespace App\Models\IngeSocial;

use CodeIgniter\Model;

class IngeSocialQuizBonneRepModel extends Model
{
    protected $DBGroup = 'ingeSocial';
    protected $table = 'bonnereponse';
    protected $primaryKey = 'rep_id';
    protected $allowedFields = ['rep_id', 'ind_id', 'reponse'];

    /**
     * Vérifie si la réponse choisie est correcte pour l'indice donné.
     */
    public function estBonneReponse(int $indId, int $repId): bool
    {
        return $this->where('ind_id', $indId)
                ->where('rep_id', $repId)
                ->where('reponse', 1)
                ->countAllResults() > 0;
    }
}