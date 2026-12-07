<?php

namespace App\Models;

use App\Entities\MotCle;
use CodeIgniter\Database\Exceptions\DatabaseException;
use CodeIgniter\Model;
use App\Entities\Categorie;

/**
 * Ce model représente la gestion de la table de liaison quiz_question
 * @author Arthur Vidal
 * @since 1.0.0
 * @package Cyber4all
 */
class QuizQuestionModel extends Model
{
    protected $DBGroup = 'tracabilite';
    protected $table = 'quiz_question';
    protected $primaryKey = 'id_question';
    protected $useAutoIncrement = false;
    protected $allowedFields = ['id_question', 'id_quiz'];
    //protected $returnType = \App\Entities\Quiz::class;

    /**
     * Récupère les identifiants des quiz auxquels une question est rattachée.
     *
     * @param int $idQuestion Identifiant de la question.
     * @return array Identifiants des quiz.
     */
    public function getIdsQuizByQuestion(int $idQuestion): array
    {
        try {
            $liaisons = $this->db->table('quiz_question')
                ->select('id_quiz')
                ->where('id_question', $idQuestion)
                ->get()
                ->getResultArray();

            return array_map('strval', array_column($liaisons, 'id_quiz'));

        } catch (DatabaseException $e) {
            log_message('error', "Erreur de récupération des liaisons quiz-question : {exception}", ['exception' => $e]);
            return [];
        }
    }


    /**
    * Met à jour les liaisons entre une question et ses quiz.
    *
    * @param int $idQuestion Identifiant de la question.
    * @param array $quiz Liste des identifiants des quiz souhaités.
    * @return bool True si la mise à jour réussit, false sinon.
    */
    public function updateLiaisons(int $idQuestion, array $quiz): bool
    {
        try {
            $builder = $this->db->table('quiz_question');

            // Récupération des quiz actuellement associés
            $existants = $builder
                ->select('id_quiz')
                ->where('id_question', $idQuestion)
                ->get()
                ->getResultArray();

            $idsExistants = array_column($existants, 'id_quiz');

            $quiz =array_unique(array_map('intval', $quiz));

            // Suppression des liaisons qui n'existent plus (avant les ajouts : le trigger
            // trig_before_insert_quiz_question refuse un ajout dans un quiz plein)
            foreach ($idsExistants as $idQuiz) {
                if (!in_array((int) $idQuiz, $quiz)
                    && ! $builder->where('id_question', $idQuestion)->where('id_quiz', $idQuiz)->delete()) {
                    return false;
                }
            }

            // Ajout des nouvelles liaisons (arrêt au premier refus de la base, pour garder son message)
            foreach ($quiz as $idQuiz) {
                if (!in_array($idQuiz, $idsExistants)
                    && ! $builder->insert(['id_question' => $idQuestion, 'id_quiz' => $idQuiz])) {
                    return false;
                }
            }

            return true;

        } catch (DatabaseException $e) {
            log_message('error', "Erreur de mise à jour des liaisons quiz-question : {exception}", ['exception' => $e]);
            return false;
        }
    }

    /**
     * Récupère les identifiants des questions rattachées à un quiz.
     *
     * @param int $idQuiz Identifiant du quiz.
     * @return array Identifiants des questions.
     */
    public function getIdsQuestionsByQuiz(int $idQuiz): array
    {
        try {
            $liaisons = $this->db->table('quiz_question')
                ->select('id_question')
                ->where('id_quiz', $idQuiz)
                ->get()
                ->getResultArray();

            return array_map('strval', array_column($liaisons, 'id_question'));

        } catch (DatabaseException $e) {
            log_message('error', "Erreur de récupération des questions d'un quiz : {exception}", ['exception' => $e]);
            return [];
        }
    }

    /**
     * Met à jour les liaisons entre un quiz et ses questions.
     *
     * @param int $idQuiz Identifiant du quiz.
     * @param array $questions Liste des identifiants des questions souhaitées.
     * @return bool True si la mise à jour réussit, false sinon.
     */
    public function updateLiaisonsQuiz(int $idQuiz, array $questions): bool
    {
        try {
            $builder = $this->db->table('quiz_question');

            $idsExistants = array_map('intval', $this->getIdsQuestionsByQuiz($idQuiz));
            $questions = array_unique(array_map('intval', $questions));

            // Suppression des liaisons qui n'existent plus (avant les ajouts : le trigger
            // trig_before_insert_quiz_question refuse un ajout dans un quiz plein)
            foreach ($idsExistants as $idQuestion) {
                if (!in_array($idQuestion, $questions, true)
                    && ! $builder->where('id_quiz', $idQuiz)->where('id_question', $idQuestion)->delete()) {
                    return false;
                }
            }

            // Ajout des nouvelles liaisons (arrêt au premier refus de la base, pour garder son message)
            foreach ($questions as $idQuestion) {
                if (!in_array($idQuestion, $idsExistants, true)
                    && ! $builder->insert(['id_question' => $idQuestion, 'id_quiz' => $idQuiz])) {
                    return false;
                }
            }

            return true;

        } catch (DatabaseException $e) {
            log_message('error', "Erreur de mise à jour des liaisons quiz-question : {exception}", ['exception' => $e]);
            return false;
        }
    }

    /**
     * Récupère les identifiants des quiz auxquels au moins une des questions est rattachée.
     *
     * @param array $idsQuestions Identifiants des questions.
     * @return array Identifiants des quiz.
     *
     * @author Raphael Bierlaire
     */
    public function getIdsQuizByQuestions(array $idsQuestions): array
    {
        $idsQuestions = array_values(array_unique(array_map('intval', $idsQuestions)));

        if ($idsQuestions === []) {
            return [];
        }

        try {
            $liaisons = $this->db->table('quiz_question')
                ->select('id_quiz')
                ->distinct()
                ->whereIn('id_question', $idsQuestions)
                ->get()
                ->getResultArray();

            return array_map('intval', array_column($liaisons, 'id_quiz'));

        } catch (DatabaseException $e) {
            log_message('error', "Erreur de récupération des quiz de plusieurs questions : {exception}", ['exception' => $e]);
            return [];
        }
    }

    /**
     * Identifiants des quiz actifs parmi ceux donnés.
     * À appeler avant une modification, puis getTitresQuizInactifsByIds() après :
     * les quiz devenus incomplets sont désactivés par les triggers de la base.
     *
     * @param array $idsQuiz Identifiants des quiz.
     * @return array Identifiants des quiz actifs.
     *
     * @author Raphael Bierlaire
     */
    public function getIdsQuizActifsByIds(array $idsQuiz): array
    {
        $idsQuiz = array_values(array_unique(array_map('intval', $idsQuiz)));

        if ($idsQuiz === []) {
            return [];
        }

        try {
            $lignes = $this->db->table('quiz')
                ->select('id')
                ->whereIn('id', $idsQuiz)
                ->where('actif', 1)
                ->get()
                ->getResultArray();

            return array_map('intval', array_column($lignes, 'id'));

        } catch (DatabaseException $e) {
            log_message('error', "Erreur de récupération des quiz actifs : {exception}", ['exception' => $e]);
            return [];
        }
    }

    /**
     * Titres des quiz inactifs parmi ceux donnés : ceux que la base a désactivés.
     *
     * @param array $idsQuiz Identifiants des quiz actifs avant la modification.
     * @return array Titres des quiz désormais inactifs.
     *
     * @author Raphael Bierlaire
     */
    public function getTitresQuizInactifsByIds(array $idsQuiz): array
    {
        $idsQuiz = array_values(array_unique(array_map('intval', $idsQuiz)));

        if ($idsQuiz === []) {
            return [];
        }

        try {
            $lignes = $this->db->table('quiz')
                ->select('titre')
                ->whereIn('id', $idsQuiz)
                ->where('actif', 0)
                ->get()
                ->getResultArray();

            return array_column($lignes, 'titre');

        } catch (DatabaseException $e) {
            log_message('error', "Erreur de récupération des quiz désactivés : {exception}", ['exception' => $e]);
            return [];
        }
    }
}
