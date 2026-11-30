<?php

namespace App\Entities;

use CodeIgniter\Entity\Entity;

/**
 * Représente le formulaire de Question
 *
 * @author Arthur
 * @since 2.0.0
 * @package Cyber4all
 */
class QuestionForm extends Entity
{
    protected $attributes = [
        'modifier' => null,
        'id_theme' => null,
        'quiz' => [],
        'libelle' => '',
        'image' => '',
        'image_envoyee' => null,
        'extrait_mode' => 'aucun',
        'id_extrait' => null,
        'extrait_titre' => '',
        'extrait_type' => '',
        'extrait_contenu' => '',
        'bonne_reponse' => null,
        'explication' => '',
        'actif' => '1',
    ];
}
