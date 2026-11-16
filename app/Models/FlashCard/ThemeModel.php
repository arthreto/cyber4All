<?php

namespace App\Models\FlashCard;

use CodeIgniter\Model;

class ThemeModel extends Model
{
    protected $table      = 'theme';
    protected $DBGroup    = 'default2';

    function getThemes()
    {
        $result = false;
        $db = db_connect('default2');
        $query = $db->table('theme')
            ->select ('id,titre,libelle')
            ->get();
        if ($query->getNumRows() > 0) {
            $result = $query->getResult();
        }
        return $result;
    }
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
    function getQuestionParId($idCard)
    {
        $result = false;
        $db = db_connect('default2');
        $query = $db->table('flash_card')
            ->select('id, question, expication')
            ->where('id', $idCard)
            ->get();
        if ($query->getNumRows() > 0) {
            $result = $query->getRow();
        }
        return $result;
    }
}

