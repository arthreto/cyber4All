<?php

namespace App\Entities;

use CodeIgniter\Entity\Entity;

/**
 *Cette classe représente la redirection vers un lien externe
 * sous forme de tuile
 *
 * @author Benjamin Lorieul
 * @since 1.0.0
 * @package Cyber4all
 */
class LienUtile extends Entity
{
    /**
    * Valeurs par défaut des attributs
    */
    protected $attributes = [
        'id'            => null, // Identifiant unique du lien
        'titre'         => null, // Titre du lien
        'description'   => null, // description du lien
        'lien'          => null // URL du lien
    ];

    /**
     * Les attributs par défaut de l'entité
     */
    protected $casts = [
        'id'            => 'integer',
        'titre'         => 'string',
        'description'   => 'string',
        'lien'          => 'string'
    ];

    /**
     * afficherLienUtile permet d'afficher la redirection sous forme de tuile
     * @param LienUtile $lienUtile La redirection
     * @return string code html de la tuile
     * @author Benjamin Lorieul 
     * @since 1.0.0
     */
    public function afficherLienUtile(LienUtile $lienUtile):string{
        // Les liens déjà en base ne sont affichés que s'ils sont en http(s)
        $lien = (string) $this->lien;
        $schema = strtolower((string) parse_url($lien, PHP_URL_SCHEME));
        $href = in_array($schema, ['http', 'https'], true) ? esc($lien, 'attr') : '#';
        $titre = esc((string) $this->titre);
        $titreAttr = esc((string) $this->titre, 'attr');
        $description = esc((string) $this->description);

        $tuiles=("
        <div class='tuiles-wrapper'>
            <a href='{$href}' class='tuile-container'
            target='_blank' rel='noopener noreferrer' title='{$titreAttr} - nouvelle fenêtre'>
                <div class='tuile-title'>
                    <h2>{$titre}</h2>
                    <p>{$description}</p>
                </div>
                <i class='fa-solid fa-up-right-from-square'></i>
            </a>
        </div>
        ");
        return $tuiles;
    }
}