<?php

namespace App\Entities;

use CodeIgniter\Entity\Entity;

/**
 * Représente un quiz avec des questions
 *
 * @author Arthur
 * @since 2.0.0
 * @package Cyber4all
 */
class Quiz extends Entity
{
    /**
     * Définition des types des attributs
     */
    protected $casts = [
        'id'            => 'integer',
        'titre'           => 'string',
    ];

    /**
     * Valeurs par défaut des attributs
     */
    protected $attributes = [
        'id'            => null,
        'titre'           => null,
    ];
}
