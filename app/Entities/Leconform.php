<?php

namespace App\Entities;

use CodeIgniter\Entity\Entity;

/**
 * Cette entity représente les données du formulaire d'ajout / modification d'une leçon,
 * conservées en session entre deux envois du formulaire.
 *
 * Pourquoi un objet à part, et pas directement une Lecon ?
 * Le formulaire contient des informations qui ne sont pas des colonnes de la table :
 * 'modifier' (quelle leçon est modifiée) et les textes affichés en lecture seule
 * (pseudos des auteurs, dates déjà formatées). Il peut aussi contenir une saisie invalide,
 * qu'on réaffiche avec les erreurs sans jamais l'enregistrer.
 *
 * $attributes donne les valeurs de départ d'un formulaire vide (ajout d'une leçon).
 *
 * Remarque : le fichier s'appelle Leconform.php mais la classe LeconForm. Cela fonctionne
 * sous Windows (noms de fichiers sans casse) mais pas sur un serveur Linux : renommer
 * le fichier en LeconForm.php avant une mise en ligne.
 *
 * @since 2.0.0
 * @package Cyber4all
 * @author Raphael BIERLAIRE
 */
class LeconForm extends Entity
{
    protected $attributes = [
        'modifier'     => null, // Identifiant de la leçon modifiée, null pour un ajout
        'id_theme'     => null,
        'titre'        => '',
        'contenu'      => '',
        'actif'        => '1',  // 1 = leçon affichée sur le site, 0 = leçon supprimée (désactivée)

        // Informations en lecture seule, remplies par le contrôleur en modification
        'auteur'       => null, // Pseudo de l'auteur
        'auteur_modif' => null, // Pseudo du dernier modificateur
        'date_ajout'   => null, // Date formatée jj/mm/aaaa hh:mm
        'date_modif'   => null, // Date formatée jj/mm/aaaa hh:mm
    ];
}