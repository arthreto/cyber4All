<?php

namespace App\Models\Owasp;

use CodeIgniter\Model;
use CodeIgniter\Database\BaseBuilder;

/**
 * Ce model représente la gestion des Categorie de la table categories
 * @author Kévin Manuelle et Zackariya Bounadja
 * @since 1.0.0
 * @package Cyber4all
 */
class OwaspQuizModel extends Model
{
    protected $DBGroup = 'owasp';
    protected $table = 'question';
    protected $primaryKey = 'id_ques';
    protected $allowedFields = ['libelle_ques', 'menace_id'];

    /** Récupère les questions pour l'administration avec recherche, tri et pagination.
     * La recherche porte sur le libellé ; un ordre non reconnu utilise le tri par identifiant croissant.
     * @param string $recherche Texte recherché dans les libellés, ou chaîne vide pour désactiver la recherche.
     * @param string $ordre Clé de tri : id_asc, id_desc, question_asc ou question_desc.
     * @param int $parPage Nombre de questions par page.
     * @return array Questions de la page courante.
     * @author Zackariya Bounadja
     * @since 1.1.7
     * @package cyber4all
     */
    public function questionsAdmin(string $recherche, string $ordre, int $parPage = 8): array
    {
        $tris = [
            'id_asc' => ['id_ques', 'ASC'],
            'id_desc' => ['id_ques', 'DESC'],
            'question_asc' => ['libelle_ques', 'ASC'],
            'question_desc' => ['libelle_ques', 'DESC'],
        ];
        [$colonne, $direction] = $tris[$ordre] ?? $tris['id_asc'];

        if ($recherche !== '') {
            $this->like('libelle_ques', $recherche);
        }

        return $this->orderBy($colonne, $direction)->paginate($parPage);
    }

    /** Retourne les propositions disponibles.
     * @return array Propositions disponibles.
     * @author Zackariya Bounadja
     * @since 1.0.5
     * @package cyber4all
     */

    public function propositions(): array
    {
        return $this->db->table('proposition')->orderBy('id_prop')->get()->getResultArray();
    }

    /** Recherche une proposition.
     * @param int $id l'id de la proposition
     * @param bool $question indique si la recherche est pour une question ou une proposition
     * @return array Proposition trouvée
     * @return null si non trouvée.
     * @author Zackariya Bounadja
     * @since 1.2.2
     * @package cyber4all
     */
    public function associerReponse(int $questionId, int $propositionId): bool
    {
        $existe = $this->db->table('bonne_reponse')
            ->where('question_id', $questionId)
            ->where('proposition_id', $propositionId)
            ->countAllResults();
        if ($existe > 0) {
            return false;
        }

        return $this->db->table('bonne_reponse')->insert([
            'question_id' => $questionId,
            'proposition_id' => $propositionId,
        ]);
    }

    /** Retire une proposition.
     * @param int $questionId l'id de la question
     * @param int $propositionId l'id de la proposition
     * @return bool true si la proposition a été retirée, false sinon.
     * @return null si non trouvée.
     * @author Zackariya Bounadja
     * @since 1.2.2
     * @package cyber4all
     */
    public function retirerReponse(int $questionId, int $propositionId): bool
    {
        return $this->db->table('bonne_reponse')
            ->where('question_id', $questionId)
            ->where('proposition_id', $propositionId)
            ->delete();
    }

    public function questionsAffectees(int $propositionId): array
    {
        return $this->db->table('bonne_reponse')
            ->select('question.id_ques, question.libelle_ques')
            ->join('question', 'question.id_ques = bonne_reponse.question_id')
            ->where('bonne_reponse.proposition_id', $propositionId)
            ->orderBy('question.id_ques', 'ASC')
            ->get()->getResultArray();
    }

    public function questionsPerdantDerniereBonneReponse(int $propositionId): array
    {
        return $this->db->table('bonne_reponse')
            ->select('question.id_ques, question.libelle_ques')
            ->join('question', 'question.id_ques = bonne_reponse.question_id')
            ->where('bonne_reponse.proposition_id', $propositionId)
            ->whereIn('question.id_ques', static function (BaseBuilder $builder) {
                return $builder->select('question_id')
                    ->from('bonne_reponse')
                    ->groupBy('question_id')
                    ->having('COUNT(*)', 1);
            })
            ->orderBy('question.id_ques', 'ASC')
            ->get()->getResultArray();
    }

    public function supprimerElementQuiz(int $id, bool $question): bool
    {
        $colonne = $question ? 'question_id' : 'proposition_id';
        $table = $question ? 'question' : 'proposition';
        $cle = $question ? 'id_ques' : 'id_prop';

        $this->db->transBegin();
        try {
            $liensSupprimes = $this->db->table('bonne_reponse')->where($colonne, $id)->delete();
            $elementSupprime = $liensSupprimes && $this->db->table($table)->where($cle, $id)->delete();
            if (! $elementSupprime || $this->db->affectedRows() !== 1 || ! $this->db->transStatus()) {
                $this->db->transRollback();
                return false;
            }
            return $this->db->transCommit();
        } catch (\Throwable $e) {
            $this->db->transRollback();
            log_message('error', 'Suppression du quiz impossible : {message}', ['message' => $e->getMessage()]);
            return false;
        }
    }

    /** Crée une question et, si elle est fournie, associe sa bonne réponse dans une transaction.
     * @param string $libelle le libellé de la question
     * @param int $menaceId l'id de la menace associée à la question
     * @param int|null $propositionId l'id de la proposition associée à la question
     *  @author Zackariya Bounadja
     *  @since 1.1.6
     *  @package cyber4all
     */

      public function ajouterQuestion(string $libelle, int $menaceId, ?int $propositionId): bool
    {
        $this->db->transStart();
        $id = $this->insert(['libelle_ques' => $libelle, 'menace_id' => $menaceId]);
        if ($id === false) {
            $this->db->transRollback();
            return false;
        }
        if ($propositionId !== null) {
            $this->db->table('bonne_reponse')->insert(['question_id' => $id, 'proposition_id' => $propositionId]);
        }
        $this->db->transComplete();

        return $this->db->transStatus();
    }

    /** N questions au hasard, uniquement celles du top demandé (question -> menace -> tops).
     * @param int $idTop l'id du top auquel les questions sont associées
     * @param int $nb le nombre de questions à retourner
     * @author Zackariya Bounadja
     * @since 1.0.0
     * @package cyber4all
     */
    public function questionsAleatoires(string $idTop, int $nb, int $nbChoix = 4): array
    {
        if ($this->db->table('proposition')->countAllResults() < $nbChoix) {
            return [];
        }

        $questions = $this->select('question.id_ques AS id_question, question.libelle_ques AS texte_question')
            ->join('menace', 'menace.id_menace = question.menace_id')
            ->where('menace.tops_id', $idTop)
            ->whereIn('question.id_ques', static function (BaseBuilder $builder) {
                return $builder->select('question_id')
                    ->from('bonne_reponse')
                    ->join('proposition', 'proposition.id_prop = bonne_reponse.proposition_id')
                    ->groupBy('question_id');
            })
            ->orderBy('question.id_ques', 'RANDOM')
            ->findAll();

        return array_slice($questions, 0, $nb);
    }

    /** Renvoie les bonnes réponses d'une question (choisies automatiquement via la table bonne_reponse).
     * @param int $idQues l'id de la question
     * @author Zackariya Bounadja
     * @since 1.0.0
     * @package cyber4all
     */
    public function bonnesReponses(int $idQues): array
    {
        return $this->db->table('bonne_reponse')
            ->select('proposition.id_prop, proposition.libelle_prop')
            ->join('proposition', 'proposition.id_prop = bonne_reponse.proposition_id')
            ->where('bonne_reponse.question_id', $idQues)
            ->get()->getResultArray();
    }

    /** Renvoie des choix incorrects au hasard, en excluant la réponse correcte retenue si son identifiant est fourni.
     * @param int $idQues l'id de la question
     * @param int $nb le nombre de mauvaises réponses à retourner
     * @param int|null $idBonneReponse identifiant de la réponse correcte retenue pour le quiz
     * @author Zackariya Bounadja
     * @since 1.0.0
     * @package cyber4all
     */
    public function mauvaisesReponses(int $idQues, int $nb, ?int $idBonneReponse = null): array
    {
        if ($nb <= 0) {
            return [];
        }

        $builder = $this->db->table('proposition')->select('id_prop, libelle_prop');
        if ($idBonneReponse !== null) {
            $builder->where('id_prop !=', $idBonneReponse);
        } else {
            $builder->whereNotIn('id_prop', static function (BaseBuilder $b) use ($idQues) {
                return $b->select('proposition_id')->from('bonne_reponse')->where('question_id', $idQues);
            });
        }

        return $builder->orderBy('id_prop', 'RANDOM')
            ->limit($nb)
            ->get()->getResultArray();
    }

    /** Ids des bonnes réponses (pour la correction côté serveur
     * @param int $idQues l'id de la question
     * @author Zackariya Bounadja
     * @since 1.0.0
     * @package cyber4all
     */
    public function idsBonnesReponses(int $idQues): array
    {
        return array_map('intval', array_column($this->bonnesReponses($idQues), 'id_prop'));
    }
}
