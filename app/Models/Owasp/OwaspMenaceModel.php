<?php

namespace App\Models\Owasp;

use CodeIgniter\Model;

/**
 * Ce model représente la gestion des Menaces de la table menace
 * @author Zackariya Bounadja et Manuelle Kévin
 * @since 1.0.0
 * @package Cyber4all
 */
class OwaspMenaceModel extends Model
{
    protected $DBGroup = 'owasp';
    protected $table = 'menace';
    protected $primaryKey = 'id_menace';
    protected $allowedFields = [
        'id_menace',
        'desc_menace',
        'nom_menace',
        'prog_menace',
        'tops_id'
    ];
    protected $returnType = 'object';

    /** Retourne toutes les menaces d'un top, dans l'ordre de leur identifiant.
     * @param string $id l'id du top auquel les menaces sont associées
     * @return array tableau contenant les menaces
     * @author Zackariya Bounadja et Kévin Manuelle
     * @since 1.0.7
     * @package cyber4all
     */
    public function getMenaces(string $id): array
    {
        return $this->select('id_menace, nom_menace')
            ->where('tops_id', $id)
            ->orderBy('id_menace')
            ->findAll();
    }

    /** Récupère les contre-mesures associées à une menace.
     * @param int $id l'id de la menace
     * @return array tableau contenant les contre-mesures
     * @author Zackariya Bounadja et Kévin Manuelle
     * @since 1.0.9
     * @package cyber4all
     */
    public function getMenaceContreMesures(int $id): array
    {
        return $this->db->table('contre_mesure')
            ->select('id_cm, desc_cm, prog_cm')
            ->where('menace_id', $id)
            ->get()
            ->getResult();
    }

    /** Recherche une menace par identifiant en vérifiant aussi son appartenance au top.
     * @param int $topId l'id du top auquel la menace est associée
     * @param int $id l'id de la menace
     * @return object menace trouvée
     * @return null si aucune menace n'a été trouvée
     * @author Zackariya Bounadja et Kévin Manuelle
     * @since 1.0.7
     * @package cyber4all
     */
    public function getMenace(string $top, int $id): ?object
    {
        return $this->select('desc_menace, nom_menace, prog_menace')
            ->where('tops_id', $top)
            ->where('id_menace', $id)
            ->first();
    }
    /** Met à jour le nom, la description et l'exemple de code de la menace ciblée.
     * @param int $id l'id de la menace
     * @param array $data tableau contenant le nom, la description et l'exemple de code de la menace
     * @return true si la mise à jour a réussi
     * @author Kévin Manuelle
     * @since 1.1.0
     * @package cyber4all
     */
    public function updateMenace(int $id, array $data): bool
    {
        return $this->db->table('menace')
            ->where('id_menace', $id)
            ->update([
                'desc_menace' => $data['desc_menace'],
                'nom_menace' => $data['nom_menace'],
                'prog_menace' => $data['prog_menace']
            ]);
    }
    /** Insère une menace rattaché au top fourni.
     * @param array $data tableau contenant le top, le nom, la description et l'exemple de code de la menace
     * @return true si l'insertion a réussi
     * @author Kévin Manuelle
     * @since 1.0.9
     * @package cyber4all
     */
    public function ajouterMenace(array $data): bool
    {
        return $this->db->table('menace')->insert([
            'nom_menace'  => $data['nom_menace'],
            'desc_menace' => $data['desc_menace'],
            'prog_menace' => $data['prog_menace'],
            'tops_id'     => $data['tops_id'],
        ]);
    }
    /** Supprime une menace.
     * @param int $id l'id de la menace
     * @return true si la suppression a réussi
     * @author Kévin Manuelle
     * @since 1.0.5
     * @package cyber4all
     */
    public function supprimerMenace(int $id): bool
    {
        return $this->delete($id);
    }

    /** Supprime toutes les menaces du top donné.
     * @param int $topId l'id du top auquel les menaces sont associées
     * @return true si la suppression a réussi
     * @author Kévin Manuelle
     * @since 1.0.6
     * @package cyber4all
     */
    public function supprimerMenacesTop(string $topId): bool
    {
        return $this->where('tops_id', $topId)->delete();
    }
}