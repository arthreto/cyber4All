<?php

namespace App\Models\Model_groupe_C;

use CodeIgniter\Model;

class ModelQuiz extends Model
{
    protected $table      = 'dict_quiz';
    protected $primaryKey = 'id';
    protected $returnType = 'array';

    // Nombre de questions utilisables (mot publié uniquement)
    public function compterQuestions(): int
    {
        return $this->join('mot_cle', 'mot_cle.id = dict_quiz.id_mot_cle')
            ->where('mot_cle.statut', 1)
            ->countAllResults();
    }

    // Tire $nb id de questions au hasard
    public function tirerIds(int $nb): array
    {
        $lignes = $this->select('dict_quiz.id')
            ->join('mot_cle', 'mot_cle.id = dict_quiz.id_mot_cle')
            ->where('mot_cle.statut', 1)
            ->orderBy('RAND()')
            ->findAll($nb);

        return array_column($lignes, 'id');
    }

    // Une question avec son mot
    public function questionAvecMot(int $id): ?array
    {
        return $this->select('dict_quiz.id, dict_quiz.question, dict_quiz.explication, mot_cle.mot')
            ->join('mot_cle', 'mot_cle.id = dict_quiz.id_mot_cle')
            ->where('dict_quiz.id', $id)
            ->first();
    }

    // Les id_concept corrects d'une question
    // Les concepts corrects d'une question, lus dans conceptcyber
    public function bonnesReponses(int $idQuestion): array
    {
        $ligne = $this->db->table('dict_quiz')
            ->select('conceptcyber.disponibilite AS dispo,
                  conceptcyber.integrite AS inte,
                  conceptcyber.confidentialite AS conf,
                  conceptcyber.tracabilite AS traca')
            ->join('conceptcyber', 'conceptcyber.id_mot_cle = dict_quiz.id_mot_cle')
            ->where('dict_quiz.id', $idQuestion)
            ->get()
            ->getRowArray();

        if (!$ligne) {
            return [];
        }

        $bonnes = [];
        if ((int) $ligne['dispo'] === 1) $bonnes[] = 1;
        if ((int) $ligne['inte'] === 1) $bonnes[] = 2;
        if ((int) $ligne['conf'] === 1) $bonnes[] = 3;
        if ((int) $ligne['traca'] === 1) $bonnes[] = 4;

        return $bonnes;
    }
    public function conceptPourQuestion(int $idQuestion): ?array
    {
        return $this->db->table('dict_quiz')
            ->select('conceptcyber.*')
            ->join('conceptcyber', 'conceptcyber.id_mot_cle = dict_quiz.id_mot_cle')
            ->where('dict_quiz.id', $idQuestion)
            ->get()
            ->getRowArray();
    }
}