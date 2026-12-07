<?php

namespace App\Models\IngeSocial;

use CodeIgniter\Model;

class IngeSocialQuizIndiceModel extends Model
{
    protected $DBGroup = 'ingeSocial';
    protected $table = 'indice';
    protected $primaryKey = 'id_indice';

    /**
     * Récupère 3 indices correspondant à la bonne réponse
     * @param int $rep_id
     * @return array
     */
    public function getIndices(int $rep_id): array
    {
        return $this->select('indice.libelle, indice.numero_ordre')
            ->join('bonnereponse', 'bonnereponse.ind_id = indice.id_indice')
            ->where('bonnereponse.rep_id', $rep_id)
            ->where('bonnereponse.reponse', 1)
            ->orderBy('indice.numero_ordre', 'ASC')
            ->limit(3)
            ->findAll();
    }

}