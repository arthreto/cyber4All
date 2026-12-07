<?php

namespace App\Entities;

use CodeIgniter\Entity\Entity;

/**
 * Représente une leçon rattachée à un thème
 *
 * @author Raphael
 * @since 2.0.0
 * @package Cyber4all
 */
class Lecon extends Entity
{
    /**
     * Types des colonnes
     */
    protected $casts = [
        'id'         => 'integer',
        'titre'      => 'string',
        'contenu'    => 'string',
        'id_theme'   => 'integer',
        'date_ajout' => '?datetime',
        'date_modif' => '?datetime',
    ];

    /**
     * Modifie le titre de la leçon
     *
     * @param string $titre Titre de la leçon
     * @return $this
     */
    public function setTitre(string $titre): self
    {
        $this->attributes['titre'] = $titre;
        return $this;
    }
}