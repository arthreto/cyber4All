<?php

namespace App\Models\Model_groupe_C;

use CodeIgniter\Model;

/**
 * MODÈLE : table dict_quiz (les questions du quiz Concept).
 * Fichier : app/Models/Model_groupe_C/QuestionQuizModel.php
 *
 * Les 3 méthodes creerQuestion(), modifierQuestion() et supprimerQuestion() gèrent leur propre transaction
 * ("tout ou rien") : le contrôleur n'a plus besoin de toucher à la base.
 */
class QuestionQuizModel extends Model
{
    protected $table = 'dict_quiz';
    protected $primaryKey = 'id';
    protected $useAutoIncrement = true;
    protected $allowedFields = ['id_mot_cle', 'question', 'explication'];

    /** Toutes les questions + le mot associé (colonne "mot"), les plus récentes en premier. */
    public function getAvecMot(): array
    {
        return $this->select('dict_quiz.*, mot_cle.mot')
            ->join('mot_cle', 'mot_cle.id = dict_quiz.id_mot_cle', 'left') // left = garde aussi les questions SANS terme
            ->orderBy('dict_quiz.id', 'DESC')                              // les plus récentes en premier
            ->findAll();
    }

    /** Les ids des questions liées à un terme. */
    public function getIdsParMot(int $idMot): array
    {
        return array_column(
            $this->select('id')->where('id_mot_cle', $idMot)->findAll(),
            'id'
        );
    }

    /**
     * Crée une question (reliée ou non à un terme) puis calcule ses bonnes réponses.
     * Renvoie l'id de la nouvelle question, ou 0 si quelque chose a échoué.
     *
     * Transaction : si une des requêtes échoue, tout est annulé (pas de question sans ses réponses).
     */
    public function creerQuestion(string $question, ?string $explication, ?int $idMot): int
    {
        $this->db->transStart(); // début de la transaction

        // 1. On ajoute la question. insert() renvoie l'id de la nouvelle ligne.
        $idQuestion = $this->insert([
            'question'    => $question,
            'explication' => $explication,
            'id_mot_cle'  => $idMot, // null = pas encore de terme
        ]);

        // 2. On crée ses bonnes réponses d'après les cases D/I/C/T du terme
        //    (si la question n'a pas de terme, synchroniser() ne crée aucune réponse)
        (new QuestionReponseModel())->synchroniser((int) $idQuestion, $idMot);

        $this->db->transComplete(); // fin de la transaction

        // transStatus() vaut false si une requête a échoué
        if ($this->db->transStatus() === false) {
            return 0;
        }

        return (int) $idQuestion;
    }

    /**
     * Enregistre une question et son terme associé, puis recalcule ses bonnes réponses.
     * Renvoie true si tout a réussi.
     */
    public function modifierQuestion(int $idQuestion, string $question, ?string $explication, ?int $idMot): bool
    {
        $this->db->transStart(); // transaction : tout ou rien

        $this->update($idQuestion, [
            'question'    => $question,
            'explication' => $explication,
            'id_mot_cle'  => $idMot, // le terme associé choisi dans la liste
        ]);

        // On recalcule groupe_c_css d'après les cases D/I/C/T (conceptcyber) du terme choisi
        (new QuestionReponseModel())->synchroniser($idQuestion, $idMot);

        $this->db->transComplete();

        return $this->db->transStatus();
    }

    /**
     * Supprime une question et ses bonnes réponses. Renvoie true si tout a réussi.
     */
    public function supprimerQuestion(int $idQuestion): bool
    {
        $this->db->transStart();

        // 1. D'abord ses lignes dans dict_reponse (sinon la clé étrangère peut bloquer)
        (new QuestionReponseModel())->supprimerParQuestion($idQuestion);
        // 2. Puis la question elle-même
        $this->delete($idQuestion);

        $this->db->transComplete();

        return $this->db->transStatus();
    }
}
