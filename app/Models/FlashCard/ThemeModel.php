<?php

namespace App\Models\FlashCard;

use CodeIgniter\Model;

/**
 * Modèle de gestion des thèmes, des cartes et des mots-clés.
 */
class ThemeModel extends Model
{
    protected $table = 'theme';
    protected $DBGroup = 'default2';

    // Récupère tous les thèmes.
    function getThemes()
    {
        $result = false;
        $db = db_connect('default2');
        $query = $db->table('theme')
            ->select('id,titre,libelle')
            ->get();

        if ($query->getNumRows() > 0) {
            $result = $query->getResult();
        }

        return $result;
    }

    // Récupère un thème à partir de son identifiant.
    function getTheme($idTheme)
    {
        $result = false;
        $db = db_connect('default2');
        $query = $db->table('theme')
            ->select('id, titre, libelle')
            ->where('id', $idTheme)
            ->get();

        if ($query->getNumRows() > 0) {
            $result = $query->getRow();
        }

        return $result;
    }

    // Récupère les thèmes possédant au moins une carte.
    public function getThemesAvecQuestions()
    {
        $result = false;

        $db = db_connect('default2');

        $query = $db->table('theme')
            ->select('id,titre,libelle')
            ->join('classification_card ', 'id_theme = id')
            ->groupBy('id')
            ->get();

        if ($query->getNumRows() > 0) {
            $result = $query->getResult();
        }

        return $result;
    }

    // Récupère les cartes associées à un thème.
    function getClassificationCard($idTheme)
    {
        $result = false;
        $db = db_connect('default2');
        $query = $db->table('classification_card')
            ->select('id_theme, id_card')
            ->where('id_theme', $idTheme)
            ->get();

        if ($query->getNumRows() > 0) {
            $result = $query->getResult();
        }

        return $result;
    }

    // Récupère les mots-clés vérifiés associés à une carte.
    function getVerifieMot($idCard)
    {
        $db = db_connect('default2');

        return $db->table('verifie_mots vm')
            ->select('mc.id, mc.mot')
            ->join('mots_cle mc', 'mc.id = vm.id_mots_cle')
            ->where('vm.id_card', $idCard)
            ->get()
            ->getResult();
    }

    // Récupère une question à partir de l'identifiant de sa carte.
    function getQuestionParId($idCard)
    {
        $result = false;
        $db = db_connect('default2');
        $query = $db->table('flash_card')
            ->select('id, question, expication,ex_temps')
            ->where('id', $idCard)
            ->get();

        if ($query->getNumRows() > 0) {
            $result = $query->getRow();
        }

        return $result;
    }

    // Récupère les huit mots-clés maximum associés à une carte.
    function getMotsCarte($idCard)
    {
        $db = db_connect('default2');

        return $db->table('verifie_mots vm')
            ->select('mc.id, mc.mot as libelle')
            ->join('mots_cle mc', 'mc.id = vm.id_mots_cle')
            ->where('vm.id_card', $idCard)
            ->limit(8)
            ->get()
            ->getResult();
    }

    // Récupère les mots-clés dans un ordre aléatoire.
    function getMotsAleatoires($idCarte)
    {
        $db = db_connect('default2');

        return $db->table('mots_cle')
            ->orderBy('RAND()')
            ->get()
            ->getResult();
    }

    // Récupère tous les mots-clés.
    public function getTousLesMots()
    {
        $db = db_connect('default2');

        return $db->table('mots_cle')
            ->select('id, mot')
            ->get()
            ->getResult();
    }
}
