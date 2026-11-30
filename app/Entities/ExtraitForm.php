<?php

namespace App\Entities;

use CodeIgniter\Entity\Entity;

/**
 * Représente le formulaire d'un extrait
 *
 * @author Arthur
 * @since 2.0.0
 * @package Cyber4all
 */
class ExtraitForm extends Entity
{
    protected $attributes = [
        'modifier' => null,
        'titre'    => '',
        'type'     => null,
        'contenu'  => '',
    ];
}
