<?php

namespace App\Models;

use App\Entities\Lecon;
use CodeIgniter\Database\Exceptions\DatabaseException;
use CodeIgniter\Model;

/**
 * Ce model représente la gestion des leçons de la table lecon
 *
 * À savoir :
 * - $returnType = Lecon::class : chaque leçon est renvoyée en objet Lecon ($lecon->titre),
 *   pas en tableau ($lecon['titre']).
 * - $allowedFields : seules ces colonnes peuvent être écrites par insert() / update().
 *   Une autre clé dans les données est ignorée sans erreur (ex. 'modifier' du formulaire).
 * - $useTimestamps : date_ajout et date_modif sont remplies automatiquement par CodeIgniter.
 * - Une leçon « supprimée » n'est pas effacée : elle passe à actif = 0 (voir AdminLeconController).
 * - Chaque méthode attrape les erreurs SQL (DatabaseException), les écrit dans les logs
 *   (writable/logs) et renvoie une valeur vide (null, [] ou false) au lieu de planter la page.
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
     * Récupère une leçon complète (toutes ses colonnes), active ou non.
     *
     * @param int $idLecon Identifiant de la leçon à récupérer.
     *
     * @return Lecon|null La leçon, ou null si elle n'existe pas ou en cas d'erreur.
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
     * Leçons d'un thème, dans l'ordre de création (sommaire et navigation de la partie publique).
     *
     * Seuls id, titre et actif sont chargés : le contenu (long) n'est pas utile pour un sommaire.
     *
     * Point important — $avecInactives :
     * l'adresse publique d'une leçon est sa POSITION dans le thème (theme/2/3 = 3e leçon du thème 2).
     * Si une leçon inactive était retirée de la liste, toutes les leçons suivantes changeraient
     * de position, donc d'adresse (liens et favoris cassés). ThemeController demande donc les leçons
     * AVEC les inactives pour calculer les positions, puis ignore les inactives à l'affichage.
     *
     * @param int  $idTheme       Identifiant du thème dont on veut les leçons.
     * @param bool $avecInactives true : inclure les leçons inactives (calcul des positions).
     *
     * @return Lecon[] Leçons (id, titre, actif), vide si aucune leçon ou en cas d'erreur.
     *
     * @since 1.0.0
     * @author Raphael BIERLAIRE
     */
    public function getLeconsByTheme(int $idTheme, bool $avecInactives = false): array
    {
        try {
            // La requête se construit en plusieurs instructions : select() et where() s'ajoutent
            // sur le modèle, puis findAll() exécute le tout et remet le modèle à zéro.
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
     * Chaque leçon reçoit en plus :
     * - nom_theme         : nom du thème (JOIN sur la table theme)
     * - user_auteur       : utilisateur qui l'a créée (objet, ou null)
     * - user_modificateur : dernier utilisateur qui l'a modifiée (objet, ou null)
     *
     * Point difficile — les auteurs :
     * les utilisateurs sont dans une AUTRE base de données que les leçons. Un JOIN SQL
     * est donc impossible : on cherche l'auteur de chaque leçon avec UtilisateurModel
     * (une requête par leçon). Pour la même raison, le tri par auteur ne peut pas être fait
     * en SQL (ORDER BY) : il est fait en PHP, après le chargement, avec usort().
     *
     * Tris possibles ($tri) : titre, theme, auteur, date_ajout, date_modif.
     * Sans tri : par thème, puis par ordre de création.
     *
     * @param int|null    $idTheme Identifiant du thème pour filtrer, null pour toutes les leçons.
     * @param string|null $tri     Colonne de tri (voir ci-dessus), null pour l'ordre par défaut.
     * @param string      $ordre   Sens du tri : asc ou desc.
     * @return Lecon[] Tableau d'objets `Lecon`, vide en cas d'erreur.
     *
     * @since 1.0.0
     * @author Raphael BIERLAIRE
     */
    public function getAllLecons(?int $idTheme = null, ?string $tri = null, string $ordre = 'asc'): array
    {
        // Clé reçue du contrôleur ($tri) → colonne SQL. Passer par ce tableau empêche
        // d'insérer dans le ORDER BY un texte venu de l'URL (injection SQL).
        // 'auteur' n'y est pas : ce tri se fait plus bas, en PHP.
        $colonnesTri = [
            'titre'      => 'lecon.titre',
            'theme'      => 'theme.nom',
            'date_ajout' => 'lecon.date_ajout',
            'date_modif' => 'lecon.date_modif',
        ];

        $sens = 'ASC';
        if ($ordre === 'desc') {
            $sens = 'DESC';
        }

        try {
            // JOIN (interne) : une leçon dont le thème n'existe plus n'apparaît pas dans la liste
            $this->select('lecon.*, theme.nom AS nom_theme')
                ->join('theme', 'theme.id = lecon.id_theme');

            // Filtre facultatif : uniquement les leçons du thème choisi
            if ($idTheme !== null) {
                $this->where('lecon.id_theme', $idTheme);
            }

            if ($tri !== null && isset($colonnesTri[$tri])) {
                // Tri demandé par la liste de l'administration
                $this->orderBy($colonnesTri[$tri], $sens);
            } else {
                // Ordre par défaut : par thème, puis par le champ id en ASC
                $this->orderBy('lecon.id_theme', 'ASC')
                    ->orderBy('lecon.id', 'ASC');
            }

            $lecons = $this->findAll();
        } catch (DatabaseException $e) {
            log_message('error', 'Erreur getAllLecons : {exception}', ['exception' => $e]);
            return [];
        }

        // Utilisateurs dans une autre base : une recherche par leçon (pas de JOIN possible)
        $utilisateurModel = new UtilisateurModel();

        foreach ($lecons as $lecon) {
            // Auteur et dernier modificateur (null si absent ou introuvable).
            // Les objets Lecon acceptent de nouvelles propriétés : elles sont lues par la vue adminLecons.php.
            $lecon->user_auteur = $lecon->id_auteur !== null
                ? $utilisateurModel->getUtilisateurById((int) $lecon->id_auteur)
                : null;

            $lecon->user_modificateur = $lecon->id_auteur_modif !== null
                ? $utilisateurModel->getUtilisateurById((int) $lecon->id_auteur_modif)
                : null;
        }

        // Tri par auteur : le pseudo est dans une autre base, on trie donc en PHP.
        // usort() compare les leçons deux par deux avec une fonction anonyme (sans nom) :
        // elle renvoie un nombre négatif si $a passe avant $b, positif si $b passe avant $a, 0 si égalité.
        // strcasecmp() compare deux textes sans tenir compte des majuscules.
        // Inverser le signe (-$resultat) inverse l'ordre : c'est le tri décroissant.
        // « use ($ordre) » rend la variable $ordre utilisable dans la fonction anonyme.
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
     * Crée une nouvelle leçon (dates remplies automatiquement).
     *
     * @param array $data Données de la leçon (id_theme, titre, contenu, actif, id_auteur).
     *
     * @return int|false Identifiant de la leçon créée, ou false en cas d'erreur.
     *
     * @since 1.0.0
     * @author Raphael BIERLAIRE
     */
    public function creerLecon(array $data): int|false
    {
        try {
            // insert() renvoie l'id de la nouvelle ligne, ou false si l'insertion échoue
            $idLecon = $this->insert($data);

            return $idLecon === false ? false : (int) $idLecon;
        } catch (DatabaseException $e) {
            log_message('error', 'Erreur creerLecon : {exception}', ['exception' => $e]);
            return false;
        }
    }

    /**
     * Modifie une leçon (date_modif remplie automatiquement).
     * Sert aussi à la supprimer / réactiver : updateLecon(['actif' => 0], $id).
     *
     * @param array $data    Colonnes à modifier (seules celles données changent).
     * @param int   $idLecon Identifiant de la leçon à modifier.
     *
     * @return bool Vrai si la modification a réussi, faux sinon.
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
     * Efface DÉFINITIVEMENT une leçon de la base.
     *
     * N'est plus utilisée : le bouton « Supprimer » de l'administration désactive la leçon
     * (updateLecon(['actif' => 0])) pour pouvoir la réactiver. Gardée pour un éventuel nettoyage.
     *
     * @param int $idLecon Identifiant de la leçon à supprimer.
     *
     * @return bool Vrai si la leçon a été supprimée, faux sinon.
     *
     * @since 1.0.0
     * @author Raphael BIERLAIRE
     */
    public function supprimerLecon(int $idLecon): bool
    {
        try {
            $this->delete($idLecon);

            // delete() ne signale pas un id inexistant : affectedRows() dit si une ligne a vraiment disparu
            return $this->db->affectedRows() > 0;
        } catch (DatabaseException $e) {
            log_message('error', 'Erreur supprimerLecon (leçon {id}) : {message}', [
                'id'      => $idLecon,
                'message' => $e->getMessage(),
            ]);

            return false;
        }
    }

    /**
     * Identifiants des thèmes qui ont au moins une leçon active (menu « Comprendre les accès »).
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
}
