<?php

namespace App\Models\AdminFlashCard;

use CodeIgniter\Model;

/**
 * Modèle de gestion des thèmes, des cartes et des mots-clés.
 */
class AdminModel extends Model
{
    protected $DBGroup    = 'default2';
    protected $table      = 'theme';
    protected $primaryKey = 'id';
    protected $returnType = 'object';

    /* ===================== THÈMES ===================== */

    // Récupère tous les thèmes avec le nombre de cartes associées.
    public function themes(): array
    {
        return $this->db->table('theme t')
            ->select('t.*, COUNT(cc.id_card) AS nb_cartes')
            ->join('classification_card cc', 'cc.id_theme = t.id', 'left')
            ->groupBy('t.id')
            ->orderBy('t.id')
            ->get()->getResult();
    }

    // Récupère un thème à partir de son identifiant.
    public function theme(int $idTheme): ?object
    {
        return $this->db->table('theme')
            ->where('id', $idTheme)
            ->get()
            ->getRow();
    }

    // Vérifie si un thème existe.
    public function themeExiste(int $idTheme): bool
    {
        return $this->db->table('theme')->where('id', $idTheme)->countAllResults() > 0;
    }

    // Crée un nouveau thème et retourne son identifiant.
    public function creerTheme(string $titre, string $libelle): int
    {
        $this->db->table('theme')->insert(['titre' => $titre, 'libelle' => $libelle]);
        return (int) $this->db->insertID();
    }

    /**
     * Supprime un thème et ses cartes.
     * Une carte liée à plusieurs thèmes est conservée si elle appartient encore à un autre thème.
     */
    public function supprimerTheme(int $idTheme): void
    {
        $this->db->transStart();

        // Identifie les cartes qui ne sont associées à aucun autre thème.
        $orphelines = $this->db->table('classification_card c1')
            ->select('c1.id_card')
            ->where('c1.id_theme', $idTheme)
            ->where('NOT EXISTS (SELECT 1 FROM classification_card c2 WHERE c2.id_card = c1.id_card AND c2.id_theme <> ' . $idTheme . ')', null, false)
            ->get()->getResult();

        // Supprime les cartes qui ne seront plus associées à aucun thème.
        foreach ($orphelines as $o) {
            $this->supprimerCarte((int) $o->id_card);
        }

        $this->db->table('classification_card')->where('id_theme', $idTheme)->delete();
        $this->db->table('theme')->where('id', $idTheme)->delete();

        $this->db->transComplete();
    }

    /* ===================== CARTES ===================== */

    // Récupère une carte avec son thème et ses mots-clés.
    public function carte(int $idCarte): ?object
    {
        $carte = $this->db->table('flash_card f')
            ->select('f.*, cc.id_theme')
            ->join('classification_card cc', 'cc.id_card = f.id')
            ->where('f.id', $idCarte)
            ->get()->getRow();

        if (! $carte) {
            return null;
        }

        $carte->motsCles = $this->db->table('verifie_mots v')
            ->select('m.id, m.mot AS libelle')
            ->join('mots_cle m', 'm.id = v.id_mots_cle')
            ->where('v.id_card', $idCarte)
            ->orderBy('m.mot')
            ->get()->getResult();

        return $carte;
    }

    // Récupère toutes les cartes d'un thème avec leurs mots-clés.
    public function cartesDuTheme(int $idTheme): array
    {
        $cartes = $this->db->table('flash_card f')
            ->select('f.*')
            ->join('classification_card cc', 'cc.id_card = f.id')
            ->where('cc.id_theme', $idTheme)
            ->orderBy('f.id')
            ->get()->getResult();

        if (! $cartes) {
            return [];
        }

        // Récupère les mots-clés de toutes les cartes en une seule requête.
        $ids  = array_map(static fn($c) => (int) $c->id, $cartes);
        $mots = $this->db->table('verifie_mots v')
            ->select('v.id_card, m.id, m.mot AS libelle')
            ->join('mots_cle m', 'm.id = v.id_mots_cle')
            ->whereIn('v.id_card', $ids)
            ->orderBy('m.mot')
            ->get()->getResult();

        // Regroupe les mots-clés par identifiant de carte.
        $parCarte = [];
        foreach ($mots as $m) {
            $parCarte[(int) $m->id_card][] = (object) ['id' => $m->id, 'libelle' => $m->libelle];
        }

        foreach ($cartes as $c) {
            $c->motsCles = $parCarte[(int) $c->id] ?? [];
        }

        return $cartes;
    }

    /**
     * Crée ou modifie une carte, l'associe à un thème
     * et remplace la liste de ses mots-clés.
     */
    public function enregistrerCarte(int $idCarte, int $idTheme, array $donnees, array $mots): int
    {
        $this->db->transStart();

        if ($idCarte > 0) {
            // Met à jour une carte existante.
            $this->db->table('flash_card')->where('id', $idCarte)->update($donnees);
        } else {
            // Crée une nouvelle carte et l'associe au thème choisi.
            $this->db->table('flash_card')->insert($donnees);
            $idCarte = (int) $this->db->insertID();
            $this->db->table('classification_card')->insert(['id_theme' => $idTheme, 'id_card' => $idCarte]);
        }

        // Remplace les anciens mots-clés par la nouvelle liste.
        $this->db->table('verifie_mots')->where('id_card', $idCarte)->delete();
        foreach ($mots as $mot) {
            $this->db->table('verifie_mots')->insert([
                'id_mots_cle' => $this->idMot($mot),
                'id_card'     => $idCarte,
            ]);
        }

        $this->db->transComplete();
        return $idCarte;
    }

    // Supprime une carte ainsi que ses associations avec les thèmes et les mots-clés.
    public function supprimerCarte(int $idCarte): void
    {
        $this->db->transStart();
        $this->db->table('verifie_mots')->where('id_card', $idCarte)->delete();
        $this->db->table('classification_card')->where('id_card', $idCarte)->delete();
        $this->db->table('flash_card')->where('id', $idCarte)->delete();
        $this->db->transComplete();
    }

    /* ===================== MOTS-CLÉS ===================== */

    // Récupère l'identifiant d'un mot-clé ou le crée s'il n'existe pas.
    private function idMot(string $mot): int
    {
        $existant = $this->db->table('mots_cle')->where('mot', $mot)->get()->getRow();

        if ($existant) {
            return (int) $existant->id;
        }

        $this->db->table('mots_cle')->insert(['mot' => $mot]);
        return (int) $this->db->insertID();
    }

    // Vérifie si un thème portant ce titre existe déjà.
    public function titreThemeExiste(string $titre): bool
    {
        return $this->db->table('theme')->where('titre', $titre)->countAllResults() > 0;
    }
}
