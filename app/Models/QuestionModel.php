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
     * Cette méthode insère les informations d'une question dans la
     * table `question` et renseigne automatiquement les dates
     * de création et de modification.
     *
     * En cas de succès, elle retourne l'identifiant de la question créée.
     * En cas d'échec, elle retourne false.
     *
     * @param array $donnees Données de la question à enregistrer.
     * @return int|false Identifiant de la question créée ou false en cas d'échec.
     *
     * @since 1.0.0
     * @author Arthur
     */
    public function creerQuestion(array $donnees): int|false
    {
        try {
            // Insertion de la question
            $idQuestion = $this->insert($donnees);

            // Retourne l'identifiant de la question créée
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
     * Récupère toutes les questions de la base de données.
     *
     * Cette méthode retourne l'ensemble des questions
     * présentes dans la table `question`.
     *
     * En cas de succès, elle retourne un tableau de questions.
     * En cas d'échec, elle retourne un tableau vide.
     *
     * @return array Liste des questions ou tableau vide en cas d'échec.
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
     * Récupère les questions associées à un thème.
     *
     * Cette méthode recherche les questions appartenant
     * aux quiz liés à un thème spécifique.
     *
     * En cas de succès, elle retourne un tableau de questions.
     * En cas d'échec, elle retourne un tableau vide.
     *
     * @param int $idTheme Identifiant du thème recherché.
     * @return array Liste des questions du thème ou tableau vide.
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
            // id_question en dernier : extrait.* écrase question.id (NULL sans extrait)
            return $this->select('question.*, extrait.*, question.id AS id_question')
                ->join('quiz_question', 'quiz_question.id_question = question.id')
                ->join('quiz', 'quiz.id = quiz_question.id_quiz')
                // Extrait supprimé (inactif) : pas affiché, la question reste jouée sans extrait
                // false : condition écrite telle quelle (le "= 1" ne doit pas être protégé comme un nom de colonne)
                ->join('extrait', 'extrait.id = question.id_extrait AND extrait.actif = 1', 'left', false)
                ->where('quiz_question.id_quiz', $idQuiz)
                ->where('question.actif', 1) // questions supprimées (inactives) exclues
                ->distinct()
                ->findAll();

        } catch (DatabaseException $e) {
            log_message('error', "Erreur de récupération des questions du quiz : {exception}", ['exception' => $e]);
            return [];
        }
    }

    /**
     * Récupère les questions d'un thème (colonne id_theme de la question), avec leurs quiz.
     *
     * Même format que getAllQuestions() : utilisée par la liste des questions
     * quand un thème est choisi dans le filtre.
     *
     * En cas de succès, elle retourne un tableau de questions.
     * En cas d'échec, elle retourne un tableau vide.
     *
     * @param int $idTheme Identifiant du thème recherché.
     * @return array Liste des questions du thème ou tableau vide.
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
     * @param int      $nb      Nombre de questions voulues (moins si le thème n'en a pas assez)
     * @return array Questions (même format que getQuestionFromQuiz(), avec theme_nom), vide en cas d'erreur
     */
    public function getQuestionsAleatoires(?int $idTheme, int $nb): array
    {
        try {
            $builder = $this->builderQuestionsJouables();

            if ($idTheme !== null) {
                $builder->where('question.id_theme', $idTheme);
            }

            // 'RANDOM' : CodeIgniter génère ORDER BY RAND() (le nom de colonne, non vide, est ignoré)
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
     * Recharge des questions jouables dans l'ordre des identifiants donnés
     * (correction du quiz aléatoire). Les ids inconnus ou inactifs sont ignorés.
     *
     * @param int[] $ids Identifiants des questions, dans l'ordre affiché
     * @return array Questions dans l'ordre de $ids, vide en cas d'erreur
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
     * @return array<int, int> [id_theme => nombre de questions], vide en cas d'erreur
     */
    public function compterQuestionsJouablesParTheme(): array
    {
        try {
            // Requête à part : select() s'ajouterait aux colonnes de builderQuestionsJouables()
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
     * Requête de base du quiz aléatoire : questions actives rattachées à un thème,
     * avec leur extrait (actif) et le nom du thème.
     * id_question est sélectionné en dernier : extrait.* écrase question.id.
     *
     * @return BaseBuilder
     */
    private function builderQuestionsJouables(): BaseBuilder
    {
        return $this->db->table($this->table)
            ->select('question.*, extrait.*, theme.nom AS theme_nom, question.id AS id_question')
            // false : condition écrite telle quelle (le "= 1" ne doit pas être protégé comme un nom de colonne)
            ->join('extrait', 'extrait.id = question.id_extrait AND extrait.actif = 1', 'left', false)
            ->join('theme', 'theme.id = question.id_theme')
            ->where('question.actif', 1);
    }

    /**
     * Récupère les questions d'un thème pour le formulaire d'un quiz.
     *
     * Un quiz ne contient que des questions de son thème : on cherche
     * les questions dont la colonne id_theme correspond, triées par énoncé.
     * Elle ne renvoie que les colonnes utiles au formulaire.
     *
     * En cas de succès, elle retourne un tableau de questions.
     * En cas d'échec, elle retourne un tableau vide.
     *
     * @param int $idTheme Identifiant du thème recherché.
     * @return array Liste des questions (id, libelle, bonne_reponse, id_theme) ou tableau vide.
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