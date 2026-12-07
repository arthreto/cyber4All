<?php

namespace App\Models\Owasp;

use CodeIgniter\Model;

/**
 * Ce model représente la gestion des contre-mesures de la table contre_mesure
 * @author Manuelle Kévin
 * @since 1.0.0
 * @package Cyber4all
 */
class OwaspContreMesureModel extends Model
{
    protected $DBGroup = 'owasp';
    protected $table = 'contre_mesure';
    protected $primaryKey = 'id_cm';
    protected $allowedFields = [
        'id_cm',
        'desc_cm',
        'prog_cm',
        'menace_id'
    ];

    /** Insère une contre-mesure et l'associe à la menace indiquée.
     * @param int $menaceId l'id de la menace auquel elle est associée
     * @param array $data tableau contenant la description et le programme de la contre-mesure
     * @return true si l'insertion a réussi
     * @author Kévin Manuelle
     * @since 1.0.0
     * @package cyber4all
     */
    public function ajouterContreMesure(int $menaceId, array $data): bool
    {
        return $this->db->table('contre_mesure')->insert([
            'menace_id' => $menaceId,
            'desc_cm' => $data['desc_cm'],
            'prog_cm' => $data['prog_cm'],
        ]);
    }

    /** Met à jour une contre-mesure seulement si elle appartient à la menace indiquée.
     * @param int $menaceId l'id de la menace auquel elle est associée
     * @param int $id l'id de la contre-mesure
     * @param array $data tableau contenant la description et le programme de la contre-mesure
     * @return true si la mise à jour a réussi
     * @author Kévin Manuelle
     * @since 1.0.0
     * @package cyber4all
     */
    public function updateContreMesure(int $menaceId, int $id, array $data): bool
    {
        return $this->db->table('contre_mesure')
            ->where('menace_id', $menaceId)
            ->where('id_cm', $id)
            ->update([
                'desc_cm' => $data['desc_cm'],
                'prog_cm' => $data['prog_cm']
            ]);
    }

    /** Supprime une seule contre-mesure en vérifiant son identifiant et sa menace parente.
     * @param int $menaceId l'id de la menace auquel elle est associée
     * @param int $id l'id de la contre-mesure
     * @return true si la suppression a réussi
     * @author Kévin Manuelle
     * @since 1.0.0
     * @package cyber4all
     */
    public function supprimerContreMesure(int $menaceId, int $id): bool
    {
        return $supprime = $this->db->table('contre_mesure')
            ->where('menace_id', $menaceId)
            ->where('id_cm', $id)
            ->delete();
    }

    /** Supprime toutes les contre-mesures rattachées à la menace indiquée.
     * @param int $menaceId Identifiant de la menace dont les contre-mesures doivent être supprimées.
     * @return true si la suppression a réussi
     * @author Kévin Manuelle
     * @since 1.0.0
     * @package Cyber4all
     */
    public function supprimerContreMesuresMenace(int $menaceId): bool
    {
        return $this->where('menace_id', $menaceId)->delete();
    }
}