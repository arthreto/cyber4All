<?php

namespace CodeIgniter {
    class Model
    {
        public array $calls = [];
        public $db;
        public function like($field, $value) { $this->calls[] = ['like', $field, $value]; return $this; }
        public function orderBy($field, $direction) { $this->calls[] = ['order', $field, $direction]; return $this; }
        public function paginate($limit, $group) { $this->calls[] = ['paginate', $limit, $group]; return []; }
    }
}

namespace {
    require __DIR__ . '/../app/Models/Owasp/OwaspPropositionModel.php';
    require __DIR__ . '/../app/Models/Owasp/OwaspQuizModel.php';

    class QuizAdminBuilder
    {
        public array $calls = [];
        public function table($name) { $this->calls[] = ['table', $name]; return $this; }
        public function where($field, $value) { $this->calls[] = ['where', $field, $value]; return $this; }
        public function delete() { $this->calls[] = ['delete']; return true; }
    }

    function verifierQuizAdmin($condition, $message)
    {
        if (! $condition) {
            throw new \RuntimeException($message);
        }
    }

    $model = new \App\Models\Owasp\OwaspPropositionModel();
    $model->reponsesAdmin('test', 'reponse_desc');
    verifierQuizAdmin($model->calls === [
        ['like', 'libelle_prop', 'test'], ['order', 'libelle_prop', 'DESC'],
        ['order', 'id_prop', 'DESC'], ['paginate', 8, 'reponses'],
    ], 'recherche et tri des réponses');
    $model->calls = [];
    $model->reponsesAdmin('', 'invalide');
    verifierQuizAdmin($model->calls[0] === ['order', 'id_prop', 'ASC'], 'tri inconnu');

    $quiz = new \App\Models\Owasp\OwaspQuizModel();
    $quiz->db = new QuizAdminBuilder();
    verifierQuizAdmin($quiz->retirerReponse(12, 34), 'retrait');
    verifierQuizAdmin($quiz->db->calls === [
        ['table', 'bonne_reponse'], ['where', 'question_id', 12],
        ['where', 'proposition_id', 34], ['delete'],
    ], 'retrait limité à une association');
    print "Quiz admin models OK\n";
}