<?php

namespace App\Models\Owasp;

use CodeIgniter\Model;
/**
 * Ce model représente la gestion des Categorie de la table categories
 * @author Zackariya Bounadja
 * @since 1.0.0
 * @package Cyber4all
 */

class  OwaspPropositionModel extends Model
{
    protected $DBGroup = 'owasp';
    protected $table = 'proposition';
    protected $primaryKey = 'id_prop';
    protected $allowedFields = ['libelle_prop'];

    public function reponsesAdmin(string $recherche, string $ordre, int $parPage = 8): array
    {
        $tris = [
            'id_asc' => ['id_prop', 'ASC'],
            'id_desc' => ['id_prop', 'DESC'],
            'reponse_asc' => ['libelle_prop', 'ASC'],
            'reponse_desc' => ['libelle_prop', 'DESC'],
        ];
        [$colonne, $direction] = $tris[$ordre] ?? $tris['id_asc'];
        if ($recherche !== '') {
            $this->like('libelle_prop', $recherche);
        }
        return $this->orderBy($colonne, $direction)->orderBy('id_prop', $direction)->paginate($parPage, 'reponses');
    }
}