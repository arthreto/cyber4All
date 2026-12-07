<?php

namespace App\Models;

use App\Entities\Lecon;
use CodeIgniter\Database\Exceptions\DatabaseException;
use CodeIgniter\Model;

/**
 * Ce model représente la gestion des leçons de la table lecon
 *
 * @author Raphael BIERLAIRE
 * @since 1.0.0
 * @package Cyber4all
 */
class LeconModel extends Model
{
    protected $DBGroup          = 'tracabilite';
    protected $table            = 'lecon';
    protected $primaryKey       = 'id';
    protected $useAutoIncrement = true;
    protected $returnType       = Lecon::class;
    protected $allowedFields    = ['titre', 'contenu', 'id_theme', 'id_auteur', 'id_auteur_modif', 'actif'];

    // Remplissage automatique des dates d'ajout et de modification
    protected $useTimestamps = true;
    protected $createdField  = 'date_ajout';
    protected $updatedField  = 'date_modif';

    /**
     * Récupère une leçon, active ou non.
     *
     * @param int $idLecon Identifiant de la leçon.
     *
     * @return Lecon|null La leçon ou null.
     *
     * @since 1.0.0
     * @author Raphael BIERLAIRE
     */
    public function getLeconById(int $idLecon): ?Lecon
    {
        try {
            return $this->find($idLecon);
        } catch (DatabaseException $e) {
            log_message('error', 'Erreur getLeconById : {exception}', ['exception' => $e]);
            return null;
        }
    }

    /**
     * Leçons d'un thème, dans l'ordre de création.
     *
     * @param int  $idTheme       Identifiant du thème.
     * @param bool $avecInactives true pour inclure les leçons inactives.
     *
     * @return Lecon[] Leçons du thème.
     *
     * @since 1.0.0
     * @author Raphael BIERLAIRE
     */
    public function getLeconsByTheme(int $idTheme, bool $avecInactives = false): array
    {
        try {
            $this->select('id, titre, actif')
                ->where('id_theme', $idTheme);

            if (! $avecInactives) {
                $this->where('actif', 1);
            }

            return $this->orderBy('id', 'ASC')->findAll();
        } catch (DatabaseException $e) {
            log_message('error', "Erreur getLeconsByTheme (thème {id}): {message}", [
                'id'      => $idTheme,
                'message' => $e->getMessage(),
            ]);

            return [];
        }
    }

    /**
     * Toutes les leçons pour la liste de l'administration, avec leur thème et leurs auteurs.
     *
     * @param int|null    $idTheme Thème à filtrer, null pour toutes les leçons.
     * @param string|null $tri     Colonne de tri, null pour l'ordre par défaut.
     * @param string      $ordre   Sens du tri : asc ou desc.
     * @return Lecon[] Liste des leçons.
     *
     * @since 1.0.0
     * @author Raphael BIERLAIRE
     */
    public function getAllLecons(?int $idTheme = null, ?string $tri = null, string $ordre = 'asc'): array
    {
        // Colonnes autorisées pour le tri
        $colonnesTri = [
            'titre'      => 'lecon.titre',
            'date_ajout' => 'lecon.date_ajout',
            'date_modif' => 'lecon.date_modif',
        ];

        $sens = 'ASC';
        if ($ordre === 'desc') {
            $sens = 'DESC';
        }

        try {
            $this->select('lecon.*, theme.nom AS nom_theme')
                ->join('theme', 'theme.id = lecon.id_theme');

            // Filtre par thème
            if ($idTheme !== null) {
                $this->where('lecon.id_theme', $idTheme);
            }

            if ($tri !== null && isset($colonnesTri[$tri])) {
                $this->orderBy($colonnesTri[$tri], $sens);
            } else {
                // Ordre par défaut
                $this->orderBy('lecon.id_theme', 'ASC')
                    ->orderBy('lecon.id', 'ASC');
            }

            $lecons = $this->findAll();
        } catch (DatabaseException $e) {
            log_message('error', 'Erreur getAllLecons : {exception}', ['exception' => $e]);
            return [];
        }

        // Auteur et dernier modificateur de chaque leçon
        $utilisateur_model = new UtilisateurModel();

        foreach ($lecons as $lecon) {
            $lecon->user_auteur = $lecon->id_auteur !== null
                ? $utilisateur_model->getUtilisateurById((int) $lecon->id_auteur)
                : null;

            $lecon->user_modificateur = $lecon->id_auteur_modif !== null
                ? $utilisateur_model->getUtilisateurById((int) $lecon->id_auteur_modif)
                : null;
        }

        // Tri par auteur
        if ($tri === 'auteur') {
            usort($lecons, function ($a, $b) use ($ordre): int {
                $resultat = strcasecmp((string) ($a->user_auteur->pseudo ?? ''), (string) ($b->user_auteur->pseudo ?? ''));

                if ($ordre === 'desc') {
                    $resultat = -$resultat;
                }

                return $resultat;
            });
        }

        return $lecons;
    }

    /**
     * Crée une nouvelle leçon.
     *
     * @param array $data Données de la leçon.
     *
     * @return int|false Identifiant de la leçon créée ou false.
     *
     * @since 1.0.0
     * @author Raphael BIERLAIRE
     */
    public function insertLecon(array $data): int|false
    {
        try {
            $idLecon = $this->insert($data);

            return $idLecon === false ? false : (int) $idLecon;
        } catch (DatabaseException $e) {
            log_message('error', 'Erreur insertLecon : {exception}', ['exception' => $e]);
            return false;
        }
    }

    /**
     * Modifie une leçon (sert aussi à la supprimer ou la réactiver).
     *
     * @param array $data    Colonnes à modifier.
     * @param int   $idLecon Identifiant de la leçon.
     *
     * @return bool Vrai si la modification a réussi.
     *
     * @since 1.0.0
     * @author Raphael BIERLAIRE
     */
    public function updateLecon(array $data, int $idLecon): bool
    {
        try {
            return $this->update($idLecon, $data);
        } catch (DatabaseException $e) {
            log_message('error', 'Erreur updateLecon (leçon {id}) : {message}', [
                'id'      => $idLecon,
                'message' => $e->getMessage(),
            ]);

            return false;
        }
    }

    /**
     * Identifiants des thèmes qui ont au moins une leçon active.
     *
     * @return int[]
     */
    public function getIdsThemesAvecLecon(): array
    {
        try {
            $lignes = $this->db->table($this->table)
                ->select('id_theme')
                ->where('actif', 1)
                ->groupBy('id_theme')
                ->get()
                ->getResultArray();

            return array_map('intval', array_column($lignes, 'id_theme'));
        } catch (DatabaseException $e) {
            log_message('error', 'Erreur getIdsThemesAvecLecon : {exception}', ['exception' => $e]);
            return [];
        }
    }

    /**
     * Supprime définitivement une leçon de la base.
     *
     * @param int $idLecon Identifiant de la leçon.
     * @return bool True si la suppression a réussi, false sinon.
     *
     * @author Raphael Bierlaire
     */
    public function deleteLeconById(int $idLecon): bool
    {
        try {
            return (bool) $this->delete($idLecon);

        } catch (DatabaseException $e) {
            log_message('error', "Erreur de suppression d'une leçon : {exception}", ['exception' => $e]);
            return false;
        }
    }
}
