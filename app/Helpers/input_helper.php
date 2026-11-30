<?php

/**
 * Lit un paramètre POST ou GET sous forme d'entier
 *
 * @param string $nom    Nom du paramètre
 * @param int    $defaut Valeur si le paramètre est absent ou n'est pas un nombre
 * @return int
 */
function get_int(string $nom, int $defaut = 0): int
{
    $valeur = service('request')->getPostGet($nom);

    return is_numeric($valeur) ? (int) $valeur : $defaut;
}
