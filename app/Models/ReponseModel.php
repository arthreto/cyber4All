<?php

namespace App\Models;

use CodeIgniter\Database\BaseBuilder;
use CodeIgniter\Database\Exceptions\DatabaseException;
use CodeIgniter\Model;

/**
 * Erreurs des utilisateurs aux quiz Vrai / Faux (table `reponse`).
 *
 * @since 2.0.0
 * @package Cyber4all
 */
class ReponseModel extends Model
{
    protected $DBGroup = 'tracabilite';
    protected $table = 'reponse';
    protected $allowedFields = ['id_utilisateur', 'id_question', 'date_reponse'];
    protected $returnType = 'array';

    /**
     * Met à jour les erreurs d'un utilisateur après la correction d'un quiz.
     *
     * @param int               $idUtilisateur Identifiant de l'utilisateur
     * @param array<int, bool>  $resultats     Résultat de chaque question
     * @return bool True si l'enregistrement a réussi, false sinon
     */
    public function enregistrerResultats(int $idUtilisateur, array $resultats): bool
    {
        if ($resultats === []) {
            return true;
        }

        $maintenant = date('Y-m-d H:i:s');

        try {
            $this->db->transStart();

            foreach ($resultats as $idQuestion => $estJuste) {
                $conditions = ['id_utilisateur' => $idUtilisateur, 'id_question' => (int) $idQuestion];

                if ($estJuste) {
                    $this->db->table($this->table)->where($conditions)->delete();
                    continue;
                }

                // Erreur déjà connue : mise à jour de la date
                $existe = $this->db->table($this->table)->where($conditions)->countAllResults() > 0;

                if ($existe) {
                    $this->db->table($this->table)->where($conditions)->update(['date_reponse' => $maintenant]);
                } else {
                    $this->db->table($this->table)->insert($conditions + ['date_reponse' => $maintenant]);
                }
            }

            $this->db->transComplete();

            return $this->db->transStatus();
        } catch (DatabaseException $e) {
            log_message('error', "Erreur d'enregistrement des erreurs de quiz : " . $e->getMessage());
            return false;
        }
    }

    /**
     * Questions ratées (et toujours actives) d'un utilisateur, les plus récentes d'abord.
     *
     * @param int      $idUtilisateur Identifiant de l'utilisateur
     * @param int|null $idTheme       Filtre sur un thème, null pour tous
     * @param int      $limite        Nombre maximum de questions, 0 pour toutes
     * @param bool     $aleatoire     True pour un ordre aléatoire
     * @return array Questions ratées
     */
    public function getErreurs(int $idUtilisateur, ?int $idTheme = null, int $limite = 0, bool $aleatoire = false): array
    {
        try {
            $builder = $this->builderQuestions()
                ->where('reponse.id_utilisateur', $idUtilisateur);

            $aleatoire
                ? $builder->orderBy('question.id', 'RANDOM')
                : $builder->orderBy('date_reponse', 'DESC');

            if ($idTheme !== null) {
                $builder->where('question.id_theme', $idTheme);
            }

            if ($limite > 0) {
                $builder->limit($limite);
            }

            return $builder->get()->getResultArray();
        } catch (DatabaseException $e) {
            log_message('error', 'Erreur de récupération des erreurs de quiz : ' . $e->getMessage());
            return [];
        }
    }

    /**
     * Recharge les questions d'une révision, dans l'ordre des identifiants donnés.
     *
     * @param int   $idUtilisateur Identifiant de l'utilisateur
     * @param int[] $ids           Identifiants des questions
     * @return array Questions dans l'ordre de $ids
     */
    public function getQuestionsByIds(int $idUtilisateur, array $ids): array
    {
        $ids = array_values(array_unique(array_map('intval', $ids)));

        if ($ids === []) {
            return [];
        }

        try {
            $lignes = $this->builderQuestions()
                ->where('reponse.id_utilisateur', $idUtilisateur)
                ->whereIn('question.id', $ids)
                ->get()
                ->getResultArray();
        } catch (DatabaseException $e) {
            log_message('error', 'Erreur de récupération des questions de révision : ' . $e->getMessage());
            return [];
        }

        $parId = array_column($lignes, null, 'id_question');
        $questions = [];

        foreach ($ids as $id) {
            if (isset($parId[$id])) {
                $questions[] = $parId[$id];
            }
        }

        return $questions;
    }

    /**
     * Nombre d'erreurs (questions actives) d'un utilisateur, par thème.
     *
     * @param int $idUtilisateur Identifiant de l'utilisateur
     * @return array<int, int> Nombre d'erreurs par thème
     */
    public function getNbErreursByTheme(int $idUtilisateur): array
    {
        try {
            $lignes = $this->db->table($this->table)
                ->select('question.id_theme, COUNT(DISTINCT reponse.id_question) AS nb')
                ->join('question', 'question.id = reponse.id_question')
                ->where('reponse.id_utilisateur', $idUtilisateur)
                ->where('question.actif', 1)
                ->groupBy('question.id_theme')
                ->get()
                ->getResultArray();
        } catch (DatabaseException $e) {
            log_message('error', 'Erreur de comptage des erreurs de quiz : ' . $e->getMessage());
            return [];
        }

        $compteurs = [];

        foreach ($lignes as $ligne) {
            $compteurs[(int) $ligne['id_theme']] = (int) $ligne['nb'];
        }

        return $compteurs;
    }

    /**
     * Requête de base : questions actives ratées, avec leur extrait et leur thème.
     *
     * @return BaseBuilder
     */
    private function builderQuestions(): BaseBuilder
    {
        return $this->db->table($this->table)
            ->select('question.*, extrait.*, theme.nom AS theme_nom, MAX(reponse.date_reponse) AS date_reponse, question.id AS id_question')
            ->join('question', 'question.id = reponse.id_question')
            ->join('extrait', 'extrait.id = question.id_extrait AND extrait.actif = 1', 'left', false)
            ->join('theme', 'theme.id = question.id_theme', 'left')
            ->where('question.actif', 1)
            ->groupBy('question.id');
    }
}
