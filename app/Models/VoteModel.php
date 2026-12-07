<?php

namespace App\Models;

use App\Entities\Vote;
use CodeIgniter\Database\Exceptions\DatabaseException;
use CodeIgniter\Model;
use DateTime;

/**
 * Ce model représente la gestion des VoteController de la table vote
 * @author Benjamin Lorieul
 * @since 1.0.0
 * @package Cyber4all
 */
class VoteModel extends Model
{
    protected $table = 'vote';
    protected $primaryKey = 'id_vote';
    protected $useAutoIncrement = true;
    protected $allowedFields = ['id_mot_cle', 'id_utilisateur'];
    protected $returnType = Vote::class;

    /**
     * Insère un nouveau vote dans la table `vote`.
     *
     * Cette méthode ajoute un enregistrement correspondant à l'objet `Vote`
     * fourni dans la table `vote`. Si l'insertion réussit, elle retourne
     * l'identifiant du vote créé. En cas d'échec, elle retourne `false`.
     *
     * @param Vote $vote Objet Vote à insérer.
     * @return int|false ID du vote inséré si succès, false sinon.
     *
     * @throws \ReflectionException Peut être levée si l'entité Vote ne peut pas être insérée correctement.
     *
     * @since 1.0.0
     * @author Benjamin Lorieul
     */
    public function insertVote(Vote $vote): bool
    {
        try {
            if ($this->getNbVotesSemaineActuelleByUtilisateurId($vote->id_utilisateur) < NB_VOTES_MAX) {
                return $this->insert($vote, false);

            } else {
                return false;
            }
        } catch (DatabaseException $e) {
            log_message('error', "Erreur insertVote : {exception}", ['exception' => $e]);
            return false;
        }
    }

    /**
     * Supprime un vote par son identifiant, seulement s'il appartient à l'utilisateur.
     *
     * @param int $id L'identifiant du vote à supprimer.
     * @param int $idUtilisateur L'identifiant de l'utilisateur qui demande la suppression.
     * @return bool `true` si un vote a été supprimé, `false` sinon (vote inexistant ou d'un autre utilisateur).
     *
     * @since 1.0.0
     * @author Benjamin Lorieul
     */
    public function deleteVoteById(int $id, int $idUtilisateur): bool
    {
        try {
            $this->where('id_utilisateur', $idUtilisateur)->delete($id);

            return $this->db->affectedRows() > 0;
        } catch (DatabaseException $e) {
            log_message('error', "Erreur deleteVoteById : {exception}", ['exception' => $e]);
            return false;
        }
    }

    /**
     * Récupère le nombre total de votes d'un utilisateur.
     *
     * @param int $idUtilisateur Identifiant de l'utilisateur.
     * @return int Nombre total de votes.
     *
     * @since 1.0.0
     * @author Benjamin Lorieul
     */
    public function getNbVotesTotalByUtilisateurId(int $idUtilisateur): int
    {
        try {
            return $this->where('id_utilisateur', $idUtilisateur)
                ->countAllResults();
        } catch (DatabaseException $e) {
            log_message('error', "Erreur getNbVotesTotalByUtilisateurId : {exception}", ['exception' => $e]);
            return 0;
        }
    }

    /**
     * Récupère le nombre de votes d'un utilisateur depuis le lundi de la semaine en cours.
     *
     * @param int $idUtilisateur Identifiant de l'utilisateur.
     * @return int Nombre de votes depuis le début de la semaine.
     *
     * @since 1.0.0
     * @author Benjamin Lorieul
     */
    public function getNbVotesSemaineActuelleByUtilisateurId(int $idUtilisateur): int
    {
        $debutSemaine = new DateTime('monday this week');
        $debutSemaineStr = $debutSemaine->format('Y-m-d H:i:s');

        try {
            return $this->where('id_utilisateur', $idUtilisateur)
                ->where('DATE(date_vote) >=', $debutSemaineStr)
                ->countAllResults();
        } catch (DatabaseException $e) {
            log_message('error', "Erreur getNbVotesSemaineActuelleByUtilisateurId : {exception}", ['exception' => $e]);
            return 0;
        }
    }

    /**
     * Récupère un vote d'un utilisateur pour un mot-clé spécifique depuis le lundi de la semaine en cours.
     *
     * @param int $idUtilisateur Identifiant de l'utilisateur.
     * @param int $idMotCle Identifiant du mot-clé.
     * @return Vote|null Objet Vote si trouvé, sinon `null`.
     *
     * @since 1.0.0
     * @author Benjamin Lorieul
     */
    public function getUnVoteSemaineEnCours(int $idUtilisateur, int $idMotCle): ?Vote
    {
        $debutSemaine = new DateTime('monday this week');
        $debutSemaineStr = $debutSemaine->format('Y-m-d H:i:s');

        try {
            $result = $this->where('id_utilisateur', $idUtilisateur)
                ->where('id_mot_cle', $idMotCle)
                ->where('DATE(date_vote) >=', $debutSemaineStr)
                ->first();

            return $result instanceof Vote ? $result : null;
        } catch (DatabaseException $e) {
            log_message('error', "Erreur getUnVoteSemaineEnCours : {exception}", ['exception' => $e]);
            return null;
        }
    }

    /**
     * Récupère le nombre total de votes dans la table.
     *
     * @return int Nombre total de votes.
     *
     * @since 1.0.0
     * @author Benjamin Lorieul
     */
    public function getNbAllVotes(): int
    {
        try {
            return $this->countAllResults();
        } catch (DatabaseException $e) {
            log_message('error', "Erreur getNbAllVotes : {exception}", ['exception' => $e]);
            return 0;
        }
    }

    /**
     * Récupère les identifiants des mots-clés déjà votés par un utilisateur
     * depuis le lundi de la semaine en cours.
     *
     * @param int $idUtilisateur Identifiant de l'utilisateur.
     * @return int[] Tableau des identifiants des mots-clés votés. Vide si aucun.
     *
     * @since 1.0.0
     * @author Benjamin Lorieul
     */
    public function getIdMotCleVotesSemaineActuelleByUtilisateurId(int $idUtilisateur): array
    {
        $debutSemaine = new DateTime('monday this week');
        $debutSemaineStr = $debutSemaine->format('Y-m-d H:i:s');

        try {
            $results = $this->select('id_mot_cle')
                ->where('id_utilisateur', $idUtilisateur)
                ->where('DATE(date_vote) >=', $debutSemaineStr)
                ->asObject()
                ->findAll();

            $listeIdMots = [];
            foreach ($results as $result) {
                $listeIdMots[] = $result->id_mot_cle;
            }

            return $listeIdMots;
        } catch (DatabaseException $e) {
            log_message('error', "Erreur getIdMotCleVotesSemaineActuelleByUtilisateurId : {exception}", ['exception' => $e]);
            return [];
        }
    }

}