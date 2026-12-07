<?php

namespace App\Entities;

use CodeIgniter\Entity\Entity;

/**
 * Représente le formulaire d'ajout / modification d'une leçon
 *
 * @since 2.0.0
 * @package Cyber4all
 * @author Raphael BIERLAIRE
 */
class LeconForm extends Entity
{
    protected $attributes = [
        'modifier'     => null,
        'id_theme'     => null,
        'titre'        => '',
        'contenu'      => '',
        'actif'        => '1',

        // Informations en lecture seule
        'auteur'       => null,
        'auteur_modif' => null,
        'date_ajout'   => null,
        'date_modif'   => null,
    ];
}