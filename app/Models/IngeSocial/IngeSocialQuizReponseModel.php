<?php

namespace App\Models\IngeSocial;

use CodeIgniter\Model;

class IngeSocialQuizReponseModel extends Model
{
    protected $DBGroup = 'ingeSocial';
    protected $table = 'reponse';
    protected $primaryKey = 'id_rep';

//Choisi une réponse au hasard parmi toutes celles de la table "reponse"
    public function getReponseRand(): ?array
    {
        return $this->select('reponse.id_rep, reponse.libelle, reponse.mot_cle')
            ->whereIn('reponse.id_rep', static function ($builder) {
                return $builder->select('rep_id')
                    ->from('bonnereponse', true)
                    ->where('reponse', 1);
            })
            ->orderBy('RAND()', '', false)
            ->first();
    }

    //Donne 5 mauvaises réponses pour le quiz
    public function getReponsesFausse(int $exclude_id, int $n = 5): array
    {
        return $this->select('id_rep, libelle')
            ->where('id_rep !=', $exclude_id)
            ->orderBy('RAND()', '', false)
            ->findAll($n);
    }

    //Donne le nom et la desc de la bonne réponse
    public function getCoursParReponse(int $idRep): ?array
    {
        return $this->select('cours.titre, cours.explication')
            ->join('cours', 'cours.id_cours = reponse.cours_id')
            ->where('reponse.id_rep', $idRep)
            ->first();
    }
}