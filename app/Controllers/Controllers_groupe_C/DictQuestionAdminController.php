<?php

namespace App\Controllers\Controllers_groupe_C;

use App\Models\Model_groupe_C\MotCleModel;
use App\Models\Model_groupe_C\QuestionQuizModel;
use CodeIgniter\HTTP\RedirectResponse;

/**
 * CONTRÔLEUR : gestion des questions du quiz Concept (administration, groupe C).
 *
 * QUI FAIT QUOI
 * -------------
 *  - DictAdminBaseController (parent) : vérifie que l'utilisateur est admin (sinon 404)
 *                                       (contrôle d'accès).
 *  - Cette classe                     : affiche la page des questions et traite ses 3 formulaires.
 *  - Vue affichée                     : groupe_c/admin/questions
 *                                       (qui étend le layout layoutAdmin_groupeC)
 *  - Modèles utilisés                 : QuestionQuizModel (dict_quiz) et MotCleModel (liste des termes classés et leurs concepts).
 *  - Aucune requête SQL ici : tout passe par les modèles (les transactions sont dans QuestionQuizModel).
 *
 * LES 4 MÉTHODES
 * --------------
 *  GroupeC_Questions()          GET  : affiche la page (liste + formulaire de droite)
 *  GroupeC_AjouterQuestion()    POST : crée une question, reliée ou non à un terme
 *  GroupeC_ModifierQuestion()   POST : enregistre une question et son terme associé
 *  GroupeC_SupprimerQuestion()  POST : supprime une question et ses bonnes réponses
 *
 * VALIDATION : chaque méthode POST vérifie les données avec $this->validate().
 * MESSAGES   : chaque opération renvoie un message flash 'succes' (vert) ou 'erreur' (rouge).
 *              Un message flash est gardé en session pour UNE seule page : il s'affiche après la redirection.
 */
class DictQuestionAdminController extends DictAdminBaseController
{
    /** Lettre affichée pour chaque concept dans la liste des termes. Exemple : "Adresse IP (D I C)". */
    private const LETTRES_CONCEPTS = [
        'disponibilite'   => 'D',
        'integrite'       => 'I',
        'confidentialite' => 'C',
        'tracabilite'     => 'T',
    ];

    /** Création : question obligatoire, terme facultatif (vide = "Aucun terme"). */
    private const REGLES_AJOUT = [
        'question'    => 'required',
        'explication' => 'permit_empty',
        'id_mot_cle'  => 'permit_empty|is_natural',
    ];

    /** Modification : id valide, question obligatoire, terme facultatif (vide = "Aucun terme"). */
    private const REGLES_MODIF = [
        'id_question' => 'required|is_natural_no_zero',
        'question'    => 'required',
        'explication' => 'permit_empty',
        'id_mot_cle'  => 'permit_empty|is_natural',
    ];

    /** Suppression : id valide. */
    private const REGLES_SUPPR = [
        'id_question' => 'required|is_natural_no_zero',
    ];

    /**
     * AFFICHE la page des questions (route GET /floribondant/Questions)
     */
    public function GroupeC_Questions(): string
    {
        $model = new QuestionQuizModel(); // table dict_quiz

        // --- Colonne de gauche : la liste de toutes les questions + leur mot associé ---
        $data['questions'] = $model->getAvecMot();

        // --- Colonne de droite : mode modification (?modifier=5) ---
        $idModif         = (int) $this->request->getGet('modifier'); // id de la question à modifier (0 si absent)
        $data['edition'] = $idModif ? $model->find($idModif) : null;  // la question à modifier

        // --- Colonne de droite : mode création (?creer=1) ---
        $data['creation'] = $this->request->getGet('creer') !== null; // true si ?creer est dans l'URL

        // --- Liste déroulante "Terme associé" (formulaire de création ET de modification) ---
        // Première option : "Aucun terme" (valeur vide).
        $data['optionsMots'] = ['' => '— Aucun terme —'];

        // Puis un terme par ligne, avec ses concepts entre parenthèses : "Adresse IP (D I C)".
        // NB : un terme peut être associé à plusieurs questions.
        $termes = (new MotCleModel())->getMotsClasses(); // termes classés + leurs 4 cases
        foreach ($termes as $terme) {
            // esc() protège l'affichage (XSS) : le nom du terme vient de la base
            $data['optionsMots'][$terme['id']] = esc($this->libelleTerme($terme));
        }

        // La vue étend le layout (en-tête, notice, CSS, pied de page) : plus besoin de les assembler ici
        return view('groupe_c/admin/questions', $data);
    }

    /**
     * CRÉE une question dans dict_quiz (route POST groupe_c/admin/questions/ajouter)
     * Appelée par le formulaire "Nouvelle question" de la vue.
     * Le terme peut être choisi tout de suite ; sinon on l'associera plus tard en modification.
     */
    public function GroupeC_AjouterQuestion(): RedirectResponse
    {
        // On récupère ce qui a été saisi (trim = enlève les espaces au début et à la fin)
        $question    = trim((string) $this->request->getPost('question'));
        $explication = trim((string) $this->request->getPost('explication'));
        $idMot       = $this->lireIdMot(); // null si "Aucun terme"

        // ÉTAPE 1 : la question ne doit pas être vide
        if (! $this->validate(self::REGLES_AJOUT) || $question === '') {
            return $this->retourCreation('La question n\'a pas été créée : écris son énoncé avant de cliquer sur « Créer ».');
        }

        // ÉTAPE 2 : si un terme a été choisi, il doit faire partie du quiz (l'id a pu être modifié avec F12)
        $terme = null;
        if ($idMot !== null) {
            $terme = $this->trouverTermeClasse($idMot);

            if ($terme === null) {
                return $this->retourCreation('La question n\'a pas été créée : le terme choisi ne fait pas partie du quiz.');
            }
        }

        // ÉTAPE 3 : la même question ne doit pas déjà exister
        $model             = new QuestionQuizModel();
        $questionExistante = $model->where('question', $question)->first(); // null si elle n'existe pas

        if ($questionExistante !== null) {
            return $this->retourCreation('Cette question existe déjà (n° ' . $questionExistante['id']
                    . ') : elle n\'a pas été créée une deuxième fois.');
        }

        // ÉTAPE 4 : enregistrement (la question + ses bonnes réponses, voir creerQuestion() dans le modèle)
        // Une explication vide est enregistrée à NULL en base
        if ($explication === '') {
            $explication = null;
        }

        $idQuestion = $model->creerQuestion($question, $explication, $idMot); // 0 si échec

        if ($idQuestion === 0) {
            log_message('error', 'DICT questions : échec de la création d\'une question');

            return $this->retourCreation('Une erreur est survenue : la question n\'a pas été créée. Réessaie.');
        }

        // ÉTAPE 5 : message de confirmation (vert)
        if ($terme !== null) {
            // Créée AVEC un terme : elle est prête pour le quiz, on revient à la liste
            return redirect()->to(site_url('floribondant/Questions'))
                    ->with('succes', 'La question n° ' . $idQuestion . ' a été créée et reliée au terme « '
                            . $this->libelleTerme($terme) . ' ». Elle est disponible dans le quiz.');
        }

        // Créée SANS terme : on l'ouvre en modification pour choisir son terme
        return redirect()->to(site_url('floribondant/Questions') . '?modifier=' . $idQuestion)
                ->with('succes', 'La question n° ' . $idQuestion . ' a été créée sans terme. Choisis son terme associé, '
                        . 'puis clique sur « Enregistrer » : elle n\'apparaîtra dans le quiz qu\'une fois reliée à un terme.');
    }

    /**
     * ENREGISTRE une question et son terme associé (route POST groupe_c/admin/questions/modifier)
     * Appelée par le formulaire "Modifier la question" de la vue.
     */
    public function GroupeC_ModifierQuestion(): RedirectResponse
    {
        $idQuestion  = (int) $this->request->getPost('id_question'); // champ caché du formulaire
        $question    = trim((string) $this->request->getPost('question'));
        $explication = trim((string) $this->request->getPost('explication'));
        $idMot       = $this->lireIdMot(); // null si "Aucun terme"

        $urlListe = site_url('floribondant/Questions');                  // la liste des questions
        $urlModif = $urlListe . '?modifier=' . $idQuestion;               // le formulaire de cette question

        // ÉTAPE 1 : la question doit exister en base
        $model = new QuestionQuizModel();
        if ($model->find($idQuestion) === null) {
            return redirect()->to($urlListe)
                    ->with('erreur', 'Cette question n\'existe pas (ou plus) : rien n\'a été enregistré.');
        }

        // ÉTAPE 2 : l'énoncé ne doit pas être vide
        if (! $this->validate(self::REGLES_MODIF) || $question === '') {
            return redirect()->to($urlModif)
                    ->with('erreur', 'La question n° ' . $idQuestion . ' n\'a pas été enregistrée : son énoncé est vide.');
        }

        // ÉTAPE 3 : si un terme a été choisi, il doit faire partie du quiz
        $terme = null;
        if ($idMot !== null) {
            $terme = $this->trouverTermeClasse($idMot);

            if ($terme === null) {
                return redirect()->to($urlModif)
                        ->with('erreur', 'La question n° ' . $idQuestion . ' n\'a pas été enregistrée : le terme choisi ne fait pas partie du quiz.');
            }
        }

        // ÉTAPE 4 : enregistrement. modifierQuestion() enregistre la question et son terme,
        // puis recalcule les bonnes réponses, le tout dans une transaction (tout ou rien).
        if ($explication === '') {
            $explication = null; // explication vide = NULL en base
        }

        $ok = $model->modifierQuestion($idQuestion, $question, $explication, $idMot);

        if (! $ok) {
            log_message('error', 'DICT questions : échec de la modification de la question {id}', ['id' => $idQuestion]);

            return redirect()->to($urlModif)
                    ->with('erreur', 'Une erreur est survenue : la question n° ' . $idQuestion . ' n\'a pas été enregistrée. Réessaie.');
        }

        // ÉTAPE 5 : message de confirmation (vert), différent selon qu'il y a un terme ou non
        if ($terme !== null) {
            $message = 'La question n° ' . $idQuestion . ' a été enregistrée, reliée au terme « '
                    . $this->libelleTerme($terme) . ' ».';
        } else {
            $message = 'La question n° ' . $idQuestion . ' a été enregistrée sans terme : elle n\'apparaîtra pas dans le quiz.';
        }

        return redirect()->to($urlListe)->with('succes', $message);
    }

    /**
     * SUPPRIME une question (route POST groupe_c/admin/questions/supprimer)
     * Appelée par le bouton "Supprimer" de chaque ligne de la liste.
     */
    public function GroupeC_SupprimerQuestion(): RedirectResponse
    {
        $urlListe   = site_url('floribondant/Questions');
        $idQuestion = (int) $this->request->getPost('id_question');
        $model      = new QuestionQuizModel();

        // ÉTAPE 1 : l'id doit être valide et la question doit exister
        if (! $this->validate(self::REGLES_SUPPR) || $model->find($idQuestion) === null) {
            return redirect()->to($urlListe)
                    ->with('erreur', 'Cette question n\'existe pas (ou plus) : rien n\'a été supprimé.');
        }

        // ÉTAPE 2 : suppression. supprimerQuestion() supprime ses bonnes réponses puis la question,
        // dans une transaction.
        $ok = $model->supprimerQuestion($idQuestion);

        if (! $ok) {
            log_message('error', 'DICT questions : échec de la suppression de la question {id}', ['id' => $idQuestion]);

            return redirect()->to($urlListe)
                    ->with('erreur', 'Une erreur est survenue : la question n° ' . $idQuestion . ' n\'a pas été supprimée.');
        }

        // ÉTAPE 3 : message de confirmation (vert)
        return redirect()->to($urlListe)
                ->with('succes', 'La question n° ' . $idQuestion . ' a été supprimée, avec ses bonnes réponses.');
    }

    /* =====================================================================
       Petites méthodes utilisées par les méthodes ci-dessus
       ===================================================================== */

    /**
     * Lit le terme choisi dans la liste "Terme associé".
     * Renvoie l'id du terme, ou null si "Aucun terme" a été choisi (valeur vide, donc 0).
     */
    private function lireIdMot(): ?int
    {
        $idMot = (int) $this->request->getPost('id_mot_cle');

        if ($idMot === 0) {
            return null; // "Aucun terme"
        }

        return $idMot;
    }

    /**
     * Revient au formulaire de création avec un message d'erreur (rouge).
     * On renvoie aussi ce qui a été saisi pour le réafficher : l'utilisateur ne perd pas son texte.
     */
    private function retourCreation(string $message): RedirectResponse
    {
        return redirect()->to(site_url('floribondant/Questions') . '?creer=1')
                ->with('erreur', $message)
                ->with('question_saisie', $this->request->getPost('question'))
                ->with('explication_saisie', $this->request->getPost('explication'))
                ->with('mot_saisi', $this->request->getPost('id_mot_cle'));
    }

    /**
     * Cherche un terme dans la liste des termes du quiz (termes classés).
     * Renvoie le terme avec ses 4 cases D/I/C/T, ou null s'il ne fait pas partie du quiz.
     */
    private function trouverTermeClasse(int $idMot): ?array
    {
        $termes = (new MotCleModel())->getMotsClasses();

        foreach ($termes as $terme) {
            if ((int) $terme['id'] === $idMot) {
                return $terme; // trouvé
            }
        }

        return null; // pas trouvé : ce terme n'est pas dans le quiz
    }

    /**
     * Construit le libellé d'un terme avec ses concepts. Exemple : "Adresse IP (D I C)".
     * $terme contient 'mot' et les 4 colonnes disponibilite, integrite, confidentialite, tracabilite.
     */
    private function libelleTerme(array $terme): string
    {
        $lettres = [];

        // Pour chaque concept, si la case vaut 1 on garde sa lettre
        foreach (self::LETTRES_CONCEPTS as $colonne => $lettre) {
            if ((int) $terme[$colonne] === 1) {
                $lettres[] = $lettre;
            }
        }

        // Cas normal : au moins un concept, on colle les lettres avec un espace -> "D I C"
        if (count($lettres) > 0) {
            return $terme['mot'] . ' (' . implode(' ', $lettres) . ')';
        }

        // Cas rare : terme sans concept (ancienne donnée)
        return $terme['mot'] . ' (aucun concept)';
    }
}
