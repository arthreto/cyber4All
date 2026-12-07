<?php

namespace App\Models;

use App\Entities\MotCle;
use CodeIgniter\Database\Exceptions\DatabaseException;
use CodeIgniter\Model;
use App\Entities\Categorie;

/**
 * Ce model représente la gestion des Themes de la table theme
 * @author Arthur
 * @since 1.0.0
 * @package Cyber4all
 */
class ThemeModel extends Model
{
    protected $DBGroup = 'tracabilite';
    protected $table = 'theme';
    protected $primaryKey = 'id';
    protected $useAutoIncrement = true;
    protected $allowedFields = ['id', 'nom'];
    protected $returnType = \App\Entities\Theme::class;

    /**
     * Récupère tout les thèmes de la base de données triées par ordre alphabétique.
     *
     * @return Theme[] Liste des thèmes.
     *
     * @since 1.0.0
     * @author Arthur
     */
    public function getAllThemes(): array
    {
        try {
            return $this->orderBy('nom', 'DESC')->findAll();
        } catch (DatabaseException $e) {
            log_message('error', "Erreur getAllThemes : {exception}", ['exception' => $e]);
            return [];
        }
    }
}