<?php

namespace App\Models\IngeSocial;

use CodeIgniter\Model;

class IngeSocialCoursModel extends Model
{
    protected $DBGroup = 'ingeSocial';
    protected $table = 'cours';
    protected $primaryKey = 'id_cours';

    //Affiche tous les cours
    public function getTitre(): array
    {
        return $this->select('id_cours, titre')->findAll();
    }

    /**
     * Affiche les explications liées aux cours
     */
    public function getCours(): array
    {
        return $this->select('titre, explication')->findAll();
    }

    //récupère le cours correspondant à l'ID donné
    public function getCoursParId(int $id): ?array
    {
        return $this->select('id_cours, titre, explication')->find($id);
    }

    //Sert à ajouter de nouveaux cours à la table cours
    public function insertCours(string $titre, string $explication): int|false
    {
        $id = $this->insert([
            'titre'       => $titre,
            'explication' => $explication,
        ]);

        return $id === false ? false : (int) $id;
    }

    //Modifie un cours dans la table cours
    public function updateCours(int $id, string $titre, string $explication): bool
    {
        return $this->update($id, [
            'titre'       => $titre,
            'explication' => $explication,
        ]);
    }

    //Supprime un cours. Renvoie true si la requête a réussi.
    public function deleteCours(int $id): bool
    {
        return (bool) $this->delete($id);
    }

}