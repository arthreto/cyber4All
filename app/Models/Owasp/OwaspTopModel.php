<?php

namespace App\Models\Owasp;

use CodeIgniter\Model;

/**
 * Ce model représente la gestion des tops
 * @author Manuelle Kévin Zakackariya Bounadja
 * @since 1.0.0
 * @package Cyber4all
 */
class OwaspTopModel extends Model
{
    protected $DBGroup = 'owasp';
    protected $table = 'tops';
    protected $primaryKey = 'id_top';
    protected $allowedFields = ['id_top', 'nom_top', 'edition_top', 'libelle_top'];
    protected $useAutoIncrement = false;
    protected $returnType = 'object';

    /** Insère un top à partir des champs autorisés par le modèle CI4.
     * @param array $data tableau associatif contenant les champs du top : id_top, nom_top, edition_top et libelle_top
     * @return true Indique si l'insertion a réussi.
     * @author Manuelle Kévin
     * @since 1.0.5
     * @package cyber4all
     */
    public function ajouterTop(array $data): bool
    {
        return $this->insert($data, false);
    }

    /** Retourne les informations d'un top.
     * @param string $top identifiant du top à récupérer
     * @return object Top correspondant
     * @return null si aucun top trouvé.
     * @author Manuelle Kévin et Zackariya Bounadja
     * @since 1.0.6
     * @package cyber4all
     */
    public function getTopById(string $top): ?object
    {
        return $this->select('id_top, nom_top, edition_top, libelle_top')
            ->find($top);
    }

    /** Retourne tous les tops sauf celui reçu, notamment pour la navigation publique.
     * @param string $top identifiant du top à exclure
     * @return array top
     * @author Manuelle Kévin et Zackariya Bounadja
     * @since 1.0.7
     * @package cyber4all
     */
    public function getAutresTops(string $top): array
    {
        return $this->select('id_top, nom_top, edition_top, libelle_top')
            ->where('id_top !=', $top)
            ->findAll();
    }

    /** Supprime le top correspondant. Cette méthode ne vérifie pas ses menaces associées.
     * @param string $id identifiant du top à supprimer
     * @return true si la suppression a réussi
     * @author Manuelle Kévin
     * @since 1.0.5
     * @package cyber4all
     */
    public function supprimerTopSansMenaces(string $id): bool
    {
        return $this->where('id_top', $id)->delete();
    }
}