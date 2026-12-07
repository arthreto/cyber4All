<?php

namespace App\Models\AdminFlashCard;

use CodeIgniter\Model;

class AdminModel extends Model
{
    protected $DBGroup    = 'default2';
    protected $table      = 'theme';
    protected $primaryKey = 'id';
    protected $returnType = 'object';

    /* =====================  THÈMES  ===================== */

    /** Tous les thèmes avec leur nombre de cartes (->nb_cartes). */
    public function themes(): array
    {
        return $this->db->table('theme t')
            ->select('t.*, COUNT(cc.id_card) AS nb_cartes')
            ->join('classification_card cc', 'cc.id_theme = t.id', 'left')
            ->groupBy('t.id')
            ->orderBy('t.id')
            ->get()->getResult();
    }
    /**
     * Récupère un thème par son identifiant.
     */
    public function theme(int $idTheme): ?object
    {
        return $this->db->table('theme')
            ->where('id', $idTheme)
            ->get()
            ->getRow();
    }
    /** Vrai si le thème existe. */
    public function themeExiste(int $idTheme): bool
    {
        return $this->db->table('theme')->where('id', $idTheme)->countAllResults() > 0;
    }

    /** Crée un thème et retourne son id. */
    public function creerTheme(string $titre, string $libelle): int
    {
        $this->db->table('theme')->insert(['titre' => $titre, 'libelle' => $libelle]);
        return (int) $this->db->insertID();
    }

    /**
     * Supprime le thème et ses cartes. Une carte qui appartient aussi à un autre
     * thème est conservée : on retire seulement son lien avec celui-ci.
     */
    public function supprimerTheme(int $idTheme): void
    {
        $this->db->transStart();

        $orphelines = $this->db->table('classification_card c1')
            ->select('c1.id_card')
            ->where('c1.id_theme', $idTheme)
            ->where('NOT EXISTS (SELECT 1 FROM classification_card c2 WHERE c2.id_card = c1.id_card AND c2.id_theme <> ' . $idTheme . ')', null, false)
            ->get()->getResult();

        foreach ($orphelines as $o) {
            $this->supprimerCarte((int) $o->id_card);
        }

        $this->db->table('classification_card')->where('id_theme', $idTheme)->delete();
        $this->db->table('theme')->where('id', $idTheme)->delete();

        $this->db->transComplete();
    }

    /* =====================  CARTES  ===================== */

    /** Cartes d'un thème, chacune avec ->motsCles (objets id, libelle). */
    /** Une carte avec son thème (->id_theme) et ses mots (->motsCles). */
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

        $ids  = array_map(static fn($c) => (int) $c->id, $cartes);
        $mots = $this->db->table('verifie_mots v')
            ->select('v.id_card, m.id, m.mot AS libelle')
            ->join('mots_cle m', 'm.id = v.id_mots_cle')
            ->whereIn('v.id_card', $ids)
            ->orderBy('m.mot')
            ->get()->getResult();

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
     * Crée (ou modifie si $idCarte > 0) une carte, la range dans le thème
     * et remplace la liste de ses bons mots. Retourne l'id de la carte.
     *
     * @param array    $donnees question, expication, nb_mots_mini, ex_temps
     * @param string[] $mots    mots déjà nettoyés et sans doublons
     */
    public function enregistrerCarte(int $idCarte, int $idTheme, array $donnees, array $mots): int
    {
        $this->db->transStart();

        if ($idCarte > 0) {
            $this->db->table('flash_card')->where('id', $idCarte)->update($donnees);
        } else {
            $this->db->table('flash_card')->insert($donnees);
            $idCarte = (int) $this->db->insertID();
            $this->db->table('classification_card')->insert(['id_theme' => $idTheme, 'id_card' => $idCarte]);
        }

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

    /** Supprime la carte et ses liaisons (thème + bons mots). */
    public function supprimerCarte(int $idCarte): void
    {
        $this->db->transStart();
        $this->db->table('verifie_mots')->where('id_card', $idCarte)->delete();
        $this->db->table('classification_card')->where('id_card', $idCarte)->delete();
        $this->db->table('flash_card')->where('id', $idCarte)->delete();
        $this->db->transComplete();
    }

    /* =====================  MOTS-CLÉS  ===================== */

    /** Id du mot-clé ; il est créé s'il n'existe pas encore (comparaison insensible à la casse). */
    private function idMot(string $mot): int
    {
        $existant = $this->db->table('mots_cle')->where('mot', $mot)->get()->getRow();
        if ($existant) {
            return (int) $existant->id;
        }
        $this->db->table('mots_cle')->insert(['mot' => $mot]);
        return (int) $this->db->insertID();
    }
    /** Vrai si un thème porte déjà ce titre (insensible à la casse et aux accents, selon la collation de la base). */
    public function titreThemeExiste(string $titre): bool
    {
        return $this->db->table('theme')->where('titre', $titre)->countAllResults() > 0;
    }
}
