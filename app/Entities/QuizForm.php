<?php

namespace App\Entities;

use CodeIgniter\Entity\Entity;

/**
 * Représente le formulaire d'ajout / de modification d'un quiz
 *
 * @author Arthur
 * @since 2.0.0
 * @package Cyber4all
 */
class QuizForm extends Entity
{
    protected $attributes = [
        'modifier'    => 0,
        'id_theme'    => null,
        'titre'       => '',
        'description' => '',
        'nb_questions' => 10,
        'actif'       => '1',
        'questions'   => [],
    ];
}