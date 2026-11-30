<?php

namespace App\Models\Owasp;

use CodeIgniter\Model;

class OwaspTopModel extends Model
{
    protected $DBGroup = 'owasp';
    protected $table = 'tops';
    protected $primaryKey = 'id_top';
    protected $allowedFields = ['id_top', 'nom_top', 'edition_top', 'libelle_top'];
    protected $useAutoIncrement = false;
    protected $returnType = 'object';

    public function ajouterTop(array $data): bool
    {
        return $this->insert($data, false);
    }

    public function getTopById(string $top): ?object
    {
        return $this->select('id_top, nom_top, edition_top, libelle_top')
            ->find($top);
    }

    public function getAutresTops(string $top): array
    {
        return $this->select('id_top, nom_top, edition_top, libelle_top')
            ->where('id_top !=', $top)
            ->findAll();
    }

    public function supprimerTopSansMenaces(string $id): bool
    {
        return $this->where('id_top', $id)->delete();
    }
}