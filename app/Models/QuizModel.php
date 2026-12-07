<?php

namespace App\Models;

use App\Entities\MotCle;
use CodeIgniter\Database\Exceptions\DatabaseException;
use CodeIgniter\Model;
use App\Entities\Categorie;

/**
 * Ce model représente la gestion des Themes de la table theme
 * @author Benjamin Lorieul
 * @since 1.0.0
 * @package Cyber4all
 */
class QuizModel extends Model
{
    protected $DBGroup = 'tracabilite';
    protected $table = 'quiz';
    protected $primaryKey = 'id';
    protected $useAutoIncrement = true;
    protected $allowedFields = ['id', 'titre','id_theme'];
    protected $returnType = \App\Entities\Quiz::class;

    /**
     * Récupère tout les quiz de la base de données triées par ordre alphabétique.
     *
     * @return Quiz[] Liste des quiz.
     *
     * @since 1.0.0
     * @author Arthur
     */
    public function getAllQuiz(): array
    {
        try {
            return $this->orderBy('titre', 'ASC')->findAll();
        } catch (DatabaseException $e) {
            log_message('error', "Erreur getAllQuiz : {exception}", ['exception' => $e]);
            return [];
        }
    }



    /**
     * Récupère les quiz d'un thème.
     *
     * @param int  $id              Identifiant du thème
     * @param bool $actifsSeulement true pour les quiz actifs seulement
     * @return array Liste des quiz
     */
    public function getAllQuizByTheme(int $id, bool $actifsSeulement = false): array
    {
        try {
            $this->where('id_theme', $id);

            if ($actifsSeulement) {
                $this->where('actif', 1);
            }

            return $this->orderBy('id', 'ASC')->findAll();
        } catch (DatabaseException $e) {
            log_message('error', "Erreur getAllQuiz : {exception}", ['exception' => $e]);
            return [];
        }
    }

    /**
     * Nombre de questions actives de chaque quiz d'un thème.
     *
     * @param int $idTheme Identifiant du thème
     * @return array Nombre de questions par quiz
     */
    public function getNbQuestionsActivesByQuiz(int $idTheme): array
    {
        try {
            $lignes = $this->db->table($this->table)
                ->select('quiz.id, COUNT(DISTINCT question.id) AS nb')
                ->join('quiz_question', 'quiz_question.id_quiz = quiz.id', 'left')
                ->join('question', 'question.id = quiz_question.id_question AND question.actif = 1', 'left')
                ->where('quiz.id_theme', $idTheme)
                ->groupBy('quiz.id')
                ->get()
                ->getResultArray();

            $compteurs = [];
            foreach ($lignes as $ligne) {
                $compteurs[(int) $ligne['id']] = (int) $ligne['nb'];
            }

            return $compteurs;

        } catch (DatabaseException $e) {
            log_message('error', "Erreur de comptage des questions des quiz : " . $e->getMessage());
            return [];
        }
    }

    /**
     * Garde uniquement les champs qui existent dans la table `quiz`.
     *
     * @param array $donnees Données du formulaire.
     * @return array Données filtrées.
     */
    private function filtrerColonnes(array $donnees): array
    {
        $colonnes = $this->db->getFieldNames($this->table);

        return array_intersect_key($donnees, array_flip($colonnes));
    }

    /**
     * Récupère un quiz selon sa position dans une catégorie.
     *
     * @param int $idTheme Identifiant du thème
     * @param int $position Position du quiz dans la catégorie
     *
     * @return object|null Quiz correspondant ou null
     */
    public function getQuizByPosition(int $idTheme, int $position)
    {
        if ($position < 1) {
            return null;
        }

        return $this->where('id_theme', $idTheme)
            ->orderBy('id', 'ASC')
            ->findAll()[$position - 1] ?? null;
    }

    /**
     * Crée un quiz.
     *
     * @param array $donnees Données du quiz
     * @return int|false Identifiant du quiz créé, false en cas d'échec.
     */
    public function insertQuiz(array $donnees): int|false
    {
        try {
            $idQuiz = $this->db->table($this->table)->insert($this->filtrerColonnes($donnees))
                ? $this->db->insertID()
                : false;

            return $idQuiz === false ? false : (int) $idQuiz;

        } catch (DatabaseException $e) {
            log_message('error', "Erreur de création d'un quiz : {exception}", ['exception' => $e]);
            return false;
        }
    }

    /**
     * Modifie un quiz.
     *
     * @param array $donnees Données du quiz.
     * @param int $idQuiz Identifiant du quiz.
     * @return bool True si la modification réussit, false sinon.
     */
    public function updateQuiz(array $donnees, int $idQuiz): bool
    {
        try {
            return $this->db->table($this->table)
                ->where($this->primaryKey, $idQuiz)
                ->update($this->filtrerColonnes($donnees));

        } catch (DatabaseException $e) {
            log_message('error', "Erreur de modification d'un quiz : {exception}", ['exception' => $e]);
            return false;
        }
    }

    /**
     * Récupère les quiz de l'administration, avec leur thème et leur nombre de questions.
     *
     * @param int|null $idTheme Filtre sur un thème, null ou -1 pour tous les quiz.
     * @return array Liste des quiz.
     */
    public function getQuizAdmin(?int $idTheme = null): array
    {
        try {
            $builder = $this->db->table($this->table)
                // nb_prevu : questions prévues, nb_questions : questions actives liées
                ->select('quiz.*, quiz.nb_questions AS nb_prevu, theme.nom AS theme_nom, COUNT(question.id) AS nb_questions')
                ->join('theme', 'theme.id = quiz.id_theme', 'left')
                ->join('quiz_question', 'quiz_question.id_quiz = quiz.id', 'left')
                ->join('question', 'question.id = quiz_question.id_question AND question.actif = 1', 'left')
                ->groupBy('quiz.id')
                ->orderBy('theme.nom', 'ASC')
                ->orderBy('quiz.titre', 'ASC');

            if ($idTheme !== null && $idTheme !== -1) {
                $builder->where('quiz.id_theme', $idTheme);
            }

            return $builder->get()->getResultArray();

        } catch (DatabaseException $e) {
            log_message('error', "Erreur de récupération des quiz (admin) : {exception}", ['exception' => $e]);
            return [];
        }
    }

    /**
     * Supprime définitivement un quiz de la base.
     *
     * Ses liaisons avec les questions sont supprimées par la base (ON DELETE CASCADE), les questions restent.
     *
     * @param int $idQuiz Identifiant du quiz.
     * @return bool True si la suppression a réussi, false sinon.
     *
     * @author Raphael Bierlaire
     */
    public function deleteQuizById(int $idQuiz): bool
    {
        try {
            return (bool) $this->delete($idQuiz);

        } catch (DatabaseException $e) {
            log_message('error', "Erreur de suppression d'un quiz : {exception}", ['exception' => $e]);
            return false;
        }
    }
}
