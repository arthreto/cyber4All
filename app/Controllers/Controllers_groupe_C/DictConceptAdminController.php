<?php

namespace App\Controllers\Controllers_groupe_C;

use App\Models\Model_groupe_C\MotCleModel;
use App\Models\Model_groupe_C\ConceptCyberModel;
use CodeIgniter\HTTP\RedirectResponse;

/**
 * CONTRÔLEUR : gestion des termes du quiz Concept (administration, groupe C).
 *
 * QUI FAIT QUOI
 * -------------
 *  - DictAdminBaseController (parent) : vérifie que l'utilisateur est admin (sinon 404)
 *                                       (contrôle d'accès).
 *  - Cette classe                     : affiche la page des termes et traite ses 3 formulaires.
 *  - Vue affichée                     : groupe_c/admin/termes
 *                                       (qui étend le layout layoutAdmin_groupeC)
 *  - Modèles utilisés                 : MotCleModel (table mot_cle)
 *                                       et ConceptCyberModel (table conceptcyber).
 *  - Aucune requête SQL ici : tout passe par les modèles (les transactions sont dans ConceptCyberModel).
 *
 * LES 4 MÉTHODES
 * --------------
 *  GroupeC_Admin()      GET  : affiche la page (liste + formulaire de droite)
 *  GroupeC_Modifier()   POST : enregistre les cases D/I/C/T d'un terme
 *  GroupeC_Ajouter()    POST : classe un terme existant avec ses cases D/I/C/T (au moins une)
 *  GroupeC_Supprimer()  POST : retire un terme du classement
 *
 * VALIDATION : chaque méthode POST vérifie les données avec $this->validate().
 * Si c'est invalide, on redirige sans message (comme avant).
 */
class DictConceptAdminController extends DictAdminBaseController
{
    /**
     * Les 4 catégories DICT.
     * clé    = nom de la colonne dans la table conceptcyber
     * valeur = libellé affiché dans la vue
     * Source unique : sert à valider le filtre ET à remplir la vue (liste déroulante, puces, cases à cocher).
     */
    private const CATEGORIES = [
        'disponibilite'   => 'Disponibilité',
        'integrite'       => 'Intégrité',
        'confidentialite' => 'Confidentialité',
        'tracabilite'     => 'Traçabilité',
    ];

    /** Règle de validation commune : un id de terme valide (entier > 0). */
    private const REGLES_ID_MOT = [
        'id_mot_cle' => 'required|is_natural_no_zero',
    ];

    /**
     * Lit les 4 cases D/I/C/T envoyées par le formulaire (utilisée pour l'ajout ET la modification).
     * Une case cochée est envoyée avec la valeur "1", une case décochée n'est PAS envoyée du tout :
     * dans ce cas getPost() renvoie null, donc on met 0.
     *
     * Exemple de résultat : ['disponibilite' => 1, 'integrite' => 0, 'confidentialite' => 1, 'tracabilite' => 0]
     */
    private function lireCases(): array
    {
        $valeurs = [];

        foreach (self::CATEGORIES as $colonne => $libelle) {
            if ($this->request->getPost($colonne)) {
                $valeurs[$colonne] = 1; // case cochée
            } else {
                $valeurs[$colonne] = 0; // case décochée
            }
        }

        return $valeurs;
    }

    /**
     * Renvoie true si au moins une des 4 cases est cochée.
     * Règle du projet : un terme du quiz doit toujours appartenir à au moins un concept.
     */
    private function auMoinsUneCase(array $valeurs): bool
    {
        foreach ($valeurs as $valeur) {
            if ($valeur === 1) {
                return true; // on a trouvé une case cochée, pas besoin de regarder la suite
            }
        }

        return false; // aucune case cochée
    }

    /**
     * Construit la liste des concepts cochés pour l'afficher dans un message.
     * Exemple : ['disponibilite' => 1, 'integrite' => 1, ...] donne "Disponibilité, Intégrité"
     */
    private function nomsDesCasesCochees(array $valeurs): string
    {
        $noms = [];

        foreach (self::CATEGORIES as $colonne => $libelle) {
            if ($valeurs[$colonne] === 1) {
                $noms[] = $libelle; // on garde le nom du concept ("Disponibilité"...)
            }
        }

        // implode() colle les noms avec une virgule entre chaque
        return implode(', ', $noms);
    }

    /**
     * AFFICHE la page des termes (route GET /floribondant/QuizzConcept)
     */
    public function GroupeC_Admin(): string
    {
        // Les modèles = des objets qui parlent à une table de la base
        $model        = new MotCleModel();            // table mot_cle
        $modelConcept = new ConceptCyberModel();  // table conceptcyber

        // --- Barre de recherche : si on a tapé quelque chose, on filtre sur le mot ---
        $recherche = (string) $this->request->getGet('recherche'); // valeur de ?recherche=...
        if (! empty($recherche)) {
            $model->like('mot', $recherche, 'both', null, true); // "mot" contient le texte tapé
        }

        // --- Filtre par catégorie (liste déroulante D/I/C/T) ---
        $categorie = (string) $this->request->getGet('concept'); // valeur de ?concept=...
        // in_array(..., true) vérifie que la valeur est autorisée (sécurité : évite une injection SQL,
        // car la valeur sert de nom de colonne dans la requête)
        if (in_array($categorie, array_keys(self::CATEGORIES), true)) {
            $model->select('mot_cle.*')
                ->join('conceptcyber', 'conceptcyber.id_mot_cle = mot_cle.id') // on relie les 2 tables
                ->where('conceptcyber.' . $categorie, 1);                      // garde ceux dont la case = 1
        }

        // --- Données envoyées à la vue (colonne de gauche : le tableau) ---
        // On transforme la liste des concepts en tableau indexé par id du mot,
        // pour retrouver facilement les D/I/C/T d'un mot dans la vue
        $concepts = array_column($modelConcept->findAll(), null, 'id_mot_cle');

        $data['categories']    = self::CATEGORIES; // pour la liste déroulante, les puces et les cases à cocher
        $data['recherche']     = $recherche;       // pour réafficher le texte dans la barre de recherche
        $data['conceptFiltre'] = $categorie;       // pour garder la catégorie sélectionnée dans la liste
        $data['concept']       = $concepts;

        // Tous les termes (filtrés ou non), MAIS on ne garde que ceux déjà classés (présents dans conceptcyber).
        // Avant, c'était la vue qui sautait les autres avec "continue" : on le fait ici pour garder la vue sans logique.
        $data['mots'] = array_filter(
                $model->orderBy('mot', 'ASC')->findAll(),
                static fn (array $mot): bool => isset($concepts[$mot['id']])
        );
        // --- Colonne de droite : mode modification ---
        $idModif                = $this->request->getGet('modifier'); // ?modifier=12
        $data['edition']        = $idModif ? $model->find($idModif) : null;     // le terme à modifier
        $data['conceptEdition'] = $idModif ? ($concepts[$idModif] ?? null) : null; // ses cases cochées

        // --- Colonne de droite : mode ajout (?creer=1) ---
        $data['creation'] = $this->request->getGet('creer') !== null; // true si ?creer est dans l'URL

        // Liste déroulante "Terme à ajouter" : les mots pas encore classés
        $data['motsDisponibles'] = $data['creation'] ? $model->getMotsNonClasses() : [];

        // La vue étend le layout (en-tête, notice, CSS, pied de page) : plus besoin de les assembler ici
        return view('groupe_c/admin/termes', $data);
    }

    /**
     * ENREGISTRE les cases D/I/C/T d'un terme (route POST groupe_c/admin/modifier)
     * Appelée par le formulaire "Modifier les concepts cyber" de la vue.
     */
    public function GroupeC_Modifier(): RedirectResponse
    {

        // Données invalides (id absent ou incorrect) : retour à la page sans message
        if (! $this->validate(self::REGLES_ID_MOT)) {
            // Logger CI4 : les {cles} du message sont remplacées par les valeurs du tableau de contexte
            log_message('error', 'DICT modifier : données invalides ({erreurs})', [
                'erreurs' => implode(' ; ', $this->validator->getErrors()),
            ]);
            return redirect()->to(site_url('floribondant/DICT'));
        }

        $idMot = (int) $this->request->getPost('id_mot_cle'); // champ caché du formulaire

        // Le terme doit exister ET être classé (id modifié à la main, terme supprimé entre-temps...)
        $mot = (new MotCleModel())->find($idMot);
        if ($mot === null || ! (new ConceptCyberModel())->estClasse($idMot)) {
            log_message('error', 'DICT modifier : terme {id} introuvable ou non classé', ['id' => $idMot]);
            return redirect()->to(site_url('floribondant/DICT'));
        }

        // On lit les 4 cases du formulaire
        $valeurs = $this->lireCases();

        // Un terme doit avoir au moins un concept : si les 4 cases sont décochées, on refuse
        // et on revient sur le formulaire de modification avec un message d'erreur (rouge)
        if (! $this->auMoinsUneCase($valeurs)) {
            return redirect()->to(site_url('floribondant/DICT') . '?modifier=' . $idMot)
                    ->with('erreur', 'Les concepts de « ' . $mot['mot'] . ' » n\'ont pas été enregistrés : '
                            . 'coche au moins un concept cyber (D, I, C ou T).');
        }

        // modifierCases() fait tout en une transaction : enregistre les cases du terme (conceptcyber)
        // puis recalcule les bonnes réponses des questions liées. Renvoie true si tout a réussi.
        if ((new ConceptCyberModel())->modifierCases($idMot, $valeurs)) {

            log_message('info', 'DICT modifier : terme {id} « {mot} » modifié', [
                'id'  => $idMot,
                'mot' => $mot['mot'],
            ]);

            // Message de confirmation (vert) qui rappelle les concepts enregistrés
            return redirect()->to(site_url('floribondant/DICT'))
                    ->with('succes', 'Les concepts de « ' . $mot['mot'] . ' » ont été enregistrés : '
                            . $this->nomsDesCasesCochees($valeurs) . '.');
        }

        // Échec : on redirige SANS message de succès, donc pas de pop-up
        // Ici la validation a réussi : c'est la transaction qui a échoué (le validateur n'a aucune erreur à afficher)
        log_message('error', 'DICT modifier : échec de la transaction pour le terme {id}', ['id' => $idMot]);
        return redirect()->to(site_url('floribondant/DICT') . '?modifier=' . $idMot);
    }

    /**
     * CLASSE un terme existant dans le quiz (route POST groupe_c/admin/ajouter)
     * Appelée par le formulaire "Ajouter un terme" de la vue (terme + cases D/I/C/T).
     * Au moins une case doit être cochée : un terme classé appartient toujours à un concept.
     */
    public function GroupeC_Ajouter(): RedirectResponse
    {
        // Adresse du formulaire d'ajout : on y revient à chaque erreur
        $urlAjout = site_url('floribondant/DICT') . '?creer=1';

        // ÉTAPE 1 : un terme a-t-il été choisi dans la liste ? (id obligatoire et > 0)
        if (! $this->validate(self::REGLES_ID_MOT)) {
            return redirect()->to($urlAjout)
                    ->with('erreur', 'Choisis un terme dans la liste avant de cliquer sur « Ajouter ».');
        }

        $idMot        = (int) $this->request->getPost('id_mot_cle'); // id du terme choisi
        $modelConcept = new ConceptCyberModel();                     // table conceptcyber
        $modelMot     = new MotCleModel();                           // table mot_cle

        // ÉTAPE 2 : le terme existe-t-il dans le glossaire ? (l'id a pu être modifié avec F12)
        $mot = $modelMot->find($idMot); // null si aucun terme ne porte cet id
        if ($mot === null) {
            return redirect()->to($urlAjout)
                    ->with('erreur', 'Ce terme n\'existe pas dans le glossaire : choisis-en un dans la liste.');
        }

        // ÉTAPE 3 : le terme est-il déjà dans le quiz ? Si oui, on ouvre sa fiche pour modifier ses concepts
        if ($modelConcept->estClasse($idMot)) {
            return redirect()->to(site_url('floribondant/DICT') . '?modifier=' . $idMot)
                    ->with('erreur', '« ' . $mot['mot'] . ' » fait déjà partie du quiz : tu peux modifier ses concepts ci-dessous.');
        }

        // ÉTAPE 4 : au moins un concept doit être coché
        $valeurs = $this->lireCases();
        if (! $this->auMoinsUneCase($valeurs)) {
            return redirect()->to($urlAjout)
                    ->with('erreur', '« ' . $mot['mot'] . ' » n\'a pas été ajouté : coche au moins un concept cyber (D, I, C ou T).');
        }

        // ÉTAPE 5 : enregistrement dans conceptcyber (l'id du terme + ses 4 cases)
        $valeurs['id_mot_cle'] = $idMot;
        $ok = $modelConcept->insert($valeurs); // insert() renvoie false si l'enregistrement échoue

        if (! $ok) {
            log_message('error', 'DICT ajouter : échec de l\'insertion du terme {id}', ['id' => $idMot]);

            return redirect()->to($urlAjout)
                    ->with('erreur', 'Une erreur est survenue : « ' . $mot['mot'] . ' » n\'a pas été ajouté. Réessaie.');
        }

        // Tout s'est bien passé : on ouvre la fiche du terme avec un message de confirmation (vert)
        return redirect()->to(site_url('floribondant/DICT') . '?modifier=' . $idMot)
                ->with('succes', '« ' . $mot['mot'] . ' » a été ajouté au quiz avec : '
                        . $this->nomsDesCasesCochees($valeurs) . '.');
    }

    /**
     * RETIRE un terme du classement (route POST groupe_c/admin/supprimer)
     * Appelée par le bouton "Supprimer" de la vue. Le terme reste dans mot_cle (glossaire),
     * seule sa ligne dans conceptcyber est supprimée.
     */
    public function GroupeC_Supprimer(): RedirectResponse
    {
        if (! $this->validate(self::REGLES_ID_MOT)) {
            return redirect()->to(site_url('floribondant/DICT'));
        }

        $idMot = (int) $this->request->getPost('id_mot_cle');

        // retirer() renvoie true si une ligne a réellement été supprimée
        $mot = (new MotCleModel())->find($idMot);

        if ((new ConceptCyberModel())->retirer($idMot)) {

            return redirect()->to(site_url('floribondant/DICT'))
                    ->with('succes', 'Le terme « ' . $mot['mot'] . ' » a bien été supprimé du classement.');
        }

        return redirect()->to(site_url('floribondant/DICT'));
    }
}