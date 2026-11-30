<?php

namespace App\Models;

use App\Entities\MotCle;
use CodeIgniter\Database\BaseBuilder;
use CodeIgniter\Database\Exceptions\DatabaseException;
use CodeIgniter\Model;
use App\Entities\Categorie;

/**
 * Ce model représente la gestion des Questions des Quiz
 * @author Arthur Vidal
 * @since 1.0.0
 * @package Cyber4all
 */
class QuestionModel extends Model
{
    protected $DBGroup = 'tracabilite';
    protected $table = 'question';
    protected $primaryKey = 'id';
    protected $useAutoIncrement = true;
    protected $allowedFields = ['id', 'id_theme', 'libelle','id_extrait','image','bonne_reponse','explication','actif','date_ajout','date_modif'];
    //protected $returnType = \App\Entities\Quiz::class;

    /**
     * Crée une nouvelle question dans la base de données.
     *
     * @param array $donnees Données de la question.
     * @return int|false Identifiant de la question créée ou false.
     *
     * @since 1.0.0
     * @author Arthur
     */
    public function creerQuestion(array $donnees): int|false
    {
        try {
            $idQuestion = $this->insert($donnees);

            return $idQuestion === false ? false : (int) $idQuestion;

        } catch (DatabaseException $e) {
            log_message('error', "Erreur de création d'une question : {exception}", ['exception' => $e]);
            return false;
        }
    }

    /**
     * Modifie une question existante dans la base de données.
     *
     * @param array $formData Données de la question à modifier.
     * @param int $idQuestion Identifiant de la question à modifier.
     * @return bool True si la modification a réussi, false sinon.
     */
    public function updateQuestion(array $formData, int $idQuestion): bool
    {
        try {
            return $this->update($idQuestion, $formData);

        } catch (DatabaseException $e) {
            log_message('error', "Erreur de modification d'une question : {exception}", ['exception' => $e]);
            return false;
        }
    }


    /**
     * Récupère toutes les questions avec leurs quiz.
     *
     * @return array Liste des questions.
     *
     * @since 1.0.0
     * @author Arthur
     */
    public function getAllQuestions(): array
    {
        try {
            $questions = $this->findAll();

                foreach ($questions as &$question) {
                $question['quiz'] = $this->db->table('quiz')
                    ->select('quiz.id, quiz.titre')
                    ->join('quiz_question', 'quiz_question.id_quiz = quiz.id')
                    ->where('quiz_question.id_question', $question['id'])
                    ->get()
                    ->getResultArray();
            }
            unset($question);

            return $questions;

        } catch (DatabaseException $e) {
            log_message('error', "Erreur de récupération des questions : {exception}", ['exception' => $e]);
            return [];
        }
    }


    /**
     * Récupère les questions des quiz d'un thème.
     *
     * @param int $idTheme Identifiant du thème.
     * @return array Liste des questions du thème.
     *
     * @since 1.0.0
     * @author Arthur
     */
    public function getQuestionsFromTheme(int $idTheme): array
    {
        try {
            $questions = $this->select('question.*')
                ->join('quiz_question', 'quiz_question.id_question = question.id')
                ->join('quiz', 'quiz.id = quiz_question.id_quiz')
                ->where('quiz.id_theme', $idTheme)
                ->distinct()
                ->findAll();

            foreach ($questions as &$question) {
                $question['quiz'] = $this->db->table('quiz')
                    ->select('quiz.id, quiz.titre')
                    ->join('quiz_question', 'quiz_question.id_quiz = quiz.id')
                    ->where('quiz_question.id_question', $question['id'])
                    ->where('quiz.id_theme', $idTheme)
                    ->get()
                    ->getResultArray();
            }
            unset($question);

            return $questions;

        } catch (DatabaseException $e) {
            log_message('error', "Erreur de récupération des questions du thème : {exception}", ['exception' => $e]);
            return [];
        }
    }

    /**
     * Récupère les questions associées à un Quiz avec leurs extraits éventuels.
     *
     * @param int $idQuiz Identifiant du quiz recherché.
     * @return array Liste des questions avec leurs extraits.
     */
    public function getQuestionFromQuiz(int $idQuiz): array
    {
        try {
            return $this->select('question.*, extrait.*, question.id AS id_question')
                ->join('quiz_question', 'quiz_question.id_question = question.id')
                ->join('quiz', 'quiz.id = quiz_question.id_quiz')
                ->join('extrait', 'extrait.id = question.id_extrait AND extrait.actif = 1', 'left', false)
                ->where('quiz_question.id_quiz', $idQuiz)
                ->where('question.actif', 1)
                ->distinct()
                ->findAll();

        } catch (DatabaseException $e) {
            log_message('error', "Erreur de récupération des questions du quiz : {exception}", ['exception' => $e]);
            return [];
        }
    }

    /**
     * Récupère les questions d'un thème, avec leurs quiz.
     *
     * @param int $idTheme Identifiant du thème.
     * @return array Liste des questions du thème.
     *
     * @since 2.0.0
     * @author Arthur
     */
    public function getQuestionsDuTheme(int $idTheme): array
    {
        try {
            $questions = $this->where('id_theme', $idTheme)->findAll();

            foreach ($questions as &$question) {
                $question['quiz'] = $this->db->table('quiz')
                    ->select('quiz.id, quiz.titre')
                    ->join('quiz_question', 'quiz_question.id_quiz = quiz.id')
                    ->where('quiz_question.id_question', $question['id'])
                    ->get()
                    ->getResultArray();
            }
            unset($question);

            return $questions;

        } catch (DatabaseException $e) {
            log_message('error', "Erreur de récupération des questions du thème : {exception}", ['exception' => $e]);
            return [];
        }
    }

    /**
     * Tire des questions au hasard pour le quiz aléatoire.
     *
     * @param int|null $idTheme Thème des questions, null pour tous les thèmes
     * @param int      $nb      Nombre de questions voulues
     * @return array Questions tirées
     */
    public function getQuestionsAleatoires(?int $idTheme, int $nb): array
    {
        try {
            $builder = $this->builderQuestionsJouables();

            if ($idTheme !== null) {
                $builder->where('question.id_theme', $idTheme);
            }

            return $builder->orderBy('question.id', 'RANDOM')
                ->limit($nb)
                ->get()
                ->getResultArray();
        } catch (DatabaseException $e) {
            log_message('error', "Erreur de tirage des questions aléatoires : {exception}", ['exception' => $e]);
            return [];
        }
    }

    /**
     * Recharge des questions jouables dans l'ordre des identifiants donnés.
     *
     * @param int[] $ids Identifiants des questions
     * @return array Questions dans l'ordre de $ids
     */
    public function getQuestionsJouablesParIds(array $ids): array
    {
        $ids = array_values(array_unique(array_map('intval', $ids)));

        if ($ids === []) {
            return [];
        }

        try {
            $lignes = $this->builderQuestionsJouables()
                ->whereIn('question.id', $ids)
                ->get()
                ->getResultArray();
        } catch (DatabaseException $e) {
            log_message('error', "Erreur de récupération des questions aléatoires : {exception}", ['exception' => $e]);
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
     * Nombre de questions jouables (actives, avec un thème) par thème.
     *
     * @return array<int, int> Nombre de questions par thème
     */
    public function compterQuestionsJouablesParTheme(): array
    {
        try {
            $lignes = $this->db->table($this->table)
                ->select('question.id_theme, COUNT(question.id) AS nb')
                ->join('theme', 'theme.id = question.id_theme')
                ->where('question.actif', 1)
                ->groupBy('question.id_theme')
                ->get()
                ->getResultArray();
        } catch (DatabaseException $e) {
            log_message('error', "Erreur de comptage des questions par thème : {exception}", ['exception' => $e]);
            return [];
        }

        $compteurs = [];

        foreach ($lignes as $ligne) {
            $compteurs[(int) $ligne['id_theme']] = (int) $ligne['nb'];
        }

        return $compteurs;
    }

    /**
     * Requête de base du quiz aléatoire : questions actives avec leur extrait et leur thème.
     *
     * @return BaseBuilder
     */
    private function builderQuestionsJouables(): BaseBuilder
    {
        return $this->db->table($this->table)
            ->select('question.*, extrait.*, theme.nom AS theme_nom, question.id AS id_question')
            ->join('extrait', 'extrait.id = question.id_extrait AND extrait.actif = 1', 'left', false)
            ->join('theme', 'theme.id = question.id_theme')
            ->where('question.actif', 1);
    }

    /**
     * Récupère les questions d'un thème pour le formulaire d'un quiz.
     *
     * @param int $idTheme Identifiant du thème.
     * @return array Liste des questions.
     *
     * @since 2.0.0
     * @author Arthur
     */
    public function getQuestionsAdminParTheme(int $idTheme): array
    {
        try {
            return $this->select('id, libelle, bonne_reponse, id_theme')
                ->where('id_theme', $idTheme)
                ->orderBy('libelle', 'ASC')
                ->where('actif', 1)
                ->asArray()
                ->findAll();

        } catch (DatabaseException $e) {
            log_message('error', "Erreur de récupération des questions du thème (administration) : {exception}", ['exception' => $e]);
            return [];
        }
    }
}