<?php

namespace App\Models;

use CodeIgniter\Database\Exceptions\DatabaseException;
use CodeIgniter\Model;

/**
 * Ce model représente la gestion de la table extrait
 *
 * @author Arthur
 * @since 2.0.0
 * @package Cyber4all
 */
class ExtraitModel extends Model
{
    protected $DBGroup = 'tracabilite';
    protected $table = 'extrait';
    protected $primaryKey = 'id';
    protected $useAutoIncrement = true;
    protected $allowedFields = ['titre', 'type', 'contenu', 'actif'];

    /**
     * Types possibles d'un extrait avec leur libellé
     */
    public const TYPES = [
        'token'   => 'Token',
        'log'     => 'Log',
        'session' => 'Session',
    ];

    /**
     * Récupère les extraits actifs, triés par type puis par titre.
     *
     * @param int|null $idExtraitGarde Extrait à garder même s'il est inactif, null pour aucun.
     * @return array Liste des extraits, vide si cela ne fonctionne pas
     */
    public function getAllExtraits(?int $idExtraitGarde = null): array
    {
        try {
            $this->groupStart()->where('actif', 1);
            if ($idExtraitGarde !== null) {
                $this->orWhere('id', $idExtraitGarde);
            }
            $this->groupEnd();

            return $this->orderBy('type', 'ASC')
                ->orderBy('titre', 'ASC')
                ->findAll();

        } catch (DatabaseException $e) {
            log_message('error', "Erreur de récupération des extraits : {exception}", ['exception' => $e]);
            return [];
        }
    }

    /**
     * Récupère les extraits de l'administration, avec leur nombre de questions.
     *
     * @param string|null $type Filtre sur un type, null pour tous les extraits.
     * @return array Liste des extraits.
     *
     * @author Arthur
     */
    public function getExtraitsAdmin(?string $type = null): array
    {
        try {
            $builder = $this->db->table($this->table)
                ->select('extrait.*, COUNT(question.id) AS nb_questions')
                // Seules les questions actives sont comptées
                ->join('question', 'question.id_extrait = extrait.id AND question.actif = 1', 'left')
                ->groupBy('extrait.id')
                ->orderBy('extrait.type', 'ASC')
                ->orderBy('extrait.titre', 'ASC');

            if ($type !== null) {
                $builder->where('extrait.type', $type);
            }

            return $builder->get()->getResultArray();

        } catch (DatabaseException $e) {
            log_message('error', "Erreur de récupération des extraits (admin) : {exception}", ['exception' => $e]);
            return [];
        }
    }

    /**
     * Récupère les questions qui utilisent un extrait
     *
     * @param int $idExtrait Identifiant de l'extrait.
     * @return array Liste des questions.
     *
     * @author Arthur
     */
    public function getQuestionsByExtrait(int $idExtrait): array
    {
        try {
            return $this->db->table('question')
                ->select('id, libelle, actif')
                ->where('id_extrait', $idExtrait)
                ->orderBy('libelle', 'ASC')
                ->get()
                ->getResultArray();

        } catch (DatabaseException $e) {
            log_message('error', "Erreur de récupération des questions d'un extrait : {exception}", ['exception' => $e]);
            return [];
        }
    }

    /**
     * Compte les questions qui utilisent un extrait, sauf éventuellement une question.
     *
     * @param int $idExtrait Identifiant de l'extrait.
     * @param int $idQuestionExclue Question à ne pas compter, 0 pour aucune.
     * @return int Nombre de questions
     *
     * @author Arthur
     */
    public function getNbQuestions(int $idExtrait, int $idQuestionExclue = 0): int
    {
        try {
            $builder = $this->db->table('question')->where('id_extrait', $idExtrait);

            if ($idQuestionExclue > 0) {
                $builder->where('id !=', $idQuestionExclue);
            }

            return $builder->countAllResults();

        } catch (DatabaseException $e) {
            log_message('error', "Erreur de comptage des questions d'un extrait : {exception}", ['exception' => $e]);
            return 0;
        }
    }

    /**
     * Crée un nouvel extrait.
     *
     * @param array $donnees Données de l'extrait
     * @return int|false Identifiant de l'extrait créé, false en cas d'erreur.
     */
    public function insertExtrait(array $donnees): int|false
    {
        try {
            $idExtrait = $this->insert($donnees);

            return $idExtrait === false ? false : (int) $idExtrait;

        } catch (DatabaseException $e) {
            log_message('error', "Erreur de création d'un extrait : {exception}", ['exception' => $e]);
            return false;
        }
    }

    /**
     * Modifie un extrait existant.
     *
     * @param array $donnees Nouvelles données
     * @param int $idExtrait Identifiant de l'extrait.
     * @return bool True si la modification a réussi, false sinon.
     */
    public function updateExtrait(array $donnees, int $idExtrait): bool
    {
        try {
            return $this->update($idExtrait, $donnees);

        } catch (DatabaseException $e) {
            log_message('error', "Erreur de modification d'un extrait : {exception}", ['exception' => $e]);
            return false;
        }
    }

    /**
     * Désactive un extrait et les questions actives qui l'utilisent.
     *
     * @param int $idExtrait Identifiant de l'extrait.
     * @return array|false Identifiants des questions désactivées, false en cas d'erreur.
     */
    public function desactiverExtrait(int $idExtrait): array|false
    {
        try {
            $this->db->transBegin();

            $idsQuestions = array_column(
                $this->db->table('question')
                    ->select('id')
                    ->where('id_extrait', $idExtrait)
                    ->where('actif', 1)
                    ->get()
                    ->getResultArray(),
                'id'
            );

            if ($idsQuestions !== []) {
                $this->db->table('question')
                    ->whereIn('id', $idsQuestions)
                    ->update(['actif' => 0]);
            }

            $this->update($idExtrait, ['actif' => 0]);

            $this->db->transCommit();
            return array_map('intval', $idsQuestions);

        } catch (DatabaseException $e) {
            $this->db->transRollback();
            log_message('error', "Erreur de désactivation d'un extrait : {exception}", ['exception' => $e]);
            return false;
        }
    }

    /**
     * Supprime définitivement un extrait de la base.
     *
     * Les questions qui l'utilisent sont d'abord détachées (id_extrait = NULL),
     * car la clé étrangère question.id_extrait bloque la suppression (RESTRICT).
     *
     * @param int $idExtrait Identifiant de l'extrait.
     * @return int|false Nombre de questions détachées, false en cas d'erreur.
     *
     * @author Raphael Bierlaire
     */
    public function deleteExtraitById(int $idExtrait): int|false
    {
        try {
            $this->db->transBegin();

            $this->db->table('question')
                ->where('id_extrait', $idExtrait)
                ->update(['id_extrait' => null]);
            $nbDetachees = $this->db->affectedRows();

            $this->delete($idExtrait);

            if ($this->db->transStatus() === false) {
                $this->db->transRollback();
                return false;
            }

            $this->db->transCommit();
            return $nbDetachees;

        } catch (DatabaseException $e) {
            $this->db->transRollback();
            log_message('error', "Erreur de suppression d'un extrait : {exception}", ['exception' => $e]);
            return false;
        }
    }

    /**
     * Réactive un extrait désactivé.
     *
     * @param int $idExtrait Identifiant de l'extrait.
     * @return bool True si la réactivation a réussi, false sinon.
     *
     * @author Raphael Bierlaire
     */
    public function reactiverExtrait(int $idExtrait): bool
    {
        try {
            return $this->update($idExtrait, ['actif' => 1]);

        } catch (DatabaseException $e) {
            log_message('error', "Erreur de réactivation d'un extrait : {exception}", ['exception' => $e]);
            return false;
        }
    }
}
