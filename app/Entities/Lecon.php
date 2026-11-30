<?php

namespace App\Entities;

use CodeIgniter\Entity\Entity;

/**
 * Classe Lecon
 * Représente une leçon rattachée à un thème (une ligne de la table lecon).
 *
 * C'est LeconModel qui crée ces objets ($returnType = Lecon::class).
 * Une Entity se lit comme un objet : $lecon->titre, $lecon->id_theme…
 * On peut aussi lui ajouter des propriétés qui ne sont pas des colonnes :
 * LeconModel::getAllLecons() ajoute nom_theme, user_auteur et user_modificateur.
 *
 * @author Raphael
 * @since 2.0.0
 * @package Cyber4all
 */
class Lecon extends Entity
{
    /**
     * Conversion automatique des colonnes : la base renvoie tout en texte ("12"),
     * $casts les transforme en vrais types PHP (12). '?datetime' : objet date, ou null si vide.
     * Les colonnes absentes de cette liste (actif, id_auteur…) restent en texte :
     * d'où les (int) avant de les comparer, ex. (int) $lecon->actif === 1.
     */
    protected $casts = [
        'id'         => 'integer',    // ID de la leçon
        'titre'      => 'string',     // Titre de la leçon
        'contenu'    => 'string',     // Contenu de la leçon
        'id_theme'   => 'integer',    // ID du thème associé
        'date_ajout' => '?datetime',  // Date de création
        'date_modif' => '?datetime',  // Date de dernière modification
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